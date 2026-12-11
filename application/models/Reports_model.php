<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Reports Model
 *
 * Handles report queries for vendor dashboard - sales, orders by school,
 * location, delivery performance, etc. Based on tbl_order_details structure.
 *
 * @package     ERP
 * @subpackage  Models
 * @category    Models
 */
class Reports_model extends CI_Model
{
    /** Payment status filter for valid orders */
    protected $payment_filter = "(d.payment_status IN ('success','cod','payment_at_school') OR d.payment_method IN ('cod','payment_at_school'))";

    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Build base date filter for order queries
     */
    protected function _date_filter($from, $to)
    {
        if (empty($from) || empty($to)) {
            return '';
        }
        $from = $this->db->escape_str($from);
        $to = $this->db->escape_str($to);
        return " AND (DATE(d.order_date) BETWEEN '{$from}' AND '{$to}')";
    }

    /**
     * Build base where clause for valid paid orders (exclude cancelled)
     */
    protected function _base_where($date_filter = '')
    {
        return "d.id <> '' AND {$this->payment_filter} AND (d.order_status IS NULL OR d.order_status != '5') {$date_filter}";
    }

    /**
     * Sales summary report - total revenue, order count, average order value
     */
    public function get_sales_summary($from = null, $to = null, $filters = array())
    {
        $date_filter = $this->_date_filter($from, $to);
        $extra = $this->_build_filters($filters);
        $where = $this->_base_where($date_filter) . $extra;

        $sql = "SELECT
            COUNT(DISTINCT d.id) as order_count,
            COALESCE(SUM(d.payable_amt), 0) as total_revenue,
            COALESCE(AVG(d.payable_amt), 0) as avg_order_value
            FROM tbl_order_details d
            INNER JOIN tbl_order_items oi ON oi.order_id = d.id
            WHERE {$where}";
        $q = $this->db->query($sql);
        return $q->row_array();
    }

    /**
     * Orders by school (for bookset vendors)
     */
    public function get_orders_by_school($from = null, $to = null, $filters = array())
    {
        $date_filter = $this->_date_filter($from, $to);
        $extra = $this->_build_filters($filters);
        $where = $this->_base_where($date_filter) . $extra;

        $school_filter = " AND oi.school_id IS NOT NULL AND oi.school_id > 0 AND oi.order_type = 'bookset'";

        $sql = "SELECT
            oi.school_id,
            s.school_name,
            COUNT(DISTINCT d.id) as order_count,
            COALESCE(SUM(d.payable_amt), 0) as total_revenue
            FROM tbl_order_details d
            INNER JOIN tbl_order_items oi ON oi.order_id = d.id
            LEFT JOIN erp_schools s ON s.id = oi.school_id
            WHERE {$where} {$school_filter}
            GROUP BY oi.school_id, s.school_name
            ORDER BY order_count DESC, total_revenue DESC";
        $q = $this->db->query($sql);
        return $q->result_array();
    }

    /**
     * Orders by location (city/state from tbl_order_address or tbl_order_details)
     */
    public function get_orders_by_location($from = null, $to = null, $filters = array(), $group_by = 'state')
    {
        $date_filter = $this->_date_filter($from, $to);
        $extra = $this->_build_filters($filters);
        $where = $this->_base_where($date_filter) . $extra;

        $loc_col = ($group_by === 'city') ? 'COALESCE(oa.city, d.del_city, "Unknown")' : 'COALESCE(oa.state, d.del_state, "Unknown")';
        $loc_alias = ($group_by === 'city') ? 'location_name' : 'location_name';

        $sql = "SELECT
            {$loc_col} as {$loc_alias},
            COUNT(DISTINCT d.id) as order_count,
            COALESCE(SUM(d.payable_amt), 0) as total_revenue
            FROM tbl_order_details d
            INNER JOIN tbl_order_items oi ON oi.order_id = d.id
            LEFT JOIN tbl_order_address oa ON oa.order_id = d.id
            WHERE {$where}
            GROUP BY {$loc_col}
            ORDER BY order_count DESC, total_revenue DESC";
        $q = $this->db->query($sql);
        return $q->result_array();
    }

