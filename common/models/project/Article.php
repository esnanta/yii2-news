<?php

namespace common\models\project;

use common\models\project\base\Article as BaseArticle;
use common\models\project\behaviors\UploadBehavior;
use Throwable;
use yii\behaviors\SluggableBehavior;
use yii\db\ActiveQuery;
use yii\db\Query;
use yii\db\StaleObjectException;

class Article extends BaseArticle
{
    public const FLAG_NO = 2;
    public const FLAG_YES = 1;
    public const STATUS_PUBLISHED = 1;
    public const STATUS_DRAFT = 2;

    public array $attachments = [];
    public ?array $thumbnail = null;
    public array $tagTitles = [];

    private array $loadedTagTitles = [];
    private array $loadedAttachments = [];
    private bool $tagTitlesSubmitted = false;
    private bool $attachmentsSubmitted = false;

    public static function statuses(): array
    {
        return [
            self::STATUS_DRAFT => \Yii::t('common', 'Draft'),
            self::STATUS_PUBLISHED => \Yii::t('common', 'Published'),
        ];
    }

    public static function pinnedOptions(): array
    {
        return [
            self::FLAG_NO => \Yii::t('common', 'No'),
            self::FLAG_YES => \Yii::t('common', 'Yes'),
        ];
    }

    public function behaviors(): array
    {
        return [...parent::behaviors(),
            [
                'class' => SluggableBehavior::class,
                'attribute' => 'title',
                'immutable' => true,
            ],
            [
                'class' => UploadBehavior::class,
                'attribute' => 'attachments',
                'multiple' => true,
                'uploadRelation' => 'articleAttachments',
                'pathAttribute' => 'path',
                'baseUrlAttribute' => 'base_url',
                'orderAttribute' => 'order',
                'typeAttribute' => 'type',
                'sizeAttribute' => 'size',
                'nameAttribute' => 'name',
            ],
            [
                'class' => UploadBehavior::class,
                'attribute' => 'thumbnail',
                'pathAttribute' => 'thumbnail_path',
                'baseUrlAttribute' => 'thumbnail_base_url',
            ],
        ];
    }

    public function rules(): array
    {
        return [...parent::rules(),
            [['thumbnail'], 'safe'],
            [['attachments'], 'validateAttachments'],
            [['tagTitles'], 'each', 'rule' => ['string', 'max' => 150]],
            [['published_at'], 'filter', 'filter' => $this->normalizeDateTimeInput(...)],
            [['published_at'], 'date', 'format' => 'php:Y-m-d H:i:s'],
        ];
    }

    public function validateAttachments(string $attribute): void
    {
        $paths = [];
        foreach ($this->$attribute as $file) {
            $path = is_array($file) ? ($file['path'] ?? null) : null;
            if (!is_string($path) || $path === '' || isset($paths[$path])) {
                $this->addError($attribute, \Yii::t('common', 'Each attachment must have a distinct file path.'));
                return;
            }
            $paths[$path] = true;
        }
    }

    public function setAttributes($values, $safeOnly = true): void
    {
        if (is_array($values)) {
            if (array_key_exists('thumbnail', $values) && $values['thumbnail'] === '') {
                $values['thumbnail'] = null;
            }
            if (array_key_exists('attachments', $values)) {
                $this->attachmentsSubmitted = true;
                $input = $values['attachments'];
                $values['attachments'] = $input === '' || $input === null ? [] : (array) $input;
            }
            if (array_key_exists('tagTitles', $values)) {
                $this->tagTitlesSubmitted = true;
                $values['tagTitles'] = $this->normalizeTagTitlesInput($values['tagTitles']);
            }
            if (array_key_exists('published_at', $values)) {
                $values['published_at'] = $this->normalizeDateTimeInput($values['published_at']);
            }
        }

        parent::setAttributes($values, $safeOnly);
    }

    public function transactions(): array
    {
        return [self::SCENARIO_DEFAULT => self::OP_INSERT | self::OP_UPDATE];
    }

