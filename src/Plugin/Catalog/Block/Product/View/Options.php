<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CatalogProductOptionPreselect\Plugin\Catalog\Block\Product\View;

use Magento\Catalog\Api\Data\ProductCustomOptionInterface;
use Magento\Catalog\Model\Product\Option;
use Magento\Framework\DataObject;

/**
 * Renders the preselected values of a select option as chosen. Magento's blocks of the option types show the values
 * that the product is configured with, so the preselected values are set as configuration while the option is
 * rendered. A product that is configured already, like a cart item or wish list item that is edited, keeps its values.
 */
class Options
{
    /** @var string[] */
    private const MULTIPLE_TYPES = [
        ProductCustomOptionInterface::OPTION_TYPE_CHECKBOX,
        ProductCustomOptionInterface::OPTION_TYPE_MULTIPLE
    ];

    /**
     * Renders the option with its preselected values chosen, unless the product is configured already.
     *
     * @param \Magento\Catalog\Block\Product\View\Options $subject
     * @param callable $proceed
     * @param Option $option
     *
     * @phpstan-param callable(Option): string $proceed
     *
     * @return string
     */
    public function aroundGetOptionHtml(
        \Magento\Catalog\Block\Product\View\Options $subject,
        callable $proceed,
        Option $option
    ): string {
        $product = $subject->getProduct();
        $preselectedValue = $this->getPreselectedValue($option);

        if ($preselectedValue === null || $product->hasData('preconfigured_values')) {
            return $proceed($option);
        }

        $product->setData(
            'preconfigured_values',
            new DataObject(['options' => [$option->getId() => $preselectedValue]])
        );

        try {
            return $proceed($option);
        } finally {
            // other blocks of the product page, like the ones of bundle products, treat configured products differently
            $product->unsetData('preconfigured_values');
        }
    }

    /**
     * Returns the IDs of the preselected values of a select option.
     *
     * Checkboxes and multiple selects get the list of IDs, the other types the first one; null if the option is no
     * select option or has no preselected value.
     *
     * @param Option $option
     *
     * @return string|string[]|null
     */
    public function getPreselectedValue(Option $option): string|array|null
    {
        if ($option->getGroupByType() !== ProductCustomOptionInterface::OPTION_GROUP_SELECT) {
            return null;
        }

        $valueIds = [];

        foreach ($option->getValues() ?? [] as $value) {
            if ($value instanceof DataObject && $value->getData('preselect')) {
                $valueIds[] = (string)$value->getOptionTypeId();
            }
        }

        if (count($valueIds) === 0) {
            return null;
        }

        return in_array($option->getType(), self::MULTIPLE_TYPES, true) ? $valueIds : $valueIds[0];
    }
}
