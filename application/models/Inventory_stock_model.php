<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Shared inventory helpers for website + admin order deduction.
 * Frontend availability = sum across all locations.
 * Automatic deduction = warehouse (or location) with highest stock.
 */
class Inventory_stock_model extends CI_Model
{
	public function __construct()
	{
		parent::__construct();
	}

	public function tablesReady()
	{
		static $ready = null;
		if ($ready !== null) {
			return $ready;
		}
		$ready = $this->db->table_exists('inventory_stock_snapshot')
			&& $this->db->table_exists('inventory_stock_movements')
			&& $this->db->table_exists('inventory_locations');
		return $ready;
	}

	/**
	 * Purchase In stock deduct mode for this storefront DB.
	 * Defaults to automatic + highest_stock; stock_maintain defaults off (super-admin).
	 */
	public function getStockDeductSettings()
	{
		$defaults = array(
			'stock_deduct_mode' => 'automatic',
			'auto_deduct_strategy' => 'highest_stock',
			'stock_maintain' => 0,
			'vendor_id' => 0
		);
		if (!$this->db->table_exists('erp_purchase_settings')) {
			return $defaults;
		}
		$row = $this->db->from('erp_purchase_settings')->order_by('id', 'ASC')->limit(1)->get()->row_array();
		if (empty($row)) {
			return $defaults;
		}
		$mode = strtolower(trim((string)$row['stock_deduct_mode']));
		if ($mode !== 'manual') {
			$mode = 'automatic';
		}
		return array(
			'stock_deduct_mode' => $mode,
			'auto_deduct_strategy' => !empty($row['auto_deduct_strategy']) ? (string)$row['auto_deduct_strategy'] : 'highest_stock',
			'stock_maintain' => (!empty($row['stock_maintain']) && (int)$row['stock_maintain'] === 1) ? 1 : 0,
			'vendor_id' => (int)$row['vendor_id']
		);
	}

	/**
	 * Super-admin Stock Maintain flag (erp_purchase_settings.stock_maintain).
	 * Default off when column/row missing. Cached per request (listing pages call this often).
	 */
	public function isStockMaintainEnabled()
	{
		static $cached = null;
		if ($cached !== null) {
			return $cached;
		}
		$cached = FALSE;
		try {
			if (!$this->db->table_exists('erp_purchase_settings')) {
				return $cached;
			}
			// Avoid field_exists (extra SHOW COLUMNS) — select and treat unknown-column as off
			$db_debug = $this->db->db_debug;
			$this->db->db_debug = FALSE;
			$row = $this->db->select('stock_maintain')
				->from('erp_purchase_settings')
				->order_by('id', 'ASC')
				->limit(1)
				->get()
				->row_array();
			$err = $this->db->error();
			$this->db->db_debug = $db_debug;
			if (!empty($err['code']) && (int)$err['code'] === 1054) {
				return $cached;
			}
			$cached = !empty($row) && (int)$row['stock_maintain'] === 1;
		} catch (Exception $e) {
			$cached = FALSE;
		}
		return $cached;
	}

	/**
	 * Enforce availability checks + order deduction only when inventory tables exist and Stock Maintain is on.
	 */
	public function isStockEnforced()
	{
		static $cached = null;
		if ($cached !== null) {
			return $cached;
		}
		$cached = $this->tablesReady() && $this->isStockMaintainEnabled();
		return $cached;
	}

