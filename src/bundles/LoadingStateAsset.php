<?php

namespace portalium\theme\bundles;

use yii\web\AssetBundle;

/**
 * Standard loading states for every page: region, button and inline spinners (window.nvLoading).
 * The whole-page wait is the Loading widget (LoadingAsset). Guide: docs/loading-standard.md.
 */
class LoadingStateAsset extends AssetBundle
{
    public $sourcePath = '@vendor/portalium/yii2-theme/src/assets/loading-state';

    public $css = [
        'css/loading-state.css',
    ];

    public $js = [
        'js/loading-state.js',
    ];

    public $depends = [
        'portalium\theme\bundles\ColorModeAsset',
    ];

    public $cssOptions = [
        'appendTimestamp' => true,
    ];

    public $publishOptions = [
        'forceCopy' => YII_DEBUG,
    ];
}
