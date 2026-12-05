# Changelog

## 2.0.0

### Breaking changes

- Requires Magento 2.4.6 or newer and PHP 8.1 or newer. Older versions of Magento and PHP 7.1 to 8.0 are no longer
  supported; use version 1.x for these.
- Requires `infrangible/m2-foundation` 3.0.
- The preselected values are rendered as selected by the server instead of being selected by a script after the page
  has loaded. The block `product.info.options.wrapper.preselect`, its template, the JavaScript component
  `productOptionsPreselect` and the class `Helper\Data` are removed.
- The column `preselect` is declared in `db_schema.xml` instead of an install script; existing values are kept.

### Fixed

- Editing a cart item or wish list item replaced the values chosen for it with the preselected ones, so that saving
  the item changed the customer's choice.
- Preselected values of radio buttons, checkboxes and multiple selects were ignored, although the product form offers
  the checkbox "Preselect" for them.
- The module used `fewedev/base`, `magento/module-catalog` and `magento/module-ui` without requiring them.

### Changed

- The label "Preselect" is translated into 24 locales.
- The module is loaded after the modules it uses.
- Checks with PHPStan level 9, the Magento coding standard and unit tests on every push.

### Added

- Unit tests.
- README with the behavior, the configuration, the requirements and the installation.
