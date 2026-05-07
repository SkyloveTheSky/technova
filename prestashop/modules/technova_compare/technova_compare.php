<?php

declare(strict_types=1);

if (!defined('_PS_VERSION_')) {
    exit;
}

/**
 * Technova Compare - Product comparison module for PrestaShop 8.x.
 */

// Load module dependencies
require_once dirname(__FILE__) . '/models/CompareProduct.php';
require_once dirname(__FILE__) . '/models/CompareCookieManager.php';
require_once dirname(__FILE__) . '/models/CompareSessionManager.php';
require_once dirname(__FILE__) . '/models/CompareFeatureBuilder.php';
require_once dirname(__FILE__) . '/models/CompareValidator.php';
require_once dirname(__FILE__) . '/models/CompareLogger.php';
require_once dirname(__FILE__) . '/src/Repository/CompareRepository.php';
require_once dirname(__FILE__) . '/src/Form/CompareConfigurationType.php';

class Technova_Compare extends Module
{
    /**
     * Module constructor.
     */
    public function __construct()
    {
        $this->name = 'technova_compare';
        $this->tab = 'front_office_features';
        $this->version = '1.0.0';
        $this->author = 'Ton Nom';
        $this->need_instance = 0;
        $this->bootstrap = true;

        parent::__construct();

        $this->displayName = $this->trans(
            'Technova Product Compare',
            [],
            'Modules.Technovacompare.Admin'
        );

        $this->description = $this->trans(
            'Allows customers to compare products side by side.',
            [],
            'Modules.Technovacompare.Admin'
        );

        $this->ps_versions_compliancy = [
            'min' => '8.0.0',
            'max' => _PS_VERSION_,
        ];
    }

    /**
     * Install module
     */
    public function install(): bool
    {
        return parent::install()
            && $this->installDatabase()
            && $this->registerHooks()
            && $this->installConfiguration();
    }

    /**
     * Uninstall module
     */
    public function uninstall(): bool
    {
        return parent::uninstall()
            && $this->uninstallDatabase()
            && $this->uninstallConfiguration();
    }

    /**
     * Register hooks used by the module.
     */
    protected function registerHooks(): bool
    {
        return $this->registerHook([
            'displayHeader',
            'displayProductActions',
            'actionFrontControllerSetMedia',
            // Product listing (category/search/home) button
            'displayProductPriceBlock',
        ]);
    }

    /**
     * Install database tables
     */
    protected function installDatabase(): bool
    {
        return $this->runSqlFile(dirname(__FILE__) . '/sql/install.sql');
    }

    /**
     * Remove database tables
     */
    protected function uninstallDatabase(): bool
    {
        return $this->runSqlFile(dirname(__FILE__) . '/sql/uninstall.sql');
    }

    /**
     * Execute an SQL file shipped with the module.
     *
     * The shipped SQL uses `ps_` as a placeholder prefix.
     */
    private function runSqlFile(string $path): bool
    {
        if (!is_file($path) || !is_readable($path)) {
            return false;
        }

        $sql = (string) file_get_contents($path);
        $sql = str_replace('`ps_', '`' . _DB_PREFIX_, $sql);
        $sql = str_replace(' ps_', ' ' . _DB_PREFIX_, $sql);

        $queries = array_filter(array_map('trim', preg_split('/;\s*[\r\n]+/', $sql) ?: []));
        foreach ($queries as $query) {
            if (!Db::getInstance()->execute($query)) {
                return false;
            }
        }

        return true;
    }

    /**
     * Install default configuration
     */
    protected function installConfiguration(): bool
    {
        return Configuration::updateValue(
            'TECHNOVA_COMPARE_MAX_PRODUCTS',
            4
        ) && Configuration::updateValue(
            'TECHNOVA_COMPARE_SAME_CATEGORY',
            false
        );
    }

    /**
     * Remove configuration
     */
    protected function uninstallConfiguration(): bool
    {
        return Configuration::deleteByName('TECHNOVA_COMPARE_MAX_PRODUCTS')
            && Configuration::deleteByName('TECHNOVA_COMPARE_SAME_CATEGORY');
    }
    
