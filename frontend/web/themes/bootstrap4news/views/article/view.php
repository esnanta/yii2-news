<?php


use common\helpers\ContentHelper;
use common\models\project\Article;
use common\service\LayoutService;
use rmrevin\yii\fontawesome\FAS;
use yii\helpers\Html;

/**
 * @var yii\web\View $this
 * @var Article $model
 */
$this->title = $model->title;
$this->params['breadcrumbs'][] = ['label' => 'Articles', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;


$defaultCoverUrl = Yii::getAlias('@web/themes/bootstrap4news/assets/img/news-350x223-1.jpg');
$articleCover = ContentHelper::resolveCoverUrl(
    $model->thumbnail_base_url ?? null,
    $model->thumbnail_path ?? null,
    $model->body,
    $defaultCoverUrl
) ?? $defaultCoverUrl;
$newContent = ContentHelper::normalizeHtml(
    \yii\helpers\HtmlPurifier::process((string) $model->body),
    ['img' => 'img-fluid', 'blockquote' => 'blockquote']
);
$authorLink = $model->author ? Html::a(
    Html::encode($model->author->title),
    ['/author/view', 'id' => $model->author_id],
    ['class' => 'text-dark font-weight-bold']
) : '—';

$articleUrl = $model->getUrl();
if (0 !== strpos($articleUrl, 'http://') && 0 !== strpos($articleUrl, 'https://')) {
    if ('/' !== substr($articleUrl, 0, 1)) {
        $articleUrl = '/'.$articleUrl;
    }
    $articleUrl = Yii::$app->request->hostInfo.$articleUrl;
}

$metaImageUrl = (string) $articleCover;
if ('' !== $metaImageUrl
    && !str_starts_with($metaImageUrl, 'http://')
    && !str_starts_with($metaImageUrl, 'https://')
    && !str_starts_with($metaImageUrl, '//')
    && !str_starts_with($metaImageUrl, 'data:')
) {
    if (!str_starts_with($metaImageUrl, '/')) {
        $metaImageUrl = '/'.$metaImageUrl;
    }
    $metaImageUrl = Yii::$app->request->hostInfo.$metaImageUrl;
}

$articleDescription = trim((string) ($model->description ?? ''));
if ('' === $articleDescription) {
    $articleDescription = ContentHelper::excerpt((string) $model->body, 160);
}
if ('' === $articleDescription) {
    $articleDescription = trim(LayoutService::getDescription());
}

$updatedAtRaw = $model->updated_at ?? null;
$updatedAtTimestamp = is_numeric($updatedAtRaw)
    ? (int) $updatedAtRaw
    : strtotime((string) $updatedAtRaw);
$updatedAtIso = false !== $updatedAtTimestamp ? date('c', $updatedAtTimestamp) : date('c');

$this->params['newsMetaTags'] = [
    'meta_author' => ['name' => 'author', 'content' => $model->author?->title ?? '—'],
    'meta_description' => ['name' => 'description', 'content' => $articleDescription],
    'meta_keywords' => ['name' => 'keywords', 'content' => implode(', ', array_column($tags ?? [], 'title'))],
    'og_site_name' => ['property' => 'og:site_name', 'content' => Yii::$app->name],
    'og_title' => ['property' => 'og:title', 'content' => (string) $model->title],
    'og_description' => ['property' => 'og:description', 'content' => $articleDescription],
    'og_type' => ['property' => 'og:type', 'content' => 'article'],
    'og_image' => ['property' => 'og:image', 'content' => $metaImageUrl],
    'og_url' => ['property' => 'og:url', 'content' => $articleUrl],
    'og_updated_time' => ['property' => 'og:updated_time', 'content' => $updatedAtIso],
    'twitter_title' => ['name' => 'twitter:title', 'content' => (string) $model->title],
    'twitter_description' => ['name' => 'twitter:description', 'content' => $articleDescription],
    'twitter_card' => ['name' => 'twitter:card', 'content' => 'summary_large_image'],
    'twitter_image' => ['name' => 'twitter:image', 'content' => $metaImageUrl],
    'twitter_url' => ['name' => 'twitter:url', 'content' => $articleUrl],
    'googleplus_name' => ['itemprop' => 'name', 'content' => (string) $model->title],
    'googleplus_description' => ['itemprop' => 'description', 'content' => $articleDescription],
    'googleplus_image' => ['itemprop' => 'image', 'content' => $metaImageUrl],
];
?>

<div class="sn-container">
    <div class="sn-img">
        <?php echo Html::img($articleCover, ['class' => 'img-fluid w-100 mb-3']); ?>
    </div>
    <div class="sn-content">
        <h1 class="sn-title"><?php echo Html::encode($model->title); ?></h1>
        <ul class="list-inline text-muted">
            <li class="list-inline-item">
                <?php echo Yii::$app->formatter->format($model->created_at, 'date'); ?>
            </li>
            <li class="list-inline-item mx-2">/</li>
            <li class="list-inline-item">
                <?php echo Html::encode($model->category?->title ?? ''); ?>
            </li>
            <li class="list-inline-item mx-2">/</li>
            <li class="list-inline-item">
                <?= $authorLink ?>
            </li>

            <li class="list-inline-item float-right">
                <i class="fas fa-eye mr-1"></i> <?php echo (int) ($viewCount ?? $model->view_count); ?>
            </li>
        </ul>

        <div class="mb-3">
            <?= Html::a('<i class="fab fa-facebook-f" aria-hidden="true"></i> Facebook',
                'https://www.facebook.com/sharer/sharer.php?u=' . rawurlencode($articleUrl),
                ['class' => 'btn btn-sm btn-primary', 'rel' => 'noopener', 'target' => '_blank']) ?>
            <?= Html::a('<i class="fab fa-twitter" aria-hidden="true"></i> Twitter',
                'https://twitter.com/intent/tweet?url=' . rawurlencode($articleUrl),
                ['class' => 'btn btn-sm btn-info', 'rel' => 'noopener', 'target' => '_blank']) ?>
        </div>

        <hr class="my-3">

        <?php echo $newContent; ?>

        <hr class="my-3">

        <div class="mb-4">
            <strong class="mr-2"> <?php echo FAS::icon('user').' by: '; ?> </strong>
            <?= $authorLink ?>

            <h6 class="text-muted float-right float-end">
                <strong class="mr-2">Tags:</strong>
                <?php
                $styleClass = 'badge badge-primary mr-2';
                $tagLinks = [];
                foreach ($tags ?? [] as $tagModel) {
                    $tagLinks[] = Html::a(
                        Html::encode($tagModel->title),
                        ['article/index', 'tag' => !empty($tagModel->slug) ? $tagModel->slug : $tagModel->title],
                        ['class' => $styleClass]
                    );
                }

                echo implode(' ', $tagLinks);
                ?>
            </h6>
        </div>

        <hr class="my-3">

        <?php if ($model->articleAttachments): ?>
            <h2 class="h5"><?= Yii::t('frontend', 'Attachments') ?></h2>
            <ul>
                <?php foreach ($model->articleAttachments as $attachment): ?>
                    <li><?= Html::a(Html::encode($attachment->name ?: basename($attachment->path)),
                        ['/article/attachment-download', 'id' => $attachment->id]) ?></li>
                <?php endforeach ?>
            </ul>
        <?php endif ?>
        <?php if (!empty($relatedArticles)): ?>
            <h2 class="h5"><?= Yii::t('frontend', 'Related articles') ?></h2>
            <ul>
                <?php foreach ($relatedArticles as $related): ?>
                    <li><?= Html::a(Html::encode($related->title), $related->getUrl()) ?></li>
                <?php endforeach ?>
            </ul>
        <?php endif ?>
    </div>
</div>
