<?php
/**
 * Plugin Name: BW Demo - Quantity Shipping
 * Description: Sample quantity-based flat-rate shipping to the UK for PKR stores.
 * License: GPL-2.0-only
 */
if (!defined('ABSPATH')) exit;
add_filter('woocommerce_package_rates', function ($rates, $package) {
    if (get_woocommerce_currency() !== 'PKR' || ($package['destination']['country'] ?? '') !== 'GB') return $rates;
    $qty = 0;
    foreach ($package['contents'] as $item) {
        if (isset($item['data']) && $item['data']->needs_shipping()) $qty += max(0, (int) $item['quantity']);
    }
    if (!$qty) return $rates;
    $cost = 5000 + max(0, $qty - 1) * 3000;
    foreach ($rates as $rate) {
        if ($rate->get_method_id() !== 'flat_rate') continue;
        $rate->set_cost($cost);
        if (!empty($rate->get_taxes())) $rate->set_taxes(WC_Tax::calc_shipping_tax($cost, WC_Tax::get_shipping_tax_rates()));
    }
    return $rates;
}, 20, 2);
