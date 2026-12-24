<?php

use frontend\models\search\ArticleSearch;
use yii\helpers\Html;

/** @var ArticleSearch $model */
?>

<?= Html::beginForm(['/article/index'], 'get', [
    'class' => 'article-search mb-4',
    'role' => 'search',
    'aria-label' => Yii::t('app', 'Search articles by title'),
]) ?>
    <?= Html::activeInput('search', $model, 'title', [
        'aria-label' => Yii::t('app', 'Article title'),
        'placeholder' => Yii::t('app', 'Search by title'),
    ]) ?>
    <?= Html::submitButton('<i class="fa fa-search mr-2" aria-hidden="true"></i>' . Html::encode(Yii::t('app', 'Search'))) ?>
<?= Html::endForm() ?>
