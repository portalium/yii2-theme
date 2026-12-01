<?php

use portalium\auth\bundles\AuthAsset;
use portalium\theme\bundles\IconAsset;
use yii\helpers\Html;

AuthAsset::register($this);
IconAsset::register($this);

$this->beginPage();
?>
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
    <?php $this->head() ?>
</head>
<body>
<?php $this->beginBody() ?>
<?= $content ?>
<?php $this->endBody() ?>
</body>
</html>
<?php $this->endPage() ?>
