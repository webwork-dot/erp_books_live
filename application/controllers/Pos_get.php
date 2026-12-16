<?php defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Public POS install page — share this URL (or subdomain) before login.
 * Android: APK download. iPhone: Add to Home Screen.
 * Versions: uploads/pos-app/version.json (+ APK file meta).
 */
class Pos_get extends CI_Controller
{
	/** Relative to FCPATH */
	const APK_REL = 'uploads/pos-app/pos-counter.apk';
	const VERSION_REL = 'uploads/pos-app/version.json';

	public function __construct()
	{
		parent::__construct();
		$this->load->helper(array('url'));
		$this->load->model('Erp_client_model');
	}

	public function index()
	{
		$vendor = $this->resolve_vendor();
		$brand = $this->branding($vendor);
		$apk = $this->apk_info();

		$host = isset($_SERVER['HTTP_HOST']) ? preg_replace('/:\d+$/', '', (string)$_SERVER['HTTP_HOST']) : '';
		$scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
		if ($host !== '' && (isset($_SERVER['HTTP_X_FORWARDED_PROTO']) && strtolower((string)$_SERVER['HTTP_X_FORWARDED_PROTO']) === 'https')) {
			$scheme = 'https';
		}
		$share_url = $host !== '' ? ($scheme . '://' . $host . '/pos-app/get') : base_url('pos-app/get');
		/* Central Web Work login — tenant DB + logo switch after auth */
		$master_login = 'https://erp.webwork.co.in/auth/login?redirect=' . rawurlencode('pos-app');
		$open_url = $master_login;
		$pos_url = 'https://erp.webwork.co.in/pos-app';

		$this->load->view('pos_get/index', array(
			'brand' => $brand,
			'apk' => $apk,
			'share_url' => $share_url,
			'share_host' => $host !== '' ? $host : parse_url(base_url(), PHP_URL_HOST),
			'open_url' => $open_url,
			'pos_url' => $pos_url,
			'master_host' => 'erp.webwork.co.in',
			'download_url' => base_url('pos-app/download'),
		));
	}

	/**
	 * Public JSON the POS shell reads to decide if the installed APK is too old.
	 * min_version_code 0 means do not prompt.
	 */
	public function app_version()
	{
		$info = $this->apk_info();
		$meta = $this->read_version_meta();
		$min = isset($meta['min_version_code']) ? (int)$meta['min_version_code'] : 0;
		header('Content-Type: application/json; charset=utf-8');
		header('Cache-Control: no-store, no-cache, must-revalidate');
		echo json_encode(array(
			'version' => isset($info['version']) ? (string)$info['version'] : '',
			'version_code' => isset($info['version_code']) ? (int)$info['version_code'] : 0,
			'min_version_code' => $min,
			'update_url' => 'https://erp.webwork.co.in/pos-app/get',
		));
		exit;
	}

	public function download()
	{
		$apk = $this->apk_info();
		if (empty($apk['ready']) || empty($apk['path'])) {
			show_error('The Android app file is not ready yet. Ask your admin to upload uploads/pos-app/pos-counter.apk', 404);
			return;
		}

		$filename = !empty($apk['filename']) ? $apk['filename'] : 'Web Work.apk';
		$path = $apk['path'];
		$size = (int)filesize($path);

		/* Drop any buffered text (including a UTF-8 BOM) so it is not glued
		   onto the APK. That extra prefix is what makes Android say
		   "problem parsing the package". */
		@ini_set('zlib.output_compression', '0');
		if (function_exists('apache_setenv')) {
			@apache_setenv('no-gzip', '1');
		}
		while (ob_get_level() > 0) {
			ob_end_clean();
		}

		header('Content-Type: application/vnd.android.package-archive');
		header('Content-Disposition: attachment; filename="' . $filename . '"');
		header('Content-Length: ' . $size);
		header('Content-Transfer-Encoding: binary');
		header('X-POS-App-Version: ' . (isset($apk['version']) ? $apk['version'] : ''));
		header('Cache-Control: no-store, no-cache, must-revalidate');
		header('Pragma: no-cache');

		readfile($path);
		exit;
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

	/**
	 * Install page is always Web Work-branded.
	 * After staff login, POS uses the vendor DB + logo/colors.
	 *
	 * @param	mixed	$vendor	unused (kept for call-site compatibility)
	 * @return	array
	 */
	private function branding($vendor = null)
	{
		$logo = base_url('assets/images/logo.png');
		$favicon = base_url('assets/img/webwork-favicon.png');
		$favicon32 = base_url('assets/img/webwork-favicon.png');
		return array(
			'name' => 'Web Work',
			'app_name' => 'Web Work POS',
			'primary' => '#0B1F3A',
			'icon' => $favicon,
			'favicon' => $favicon,
			'favicon32' => $favicon32,
			'logo' => $logo,
			'tagline' => 'One app for every store — your shop branding appears after login',
		);
	}

	/**
	 * Merge version.json + APK file stats for the install page.
	 *
	 * @return	array
	 */
	private function apk_info()
	{
		$path = FCPATH . self::APK_REL;
		$ready = is_file($path) && filesize($path) > 50 * 1024;
		$size = $ready ? (int)filesize($path) : 0;
		$mb = $ready ? (round($size / (1024 * 1024), 1) . ' MB') : '';
		$file_updated = $ready ? date('d-m-Y H:i', filemtime($path)) : '';

		$meta = $this->read_version_meta();
		$version = isset($meta['version']) ? (string)$meta['version'] : ($ready ? '1.0.0' : '');
		$version_code = isset($meta['version_code']) ? (int)$meta['version_code'] : ($ready ? 1 : 0);
		$notes = isset($meta['notes']) ? (string)$meta['notes'] : '';
		$expected_mb = isset($meta['expected_size_mb']) ? (string)$meta['expected_size_mb'] : $mb;

		/* Prefer explicit release timestamp from version.json when present */
		$updated = $file_updated;
		if (!empty($meta['updated_at'])) {
			$ts = strtotime((string)$meta['updated_at']);
			if ($ts) {
				$updated = date('d-m-Y H:i', $ts);
			}
		} elseif (!empty($meta['updated'])) {
			$updated = (string)$meta['updated'];
		}

		$size_label = $mb;
		if ($expected_mb !== '' && $ready) {
			$size_label = preg_match('/MB/i', $expected_mb) ? $expected_mb : ($expected_mb . ' MB');
		}

		return array(
			'ready' => $ready,
			'path' => $ready ? $path : '',
			'size_label' => $size_label,
			'size_bytes' => $size,
			'updated' => $updated,
			'version' => $version,
			'version_code' => $version_code,
			'notes' => $notes,
			'filename' => !empty($meta['filename']) ? (string)$meta['filename'] : 'POS-Counter.apk',
			'changelog' => isset($meta['changelog']) && is_array($meta['changelog']) ? $meta['changelog'] : array(),
		);
	}

	/**
	 * @return	array
	 */
	private function read_version_meta()
	{
		$path = FCPATH . self::VERSION_REL;
		if (!is_file($path)) {
			return array();
		}
		$raw = @file_get_contents($path);
		if ($raw === false || trim($raw) === '') {
			return array();
		}
		$data = json_decode($raw, true);
		return is_array($data) ? $data : array();
	}
}
