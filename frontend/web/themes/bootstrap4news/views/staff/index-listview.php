<?php

use frontend\models\search\StaffSearch;
use yii\data\ActiveDataProvider;
use yii\helpers\Html;
use yii\widgets\ListView;

/**
 * @var ActiveDataProvider $dataProvider
 * @var StaffSearch $searchModel
 */

$this->title = Yii::t('frontend', 'Staff');
$this->params['breadcrumbs'][] = $this->title;
$this->params['removeContentTopPadding'] = true;
?>

<section class="staff-directory">
    <h1 class="sr-only"><?= Html::encode($this->title) ?></h1>
    <?= $this->render('_search', ['model' => $searchModel]) ?>
    <?= ListView::widget([
        'dataProvider' => $dataProvider,
        'layout' => "<div class=\"row\">{items}</div>\n{pager}",
        'emptyText' => Yii::t('frontend', 'No staff members found.'),
        'emptyTextOptions' => ['class' => 'text-muted py-3'],
        'itemOptions' => ['class' => 'col-lg-6 mb-3'],
        'itemView' => '_index_item',
        'pager' => [
            'options' => ['class' => 'pagination'],
            'linkOptions' => ['class' => 'page-link'],
            'pageCssClass' => 'page-item',
        ],
    ]) ?>
</section>