    /** Use the submitted version captured when the edit form was loaded. */
    public function saveWithExpectedVersion(mixed $expectedVersion): bool
    {
        if (!$this->matchesLockVersion($expectedVersion)) {
            throw new StaleObjectException('The article has changed since it was loaded.');
        }

        return $this->save();
    }

    public function afterFind(): void
    {
        parent::afterFind();
        $this->tagTitles = $this->normalizeTagTitlesInput(array_map(
            static fn (Tag $tag): string => (string) $tag->title,
            $this->tags
        ));
        $this->loadedTagTitles = $this->tagTitles;
        $this->loadedAttachments = $this->attachments;
    }

    protected function updateInternal($attributes = null)
    {
        return $this->writeWithRelatedRecords(function () use ($attributes) {
            if ($this->hasTagChanges() || $this->hasAttachmentChanges()) {
                // Related-only edits must compare the parent's version before writing children.
                $this->markAttributeDirty($this->optimisticLock());
                if ($attributes !== null) {
                    $attributes = array_unique([...$attributes, $this->optimisticLock()]);
                }
            }

            return parent::updateInternal($attributes);
        });
    }

    protected function insertInternal($attributes = null)
    {
        return $this->writeWithRelatedRecords(fn () => parent::insertInternal($attributes));
    }

    private function writeWithRelatedRecords(callable $write): mixed
    {
        $attributes = $this->getAttributes();
        $oldAttributes = $this->getOldAttributes();
        $relations = $this->getRelatedRecords();
        try {
            return $write();
        } catch (Throwable $exception) {
            // Yii rolls back the transaction after the exception leaves the internal write.
            foreach ($attributes as $name => $value) {
                $this->setAttribute($name, $value);
            }
            $this->setOldAttributes($oldAttributes);
            foreach (['tags', 'articleTags', 'articleAttachments'] as $name) {
                unset($this->$name);
                if (array_key_exists($name, $relations)) {
                    $this->populateRelation($name, $relations[$name]);
                }
            }
            throw $exception;
        }
    }

    public function afterSave($insert, $changedAttributes): void
    {
        parent::afterSave($insert, $changedAttributes);

        if ($this->hasTagChanges()) {
            $this->syncTags();
        }
        if ($this->hasAttachmentChanges()) {
            $this->syncAttachments();
        }
        $this->loadedTagTitles = $this->tagTitles;
        $this->loadedAttachments = $this->attachments;
        $this->tagTitlesSubmitted = false;
        $this->attachmentsSubmitted = false;
    }

    private function hasTagChanges(): bool
    {
        return $this->tagTitlesSubmitted || $this->tagTitles !== $this->loadedTagTitles;
    }

    private function hasAttachmentChanges(): bool
    {
        return $this->attachmentsSubmitted || $this->attachments !== $this->loadedAttachments;
    }

    private function syncTags(): void
    {
        $tags = [];
        foreach ($this->normalizeTagTitlesInput($this->tagTitles) as $title) {
            $tag = Tag::find()->where(['title' => $title])->orderBy(['id' => SORT_ASC])->one();
            if ($tag === null) {
                $tag = new Tag(['title' => $title]);
                if (!$tag->save()) {
                    throw new \RuntimeException('Could not save an article tag: ' . implode('; ', $tag->getFirstErrors()));
                }
            }
            $tags[(int) $tag->id] = $tag;
        }

        $db = static::getDb();
        $table = ArticleTag::tableName();
        $currentIds = array_map('intval', (new Query())->select('tag_id')->from($table)
            ->where(['article_id' => $this->id])->column($db));
        $removed = array_diff($currentIds, array_keys($tags));
        $added = array_diff(array_keys($tags), $currentIds);
        if ($removed !== []) {
            $db->createCommand()->delete($table, ['article_id' => $this->id, 'tag_id' => $removed])->execute();
        }
        if ($added !== []) {
            $rows = array_map(fn (int $id): array => [$this->id, $id], $added);
            $db->createCommand()->batchInsert($table, ['article_id', 'tag_id'], $rows)->execute();
        }

        $this->populateRelation('tags', array_values($tags));
        unset($this->articleTags);
    }

