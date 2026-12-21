<?php defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * School bookset set-counts and the product demand they explode into.
 */
class School_requirement_model extends CI_Model
{
	public function ensure_schema()
	{
		$this->load->model('Purchase_in_model');
		$this->Purchase_in_model->ensureSchoolRequirementSchema();
		$this->load->model('Product_model');
		$this->Product_model->ensure_unified_product_columns();
	}

	/**
	 * Schools, boards and grades that still have a bookset once the other
	 * filters are applied. Each list ignores its own value so the current
	 * choice stays available.
	 */
	public function linked_filter_options($vendor_id, $period_key, array $filters)
	{
		return array(
			'schools' => $this->distinct_bookset_dimension('school', $vendor_id, $period_key, $filters),
			'boards' => $this->distinct_bookset_dimension('board', $vendor_id, $period_key, $filters),
			'grades' => $this->distinct_bookset_dimension('grade', $vendor_id, $period_key, $filters),
		);
	}

	public function normalize_school_ids($raw)
	{
		$ids = array();
		if (is_array($raw)) {
			$source = $raw;
		} elseif ($raw === NULL || $raw === '') {
			$source = array();
		} else {
			$source = array($raw);
		}
		foreach ($source as $id) {
			$id = (int) $id;
			if ($id > 0) {
				$ids[$id] = $id;
			}
		}
		return array_values($ids);
	}

	private function filter_school_ids(array $filters)
	{
		if (!empty($filters['school_ids'])) {
			return $this->normalize_school_ids($filters['school_ids']);
		}
		if (!empty($filters['school_id'])) {
			return $this->normalize_school_ids($filters['school_id']);
		}
		return array();
	}

	private function distinct_bookset_dimension($dimension, $vendor_id, $period_key, array $filters)
	{
		if (!$this->db->table_exists('erp_booksets')) {
			return array();
		}
		$this->db->distinct();
		$this->db->from('erp_booksets bs');
		if ($dimension === 'school') {
			if (!$this->db->table_exists('erp_schools')) {
				return array();
			}
			$this->db->select('s.id, s.school_name');
			$this->db->join('erp_schools s', 's.id = bs.school_id', 'inner');
			$this->db->where('s.school_name IS NOT NULL', NULL, FALSE);
			$this->db->where('s.school_name !=', '');
			$this->db->order_by('s.school_name', 'ASC');
		} elseif ($dimension === 'board') {
			if (!$this->db->table_exists('erp_school_boards')) {
				return array();
			}
			$this->db->select('b.id, b.board_name');
			$this->db->join('erp_school_boards b', 'b.id = bs.board_id', 'inner');
			$this->db->order_by('b.board_name', 'ASC');
		} else {
			if (!$this->db->table_exists('erp_textbook_grades')) {
				return array();
			}
			$this->db->select('g.id, g.name');
			$this->db->join('erp_textbook_grades g', 'g.id = bs.grade_id', 'inner');
			$this->db->order_by('g.name', 'ASC');
		}
		$this->db->where('bs.vendor_id', (int) $vendor_id);
		if (function_exists('catalog_not_deleted')) {
			catalog_not_deleted('erp_booksets', 'bs');
		}
		if ($this->db->field_exists('accounting_period', 'erp_booksets')) {
			$this->db->where('bs.accounting_period', $period_key);
		}
		$school_ids = $this->filter_school_ids($filters);
		if ($dimension !== 'school' && !empty($school_ids)) {
			if (count($school_ids) === 1) {
				$this->db->where('bs.school_id', $school_ids[0]);
			} else {
				$this->db->where_in('bs.school_id', $school_ids);
			}
		}
		if ($dimension !== 'board' && !empty($filters['board_id'])) {
			$this->db->where('bs.board_id', (int) $filters['board_id']);
		}
		if ($dimension !== 'grade' && !empty($filters['grade_id'])) {
			$this->db->where('bs.grade_id', (int) $filters['grade_id']);
		}
		if ($this->db->table_exists('erp_bookset_packages') && $this->db->table_exists('erp_bookset_package_products')) {
			$this->db->where(
				"EXISTS (SELECT 1 FROM erp_bookset_packages bp_has INNER JOIN erp_bookset_package_products bpp_has ON bpp_has.package_id = bp_has.id WHERE bp_has.bookset_id = bs.id AND bpp_has.status = 'active' AND bpp_has.product_id > 0)",
				NULL,
				FALSE
			);
		}
		return $this->db->get()->result_array();
	}

	public function count_booksets($vendor_id, $period_key, $filters = array())
	{
		$this->apply_bookset_filters($vendor_id, $period_key, $filters);
		return (int) $this->db->count_all_results();
	}

	public function bookset_ids($vendor_id, $period_key, $filters = array())
	{
		$this->ensure_schema();
		$this->db->select('bs.id');
		$this->apply_bookset_filters($vendor_id, $period_key, $filters);
		$this->db->order_by('bs.id', 'ASC');
		$ids = array();
		foreach ($this->db->get()->result_array() as $row) {
			$ids[] = (int) $row['id'];
		}
		return $ids;
	}

	public function set_overrides_from_post($posted)
	{
		$sets = array();
		if (!is_array($posted)) {
			return $sets;
		}
		foreach ($posted as $bookset_id => $sets_required) {
			$bookset_id = (int) $bookset_id;
			if ($bookset_id > 0) {
				$sets[$bookset_id] = max(0, (int) $sets_required);
			}
		}
		return $sets;
	}

