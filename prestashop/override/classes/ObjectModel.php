<?php
/**
 * Creative Slider - Responsive Slideshow Module
 * https://creativeslider.webshopworks.com
 *
 * @author    WebshopWorks <info@webshopworks.com>
 * @copyright 2015-2024 WebshopWorks
 * @license   One Domain Licence
 *
 * Not allowed to resell or redistribute this software
 */
if (!defined('_PS_VERSION_')) {
    exit;
}
abstract class ObjectModel extends ObjectModelCore
{
    /*
    * module: layerslider
    * date: 2026-04-19 21:35:49
    * version: 6.6.11
    */
    public function __construct($id = null, $id_lang = null, $id_shop = null)
    {
        parent::__construct($id, $id_lang, $id_shop);
        if (version_compare(_PS_VERSION_, '1.7.1', '<') && !defined('_PS_ADMIN_DIR_')) {
            $class = get_class($this);
            $map = [
                'CategoriesClass' => 'description',
                'NewsClass' => 'content',
            ];
            if (isset($map[$class]) && ($ls = Module::getInstanceByName('layerslider'))) {
                $ls->filterShortcode($this->{$map[$class]});
            }
        }
    }
}
