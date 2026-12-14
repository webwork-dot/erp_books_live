<?php defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * POS Books online payment helpers — Razorpay, CCAvenue, HDFC SmartGateway.
 * Credentials from get_vendor_payment_config() / erp_clients.
 */
class Pos_payment_gateway
{
	/** @var CI_Controller */
	protected $CI;

	public function __construct()
	{
		$this->CI =& get_instance();
	}

	public function config($fallback_row = NULL)
	{
		if (function_exists('get_vendor_payment_config')) {
			return get_vendor_payment_config($fallback_row);
		}
		return array(
			'gateway' => '',
			'configured' => FALSE,
			'checkout_method' => '',
			'label' => 'Pay Online',
			'razorpay_key_id' => '',
			'razorpay_key_secret' => '',
			'ccavenue_merchant_id' => '',
			'ccavenue_access_code' => '',
			'ccavenue_working_key' => '',
			'hdfc_merchant_id' => '',
			'hdfc_api_key' => '',
			'hdfc_reseller_id' => '',
			'hdfc_session_url' => '',
		);
	}

	/**
	 * Public-safe config for counter JS (no secrets).
	 */
	public function public_config($fallback_row = NULL)
	{
		$cfg = $this->config($fallback_row);
		return array(
			'configured' => !empty($cfg['configured']),
			'checkout_method' => isset($cfg['checkout_method']) ? $cfg['checkout_method'] : '',
			'label' => isset($cfg['label']) ? $cfg['label'] : 'Pay Online',
			'razorpay_key_id' => (!empty($cfg['checkout_method']) && $cfg['checkout_method'] === 'razorpay')
				? (isset($cfg['razorpay_key_id']) ? $cfg['razorpay_key_id'] : '')
				: '',
		);
	}

	/**
	 * Start gateway payment for an existing unpaid order.
	 *
	 * @param array $order tbl_order_details row
	 * @param array $opts return_url, cancel_url, customer overrides
	 * @return array
	 */
	public function initiate($order, $opts = array())
	{
		$cfg = $this->config(isset($opts['fallback_vendor']) ? $opts['fallback_vendor'] : NULL);
		if (empty($cfg['configured']) || empty($cfg['checkout_method'])) {
			return array('success' => FALSE, 'message' => 'Online payment gateway is not configured. Set it in Admin → Vendor → Payment Gateway.');
		}

		$method = $cfg['checkout_method'];
		$order_id = (int)$order['id'];
		$order_unique_id = (string)$order['order_unique_id'];
		$amount = isset($order['payable_amt']) ? (float)$order['payable_amt'] : 0;
		if ($amount <= 0 && isset($order['payment_amount'])) {
			$amount = (float)$order['payment_amount'];
		}
		$user_id = isset($order['user_id']) ? (int)$order['user_id'] : 0;
		$user_name = isset($opts['user_name']) ? $opts['user_name'] : (isset($order['user_name']) ? $order['user_name'] : 'Customer');
		$user_phone = isset($opts['user_phone']) ? $opts['user_phone'] : (isset($order['user_phone']) ? $order['user_phone'] : '');
		$user_email = isset($opts['user_email']) ? $opts['user_email'] : (isset($order['user_email']) ? $order['user_email'] : '');

		if ($method === 'razorpay') {
			return $this->initiate_razorpay($cfg, $order_id, $order_unique_id, $amount, $user_name, $user_phone, $user_email);
		}
		if ($method === 'ccavenue') {
			$return_url = isset($opts['return_url']) ? $opts['return_url'] : site_url('pos-books/ccavenue-return');
			$cancel_url = isset($opts['cancel_url']) ? $opts['cancel_url'] : site_url('pos-books/ccavenue-cancel');
			return $this->initiate_ccavenue($cfg, $order_id, $order_unique_id, $amount, $user_id, $user_name, $user_phone, $user_email, $return_url, $cancel_url);
		}
		if ($method === 'hdfc') {
			$return_url = isset($opts['return_url']) ? $opts['return_url'] : site_url('pos-books/hdfc-return');
			return $this->initiate_hdfc($cfg, $order_id, $order_unique_id, $amount, $user_id, $user_name, $user_phone, $user_email, $return_url);
		}

		return array('success' => FALSE, 'message' => 'Unsupported payment gateway.');
	}