	public function purchase_inputs($vendor_id, array $items, $warehouse_id = 0)
	{
		$vendor_id = (int) $vendor_id;
		$booksets = array();
		$demand = array();
		$known_types = array('textbook' => TRUE, 'notebook' => TRUE, 'stationery' => TRUE);
		$item_school_ids = array();
		foreach ($items as $item) {
			if (is_array($item) && !empty($item['school_id'])) {
				$item_school_ids[(int) $item['school_id']] = (int) $item['school_id'];
			}
		}
		$prefix_school = count($item_school_ids) > 1;
		foreach ($items as $item) {
			if (!is_array($item)) {
				continue;
			}
			$bookset_id = (int) $item['id'];
			if ($bookset_id <= 0) {
				continue;
			}
			$bucket = array();
			$source = isset($item['lines']) && is_array($item['lines']) ? $item['lines'] : array();
			foreach ($source as $line) {
				if (isset($line['included']) && !$line['included']) {
					continue;
				}
				$per_set = (float) $line['quantity'];
				$type = strtolower(trim((string) $line['product_type']));
				$legacy_id = (int) $line['product_id'];
				if ($per_set <= 0 || $legacy_id <= 0 || !isset($known_types[$type])) {
					continue;
				}
				$key = $type . ':' . $legacy_id;
				if (!isset($bucket[$key])) {
					$bucket[$key] = array('key' => $key, 'mandatory' => 0, 'optional' => 0);
				}
				if (!empty($line['is_optional'])) {
					$bucket[$key]['optional'] += $per_set;
				} else {
					$bucket[$key]['mandatory'] += $per_set;
				}
				if (!isset($demand[$key])) {
					$name = isset($line['product_name']) ? trim((string) $line['product_name']) : '';
					$demand[$key] = array(
						'product_type' => $type,
						'legacy_id' => $legacy_id,
						'product_name' => $name !== '' ? $name : ('Product #' . $legacy_id),
						'demand' => 0,
						'parts' => array(),
					);
				}
				$bookset_label = isset($item['bookset_name']) && trim((string) $item['bookset_name']) !== ''
					? (string) $item['bookset_name']
					: ('Bookset #' . $bookset_id);
				$school_name = isset($item['school_name']) ? trim((string) $item['school_name']) : '';
				if ($prefix_school && $school_name !== '') {
					$bookset_label = $school_name . ' · ' . $bookset_label;
				}
				$demand[$key]['parts'][] = array(
					'bookset_id' => $bookset_id,
					'grade_id' => isset($item['grade_id']) ? (int) $item['grade_id'] : 0,
					'grade_name' => isset($item['grade_name']) ? (string) $item['grade_name'] : '',
					'school_id' => isset($item['school_id']) ? (int) $item['school_id'] : 0,
					'school_name' => $school_name,
					'bookset_label' => $bookset_label,
					'role' => !empty($line['is_optional']) ? 'optional' : 'mandatory',
					'qty' => $per_set,
				);
			}
			$booksets[$bookset_id] = array(
				'grade_id' => isset($item['grade_id']) ? (int) $item['grade_id'] : 0,
				'school_id' => isset($item['school_id']) ? (int) $item['school_id'] : 0,
				'school_name' => isset($item['school_name']) ? (string) $item['school_name'] : '',
				'sets_required' => isset($item['sets_required']) ? (int) $item['sets_required'] : 0,
				'lines' => array_values($bucket),
			);
		}

		$products = $this->unified_products_for_demand($vendor_id, $demand);
		$publisher_names = $this->publisher_name_map($vendor_id);
		$product_ids = array();
		foreach ($products as $product) {
			$product_ids[] = (int) $product['id'];
		}
		$stock = $this->stock_by_product($vendor_id, $product_ids, (int) $warehouse_id);
		$open = $this->open_po_by_product($vendor_id, $product_ids);
		$labels = $this->review_type_labels();
		$catalog = array();
		foreach ($demand as $key => $row) {
			$product = isset($products[$key]) ? $products[$key] : NULL;
			$erp_id = $product ? (int) $product['id'] : 0;
			$publisher_id = ($product && $row['product_type'] === 'textbook') ? (int) $product['brand_id'] : 0;
			$catalog[$key] = array(
				'line_key' => $key,
				'product_name' => $product && $product['product_name'] !== '' ? $product['product_name'] : $row['product_name'],
				'product_type' => $row['product_type'],
				'type_label' => isset($labels[$row['product_type']]) ? $labels[$row['product_type']] : ucfirst((string) $row['product_type']),
				'publisher_id' => $publisher_id,
				'publisher_name' => ($publisher_id > 0 && isset($publisher_names[$publisher_id])) ? $publisher_names[$publisher_id] : '',
				'stock' => round(($erp_id > 0 && isset($stock[$erp_id])) ? (float) $stock[$erp_id] : 0, 3),
				'open_qty' => round(($erp_id > 0 && isset($open[$erp_id])) ? (float) $open[$erp_id] : 0, 3),
			);
		}

		return array(
			'products' => $catalog,
			'booksets' => $booksets,
			'filter_options' => $this->review_filter_options($demand, $products, $publisher_names),
		);
	}

	public function coverage_for_keys($vendor_id, array $keys, $warehouse_id = 0)
	{
		$vendor_id = (int) $vendor_id;
		$demand = array();
		foreach ($keys as $key) {
			$key = strtolower(trim((string) $key));
			if (!preg_match('/^(textbook|notebook|stationery):(\d+)$/', $key, $match)) {
				continue;
			}
			$demand[$key] = array(
				'product_type' => $match[1],
				'legacy_id' => (int) $match[2],
				'product_name' => '',
				'demand' => 0,
				'parts' => array(),
			);
		}
		$coverage = array();
		if (empty($demand)) {
			return $coverage;
		}
		$products = $this->unified_products_for_demand($vendor_id, $demand);
		$product_ids = array();
		foreach ($products as $product) {
			$product_ids[] = (int) $product['id'];
		}
		$stock = $this->stock_by_product($vendor_id, $product_ids, (int) $warehouse_id);
		$open = $this->open_po_by_product($vendor_id, $product_ids);
		foreach ($demand as $key => $row) {
			$product = isset($products[$key]) ? $products[$key] : NULL;
			$erp_id = $product ? (int) $product['id'] : 0;
			$coverage[$key] = array(
				'stock' => round(($erp_id > 0 && isset($stock[$erp_id])) ? (float) $stock[$erp_id] : 0, 3),
				'open_qty' => round(($erp_id > 0 && isset($open[$erp_id])) ? (float) $open[$erp_id] : 0, 3),
			);
		}
		return $coverage;
	}

	public function list_booksets($vendor_id, $period_key, $filters = array(), $limit = 20, $offset = 0)
	{
		$this->ensure_schema();
		$included_sql = $this->db->field_exists('included', 'erp_bookset_requirements') ? ', r.included' : '';
		$this->db->select('bs.id, bs.bookset_name, bs.school_id, bs.grade_id, bs.board_id, s.school_name, b.board_name, g.name AS grade_name, r.id AS requirement_id, r.sets_required' . $included_sql);
		$this->apply_bookset_filters($vendor_id, $period_key, $filters);
		$this->db->order_by('s.school_name', 'ASC');
		$this->db->order_by('g.name', 'ASC');
		$this->db->order_by('bs.bookset_name', 'ASC');
		if ((int) $limit > 0) {
			$this->db->limit((int) $limit, (int) $offset);
		}
		$rows = $this->db->get()->result_array();
		if (empty($rows)) {
			return array();
		}

		$ids = array();
		$req_ids = array();
		foreach ($rows as $row) {
			$ids[] = (int) $row['id'];
			if (!empty($row['requirement_id'])) {
				$req_ids[] = (int) $row['requirement_id'];
			}
		}

		$lines = $this->lines_for_booksets($ids);
		$names = $this->legacy_product_names($this->flatten_lines($lines));
		$extras = $this->extras_for_requirements($req_ids);

		foreach ($rows as &$row) {
			$bid = (int) $row['id'];
			$row['sets_required'] = isset($row['sets_required']) ? (int) $row['sets_required'] : 0;
			$row['included'] = !isset($row['included']) || $row['included'] === NULL || (int) $row['included'] === 1;
			$row['lines'] = array();
			if (empty($lines[$bid])) {
				continue;
			}
			foreach ($lines[$bid] as $line) {
				$key = $line['product_type'] . ':' . (int) $line['product_id'];
				$display = trim((string) $line['display_name']);
				$line['product_name'] = isset($names[$key]) && $names[$key] !== ''
					? $names[$key]
					: ($display !== '' ? $display : ('Product #' . (int) $line['product_id']));
				$line['is_optional'] = $this->line_is_optional($line['line_is_it'], $line['package_is_it']);
				$extra_key = (int) $row['requirement_id'] . ':' . (int) $line['id'];
				$line['included'] = !$line['is_optional'] || !isset($extras[$extra_key]);
				$row['lines'][] = $line;
			}
		}
		unset($row);
		return $rows;
	}

