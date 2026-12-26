<?php

use common\models\project\Staff;
use common\service\FileDisplayService;
use yii\helpers\Html;

/** @var Staff $model */
$photoUrl = FileDisplayService::resolvePublicUrl($model->base_url, $model->path);
?>

<div class="staff-portrait rounded bg-light text-muted d-flex align-items-center justify-content-center">
    <?php if ($photoUrl !== null): ?>
        <?= Html::img($photoUrl, ['alt' => $model->title]) ?>
    <?php else: ?>
        <i class="fas fa-user staff-photo-placeholder" aria-hidden="true"></i>
    <?php endif ?>
</div>
