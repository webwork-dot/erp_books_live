<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Whether current vendor session may access a sidebar/module key.
 * Owners (no vendor_staff_id) always true; staff require the module in session.
 *
 * @param	string	$module_key
 * @return	bool
 */
function vendor_has_module($module_key)
{
	$CI =& get_instance();
	$module_key = trim((string) $module_key);
	if ($module_key === '') {
		return FALSE;
	}

	$staff_id = (int) $CI->session->userdata('vendor_staff_id');
	if ($staff_id <= 0) {
		return TRUE;
	}

	$modules = $CI->session->userdata('vendor_staff_modules');
	if (!is_array($modules)) {
		return FALSE;
	}

	if ($module_key === 'orders') {
		return in_array('orders', $modules, TRUE)
			|| in_array('orders_store', $modules, TRUE)
			|| in_array('orders_home', $modules, TRUE)
			|| in_array('orders_stall', $modules, TRUE)
			|| in_array('orders_school', $modules, TRUE);
	}

	if (in_array($module_key, array('orders_store', 'orders_home', 'orders_stall', 'orders_school'), TRUE)) {
		return in_array($module_key, $modules, TRUE) || in_array('orders', $modules, TRUE);
	}

	return in_array($module_key, $modules, TRUE);
}
