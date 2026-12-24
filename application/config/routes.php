<?php
defined('BASEPATH') or exit('No direct script access allowed');

$route['auth/login'] = 'auth/login';
$route['auth/logout'] = 'auth/logout';

// ERP Admin Routes
$route['erp-admin'] = 'Erp_admin/dashboard';
$route['erp-admin/auth/login'] = 'auth/login'; // Redirect to unified login
$route['erp-admin/auth/logout'] = 'auth/logout'; // Redirect to unified logout
$route['erp-admin/dashboard'] = 'Erp_admin/dashboard';
$route['erp-admin/search'] = 'Erp_admin/search';
$route['erp-admin/vendors'] = 'Erp_admin/vendors';
$route['erp-admin/vendors/add'] = 'Erp_admin/vendors/add';
$route['erp-admin/vendors/edit/(:num)'] = 'Erp_admin/vendors/edit/$1';
$route['erp-admin/vendors/delete/(:num)'] = 'Erp_admin/vendors/delete/$1';
$route['erp-admin/vendors/toggle_status/(:num)'] = 'Erp_admin/vendors/toggle_status/$1';
$route['erp-admin/vendors/features/(:num)'] = 'Erp_admin/vendors/features/$1';
$route['erp-admin/vendors/get_features/(:num)'] = 'Erp_admin/vendors/get_features/$1';
$route['erp-admin/vendors/update_features/(:num)'] = 'Erp_admin/vendors/update_features/$1';
$route['erp-admin/vendors/debug_database/(:num)'] = 'Erp_admin/vendors/debug_database/$1';
$route['erp-admin/vendors/create_database/(:num)'] = 'Erp_admin/vendors/create_database/$1';
$route['erp-admin/vendors/fix_foreign_keys/(:num)'] = 'Erp_admin/vendors/fix_foreign_keys/$1';
$route['erp-admin/vendors/sync_features/(:num)'] = 'Erp_admin/vendors/sync_features/$1';
$route['erp-admin/vendors/repair_sync/(:num)'] = 'Erp_admin/vendors/repair_sync/$1';
$route['erp-admin/vendors/sync_structure/(:num)'] = 'Erp_admin/vendors/sync_structure/$1';
$route['erp-admin/vendors/sync_structure_all'] = 'Erp_admin/vendors/sync_structure_all';
$route['erp-admin/vendors/sync_vendor_data/(:num)'] = 'Erp_admin/vendors/sync_vendor_data/$1';
$route['erp-admin/vendors/test_email/(:num)'] = 'Erp_admin/vendors/test_email/$1';
$route['erp-admin/vendors/test_whatsapp/(:num)'] = 'Erp_admin/vendors/test_whatsapp/$1';
$route['erp-admin/vendors/test_sms/(:num)'] = 'Erp_admin/vendors/test_sms/$1';
$route['erp-admin/vendors/whatsapp_support_token/(:num)'] = 'Erp_admin/vendors/whatsapp_support_token/$1';
$route['erp-admin/vendors/whatsapp_support_endpoints/(:num)'] = 'Erp_admin/vendors/whatsapp_support_endpoints/$1';
$route['erp-admin/notification-templates'] = 'Erp_admin/notification_templates/index';
$route['erp-admin/notification-templates/save_event'] = 'Erp_admin/notification_templates/save_event';
$route['erp-admin/notification-templates/delete_event/(:num)'] = 'Erp_admin/notification_templates/delete_event/$1';
$route['erp-admin/features'] = 'Erp_admin/features';
$route['erp-admin/features/add'] = 'Erp_admin/features/add';
$route['erp-admin/features/edit/(:num)'] = 'Erp_admin/features/edit/$1';
$route['erp-admin/features/delete/(:num)'] = 'Erp_admin/features/delete/$1';
$route['erp-admin/features/check_slug/(:any)/(:num)'] = 'Erp_admin/features/check_slug/$1/$2';
$route['erp-admin/features/check_slug/(:any)'] = 'Erp_admin/features/check_slug/$1';
$route['erp-admin/users'] = 'Erp_admin/users';

// Product migration (legacy → erp_products / erp_product_images)
$route['erp-admin/product-migration/run'] = 'Erp_admin/Product_migration/run';
$route['erp-admin/product-migration/run_all'] = 'Erp_admin/Product_migration/run_all';
$route['erp-admin/product-migration/sync_images'] = 'Erp_admin/Product_migration/sync_images';
// Common URL variants (underscore / lowercase)
$route['erp_admin/product_migration/run'] = 'Erp_admin/Product_migration/run';
$route['erp_admin/product_migration/run_all'] = 'Erp_admin/Product_migration/run_all';
$route['erp_admin/product_migration/sync_images'] = 'Erp_admin/Product_migration/sync_images';
$route['Erp_admin/Product_migration/run'] = 'Erp_admin/Product_migration/run';
$route['Erp_admin/Product_migration/run_all'] = 'Erp_admin/Product_migration/run_all';

// Schema migrations (Laravel-style multi-tenant DDL)
$route['erp-admin/schema-migrations'] = 'Erp_admin/Schema_migrations/status';
$route['erp-admin/schema-migrations/status'] = 'Erp_admin/Schema_migrations/status';
$route['erp-admin/schema-migrations/run'] = 'Erp_admin/Schema_migrations/run';
$route['erp-admin/schema-migrations/run/(:any)'] = 'Erp_admin/Schema_migrations/run/$1';
$route['Erp_admin/Schema_migrations/status'] = 'Erp_admin/Schema_migrations/status';
$route['Erp_admin/Schema_migrations/run'] = 'Erp_admin/Schema_migrations/run';
$route['Erp_admin/Schema_migrations/run/(:any)'] = 'Erp_admin/Schema_migrations/run/$1';

$route['Erp_admin/Product_migration/sync_images'] = 'Erp_admin/Product_migration/sync_images';

// Client Admin Routes
$route['client-admin'] = 'Client_admin/dashboard';
$route['client-admin/auth/login'] = 'Client_admin/auth/login';
$route['client-admin/auth/logout'] = 'Client_admin/auth/logout';
$route['client-admin/dashboard'] = 'Client_admin/dashboard';

// School Admin Routes
$route['school-admin'] = 'School_admin/dashboard';
$route['school-admin/auth/login'] = 'School_admin/auth/login';
$route['school-admin/auth/logout'] = 'School_admin/auth/logout';
$route['school-admin/dashboard'] = 'School_admin/dashboard';
$route['school-admin/reports'] = 'School_admin/reports';
// School Admin Orders routes
$route['school-admin/orders'] = 'School_admin/orders/index';
$route['school-admin/orders/all'] = 'School_admin/orders/index/all';
$route['school-admin/orders/pending'] = 'School_admin/orders/index/pending';
$route['school-admin/orders/processing'] = 'School_admin/orders/index/processing';
$route['school-admin/orders/out_for_delivery'] = 'School_admin/orders/index/out_for_delivery';
$route['school-admin/orders/delivered'] = 'School_admin/orders/index/delivered';
$route['school-admin/orders/return'] = 'School_admin/orders/index/return';
$route['school-admin/orders/cancelled-orders'] = 'School_admin/orders/cancelled_orders';

