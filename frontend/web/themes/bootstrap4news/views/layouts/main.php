<?php
/**
 * @var View   $this
 * @var string $content
 */

use common\helpers\MetaHelper;
use common\service\LayoutService;
use frontend\assets\Bootstrap4news;
use yii\helpers\Html;
use yii\web\View;

$appName = trim(LayoutService::getAppName());
if ('' !== $appName) {
    Yii::$app->name = $appName;
}

if (empty($this->title)) {
    $this->title = Yii::$app->name;
}

MetaHelper::registerMetaTags($this);

$layoutData = LayoutService::getLayoutData('200px', '60px', '500px', '90px');
$office = $layoutData['office'];
$categories = $layoutData['categories'];
$officeSocialAccount = $layoutData['officeSocialAccount'];
$logo1Image = $layoutData['logo1Image'];
$logo2Image = $layoutData['logo2Image'];

Bootstrap4news::register($this);
$this->registerJsFile('https://cse.google.com/cse.js?cx=40a3035444fb94798', ['async' => true]);
?>
<?php $this->beginPage(); ?>
<!DOCTYPE html>
<html lang="<?php echo Yii::$app->language; ?>">

<head>
    <meta name="robots" content="follow"/>
    <meta charset="<?php echo Yii::$app->charset; ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <link rel="shortcut icon" href="<?php echo Yii::getAlias('@web'); ?>/favicon.ico">

    <?php echo Html::csrfMetaTags(); ?>
    <title><?php echo Html::encode($this->title); ?></title>
    <?php $this->head(); ?>
</head>

<body>
<?php $this->beginBody(); ?>

<?php echo $this->render('header.php', [
    'office' => $office,
    'logo1Image' => $logo1Image,
    'logo2Image' => $logo2Image,
    'categories' => $categories,
    'publishedPages' => $layoutData['publishedPages'],
    'officeSocialAccount' => $officeSocialAccount,
]); ?>

    <?php if ($alert = Yii::$app->session->getFlash('alert')): ?>
        <div class="container mt-3">
            <?= \yii\bootstrap4\Alert::widget([
                'body' => $alert['body'] ?? '',
                'options' => $alert['options'] ?? [],
            ]) ?>
        </div>
    <?php endif ?>
    <?php echo $content; ?>

<?php echo $this->render('footer.php', [
    'office' => $office,
    'officeSocialAccount' => $officeSocialAccount,
]); ?>

<!-- Back to Top -->
<a href="#" class="back-to-top"><i class="fa fa-chevron-up"></i></a>

<?php $this->endBody(); ?>
</body>

</html>
<?php $this->endPage(); ?>