    private function syncAttachments(): void
    {
        $this->validateAttachments('attachments');
        if ($this->hasErrors('attachments')) {
            throw new \RuntimeException($this->getFirstError('attachments'));
        }
        $existing = $this->getArticleAttachments()->orderBy(['id' => SORT_ASC])->all();
        $byPath = [];
        foreach ($existing as $attachment) {
            $byPath[$attachment->path] ??= $attachment;
        }

        $kept = [];
        foreach ($this->attachments as $file) {
            $attachment = $byPath[$file['path']] ?? new ArticleAttachment();
            $attachment->article_id = $this->id;
            foreach (['path', 'base_url', 'type', 'size', 'name', 'order'] as $field) {
                if (array_key_exists($field, $file)) {
                    $attachment->$field = $file[$field];
                }
            }
            if (!$attachment->save()) {
                throw new \RuntimeException('Could not save an article attachment: '
                    . implode('; ', $attachment->getFirstErrors()));
            }
            $kept[(int) $attachment->id] = $attachment;
        }
        foreach ($existing as $attachment) {
            if (!isset($kept[(int) $attachment->id]) && !$attachment->softDelete()) {
                throw new StaleObjectException('An article attachment has changed.');
            }
        }
        $this->populateRelation('articleAttachments', array_values($kept));
    }

    public function getUploader(): ActiveQuery
    {
        return $this->getCreatedBy();
    }

    public function attributeLabels(): array
    {
        return array_replace(parent::attributeLabels(), [
            'id' => \Yii::t('common', 'ID'),
            'author_id' => \Yii::t('common', 'Author'),
            'slug' => \Yii::t('common', 'Slug'),
            'title' => \Yii::t('common', 'Title'),
            'tagTitles' => \Yii::t('common', 'Tags'),
            'body' => \Yii::t('common', 'Body'),
            'view' => \Yii::t('common', 'Article View'),
            'category_id' => \Yii::t('common', 'Category'),
            'thumbnail_base_url' => \Yii::t('common', 'Thumbnail'),
            'thumbnail_path' => \Yii::t('common', 'Thumbnail Path'),
            'status' => \Yii::t('common', 'Status'),
            'published_at' => \Yii::t('common', 'Published At'),
            'is_pinned' => \Yii::t('common', 'Pinned'),
            'is_deleted' => \Yii::t('common', 'Is Deleted'),
            'verlock' => \Yii::t('common', 'Verlock'),
            'uuid' => \Yii::t('common', 'Uuid'),
        ]);
    }

    public function getUpdater(): ActiveQuery
    {
        return $this->getUpdatedBy();
    }

    public function getTagKeywordString(): string
    {
        return implode(', ', $this->tagTitles);
    }

    private function normalizeDateTimeInput(mixed $value): mixed
    {
        if (!is_string($value) || $value === '') {
            return $value;
        }

        $normalized = str_replace('T', ' ', trim($value));
        if (1 === preg_match('/^\d{4}-\d{2}-\d{2}\s\d{2}:\d{2}$/', $normalized)) {
            $normalized .= ':00';
        }

        return $normalized;
    }

    private function normalizeTagTitlesInput($value): array
    {
        if (is_array($value)) {
            $items = $value;
        } elseif (null === $value || '' === $value) {
            return [];
        } elseif (is_scalar($value)) {
            $items = explode(',', (string) $value);
        } else {
            return [];
        }

        $titles = [];
        foreach ($items as $item) {
            if (!is_scalar($item)) {
                continue;
            }
            $normalized = trim((string) $item);
            if ('' !== $normalized) {
                $titles[$normalized] = $normalized;
            }
        }

        return array_values($titles);
    }

    public function getUrl(): string
    {
        return \Yii::$app->getUrlManager()->createUrl(['article/view', 'slug' => $this->slug]);
    }
}
