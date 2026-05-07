<?php
if (!defined('_PS_VERSION_')) {
    exit;
}

require_once dirname(__FILE__) . '/classes/HcSliderModel.php';

class HcSlider extends Module
{
    public function __construct()
    {
        $this->name            = 'hcslider';
        $this->tab             = 'front_office_features';
        $this->version         = '1.0.0';
        $this->author          = 'HiConnect';
        $this->need_instance   = 0;
        $this->bootstrap       = true;
        $this->ps_versions_compliancy = ['min' => '1.7', 'max' => _PS_VERSION_];

        parent::__construct();

        $this->displayName = $this->l('HC Slider');
        $this->description = $this->l('Slider responsive gérable en back office avec hooks et shortcode.');
    }

    /* =========================================================
       INSTALL / UNINSTALL
       ========================================================= */

    public function install()
    {
        return parent::install()
            && $this->installTab()
            && $this->installSql()
            && $this->registerHook('displayHome')
            && $this->registerHook('displayTop')
            && $this->registerHook('displayBanner')
            && $this->registerHook('actionFrontControllerSetMedia');
    }

    public function uninstall()
    {
        return parent::uninstall()
            && $this->uninstallTab()
            && $this->uninstallSql();
    }

    private function installSql()
    {
        $sql = file_get_contents(dirname(__FILE__) . '/sql/install.sql');
        $sql = str_replace('PREFIX_', _DB_PREFIX_, $sql);
        foreach (explode(';', $sql) as $query) {
            $query = trim($query);
            if ($query && !Db::getInstance()->execute($query)) {
                return false;
            }
        }
        return true;
    }

    private function uninstallSql()
    {
        return Db::getInstance()->execute('DROP TABLE IF EXISTS `' . _DB_PREFIX_ . 'hc_slider`');
    }

    private function installTab()
    {
        $tab             = new Tab();
        $tab->active     = 1;
        $tab->class_name = 'AdminHcSlider';
        $tab->name       = [];
        foreach (Language::getLanguages(true) as $lang) {
            $tab->name[$lang['id_lang']] = 'HC Slider';
        }
        $tab->id_parent  = (int) Tab::getIdFromClassName('AdminCatalog');
        $tab->module     = $this->name;
        return $tab->add();
    }

    private function uninstallTab()
    {
        $id = (int) Tab::getIdFromClassName('AdminHcSlider');
        if ($id) {
            $tab = new Tab($id);
            return $tab->delete();
        }
        return true;
    }

    /* =========================================================
       HOOKS FRONT
       ========================================================= */

    public function hookActionFrontControllerSetMedia()
    {
        $this->context->controller->registerStylesheet(
            'hcslider-css',
            'modules/' . $this->name . '/views/css/hcslider.css',
            ['media' => 'all', 'priority' => 200]
        );
        $this->context->controller->registerJavascript(
            'hcslider-js',
            'modules/' . $this->name . '/views/js/hcslider.js',
            ['position' => 'bottom', 'priority' => 200]
        );
    }

    public function hookDisplayHome($params)
    {
        return $this->renderSlider();
    }

    public function hookDisplayTop($params)
    {
        return $this->renderSlider();
    }

    public function hookDisplayBanner($params)
    {
        return $this->renderSlider();
    }

    /* =========================================================
       SHORTCODE  {hook h='displayHcShortcode' id_slider=1}
       Ou appel PHP : HcSlider::shortcode(1)
       ========================================================= */

    public function renderSlider($id_slider = null)
    {
        $slides = HcSliderModel::getSlides(
            (int) $this->context->language->id,
            (int) $this->context->shop->id
        );

        if (empty($slides)) {
            return '';
        }

        $this->context->smarty->assign([
            'hcslider_slides'   => $slides,
            'hcslider_img_dir'  => $this->_path . 'views/img/',
            'hcslider_img_uri'  => __PS_BASE_URI__ . 'modules/' . $this->name . '/views/img/',
        ]);

        return $this->display(__FILE__, 'views/templates/front/slider.tpl');
    }

    /* =========================================================
       CONFIGURATION PAGE (optionnel)
       ========================================================= */

    public function getContent()
    {
        $link = $this->context->link->getAdminLink('AdminHcSlider');
        Tools::redirectAdmin($link);
    }
}