	/**
	 * Overall available qty across all locations (frontend / availability checks).
	 */
	public function getOverallQty($item_type, $item_ref_id, $variation_key = 'default', $school_id = 0, $branch_id = 0)
	{
		if (!$this->tablesReady() || (int)$item_ref_id <= 0) {
			return 0.0;
		}
		$item_type = strtolower(trim((string)$item_type));
		$variation_key = $variation_key !== '' ? (string)$variation_key : 'default';
		$school_id = ((int)$school_id > 0) ? (int)$school_id : 0;
		$branch_id = ((int)$branch_id > 0) ? (int)$branch_id : 0;

		$qb = $this->db
			->select_sum('qty_available', 'qty_available')
			->from('inventory_stock_snapshot')
			->where('item_type', $item_type)
			->where('item_ref_id', (int)$item_ref_id)
			->where('variation_key', $variation_key);
		// Treat 0 and NULL as the same "no school/branch" scope (imports often used NULL)
		if ($school_id > 0) {
			$qb->where('school_id', $school_id);
		} else {
			$qb->group_start()
				->where('school_id', 0)
				->or_where('school_id IS NULL', null, FALSE)
			->group_end();
		}
		if ($branch_id > 0) {
			$qb->where('branch_id', $branch_id);
		} else {
			$qb->group_start()
				->where('branch_id', 0)
				->or_where('branch_id IS NULL', null, FALSE)
			->group_end();
		}
		$row = $qb->get()->row_array();
		return !empty($row['qty_available']) ? (float)$row['qty_available'] : 0.0;
	}

	/**
	 * Resolve inventory identity for a catalog product id.
	 * Books (erp_products) => book + product id
	 * Uniforms => uniform + size variation
	 */
	public function resolveProductStockKey($product_id, $variation_name = '', $school_id = 0, $branch_id = 0)
	{
		$product_id = (int)$product_id;
		if ($product_id <= 0) {
			return NULL;
		}
		if ($this->db->table_exists('erp_products')) {
			$p = $this->db->select('id,type')->from('erp_products')
				->where('id', $product_id)
				->where('is_deleted', 0)
				->limit(1)->get()->row_array();
			if (!empty($p['id'])) {
				return array(
					'item_type' => 'book',
					'item_ref_id' => (int)$p['id'],
					'variation_key' => 'default',
					'school_id' => 0,
					'branch_id' => 0
				);
			}
		}
		if ($this->db->table_exists('erp_uniforms')) {
			$u = $this->db->select('id,school_id,branch_id')->from('erp_uniforms')
				->where('id', $product_id)->limit(1)->get()->row_array();
			if (!empty($u['id'])) {
				$vk = trim((string)$variation_name);
				if (stripos($vk, 'size:') === 0) {
					$vk = trim(substr($vk, 5));
				}
				if ($vk === '') {
					$vk = 'default';
				}
				return array(
					'item_type' => 'uniform',
					'item_ref_id' => (int)$u['id'],
					'variation_key' => $vk,
					'school_id' => $school_id > 0 ? $school_id : (int)$u['school_id'],
					'branch_id' => $branch_id > 0 ? $branch_id : (int)$u['branch_id']
				);
			}
		}
		return NULL;
	}

	public function getOverallQtyForProduct($product_id, $variation_name = '', $school_id = 0, $branch_id = 0)
	{
		$key = $this->resolveProductStockKey($product_id, $variation_name, $school_id, $branch_id);
		if (!$key) {
			return 0.0;
		}
		return $this->getOverallQty(
			$key['item_type'],
			$key['item_ref_id'],
			$key['variation_key'],
			$key['school_id'],
			$key['branch_id']
		);
	}

	/**
	 * Map bookset package product (legacy textbook/notebook id) -> erp_products.id
	 */
	public function resolveLegacyBookProductId($product_type, $legacy_id)
	{
		$legacy_id = (int)$legacy_id;
		if ($legacy_id <= 0 || !$this->db->table_exists('erp_products')) {
			return 0;
		}
		$product_type = strtolower(trim((string)$product_type));
		$type = ($product_type === 'notebook') ? 'notebook' : 'textbook';
		$legacy_table = ($type === 'notebook') ? 'erp_notebooks' : 'erp_textbooks';

		$this->db->select('id')->from('erp_products')
			->where('legacy_id', $legacy_id)
			->where('type', $type)
			->where('is_deleted', 0);
		if ($this->db->field_exists('legacy_table', 'erp_products')) {
			$this->db->where('legacy_table', $legacy_table);
		}
		$row = $this->db->limit(1)->get()->row_array();
		return !empty($row['id']) ? (int)$row['id'] : 0;
	}

