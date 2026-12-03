<?php
/**
 * Plugin Name: BW Demo - Checkout Delivery Instructions
 * Description: Adds optional delivery instructions to the classic WooCommerce checkout.
 * License: GPL-2.0-only
 */
if (!defined('ABSPATH')) exit;
add_filter('woocommerce_checkout_fields', function ($fields) {
    $fields['order']['bw_delivery_instructions'] = array(
        'type' => 'textarea', 'label' => __('Delivery instructions', 'bw-demo'),
        'required' => false, 'class' => array('form-row-wide'), 'priority' => 120,
    );
    return $fields;
});
add_action('woocommerce_checkout_create_order', function ($order, $data) {
    if (isset($data['bw_delivery_instructions']) && is_string($data['bw_delivery_instructions'])) {
        $order->update_meta_data('_bw_delivery_instructions', sanitize_textarea_field($data['bw_delivery_instructions']));
    }
}, 10, 2);
add_action('woocommerce_admin_order_data_after_shipping_address', function ($order) {
    $value = $order->get_meta('_bw_delivery_instructions');
    if ($value !== '') echo '<p><strong>' . esc_html__('Delivery instructions:', 'bw-demo') . '</strong> ' . esc_html($value) . '</p>';
});