	public function save_sets($vendor_id, $period_key, array $posted_sets, $posted_extras)
	{
		$this->ensure_schema();
		$vendor_id = (int) $vendor_id;
		$saved = 0;
		foreach ($posted_sets as $bookset_id => $sets) {
			$bookset_id = (int) $bookset_id;
			if ($bookset_id <= 0 || !$this->bookset_in_period($vendor_id, $period_key, $bookset_id)) {
				continue;
			}
			$sets = max(0, (int) $sets);
			$existing = $this->db->select('id')->from('erp_bookset_requirements')
				->where('bookset_id', $bookset_id)->limit(1)->get()->row_array();
			if ($existing) {
				$requirement_id = (int) $existing['id'];
				$this->db->where('id', $requirement_id)->update('erp_bookset_requirements', array(
					'vendor_id' => $vendor_id,
					'sets_required' => $sets,
				));
			} else {
				$this->db->insert('erp_bookset_requirements', array(
					'vendor_id' => $vendor_id,
					'bookset_id' => $bookset_id,
					'sets_required' => $sets,
				));
				$requirement_id = (int) $this->db->insert_id();
			}
			if ($requirement_id <= 0) {
				continue;
			}
			if ($posted_extras === NULL) {
				$saved++;
				continue;
			}
			$this->db->where('requirement_id', $requirement_id)->delete('erp_bookset_requirement_extras');
			$chosen = array();
			if (isset($posted_extras[$bookset_id]) && is_array($posted_extras[$bookset_id])) {
				foreach ($posted_extras[$bookset_id] as $line_id) {
					$chosen[(int) $line_id] = TRUE;
				}
			}
			$allowed = $this->optional_line_ids($bookset_id);
			foreach ($allowed as $line_id => $unused) {
				if (isset($chosen[(int) $line_id])) {
					continue;
				}
				$this->db->insert('erp_bookset_requirement_extras', array(
					'requirement_id' => $requirement_id,
					'package_product_id' => (int) $line_id,
				));
			}
			$saved++;
		}
		return $saved;
	}

	public function set_included($vendor_id, $period_key, $bookset_id, $included)
	{
		$this->ensure_schema();
		$bookset_id = (int) $bookset_id;
		if ($bookset_id <= 0 || !$this->bookset_in_period($vendor_id, $period_key, $bookset_id)) {
			return FALSE;
		}
		$included = $included ? 1 : 0;
		$existing = $this->db->select('id')->from('erp_bookset_requirements')
			->where('bookset_id', $bookset_id)->limit(1)->get()->row_array();
		if ($existing) {
			$this->db->where('id', (int) $existing['id'])->update('erp_bookset_requirements', array(
				'vendor_id' => (int) $vendor_id,
				'included' => $included,
			));
			return TRUE;
		}
		$this->db->insert('erp_bookset_requirements', array(
			'vendor_id' => (int) $vendor_id,
			'bookset_id' => $bookset_id,
			'sets_required' => 0,
			'included' => $included,
		));
		return (int) $this->db->insert_id() > 0;
	}

