<?php

namespace portalium\theme\bundles;

use yii\web\AssetBundle;

class LoadingAsset extends AssetBundle
{
    public $sourcePath = '@vendor/portalium/yii2-theme/src/assets';

    public $css = [
        'css/loading.css',
    ];

    public $js = [
        'js/loading.js',
    ];

    public $publishOptions = [
        'forceCopy' => YII_DEBUG,
    ];
}
