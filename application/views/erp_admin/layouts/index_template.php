<?php
/**
 * Main Layout Template for ERP Admin
 * 
 * This file includes header, sidebar, content, and footer
 * All pages should use this layout
 */
// Reconstruct $data array from extracted variables
// CodeIgniter automatically extracts the data array keys as variables
// So we need to reconstruct it for passing to child views
$data = array();
// Get all defined variables
$vars = get_defined_vars();
// Filter out system variables and reconstruct data array
foreach ($vars as $key => $value) {
	// Skip CodeIgniter system variables
	if (!in_array($key, array('CI', 'this', 'data', 'view_data', 'vars'))) {
		$data[$key] = $value;
	}
}
?>
<?php $this->load->view('erp_admin/layouts/header_template', $data); ?>
<?php $this->load->view('erp_admin/layouts/sidebar_template', $data); ?>

<div class="page-wrapper">
	<div class="content">
		<?php echo erp_flash_toastr_script(); ?>
		<?php echo isset($content) ? $content : ''; ?>
	</div>
</div>


<?php $this->load->view('erp_admin/layouts/footer_template', $data); ?>
