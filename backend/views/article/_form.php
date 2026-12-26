<?php

use kartik\datetime\DateTimePicker;
use kartik\widgets\Select2;
use rmrevin\yii\fontawesome\FAS;
use trntv\filekit\widget\Upload;
use yii\bootstrap4\ActiveForm;
use yii\helpers\Html;
use yii\imperavi\Widget;
use yii\web\JsExpression;

/**
 * @var yii\web\View $this
 * @var common\models\project\Article $model
 * @var array $authorOptions
 * @var array $categoryOptions
 * @var array $tagOptions
 * @var array $statusOptions
 * @var array $pinnedOptions
 */
?>

<?php $form = ActiveForm::begin([
    'enableClientValidation' => false,
    'enableAjaxValidation' => true,
]); ?>
<?php if (!$model->isNewRecord) {
    echo Html::hiddenInput('verlock', Yii::$app->request->post('verlock', $model->verlock));
} ?>

    <div class="card">
        <div class="card-body">
            <?php echo $form->errorSummary($model); ?>

            <?php echo $form->field($model, 'title')->textInput(['maxlength' => true]); ?>

            <?php echo $form->field($model, 'category_id')->dropDownList(
                $categoryOptions,
                ['prompt' => '']
            ); ?>

            <?php echo $form->field($model, 'author_id')->widget(Select2::class, [
                'data' => $authorOptions,
                'options' => ['placeholder' => Yii::t('backend', '')],
                'pluginOptions' => [
                    'allowClear' => true,
                ],
            ]); ?>

            <?php echo $form->field($model, 'tagTitles')->widget(Select2::class, [
                'data' => $tagOptions,
                'options' => [
                    'placeholder' => Yii::t('backend', ''),
                    'multiple' => true,
                ],
                'pluginOptions' => [
                    'tags' => true,
                    'tokenSeparators' => [','],
                ],
            ])->hint(Yii::t('backend', 'Press enter or comma to add a new tag.')); ?>

            <?php echo $form->field($model, 'slug')
                ->hint(Yii::t('backend', 'If you leave this field empty, the slug will be generated automatically'))
                ->textInput(['maxlength' => true])
            ; ?>

            <?php echo $form->field($model, 'body')->widget(
                Widget::class,
                [
                    'plugins' => ['fullscreen', 'fontcolor', 'video'],
                    'options' => [
                        'minHeight' => 400,
                        'maxHeight' => 400,
                        'buttonSource' => true,
                        'convertDivs' => false,
                        'removeEmptyTags' => true,
                        'imageUpload' => Yii::$app->urlManager->createUrl(['/article/upload-imperavi', 'id' => $model->isNewRecord ? null : $model->id]),
                    'uploadImageFields' => [Yii::$app->request->csrfParam => Yii::$app->request->csrfToken],
                    ],
                ]
            ); ?>

            <?php echo $form->field($model, 'status')->dropDownList($statusOptions); ?>

            <?php echo $form->field($model, 'is_pinned')->dropDownList($pinnedOptions); ?>

            <?php echo $form->field($model, 'thumbnail')->widget(
                Upload::class,
                [
                    'url' => ['/article/upload-image', 'id' => $model->isNewRecord ? null : $model->id],

                    'maxFileSize' => 500000, // 500 KB,
                    'acceptFileTypes' => new JsExpression('/(\.|\/)(gif|jpe?g|png)$/i'),
                ]
            ); ?>

            <?php echo $form->field($model, 'attachments')->widget(
                Upload::class,
                [
                    'url' => ['/article/upload', 'id' => $model->isNewRecord ? null : $model->id],
                    'sortable' => true,
                    'maxFileSize' => 1000000, // 1 MiB
                    'maxNumberOfFiles' => 2,
                ]
            ); ?>

            <?php echo $form->field($model, 'view')->textInput(['maxlength' => true]); ?>

            <div class="border border-secondary rounded p-1" style="width:320px">
                <?php echo $form->field($model, 'published_at')->widget(
                    DateTimePicker::class,
                    [
                        'type' => DateTimePicker::TYPE_INLINE,
                        'pluginOptions' => [
                            'format' => 'yyyy-mm-dd hh:ii',
                            'showMeridian' => true,
                            'todayBtn' => true,
                        ],
                    ]
                ); ?>
            </div>
        </div>
        <div class="card-footer">
            <?php echo Html::submitButton(
                $model->isNewRecord
                    ? FAS::icon('save').' '.Yii::t('backend', 'Create')
                    : FAS::icon('save').' '.Yii::t('backend', 'Save Changes'),
                ['class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']
            ); ?>
        </div>
    </div>
<?php ActiveForm::end(); ?>
