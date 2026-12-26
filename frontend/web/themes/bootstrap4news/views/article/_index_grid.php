<?php

use common\helpers\ContentHelper;
use rmrevin\yii\fontawesome\FAS;
use yii\helpers\Html;

$content = (string) $model->body;
$defaultCoverUrl = Yii::getAlias('@web/themes/bootstrap4news/assets/img/news-350x223-1.jpg');
$articleCover = ContentHelper::resolveCoverUrl(
    $model->thumbnail_base_url ?? null,
    $model->thumbnail_path ?? null,
    $content,
    $defaultCoverUrl
) ?? $defaultCoverUrl;
?>
<?= Html::img($articleCover, ['class' => 'img-fluid w-100 mb-3', 'height' => '200px', 'alt' => $model->title]) ?>

<article class="shadow-sm">
    <div class="bg-white p-3">
        <span class="d-block text-muted text-uppercase small mb-2">
            <?php echo Html::encode($model->category?->title ?? '').' / '
                    .Yii::$app->formatter->format($model->created_at, 'date');
?>
        </span>

        <h2 class="h5 font-weight-bold mb-3">
            <?php echo Html::a(
                Html::encode($model->title),
                $model->getUrl(),
                ['class' => 'text-dark text-decoration-none hover-primary']
            );
?>
        </h2>

        <p class="text-muted">
            <?php echo Html::encode(ContentHelper::excerpt($content)); ?>
            <?php echo Html::a(
                '(Read more)',
                $model->getUrl(),
                ['class' => 'small text-primary']
            );
?>
        </p>

        <hr>

        <ul class="list-inline d-flex justify-content-between mb-0">
            <li class="list-inline-item text-muted small">
                 <?php echo FAS::icon('eye').' '
                         .$model->view_count; ?>
            </li>
            <li class="list-inline-item text-muted small">
                <?php echo FAS::icon('user').' '
                .($model->author ? Html::a(Html::encode($model->author->title), ['/author/view', 'id' => $model->author_id], ['class' => 'small']) : ''); ?>
            </li>
        </ul>
    </div>
</article>
