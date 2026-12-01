<?php

use portalium\db\Migration;
use portalium\site\Module as SiteModule;
use portalium\site\models\Form;
use yii\db\Query;

class m261030_000001_theme_color_mode extends Migration
{
    public function up()
    {
        $table = SiteModule::$tablePrefix . 'setting';
        if ((new Query())->from($table)->where(['name' => 'theme::color_mode'])->exists($this->db)) {
            return;
        }

        $this->insert($table, [
            'module' => 'theme',
            'name' => 'theme::color_mode',
            'label' => 'Dark Mode',
            'value' => 'off',
            'type' => Form::TYPE_RADIOLIST,
            'config' => json_encode(['off' => 'Off', 'admin' => 'Administrators only', 'on' => 'Everyone']),
            'is_preference' => 0,
        ]);
    }

    public function down()
    {
        $this->delete(SiteModule::$tablePrefix . 'setting', ['name' => 'theme::color_mode']);
    }
}