	protected function initiate_razorpay($cfg, $order_id, $order_unique_id, $amount, $user_name, $user_phone, $user_email)
	{
		$key_id = isset($cfg['razorpay_key_id']) ? $cfg['razorpay_key_id'] : '';
		$secret = isset($cfg['razorpay_key_secret']) ? $cfg['razorpay_key_secret'] : '';
		if ($key_id === '' || $secret === '') {
			return array('success' => FALSE, 'message' => 'Razorpay credentials missing.');
		}

		require_once(APPPATH . 'libraries/razorpay-php/Razorpay.php');
		$api = new \Razorpay\Api\Api($key_id, $secret);
		$rp_order = $api->order->create(array(
			'receipt' => $order_unique_id,
			'amount' => (int)round($amount * 100),
			'currency' => 'INR'
		));
		$rp_order_id = $rp_order['id'];

		$update = array(
			'razorpay_order_id' => $rp_order_id,
			'payment_amount' => $amount,
			'payment_method' => 'razorpay',
			'payment_status' => 'pending'
		);
		$this->CI->db->where('id', $order_id)->update('tbl_order_details', array_intersect_key(
			$update,
			array_flip($this->existing_order_cols(array_keys($update)))
		));

		return array(
			'success' => TRUE,
			'gateway' => 'razorpay',
			'payment' => array(
				'gateway' => 'razorpay',
				'razorpay_order_id' => $rp_order_id,
				'razorpay_key_id' => $key_id,
				'pay_amount' => $amount,
				'data' => array(
					'username' => $user_name,
					'phone_number' => $user_phone,
					'email' => $user_email,
					'currency' => 'INR'
				)
			)
		);
	}

	protected function initiate_ccavenue($cfg, $order_id, $order_unique_id, $amount, $user_id, $user_name, $user_phone, $user_email, $return_url, $cancel_url)
	{
		if (empty($cfg['ccavenue_merchant_id']) || empty($cfg['ccavenue_access_code']) || empty($cfg['ccavenue_working_key'])) {
			return array('success' => FALSE, 'message' => 'CCAvenue credentials missing.');
		}

		$ccavenue_data = array(
			'merchant_id' => $cfg['ccavenue_merchant_id'],
			'tid' => time(),
			'order_id' => $order_unique_id,
			'amount' => number_format($amount, 2, '.', ''),
			'currency' => 'INR',
			'billing_name' => $user_name,
			'billing_address' => '',
			'billing_city' => '',
			'billing_state' => '',
			'billing_zip' => '',
			'billing_country' => 'India',
			'billing_tel' => $user_phone,
			'billing_email' => $user_email,
			'delivery_name' => $user_name,
			'delivery_address' => '',
			'delivery_city' => '',
			'delivery_state' => '',
			'delivery_zip' => '',
			'delivery_country' => 'India',
			'delivery_tel' => $user_phone,
			'merchant_param1' => (string)$order_id,
			'merchant_param2' => (string)$user_id,
			'customer_identifier' => (string)$user_id,
			'redirect_url' => $return_url,
			'cancel_url' => $cancel_url,
			'language' => 'EN'
		);

		$prev_meta = array();
		$prev_row = $this->CI->db->select('payment_response')->where('id', $order_id)->get('tbl_order_details')->row_array();
		if (!empty($prev_row['payment_response'])) {
			$decoded = json_decode((string)$prev_row['payment_response'], TRUE);
			if (is_array($decoded)) {
				$prev_meta = $decoded;
			}
		}
		$update = array(
			'payment_method' => 'ccavenue',
			'payment_amount' => $amount,
			'payment_status' => 'pending',
			'payment_response' => json_encode(array_merge($prev_meta, array(
				'channel' => 'online',
				'gateway' => 'ccavenue',
				'awaiting_payment' => TRUE,
				'ccavenue_data' => $ccavenue_data
			)))
		);
		$this->CI->db->where('id', $order_id)->update('tbl_order_details', array_intersect_key(
			$update,
			array_flip($this->existing_order_cols(array_keys($update)))
		));

		return array(
			'success' => TRUE,
			'gateway' => 'ccavenue',
			'payment' => array(
				'gateway' => 'ccavenue',
				'ccavenue_data' => $ccavenue_data,
				'pay_url' => site_url('pos-books/ccavenue-pay')
			)
		);
	}

