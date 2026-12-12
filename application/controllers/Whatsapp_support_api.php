<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * WhatsApp Support ↔ ERP API (Convexa)
 *
 * Auth: Authorization: Bearer <token> or X-Vendor-Token
 * Tenant resolved by token (unique per vendor).
 */
class Whatsapp_support_api extends CI_Controller
{
	/** @var array|null */
	protected $vendor = NULL;

	/** @var float */
	protected $started_at = 0;

	/** @var string */
	protected $customer_phone = '';

	public function __construct()
	{
		parent::__construct();
		$this->started_at = microtime(TRUE);
		$this->load->helper('whatsapp_support');
		$this->load->model('Whatsapp_support_model');
		$this->load->library('Tenant');

		header('Access-Control-Allow-Origin: *');
		header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
		header('Access-Control-Allow-Headers: Authorization, Content-Type, X-Vendor-Token, X-Customer-Phone');

		if (isset($_SERVER['REQUEST_METHOD']) && strtoupper($_SERVER['REQUEST_METHOD']) === 'OPTIONS') {
			$this->output->set_status_header(204);
			exit;
		}
	}

	public function health()
	{
		if (!$this->authenticate()) {
			return;
		}
		$this->ok(array(
			'status' => 'ok',
			'vendor_id' => (int) $this->vendor['id'],
			'vendor_name' => $this->vendor['name'],
			'database' => isset($this->vendor['database_name']) ? $this->vendor['database_name'] : '',
			'time' => date('c'),
		));
	}

	public function vendor_profile()
	{
		if (!$this->authenticate()) {
			return;
		}
		$this->ok($this->Whatsapp_support_model->vendor_profile());
	}

	public function schools()
	{
		if (!$this->authenticate()) {
			return;
		}
		$q = trim((string) $this->input->get('q'));
		$city = trim((string) $this->input->get('city'));
		$limit = (int) $this->input->get('limit');
		if ($limit <= 0) {
			$limit = 20;
		}
		$this->ok(array(
			'schools' => $this->Whatsapp_support_model->search_schools($q, $city, $limit),
		));
	}

	public function school_detail($school_id = 0)
	{
		if (!$this->authenticate()) {
			return;
		}
		$school = $this->Whatsapp_support_model->get_school((int) $school_id);
		if (!$school) {
			return $this->fail('NOT_FOUND', 'School not found', 404);
		}
		$this->ok($school);
	}

	public function school_grades($school_id = 0)
	{
		if (!$this->authenticate()) {
			return;
		}
		$board_id = $this->input->get('board_id');
		$board_id = ($board_id !== NULL && $board_id !== '') ? (int) $board_id : NULL;
		$this->ok(array(
			'school_id' => (int) $school_id,
			'grades' => $this->Whatsapp_support_model->school_grades((int) $school_id, $board_id),
		));
	}

	public function booksets_resolve()
	{
		if (!$this->authenticate()) {
			return;
		}
		$school_id = (int) $this->input->get('school_id');
		$grade = trim((string) $this->input->get('grade'));
		$board = trim((string) $this->input->get('board'));
		if ($school_id <= 0) {
			return $this->fail('VALIDATION_ERROR', 'school_id is required', 422);
		}
		$this->ok($this->Whatsapp_support_model->resolve_bookset($school_id, $grade, $board));
	}

	public function bookset_detail($bookset_id = 0)
	{
		if (!$this->authenticate()) {
			return;
		}
		$sum = $this->Whatsapp_support_model->get_bookset_summary((int) $bookset_id);
		if (!$sum) {
			return $this->fail('NOT_FOUND', 'Bookset not found', 404);
		}
		$this->ok($sum);
	}

	public function storefront_link()
	{
		if (!$this->authenticate()) {
			return;
		}
		if (strtoupper($this->input->method(TRUE)) !== 'POST') {
			return $this->fail('METHOD_NOT_ALLOWED', 'POST required', 405);
		}
		$body = $this->json_body();
		$type = isset($body['type']) ? $body['type'] : 'home';
		$this->ok($this->Whatsapp_support_model->build_storefront_link($type, $body));
	}

	public function customers_by_phone()
	{
		if (!$this->authenticate()) {
			return;
		}
		$phone = $this->resolve_phone($this->input->get('phone'));
		if ($phone === '') {
			return $this->fail('VALIDATION_ERROR', 'phone is required', 422);
		}
		$customer = $this->Whatsapp_support_model->customer_by_phone($phone);
		if (!$customer) {
			return $this->ok(array('found' => FALSE, 'phone_masked' => wa_support_mask_phone($phone)));
		}
		$this->ok($customer);
	}

