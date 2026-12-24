<?php

/**
 * @var yii\data\ActiveDataProvider $dataProvider
 * @var frontend\models\search\DocumentSearch $searchModel
 * @var array $categoryOptions
 */

use common\models\project\Document;
use common\service\FileDisplayService;
use yii\grid\ActionColumn;
use yii\grid\GridView;
use yii\grid\SerialColumn;
use yii\helpers\Html;

$this->title = Yii::t('frontend', 'Documents');
$this->params['breadcrumbs'][] = $this->title;
$this->params['removeContentTopPadding'] = true;
?>

<div class="document-index">
    <h1 class="sr-only"><?= Html::encode($this->title) ?></h1>
    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'layout' => "<div class=\"table-responsive\">{items}</div>\n{summary}\n{pager}",
        'tableOptions' => ['class' => 'table table-striped table-bordered table-hover'],
        'emptyText' => Yii::t('frontend', 'No documents found.'),
        'pager' => ['options' => ['class' => 'pagination'], 'linkOptions' => ['class' => 'page-link'], 'pageCssClass' => 'page-item'],
        'columns' => [
            ['class' => SerialColumn::class],
            [
                'attribute' => 'title',
                'format' => 'raw',
                'value' => static fn (Document $model) => Html::a(
                    Html::encode($model->title),
                    ['/document/view', 'id' => $model->id]
                ),
            ],
            [
                'attribute' => 'category_id',
                'filter' => $categoryOptions,
                'value' => static fn (Document $model) => $model->category?->title,
            ],
            [
                'attribute' => 'size',
                'value' => static fn (Document $model) => FileDisplayService::formatSizeInKbOrMb($model->size),
            ],
            ['attribute' => 'download_count', 'label' => Yii::t('frontend', 'Downloads'), 'format' => 'integer'],
            [
                'class' => ActionColumn::class,
                'header' => Yii::t('frontend', 'Actions'),
                'template' => Html::tag('div', '{view}{download}', [
                    'class' => 'btn-group btn-group-sm',
                    'role' => 'group',
                    'aria-label' => Yii::t('frontend', 'Document actions'),
                ]),
                'buttons' => [
                    'view' => static fn ($url) => Html::a(
                        '<i class="fas fa-eye" aria-hidden="true"></i>',
                        $url,
                        ['class' => 'btn btn-outline-secondary', 'aria-label' => Yii::t('frontend', 'View document')]
                    ),
                    'download' => static fn ($url) => Html::a(
                        '<i class="fas fa-download" aria-hidden="true"></i>',
                        $url,
                        ['class' => 'btn document-download-button', 'aria-label' => Yii::t('frontend', 'Download document')]
                    ),
                ],
            ],
        ],
    ]) ?>
</div>
