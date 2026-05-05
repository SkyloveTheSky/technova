<?php
/**
 * Copyright since 2007 PrestaShop SA and Contributors
 * PrestaShop is an International Registered Trademark & Property of PrestaShop SA
 *
 * NOTICE OF LICENSE
 *
 * This source file is subject to the Academic Free License version 3.0
 * that is bundled with this package in the file LICENSE.md.
 * It is also available through the world-wide-web at this URL:
 * https://opensource.org/licenses/AFL-3.0
 * If you did not receive a copy of the license and are unable to
 * obtain it through the world-wide-web, please send an email
 * to license@prestashop.com so we can send you a copy immediately.
 *
 * @author    PrestaShop SA and Contributors <contact@prestashop.com>
 * @copyright Since 2007 PrestaShop SA and Contributors
 * @license   https://opensource.org/licenses/AFL-3.0 Academic Free License version 3.0
 */

namespace Simpler\Checkout\Admin;

if (!defined('_PS_VERSION_')) {
    exit;
}

use PrestaShop\PrestaShop\Adapter\Entity\AdminController;
use PrestaShop\PrestaShop\Adapter\Entity\HelperForm;
use PrestaShop\PrestaShop\Adapter\Entity\Module;
use Simpler\Checkout\Helper\ContextHelper;
use Simpler\Checkout\Helper\OrderHelper;
use Simpler\Checkout\Simpler;

class SettingsForm
{
    /** @var Module */
    private $module;

    /** @var HelperForm */
    private $helper;

    public function __construct($module, HelperForm $helper)
    {
        $this->module = $module;
        $this->helper = $helper;
    }

    public function handleSubmit(): string
    {
        $messages = '';
        foreach ($this->getAllSingleSelectInputs() as $input) {
            $value = \Tools::getValue($input['name']);

            if (isset($input['required']) && $input['required']) {
                if (empty($value) || !\Validate::isGenericName($value)) {
                    $messages .= $this->module->displayError('Invalid value for ' . $input['label']);
                    continue;
                }
            }

            if (isset($input['size'])) {
                if (strlen($value) != $input['size']) {
                    $messages .= $this->module->displayError('Invalid length for value ' . $input['label']);
                    $messages .= strlen($value);
                    continue;
                }
            }

            \Configuration::updateValue($input['name'], $value);
        }

        foreach ($this->getAllMultiSelectInputs() as $input) {
            $name = substr($input['name'], 0, -2);
            $value = \Tools::getValue($name);

            if ($value) {
                \Configuration::updateValue($name, implode(';', \Tools::getValue($name)));
            } else {
                \Configuration::updateValue($name, null);
            }
        }

        if (empty($messages)) {
            return $this->module->displayConfirmation('Settings Updated');
        }

        return $messages;
    }

    public function displayForm()
    {
        $credentialsForm = [
            'form' => [
                'legend' => [
                    'title' => $this->module->l('Credentials'),
                    'icon' => 'icon-lock',
                ],
                'input' => $this->getCredentialsInputs(),
                'submit' => $this->getSubmitButton(),
            ],
        ];
        $settingsForm = [
            'form' => [
                'legend' => [
                    'title' => $this->module->l('Settings'),
                    'icon' => 'icon-wrench',
                ],
                'input' => $this->getAllSettingsInputs(),
                'submit' => $this->getSubmitButton(),
            ],
        ];
        $takeoverForm = [
            'form' => [
                'legend' => [
                    'title' => $this->module->l('Replace PrestaShop Checkout page with Simpler Checkout'),
                    'icon' => 'icon-wrench',
                ],
                'input' => $this->getTakeoverSettingsInputs(),
                'submit' => $this->getSubmitButton(),
            ],
        ];
        $advancedForm = [
            'form' => [
                'legend' => [
                    'title' => $this->module->l('Advanced'),
                    'icon' => 'icon-wrench',
                ],
                'input' => $this->getAdvancedSettingsInputs(),
                'submit' => $this->getSubmitButton(),
            ],
        ];

        // Module, token and currentIndex
        $this->helper->name_controller = $this->module->name;
        $this->helper->token = \Tools::getAdminTokenLite('AdminModules');
        $this->helper->currentIndex = AdminController::$currentIndex . '&'
            . http_build_query(['configure' => $this->module->name]);
        $this->helper->submit_action = 'submit' . $this->module->name;

        // Default language
        $this->helper->default_form_language
            = (int) \Configuration::get('PS_LANG_DEFAULT');

        foreach ($this->getAllSingleSelectInputs() as $input) {
            $name = $input['name'];
            $this->helper->fields_value[$name] = \Tools::getValue(
                $name,
                \Configuration::get($name, null, null, null, $input['default'] ?? false)
            );
        }

        foreach ($this->getAllMultiSelectInputs() as $input) {
            $config_name = substr($input['name'], 0, -2);
            $this->helper->fields_value[$input['name']] = \Tools::getValue(
                $config_name,
                explode(';', \Configuration::get($config_name, null, null, null, $input['default'] ?? false))
            );
        }

        return $this->helper->generateForm([$credentialsForm, $settingsForm, $takeoverForm, $advancedForm]);
    }