	/**
	 * Product demand for the year, net of stock and open purchase orders.
	 *
	 * @return array groups, unassigned, period
	 */
	public function build_preview($vendor_id, $period_key, $filters = array())
	{
		$this->ensure_schema();
		$vendor_id = (int) $vendor_id;
		$filters = $this->normalize_review_filters($filters);
		$empty = array(
			'groups' => array(),
			'unassigned' => array(),
			'covered' => array(),
			'lines' => array(),
			'filter_options' => array(
				'publishers' => array(),
				'grades' => array(),
				'booksets' => array(),
				'types' => array(),
			),
		);
		if ($vendor_id <= 0 || !$this->db->table_exists('erp_booksets') || !$this->db->table_exists('erp_bookset_requirements')) {
			return $empty;
		}

		$included_sql = $this->db->field_exists('included', 'erp_bookset_requirements') ? ', r.included' : '';
		$this->db->select('r.id AS requirement_id, r.sets_required, r.bookset_id' . $included_sql);
		$this->db->from('erp_bookset_requirements r');
		$this->db->join('erp_booksets bs', 'bs.id = r.bookset_id', 'inner');
		$this->db->where('r.vendor_id', $vendor_id);
		$this->db->where('bs.vendor_id', $vendor_id);
		if (function_exists('catalog_not_deleted')) {
			catalog_not_deleted('erp_booksets', 'bs');
		}
		$this->db->where('bs.accounting_period', $period_key);
		$this->db->where('r.sets_required >', 0);
		$reqs = $this->db->get()->result_array();
		$allowed_booksets = array();
		foreach ($filters['bookset_ids'] as $bookset_id) {
			$bookset_id = (int) $bookset_id;
			if ($bookset_id > 0) {
				$allowed_booksets[$bookset_id] = TRUE;
			}
		}
		$sets_override = isset($filters['sets']) && is_array($filters['sets']) ? $filters['sets'] : array();
		if (empty($reqs) && empty($sets_override)) {
			return $empty;
		}

		$bookset_ids = array();
		$req_ids = array();
		$sets_by_bookset = array();
		$req_by_bookset = array();
		foreach ($reqs as $req) {
			$bookset_id = (int) $req['bookset_id'];
			if (!empty($allowed_booksets) && !isset($allowed_booksets[$bookset_id])) {
				continue;
			}
			if (isset($req['included']) && (int) $req['included'] === 0) {
				continue;
			}
			$sets = array_key_exists($bookset_id, $sets_override) ? (int) $sets_override[$bookset_id] : (int) $req['sets_required'];
			if ($sets <= 0) {
				continue;
			}
			$bookset_ids[] = $bookset_id;
			$req_ids[] = (int) $req['requirement_id'];
			$sets_by_bookset[$bookset_id] = $sets;
			$req_by_bookset[$bookset_id] = (int) $req['requirement_id'];
		}
		foreach ($sets_override as $bookset_id => $sets) {
			$bookset_id = (int) $bookset_id;
			$sets = (int) $sets;
			if ($bookset_id <= 0 || $sets <= 0 || isset($sets_by_bookset[$bookset_id])) {
				continue;
			}
			if (!empty($allowed_booksets) && !isset($allowed_booksets[$bookset_id])) {
				continue;
			}
			$bookset_ids[] = $bookset_id;
			$sets_by_bookset[$bookset_id] = $sets;
			$req_by_bookset[$bookset_id] = 0;
		}
		if (empty($bookset_ids)) {
			return $empty;
		}
		$lines = $this->lines_for_booksets($bookset_ids);
		$extras = $this->extras_for_requirements($req_ids);
		$names = $this->legacy_product_names($this->flatten_lines($lines));
		$bookset_context = $this->bookset_context($bookset_ids);

		$demand = array();
		foreach ($lines as $bookset_id => $bookset_lines) {
			$sets = isset($sets_by_bookset[$bookset_id]) ? (int) $sets_by_bookset[$bookset_id] : 0;
			if ($sets <= 0) {
				continue;
			}
			$requirement_id = isset($req_by_bookset[$bookset_id]) ? (int) $req_by_bookset[$bookset_id] : 0;
			foreach ($bookset_lines as $line) {
				$optional = $this->line_is_optional($line['line_is_it'], $line['package_is_it']);
				if ($optional && isset($extras[$requirement_id . ':' . (int) $line['id']])) {
					continue;
				}
				$per_set = (float) $line['quantity'];
				if ($per_set <= 0) {
					continue;
				}
				$type = strtolower(trim((string) $line['product_type']));
				$legacy_id = (int) $line['product_id'];
				$key = $type . ':' . $legacy_id;
				if (!isset($demand[$key])) {
					$label = isset($names[$key]) && $names[$key] !== '' ? $names[$key] : (string) $line['display_name'];
					$demand[$key] = array(
						'product_type' => $type,
						'legacy_id' => $legacy_id,
						'product_name' => $label !== '' ? $label : ('Product #' . $legacy_id),
						'demand' => 0,
						'parts' => array(),
					);
				}
				$ctx = isset($bookset_context[$bookset_id]) ? $bookset_context[$bookset_id] : array();
				$part_qty = $sets * $per_set;
				$demand[$key]['demand'] += $part_qty;
				$demand[$key]['parts'][] = array(
					'bookset_id' => $bookset_id,
					'grade_id' => isset($ctx['grade_id']) ? (int) $ctx['grade_id'] : 0,
					'grade_name' => isset($ctx['grade_name']) ? (string) $ctx['grade_name'] : '',
					'school_id' => isset($ctx['school_id']) ? (int) $ctx['school_id'] : 0,
					'school_name' => isset($ctx['school_name']) ? (string) $ctx['school_name'] : '',
					'bookset_label' => isset($ctx['label']) ? (string) $ctx['label'] : ('Bookset #' . $bookset_id),
					'role' => $this->line_role($line['line_is_it'], $line['package_is_it']),
					'qty' => $part_qty,
				);
			}
		}
		if (empty($demand)) {
			return $empty;
		}

		$products = $this->unified_products_for_demand($vendor_id, $demand);
		$publisher_vendors = $this->publisher_vendor_map($vendor_id);
		$publisher_names = $this->publisher_name_map($vendor_id);
		$suppliers = $this->supplier_name_map($vendor_id);

		$product_ids = array();
		foreach ($products as $product) {
			$product_ids[] = (int) $product['id'];
		}
		$stock = $this->stock_by_product($vendor_id, $product_ids);
		$display_stock = $filters['warehouse_id'] > 0
			? $this->stock_by_product($vendor_id, $product_ids, $filters['warehouse_id'])
			: $stock;
		$open = $this->open_po_by_product($vendor_id, $product_ids);

		$groups = array();
		$unassigned = array();
		$covered = array();
		foreach ($demand as $key => $row) {
			$product = isset($products[$key]) ? $products[$key] : NULL;
			$erp_id = $product ? (int) $product['id'] : 0;
			$supplier_id = 0;
			if ($product) {
				$supplier_id = (int) $product['purchase_vendor_id'];
				if ($supplier_id <= 0 && $row['product_type'] === 'textbook') {
					$publisher_id = (int) $product['brand_id'];
					if ($publisher_id > 0 && isset($publisher_vendors[$publisher_id])) {
						$supplier_id = (int) $publisher_vendors[$publisher_id];
					}
				}
			}
			$on_hand = ($erp_id > 0 && isset($stock[$erp_id])) ? (float) $stock[$erp_id] : 0;
			$open_qty = ($erp_id > 0 && isset($open[$erp_id])) ? (float) $open[$erp_id] : 0;
			$to_order = max(0, round((float) $row['demand'] - $on_hand - $open_qty, 3));
			$line = array(
				'product_id' => $erp_id,
				'product_type' => $row['product_type'],
				'product_name' => $product && $product['product_name'] !== '' ? $product['product_name'] : $row['product_name'],
				'hsn' => $product ? (string) $product['hsn'] : '',
				'gst_percent' => $product ? (float) $product['gst'] : 0,
				'rate' => $product ? (float) $product['cost_price'] : 0,
				'demand' => round((float) $row['demand'], 3),
				'stock' => round($on_hand, 3),
				'open_qty' => round($open_qty, 3),
				'qty' => $to_order,
				'purchase_vendor_id' => $supplier_id,
			);
			if ($to_order <= 0) {
				$covered[] = $line;
				continue;
			}
			if ($erp_id <= 0 || $supplier_id <= 0) {
				$unassigned[] = $line;
				continue;
			}
			if (!isset($groups[$supplier_id])) {
				$groups[$supplier_id] = array(
					'supplier_id' => $supplier_id,
					'supplier_name' => isset($suppliers[$supplier_id]) ? $suppliers[$supplier_id] : ('Vendor #' . $supplier_id),
					'lines' => array(),
				);
			}
			$groups[$supplier_id]['lines'][] = $line;
		}

		$by_name = function ($a, $b) {
			return strcasecmp($a['product_name'], $b['product_name']);
		};
		usort($unassigned, $by_name);
		usort($covered, $by_name);
		usort($groups, function ($a, $b) {
			return strcasecmp($a['supplier_name'], $b['supplier_name']);
		});
		return array(
			'groups' => array_values($groups),
			'unassigned' => $unassigned,
			'covered' => $covered,
			'lines' => $this->filtered_review_lines($demand, $products, $publisher_names, $display_stock, $open, $filters),
			'filter_options' => $this->review_filter_options($demand, $products, $publisher_names, $filters),
			'demand' => $demand,
			'products' => $products,
			'publisher_names' => $publisher_names,
			'display_stock' => $display_stock,
			'open' => $open,
			'filters' => $filters,
		);
	}

	/**
	 * Purchase-list lines split by school. Shared stock and open purchase
	 * quantities are allocated in school-name order so they are not counted twice.
	 */
	public function school_order_lines($vendor_id, $period_key, $filters = array())
	{
		$preview = $this->build_preview($vendor_id, $period_key, $filters);
		if (empty($preview['demand']) || !is_array($preview['demand'])) {
			return array();
		}
		return $this->split_school_order_lines($preview);
	}