// API Routes
$route['api'] = 'api';
$route['api/auth'] = 'api/auth';

// WhatsApp Support API lives on the storefront app (static tenant DB per host).
// Paths: {storefront}/v1/whatsapp-support/* — token managed in Super Admin → Vendors.

// Mobile App API Routes
$route['app/test'] = 'App_api/test_api';
$route['app/auth/login'] = 'App_api/login';
$route['app/auth/verify'] = 'App_api/verify';
$route['app/auth/logout'] = 'App_api/logout';
$route['app/agent/profile'] = 'App_api/agent_profile';
$route['app/agent/schools'] = 'App_api/agent_schools';
$route['app/school/branches'] = 'App_api/school_branches';
$route['app/school/boards'] = 'App_api/school_boards';
$route['app/agent/get_classes'] = 'App_api/get_classes';
$route['app/agent/uniforms'] = 'App_api/get_uniforms';
$route['app/agent/assigned_stock'] = 'App_api/get_assigned_stock';
$route['app/agent/stock_summary'] = 'App_api/get_stock_summary';
$route['app/agent/sold_stock_summary'] = 'App_api/get_sold_stock_summary';
$route['app/agent/get_agent_orders'] = 'App_api/get_agent_orders';
$route['app/agent/get_order_details'] = 'App_api/get_order_details';
$route['app/agent/download_invoice'] = 'App_api/download_invoice';

$route['app/agent/upiInfo'] = 'App_api/get_upi_info';
$route['app/agent/place_uniform_order'] = 'App_api/place_uniform_order';
$route['app/agent/pos_sale_deduct'] = 'App_api/pos_sale_deduct';
$route['app/school/categories'] = 'App_api/agent_categories';
$route['app/school/(:num)'] = 'App_api/school/$1';


// Vendor Routes (Dynamic - must be before default)
// These routes will catch Vendor domain URLs
// Format: /Vendor-domain/controller/method
// Note: These routes will only work if the first segment is a valid Vendor domain
// The Vendor controllers will validate the domain exists
// Using :any to match domains with dots (e.g., varitty.in)
$route['login'] = 'auth/login'; // Unified login - will detect Vendor from domain
$route['logout'] = 'auth/logout'; // Unified logout
$route['dashboard'] = 'Vendor/dashboard/index';
$route['dashboard/(:any)'] = 'Vendor/dashboard/$1';
$route['search'] = 'Vendor/search/index';
$route['search/suggest'] = 'Vendor/Search/suggest';
$route['search/export'] = 'Vendor/search/export';
$route['profile/get_profile'] = 'Vendor/profile/get_profile';
$route['profile/update_profile'] = 'Vendor/profile/update_profile';
$route['profile/get_profile'] = 'Vendor/profile/get_profile';
$route['profile/update_profile'] = 'Vendor/profile/update_profile';
$route['schools'] = 'Vendor/schools/index';
$route['schools/add'] = 'Vendor/schools/add';
$route['schools/edit/(:num)'] = 'Vendor/schools/edit/$1';
$route['schools/delete/(:num)'] = 'Vendor/schools/delete/$1';
$route['schools/delete_image/(:num)'] = 'Vendor/schools/delete_image/$1';
$route['schools/get_cities'] = 'Vendor/schools/get_cities';
$route['schools/add_board'] = 'Vendor/schools/add_board';
$route['schools/get_boards'] = 'Vendor/schools/get_boards';
$route['schools/boards'] = 'Vendor/schools/boards';
$route['schools/update_board'] = 'Vendor/schools/update_board';
$route['schools/delete_board'] = 'Vendor/schools/delete_board';
$route['schools/grades'] = 'Vendor/schools/grades';
$route['schools/add_grade'] = 'Vendor/schools/add_grade';
$route['schools/update_grade'] = 'Vendor/schools/update_grade';
$route['schools/delete_grade'] = 'Vendor/schools/delete_grade';
$route['schools/get_school_details/(:num)'] = 'Vendor/schools/get_school_details/$1';
$route['schools/qr_preview/(:num)/(:num)'] = 'Vendor/schools/qr_preview/$1/$2';
$route['schools/qr_preview/(:num)'] = 'Vendor/schools/qr_preview/$1';
$route['schools/branch_qr_preview/(:num)/(:num)'] = 'Vendor/schools/branch_qr_preview/$1/$2';
$route['schools/branch_qr_preview/(:num)'] = 'Vendor/schools/branch_qr_preview/$1';
$route['schools/download_qr/(:num)/(:num)'] = 'Vendor/schools/download_qr/$1/$2';
$route['schools/download_qr/(:num)'] = 'Vendor/schools/download_qr/$1';
$route['schools/download_bookset_qr/(:num)'] = 'Vendor/schools/download_bookset_qr/$1';
$route['schools/download_branch_qr/(:num)/(:num)'] = 'Vendor/schools/download_branch_qr/$1/$2';
$route['schools/download_branch_qr/(:num)'] = 'Vendor/schools/download_branch_qr/$1';
$route['schools/toggle_payment_block'] = 'Vendor/schools/toggle_payment_block';
$route['schools/toggle_national_block'] = 'Vendor/schools/toggle_national_block';
$route['schools/toggle_payment_required'] = 'Vendor/schools/toggle_payment_required';
$route['schools/toggle_deliver_at_school'] = 'Vendor/schools/toggle_deliver_at_school';
$route['schools/save_delivery_options'] = 'Vendor/schools/save_delivery_options';
$route['schools/get_store_address_preview'] = 'Vendor/schools/get_store_address_preview';
$route['schools/toggle_private_bookset'] = 'Vendor/schools/toggle_private_bookset';
$route['schools/regenerate_short_code'] = 'Vendor/schools/regenerate_short_code';
$route['schools/toggle_status'] = 'Vendor/schools/toggle_status';
$route['branches'] = 'Vendor/branches/index';
$route['branches/add'] = 'Vendor/branches/add';
$route['branches/edit/(:num)'] = 'Vendor/branches/edit/$1';
$route['branches/delete/(:num)'] = 'Vendor/branches/delete/$1';
$route['branches/toggle_payment_required'] = 'Vendor/branches/toggle_payment_required';
$route['branches/toggle_deliver_at_school'] = 'Vendor/branches/toggle_deliver_at_school';
$route['branches/get_cities'] = 'Vendor/branches/get_cities';
$route['branches/get_branch_details/(:num)'] = 'Vendor/branches/get_branch_details/$1';
$route['classes'] = 'Vendor/classes/index';
$route['classes/add'] = 'Vendor/classes/add';
$route['classes/edit/(:num)'] = 'Vendor/classes/edit/$1';
$route['classes/delete/(:num)'] = 'Vendor/classes/delete/$1';

