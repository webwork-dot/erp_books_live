<?php
defined('BASEPATH') OR exit('No direct script access allowed');

if (!function_exists('wa_support_normalize_phone')) {
	/**
	 * Normalize India / E.164 phone to last 10 digits when possible.
	 *
	 * @param string $phone
	 * @return string
	 */
	function wa_support_normalize_phone($phone)
	{
		$digits = preg_replace('/\D+/', '', (string) $phone);
		if ($digits === null || $digits === '') {
			return '';
		}
		if (strlen($digits) > 10 && substr($digits, 0, 2) === '91') {
			$digits = substr($digits, -10);
		} elseif (strlen($digits) > 10) {
			$digits = substr($digits, -10);
		}
		return $digits;
	}
}

if (!function_exists('wa_support_mask_phone')) {
	/**
	 * @param string $phone
	 * @return string
	 */
	function wa_support_mask_phone($phone)
	{
		$n = wa_support_normalize_phone($phone);
		if (strlen($n) < 4) {
			return '****';
		}
		return str_repeat('*', max(0, strlen($n) - 4)) . substr($n, -4);
	}
}

if (!function_exists('wa_support_mask_email')) {
	/**
	 * @param string $email
	 * @return string
	 */
	function wa_support_mask_email($email)
	{
		$email = trim((string) $email);
		if ($email === '' || strpos($email, '@') === false) {
			return '';
		}
		list($user, $domain) = explode('@', $email, 2);
		$keep = min(2, strlen($user));
		return substr($user, 0, $keep) . str_repeat('*', max(1, strlen($user) - $keep)) . '@' . $domain;
	}
}

if (!function_exists('wa_support_hash_token')) {
	/**
	 * @param string $token
	 * @return string
	 */
	function wa_support_hash_token($token)
	{
		return hash('sha256', (string) $token);
	}
}

if (!function_exists('wa_support_generate_token')) {
	/**
	 * @return string Plaintext token (show once)
	 */
	function wa_support_generate_token()
	{
		return 'wss_' . bin2hex(random_bytes(24));
	}
}

if (!function_exists('wa_support_map_order_status')) {
	/**
	 * Map ERP order_status int to stable AI status codes.
	 *
	 * @param mixed $order_status
	 * @param string $payment_status
	 * @param string $delivery_type
	 * @return string
	 */
	function wa_support_map_order_status($order_status, $payment_status = '', $delivery_type = '')
	{
		$payment = strtolower(trim((string) $payment_status));
		if (in_array($payment, array('failed', 'failure', 'fail'), true)) {
			return 'FAILED_PAYMENT';
		}

		$map = array(
			'1' => 'NEW',
			'2' => 'PROCESSING',
			'6' => 'READY_FOR_SHIPMENT',
			'3' => 'OUT_FOR_DELIVERY',
			'4' => 'DELIVERED',
			'5' => 'CANCELLED',
			'7' => 'RETURN_REFUND',
			'-1' => 'NEW',
		);
		$key = (string) $order_status;
		return isset($map[$key]) ? $map[$key] : 'PROCESSING';
	}
}

if (!function_exists('wa_support_api_base_url')) {
	/**
	 * Build vendor-specific API base URL.
	 *
	 * @param array $vendor erp_clients row
	 * @return string
	 */
	function wa_support_api_base_url($vendor)
	{
		$CI =& get_instance();
		$http_host = isset($_SERVER['HTTP_HOST']) ? $_SERVER['HTTP_HOST'] : '';
		if (strpos($http_host, ':') !== false) {
			$http_host = substr($http_host, 0, strpos($http_host, ':'));
		}
		$is_local = (strpos($http_host, 'localhost') !== false || strpos($http_host, '127.0.0.1') !== false);

		if ($is_local) {
			return rtrim(base_url('v1/whatsapp-support'), '/');
		}

		$domain = isset($vendor['domain']) ? trim((string) $vendor['domain']) : '';
		if ($domain === '') {
			return rtrim(base_url('v1/whatsapp-support'), '/');
		}
		if (!preg_match('#^https?://#i', $domain)) {
			$domain = 'https://' . $domain;
		}
		return rtrim($domain, '/') . '/v1/whatsapp-support';
	}
}

if (!function_exists('wa_support_storefront_base_url')) {
	/**
	 * @param array $vendor
	 * @return string
	 */
	function wa_support_storefront_base_url($vendor)
	{
		$http_host = isset($_SERVER['HTTP_HOST']) ? $_SERVER['HTTP_HOST'] : '';
		$is_local = (strpos($http_host, 'localhost') !== false || strpos($http_host, '127.0.0.1') !== false);

		if ($is_local) {
			if (defined('FCPATH') && is_dir(FCPATH . 'kirtibook_erp_frontend')) {
				return 'http://localhost/erp_books_live/kirtibook_erp_frontend/';
			}
			return 'http://localhost/erp_books_live/book_erp_frontend/';
		}

		$domain = isset($vendor['domain']) ? trim((string) $vendor['domain']) : '';
		// Prefer storefront-style host if ERP uses master.* — Convexa can override via profile.
		if ($domain !== '' && strpos($domain, 'master.') === 0) {
			$domain = substr($domain, strlen('master.'));
		}
		if ($domain === '') {
			return rtrim(base_url(), '/');
		}
		if (!preg_match('#^https?://#i', $domain)) {
			$domain = 'https://' . $domain;
		}
		return rtrim($domain, '/') . '/';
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
