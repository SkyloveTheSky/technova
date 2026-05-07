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

namespace Simpler\Checkout\Http;

if (!defined('_PS_VERSION_')) {
    exit;
}

use Symfony\Component\HttpKernel\Exception\BadRequestHttpException;

class Request extends \Symfony\Component\HttpFoundation\Request
{
    /**
     * Extract shop id from metadata.
     *
     * @param array $from
     *
     * @return int
     */
    public function getShopId(array $from = []): int
    {
        foreach ($from['metadata'] ?? $this->getRequestRawMetaData() as $datum) {
            if ($datum['key'] == 'storeId') {
                return (int) $datum['value'];
            }
        }

        return 0;
    }

    /**
     * Extract extra data from metadata.
     *
     * @param array $from
     *
     * @return array
     */
    public function getMetaData(array $from = []): array
    {
        $metadata = [];
        foreach ($from['metadata'] ?? $this->getRequestRawMetaData() as $datum) {
            $metadata[$datum['key']] = $datum['value'];
        }

        return $metadata;
    }

    /**
     * Get raw metadata from Request
     */
    private function getRequestRawMetaData(): array
    {
        $metadata = [];
        if ($this->requestSupportsAllWithKey()) {
            $metadata = $this->request->all('metadata');
        } else {
            $metadata = $this->request->get('metadata');
        }

        return is_array($metadata) ? $metadata : [];
    }

    /**
     * PrestaShop 9 requires using $this->request->all('metadata') instead of $this->request->get('metadata', []).
     * Older versions of Request::all() do not accept a key parameter, so we detect whether passing a key is supported.
     *
     * @return bool
     */
    private function requestSupportsAllWithKey(): bool
    {
        try {
            $method = new \ReflectionMethod(\Symfony\Component\HttpFoundation\ParameterBag::class, 'all');

            return $method->getNumberOfParameters() >= 1;
        } catch (\Exception $e) {
            // fallback
        }

        return false;
    }

    /**
     * Convert request payload from JSON string to array.
     *
     * @return void
     */
    public function convertJsonStringToArray()
    {
        if ($this->getContentType() != 'json' || !$this->getContent()) {
            return;
        }

        $data = json_decode($this->getContent(), true);

        if (json_last_error() !== JSON_ERROR_NONE) {
            throw new BadRequestHttpException('invalid json body: ' . json_last_error_msg());
        }

        $this->request->replace(is_array($data) ? $data : []);
    }
}
