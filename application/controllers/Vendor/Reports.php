<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Vendor Reports Controller
 *
 * Provides reports for vendors: sales, orders by school, location,
 * delivery performance. Access is based on enabled features.
 *
 * @package     ERP
 * @subpackage  Controllers
 * @category    Vendor
 */
require_once(APPPATH . 'controllers/Vendor/Vendor_base.php');

class Reports extends Vendor_base
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Reports_model');
        $this->requireStaffModule('reports');
    }

    /**
     * Reports index - main reports dashboard
     */
    public function index()
    {
        $data['title'] = 'Reports';
        $data['current_vendor'] = $this->current_vendor;
        $data['vendor_domain'] = $this->getVendorDomainForUrl();
        // Do NOT pass enabled_features - let index_template load it for sidebar Products section
        $data['breadcrumb'] = array(
            array('label' => 'Reports', 'active' => true)
        );

        // Preset date ranges
        $preset = $this->input->get('preset') ?: 'this_month';
        list($from, $to) = $this->_get_date_range($preset);
        $data['preset'] = $preset;
        $data['date_from'] = $from;
        $data['date_to'] = $to;

        // Filters
        $filters = array(
            'school_id' => $this->input->get('school'),
            'state' => $this->input->get('state'),
            'city' => $this->input->get('city'),
            'order_type' => $this->input->get('order_type'),
            'source' => $this->input->get('source')
        );
        $data['filters'] = $filters;

        // Dropdown options
        $data['schools'] = $this->Reports_model->get_schools_for_filter();
        $data['states'] = $this->Reports_model->get_states_for_filter();
        $data['cities'] = $this->Reports_model->get_cities_for_filter();

        // Light header-only aggregates
        $data['sales_summary'] = $this->Reports_model->get_sales_summary($from, $to, $filters);
        $data['sales_by_source'] = $this->Reports_model->get_sales_by_source($from, $to, $filters);
        $data['sales_by_payment'] = $this->Reports_model->get_sales_by_payment($from, $to, $filters);
        $data['orders_by_delivery_place'] = $this->Reports_model->get_orders_by_delivery_place($from, $to, $filters);
        $data['online_awaiting'] = $this->Reports_model->get_online_awaiting_summary($from, $to, $filters);
        $data['delivery_performance'] = $this->Reports_model->get_delivery_performance($from, $to, $filters);
        $data['orders_by_type'] = $this->Reports_model->get_orders_by_type($from, $to, $filters);

        $data['has_bookset'] = $this->_has_feature('bookset') || $this->_has_feature('books');
        $data['has_uniforms'] = $this->_has_feature('uniforms');
        $data['orders_by_school'] = $data['has_bookset']
            ? $this->Reports_model->get_orders_by_school($from, $to, $filters)
            : array();
        $data['orders_by_location'] = $this->Reports_model->get_orders_by_location($from, $to, $filters, 'state');
        $data['orders_by_city'] = $this->Reports_model->get_orders_by_location($from, $to, $filters, 'city');

        $trend_from = $from ?: date('Y-m-d', strtotime('-30 days'));
        $trend_to = $to ?: date('Y-m-d');
        $data['sales_trend'] = $this->Reports_model->get_sales_trend($trend_from, $trend_to, $filters);
        $data['gst_report'] = $this->Reports_model->get_gst_report($from, $to, $filters);

        $data['content'] = $this->load->view('vendor/reports/index', $data, TRUE);
        $this->load->view('vendor/layouts/index_template', $data);
    }

    /**
     * Month-wise & Year-wise Stock Opening/Inward/Sold/Closing Ledger + Bookset Sales
     */
    public function stock_ledger()
    {
        $ap_start = !empty($this->active_period['start_date_only']) ? $this->active_period['start_date_only'] : date('Y-01-01');
        $ap_end = !empty($this->active_period['end_date_only']) ? $this->active_period['end_date_only'] : date('Y-12-31');

        // Build list of months inside the active accounting period
        $months = array();
        $cur = strtotime($ap_start);
        $end_ts = strtotime($ap_end);
        while ($cur <= $end_ts) {
            $ym = date('Y-m', $cur);
            $months[$ym] = date('M Y', $cur);
            $cur = strtotime('+1 month', $cur);
        }

        $selected_month = trim((string)$this->input->get('month', TRUE));
        if ($selected_month !== '' && isset($months[$selected_month])) {
            $from = $selected_month . '-01';
            $to = date('Y-m-t', strtotime($from));
        } else {
            $selected_month = '';
            $from = $ap_start;
            $to = $ap_end;
        }

        $item_type = trim((string)$this->input->get('item_type', TRUE));
        $stock_rows = $this->Reports_model->get_stock_movement_ledger($from, $to, $item_type);
        $bookset_rows = $this->Reports_model->get_bookset_monthly_sales($from, $to);

        if ($this->input->get('export') === 'csv') {
            header('Content-Type: text/csv; charset=utf-8');
            header('Content-Disposition: attachment; filename="stock_ledger_' . ($selected_month ?: $this->getActivePeriodKey()) . '.csv"');
            $out = fopen('php://output', 'w');
            fputcsv($out, array('Item Type', 'Item ID', 'Variation', 'Opening Stock', 'Inward (+)', 'Sold (-)', 'Adjustments (+/-)', 'Closing Stock'));
            foreach ($stock_rows as $r) {
                fputcsv($out, array($r['item_type'], $r['item_ref_id'], $r['variation_key'], $r['opening_qty'], $r['inward_qty'], $r['sold_qty'], $r['adjust_qty'], $r['closing_qty']));
            }
            fclose($out);
            exit;
        }

        $data = array(
            'title' => 'Stock & Bookset Ledger',
            'current_vendor' => $this->current_vendor,
            'vendor_domain' => $this->getVendorDomainForUrl(),
            'months' => $months,
            'selected_month' => $selected_month,
            'item_type' => $item_type,
            'date_from' => $from,
            'date_to' => $to,
            'stock_rows' => $stock_rows,
            'bookset_rows' => $bookset_rows,
            'breadcrumb' => array(
                array('label' => 'Reports', 'url' => base_url('reports')),
                array('label' => 'Stock & Bookset Ledger', 'active' => true),
            ),
        );
        $data['content'] = $this->load->view('vendor/reports/stock_ledger', $data, TRUE);
        $this->load->view('vendor/layouts/index_template', $data);
    }

    /**
     * AJAX: Get report data (for dynamic filter updates)
     */
    public function get_data()
    {
        if (!$this->input->is_ajax_request()) {
            show_404();
        }
        $preset = $this->input->post('preset') ?: $this->input->get('preset') ?: 'this_month';
        list($from, $to) = $this->_get_date_range($preset);
        $filters = array(
            'school_id' => $this->input->post('school') ?: $this->input->get('school'),
            'state' => $this->input->post('state') ?: $this->input->get('state'),
            'city' => $this->input->post('city') ?: $this->input->get('city'),
            'order_type' => $this->input->post('order_type') ?: $this->input->get('order_type')
        );

        $data = array(
            'sales_summary' => $this->Reports_model->get_sales_summary($from, $to, $filters),
            'delivery_performance' => $this->Reports_model->get_delivery_performance($from, $to, $filters),
            'orders_by_type' => $this->Reports_model->get_orders_by_type($from, $to, $filters),
            'orders_by_school' => $this->Reports_model->get_orders_by_school($from, $to, $filters),
            'orders_by_location' => $this->Reports_model->get_orders_by_location($from, $to, $filters, 'state'),
            'date_from' => $from,
            'date_to' => $to
        );
        $this->output->set_content_type('application/json')->set_output(json_encode($data));
    }

    /**
     * Export report to CSV
     */
    public function export($report_type = 'sales')
    {
        $preset = $this->input->get('preset') ?: 'this_month';
        list($from, $to) = $this->_get_date_range($preset);
        $filters = array(
            'school_id' => $this->input->get('school'),
            'state' => $this->input->get('state'),
            'city' => $this->input->get('city'),
            'order_type' => $this->input->get('order_type')
        );

        $filename = 'report_' . $report_type . '_' . date('Y-m-d') . '.csv';
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="' . $filename . '"');

        $out = fopen('php://output', 'w');
        // BOM for Excel UTF-8
        fprintf($out, chr(0xEF) . chr(0xBB) . chr(0xBF));
        fputcsv($out, array('Report: ' . ucfirst(str_replace('_', ' ', $report_type))));
        fputcsv($out, array('Date Range: ' . $from . ' to ' . $to));
        fputcsv($out, array());

        switch ($report_type) {
            case 'school':
                $rows = $this->Reports_model->get_orders_by_school($from, $to, $filters);
                fputcsv($out, array('School', 'Order Count', 'Total Revenue'));
                foreach ($rows as $r) {
                    fputcsv($out, array(
                        $r['school_name'] ?: 'Unknown',
                        $r['order_count'],
                        $r['total_revenue']
                    ));
                }
                break;
            case 'location':
                $rows = $this->Reports_model->get_orders_by_location($from, $to, $filters, 'state');
                fputcsv($out, array('State', 'Order Count', 'Total Revenue'));
                foreach ($rows as $r) {
                    fputcsv($out, array($r['location_name'], $r['order_count'], $r['total_revenue']));
                }
                break;
            case 'delivery':
                $rows = $this->Reports_model->get_delivery_performance($from, $to, $filters);
                fputcsv($out, array('Courier', 'Orders', 'Revenue', 'Delivered', 'Returns'));
                foreach ($rows as $r) {
                    fputcsv($out, array(
                        $r['courier_name'],
                        $r['order_count'],
                        $r['total_revenue'],
                        $r['delivered_count'],
                        $r['return_count']
                    ));
                }
                break;
            case 'gst':
                $rows = $this->Reports_model->get_gst_report($from, $to, $filters);
                
                // Group by unique order to aggregate horizontally by invoice
                $grouped = array();
                foreach ($rows as $r) {
                    $key = !empty($r['invoice_no']) ? $r['invoice_no'] : ('ORD_' . $r['order_id']);
                    if (!isset($grouped[$key])) {
                        $grouped[$key] = array(
                            'customer_name' => $r['customer_name'],
                            'order_no' => $r['order_unique_id'],
                            'invoice_no' => $r['invoice_no'],
                            'order_date' => date('d-m-Y', strtotime($r['order_date'])),
                            'total_invoice_amount' => 0,
                            'slabs' => array(
                                0 => array('taxable' => 0, 'tax' => 0, 'cgst' => 0, 'sgst' => 0),
                                5 => array('taxable' => 0, 'tax' => 0, 'cgst' => 0, 'sgst' => 0),
                                12 => array('taxable' => 0, 'tax' => 0, 'cgst' => 0, 'sgst' => 0),
                                18 => array('taxable' => 0, 'tax' => 0, 'cgst' => 0, 'sgst' => 0),
                                28 => array('taxable' => 0, 'tax' => 0, 'cgst' => 0, 'sgst' => 0)
                            )
                        );
                    }
                    
                    $tax_rate = (int)round((float)$r['tax_rate']);
                    $slab = 0;
                    if ($tax_rate > 0) {
                        if ($tax_rate <= 5) $slab = 5;
                        elseif ($tax_rate <= 12) $slab = 12;
                        elseif ($tax_rate <= 18) $slab = 18;
                        else $slab = 28;
                    }
                    
                    $grouped[$key]['slabs'][$slab]['taxable'] += (float)$r['taxable_value'];
                    $grouped[$key]['slabs'][$slab]['tax'] += (float)$r['total_tax'];
                    $grouped[$key]['slabs'][$slab]['cgst'] += (float)$r['cgst_amt'];
                    $grouped[$key]['slabs'][$slab]['sgst'] += (float)$r['sgst_amt'];
                    $grouped[$key]['total_invoice_amount'] += (float)$r['total_amount'];
                }

                // Output header columns requested by user
                fputcsv($out, array(
                    'Sr no',
                    'Customer Name',
                    'Order No',
                    'Invoice No',
                    'Date',
                    'Total Invoice Amount',
                    'Invoice Amount of 0% GST Products',
                    'GST  0%',
                    'CGST',
                    'SGST',
                    'Invoice Amount of 5% GST Products',
                    'GST  5%',
                    'CGST',
                    'SGST',
                    'Invoice Amount of 12% GST Products',
                    'GST  12%',
                    'CGST',
                    'SGST',
                    'Invoice Amount of 18% GST Products',
                    'GST  18%',
                    'CGST',
                    'SGST',
                    'Invoice Amount of 28% GST Products',
                    'GST 28%',
                    'CGST',
                    'SGST'
                ));

                // Output rows
                $sr = 1;
                foreach ($grouped as $g) {
                    fputcsv($out, array(
                        $sr++,
                        $g['customer_name'],
                        $g['order_no'],
                        $g['invoice_no'],
                        $g['order_date'],
                        number_format($g['total_invoice_amount'], 2, '.', ''),
                        
                        // 0%
                        number_format($g['slabs'][0]['taxable'], 2, '.', ''),
                        number_format($g['slabs'][0]['tax'], 2, '.', ''),
                        number_format($g['slabs'][0]['cgst'], 2, '.', ''),
                        number_format($g['slabs'][0]['sgst'], 2, '.', ''),
                        
                        // 5%
                        number_format($g['slabs'][5]['taxable'], 2, '.', ''),
                        number_format($g['slabs'][5]['tax'], 2, '.', ''),
                        number_format($g['slabs'][5]['cgst'], 2, '.', ''),
                        number_format($g['slabs'][5]['sgst'], 2, '.', ''),
                        
                        // 12%
                        number_format($g['slabs'][12]['taxable'], 2, '.', ''),
                        number_format($g['slabs'][12]['tax'], 2, '.', ''),
                        number_format($g['slabs'][12]['cgst'], 2, '.', ''),
                        number_format($g['slabs'][12]['sgst'], 2, '.', ''),
                        
                        // 18%
                        number_format($g['slabs'][18]['taxable'], 2, '.', ''),
                        number_format($g['slabs'][18]['tax'], 2, '.', ''),
                        number_format($g['slabs'][18]['cgst'], 2, '.', ''),
                        number_format($g['slabs'][18]['sgst'], 2, '.', ''),
                        
                        // 28%
                        number_format($g['slabs'][28]['taxable'], 2, '.', ''),
                        number_format($g['slabs'][28]['tax'], 2, '.', ''),
                        number_format($g['slabs'][28]['cgst'], 2, '.', ''),
                        number_format($g['slabs'][28]['sgst'], 2, '.', '')
                    ));
                }
                break;
            default:
                $rows = $this->Reports_model->get_orders_by_type($from, $to, $filters);
                fputcsv($out, array('Order Type', 'Order Count', 'Total Revenue'));
                foreach ($rows as $r) {
                    fputcsv($out, array($r['order_type'], $r['order_count'], $r['total_revenue']));
                }
        }
        fclose($out);
        exit;
    }

    /**
     * Get date range from preset
     */
    protected function _get_date_range($preset)
    {
        $today = date('Y-m-d');
        $ap_start = !empty($this->active_period['start_date_only']) ? $this->active_period['start_date_only'] : date('Y-01-01');
        $ap_end = !empty($this->active_period['end_date_only']) ? $this->active_period['end_date_only'] : $today;
        $is_current = !isset($this->active_period['is_current']) || !empty($this->active_period['is_current']);

        // When viewing a past accounting year, default non-custom presets to that period's full range
        if (!$is_current && $preset !== 'custom') {
            return array($ap_start, $ap_end);
        }

        switch ($preset) {
            case 'today':
                return array($today, $today);
            case 'yesterday':
                $y = date('Y-m-d', strtotime('-1 day'));
                return array($y, $y);
            case 'this_week':
                $start = date('Y-m-d', strtotime('monday this week'));
                return array($start, $today);
            case 'last_week':
                $start = date('Y-m-d', strtotime('monday last week'));
                $end = date('Y-m-d', strtotime('sunday last week'));
                return array($start, $end);
            case 'this_month':
                $start = date('Y-m-01');
                return array($start, $today);
            case 'last_month':
                $start = date('Y-m-01', strtotime('first day of last month'));
                $end = date('Y-m-t', strtotime('last day of last month'));
                return array($start, $end);
            case 'this_quarter':
                $q = ceil(date('n') / 3);
                $start = date('Y-m-d', strtotime(date('Y') . '-' . (($q - 1) * 3 + 1) . '-01'));
                return array($start, $today);
            case 'this_year':
                return array($ap_start, min($today, $ap_end));
            case 'custom':
                $from = $this->input->get('from') ?: $this->input->post('from');
                $to = $this->input->get('to') ?: $this->input->post('to');
                if ($from && $to) {
                    return array($from, $to);
                }
                return array($ap_start, min($today, $ap_end));
            default:
                return array($ap_start, min($today, $ap_end));
        }
    }

    /**
     * Check if vendor has a specific feature enabled
     */
    protected function _has_feature($slug)
    {
        $features = $this->getEnabledFeatures();
        $slug_lower = strtolower($slug);
        foreach ($features as $f) {
            $s = isset($f['slug']) ? $f['slug'] : (isset($f['feature_slug']) ? $f['feature_slug'] : '');
            if (strtolower($s) === $slug_lower) {
                return true;
            }
        }
        return false;
    }
}
