<?php

use common\models\project\Staff;
use trntv\filekit\widget\Upload;
use yii\bootstrap4\ActiveForm;
use yii\helpers\Html;
use yii\web\JsExpression;

/**
 * @var yii\web\View $this
 * @var common\models\project\Staff $model
 * @var array $officeOptions
 * @var array $jobTitleOptions
 * @var yii\bootstrap4\ActiveForm $form
 */
?>

<div class="staff-form">
    <?php $form = ActiveForm::begin(); ?>
<?php if (!$model->isNewRecord) {
    echo Html::hiddenInput('verlock', Yii::$app->request->post('verlock', $model->verlock));
} ?>

        <div class="card">
            <div class="card-body">
                <?php echo $form->errorSummary($model); ?>

                <?php echo $form->field($model, 'office_id')->dropDownList(
                    $officeOptions,
                    ['prompt' => Yii::t('backend', '')]
                ); ?>
                <?php echo $form->field($model, 'job_title_id')->dropDownList(
                    $jobTitleOptions,
                    ['prompt' => Yii::t('backend', '')]
                ); ?>
                <?php echo $form->field($model, 'title')->textInput(['maxlength' => true]); ?>
                <?php echo $form->field($model, 'initial')->textInput(['maxlength' => true]); ?>
                <?php echo $form->field($model, 'identity_number')->textInput(['maxlength' => true]); ?>
                <?php echo $form->field($model, 'phone_number')->textInput(['maxlength' => true]); ?>
                <?php echo $form->field($model, 'email')->textInput(['maxlength' => true]); ?>
                <?php echo $form->field($model, 'gender')->dropDownList(
                    Staff::genders(),
                    ['prompt' => Yii::t('backend', '')]
                ); ?>
                <?php echo $form->field($model, 'status')->dropDownList(
                    Staff::statuses(),
                    ['prompt' => Yii::t('backend', '')]
                ); ?>
                <?php echo $form->field($model, 'address')->textarea(['rows' => 6]); ?>
                <?php echo $form->field($model, 'description')->textarea(['rows' => 6]); ?>
                <?php echo $form->field($model, 'image')->widget(Upload::class, [
                    'url' => ['/staff/upload-image', 'id' => $model->isNewRecord ? null : $model->id],

                    'maxFileSize' => 5000000,
                    'acceptFileTypes' => new JsExpression('/(\.|\/)(gif|jpe?g|png)$/i'),
                ]); ?>

            </div>
            <div class="card-footer">
                <?php echo Html::submitButton(
                    $model->isNewRecord
                        ? Yii::t('backend', 'Create')
                        : Yii::t('backend', 'Update'),
                    ['class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']
                ); ?>
            </div>
        </div>
    <?php ActiveForm::end(); ?>
</div>