    /**
     * Delivery / Courier performance report
     * Groups by courier type: manual (erp_master_courier), shiprocket, SELF, 3rd_party
     */
    public function get_delivery_performance($from = null, $to = null, $filters = array())
    {
        $date_filter = $this->_date_filter($from, $to);
        $extra = $this->_build_filters($filters);
        $where = $this->_base_where($date_filter) . $extra;

        $has_erp_courier = $this->db->field_exists('erp_courier_id', 'tbl_order_details');
        $has_third_party = $this->db->field_exists('third_party_provider', 'tbl_order_details');

        $manual_then = $has_erp_courier
            ? "WHEN d.courier = 'manual' AND d.erp_courier_id IS NOT NULL THEN COALESCE(c.courier_name, 'Manual') WHEN d.courier = 'manual' THEN 'Manual (Unassigned)'"
            : "WHEN d.courier = 'manual' THEN 'Manual'";
        $third_party_then = $has_third_party
            ? "WHEN d.courier = '3rd_party' THEN COALESCE(d.third_party_provider, '3rd Party')"
            : "";

        $courier_select = "CASE
            {$manual_then}
            WHEN d.courier = 'shiprocket' THEN 'Shiprocket'
            WHEN d.courier = 'SELF' THEN 'Self Delivery'
            {$third_party_then}
            WHEN d.courier IS NULL OR d.courier = '' THEN 'Not Assigned'
            ELSE COALESCE(d.courier, 'Unknown')
        END";

        $erp_courier_join = $has_erp_courier
            ? "LEFT JOIN erp_master_courier c ON c.id = d.erp_courier_id"
            : "";

        $sql = "SELECT
            {$courier_select} as courier_name,
            COUNT(DISTINCT d.id) as order_count,
            COALESCE(SUM(d.payable_amt), 0) as total_revenue,
            SUM(CASE WHEN d.order_status = '4' THEN 1 ELSE 0 END) as delivered_count,
            SUM(CASE WHEN d.order_status = '7' THEN 1 ELSE 0 END) as return_count
            FROM tbl_order_details d
            INNER JOIN tbl_order_items oi ON oi.order_id = d.id
            {$erp_courier_join}
            WHERE {$where}
            GROUP BY 1
            ORDER BY order_count DESC";
        $q = $this->db->query($sql);
        return $q->result_array();
    }

    /**
     * Orders by order type (bookset, individual, uniform)
     */
    public function get_orders_by_type($from = null, $to = null, $filters = array())
    {
        $date_filter = $this->_date_filter($from, $to);
        $extra = $this->_build_filters($filters);
        $where = $this->_base_where($date_filter) . $extra;

        $type_col = $this->db->field_exists('type_order', 'tbl_order_details')
            ? "COALESCE(d.type_order, oi.order_type, 'individual')"
            : "COALESCE(oi.order_type, 'individual')";

        $sql = "SELECT
            {$type_col} as order_type,
            COUNT(DISTINCT d.id) as order_count,
            COALESCE(SUM(d.payable_amt), 0) as total_revenue
            FROM tbl_order_details d
            INNER JOIN tbl_order_items oi ON oi.order_id = d.id
            WHERE {$where}
            GROUP BY order_type
            ORDER BY order_count DESC";
        $q = $this->db->query($sql);
        return $q->result_array();
    }

