<?php

namespace common\models\project\base;

use common\base\BaseActiveRecord;
use common\models\project\query\TagQuery;
use Yii;
use yii\db\ActiveQuery;

/**
 * Generated schema model for {{%tag}}.
 * Do not edit; put custom logic in the extended model.
 *
 * @property int $id
 * @property string $title
 * @property string|null $slug
 * @property int $frequency
 * @property string $created_at
 * @property string|null $updated_at
 * @property int|null $created_by
 * @property int|null $updated_by
 * @property int $is_deleted
 * @property string|null $deleted_at
 * @property int|null $deleted_by
 * @property int $verlock
 * @property string $uuid
 * @property \common\models\project\ArticleTag[] $articleTags
 * @property \common\models\project\Article[] $articles
 */
class Tag extends BaseActiveRecord
{
    public static function tableName(): string
    {
        return '{{%tag}}';
    }

    public function rules(): array
    {
        return [
            [['frequency'], 'default', 'value' => 0],
            [['slug'], 'default', 'value' => null],
            [['title'], 'required'],
            [['frequency'], 'integer'],
            [['title'], 'string', 'max' => 150],
            [['slug'], 'string', 'max' => 100],
            [['slug'], 'unique', 'filter' => static fn (\yii\db\ActiveQuery $query) => $query->withDeleted()],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'id' => Yii::t('common', 'ID'),
            'title' => Yii::t('common', 'Title'),
            'slug' => Yii::t('common', 'Slug'),
            'frequency' => Yii::t('common', 'Frequency'),
            'created_at' => Yii::t('common', 'Created At'),
            'updated_at' => Yii::t('common', 'Updated At'),
            'created_by' => Yii::t('common', 'Created By'),
            'updated_by' => Yii::t('common', 'Updated By'),
            'is_deleted' => Yii::t('common', 'Is Deleted'),
            'deleted_at' => Yii::t('common', 'Deleted At'),
            'deleted_by' => Yii::t('common', 'Deleted By'),
            'verlock' => Yii::t('common', 'Verlock'),
            'uuid' => Yii::t('common', 'Uuid'),
        ];
    }

    public static function find(): TagQuery
    {
        return new TagQuery(static::class);
    }

    public function getArticleTags(): ActiveQuery
    {
        return $this->hasMany(\common\models\project\ArticleTag::class, ['tag_id' => 'id']);
    }

    public function getArticles(): ActiveQuery
    {
        return $this->hasMany(\common\models\project\Article::class, ['id' => 'article_id'])->viaTable('{{%article_tag}}', ['tag_id' => 'id']);
    }
}
