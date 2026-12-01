<?php

namespace portalium\theme\helpers;

abstract class Html extends \yii\bootstrap5\Html
{
    public const PILL_RADIO_CLASS = 'nv-pill-radio d-flex flex-wrap gap-2';

    /**
     * Radio lists render as pill buttons by default; pass 'pill' => false (or an own 'item') for the plain look.
     */
    public static function radioList($name, $selection = null, $items = [], $options = []): string
    {
        $pill = static::remove($options, 'pill', true);
        if ($pill && !isset($options['item'])) {
            $options = static::pillRadioOptions($options);
        }

        return parent::radioList($name, $selection, $items, $options);
    }

    /**
     * Turns radioList options into the pill variant: container classes, radiogroup role and the item renderer.
     */
    public static function pillRadioOptions(array $options): array
    {
        $itemOptions = static::remove($options, 'itemOptions', []);
        $encode = static::remove($options, 'encode', true);
        $mutedValues = static::remove($options, 'pillMutedValues', []);
        static::remove($options, 'inline');
        static::addCssClass($options, static::PILL_RADIO_CLASS);
        $options['role'] ??= 'radiogroup';
        $options['item'] = static::pillRadioItem($itemOptions, $encode, $mutedValues);

        return $options;
    }

    /**
     * Item renderer for Html::radioList()/ActiveField::radioList(): a real radio (btn-check) plus its pill label.
     * Values in $mutedValues (e.g. [''] for "no access") are drawn in grey; every other choice is the primary color.
     */
    public static function pillRadioItem(array $itemOptions = [], bool $encode = true, array $mutedValues = []): callable
    {
        $mutedValues = array_map('strval', $mutedValues);

        return static function ($index, $label, $name, $checked, $value) use ($itemOptions, $encode, $mutedValues) {
            $inputOptions = $itemOptions;
            $labelOptions = static::remove($inputOptions, 'labelOptions', []);
            static::remove($inputOptions, 'label');
            static::removeCssClass($inputOptions, ['form-check-input', 'me-1']);
            static::addCssClass($inputOptions, 'btn-check');
            $inputOptions['value'] = $value;
            $inputOptions['id'] ??= static::getId();
            $inputOptions['autocomplete'] = 'off';

            static::removeCssClass($labelOptions, 'form-check-label');
            $color = in_array((string) $value, $mutedValues, true) ? 'btn-outline-secondary' : 'btn-outline-primary';
            static::addCssClass($labelOptions, ['btn', $color, 'rounded-pill', 'px-3']);

            return static::radio($name, $checked, $inputOptions)
                . static::label($encode ? static::encode($label) : $label, $inputOptions['id'], $labelOptions);
        };
    }

    private static function remove(array &$options, string $key, $default = null)
    {
        if (!array_key_exists($key, $options)) {
            return $default;
        }
        $value = $options[$key];
        unset($options[$key]);

        return $value;
    }
}
