<?php

namespace portalium\theme\widgets;

class Panel extends \portalium\bootstrap5\Panel
{
    /**
     * Footer button alignment: 'right' (default) or 'left'.
     */
    public string $footerAlign = 'right';

    /**
     * Initializes the widget.
     * Opens the outer panel div, renders the header, and opens the body div.
     */
    public function init(): void
    {
        // Call grandparent init (skip parent Panel::init to fully override)
        \yii\bootstrap5\Widget::init();

        Html::addCssClass($this->options, trim(sprintf('panel %s', $this->type)));
        echo Html::beginTag('div', $this->options);

        $this->renderCardHeader();

        Html::addCssClass($this->bodyOptions, 'panel-body');
        Html::addCssStyle($this->bodyOptions, 'overflow-x: auto;');
        echo Html::beginTag('div', $this->bodyOptions);
    }

    /**
     * Renders the widget.
     * Closes the body div, renders footer if needed, and closes the outer div.
     */
    public function run()
    {
        echo Html::endTag('div'); // End panel-body

        $this->renderCardFooter();
        echo Html::endTag('div'); // End panel
    }

    /**
     * Renders the panel header with title and header actions.
     */
    private function renderCardHeader()
    {
        if (false === $this->title) {
            return;
        }

        Html::addCssClass($this->headerOptions, 'panel-heading');
        echo Html::beginTag('div', $this->headerOptions);

        // Title with optional icon
        echo Html::beginTag('span', ['class' => $this->pushFontColor('panel-title')]);
        if ($this->icon) {
            echo Html::tag('i', '', ['class' => $this->icon]);
        }
        echo $this->title;
        echo Html::endTag('span');

        // Render header actions (only non-footer actions)
        $this->renderHeaderActions();

        echo Html::endTag('div');
    }

    /**
     * Renders actions in the header area.
     * If actions has a 'header' key, use those. If actions has a 'footer' key, skip header actions.
     * Otherwise render all actions in header.
     */
    private function renderHeaderActions()
    {
        if (empty($this->actions)) {
            return;
        }

        if (isset($this->actions['header'])) {
            echo Html::tag('div', implode("\n", $this->actions['header']), ['class' => 'actions']);
        } elseif (!isset($this->actions['footer'])) {
            echo Html::tag('div', implode("\n", $this->actions), ['class' => 'actions']);
        }
    }

    /**
     * Renders the panel footer with footer content and/or footer actions.
     */
    private function renderCardFooter()
    {
        $hasFooterContent = ($this->footerContent !== false && $this->footerContent !== null);
        $hasFooterActions = isset($this->actions['footer']);

        if (!$hasFooterContent && !$hasFooterActions) {
            return;
        }

        Html::addCssClass($this->footerOptions, 'panel-footer');
        if ($this->footerAlign === 'left') {
            Html::addCssClass($this->footerOptions, 'footer-align-left');
        } elseif ($this->footerAlign === 'center') {
            Html::addCssClass($this->footerOptions, 'footer-align-center');
        }
        echo Html::beginTag('div', $this->footerOptions);

        if ($hasFooterContent) {
            echo Html::tag('span', $this->footerContent);
        }

        if ($hasFooterActions) {
            echo Html::tag('div', implode("\n", $this->actions['footer']), ['class' => 'actions']);
        }

        echo Html::endTag('div');
    }
}
