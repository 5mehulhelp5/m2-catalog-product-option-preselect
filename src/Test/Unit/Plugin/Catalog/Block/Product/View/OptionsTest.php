<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CatalogProductOptionPreselect\Test\Unit\Plugin\Catalog\Block\Product\View;

use Infrangible\CatalogProductOptionPreselect\Plugin\Catalog\Block\Product\View\Options;
use Magento\Catalog\Model\Product;
use Magento\Catalog\Model\Product\Option;
use Magento\Catalog\Model\Product\Option\Value;
use Magento\Framework\DataObject;
use PHPUnit\Framework\TestCase;
use ReflectionClass;
use ReflectionException;
use RuntimeException;

/**
 * Tests rendering select options with their preselected values chosen.
 */
class OptionsTest extends TestCase
{
    /** @var Product */
    private Product $product;

    /**
     * Creates the product.
     *
     * @return void
     * @throws ReflectionException
     */
    protected function setUp(): void
    {
        $this->product = (new ReflectionClass(Product::class))->newInstanceWithoutConstructor();
    }

    /**
     * Returns option 12 of the given type and group with values 34, 35 and 36, of which the given ones are
     * preselected.
     *
     * @param string $type
     * @param string $group
     * @param int[] $preselectedValueIds
     *
     * @return Option
     */
    private function createOption(string $type, string $group, array $preselectedValueIds): Option
    {
        $values = [];

        foreach ([34, 35, 36] as $valueId) {
            $value = $this->createStub(Value::class);
            $value->method('getOptionTypeId')->willReturn($valueId);
            $isPreselected = in_array($valueId, $preselectedValueIds, true);

            $value->method('getData')->willReturnCallback(
                fn(string $key = ''): ?string => $key === 'preselect' && $isPreselected ? '1' : null
            );
            $values[] = $value;
        }

        $option = $this->createStub(Option::class);
        $option->method('getId')->willReturn('12');
        $option->method('getType')->willReturn($type);
        $option->method('getGroupByType')->willReturn($group);
        $option->method('getValues')->willReturn($group === 'select' ? $values : null);

        return $option;
    }

    /**
     * Renders the option with the plugin and returns the value of the option that the product is configured with
     * while it is rendered.
     *
     * @param Option $option
     *
     * @return mixed
     */
    private function getRenderedValue(Option $option): mixed
    {
        $subject = $this->createStub(\Magento\Catalog\Block\Product\View\Options::class);
        $subject->method('getProduct')->willReturn($this->product);

        $renderedValue = null;

        $html = (new Options())->aroundGetOptionHtml(
            $subject,
            function (Option $renderedOption) use ($option, &$renderedValue): string {
                $this->assertSame($option, $renderedOption);

                $renderedValue = $this->product->getPreconfiguredValues()->getData('options/12');

                return '<option/>';
            },
            $option
        );

        $this->assertSame('<option/>', $html);

        return $renderedValue;
    }

    /**
     * Fails like a block whose rendering fails.
     *
     * @return string
     * @throws RuntimeException
     */
    private function failRendering(): string
    {
        throw new RuntimeException('Rendering failed');
    }

    public function testChoosesThePreselectedValueOfADropDown(): void
    {
        $this->assertSame('35', $this->getRenderedValue($this->createOption('drop_down', 'select', [35])));
        $this->assertFalse($this->product->hasData('preconfigured_values'));
    }

    public function testChoosesTheFirstPreselectedValueOfRadioButtons(): void
    {
        $this->assertSame('35', $this->getRenderedValue($this->createOption('radio', 'select', [35, 36])));
    }

    public function testChoosesAllPreselectedValuesOfCheckboxes(): void
    {
        $this->assertSame(['34', '36'], $this->getRenderedValue($this->createOption('checkbox', 'select', [34, 36])));
    }

    public function testChoosesAllPreselectedValuesOfAMultipleSelect(): void
    {
        $this->assertSame(['35'], $this->getRenderedValue($this->createOption('multiple', 'select', [35])));
    }

    public function testChoosesNothingWithoutPreselectedValue(): void
    {
        $this->assertNull($this->getRenderedValue($this->createOption('drop_down', 'select', [])));
        $this->assertFalse($this->product->hasData('preconfigured_values'));
    }

    public function testIgnoresOptionsOtherThanSelects(): void
    {
        $this->assertNull($this->getRenderedValue($this->createOption('field', 'text', [])));
    }

    public function testKeepsTheValuesOfAConfiguredProduct(): void
    {
        $configuration = new DataObject(['options' => [12 => '36']]);
        $this->product->setData('preconfigured_values', $configuration);

        $this->assertSame('36', $this->getRenderedValue($this->createOption('drop_down', 'select', [35])));
        $this->assertSame($configuration, $this->product->getData('preconfigured_values'));
    }

    public function testRemovesThePreselectedValuesAfterAFailure(): void
    {
        $subject = $this->createStub(\Magento\Catalog\Block\Product\View\Options::class);
        $subject->method('getProduct')->willReturn($this->product);

        try {
            (new Options())->aroundGetOptionHtml(
                $subject,
                $this->failRendering(...),
                $this->createOption('drop_down', 'select', [35])
            );

            $this->fail('The failure of the block was expected');
        } catch (RuntimeException $exception) {
            $this->assertSame('Rendering failed', $exception->getMessage());
        }

        $this->assertFalse($this->product->hasData('preconfigured_values'));
    }
}
