<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/**
 * @var yii\web\View $this
 * @var common\models\project\AuthorSocialAccount $model
 * @var array $officeOptions
 * @var array $authorOptions
 * @var array $platformOptions
 */

$this->title = $model->id;
$this->params['breadcrumbs'][] = ['label' => Yii::t('backend', 'Author Social Accounts'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="author-social-account-view">
    <div class="card">
        <div class="card-header">
            <?php if ($this->context->canAction('update', $model)) : ?>
                <?php echo Html::a(
                    Yii::t('backend', 'Update'),
                    ['update', 'id' => $model->id],
                    ['class' => 'btn btn-primary']
                ) ?>
            <?php endif; ?>
            <?php if ($this->context->canAction('delete', $model)) : ?>
                <?php echo Html::a(Yii::t('backend', 'Delete'), ['delete', 'id' => $model->id], [
                    'class' => 'btn btn-danger',
                    'data' => [
                        'confirm' => Yii::t('backend', 'Are you sure you want to delete this item?'),
                        'method' => 'post',
                        'params' => ['verlock' => $model->verlock],
                    ],
                ]) ?>
            <?php endif; ?>
        </div>
        <div class="card-body">
            <?php echo DetailView::widget([
                'model' => $model,
                'attributes' => [
                    'id',
                    [
                        'attribute' => 'office_id',
                        'value' => $officeOptions[$model->office_id] ?? '-',
                    ],
                    [
                        'attribute' => 'author_id',
                        'value' => $authorOptions[$model->author_id] ?? '-',
                    ],
                    [
                        'attribute' => 'platform_id',
                        'value' => $platformOptions[$model->platform_id] ?? '-',
                    ],
                    'title',
                    'profile_url:url',
                    'is_primary',
                    'is_visible',
                    'sequence',
                    'description:ntext',
                    'created_at',
                    'updated_at',
                    'created_by',
                    'updated_by',
                    'is_deleted',
                    'deleted_at',
                    'deleted_by',
                    'verlock',
                    'uuid',

                ],
            ]) ?>
        </div>
    </div>
</div>
