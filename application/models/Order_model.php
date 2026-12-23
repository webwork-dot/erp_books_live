<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Order Model
 *
 * Handles database operations for orders
 *
 * @package		ERP
 * @subpackage	Models
 * @category	Models
 * @author		ERP Team
 */
class Order_model extends CI_Model
{
	/**
	 * Constructor
	 *
	 * @return	void
	 */
	public function __construct()
	{
		parent::__construct();
		// Use default database connection (will be switched to vendor database by Vendor_base)
		// Do not load separate connection - use $this->db which is switched to vendor database
	}

	/**
	 * List/export address line for an order. Placeholder labels (Store Pickup, etc.) become "-".
	 *
	 * @param	int	$order_id
	 * @return	array{address:string,hint:string,line_raw:string}
	 */
	protected function format_order_list_address($order_id)
	{
		$out = array('address' => '-', 'hint' => '', 'line_raw' => '', 'pincode' => '');
		$order_id = (int) $order_id;
		if ($order_id <= 0 || !$this->db->table_exists('tbl_order_address')) {
			return $out;
		}
		$addr_select = 'address, city, state, pincode';
		if ($this->db->field_exists('address_type', 'tbl_order_address')) {
			$addr_select .= ', address_type';
		}
		$row = $this->db->select($addr_select)->where('order_id', $order_id)->limit(1)->get('tbl_order_address')->row_array();
		if (empty($row)) {
			return $out;
		}
		$line_raw = isset($row['address']) ? trim((string) $row['address']) : '';
		$hint = isset($row['address_type']) ? strtolower(trim((string) $row['address_type'])) : '';
		$out['line_raw'] = $line_raw;
		$out['hint'] = $hint;
		$placeholders = array(
			'store pickup', 'counter sale', 'deliver at school', 'pickup', 'collect at store', 'at store', 'at school'
		);
		$is_placeholder = ($line_raw === '' || in_array(strtolower($line_raw), $placeholders, true));
		if ($is_placeholder || in_array($hint, array('pickup', 'school'), true)) {
			// Store/school pickup: leave Address column empty ("-")
			$out['address'] = '-';
			if ($hint === '' && $is_placeholder) {
				$ll = strtolower($line_raw);
				if (strpos($ll, 'store') !== false || $ll === 'pickup' || $ll === 'counter sale') {
					$out['hint'] = 'pickup';
				} elseif (strpos($ll, 'school') !== false) {
					$out['hint'] = 'school';
				}
			}
			return $out;
		}
		$parts = array_filter(array($line_raw, isset($row['city']) ? $row['city'] : '', isset($row['state']) ? $row['state'] : '', isset($row['pincode']) ? $row['pincode'] : ''));
		$out['address'] = !empty($parts) ? implode(', ', $parts) : '-';
		$out['pincode'] = !empty($row['pincode']) ? trim((string) $row['pincode']) : '';
		return $out;
	}

	/**
	 * School/branch display name from order items.
	 *
	 * @param	int	$order_id
	 * @return	string
	 */
	protected function get_order_list_school_name($order_id)
	{
		$order_id = (int) $order_id;
		if ($order_id <= 0) {
			return '-';
		}
		$school_query = $this->db->query("
			SELECT
				CASE
					WHEN oi.branch_id IS NOT NULL THEN (SELECT CONCAT(sb.branch_name, ' (', s.school_name, ')') FROM erp_school_branches sb LEFT JOIN erp_schools s ON s.id = sb.school_id WHERE sb.id = oi.branch_id LIMIT 1)
					WHEN oi.school_id IS NOT NULL THEN (SELECT school_name FROM erp_schools WHERE id = oi.school_id LIMIT 1)
					ELSE NULL
				END as school_name
			FROM tbl_order_items oi
			WHERE oi.order_id = " . $order_id . "
			AND (oi.school_id IS NOT NULL OR oi.branch_id IS NOT NULL)
			ORDER BY oi.id ASC
			LIMIT 1
		");
		if ($school_query->num_rows() > 0 && !empty($school_query->row()->school_name)) {
			return (string) $school_query->row()->school_name;
		}
		return '-';
	}

	/**
	 * SQL fragment classifying delivery: store | school | home/address | stall.
	 * Uses delivery_type (POS: pickup/school/delivery/stall), delivery_mode, is_deliver_at_school, remark.
	 *
	 * @param	string	$type	store|school|home|address|stall
	 * @param	string	$alias	Table alias (default d)
	 * @return	string	AND (...) clause, or empty string
	 */
	public function build_staff_stall_filter_sql($staff_warehouse_ids, $alias = 'd')
	{
		if (empty($staff_warehouse_ids) || !is_array($staff_warehouse_ids)) {
			return '';
		}
		if (!$this->db->field_exists('pos_location_id', 'tbl_order_details')) {
			return '';
		}
		$wh_ids = array_values(array_filter(array_map('intval', $staff_warehouse_ids)));
		if (empty($wh_ids)) {
			return '';
		}
		$loc_ids = array();
		if ($this->db->table_exists('inventory_locations')) {
			$rows = $this->db->select('id')
				->from('inventory_locations')
				->where('location_type', 'warehouse')
				->where_in('location_ref_id', $wh_ids)
				->get()
				->result_array();
			foreach ($rows as $r) {
				if (!empty($r['id'])) $loc_ids[] = (int)$r['id'];
			}
		}
		$school_ids = array();
		if ($this->db->table_exists('erp_schools') && $this->db->field_exists('default_stall_id', 'erp_schools')) {
			$srows = $this->db->select('id')
				->from('erp_schools')
				->where_in('default_stall_id', $wh_ids)
				->get()
				->result_array();
			foreach ($srows as $sr) {
				if (!empty($sr['id'])) $school_ids[(int)$sr['id']] = (int)$sr['id'];
			}
		}
		if ($this->db->table_exists('erp_stall_schools')) {
			$mrows = $this->db->select('school_id')
				->from('erp_stall_schools')
				->where_in('stall_id', $wh_ids)
				->get()
				->result_array();
			foreach ($mrows as $mr) {
				if (!empty($mr['school_id'])) $school_ids[(int)$mr['school_id']] = (int)$mr['school_id'];
			}
		}
		if ($this->db->table_exists('erp_purchase_warehouses')
			&& $this->db->field_exists('is_stall', 'erp_purchase_warehouses')
			&& $this->db->field_exists('school_id', 'erp_purchase_warehouses')) {
			$wrows = $this->db->select('school_id')
				->from('erp_purchase_warehouses')
				->where_in('id', $wh_ids)
				->where('is_stall', 1)
				->where('school_id IS NOT NULL', null, false)
				->where('school_id >', 0)
				->get()
				->result_array();
			foreach ($wrows as $wr) {
				if (!empty($wr['school_id'])) $school_ids[(int)$wr['school_id']] = (int)$wr['school_id'];
			}
		}
		$a = preg_replace('/[^a-zA-Z0-9_]/', '', (string)$alias) ?: 'd';
		$or_parts = array();
		/* Direct stall assignment on the order (POS counter) */
		if ($this->db->field_exists('stall_id', 'tbl_order_details')) {
			$or_parts[] = $a . '.stall_id IN (' . implode(',', $wh_ids) . ')';
		}
		if (!empty($loc_ids)) {
			$or_parts[] = $a . '.pos_location_id IN (' . implode(',', $loc_ids) . ')';
		}
		if (!empty($school_ids)) {
			$sc_csv = implode(',', array_values($school_ids));
			$school_conds = array();
			if ($this->db->field_exists('school_id', 'tbl_order_details')) {
				$school_conds[] = $a . '.school_id IN (' . $sc_csv . ')';
			}
			$school_conds[] = "EXISTS (SELECT 1 FROM tbl_order_items oi_st LEFT JOIN erp_booksets bs_st ON (bs_st.id = oi_st.product_id AND oi_st.order_type = 'bookset') LEFT JOIN erp_bookset_packages bp_st ON (bp_st.id = oi_st.product_id AND oi_st.order_type = 'package') LEFT JOIN erp_uniforms u_st ON (u_st.id = oi_st.product_id AND LOWER(TRIM(COALESCE(oi_st.order_type, ''))) IN ('uniform','uniforms','shoe')) WHERE oi_st.order_id = {$a}.id AND (bs_st.school_id IN ({$sc_csv}) OR bp_st.school_id IN ({$sc_csv}) OR u_st.school_id IN ({$sc_csv})))";
			$or_parts[] = '((' . $a . '.pos_location_id IS NULL OR ' . $a . '.pos_location_id = 0) AND (' . implode(' OR ', $school_conds) . '))';
		}
		if (empty($or_parts)) {
			return ' AND 1=0';
		}
		return ' AND (' . implode(' OR ', $or_parts) . ')';
	}

	public function build_delivery_type_sql($type, $alias = 'd')
	{
		$type = strtolower(trim((string) $type));
		if ($type === 'address') {
			$type = 'home';
		}
		if ($type === 'at_stall' || $type === 'at-stall') {
			$type = 'stall';
		}
		if (!in_array($type, array('store', 'school', 'home', 'stall', 'deliver_later'), true)) {
			return '';
		}

		$a = preg_replace('/[^a-zA-Z0-9_]/', '', $alias);
		if ($a === '') {
			$a = 'd';
		}

		// Orders with at least one bookset component marked "Deliver Later" (still pending).
		if ($type === 'deliver_later') {
			return " AND {$a}.order_status NOT IN ('5') AND EXISTS (
				SELECT 1 FROM tbl_order_items oi_dl
				WHERE oi_dl.order_id = {$a}.id
					AND oi_dl.bookset_packages_json IS NOT NULL
					AND oi_dl.bookset_packages_json LIKE '%deliver_later_products%'
					AND oi_dl.bookset_packages_json NOT LIKE '%\"deliver_later_products\":[]%'
					AND oi_dl.bookset_packages_json NOT LIKE '%\"deliver_later_products\": []%'
			)";
		}

		$has_delivery_type = $this->db->field_exists('delivery_type', 'tbl_order_details');
		$has_delivery_mode = $this->db->field_exists('delivery_mode', 'tbl_order_details');
		$has_school_flag = $this->db->field_exists('is_deliver_at_school', 'tbl_order_details');
		$has_remark = $this->db->field_exists('remark', 'tbl_order_details');

		$parts = array();

		if ($type === 'school') {
			if ($has_delivery_type) {
				$parts[] = "LOWER(TRIM(COALESCE({$a}.delivery_type, ''))) = 'school'";
			}
			if ($has_delivery_mode) {
				$parts[] = "LOWER(TRIM(COALESCE({$a}.delivery_mode, ''))) = 'school'";
			}
			if ($has_school_flag) {
				$school_flag_conds = array("COALESCE({$a}.is_deliver_at_school, 0) = 1");
				if ($has_delivery_type) {
					$school_flag_conds[] = "LOWER(TRIM(COALESCE({$a}.delivery_type, ''))) NOT IN ('pickup','store','stall','at_stall','at-stall','delivery','home')";
				}
				if ($has_delivery_mode) {
					$school_flag_conds[] = "LOWER(TRIM(COALESCE({$a}.delivery_mode, ''))) NOT IN ('store','stall','at_stall','at-stall','home')";
				}
				if ($has_remark) {
					$school_flag_conds[] = "({$a}.remark IS NULL OR ({$a}.remark NOT LIKE '%delivery=store%' AND {$a}.remark NOT LIKE '%delivery=stall%' AND {$a}.remark NOT LIKE '%delivery=home%'))";
				}
				$parts[] = '(' . implode(' AND ', $school_flag_conds) . ')';
			}
			if ($has_remark) {
				$parts[] = "{$a}.remark LIKE '%delivery=school%'";
			}
		} elseif ($type === 'store') {
			if ($has_delivery_type) {
				$parts[] = "LOWER(TRIM(COALESCE({$a}.delivery_type, ''))) IN ('pickup','store')";
			}
			if ($has_delivery_mode) {
				$parts[] = "LOWER(TRIM(COALESCE({$a}.delivery_mode, ''))) = 'store'";
			}
			if ($has_remark) {
				$parts[] = "{$a}.remark LIKE '%delivery=store%'";
			}
		} elseif ($type === 'stall') {
			if ($has_delivery_type) {
				$parts[] = "LOWER(TRIM(COALESCE({$a}.delivery_type, ''))) IN ('stall','at_stall','at-stall')";
			}
			if ($has_delivery_mode) {
				$parts[] = "LOWER(TRIM(COALESCE({$a}.delivery_mode, ''))) IN ('stall','at_stall','at-stall')";
			}
			if ($has_remark) {
				$parts[] = "{$a}.remark LIKE '%delivery=stall%'";
			}
		} else {
			// home: explicit home/delivery, or legacy website (not school / not store / not stall)
			$explicit = array();
			if ($has_delivery_type) {
				$explicit[] = "LOWER(TRIM(COALESCE({$a}.delivery_type, ''))) IN ('delivery','home')";
			}
			if ($has_delivery_mode) {
				$explicit[] = "LOWER(TRIM(COALESCE({$a}.delivery_mode, ''))) = 'home'";
			}
			if ($has_remark) {
				$explicit[] = "{$a}.remark LIKE '%delivery=home%'";
			}

			$not_school = array();
			if ($has_delivery_type) {
				$not_school[] = "LOWER(TRIM(COALESCE({$a}.delivery_type, ''))) NOT IN ('school','pickup','store','stall','at_stall','at-stall')";
			}
			if ($has_delivery_mode) {
				$not_school[] = "LOWER(TRIM(COALESCE({$a}.delivery_mode, ''))) NOT IN ('school','store','stall','at_stall','at-stall')";
			}
			if ($has_school_flag) {
				$not_school[] = "COALESCE({$a}.is_deliver_at_school, 0) = 0";
			}
			if ($has_remark) {
				$not_school[] = "({$a}.remark IS NULL OR ({$a}.remark NOT LIKE '%delivery=school%' AND {$a}.remark NOT LIKE '%delivery=store%' AND {$a}.remark NOT LIKE '%delivery=stall%'))";
			}

			if (!empty($explicit)) {
				$parts[] = '(' . implode(' OR ', $explicit) . ')';
			}
			if (!empty($not_school)) {
				// Legacy / website home when nothing marks school, store, or stall
				$parts[] = '(' . implode(' AND ', $not_school) . ')';
			}
		}

		if (empty($parts)) {
			return '';
		}
		return ' AND (' . implode(' OR ', $parts) . ')';
	}

	/**
	 * SQL AND-clause restricting orders by product-type scope (bookset|uniform|individual|shoe).
	 *
	 * @param	string	$scope
	 * @param	string	$alias	tbl_order_details alias (e.g. d) or empty for bare table name
	 * @return	string
	 */
	/**
	 * Build SQL fragment restricting orders to the vendor panel's active accounting period.
	 *
	 * @param	string	$alias
	 * @return	string
	 */
	public function build_active_period_sql($alias = 'd')
	{
		$CI =& get_instance();
		if (!isset($CI->active_period) || !is_array($CI->active_period) || empty($CI->active_period['start_date']) || empty($CI->active_period['end_date'])) {
			return '';
		}
		$a = preg_replace('/[^a-zA-Z0-9_]/', '', (string) $alias);
		$col = ($a !== '') ? "{$a}.order_date" : 'tbl_order_details.order_date';
		$start = $this->db->escape($CI->active_period['start_date']);
		$end = $this->db->escape($CI->active_period['end_date']);
		return " AND ({$col} >= {$start} AND {$col} <= {$end})";
	}

	public function build_order_type_scope_sql($scope, $alias = 'd')
	{
		$period_sql = $this->build_active_period_sql($alias);
		$scope = strtolower(trim((string) $scope));
		if (!in_array($scope, array('bookset', 'uniform', 'individual', 'shoe'), TRUE))
		{
			return $period_sql;
		}

		$a = preg_replace('/[^a-zA-Z0-9_]/', '', (string) $alias);
		$id_expr = ($a !== '') ? "{$a}.id" : 'tbl_order_details.id';
		$has_type_order = $this->db->field_exists('type_order', 'tbl_order_details');
		$type_order_expr = '';
		if ($has_type_order)
		{
			$type_order_expr = ($a !== '')
				? "LOWER(TRIM(COALESCE({$a}.type_order, '')))"
				: "LOWER(TRIM(COALESCE(tbl_order_details.type_order, '')))";
		}
		$has_kind = $this->db->table_exists('erp_uniforms') && $this->db->field_exists('product_kind', 'erp_uniforms');

		if ($scope === 'bookset')
		{
			$parts = array();
			if ($type_order_expr !== '')
			{
				$parts[] = "{$type_order_expr} IN ('bookset', 'package')";
			}
			$parts[] = "EXISTS (SELECT 1 FROM tbl_order_items oi_ts WHERE oi_ts.order_id = {$id_expr} AND LOWER(TRIM(COALESCE(oi_ts.order_type, ''))) IN ('bookset', 'package'))";
			return $period_sql . ' AND (' . implode(' OR ', $parts) . ')';
		}

		if ($scope === 'individual')
		{
			$list = "'individual', 'textbook', 'notebook', 'stationery', 'cloth', 'cloths', 'pos_books'";
			$non_ind_list = "'bookset', 'package', 'uniform', 'uniforms', 'shoe'";
			$parts = array();
			$parts[] = "EXISTS (SELECT 1 FROM tbl_order_items oi_ts WHERE oi_ts.order_id = {$id_expr} AND LOWER(TRIM(COALESCE(oi_ts.order_type, ''))) IN ({$list}))";
			if ($type_order_expr !== '')
			{
				$parts[] = "({$type_order_expr} IN ({$list}) AND NOT EXISTS (SELECT 1 FROM tbl_order_items oi_ni WHERE oi_ni.order_id = {$id_expr} AND LOWER(TRIM(COALESCE(oi_ni.order_type, ''))) IN ({$non_ind_list})))";
			}
			$no_school_sql = " AND NOT EXISTS (SELECT 1 FROM tbl_order_items oi_sc WHERE oi_sc.order_id = {$id_expr} AND (COALESCE(oi_sc.school_id, 0) > 0 OR COALESCE(oi_sc.branch_id, 0) > 0))";
			return $period_sql . ' AND (' . implode(' OR ', $parts) . ')' . $no_school_sql;
		}

		if ($scope === 'shoe')
		{
			$parts = array();
			if ($type_order_expr !== '')
			{
				$parts[] = "{$type_order_expr} = 'shoe'";
			}
			$parts[] = "EXISTS (SELECT 1 FROM tbl_order_items oi_ts WHERE oi_ts.order_id = {$id_expr} AND LOWER(TRIM(COALESCE(oi_ts.order_type, ''))) = 'shoe')";
			if ($has_kind)
			{
				$parts[] = "EXISTS (
					SELECT 1 FROM tbl_order_items oi_ts
					INNER JOIN erp_uniforms u ON u.id = oi_ts.product_id
					WHERE oi_ts.order_id = {$id_expr}
					  AND LOWER(TRIM(COALESCE(oi_ts.order_type, ''))) IN ('uniform', 'uniforms')
					  AND u.product_kind = 'shoe'
				)";
			}
			return $period_sql . ' AND (' . implode(' OR ', $parts) . ')';
		}

