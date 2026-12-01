<?php

namespace portalium\theme\components;

use Yii;
use yii\base\Component;
use yii\helpers\Html;

/**
 * Light/dark color mode of the page (docs/koyu-tema-plani.md).
 *
 * The user's choice lives in a cookie written by color-mode.js. The `theme::color_mode` setting decides who may
 * use it: `off` (everyone gets light), `admin` (only the global admin role) or `on` (everyone). The server
 * filters the cookie, so a stale cookie cannot change the page while the feature is off.
 */
class ColorMode extends Component
{
    public const COOKIE = 'nv_color_mode';
    public const SETTING = 'theme::color_mode';

    public const LIGHT = 'light';
    public const DARK = 'dark';
    public const SYSTEM = 'system';
    public const MODES = [self::LIGHT, self::DARK, self::SYSTEM];

    public const OFF = 'off';
    public const ADMIN = 'admin';
    public const ON = 'on';

    private ?string $availability = null;
    private ?bool $admin = null;

    /**
     * A page that is not dark-ready pins itself with `$this->params['colorMode'] = 'light'`.
     * Only light can be pinned, so a page can never turn dark while the feature is off.
     *
     * @param mixed $value
     */
    public static function pinned($value): ?string
    {
        return $value === self::LIGHT ? self::LIGHT : null;
    }

    /**
     * Who may choose a color mode. A missing setting row means off: the layout calls this on every page,
     * including the error page, so it must never throw. Kept for the request; the component is a singleton.
     */
    public function availability(): string
    {
        if ($this->availability === null) {
            $value = $this->settingValue(self::SETTING);
            $this->availability = in_array($value, [self::OFF, self::ADMIN, self::ON], true) ? $value : self::OFF;
        }

        return $this->availability;
    }

    public function isAvailable(): bool
    {
        $availability = $this->availability();
        if ($availability === self::ON) {
            return true;
        }

        return $availability === self::ADMIN && $this->isAdmin();
    }

    /**
     * The mode the current user chose, or light when the feature is not available to them.
     */
    public function choice(): string
    {
        if (!$this->isAvailable()) {
            return self::LIGHT;
        }
        $value = $_COOKIE[self::COOKIE] ?? null;

        return is_string($value) && in_array($value, self::MODES, true) ? $value : self::LIGHT;
    }

    /**
     * Attributes of the `<html>` tag. `system` is rendered light and turned dark by color-mode.js before the
     * body is painted.
     *
     * @param mixed $pinned the page's `params['colorMode']`
     * @return array{data-bs-theme: string, data-color-mode: string}
     */
    public function htmlAttributes($pinned = null): array
    {
        $mode = self::pinned($pinned) ?? $this->choice();

        return [
            'data-bs-theme' => $mode === self::DARK ? self::DARK : self::LIGHT,
            'data-color-mode' => $mode,
        ];
    }

    /**
     * The opening `<html>` tag of a layout: `<?= Yii::$app->colorMode->openHtml($this->params['colorMode'] ?? null) ?>`.
     *
     * @param mixed $pinned the page's `params['colorMode']`
     */
    public function openHtml($pinned = null): string
    {
        return Html::beginTag('html', ['lang' => Yii::$app->language] + $this->htmlAttributes($pinned));
    }

    private function isAdmin(): bool
    {
        if ($this->admin === null) {
            try {
                $role = $this->settingValue('site::admin_role') ?: 'admin';
                $this->admin = Yii::$app->has('user') && !Yii::$app->user->isGuest && Yii::$app->user->can($role);
            } catch (\Throwable $e) {
                Yii::warning($e->getMessage(), __METHOD__);
                $this->admin = false;
            }
        }

        return $this->admin;
    }

    private function settingValue(string $name): ?string
    {
        try {
            $value = Yii::$app->setting->getValue($name);
        } catch (\Throwable $e) {
            Yii::warning($e->getMessage(), __METHOD__);
            return null;
        }

        return is_string($value) ? $value : null;
    }
}
