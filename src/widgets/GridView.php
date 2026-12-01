<?php

namespace portalium\theme\widgets;

use Yii;

class GridView extends \portalium\grid\GridView
{
    /**
     * Layout used when the view does not give one: Yii's default plus the page size selector.
     */
    public const DEFAULT_LAYOUT = '{items}{summary}{pagesizer}{pager}';

    public $inlineFooter = true;
    public function init(): void
    {
        parent::init();
        if ($this->layout === "{summary}\n{items}\n{pager}") {
            $this->layout = self::DEFAULT_LAYOUT;
        }
        if ($this->inlineFooter) {
            $this->layout = "<div class='table-responsive'>{items}</div>"
                . "<div class='panel-footer d-flex justify-content-between'>" . str_replace('{items}', '', $this->layout) . '</div>';
        } else {
            $this->layout = "<div class='table-responsive'>{items}</div>"
                . "<div class='d-flex justify-content-between'>" . str_replace('{items}', '', $this->layout) . '</div>';
        }

        if (strpos($this->layout, '{pagesizer}{pager}') !== false) {
            $this->layout = str_replace('{pagesizer}{pager}', '<div class="d-flex align-items-center gap-2">{pagesizer}{pager}</div>', $this->layout);
        } else {
            $this->layout = str_replace('{pager}', '<div class="d-flex align-items-center gap-2">{pager}</div>', $this->layout);
        }
    }
}