		// uniform — exclude shoe-kind lines when product_kind exists
		$parts = array();
		if ($type_order_expr !== '')
		{
			if ($has_kind)
			{
				$parts[] = "({$type_order_expr} IN ('uniform', 'uniforms') AND NOT EXISTS (
					SELECT 1 FROM tbl_order_items oi_x
					INNER JOIN erp_uniforms u ON u.id = oi_x.product_id
					WHERE oi_x.order_id = {$id_expr}
					  AND LOWER(TRIM(COALESCE(oi_x.order_type, ''))) IN ('uniform', 'uniforms')
					  AND u.product_kind = 'shoe'
				))";
			}
			else
			{
				$parts[] = "{$type_order_expr} IN ('uniform', 'uniforms')";
			}
		}
		if ($has_kind)
		{
			$parts[] = "EXISTS (
				SELECT 1 FROM tbl_order_items oi_ts
				LEFT JOIN erp_uniforms u ON u.id = oi_ts.product_id
					AND LOWER(TRIM(COALESCE(oi_ts.order_type, ''))) IN ('uniform', 'uniforms')
				WHERE oi_ts.order_id = {$id_expr}
				  AND LOWER(TRIM(COALESCE(oi_ts.order_type, ''))) IN ('uniform', 'uniforms')
				  AND (u.id IS NULL OR IFNULL(u.product_kind, 'uniform') <> 'shoe')
			)";
		}
		else
		{
			$parts[] = "EXISTS (SELECT 1 FROM tbl_order_items oi_ts WHERE oi_ts.order_id = {$id_expr} AND LOWER(TRIM(COALESCE(oi_ts.order_type, ''))) IN ('uniform', 'uniforms'))";
		}

		return $period_sql . ' AND (' . implode(' OR ', $parts) . ')';
	}

	/**
	 * Undelivered order counts + amounts by delivery destination (website + POS).
	 * Excludes delivered (4), cancelled (5), return (7).
	 *
	 * @param	int	$vendor_id	Vendor ID (tenant DB already switched)
	 * @param	string	$order_type_scope	Optional bookset|uniform|individual|shoe
	 * @return	array{store:array,school:array,home:array,stall:array}
	 */
	public function get_undelivered_delivery_counts($vendor_id = 0, $order_type_scope = '', $staff_warehouse_ids = array())
	{
		$empty = array(
			'total' => 0, 'pending' => 0, 'paid' => 0,
			'total_amt' => 0.0, 'pending_amt' => 0.0, 'paid_amt' => 0.0
		);
		$counts = array('store' => $empty, 'school' => $empty, 'home' => $empty, 'stall' => $empty);
		$pay_ok = "(d.payment_status='success' OR d.payment_status='cod' OR d.payment_status='payment_at_school' OR d.payment_status='payment_at_scho' OR d.payment_method='cod' OR d.payment_method='payment_at_school' OR d.payment_method='payment_at_scho' OR (d.source='pos' AND (d.payment_status='pending' OR d.payment_method='pending')))";
		$undelivered = "d.order_status IN ('1','2','3','6')";
		$is_pending = "(d.payment_status IN ('pending','payment_at_school','payment_at_scho','pay_later','cod') OR (d.payment_status <> 'success' AND d.payment_method IN ('pending','payment_at_school','payment_at_scho','pay_later','cod')))";
		$type_scope_filter = $this->build_order_type_scope_sql($order_type_scope, 'd');
		$staff_stall_filter = $this->build_staff_stall_filter_sql($staff_warehouse_ids, 'd');

		$amt_expr = 'COALESCE(NULLIF(d.payable_amt, 0), NULLIF(d.total_amt, 0), 0)';
		if (!$this->db->field_exists('payable_amt', 'tbl_order_details')) {
			$amt_expr = $this->db->field_exists('total_amt', 'tbl_order_details')
				? 'COALESCE(d.total_amt, 0)'
				: '0';
		} elseif (!$this->db->field_exists('total_amt', 'tbl_order_details')) {
			$amt_expr = 'COALESCE(d.payable_amt, 0)';
		}

		foreach (array('store', 'school', 'home', 'stall') as $type) {
			$delivery_sql = $this->build_delivery_type_sql($type, 'd');
			if ($delivery_sql === '') {
				continue;
			}
			$type_staff_filter = ($type === 'stall' && !empty($staff_warehouse_ids)) ? $staff_stall_filter : '';
			$sql = "SELECT
					COUNT(*) AS total,
					SUM(CASE WHEN x.is_pending = 1 THEN 1 ELSE 0 END) AS pending,
					SUM(CASE WHEN x.is_pending = 0 THEN 1 ELSE 0 END) AS paid,
					COALESCE(SUM(x.amt), 0) AS total_amt,
					COALESCE(SUM(CASE WHEN x.is_pending = 1 THEN x.amt ELSE 0 END), 0) AS pending_amt,
					COALESCE(SUM(CASE WHEN x.is_pending = 0 THEN x.amt ELSE 0 END), 0) AS paid_amt
				FROM (
					SELECT
						d.id,
						CASE WHEN {$is_pending} THEN 1 ELSE 0 END AS is_pending,
						{$amt_expr} AS amt
					FROM tbl_order_details d
					WHERE {$pay_ok}
						AND {$undelivered}
						AND EXISTS (SELECT 1 FROM tbl_order_items oi WHERE oi.order_id = d.id)
						{$delivery_sql}
						{$type_scope_filter}
						{$type_staff_filter}
					GROUP BY d.id
				) x";
			$row = $this->db->query($sql)->row();
			$counts[$type] = array(
				'total' => isset($row->total) ? (int) $row->total : 0,
				'pending' => isset($row->pending) ? (int) $row->pending : 0,
				'paid' => isset($row->paid) ? (int) $row->paid : 0,
				'total_amt' => isset($row->total_amt) ? (float) $row->total_amt : 0.0,
				'pending_amt' => isset($row->pending_amt) ? (float) $row->pending_amt : 0.0,
				'paid_amt' => isset($row->paid_amt) ? (float) $row->paid_amt : 0.0
			);
		}

		return $counts;
	}

	/**
	 * Undelivered delivery destination counts keyed by order type scope.
	 *
	 * @param	int	$vendor_id
	 * @param	array	$scopes	bookset|uniform|individual|shoe
	 * @param	array	$staff_warehouse_ids
	 * @return	array
	 */
	public function get_undelivered_delivery_counts_by_type($vendor_id = 0, $scopes = array(), $staff_warehouse_ids = array())
	{
		$out = array();
		if (!is_array($scopes) || empty($scopes)) {
			$scopes = array('bookset', 'uniform', 'shoe', 'individual');
		}
		foreach ($scopes as $scope) {
			$scope = strtolower(trim((string) $scope));
			if ($scope === '') {
				continue;
			}
			$out[$scope] = $this->get_undelivered_delivery_counts($vendor_id, $scope, $staff_warehouse_ids);
		}
		return $out;
	}
	
	/**
	 * Get orders by vendor with filters
	 *
	 * @param	int	$vendor_id	Vendor ID
	 * @param	array	$filters	Optional filters (payment_status, order_status, search)
	 * @param	int	$limit		Limit (for pagination)
	 * @param	int	$offset		Offset (for pagination)
	 * @return	array	Array of orders
	 */
	public function getOrdersByVendor($vendor_id, $filters = array(), $limit = NULL, $offset = 0)
	{
		$this->db->select('erp_orders.*, erp_schools.school_name, erp_schools.affiliation_no, erp_school_branches.branch_name, erp_school_branches.school_id as parent_school_id');
		$this->db->from('erp_orders');
		$this->db->join('erp_schools', 'erp_schools.id = erp_orders.school_id', 'left');
		$this->db->join('erp_school_branches', 'erp_school_branches.id = erp_orders.school_id', 'left');
		$this->db->where('erp_orders.vendor_id', $vendor_id);
		
		// Apply filters
		if (isset($filters['payment_status']) && !empty($filters['payment_status']))
		{
			$this->db->where('erp_orders.payment_status', $filters['payment_status']);
		}
		
		if (isset($filters['order_status']) && !empty($filters['order_status']))
		{
			$this->db->where('erp_orders.order_status', $filters['order_status']);
		}
		
		if (isset($filters['search']) && !empty($filters['search']))
		{
			$this->db->group_start();
			$this->db->like('erp_orders.order_number', $filters['search']);
			$this->db->or_like('erp_schools.school_name', $filters['search']);
			$this->db->or_like('erp_orders.customer_name', $filters['search']);
			$this->db->or_like('erp_orders.customer_email', $filters['search']);
			$this->db->group_end();
		}
		
		// Order by date descending
		$this->db->order_by('erp_orders.order_date', 'DESC');
		$this->db->order_by('erp_orders.id', 'DESC');
		
		if ($limit !== NULL)
		{
			$this->db->limit($limit, $offset);
		}
		
		$query = $this->db->get();
		$orders = $query->result_array();
		
		// Fetch grade, board, and branch information for each order
		foreach ($orders as &$order)
		{
			$order['grade_name'] = NULL;
			$order['board_name'] = NULL;
			
			// If branch_name exists, this is a branch order - get parent school name
			if (!empty($order['branch_name']) && !empty($order['parent_school_id']))
			{
				$this->db->select('school_name');
				$this->db->from('erp_schools');
				$this->db->where('id', $order['parent_school_id']);
				$parent_query = $this->db->get();
				if ($parent_query->num_rows() > 0)
				{
					$parent = $parent_query->row_array();
					$order['parent_school_name'] = $parent['school_name'];
					// Use parent school name as the main school name
					$order['school_name'] = $parent['school_name'];
				}
			}
			
			// Try to get grade and board from order items (bookset/package)
			$this->db->select('oi.bookset_id, oi.package_id');
			$this->db->from('erp_order_items oi');
			$this->db->where('oi.order_id', $order['id']);
			$this->db->where_in('oi.product_type', array('bookset', 'package'));
			$this->db->limit(1);
			$item_query = $this->db->get();
			
			if ($item_query->num_rows() > 0)
			{
				$item = $item_query->row_array();
				
				// Check if booksets table exists
				if ($this->db->table_exists('erp_booksets') && !empty($item['bookset_id']))
				{
					$this->db->select('bs.grade_id, bs.board_id, tg.name as grade_name, sb.board_name');
					$this->db->from('erp_booksets bs');
					$this->db->join('erp_textbook_grades tg', 'tg.id = bs.grade_id', 'left');
					$this->db->join('erp_school_boards sb', 'sb.id = bs.board_id', 'left');
					$this->db->where('bs.id', $item['bookset_id']);
					$bookset_query = $this->db->get();
					
					if ($bookset_query->num_rows() > 0)
					{
						$bookset = $bookset_query->row_array();
						$order['grade_name'] = $bookset['grade_name'];
						$order['board_name'] = $bookset['board_name'];
					}
				}
				// Check if bookset_packages table exists
				elseif ($this->db->table_exists('erp_bookset_packages') && !empty($item['package_id']))
				{
					$this->db->select('bp.grade_id, bp.board_id, tg.name as grade_name, sb.board_name');
					$this->db->from('erp_bookset_packages bp');
					$this->db->join('erp_textbook_grades tg', 'tg.id = bp.grade_id', 'left');
					$this->db->join('erp_school_boards sb', 'sb.id = bp.board_id', 'left');
					$this->db->where('bp.id', $item['package_id']);
					$package_query = $this->db->get();
					
					if ($package_query->num_rows() > 0)
					{
						$package = $package_query->row_array();
						$order['grade_name'] = $package['grade_name'];
						$order['board_name'] = $package['board_name'];
					}
				}
			}
			
			// If still no grade/board, try to get first board from school
			if (empty($order['board_name']) && !empty($order['school_id']))
			{
				$this->db->select('sb.board_name');
				$this->db->from('erp_school_boards_mapping sbm');
				$this->db->join('erp_school_boards sb', 'sb.id = sbm.board_id', 'left');
				$this->db->where('sbm.school_id', $order['school_id']);
				$this->db->limit(1);
				$board_query = $this->db->get();
				
				if ($board_query->num_rows() > 0)
				{
					$board = $board_query->row_array();
					$order['board_name'] = $board['board_name'];
				}
			}
		}
		
		return $orders;
	}
	
	/**
	 * Get total orders count by vendor with filters
	 *
	 * @param	int	$vendor_id	Vendor ID
	 * @param	array	$filters	Optional filters
	 * @return	int	Total number of orders
	 */
	public function getTotalOrdersByVendor($vendor_id, $filters = array())
	{
		$this->db->from('erp_orders');
		$this->db->join('erp_schools', 'erp_schools.id = erp_orders.school_id', 'left');
		$this->db->where('erp_orders.vendor_id', $vendor_id);
		
		// Apply filters
		if (isset($filters['payment_status']) && !empty($filters['payment_status']))
		{
			$this->db->where('erp_orders.payment_status', $filters['payment_status']);
		}
		
		if (isset($filters['order_status']) && !empty($filters['order_status']))
		{
			$this->db->where('erp_orders.order_status', $filters['order_status']);
		}
		
		if (isset($filters['search']) && !empty($filters['search']))
		{
			$this->db->group_start();
			$this->db->like('erp_orders.order_number', $filters['search']);
			$this->db->or_like('erp_schools.school_name', $filters['search']);
			$this->db->or_like('erp_orders.customer_name', $filters['search']);
			$this->db->or_like('erp_orders.customer_email', $filters['search']);
			$this->db->group_end();
		}
		
		return $this->db->count_all_results();
	}
	
	/**
	 * Get order by ID with items
	 *
	 * @param	int	$order_id	Order ID
	 * @param	int	$vendor_id	Vendor ID (for security)
	 * @return	array|false	Order data with items or false if not found
	 */
	public function getOrderById($order_id, $vendor_id = NULL)
	{
		$this->db->select('erp_orders.*, erp_schools.school_name, erp_schools.affiliation_no, erp_schools.address as school_address, erp_schools.phone as school_phone, erp_schools.email as school_email');
		$this->db->from('erp_orders');
		$this->db->join('erp_schools', 'erp_schools.id = erp_orders.school_id', 'left');
		$this->db->where('erp_orders.id', $order_id);
		
		if ($vendor_id !== NULL)
		{
			$this->db->where('erp_orders.vendor_id', $vendor_id);
		}
		
		$query = $this->db->get();
		$order = $query->row_array();
		
		if ($order)
		{
			// Get order items
			$order['items'] = $this->getOrderItems($order_id);
			
			// Try to get grade and board from order items
			$order['grade_name'] = NULL;
			$order['board_name'] = NULL;
			
			// Try to get grade and board from order items (bookset/package)
			$this->db->select('oi.bookset_id, oi.package_id');
			$this->db->from('erp_order_items oi');
			$this->db->where('oi.order_id', $order_id);
			$this->db->where_in('oi.product_type', array('bookset', 'package'));
			$this->db->limit(1);
			$item_query = $this->db->get();
			
			if ($item_query->num_rows() > 0)
			{
				$item = $item_query->row_array();
				
				// Check if booksets table exists
				if ($this->db->table_exists('erp_booksets') && !empty($item['bookset_id']))
				{
					$this->db->select('bs.grade_id, bs.board_id, tg.name as grade_name, sb.board_name');
					$this->db->from('erp_booksets bs');
					$this->db->join('erp_textbook_grades tg', 'tg.id = bs.grade_id', 'left');
					$this->db->join('erp_school_boards sb', 'sb.id = bs.board_id', 'left');
					$this->db->where('bs.id', $item['bookset_id']);
					$bookset_query = $this->db->get();
					
					if ($bookset_query->num_rows() > 0)
					{
						$bookset = $bookset_query->row_array();
						$order['grade_name'] = $bookset['grade_name'];
						$order['board_name'] = $bookset['board_name'];
					}
				}
				// Check if bookset_packages table exists
				elseif ($this->db->table_exists('erp_bookset_packages') && !empty($item['package_id']))
				{
					$this->db->select('bp.grade_id, bp.board_id, tg.name as grade_name, sb.board_name');
					$this->db->from('erp_bookset_packages bp');
					$this->db->join('erp_textbook_grades tg', 'tg.id = bp.grade_id', 'left');
					$this->db->join('erp_school_boards sb', 'sb.id = bp.board_id', 'left');
					$this->db->where('bp.id', $item['package_id']);
					$package_query = $this->db->get();
					
					if ($package_query->num_rows() > 0)
					{
						$package = $package_query->row_array();
						$order['grade_name'] = $package['grade_name'];
						$order['board_name'] = $package['board_name'];
					}
				}
			}
			
			// If still no grade/board, try to get first board from school
			if (empty($order['board_name']) && !empty($order['school_id']))
			{
				$this->db->select('sb.board_name');
				$this->db->from('erp_school_boards_mapping sbm');
				$this->db->join('erp_school_boards sb', 'sb.id = sbm.board_id', 'left');
				$this->db->where('sbm.school_id', $order['school_id']);
				$this->db->limit(1);
				$board_query = $this->db->get();
				
				if ($board_query->num_rows() > 0)
				{
					$board = $board_query->row_array();
					$order['board_name'] = $board['board_name'];
				}
			}
		}
		
		return $order ? $order : false;
	}
	
	/**
	 * Get order items by order ID
	 *
	 * @param	int	$order_id	Order ID
	 * @return	array	Array of order items
	 */
	public function getOrderItems($order_id)
	{
		$this->db->from('erp_order_items');
		$this->db->where('order_id', $order_id);
		$this->db->order_by('id', 'ASC');
		$query = $this->db->get();
		
		return $query->result_array();
	}
	
	/**
	 * Get order statistics by vendor
	 *
	 * @param	int	$vendor_id	Vendor ID
	 * @return	array	Statistics array
	 */
	public function getOrderStatistics($vendor_id)
	{
		$stats = array();
		
		// Total orders
		$this->db->where('vendor_id', $vendor_id);
		$stats['total'] = $this->db->count_all_results('erp_orders');
		
		// Payment pending
		$this->db->where('vendor_id', $vendor_id);
		$this->db->where('payment_status', 'pending');
		$stats['payment_pending'] = $this->db->count_all_results('erp_orders');
		
		// Payment failed
		$this->db->where('vendor_id', $vendor_id);
		$this->db->where('payment_status', 'failed');
		$stats['payment_failed'] = $this->db->count_all_results('erp_orders');
		
		// Payment success
		$this->db->where('vendor_id', $vendor_id);
		$this->db->where('payment_status', 'success');
		$stats['payment_success'] = $this->db->count_all_results('erp_orders');
		
		// Delivered
		$this->db->where('vendor_id', $vendor_id);
		$this->db->where('order_status', 'delivered');
		$stats['delivered'] = $this->db->count_all_results('erp_orders');
		
		// Cancelled
		$this->db->where('vendor_id', $vendor_id);
		$this->db->where('order_status', 'cancelled');
		$stats['cancelled'] = $this->db->count_all_results('erp_orders');
		
		return $stats;
	}
	
	/**
	 * Get total orders
	 *
	 * @param	array	$filters	Optional filters
	 * @return	int	Total number of orders
	 */
	public function getTotalOrders($filters = array())
	{
		$this->db->from('erp_orders');
		
		if (isset($filters['status']))
		{
			$this->db->where('order_status', $filters['status']);
		}
		
		return $this->db->count_all_results();
	}
	
	/**
	 * Get recent orders
	 *
	 * @param	int	$limit	Number of orders to return
	 * @return	array	Array of orders
	 */
	public function getRecentOrders($limit = 10)
	{
		$this->db->order_by('created_at', 'DESC');
		$this->db->limit($limit);
		$query = $this->db->get('erp_orders');
		
		return $query->result_array();
	}
	
	/**
	 * Get order count by type and status
	 *
	 * @param	int	$vendor_id	Vendor ID
	 * @param	string	$order_type	Order type ('individual' or 'uniform')
	 * @param	string	$order_status	Order status
	 * @return	int	Count of orders
	 */
	public function getOrderCountByTypeAndStatus($vendor_id, $order_type, $order_status)
	{
		$this->db->select('COUNT(DISTINCT erp_orders.id) as count');
		$this->db->from('erp_orders');
		$this->db->join('erp_order_items', 'erp_order_items.order_id = erp_orders.id', 'inner');
		$this->db->where('erp_orders.vendor_id', $vendor_id);
		$this->db->where('erp_orders.order_status', $order_status);
		
		if ($order_type == 'individual') {
			$this->db->where_in('erp_order_items.product_type', array('individual', 'textbook', 'notebook', 'stationery'));
		} elseif ($order_type == 'uniform') {
			$this->db->where('erp_order_items.product_type', 'uniform');
		}
		
		$query = $this->db->get();
		$result = $query->row_array();
		
		return isset($result['count']) ? (int)$result['count'] : 0;
	}
	
	/**
	 * Get paginated orders count for vendor (using tbl_order_details structure)
	 *
	 * @param	int	$vendor_id	Vendor ID
	 * @param	array	$filter_data	Filter data (order_status, keywords, date_range)
	 * @return	int	Total count
	 */
	public function get_paginated_orders_count($vendor_id, $filter_data)
	{
		$resultdata = array();

		$machine_filter = "";
		$keyword_filter = "";
		$order_date_filter = "";
		$order_status_filter = "";
		$vendor_filter = "";
		$pincode_filter = "";
		$school_filter = "";
		$grade_filter = "";
		$payment_method_filter = "";
		$order_status = isset($filter_data['order_status']) ? $filter_data['order_status'] : 'pending';
		$raw_delivery_type = isset($filter_data['delivery_type']) ? strtolower(trim((string)$filter_data['delivery_type'])) : '';
		$is_pickup_flow = in_array($raw_delivery_type, array('store', 'stall', 'school'), true);
		$is_deliver_later_list = ($raw_delivery_type === 'deliver_later');
		$has_is_refund = $this->db->field_exists('is_refund', 'tbl_order_details');
		$is_paid_sql = "LOWER(TRIM(COALESCE(d.payment_status, ''))) IN ('success', 'paid', 'captured')";
		$is_unpaid_sql = "LOWER(TRIM(COALESCE(d.payment_status, ''))) NOT IN ('success', 'paid', 'captured')";
		$is_cancelled_refunded_sql = $has_is_refund ? "(d.order_status='5' OR d.is_refund=1)" : "d.order_status='5'";
		$use_pickup_where = $is_pickup_flow || $is_deliver_later_list || in_array($order_status, array('payment_pending', 'paid_pending_delivery', 'cancelled_refunded'), true);

		if ($use_pickup_where) {
			if ($order_status == 'all' || $order_status == '') {
				$order_status_filter = "";
			} elseif ($order_status == 'payment_pending') {
				$order_status_filter = " AND d.order_status<>'5' AND {$is_unpaid_sql}";
			} elseif ($order_status == 'paid_pending_delivery') {
				$order_status_filter = " AND d.order_status NOT IN ('4','5','7') AND {$is_paid_sql}";
			} elseif ($order_status == 'delivered') {
				$order_status_filter = " AND d.order_status='4'";
			} elseif ($order_status == 'cancelled_refunded') {
				$order_status_filter = " AND {$is_cancelled_refunded_sql}";
			} else {
				$order_status_filter = "";
			}
		} elseif ($order_status == 'all') {
				$order_status_filter = ""; // No status filter for "all"
		} elseif ($order_status == 'pending') {
				$order_status_filter = " AND d.order_status='1'";
		} elseif ($order_status == 'processing') {
				$order_status_filter = " AND d.order_status='2'";
		} elseif ($order_status == 'ready_for_shipment') {
				$order_status_filter = " AND d.order_status='6'";
		} elseif ($order_status == 'out_for_delivery') {
				$order_status_filter = " AND d.order_status='3'";
		} elseif ($order_status == 'delivered') {
				$order_status_filter = " AND d.order_status='4'";
		} elseif ($order_status == 'return') {
				$order_status_filter = " AND d.order_status='7'";
		} elseif ($order_status == 'undelivered') {
				$order_status_filter = " AND d.order_status IN ('1','2','3','6')";
		} else {
				$order_status_filter = " AND d.order_status='0'";
		}

		// Vendor filter (if you later enable it through order items, use oi.)
		if (!empty($vendor_id)) {
				// Example:
				// $vendor_filter = " AND oi.vendor_id = '" . (int)$vendor_id . "'";
				// OR (safer for duplicates):
				// $vendor_filter = " AND EXISTS (SELECT 1 FROM tbl_order_items oi2 WHERE oi2.order_id = d.id AND oi2.vendor_id = '" . (int)$vendor_id . "')";
		}

		if (isset($filter_data['keywords']) && $filter_data['keywords'] != "") :
				$keyword = trim($filter_data['keywords']);
				$keyword_esc = $this->db->escape_like_str($keyword);

				$keyword_filter = " AND (
						d.order_type LIKE '%{$keyword_esc}%'
						OR d.order_unique_id LIKE '%{$keyword_esc}%'
						OR d.user_name LIKE '%{$keyword_esc}%'
						OR d.invoice_no LIKE '%{$keyword_esc}%'
						OR d.coupon_code LIKE '%{$keyword_esc}%'
						OR d.user_phone LIKE '%{$keyword_esc}%'";

				// Also allow searching by shipping order ID and AWB number if columns exist
				if ($this->db->field_exists('ship_order_id', 'tbl_order_details')) {
					$keyword_filter .= " OR d.ship_order_id LIKE '%{$keyword_esc}%'";
				}
				if ($this->db->field_exists('awb_no', 'tbl_order_details')) {
					$keyword_filter .= " OR d.awb_no LIKE '%{$keyword_esc}%'";
				}

				$keyword_filter .= ")";
		endif;

		if (isset($filter_data['school_user_id']) && $filter_data['school_user_id'] != "") :
			$keyword_filter .= " AND (
						oi.school_id = '" . (int)$filter_data['school_user_id'] . "' AND oi.order_type = 'bookset'
				)";
		endif;

		// Pincode filter
		if (isset($filter_data['pincode']) && $filter_data['pincode'] != "") :
			$pincode = trim($filter_data['pincode']);
			$pincode_esc = $this->db->escape_str($pincode);
			$pincode_filter = " AND EXISTS (SELECT 1 FROM tbl_order_address oa WHERE oa.order_id = d.id AND oa.pincode = '{$pincode_esc}')";
		endif;

		// School filter
		if (isset($filter_data['school']) && $filter_data['school'] != "") :
			$school_id = (int)$filter_data['school'];
			$school_filter = " AND EXISTS (SELECT 1 FROM tbl_order_items oi2 WHERE oi2.order_id = d.id AND oi2.school_id = '{$school_id}')";
		endif;

		// Grade filter
		if (isset($filter_data['grade']) && $filter_data['grade'] != "") :
			$grade_id = (int)$filter_data['grade'];
			$grade_filter = " AND EXISTS (
				SELECT 1 FROM tbl_order_items oi3
				LEFT JOIN erp_booksets bs ON (bs.id = oi3.product_id AND oi3.order_type = 'bookset')
				LEFT JOIN erp_bookset_packages bp ON (bp.id = oi3.product_id AND oi3.order_type = 'package')
				WHERE oi3.order_id = d.id
				AND (bs.grade_id = '{$grade_id}' OR bp.grade_id = '{$grade_id}')
			)";
		endif;

		// Payment method filter
		if (isset($filter_data['payment_method']) && $filter_data['payment_method'] != "") :
			if ($filter_data['payment_method'] === 'non_cod') {
				// All orders where payment is NOT Cash On Delivery
				$payment_method_filter = " AND (
					(d.payment_method IS NOT NULL AND d.payment_method <> 'cod')
					OR (d.payment_method IS NULL AND d.payment_status <> 'cod')
				)";
			} else {
				$payment_method = $this->db->escape_str($filter_data['payment_method']);
				$payment_method_filter = " AND (d.payment_method = '{$payment_method}' OR d.payment_status = '{$payment_method}')";
			}
		endif;

		// Delivery type filter: home/address | school | store (website + POS)
		$delivery_type_filter = "";
		if (isset($filter_data['delivery_type']) && $filter_data['delivery_type'] != "") {
			$delivery_type_filter = $this->build_delivery_type_sql($filter_data['delivery_type'], 'd');
		}

		$type_scope_filter = $this->build_order_type_scope_sql(isset($filter_data['order_type_scope']) ? $filter_data['order_type_scope'] : '', 'd');
		$staff_stall_filter = $this->build_staff_stall_filter_sql(isset($filter_data['staff_warehouse_ids']) ? $filter_data['staff_warehouse_ids'] : array(), 'd');

		if (isset($filter_data['date_range']) && $filter_data['date_range'] != "") :
				$order_date = explode(' - ', $filter_data['date_range']);
				$from = date('Y-m-d', strtotime($order_date[0]));
				$to   = date('Y-m-d', strtotime($order_date[1]));

				$from = $this->db->escape_str($from);
				$to   = $this->db->escape_str($to);

				$order_date_filter = " AND (d.order_date >= '{$from} 00:00:00' AND d.order_date <= '{$to} 23:59:59')";
		endif;

		$base_count_where = $use_pickup_where
			? "(d.id <> '')"
			: "(d.id <> '') AND (d.payment_status='success' OR d.payment_status='cod' OR d.payment_status='payment_at_school' OR d.payment_status='payment_at_scho' OR d.payment_method='cod' OR d.payment_method='payment_at_school' OR d.payment_method='payment_at_scho' OR (d.source='pos' AND (d.payment_status='pending' OR d.payment_method='pending')))";

		$query = $this->db->query("
				SELECT d.id
				FROM tbl_order_details d
				INNER JOIN tbl_order_items oi ON oi.order_id = d.id
				WHERE {$base_count_where}
					$keyword_filter
					$order_status_filter
					$order_date_filter
					$vendor_filter
					$pincode_filter
					$school_filter
					$grade_filter
					$payment_method_filter
					$delivery_type_filter
					$type_scope_filter
					$staff_stall_filter
				GROUP BY d.id
				ORDER BY d.id ASC
		");
		return $query->num_rows();
	}

	/**
	 * Get paginated orders for vendor (using tbl_order_details structure)
	 *
	 * @param	int	$vendor_id	Vendor ID
	 * @param	array	$filter_data	Filter data (order_status, keywords, date_range)
	 * @param	int	$per_page	Items per page
	 * @param	int	$offset		Offset
	 * @return	array	Array of orders
	 */
	public function get_paginated_orders($vendor_id, $filter_data, $per_page, $offset)
	{
		$resultdata = array();

		$machine_filter = "";
		$keyword_filter = "";
		$order_date_filter = "";
		$order_status_filter = "";
		$vendor_filter = "";
		$pincode_filter = "";
		$school_filter = "";
		$grade_filter = "";
		$payment_method_filter = "";
		$order_status = isset($filter_data['order_status']) ? $filter_data['order_status'] : 'pending';
		$raw_delivery_type = isset($filter_data['delivery_type']) ? strtolower(trim((string)$filter_data['delivery_type'])) : '';
		$is_pickup_flow = in_array($raw_delivery_type, array('store', 'stall', 'school'), true);
		$is_deliver_later_list = ($raw_delivery_type === 'deliver_later');
		$has_is_refund = $this->db->field_exists('is_refund', 'tbl_order_details');
		$is_paid_sql = "LOWER(TRIM(COALESCE(d.payment_status, ''))) IN ('success', 'paid', 'captured')";
		$is_unpaid_sql = "LOWER(TRIM(COALESCE(d.payment_status, ''))) NOT IN ('success', 'paid', 'captured')";
		$is_cancelled_refunded_sql = $has_is_refund ? "(d.order_status='5' OR d.is_refund=1)" : "d.order_status='5'";
		$use_pickup_where = $is_pickup_flow || $is_deliver_later_list || in_array($order_status, array('payment_pending', 'paid_pending_delivery', 'cancelled_refunded'), true);

		if ($use_pickup_where) {
			if ($order_status == 'all' || $order_status == '') {
				$order_status_filter = "";
			} elseif ($order_status == 'payment_pending') {
				$order_status_filter = " AND d.order_status<>'5' AND {$is_unpaid_sql}";
			} elseif ($order_status == 'paid_pending_delivery') {
				$order_status_filter = " AND d.order_status NOT IN ('4','5','7') AND {$is_paid_sql}";
			} elseif ($order_status == 'delivered') {
				$order_status_filter = " AND d.order_status='4'";
			} elseif ($order_status == 'cancelled_refunded') {
				$order_status_filter = " AND {$is_cancelled_refunded_sql}";
			} else {
				$order_status_filter = "";
			}
		} elseif ($order_status == 'all') {
				$order_status_filter = ""; // No status filter for "all"
		} elseif ($order_status == 'pending') {
				$order_status_filter = " AND d.order_status='1'";
		} elseif ($order_status == 'processing') {
				$order_status_filter = " AND d.order_status='2'";
		} elseif ($order_status == 'ready_for_shipment') {
				$order_status_filter = " AND d.order_status='6'";
		} elseif ($order_status == 'out_for_delivery') {
				$order_status_filter = " AND d.order_status='3'";
		} elseif ($order_status == 'delivered') {
				$order_status_filter = " AND d.order_status='4'";
		} elseif ($order_status == 'return') {
				$order_status_filter = " AND d.order_status='7'";
		} elseif ($order_status == 'undelivered') {
				$order_status_filter = " AND d.order_status IN ('1','2','3','6')";
		} else {
				$order_status_filter = " AND d.order_status='0'";
		}

		// Vendor filter (if you later enable it through order items, use oi.)
		if (!empty($vendor_id)) {
				// Example:
				// $vendor_filter = " AND oi.vendor_id = '" . (int)$vendor_id . "'";
				// OR (safer for duplicates):
				// $vendor_filter = " AND EXISTS (SELECT 1 FROM tbl_order_items oi2 WHERE oi2.order_id = d.id AND oi2.vendor_id = '" . (int)$vendor_id . "')";
		}

		if (isset($filter_data['keywords']) && $filter_data['keywords'] != "") :
				$keyword = trim($filter_data['keywords']);
				$keyword_esc = $this->db->escape_like_str($keyword);

				$keyword_filter = " AND (
						d.order_type LIKE '%{$keyword_esc}%'
						OR d.order_unique_id LIKE '%{$keyword_esc}%'
						OR d.user_name LIKE '%{$keyword_esc}%'
						OR d.invoice_no LIKE '%{$keyword_esc}%'
						OR d.coupon_code LIKE '%{$keyword_esc}%'
						OR d.user_phone LIKE '%{$keyword_esc}%'
				)";
		endif;

		if (isset($filter_data['school_user_id']) && $filter_data['school_user_id'] != "") :
			$keyword_filter .= " AND (
						oi.school_id = '" . (int)$filter_data['school_user_id'] . "' AND oi.order_type = 'bookset'
				)";
		endif;

		// Pincode filter
		if (isset($filter_data['pincode']) && $filter_data['pincode'] != "") :
			$pincode = trim($filter_data['pincode']);
			$pincode_esc = $this->db->escape_str($pincode);
			$pincode_filter = " AND EXISTS (SELECT 1 FROM tbl_order_address oa WHERE oa.order_id = d.id AND oa.pincode = '{$pincode_esc}')";
		endif;

		// School filter
		if (isset($filter_data['school']) && $filter_data['school'] != "") :
			$school_id = (int)$filter_data['school'];
			$school_filter = " AND EXISTS (SELECT 1 FROM tbl_order_items oi2 WHERE oi2.order_id = d.id AND oi2.school_id = '{$school_id}')";
		endif;

		// Grade filter
		if (isset($filter_data['grade']) && $filter_data['grade'] != "") :
			$grade_id = (int)$filter_data['grade'];
			$grade_filter = " AND EXISTS (
				SELECT 1 FROM tbl_order_items oi3
				LEFT JOIN erp_booksets bs ON (bs.id = oi3.product_id AND oi3.order_type = 'bookset')
				LEFT JOIN erp_bookset_packages bp ON (bp.id = oi3.product_id AND oi3.order_type = 'package')
				WHERE oi3.order_id = d.id
				AND (bs.grade_id = '{$grade_id}' OR bp.grade_id = '{$grade_id}')
			)";
		endif;

		// Payment method filter
		if (isset($filter_data['payment_method']) && $filter_data['payment_method'] != "") :
			if ($filter_data['payment_method'] === 'non_cod') {
				// All orders where payment is NOT Cash On Delivery
				$payment_method_filter = " AND (
					(d.payment_method IS NOT NULL AND d.payment_method <> 'cod')
					OR (d.payment_method IS NULL AND d.payment_status <> 'cod')
				)";
			} else {
				$payment_method = $this->db->escape_str($filter_data['payment_method']);
				$payment_method_filter = " AND (d.payment_method = '{$payment_method}' OR d.payment_status = '{$payment_method}')";
			}
		endif;

		// Delivery type filter: home/address | school | store (website + POS)
		$delivery_type_filter = "";
		if (isset($filter_data['delivery_type']) && $filter_data['delivery_type'] != "") {
			$delivery_type_filter = $this->build_delivery_type_sql($filter_data['delivery_type'], 'd');
		}

		$type_scope_filter = $this->build_order_type_scope_sql(isset($filter_data['order_type_scope']) ? $filter_data['order_type_scope'] : '', 'd');
		$staff_stall_filter = $this->build_staff_stall_filter_sql(isset($filter_data['staff_warehouse_ids']) ? $filter_data['staff_warehouse_ids'] : array(), 'd');

		if (isset($filter_data['date_range']) && $filter_data['date_range'] != "") :
				$order_date = explode(' - ', $filter_data['date_range']);
				$from = date('Y-m-d', strtotime($order_date[0]));
				$to   = date('Y-m-d', strtotime($order_date[1]));

				$from = $this->db->escape_str($from);
				$to   = $this->db->escape_str($to);

				$order_date_filter = " AND (d.order_date >= '{$from} 00:00:00' AND d.order_date <= '{$to} 23:59:59')";
		endif;


		$resultdata = array();

		// Build column list dynamically so we can safely include optional shipping fields
		$cols = 'd.id, d.checkout_type, d.payment_method, d.razorpay_order_id, d.payment_id, d.processing_date, d.shipment_date, d.delivery_date, d.return_date, d.tracking_id, d.shipping_label, d.track_url, d.courier, d.order_type, d.order_token, d.order_unique_id, d.user_name, d.user_phone, d.order_status, d.payment_status, d.order_date, d.invoice_no, d.invoice_url, d.coupon_code, d.source, d.is_deliver_at_school, d.ready_to_ship, d.ready_to_ship_time';
		if ($this->db->field_exists('type_order', 'tbl_order_details')) {
			$cols .= ', d.type_order';
		}
		if ($this->db->field_exists('remark', 'tbl_order_details')) {
			$cols .= ', d.remark';
		}
		if ($this->db->field_exists('delivery_type', 'tbl_order_details')) {
			$cols .= ', d.delivery_type';
		}
		if ($this->db->field_exists('delivery_mode', 'tbl_order_details')) {
			$cols .= ', d.delivery_mode';
		}
		if ($this->db->field_exists('pos_location_id', 'tbl_order_details')) {
			$cols .= ', d.pos_location_id';
		}
		if ($this->db->field_exists('stall_name', 'tbl_order_details')) {
			$cols .= ', d.stall_name';
		}
		if ($this->db->field_exists('payment_response', 'tbl_order_details')) {
			$cols .= ', d.payment_response';
		}
		if ($this->db->field_exists('cancelled_at', 'tbl_order_details')) {
			$cols .= ', d.cancelled_at';
		}
		if ($this->db->field_exists('cancel_date', 'tbl_order_details')) {
			$cols .= ', d.cancel_date';
		}
		if ($this->db->field_exists('store_address', 'tbl_order_details')) {
			$cols .= ', d.store_address, d.store_pincode';
		}
		if ($this->db->field_exists('ship_order_id', 'tbl_order_details')) {
			$cols .= ', d.ship_order_id';
		}
		if ($this->db->field_exists('awb_no', 'tbl_order_details')) {
			$cols .= ', d.awb_no';
		}
		if ($this->db->field_exists('erp_courier_id', 'tbl_order_details')) {
			$cols .= ', d.erp_courier_id';
		}
		if ($this->db->field_exists('third_party_provider', 'tbl_order_details')) {
			$cols .= ', d.third_party_provider';
		}
		if ($has_is_refund) {
			$cols .= ', d.is_refund';
		}

		$base_list_where = $use_pickup_where
			? "(d.id <> '')"
			: "(d.payment_status='success' OR d.payment_status='cod' OR d.payment_status='payment_at_school' OR d.payment_status='payment_at_scho' OR d.payment_method='cod' OR d.payment_method='payment_at_school' OR d.payment_method='payment_at_scho' OR (d.source='pos' AND (d.payment_status='pending' OR d.payment_method='pending'))) AND d.order_status!='5'";

		$query = $this->db->query("
				SELECT {$cols}
				FROM tbl_order_details d
				INNER JOIN tbl_order_items oi ON oi.order_id = d.id
				WHERE {$base_list_where} $keyword_filter $order_status_filter $order_date_filter $vendor_filter $pincode_filter $school_filter $grade_filter $payment_method_filter $delivery_type_filter $type_scope_filter $staff_stall_filter
				GROUP BY d.id
				" . (($order_status == 'processing' || $order_status == 'ready_for_shipment') ? "ORDER BY (CASE WHEN (d.shipping_label IS NOT NULL AND TRIM(d.shipping_label) != '') OR (d.awb_no IS NOT NULL AND TRIM(d.awb_no) != '') THEN 0 ELSE 1 END) ASC, d.id DESC" : "ORDER BY d.id DESC") . "
				LIMIT $offset, $per_page
		");

		if (!empty($query)) {
			$rows = $query->result_array();

			// Batch-fetch order items, grade/board, and courier names to avoid N+1 queries per row
			$order_ids = array();
			$courier_ids = array();
			foreach ($rows as $r) {
				$oid = (int)$r['id'];
				if ($oid > 0) {
					$order_ids[] = $oid;
				}
				if (!empty($r['erp_courier_id'])) {
					$courier_ids[(int)$r['erp_courier_id']] = (int)$r['erp_courier_id'];
				}
			}

			$items_by_order = array();
			$grade_by_order = array();
			$courier_names = array();

			if (!empty($order_ids)) {
				$oi_select = 'order_id, product_id, product_price, product_sku, hsn, product_title';
				if ($is_deliver_later_list && $this->db->field_exists('bookset_packages_json', 'tbl_order_items')) {
					$oi_select .= ', bookset_packages_json';
				}
				$oi_rows = $this->db->select($oi_select)
					->from('tbl_order_items')
					->where_in('order_id', $order_ids)
					->get()
					->result_array();
				foreach ($oi_rows as $oi) {
					$items_by_order[(int)$oi['order_id']][] = $oi;
				}

				$ids_csv = implode(',', $order_ids);
				$gb_q = $this->db->query("
					SELECT oi.order_id, tg.name as grade_name, sb.board_name as board_name
					FROM tbl_order_items oi
					LEFT JOIN erp_booksets bs ON (bs.id = oi.product_id AND oi.order_type = 'bookset')
					LEFT JOIN erp_bookset_packages bp ON (bp.id = oi.product_id AND oi.order_type = 'package')
					LEFT JOIN erp_textbook_grades tg ON (tg.id = bs.grade_id OR tg.id = bp.grade_id)
					LEFT JOIN erp_school_boards sb ON (sb.id = bs.board_id OR sb.id = bp.board_id)
					WHERE oi.order_id IN ({$ids_csv})
					AND (tg.id IS NOT NULL OR sb.id IS NOT NULL)
				");
				if ($gb_q && $gb_q->num_rows() > 0) {
					foreach ($gb_q->result_array() as $gr) {
						$oid = (int)$gr['order_id'];
						if (!isset($grade_by_order[$oid])) {
							$grade_by_order[$oid] = array(
								'grade_name' => !empty($gr['grade_name']) ? $gr['grade_name'] : '-',
								'board_name' => !empty($gr['board_name']) ? $gr['board_name'] : '-'
							);
						}
					}
				}
			}

			$has_courier_table = !empty($courier_ids) && $this->db->table_exists('erp_master_courier');
			if ($has_courier_table) {
				$c_rows = $this->db->select('id, courier_name')
					->from('erp_master_courier')
					->where_in('id', array_values($courier_ids))
					->get()
					->result_array();
				foreach ($c_rows as $cr) {
					if (!empty($cr['courier_name'])) {
						$courier_names[(int)$cr['id']] = $cr['courier_name'];
					}
				}
			}

			// Hoist schema checks out of the per-row loop
			$has_wh_table = $this->db->table_exists('erp_purchase_warehouses');
			$has_schools_default_stall = $has_wh_table && $this->db->table_exists('erp_schools') && $this->db->field_exists('default_stall_id', 'erp_schools');
			$has_wh_is_stall = $has_wh_table && $this->db->field_exists('is_stall', 'erp_purchase_warehouses');
			$has_wh_school_id = $has_wh_table && $this->db->field_exists('school_id', 'erp_purchase_warehouses');
			$has_stall_schools_table = $has_wh_is_stall && $this->db->table_exists('erp_stall_schools');
			$school_stall_cache = array();

			foreach ($rows as $item) {

				if ($order_status == 'pending') {
					$date = date("d M, Y H:i:s", strtotime($item['order_date']));
				} elseif ($order_status == 'processing') {
					$date = date("d M, Y H:i:s", strtotime($item['processing_date']));
				} elseif ($order_status == 'ready_for_shipment') {
					$date = date("d M, Y H:i:s", strtotime(isset($item['ready_to_ship_time']) ? $item['ready_to_ship_time'] : $item['processing_date']));
				} elseif ($order_status == 'out_for_delivery') {
					$date = date("d M, Y H:i:s", strtotime($item['shipment_date']));
				} elseif ($order_status == 'delivered') {
					$date = date("d M, Y H:i:s", strtotime($item['delivery_date']));
				} elseif ($order_status == 'return') {
					$date = date("d M, Y H:i:s", strtotime($item['return_date']));
				} else {
					$date = date("d M, Y H:i:s", strtotime($item['order_date']));
				}

				$price = [];
				$sku = [];
				$hsn = [];
				$product_names = [];

				$oid = (int)$item['id'];
				if (!empty($items_by_order[$oid])) {
					foreach ($items_by_order[$oid] as $t_item) {
						if ($t_item['product_price'] != '' && $t_item['product_price'] != NULL) {
							$price[] = $t_item['product_price'];
						}
						if ($t_item['product_sku'] != '' && $t_item['product_sku'] != NULL) {
							$sku[] = $t_item['product_sku'];
						}
						if ($t_item['hsn'] != '' && $t_item['hsn'] != NULL) {
							$hsn[] = $t_item['hsn'];
						}
						if (!empty($t_item['product_title'])) {
							$product_names[] = $t_item['product_title'];
						}
					}
				}

				$price = (count($price) > 0) ? implode(', ', $price) : '-';
				$sku = (count($sku) > 0) ? implode(', ', $sku) : '-';
				$hsn = (count($hsn) > 0) ? implode(', ', $hsn) : '-';
				$product_name = (count($product_names) > 0) ? implode(', ', $product_names) : '-';

				if ($is_deliver_later_list && !empty($items_by_order[$oid])) {
					$dl_names = array();
					foreach ($items_by_order[$oid] as $t_item) {
						if (empty($t_item['bookset_packages_json'])) {
							continue;
						}
						$decoded = json_decode((string) $t_item['bookset_packages_json'], true);
						if (!is_array($decoded) || empty($decoded['packages']) || !is_array($decoded['packages'])) {
							continue;
						}
						foreach ($decoded['packages'] as $pkg) {
							if (empty($pkg['deliver_later_products']) || !is_array($pkg['deliver_later_products'])) {
								continue;
							}
							foreach ($pkg['deliver_later_products'] as $dl) {
								$n = !empty($dl['display_name']) ? (string) $dl['display_name'] : (!empty($dl['product_name']) ? (string) $dl['product_name'] : '');
								$n = trim($n);
								if ($n === '') {
									continue;
								}
								$qty = isset($dl['quantity']) ? max(1, (int) $dl['quantity']) : 1;
								$label = $qty > 1 ? ($n . ' ×' . $qty) : $n;
								if (!in_array($label, $dl_names, true)) {
									$dl_names[] = $label;
								}
							}
						}
					}
					if (!empty($dl_names)) {
						$product_name = implode(', ', $dl_names);
					}
				}

				// Get address (Store Pickup / school placeholders → "-")
				$addr_fmt = $this->format_order_list_address($item['id']);
				$address = $addr_fmt['address'];
				$addr_hint = $addr_fmt['hint'];
				$pincode = isset($addr_fmt['pincode']) && $addr_fmt['pincode'] !== '' ? $addr_fmt['pincode'] : '-';
				$school_name = $this->get_order_list_school_name($item['id']);
				// Only fill Address from school name for actual school delivery
				if ($address === '-' && $school_name !== '-' && ($addr_hint === 'school' || (!empty($item['is_deliver_at_school']) && (int)$item['is_deliver_at_school'] === 1))) {
					$address = $school_name;
				}

				// Get grade name & board name (from batch lookup)
				$grade_name = isset($grade_by_order[$oid]['grade_name']) ? $grade_by_order[$oid]['grade_name'] : '-';
				$board_name = isset($grade_by_order[$oid]['board_name']) ? $grade_by_order[$oid]['board_name'] : '-';

				$checkout_type = '';
				if ($item['checkout_type'] == 'guest_checkout') {
					$checkout_type = 'Guest Checkout';
				} else {
					$checkout_type = 'User Checkout';
				}

				$invoice_no = !empty($item['invoice_no'])
					? '<a href="' . base_url('orders/download_invoice/' . $item['order_unique_id']) . '" target="_blank">' . $item['invoice_no'] . '</a>'
					: '-';
				$is_payment_at_school = ($item['payment_method'] == 'payment_at_school' || $item['payment_method'] == 'payment_at_scho');
				$is_deliver_at_school = (isset($item['is_deliver_at_school']) && (int)$item['is_deliver_at_school'] === 1);
				$delivery_mode = isset($item['delivery_mode']) ? strtolower(trim((string)$item['delivery_mode'])) : '';
				if ($delivery_mode === 'at_stall' || $delivery_mode === 'at-stall') {
					$delivery_mode = 'stall';
				}
				if ($delivery_mode === '' || !in_array($delivery_mode, array('home', 'school', 'store', 'stall'), true)) {
					$delivery_mode = '';
					if (!empty($item['delivery_type'])) {
						$dt = strtolower(trim((string)$item['delivery_type']));
						if ($dt === 'pickup' || $dt === 'store') $delivery_mode = 'store';
						elseif ($dt === 'stall') $delivery_mode = 'stall';
						elseif ($dt === 'school') $delivery_mode = 'school';
						elseif ($dt === 'stall' || $dt === 'at_stall' || $dt === 'at-stall') $delivery_mode = 'stall';
						elseif ($dt === 'delivery' || $dt === 'home') $delivery_mode = 'home';
					}
				}
				if ($delivery_mode === '' && $is_deliver_at_school) {
					$delivery_mode = 'school';
				}
				if ($delivery_mode === '' && !empty($item['remark']) && preg_match('/delivery=(school|store|home|stall)/i', (string)$item['remark'], $dm_m)) {
					$delivery_mode = strtolower($dm_m[1]);
				}
				// Correct mis-labeled home when address is store/school pickup placeholder
				if ((empty($delivery_mode) || $delivery_mode === 'home') && !empty($addr_hint)) {
					if ($addr_hint === 'pickup') {
						$delivery_mode = 'store';
					} elseif ($addr_hint === 'school') {
						$delivery_mode = 'school';
					}
				}
				if ($delivery_mode === '' || !in_array($delivery_mode, array('home', 'school', 'store', 'stall'), true)) {
					$delivery_mode = 'home';
				}
				if ($delivery_mode === 'school' || $delivery_mode === 'stall') {
					$is_deliver_at_school = true;
				}

				// Resolve courier name from batch-loaded map
				$courier_name = '-';
				if (!empty($item['erp_courier_id']) && isset($courier_names[(int)$item['erp_courier_id']])) {
					$courier_name = $courier_names[(int)$item['erp_courier_id']];
				}

				$ship_order_id = isset($item['ship_order_id']) ? $item['ship_order_id'] : '';
				$awb_no       = isset($item['awb_no']) ? $item['awb_no'] : '';
				$third_party_provider = isset($item['third_party_provider']) ? $item['third_party_provider'] : '';
				$resolved_stall_name = isset($item['stall_name']) ? trim((string)$item['stall_name']) : '';
				if ($resolved_stall_name === '' && $has_wh_table) {
					$ord_school_id = (int)(isset($item['school_id']) ? $item['school_id'] : 0);
					if ($ord_school_id <= 0) {
						$sc_q = $this->db->query("
							SELECT COALESCE(bs.school_id, bp.school_id, u_w.school_id) AS sid
							FROM tbl_order_items oi_w
							LEFT JOIN erp_booksets bs ON (bs.id = oi_w.product_id AND oi_w.order_type = 'bookset')
							LEFT JOIN erp_bookset_packages bp ON (bp.id = oi_w.product_id AND oi_w.order_type = 'package')
							LEFT JOIN erp_uniforms u_w ON (u_w.id = oi_w.product_id AND LOWER(TRIM(COALESCE(oi_w.order_type, ''))) IN ('uniform','uniforms','shoe'))
							WHERE oi_w.order_id = '" . $oid . "' AND COALESCE(bs.school_id, bp.school_id, u_w.school_id, 0) > 0
							LIMIT 1
						");
						if ($sc_q && $sc_q->num_rows() > 0 && !empty($sc_q->row()->sid)) {
							$ord_school_id = (int)$sc_q->row()->sid;
						}
					}
					if ($ord_school_id > 0) {
						if (!array_key_exists($ord_school_id, $school_stall_cache)) {
							$cached_stall = '';
							// 1. Prefer school's explicitly selected default_stall_id
							if ($has_schools_default_stall) {
								$def_q = $this->db->select('pw.warehouse_name')
									->from('erp_schools s')
									->join('erp_purchase_warehouses pw', 'pw.id = s.default_stall_id AND pw.status = 1', 'inner')
									->where('s.id', $ord_school_id)
									->limit(1)->get();
								if ($def_q && $def_q->num_rows() > 0 && !empty($def_q->row()->warehouse_name)) {
									$cached_stall = trim((string)$def_q->row()->warehouse_name);
								}
							}
							// 2. Fallback to erp_stall_schools mapping
							if ($cached_stall === '' && $has_stall_schools_table) {
								$map_q = $this->db->select('pw.warehouse_name')
									->from('erp_stall_schools ss')
									->join('erp_purchase_warehouses pw', 'pw.id = ss.stall_id AND pw.is_stall = 1 AND pw.status = 1', 'inner')
									->where('ss.school_id', $ord_school_id)
									->limit(1)->get();
								if ($map_q && $map_q->num_rows() > 0 && !empty($map_q->row()->warehouse_name)) {
									$cached_stall = trim((string)$map_q->row()->warehouse_name);
								}
							}
							// 3. Fallback to legacy erp_purchase_warehouses.school_id
							if ($cached_stall === '' && $has_wh_is_stall && $has_wh_school_id) {
								$stall_q = $this->db->select('warehouse_name')
									->from('erp_purchase_warehouses')
									->where('is_stall', 1)->where('status', 1)->where('school_id', $ord_school_id)
									->limit(1)->get();
								if ($stall_q && $stall_q->num_rows() > 0 && !empty($stall_q->row()->warehouse_name)) {
									$cached_stall = trim((string)$stall_q->row()->warehouse_name);
								}
							}
							$school_stall_cache[$ord_school_id] = $cached_stall;
						}
						$resolved_stall_name = $school_stall_cache[$ord_school_id];
					}
				}
				$payment_date_display = $date;
				if (!empty($item['payment_response'])) {
					$_pr_d = json_decode((string)$item['payment_response'], true);
					if (is_array($_pr_d) && !empty($_pr_d['recorded_at'])) {
						$payment_date_display = date("d M, Y H:i:s", strtotime($_pr_d['recorded_at']));
					}
				}
				$resultdata[] = array(
					"id"              => $item['id'],
					"order_type"      => $item['order_type'],
					"type_order"      => isset($item['type_order']) ? $item['type_order'] : '',
					"order_token"     => $item['order_token'],
					"order_unique_id" => $item['order_unique_id'],
					"user_name"       => $item['user_name'],
					"user_phone"      => $item['user_phone'],
					"status"          => $item['order_status'],
					"payment_status"  => $item['payment_status'],
					"is_refund"       => !empty($item['is_refund']) ? 1 : 0,
					"tracking_id"     => $item['tracking_id'],
					"shipping_label"  => $item['shipping_label'],
					"track_url"       => $item['track_url'],
					"courier"         => $item['courier'],
					"source"         => $item['source'],
					"price"           => $price,
					"sku"             => $sku,
					"hsn"             => $hsn,
					"razorpay_order_id" => $item['razorpay_order_id'],
					"payment_id"      => $item['payment_id'],
					"invoice_no"      => $invoice_no,
					"payment_method"      => $item['payment_method'],
					"is_payment_at_school" => $is_payment_at_school,
					"is_deliver_at_school" => $is_deliver_at_school,
					"delivery_mode" => $delivery_mode,
					"pos_location_id" => isset($item['pos_location_id']) ? (int)$item['pos_location_id'] : 0,
					"stall_name" => $resolved_stall_name,
					"store_address" => isset($item['store_address']) ? $item['store_address'] : '',
					"store_pincode" => isset($item['store_pincode']) ? $item['store_pincode'] : '',
					"checkout_type"      => $checkout_type,
					"processing_date" => date("d M, Y H:i:s", strtotime($item['processing_date'])),
					"shipment_date"   => date("d M, Y H:i:s", strtotime($item['shipment_date'])),
					"delivery_date"   => date("d M, Y H:i:s", strtotime($item['delivery_date'])),
					"date"            => $date,
					"payment_date"    => $payment_date_display,
					"cancelled_date"  => !empty($item['cancelled_at']) ? date("d M, Y H:i:s", strtotime($item['cancelled_at'])) : (!empty($item['cancel_date']) ? date("d M, Y H:i:s", strtotime($item['cancel_date'])) : $date),
					"product_name"    => $product_name,
					"address"         => $address,
					"pincode"         => $pincode,
					"school_name"     => $school_name,
					"grade_name"      => $grade_name,
					"board_name"      => $board_name,
					// Shipping info for list views
					"ship_order_id"   => $ship_order_id,
					"awb_no"          => $awb_no,
					"courier_name"    => $courier_name,
					"third_party_provider" => $third_party_provider,
					"erp_courier_id"  => isset($item['erp_courier_id']) ? $item['erp_courier_id'] : null,
				);
			}
		}
		return $resultdata;
	}

	/**
	 * Flatten "Deliver Later" bookset components across orders (pending and/or handed over).
	 *
	 * @param	int	$vendor_id
	 * @param	array	$filter_data	Same filters as order list (type scope, keywords, school…)
	 * @param	int	$limit
	 * @param	bool	$include_delivered	Include already handed-over items
	 * @return	array
	 */
	public function get_deliver_later_pending_products($vendor_id, $filter_data = array(), $limit = 300, $include_delivered = true)
	{
		$limit = max(1, min(20000, (int) $limit));
		$type_scope_filter = $this->build_order_type_scope_sql(isset($filter_data['order_type_scope']) ? $filter_data['order_type_scope'] : 'bookset', 'd');

		$keyword_filter = '';
		if (!empty($filter_data['keywords'])) {
			$kw = $this->db->escape_like_str(trim((string) $filter_data['keywords']));
			$keyword_filter = " AND (d.order_unique_id LIKE '%{$kw}%' OR d.user_name LIKE '%{$kw}%' OR d.user_phone LIKE '%{$kw}%' OR d.invoice_no LIKE '%{$kw}%')";
		}
		$school_filter = '';
		if (!empty($filter_data['school'])) {
			$sid = (int) $filter_data['school'];
			if ($this->db->field_exists('school_id', 'tbl_order_items')) {
				$school_filter = ' AND oi.school_id = ' . $sid;
			} elseif ($this->db->field_exists('school_id', 'tbl_order_details')) {
				$school_filter = ' AND d.school_id = ' . $sid;
			}
		}
		$order_id_filter = '';
		if (!empty($filter_data['order_id'])) {
			$order_id_filter = ' AND d.id = ' . (int) $filter_data['order_id'];
		}
		$grade_filter = '';
		if (!empty($filter_data['grade'])) {
			$grade_id = (int) $filter_data['grade'];
			$oi_grade_match = $this->db->field_exists('grade_id', 'tbl_order_items') ? "oi.grade_id = {$grade_id} OR " : '';
			$grade_filter = " AND ({$oi_grade_match}EXISTS (
				SELECT 1 FROM erp_booksets bs WHERE bs.id = oi.product_id AND oi.order_type = 'bookset' AND bs.grade_id = {$grade_id}
			) OR EXISTS (
				SELECT 1 FROM erp_bookset_packages bp WHERE bp.id = oi.product_id AND oi.order_type = 'package' AND bp.grade_id = {$grade_id}
			))";
		}

		$remark_col = $this->db->field_exists('remark', 'tbl_order_details') ? ', d.remark' : '';
		$payment_resp_col = $this->db->field_exists('payment_response', 'tbl_order_details') ? ', d.payment_response' : '';
		$student_cols = '';
		foreach (array('f_name', 'm_name', 's_name', 'roll_number', 'grade', 'grade_id') as $scol) {
			if ($this->db->field_exists($scol, 'tbl_order_items')) {
				$student_cols .= ', oi.' . $scol;
			}
		}

		// Match pending OR already-handed-over deliver-later snapshots.
		$sql = "
			SELECT d.id AS order_id, d.order_unique_id, d.user_name, d.user_phone, d.order_date, d.order_status,
				d.payment_status, oi.id AS order_item_id, oi.bookset_packages_json, oi.school_id
				{$remark_col}{$payment_resp_col}{$student_cols}
			FROM tbl_order_details d
			INNER JOIN tbl_order_items oi ON oi.order_id = d.id
			WHERE d.order_status NOT IN ('5')
				AND oi.bookset_packages_json IS NOT NULL
				AND (
					oi.bookset_packages_json LIKE '%deliver_later_products%'
					OR oi.bookset_packages_json LIKE '%deliver_later_delivered%'
				)
				{$type_scope_filter}
				{$keyword_filter}
				{$school_filter}
				{$grade_filter}
				{$order_id_filter}
			ORDER BY d.id DESC
			LIMIT {$limit}
		";
		$query = $this->db->query($sql);
		$rows = $query ? $query->result_array() : array();

		$school_names = array();
		if (!empty($rows) && $this->db->table_exists('erp_schools')) {
			$sids = array();
			foreach ($rows as $r) {
				if (!empty($r['school_id'])) {
					$sids[(int) $r['school_id']] = (int) $r['school_id'];
				}
			}
			if (!empty($sids)) {
				$sq = $this->db->select('id, school_name')->from('erp_schools')->where_in('id', array_values($sids))->get();
				if ($sq) {
					foreach ($sq->result_array() as $s) {
						$school_names[(int) $s['id']] = (string) $s['school_name'];
					}
				}
			}
		}

		$grade_by_item = array();
		if (!empty($rows) && $this->db->table_exists('erp_textbook_grades')) {
			$oi_ids = array();
			foreach ($rows as $r) {
				$oi_ids[] = (int) $r['order_item_id'];
			}
			$gid_join = $this->db->field_exists('grade_id', 'tbl_order_items') ? 'tg.id = oi.grade_id OR ' : '';
			$gq = $this->db->query("
				SELECT oi.id AS order_item_id, MAX(tg.name) AS grade_name
				FROM tbl_order_items oi
				LEFT JOIN erp_booksets bs ON (bs.id = oi.product_id AND oi.order_type = 'bookset')
				LEFT JOIN erp_bookset_packages bp ON (bp.id = oi.product_id AND oi.order_type = 'package')
				INNER JOIN erp_textbook_grades tg ON ({$gid_join}tg.id = bs.grade_id OR tg.id = bp.grade_id)
				WHERE oi.id IN (" . implode(',', $oi_ids) . ")
				GROUP BY oi.id
			");
			if ($gq) {
				foreach ($gq->result_array() as $g) {
					$grade_by_item[(int) $g['order_item_id']] = (string) $g['grade_name'];
				}
			}
		}

		$out = array();
		$seen = array();
		foreach ($rows as $row) {
			$decoded = json_decode((string) $row['bookset_packages_json'], true);
			if (!is_array($decoded) || empty($decoded['packages']) || !is_array($decoded['packages'])) {
				continue;
			}
			$note = $this->_extract_deliver_later_note($row);
			$bookset_name = !empty($decoded['bookset_name']) ? (string) $decoded['bookset_name'] : '';
			$school_name = '';
			if (!empty($row['school_id']) && isset($school_names[(int) $row['school_id']])) {
				$school_name = $school_names[(int) $row['school_id']];
			}
			$student_name = trim(preg_replace('/\s+/', ' ', implode(' ', array(
				isset($row['f_name']) ? (string) $row['f_name'] : '',
				isset($row['m_name']) ? (string) $row['m_name'] : '',
				isset($row['s_name']) ? (string) $row['s_name'] : '',
			))));
			$student_grade = !empty($row['grade']) ? (string) $row['grade'] : '';
			if ($student_grade === '' && !empty($grade_by_item[(int) $row['order_item_id']])) {
				$student_grade = $grade_by_item[(int) $row['order_item_id']];
			}
			foreach ($decoded['packages'] as $pkg_idx => $pkg) {
				$pkg_name = !empty($pkg['package_name']) ? (string) $pkg['package_name'] : '';
				$pkg_id = isset($pkg['package_id']) ? (int) $pkg['package_id'] : 0;
				$buckets = array(
					'pending' => (!empty($pkg['deliver_later_products']) && is_array($pkg['deliver_later_products'])) ? $pkg['deliver_later_products'] : array(),
					'delivered' => (!empty($pkg['deliver_later_delivered']) && is_array($pkg['deliver_later_delivered'])) ? $pkg['deliver_later_delivered'] : array(),
				);
				foreach ($buckets as $bucket => $list) {
					if ($bucket === 'delivered' && !$include_delivered) {
						continue;
					}
					foreach ($list as $dl_idx => $dl) {
						$name = !empty($dl['display_name']) ? (string) $dl['display_name'] : (!empty($dl['product_name']) ? (string) $dl['product_name'] : '');
						if ($name === '') {
							continue;
						}
						$qty = isset($dl['quantity']) ? max(1, (int) $dl['quantity']) : 1;
						$unit = isset($dl['unit_price']) ? (float) $dl['unit_price'] : 0.0;
						$erp_id = isset($dl['erp_product_id']) ? (int) $dl['erp_product_id'] : 0;
						$pid = isset($dl['product_id']) ? (int) $dl['product_id'] : 0;
						$item_key = $this->build_deliver_later_item_key((int) $row['order_item_id'], $pkg_id, $pkg_idx, $dl_idx, $erp_id, $pid, $name, $bucket);
						$key = $item_key;
						if (isset($seen[$key])) {
							continue;
						}
						$seen[$key] = true;
						$is_delivered = ($bucket === 'delivered') || !empty($dl['delivered_at']) || !empty($dl['delivered']);
						$ptype = isset($dl['product_type']) ? strtolower(trim((string) $dl['product_type'])) : '';
						if ($ptype === '' && !empty($dl['type'])) {
							$ptype = strtolower(trim((string) $dl['type']));
						}
						if ($ptype !== 'notebook' && $ptype !== 'textbook') {
							$ptype = ($ptype === '') ? 'stationery' : $ptype;
						}
						$stock_key = ($pid > 0) ? ($ptype . ':' . $pid) : '';
						$item_note = isset($dl['note']) ? trim((string) $dl['note']) : '';
						if ($item_note === '') {
							$item_note = $note;
						}
						$out[] = array(
							'item_key' => $item_key,
							'order_id' => (int) $row['order_id'],
							'order_item_id' => (int) $row['order_item_id'],
							'order_unique_id' => (string) $row['order_unique_id'],
							'user_name' => (string) $row['user_name'],
							'user_phone' => (string) $row['user_phone'],
							'order_date' => (string) $row['order_date'],
							'order_status' => isset($row['order_status']) ? (string) $row['order_status'] : '',
							'payment_status' => isset($row['payment_status']) ? (string) $row['payment_status'] : '',
							'bookset_name' => $bookset_name,
							'package_name' => $pkg_name,
							'product_name' => $name,
							'note' => $item_note,
							'quantity' => $qty,
							'unit_price' => $unit,
							'line_total' => $unit * $qty,
							'erp_product_id' => $erp_id,
							'product_id' => $pid,
							'product_type' => $ptype,
							'stock_key' => $stock_key,
							'school_name' => $school_name,
							'school_id' => !empty($row['school_id']) ? (int) $row['school_id'] : 0,
							'student_name' => $student_name,
							'roll_number' => !empty($row['roll_number']) ? (string) $row['roll_number'] : '',
							'grade' => $student_grade,
							'is_delivered' => $is_delivered ? 1 : 0,
							'delivered_at' => !empty($dl['delivered_at']) ? (string) $dl['delivered_at'] : '',
							'delivered_by' => !empty($dl['delivered_by']) ? (string) $dl['delivered_by'] : '',
							'delivered_by_id' => isset($dl['delivered_by_id']) ? (int) $dl['delivered_by_id'] : 0,
						);
					}
				}
			}
		}

		usort($out, function ($a, $b) {
			if ((int) $a['is_delivered'] !== (int) $b['is_delivered']) {
				return (int) $a['is_delivered'] - (int) $b['is_delivered'];
			}
			return (int) $b['order_id'] - (int) $a['order_id'];
		});

		return $out;
	}

	/**
	 * Pending-book reports built from get_deliver_later_pending_products() lines.
	 * One bookset order line = one student. A student is "cleared" once every
	 * deliver-later book on that line has been handed over.
	 *
	 * @param	array	$lines
	 * @return	array	summary, schools, students, books
	 */
	public function build_pending_books_report(array $lines)
	{
		$students = array();
		$schools = array();
		$books = array();

		foreach ($lines as $ln) {
			$qty = isset($ln['quantity']) ? max(1, (int) $ln['quantity']) : 1;
			$done = !empty($ln['is_delivered']);
			$school_name = !empty($ln['school_name']) ? (string) $ln['school_name'] : 'No school';
			$school_key = !empty($ln['school_id']) ? 's' . (int) $ln['school_id'] : 'n:' . $school_name;

			$skey = (int) $ln['order_item_id'];
			if (!isset($students[$skey])) {
				$students[$skey] = array(
					'student_name' => !empty($ln['student_name']) ? (string) $ln['student_name'] : '',
					'parent_name' => isset($ln['user_name']) ? (string) $ln['user_name'] : '',
					'phone' => isset($ln['user_phone']) ? (string) $ln['user_phone'] : '',
					'roll_number' => isset($ln['roll_number']) ? (string) $ln['roll_number'] : '',
					'grade' => isset($ln['grade']) ? (string) $ln['grade'] : '',
					'school_name' => $school_name,
					'school_key' => $school_key,
					'order_id' => (int) $ln['order_id'],
					'order_unique_id' => (string) $ln['order_unique_id'],
					'order_date' => isset($ln['order_date']) ? (string) $ln['order_date'] : '',
					'pending_books' => array(),
					'collected_books' => array(),
					'pending_qty' => 0,
					'collected_qty' => 0,
					'last_collected_at' => '',
				);
			}
			$label = (string) $ln['product_name'] . ($qty > 1 ? ' × ' . $qty : '');
			if ($done) {
				$students[$skey]['collected_books'][] = $label;
				$students[$skey]['collected_qty'] += $qty;
				if (!empty($ln['delivered_at']) && $ln['delivered_at'] > $students[$skey]['last_collected_at']) {
					$students[$skey]['last_collected_at'] = (string) $ln['delivered_at'];
				}
			} else {
				$students[$skey]['pending_books'][] = $label;
				$students[$skey]['pending_qty'] += $qty;
			}

			if (!isset($schools[$school_key])) {
				$schools[$school_key] = array(
					'school_name' => $school_name,
					'school_id' => !empty($ln['school_id']) ? (int) $ln['school_id'] : 0,
					'students_total' => 0,
					'students_pending' => 0,
					'students_cleared' => 0,
					'pending_qty' => 0,
					'collected_qty' => 0,
				);
			}
			$schools[$school_key][$done ? 'collected_qty' : 'pending_qty'] += $qty;

			$bkey = !empty($ln['stock_key']) ? (string) $ln['stock_key'] : ('n:' . strtolower(trim((string) $ln['product_name'])));
			if (!isset($books[$bkey])) {
				$books[$bkey] = array(
					'product_name' => (string) $ln['product_name'],
					'product_type' => isset($ln['product_type']) ? (string) $ln['product_type'] : '',
					'pending_qty' => 0,
					'collected_qty' => 0,
					'students_waiting' => array(),
					'schools' => array(),
				);
			}
			if ($done) {
				$books[$bkey]['collected_qty'] += $qty;
			} else {
				$books[$bkey]['pending_qty'] += $qty;
				$books[$bkey]['students_waiting'][$skey] = true;
				$books[$bkey]['schools'][$school_name] = true;
			}
		}

		$summary = array(
			'students_total' => count($students),
			'students_pending' => 0,
			'students_cleared' => 0,
			'pending_qty' => 0,
			'collected_qty' => 0,
			'schools' => 0,
		);
		foreach ($students as &$st) {
			$st['status'] = $st['pending_qty'] > 0 ? 'pending' : 'cleared';
			$sc = &$schools[$st['school_key']];
			$sc['students_total']++;
			if ($st['status'] === 'pending') {
				$sc['students_pending']++;
				$summary['students_pending']++;
			} else {
				$sc['students_cleared']++;
				$summary['students_cleared']++;
			}
			unset($sc);
			$summary['pending_qty'] += $st['pending_qty'];
			$summary['collected_qty'] += $st['collected_qty'];
		}
		unset($st);
		$summary['schools'] = count($schools);

		foreach ($books as &$bk) {
			$bk['students_waiting'] = count($bk['students_waiting']);
			$bk['schools'] = array_keys($bk['schools']);
		}
		unset($bk);

		$students = array_values($students);
		usort($students, function ($a, $b) {
			if ($a['status'] !== $b['status']) {
				return $a['status'] === 'pending' ? -1 : 1;
			}
			$c = strcasecmp($a['school_name'], $b['school_name']);
			if ($c !== 0) return $c;
			$c = strnatcasecmp($a['grade'], $b['grade']);
			if ($c !== 0) return $c;
			return strcasecmp($a['student_name'] !== '' ? $a['student_name'] : $a['parent_name'], $b['student_name'] !== '' ? $b['student_name'] : $b['parent_name']);
		});
		$schools = array_values($schools);
		usort($schools, function ($a, $b) {
			if ($a['students_pending'] !== $b['students_pending']) {
				return $b['students_pending'] - $a['students_pending'];
			}
			return strcasecmp($a['school_name'], $b['school_name']);
		});
		$books = array_values($books);
		usort($books, function ($a, $b) {
			if ($a['pending_qty'] !== $b['pending_qty']) {
				return $b['pending_qty'] - $a['pending_qty'];
			}
			return strcasecmp($a['product_name'], $b['product_name']);
		});

		return array(
			'summary' => $summary,
			'schools' => $schools,
			'students' => $students,
			'books' => $books,
		);
	}

	/**
	 * Stable key for a deliver-later line (used by mark-delivered).
	 */
	public function build_deliver_later_item_key($order_item_id, $package_id, $pkg_idx, $dl_idx, $erp_id, $product_id, $name, $bucket = 'pending')
	{
		return implode(':', array(
			(int) $order_item_id,
			(int) $package_id,
			(int) $pkg_idx,
			(int) $dl_idx,
			(int) $erp_id,
			(int) $product_id,
			substr(md5(strtolower(trim((string) $name))), 0, 10),
			$bucket === 'delivered' ? 'd' : 'p',
		));
	}

	/**
	 * @param	array	$row
	 * @return	string
	 */
	protected function _extract_deliver_later_note($row)
	{
		$sources = array();
		if (!empty($row['remark'])) {
			$sources[] = (string) $row['remark'];
		}
		if (!empty($row['payment_response'])) {
			$pr = json_decode((string) $row['payment_response'], true);
			if (is_array($pr) && !empty($pr['notes'])) {
				$sources[] = (string) $pr['notes'];
			}
		}
		foreach ($sources as $nsrc) {
			if (preg_match('/Deliver later note:\s*([^|·\n]+)/i', $nsrc, $m)) {
				return trim($m[1]);
			}
		}
		return '';
	}

	/**
	 * Mark one deliver-later product as handed over; records who/when in JSON snapshot.
	 *
	 * @param	int	$order_id
	 * @param	string	$item_key
	 * @param	array	$actor	actor_id, actor_name
	 * @return	array{ok:bool,message:string,item?:array}
	 */
	public function mark_deliver_later_product($order_id, $item_key, $actor = array(), $warehouse_id = 0)
	{
		$order_id = (int) $order_id;
		$item_key = trim((string) $item_key);
		$warehouse_id = (int) $warehouse_id;
		if ($order_id <= 0 || $item_key === '') {
			return array('ok' => false, 'message' => 'Invalid request.');
		}
		$parts = explode(':', $item_key);
		if (count($parts) < 8) {
			return array('ok' => false, 'message' => 'Invalid item key.');
		}
		$order_item_id = (int) $parts[0];
		$package_id = (int) $parts[1];
		$pkg_idx = (int) $parts[2];
		$dl_idx = (int) $parts[3];
		$erp_id = (int) $parts[4];
		$product_id = (int) $parts[5];
		$name_hash = (string) $parts[6];
		$bucket = (isset($parts[7]) && $parts[7] === 'd') ? 'delivered' : 'pending';
		if ($bucket === 'delivered') {
			return array('ok' => false, 'message' => 'Item is already marked delivered.');
		}

		$oi = $this->db->select('id, order_id, bookset_packages_json')
			->from('tbl_order_items')
			->where('id', $order_item_id)
			->where('order_id', $order_id)
			->get()
			->row_array();
		if (empty($oi)) {
			return array('ok' => false, 'message' => 'Order item not found.');
		}
		$decoded = json_decode((string) $oi['bookset_packages_json'], true);
		if (!is_array($decoded) || empty($decoded['packages']) || !is_array($decoded['packages'])) {
			return array('ok' => false, 'message' => 'No package snapshot on this item.');
		}
		if (!isset($decoded['packages'][$pkg_idx]) || !is_array($decoded['packages'][$pkg_idx])) {
			return array('ok' => false, 'message' => 'Package not found.');
		}
		$pkg = &$decoded['packages'][$pkg_idx];
		if ($package_id > 0 && isset($pkg['package_id']) && (int) $pkg['package_id'] !== $package_id) {
			return array('ok' => false, 'message' => 'Package mismatch.');
		}
		if (empty($pkg['deliver_later_products']) || !is_array($pkg['deliver_later_products'])) {
			return array('ok' => false, 'message' => 'No pending deliver-later products.');
		}

		$found_idx = null;
		foreach ($pkg['deliver_later_products'] as $i => $dl) {
			$name = !empty($dl['display_name']) ? (string) $dl['display_name'] : (!empty($dl['product_name']) ? (string) $dl['product_name'] : '');
			$dl_erp = isset($dl['erp_product_id']) ? (int) $dl['erp_product_id'] : 0;
			$dl_pid = isset($dl['product_id']) ? (int) $dl['product_id'] : 0;
			$hash = substr(md5(strtolower(trim($name))), 0, 10);
			if ($i === $dl_idx && $hash === $name_hash && $dl_erp === $erp_id && $dl_pid === $product_id) {
				$found_idx = $i;
				break;
			}
			if ($hash === $name_hash && $dl_erp === $erp_id && $dl_pid === $product_id) {
				$found_idx = $i;
				break;
			}
		}
		if ($found_idx === null) {
			return array('ok' => false, 'message' => 'Product not found in pending list.');
		}

		$actor_name = !empty($actor['actor_name']) ? trim((string) $actor['actor_name']) : 'Staff';
		$actor_id = isset($actor['actor_id']) ? (int) $actor['actor_id'] : 0;
		$now = date('Y-m-d H:i:s');

		$moved = $pkg['deliver_later_products'][$found_idx];
		$moved['delivered'] = 1;
		$moved['delivered_at'] = $now;
		$moved['delivered_by'] = $actor_name;
		$moved['delivered_by_id'] = $actor_id;
		if ($warehouse_id > 0) {
			$moved['delivered_warehouse_id'] = $warehouse_id;
		}

		$qty = isset($moved['quantity']) ? max(1, (int) $moved['quantity']) : 1;
		$ptype = isset($moved['product_type']) ? strtolower(trim((string) $moved['product_type'])) : '';
		if ($ptype === '' && !empty($moved['type'])) {
			$ptype = strtolower(trim((string) $moved['type']));
		}
		$legacy_pid = isset($moved['product_id']) ? (int) $moved['product_id'] : $product_id;
		$erp_for_stock = $erp_id > 0 ? $erp_id : 0;

		unset($pkg['deliver_later_products'][$found_idx]);
		$pkg['deliver_later_products'] = array_values($pkg['deliver_later_products']);
		if (!isset($pkg['deliver_later_delivered']) || !is_array($pkg['deliver_later_delivered'])) {
			$pkg['deliver_later_delivered'] = array();
		}
		$pkg['deliver_later_delivered'][] = $moved;
		$decoded['packages'][$pkg_idx] = $pkg;

		$json = json_encode($decoded);
		if ($json === false) {
			return array('ok' => false, 'message' => 'Failed to encode snapshot.');
		}
		$this->db->where('id', $order_item_id)->update('tbl_order_items', array('bookset_packages_json' => $json));
		if ($this->db->affected_rows() < 0) {
			return array('ok' => false, 'message' => 'Failed to save.');
		}

		$new_dl_idx = count($pkg['deliver_later_delivered']) - 1;
		$product_name = !empty($moved['display_name']) ? (string) $moved['display_name'] : (isset($moved['product_name']) ? (string) $moved['product_name'] : '');
		$new_key = $this->build_deliver_later_item_key(
			$order_item_id,
			$package_id,
			$pkg_idx,
			max(0, $new_dl_idx),
			$erp_id,
			$product_id,
			$product_name,
			'delivered'
		);

		return array(
			'ok' => true,
			'message' => 'Marked as delivered.',
			'item' => array(
				'product_name' => $product_name,
				'delivered_at' => $now,
				'delivered_by' => $actor_name,
				'item_key' => $new_key,
				'is_delivered' => 1,
				'package_name' => !empty($pkg['package_name']) ? (string) $pkg['package_name'] : '',
				'quantity' => $qty,
				'erp_product_id' => $erp_for_stock,
				'product_id' => $legacy_pid,
				'product_type' => $ptype,
				'warehouse_id' => $warehouse_id,
			),
		);
	}

	/**
	 * Undo Deliver Later handover — move item back to pending.
	 *
	 * @param	int	$order_id
	 * @param	string	$item_key
	 * @param	array	$actor
	 * @return	array{ok:bool,message:string,item?:array}
	 */
	public function unmark_deliver_later_product($order_id, $item_key, $actor = array())
	{
		$order_id = (int) $order_id;
		$item_key = trim((string) $item_key);
		if ($order_id <= 0 || $item_key === '') {
			return array('ok' => false, 'message' => 'Invalid request.');
		}
		$parts = explode(':', $item_key);
		if (count($parts) < 8) {
			return array('ok' => false, 'message' => 'Invalid item key.');
		}
		$order_item_id = (int) $parts[0];
		$package_id = (int) $parts[1];
		$pkg_idx = (int) $parts[2];
		$dl_idx = (int) $parts[3];
		$erp_id = (int) $parts[4];
		$product_id = (int) $parts[5];
		$name_hash = (string) $parts[6];
		$bucket = (isset($parts[7]) && $parts[7] === 'd') ? 'delivered' : 'pending';
		if ($bucket !== 'delivered') {
			return array('ok' => false, 'message' => 'Item is not marked delivered.');
		}

		$oi = $this->db->select('id, order_id, bookset_packages_json')
			->from('tbl_order_items')
			->where('id', $order_item_id)
			->where('order_id', $order_id)
			->get()
			->row_array();
		if (empty($oi)) {
			return array('ok' => false, 'message' => 'Order item not found.');
		}
		$decoded = json_decode((string) $oi['bookset_packages_json'], true);
		if (!is_array($decoded) || empty($decoded['packages']) || !is_array($decoded['packages'])) {
			return array('ok' => false, 'message' => 'No package snapshot on this item.');
		}
		if (!isset($decoded['packages'][$pkg_idx]) || !is_array($decoded['packages'][$pkg_idx])) {
			return array('ok' => false, 'message' => 'Package not found.');
		}
		$pkg = &$decoded['packages'][$pkg_idx];
		if ($package_id > 0 && isset($pkg['package_id']) && (int) $pkg['package_id'] !== $package_id) {
			return array('ok' => false, 'message' => 'Package mismatch.');
		}
		if (empty($pkg['deliver_later_delivered']) || !is_array($pkg['deliver_later_delivered'])) {
			return array('ok' => false, 'message' => 'No delivered deliver-later products.');
		}

		$found_idx = null;
		foreach ($pkg['deliver_later_delivered'] as $i => $dl) {
			$name = !empty($dl['display_name']) ? (string) $dl['display_name'] : (!empty($dl['product_name']) ? (string) $dl['product_name'] : '');
			$dl_erp = isset($dl['erp_product_id']) ? (int) $dl['erp_product_id'] : 0;
			$dl_pid = isset($dl['product_id']) ? (int) $dl['product_id'] : 0;
			$hash = substr(md5(strtolower(trim($name))), 0, 10);
			if ($i === $dl_idx && $hash === $name_hash && $dl_erp === $erp_id && $dl_pid === $product_id) {
				$found_idx = $i;
				break;
			}
			if ($hash === $name_hash && $dl_erp === $erp_id && $dl_pid === $product_id) {
				$found_idx = $i;
				break;
			}
		}
		if ($found_idx === null) {
			return array('ok' => false, 'message' => 'Product not found in delivered list.');
		}

		$actor_name = !empty($actor['actor_name']) ? trim((string) $actor['actor_name']) : 'Staff';
		$now = date('Y-m-d H:i:s');

		$moved = $pkg['deliver_later_delivered'][$found_idx];
		$prev_by = !empty($moved['delivered_by']) ? (string) $moved['delivered_by'] : '';
		$prev_at = !empty($moved['delivered_at']) ? (string) $moved['delivered_at'] : '';
		unset($moved['delivered'], $moved['delivered_at'], $moved['delivered_by'], $moved['delivered_by_id']);
		$moved['undelivered_at'] = $now;
		$moved['undelivered_by'] = $actor_name;

		unset($pkg['deliver_later_delivered'][$found_idx]);
		$pkg['deliver_later_delivered'] = array_values($pkg['deliver_later_delivered']);
		if (!isset($pkg['deliver_later_products']) || !is_array($pkg['deliver_later_products'])) {
			$pkg['deliver_later_products'] = array();
		}
		$pkg['deliver_later_products'][] = $moved;
		$decoded['packages'][$pkg_idx] = $pkg;

		$json = json_encode($decoded);
		if ($json === false) {
			return array('ok' => false, 'message' => 'Failed to encode snapshot.');
		}
		$this->db->where('id', $order_item_id)->update('tbl_order_items', array('bookset_packages_json' => $json));
		if ($this->db->affected_rows() < 0) {
			return array('ok' => false, 'message' => 'Failed to save.');
		}

		$new_dl_idx = count($pkg['deliver_later_products']) - 1;
		$product_name = !empty($moved['display_name']) ? (string) $moved['display_name'] : (isset($moved['product_name']) ? (string) $moved['product_name'] : '');
		$new_key = $this->build_deliver_later_item_key(
			$order_item_id,
			$package_id,
			$pkg_idx,
			max(0, $new_dl_idx),
			$erp_id,
			$product_id,
			$product_name,
			'pending'
		);

		return array(
			'ok' => true,
			'message' => 'Reverted to pending.',
			'item' => array(
				'product_name' => $product_name,
				'item_key' => $new_key,
				'is_delivered' => 0,
				'undelivered_at' => $now,
				'undelivered_by' => $actor_name,
				'previous_delivered_by' => $prev_by,
				'previous_delivered_at' => $prev_at,
				'package_name' => !empty($pkg['package_name']) ? (string) $pkg['package_name'] : '',
			),
		);
	}

	/**
	 * Get order counts for each status (pending, processing, out_for_delivery)
	 * Excludes delivered and return counts
	 *
	 * @param	int	$vendor_id	Vendor ID
	 * @param	string	$order_type_scope	Optional bookset|uniform|individual|shoe
	 * @return	array	Array with counts for each status
	 */
	public function get_order_status_counts($vendor_id, $order_type_scope = '')
	{
		$counts = array(
			'pending' => 0,
			'processing' => 0,
			'ready_for_shipment' => 0,
			'out_for_delivery' => 0,
			'cancelled' => 0,
			'failed_payment' => 0
		);

		$pay_ok = "(d.payment_status='success' OR d.payment_status='cod' OR d.payment_status='payment_at_school' OR d.payment_status='payment_at_scho' OR d.payment_method='cod' OR d.payment_method='payment_at_school' OR d.payment_method='payment_at_scho' OR (d.source='pos' AND (d.payment_status='pending' OR d.payment_method='pending')))";
		$type_scope_filter = $this->build_order_type_scope_sql($order_type_scope, 'd');

		$query = $this->db->query("SELECT COUNT(DISTINCT d.id) as count FROM tbl_order_details d WHERE {$pay_ok} AND d.order_status='1' {$type_scope_filter}");
		$result = $query->row();
		$counts['pending'] = isset($result->count) ? (int)$result->count : 0;

		$query = $this->db->query("SELECT COUNT(DISTINCT d.id) as count FROM tbl_order_details d WHERE {$pay_ok} AND d.order_status='2' {$type_scope_filter}");
		$result = $query->row();
		$counts['processing'] = isset($result->count) ? (int)$result->count : 0;

		$query = $this->db->query("SELECT COUNT(DISTINCT d.id) as count FROM tbl_order_details d WHERE {$pay_ok} AND d.order_status='6' {$type_scope_filter}");
		$result = $query->row();
		$counts['ready_for_shipment'] = isset($result->count) ? (int)$result->count : 0;

		$query = $this->db->query("SELECT COUNT(DISTINCT d.id) as count FROM tbl_order_details d WHERE {$pay_ok} AND d.order_status='3' {$type_scope_filter}");
		$result = $query->row();
		$counts['out_for_delivery'] = isset($result->count) ? (int)$result->count : 0;

		$query = $this->db->query("SELECT COUNT(DISTINCT d.id) as count FROM tbl_order_details d WHERE d.order_status='5' {$type_scope_filter}");
		$result = $query->row();
		$counts['cancelled'] = isset($result->count) ? (int)$result->count : 0;

		$query = $this->db->query("SELECT COUNT(DISTINCT d.id) as count FROM tbl_order_details d WHERE (d.payment_status='pending' or d.payment_status='failed') AND d.payment_method<>'cod' AND d.payment_method<>'payment_at_school' AND d.payment_method<>'payment_at_scho' AND NOT (IFNULL(d.source,'')='pos' AND (d.payment_status='pending' OR d.payment_method='pending')) {$type_scope_filter}");
		$result = $query->row();
		$counts['failed_payment'] = isset($result->count) ? (int)$result->count : 0;

		return $counts;
	}

	/**
	 * Get pickup/collection flow counts (for store, stall, school delivery types).
	 *
	 * @param	int	$vendor_id
	 * @param	string	$order_type_scope
	 * @param	string	$delivery_type	store|stall|school
	 * @return	array
	 */
	public function get_pickup_flow_status_counts($vendor_id, $order_type_scope = '', $delivery_type = '', $staff_warehouse_ids = array())
	{
		$counts = array(
			'total' => 0,
			'payment_pending' => 0,
			'paid_pending_delivery' => 0,
			'delivered' => 0,
			'cancelled_refunded' => 0
		);

		$type_scope_filter = $this->build_order_type_scope_sql($order_type_scope, 'd');
		$delivery_type_filter = $this->build_delivery_type_sql($delivery_type, 'd');
		$staff_stall_filter = '';
		if (strtolower(trim((string)$delivery_type)) === 'stall') {
			$staff_stall_filter = $this->build_staff_stall_filter_sql($staff_warehouse_ids, 'd');
		}
		$has_is_refund = $this->db->field_exists('is_refund', 'tbl_order_details');
		$is_paid_sql = "LOWER(TRIM(COALESCE(d.payment_status, ''))) IN ('success', 'paid', 'captured')";
		$is_unpaid_sql = "LOWER(TRIM(COALESCE(d.payment_status, ''))) NOT IN ('success', 'paid', 'captured')";
		$is_cancelled_refunded_sql = $has_is_refund ? "(d.order_status='5' OR d.is_refund=1)" : "d.order_status='5'";
		$base_from = "FROM tbl_order_details d INNER JOIN tbl_order_items oi ON oi.order_id = d.id WHERE d.id <> '' {$delivery_type_filter} {$type_scope_filter} {$staff_stall_filter}";

		$r = $this->db->query("SELECT COUNT(DISTINCT d.id) as cnt {$base_from}")->row();
		$counts['total'] = $r ? (int)$r->cnt : 0;

		$r = $this->db->query("SELECT COUNT(DISTINCT d.id) as cnt {$base_from} AND d.order_status<>'5' AND {$is_unpaid_sql}")->row();
		$counts['payment_pending'] = $r ? (int)$r->cnt : 0;

		$r = $this->db->query("SELECT COUNT(DISTINCT d.id) as cnt {$base_from} AND d.order_status NOT IN ('4','5','7') AND {$is_paid_sql}")->row();
		$counts['paid_pending_delivery'] = $r ? (int)$r->cnt : 0;

		$r = $this->db->query("SELECT COUNT(DISTINCT d.id) as cnt {$base_from} AND d.order_status='4'")->row();
		$counts['delivered'] = $r ? (int)$r->cnt : 0;

		$r = $this->db->query("SELECT COUNT(DISTINCT d.id) as cnt {$base_from} AND {$is_cancelled_refunded_sql}")->row();
		$counts['cancelled_refunded'] = $r ? (int)$r->cnt : 0;

		return $counts;
	}

	/**
	 * Pending / actionable order counts keyed by type scope for sidebar badges.
	 * When staff_warehouse_ids is set, only orders for those stalls are counted
	 * (stall delivery + staff stall filter). Otherwise classic New Order status.
	 *
	 * @param	int	$vendor_id
	 * @param	array	$staff_warehouse_ids
	 * @param	array	$options	optional: stall_only (bool)
	 * @return	array{bookset:int,uniform:int,individual:int,shoe:int}
	 */
	public function get_sidebar_new_order_counts_by_type($vendor_id = 0, $staff_warehouse_ids = array(), $options = array())
	{
		$out = array(
			'bookset' => 0,
			'uniform' => 0,
			'individual' => 0,
			'shoe' => 0
		);
		$staff_warehouse_ids = is_array($staff_warehouse_ids) ? $staff_warehouse_ids : array();
		$stall_only = !empty($options['stall_only']);
		$staff_stall_filter = ($stall_only && !empty($staff_warehouse_ids))
			? $this->build_staff_stall_filter_sql($staff_warehouse_ids, 'd')
			: '';
		$delivery_filter = $stall_only ? $this->build_delivery_type_sql('stall', 'd') : '';

		if ($stall_only) {
			// No assigned stall → nothing to show in badges.
			if (empty($staff_warehouse_ids)) {
				return $out;
			}
			// Stall staff badges: unpaid (payment pending) stall orders for assigned stalls.
			$is_unpaid_sql = "LOWER(TRIM(COALESCE(d.payment_status, ''))) NOT IN ('success', 'paid', 'captured')";
			foreach (array_keys($out) as $scope) {
				$type_scope_filter = $this->build_order_type_scope_sql($scope, 'd');
				$sql = "SELECT COUNT(DISTINCT d.id) as count
					FROM tbl_order_details d
					INNER JOIN tbl_order_items oi ON oi.order_id = d.id
					WHERE d.id <> ''
					AND d.order_status<>'5'
					AND {$is_unpaid_sql}
					{$delivery_filter}
					{$type_scope_filter}
					{$staff_stall_filter}";
				$query = $this->db->query($sql);
				$result = $query ? $query->row() : NULL;
				$out[$scope] = isset($result->count) ? (int) $result->count : 0;
			}
			return $out;
		}

		$pay_ok = "(d.payment_status='success' OR d.payment_status='cod' OR d.payment_status='payment_at_school' OR d.payment_status='payment_at_scho' OR d.payment_method='cod' OR d.payment_method='payment_at_school' OR d.payment_method='payment_at_scho' OR (d.source='pos' AND (d.payment_status='pending' OR d.payment_method='pending')))";
		foreach (array_keys($out) as $scope)
		{
			$type_scope_filter = $this->build_order_type_scope_sql($scope, 'd');
			$query = $this->db->query("SELECT COUNT(DISTINCT d.id) as count FROM tbl_order_details d WHERE {$pay_ok} AND d.order_status='1' {$type_scope_filter}");
			$result = $query ? $query->row() : NULL;
			$out[$scope] = isset($result->count) ? (int) $result->count : 0;
		}
		return $out;
	}

	/**
	 * Dashboard KPIs: count + amount by order status (website + POS).
	 *
	 * @param	int	$vendor_id
	 * @param	string	$order_type_scope	Optional: bookset|uniform|individual|shoe
	 * @return	array
	 */
	public function get_order_status_kpis($vendor_id = 0, $order_type_scope = '', $staff_warehouse_ids = array(), $delivery_type = '')
	{
		$empty = array('count' => 0, 'amount' => 0.0);
		$kpis = array(
			'pending' => $empty,
			'processing' => $empty,
			'ready_for_shipment' => $empty,
			'out_for_delivery' => $empty,
			'delivered' => $empty
		);

		$pay_ok = "(d.payment_status='success' OR d.payment_status='cod' OR d.payment_status='payment_at_school' OR d.payment_status='payment_at_scho' OR d.payment_method='cod' OR d.payment_method='payment_at_school' OR d.payment_method='payment_at_scho' OR (d.source='pos' AND (d.payment_status='pending' OR d.payment_method='pending')))";
		$amt_expr = 'COALESCE(NULLIF(d.payable_amt, 0), NULLIF(d.total_amt, 0), 0)';
		if (!$this->db->field_exists('payable_amt', 'tbl_order_details')) {
			$amt_expr = $this->db->field_exists('total_amt', 'tbl_order_details') ? 'COALESCE(d.total_amt, 0)' : '0';
		} elseif (!$this->db->field_exists('total_amt', 'tbl_order_details')) {
			$amt_expr = 'COALESCE(d.payable_amt, 0)';
		}

		$status_map = array(
			'1' => 'pending',
			'2' => 'processing',
			'6' => 'ready_for_shipment',
			'3' => 'out_for_delivery',
			'4' => 'delivered'
		);

		$type_scope_filter = $this->build_order_type_scope_sql($order_type_scope, 'd');
		$delivery_type_filter = $this->build_delivery_type_sql($delivery_type, 'd');
		$staff_stall_filter = '';
		if (strtolower(trim((string)$delivery_type)) === 'stall' && !empty($staff_warehouse_ids)) {
			$staff_stall_filter = $this->build_staff_stall_filter_sql($staff_warehouse_ids, 'd');
		}

		$sql = "SELECT d.order_status AS st,
				COUNT(*) AS cnt,
				COALESCE(SUM({$amt_expr}), 0) AS amt
			FROM tbl_order_details d
			WHERE {$pay_ok}
				AND d.order_status IN ('1','2','3','4','6')
				AND EXISTS (SELECT 1 FROM tbl_order_items oi WHERE oi.order_id = d.id)
				{$type_scope_filter}
				{$delivery_type_filter}
				{$staff_stall_filter}
			GROUP BY d.order_status";
		$rows = $this->db->query($sql)->result();
		foreach ($rows as $row) {
			$key = isset($status_map[(string) $row->st]) ? $status_map[(string) $row->st] : '';
			if ($key === '') {
				continue;
			}
			$kpis[$key] = array(
				'count' => (int) $row->cnt,
				'amount' => (float) $row->amt
			);
		}

		return $kpis;
	}

	/**
	 * Dashboard KPIs split by order type scope.
	 *
	 * @param	int	$vendor_id
	 * @param	array	$scopes	e.g. bookset, uniform, individual, shoe
	 * @param	array	$staff_warehouse_ids
	 * @param	string	$delivery_type
	 * @return	array	scope => kpi map
	 */
	public function get_order_status_kpis_by_type($vendor_id = 0, $scopes = array(), $staff_warehouse_ids = array(), $delivery_type = '')
	{
		$out = array();
		if (!is_array($scopes) || empty($scopes)) {
			$scopes = array('bookset', 'uniform', 'individual', 'shoe');
		}
		foreach ($scopes as $scope) {
			$scope = strtolower(trim((string) $scope));
			if ($scope === '') {
				continue;
			}
			$out[$scope] = $this->get_order_status_kpis($vendor_id, $scope, $staff_warehouse_ids, $delivery_type);
		}
		return $out;
	}

	public function get_order($order_no)
	{
		$this->db->select('*');
		$this->db->from('tbl_order_details');
		$this->db->where('order_unique_id', $order_no);
		$this->db->limit(1);
		$query = $this->db->get();
		if ($query->num_rows() == 1) {
				return $query->result();
		} else {
				return false;
		}
	}
 

	/**
	 * Find order(s) by search query - order number, shipping number, AWB, or customer phone
	 * Used by vendor header search
	 *
	 * @param string $query Search term
	 * @return array|null Array of orders (id, order_unique_id) or null if none
	 */
	public function find_order_by_search($query)
	{
		$query = trim($query);
		if (empty($query)) {
			return null;
		}
		$this->db->select('id, order_unique_id');
		$this->db->from('tbl_order_details');
		$this->db->where('order_status !=', '5');
		$this->db->group_start();
		$this->db->where('order_unique_id', $query);
		$this->db->or_where('user_phone', $query);
		if ($this->db->field_exists('ship_order_id', 'tbl_order_details')) {
			$this->db->or_where('ship_order_id', $query);
		}
		if ($this->db->field_exists('awb_no', 'tbl_order_details')) {
			$this->db->or_where('awb_no', $query);
		}
		$this->db->group_end();
		$this->db->limit(20);
		$this->db->order_by('id', 'DESC');
		$result = $this->db->get()->result_array();
		return !empty($result) ? $result : null;
	}

	/**
	 * Get full order list data for search results (product_name, address, school, grade, courier, etc.)
	 *
	 * @param array $order_ids Array of order IDs
	 * @return array Array of orders with same structure as get_paginated_orders
	 */
	public function get_orders_for_search_display($order_ids)
	{
		if (empty($order_ids)) {
			return array();
		}
		$order_ids = array_map('intval', $order_ids);
		$ids_str = implode(',', $order_ids);

		$cols = 'd.id, d.checkout_type, d.payment_method, d.processing_date, d.shipment_date, d.delivery_date, d.return_date, d.order_type, d.order_unique_id, d.user_name, d.user_phone, d.order_status, d.payment_status, d.order_date, d.invoice_no, d.invoice_url, d.is_deliver_at_school, d.courier';
		if ($this->db->field_exists('ship_order_id', 'tbl_order_details')) {
			$cols .= ', d.ship_order_id';
		}
		if ($this->db->field_exists('awb_no', 'tbl_order_details')) {
			$cols .= ', d.awb_no';
		}
		if ($this->db->field_exists('erp_courier_id', 'tbl_order_details')) {
			$cols .= ', d.erp_courier_id';
		}
		if ($this->db->field_exists('ready_to_ship', 'tbl_order_details')) {
			$cols .= ', d.ready_to_ship, d.ready_to_ship_time';
		}

		$this->db->select($cols);
		$this->db->from('tbl_order_details d');
		$this->db->where_in('d.id', $order_ids);
		$this->db->order_by('d.id', 'DESC');
		$query = $this->db->get();

		if ($query->num_rows() == 0) {
			return array();
		}

		$resultdata = array();
		foreach ($query->result_array() as $item) {
			$order_status = $item['order_status'];
			if ($order_status == '1' || $order_status == 1) {
				$date = !empty($item['order_date']) ? date("d M, Y H:i:s", strtotime($item['order_date'])) : '-';
			} elseif ($order_status == '2' || $order_status == 2) {
				$date = !empty($item['processing_date']) ? date("d M, Y H:i:s", strtotime($item['processing_date'])) : (!empty($item['order_date']) ? date("d M, Y H:i:s", strtotime($item['order_date'])) : '-');
			} elseif ($order_status == '6' || $order_status == 6) {
				$date = !empty($item['ready_to_ship_time']) ? date("d M, Y H:i:s", strtotime($item['ready_to_ship_time'])) : (!empty($item['processing_date']) ? date("d M, Y H:i:s", strtotime($item['processing_date'])) : '-');
			} elseif ($order_status == '3' || $order_status == 3) {
				$date = !empty($item['shipment_date']) ? date("d M, Y H:i:s", strtotime($item['shipment_date'])) : (!empty($item['order_date']) ? date("d M, Y H:i:s", strtotime($item['order_date'])) : '-');
			} elseif ($order_status == '4' || $order_status == 4) {
				$date = !empty($item['delivery_date']) ? date("d M, Y H:i:s", strtotime($item['delivery_date'])) : '-';
			} elseif ($order_status == '7' || $order_status == 7) {
				$date = !empty($item['return_date']) ? date("d M, Y H:i:s", strtotime($item['return_date'])) : '-';
			} else {
				$date = date("d M, Y H:i:s", strtotime($item['order_date']));
			}

			$product_names = array();
			$product_query = $this->db->select('product_title')->where('order_id', $item['id'])->get('tbl_order_items');
			if ($product_query->num_rows() > 0) {
				foreach ($product_query->result_array() as $prod) {
					if (!empty($prod['product_title'])) {
						$product_names[] = $prod['product_title'];
					}
				}
			}
			$product_name = (count($product_names) > 0) ? implode(', ', $product_names) : '-';

			$addr_fmt = $this->format_order_list_address($item['id']);
			$address = $addr_fmt['address'];
			$addr_hint = $addr_fmt['hint'];
			$school_name = $this->get_order_list_school_name($item['id']);
			if ($address === '-' && $school_name !== '-' && ($addr_hint === 'school' || (!empty($item['is_deliver_at_school']) && (int)$item['is_deliver_at_school'] === 1))) {
				$address = $school_name;
			}

			$grade_name = '-';
			$grade_query = $this->db->query("
				SELECT tg.name as grade_name FROM tbl_order_items oi
				LEFT JOIN erp_booksets bs ON (bs.id = oi.product_id AND oi.order_type = 'bookset')
				LEFT JOIN erp_bookset_packages bp ON (bp.id = oi.product_id AND oi.order_type = 'package')
				LEFT JOIN erp_textbook_grades tg ON (tg.id = bs.grade_id OR tg.id = bp.grade_id)
				WHERE oi.order_id = '" . (int)$item['id'] . "' AND tg.id IS NOT NULL LIMIT 1
			");
			if ($grade_query->num_rows() > 0 && !empty($grade_query->row()->grade_name)) {
				$grade_name = $grade_query->row()->grade_name;
			}

			$invoice_no = !empty($item['invoice_no'])
				? '<a href="' . base_url('orders/download_invoice/' . $item['order_unique_id']) . '" target="_blank">' . $item['invoice_no'] . '</a>'
				: '-';
			$is_payment_at_school = ($item['payment_method'] == 'payment_at_school' || $item['payment_method'] == 'payment_at_scho');
			$is_deliver_at_school = (isset($item['is_deliver_at_school']) && (int)$item['is_deliver_at_school'] === 1);

			$courier_name = '-';
			if (!empty($item['erp_courier_id']) && $this->db->table_exists('erp_master_courier')) {
				$courier_row = $this->db->select('courier_name')->from('erp_master_courier')->where('id', (int)$item['erp_courier_id'])->limit(1)->get()->row();
				if ($courier_row && !empty($courier_row->courier_name)) {
					$courier_name = $courier_row->courier_name;
				}
			}

			$resultdata[] = array(
				'id' => $item['id'],
				'order_unique_id' => $item['order_unique_id'],
				'user_name' => $item['user_name'],
				'user_phone' => $item['user_phone'],
				'status' => $item['order_status'],
				'date' => $date,
				'product_name' => $product_name,
				'address' => $address,
				'school_name' => $school_name,
				'grade_name' => $grade_name,
				'invoice_no' => $invoice_no,
				'payment_method' => $item['payment_method'],
				'is_payment_at_school' => $is_payment_at_school,
				'is_deliver_at_school' => $is_deliver_at_school,
				'ship_order_id' => isset($item['ship_order_id']) ? $item['ship_order_id'] : '',
				'awb_no' => isset($item['awb_no']) ? $item['awb_no'] : '',
				'courier_name' => $courier_name,
				'courier' => isset($item['courier']) ? $item['courier'] : '',
				'erp_courier_id' => isset($item['erp_courier_id']) ? $item['erp_courier_id'] : null,
			);
		}
		return $resultdata;
	}

	/**
	 * Get orders filtered by date range, school, state, city, order_type (same logic as Reports_model)
	 * Used for displaying filtered orders from reports page
	 *
	 * @param array $filters Array with keys: date_from, date_to, school_id, state, city, order_type
	 * @return array Array of orders with same structure as get_orders_for_search_display
	 */
	public function get_orders_by_filters($filters = array())
	{
		// Build date filter
		$date_filter = '';
		if (!empty($filters['date_from']) && !empty($filters['date_to'])) {
			$from = $this->db->escape_str($filters['date_from']);
			$to = $this->db->escape_str($filters['date_to']);
			$date_filter = " AND (d.order_date >= '{$from} 00:00:00' AND d.order_date <= '{$to} 23:59:59')";
		}

		// Build additional filters (same logic as Reports_model)
		$extra_filters = '';
		if (isset($filters['school_id']) && (int)$filters['school_id'] > 0) {
			$sid = (int)$filters['school_id'];
			$extra_filters .= " AND EXISTS (SELECT 1 FROM tbl_order_items oi2 WHERE oi2.order_id = d.id AND oi2.school_id = {$sid})";
		}
		if (isset($filters['state']) && trim($filters['state']) !== '') {
			$s = $this->db->escape_str(trim($filters['state']));
			$extra_filters .= " AND (EXISTS (SELECT 1 FROM tbl_order_address oa2 WHERE oa2.order_id = d.id AND oa2.state = '{$s}') OR d.del_state = '{$s}')";
		}
		if (isset($filters['city']) && trim($filters['city']) !== '') {
			$c = $this->db->escape_str(trim($filters['city']));
			$extra_filters .= " AND (EXISTS (SELECT 1 FROM tbl_order_address oa2 WHERE oa2.order_id = d.id AND oa2.city = '{$c}') OR d.del_city = '{$c}')";
		}
		if (isset($filters['order_type']) && trim($filters['order_type']) !== '') {
			$ot = $this->db->escape_str(trim($filters['order_type']));
			$extra_filters .= " AND EXISTS (SELECT 1 FROM tbl_order_items oi2 WHERE oi2.order_id = d.id AND oi2.order_type = '{$ot}')";
		}

		// Base where clause (same as Reports_model)
		$payment_filter = "(d.payment_status IN ('success','cod','payment_at_school','payment_at_scho') OR d.payment_method IN ('cod','payment_at_school','payment_at_scho') OR (d.source='pos' AND (d.payment_status='pending' OR d.payment_method='pending')))";
		$base_where = "d.id <> '' AND {$payment_filter} AND (d.order_status IS NULL OR d.order_status != '5') {$date_filter} {$extra_filters}";

		// Get order IDs that match the filters
		$sql = "SELECT DISTINCT d.id FROM tbl_order_details d
				INNER JOIN tbl_order_items oi ON oi.order_id = d.id
				WHERE {$base_where}
				ORDER BY d.id DESC
				LIMIT 100"; // Limit to prevent too many results

		$query = $this->db->query($sql);
		$order_ids = array_column($query->result_array(), 'id');

		// Use existing method to get full order details
		return $this->get_orders_for_search_display($order_ids);
	}

	/**
	 * Get paginated pending order count
	 *
	 * @param	array	$filter_data	Filter data (keywords, date_range, machine)
	 * @return	int	Total count of pending orders
	 */
	public function get_paginated_pending_order_count($filter_data)
	{
		$machine_filter = "";
		$keyword_filter = "";
		$order_date_filter = "";
		$pincode_filter = "";
		$school_filter = "";
		$grade_filter = "";

		if (isset($filter_data['keywords']) && $filter_data['keywords'] != "") {
			$keyword = trim($filter_data['keywords']);
			$keyword_filter = " AND (order_type like '%" . $this->db->escape_like_str($keyword) . "%'
			or order_unique_id like '%" . $this->db->escape_like_str($keyword) . "%'
			or user_name like '%" . $this->db->escape_like_str($keyword) . "%'
			or user_phone like '%" . $this->db->escape_like_str($keyword) . "%')";
		}

		// Pincode filter
		if (isset($filter_data['pincode']) && $filter_data['pincode'] != "") {
			$pincode = trim($filter_data['pincode']);
			$pincode_esc = $this->db->escape_str($pincode);
			$pincode_filter = " AND EXISTS (SELECT 1 FROM tbl_order_address oa WHERE oa.order_id = tbl_order_details.id AND oa.pincode = '{$pincode_esc}')";
		}

		// School filter
		if (isset($filter_data['school']) && $filter_data['school'] != "") {
			$school_id = (int)$filter_data['school'];
			$school_filter = " AND EXISTS (SELECT 1 FROM tbl_order_items oi2 WHERE oi2.order_id = tbl_order_details.id AND oi2.school_id = '{$school_id}')";
		}

		// Grade filter
		if (isset($filter_data['grade']) && $filter_data['grade'] != "") {
			$grade_id = (int)$filter_data['grade'];
			$grade_filter = " AND EXISTS (
				SELECT 1 FROM tbl_order_items oi3 
				LEFT JOIN erp_booksets bs ON bs.id = oi3.bookset_id 
				LEFT JOIN erp_bookset_packages bp ON bp.id = oi3.package_id 
				WHERE oi3.order_id = tbl_order_details.id 
				AND (bs.grade_id = '{$grade_id}' OR bp.grade_id = '{$grade_id}')
			)";
		}

		if (isset($filter_data['date_range']) && $filter_data['date_range'] != "") {
			$order_date = explode(' - ', $filter_data['date_range']);
			$from = date('Y-m-d', strtotime($order_date[0]));
			$to = date('Y-m-d', strtotime($order_date[1]));
			$order_date_filter = " AND (DATE(order_date) BETWEEN '" . $this->db->escape_str($from) . "' AND '" . $this->db->escape_str($to) . "')";
		}

		$type_scope_filter = $this->build_order_type_scope_sql(isset($filter_data['order_type_scope']) ? $filter_data['order_type_scope'] : '', '');

		$query = $this->db->query("SELECT id FROM tbl_order_details WHERE (id<>'') AND ((payment_status='pending' or payment_status='failed') AND payment_method<>'cod' AND payment_method<>'payment_at_school' AND payment_method<>'payment_at_scho' AND NOT (IFNULL(source,'')='pos' AND (payment_status='pending' OR payment_method='pending'))) $keyword_filter $machine_filter $order_date_filter $pincode_filter $school_filter $grade_filter $type_scope_filter ORDER BY id asc");
		return $query->num_rows();
	}

	/**
	 * Get paginated pending orders
	 *
	 * @param	array	$filter_data	Filter data (keywords, date_range, machine)
	 * @param	int	$per_page	Items per page
	 * @param	int	$offset		Offset
	 * @return	array	Array of pending orders
	 */
	public function get_paginated_pending_order($filter_data, $per_page, $offset)
	{
		$resultdata = array();

		$machine_filter = "";
		$keyword_filter = "";
		$order_date_filter = "";
		$pincode_filter = "";
		$school_filter = "";
		$grade_filter = "";

		if (isset($filter_data['keywords']) && $filter_data['keywords'] != "") {
			$keyword = trim($filter_data['keywords']);
			$keyword_filter = " AND (order_type like '%" . $this->db->escape_like_str($keyword) . "%'
			or order_unique_id like '%" . $this->db->escape_like_str($keyword) . "%'
			or user_name like '%" . $this->db->escape_like_str($keyword) . "%'
			or user_phone like '%" . $this->db->escape_like_str($keyword) . "%')";
		}

		// Pincode filter
		if (isset($filter_data['pincode']) && $filter_data['pincode'] != "") {
			$pincode = trim($filter_data['pincode']);
			$pincode_esc = $this->db->escape_str($pincode);
			$pincode_filter = " AND EXISTS (SELECT 1 FROM tbl_order_address oa WHERE oa.order_id = tbl_order_details.id AND oa.pincode = '{$pincode_esc}')";
		}

		// School filter
		if (isset($filter_data['school']) && $filter_data['school'] != "") {
			$school_id = (int)$filter_data['school'];
			$school_filter = " AND EXISTS (SELECT 1 FROM tbl_order_items oi2 WHERE oi2.order_id = tbl_order_details.id AND oi2.school_id = '{$school_id}')";
		}

		// Grade filter
		if (isset($filter_data['grade']) && $filter_data['grade'] != "") {
			$grade_id = (int)$filter_data['grade'];
			$grade_filter = " AND EXISTS (
				SELECT 1 FROM tbl_order_items oi3 
				LEFT JOIN erp_booksets bs ON bs.id = oi3.bookset_id 
				LEFT JOIN erp_bookset_packages bp ON bp.id = oi3.package_id 
				WHERE oi3.order_id = tbl_order_details.id 
				AND (bs.grade_id = '{$grade_id}' OR bp.grade_id = '{$grade_id}')
			)";
		}

		if (isset($filter_data['date_range']) && $filter_data['date_range'] != "") {
			$order_date = explode(' - ', $filter_data['date_range']);
			$from = date('Y-m-d', strtotime($order_date[0]));
			$to = date('Y-m-d', strtotime($order_date[1]));
			$order_date_filter = " AND (DATE(order_date) BETWEEN '" . $this->db->escape_str($from) . "' AND '" . $this->db->escape_str($to) . "')";
		}

		$type_scope_filter = $this->build_order_type_scope_sql(isset($filter_data['order_type_scope']) ? $filter_data['order_type_scope'] : '', '');

		$query = $this->db->query("SELECT id,razorpay_order_id,payment_id,order_type,order_token,order_unique_id,user_name,user_phone,order_status,payment_method,payment_status,order_date,is_deliver_at_school,source FROM tbl_order_details WHERE (id<>'') AND ((payment_status='pending' or payment_status='failed') and payment_method<>'cod' and payment_method<>'payment_at_school' and payment_method<>'payment_at_scho' AND NOT (IFNULL(source,'')='pos' AND (payment_status='pending' OR payment_method='pending'))) $keyword_filter $machine_filter $order_date_filter $pincode_filter $school_filter $grade_filter $type_scope_filter ORDER BY id desc LIMIT $offset,$per_page");
		
		if (!empty($query)) {
			foreach ($query->result_array() as $item) {
				// Get product names
				$product_names = [];
				$product_query = $this->db->select('product_title')->where('order_id', $item['id'])->get('tbl_order_items');
				if ($product_query->num_rows() > 0) {
					foreach ($product_query->result_array() as $prod) {
						if (!empty($prod['product_title'])) {
							$product_names[] = $prod['product_title'];
						}
					}
				}
				$product_name = (count($product_names) > 0) ? implode(', ', $product_names) : '-';

				// Get address (Store Pickup / school placeholders → "-")
				$addr_fmt = $this->format_order_list_address($item['id']);
				$address = $addr_fmt['address'];
				$addr_hint = $addr_fmt['hint'];
				$pincode = isset($addr_fmt['pincode']) && $addr_fmt['pincode'] !== '' ? $addr_fmt['pincode'] : '-';
				$school_name = $this->get_order_list_school_name($item['id']);
				// Only fill Address from school name for actual school delivery
				if ($address === '-' && $school_name !== '-' && ($addr_hint === 'school' || (!empty($item['is_deliver_at_school']) && (int)$item['is_deliver_at_school'] === 1))) {
					$address = $school_name;
				}

				// Get grade name & board name
				$grade_name = '-';
				$board_name = '-';
				$grade_query = $this->db->query("
					SELECT tg.name as grade_name, sb.board_name as board_name
					FROM tbl_order_items oi
					LEFT JOIN erp_booksets bs ON (bs.id = oi.product_id AND oi.order_type = 'bookset')
					LEFT JOIN erp_bookset_packages bp ON (bp.id = oi.product_id AND oi.order_type = 'package')
					LEFT JOIN erp_textbook_grades tg ON (tg.id = bs.grade_id OR tg.id = bp.grade_id)
					LEFT JOIN erp_school_boards sb ON (sb.id = bs.board_id OR sb.id = bp.board_id)
					WHERE oi.order_id = '" . (int)$item['id'] . "'
					AND (tg.id IS NOT NULL OR sb.id IS NOT NULL)
					LIMIT 1
				");
				if ($grade_query->num_rows() > 0) {
					$gr_row = $grade_query->row();
					if (!empty($gr_row->grade_name)) {
						$grade_name = $gr_row->grade_name;
					}
					if (!empty($gr_row->board_name)) {
						$board_name = $gr_row->board_name;
					}
				}

				$is_deliver_at_school = (isset($item['is_deliver_at_school']) && (int)$item['is_deliver_at_school'] === 1);
				$resultdata[] = array(
					"id"             => $item['id'],
					"order_type"     => $item['order_type'],
					"order_token"    => $item['order_token'],
					"order_unique_id"    => $item['order_unique_id'],
					"user_name"      => $item['user_name'],
					"user_phone"     => $item['user_phone'],
					"status"         => $item['order_status'],
					"payment_status" => $item['payment_status'],
					"payment_method" => $item['payment_method'],
					"razorpay_order_id" => $item['razorpay_order_id'],
					"payment_id"      => ($item['payment_id']) ? $item['payment_id'] : '-',
					"date"            => date("d M, Y H:i:s", strtotime($item['order_date'])),
					"product_name"    => $product_name,
					"address"         => $address,
					"pincode"         => $pincode,
					"school_name"     => $school_name,
					"grade_name"      => $grade_name,
					"board_name"      => $board_name,
					"is_deliver_at_school" => $is_deliver_at_school,
				);
			}
		}
		return $resultdata;
	}

	/**
	 * Get paginated cancelled/rejected order count
	 *
	 * @param	array	$filter_data	Filter data (keywords, date_range, machine, is_refund, order_status)
	 * @return	int	Total count of cancelled/rejected orders
	 */
	public function get_paginated_cancelled_order_count($filter_data)
	{
		$machine_filter = "";
		$keyword_filter = "";
		$order_date_filter = "";
		$pincode_filter = "";
		$school_filter = "";
		$grade_filter = "";
		// Use order_status = '5' for cancelled orders
		$order_status = isset($filter_data['order_status']) ? $filter_data['order_status'] : '5';

		if (isset($filter_data['keywords']) && $filter_data['keywords'] != "") {
			$keyword = trim($filter_data['keywords']);
			$kw = $this->db->escape_like_str($keyword);

			$keyword_filter = " AND (
					d.order_type LIKE '%{$kw}%'
					OR d.order_unique_id LIKE '%{$kw}%'
					OR d.user_name LIKE '%{$kw}%'
					OR d.user_phone LIKE '%{$kw}%'
			)";
		}

		if (isset($filter_data['school_user_id']) && $filter_data['school_user_id'] != "") :
			$keyword_filter .= " AND (
						oi.school_id = '" . (int)$filter_data['school_user_id'] . "' AND oi.order_type = 'bookset'
				)";
		endif;

		// Pincode filter
		if (isset($filter_data['pincode']) && $filter_data['pincode'] != "") {
			$pincode = trim($filter_data['pincode']);
			$pincode_esc = $this->db->escape_str($pincode);
			$pincode_filter = " AND EXISTS (SELECT 1 FROM tbl_order_address oa WHERE oa.order_id = d.id AND oa.pincode = '{$pincode_esc}')";
		}

		// School filter
		if (isset($filter_data['school']) && $filter_data['school'] != "") {
			$school_id = (int)$filter_data['school'];
			$school_filter = " AND EXISTS (SELECT 1 FROM tbl_order_items oi2 WHERE oi2.order_id = d.id AND oi2.school_id = '{$school_id}')";
		}

		// Grade filter
		if (isset($filter_data['grade']) && $filter_data['grade'] != "") {
			$grade_id = (int)$filter_data['grade'];
			$grade_filter = " AND EXISTS (
				SELECT 1 FROM tbl_order_items oi3
				LEFT JOIN erp_booksets bs ON bs.id = oi3.bookset_id
				LEFT JOIN erp_bookset_packages bp ON bp.id = oi3.package_id
				WHERE oi3.order_id = d.id
				AND (bs.grade_id = '{$grade_id}' OR bp.grade_id = '{$grade_id}')
			)";
		}

		if (isset($filter_data['date_range']) && $filter_data['date_range'] != "") {
			$order_date = explode(' - ', $filter_data['date_range']);
			$from = date('Y-m-d', strtotime($order_date[0]));
			$to   = date('Y-m-d', strtotime($order_date[1]));

			$order_date_filter = " AND (d.order_date >= '" . $this->db->escape_str($from) . " 00:00:00' AND d.order_date <= '" . $this->db->escape_str($to) . " 23:59:59')";
		}

		$type_scope_filter = $this->build_order_type_scope_sql(isset($filter_data['order_type_scope']) ? $filter_data['order_type_scope'] : '', 'd');
		$staff_stall_filter = $this->build_staff_stall_filter_sql(isset($filter_data['staff_warehouse_ids']) ? $filter_data['staff_warehouse_ids'] : array(), 'd');

		// Query for cancelled orders - order_status = '5'
		$query = $this->db->query("
				SELECT COUNT(DISTINCT d.id) AS total
				FROM tbl_order_details d
				INNER JOIN tbl_order_items oi ON oi.order_id = d.id
				WHERE d.order_status = '" . $this->db->escape_str($order_status) . "'
					AND (d.payment_status = 'success' OR d.payment_status = 'payment_at_school' OR d.payment_status = 'payment_at_scho' OR d.payment_method = 'payment_at_school' OR d.payment_method = 'payment_at_scho' OR d.payment_status = 'cod' OR d.payment_method = 'cod' OR (d.source='pos' AND (d.payment_status='pending' OR d.payment_method='pending')))
					$keyword_filter
					$machine_filter
					$order_date_filter
					$pincode_filter
					$school_filter
					$grade_filter
					$type_scope_filter
		");
		return (int) $query->row()->total;
	}

	/**
	 * Get paginated cancelled/rejected orders
	 *
	 * @param	array	$filter_data	Filter data (keywords, date_range, machine, is_refund, order_status)
	 * @param	int	$per_page	Items per page
	 * @param	int	$offset		Offset
	 * @return	array	Array of cancelled/rejected orders
	 */
	public function get_paginated_cancelled_order($filter_data, $per_page, $offset)
	{
		$resultdata = array();
		$machine_filter = "";
		$keyword_filter = "";
		$order_date_filter = "";
		$pincode_filter = "";
		$school_filter = "";
		$grade_filter = "";
		// Use order_status = '5' for cancelled orders
		$order_status = isset($filter_data['order_status']) ? $filter_data['order_status'] : '5';

		if (isset($filter_data['keywords']) && $filter_data['keywords'] != "") {
				$keyword = trim($filter_data['keywords']);
				$kw = $this->db->escape_like_str($keyword);

				$keyword_filter = " AND (
						d.order_type LIKE '%{$kw}%'
						OR d.order_unique_id LIKE '%{$kw}%'
						OR d.user_name LIKE '%{$kw}%'
						OR d.user_phone LIKE '%{$kw}%'
				)";
		}

		if (isset($filter_data['school_user_id']) && $filter_data['school_user_id'] != "") :
			$keyword_filter .= " AND (
						oi.school_id = '" . (int)$filter_data['school_user_id'] . "' AND oi.order_type = 'bookset'
				)";
		endif;

		// Pincode filter
		if (isset($filter_data['pincode']) && $filter_data['pincode'] != "") {
			$pincode = trim($filter_data['pincode']);
			$pincode_esc = $this->db->escape_str($pincode);
			$pincode_filter = " AND EXISTS (SELECT 1 FROM tbl_order_address oa WHERE oa.order_id = d.id AND oa.pincode = '{$pincode_esc}')";
		}

		// School filter
		if (isset($filter_data['school']) && $filter_data['school'] != "") {
			$school_id = (int)$filter_data['school'];
			$school_filter = " AND EXISTS (SELECT 1 FROM tbl_order_items oi2 WHERE oi2.order_id = d.id AND oi2.school_id = '{$school_id}')";
		}

		// Grade filter
		if (isset($filter_data['grade']) && $filter_data['grade'] != "") {
			$grade_id = (int)$filter_data['grade'];
			$grade_filter = " AND EXISTS (
				SELECT 1 FROM tbl_order_items oi3 
				LEFT JOIN erp_booksets bs ON bs.id = oi3.bookset_id 
				LEFT JOIN erp_bookset_packages bp ON bp.id = oi3.package_id 
				WHERE oi3.order_id = d.id 
				AND (bs.grade_id = '{$grade_id}' OR bp.grade_id = '{$grade_id}')
			)";
		}

		if (isset($filter_data['date_range']) && $filter_data['date_range'] != "") {
				$order_date = explode(' - ', $filter_data['date_range']);
				$from = date('Y-m-d', strtotime($order_date[0]));
				$to   = date('Y-m-d', strtotime($order_date[1]));

				$order_date_filter = " AND (d.order_date >= '" . $this->db->escape_str($from) . " 00:00:00' AND d.order_date <= '" . $this->db->escape_str($to) . " 23:59:59')";
		}

		$type_scope_filter = $this->build_order_type_scope_sql(isset($filter_data['order_type_scope']) ? $filter_data['order_type_scope'] : '', 'd');
		$staff_stall_filter = $this->build_staff_stall_filter_sql(isset($filter_data['staff_warehouse_ids']) ? $filter_data['staff_warehouse_ids'] : array(), 'd');

		$query = $this->db->query("
				SELECT 
						d.id,
						d.razorpay_order_id,
						d.payment_id,
						d.remark,
						d.payable_amt,
						d.order_type,
						d.order_unique_id,
						d.user_id,
						d.order_status,
						d.payment_status,
						d.refund_amt,
						d.order_date,
						d.cancelled_date,
						d.invoice_no,
						d.cancel_invoice_url
				FROM tbl_order_details d
				INNER JOIN tbl_order_items oi ON oi.order_id = d.id
				WHERE d.order_status = '" . $this->db->escape_str($order_status) . "'
					AND (d.payment_status='success' OR d.payment_status='cod' OR d.payment_status='payment_at_school' OR d.payment_status='payment_at_scho' OR d.payment_method='cod' OR d.payment_method='payment_at_school' OR d.payment_method='payment_at_scho' OR (d.source='pos' AND (d.payment_status='pending' OR d.payment_method='pending')))
					$keyword_filter
					$machine_filter
					$order_date_filter
					$pincode_filter
					$school_filter
					$grade_filter
					$type_scope_filter
				GROUP BY d.id
				ORDER BY d.id DESC
				LIMIT $offset, $per_page
		");
		
		if (!empty($query)) {
			foreach ($query->result_array() as $item) {
				$invoice_url = !empty($item['cancel_invoice_url']) ? base_url($item['cancel_invoice_url']) : '#';
				$invoice_no = !empty($item['cancel_invoice_url']) ? '<a href="' . $invoice_url . '" target="_blank">' . $item['invoice_no'] . '</a>' : $item['invoice_no'];

				// Get product names
				$product_names = [];
				$product_query = $this->db->select('product_title')->where('order_id', $item['id'])->get('tbl_order_items');
				if ($product_query->num_rows() > 0) {
					foreach ($product_query->result_array() as $prod) {
						if (!empty($prod['product_title'])) {
							$product_names[] = $prod['product_title'];
						}
					}
				}
				$product_name = (count($product_names) > 0) ? implode(', ', $product_names) : '-';

				// Get address (Store Pickup / school placeholders → "-")
				$addr_fmt = $this->format_order_list_address($item['id']);
				$address = $addr_fmt['address'];
				$addr_hint = $addr_fmt['hint'];
				$pincode = isset($addr_fmt['pincode']) && $addr_fmt['pincode'] !== '' ? $addr_fmt['pincode'] : '-';
				$school_name = $this->get_order_list_school_name($item['id']);
				// Only fill Address from school name for actual school delivery
				if ($address === '-' && $school_name !== '-' && ($addr_hint === 'school' || (!empty($item['is_deliver_at_school']) && (int)$item['is_deliver_at_school'] === 1))) {
					$address = $school_name;
				}

				// Get grade name & board name
				$grade_name = '-';
				$board_name = '-';
				$grade_query = $this->db->query("
					SELECT tg.name as grade_name, sb.board_name as board_name
					FROM tbl_order_items oi
					LEFT JOIN erp_booksets bs ON (bs.id = oi.product_id AND oi.order_type = 'bookset')
					LEFT JOIN erp_bookset_packages bp ON (bp.id = oi.product_id AND oi.order_type = 'package')
					LEFT JOIN erp_textbook_grades tg ON (tg.id = bs.grade_id OR tg.id = bp.grade_id)
					LEFT JOIN erp_school_boards sb ON (sb.id = bs.board_id OR sb.id = bp.board_id)
					WHERE oi.order_id = '" . (int)$item['id'] . "'
					AND (tg.id IS NOT NULL OR sb.id IS NOT NULL)
					LIMIT 1
				");
				if ($grade_query->num_rows() > 0) {
					$gr_row = $grade_query->row();
					if (!empty($gr_row->grade_name)) {
						$grade_name = $gr_row->grade_name;
					}
					if (!empty($gr_row->board_name)) {
						$board_name = $gr_row->board_name;
					}
				}

				$resultdata[] = array(
					"id"              => $item['id'],
					"order_type"      => $item['order_type'],
					"order_unique_id" => $item['order_unique_id'],
					"user_id"         => $item['user_id'],
					"order_status"    => $item['order_status'],
					"payment_status"  => $item['payment_status'],
					"refund_amt"       => $item['refund_amt'],
					"payable_amt"       => $item['payable_amt'],
					"remark"           => $item['remark'],
					"razorpay_order_id" => $item['razorpay_order_id'],
					"payment_id"      => $item['payment_id'],
					"order_date"      => date('d-m-Y h:i A', strtotime($item['order_date'])),
					"cancelled_date"  => ($item['cancelled_date']) ? date('d-m-Y h:i A', strtotime($item['cancelled_date'])) : '-',
					"invoice_no"       => $invoice_no,
					"product_name"    => $product_name,
					"address"         => $address,
					"pincode"         => $pincode,
					"school_name"     => $school_name,
					"grade_name"      => $grade_name,
					"board_name"      => $board_name,
				);
			}
		}
		return $resultdata;
	}

	/**
	 * Get paginated cancelled/rejected order count
	 *
	 * @param	array	$filter_data	Filter data (keywords, date_range, machine, is_refund, order_status)
	 * @return	int	Total count of cancelled/rejected orders
	 */
	public function get_paginated_offers_count($filter_data)
	{

		$keyword_filter = "";
		if (isset($filter_data['keywords']) && $filter_data['keywords'] != "") {
			$keyword = trim($filter_data['keywords']);
			$keyword_filter .= " AND (offer_type like '%" . $this->db->escape_like_str($keyword) . "%')";
		}

		// if (isset($filter_data['date_range']) && $filter_data['date_range'] != "") {
		// 	$order_date = explode(' - ', $filter_data['date_range']);
		// 	$from = date('Y-m-d', strtotime($order_date[0]));
		// 	$to = date('Y-m-d', strtotime($order_date[1]));
		// 	$order_date_filter = " AND (DATE(order_date) BETWEEN '" . $this->db->escape_str($from) . "' AND '" . $this->db->escape_str($to) . "')";
		// }

		$query = $this->db->query("SELECT id FROM offers WHERE (id<>'') $keyword_filter ORDER BY id asc");
		return $query->num_rows();
	}

	/**
	 * Get paginated cancelled/rejected orders
	 *
	 * @param	array	$filter_data	Filter data (keywords, date_range, machine, is_refund, order_status)
	 * @param	int	$per_page	Items per page
	 * @param	int	$offset		Offset
	 * @return	array	Array of cancelled/rejected orders
	 */
	public function get_paginated_offers($filter_data, $per_page, $offset)
	{
		$resultdata = array();
		

		$keyword_filter = "";
		if (isset($filter_data['keywords']) && $filter_data['keywords'] != "") {
			$keyword = trim($filter_data['keywords']);
			$keyword_filter .= " AND (offer_type like '%" . $this->db->escape_like_str($keyword) . "%')";
		}

		// if (isset($filter_data['date_range']) && $filter_data['date_range'] != "") {
		// 	$order_date = explode(' - ', $filter_data['date_range']);
		// 	$from = date('Y-m-d', strtotime($order_date[0]));
		// 	$to = date('Y-m-d', strtotime($order_date[1]));
		// 	$order_date_filter = " AND (DATE(order_date) BETWEEN '" . $this->db->escape_str($from) . "' AND '" . $this->db->escape_str($to) . "')";
		// }

		$query = $this->db->query("SELECT * FROM offers WHERE (id<>'') $keyword_filter ORDER BY id DESC LIMIT $offset,$per_page");
		
		if (!empty($query)) {
			foreach ($query->result_array() as $item) {
				$resultdata[] = array(
					"id"              	=> $item['id'],
					"offer_type"      	=> $item['offer_type'],
					"discount_code" 		=> $item['discount_code'],
					"title"         		=> $item['title'],
					"min_type"    			=> $item['min_type'],
					"min_value"  				=> $item['min_value'],
					"offer_value_type"	=> $item['offer_value_type'],
					"offer_value"       => $item['offer_value'],
					"free_quantity"			=> $item['free_quantity'],
					"status"   				  => $item['status'],
				);
			}
		}
		return $resultdata;
	}

}

