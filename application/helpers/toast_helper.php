<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Consume CI flash messages once and return toast payloads.
 *
 * @return	array
 */
if (!function_exists('erp_consume_flash_messages'))
{
	function erp_consume_flash_messages()
	{
		static $cached = NULL;
		if ($cached !== NULL)
		{
			return $cached;
		}

		$CI =& get_instance();
		$cached = array();
		$map = array(
			'success' => 'success',
			'error' => 'error',
			'warning' => 'warning',
			'info' => 'info',
			'message' => 'info'
		);

		foreach ($map as $key => $type)
		{
			$value = $CI->session->flashdata($key);
			if ($value === NULL || $value === FALSE || $value === '')
			{
				continue;
			}

			$cached[] = array(
				'type' => $type,
				'message' => is_string($value) ? $value : json_encode($value)
			);

			if (method_exists($CI->session, 'unmark_flash'))
			{
				$CI->session->unmark_flash($key);
			}
			$CI->session->unset_userdata($key);
			$CI->session->unset_userdata('flash:new:' . $key);
			$CI->session->unset_userdata('flash:old:' . $key);
		}

		return $cached;
	}
}

/**
 * Render inline script that queues flash messages for ErpToast.
 *
 * @return	string
 */
if (!function_exists('erp_flash_toastr_script'))
{
	function erp_flash_toastr_script()
	{
		$messages = erp_consume_flash_messages();
		if (empty($messages))
		{
			return '';
		}

		return '<script>window.__ERP_FLASH_TOASTS = ' . json_encode($messages) . ';</script>';
	}
}
