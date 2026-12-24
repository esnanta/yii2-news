<?php

use common\models\project\Staff;
use yii\helpers\Html;
use yii\widgets\DetailView;

/**
 * @var Staff $model
 * @var array $socialAccounts
 */

$this->title = $model->title;
$this->params['breadcrumbs'][] = ['label' => Yii::t('frontend', 'Staff'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
$this->params['removeContentTopPadding'] = true;
?>

<article class="staff-profile">
    <div class="row">
        <div class="col-5 col-sm-4 col-md-3 mb-3">
            <?= $this->render('_portrait', ['model' => $model]) ?>
        </div>
        <div class="col-12 col-sm-8 col-md-9">
            <h1 class="h2 mb-3"><?= Html::encode($this->title) ?></h1>
            <?php if ($model->jobTitle?->title || $model->office?->title): ?>
                <?= DetailView::widget([
                    'model' => $model,
                    'options' => ['class' => 'table table-sm'],
                    'attributes' => [
                        [
                            'label' => Yii::t('frontend', 'Job title'),
                            'value' => $model->jobTitle?->title,
                            'visible' => !empty($model->jobTitle?->title),
                        ],
                        [
                            'label' => Yii::t('frontend', 'Office'),
                            'value' => $model->office?->title,
                            'visible' => !empty($model->office?->title),
                        ],
                    ],
                ]) ?>
            <?php endif ?>
            <?php if ($model->description): ?>
                <p class="text-break"><?= nl2br(Html::encode($model->description)) ?></p>
            <?php endif ?>
            <?= $this->render('/layouts/_profile-socials', ['accounts' => $socialAccounts]) ?>
            <?= Html::a(
                Html::encode(Yii::t('frontend', 'Back to staff directory')),
                ['/staff/index'],
                ['class' => 'btn btn-outline-secondary']
            ) ?>
        </div>
    </div>
</article>