	private function split_school_order_lines(array $preview)
	{
		$demand = $preview['demand'];
		$products = isset($preview['products']) && is_array($preview['products']) ? $preview['products'] : array();
		$publisher_names = isset($preview['publisher_names']) && is_array($preview['publisher_names']) ? $preview['publisher_names'] : array();
		$stock = isset($preview['display_stock']) && is_array($preview['display_stock']) ? $preview['display_stock'] : array();
		$open = isset($preview['open']) && is_array($preview['open']) ? $preview['open'] : array();
		$filters = isset($preview['filters']) && is_array($preview['filters']) ? $preview['filters'] : $this->normalize_review_filters(array());
		$labels = $this->review_type_labels();
		$allowed_booksets = array();
		if (!empty($filters['bookset_ids']) && is_array($filters['bookset_ids'])) {
			foreach ($filters['bookset_ids'] as $bookset_id) {
				$bookset_id = (int) $bookset_id;
				if ($bookset_id > 0) {
					$allowed_booksets[$bookset_id] = TRUE;
				}
			}
		}

		$by_product = array();
		foreach ($demand as $key => $row) {
			if ($filters['type'] !== '' && $row['product_type'] !== $filters['type']) {
				continue;
			}
			$product = isset($products[$key]) ? $products[$key] : NULL;
			$publisher_id = ($product && $row['product_type'] === 'textbook') ? (int) $product['brand_id'] : 0;
			if ($filters['publisher_id'] > 0 && $publisher_id !== $filters['publisher_id']) {
				continue;
			}
			foreach ($row['parts'] as $part) {
				if (!empty($allowed_booksets) && !isset($allowed_booksets[(int) $part['bookset_id']])) {
					continue;
				}
				if ($filters['bookset_id'] > 0 && (int) $part['bookset_id'] !== $filters['bookset_id']) {
					continue;
				}
				if ($filters['grade_id'] > 0 && (int) $part['grade_id'] !== $filters['grade_id']) {
					continue;
				}
				$school_id = isset($part['school_id']) ? (int) $part['school_id'] : 0;
				if ($school_id <= 0) {
					continue;
				}
				$part_qty = (float) $part['qty'];
				if ($part_qty <= 0) {
					continue;
				}
				if (!isset($by_product[$key])) {
					$by_product[$key] = array();
				}
				if (!isset($by_product[$key][$school_id])) {
					$by_product[$key][$school_id] = array(
						'school_id' => $school_id,
						'school_name' => isset($part['school_name']) ? (string) $part['school_name'] : '',
						'mandatory_qty' => 0,
						'optional_qty' => 0,
						'demand' => 0,
					);
				}
				$by_product[$key][$school_id]['demand'] += $part_qty;
				if ((isset($part['role']) ? (string) $part['role'] : 'mandatory') === 'optional') {
					$by_product[$key][$school_id]['optional_qty'] += $part_qty;
				} else {
					$by_product[$key][$school_id]['mandatory_qty'] += $part_qty;
				}
			}
		}

		$lines = array();
		foreach ($by_product as $key => $school_rows) {
			$row = $demand[$key];
			$product = isset($products[$key]) ? $products[$key] : NULL;
			$erp_id = $product ? (int) $product['id'] : 0;
			$publisher_id = ($product && $row['product_type'] === 'textbook') ? (int) $product['brand_id'] : 0;
			$on_hand = ($erp_id > 0 && isset($stock[$erp_id])) ? (float) $stock[$erp_id] : 0;
			$open_qty = ($erp_id > 0 && isset($open[$erp_id])) ? (float) $open[$erp_id] : 0;
			$school_rows = array_values($school_rows);
			usort($school_rows, function ($a, $b) {
				$cmp = strcasecmp($a['school_name'], $b['school_name']);
				return $cmp !== 0 ? $cmp : ((int) $a['school_id'] - (int) $b['school_id']);
			});
			$left_stock = $on_hand;
			$left_open = $open_qty;
			foreach ($school_rows as $school_row) {
				$school_demand = round((float) $school_row['demand'], 3);
				$covered = min($left_stock, $school_demand);
				$left_stock = max(0, $left_stock - $covered);
				$after_stock = max(0, $school_demand - $covered);
				$open_used = min($left_open, $after_stock);
				$left_open = max(0, $left_open - $open_used);
				$still = max(0, round($after_stock - $open_used, 3));
				$lines[] = array(
					'line_key' => (int) $school_row['school_id'] . '|' . (string) $key,
					'product_key' => (string) $key,
					'school_id' => (int) $school_row['school_id'],
					'school_name' => (string) $school_row['school_name'],
					'product_id' => $erp_id,
					'product_name' => $product && $product['product_name'] !== '' ? $product['product_name'] : $row['product_name'],
					'product_type' => $row['product_type'],
					'type_label' => isset($labels[$row['product_type']]) ? $labels[$row['product_type']] : ucfirst((string) $row['product_type']),
					'publisher_name' => ($publisher_id > 0 && isset($publisher_names[$publisher_id])) ? $publisher_names[$publisher_id] : '',
					'hsn' => $product ? (string) $product['hsn'] : '',
					'gst_percent' => $product ? (float) $product['gst'] : 0,
					'rate' => $product ? (float) $product['cost_price'] : 0,
					'mandatory_qty' => round((float) $school_row['mandatory_qty'], 3),
					'optional_qty' => round((float) $school_row['optional_qty'], 3),
					'demand' => $school_demand,
					'stock' => round($on_hand, 3),
					'open_qty' => round($open_qty, 3),
					'covered_by_stock' => round($covered, 3),
					'qty' => $still,
				);
			}
		}
		usort($lines, function ($a, $b) {
			$cmp = strcasecmp($a['school_name'], $b['school_name']);
			if ($cmp !== 0) {
				return $cmp;
			}
			if ((int) $a['school_id'] !== (int) $b['school_id']) {
				return (int) $a['school_id'] - (int) $b['school_id'];
			}
			return strcasecmp($a['product_name'], $b['product_name']);
		});
		return $lines;
	}

	private function normalize_review_filters($filters)
	{
		$filters = is_array($filters) ? $filters : array();
		$type = isset($filters['type']) ? strtolower(trim((string) $filters['type'])) : '';
		if (!in_array($type, array('textbook', 'notebook', 'stationery'), TRUE)) {
			$type = '';
		}
		$bookset_ids = array();
		if (!empty($filters['bookset_ids']) && is_array($filters['bookset_ids'])) {
			foreach ($filters['bookset_ids'] as $bookset_id) {
				$bookset_id = (int) $bookset_id;
				if ($bookset_id > 0) {
					$bookset_ids[$bookset_id] = $bookset_id;
				}
			}
		}
		return array(
			'publisher_id' => isset($filters['publisher_id']) ? (int) $filters['publisher_id'] : 0,
			'warehouse_id' => isset($filters['warehouse_id']) ? (int) $filters['warehouse_id'] : 0,
			'grade_id' => isset($filters['grade_id']) ? (int) $filters['grade_id'] : 0,
			'bookset_id' => isset($filters['bookset_id']) ? (int) $filters['bookset_id'] : 0,
			'bookset_ids' => array_values($bookset_ids),
			'sets' => $this->set_overrides_from_post(isset($filters['sets']) ? $filters['sets'] : array()),
			'type' => $type,
		);
	}

