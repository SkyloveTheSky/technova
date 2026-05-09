<?php

declare(strict_types=1);

if (!defined('_PS_VERSION_')) {
    exit;
}

/**
 * Legacy compare controller — redirects to home.
 * Comparison is now handled via the modal in the floating bar.
 */
class technova_compareCompareModuleFrontController extends ModuleFrontController
{
    protected function canonicalRedirection(string $canonical_url = ''): void {}

    public function initContent(): void
    {
        Tools::redirect($this->context->link->getPageLink('index'));
    }
}
