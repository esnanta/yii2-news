<?php

use common\models\project\Staff;
use frontend\models\search\StaffSearch;
use yii\data\ActiveDataProvider;
use yii\grid\ActionColumn;
use yii\grid\GridView;
use yii\grid\SerialColumn;
use yii\helpers\Html;

/**
 * @var ActiveDataProvider $dataProvider
 * @var StaffSearch $searchModel
 * @var array $jobTitles
 * @var array $offices
 */

$this->title = Yii::t('frontend', 'Staff');
$this->params['breadcrumbs'][] = $this->title;
$this->params['removeContentTopPadding'] = true;
?>

<section class="staff-directory">
    <h1 class="sr-only"><?= Html::encode($this->title) ?></h1>
    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'layout' => "<div class=\"table-responsive\">{items}</div>\n{summary}\n{pager}",
        'tableOptions' => ['class' => 'table table-striped table-bordered table-hover'],
        'emptyText' => Yii::t('frontend', 'No staff members found.'),
        'pager' => [
            'options' => ['class' => 'pagination'],
            'linkOptions' => ['class' => 'page-link'],
            'pageCssClass' => 'page-item',
        ],
        'columns' => [
            ['class' => SerialColumn::class],
            [
                'attribute' => 'title',
                'label' => Yii::t('frontend', 'Name'),
                'filterInputOptions' => ['class' => 'form-control', 'aria-label' => Yii::t('frontend', 'Name')],
                'format' => 'raw',
                'value' => fn (Staff $model) => Html::tag(
                    'div',
                    Html::tag('div', $this->render('_portrait', ['model' => $model]), [
                        'class' => 'staff-table-photo mr-2',
                    ]) . Html::a(Html::encode($model->title), $model->getViewUrl()),
                    ['class' => 'd-flex align-items-center']
                ),
            ],
            [
                'attribute' => 'job_title_id',
                'label' => Yii::t('frontend', 'Job title'),
                'filter' => $jobTitles,
                'filterInputOptions' => ['class' => 'form-control', 'aria-label' => Yii::t('frontend', 'Job title')],
                'enableSorting' => false,
                'value' => static fn (Staff $model) => $model->jobTitle?->title,
            ],
            [
                'attribute' => 'office_id',
                'label' => Yii::t('frontend', 'Office'),
                'filter' => $offices,
                'filterInputOptions' => ['class' => 'form-control', 'aria-label' => Yii::t('frontend', 'Office')],
                'enableSorting' => false,
                'value' => static fn (Staff $model) => $model->office?->title,
            ],
            [
                'class' => ActionColumn::class,
                'template' => '{view}',
                'buttons' => [
                    'view' => static fn ($url) => Html::a(
                        '<i class="fas fa-eye" aria-hidden="true"></i>',
                        $url,
                        ['class' => 'btn btn-sm btn-outline-secondary', 'aria-label' => Yii::t('frontend', 'View profile')]
                    ),
                ],
            ],
        ],
    ]) ?>
</section>
