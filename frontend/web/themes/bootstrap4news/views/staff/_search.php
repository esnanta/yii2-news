<?php

use yii\bootstrap4\ActiveForm;
use yii\helpers\ArrayHelper;
use yii\helpers\Html;
?>

<?php $form = ActiveForm::begin(['action' => ['index'], 'method' => 'get', 'options' => ['class' => 'mb-4']]); ?>
<?= $form->field($model, 'job_title_id')->dropDownList(
    ArrayHelper::map($jobTitles, 'id', 'title'),
    ['prompt' => Yii::t('frontend', 'All job titles')]
) ?>
<?= Html::submitButton(Yii::t('frontend', 'Filter'), ['class' => 'btn btn-primary']) ?>
<?php ActiveForm::end(); ?>
