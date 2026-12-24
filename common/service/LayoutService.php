<?php

namespace common\service;

use common\models\Page;
use common\models\project\ArticleCategory;
use common\models\project\Office;
use common\models\project\OfficeSocialAccount;
use common\models\project\WidgetImage;
use yii\helpers\Html;

class LayoutService
{
    public static function getLayoutData(
        string $logo1Width = '200px',
        string $logo1Height = '60px',
        string $logo2Width = '500px',
        string $logo2Height = '90px'
    ): array {
        $office = self::getOffice();
        $officeId = $office?->id;

        return [
            'office' => $office,
            'categories' => self::getCategories($officeId),
            'publishedPages' => Page::find()->published()->select(['slug', 'title'])
                ->orderBy(['id' => SORT_ASC])->asArray()->all(),
            'officeSocialAccount' => self::getSocialLinks($officeId),
            'logo1Image' => self::getLogo1($logo1Width, $logo1Height),
            'logo2Image' => self::getLogo2($logo2Width, $logo2Height),
        ];
    }

    public static function getLogo1(
        string $width = '100px',
        string $height = '40px',
        array $options = []
    ): string {
        return self::renderWidgetImageByKey('logo_top', $width, $height, $options);
    }

    public static function getLogo2(
        string $width = '100px',
        string $height = '40px',
        array $options = []
    ): string {
        return self::renderWidgetImageByKey('hero_horizontal_top_center', $width, $height, $options);
    }

    public static function getLogoUrl(string $key = 'logo_top'): ?string
    {
        $model = self::getWidgetImageByKey($key);
        if (null === $model) {
            return null;
        }

        return FileDisplayService::resolvePublicUrl($model->base_url, $model->path);
    }

    public static function getAppName(): string
    {
        $name = trim(strip_tags((string) \Yii::$app->keyStorage->get('frontend.app.name', null, false)));
        return $name !== '' ? $name : \Yii::$app->name;
    }

    public static function getDescription(): string
    {
        return strip_tags((string) \Yii::$app->keyStorage->get('frontend.meta.description', null, false));
    }

    public static function getKeyWord(): string
    {
        return strip_tags((string) \Yii::$app->keyStorage->get('frontend.meta.keywords', null, false));
    }

    public static function getOffice(): ?Office
    {
        $office = Office::find()->orderBy(['id' => SORT_ASC])->one();

        return $office instanceof Office ? $office : null;
    }

    public static function getCategories(?int $officeId): array
    {
        if (null === $officeId) {
            return [];
        }

        return ArticleCategory::find()
            ->where([
                'status' => ArticleCategory::STATUS_ACTIVE,
            ])
            ->orderBy(['id' => SORT_ASC])
            ->all()
        ;
    }

    /**
     * Returns link/icon objects to keep a legacy header view contract.
     */
    public static function getSocialLinks(?int $officeId): array
    {
        if (null === $officeId) {
            return [];
        }

        $accounts = OfficeSocialAccount::find()
            ->with('platform')
            ->where(['office_id' => $officeId, 'is_visible' => OfficeSocialAccount::FLAG_YES])
            ->orderBy(['sequence' => SORT_ASC, 'id' => SORT_ASC])
            ->all()
        ;

        $items = [];
        foreach ($accounts as $account) {
            $link = self::getSocialLink($account->profile_url ?: $account->description, $account->platform?->code);
            if ($link !== null) {
                $items[] = (object) ['title' => $link['icon'], 'description' => $link['url']];
            }
        }

        return $items;
    }

    /**
     * Render widget image by key as tag <img>.
     */
    public static function renderWidgetImageByKey(
        string $key,
        string $width = '100px',
        string $height = '40px',
        array $options = []
    ): string {
        $model = self::getWidgetImageByKey($key);
        if (null === $model) {
            return '';
        }

        $url = FileDisplayService::resolvePublicUrl($model->base_url, $model->path);
        if (null === $url) {
            return '';
        }

        $defaultOptions = [
            'alt' => (string) ($model->alt_text ?: $model->title ?: $key),
            'style' => 'width: '.$width.'; height: '.$height.';',
            'loading' => 'lazy',
            'decoding' => 'async',
        ];

        return Html::img($url, array_merge($defaultOptions, $options));
    }

    /**
     * Metadata widget image by key.
     */
    public static function getWidgetImageByKey(string $key): ?WidgetImage
    {
        $model = WidgetImage::find()->where(['key' => $key])->one();

        return $model instanceof WidgetImage ? $model : null;
    }

    public static function getSocialLink(?string $url, ?string $platform): ?array
    {
        $url = trim((string) $url);
        if (!filter_var($url, FILTER_VALIDATE_URL)
            || !in_array(strtolower((string) parse_url($url, PHP_URL_SCHEME)), ['http', 'https'], true)) {
            return null;
        }

        $map = [
            'facebook' => 'fab fa-facebook-f',
            'twitter' => 'fab fa-twitter',
            'x' => 'fab fa-twitter',
            'instagram' => 'fab fa-instagram',
            'linkedin' => 'fab fa-linkedin-in',
            'youtube' => 'fab fa-youtube',
            'tiktok' => 'fab fa-tiktok',
            'telegram' => 'fab fa-telegram-plane',
            'whatsapp' => 'fab fa-whatsapp',
        ];

        return ['url' => $url, 'icon' => $map[strtolower((string) $platform)] ?? 'fas fa-link'];
    }
}