// Vendor Staff Routes
$route['staff'] = 'Vendor/staff/index';
$route['staff/add'] = 'Vendor/staff/add';
$route['staff/edit/(:num)'] = 'Vendor/staff/edit/$1';
$route['staff/delete/(:num)'] = 'Vendor/staff/delete/$1';
$route['staff/toggle-status'] = 'Vendor/staff/toggle_status';

// Vendor POS Routes
$route['pos-agents'] = 'Vendor/pos_agents/index';
$route['pos-agents/add'] = 'Vendor/pos_agents/add';
$route['pos-agents/edit/(:num)'] = 'Vendor/pos_agents/edit/$1';
$route['pos-agents/delete/(:num)'] = 'Vendor/pos_agents/delete/$1';
$route['pos-agents/delete-agent'] = 'Vendor/pos_agents/delete_agent';
$route['pos-agents/reset-credentials/(:num)'] = 'Vendor/pos_agents/reset_credentials/$1';
$route['pos-agents/get-vendor-schools'] = 'Vendor/pos_agents/get_vendor_schools';
$route['pos-agents/toggle-status'] = 'Vendor/pos_agents/toggle_status';
$route['pos-agents/stock/(:num)'] = 'Vendor/pos_agents/stock/$1';
$route['pos-agents/stock/catalog'] = 'Vendor/pos_agents/stock_catalog';
$route['pos-agents/stock/summary'] = 'Vendor/pos_agents/stock_summary';
$route['pos-agents/stock/history'] = 'Vendor/pos_agents/stock_history';
$route['pos-agents/stock/transfer'] = 'Vendor/pos_agents/stock_transfer';

$route['pos-school-qr'] = 'Vendor/pos_school_qr/index';
$route['pos-school-qr/add'] = 'Vendor/pos_school_qr/add';
$route['pos-school-qr/edit/(:num)'] = 'Vendor/pos_school_qr/edit/$1';
$route['pos-school-qr/activate/(:num)'] = 'Vendor/pos_school_qr/activate/$1';
$route['pos-school-qr/deactivate/(:num)'] = 'Vendor/pos_school_qr/deactivate/$1';
$route['pos-school-qr/delete/(:num)'] = 'Vendor/pos_school_qr/delete/$1';
$route['pos-school-qr/toggle-status'] = 'Vendor/pos_school_qr/toggle_status';
$route['pos-school-qr/delete-qr'] = 'Vendor/pos_school_qr/delete_qr';

