<?php
/**
 * @var Office              $office
 * @var OfficeSocialAccount $officeSocialAccount
 * @var string              $logo1Image
 * @var string              $logo2Image
 * @var array               $publishedPages
 */

use common\models\project\Office;
use common\models\project\OfficeSocialAccount;
use rmrevin\yii\fontawesome\FAS;
use yii\bootstrap4\Nav;
use yii\helpers\Html;

$backendBaseUrl = rtrim(Yii::getAlias('@backendUrl'), '/');
$backendDashboardUrl = $backendBaseUrl.'/timeline-event/index';
$currentRoute = '/'.Yii::$app->controller->getRoute();
$currentSlug = Yii::$app->request->get('slug');
$currentCategoryId = Yii::$app->request->get('cat');
$menuLinkClass = 'g-color-secondary-dark-v1 g-color-primary--hover g-text-underline--none--hover g-py-5 g-px-20';

$menuItems = [
    [
        'label' => Yii::t('app', 'Home'),
        'url' => ['/site/index'],
        'active' => '/site/index' === $currentRoute,
    ],
    [
        'label' => Yii::t('app', 'Article'),
        'url' => ['/article/index'],
        'active' => '/article/index' === $currentRoute && empty($currentCategoryId),
    ],
    [
        'label' => Yii::t('app', 'Document'),
        'url' => ['/document/index'],
        'active' => '/document/index' === $currentRoute,
    ],
    [
        'label' => Yii::t('app', 'Staff'),
        'url' => ['/staff/index'],
        'active' => '/staff/index' === $currentRoute,
    ],
];

foreach ($publishedPages as $page) {
    $menuItems[] = [
        'label' => $page['title'],
        'url' => ['/page/view', 'slug' => $page['slug']],
        'active' => '/page/view' === $currentRoute && $page['slug'] === $currentSlug,
    ];
}

if (!empty($categories)) {
    $categoryItems = array_map(static function ($categoryModel) use ($currentRoute, $currentCategoryId) {
        $categoryId = (string) $categoryModel->id;
        $requestedCategoryId = is_scalar($currentCategoryId) ? (string) $currentCategoryId : null;

        return [
            'label' => $categoryModel->title,
            'url' => ['/article/index', 'cat' => $categoryModel->id, 'title' => $categoryModel->title],
            'active' => '/article/index' === $currentRoute && $requestedCategoryId === $categoryId,
        ];
    }, $categories);

    $menuItems[] = [
        'label' => Yii::t('app', 'Category'),
        'items' => $categoryItems,
        'active' => in_array(true, array_column($categoryItems, 'active'), true),
    ];
}

?>

<!-- Top Bar Start -->
<div class="top-bar">
    <div class="container">
        <div class="row">
            <div class="col-md-6">
                <div class="tb-contact">
                    <p><i class="fas fa-envelope"></i><?php echo Html::encode($office?->email ?? ''); ?></p>
                    <p><i class="fas fa-phone-alt"></i><?php echo Html::encode($office?->phone_number ?? ''); ?></p>
                </div>
            </div>
            <div class="col-md-6">
                <div class="tb-menu">
                <?php
                if (Yii::$app->user->getIsGuest()) {
                    echo '<li>';
                    echo Html::a(Yii::t('frontend', 'Sign in'), ['/user/sign-in/login'], ['class' => $menuLinkClass]);
                    echo Html::a(FAS::icon('user'), $backendBaseUrl . '/sign-in/login', [
                        'class' => $menuLinkClass,
                        'aria-label' => Yii::t('frontend', 'Admin sign in'),
                    ]);
                    echo '</li>';
                } else {
                    $signOut = Html::a(
                        FAS::icon('sign-out-alt').' Sign Out',
                        ['/user/sign-in/logout'],
                        [
                            'data-method' => 'POST',
                            'data-confirm' => Yii::t('app', 'Are you sure you want to sign out?'),
                            'class' => $menuLinkClass,
                        ]
                    );
                    if (Yii::$app->user->can(\common\models\User::ROLE_ADMINISTRATOR)) {
                        echo '<li>';
                        $admin = Html::a(
                            FAS::icon('user').' Admin',
                            $backendDashboardUrl,
                            ['class' => $menuLinkClass]
                        );
                        echo $admin.' | '.$signOut;
                        echo '</li>';
                    } else {
                        echo '<li>';
                        echo Html::a(Yii::t('frontend', 'Profile'), ['/user/default/index']) . ' | ' . $signOut;
                        echo '</li>';
                    }
                }
?>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Top Bar Start -->

<!-- Brand Start -->
<div class="brand">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-3 col-md-4">
                <div class="b-logo">
                    <?php echo Html::a($logo1Image, ['/site/index']); ?>
                </div>
            </div>
            <div class="col-lg-6 col-md-4">
                <div class="b-ads">
                    <?php echo Html::a($logo2Image, ['/site/index']); ?>
                </div>
            </div>
            <div class="col-lg-3 col-md-4">
                <div class="b-search">
                    <form class="article-search" role="search" aria-label="<?= Html::encode(Yii::t('app', 'Site search')) ?>"
                          action="<?= Html::encode(\yii\helpers\Url::to(['/article/index'])) ?>" method="get"
                          onsubmit="return executeQuery();">
                        <input id="gsc-i-id1" name="ArticleSearch[title]" type="search" required
                               aria-label="<?= Html::encode(Yii::t('app', 'Search articles')) ?>"
                               placeholder="<?= Html::encode(Yii::t('app', 'Search articles')) ?>">
                        <button type="submit" aria-label="<?= Html::encode(Yii::t('app', 'Search')) ?>">
                            <i class="fa fa-search" aria-hidden="true"></i>
                        </button>
                    </form>
                </div>
                <div id="gsc-search-box-id" style="display:none">
                    <div class="gcse-search"></div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Brand End -->

<!-- Nav Bar Start -->
<div class="nav-bar">
    <div class="container">
        <nav class="navbar navbar-expand-md bg-dark navbar-dark">
            <a href="#" class="navbar-brand">MENU</a>
            <button type="button" class="navbar-toggler" data-toggle="collapse" data-target="#navbarCollapse">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse justify-content-between" id="navbarCollapse">
                <div class="mr-auto">
                    <?php echo Nav::widget([
        'options' => [
            'class' => [
                'navbar-nav', 'mr-auto',
            ],
        ],
        'items' => $menuItems,
    ]); ?>

                </div>
                <div class="social ml-auto">
                    <?php foreach ($officeSocialAccount as $officeSocialAccountItem) {  ?>
                        <a href="<?php echo Html::encode($officeSocialAccountItem->description); ?>">
                            <i class="<?php echo Html::encode($officeSocialAccountItem->title); ?>"></i>
                        </a>
                    <?php } ?>
                </div>
            </div>
        </nav>
    </div>
</div>
<!-- Nav Bar End -->

<script>
    function executeQuery() {
        var input = document.getElementById('gsc-i-id1');
        if (!window.google || !google.search || !google.search.cse) {
            return true;
        }
        var element = google.search.cse.element.getElement('gsc-search-box-id');
        if (!element) {
            return true;
        }
        if (input.value === '') {
            return false;
        }
        element.execute(input.value);
        return false;
    }
</script>
