<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace SprykerShop\Yves\ProductMeasurementUnitWidget\Widget;

use Generated\Shared\Transfer\ItemTransfer;
use Spryker\Yves\Kernel\Widget\AbstractWidget;
use Symfony\Component\HttpFoundation\Request;

/**
 * @method \SprykerShop\Yves\ProductMeasurementUnitWidget\ProductMeasurementUnitWidgetFactory getFactory()
 */
class CartProductMeasurementUnitQuantitySelectorWidget extends AbstractWidget
{
    /**
     * @var string
     */
    protected const PARAMETER_ITEM_TRANSFER = 'itemTransfer';

    /**
     * @var string
     */
    protected const PARAMETER_QUANTITY_SALES_UNIT = 'quantitySalesUnit';

    /**
     * @var string
     */
    protected const PARAMETER_QUANTITY_SALES_UNIT_PRECISION = 'quantitySalesUnitPrecision';

    /**
     * @var string
     */
    protected const PARAMETER_NUMBER_FORMAT_CONFIG = 'numberFormatConfig';

    /**
     * @uses \Spryker\Yves\Http\Plugin\Application\HttpApplicationPlugin::SERVICE_REQUEST_STACK
     */
    protected const string SERVICE_REQUEST_STACK = 'request_stack';

    protected const string REQUEST_ATTRIBUTE_NUMBER_FORMAT_CONFIGS = '_product_measurement_unit_widget_number_format_configs';

    public function __construct(ItemTransfer $itemTransfer)
    {
        $this->addItemTransferParameter($itemTransfer);
        $this->addQuantitySalesUnitParameter($itemTransfer);
        $this->addQuantitySalesUnitPrecisionParameter($itemTransfer);
        $this->addNumberFormatConfigParameter();
    }

    public static function getName(): string
    {
        return 'CartProductMeasurementUnitQuantitySelectorWidget';
    }

    public static function getTemplate(): string
    {
        return '@ProductMeasurementUnitWidget/views/cart-product-measurement-unit-quantity-selector/cart-product-measurement-unit-quantity-selector.twig';
    }

    protected function addItemTransferParameter(ItemTransfer $itemTransfer): void
    {
        $this->addParameter(static::PARAMETER_ITEM_TRANSFER, $itemTransfer);
    }

    protected function addQuantitySalesUnitParameter(ItemTransfer $itemTransfer): void
    {
        $this->addParameter(static::PARAMETER_QUANTITY_SALES_UNIT, $itemTransfer->getQuantitySalesUnit());
    }

    protected function addQuantitySalesUnitPrecisionParameter(ItemTransfer $itemTransfer): void
    {
        $quantitySalesUnitPrecision = null;
        if ($itemTransfer->getQuantitySalesUnit() !== null) {
            $quantitySalesUnitPrecision = $itemTransfer->getQuantitySalesUnit()->getValue() / $itemTransfer->getQuantitySalesUnit()->getPrecision();
        }

        $this->addParameter(static::PARAMETER_QUANTITY_SALES_UNIT_PRECISION, $quantitySalesUnitPrecision);
    }

    protected function addNumberFormatConfigParameter(): void
    {
        $this->addParameter(
            static::PARAMETER_NUMBER_FORMAT_CONFIG,
            $this->getNumberFormatConfig($this->getFactory()->getLocaleClient()->getCurrentLocale()),
        );
    }

    /**
     * @return array<string, mixed>
     */
    protected function getNumberFormatConfig(string $localeName): array
    {
        $request = $this->findMainRequest();
        $numberFormatConfigs = (array)$request?->attributes->get(static::REQUEST_ATTRIBUTE_NUMBER_FORMAT_CONFIGS, []);

        if (!isset($numberFormatConfigs[$localeName])) {
            $numberFormatConfigs[$localeName] = $this->getFactory()
                ->getUtilNumberService()
                ->getNumberFormatConfig($localeName)
                ->toArray();
            $request?->attributes->set(static::REQUEST_ATTRIBUTE_NUMBER_FORMAT_CONFIGS, $numberFormatConfigs);
        }

        return $numberFormatConfigs[$localeName];
    }

    protected function findMainRequest(): ?Request
    {
        return $this->getGlobalContainer()->get(static::SERVICE_REQUEST_STACK)->getMainRequest();
    }
}