// Orders routes
$route['offers/add'] = 'Vendor/orders/add_offers';
$route['offers'] = 'Vendor/orders/offers';
$route['orders/all'] = 'Vendor/orders/index/all';
$route['orders/cancelled-orders'] = 'Vendor/orders/cancelled_orders';
$route['orders/payment_pending'] = 'Vendor/orders/index/payment_pending';
$route['orders/paid_pending_delivery'] = 'Vendor/orders/index/paid_pending_delivery';
$route['orders/cancelled_refunded'] = 'Vendor/orders/index/cancelled_refunded';
$route['orders/pending'] = 'Vendor/orders/index/pending';
$route['orders/processing'] = 'Vendor/orders/index/processing';
$route['orders/out_for_delivery'] = 'Vendor/orders/index/out_for_delivery';
$route['orders/ready_for_shipment'] = 'Vendor/orders/index/ready_for_shipment';
$route['orders/delivered'] = 'Vendor/orders/index/delivered';
$route['orders/undelivered'] = 'Vendor/orders/index/undelivered';
$route['orders/return'] = 'Vendor/orders/index/return';
$route['orders/export'] = 'Vendor/orders/export_orders';
$route['orders/cdt_cities'] = 'Vendor/orders/cdt_cities';
$route['orders/cdt_customer_addresses'] = 'Vendor/orders/cdt_customer_addresses';
$route['orders/change_delivery_type'] = 'Vendor/orders/change_delivery_type';
$route['orders/bulk_change_delivery_type'] = 'Vendor/orders/bulk_change_delivery_type';
$route['orders/get_order_address'] = 'Vendor/orders/get_order_address';
$route['orders/update_order_address'] = 'Vendor/orders/update_order_address';
$route['orders/failed-payment'] = 'Vendor/orders/pending_orders';
// Typed order lists (bookset|uniform|individual|shoe) — keep after specific untyped status routes
$route['orders/bookset/cancelled-orders'] = 'Vendor/orders/cancelled_orders/bookset';
$route['orders/uniform/cancelled-orders'] = 'Vendor/orders/cancelled_orders/uniform';
$route['orders/individual/cancelled-orders'] = 'Vendor/orders/cancelled_orders/individual';
$route['orders/shoe/cancelled-orders'] = 'Vendor/orders/cancelled_orders/shoe';
$route['orders/bookset/failed-payment'] = 'Vendor/orders/pending_orders/bookset';
$route['orders/uniform/failed-payment'] = 'Vendor/orders/pending_orders/uniform';
$route['orders/individual/failed-payment'] = 'Vendor/orders/pending_orders/individual';
$route['orders/shoe/failed-payment'] = 'Vendor/orders/pending_orders/shoe';
$route['orders/bookset/export'] = 'Vendor/orders/export_orders/bookset';
$route['orders/uniform/export'] = 'Vendor/orders/export_orders/uniform';
$route['orders/individual/export'] = 'Vendor/orders/export_orders/individual';
$route['orders/shoe/export'] = 'Vendor/orders/export_orders/shoe';
$route['orders/bookset'] = 'Vendor/orders/index/all/bookset';
$route['orders/uniform'] = 'Vendor/orders/index/all/uniform';
$route['orders/individual'] = 'Vendor/orders/index/all/individual';
$route['orders/shoe'] = 'Vendor/orders/index/all/shoe';
/* Typed order detail must be registered before orders/{type}/(:any) catch-alls */
$route['orders/bookset/view/(:any)'] = 'Vendor/orders/view/$1/bookset';
$route['orders/uniform/view/(:any)'] = 'Vendor/orders/view/$1/uniform';
$route['orders/individual/view/(:any)'] = 'Vendor/orders/view/$1/individual';
$route['orders/shoe/view/(:any)'] = 'Vendor/orders/view/$1/shoe';
$route['orders/bookset/(:any)'] = 'Vendor/orders/index/$1/bookset';
$route['orders/uniform/(:any)'] = 'Vendor/orders/index/$1/uniform';
$route['orders/individual/(:any)'] = 'Vendor/orders/index/$1/individual';
$route['orders/shoe/(:any)'] = 'Vendor/orders/index/$1/shoe';
$route['orders/mark_as_success'] = 'Vendor/orders/mark_as_success';
$route['orders'] = 'Vendor/orders/index';
$route['orders/move_to_processing'] = 'Vendor/orders/move_to_processing';
$route['orders/move_to_ready_for_shipment'] = 'Vendor/orders/move_to_ready_for_shipment';
$route['orders/move_to_out_for_delivery'] = 'Vendor/orders/move_to_out_for_delivery';
$route['orders/move_to_delivered'] = 'Vendor/orders/move_to_delivered';
$route['orders/move_to_processing_single'] = 'Vendor/orders/move_to_processing_single';
$route['orders/move_to_out_for_delivery_single'] = 'Vendor/orders/move_to_out_for_delivery_single';
$route['orders/move_to_delivered_single'] = 'Vendor/orders/move_to_delivered_single';
$route['orders/mark_deliver_later_item'] = 'Vendor/orders/mark_deliver_later_item';
$route['orders/unmark_deliver_later_item'] = 'Vendor/orders/unmark_deliver_later_item';
$route['orders/revert_delivered_single'] = 'Vendor/orders/revert_delivered_single';
$route['orders/revert_payment_single'] = 'Vendor/orders/revert_payment_single';
$route['orders/mark_ready_to_ship'] = 'Vendor/orders/mark_ready_to_ship';
$route['orders/unmark_ready_to_ship'] = 'Vendor/orders/unmark_ready_to_ship';
$route['orders/move_back_to_processing_single'] = 'Vendor/orders/move_back_to_processing_single';
$route['orders/move_back_to_pending_single'] = 'Vendor/orders/move_back_to_pending_single';
$route['orders/cancel_order_single'] = 'Vendor/orders/cancel_order_single';
$route['orders/bulk_cancel_orders'] = 'Vendor/orders/bulk_cancel_orders';
$route['orders/mark_refunded'] = 'Vendor/orders/mark_order_refunded';
$route['orders/set_shipper'] = 'Vendor/orders/set_shipper';
$route['orders/bulk_set_shipper'] = 'Vendor/orders/bulk_set_shipper';
$route['orders/get_order_couriers'] = 'Vendor/orders/get_order_couriers';
$route['orders/save_order_courier_awb'] = 'Vendor/orders/save_order_courier_awb';
$route['orders/get_vendor_address'] = 'Vendor/orders/get_vendor_address';
$route['orders/save_third_party_shipping'] = 'Vendor/orders/save_third_party_shipping';
$route['orders/bulk_save_third_party_shipping'] = 'Vendor/orders/bulk_save_third_party_shipping';
$route['orders/get_order_timeline/(:any)'] = 'Vendor/orders/get_order_timeline/$1';
$route['orders/get_order_details/(:num)'] = 'Vendor/orders/get_order_details/$1';
$route['orders/scan_lookup'] = 'Vendor/orders/scan_lookup';
$route['orders/order_qr/(:any)'] = 'Vendor/orders/order_qr/$1';
$route['orders/view/(:any)'] = 'Vendor/orders/view/$1';
$route['orders/download_invoice/(:any)'] = 'Vendor/orders/download_invoice/$1';
$route['orders/download_delivery_challan'] = 'Vendor/orders/download_delivery_challan';
$route['orders/test_invoice/(:any)'] = 'Vendor/orders/test_invoice/$1';
$route['orders/generate_shipping_label/(:any)'] = 'Vendor/orders/generate_shipping_label/$1';
$route['orders/download_shipping_label/(:any)'] = 'Vendor/orders/download_shipping_label/$1';
$route['orders/print_label/(:any)'] = 'Vendor/orders/print_label/$1';
$route['orders/test_shipping_label/(:any)'] = 'Vendor/Orders/test_shipping_label/$1';
$route['orders/test_barcode'] = 'Vendor/orders/test_barcode';
$route['orders/test_barcode/(:any)'] = 'Vendor/orders/test_barcode/$1';
// Shiprocket API helpers
$route['orders/shiprocket_verify_login'] = 'Vendor/orders/shiprocket_verify_login';
$route['orders/shiprocket_pickups'] = 'Vendor/orders/shiprocket_pickups';
$route['orders/shiprocket_debug_payload'] = 'Vendor/orders/shiprocket_debug_payload';
// Bulk shipping label download
$route['orders/bulk_download_shipping_labels'] = 'Vendor/orders/bulk_download_shipping_labels';
$route['orders/print_labels_bulk'] = 'Vendor/orders/print_labels_bulk';


// Orders shipping routes
$route['vendor/orders/get_active_shipping_providers'] = 'Vendor/orders/get_active_shipping_providers';
$route['shipping/bigship_token/(:any)'] = 'shipping/bigship_token/$1';
$route['cron/bigship_assign_courier/(:any)'] = 'cron/bigship_assign_courier/$1';
$route['cron/bigship_update_failed_awb_courier/(:any)'] = 'cron/bigship_update_failed_awb_courier/$1';
$route['cron/shiprocket_update_failed_awb_courier/(:any)'] = 'cron/shiprocket_update_failed_awb_courier/$1';
$route['cron/shiprocket_token'] = 'cron/shiprocket_token';
$route['cron/shiprocket_token/(:any)'] = 'cron/shiprocket_token/$1';
$route['cron/bigship_tracking/(:any)'] = 'cron/bigship_tracking/$1';
$route['cron/velocity_tracking/(:any)'] = 'cron/velocity_tracking/$1';
$route['cron/shiprocket_tracking/(:any)'] = 'cron/shiprocket_tracking/$1';
$route['cron/send_order_placed_notifications/db/(:any)'] = 'cron/send_order_placed_notifications_db/$1';
$route['cron/send_order_placed_notifications'] = 'cron/send_order_placed_notifications';
$route['cron/send_order_placed_notifications/(:any)'] = 'cron/send_order_placed_notifications_secured/$1';
$route['cron/auto_assign_invoices'] = 'cron/auto_assign_invoices';
$route['cron/fix_live_invoices'] = 'cron/fix_live_invoices';

// Orders routes
$route['orders'] = 'Vendor/orders/index';
$route['orders/get_order_details/(:num)'] = 'Vendor/orders/get_order_details/$1';

