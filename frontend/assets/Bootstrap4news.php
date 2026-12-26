<?php

namespace frontend\assets;

use common\assets\Html5shiv;
use yii\bootstrap4\BootstrapPluginAsset;
use yii\web\AssetBundle;
use yii\web\YiiAsset;

/**
 * Main frontend application asset bundle.
 */
class Bootstrap4news extends AssetBundle
{
    public $basePath = '@webroot/themes/bootstrap4news/assets';
    public $baseUrl = '@web/themes/bootstrap4news/assets';

    public $css = [
        'https://fonts.googleapis.com/css?family=Montserrat:400,600&display=swap',
        'vendor/fontawesome-free/css/all.min.css',
        'lib/slick/slick.css',
        'lib/slick/slick-theme.css',
        'css/style.css',
    ];

    public $js = [
        'lib/easing/easing.min.js',
        'lib/slick/slick.min.js',
        'js/main.js',
    ];
    public $depends = [
        YiiAsset::class,
        BootstrapPluginAsset::class,
        Html5shiv::class,
    ];
}