	/**
	 * Aggregate inventory components from bookset_packages_json / packages data.
	 * product_id inside packages is legacy textbook/notebook id.
	 * @return array list of {item_type,item_ref_id,variation_key,school_id,branch_id,qty_per_set,qty_needed,display_name}
	 */
	public function aggregateBooksetComponentsFromPackagesData($data, $sets = 1)
	{
		$sets = max(1, (int)$sets);
		if (is_string($data)) {
			$decoded = json_decode($data, true);
			$data = is_array($decoded) ? $decoded : array();
		}
		if (!is_array($data) || empty($data['packages']) || !is_array($data['packages'])) {
			return array();
		}
		$agg = array();
		foreach ($data['packages'] as $pkg) {
			if (empty($pkg['products']) || !is_array($pkg['products'])) {
				continue;
			}
			foreach ($pkg['products'] as $prod) {
				$ptype = isset($prod['product_type']) ? $prod['product_type'] : 'textbook';
				$legacy = isset($prod['product_id']) ? (int)$prod['product_id'] : 0;
				$erp_id = $this->resolveLegacyBookProductId($ptype, $legacy);
				if ($erp_id <= 0) {
					continue;
				}
				$comp_qty = isset($prod['quantity']) ? (int)$prod['quantity'] : 1;
				if ($comp_qty <= 0) {
					$comp_qty = 1;
				}
				$key = 'book:' . $erp_id;
				if (!isset($agg[$key])) {
					$agg[$key] = array(
						'item_type' => 'book',
						'item_ref_id' => $erp_id,
						'variation_key' => 'default',
						'school_id' => 0,
						'branch_id' => 0,
						'qty_per_set' => 0,
						'qty_needed' => 0,
						'display_name' => isset($prod['display_name']) ? (string)$prod['display_name'] : '',
						'legacy_id' => $legacy,
						'product_type' => $ptype
					);
				}
				$agg[$key]['qty_per_set'] += $comp_qty;
				if ($agg[$key]['display_name'] === '' && !empty($prod['display_name'])) {
					$agg[$key]['display_name'] = (string)$prod['display_name'];
				}
			}
		}
		foreach ($agg as &$c) {
			$c['qty_needed'] = (float)$c['qty_per_set'] * $sets;
		}
		unset($c);
		return array_values($agg);
	}

	/**
	 * Build components from selected package ids (DB lookup).
	 */
	public function aggregateBooksetComponentsFromPackageIds($package_ids, $sets = 1)
	{
		$sets = max(1, (int)$sets);
		if (!is_array($package_ids)) {
			$package_ids = array_filter(array_map('intval', explode(',', (string)$package_ids)));
		}
		$package_ids = array_values(array_unique(array_filter(array_map('intval', $package_ids))));
		if (empty($package_ids) || !$this->db->table_exists('erp_bookset_package_products')) {
			return array();
		}
		$rows = $this->db->select('product_type, product_id, display_name, quantity')
			->from('erp_bookset_package_products')
			->where_in('package_id', $package_ids)
			->where('status', 'active')
			->get()->result_array();
		$data = array('packages' => array(array('products' => $rows)));
		return $this->aggregateBooksetComponentsFromPackagesData($data, $sets);
	}

