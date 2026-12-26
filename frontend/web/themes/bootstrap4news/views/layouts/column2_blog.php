<?php

/**
 * @var string $content
 */

$this->beginContent('@app/views/layouts/main.php');

use yii\helpers\Html;
use common\widgets\bootstrap4news\RecentArticles;
use common\widgets\bootstrap4news\TagCloud;

?>


    <div class="single-news">
        <div class="container">
            <div class="row">
                <div class="col-lg-8">
                    <div class="sn-container">
                        <div class="sn-content<?= !empty($this->params['removeContentTopPadding']) ? ' pt-0' : '' ?>">
                            <?php echo $content; ?>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="sidebar">

                        <?php if (!empty($this->params['archive'])): ?>
                            <div class="sidebar-widget">
                                <h2 class="sw-title"><?= Yii::t('frontend', 'Archive') ?></h2>
                                <ul class="list-unstyled">
                                    <?php foreach ($this->params['archive'] as $month): ?>
                                        <li><?= Html::a(sprintf('%04d-%02d', $month['year'], $month['month']),
                                            ['/article/index', 'ArticleSearch' => ['year' => $month['year'], 'month' => $month['month']]]) ?></li>
                                    <?php endforeach ?>
                                </ul>
                            </div>
                        <?php endif ?>
                        <?php $tags = TagCloud::widget(['title' => 'Tags', 'maxTags' => 10]); ?>
                        <?php if (trim($tags) !== ''): ?>
                            <div class="sidebar-widget">
                                <h2 class="sw-title"><?= Html::encode(Yii::t('app', 'Tags')) ?></h2>
                                <div class="tags"><?= $tags ?></div>
                            </div>
                        <?php endif ?>

                        <?php $recentArticles = RecentArticles::widget(['title' => 'Recent Posts', 'maxData' => 10]); ?>
                        <?php if (trim($recentArticles) !== ''): ?>
                            <div class="sidebar-widget">
                                <h2 class="sw-title"><?= Html::encode(Yii::t('app', 'Recent articles')) ?></h2>
                                <div class="news-list"><?= $recentArticles ?></div>
                            </div>
                        <?php endif ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Single News End-->


<?php $this->endContent(); ?>
