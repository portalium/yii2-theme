<?php

namespace portalium\theme\widgets;

use yii\base\Widget;
use yii\helpers\Html;
use portalium\theme\bundles\StatCardAsset;

/**
 * StatCard renders a statistic/info card.
 *
 * Two variants:
 *
 * 'gradient' (default) — light gradient background, ghost icon bottom-right, label + value stacked.
 *   Suitable for metric rows (e.g. dataset totals).
 *
 * 'solid' — solid colored background, icon on the left, label + value on the right.
 *   Suitable for dashboard overview cards.
 *
 * Gradient color presets: purple, blue, green, orange, red, teal, yellow, pink
 * Solid: pass any CSS color string (hex, rgb…) as `color`.
 *
 * Usage — gradient:
 * ```php
 * use portalium\theme\widgets\StatCard;
 *
 * echo StatCard::widget([
 *     'title' => 'Images',
 *     'value' => 42,
 *     'icon'  => 'fa-image',
 *     'color' => 'purple',
 *     'col'   => 'col-4',          // optional column wrapper class
 * ]);
 * ```
 *
 * Usage — solid (dashboard style):
 * ```php
 * echo StatCard::widget([
 *     'title'   => 'Total Tests',
 *     'value'   => 128,
 *     'icon'    => 'fa-refresh',
 *     'color'   => '#50cd89',
 *     'variant' => 'solid',
 *     'col'     => 'col-md-4',
 *     'bgImage' => $backgroundImageUrl,   // optional overlay image
 * ]);
 * ```
 */
class StatCard extends Widget
{
    /** Card label / subtitle */
    public string $title = '';

    /** Main value to display (number, string, or HTML) */
    public $value = '';

    /**
     * Font Awesome icon class without the 'fa ' prefix.
     * e.g. 'fa-image', 'fa-tags', 'fa-database'
     */
    public string $icon = '';

    /**
     * Color theme.
     * - For 'gradient' variant: preset name (purple|blue|green|orange|red|teal|yellow|pink).
     * - For 'solid' variant: any CSS color value, e.g. '#50cd89'.
     */
    public string $color = 'blue';

    /**
     * Card rendering style.
     * 'gradient' — light gradient bg, ghost icon, stacked text (default).
     * 'solid'    — solid color bg, white text, flex layout.
     */
    public string $variant = 'gradient';

    /**
     * Optional background image URL for 'solid' variant (blend-mode overlay).
     * Usually obtained from an AssetBundle.
     */
    public ?string $bgImage = null;

    /**
     * Optional column wrapper class, e.g. 'col-4' or 'col-md-4 col-12'.
     * When set the card is wrapped in <div class="$col">…</div>.
     */
    public string $col = '';

    /**
     * Optional URL; wraps the card in <a href="…">.
     * Accepts the same formats as Html::a() $url.
     */
    public $link = null;

    /** Extra HTML attributes merged onto the outermost card element. */
    public array $options = [];

    // ── Gradient palette ────────────────────────────────────────────────
    private const PRESETS = [
        'purple' => ['from' => '#f3e8ff', 'to' => '#ede0ff', 'accent' => '#7c3aed', 'value' => '#5b21b6'],
        'blue'   => ['from' => '#e0f2fe', 'to' => '#bae6fd', 'accent' => '#0369a1', 'value' => '#075985'],
        'green'  => ['from' => '#d1fae5', 'to' => '#a7f3d0', 'accent' => '#065f46', 'value' => '#064e3b'],
        'orange' => ['from' => '#fff7ed', 'to' => '#fed7aa', 'accent' => '#c2410c', 'value' => '#7c2d12'],
        'red'    => ['from' => '#fff1f2', 'to' => '#fecdd3', 'accent' => '#be123c', 'value' => '#881337'],
        'teal'   => ['from' => '#f0fdfa', 'to' => '#99f6e4', 'accent' => '#0f766e', 'value' => '#134e4a'],
        'yellow' => ['from' => '#fefce8', 'to' => '#fef08a', 'accent' => '#a16207', 'value' => '#713f12'],
        'pink'   => ['from' => '#fdf2f8', 'to' => '#fbcfe8', 'accent' => '#be185d', 'value' => '#831843'],
    ];

