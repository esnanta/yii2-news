<?php

namespace common\models\project\base;

use common\base\BaseActiveRecord;
use common\models\project\query\ArticleCategoryQuery;
use Yii;
use yii\db\ActiveQuery;

/**
 * Generated schema model for {{%article_category}}.
 * Do not edit; put custom logic in the extended model.
 *
 * @property int $id
 * @property string $slug
 * @property string $title
 * @property string|null $body
 * @property int|null $parent_id
 * @property int $status
 * @property string $created_at
 * @property string|null $updated_at
 * @property int|null $created_by
 * @property int|null $updated_by
 * @property int $is_deleted
 * @property string|null $deleted_at
 * @property int|null $deleted_by
 * @property int $verlock
 * @property string $uuid
 * @property \common\models\project\ArticleCategory[] $articleCategories
 * @property \common\models\project\Article[] $articles
 * @property \common\models\project\ArticleCategory|null $parent
 */
class ArticleCategory extends BaseActiveRecord
{
    public static function tableName(): string
    {
        return '{{%article_category}}';
    }

    public function rules(): array
    {
        return [
            [['status'], 'default', 'value' => 0],
            [['body', 'parent_id'], 'default', 'value' => null],
            [['slug', 'title'], 'required'],
            [['body'], 'string'],
            [['parent_id', 'status'], 'integer'],
            [['slug'], 'string', 'max' => 255],
            [['title'], 'string', 'max' => 512],
            [['slug'], 'unique', 'filter' => static fn (\yii\db\ActiveQuery $query) => $query->withDeleted()],
            [['parent_id'], 'exist', 'skipOnError' => true, 'targetClass' => \common\models\project\ArticleCategory::class, 'targetAttribute' => ['parent_id' => 'id']],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'id' => Yii::t('common', 'ID'),
            'slug' => Yii::t('common', 'Slug'),
            'title' => Yii::t('common', 'Title'),
            'body' => Yii::t('common', 'Body'),
            'parent_id' => Yii::t('common', 'Parent ID'),
            'status' => Yii::t('common', 'Status'),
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

    public static function find(): ArticleCategoryQuery
    {
        return new ArticleCategoryQuery(static::class);
    }

    public function getArticleCategories(): ActiveQuery
    {
        return $this->hasMany(\common\models\project\ArticleCategory::class, ['parent_id' => 'id']);
    }

    public function getArticles(): ActiveQuery
    {
        return $this->hasMany(\common\models\project\Article::class, ['category_id' => 'id']);
    }

    public function getParent(): ActiveQuery
    {
        return $this->hasOne(\common\models\project\ArticleCategory::class, ['id' => 'parent_id']);
    }
}
