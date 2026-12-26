<?php

namespace common\models\project\base;

use common\base\BaseActiveRecord;
use common\models\project\query\ArticleAttachmentQuery;
use Yii;
use yii\db\ActiveQuery;

/**
 * Generated schema model for {{%article_attachment}}.
 * Do not edit; put custom logic in the extended model.
 *
 * @property int $id
 * @property int $article_id
 * @property string $path
 * @property string|null $base_url
 * @property string|null $type
 * @property int|null $size
 * @property string|null $name
 * @property int|null $order
 * @property string $created_at
 * @property string|null $updated_at
 * @property int|null $created_by
 * @property int|null $updated_by
 * @property int $is_deleted
 * @property string|null $deleted_at
 * @property int|null $deleted_by
 * @property int $verlock
 * @property string $uuid
 * @property \common\models\project\Article|null $article
 */
class ArticleAttachment extends BaseActiveRecord
{
    public static function tableName(): string
    {
        return '{{%article_attachment}}';
    }

    public function rules(): array
    {
        return [
            [['base_url', 'type', 'size', 'name', 'order'], 'default', 'value' => null],
            [['article_id', 'path'], 'required'],
            [['article_id', 'size', 'order'], 'integer'],
            [['path', 'base_url', 'type', 'name'], 'string', 'max' => 255],
            [['article_id'], 'exist', 'skipOnError' => true, 'targetClass' => \common\models\project\Article::class, 'targetAttribute' => ['article_id' => 'id']],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'id' => Yii::t('common', 'ID'),
            'article_id' => Yii::t('common', 'Article ID'),
            'path' => Yii::t('common', 'Path'),
            'base_url' => Yii::t('common', 'Base Url'),
            'type' => Yii::t('common', 'Type'),
            'size' => Yii::t('common', 'Size'),
            'name' => Yii::t('common', 'Name'),
            'order' => Yii::t('common', 'Order'),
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

    public static function find(): ArticleAttachmentQuery
    {
        return new ArticleAttachmentQuery(static::class);
    }

    public function getArticle(): ActiveQuery
    {
        return $this->hasOne(\common\models\project\Article::class, ['id' => 'article_id']);
    }
}
