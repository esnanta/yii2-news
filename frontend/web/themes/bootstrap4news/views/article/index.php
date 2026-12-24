<?php

/**
 * @var ActiveDataProvider $dataProvider
 * @var frontend\models\search\ArticleSearch $searchModel
 */

use yii\data\ActiveDataProvider;
use yii\helpers\Html;
use yii\widgets\ListView;

$this->title = Yii::t('app', 'Articles');
$this->params['removeContentTopPadding'] = true;
?>

<h1 class="sr-only"><?= Html::encode($this->title) ?></h1>

<?= $this->render('_search', ['model' => $searchModel]) ?>

<?php
echo ListView::widget([
    'dataProvider' => $dataProvider,
    'summary' => '',
    'emptyText' => Html::encode(Yii::t('app', 'No articles found.')),
    'emptyTextOptions' => ['class' => 'col-12 text-muted py-3'],
    'options' => [
        'class' => 'row', // Bootstrap 4 grid row
    ],
    'itemOptions' => [
        'tag' => 'div',
        'class' => 'col-sm-6 mb-4', // Bootstrap 4 columns
    ],
    'pager' => [
        'prevPageLabel' => '<i class="fa fa-angle-left mr-2"></i> Previous', // Bootstrap 4 margin utility
        'nextPageLabel' => 'Next <i class="fa fa-angle-right ml-2"></i>',
        'maxButtonCount' => 10,

        // Surrounding container with Bootstrap 4 navigation classes
        'options' => [
            'tag' => 'nav',
            'class' => 'd-flex justify-content-center', // Bootstrap 4 flex utilities
            'aria-label' => 'Page Navigation',
        ],

        // Wrapping the links in a ul with pagination class
        'linkContainerOptions' => [
            'tag' => 'ul',
            'class' => 'pagination', // Bootstrap 4 pagination class
        ],

        // Each link gets a page-item class
        'linkOptions' => ['class' => 'page-link'], // Bootstrap 4 page link class

        'activePageCssClass' => 'page-item active',
        'disabledPageCssClass' => 'page-link page-item disabled',

        // Customzing CSS class for navigating link
        'pageCssClass' => 'page-item',
        'prevPageCssClass' => 'page-item',
        'nextPageCssClass' => 'page-item',
        'firstPageCssClass' => 'page-first',
        'lastPageCssClass' => 'page-last',
    ],
    'itemView' => '_index_grid', // Your view file for individual items
]);
