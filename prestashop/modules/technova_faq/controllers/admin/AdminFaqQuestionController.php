<?php
if (!defined('_PS_VERSION_')) exit;

class AdminFaqQuestionController extends ModuleAdminController
{
    public function __construct()
    {
        $this->table       = 'faq_question';
        $this->className   = 'TechnovaFaqQuestion';
        $this->lang        = true;
        $this->addRowAction('edit');
        $this->addRowAction('delete');
        $this->bootstrap   = true;

        parent::__construct();

        // Liste des catégories pour le select
        $idLang = (int) Context::getContext()->language->id;
        $cats = Db::getInstance()->executeS('
            SELECT c.id_faq_category, cl.name
            FROM `' . _DB_PREFIX_ . 'faq_category` c
            LEFT JOIN `' . _DB_PREFIX_ . 'faq_category_lang` cl
                ON c.id_faq_category = cl.id_faq_category AND cl.id_lang = ' . $idLang . '
            WHERE c.active = 1 ORDER BY c.position ASC
        ');
        $catOptions = [];
        foreach ($cats as $c)
            $catOptions[] = ['id' => $c['id_faq_category'], 'name' => $c['name'], 'val' => $c['id_faq_category']];

        $this->fields_list = [
            'id_faq_question' => ['title' => 'ID',        'align' => 'center', 'class' => 'fixed-width-xs'],
            'question'        => ['title' => 'Question',  'filter_key' => 'b!question'],
            'id_faq_category' => ['title' => 'Catégorie', 'align' => 'center'],
            'position'        => ['title' => 'Position',  'align' => 'center'],
            'active'          => ['title' => 'Actif',     'align' => 'center', 'active' => 'status', 'type' => 'bool'],
        ];

        $this->fields_form = [
            'legend' => ['title' => 'Question / Réponse'],
            'input'  => [
                [
                    'type'     => 'select',
                    'label'    => 'Catégorie',
                    'name'     => 'id_faq_category',
                    'required' => true,
                    'options'  => ['query' => $catOptions, 'id' => 'id', 'name' => 'name'],
                ],
                [
                    'type'     => 'text',
                    'label'    => 'Question',
                    'name'     => 'question',
                    'lang'     => true,
                    'required' => true,
                ],
                [
                    'type'  => 'textarea',
                    'label' => 'Réponse',
                    'name'  => 'answer',
                    'lang'  => true,
                    'autoload_rte' => true,
                ],
                [
                    'type'  => 'text',
                    'label' => 'Mots-clés (recherche)',
                    'name'  => 'keywords',
                    'lang'  => true,
                    'desc'  => 'Ex : livraison délai gratuit',
                ],
                [
                    'type'  => 'text',
                    'label' => 'Position',
                    'name'  => 'position',
                ],
                [
                    'type'  => 'switch',
                    'label' => 'Actif',
                    'name'  => 'active',
                    'values' => [
                        ['id' => 'active_on',  'value' => 1, 'label' => 'Oui'],
                        ['id' => 'active_off', 'value' => 0, 'label' => 'Non'],
                    ],
                ],
            ],
            'submit' => ['title' => 'Enregistrer'],
        ];
    }
}