    /**
     * GST Report - detailed breakdown of tax by invoice
     */
    public function get_gst_report($from = null, $to = null, $filters = array())
    {
        $date_filter = $this->_date_filter($from, $to);
        $extra = $this->_build_filters($filters);
        $where = $this->_base_where($date_filter) . $extra;

        // 1. Get vendor details (including GSTIN and address)
        $vendor_state = 'Maharashtra'; // Default fallback
        if ($this->db->table_exists('erp_clients')) {
            $this->db->select('gstin, address');
            $this->db->from('erp_clients');
            $this->db->limit(1);
            $client = $this->db->get()->row();
            if ($client) {
                $gstin = trim($client->gstin);
                $state_code = substr($gstin, 0, 2);
                
                $state_map = array(
                    "01" => "Jammu & Kashmir", "02" => "Himachal Pradesh", "03" => "Punjab", "04" => "Chandigarh",
                    "05" => "Uttarakhand", "06" => "Haryana", "07" => "Delhi", "08" => "Rajasthan",
                    "09" => "Uttar Pradesh", "10" => "Bihar", "11" => "Sikkim", "12" => "Arunachal Pradesh",
                    "13" => "Nagaland", "14" => "Manipur", "15" => "Mizoram", "16" => "Tripura",
                    "17" => "Meghalaya", "18" => "Assam", "19" => "West Bengal", "20" => "Jharkhand",
                    "21" => "Odisha", "22" => "Chhattisgarh", "23" => "Madhya Pradesh", "24" => "Gujarat",
                    "26" => "Dadra & Nagar Haveli & Daman & Diu", "27" => "Maharashtra", "28" => "Andhra Pradesh",
                    "29" => "Karnataka", "30" => "Goa", "31" => "Lakshadweep", "32" => "Kerala",
                    "33" => "Tamil Nadu", "34" => "Puducherry", "35" => "Andaman & Nicobar Islands",
                    "36" => "Telangana", "37" => "Andhra Pradesh", "38" => "Ladakh"
                );
                
                if (isset($state_map[$state_code])) {
                    $vendor_state = $state_map[$state_code];
                } else {
                    if (stripos($client->address, 'Maharashtra') !== false) {
                        $vendor_state = 'Maharashtra';
                    }
                }
            }
        }

        // 2. Fetch all orders and items
        $sql = "SELECT 
                    d.id as order_id,
                    d.order_unique_id,
                    d.invoice_no,
                    d.order_date,
                    d.user_name as customer_name,
                    COALESCE(oa.billing_state, oa.state, d.del_state) as shipping_state,
                    oi.order_type,
                    oi.hsn as item_hsn,
                    oi.product_gst as item_tax_rate,
                    oi.excl_price_total as item_taxable_value,
                    oi.total_gst_amt as item_total_tax,
                    oi.total_price as item_total_amount,
                    oi.product_qty,
                    oi.package_id,
                    oi.bookset_packages_json
                FROM tbl_order_details d
                INNER JOIN tbl_order_items oi ON oi.order_id = d.id
                LEFT JOIN tbl_order_address oa ON oa.order_id = d.id
                WHERE {$where}
                ORDER BY d.order_date DESC, d.invoice_no DESC";

        $q = $this->db->query($sql);
        $orders_items = $q->result_array();

        $order_ids = array();
        foreach ($orders_items as $item) {
            $order_ids[] = $item['order_id'];
        }

        // 3. Fetch all tbl_package_gst_summary for exact tax mapping
        $pgs_data = array();
        if (!empty($order_ids) && $this->db->table_exists('tbl_package_gst_summary')) {
            $this->db->select('order_id, package_id, gst_amt');
            $this->db->from('tbl_package_gst_summary');
            $this->db->where_in('order_id', array_unique($order_ids));
            $res_pgs = $this->db->get()->result_array();
            foreach ($res_pgs as $row_pgs) {
                $pgs_data[$row_pgs['order_id']][$row_pgs['package_id']] = (float)$row_pgs['gst_amt'];
            }
        }

        // 4. Generate report rows
        $gst_report = array();
        foreach ($orders_items as $item) {
            $order_id = $item['order_id'];
            $shipping_state = trim($item['shipping_state']);
            
            // Determine intra-state or inter-state
            $is_intra = true;
            if (!empty($shipping_state)) {
                $is_intra = (strcasecmp($shipping_state, $vendor_state) === 0);
            }
            
            if ($item['order_type'] !== 'bookset') {
                // Non-bookset items (individual, uniform, etc.)
                $taxable_value = (float)$item['item_taxable_value'];
                $total_tax = (float)$item['item_total_tax'];
                $total_amount = (float)$item['item_total_amount'];
                $tax_rate = (float)$item['item_tax_rate'];
                
                $cgst = 0; $sgst = 0; $igst = 0;
                if ($is_intra) {
                    $cgst = $total_tax / 2;
                    $sgst = $total_tax / 2;
                } else {
                    $igst = $total_tax;
                }
                
                $gst_report[] = array(
                    'order_id' => $item['order_id'],
                    'order_unique_id' => $item['order_unique_id'],
                    'order_date' => $item['order_date'],
                    'invoice_no' => $item['invoice_no'],
                    'customer_name' => $item['customer_name'],
                    'shipping_state' => $shipping_state,
                    'hsn' => $item['item_hsn'],
                    'tax_rate' => $tax_rate,
                    'taxable_value' => $taxable_value,
                    'cgst_amt' => $cgst,
                    'sgst_amt' => $sgst,
                    'igst_amt' => $igst,
                    'total_tax' => $total_tax,
                    'total_amount' => $total_amount
                );
            } else {
                // Bookset items - decode json packages
                $packages = array();
                if (!empty($item['bookset_packages_json'])) {
                    $json = json_decode($item['bookset_packages_json'], true);
                    if (isset($json['packages'])) {
                        $packages = $json['packages'];
                    }
                }
                
                $selected_pkg_ids = array_filter(explode(',', $item['package_id']));
                
                if (!empty($packages) && !empty($selected_pkg_ids)) {
                    foreach ($packages as $pkg) {
                        $pkg_id = $pkg['package_id'];
                        // Only process selected packages
                        if (in_array($pkg_id, $selected_pkg_ids)) {
                            $qty = (int)$item['product_qty'];
                            $unit_price = 0;
                            if (isset($pkg['package_offer_price']) && (float)$pkg['package_offer_price'] > 0) {
                                $unit_price = (float)$pkg['package_offer_price'];
                            } elseif (isset($pkg['package_price'])) {
                                $unit_price = (float)$pkg['package_price'];
                            }
                            $taxable_value = $unit_price * $qty;
                            $tax_rate = isset($pkg['gst'])
                                ? (float)$pkg['gst']
                                : (isset($item['item_tax_rate']) ? (float)$item['item_tax_rate'] : 0);
                            
                            // Look up precise tax in pgs_data
                            if (isset($pgs_data[$order_id][$pkg_id])) {
                                $total_tax = $pgs_data[$order_id][$pkg_id] * $qty;
                            } else {
                                $total_tax = ($taxable_value * $tax_rate) / 100;
                            }
                            
                            $total_amount = $taxable_value + $total_tax;
                            
                            $cgst = 0; $sgst = 0; $igst = 0;
                            if ($is_intra) {
                                $cgst = $total_tax / 2;
                                $sgst = $total_tax / 2;
                            } else {
                                $igst = $total_tax;
                            }
                            
                            $gst_report[] = array(
                                'order_id' => $item['order_id'],
                                'order_unique_id' => $item['order_unique_id'],
                                'order_date' => $item['order_date'],
                                'invoice_no' => $item['invoice_no'],
                                'customer_name' => $item['customer_name'],
                                'shipping_state' => $shipping_state,
                                'hsn' => isset($pkg['hsn']) ? $pkg['hsn'] : '',
                                'tax_rate' => $tax_rate,
                                'taxable_value' => $taxable_value,
                                'cgst_amt' => $cgst,
                                'sgst_amt' => $sgst,
                                'igst_amt' => $igst,
                                'total_tax' => $total_tax,
                                'total_amount' => $total_amount
                            );
                        }
                    }
                } else {
                    // Fallback if no packages JSON
                    $taxable_value = (float)$item['item_taxable_value'];
                    $total_tax = (float)$item['item_total_tax'];
                    $total_amount = (float)$item['item_total_amount'];
                    $tax_rate = (float)$item['item_tax_rate'];
                    
                    $cgst = 0; $sgst = 0; $igst = 0;
                    if ($is_intra) {
                        $cgst = $total_tax / 2;
                        $sgst = $total_tax / 2;
                    } else {
                        $igst = $total_tax;
                    }
                    
                    $gst_report[] = array(
                        'order_id' => $item['order_id'],
                        'order_unique_id' => $item['order_unique_id'],
                        'order_date' => $item['order_date'],
                        'invoice_no' => $item['invoice_no'],
                        'customer_name' => $item['customer_name'],
                        'shipping_state' => $shipping_state,
                        'hsn' => $item['item_hsn'],
                        'tax_rate' => $tax_rate,
                        'taxable_value' => $taxable_value,
                        'cgst_amt' => $cgst,
                        'sgst_amt' => $sgst,
                        'igst_amt' => $igst,
                        'total_tax' => $total_tax,
                        'total_amount' => $total_amount
                    );
                }
            }
        }

        return $gst_report;
    }