// Uniforms routes under products
$route['products/uniforms'] = 'Vendor/uniforms/index';
$route['products/uniforms/add'] = 'Vendor/uniforms/add';
$route['products/uniforms/edit/(:num)'] = 'Vendor/uniforms/edit/$1';
$route['products/uniforms/delete/(:num)'] = 'Vendor/uniforms/delete/$1';
$route['products/uniforms/get_branches'] = 'Vendor/uniforms/get_branches';
$route['products/uniforms/get_boards'] = 'Vendor/uniforms/get_boards';
$route['products/uniforms/add_uniform_type'] = 'Vendor/uniforms/add_uniform_type';
$route['products/uniforms/add_material'] = 'Vendor/uniforms/add_material';
$route['products/uniforms/add_size_chart'] = 'Vendor/uniforms/add_size_chart';
$route['products/uniforms/add_class'] = 'Vendor/uniforms/add_class';
$route['products/uniforms/edit_class'] = 'Vendor/uniforms/edit_class';
$route['products/uniforms/add_house'] = 'Vendor/uniforms/add_house';
$route['products/uniforms/edit_house'] = 'Vendor/uniforms/edit_house';
$route['products/uniforms/get_houses'] = 'Vendor/uniforms/get_houses';
$route['products/uniforms/get_sizes'] = 'Vendor/uniforms/get_sizes';
$route['products/uniforms/delete_image/(:num)'] = 'Vendor/uniforms/delete_image/$1';
$route['products/uniforms/duplicate_uniform'] = 'Vendor/uniforms/duplicate_uniform';
$route['products/uniforms/toggle_status/(:num)'] = 'Vendor/uniforms/toggle_status/$1';
$route['products/uniforms/toggle_status'] = 'Vendor/uniforms/toggle_status';

// Shoes routes under products (same controller shape as uniforms; product_kind=shoe)
$route['products/shoes'] = 'Vendor/shoes/index';
$route['products/shoes/add'] = 'Vendor/shoes/add';
$route['products/shoes/edit/(:num)'] = 'Vendor/shoes/edit/$1';
$route['products/shoes/delete/(:num)'] = 'Vendor/shoes/delete/$1';
$route['products/shoes/get_branches'] = 'Vendor/shoes/get_branches';
$route['products/shoes/get_boards'] = 'Vendor/shoes/get_boards';
$route['products/shoes/add_uniform_type'] = 'Vendor/shoes/add_uniform_type';
$route['products/shoes/add_material'] = 'Vendor/shoes/add_material';
$route['products/shoes/add_size_chart'] = 'Vendor/shoes/add_size_chart';
$route['products/shoes/add_class'] = 'Vendor/shoes/add_class';
$route['products/shoes/edit_class'] = 'Vendor/shoes/edit_class';
$route['products/shoes/add_house'] = 'Vendor/shoes/add_house';
$route['products/shoes/edit_house'] = 'Vendor/shoes/edit_house';
$route['products/shoes/get_houses'] = 'Vendor/shoes/get_houses';
$route['products/shoes/get_sizes'] = 'Vendor/shoes/get_sizes';
$route['products/shoes/delete_image/(:num)'] = 'Vendor/shoes/delete_image/$1';
$route['products/shoes/duplicate_uniform'] = 'Vendor/shoes/duplicate_uniform';
$route['products/shoes/toggle_status/(:num)'] = 'Vendor/shoes/toggle_status/$1';
$route['products/shoes/toggle_status'] = 'Vendor/shoes/toggle_status';

// Cloths routes under products
$route['products/cloths'] = 'Vendor/cloths/index';
$route['products/cloths/add'] = 'Vendor/cloths/add';
$route['products/cloths/edit/(:num)'] = 'Vendor/cloths/edit/$1';
$route['products/cloths/delete/(:num)'] = 'Vendor/cloths/delete/$1';
$route['products/cloths/get_sizes'] = 'Vendor/cloths/get_sizes';
$route['products/cloths/add_cloth_type'] = 'Vendor/cloths/add_cloth_type';
$route['products/cloths/add_material'] = 'Vendor/cloths/add_material';
$route['products/cloths/add_color'] = 'Vendor/cloths/add_color';
$route['products/cloths/delete_image/(:num)'] = 'Vendor/cloths/delete_image/$1';
$route['products/cloths/duplicate_cloth'] = 'Vendor/cloths/duplicate_cloth';
$route['products/cloths/toggle_status/(:num)'] = 'Vendor/cloths/toggle_status/$1';
$route['products/cloths/toggle_status'] = 'Vendor/cloths/toggle_status';

// Size charts routes
$route['size-charts'] = 'Vendor/size_charts/index';
$route['size-charts/add'] = 'Vendor/size_charts/add';
$route['size-charts/edit/(:num)'] = 'Vendor/size_charts/edit/$1';
$route['size-charts/view/(:num)'] = 'Vendor/size_charts/view/$1';
$route['size-charts/delete/(:num)'] = 'Vendor/size_charts/delete/$1';

// Master size chart image galleries (uniforms)
$route['master-size-charts'] = 'Vendor/master_size_charts/index';
$route['master-size-charts/add'] = 'Vendor/master_size_charts/add';
$route['master-size-charts/edit/(:num)'] = 'Vendor/master_size_charts/edit/$1';
$route['master-size-charts/delete/(:num)'] = 'Vendor/master_size_charts/delete/$1';
$route['master-size-charts/delete_image/(:num)'] = 'Vendor/master_size_charts/delete_image/$1';

// Stationery routes under products
$route['products/stationery'] = 'Vendor/products/stationery_index';
$route['products/stationery/add'] = 'Vendor/products/stationery_add';
$route['products/stationery/edit/(:num)'] = 'Vendor/products/stationery_edit/$1';
$route['products/stationery/duplicate'] = 'Vendor/products/stationery_duplicate';
$route['products/stationery/delete/(:num)'] = 'Vendor/products/stationery_delete/$1';
$route['products/stationery/add_category'] = 'Vendor/products/stationery_add_category';
$route['products/stationery/add_brand'] = 'Vendor/products/stationery_add_brand';
$route['products/stationery/add_colour'] = 'Vendor/products/stationery_add_colour';
$route['products/stationery/delete_image/(:num)'] = 'Vendor/products/stationery_delete_image/$1';
$route['products/stationery/import/template'] = 'Vendor/products/stationery_import_template';
$route['products/stationery/import/all'] = 'Vendor/products/stationery_import_all';
$route['products/stationery/import'] = 'Vendor/products/stationery_import';

// Textbook routes under products
$route['products/textbook'] = 'Vendor/products/textbook_index';
$route['products/textbook/add'] = 'Vendor/products/textbook_add';
$route['products/textbook/edit/(:num)'] = 'Vendor/products/textbook_edit/$1';
$route['products/textbook/duplicate'] = 'Vendor/products/textbook_duplicate';
$route['products/textbook/toggle_status/(:num)'] = 'Vendor/products/textbook_toggle_status/$1';
$route['products/textbook/delete/(:num)'] = 'Vendor/products/textbook_delete/$1';
$route['products/textbook/add_type'] = 'Vendor/products/textbook_add_type';
$route['products/textbook/add_publisher'] = 'Vendor/products/textbook_add_publisher';
$route['products/textbook/add_grade'] = 'Vendor/products/textbook_add_grade';
$route['products/textbook/add_age'] = 'Vendor/products/textbook_add_age';
$route['products/textbook/add_subject'] = 'Vendor/products/textbook_add_subject';
$route['products/textbook/delete_image/(:num)'] = 'Vendor/products/textbook_delete_image/$1';
$route['products/textbook/import/template'] = 'Vendor/products/textbook_import_template';
$route['products/textbook/import/all'] = 'Vendor/products/textbook_import_all';
$route['products/textbook/import'] = 'Vendor/products/textbook_import';