	private function bookset_context(array $bookset_ids)
	{
		$map = array();
		$bookset_ids = array_values(array_unique(array_filter(array_map('intval', $bookset_ids))));
		if (empty($bookset_ids)) {
			return $map;
		}
		$this->db->select('bs.id, bs.bookset_name, bs.school_id, bs.grade_id, s.school_name, g.name AS grade_name, b.board_name');
		$this->db->from('erp_booksets bs');
		$this->db->join('erp_schools s', 's.id = bs.school_id', 'left');
		$this->db->join('erp_textbook_grades g', 'g.id = bs.grade_id', 'left');
		$this->db->join('erp_school_boards b', 'b.id = bs.board_id', 'left');
		$this->db->where_in('bs.id', $bookset_ids);
		foreach ($this->db->get()->result_array() as $row) {
			$school = trim((string) $row['school_name']);
			$grade = trim((string) $row['grade_name']);
			$board = trim((string) $row['board_name']);
			$name = trim((string) $row['bookset_name']);
			if ($name !== '') {
				$label = $name;
			} else {
				$bits = array();
				if ($school !== '') {
					$bits[] = $school;
				}
				if ($board !== '') {
					$bits[] = $board;
				}
				$label = implode(' · ', $bits);
			}
			if ($label === '') {
				$label = 'Bookset #' . (int) $row['id'];
			}
			$map[(int) $row['id']] = array(
				'grade_id' => (int) $row['grade_id'],
				'grade_name' => $grade,
				'school_id' => isset($row['school_id']) ? (int) $row['school_id'] : 0,
				'school_name' => $school,
				'label' => $label,
			);
		}
		return $map;
	}

	private function publisher_name_map($vendor_id)
	{
		$map = array();
		if (!$this->db->table_exists('erp_textbook_publishers')) {
			return $map;
		}
		$rows = $this->db->select('id, name')->from('erp_textbook_publishers')
			->where('vendor_id', (int) $vendor_id)->get()->result_array();
		foreach ($rows as $row) {
			$map[(int) $row['id']] = (string) $row['name'];
		}
		return $map;
	}

	private function review_type_labels()
	{
		return array(
			'textbook' => 'Textbook',
			'notebook' => 'Notebook',
			'stationery' => 'Stationery',
		);
	}

	private function review_filter_options(array $demand, array $products, array $publisher_names, array $filters = array())
	{
		$publishers = array();
		$grades = array();
		$booksets = array();
		$types = array();
		$labels = $this->review_type_labels();
		$allowed_booksets = array();
		if (!empty($filters['bookset_ids']) && is_array($filters['bookset_ids'])) {
			foreach ($filters['bookset_ids'] as $bookset_id) {
				$bookset_id = (int) $bookset_id;
				if ($bookset_id > 0) {
					$allowed_booksets[$bookset_id] = TRUE;
				}
			}
		}
		foreach ($demand as $key => $row) {
			$matched = FALSE;
			foreach ($row['parts'] as $part) {
				if (!empty($allowed_booksets) && !isset($allowed_booksets[(int) $part['bookset_id']])) {
					continue;
				}
				$matched = TRUE;
				if ((int) $part['grade_id'] > 0) {
					$grades[(int) $part['grade_id']] = $part['grade_name'] !== '' ? $part['grade_name'] : ('Grade #' . (int) $part['grade_id']);
				}
				$booksets[(int) $part['bookset_id']] = (string) $part['bookset_label'];
			}
			if (!$matched) {
				continue;
			}
			$type = (string) $row['product_type'];
			if (isset($labels[$type])) {
				$types[$type] = $labels[$type];
			}
			$product = isset($products[$key]) ? $products[$key] : NULL;
			$publisher_id = ($product && $type === 'textbook') ? (int) $product['brand_id'] : 0;
			if ($publisher_id > 0) {
				$publishers[$publisher_id] = isset($publisher_names[$publisher_id]) ? $publisher_names[$publisher_id] : ('Publisher #' . $publisher_id);
			}
		}
		asort($publishers, SORT_NATURAL | SORT_FLAG_CASE);
		asort($grades, SORT_NATURAL | SORT_FLAG_CASE);
		asort($booksets, SORT_NATURAL | SORT_FLAG_CASE);
		asort($types, SORT_NATURAL | SORT_FLAG_CASE);
		return array(
			'publishers' => $publishers,
			'grades' => $grades,
			'booksets' => $booksets,
			'types' => $types,
		);
	}

	private function filtered_review_lines(array $demand, array $products, array $publisher_names, array $stock, array $open, array $filters)
	{
		$lines = array();
		$labels = $this->review_type_labels();
		$allowed_booksets = array();
		if (!empty($filters['bookset_ids']) && is_array($filters['bookset_ids'])) {
			foreach ($filters['bookset_ids'] as $bookset_id) {
				$bookset_id = (int) $bookset_id;
				if ($bookset_id > 0) {
					$allowed_booksets[$bookset_id] = TRUE;
				}
			}
		}
		foreach ($demand as $key => $row) {
			if ($filters['type'] !== '' && $row['product_type'] !== $filters['type']) {
				continue;
			}
			$product = isset($products[$key]) ? $products[$key] : NULL;
			$publisher_id = ($product && $row['product_type'] === 'textbook') ? (int) $product['brand_id'] : 0;
			if ($filters['publisher_id'] > 0 && $publisher_id !== $filters['publisher_id']) {
				continue;
			}
			$qty = 0;
			$mandatory_qty = 0;
			$optional_qty = 0;
			$grades = array();
			$booksets = array();
			foreach ($row['parts'] as $part) {
				if (!empty($allowed_booksets) && !isset($allowed_booksets[(int) $part['bookset_id']])) {
					continue;
				}
				if ($filters['bookset_id'] > 0 && (int) $part['bookset_id'] !== $filters['bookset_id']) {
					continue;
				}
				if ($filters['grade_id'] > 0 && (int) $part['grade_id'] !== $filters['grade_id']) {
					continue;
				}
				$part_qty = (float) $part['qty'];
				$qty += $part_qty;
				if ((isset($part['role']) ? (string) $part['role'] : 'mandatory') === 'optional') {
					$optional_qty += $part_qty;
				} else {
					$mandatory_qty += $part_qty;
				}
				if ($part['grade_name'] !== '') {
					$grades[$part['grade_name']] = $part['grade_name'];
				}
				if ($part['bookset_label'] !== '') {
					$booksets[$part['bookset_label']] = $part['bookset_label'];
				}
			}
			if ($qty <= 0) {
				continue;
			}
			$erp_id = $product ? (int) $product['id'] : 0;
			$on_hand = ($erp_id > 0 && isset($stock[$erp_id])) ? (float) $stock[$erp_id] : 0;
			$open_qty = ($erp_id > 0 && isset($open[$erp_id])) ? (float) $open[$erp_id] : 0;
			$lines[] = array(
				'line_key' => (string) $key,
				'product_id' => $erp_id,
				'product_name' => $product && $product['product_name'] !== '' ? $product['product_name'] : $row['product_name'],
				'product_type' => $row['product_type'],
				'type_label' => isset($labels[$row['product_type']]) ? $labels[$row['product_type']] : ucfirst((string) $row['product_type']),
				'publisher_name' => ($publisher_id > 0 && isset($publisher_names[$publisher_id])) ? $publisher_names[$publisher_id] : '',
				'hsn' => $product ? (string) $product['hsn'] : '',
				'gst_percent' => $product ? (float) $product['gst'] : 0,
				'rate' => $product ? (float) $product['cost_price'] : 0,
				'grade_name' => implode(', ', array_values($grades)),
				'bookset_label' => implode(', ', array_values($booksets)),
				'mandatory_qty' => round($mandatory_qty, 3),
				'optional_qty' => round($optional_qty, 3),
				'demand' => round($qty, 3),
				'stock' => round($on_hand, 3),
				'covered_by_stock' => round(min($on_hand, $qty), 3),
				'qty' => max(0, round($qty - $on_hand - $open_qty, 3)),
			);
		}
		usort($lines, function ($a, $b) {
			return strcasecmp($a['product_name'], $b['product_name']);
		});
		return $lines;
	}

