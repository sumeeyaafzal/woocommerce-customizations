<?php
/**
 * Plugin Name: BW Demo - Product Badges
 * Description: Adds a New arrival badge for products created in the last 30 days.
 * License: GPL-2.0-only
 */
if (!defined('ABSPATH')) exit;
add_action('woocommerce_before_shop_loop_item_title', function () {
    global $product;
    if (!$product instanceof WC_Product) return;
    $created = $product->get_date_created();
    if (!$created) return;
    $age = time() - $created->getTimestamp();
    if ($age >= 0 && $age <= 30 * DAY_IN_SECONDS) echo '<span class="bw-new-badge">' . esc_html__('New arrival', 'bw-demo') . '</span>';
}, 9);
add_filter('woocommerce_sale_flash', function ($html, $post, $product) {
    return '<span class="onsale">' . esc_html__('On sale', 'bw-demo') . '</span>';
}, 10, 3);
add_action('wp_enqueue_scripts', function () {
    wp_register_style('bw-demo-badges', false, array(), '1.0.0');
    wp_enqueue_style('bw-demo-badges');
    wp_add_inline_style('bw-demo-badges', '.bw-new-badge{display:inline-block;background:#173b32;color:#fff;padding:5px 10px;border-radius:4px;font-size:12px;margin-bottom:6px}');
});