// Notebook routes under products
$route['products/notebooks'] = 'Vendor/products/notebook_index';
$route['products/notebooks/add'] = 'Vendor/products/notebook_add';
$route['products/notebooks/edit/(:num)'] = 'Vendor/products/notebook_edit/$1';
$route['products/notebooks/duplicate'] = 'Vendor/products/notebook_duplicate';
$route['products/notebooks/delete/(:num)'] = 'Vendor/products/notebook_delete/$1';
$route['products/notebooks/toggle_status/(:num)'] = 'Vendor/products/notebook_toggle_status/$1';
$route['products/notebooks/add_type'] = 'Vendor/products/notebook_add_type';
$route['products/notebooks/add_brand'] = 'Vendor/products/notebook_add_brand';
$route['products/notebooks/delete_image/(:num)'] = 'Vendor/products/notebook_delete_image/$1';
$route['products/notebooks/import/template'] = 'Vendor/products/notebook_import_template';
$route['products/notebooks/import/all'] = 'Vendor/products/notebook_import_all';
$route['products/notebooks/import'] = 'Vendor/products/notebook_import';

// Bookset routes under products/books
$route['products/books/bookset'] = 'Vendor/products/bookset_index';
$route['products/bookset'] = 'Vendor/products/bookset_index';
$route['products/bookset/copy-next-year'] = 'Vendor/products/bookset_copy_next_year';
$route['products/bookset/show-on-website/(:num)'] = 'Vendor/products/bookset_show_on_website/$1';
$route['products/bookset/edit/(:num)'] = 'Vendor/products/bookset_edit/$1';
$route['products/bookset/duplicate/(:num)'] = 'Vendor/products/bookset_duplicate/$1';
$route['products/bookset/delete/(:num)'] = 'Vendor/products/bookset_delete/$1';
$route['products/bookset/package/add_with_products'] = 'Vendor/products/bookset_package_add_with_products';
$route['products/bookset/package/add_without_products'] = 'Vendor/products/bookset_package_add_without_products';
$route['products/bookset/package/delete/(:num)'] = 'Vendor/products/bookset_package_delete/$1';
$route['products/bookset/package/add_category'] = 'Vendor/products/bookset_package_add_category';
$route['products/bookset/package/get_products'] = 'Vendor/products/bookset_package_get_products';
$route['products/bookset/package/get_products_by_type'] = 'Vendor/products/bookset_package_get_products_by_type';
$route['products/bookset/package/get_boards'] = 'Vendor/products/bookset_package_get_boards';

// Vendor Features routes
$route['features'] = 'Vendor/features/index';
$route['features/upload_image'] = 'Vendor/features/upload_image';
$route['features/delete_image'] = 'Vendor/features/delete_image';

// Vendor reports routes
$route['reports'] = 'Vendor/reports/index';
$route['reports/stock-ledger'] = 'Vendor/reports/stock_ledger';
$route['reports/get_data'] = 'Vendor/reports/get_data';
$route['reports/export/(:any)'] = 'Vendor/reports/export/$1';

// POS Staff PWA (mobile/tablet shell)
$route['pos-app'] = 'Vendor/pos_app/index';
$route['pos-app/sell'] = 'Vendor/pos_app/sell';
$route['pos-app/orders'] = 'Vendor/pos_app/orders';
$route['pos-app/order/(:any)'] = 'Vendor/pos_app/order/$1';
$route['pos-app/reverse-delivery'] = 'Vendor/pos_app/reverse_delivery';
$route['pos-app/reverse-payment'] = 'Vendor/pos_app/reverse_payment';
/* Static pos-app/manifest.webmanifest is served as a file (avoids auth HTML → PWA parse error). */
$route['pos-app/sw.js'] = 'Vendor/pos_app/service_worker';
$route['pos-app/offline'] = 'Vendor/pos_app/offline';
// Public install page (share / subdomain) — before login
$route['pos-app/get'] = 'pos_get/index';
$route['pos-app/download'] = 'pos_get/download';
$route['pos-app/app-version'] = 'pos_get/app_version';
$route['get-pos'] = 'pos_get/index';

// POS for Books (vendor web counter)
$route['pos-books'] = 'Vendor/pos_books/index';
$route['pos-books/sales'] = 'Vendor/pos_books/sales';
$route['pos-books/sales/view/(:num)'] = 'Vendor/pos_books/sales_view/$1';
$route['pos-books/search'] = 'Vendor/pos_books/search';
$route['pos-books/booksets'] = 'Vendor/pos_books/booksets';
$route['pos-books/bookset-detail/(:num)'] = 'Vendor/pos_books/bookset_detail/$1';
$route['pos-books/locations'] = 'Vendor/pos_books/locations';
$route['pos-books/schools'] = 'Vendor/pos_books/schools';
$route['pos-books/boards'] = 'Vendor/pos_books/boards';
$route['pos-books/grades'] = 'Vendor/pos_books/grades';
$route['pos-books/cities'] = 'Vendor/pos_books/cities';
$route['pos-books/customers'] = 'Vendor/pos_books/customers';
$route['pos-books/customer-addresses'] = 'Vendor/pos_books/customer_addresses';
$route['pos-books/checkout'] = 'Vendor/pos_books/checkout';
$route['pos-books/pending-order'] = 'Vendor/pos_books/pending_order';
$route['pos-books/mark-payment'] = 'Vendor/pos_books/mark_payment';
$route['pos-books/edit-order'] = 'Vendor/pos_books/edit_order';
$route['pos-books/update-order'] = 'Vendor/pos_books/update_order';
$route['pos-books/initiate-online'] = 'Vendor/pos_books/initiate_online';
$route['pos-books/verify-razorpay'] = 'Vendor/pos_books/verify_razorpay';
$route['pos-books/ccavenue-pay'] = 'Vendor/pos_books/ccavenue_pay';
$route['pos-books/ccavenue-return'] = 'Vendor/pos_books/ccavenue_return';
$route['pos-books/ccavenue-cancel'] = 'Vendor/pos_books/ccavenue_cancel';
$route['pos-books/hdfc-return'] = 'Vendor/pos_books/hdfc_return';

