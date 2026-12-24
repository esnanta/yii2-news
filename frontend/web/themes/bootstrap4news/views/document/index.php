<?php

use common\models\project\Document;
use yii\grid\GridView;
use yii\grid\SerialColumn;
use yii\helpers\Html;

$this->title = Yii::t('frontend', 'Documents');
$this->params['breadcrumbs'][] = $this->title;
$this->params['removeContentTopPadding'] = true;
?>

<div class="document-index">
    <h1 class="sr-only"><?= Html::encode($this->title) ?></h1>
    <?= $this->render('_search', ['model' => $searchModel]) ?>
    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'layout' => "<div class=\"table-responsive\">{items}</div>\n{pager}",
        'tableOptions' => ['class' => 'table table-striped table-hover'],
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
            ['attribute' => 'category_id', 'value' => static fn (Document $model) => $model->category?->title],
            ['attribute' => 'size', 'format' => 'shortSize'],
            ['attribute' => 'download_count', 'format' => 'integer'],
            [
                'header' => Yii::t('frontend', 'Actions'),
                'format' => 'raw',
                'value' => static fn (Document $model) => Html::a(
                    '<i class="fas fa-eye" aria-hidden="true"></i>',
                    ['/document/view', 'id' => $model->id],
                    ['class' => 'btn btn-sm btn-outline-secondary mr-1', 'aria-label' => Yii::t('frontend', 'View document')]
                ) . Html::a(
                    '<i class="fas fa-download" aria-hidden="true"></i>',
                    ['/document/download', 'id' => $model->id],
                    ['class' => 'btn btn-sm btn-outline-primary', 'aria-label' => Yii::t('frontend', 'Download document')]
                ),
            ],
        ],
    ]) ?>
</div>
