<?php
$data = array();
$vars = get_defined_vars();
foreach ($vars as $key => $value) {
	if (!in_array($key, array('CI', 'this', 'data', 'view_data', 'vars'))) {
		$data[$key] = $value;
	}
}
?>
<?php $this->load->view('school_admin/layouts/header_template', $data); ?>
<?php $this->load->view('school_admin/layouts/sidebar_template', $data); ?>

<div class="page-wrapper">
	<div class="content">
		<?php echo erp_flash_toastr_script(); ?>
		<?php echo isset($content) ? $content : ''; ?>
	</div>
</div>


<?php $this->load->view('school_admin/layouts/footer_template', $data); ?>