	/**
	 * Validate overall stock for bookset components.
	 * @return array {ok, message, available_sets, shortages}
	 */
	public function validateBooksetStock($components)
	{
		if (empty($components) || !is_array($components)) {
			return array('ok' => TRUE, 'message' => 'No tracked components', 'available_sets' => null, 'shortages' => array());
		}
		$shortages = array();
		$available_sets = null;
		foreach ($components as $c) {
			$have = $this->getOverallQty(
				$c['item_type'],
				$c['item_ref_id'],
				isset($c['variation_key']) ? $c['variation_key'] : 'default',
				isset($c['school_id']) ? (int)$c['school_id'] : 0,
				isset($c['branch_id']) ? (int)$c['branch_id'] : 0
			);
			$per = isset($c['qty_per_set']) ? (float)$c['qty_per_set'] : 0.0;
			$need = isset($c['qty_needed']) ? (float)$c['qty_needed'] : $per;
			if ($per > 0) {
				$sets_for = (int)floor($have / $per);
				if ($available_sets === null || $sets_for < $available_sets) {
					$available_sets = $sets_for;
				}
			}
			if ($have + 0.00001 < $need) {
				$shortages[] = array(
					'display_name' => !empty($c['display_name']) ? $c['display_name'] : ('Product #' . (int)$c['item_ref_id']),
					'needed' => $need,
					'available' => $have,
					'item_ref_id' => (int)$c['item_ref_id']
				);
			}
		}
		if ($available_sets === null) {
			$available_sets = 0;
		}
		if (!empty($shortages)) {
			$names = array();
			foreach ($shortages as $s) {
				$names[] = $s['display_name'];
			}
			$msg = 'Out of stock';
			if (!empty($names)) {
				$msg .= ': ' . implode(', ', array_slice($names, 0, 3));
				if (count($names) > 3) {
					$msg .= ' +' . (count($names) - 3) . ' more';
				}
			}
			return array('ok' => FALSE, 'message' => $msg, 'available_sets' => (int)$available_sets, 'shortages' => $shortages);
		}
		return array('ok' => TRUE, 'message' => 'OK', 'available_sets' => (int)$available_sets, 'shortages' => array());
	}

	/**
	 * How many full booksets can be fulfilled from overall stock.
	 */
	public function getBooksetAvailableSets($packages_data_or_ids, $from_package_ids = FALSE)
	{
		if ($from_package_ids) {
			$components = $this->aggregateBooksetComponentsFromPackageIds($packages_data_or_ids, 1);
		} else {
			$components = $this->aggregateBooksetComponentsFromPackagesData($packages_data_or_ids, 1);
		}
		$check = $this->validateBooksetStock($components);
		if ($check['available_sets'] === null) {
			return 999; // no tracked components — treat as unlimited for UI
		}
		return (int)$check['available_sets'];
	}

	/**
	 * Location with highest qty for SKU (warehouse preferred; any location OK).
	 * @return array|null {location_id, qty_available, location_name, location_type, location_ref_id}
	 */
	public function getHighestStockLocation($item_type, $item_ref_id, $variation_key = 'default', $school_id = 0, $branch_id = 0)
	{
		if (!$this->tablesReady() || (int)$item_ref_id <= 0) {
			return NULL;
		}
		$item_type = strtolower(trim((string)$item_type));
		$variation_key = $variation_key !== '' ? (string)$variation_key : 'default';
		$school_id = ((int)$school_id > 0) ? (int)$school_id : 0;
		$branch_id = ((int)$branch_id > 0) ? (int)$branch_id : 0;

		$row = $this->db
			->select('s.location_id, s.qty_available, l.name AS location_name, l.location_type, l.location_ref_id')
			->from('inventory_stock_snapshot s')
			->join('inventory_locations l', 'l.id = s.location_id', 'left')
			->where('s.item_type', $item_type)
			->where('s.item_ref_id', (int)$item_ref_id)
			->where('s.variation_key', $variation_key)
			->where('s.school_id', $school_id)
			->where('s.branch_id', $branch_id)
			->where('s.qty_available >', 0)
			->order_by('s.qty_available', 'DESC')
			->order_by('s.location_id', 'ASC')
			->limit(1)
			->get()
			->row_array();
		return !empty($row['location_id']) ? $row : NULL;
	}