	private function apply_bookset_filters($vendor_id, $period_key, $filters)
	{
		$this->db->from('erp_booksets bs');
		$this->db->join('erp_schools s', 's.id = bs.school_id', 'left');
		$this->db->join('erp_school_boards b', 'b.id = bs.board_id', 'left');
		$this->db->join('erp_textbook_grades g', 'g.id = bs.grade_id', 'left');
		$this->db->join('erp_bookset_requirements r', 'r.bookset_id = bs.id', 'left');
		$this->db->where('bs.vendor_id', (int) $vendor_id);
		if (function_exists('catalog_not_deleted')) {
			catalog_not_deleted('erp_booksets', 'bs');
		}
		if ($this->db->field_exists('accounting_period', 'erp_booksets')) {
			$this->db->where('bs.accounting_period', $period_key);
		}
		$school_ids = $this->filter_school_ids($filters);
		if (!empty($school_ids)) {
			if (count($school_ids) === 1) {
				$this->db->where('bs.school_id', $school_ids[0]);
			} else {
				$this->db->where_in('bs.school_id', $school_ids);
			}
		}
		if (!empty($filters['board_id'])) {
			$this->db->where('bs.board_id', (int) $filters['board_id']);
		}
		if (!empty($filters['grade_id'])) {
			$this->db->where('bs.grade_id', (int) $filters['grade_id']);
		}
		if (!empty($filters['search'])) {
			$q = trim((string) $filters['search']);
			$this->db->group_start();
			$this->db->like('bs.bookset_name', $q);
			$this->db->or_like('s.school_name', $q);
			$this->db->or_like('g.name', $q);
			$this->db->group_end();
		}
		if ($this->db->table_exists('erp_bookset_packages') && $this->db->table_exists('erp_bookset_package_products')) {
			$this->db->where(
				"EXISTS (SELECT 1 FROM erp_bookset_packages bp_has INNER JOIN erp_bookset_package_products bpp_has ON bpp_has.package_id = bp_has.id WHERE bp_has.bookset_id = bs.id AND bpp_has.status = 'active' AND bpp_has.product_id > 0)",
				NULL,
				FALSE
			);
		}
		if ($this->db->field_exists('included', 'erp_bookset_requirements')) {
			if (isset($filters['list']) && $filters['list'] === 'excluded') {
				$this->db->where('r.included', 0);
			} else {
				$this->db->group_start();
				$this->db->where('r.included IS NULL', NULL, FALSE);
				$this->db->or_where('r.included', 1);
				$this->db->group_end();
			}
		}
	}

	private function bookset_in_period($vendor_id, $period_key, $bookset_id)
	{
		$this->db->from('erp_booksets');
		$this->db->where('id', (int) $bookset_id);
		$this->db->where('vendor_id', (int) $vendor_id);
		if ($this->db->field_exists('accounting_period', 'erp_booksets')) {
			$this->db->where('accounting_period', $period_key);
		}
		return (int) $this->db->count_all_results() > 0;
	}

	private function lines_for_booksets(array $bookset_ids)
	{
		$grouped = array();
		$bookset_ids = array_values(array_unique(array_filter(array_map('intval', $bookset_ids))));
		if (empty($bookset_ids) || !$this->db->table_exists('erp_bookset_package_products')) {
			return $grouped;
		}
		$category_sql = $this->db->field_exists('category', 'erp_bookset_packages') ? ', bp.category' : '';
		$this->db->select('bpp.id, bpp.package_id, bpp.product_type, bpp.product_id, bpp.display_name, bpp.quantity, bpp.is_it AS line_is_it, bpp.status, bp.bookset_id, bp.package_name, bp.is_it AS package_is_it' . $category_sql);
		$this->db->from('erp_bookset_package_products bpp');
		$this->db->join('erp_bookset_packages bp', 'bp.id = bpp.package_id', 'inner');
		$this->db->where_in('bp.bookset_id', $bookset_ids);
		$this->db->where('bpp.status', 'active');
		$this->db->order_by('bp.bookset_id', 'ASC');
		$this->db->order_by('bp.id', 'ASC');
		$this->db->order_by('bpp.id', 'ASC');
		$known_types = array('textbook' => TRUE, 'notebook' => TRUE, 'stationery' => TRUE);
		foreach ($this->db->get()->result_array() as $line) {
			$type = strtolower(trim((string) $line['product_type']));
			if (!isset($known_types[$type])) {
				$category = strtolower(trim((string) (isset($line['category']) ? $line['category'] : '')));
				if (isset($known_types[$category])) {
					$line['product_type'] = $category;
				}
			}
			$grouped[(int) $line['bookset_id']][] = $line;
		}
		return $grouped;
	}

	private function flatten_lines(array $grouped)
	{
		$flat = array();
		foreach ($grouped as $lines) {
			foreach ($lines as $line) {
				$flat[] = $line;
			}
		}
		return $flat;
	}

	private function optional_line_ids($bookset_id)
	{
		$allowed = array();
		$lines = $this->lines_for_booksets(array((int) $bookset_id));
		if (empty($lines[(int) $bookset_id])) {
			return $allowed;
		}
		foreach ($lines[(int) $bookset_id] as $line) {
			if ($this->line_is_optional($line['line_is_it'], $line['package_is_it'])) {
				$allowed[(int) $line['id']] = TRUE;
			}
		}
		return $allowed;
	}

	private function extras_for_requirements(array $requirement_ids)
	{
		$map = array();
		$requirement_ids = array_values(array_unique(array_filter(array_map('intval', $requirement_ids))));
		if (empty($requirement_ids) || !$this->db->table_exists('erp_bookset_requirement_extras')) {
			return $map;
		}
		$rows = $this->db->select('requirement_id, package_product_id')
			->from('erp_bookset_requirement_extras')
			->where_in('requirement_id', $requirement_ids)
			->get()->result_array();
		foreach ($rows as $row) {
			$map[(int) $row['requirement_id'] . ':' . (int) $row['package_product_id']] = TRUE;
		}
		return $map;
	}

	private function line_is_optional($line_flag, $package_flag)
	{
		return $this->line_role($line_flag, $package_flag) === 'optional';
	}

	private function line_role($line_flag, $package_flag)
	{
		$line = strtolower(trim((string) $line_flag));
		$package = strtolower(trim((string) $package_flag));
		if ($line === 'optional' || $package === 'optional') {
			return 'optional';
		}
		if ($line === 'mandatory+optional' || $package === 'mandatory+optional') {
			return 'mandatory+optional';
		}
		return 'mandatory';
	}

