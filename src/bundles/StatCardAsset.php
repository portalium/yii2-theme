<?php

namespace portalium\theme\bundles;

use yii\web\AssetBundle;

class StatCardAsset extends AssetBundle
{
    public $sourcePath = '@vendor/portalium/yii2-theme/src/assets/images/';

    public $publishOptions = [
        'forceCopy' => YII_DEBUG,
    ];
}
