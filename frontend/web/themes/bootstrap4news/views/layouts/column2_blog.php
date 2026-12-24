<?php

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
                        <div class="sn-content">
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
                        <div class="sidebar-widget">
                            <h2 class="sw-title">Tags Cloud</h2>
                            <div class="tags">
                                <?php echo TagCloud::widget([
                                    'title' => 'Tags',
                                    'maxTags' => 10,
                                ]);
?>
                            </div>
                        </div>

                        <div class="sidebar-widget">

                            <h2 class="sw-title">In This Category</h2>
                            <div class="news-list">
                                <?php echo RecentArticles::widget([
                                    'title' => 'Recent Posts',
                                    'maxData' => 10,
                                ]);
?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Single News End-->


<?php $this->endContent(); ?>
