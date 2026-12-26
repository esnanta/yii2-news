<?php

namespace common\service;

use common\models\project\ArticleCategory;
use common\models\project\Author;
use common\models\project\DocumentCategory;
use common\models\project\JobTitle;
use common\models\project\Office;
use common\models\project\SocialPlatform;
use common\models\project\Staff;
use common\models\project\Tag;
use common\models\Page;
use yii\helpers\ArrayHelper;

class DataListService
{
    public static function getOffice(): array
    {
        return ArrayHelper::map(Office::find()
            ->asArray()->all(), 'id', 'title');
    }

    public static function getAuthor(): array
    {
        return ArrayHelper::map(Author::find()
            ->asArray()->all(), 'id', 'title');
    }

    public static function getSocialPlatform(): array
    {
        return ArrayHelper::map(SocialPlatform::find()
            ->asArray()->all(), 'id', 'title');
    }

    public static function getDocumentCategory(): array
    {
        return ArrayHelper::map(DocumentCategory::find()
            ->asArray()->all(), 'id', 'title');
    }

    public static function getJobTitle(): array
    {
        return ArrayHelper::map(JobTitle::find()
            ->asArray()->all(), 'id', 'title');
    }

    public static function getStaff(): array
    {
        return ArrayHelper::map(Staff::find()
            ->asArray()->all(), 'id', 'title');
    }

    public static function getPage(): array
    {
        return ArrayHelper::map(Page::find()
            ->asArray()->all(), 'id', 'title');
    }

    public static function getArticleCategory(): array
    {
        return ArrayHelper::map(ArticleCategory::find()
            ->asArray()->all(), 'id', 'title');
    }

    public static function getTag(): array
    {
        return ArrayHelper::map(
            Tag::find()->orderBy(['title' => SORT_ASC])->asArray()->all(),
            'title',
            'title'
        );
    }
}
