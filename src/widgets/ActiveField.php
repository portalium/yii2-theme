<?php
namespace portalium\theme\widgets;

use portalium\theme\helpers\Html;

class ActiveField extends \portalium\bootstrap5\ActiveField
{
    public function init(): void
    {
        parent::init();
    }

    /**
     * Radio lists render as pill buttons by default; pass 'pill' => false (or an own 'item') for the plain look.
     */
    public function radioList($items, $options = []): self
    {
        $pill = $options['pill'] ?? true;
        unset($options['pill']);
        if ($pill && !isset($options['item'])) {
            $options = Html::pillRadioOptions($options);
            // The group is named by the field label, so screen readers announce it with the choices.
            $this->labelOptions['id'] ??= Html::getInputId($this->model, $this->attribute) . '-label';
            $options['aria-labelledby'] ??= $this->labelOptions['id'];
        }

        return parent::radioList($items, $options);
    }
}