    /**
     * Daily/Weekly/Monthly sales trend
     * Returns ALL dates/months in range (0 for periods with no orders)
     * Uses daily when range <= 30 days, monthly when > 30 days
     * Respects filters (school, state, city, order_type)
     * Returns empty array when filtered orders are 0 (no zero bars)
     */
    public function get_sales_trend($from, $to, $filters = array())
    {
        if (empty($from) || empty($to)) {
            return array();
        }
        $from = $this->db->escape_str($from);
        $to = $this->db->escape_str($to);
        $extra = $this->_build_filters($filters);

        $days = (strtotime($to) - strtotime($from)) / 86400 + 1;
        $use_monthly = ($days > 30);
        $date_format = $use_monthly ? "%Y-%m" : "%Y-%m-%d";
        $date_expr = "DATE_FORMAT(d.order_date, '{$date_format}')";

        $sql = "SELECT
            {$date_expr} as period,
            COUNT(DISTINCT d.id) as order_count,
            COALESCE(SUM(d.payable_amt), 0) as total_revenue
            FROM tbl_order_details d
            INNER JOIN tbl_order_items oi ON oi.order_id = d.id
            WHERE {$this->payment_filter} AND (d.order_status IS NULL OR d.order_status != '5')
            AND (DATE(d.order_date) BETWEEN '{$from}' AND '{$to}')
            {$extra}
            GROUP BY period
            ORDER BY period ASC";
        $q = $this->db->query($sql);
        $db_result = $q->result_array();
        $by_period = array();
        $total_orders = 0;
        foreach ($db_result as $row) {
            $by_period[$row['period']] = $row;
            $total_orders += (int)$row['order_count'];
        }

        // When filters result in 0 orders, return empty (no zero bars)
        if ($total_orders === 0) {
            return array();
        }

        $result = array();
        if ($use_monthly) {
            $start = new DateTime($from);
            $start->modify('first day of this month');
            $end = new DateTime($to);
            $end->modify('first day of this month');
            $current = clone $start;
            while ($current <= $end) {
                $p = $current->format('Y-m');
                $result[] = array(
                    'period' => $p,
                    'order_count' => isset($by_period[$p]) ? $by_period[$p]['order_count'] : 0,
                    'total_revenue' => isset($by_period[$p]) ? $by_period[$p]['total_revenue'] : 0
                );
                $current->modify('+1 month');
            }
        } else {
            $start = strtotime($from);
            $end = strtotime($to);
            for ($t = $start; $t <= $end; $t += 86400) {
                $p = date('Y-m-d', $t);
                $result[] = array(
                    'period' => $p,
                    'order_count' => isset($by_period[$p]) ? $by_period[$p]['order_count'] : 0,
                    'total_revenue' => isset($by_period[$p]) ? $by_period[$p]['total_revenue'] : 0
                );
            }
        }
        return $result;
    }

