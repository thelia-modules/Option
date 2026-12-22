# Option

Sell paid options alongside a product: gift wrapping, engraving, an extended warranty.

An option is a Thelia product of its own, so it has a price, a tax rule, a promotional
status, an image and a description. What this module adds is the link between an option
and the products that accept it, and the plumbing that carries the customer's choice from
the product page to the invoice.

This version requires Thelia 3.1 or later.

## Upgrading from 2.x

3.0.0 runs on Thelia 3.0 only; the 2.x line keeps serving Thelia 2. The schema gains a
single column, `option_product.is_customizable`, added by the module update
(`Config/update/2.0.3.sql`): existing options, attachments and past orders carry over.

What a module or a theme built on 2.x has to change:

- The front controller, `OptionFrontForm` and the loop extensions are gone. Options ride in
  the core add-to-cart form (see [Front office](#front-office)); a theme posting to the old
  route has to submit `thelia_cart_add[options][<optionId>]` instead.
- `OptionService::createOptionCategory($title, $locale, $parent)` loses its `$title`
  argument: the category title is the fixed `Option::OPTION_CATEGORY_TITLE`.
- `OptionService::getOptionPrice()`, `getOptionTaxedPrice()` and `getOptionUnTaxedPrice()`
  take an optional currency, the visitor's by default, instead of reading the first price
  row of the option.
- `OptionCartItemService`: `handleCartItemOptionPrice(CartItem)` no longer takes the
  options, it reads them from the line; `removeCartItemOptionPrice()`,
  `calculateTotalCustomPrice()` and `getOptionsByCartItem()` are gone, replaced by
  `reconcileCartItemPrice()` and `optionSupplement()`.
- `OptionOrderProductService` and `CartItemCustomizationOptionHandler` have new constructor
  arguments; `OptionOrderProductService::getCustomizationUntaxedPrice()` is gone, the
  amounts frozen on the cart are copied to the order instead of being recomputed.
- `OptionProductProvider` takes `OptionService`, and front reads only return visible
  options.

Every service above is autowired: only a class that extends one of them, or builds it by
hand, needs touching.

## Installation

```
composer require thelia/option-module
```

## Back office

From the module menu you can create, edit and delete options.

An option is then attached to a product, a category or a template. Attaching it to a
category or a template covers every product underneath, which is usually how you want to
manage a catalogue-wide option.

The "Customer input" tab of an option says what the customer is asked for:

| Input | What is kept |
|---|---|
| Checkbox | nothing more than the option itself |
| Short text | up to 50 characters |
| Long text | up to 2000 characters |
| List of choices | one of the choices, each with its own surcharge |
| Date | a date |
| File | a file the customer sends |

An option can be mandatory: the product is not added to the cart without it, whatever the
way in (product page, front API, or any code that dispatches the add-to-cart event).

The surcharge is an amount, or a percentage of the untaxed price of the product. It is
taxed by the tax rule of the option. The surcharge of a choice is added to it. The weight of an option is not counted in the postage.

### Files sent by the customers

The accepted extensions and the maximum size are set on the configuration page of the
module (by default pdf, jpg, jpeg and png, 5 MB). The content of the file must match its
extension.

Files are kept in `local/media/option`, outside the public directory, under a random name.
The merchant downloads them from the order sheet. In the shop, only the customer the cart or
the order belongs to can download them. A file that no cart line or order holds any more is removed
48 hours after it was sent, and one that was never put in a cart after 2 hours, by
`maintenance:purge` or by its own command:

```
php bin/console option:files:purge --hours=48 --unused-hours=2 --dry-run
```

Anybody can send a file before signing in, so three limits apply. The last two are set on the
same page, and cannot be under the size of the largest file:

- an address sends 20 files in 10 minutes;
- the files an address sent in 24 hours take 50 MB together at most;
- the files no order holds take 500 MB together at most, the ones of the carts included. Beyond
  it the old files no cart holds are removed at once, and a new file is refused if that does not
  make enough room. The files of a cart are kept as long as the cart: a shop that receives many
  files has to raise this limit.

An address is a /64 network in IPv6. The file keeps a keyed hash of it, not the address itself,
and it goes with the file.

## Front office

The options of a product are hung onto the core add-to-cart form, so the theme submits
them in the very request that creates the cart line. There is nothing to add to the theme:
the fields arrive under `thelia_cart_add[options][<optionId>]`, one per option, of the type
its input asks for. A file is sent on its own as soon as it is picked, and the field carries
the token it was given.

An option the product does not accept has no field, so it cannot be submitted.

What the customer picked is displayed through two theme hooks, which the module answers
with the templates in `templates/theme_hook/`:

| Hook | Where |
|---|---|
| `cart.item.bottom` | under each cart line, with a form to change the options |
| `account-order.item.bottom` | under each line of a past order |

A theme needs two things to follow the options:

- the `options` field of the form has a `price_with_answers` variable in its view, a closure
  `(float $price, bool $taxed, ?float $chargedPrice = null): float` that returns a unit price
  once the answers are counted, for the price, each quantity tier and the struck price (give
  the price charged as the third argument then: a surcharge in percent follows it);
- to put a removed line back with its options, submit the add-to-cart form with
  `restored_cart_item_id`, the id the line had.

### Pricing

In the cart, the option amount is added to the price of the line it hangs under, because
the cart total is computed from that column alone.

A shop where a customer group has its own prices needs Thelia 3.5 or later. There, the core
prices the lines again at the sign-in and before the payment, and asks the module what the
options add (`CartLineOptionSupplement`). An older core puts the line back at the price of the
product alone: the order is placed without the amount of the options.

Once the order is placed, each option becomes an order line of its own and its amount is
taken off the host line. The two figures, untaxed and taxed, are settled when the customer
picks the option and copied as they are, so the order charges what the cart displayed.

The order gets its own copy of the options. The cart stays in the session until the order is
paid: changing it, or ordering it again after a refused payment, leaves the first order as it was.

An option taken off a product, or deleted, while a cart holds it stops the order: the customer is
told which product and which option, and saving the options of the line takes it off with its amount.

### Quotes

A line of a quote (Thelia 3.5) has no room for an answer. The request for a quote of a cart that
holds options is refused, on the shop and on the API (`line_invalid`, with the lines), and the
customer is asked to take the options out of the cart first. Code that calls
`QuoteFacade::requestFromCart()` outside a request is not checked.

### Subscriptions

The options are charged and kept on the first order of a subscription. The orders of the next
installments are written by the core from the plan alone, without the options or their amount.

## Extending an option with your own data

A module can add data to an option as it is attached to the cart line. Listen to
`customization_option_input_extend`:

```php
use Option\Event\OptionInputValidationEvent;
use Symfony\Component\EventDispatcher\Attribute\AsEventListener;

final readonly class EngravingFontListener
{
    #[AsEventListener(OptionInputValidationEvent::CUSTOMIZATION_OPTION_INPUT_EXTEND)]
    public function addFont(OptionInputValidationEvent $event): void
    {
        if (self::ENGRAVING_OPTION_ID !== $event->getOptionId()) {
            return;
        }

        $event->setOptionCustomizationFormData(
            $event->getOptionCustomizationFormData() + ['font' => 'Copperplate'],
        );
    }
}
```

The event carries the option id, the data the customer submitted and the cart line. What
the listener leaves in it is stored with the option and travels to the order line.

The event is dispatched for every option, customizable or not, so a listener can attach
data to an option that asks the customer for nothing.

## API

The admin and front operations are documented with the rest of the API:

```
GET /api/docs
```

List the options a product accepts, from the product or from one of its sale elements.
Only options flagged visible are returned, with both untaxed and taxed prices:

```
GET /api/front/options?productId={productId}
GET /api/front/options?pseId={pseId}
GET /api/front/options/{optionId}
```

The admin operations are guarded by the `admin.module` permission, the same one the module
back-office screens check:

```
GET /api/admin/options
GET /api/admin/options/{optionId}
```

The options carried by a cart line are read on the core cart payloads, under the
`CartItemOptions` key of each cart item:

```
GET /api/front/cart
GET /api/front/cart_items/{id}
```

```json
{
  "id": 19,
  "quantity": 1,
  "CartItemOptions": {
    "options": [
      {
        "optionId": 1,
        "ref": "OPTION_REF",
        "title": "Gift wrap",
        "price": 96.0,
        "taxedPrice": 115.2,
        "quantity": 1.0,
        "customization": {"message": "Happy birthday"}
      }
    ]
  }
}
```

The options are sent the same way when a product is added to the cart, under the rules of
the product page. A mandatory option left out, an option the product does not take or a value
that does not fit is refused with a 422:

```
POST /api/front/cart_items
```

```json
{
  "cart": "/api/front/carts/12",
  "productSaleElements": "/api/front/product_sale_elements/34",
  "quantity": 1,
  "CartItemOptions": {
    "options": [
      {"optionId": 1, "value": "Happy birthday"},
      {"optionId": 2}
    ]
  }
}
```

The value is the text, the id of the choice, the date (`2027-01-15`) or the token of the
file. A checkbox takes none, or `true` and `false`. A file is sent first, in the `file` field of a multipart request,
and the answer gives its token:

```
POST /api/front/options/{optionId}/files
```

The options of a line are not changed through the API: remove the line and add it again.
Writing them needs Thelia 3.3 or later.

The lines an option became are removed from every front read of an order, so a theme
listing an order shows the products the customer chose and nothing else. Admin reads keep
every line.

## Overriding the back-office display

The options bought with an order product line are listed under it in the back office, by
name and with what the customer typed, as the order recorded them. To change how it looks,
override
`templates/backOffice/default-twig/Option/order-product/order_product_additional_data.html.twig`.
