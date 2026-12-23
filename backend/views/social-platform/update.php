<?php

/**
 * @var yii\web\View $this
 * @var common\models\project\SocialPlatform $model
 */

$this->title = Yii::t('backend', 'Update {modelClass}: ', [
    'modelClass' => 'Social Platform',
]) . ' ' . $model->title;
$this->params['breadcrumbs'][] = ['label' => Yii::t('backend', 'Social Platforms'), 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->title, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = Yii::t('backend', 'Update');
?>
<div class="social-platform-update">

    <?php echo $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