    /**
     * Get list of schools for filter dropdown
     */
    public function get_schools_for_filter()
    {
        if (!$this->db->table_exists('erp_schools')) {
            return array();
        }
        $this->db->select('id, school_name');
        $this->db->from('erp_schools');
        $this->db->where('status', 'active');
        $this->db->order_by('school_name', 'ASC');
        $q = $this->db->get();
        return $q->result_array();
    }

    /**
     * Get distinct states for filter dropdown (from tbl_order_address + tbl_order_details)
     */
    public function get_states_for_filter()
    {
        $parts = array("SELECT state as name FROM tbl_order_address WHERE state IS NOT NULL AND state != ''");
        if ($this->db->field_exists('del_state', 'tbl_order_details')) {
            $parts[] = "SELECT del_state as name FROM tbl_order_details WHERE del_state IS NOT NULL AND del_state != ''";
        }
        $sql = "SELECT DISTINCT name FROM (" . implode(' UNION ', $parts) . ") t WHERE name IS NOT NULL AND name != '' ORDER BY name ASC";
        $q = $this->db->query($sql);
        return $q->result_array();
    }

    /**
     * Get distinct cities for filter dropdown
     */
    public function get_cities_for_filter()
    {
        $parts = array("SELECT city as name FROM tbl_order_address WHERE city IS NOT NULL AND city != ''");
        if ($this->db->field_exists('del_city', 'tbl_order_details')) {
            $parts[] = "SELECT del_city as name FROM tbl_order_details WHERE del_city IS NOT NULL AND del_city != ''";
        }
        $sql = "SELECT DISTINCT name FROM (" . implode(' UNION ', $parts) . ") t WHERE name IS NOT NULL AND name != '' ORDER BY name ASC";
        $q = $this->db->query($sql);
        return $q->result_array();
    }

