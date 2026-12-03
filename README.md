# WooCommerce Customizations

A collection of independent AI-assisted PHP demo plugins for exploring WooCommerce hooks and filters. These examples are not client source code or verified production deployments.

## Features

| File | Purpose | Scope |
| --- | --- | --- |
| `checkout-field.php` | Optional delivery instructions, order metadata and admin display | Classic checkout |
| `cod-fee.php` | PKR 130 sample fee when COD is selected | PKR, classic checkout |
| `quantity-shipping.php` | UK flat rate based on shippable quantity: PKR 5,000 for one, PKR 3,000 per additional unit | PKR, GB shipping destination, per package; changes all flat rates |
| `product-badges.php` | New arrival badge for 30 days and sale label | Classic product loops |
| `minimum-order.php` | PKR 1,000 minimum merchandise total after discounts, excluding tax and shipping | PKR, classic checkout |
| `buy-now.php` | Simple product purchase shortcut using normal WooCommerce add-to-cart validation | Classic simple product form; retains existing cart |

## Installation

1. Use a staging WordPress site with WooCommerce active and a classic shortcode cart and checkout.
2. For each example you want to test, create a separate folder under `wp-content/plugins/` and copy the corresponding PHP file inside it. Alternatively zip each folder individually and upload via Plugins > Add New > Upload Plugin.
3. Activate the selected plugin from the Plugins screen. Do not install the entire repository ZIP as a single plugin.
4. Configure sample currency, payment and shipping settings as required. Review hard-coded sample fees and thresholds, tax treatment and applicable local rules before use.

## Verification checklist

- Place a test order with and without delivery instructions; verify order metadata in admin.
- Switch from card to COD and back; verify fee and totals update, including after changing addresses.
- Test UK shipping with 1, 2 and 3 items (5,000 / 8,000 / 11,000 PKR), another destination, virtual products, multiple packages and taxes.
- Confirm product badges in a classic shop archive and check theme layout.
- Test minimum order below, equal to and above threshold, including coupons.
- Test Buy Now with quantity changes, out-of-stock products and existing cart items; ensure normal Add to cart still works.

## Technical notes

PHP syntax checked only. WordPress/WooCommerce runtime behavior, checkout blocks, HPOS compatibility, AJAX product forms and third-party themes/extensions have not been tested. Checkout block support is not claimed. Use staging first and review each sample before public or production use.

## License

GPL-2.0-only. See LICENSE.