    private function getCredentialsInputs(): array
    {
        return [
            [
                'type' => 'text',
                'label' => 'App ID',
                'name' => Simpler::APP_ID_KEY,
                'size' => 36,
                'required' => true,
            ],
            [
                'type' => 'text',
                'label' => 'App Secret',
                'name' => Simpler::APP_PASSWORD_KEY,
                'required' => true,
            ],
        ];
    }

    private function getAdvancedSettingsInputs(): array
    {
        return [
            [
                'type' => 'switch',
                'label' => 'Connect to Test Simpler Server',
                'desc' => 'Use this only when instructed by a member of the Simpler Integrations team',
                'name' => Simpler::USE_SANDBOX_CONNECTION,
                'is_bool' => true,
                'values' => [
                    [
                        'id' => 'active_on',
                        'value' => true,
                        'label' => 'Yes',
                    ],
                    [
                        'id' => 'active_off',
                        'value' => false,
                        'label' => 'No',
                    ],
                ],
            ],
            [
                'type' => 'switch',
                'label' => 'Show detailed payment info',
                'desc' => 'Show the exact payment method used via Simpler (e.g. Credit Card, Google Pay).',
                'name' => Simpler::SHOW_DETAILED_PAYMENT_INFO,
                'is_bool' => true,
                'values' => [
                    [
                        'id' => 'active_on',
                        'value' => true,
                        'label' => 'Yes',
                    ],
                    [
                        'id' => 'active_off',
                        'value' => false,
                        'label' => 'No',
                    ],
                ],
            ],
            [
                'type' => 'switch',
                'label' => 'Experimental speed up',
                'desc' => 'Speed up the checkout - some plugins that rely on hooks might not be used',
                'name' => Simpler::EXPERIMENTAL_SPEEDUP_SKIP_OBJECT_MODEL_UPDATES,
                'is_bool' => false,
                'values' => [
                    [
                        'id' => 'active_on',
                        'value' => true,
                        'label' => 'Yes',
                    ],
                    [
                        'id' => 'active_off',
                        'value' => false,
                        'label' => 'No',
                    ],
                ],
            ],
        ];
    }

    private function getTakeoverSettingsInputs(): array
    {
        return [
            [
                'type' => 'switch',
                'label' => 'Replace Native Checkout with Simpler',
                'desc' => 'Enable this option to replace the default PrestaShop checkout page with Simpler’s fully integrated solution, providing the best-converting checkout experience with payment methods, shipping options, and loyalty integrations – all without additional technical effort.
If disabled, Simpler will work alongside your existing checkout as an express one-click alternative. Place the Simpler button on product pages, mini carts, cart pages, or the checkout page, offering returning shoppers a faster, seamless checkout experience – reducing checkout time to as little as 6 seconds.',
                'name' => Simpler::TAKEOVER_CHECKOUT,
                'is_bool' => true,
                'default' => false,
                'values' => [
                    [
                        'id' => 'active_on',
                        'value' => true,
                        'label' => 'Yes',
                    ],
                    [
                        'id' => 'active_off',
                        'value' => false,
                        'label' => 'No',
                    ],
                ],
            ],
        ];
    }