	public function orders_lookup()
	{
		if (!$this->authenticate()) {
			return;
		}
		$order_id = trim((string) $this->input->get('order_id'));
		$phone = $this->resolve_phone($this->input->get('phone'));
		if ($order_id === '' || $phone === '') {
			return $this->fail('VALIDATION_ERROR', 'order_id and phone are required', 422);
		}
		$order = $this->Whatsapp_support_model->order_lookup($order_id, $phone);
		if (!$order) {
			return $this->fail('NOT_FOUND', 'Order not found for this phone', 404);
		}
		$this->ok($order);
	}

	public function orders_list()
	{
		if (!$this->authenticate()) {
			return;
		}
		$phone = $this->resolve_phone($this->input->get('phone'));
		if ($phone === '') {
			return $this->fail('VALIDATION_ERROR', 'phone is required', 422);
		}
		$limit = (int) $this->input->get('limit');
		if ($limit <= 0) {
			$limit = 10;
		}
		$this->ok(array(
			'orders' => $this->Whatsapp_support_model->orders_by_phone($phone, $limit),
		));
	}

	public function order_payment($order_id = '')
	{
		if (!$this->authenticate()) {
			return;
		}
		$phone = $this->resolve_phone($this->input->get('phone'));
		if ($phone === '') {
			return $this->fail('VALIDATION_ERROR', 'phone is required', 422);
		}
		$data = $this->Whatsapp_support_model->order_payment($order_id, $phone);
		if (!$data) {
			return $this->fail('NOT_FOUND', 'Order not found for this phone', 404);
		}
		$this->ok($data);
	}

	public function order_tracking($order_id = '')
	{
		if (!$this->authenticate()) {
			return;
		}
		$phone = $this->resolve_phone($this->input->get('phone'));
		if ($phone === '') {
			return $this->fail('VALIDATION_ERROR', 'phone is required', 422);
		}
		$data = $this->Whatsapp_support_model->order_tracking($order_id, $phone);
		if (!$data) {
			return $this->fail('NOT_FOUND', 'Order not found for this phone', 404);
		}
		$this->ok($data);
	}

	public function concern_categories()
	{
		if (!$this->authenticate()) {
			return;
		}
		$this->ok(array(
			'categories' => $this->Whatsapp_support_model->concern_categories(),
		));
	}

	public function concerns()
	{
		$method = strtoupper($this->input->method(TRUE));
		if ($method === 'POST') {
			return $this->concerns_create();
		}
		if ($method === 'GET') {
			return $this->concerns_list();
		}
		return $this->fail('METHOD_NOT_ALLOWED', 'GET or POST required', 405);
	}

	protected function concerns_create()
	{
		if (!$this->authenticate()) {
			return;
		}
		$body = $this->json_body();
		$phone = $this->resolve_phone(isset($body['phone']) ? $body['phone'] : '');
		if ($phone === '') {
			return $this->fail('VALIDATION_ERROR', 'phone is required', 422);
		}
		if (empty($body['message'])) {
			return $this->fail('VALIDATION_ERROR', 'message is required', 422);
		}
		$body['phone'] = $phone;
		$created = $this->Whatsapp_support_model->create_concern($body);
		if (!$created) {
			return $this->fail('CREATE_FAILED', 'Unable to create concern', 500);
		}
		$this->ok($created, 201);
	}

	public function concern_detail($concern_id = 0)
	{
		if (!$this->authenticate()) {
			return;
		}
		$phone = $this->resolve_phone($this->input->get('phone'));
		if ($phone === '') {
			return $this->fail('VALIDATION_ERROR', 'phone is required', 422);
		}
		$c = $this->Whatsapp_support_model->get_concern((int) $concern_id, $phone);
		if (!$c) {
			return $this->fail('NOT_FOUND', 'Concern not found for this phone', 404);
		}
		$this->ok($c);
	}

	protected function concerns_list()
	{
		if (!$this->authenticate()) {
			return;
		}
		$phone = $this->resolve_phone($this->input->get('phone'));
		if ($phone === '') {
			return $this->fail('VALIDATION_ERROR', 'phone is required', 422);
		}
		$limit = (int) $this->input->get('limit');
		if ($limit <= 0) {
			$limit = 10;
		}
		$this->ok(array(
			'concerns' => $this->Whatsapp_support_model->concerns_by_phone($phone, $limit),
		));
	}

	public function products_search()
	{
		if (!$this->authenticate()) {
			return;
		}
		$q = trim((string) $this->input->get('q'));
		$type = trim((string) $this->input->get('type'));
		$limit = (int) $this->input->get('limit');
		if ($limit <= 0) {
			$limit = 10;
		}
		if ($q === '') {
			return $this->fail('VALIDATION_ERROR', 'q is required', 422);
		}
		$this->ok(array(
			'products' => $this->Whatsapp_support_model->search_products($q, $type, $limit),
		));
	}

