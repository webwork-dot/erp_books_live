<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Helpers for Super Admin WhatsApp Support API token UI.
 * Runtime API is on the storefront.
 */

if (!function_exists('wa_support_hash_token')) {
	function wa_support_hash_token($token)
	{
		return hash('sha256', (string) $token);
	}
}

if (!function_exists('wa_support_generate_token')) {
	function wa_support_generate_token()
	{
		return 'wss_' . bin2hex(random_bytes(24));
	}
}

if (!function_exists('wa_support_storefront_public_host')) {
	/**
	 * @param array $vendor
	 * @return string
	 */
	function wa_support_storefront_public_host($vendor)
	{
		$domain = isset($vendor['domain']) ? trim((string) $vendor['domain']) : '';
		$domain = preg_replace('#^https?://#i', '', $domain);
		$domain = rtrim($domain, '/');
		if ($domain !== '' && strpos($domain, 'master.') === 0) {
			$domain = substr($domain, strlen('master.'));
		}
		return $domain;
	}
}

if (!function_exists('wa_support_api_base_url')) {
	/**
	 * Storefront API base for this vendor.
	 *
	 * @param array $vendor
	 * @return string
	 */
	function wa_support_api_base_url($vendor)
	{
		$http_host = isset($_SERVER['HTTP_HOST']) ? $_SERVER['HTTP_HOST'] : '';
		if (strpos($http_host, ':') !== false) {
			$http_host = substr($http_host, 0, strpos($http_host, ':'));
		}
		$is_local = (strpos($http_host, 'localhost') !== false || strpos($http_host, '127.0.0.1') !== false);

		if ($is_local) {
			return 'http://localhost/erp.webowork.co.in/storefront.webwork.co.in/v1/whatsapp-support';
		}

		$host = wa_support_storefront_public_host($vendor);
		if ($host === '') {
			return rtrim(base_url(), '/') . '/v1/whatsapp-support';
		}
		return 'https://' . $host . '/v1/whatsapp-support';
	}
}

if (!function_exists('wa_support_endpoint_catalog')) {
	/**
	 * @param string $api_base
	 * @return array
	 */
	function wa_support_endpoint_catalog($api_base)
	{
		$base = rtrim($api_base, '/');
		return array(
			array('phase' => 'Platform', 'method' => 'GET', 'path' => '/health', 'url' => $base . '/health', 'use' => 'Integration health check'),
			array('phase' => 'Platform', 'method' => 'GET', 'path' => '/vendor/profile', 'url' => $base . '/vendor/profile', 'use' => 'Brand + storefront + modules'),
			array('phase' => 'A – Catalogue', 'method' => 'GET', 'path' => '/schools', 'url' => $base . '/schools?q=&city=&limit=20', 'use' => 'Find school'),
			array('phase' => 'A – Catalogue', 'method' => 'GET', 'path' => '/schools/{school_id}', 'url' => $base . '/schools/{school_id}', 'use' => 'School detail'),
			array('phase' => 'A – Catalogue', 'method' => 'GET', 'path' => '/schools/{school_id}/grades', 'url' => $base . '/schools/{school_id}/grades?board_id=', 'use' => 'Classes with booksets'),
			array('phase' => 'A – Catalogue', 'method' => 'GET', 'path' => '/booksets/resolve', 'url' => $base . '/booksets/resolve?school_id=&grade=&board=', 'use' => 'Availability + storefront link'),
			array('phase' => 'A – Catalogue', 'method' => 'GET', 'path' => '/booksets/{bookset_id}', 'url' => $base . '/booksets/{bookset_id}', 'use' => 'Bookset summary'),
			array('phase' => 'A – Catalogue', 'method' => 'POST', 'path' => '/storefront-link', 'url' => $base . '/storefront-link', 'use' => 'Canonical deep link'),
			array('phase' => 'B – Identity', 'method' => 'GET', 'path' => '/customers/by-phone', 'url' => $base . '/customers/by-phone?phone=', 'use' => 'Map WhatsApp number'),
			array('phase' => 'B – Orders', 'method' => 'GET', 'path' => '/orders/lookup', 'url' => $base . '/orders/lookup?order_id=&phone=', 'use' => 'Order status'),
			array('phase' => 'B – Orders', 'method' => 'GET', 'path' => '/orders', 'url' => $base . '/orders?phone=&limit=10', 'use' => 'Recent orders'),
			array('phase' => 'B – Orders', 'method' => 'GET', 'path' => '/orders/{order_id}/payment', 'url' => $base . '/orders/{order_id}/payment?phone=', 'use' => 'Payment status'),
			array('phase' => 'B – Orders', 'method' => 'GET', 'path' => '/orders/{order_id}/tracking', 'url' => $base . '/orders/{order_id}/tracking?phone=', 'use' => 'Courier + AWB'),
			array('phase' => 'C – Concerns', 'method' => 'GET', 'path' => '/concerns/categories', 'url' => $base . '/concerns/categories', 'use' => 'Concern categories'),
			array('phase' => 'C – Concerns', 'method' => 'POST', 'path' => '/concerns', 'url' => $base . '/concerns', 'use' => 'Raise concern'),
			array('phase' => 'C – Concerns', 'method' => 'GET', 'path' => '/concerns/{concern_id}', 'url' => $base . '/concerns/{concern_id}?phone=', 'use' => 'Ticket status'),
			array('phase' => 'C – Concerns', 'method' => 'GET', 'path' => '/concerns', 'url' => $base . '/concerns?phone=&limit=10', 'use' => 'Recent tickets'),
			array('phase' => 'D – Optional', 'method' => 'GET', 'path' => '/products/search', 'url' => $base . '/products/search?q=&type=&limit=10', 'use' => 'Product search'),
			array('phase' => 'D – Optional', 'method' => 'GET', 'path' => '/policies', 'url' => $base . '/policies?type=', 'use' => 'Shipping/return/payment copy'),
		);
	}
}