	public function getOrCreateWarehouseLocationId($warehouse_id, $warehouse_name = '')
	{
		$warehouse_id = (int)$warehouse_id;
		if ($warehouse_id <= 0 || !$this->db->table_exists('inventory_locations')) {
			return 0;
		}
		$row = $this->db->select('id')->from('inventory_locations')
			->where('location_type', 'warehouse')
			->where('location_ref_id', $warehouse_id)
			->limit(1)->get()->row_array();
		if (!empty($row['id'])) {
			return (int)$row['id'];
		}
		$name = trim((string)$warehouse_name);
		if ($name === '' && $this->db->table_exists('erp_purchase_warehouses')) {
			$w = $this->db->select('warehouse_name')->from('erp_purchase_warehouses')
				->where('id', $warehouse_id)->limit(1)->get()->row_array();
			$name = !empty($w['warehouse_name']) ? (string)$w['warehouse_name'] : ('Warehouse #' . $warehouse_id);
		}
		$this->db->insert('inventory_locations', array(
			'location_type' => 'warehouse',
			'location_ref_id' => $warehouse_id,
			'name' => $name !== '' ? $name : ('Warehouse #' . $warehouse_id),
			'is_active' => 1
		));
		return (int)$this->db->insert_id();
	}

	/**
	 * Deduct qty from a specific location. Returns TRUE on success.
	 */
	public function deductFromLocation($location_id, $item_type, $item_ref_id, $variation_key, $school_id, $branch_id, $qty, $meta = array())
	{
		$location_id = (int)$location_id;
		$qty = (float)$qty;
		if ($location_id <= 0 || $qty <= 0 || !$this->tablesReady()) {
			return FALSE;
		}
		$item_type = strtolower(trim((string)$item_type));
		$variation_key = $variation_key !== '' ? (string)$variation_key : 'default';
		$school_id = ((int)$school_id > 0) ? (int)$school_id : 0;
		$branch_id = ((int)$branch_id > 0) ? (int)$branch_id : 0;
		$school_id_db = $school_id;
		$branch_id_db = $branch_id;

		$snap_q = $this->db
			->where('location_id', $location_id)
			->where('item_type', $item_type)
			->where('item_ref_id', (int)$item_ref_id)
			->where('variation_key', $variation_key);
		if ($school_id > 0) {
			$snap_q->where('school_id', $school_id);
		} else {
			$snap_q->group_start()
				->where('school_id', 0)
				->or_where('school_id IS NULL', null, FALSE)
			->group_end();
		}
		if ($branch_id > 0) {
			$snap_q->where('branch_id', $branch_id);
		} else {
			$snap_q->group_start()
				->where('branch_id', 0)
				->or_where('branch_id IS NULL', null, FALSE)
			->group_end();
		}
		$snapshot = $snap_q->limit(1)->get('inventory_stock_snapshot')->row_array();
		$before = $snapshot ? (float)$snapshot['qty_available'] : 0.0;
		if ($before + 0.00001 < $qty) {
			return FALSE;
		}
		$after = $before - $qty;
		if (!empty($snapshot['id'])) {
			$this->db->where('id', (int)$snapshot['id'])->update('inventory_stock_snapshot', array('qty_available' => $after));
		} else {
			return FALSE;
		}

		$external_ref = isset($meta['external_ref']) ? substr((string)$meta['external_ref'], 0, 120) : ('sale_out:' . microtime(TRUE));
		$this->db->insert('inventory_stock_movements', array(
			'movement_type' => isset($meta['movement_type']) ? $meta['movement_type'] : 'order_sale_out',
			'external_ref' => $external_ref,
			'order_id' => isset($meta['order_id']) ? (int)$meta['order_id'] : NULL,
			'order_item_id' => isset($meta['order_item_id']) ? (int)$meta['order_item_id'] : NULL,
			'location_id' => $location_id,
			'item_type' => $item_type,
			'item_ref_id' => (int)$item_ref_id,
			'variation_key' => $variation_key,
			'school_id' => $school_id_db,
			'branch_id' => $branch_id_db,
			'qty_delta' => -1 * abs($qty),
			'qty_before' => $before,
			'qty_after' => $after,
			'actor_type' => isset($meta['actor_type']) ? $meta['actor_type'] : 'system',
			'actor_id' => isset($meta['actor_id']) ? (int)$meta['actor_id'] : NULL,
			'remarks' => isset($meta['remarks']) ? $meta['remarks'] : 'Order stock deduction'
		));
		return TRUE;
	}

