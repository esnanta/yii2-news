<?php

use frontend\models\search\DocumentSearch;
use yii\helpers\Html;

/** @var DocumentSearch $model */
?>

<?= Html::beginForm(['/document/index'], 'get', [
    'class' => 'search-form mb-4',
    'role' => 'search',
    'aria-label' => Yii::t('frontend', 'Search for documents'),
]) ?>
    <?= Html::activeInput('search', $model, 'title', [
        'aria-label' => Yii::t('frontend', 'Document title'),
        'placeholder' => Yii::t('frontend', 'Search for documents...'),
    ]) ?>
    <?= Html::submitButton('<i class="fa fa-search mr-2" aria-hidden="true"></i>' . Html::encode(Yii::t('app', 'Search'))) ?>
<?= Html::endForm() ?>
