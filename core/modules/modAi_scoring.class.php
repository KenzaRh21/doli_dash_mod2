<?php
include_once DOL_DOCUMENT_ROOT.'/core/modules/DolibarrModules.class.php';

class modAIScoring extends DolibarrModules
{
    public function __construct($db)
    {
        $this->db = $db;

        $this->numero          = 500000;
        $this->rights_class    = 'aiscoring';
        $this->family          = "other";
        $this->module_position = 90;
        $this->name            = "AIScoring";
        $this->description     = "Module IA Scoring Credit Risk";
        $this->version         = '1.0';
        $this->const_name      = 'MAIN_MODULE_AISCORING';
        $this->picto           = 'generic';

        $this->rights = array();
        $this->menu   = array();

        $r = 0;
        $this->menu[$r++] = array(
            'fk_menu'  => 0,
            'type'     => 'top',
            'titre'    => 'CréditIQ',
            'mainmenu' => 'aiscoring',
            'leftmenu' => '',
            'url'      => '/custom/ai_scoring/index.php',
            'langs'    => '',
            'position' => 100,
            'enabled'  => '1',
            'perms'    => '1',
            'target'   => '',
            'user'     => 0,
        );
    }
}