<?php

use backend\widgets\ProjectActionColumn;
use yii\grid\GridView;
use yii\helpers\Html;

/**
 * @var yii\web\View $this
 * @var backend\models\search\WidgetImageSearch $searchModel
 * @var yii\data\ActiveDataProvider $dataProvider
 * @var common\models\project\WidgetImage $model
 */

$this->title = Yii::t('backend', 'Widget Images');
$this->params['breadcrumbs'][] = $this->title;
?>

<?php if ($this->context->canAction('create')) {
    echo $this->render('_form', [
        'model' => $model,
    ]);
} ?>

<div class="card">
    <div class="card-body p-0">
        <?php echo GridView::widget([
            'dataProvider' => $dataProvider,
            'filterModel' => $searchModel,
            'layout' => "{items}\n{pager}",
            'options' => [
                'class' => ['gridview', 'table-responsive'],
            ],
            'tableOptions' => [
                'class' => ['table', 'text-nowrap', 'table-striped', 'table-bordered', 'mb-0'],
            ],
            'columns' => [
                [
                    'attribute' => 'id',
                    'options' => ['style' => 'width: 5%'],
                ],
                [
                    'attribute' => 'key',
                    'options' => ['style' => 'width: 20%'],
                ],
                [
                    'label' => Yii::t('backend', 'Preview'),
                    'format' => 'raw',
                    'options' => ['style' => 'width: 90px'],
                    'value' => static function ($model) {
                        $url = null;
                        if ($model->base_url && $model->path) {
                            $url = rtrim($model->base_url, '/') . '/' . ltrim($model->path, '/');
                        }

                        if (!$url) {
                            return Html::tag('span', Yii::t('backend', 'No image'), ['class' => 'text-muted']);
                        }

                        $alt = $model->alt_text ?: ($model->title ?: $model->key);
                        $style = 'width:56px;height:56px;object-fit:cover;'
                            . 'border-radius:4px;border:1px solid #dee2e6;';

                        return Html::img($url, [
                            'alt' => $alt,
                            'style' => $style,
                        ]);
                    },
                ],
                [
                    'attribute' => 'title',
                    'value' => function ($model) {
                        $label = $model->title ?: $model->key;

                        return Yii::$app->controller->canAction('update', $model)
                            ? Html::a($label, ['update', 'id' => $model->id])
                            : $label;
                    },
                    'format' => 'raw',
                ],
                [
                    'attribute' => 'mime_type',
                    'options' => ['style' => 'width: 12%'],
                ],
                [
                    'class' => ProjectActionColumn::class,
                    'options' => ['style' => 'width: 5%'],
                    'template' => '{update} {delete}',
                ],
            ],
        ]); ?>
    </div>
    <div class="card-footer">
        <?php echo getDataProviderSummary($dataProvider); ?>
    </div>
</div>

