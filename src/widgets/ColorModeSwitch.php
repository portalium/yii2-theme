<?php

namespace portalium\theme\widgets;

use portalium\theme\components\ColorMode;
use portalium\theme\Module;
use Yii;
use yii\base\Widget;
use yii\helpers\Html;

/**
 * Light / Dark / System rows for an account dropdown menu. Renders nothing when the color mode is not
 * available to the current user; the rows are disabled on a page pinned to light. Choosing a row writes the
 * cookie and reloads the page (color-mode.js, registered by the layout through Theme::registerAppAsset).
 */
class ColorModeSwitch extends Widget
{
    private const ITEMS = [
        ColorMode::LIGHT => ['Light', 'fa-sun-o'],
        ColorMode::DARK => ['Dark', 'fa-moon-o'],
        ColorMode::SYSTEM => ['System', 'fa-desktop'],
    ];

    /**
     * @var bool wrap every row in `<li>`, for menus built as `<ul class="dropdown-menu">`
     */
    public $listItems = false;

    public function run()
    {
        $colorMode = Yii::$app->colorMode;
        if (!$colorMode->isAvailable()) {
            return '';
        }

        $choice = $colorMode->choice();
        $locked = ColorMode::pinned($this->getView()->params['colorMode'] ?? null) !== null;
        $rows = [Html::tag('h6', Html::encode(Module::t('Theme')), ['class' => 'dropdown-header'])];
        foreach (self::ITEMS as $mode => [$label, $icon]) {
            $active = $mode === $choice;
            $rows[] = Html::button(
                Html::tag('i', '', ['class' => 'fa ' . $icon, 'aria-hidden' => 'true']) . ' ' . Html::encode(Module::t($label)),
                [
                    'type' => 'button',
                    'class' => 'dropdown-item' . ($active ? ' active' : ''),
                    'data-color-mode-value' => $mode,
                    'aria-pressed' => $active ? 'true' : 'false',
                    'disabled' => $locked,
                ]
            );
        }
        if ($this->listItems) {
            $rows = array_map(static fn($row) => Html::tag('li', $row), $rows);
        }

        return implode("\n", $rows);
    }
}
