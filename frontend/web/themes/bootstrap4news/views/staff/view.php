<?php

use common\service\FileDisplayService;
use yii\helpers\Html;

/**
 * @var yii\web\View $this
 * @var common\models\project\Staff $model
 * @var yii\data\ActiveDataProvider $dataProviderSocial
 */
$this->title = $model->title;
$this->params['breadcrumbs'][] = ['label' => 'Staff', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<?php
$img = Html::img((FileDisplayService::resolvePublicUrl($model->base_url, $model->path) ?? Yii::getAlias('@web/themes/bootstrap4news/assets/img/news-350x223-1.jpg')), [
    'class' => 'img-fluid rounded-circle',
]);
?>

<div class="container mt-4">

    <div class="row">
        <!-- Profile Image -->
        <div class="col-md-3 text-center mb-4">
            <div class="card">
                <div class="card-body">
                    <?php echo $img; ?>
                </div>
            </div>
        </div>

        <!-- Profile Details -->
        <div class="col-md-9">
            <div class="d-flex align-items-center mb-2">
                <h2 class="font-weight-bold mr-2 h5"><?php echo Html::encode($model->title); ?></h2>
                <?= $this->render('/layouts/_profile-socials', ['accounts' => $dataProviderSocial->getModels()]) ?>
            </div>

            <ul class="list-inline text-muted small mb-3">
                <li class="list-inline-item">
                    <i class="fa fa-briefcase mr-1"></i>
                    <?php echo !empty($model->job_title_id) ? $model->jobTitle->title : 'Not Set'; ?>
                </li>
                <li class="list-inline-item">
                    <i class="fa fa-map-marker-alt mr-1"></i><?php echo Html::encode($model->address ?? '-'); ?>
                </li>
                <li class="list-inline-item">
                    <i class="fa fa-phone-alt mr-1"></i><?php echo Html::encode($model->phone_number ?? '-'); ?>
                </li>
            </ul>

            <p class="lead"><?php echo Html::encode($model->description ?? 'No description provided.'); ?></p>

        </div>
    </div>
</div>