	/**
	 * Deduct using highest-stock location (may split across locations if needed).
	 */
	public function deductAutomaticHighest($item_type, $item_ref_id, $variation_key, $school_id, $branch_id, $qty, $meta = array())
	{
		$remaining = (float)$qty;
		if ($remaining <= 0) {
			return TRUE;
		}
		$overall = $this->getOverallQty($item_type, $item_ref_id, $variation_key, $school_id, $branch_id);
		if ($overall + 0.00001 < $remaining) {
			return FALSE;
		}
		$guard = 0;
		while ($remaining > 0.00001 && $guard < 20) {
			$guard++;
			$loc = $this->getHighestStockLocation($item_type, $item_ref_id, $variation_key, $school_id, $branch_id);
			if (!$loc) {
				return FALSE;
			}
			$take = min($remaining, (float)$loc['qty_available']);
			$item_meta = $meta;
			$item_meta['external_ref'] = (isset($meta['external_ref']) ? $meta['external_ref'] : 'sale') . ':loc' . (int)$loc['location_id'] . ':' . $guard;
			$item_meta['remarks'] = (isset($meta['remarks']) ? $meta['remarks'] . ' ' : '') . '(auto highest: ' . (isset($loc['location_name']) ? $loc['location_name'] : ('#' . $loc['location_id'])) . ')';
			if (!$this->deductFromLocation(
				(int)$loc['location_id'],
				$item_type,
				$item_ref_id,
				$variation_key,
				$school_id,
				$branch_id,
				$take,
				$item_meta
			)) {
				return FALSE;
			}
			$remaining -= $take;
		}
		return $remaining <= 0.00001;
	}