    /**
     * Load CSS and JS files
     */
    public function hookActionFrontControllerSetMedia(): void
    {
        $this->context->controller->registerStylesheet(
            'technova-compare-style',
            'modules/' . $this->name . '/views/css/front.css',
            [
                'media' => 'all',
                'priority' => 150,
            ]
        );
        $this->context->controller->registerJavascript(
            'technova-compare-script',
            'modules/' . $this->name . '/views/js/front.js',
            [
                'position' => 'bottom',
                'priority' => 150,
            ]
        );

        // Comparison page enhancements (only when needed)
        if ($this->context->controller instanceof ModuleFrontController
            && $this->context->controller->module
            && $this->context->controller->module->name === $this->name
            && $this->context->controller->php_self === 'compare'
        ) {
            $this->context->controller->registerStylesheet(
                'technova-compare-compare-style',
                'modules/' . $this->name . '/views/css/compare.css',
                [
                    'media' => 'all',
                    'priority' => 151,
                ]
            );
            $this->context->controller->registerJavascript(
                'technova-compare-compare-script',
                'modules/' . $this->name . '/views/js/compare.js',
                [
                    'position' => 'bottom',
                    'priority' => 151,
                ]
            );
        }

        $ajaxUrl = $this->context->link->getModuleLink($this->name, 'ajax', [], true);
        $compareUrl = $this->context->link->getModuleLink($this->name, 'compare', [], true);

        // Generate a stable token that survives PS 8.2 session regeneration.
        // The session token (Tools::getToken) can change between page load and
        // the AJAX request; the stable token is based on the shop's _COOKIE_KEY_
        // which never changes, so it is reliably accepted by the AJAX controller.
        $stableToken = md5(_COOKIE_KEY_ . 'technova_compare' . (string) $this->context->shop->id);

        Media::addJsDef([
            'technovaCompareConfig' => [
                'ajaxUrl'      => $ajaxUrl,
                'compareUrl'   => $compareUrl,
                'token'        => $stableToken,
                'maxProducts'  => (int) (Configuration::get('TECHNOVA_COMPARE_MAX_PRODUCTS') ?: 4),
            ],
        ]);
    }

    /**
     * Display compare button 
     */
    public function hookDisplayProductActions(array $params): string
    {
        $this->context->smarty->assign([
            'id_product' => (int) $params['product']['id_product'],
            'csrf_token' => (string) Tools::getToken(false),
        ]);

        return $this->fetch(
            'module:' . $this->name . '/views/templates/front/compare-button.tpl'
        );
    }

    /**
     * Display compare button in product listings (category/search/home).
     */
    public function hookDisplayProductPriceBlock(array $params): string
    {
        // Only render in listing context
        if (!isset($params['product']) || empty($params['product']['id_product'])) {
            return '';
        }

        // Some themes call this hook multiple times per product; restrict to a sensible spot.
        if (isset($params['type']) && !in_array((string) $params['type'], ['after_price', 'before_price', 'unit_price'], true)) {
            return '';
        }

        $this->context->smarty->assign([
            'id_product' => (int) $params['product']['id_product'],
            'csrf_token' => (string) Tools::getToken(false),
            'is_listing' => true,
        ]);

        return $this->fetch('module:' . $this->name . '/views/templates/front/compare-button.tpl');
    }

    /**
     * Display floating bar in header
     */
    public function hookDisplayHeader(): string
    {
        $maxProducts = (int) (Configuration::get('TECHNOVA_COMPARE_MAX_PRODUCTS') ?: 4);
        $compareUrl = $this->context->link->getModuleLink($this->name, 'compare', [], true);

        $this->context->smarty->assign([
            'max_products' => $maxProducts,
            'csrf_token' => (string) Tools::getToken(false),
            'compare_url' => $compareUrl,
        ]);

        return $this->fetch(
            'module:' . $this->name . '/views/templates/front/floating-bar.tpl'
        );
    }