// Purchase In routes
$route['purchase-in/vendors'] = 'Vendor/purchase_in/vendors';
$route['purchase-in/vendors/add'] = 'Vendor/purchase_in/vendors_add';
$route['purchase-in/vendors/edit/(:num)'] = 'Vendor/purchase_in/vendors_edit/$1';
$route['purchase-in/vendors/delete/(:num)'] = 'Vendor/purchase_in/vendors_delete/$1';
$route['purchase-in/companies'] = 'Vendor/purchase_in/companies';
$route['purchase-in/companies/add'] = 'Vendor/purchase_in/companies_add';
$route['purchase-in/companies/edit/(:num)'] = 'Vendor/purchase_in/companies_edit/$1';
$route['purchase-in/companies/delete/(:num)'] = 'Vendor/purchase_in/companies_delete/$1';
// Warehouses are global (not purchase-only). Old purchase-in URLs redirect.
$route['warehouses'] = 'Vendor/warehouses/index';
$route['warehouses/add'] = 'Vendor/warehouses/add';
$route['warehouses/edit/(:num)'] = 'Vendor/warehouses/edit/$1';
$route['warehouses/delete/(:num)'] = 'Vendor/warehouses/delete/$1';
$route['warehouses/get-cities'] = 'Vendor/warehouses/get_cities';
$route['purchase-in/warehouses'] = 'Vendor/warehouses/index';
$route['purchase-in/warehouses/add'] = 'Vendor/warehouses/add';
$route['purchase-in/warehouses/edit/(:num)'] = 'Vendor/warehouses/edit/$1';
$route['purchase-in/warehouses/delete/(:num)'] = 'Vendor/warehouses/delete/$1';
$route['purchase-in/get-cities'] = 'Vendor/warehouses/get_cities';
$route['purchase-in/orders'] = 'Vendor/purchase_in/purchase_orders';
$route['purchase-in/orders/add'] = 'Vendor/purchase_in/purchase_orders_add';
$route['purchase-in/orders/view/(:num)'] = 'Vendor/purchase_in/purchase_orders_view/$1';
$route['purchase-in/orders/edit/(:num)'] = 'Vendor/purchase_in/purchase_orders_edit/$1';
$route['purchase-in/orders/delete/(:num)'] = 'Vendor/purchase_in/purchase_orders_delete/$1';
$route['purchase-in/orders/pdf/(:num)'] = 'Vendor/purchase_in/purchase_orders_pdf/$1';
$route['purchase-in/orders/save'] = 'Vendor/purchase_in/purchase_orders_save';
$route['purchase-in/requirements'] = 'Vendor/school_requirements/index';
$route['purchase-in/requirements/review'] = 'Vendor/school_requirements/review';
$route['purchase-in/requirements/po'] = 'Vendor/school_requirements/start_po';
$route['purchase-in/requirements/coverage'] = 'Vendor/school_requirements/purchase_coverage';
$route['purchase-in/requirements/create'] = 'Vendor/school_requirements/create_orders';
$route['purchase-in/party-details'] = 'Vendor/purchase_in/party_details';
$route['purchase-in/warehouses-by-company'] = 'Vendor/purchase_in/warehouses_by_company';
$route['purchase-in/product-search'] = 'Vendor/purchase_in/product_search';
$route['purchase-in/product-history'] = 'Vendor/purchase_in/product_history';
$route['purchase-in/logs'] = 'Vendor/purchase_in/activity_logs';
$route['purchase-in/receipts'] = 'Vendor/purchase_in/purchase_receipts';
$route['purchase-in/receipts/view/(:num)'] = 'Vendor/purchase_in/purchase_receipts_view/$1';
$route['purchase-in/receipts/edit/(:num)'] = 'Vendor/purchase_in/purchase_receipts_edit/$1';
$route['purchase-in/receipts/save'] = 'Vendor/purchase_in/purchase_receipts_save';
$route['purchase-in/receipts/delete/(:num)'] = 'Vendor/purchase_in/purchase_receipts_delete/$1';
$route['purchase-in/receipts/pdf/(:num)'] = 'Vendor/purchase_in/purchase_receipts_pdf/$1';
$route['purchase-in/orders/receive-data/(:num)'] = 'Vendor/purchase_in/receive_delivery_data/$1';
$route['purchase-in/orders/receive-save'] = 'Vendor/purchase_in/receive_delivery_save';
$route['purchase-in/settings'] = 'Vendor/purchase_in/settings';

// Vendor courier routes
$route['couriers'] = 'Vendor/couriers/index';
$route['couriers/add'] = 'Vendor/couriers/add';
$route['couriers/edit/(:num)'] = 'Vendor/couriers/edit/$1';
$route['couriers/delete/(:num)'] = 'Vendor/couriers/delete/$1';
$route['couriers/get_couriers'] = 'Vendor/couriers/get_couriers';
$route['couriers/get_courier_details/(:num)'] = 'Vendor/couriers/get_courier_details/$1';
$route['couriers/get_courier_orders/(:num)'] = 'Vendor/couriers/get_courier_orders/$1';
$route['couriers/toggle_status/(:num)'] = 'Vendor/couriers/toggle_status/$1';

// Site Settings routes
$route['site-settings'] = 'Vendor/SiteSettings/index';
$route['site-settings/save'] = 'Vendor/SiteSettings/save';
$route['site-settings/switch-year'] = 'Vendor/SiteSettings/switch_year';
$route['year-rollover'] = 'Vendor/Year_rollover/index';
$route['year-rollover/execute'] = 'Vendor/Year_rollover/execute';
$route['year-rollover/skip'] = 'Vendor/Year_rollover/skip';
$route['site-settings/delete-logo'] = 'Vendor/SiteSettings/delete_logo';
$route['site-settings/delete-favicon'] = 'Vendor/SiteSettings/delete_favicon';
$route['site-settings/delete-banner'] = 'Vendor/SiteSettings/delete_banner';
$route['site-settings/delete-banner-ajax/(:num)'] = 'Vendor/SiteSettings/delete_banner_ajax/$1';
$route['site-settings/add-banner-ajax'] = 'Vendor/SiteSettings/add_banner_ajax';
$route['site-settings/update-banner-ajax'] = 'Vendor/SiteSettings/update_banner_ajax';
$route['site-settings/get-banner-data/(:num)'] = 'Vendor/SiteSettings/get_banner_data/$1';
$route['site-settings/preview'] = 'Vendor/SiteSettings/preview';
$route['site-settings/receipt-templates'] = 'Vendor/SiteSettings/receipt_templates';
$route['site-settings/receipt-template/set-default'] = 'Vendor/SiteSettings/receipt_template_set_default';
$route['site-settings/receipt-template/save'] = 'Vendor/SiteSettings/receipt_template_save';
$route['site-settings/receipt-template/duplicate'] = 'Vendor/SiteSettings/receipt_template_duplicate';
$route['site-settings/receipt-template/preview'] = 'Vendor/SiteSettings/receipt_template_preview';
$route['site-settings/receipt-template/preview/(:any)'] = 'Vendor/SiteSettings/receipt_template_preview/$1';
$route['orders/print_receipt/(:any)'] = 'Vendor/orders/print_receipt/$1';

