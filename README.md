# Infrangible Catalog Product Option Preselect

Lets you mark values of select options that are already selected when the product page opens, so shoppers start
with the most common choice.

## Behavior

- The values of select options (Drop-down, Radio Buttons, Checkbox, Multiple Select and other types of the group
  "Select", like "Select2" of the module
  [Catalog Product Option Select2](https://www.infrangible.dev/modules/catalog-product-option-select2)) get the
  checkbox "Preselect" in the product form.
- On the product page, the preselected values are chosen when the page is delivered: the server renders them as
  selected, the same way Magento shows the values of an edited cart item. No script has to run for it, and the price
  shown includes them.
- For checkboxes and multiple selects, all preselected values are chosen; for the other types, the first one.
- When a cart item or wish list item is edited, the values chosen for it stay; the preselected values only apply to
  products that are not configured yet.
- Shoppers can change or clear the choice as usual.
- Other places where products are configured, like the admin, are not affected. To use a value for products that are
  added to the cart without the product page, combine the module with
  [Catalog Product Option Default](https://www.infrangible.dev/modules/catalog-product-option-default).

## Configuration

Open a product in the admin, go to Customizable Options and tick "Preselect" on the values that should be chosen when
the product page opens. There are no settings.

## Requirements

- Magento Open Source or Adobe Commerce 2.4.6 or newer
- PHP 8.1 or newer

## Installation

```bash
composer require infrangible/m2-catalog-product-option-preselect
bin/magento module:enable Infrangible_CatalogProductOptionPreselect
bin/magento setup:upgrade
```

In production mode, also run `bin/magento setup:di:compile` and `bin/magento setup:static-content:deploy`.

## License

Infrangible Catalog Product Option Preselect is licensed under the MIT License - see the LICENSE file for details.