	/**
	 * Deduct order lines. $warehouse_id used only for manual mode.
	 * @return array {ok:bool, message:string}
	 */
	public function deductOrderItems($order_id, $mode = 'automatic', $warehouse_id = 0, $actor = array())
	{
		$order_id = (int)$order_id;
		if ($order_id <= 0 || !$this->tablesReady()) {
			return array('ok' => FALSE, 'message' => 'Stock tables not ready');
		}
		// Idempotent: skip if already deducted for this order
		$existing = $this->db->select('id')->from('inventory_stock_movements')
			->where('order_id', $order_id)
			->where('movement_type', 'order_sale_out')
			->limit(1)->get()->row_array();
		if (!empty($existing['id'])) {
			return array('ok' => TRUE, 'message' => 'Already deducted');
		}

		$select = 'id,product_id,product_qty,variation_name,school_id,branch_id,order_type,package_id';
		if ($this->db->field_exists('bookset_packages_json', 'tbl_order_items')) {
			$select .= ',bookset_packages_json';
		}
		$items = $this->db->select($select)
			->from('tbl_order_items')
			->where('order_id', $order_id)
			->get()->result_array();
		if (empty($items)) {
			return array('ok' => TRUE, 'message' => 'No items');
		}

		$manual_location_id = 0;
		if ($mode === 'manual') {
			$manual_location_id = $this->getOrCreateWarehouseLocationId((int)$warehouse_id);
			if ($manual_location_id <= 0) {
				return array('ok' => FALSE, 'message' => 'Select a warehouse to deduct stock');
			}
		}

		$this->db->trans_begin();
		foreach ($items as $it) {
			$order_type = strtolower(trim((string)(isset($it['order_type']) ? $it['order_type'] : 'individual')));
			$qty = (float)$it['product_qty'];
			if ($qty <= 0) {
				continue;
			}

			$deduct_lines = array();
			if ($order_type === 'bookset') {
				$components = array();
				if (!empty($it['bookset_packages_json'])) {
					$components = $this->aggregateBooksetComponentsFromPackagesData($it['bookset_packages_json'], (int)$qty);
				}
				if (empty($components) && !empty($it['package_id'])) {
					$components = $this->aggregateBooksetComponentsFromPackageIds($it['package_id'], (int)$qty);
				}
				foreach ($components as $ci => $comp) {
					$deduct_lines[] = array(
						'key' => $comp,
						'qty' => (float)$comp['qty_needed'],
						'external_ref' => 'order_sale_out:' . $order_id . ':' . (int)$it['id'] . ':c' . $ci,
						'label' => !empty($comp['display_name']) ? $comp['display_name'] : ('bookset component #' . (int)$comp['item_ref_id']),
						'remarks' => 'Bookset component sale'
					);
				}
			} else {
				$key = $this->resolveProductStockKey(
					(int)$it['product_id'],
					isset($it['variation_name']) ? $it['variation_name'] : '',
					isset($it['school_id']) ? (int)$it['school_id'] : 0,
					isset($it['branch_id']) ? (int)$it['branch_id'] : 0
				);
				if (!$key) {
					continue; // unknown catalog — skip
				}
				$deduct_lines[] = array(
					'key' => $key,
					'qty' => $qty,
					'external_ref' => 'order_sale_out:' . $order_id . ':' . (int)$it['id'],
					'label' => 'product #' . (int)$it['product_id'],
					'remarks' => 'Website/order sale'
				);
			}

			foreach ($deduct_lines as $line) {
				$key = $line['key'];
				$line_qty = (float)$line['qty'];
				if ($line_qty <= 0) {
					continue;
				}
				$meta = array(
					'movement_type' => 'order_sale_out',
					'external_ref' => $line['external_ref'],
					'order_id' => $order_id,
					'order_item_id' => (int)$it['id'],
					'actor_type' => isset($actor['actor_type']) ? $actor['actor_type'] : 'vendor_admin',
					'actor_id' => isset($actor['actor_id']) ? (int)$actor['actor_id'] : NULL,
					'remarks' => $line['remarks']
				);
				$ok = FALSE;
				if ($mode === 'manual') {
					$ok = $this->deductFromLocation(
						$manual_location_id,
						$key['item_type'],
						$key['item_ref_id'],
						$key['variation_key'],
						$key['school_id'],
						$key['branch_id'],
						$line_qty,
						$meta
					);
				} else {
					$ok = $this->deductAutomaticHighest(
						$key['item_type'],
						$key['item_ref_id'],
						$key['variation_key'],
						$key['school_id'],
						$key['branch_id'],
						$line_qty,
						$meta
					);
				}
				if (!$ok) {
					$this->db->trans_rollback();
					return array('ok' => FALSE, 'message' => 'Insufficient stock for ' . $line['label']);
				}
			}
		}
		if ($this->db->trans_status() === FALSE) {
			$this->db->trans_rollback();
			return array('ok' => FALSE, 'message' => 'Stock deduction failed');
		}
		$this->db->trans_commit();
		return array('ok' => TRUE, 'message' => 'Stock deducted');
	}

