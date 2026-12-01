<?php

namespace portalium\theme\bundles;

use yii\web\AssetBundle;
use yii\web\View;

/**
 * Color mode tokens and the head script that resolves the `system` mode before the body is painted.
 * Depends on AppAsset so color-mode.css comes after the theme stylesheets it overrides.
 */
class ColorModeAsset extends AssetBundle
{
    public $sourcePath = '@vendor/portalium/yii2-theme/src/assets/color-mode';

    public $css = [
        'css/color-mode.css',
        'css/components-dark.css',
    ];

    public $js = [
        'js/color-mode.js',
    ];

    public $depends = [
        'portalium\theme\bundles\AppAsset',
    ];

    public $jsOptions = [
        'position' => View::POS_HEAD,
    ];

    public $cssOptions = [
        'appendTimestamp' => true,
    ];

    public $publishOptions = [
        'forceCopy' => YII_DEBUG,
    ];
}
