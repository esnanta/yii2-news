<?php

use common\models\project\SocialPlatform;
use yii\bootstrap4\ActiveForm;
use yii\helpers\Html;

/**
 * @var yii\web\View $this
 * @var common\models\project\SocialPlatform $model
 * @var yii\bootstrap4\ActiveForm $form
 */
?>

<div class="social-platform-form">
    <?php $form = ActiveForm::begin(); ?>
<?php if (!$model->isNewRecord) {
    echo Html::hiddenInput('verlock', Yii::$app->request->post('verlock', $model->verlock));
} ?>

        <div class="card">
            <div class="card-body">
                <?php echo $form->errorSummary($model); ?>

                <?php echo $form->field($model, 'code')->textInput(['maxlength' => true]); ?>
                <?php echo $form->field($model, 'title')->textInput(['maxlength' => true]); ?>
                <?php echo $form->field($model, 'url')->textInput(['maxlength' => true]); ?>
                <?php echo $form->field($model, 'sequence')->textInput(); ?>

            </div>
            <div class="card-footer">
                <?php echo Html::submitButton(
                    $model->isNewRecord ? Yii::t('backend', 'Create')
                        : Yii::t('backend', 'Update'),
                    ['class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']
                ); ?>
            </div>
        </div>
    <?php ActiveForm::end(); ?>
</div>
