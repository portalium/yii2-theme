<?php
namespace portalium\theme\widgets;

class ActiveForm extends \portalium\bootstrap5\ActiveForm
{
    public $fieldClass = ActiveField::class;

    public function init(): void
    {
        $this->layout = 'horizontal';
        parent::init();
    }
}