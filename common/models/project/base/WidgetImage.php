<?php

namespace common\models\project\base;

use yii\db\ActiveRecord;
use common\models\project\query\WidgetImageQuery;
use Yii;
use yii\db\ActiveQuery;

/**
 * Generated schema model for {{%widget_image}}.
 * Do not edit; put custom logic in the extended model.
 *
 * @property int $id
 * @property string $key
 * @property string|null $title
 * @property string|null $base_url
 * @property string|null $path
 * @property string|null $mime_type
 * @property int|null $size
 * @property string|null $link_url
 * @property string|null $alt_text
 * @property int|null $created_at
 * @property int|null $updated_at
 */
class WidgetImage extends ActiveRecord
{
    public static function tableName(): string
    {
        return '{{%widget_image}}';
    }

    public function rules(): array
    {
        return [
            [['title', 'base_url', 'path', 'mime_type', 'size', 'link_url', 'alt_text', 'created_at', 'updated_at'], 'default', 'value' => null],
            [['key'], 'required'],
            [['size', 'created_at', 'updated_at'], 'integer'],
            [['key', 'title', 'mime_type'], 'string', 'max' => 100],
            [['base_url', 'path'], 'string', 'max' => 1024],
            [['link_url'], 'string', 'max' => 500],
            [['alt_text'], 'string', 'max' => 255],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'id' => Yii::t('common', 'ID'),
            'key' => Yii::t('common', 'Key'),
            'title' => Yii::t('common', 'Title'),
            'base_url' => Yii::t('common', 'Base Url'),
            'path' => Yii::t('common', 'Path'),
            'mime_type' => Yii::t('common', 'Mime Type'),
            'size' => Yii::t('common', 'Size'),
            'link_url' => Yii::t('common', 'Link Url'),
            'alt_text' => Yii::t('common', 'Alt Text'),
            'created_at' => Yii::t('common', 'Created At'),
            'updated_at' => Yii::t('common', 'Updated At'),
        ];
    }

    public static function find(): WidgetImageQuery
    {
        return new WidgetImageQuery(static::class);
    }
}
