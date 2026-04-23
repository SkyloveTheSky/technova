<?php
if (!defined('_PS_VERSION_')) exit;

class Technova_Faq extends Module
{
    public function __construct()
    {
        $this->name            = 'technova_faq';
        $this->tab             = 'front_office_features';
        $this->version         = '1.0.0';
        $this->author          = 'TechNova';
        $this->need_instance   = 0;
        $this->bootstrap       = true;

        parent::__construct();

        // Autoload des classes ObjectModel
        require_once _PS_MODULE_DIR_ . $this->name . '/classes/TechnovaFaqCategory.php';
        require_once _PS_MODULE_DIR_ . $this->name . '/classes/TechnovaFaqQuestion.php';

        $this->displayName = $this->l('FAQ TechNova');
        $this->description = $this->l('Gestion des FAQ avec catégories et questions/réponses.');
    }

    /* ============================================================
       INSTALL / UNINSTALL
    ============================================================ */
    public function install()
    {
        return parent::install()
            && $this->installSql()
            && $this->installTabs()
            && $this->registerHook('displayTechnovaFaq')
            && $this->registerHook('displayCreativeElements');
    }

    public function uninstall()
    {
        return parent::uninstall()
            && $this->uninstallSql()
            && $this->uninstallTabs();
    }

    /* ---- SQL ---- */
    private function installSql()
    {
        $sql = file_get_contents(dirname(__FILE__) . '/sql/install.sql');
        $sql = str_replace('PREFIX_', _DB_PREFIX_, $sql);
        foreach (explode(';', $sql) as $query) {
            $query = trim($query);
            if ($query && !Db::getInstance()->execute($query)) return false;
        }
        return true;
    }

    private function uninstallSql()
    {
        Db::getInstance()->execute('DROP TABLE IF EXISTS `' . _DB_PREFIX_ . 'faq_question_lang`');
        Db::getInstance()->execute('DROP TABLE IF EXISTS `' . _DB_PREFIX_ . 'faq_question`');
        Db::getInstance()->execute('DROP TABLE IF EXISTS `' . _DB_PREFIX_ . 'faq_category_lang`');
        Db::getInstance()->execute('DROP TABLE IF EXISTS `' . _DB_PREFIX_ . 'faq_category`');
        return true;
    }

    /* ---- TABS (menus back-office) ---- */
    private function installTabs()
    {
        // Onglet parent
        $parent = new Tab();
        $parent->active = 1;
        $parent->class_name = 'AdminFaqParent';
        $parent->id_parent = (int) Tab::getIdFromClassName('DEFAULT');
        $parent->module = $this->name;
        foreach (Language::getLanguages(false) as $lang)
            $parent->name[$lang['id_lang']] = 'FAQ TechNova';
        $parent->add();

        // Onglet Catégories
        $tabCat = new Tab();
        $tabCat->active = 1;
        $tabCat->class_name = 'AdminFaqCategory';
        $tabCat->id_parent = (int) $parent->id;
        $tabCat->module = $this->name;
        foreach (Language::getLanguages(false) as $lang)
            $tabCat->name[$lang['id_lang']] = 'Catégories FAQ';
        $tabCat->add();

        // Onglet Questions
        $tabQ = new Tab();
        $tabQ->active = 1;
        $tabQ->class_name = 'AdminFaqQuestion';
        $tabQ->id_parent = (int) $parent->id;
        $tabQ->module = $this->name;
        foreach (Language::getLanguages(false) as $lang)
            $tabQ->name[$lang['id_lang']] = 'Questions / Réponses';
        $tabQ->add();

        return true;
    }

    private function uninstallTabs()
    {
        foreach (['AdminFaqCategory', 'AdminFaqQuestion', 'AdminFaqParent'] as $class) {
            $id = (int) Tab::getIdFromClassName($class);
            if ($id) { $tab = new Tab($id); $tab->delete(); }
        }
        return true;
    }

    /* ============================================================
       HOOK FRONT
    ============================================================ */
    public function hookDisplayTechnovaFaq($params)
    {
        $idLang = (int) $this->context->language->id;

        $categories = Db::getInstance()->executeS('
            SELECT c.id_faq_category, c.icon, c.icon_file, cl.name
            FROM `' . _DB_PREFIX_ . 'faq_category` c
            LEFT JOIN `' . _DB_PREFIX_ . 'faq_category_lang` cl
                ON c.id_faq_category = cl.id_faq_category AND cl.id_lang = ' . $idLang . '
            WHERE c.active = 1
            ORDER BY c.position ASC
        ');

        foreach ($categories as &$cat) {
            $cat['questions'] = Db::getInstance()->executeS('
                SELECT q.id_faq_question, ql.question, ql.answer, ql.keywords
                FROM `' . _DB_PREFIX_ . 'faq_question` q
                LEFT JOIN `' . _DB_PREFIX_ . 'faq_question_lang` ql
                    ON q.id_faq_question = ql.id_faq_question AND ql.id_lang = ' . $idLang . '
                WHERE q.id_faq_category = ' . (int)$cat['id_faq_category'] . '
                  AND q.active = 1
                ORDER BY q.position ASC
            ');
        }

        $this->context->smarty->assign('faq_categories', $categories);
        return $this->display(__FILE__, 'views/templates/hook/faq.tpl');
    }

    /* ============================================================
       CREATIVE ELEMENTS INTEGRATION
    ============================================================ */
    public function getCreativeElementsWidgets()
    {
        return [
            'tn_faq' => [
                'name' => 'TechNova FAQ',
                'description' => 'Affiche les questions fréquentes avec catégories et recherche',
                'icon' => 'icon-question',
                'group' => 'TechNova',
                'render' => 'hookDisplayTechnovaFaq'
            ]
        ];
    }

    /**
     * Hook pour Creative Elements
     */
    public function hookDisplayCreativeElements($params)
    {
        if (isset($params['widget']) && $params['widget'] === 'tn_faq') {
            return $this->hookDisplayTechnovaFaq($params);
        }
        return '';
    }
}