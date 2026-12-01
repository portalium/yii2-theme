<?php

namespace portalium\theme\widgets;

use portalium\theme\bundles\LoadingAsset;
use yii\base\Widget;
use yii\helpers\Html;
use yii\helpers\Json;
use yii\web\View;

/**
 * Loading widget for displaying loading indicators using Modal
 *
 * Usage in layout/view:
 * ```php
 * use portalium\theme\widgets\Loading;
 *
 * // Register the widget (usually in layout)
 * Loading::widget();
 * ```
 *
 * JavaScript usage:
 * ```javascript
 * // Show loading with default message
 * window.showLoading();
 *
 * // Show loading with custom message
 * window.showLoading('Please wait...');
 *
 * // Hide loading
 * window.hideLoading();
 * ```
 */
class Loading extends Widget
{
    /**
     * @var string Default loading message
     */
    public $defaultMessage = 'Yükleniyor...';

    /**
     * @var string Modal ID
     */
    public $modalId = 'portalium-loading-modal';

    /**
     * @var bool Whether to auto-register the widget
     */
    public static $registered = false;

    /**
     * {@inheritdoc}
     */
    public function run()
    {
        if (self::$registered) {
            return '';
        }

        self::$registered = true;

        $this->registerAssets();
        return $this->renderLoading();
    }

    /**
     * Render the loading HTML using Modal widget
     */
    protected function renderLoading()
    {
        ob_start();

        Modal::begin([
            'id' => $this->modalId,
            'size' => 'modal-lg',
            'clientOptions' => [
                'backdrop' => 'static',
                'keyboard' => false,
                'show' => false
            ],
            'closeButton' => false,
            'titleOptions' => ['style' => 'display: none;'],
            'options' => ['style' => 'z-index: 99999;'],
            'bodyOptions' => ['style' => 'display: flex; flex-direction:column; align-items:center; gap:15px;'],
            'centerVertical' => true,
        ]);

        echo Html::tag('div', '', ['class' => 'loader-logo']);
        echo Html::tag('hr', '', ['class' => 'loading-divider', 'style' => 'width: 100%; margin: 0;']);
        echo Html::tag('div', $this->defaultMessage, [
            'class' => 'loading-message',
            'id' => $this->modalId . '-message'
        ]);

        Modal::end();

        return ob_get_clean();
    }

    /**
     * Register CSS and JavaScript assets
     */
    protected function registerAssets()
    {
        $view = $this->getView();

        LoadingAsset::register($view);

        $config = Json::htmlEncode([
            'modalId' => $this->modalId,
            'defaultMessage' => $this->defaultMessage,
        ]);
        $view->registerJs("window.LoadingConfig = {$config};", View::POS_HEAD);
    }
}
