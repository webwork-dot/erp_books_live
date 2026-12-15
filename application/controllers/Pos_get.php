<?php defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Public POS install page — share this URL (or subdomain) before login.
 * iPhone: Add to Home Screen steps. Android: APK download steps.
 */
class Pos_get extends CI_Controller
{
	/** Relative to FCPATH — replace with your built APK when ready. */
	const APK_REL = 'uploads/pos-app/pos-counter.apk';

	public function __construct()
	{
		parent::__construct();
		$this->load->helper(array('url'));
		$this->load->model('Erp_client_model');
	}

	public function index()
	{
		if ($this->session->userdata('vendor_logged_in') || $this->session->userdata('vendor_staff_id')) {
			redirect('pos-app', 'refresh');
			return;
		}

		$vendor = $this->resolve_vendor();
		$brand = $this->branding($vendor);
		$apk = $this->apk_info();

		$host = isset($_SERVER['HTTP_HOST']) ? preg_replace('/:\d+$/', '', (string)$_SERVER['HTTP_HOST']) : '';
		$share_url = $host !== '' ? ('https://' . $host . '/pos-app/get') : base_url('pos-app/get');
		$open_url = base_url('auth/login?redirect=' . rawurlencode('pos-app'));

		$this->load->view('pos_get/index', array(
			'brand' => $brand,
			'apk' => $apk,
			'share_url' => $share_url,
			'share_host' => $host !== '' ? $host : parse_url(base_url(), PHP_URL_HOST),
			'open_url' => $open_url,
			'download_url' => base_url('pos-app/download'),
		));
	}

	public function download()
	{
		$apk = $this->apk_info();
		if (empty($apk['ready']) || empty($apk['path'])) {
			show_error('The Android app file is not uploaded yet. Place the APK at uploads/pos-app/pos-counter.apk', 404);
			return;
		}

		$filename = !empty($apk['filename']) ? $apk['filename'] : 'POS-Counter.apk';
		$this->load->helper('download');
		force_download($filename, file_get_contents($apk['path']));
	}

	private function resolve_vendor()
	{
		$http_host = isset($_SERVER['HTTP_HOST']) ? $_SERVER['HTTP_HOST'] : '';
		if (strpos($http_host, ':') !== false) {
			$http_host = substr($http_host, 0, strpos($http_host, ':'));
		}
		$is_local = ($http_host === 'localhost' || $http_host === '127.0.0.1' || strpos($http_host, 'localhost') === 0);
		if (!$is_local && $http_host !== '' && strpos($http_host, 'erp-admin') === false) {
			$v = $this->Erp_client_model->getClientByDomain($http_host);
			if ($v) {
				return $v;
			}
		}
		$q = trim((string)$this->input->get('domain'));
		if ($q !== '') {
			$v = $this->Erp_client_model->getClientByDomain($q);
			if ($v) {
				return $v;
			}
		}
		return null;
	}

	private function branding($vendor)
	{
		$name = 'POS Counter';
		$primary = '#14548f';
		$icon = base_url('assets/img/pos-app-icon-192.png');
		if ($vendor && is_array($vendor)) {
			if (!empty($vendor['name'])) {
				$name = (string)$vendor['name'];
			}
			if (!empty($vendor['sidebar_color']) && preg_match('/^#[0-9A-Fa-f]{6}$/', (string)$vendor['sidebar_color'])) {
				$primary = (string)$vendor['sidebar_color'];
			}
			if (!empty($vendor['favicon'])) {
				$rel = ltrim(str_replace('\\', '/', (string)$vendor['favicon']), '/');
				if ($rel !== '' && is_file(FCPATH . $rel)) {
					$icon = base_url($rel);
				}
			} elseif (!empty($vendor['logo'])) {
				$rel = ltrim(str_replace('\\', '/', (string)$vendor['logo']), '/');
				if ($rel !== '' && is_file(FCPATH . $rel)) {
					$icon = base_url($rel);
				}
			}
		}
		return array(
			'name' => $name,
			'app_name' => $name . ' POS',
			'primary' => $primary,
			'icon' => $icon,
		);
	}

	private function apk_info()
	{
		$path = FCPATH . self::APK_REL;
		$ready = is_file($path) && filesize($path) > 50 * 1024;
		$size = $ready ? filesize($path) : 0;
		$mb = $ready ? (round($size / (1024 * 1024), 1) . ' MB') : '';
		$updated = $ready ? date('d-m-Y H:i', filemtime($path)) : '';
		return array(
			'ready' => $ready,
			'path' => $ready ? $path : '',
			'size_label' => $mb,
			'updated' => $updated,
			'filename' => 'POS-Counter.apk',
			'bytes' => $size,
		);
	}
}