	private function legacy_product_names(array $lines)
	{
		$names = array();
		$textbooks = array();
		$notebooks = array();
		$stationery = array();
		foreach ($lines as $line) {
			$type = strtolower(trim((string) $line['product_type']));
			$id = (int) $line['product_id'];
			if ($id <= 0) {
				continue;
			}
			if ($type === 'textbook') {
				$textbooks[$id] = $id;
			} elseif ($type === 'notebook') {
				$notebooks[$id] = $id;
			} elseif ($type === 'stationery') {
				$stationery[$id] = $id;
			}
		}
		$this->fill_names($names, 'textbook', 'erp_textbooks', $textbooks);
		$this->fill_names($names, 'notebook', 'erp_notebooks', $notebooks);
		$this->fill_names($names, 'stationery', 'erp_stationery', $stationery);
		return $names;
	}

	private function fill_names(array &$names, $type, $table, array $ids)
	{
		if (empty($ids) || !$this->db->table_exists($table)) {
			return;
		}
		$rows = $this->db->select('id, product_name')->from($table)->where_in('id', array_values($ids))->get()->result_array();
		foreach ($rows as $row) {
			$names[$type . ':' . (int) $row['id']] = (string) $row['product_name'];
		}
	}

	private function unified_products_for_demand($vendor_id, array $demand)
	{
		$map = array();
		if (!$this->db->table_exists('erp_products')) {
			return $map;
		}
		$legacy_ids = array();
		foreach ($demand as $row) {
			if ((int) $row['legacy_id'] > 0) {
				$legacy_ids[] = (int) $row['legacy_id'];
			}
		}
		$legacy_ids = array_values(array_unique($legacy_ids));
		if (empty($legacy_ids)) {
			return $map;
		}
		$table_by_type = array(
			'textbook' => 'erp_textbooks',
			'notebook' => 'erp_notebooks',
			'stationery' => 'erp_stationery',
		);
		$this->db->select('id, legacy_table, legacy_id, type, product_name, hsn, gst, cost_price, purchase_vendor_id, brand_id');
		$this->db->from('erp_products');
		$this->db->where('vendor_id', (int) $vendor_id);
		$this->db->where_in('legacy_table', array_values($table_by_type));
		$this->db->where_in('legacy_id', $legacy_ids);
		foreach ($this->db->get()->result_array() as $row) {
			$type = strtolower((string) $row['type']);
			if (!isset($table_by_type[$type]) || $table_by_type[$type] !== $row['legacy_table']) {
				continue;
			}
			$map[$type . ':' . (int) $row['legacy_id']] = $row;
		}
		return $map;
	}

	private function publisher_vendor_map($vendor_id)
	{
		$map = array();
		if (!$this->db->table_exists('erp_textbook_publishers') || !$this->db->field_exists('purchase_vendor_id', 'erp_textbook_publishers')) {
			return $map;
		}
		$rows = $this->db->select('id, purchase_vendor_id')->from('erp_textbook_publishers')
			->where('vendor_id', (int) $vendor_id)->get()->result_array();
		foreach ($rows as $row) {
			if ((int) $row['purchase_vendor_id'] > 0) {
				$map[(int) $row['id']] = (int) $row['purchase_vendor_id'];
			}
		}
		return $map;
	}

	private function supplier_name_map($vendor_id)
	{
		$map = array();
		if (!$this->db->table_exists('erp_purchase_vendors')) {
			return $map;
		}
		$rows = $this->db->select('id, vendor_name')->from('erp_purchase_vendors')
			->where('vendor_id', (int) $vendor_id)->get()->result_array();
		foreach ($rows as $row) {
			$map[(int) $row['id']] = (string) $row['vendor_name'];
		}
		return $map;
	}

	private function stock_by_product($vendor_id, array $product_ids, $warehouse_id = 0)
	{
		$map = array();
		$product_ids = array_values(array_unique(array_filter(array_map('intval', $product_ids))));
		if (empty($product_ids) || !$this->db->table_exists('inventory_stock_snapshot')) {
			return $map;
		}
		$location_ids = $this->vendor_location_ids($vendor_id, $warehouse_id);
		if ((int) $warehouse_id > 0 && empty($location_ids)) {
			return $map;
		}
		$this->db->select('item_ref_id, SUM(qty_available) AS qty', FALSE);
		$this->db->from('inventory_stock_snapshot');
		$this->db->where('item_type', 'book');
		$this->db->where_in('item_ref_id', $product_ids);
		if (!empty($location_ids)) {
			$this->db->where_in('location_id', $location_ids);
		}
		$this->db->group_by('item_ref_id');
		foreach ($this->db->get()->result_array() as $row) {
			$map[(int) $row['item_ref_id']] = (float) $row['qty'];
		}
		return $map;
	}

	private function vendor_location_ids($vendor_id, $warehouse_id = 0)
	{
		$ids = array();
		if (!$this->db->table_exists('inventory_locations') || !$this->db->table_exists('erp_purchase_warehouses')) {
			return $ids;
		}
		$this->db->select('l.id');
		$this->db->from('inventory_locations l');
		$this->db->join('erp_purchase_warehouses w', "w.id = l.location_ref_id AND l.location_type = 'warehouse'", 'inner', FALSE);
		$this->db->where('w.vendor_id', (int) $vendor_id);
		if ((int) $warehouse_id > 0) {
			$this->db->where('w.id', (int) $warehouse_id);
		}
		$rows = $this->db->get()->result_array();
		foreach ($rows as $row) {
			$ids[] = (int) $row['id'];
		}
		return $ids;
	}

	private function open_po_by_product($vendor_id, array $product_ids)
	{
		$map = array();
		$product_ids = array_values(array_unique(array_filter(array_map('intval', $product_ids))));
		if (empty($product_ids) || !$this->db->table_exists('erp_purchase_order_items') || !$this->db->table_exists('erp_purchase_orders')) {
			return $map;
		}
		$this->db->select('i.id, i.product_id, i.qty');
		$this->db->from('erp_purchase_order_items i');
		$this->db->join('erp_purchase_orders o', 'o.id = i.po_id', 'inner');
		$this->db->where('o.vendor_id', (int) $vendor_id);
		$this->db->where_in('o.status', array('pending', 'partial'));
		$this->db->where_in('i.product_id', $product_ids);
		$items = $this->db->get()->result_array();
		if (empty($items)) {
			return $map;
		}
		$item_ids = array();
		foreach ($items as $item) {
			$item_ids[] = (int) $item['id'];
		}
		$received = array();
		if ($this->db->table_exists('erp_purchase_receipt_items')) {
			$this->db->select('po_item_id, SUM(receive_qty) AS qty_received', FALSE);
			$this->db->from('erp_purchase_receipt_items');
			$this->db->where_in('po_item_id', $item_ids);
			$this->db->group_by('po_item_id');
			foreach ($this->db->get()->result_array() as $row) {
				$received[(int) $row['po_item_id']] = (float) $row['qty_received'];
			}
		}
		foreach ($items as $item) {
			$pid = (int) $item['product_id'];
			$pending = max(0, (float) $item['qty'] - (isset($received[(int) $item['id']]) ? $received[(int) $item['id']] : 0));
			if (!isset($map[$pid])) {
				$map[$pid] = 0;
			}
			$map[$pid] += $pending;
		}
		return $map;
	}
}
