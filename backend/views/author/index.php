<?php

use backend\widgets\ProjectActionColumn;
use kartik\widgets\Select2;
use rmrevin\yii\fontawesome\FAS;
use yii\grid\GridView;
use yii\helpers\Html;

/**
 * @var yii\web\View $this
 * @var backend\models\search\AuthorSearch $searchModel
 * @var yii\data\ActiveDataProvider $dataProvider
 * @var array $officeOptions
 */

$this->title = Yii::t('backend', 'Authors');
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="author-index">
    <div class="card">
        <div class="card-header">
            <?php if ($this->context->canAction('create')) : ?>
                <?php echo Html::a(FAS::icon('user-plus').' '.Yii::t('backend', 'Add New {modelClass}', [
                    'modelClass' => 'Author',
                ]), ['create'], ['class' => 'btn btn-success']); ?>
            <?php endif; ?>
        </div>

        <div class="card-body p-0">
            <?php // echo $this->render('_search', ['model' => $searchModel]);?>

            <?php echo GridView::widget([
                'layout' => "{items}\n{pager}",
                'options' => [
                    'class' => ['gridview', 'table-responsive'],
                ],
                'tableOptions' => [
                    'class' => ['table', 'table-striped', 'table-bordered', 'mb-0', 'table-sm'],
                    'style' => 'width: 100%; table-layout: fixed;',
                ],
                'dataProvider' => $dataProvider,
                'filterModel' => $searchModel,
                'columns' => [
                    [
                        'class' => 'yii\grid\SerialColumn',
                        'options' => ['style' => 'width: 5%'],
                        'contentOptions' => ['style' => 'white-space: nowrap;'],
                    ],
                    [
                        'attribute' => 'office_id',
                        'label' => Yii::t('backend', 'Office'),
                        //'options' => ['style' => 'width: 25%'],
                        'value' => static function ($model) use ($officeOptions) {
                            if (empty($model->office_id)) {
                                return null;
                            }

                            return $officeOptions[$model->office_id] ?? null;
                        },
                        'filter' => Select2::widget([
                            'model' => $searchModel,
                            'attribute' => 'office_id',
                            'data' => $officeOptions,
                            'options' => ['placeholder' => Yii::t('backend', 'Select office')],
                            'pluginOptions' => [
                                'allowClear' => true,
                            ],
                        ]),
                        'contentOptions' => ['style' => 'white-space: normal; word-break: break-word;'],
                    ],
                    [
                        'attribute' => 'title',
                        'options' => ['style' => 'width: 45%'],
                        'contentOptions' => ['style' => 'white-space: normal; word-break: break-word;'],
                    ],
                    [
                        'attribute' => 'phone_number',
                        'options' => ['style' => 'width: 20%'],
                        'contentOptions' => ['style' => 'white-space: nowrap;'],
                    ],
                    [
                        'class' => ProjectActionColumn::class,
                        'options' => ['style' => 'width: 8%'],
                        'contentOptions' => ['style' => 'white-space: nowrap;'],
                    ],
                ],
            ]); ?>

        </div>
        <div class="card-footer">
            <?php echo getDataProviderSummary($dataProvider); ?>
        </div>
    </div>

</div>