	/**
	 * Reverse previously deducted stock for an order when cancelled or refunded.
	 * Idempotent: skips if no stock was deducted or if already reversed.
	 *
	 * @param int $order_id
	 * @param string $reason
	 * @param array $actor
	 * @return array {ok:bool, reversed:int, message:string}
	 */
	public function reverseOrderStock($order_id, $reason = 'Order cancelled/refunded', $actor = array())
	{
		$order_id = (int)$order_id;
		if ($order_id <= 0 || !$this->tablesReady()) {
			return array('ok' => TRUE, 'reversed' => 0, 'message' => 'Stock tables not ready');
		}

		$already = $this->db->select('id')
			->from('inventory_stock_movements')
			->where('order_id', $order_id)
			->where('movement_type', 'order_cancel_reverse')
			->limit(1)
			->get()->row_array();
		if (!empty($already)) {
			return array('ok' => TRUE, 'reversed' => 0, 'message' => 'Already reversed');
		}

		$deducted = $this->db->from('inventory_stock_movements')
			->where('order_id', $order_id)
			->where('qty_delta <', 0)
			->order_by('id', 'ASC')
			->get()->result_array();
		if (empty($deducted)) {
			return array('ok' => TRUE, 'reversed' => 0, 'message' => 'No stock was deducted for this order');
		}

		$actor_type = !empty($actor['actor_type']) ? (string)$actor['actor_type'] : 'vendor_admin';
		$actor_id = !empty($actor['actor_id']) ? (int)$actor['actor_id'] : 0;
		$remarks = trim((string)$reason) !== '' ? trim((string)$reason) : 'Order cancelled/refunded stock reversal';
		$reversed = 0;

		$this->db->trans_begin();
		foreach ($deducted as $mv) {
			$loc_id = (int)$mv['location_id'];
			$item_type = strtolower(trim((string)$mv['item_type']));
			$item_ref_id = (int)$mv['item_ref_id'];
			$variation_key = !empty($mv['variation_key']) ? (string)$mv['variation_key'] : 'default';
			$school_id = isset($mv['school_id']) ? (int)$mv['school_id'] : 0;
			$branch_id = isset($mv['branch_id']) ? (int)$mv['branch_id'] : 0;
			$restore_qty = abs((float)$mv['qty_delta']);
			if ($loc_id <= 0 || $item_ref_id <= 0 || $restore_qty <= 0) {
				continue;
			}

			$snap = $this->db->where('location_id', $loc_id)
				->where('item_type', $item_type)
				->where('item_ref_id', $item_ref_id)
				->where('variation_key', $variation_key)
				->where('school_id', $school_id)
				->where('branch_id', $branch_id)
				->limit(1)
				->get('inventory_stock_snapshot')->row_array();

			$before = !empty($snap) ? (float)$snap['qty_available'] : 0.0;
			$after = $before + $restore_qty;

			if (!empty($snap)) {
				$this->db->where('id', (int)$snap['id'])->update('inventory_stock_snapshot', array(
					'qty_available' => $after
				));
			} else {
				$this->db->insert('inventory_stock_snapshot', array(
					'location_id' => $loc_id,
					'item_type' => $item_type,
					'item_ref_id' => $item_ref_id,
					'variation_key' => $variation_key,
					'school_id' => $school_id,
					'branch_id' => $branch_id,
					'qty_available' => $after
				));
			}

			$this->db->insert('inventory_stock_movements', array(
				'movement_type' => 'order_cancel_reverse',
				'external_ref' => 'REV_ORD_' . $order_id . '_MV_' . (int)$mv['id'],
				'order_id' => $order_id,
				'order_item_id' => isset($mv['order_item_id']) ? (int)$mv['order_item_id'] : 0,
				'location_id' => $loc_id,
				'item_type' => $item_type,
				'item_ref_id' => $item_ref_id,
				'variation_key' => $variation_key,
				'school_id' => $school_id,
				'branch_id' => $branch_id,
				'qty_delta' => $restore_qty,
				'qty_before' => $before,
				'qty_after' => $after,
				'actor_type' => $actor_type,
				'actor_id' => $actor_id,
				'remarks' => $remarks
			));
			$reversed++;
		}

		if ($this->db->trans_status() === FALSE) {
			$this->db->trans_rollback();
			return array('ok' => FALSE, 'reversed' => 0, 'message' => 'Stock reversal failed');
		}
		$this->db->trans_commit();
		return array('ok' => TRUE, 'reversed' => $reversed, 'message' => 'Stock reversed');
	}
}
