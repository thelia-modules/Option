# Changelog

## 3.1.1

### Fixed

- The Save button of the file settings no longer overflows its block.

## 3.1.0

### Added

- An option asks for a short text, a long text, a choice, a date, a file or a tick.
- An option can be mandatory. The server refuses the product without it, on the product page and on the API.
- The surcharge is an amount or a percentage of the price of the product, and each choice of a list has its own.
- Files sent by customers are kept out of the public directory, limited in type and size, and downloaded from the order sheet. The `option:files:purge` command removes the ones nothing holds.
- The files without an order take 500 MB together at most, and one address sends 50 MB in 24 hours at most: two settings of the module. A file never put in a cart is removed after 2 hours, the others once no cart and no order holds them, 48 hours after they were sent.
- The customer changes the options of a line from the cart.
- `POST /api/front/cart_items` accepts the options of the product.
- Invoices, delivery notes and order e-mails print the answer under each option.

### Fixed

- An option in promotion is charged at the promotional price the product page shows.
- The price of a line without options is no longer set back to the catalog price when it comes from a price list or a customer group.
- The reason a form of the option screens is refused is shown to the merchant.
- On Thelia 3.5 or later, the options stay in the price of the line at the sign-in and at the payment on a shop where a customer group has its own prices. An older core still removes them.
- An option can be ordered for a country without tax.
- An order keeps its options when the customer comes back to the cart and changes them, or orders the same cart again after a refused payment. Before, the options moved to the last order. Already in 3.0.3; carts and orders written by it are read as they are.
- An unpaid order is no longer presented again to the payment module when only an answer changed.
- An amount is converted when a cart is copied into another currency. Already in 3.0.3.
- An option taken off a product or deleted no longer stays charged on a cart without being shown: the order is refused with the name of the product and of the option, and the customer takes it off from the cart. Already in 3.0.3.
- Copying a product no longer takes its options away from the original, and setting the template of a product again no longer takes its options off the carts. Already in 3.0.3.
- A quote cannot be asked for a cart that holds options, instead of losing them (Thelia 3.5).

### Changed

- Thelia 3.1 is required.

## 3.0.3

### Fixed

- The admin permission of the option resource is added to `thelia.api.admin_resources` by a compiler pass instead of replacing the parameter, so it no longer erases the resources another module declared.