    /**
     * Get configuration page content
     */
    public function getContent(): string
    {
        $output = '';

        // Handle POST
        if (Tools::isSubmit('submit' . $this->name . 'Configuration')) {
            $maxProducts = (int) Tools::getValue('TECHNOVA_COMPARE_MAX_PRODUCTS', 4);

            // Validate
            if ($maxProducts < 2 || $maxProducts > 10) {
                $output .= $this->displayError($this->trans('Maximum products must be between 2 and 10', [], 'Modules.Technovacompare.Admin'));
            } else {
                Configuration::updateValue('TECHNOVA_COMPARE_MAX_PRODUCTS', $maxProducts);
                Configuration::updateValue(
                    'TECHNOVA_COMPARE_SAME_CATEGORY',
                    (int) Tools::getValue('TECHNOVA_COMPARE_SAME_CATEGORY', 0)
                );

                $output .= $this->displayConfirmation($this->trans('Settings updated successfully', [], 'Modules.Technovacompare.Admin'));
            }
        }

        // Display form
        $output .= $this->renderConfigurationForm();

        return $output;
    }

    /**
     * Render configuration form.
     *
     * In PrestaShop 8, HelperForm reads current values exclusively from
     * $helper->fields_value — the inline 'value' key inside the field
     * definition is ignored and causes "Undefined array key" warnings.
     */
    private function renderConfigurationForm(): string
    {
        $helper = new HelperForm();
        $helper->submit_action   = 'submit' . $this->name . 'Configuration';
        $helper->currentIndex    = AdminController::$currentIndex;
        $helper->token           = Tools::getAdminTokenLite('AdminModules');
        $helper->module          = $this;
        $helper->name_controller = $this->name;
        $helper->identifier      = 'id_' . $this->name;
        $helper->title           = $this->displayName;
        $helper->show_toolbar    = true;
        $helper->toolbar_scroll  = true;
        $helper->default_form_language = (int) Configuration::get('PS_LANG_DEFAULT');

        // PS 8: current values MUST be provided here, not inside the field definition
        $helper->fields_value = [
            'TECHNOVA_COMPARE_MAX_PRODUCTS'  => (int) (Configuration::get('TECHNOVA_COMPARE_MAX_PRODUCTS') ?: 4),
            'TECHNOVA_COMPARE_SAME_CATEGORY' => (int) (Configuration::get('TECHNOVA_COMPARE_SAME_CATEGORY') ?: 0),
        ];

        $fields_form = [
            'form' => [
                'legend' => [
                    'title' => $this->trans('Settings', [], 'Modules.Technovacompare.Admin'),
                    'icon'  => 'icon-cogs',
                ],
                'input' => [
                    [
                        'type'     => 'text',
                        'label'    => $this->trans('Maximum Products Allowed', [], 'Modules.Technovacompare.Admin'),
                        'name'     => 'TECHNOVA_COMPARE_MAX_PRODUCTS',
                        'required' => true,
                        'hint'     => $this->trans('Number of products that can be compared (2-10)', [], 'Modules.Technovacompare.Admin'),
                    ],
                    [
                        'type'   => 'switch',
                        'label'  => $this->trans('Restrict to Same Category', [], 'Modules.Technovacompare.Admin'),
                        'name'   => 'TECHNOVA_COMPARE_SAME_CATEGORY',
                        'is_bool' => true,
                        'values' => [
                            [
                                'id'    => 'TECHNOVA_COMPARE_SAME_CATEGORY_on',
                                'value' => 1,
                                'label' => $this->trans('Enabled', [], 'Modules.Technovacompare.Admin'),
                            ],
                            [
                                'id'    => 'TECHNOVA_COMPARE_SAME_CATEGORY_off',
                                'value' => 0,
                                'label' => $this->trans('Disabled', [], 'Modules.Technovacompare.Admin'),
                            ],
                        ],
                    ],
                ],
                'submit' => [
                    'title' => $this->trans('Save', [], 'Modules.Technovacompare.Admin'),
                    'class' => 'btn btn-default pull-right',
                ],
            ],
        ];

        return $helper->generateForm([$fields_form]);
    }
}