	protected function initiate_hdfc($cfg, $order_id, $order_unique_id, $amount, $user_id, $user_name, $user_phone, $user_email, $return_url)
	{
		$api_key = isset($cfg['hdfc_api_key']) ? $cfg['hdfc_api_key'] : '';
		$merchant_id = isset($cfg['hdfc_merchant_id']) ? $cfg['hdfc_merchant_id'] : '';
		$reseller_id = !empty($cfg['hdfc_reseller_id']) ? $cfg['hdfc_reseller_id'] : 'hdfc_reseller';
		$session_url = isset($cfg['hdfc_session_url']) ? $cfg['hdfc_session_url'] : '';
		if ($api_key === '' || $merchant_id === '' || $session_url === '') {
			return array('success' => FALSE, 'message' => 'HDFC credentials missing.');
		}

		$name_parts = explode(' ', (string)$user_name, 2);
		$payload = array(
			'order_id' => $order_unique_id,
			'amount' => number_format($amount, 2, '.', ''),
			'customer_id' => (string)max(1, $user_id),
			'customer_email' => $user_email !== '' ? $user_email : 'pos@local',
			'customer_phone' => $user_phone !== '' ? $user_phone : '9999999999',
			'payment_page_client_id' => $merchant_id,
			'action' => 'paymentPage',
			'return_url' => $return_url,
			'currency' => 'INR',
			'description' => 'POS payment',
			'first_name' => $name_parts[0],
			'last_name' => isset($name_parts[1]) ? $name_parts[1] : ''
		);

		$headers = array(
			'Authorization: Basic ' . base64_encode($api_key . ':'),
			'x-merchantid: ' . $merchant_id,
			'x-customerid: ' . (string)max(1, $user_id),
			'x-resellerid: ' . $reseller_id,
			'Content-Type: application/json'
		);

		$curl = curl_init();
		curl_setopt_array($curl, array(
			CURLOPT_URL => $session_url,
			CURLOPT_RETURNTRANSFER => true,
			CURLOPT_TIMEOUT => 30,
			CURLOPT_CUSTOMREQUEST => 'POST',
			CURLOPT_POSTFIELDS => json_encode($payload),
			CURLOPT_HTTPHEADER => $headers,
		));
		$result = curl_exec($curl);
		$err = curl_error($curl);
		curl_close($curl);

		if ($err) {
			return array('success' => FALSE, 'message' => 'HDFC connection error: ' . $err);
		}
		$response = json_decode($result, true);
		if (empty($response['payment_links']['web'])) {
			$msg = isset($response['error_message']) ? $response['error_message'] : 'HDFC session failed.';
			return array('success' => FALSE, 'message' => $msg);
		}

		$prev_meta = array();
		$prev_row = $this->CI->db->select('payment_response')->where('id', $order_id)->get('tbl_order_details')->row_array();
		if (!empty($prev_row['payment_response'])) {
			$decoded = json_decode((string)$prev_row['payment_response'], TRUE);
			if (is_array($decoded)) {
				$prev_meta = $decoded;
			}
		}
		$update = array(
			'payment_method' => 'hdfc',
			'payment_amount' => $amount,
			'payment_status' => 'pending',
			'payment_response' => json_encode(array_merge($prev_meta, array(
				'channel' => 'online',
				'gateway' => 'hdfc',
				'awaiting_payment' => TRUE,
				'hdfc_session' => json_decode($result, TRUE)
			)))
		);
		$this->CI->db->where('id', $order_id)->update('tbl_order_details', array_intersect_key(
			$update,
			array_flip($this->existing_order_cols(array_keys($update)))
		));

		return array(
			'success' => TRUE,
			'gateway' => 'hdfc',
			'payment' => array(
				'gateway' => 'hdfc',
				'url' => $response['payment_links']['web'],
				'status' => 1
			)
		);
	}

