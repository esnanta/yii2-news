<?php

namespace common\helpers;

use common\service\LayoutService;
use Yii;
use yii\web\View;

class MetaHelper
{
    public static function registerMetaTags(View $view): void
    {
        $description = LayoutService::getDescription();
        $title = $view->title;
        $url = Yii::$app->request->absoluteUrl;
        $logo = LayoutService::getLogoUrl();
        $tags = [
            'meta_description' => ['name' => 'description', 'content' => $description],
            'meta_keywords' => ['name' => 'keywords', 'content' => LayoutService::getKeyWord()],
            'og_site_name' => ['property' => 'og:site_name', 'content' => Yii::$app->name],
            'og_title' => ['property' => 'og:title', 'content' => $title],
            'og_description' => ['property' => 'og:description', 'content' => $description],
            'og_type' => ['property' => 'og:type', 'content' => 'website'],
            'og_url' => ['property' => 'og:url', 'content' => $url],
            'og_image' => ['property' => 'og:image', 'content' => $logo],
            'twitter_title' => ['name' => 'twitter:title', 'content' => $title],
            'twitter_description' => ['name' => 'twitter:description', 'content' => $description],
            'twitter_url' => ['name' => 'twitter:url', 'content' => $url],
            'twitter_image' => ['name' => 'twitter:image', 'content' => $logo],
            'twitter_card' => ['name' => 'twitter:card', 'content' => 'summary_large_image'],
        ];

        foreach (array_replace($tags, $view->params['newsMetaTags'] ?? []) as $key => $tag) {
            if (isset($tag['content']) && $tag['content'] !== '') {
                $view->registerMetaTag($tag, $key);
            }
        }
    }
}
