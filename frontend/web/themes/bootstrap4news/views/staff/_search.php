<?php

use frontend\models\search\StaffSearch;
use yii\helpers\Html;

/** @var StaffSearch $model */
?>

<?= Html::beginForm(['/staff/index'], 'get', [
    'class' => 'search-form mb-4',
    'role' => 'search',
    'aria-label' => Yii::t('frontend', 'Staff'),
]) ?>
    <?= Html::activeInput('search', $model, 'title', [
        'aria-label' => Yii::t('frontend', 'Search by name'),
        'placeholder' => Yii::t('frontend', 'Search by name'),
    ]) ?>
    <?= Html::submitButton('<i class="fa fa-search mr-2" aria-hidden="true"></i>'
        . Html::encode(Yii::t('frontend', 'Search'))) ?>
<?= Html::endForm() ?>
<?php if (($model->title !== null && $model->title !== '') || !empty($model->job_title_id)): ?>
    <?= Html::a(Html::encode(Yii::t('frontend', 'Clear filters')), ['/staff/index'], [
        'class' => 'd-inline-block mb-4 small',
    ]) ?>
<?php endif ?>
