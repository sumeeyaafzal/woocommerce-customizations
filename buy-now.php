<?php
/**
 * Plugin Name: BW Demo - Buy Now
 * Description: Adds a Buy Now option for simple products using classic product templates.
 * License: GPL-2.0-only
 */
if (!defined('ABSPATH')) exit;
add_action('woocommerce_after_add_to_cart_button', function () {
    global $product;
    if (!$product instanceof WC_Product || !$product->is_type('simple') || !$product->is_purchasable() || !$product->is_in_stock()) return;
    // The standard WooCommerce form retains quantity and native validation.
    echo '<button type="submit" name="add-to-cart" value="' . esc_attr($product->get_id()) . '" class="button alt bw-buy-now" formaction="' . esc_url(add_query_arg('bw_buy_now', '1', $product->get_permalink())) . '">' . esc_html__('Buy now', 'bw-demo') . '</button>';
});
add_filter('woocommerce_add_to_cart_redirect', function ($url, $product) {
    if (isset($_GET['bw_buy_now']) && $_GET['bw_buy_now'] === '1' && isset($_POST['add-to-cart']) && $product instanceof WC_Product && $product->is_type('simple')) return wc_get_checkout_url();
    return $url;
}, 10, 2);
