<?php

declare(strict_types=1);

if (!defined('_PS_VERSION_')) {
    exit;
}

/**
 * Class AdminCompareConfigurationController
 * Back-office controller for module configuration
 */
class AdminCompareConfigurationController extends ModuleAdminController
{
    /**
     * Constructor
     */
    public function __construct()
    {
        parent::__construct();

        $this->bootstrap = true;
        $this->module = Module::getInstanceByName('technova_compare');
        $this->page_header_toolbar_title = $this->l('Product Comparison Configuration');
    }

    /**
     * Initialize controller
     */
    public function init(): void
    {
        parent::init();
    }

    /**
     * Render configuration page
     */
    public function renderForm(): string
    {
        // Build HelperForm
        $helper = new HelperForm();
        $helper->submit_action = 'submit' . $this->module->name . 'Configuration';
        $helper->currentIndex = AdminController::$currentIndex;
        $helper->token = Tools::getAdminTokenLite('AdminModules');
        $helper->module = $this->module;
        $helper->name_controller = $this->module->name;
        $helper->identifier = $this->identifier;

        // Language
        $helper->default_form_language = (int) Configuration::get('PS_LANG_DEFAULT');
        $helper->allow_employee_form_language = (int) Configuration::get('PS_LANG_DEFAULT');

        // Title and buttons
        $helper->title = $this->l('Module Configuration');
        $helper->show_toolbar = true;
        $helper->toolbar_scroll = true;
        $helper->ps_back_url = AdminController::$currentIndex . '&configure=' . $this->module->name . '&token=' . Tools::getAdminTokenLite('AdminModules');

        // Prepare form fields
        $form = [
            'form' => [
                'legend' => [
                    'title' => $this->l('Settings'),
                    'icon' => 'icon-cogs',
                ],
                'input' => [
                    [
                        'type' => 'text',
                        'label' => $this->l('Maximum Products Allowed'),
                        'name' => 'TECHNOVA_COMPARE_MAX_PRODUCTS',
                        'value' => (int) Configuration::get('TECHNOVA_COMPARE_MAX_PRODUCTS'),
                        'required' => true,
                        'hint' => $this->l('Number of products that can be compared (2-10)'),
                    ],
                    [
                        'type' => 'switch',
                        'label' => $this->l('Restrict to Same Category'),
                        'name' => 'TECHNOVA_COMPARE_SAME_CATEGORY',
                        'values' => [
                            [
                                'id' => 'TECHNOVA_COMPARE_SAME_CATEGORY_on',
                                'value' => 1,
                                'label' => $this->l('Enabled'),
                            ],
                            [
                                'id' => 'TECHNOVA_COMPARE_SAME_CATEGORY_off',
                                'value' => 0,
                                'label' => $this->l('Disabled'),
                            ],
                        ],
                        'is_bool' => true,
                        'value' => (int) Configuration::get('TECHNOVA_COMPARE_SAME_CATEGORY'),
                    ],
                ],
                'submit' => [
                    'title' => $this->l('Save'),
                    'class' => 'btn btn-default pull-right',
                    'name' => 'submit' . $this->module->name . 'Configuration',
                ],
            ],
        ];

        return $helper->generateForm([$form]);
    }

    /**
     * Post process
     */
    public function postProcess(): void
    {
        if (Tools::isSubmit('submit' . $this->module->name . 'Configuration')) {
            $maxProducts = (int) Tools::getValue('TECHNOVA_COMPARE_MAX_PRODUCTS');

            // Validate
            if ($maxProducts < 2 || $maxProducts > 10) {
                $this->errors[] = $this->l('Maximum products must be between 2 and 10');
                return;
            }

            Configuration::updateValue('TECHNOVA_COMPARE_MAX_PRODUCTS', $maxProducts);
            Configuration::updateValue(
                'TECHNOVA_COMPARE_SAME_CATEGORY',
                (int) Tools::getValue('TECHNOVA_COMPARE_SAME_CATEGORY')
            );

            $this->confirmations[] = $this->l('Settings updated successfully');
        }
    }

    /**
     * Render view
     */
    public function renderView(): ?string
    {
        return null;
    }

    /**
     * Render list
     */
    public function renderList(): ?string
    {
        return null;
    }
}
