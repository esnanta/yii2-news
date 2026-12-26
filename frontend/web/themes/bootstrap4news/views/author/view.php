<?php

use common\service\FileDisplayService;
use yii\helpers\Html;
use yii\widgets\ListView;

/**
 * @var yii\web\View $this
 * @var common\models\project\Author $model
 */

$this->title = $model->title;
$this->params['breadcrumbs'][] = ['label' => 'Authors', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;

?>

<div class="row">


    <!-- Profile Sidebar -->
    <div class="col-lg-3 mb-4">
        <!-- User Image -->
        <div class="card border">
            <figure class="figure">
                <?= Html::img((FileDisplayService::resolvePublicUrl($model->base_url, $model->path) ?? Yii::getAlias('@web/themes/bootstrap4news/assets/img/news-350x223-1.jpg')), ['class' => 'img-fluid w-100 rounded', 'alt' => 'alt image']); ?>
            </figure>

            <!-- Figure Caption -->
            <figcaption class="figure-caption text-center">
                <span class="badge badge-primary"><?= Html::encode($model->title); ?></span>
            </figcaption>
        </div>
        <?= $this->render('/layouts/_profile-socials', ['accounts' => $model->authorSocialAccounts]) ?>
        <!-- End User Image -->

        <!-- Sidebar Navigation -->
        <div class="list-group mt-3">
            <?php
            $activeCategory = ($categoryTitle == "All") ? 'active' : '';
            $linkTextStyle = ($categoryTitle == "All") ? '<span class="text-white">All</span>' : 'All';
            ?>

            <!-- Overall -->
            <span class="list-group-item <?= $activeCategory; ?>">
            <span><i class="icon-home mr-2"></i>
                <?= Html::a($linkTextStyle, Yii::$app->getUrlManager()->createUrl([
                    'author/view',
                    'id' => $model->id,
                    'title' => $model->title,
                    'cat' => null
                ])); ?>
            </span>
        </span>
            <!-- End Overall -->

            <?php
            foreach ($categories as $i => $categoryModel) {
                if ((int) ($categoryCounts[$categoryModel->id]['total'] ?? 0) > 0) {
                    $activeCategory = ($categoryTitle == $categoryModel->title) ? 'active' : '';
                    $linkTextStyle = ($categoryTitle == $categoryModel->title) ? '<span class="text-white">' . Html::encode($categoryModel->title) . '</span>' : Html::encode($categoryModel->title);
                    $badgeColor = ($categoryTitle == $categoryModel->title) ? 'badge-primary' : 'badge-secondary';
                    ?>
                    <span class="list-group-item <?= $activeCategory; ?>">
                    <span>
                        <i class="icon-layers mr-2"></i>
                        <?= Html::a($linkTextStyle, Yii::$app->getUrlManager()->createUrl([
                            'author/view',
                            'id' => $model->id,
                            'title' => $model->title,
                            'cat' => $categoryModel->id
                        ])); ?>
                    </span>
                    <span class="badge <?= $badgeColor; ?> float-right"><?= (int) ($categoryCounts[$categoryModel->id]['total'] ?? 0); ?></span>
                </span>
                    <?php
                }
            }
            ?>
        </div>
        <!-- End Sidebar Navigation -->

    </div>
    <!-- End Profile Sidebar -->

    <!-- Timeline Content -->
    <div class="col-lg-9 mb-4">

        <div class="card border-0 mb-4">
            <!-- Panel Header -->
            <div class="card-header bg-light d-flex align-items-center justify-content-between">
                <h3 class="h6 mb-0">
                    <i class="icon-briefcase mr-2"></i> Posting <?= Html::encode($categoryTitle) ?>
                </h3>
            </div>

            <?=
            ListView::widget([
                'dataProvider' => $blogProvider,
                'summary' => false,
                'emptyText' => '',
                'options' => [
                    'tag' => 'div',
                    'class' => 'timeline',
                ],

                'itemOptions' => [
                    'tag' => 'span',
                    'class' => 'timeline-item text-center text-md-left mb-4',
                ],

                'pager' => [
                    'prevPageLabel' => '<i class="fa fa-angle-left mr-2"></i> Previous',
                    'nextPageLabel' => 'Next <i class="fa fa-angle-right ml-2"></i>',
                    'maxButtonCount' => 10,

                    // Pager container options using Bootstrap 4 flex utilities
                    'options' => [
                        'tag' => 'nav',
                        'class' => 'd-flex justify-content-center', // Centered pager
                        'aria-label' => 'Page Navigation'
                    ],

                    // Pager list container, adding the pagination class for Bootstrap
                    'linkContainerOptions' => [
                        'class' => 'pagination', // Bootstrap 4 pagination class
                    ],

                    // Applying Bootstrap classes for page links
                    'linkOptions' => ['class' => 'page-link'],

                    // Adding 'page-item' to each page element
                    'pageCssClass' => 'page-item',
                    'activePageCssClass' => 'page-item active',
                    'disabledPageCssClass' => 'page-item disabled',

                    // Customizing the CSS classes for navigating links
                    'prevPageCssClass' => 'page-item',
                    'nextPageCssClass' => 'page-item',
                    'firstPageCssClass' => 'page-item',
                    'lastPageCssClass' => 'page-item',
                ],

                'itemView' => '_view_timeline', // Your view file for individual items
            ]);
            ?>

        </div>

    </div>
    <!-- End Timeline Content -->
</div>
