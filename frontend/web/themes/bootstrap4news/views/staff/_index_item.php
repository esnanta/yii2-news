<?php

use common\models\project\Staff;
use yii\helpers\Html;

/** @var Staff $model */
?>

<article class="media border rounded h-100 p-3">
    <div class="staff-directory-photo mr-3">
        <?= $this->render('_portrait', ['model' => $model]) ?>
    </div>
    <div class="media-body text-break">
        <h2 class="h5 mb-2">
            <?= Html::a(Html::encode($model->title), $model->getViewUrl(), ['class' => 'text-dark']) ?>
        </h2>
        <?php if ($model->jobTitle?->title): ?>
            <p class="mb-1"><?= Html::encode($model->jobTitle->title) ?></p>
        <?php endif ?>
        <?php if ($model->office?->title): ?>
            <p class="small text-muted mb-1"><?= Html::encode($model->office->title) ?></p>
        <?php endif ?>
        <?= Html::a(Html::encode(Yii::t('frontend', 'View profile')), $model->getViewUrl(), ['class' => 'small']) ?>
    </div>
</article>