    /**
     * Build extra filter SQL from filters array
     */
    protected function _build_filters($filters)
    {
        $sql = '';
        if (isset($filters['school_id']) && (int)$filters['school_id'] > 0) {
            $sid = (int)$filters['school_id'];
            $sql .= " AND EXISTS (SELECT 1 FROM tbl_order_items oi2 WHERE oi2.order_id = d.id AND oi2.school_id = {$sid})";
        }
        if (isset($filters['state']) && trim($filters['state']) !== '') {
            $s = $this->db->escape_str(trim($filters['state']));
            $sql .= " AND (EXISTS (SELECT 1 FROM tbl_order_address oa2 WHERE oa2.order_id = d.id AND oa2.state = '{$s}') OR d.del_state = '{$s}')";
        }
        if (isset($filters['city']) && trim($filters['city']) !== '') {
            $c = $this->db->escape_str(trim($filters['city']));
            $sql .= " AND (EXISTS (SELECT 1 FROM tbl_order_address oa2 WHERE oa2.order_id = d.id AND oa2.city = '{$c}') OR d.del_city = '{$c}')";
        }
        if (isset($filters['order_type']) && trim($filters['order_type']) !== '') {
            $ot = $this->db->escape_str(trim($filters['order_type']));
            $sql .= " AND EXISTS (SELECT 1 FROM tbl_order_items oi2 WHERE oi2.order_id = d.id AND oi2.order_type = '{$ot}')";
        }
        return $sql;
    }

    /**
     * Month-wise / Year-wise Product Stock Ledger:
     * Opening Stock, Inward (+), Sold (-), Adjustments (+/-), Closing Stock
     * computed from continuous inventory_stock_movements + inventory_stock_snapshot.
     *
     * @param string $from YYYY-MM-DD
     * @param string $to   YYYY-MM-DD
     * @param string $item_type Optional filter (textbook, notebook, stationery, uniform, shoe, etc.)
     * @return array
     */
    public function get_stock_movement_ledger($from, $to, $item_type = '')
    {
        if (!$this->db->table_exists('inventory_stock_movements') && !$this->db->table_exists('inventory_stock_snapshot')) {
            return array();
        }
        $from_dt = $this->db->escape($from . ' 00:00:00');
        $to_dt = $this->db->escape($to . ' 23:59:59');
        $type_where = '';
        if (trim((string)$item_type) !== '') {
            $type_where = " AND m.item_type = " . $this->db->escape(trim((string)$item_type));
        }

        // Aggregate movements in [from_dt, to_dt] and movements after to_dt so we can derive exact
        // Opening & Closing relative to current snapshot (continuous inventory).
        $snap_map = array();
        if ($this->db->table_exists('inventory_stock_snapshot')) {
            $snap_type_where = trim((string)$item_type) !== ''
                ? " WHERE item_type = " . $this->db->escape(trim((string)$item_type))
                : '';
            $snap_rows = $this->db->query(
                "SELECT item_type, item_ref_id, COALESCE(variation_key, '') AS variation_key, SUM(qty_available) AS current_qty
                 FROM inventory_stock_snapshot {$snap_type_where}
                 GROUP BY item_type, item_ref_id, COALESCE(variation_key, '')"
            )->result_array();
            foreach ($snap_rows as $sr) {
                $k = $sr['item_type'] . ':' . (int)$sr['item_ref_id'] . ':' . $sr['variation_key'];
                $snap_map[$k] = (float)$sr['current_qty'];
            }
        }

        $ledger = array();
        if ($this->db->table_exists('inventory_stock_movements')) {
            $rows = $this->db->query(
                "SELECT
                    m.item_type,
                    m.item_ref_id,
                    COALESCE(m.variation_key, '') AS variation_key,
                    SUM(CASE WHEN m.created_at >= {$from_dt} AND m.created_at <= {$to_dt} AND m.qty_delta > 0 AND LOWER(m.movement_type) NOT LIKE '%adjust%' THEN m.qty_delta ELSE 0 END) AS inward_qty,
                    SUM(CASE WHEN m.created_at >= {$from_dt} AND m.created_at <= {$to_dt} AND m.qty_delta < 0 AND (LOWER(m.movement_type) LIKE '%sale%' OR LOWER(m.movement_type) LIKE '%order%' OR LOWER(m.movement_type) LIKE '%pos%' OR LOWER(m.movement_type) LIKE '%out%') THEN ABS(m.qty_delta) ELSE 0 END) AS sold_qty,
                    SUM(CASE WHEN m.created_at >= {$from_dt} AND m.created_at <= {$to_dt} AND (LOWER(m.movement_type) LIKE '%adjust%' OR (m.qty_delta < 0 AND LOWER(m.movement_type) NOT LIKE '%sale%' AND LOWER(m.movement_type) NOT LIKE '%order%' AND LOWER(m.movement_type) NOT LIKE '%pos%' AND LOWER(m.movement_type) NOT LIKE '%out%')) THEN m.qty_delta ELSE 0 END) AS adjust_qty,
                    SUM(CASE WHEN m.created_at >= {$from_dt} AND m.created_at <= {$to_dt} THEN m.qty_delta ELSE 0 END) AS period_net_delta,
                    SUM(CASE WHEN m.created_at > {$to_dt} THEN m.qty_delta ELSE 0 END) AS after_period_delta
                 FROM inventory_stock_movements m
                 WHERE 1=1 {$type_where}
                 GROUP BY m.item_type, m.item_ref_id, COALESCE(m.variation_key, '')
                 ORDER BY m.item_type ASC, m.item_ref_id ASC"
            )->result_array();

            foreach ($rows as $r) {
                $k = $r['item_type'] . ':' . (int)$r['item_ref_id'] . ':' . $r['variation_key'];
                $current_qty = isset($snap_map[$k]) ? $snap_map[$k] : 0.0;
                $closing_qty = $current_qty - (float)$r['after_period_delta'];
                $opening_qty = $closing_qty - (float)$r['period_net_delta'];
                $ledger[$k] = array(
                    'item_type' => $r['item_type'],
                    'item_ref_id' => (int)$r['item_ref_id'],
                    'variation_key' => $r['variation_key'],
                    'opening_qty' => round($opening_qty, 2),
                    'inward_qty' => round((float)$r['inward_qty'], 2),
                    'sold_qty' => round((float)$r['sold_qty'], 2),
                    'adjust_qty' => round((float)$r['adjust_qty'], 2),
                    'closing_qty' => round($closing_qty, 2),
                );
            }
        }

        // Include snapshot items that had zero movements during/after the period
        foreach ($snap_map as $k => $cur_qty) {
            if (!isset($ledger[$k])) {
                list($it, $rid, $vk) = explode(':', $k, 3);
                $ledger[$k] = array(
                    'item_type' => $it,
                    'item_ref_id' => (int)$rid,
                    'variation_key' => $vk,
                    'opening_qty' => round($cur_qty, 2),
                    'inward_qty' => 0.0,
                    'sold_qty' => 0.0,
                    'adjust_qty' => 0.0,
                    'closing_qty' => round($cur_qty, 2),
                );
            }
        }

        return array_values($ledger);
    }

