<?php

use common\models\project\ArticleCategory;
use rmrevin\yii\fontawesome\FAS;
use yii\bootstrap4\ActiveForm;
use yii\helpers\Html;

/**
 * @var yii\web\View $this
 * @var common\models\project\ArticleCategory $model
 * @var common\models\project\ArticleCategory[] $categories
 */

?>

<?php $formTitle = $model->isNewRecord
    ? Yii::t('backend', 'Create a new category')
    : Yii::t('backend', 'Update category'); ?>

<?php $form = ActiveForm::begin([
    'enableClientValidation' => false,
    'enableAjaxValidation' => true,
]) ?>
<?php if (!$model->isNewRecord) {
    echo Html::hiddenInput('verlock', Yii::$app->request->post('verlock', $model->verlock));
} ?>

    <div class="card card-success">
        <div class="card-header">
            <h3 class="card-title">
                <?php echo $formTitle ?>
            </h3>
        </div>
        <div class="card-body">
            <?php echo $form->errorSummary($model) ?>
            <?php echo $form->field($model, 'parent_id')->dropDownList($categories, ['prompt' => '']) ?>

            <?php echo $form->field($model, 'title')->textInput(['maxlength' => 512]) ?>

            <?php echo $form->field($model, 'slug')
                ->hint(Yii::t('backend', 'If you leave this field empty, the slug will be generated automatically'))
                ->textInput(['maxlength' => 255]) ?>

            <?php echo $form->field($model, 'status')->dropDownList(ArticleCategory::statuses()) ?>
        </div>
        <div class="card-footer">
            <?php echo Html::submitButton(
                $model->isNewRecord
                    ? FAS::icon('save').' '.Yii::t('backend', 'Create')
                    : FAS::icon('save').' '.Yii::t('backend', 'Save Changes'),
                ['class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']
            ) ?>
        </div>
    </div>
<?php ActiveForm::end() ?>