    public function run(): string
    {
        $card = $this->variant === 'solid'
            ? $this->renderSolid()
            : $this->renderGradient();

        if ($this->col !== '') {
            $card = Html::tag('div', $card, ['class' => $this->col]);
        }

        return $card;
    }

    // ── Gradient variant ─────────────────────────────────────────────────

    private function renderGradient(): string
    {
        $p = self::PRESETS[$this->color] ?? self::PRESETS['blue'];

        $bgStyle = "background:linear-gradient(135deg,{$p['from']},{$p['to']});--stat-card-accent:{$p['accent']};";

        $icon = $this->icon !== ''
            ? Html::tag('i', '', [
                'class' => 'fa stat-card-icon ' . $this->icon,
                'style' => "font-size:var(--nv-stat-icon, 48px);opacity:.15;position:absolute;right:6px;bottom:4px;color:{$p['accent']};",
                'aria-hidden' => 'true',
            ])
            : '';

        $titleEl = Html::tag('div', Html::encode($this->title), [
            'class' => 'text-uppercase fw-semibold mb-0 stat-card-title',
            'style' => "font-size:var(--nv-stat-title, 13px);color:{$p['accent']};",
        ]);

        $valueEl = Html::tag('div', $this->value, [
            'class' => 'fw-bold stat-card-value',
            'style' => "font-size:var(--nv-stat-value, 32px);color:{$p['value']};line-height:1.1;",
        ]);

        $body = Html::tag('div', $icon . $titleEl . $valueEl, [
            'class' => 'card-body py-2 px-2 position-relative overflow-hidden',
        ]);

        $opts = $this->options;
        Html::addCssClass($opts, 'card text-center h-100 shadow-sm border-0 stat-card-gradient');
        Html::addCssStyle($opts, $bgStyle);

        $card = Html::tag('div', $body, $opts);

        return $this->link !== null
            ? Html::a($card, $this->link, ['class' => 'text-decoration-none d-block h-100'])
            : $card;
    }

    // ── Solid variant ────────────────────────────────────────────────────

    private function renderSolid(): string
    {
        $style = "--stat-card-accent:{$this->color};background-color:var(--stat-card-solid-bg,{$this->color});container-type:inline-size;";

        $imgUrl = $this->bgImage
            ?? StatCardAsset::register($this->view)->baseUrl . '/250101.png';

        $style .= 'background-image:url(' . $imgUrl . ');'
                . 'background-blend-mode:overlay;'
                . 'background-position-x:-14px;'
                . 'background-position-y:-14px;'
                . 'background-size:cover;';

        $icon = $this->icon !== ''
            ? Html::tag('i', '', [
                'class' => 'fa stat-card-solid-icon ' . $this->icon,
                'style' => 'color:white;font-size:var(--nv-icon-xl, 48px);font-size:clamp(32px,20cqi,48px);margin-right:15px;flex-shrink:0;',
                'aria-hidden' => 'true',
            ])
            : '';

        $titleEl = Html::tag('h5', Html::encode($this->title), ['class' => 'stat-card-solid-text', 'style' => 'color:white;margin:0;font-size:clamp(13px,6.5cqi,16px);overflow-wrap:anywhere;']);
        $valueEl = Html::tag('p', $this->value, ['class' => 'stat-card-solid-text', 'style' => 'font-size:var(--nv-text-4xl, 32px);font-size:clamp(20px,11cqi,32px);color:white;margin:0;line-height:1.2;']);

        $textSection = Html::tag('div', $titleEl . $valueEl, [
            'class' => 'text-section',
            'style' => 'text-align:right;align-self:center;flex:1;min-width:0;',
        ]);

        $body = Html::tag('div', $icon . $textSection, [
            'class' => 'card-body',
            'style' => 'display:flex;justify-content:space-between;align-items:center;padding:20px;',
        ]);

        $opts = $this->options;
        Html::addCssClass($opts, 'card border-0 h-100 stat-card-solid');
        Html::addCssStyle($opts, $style);

        $card = Html::tag('div', $body, $opts);

        return $this->link !== null
            ? Html::a($card, $this->link, ['class' => 'text-decoration-none d-block h-100'])
            : $card;
    }
}