    /**
     * Month-wise Bookset Sales Breakdown within [from, to].
     *
     * @param string $from YYYY-MM-DD
     * @param string $to   YYYY-MM-DD
     * @return array
     */
    public function get_bookset_monthly_sales($from, $to)
    {
        if (!$this->db->table_exists('tbl_order_details') || !$this->db->table_exists('tbl_order_items')) {
            return array();
        }
        $from_dt = $this->db->escape($from . ' 00:00:00');
        $to_dt = $this->db->escape($to . ' 23:59:59');

        $sql = "SELECT
                    DATE_FORMAT(d.order_date, '%Y-%m') AS ym,
                    COALESCE(s.school_name, 'Unassigned School') AS school_name,
                    COUNT(DISTINCT d.id) AS orders_count,
                    COALESCE(SUM(oi.product_qty), 0) AS units_sold,
                    COALESCE(SUM(oi.total_price), 0) AS revenue
                FROM tbl_order_details d
                INNER JOIN tbl_order_items oi ON oi.order_id = d.id
                LEFT JOIN erp_schools s ON s.id = oi.school_id
                WHERE d.order_date >= {$from_dt}
                  AND d.order_date <= {$to_dt}
                  AND d.order_status <> '5'
                  AND LOWER(TRIM(COALESCE(oi.order_type, ''))) IN ('bookset', 'package')
                GROUP BY DATE_FORMAT(d.order_date, '%Y-%m'), COALESCE(s.school_name, 'Unassigned School')
                ORDER BY ym ASC, units_sold DESC";
        return $this->db->query($sql)->result_array();
    }
}
