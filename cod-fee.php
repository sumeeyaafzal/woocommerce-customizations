<?php
/**
 * Plugin Name: BW Demo - Cash on Delivery Fee
 * Description: Adds a sample COD fee to the classic checkout in PKR stores.
 * License: GPL-2.0-only
 */
if (!defined('ABSPATH')) exit;
add_action('woocommerce_cart_calculate_fees', function ($cart) {
    if ((is_admin() && !wp_doing_ajax()) || !WC()->session || get_woocommerce_currency() !== 'PKR') return;
    if (WC()->session->get('chosen_payment_method') === 'cod' && !$cart->is_empty()) {
        $cart->add_fee(__('Cash on delivery fee', 'bw-demo'), 130, false);
    }
});
add_action('wp_enqueue_scripts', function () {
    if (function_exists('is_checkout') && is_checkout() && !is_order_received_page() && wp_script_is('wc-checkout', 'enqueued')) {
        wp_add_inline_script('wc-checkout', "jQuery(document.body).on('change', 'input[name=payment_method]', function(){ jQuery(document.body).trigger('update_checkout'); });");
    }
}, 30);
