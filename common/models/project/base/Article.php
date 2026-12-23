<?php

namespace common\models\project\base;

use common\base\BaseActiveRecord;
use common\models\project\query\ArticleQuery;
use Yii;
use yii\db\ActiveQuery;

/**
 * Generated schema model for {{%article}}.
 * Do not edit; put custom logic in the extended model.
 *
 * @property int $id
 * @property int|null $author_id
 * @property string $slug
 * @property string $title
 * @property string $body
 * @property string|null $view
 * @property int|null $category_id
 * @property string|null $thumbnail_base_url
 * @property string|null $thumbnail_path
 * @property int $status
 * @property int|null $created_by
 * @property int|null $updated_by
 * @property string $created_at
 * @property string|null $updated_at
 * @property string|null $published_at
 * @property int $is_pinned
 * @property int $view_count
 * @property int $is_deleted
 * @property string|null $deleted_at
 * @property int|null $deleted_by
 * @property int $verlock
 * @property string $uuid
 * @property \common\models\project\ArticleAttachment[] $articleAttachments
 * @property \common\models\project\ArticleTag[] $articleTags
 * @property \common\models\project\Author|null $author
 * @property \common\models\project\ArticleCategory|null $category
 * @property \common\models\User|null $createdBy
 * @property \common\models\project\Tag[] $tags
 * @property \common\models\User|null $updatedBy
 */
class Article extends BaseActiveRecord
{
    public static function tableName(): string
    {
        return '{{%article}}';
    }

    public function rules(): array
    {
        return [
            [['status'], 'default', 'value' => 0],
            [['is_pinned'], 'default', 'value' => 0],
            [['view_count'], 'default', 'value' => 0],
            [['author_id', 'view', 'category_id', 'thumbnail_base_url', 'thumbnail_path', 'published_at'], 'default', 'value' => null],
            [['author_id', 'category_id', 'status', 'is_pinned', 'view_count'], 'integer'],
            [['slug', 'title', 'body'], 'required'],
            [['body'], 'string'],
            [['published_at'], 'safe'],
            [['slug', 'view'], 'string', 'max' => 255],
            [['title'], 'string', 'max' => 512],
            [['thumbnail_base_url', 'thumbnail_path'], 'string', 'max' => 1024],
            [['slug'], 'unique', 'filter' => static fn (\yii\db\ActiveQuery $query) => $query->withDeleted()],
            [['author_id'], 'exist', 'skipOnError' => true, 'targetClass' => \common\models\project\Author::class, 'targetAttribute' => ['author_id' => 'id']],
            [['category_id'], 'exist', 'skipOnError' => true, 'targetClass' => \common\models\project\ArticleCategory::class, 'targetAttribute' => ['category_id' => 'id']],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'id' => Yii::t('common', 'ID'),
            'author_id' => Yii::t('common', 'Author ID'),
            'slug' => Yii::t('common', 'Slug'),
            'title' => Yii::t('common', 'Title'),
            'body' => Yii::t('common', 'Body'),
            'view' => Yii::t('common', 'View'),
            'category_id' => Yii::t('common', 'Category ID'),
            'thumbnail_base_url' => Yii::t('common', 'Thumbnail Base Url'),
            'thumbnail_path' => Yii::t('common', 'Thumbnail Path'),
            'status' => Yii::t('common', 'Status'),
            'created_by' => Yii::t('common', 'Created By'),
            'updated_by' => Yii::t('common', 'Updated By'),
            'created_at' => Yii::t('common', 'Created At'),
            'updated_at' => Yii::t('common', 'Updated At'),
            'published_at' => Yii::t('common', 'Published At'),
            'is_pinned' => Yii::t('common', 'Is Pinned'),
            'view_count' => Yii::t('common', 'View Count'),
            'is_deleted' => Yii::t('common', 'Is Deleted'),
            'deleted_at' => Yii::t('common', 'Deleted At'),
            'deleted_by' => Yii::t('common', 'Deleted By'),
            'verlock' => Yii::t('common', 'Verlock'),
            'uuid' => Yii::t('common', 'Uuid'),
        ];
    }

    public static function find(): ArticleQuery
    {
        return new ArticleQuery(static::class);
    }

    public function getArticleAttachments(): ActiveQuery
    {
        return $this->hasMany(\common\models\project\ArticleAttachment::class, ['article_id' => 'id']);
    }

    public function getArticleTags(): ActiveQuery
    {
        return $this->hasMany(\common\models\project\ArticleTag::class, ['article_id' => 'id']);
    }

    public function getAuthor(): ActiveQuery
    {
        return $this->hasOne(\common\models\project\Author::class, ['id' => 'author_id']);
    }

    public function getCategory(): ActiveQuery
    {
        return $this->hasOne(\common\models\project\ArticleCategory::class, ['id' => 'category_id']);
    }

    public function getCreatedBy(): ActiveQuery
    {
        return $this->hasOne(\common\models\User::class, ['id' => 'created_by']);
    }

    public function getTags(): ActiveQuery
    {
        return $this->hasMany(\common\models\project\Tag::class, ['id' => 'tag_id'])->viaTable('{{%article_tag}}', ['article_id' => 'id']);
    }

    public function getUpdatedBy(): ActiveQuery
    {
        return $this->hasOne(\common\models\User::class, ['id' => 'updated_by']);
    }
}