    private function getExcludedProductCategoriesInput(): array
    {
        $categories = [];
        $repo_categories = \Category::getCategories(ContextHelper::getLanguageId());

        foreach ($repo_categories as $parent_category) {
            foreach ($parent_category as $category) {
                $categories[] = $category['infos'];
            }
        }

        return [
            [
                'type' => 'select',
                'label' => $this->module->l('Excluded Product Categories Filter'),
                'desc' => $this->module->l('List of product categories in which Simpler button will be disabled'),
                'name' => Simpler::EXCLUDED_PRODUCT_CATEGORIES . '[]',
                'multiple' => true,
                'class' => 'chosen',
                'options' => [
                    'query' => $categories,
                    'id' => 'id_category',
                    'name' => 'name',
                ],
            ],
        ];
    }

    private function getOrderStatusInput(array $availableStatuses = []): array
    {
        $options = [];
        foreach ($availableStatuses as $status) {
            $options[] = [
                'id' => $status['id_order_state'],
                'name' => $status['name'],
            ];
        }

        return [
            [
                'type' => 'select',
                'label' => $this->module->l('Order status'),
                'desc' => $this->module->l('Order\'s status when submitted through Simpler Checkout'),
                'name' => Simpler::ORDER_STATUS,
                'default' => \Configuration::get(Simpler::DEFAULT_ORDER_STATUS),
                'class' => 'fixed-width-xxl',
                'options' => [
                    'query' => $options,
                    'id' => 'id',
                    'name' => 'name',
                ],
            ],
        ];
    }

    private function getPendingStatusInput(array $availableStatuses = []): array
    {
        $options = [];
        foreach ($availableStatuses as $status) {
            $options[] = [
                'id' => $status['id_order_state'],
                'name' => $status['name'],
            ];
        }

        $default_pending_status = \Configuration::get(Simpler::DEFAULT_PENDING_STATUS);

        if (!$default_pending_status) {
            $default_pending_status = OrderHelper::getSimplerPendingStatusId(); 
        }

        if (!$default_pending_status) {
            $default_pending_status = OrderHelper::installSimplerPendingStatusId();
        }

        return [
            [
                'type' => 'select',
                'label' => $this->module->l('Pending payment status'),
                'desc' => $this->module->l('Order\'s pending payment status when paid via asynchronous payments'),
                'name' => Simpler::PENDING_STATUS,
                'default' => $default_pending_status,
                'class' => 'fixed-width-xxl',
                'options' => [
                    'query' => $options,
                    'id' => 'id',
                    'name' => 'name',
                ],
            ],
        ];
    }

    private function getErrorStatusInput(array $availableStatuses = []): array
    {
        $options = [];
        foreach ($availableStatuses as $status) {
            $options[] = [
                'id' => $status['id_order_state'],
                'name' => $status['name'],
            ];
        }

        return [
            [
                'type' => 'select',
                'label' => $this->module->l('Error status'),
                'desc' => $this->module->l('Order\'s error status when an asynchronous payment fails'),
                'name' => Simpler::ERROR_STATUS,
                'default' => \Configuration::get(Simpler::DEFAULT_ERROR_STATUS),
                'class' => 'fixed-width-xxl',
                'options' => [
                    'query' => $options,
                    'id' => 'id',
                    'name' => 'name',
                ],
            ],
        ];
    }

    private function getSubmitButton()
    {
        return [
            'title' => $this->module->l('Save'),
            'class' => 'btn btn-default pull-right',
        ];
    }

    private function getAllSingleSelectInputs(): array
    {
        return array_merge(
            $this->getCredentialsInputs(),
            $this->getOrderStatusInput(),
            $this->getPendingStatusInput(),
            $this->getErrorStatusInput(),
            $this->getTakeoverSettingsInputs(),
            $this->getAdvancedSettingsInputs()
        );
    }

    private function getAllMultiSelectInputs(): array
    {
        return $this->getExcludedProductCategoriesInput();
    }

    private function getAllSettingsInputs(): array
    {
        return array_merge(
            $this->getOrderStatusInput(\OrderState::getOrderStates(ContextHelper::getLanguageId())),
            $this->getPendingStatusInput(\OrderState::getOrderStates(ContextHelper::getLanguageId())),
            $this->getErrorStatusInput(\OrderState::getOrderStates(ContextHelper::getLanguageId())),
            $this->getExcludedProductCategoriesInput()
        );
    }
}