	public function verify_razorpay($razorpay_order_id, $payment_id, $signature)
	{
		$cfg = $this->config();
		$secret = isset($cfg['razorpay_key_secret']) ? $cfg['razorpay_key_secret'] : '';
		$key_id = isset($cfg['razorpay_key_id']) ? $cfg['razorpay_key_id'] : '';
		if ($secret === '' || $key_id === '') {
			return array('success' => FALSE, 'message' => 'Razorpay not configured.');
		}
		require_once(APPPATH . 'libraries/razorpay-php/Razorpay.php');
		$api = new \Razorpay\Api\Api($key_id, $secret);
		try {
			$api->utility->verifyPaymentSignature(array(
				'razorpay_order_id' => $razorpay_order_id,
				'razorpay_payment_id' => $payment_id,
				'razorpay_signature' => $signature
			));
		} catch (Exception $e) {
			return array('success' => FALSE, 'message' => 'Signature verification failed.');
		}

		$order = $this->CI->db->where('razorpay_order_id', $razorpay_order_id)->get('tbl_order_details')->row_array();
		if (empty($order)) {
			return array('success' => FALSE, 'message' => 'Order not found for Razorpay payment.');
		}
		return array(
			'success' => TRUE,
			'order' => $order,
			'payment_id' => $payment_id,
			'gateway' => 'razorpay',
			'raw' => array(
				'razorpay_order_id' => $razorpay_order_id,
				'razorpay_payment_id' => $payment_id
			)
		);
	}

	public function encrypt_ccavenue($plainText, $key)
	{
		$key = $this->hex2bin_ccavenue(md5($key));
		$initVector = pack('C*', 0x00, 0x01, 0x02, 0x03, 0x04, 0x05, 0x06, 0x07, 0x08, 0x09, 0x0a, 0x0b, 0x0c, 0x0d, 0x0e, 0x0f);
		$openMode = openssl_encrypt($plainText, 'AES-128-CBC', $key, OPENSSL_RAW_DATA, $initVector);
		return bin2hex($openMode);
	}

	public function decrypt_ccavenue($encryptedText, $key)
	{
		$key = $this->hex2bin_ccavenue(md5($key));
		$initVector = pack('C*', 0x00, 0x01, 0x02, 0x03, 0x04, 0x05, 0x06, 0x07, 0x08, 0x09, 0x0a, 0x0b, 0x0c, 0x0d, 0x0e, 0x0f);
		$encryptedText = $this->hex2bin_ccavenue($encryptedText);
		return openssl_decrypt($encryptedText, 'AES-128-CBC', $key, OPENSSL_RAW_DATA, $initVector);
	}

	protected function hex2bin_ccavenue($hexString)
	{
		$length = strlen($hexString);
		$binString = '';
		$count = 0;
		while ($count < $length) {
			$subString = substr($hexString, $count, 2);
			$packedString = pack('H*', $subString);
			if ($packedString !== false) {
				$binString .= $packedString;
			}
			$count += 2;
		}
		return $binString;
	}

	/**
	 * Redirect browser to CCAvenue after encrypting POST fields.
	 */
	public function redirect_ccavenue_from_post($post)
	{
		$cfg = $this->config();
		$working_key = isset($cfg['ccavenue_working_key']) ? $cfg['ccavenue_working_key'] : '';
		$access_code = isset($cfg['ccavenue_access_code']) ? $cfg['ccavenue_access_code'] : '';
		if ($working_key === '' || $access_code === '') {
			return array('success' => FALSE, 'message' => 'CCAvenue credentials missing.');
		}
		$merchant_data = '';
		foreach ($post as $key => $value) {
			$merchant_data .= $key . '=' . $value . '&';
		}
		$merchant_data = rtrim($merchant_data, '&');
		$encrypted_data = $this->encrypt_ccavenue($merchant_data, $working_key);
		$url = 'https://secure.ccavenue.com/transaction/transaction.do?command=initiateTransaction&encRequest='
			. $encrypted_data . '&access_code=' . $access_code;
		return array('success' => TRUE, 'url' => $url);
	}

