<?php

namespace common\models\project\base;

use common\base\BaseActiveRecord;
use common\models\project\query\DocumentQuery;
use Yii;
use yii\db\ActiveQuery;

/**
 * Generated schema model for {{%document}}.
 * Do not edit; put custom logic in the extended model.
 *
 * @property int $id
 * @property int|null $office_id
 * @property int|null $is_visible
 * @property int|null $category_id
 * @property int|null $document_type
 * @property string|null $title
 * @property string|null $date_issued
 * @property string|null $base_url
 * @property string|null $path
 * @property string|null $name
 * @property string|null $type
 * @property int|null $size
 * @property int|null $view_count
 * @property int|null $download_count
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
 * @property \common\models\project\DocumentCategory|null $category
 * @property \common\models\project\Office|null $office
 */
class Document extends BaseActiveRecord
{
    public static function tableName(): string
    {
        return '{{%document}}';
    }

    public function rules(): array
    {
        return [
            [['office_id', 'is_visible', 'category_id', 'document_type', 'title', 'date_issued', 'base_url', 'path', 'name', 'type', 'size', 'view_count', 'download_count', 'description'], 'default', 'value' => null],
            [['office_id', 'is_visible', 'category_id', 'document_type', 'size', 'view_count', 'download_count'], 'integer'],
            [['date_issued'], 'safe'],
            [['description'], 'string'],
            [['title'], 'string', 'max' => 200],
            [['base_url', 'path', 'name', 'type'], 'string', 'max' => 255],
            [['category_id'], 'exist', 'skipOnError' => true, 'targetClass' => \common\models\project\DocumentCategory::class, 'targetAttribute' => ['category_id' => 'id']],
            [['office_id'], 'exist', 'skipOnError' => true, 'targetClass' => \common\models\project\Office::class, 'targetAttribute' => ['office_id' => 'id']],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'id' => Yii::t('common', 'ID'),
            'office_id' => Yii::t('common', 'Office ID'),
            'is_visible' => Yii::t('common', 'Is Visible'),
            'category_id' => Yii::t('common', 'Category ID'),
            'document_type' => Yii::t('common', 'Document Type'),
            'title' => Yii::t('common', 'Title'),
            'date_issued' => Yii::t('common', 'Date Issued'),
            'base_url' => Yii::t('common', 'Base Url'),
            'path' => Yii::t('common', 'Path'),
            'name' => Yii::t('common', 'Name'),
            'type' => Yii::t('common', 'Type'),
            'size' => Yii::t('common', 'Size'),
            'view_count' => Yii::t('common', 'View Count'),
            'download_count' => Yii::t('common', 'Download Count'),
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

    public static function find(): DocumentQuery
    {
        return new DocumentQuery(static::class);
    }

    public function getCategory(): ActiveQuery
    {
        return $this->hasOne(\common\models\project\DocumentCategory::class, ['id' => 'category_id']);
    }

    public function getOffice(): ActiveQuery
    {
        return $this->hasOne(\common\models\project\Office::class, ['id' => 'office_id']);
    }
}
