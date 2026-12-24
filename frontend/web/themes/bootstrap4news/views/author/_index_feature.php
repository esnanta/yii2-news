<?php

use common\service\FileDisplayService;
use yii\helpers\Html;

$profile = ['/author/view', 'id' => $model->id];
?>
<div class="card h-100 text-center">
    <div class="card-body">
        <?= Html::a(Html::img((FileDisplayService::resolvePublicUrl($model->base_url, $model->path) ?? Yii::getAlias('@web/themes/bootstrap4news/assets/img/news-350x223-1.jpg')), ['class' => 'img-fluid rounded-circle mb-3', 'alt' => $model->title]), $profile) ?>
        <h4 class="h6"><?= Html::a(Html::encode($model->title), $profile, ['class' => 'text-dark']) ?></h4>
        <?= $this->render('/layouts/_profile-socials', ['accounts' => $model->authorSocialAccounts]) ?>
        <?= Html::a('<i class="fa fa-angle-double-right"></i> See Profile', $profile, ['class' => 'text-muted small']) ?>
    </div>
</div>