	public function parse_ccavenue_response($encResp)
	{
		$cfg = $this->config();
		$working_key = isset($cfg['ccavenue_working_key']) ? $cfg['ccavenue_working_key'] : '';
		if ($working_key === '' || $encResp === '') {
			return array('success' => FALSE, 'message' => 'Invalid CCAvenue response.');
		}
		$rcvdString = $this->decrypt_ccavenue($encResp, $working_key);
		if (!$rcvdString) {
			return array('success' => FALSE, 'message' => 'CCAvenue decryption failed.');
		}
		$response_data = array();
		foreach (explode('&', $rcvdString) as $pair) {
			$parts = explode('=', $pair, 2);
			if (count($parts) === 2) {
				$response_data[$parts[0]] = urldecode($parts[1]);
			}
		}
		$order_status = isset($response_data['order_status']) ? $response_data['order_status'] : '';
		$order_unique_id = isset($response_data['order_id']) ? $response_data['order_id'] : '';
		$tracking_id = isset($response_data['tracking_id']) ? $response_data['tracking_id'] : '';
		if ($order_unique_id === '') {
			return array('success' => FALSE, 'message' => 'Order ID missing in CCAvenue response.');
		}
		$order = $this->CI->db->where('order_unique_id', $order_unique_id)->get('tbl_order_details')->row_array();
		if (empty($order)) {
			return array('success' => FALSE, 'message' => 'Order not found.');
		}
		if ($order_status !== 'Success') {
			return array(
				'success' => FALSE,
				'message' => 'Payment failed or cancelled.',
				'order' => $order,
				'raw' => $response_data
			);
		}
		return array(
			'success' => TRUE,
			'order' => $order,
			'payment_id' => $tracking_id,
			'gateway' => 'ccavenue',
			'raw' => $response_data
		);
	}

	public function verify_hdfc_status($order_unique_id, $user_id = 0)
	{
		$cfg = $this->config();
		$api_key = isset($cfg['hdfc_api_key']) ? $cfg['hdfc_api_key'] : '';
		$merchant_id = isset($cfg['hdfc_merchant_id']) ? $cfg['hdfc_merchant_id'] : '';
		$reseller_id = !empty($cfg['hdfc_reseller_id']) ? $cfg['hdfc_reseller_id'] : 'hdfc_reseller';
		$session_url = isset($cfg['hdfc_session_url']) ? $cfg['hdfc_session_url'] : '';
		if ($api_key === '' || $merchant_id === '') {
			return array('success' => FALSE, 'message' => 'HDFC not configured.');
		}
		$is_sandbox = (strpos($session_url, 'hdfcuat') !== false);
		$status_base = $is_sandbox
			? 'https://smartgateway.hdfcuat.bank.in/orders/'
			: 'https://smartgateway.hdfc.bank.in/orders/';
		$status_url = $status_base . $order_unique_id;

		$curl = curl_init();
		curl_setopt_array($curl, array(
			CURLOPT_URL => $status_url,
			CURLOPT_RETURNTRANSFER => true,
			CURLOPT_TIMEOUT => 30,
			CURLOPT_CUSTOMREQUEST => 'GET',
			CURLOPT_HTTPHEADER => array(
				'Authorization: Basic ' . base64_encode($api_key . ':'),
				'version: 2023-06-30',
				'x-merchantid: ' . $merchant_id,
				'x-customerid: ' . (string)max(1, (int)$user_id),
				'x-resellerid: ' . $reseller_id,
				'Content-Type: application/json'
			),
		));
		$response = curl_exec($curl);
		$err = curl_error($curl);
		curl_close($curl);
		if ($err) {
			return array('success' => FALSE, 'message' => 'HDFC status error: ' . $err);
		}
		$res_obj = json_decode($response, true);
		$status = isset($res_obj['status']) ? $res_obj['status'] : '';
		if ($status !== 'CHARGED' && $status !== 'SUCCESS') {
			return array('success' => FALSE, 'message' => 'Payment not completed.', 'raw' => $res_obj);
		}
		$payment_id = isset($res_obj['txn_id']) ? $res_obj['txn_id'] : (isset($res_obj['id']) ? $res_obj['id'] : '');
		$order = $this->CI->db->where('order_unique_id', $order_unique_id)->get('tbl_order_details')->row_array();
		if (empty($order)) {
			return array('success' => FALSE, 'message' => 'Order not found.');
		}
		return array(
			'success' => TRUE,
			'order' => $order,
			'payment_id' => $payment_id,
			'gateway' => 'hdfc',
			'raw' => $res_obj
		);
	}

	protected function existing_order_cols($cols)
	{
		$out = array();
		foreach ($cols as $c) {
			if ($this->CI->db->field_exists($c, 'tbl_order_details')) {
				$out[] = $c;
			}
		}
		return $out;
	}
}
