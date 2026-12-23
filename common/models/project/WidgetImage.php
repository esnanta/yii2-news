<?php

namespace common\models\project;

use common\models\project\base\WidgetImage as BaseWidgetImage;
use common\behaviors\CacheInvalidateBehavior;
use common\models\project\behaviors\UploadBehavior;
use Yii;

class WidgetImage extends BaseWidgetImage
{
    public $image;

    public function behaviors(): array
    {
        return [...parent::behaviors(),
            [
                'class' => UploadBehavior::class,
                'attribute' => 'image',
                'pathAttribute' => 'path',
                'baseUrlAttribute' => 'base_url',
                'typeAttribute' => 'mime_type',
                'sizeAttribute' => 'size',
            ],
            'cacheInvalidate' => [
                'class' => CacheInvalidateBehavior::class,
                'cacheComponent' => Yii::$app->has('frontendCache') ? 'frontendCache' : 'cache',
                'keys' => [
                    static fn (self $model): array => [\common\models\WidgetImage::class, $model->key],
                    function ($model) {
                        return [
                            self::class,
                            $model->key,
                        ];
                    },
                ],
            ],
        ];
    }

    public function rules(): array
    {
        return [...parent::rules(),
            [['key'], 'unique'],
            ['image', 'required', 'when' => static fn (self $model): bool => $model->getIsNewRecord()],
            ['image', 'safe'],
        ];
    }

    public function attributeLabels(): array
    {
        return array_replace(parent::attributeLabels(), [
            'id' => \Yii::t('common', 'ID'),
            'key' => \Yii::t('common', 'Key'),
            'title' => \Yii::t('common', 'Title'),
            'image' => \Yii::t('common', 'Image'),
            'base_url' => \Yii::t('common', 'Base Url'),
            'path' => \Yii::t('common', 'Path'),
            'mime_type' => \Yii::t('common', 'Mime Type'),
            'size' => \Yii::t('common', 'Size'),
            'link_url' => \Yii::t('common', 'Link Url'),
            'alt_text' => \Yii::t('common', 'Alt Text'),
            'created_at' => \Yii::t('common', 'Created At'),
            'updated_at' => \Yii::t('common', 'Updated At'),
        ]);
    }
}
