<?php
if (!defined('_PS_VERSION_')) exit;

class Technova_Hooks extends Module
{
    public function __construct()
    {
        $this->name        = 'technova_hooks';
        $this->tab         = 'front_office_features';
        $this->version     = '1.0.0';
        $this->author      = 'TechNova';
        $this->need_instance = 0;

        parent::__construct();

        $this->displayName = $this->l('Hooks TechNova');
        $this->description = $this->l('Enregistre les hooks personnalisés.');
    }

    public function install()
    {
        $this->createHook('displayFooter1', 'Footer 1');
        $this->createHook('displayFooter2', 'Footer 2');
        $this->createHook('displayFooter3', 'Footer 3');

        return parent::install();
    }

    public function uninstall()
    {
        $this->deleteHook('displayFooter1');
        $this->deleteHook('displayFooter2');
        $this->deleteHook('displayFooter3');

        return parent::uninstall();
    }

    private function createHook($name, $title)
    {
        if (!Hook::getIdByName($name)) {
            $hook             = new Hook();
            $hook->name       = $name;
            $hook->title      = $title;
            $hook->position   = true;
            $hook->live_edit  = false;
            $hook->add();
        }
    }

    private function deleteHook($name)
    {
        $id = Hook::getIdByName($name);
        if ($id) {
            $hook = new Hook($id);
            $hook->delete();
        }
    }
}