	public function policies()
	{
		if (!$this->authenticate()) {
			return;
		}
		$type = trim((string) $this->input->get('type'));
		$this->ok($this->Whatsapp_support_model->get_policies($type));
	}

	/**
	 * @return bool
	 */
	protected function authenticate()
	{
		$token = $this->extract_token();
		if ($token === '') {
			$this->fail('UNAUTHORIZED', 'Missing vendor API token', 401);
			return FALSE;
		}

		$vendor = $this->Whatsapp_support_model->find_vendor_by_token($token);
		if (!$vendor) {
			$this->fail('UNAUTHORIZED', 'Invalid or revoked vendor API token', 401);
			return FALSE;
		}

		if (empty($vendor['database_name'])) {
			$this->fail('TENANT_ERROR', 'Vendor database is not configured', 500);
			return FALSE;
		}

		if (!$this->tenant->switchDatabase($vendor)) {
			$this->fail('TENANT_ERROR', 'Unable to connect to vendor database', 500);
			return FALSE;
		}

		$this->vendor = $vendor;
		$this->Whatsapp_support_model->set_vendor($vendor);
		$this->Whatsapp_support_model->touch_token_last_used((int) $vendor['id']);

		$header_phone = $this->input->get_request_header('X-Customer-Phone', TRUE);
		if ($header_phone) {
			$this->customer_phone = wa_support_normalize_phone($header_phone);
		}

		return TRUE;
	}

	/**
	 * @return string
	 */
	protected function extract_token()
	{
		$auth = $this->input->get_request_header('Authorization', TRUE);
		if ($auth && preg_match('/^\s*Bearer\s+(\S+)/i', $auth, $m)) {
			return trim($m[1]);
		}
		$xt = $this->input->get_request_header('X-Vendor-Token', TRUE);
		if ($xt) {
			return trim($xt);
		}
		// Fallback query for quick health tests only (discourage in production)
		$q = $this->input->get('api_token');
		return $q ? trim((string) $q) : '';
	}

	/**
	 * Prefer explicit phone, else X-Customer-Phone.
	 *
	 * @param string $phone
	 * @return string
	 */
	protected function resolve_phone($phone)
	{
		$n = wa_support_normalize_phone($phone);
		if ($n !== '') {
			return $n;
		}
		return $this->customer_phone;
	}

	/**
	 * @return array
	 */
	protected function json_body()
	{
		$raw = file_get_contents('php://input');
		if ($raw === FALSE || trim($raw) === '') {
			return array();
		}
		$data = json_decode($raw, TRUE);
		return is_array($data) ? $data : array();
	}

	/**
	 * @param mixed $data
	 * @param int $http
	 * @return void
	 */
	protected function ok($data, $http = 200)
	{
		$this->audit($http, NULL);
		$this->output
			->set_status_header($http)
			->set_content_type('application/json', 'utf-8')
			->set_output(json_encode(array('ok' => TRUE, 'data' => $data)));
	}

	/**
	 * @param string $code
	 * @param string $message
	 * @param int $http
	 * @return void
	 */
	protected function fail($code, $message, $http = 400)
	{
		$this->audit($http, $code);
		$this->output
			->set_status_header($http)
			->set_content_type('application/json', 'utf-8')
			->set_output(json_encode(array(
				'ok' => FALSE,
				'error_code' => $code,
				'message' => $message,
			)));
	}

	/**
	 * @param int $http
	 * @param string|null $error_code
	 * @return void
	 */
	protected function audit($http, $error_code)
	{
		$vendor_id = $this->vendor ? (int) $this->vendor['id'] : 0;
		$phone = $this->customer_phone;
		if ($phone === '') {
			$phone = wa_support_normalize_phone($this->input->get('phone'));
		}
		$this->Whatsapp_support_model->write_audit_log(array(
			'vendor_id' => $vendor_id,
			'path' => isset($_SERVER['REQUEST_URI']) ? $_SERVER['REQUEST_URI'] : '',
			'method' => isset($_SERVER['REQUEST_METHOD']) ? $_SERVER['REQUEST_METHOD'] : 'GET',
			'http_status' => $http,
			'error_code' => $error_code,
			'phone_hash' => $phone !== '' ? hash('sha256', $phone) : NULL,
			'ip_address' => $this->input->ip_address(),
			'latency_ms' => (int) round((microtime(TRUE) - $this->started_at) * 1000),
		));
	}
}
