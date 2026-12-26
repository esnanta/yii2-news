<?php

namespace common\models\project;

use common\models\project\base\ArticleAttachment as BaseArticleAttachment;

class ArticleAttachment extends BaseArticleAttachment
{
    public function attributeLabels(): array
    {
        return array_replace(parent::attributeLabels(), [
            'id' => \Yii::t('common', 'ID'),
            'article_id' => \Yii::t('common', 'Article'),
            'base_url' => \Yii::t('common', 'Base Url'),
            'path' => \Yii::t('common', 'Path'),
            'size' => \Yii::t('common', 'Size'),
            'order' => \Yii::t('common', 'Order'),
            'type' => \Yii::t('common', 'Type'),
            'name' => \Yii::t('common', 'Name'),
        ]);
    }

    public function getUrl()
    {
        return $this->base_url.'/'.$this->path;
    }
}
