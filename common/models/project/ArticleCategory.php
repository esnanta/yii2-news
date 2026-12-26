<?php

namespace common\models\project;

use common\models\project\base\ArticleCategory as BaseArticleCategory;
use yii\behaviors\SluggableBehavior;

class ArticleCategory extends BaseArticleCategory
{
    public const STATUS_ACTIVE = 1;
    public const STATUS_DRAFT = 0;

    public static function statuses(): array
    {
        return [
            self::STATUS_DRAFT => \Yii::t('common', 'Draft'),
            self::STATUS_ACTIVE => \Yii::t('common', 'Active'),
        ];
    }

    public function behaviors(): array
    {
        $behaviors = parent::behaviors();
        $behaviors['slug'] = [
            'class' => SluggableBehavior::class,
            'attribute' => 'title',
            'immutable' => true,
        ];

        return $behaviors;
    }

    public function attributeLabels(): array
    {
        return array_merge(parent::attributeLabels(), [
            'parent_id' => \Yii::t('common', 'Parent Category'),
            'status' => \Yii::t('common', 'Status'),
        ]);
    }
}
