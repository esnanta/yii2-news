<?php

use yii\helpers\Html;
use yii\bootstrap4\ActiveForm;

/**
 * @var yii\web\View $this
 * @var common\models\project\Office $model
 * @var yii\bootstrap4\ActiveForm $form
 */
?>

<div class="office-form">
    <?php $form = ActiveForm::begin(); ?>
<?php if (!$model->isNewRecord) {
    echo Html::hiddenInput('verlock', Yii::$app->request->post('verlock', $model->verlock));
} ?>

        <div class="card">
            <div class="card-body">
                <?php echo $form->errorSummary($model); ?>

                <?php echo $form->field($model, 'unique_id')->textInput(['maxlength' => true]) ?>
                <?php echo $form->field($model, 'title')->textInput(['maxlength' => true]) ?>
                <?php echo $form->field($model, 'phone_number')->textInput(['maxlength' => true]) ?>
                <?php echo $form->field($model, 'fax_number')->textInput(['maxlength' => true]) ?>
                <?php echo $form->field($model, 'email')->textInput(['maxlength' => true]) ?>
                <?php echo $form->field($model, 'web')->textInput(['maxlength' => true]) ?>
                <?php echo $form->field($model, 'address')->textInput(['maxlength' => true]) ?>
                <?php echo $form->field($model, 'latitude')->textInput(['maxlength' => true]) ?>
                <?php echo $form->field($model, 'longitude')->textInput(['maxlength' => true]) ?>
                <?php echo $form->field($model, 'description')->textarea(['rows' => 6]) ?>

            </div>
            <div class="card-footer">
                <?php echo Html::submitButton($model->isNewRecord ? Yii::t('backend', 'Create') : Yii::t('backend', 'Update'), ['class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
            </div>
        </div>
    <?php ActiveForm::end(); ?>
</div>
