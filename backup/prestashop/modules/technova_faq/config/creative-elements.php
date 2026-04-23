<?php
/**
 * Creative Elements Integration
 */
return [
    'widgets' => [
        'tn_faq' => [
            'name' => 'TechNova FAQ',
            'description' => 'Affiche les FAQ avec catégories et recherche',
            'icon' => 'icon-question',
            'group' => 'TechNova',
            'module' => 'technova_faq',
            'enabled' => true,
            'params' => [
                'title' => [
                    'type' => 'text',
                    'label' => 'Titre',
                    'default' => 'FAQ'
                ]
            ]
        ]
    ]
];
