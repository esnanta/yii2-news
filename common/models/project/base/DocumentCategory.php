<?php

namespace common\models\project\base;

use common\base\BaseActiveRecord;
use common\models\project\query\DocumentCategoryQuery;
use Yii;
use yii\db\ActiveQuery;

/**
 * Generated schema model for {{%document_category}}.
 * Do not edit; put custom logic in the extended model.
 *
 * @property int $id
 * @property int|null $office_id
 * @property string|null $title
 * @property int|null $sequence
 * @property string|null $description
 * @property string $created_at
 * @property string|null $updated_at
 * @property int|null $created_by
 * @property int|null $updated_by
 * @property int $is_deleted
 * @property string|null $deleted_at
 * @property int|null $deleted_by
 * @property int $verlock
 * @property string $uuid
 * @property \common\models\project\Document[] $documents
 * @property \common\models\project\Office|null $office
 */
class DocumentCategory extends BaseActiveRecord
{
    public static function tableName(): string
    {
        return '{{%document_category}}';
    }

    public function rules(): array
    {
        return [
            [['office_id', 'title', 'sequence', 'description'], 'default', 'value' => null],
            [['office_id', 'sequence'], 'integer'],
            [['description'], 'string'],
            [['title'], 'string', 'max' => 200],
            [['office_id'], 'exist', 'skipOnError' => true, 'targetClass' => \common\models\project\Office::class, 'targetAttribute' => ['office_id' => 'id']],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'id' => Yii::t('common', 'ID'),
            'office_id' => Yii::t('common', 'Office ID'),
            'title' => Yii::t('common', 'Title'),
            'sequence' => Yii::t('common', 'Sequence'),
            'description' => Yii::t('common', 'Description'),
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

    public static function find(): DocumentCategoryQuery
    {
        return new DocumentCategoryQuery(static::class);
    }

    public function getDocuments(): ActiveQuery
    {
        return $this->hasMany(\common\models\project\Document::class, ['category_id' => 'id']);
    }

    public function getOffice(): ActiveQuery
    {
        return $this->hasOne(\common\models\project\Office::class, ['id' => 'office_id']);
    }
}
