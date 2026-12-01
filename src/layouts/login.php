<?php


use yii\helpers\ArrayHelper;

use portalium\theme\Theme;
use portalium\theme\helpers\Html;
use portalium\site\widgets\FlashMessage;
use yii\widgets\Pjax;
use portalium\theme\bundles\AppAsset;

Theme::registerAppAsset($this);
Theme::registerMainAsset($this);

?>
<?php $this->beginPage() ?>
<!DOCTYPE html>
<?= Yii::$app->colorMode->openHtml('light') ?>

<head>
    <meta charset="<?= Yii::$app->charset ?>">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" type="image/*" href="<?= $this->getAssetManager()->getBundle(\portalium\theme\bundles\IconAsset::class)->baseUrl ?>/favicon.ico">
    <link rel="apple-touch-icon" sizes="180x180" href="<?= $this->getAssetManager()->getBundle(\portalium\theme\bundles\IconAsset::class)->baseUrl ?>/apple-touch-icon.png">

    <?= Html::csrfMetaTags() ?>
    <title><?= Html::encode($this->title) ?></title>
    <?php
    $this->head();
    $this->registerCss(
        ".content--with-bg { background-image: url('" .
            $this->getAssetManager()->getBundle(AppAsset::class)->baseUrl . "/images/bg-10.png'); }"
    );
    ?>
</head>

<body>
    <?php $this->beginBody() ?>
    <div id="main" class="min-vh-100 d-flex flex-column ms-0 max-width-wrapper">
        <?= $this->render(
            '_header.php'
        ) ?>
        <div class="content content--with-bg">
            <div class="cover">
                <?php Pjax::begin(['id' => 'pjax-flash-message', 'timeout' => 30000]); ?>
                <?= FlashMessage::widget() ?>
                <?php Pjax::end(); ?>
                <?= $content ?>
            </div>
        </div>
        <footer class="footer">
            <div class="cover footer-cover">
                <p class="pull-left px-3 mb-0">&copy; <?= date("Y") ?> </p>
                <p class="pull-right px-3 mb-0">DigiNova</p>
            </div>
        </footer>
    </div>

    <?php $this->endBody() ?>
</body>

</html>
<?php $this->endPage() ?>