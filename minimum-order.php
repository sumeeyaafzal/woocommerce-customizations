<?php
/**
 * Plugin Name: BW Demo - Minimum Order
 * Description: Enforces a sample minimum discounted merchandise total in PKR stores using classic checkout validation.
 * License: GPL-2.0-only
 */
if (!defined('ABSPATH')) exit;
add_action('woocommerce_check_cart_items', function () {
    if (get_woocommerce_currency() !== 'PKR' || !WC()->cart || WC()->cart->is_empty()) return;
    $minimum = 1000;
    if ((float) WC()->cart->get_cart_contents_total() < $minimum) {
        $message = sprintf(__('Minimum merchandise order after discounts is %s, excluding tax and shipping.', 'bw-demo'), wc_price($minimum));
        if (!wc_has_notice($message, 'error')) wc_add_notice($message, 'error');
    }
});