// Individual products routes
$route['products/individual-products'] = 'Vendor/products/individual_products';
$route['products/individual-products/add'] = 'Vendor/products/individual_products_add';
$route['products/individual-products/edit/(:num)'] = 'Vendor/products/individual_products_edit/$1';
$route['products/individual-products/duplicate'] = 'Vendor/products/individual_products_duplicate';
$route['products/individual-products/update/(:num)'] = 'Vendor/products/individual_products_update/$1';
$route['products/individual-products/save'] = 'Vendor/products/individual_products_save';
$route['products/individual-products/add_category'] = 'Vendor/products/individual_products_add_category';
$route['products/individual-products/update_category'] = 'Vendor/products/individual_products_update_category';
$route['products/individual-products/get_category'] = 'Vendor/products/individual_products_get_category';
$route['products/individual-products/get_subcategories'] = 'Vendor/products/individual_products_get_subcategories';
$route['products/individual-products/add_color'] = 'Vendor/products/individual_products_add_color';
$route['products/individual-products/get_sizes'] = 'Vendor/products/individual_products_get_sizes';
$route['products/individual-products/delete/(:num)'] = 'Vendor/products/individual_products_delete/$1';
$route['products/individual-products/import/template'] = 'Vendor/products/individual_products_import_template';
$route['products/individual-products/import/all'] = 'Vendor/products/individual_products_import_all';
$route['products/individual-products/import'] = 'Vendor/products/individual_products_import';
$route['products/stock_management'] = 'Vendor/products/stock_management';
$route['products/stock_management/update'] = 'Vendor/products/stock_management_update';
$route['products/stock_management/import'] = 'Vendor/products/stock_management_import';
$route['products/stock_management/import/template'] = 'Vendor/products/stock_management_import_template';
$route['products/stock_management/adjust'] = 'Vendor/products/stock_management_adjust';
$route['products/stock_management/adjust_bulk'] = 'Vendor/products/stock_management_adjust_bulk';
$route['products/stock_management/search_items'] = 'Vendor/products/stock_management_search_items';
$route['products/stock_management/filter_options'] = 'Vendor/products/stock_management_filter_options';
$route['products/stock_management/export'] = 'Vendor/products/stock_management_export';
$route['products/stock_management/item_history'] = 'Vendor/products/stock_management_item_history';
$route['products/stock_management/history'] = 'Vendor/products/stock_management_history';
$route['products/stock_management/ledger'] = 'Vendor/products/stock_management_ledger';
$route['products/stock_management/ledger_item'] = 'Vendor/products/stock_management_ledger_item';
$route['products/stock_management/ledger/export'] = 'Vendor/products/stock_management_ledger_export';
$route['products/stock_management/ledger/export_item'] = 'Vendor/products/stock_management_ledger_export_item';
$route['products/stock_management/get_out_of_stock_msg'] = 'Vendor/products/get_out_of_stock_msg';
$route['products/stock_management/update_out_of_stock_msg'] = 'Vendor/products/update_out_of_stock_msg';
$route['products/stock_transfer'] = 'Vendor/products/stock_transfer';
$route['products/stock_transfer/create'] = 'Vendor/products/stock_transfer_create';
$route['products/stock_transfer/search'] = 'Vendor/products/stock_transfer_search';
$route['products/stock_transfer/save'] = 'Vendor/products/stock_transfer_save';
$route['products/stock_management/bookset_predictions'] = 'Vendor/products/stock_management_bookset_predictions';

// Variation management routes
$route['products/variations'] = 'Vendor/products/variations';
$route['products/variations/add_type'] = 'Vendor/products/add_variation_type';
$route['products/variations/update_type/(:num)'] = 'Vendor/products/update_variation_type/$1';
$route['products/variations/delete_type/(:num)'] = 'Vendor/products/delete_variation_type/$1';
$route['products/variations/get_values'] = 'Vendor/products/get_variation_values';
$route['products/variations/add_value'] = 'Vendor/products/add_variation_value';
$route['products/variations/delete_value/(:num)'] = 'Vendor/products/delete_variation_value/$1';
$route['products/variations/generate_combinations'] = 'Vendor/products/generate_combinations';
$route['products/individual-products/(:any)'] = 'Vendor/products/individual_products/$1';

// Customers routes
$route['customers'] = 'Vendor/customers/index';
$route['customers/list'] = 'Vendor/customers/list';
$route['concerns'] = 'Vendor/concerns/index';
$route['concerns/get_concern/(:num)'] = 'Vendor/concerns/get_concern/$1';
$route['concerns/update_status'] = 'Vendor/concerns/update_status';
$route['concerns/update_admin_response'] = 'Vendor/concerns/update_admin_response';

// Product Reviews (common for all vendors — not feature-flagged)
$route['reviews'] = 'Vendor/reviews/index';
$route['reviews/get_review/(:num)'] = 'Vendor/reviews/get_review/$1';
$route['reviews/search_products'] = 'Vendor/reviews/search_products';
$route['reviews/save'] = 'Vendor/reviews/save';
$route['reviews/update_status'] = 'Vendor/reviews/update_status';
$route['reviews/delete_review'] = 'Vendor/reviews/delete_review';
$route['reviews/save_settings'] = 'Vendor/reviews/save_settings';
$route['customers/index'] = 'Vendor/customers/index';
$route['customers/get_customer_details/(:num)'] = 'Vendor/customers/get_customer_details/$1';

// Generic product routes (must be after specific product routes)
$route['products/(:any)/(:any)'] = 'Vendor/products/$1/$2'; // Products feature method routes (e.g., /products/books/add)
$route['products/(:any)'] = 'Vendor/products/index/$1'; // Products feature routes (e.g., /products/books)

// Shipping routes (must be before generic vendor catch-all)
$route['shipping/customer_invoice/(:any)'] = 'Shipping/customer_invoice/$1';
$route['shipping/(:any)'] = 'Shipping/index/$1'; // Public shipping details route (for QR code scanning)

// Generic vendor routes (must be last)
$route['(:any)/(:any)/(:any)'] = 'Vendor/$2/$3'; // Vendor controller/method routes (controller/method -> Vendor/controller/method)
$route['(:any)/(:any)'] = 'Vendor/$2'; // Vendor controller routes (controller -> Vendor/controller)

$route['default_controller'] = 'Welcome';
$route['404_override'] = '';
$route['translate_uri_dashes'] = FALSE;


$route['shiprocket_verify_login'] = 'Vendor/Orders/shiprocket_verify_login';
$route['shiprocket_pickups'] = 'Vendor/Orders/shiprocket_pickups';
$route['shiprocket_debug_payload'] = 'Vendor/Orders/shiprocket_debug_payload';
