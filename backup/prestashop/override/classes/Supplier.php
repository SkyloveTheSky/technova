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
class Supplier extends SupplierCore
{
    /*
    * module: creativeelements
    * date: 2026-04-19 21:31:33
    * version: 2.13.0
    */
    const CE_OVERRIDE = true;
    /*
    * module: creativeelements
    * date: 2026-04-19 21:31:33
    * version: 2.13.0
    */
    public function __construct($id = null, $idLang = null)
    {
        $isInactiveListedSupplier = !$this->active && $GLOBALS['context']->controller instanceof SupplierController && !SupplierController::$initialized;
        parent::__construct($id, $idLang);
        if ($isInactiveListedSupplier && Tools::getIsset('adtoken') && Tools::getIsset('id_employee')
            && Module::getInstanceByName('creativeelements') && CreativeElements::hasAdminToken('AdminSuppliers')
        ) {
            $this->active = true;
        }
    }
}
