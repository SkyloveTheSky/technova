<?php
/**
 * Creative Elements - live Theme & Page Builder
 *
 * @author    WebshopWorks
 * @copyright 2019-2025 WebshopWorks.com
 * @license   One domain support license
 */
if (!defined('_PS_VERSION_')) {
    exit;
}
class Category extends CategoryCore
{
    /*
    * module: creativeelements
    * date: 2026-04-19 21:31:34
    * version: 2.13.0
    */
    const CE_OVERRIDE = true;
    /*
    * module: creativeelements
    * date: 2026-04-19 21:31:34
    * version: 2.13.0
    */
    public function __construct($idCategory = null, $idLang = null, $idShop = null)
    {
        $isInactiveListedCategory = !$this->active && $GLOBALS['context']->controller instanceof CategoryController && !isset(ObjectModel::$loaded_classes[self::class]);
        parent::__construct($idCategory, $idLang, $idShop);
        if ($isInactiveListedCategory && Tools::getIsset('adtoken') && $id_employee = (int) Tools::getValue('id_employee')
            && Module::getInstanceByName('creativeelements') && CreativeElements::hasAdminToken('AdminCategories')
        ) {
            $this->active = true;
        }
    }
}
