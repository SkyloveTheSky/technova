<?php

declare(strict_types=1);

if (!defined('_PS_VERSION_')) {
    exit;
}

/**
 * Class CompareConfigurationType
 * Configuration form for module
 */
class CompareConfigurationType
{
    /**
     * Get configuration form fields
     */
    public static function getFormFields(): array
    {
        return [
            [
                'type' => 'text',
                'label' => 'Maximum Products Allowed',
                'name' => 'TECHNOVA_COMPARE_MAX_PRODUCTS',
                'value' => (int) Configuration::get('TECHNOVA_COMPARE_MAX_PRODUCTS'),
                'required' => true,
                'hint' => 'Number of products that can be compared (2-10)',
            ],
            [
                'type' => 'switch',
                'label' => 'Restrict to Same Category',
                'name' => 'TECHNOVA_COMPARE_SAME_CATEGORY',
                'values' => [
                    [
                        'id' => 'TECHNOVA_COMPARE_SAME_CATEGORY_on',
                        'value' => 1,
                        'label' => 'Enabled',
                    ],
                    [
                        'id' => 'TECHNOVA_COMPARE_SAME_CATEGORY_off',
                        'value' => 0,
                        'label' => 'Disabled',
                    ],
                ],
                'is_bool' => true,
                'value' => (int) Configuration::get('TECHNOVA_COMPARE_SAME_CATEGORY'),
            ],
        ];
    }

    /**
     * Validate form data
     */
    public static function validateData(array $data): array
    {
        $errors = [];
        $maxProducts = (int) ($data['TECHNOVA_COMPARE_MAX_PRODUCTS'] ?? 4);

        if ($maxProducts < 2 || $maxProducts > 10) {
            $errors[] = 'Maximum products must be between 2 and 10';
        }

        return $errors;
    }
}

