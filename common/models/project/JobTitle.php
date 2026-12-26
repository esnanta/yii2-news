<?php

namespace common\models\project;

use common\models\project\base\JobTitle as BaseJobTitle;

class JobTitle extends BaseJobTitle
{
    public function attributeLabels(): array
    {
        return array_replace(parent::attributeLabels(), [
            'id' => \Yii::t('common', 'ID'),
            'office_id' => \Yii::t('common', 'Office'),
            'title' => \Yii::t('common', 'Title'),
            'description' => \Yii::t('common', 'Description'),
            'sequence' => \Yii::t('common', 'Sequence'),
            'is_deleted' => \Yii::t('common', 'Is Deleted'),
            'verlock' => \Yii::t('common', 'Verlock'),
            'uuid' => \Yii::t('common', 'Uuid'),
        ]);
    }
}
