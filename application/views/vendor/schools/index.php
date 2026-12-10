<?php
ob_start();
?>
<a href="<?php echo base_url('schools/add'); ?>" class="btn btn-primary btn-sm">
	<i class="isax isax-add me-1"></i>Add New School
</a>
<?php
$schools_actions = ob_get_clean();
$this->load->view('vendor/layouts/partials/page_topbar', array(
	'title' => 'Manage Schools',
	'subtitle' => 'Home · Schools · Manage Schools',
	'back_url' => base_url('dashboard'),
	'actions_html' => $schools_actions
));
?>

<?php echo form_open(base_url('schools'), array('method' => 'get', 'class' => 'erp-filter-bar')); ?>
	<div class="erp-filter-row">
		<div class="erp-filter-field is-search">
			<label class="erp-filter-label">Search</label>
			<div class="erp-filter-search">
				<i class="isax isax-search-normal-1"></i>
				<input type="text" name="search" class="form-control" value="<?php echo isset($filters['search']) ? htmlspecialchars($filters['search']) : ''; ?>" placeholder="School name, board, email...">
			</div>
		</div>
		<div class="erp-filter-field">
			<label class="erp-filter-label">Status</label>
			<select name="status" class="form-select" onchange="this.form.submit()">
				<option value="">All Status</option>
				<option value="active" <?php echo (isset($filters['status']) && $filters['status'] == 'active') ? 'selected' : ''; ?>>Active</option>
				<option value="inactive" <?php echo (isset($filters['status']) && $filters['status'] == 'inactive') ? 'selected' : ''; ?>>Inactive</option>
				<option value="suspended" <?php echo (isset($filters['status']) && $filters['status'] == 'suspended') ? 'selected' : ''; ?>>Suspended</option>
			</select>
		</div>
		<div class="erp-filter-actions">
			<button type="submit" class="btn btn-primary btn-sm">Filter</button>
			<a href="<?php echo base_url('schools'); ?>" class="erp-filter-reset">
				<i class="isax isax-refresh"></i> Reset
			</a>
		</div>
	</div>
<?php echo form_close(); ?>

<div class="erp-table-card card">
	<div class="erp-table-card-head">
		<h6>Schools</h6>
		<div class="erp-table-meta"><?php echo (int)$total_schools; ?> total</div>
	</div>
	<div class="card-body pt-0">
		<div class="table-responsive">
			<table class="table table-hover align-middle erp-table">
				<thead>
					<tr>
						<th>SR No.</th>
						<th>School Image</th>
						<th>School Name</th>
						<th>Board</th>
						<th>
							Order Block?
							<span class="erp-th-info" data-bs-toggle="tooltip" data-bs-placement="top" title="When ON, new online orders for this school are blocked.">
								<i class="isax isax-info-circle"></i>
							</span>
						</th>
						<th>
							National Delivery Block?
							<span class="erp-th-info" data-bs-toggle="tooltip" data-bs-placement="top" title="When ON, national / courier delivery is blocked for this school. Local or school delivery may still apply.">
								<i class="isax isax-info-circle"></i>
							</span>
						</th>
						<th>
							Payment options
							<span class="erp-th-info" data-bs-toggle="tooltip" data-bs-placement="top" title="Pay online only, pay later only, or allow customers to choose either at checkout.">
								<i class="isax isax-info-circle"></i>
							</span>
						</th>
						<th>
							Private Bookset
							<span class="erp-th-info" data-bs-toggle="tooltip" data-bs-placement="top" title="When ON, this school's booksets are hidden from public listings. They remain reachable only via the school's unique / short URL.">
								<i class="isax isax-info-circle"></i>
							</span>
						</th>
						<th class="text-center">
							School Delivery
							<span class="erp-th-info" data-bs-toggle="tooltip" data-bs-placement="top" title="Deliver at school. Change via Actions → Delivery Options.">
								<i class="isax isax-info-circle"></i>
							</span>
						</th>
						<th class="text-center">
							Home Delivery
							<span class="erp-th-info" data-bs-toggle="tooltip" data-bs-placement="top" title="Deliver at home. Change via Actions → Delivery Options.">
								<i class="isax isax-info-circle"></i>
							</span>
						</th>
						<th class="text-center">
							Store Pickup
							<span class="erp-th-info" data-bs-toggle="tooltip" data-bs-placement="top" title="Collect at store. Change via Actions → Delivery Options.">
								<i class="isax isax-info-circle"></i>
							</span>
						</th>
						<th class="text-center">
							Stall
							<span class="erp-th-info" data-bs-toggle="tooltip" data-bs-placement="top" title="Collect from stall (exclusive). Change via Actions → Delivery Options.">
								<i class="isax isax-info-circle"></i>
							</span>
						</th>
						<th>
							Status
							<span class="erp-th-info" data-bs-toggle="tooltip" data-bs-placement="top" title="Active schools appear in the system and can be used for orders. Inactive schools are disabled.">
								<i class="isax isax-info-circle"></i>
							</span>
						</th>
						<th>Created</th>
						<th class="text-end">Actions</th>
					</tr>
				</thead>
				<tbody>
					<?php if (!empty($schools)): ?>
						<?php $sr_no = (($current_page - 1) * $per_page) + 1; foreach ($schools as $school): ?>
							<tr>
								<td><?php echo $sr_no++; ?></td>
								<td>
									
									<?php if (!empty($school['thumbnail'])): ?>
										<?php
										$stored_path = trim($school['thumbnail']);
										if (strpos($stored_path, 'http://') === 0 || strpos($stored_path, 'https://') === 0) {
											$image_url = $stored_path;
										} else {
											$image_url = get_vendor_domain_url().'/' . $stored_path;
										}
										?>
										<img src="<?php echo $image_url; ?>" alt="<?php echo htmlspecialchars($school['school_name']); ?>" style="width: 50px; height: 50px; object-fit: cover; border-radius: 4px;" onerror="this.onerror=null; this.src='<?php echo base_url('assets/template/img/placeholder-image.png'); ?>'">
									<?php else: ?>
										<div style="width: 50px; height: 50px; background: #f0f0f0; border-radius: 4px; display: flex; align-items: center; justify-content: center;">
											<i class="isax isax-building" style="font-size: 24px; color: #999;"></i>
										</div>
									<?php endif; ?>
								</td>
								<td class="text-nowrap">
									<strong><?php echo htmlspecialchars($school['school_name']); ?></strong><?php if ($school['affiliation_no']): ?><span class="text-muted"> · Aff: <?php echo htmlspecialchars($school['affiliation_no']); ?></span><?php endif; ?>
								</td>
								<td>
									<?php if (!empty($school['school_board_names'])): ?>
										<?php echo htmlspecialchars($school['school_board_names']); ?>
									<?php else: ?>
										<span class="text-muted">No boards assigned</span>
									<?php endif; ?>
								</td>
								<td>
									<div class="form-check form-switch">
										<input class="form-check-input payment-block-toggle border-primary" type="checkbox" 
											data-school-id="<?php echo $school['id']; ?>"
											<?php echo (isset($school['is_block_payment']) && $school['is_block_payment'] == 1) ? 'checked' : ''; ?>>
									</div>
								</td>
								<td>
									<div class="form-check form-switch">
										<input class="form-check-input national-block-toggle border-primary" type="checkbox"
											data-school-id="<?php echo $school['id']; ?>"
											<?php echo (isset($school['is_national_block']) && $school['is_national_block'] == 1) ? 'checked' : ''; ?>>
									</div>
								</td>
								<td class="text-nowrap">
									<?php $pay_mode = isset($school['is_payment_required']) ? (int)$school['is_payment_required'] : 1; ?>
									<div class="pay-mode-radios" data-school-id="<?php echo (int)$school['id']; ?>" data-prev-value="<?php echo $pay_mode; ?>">
										<label class="pay-mode-opt" title="Pay online only">
											<input type="radio" name="pay_mode_<?php echo (int)$school['id']; ?>" value="1" <?php echo $pay_mode === 1 ? 'checked' : ''; ?>>
											<span class="pay-mode-dot"></span>
											<span class="pay-mode-lbl">Online</span>
										</label>
										<label class="pay-mode-opt" title="Pay later only">
											<input type="radio" name="pay_mode_<?php echo (int)$school['id']; ?>" value="0" <?php echo $pay_mode === 0 ? 'checked' : ''; ?>>
											<span class="pay-mode-dot"></span>
											<span class="pay-mode-lbl">Later</span>
										</label>
										<label class="pay-mode-opt" title="Pay online or later">
											<input type="radio" name="pay_mode_<?php echo (int)$school['id']; ?>" value="2" <?php echo $pay_mode === 2 ? 'checked' : ''; ?>>
											<span class="pay-mode-dot"></span>
											<span class="pay-mode-lbl">Both</span>
										</label>
									</div>
								</td>
								<td>
									<div class="form-check form-switch">
										<input class="form-check-input private-bookset-toggle border-primary" type="checkbox"
											data-school-id="<?php echo $school['id']; ?>"
											<?php echo (!empty($school['is_private_bookset'])) ? 'checked' : ''; ?>
											title="Hide from public listings; unique URL still works">
									</div>
								</td>
								<?php
								$del_stall = !empty($school['deliver_at_stall']);
								$del_school = !$del_stall && !empty($school['deliver_at_school']);
								$del_home = !$del_stall && (!isset($school['deliver_at_home']) || (int) $school['deliver_at_home'] === 1);
								$del_store = !$del_stall && !empty($school['deliver_at_store']);
								?>
								<td class="text-center school-delivery-cell" data-school-id="<?php echo (int) $school['id']; ?>" data-deliver-key="school">
									<span class="school-del-mark <?php echo $del_school ? 'is-on' : 'is-off'; ?>" title="<?php echo $del_school ? 'School delivery ON' : 'School delivery OFF'; ?>">
										<i class="isax <?php echo $del_school ? 'isax-tick-circle' : 'isax-close-circle'; ?>"></i>
										<span><?php echo $del_school ? 'ON' : 'OFF'; ?></span>
									</span>
								</td>
								<td class="text-center school-delivery-cell" data-school-id="<?php echo (int) $school['id']; ?>" data-deliver-key="home">
									<span class="school-del-mark <?php echo $del_home ? 'is-on' : 'is-off'; ?>" title="<?php echo $del_home ? 'Home delivery ON' : 'Home delivery OFF'; ?>">
										<i class="isax <?php echo $del_home ? 'isax-tick-circle' : 'isax-close-circle'; ?>"></i>
										<span><?php echo $del_home ? 'ON' : 'OFF'; ?></span>
									</span>
								</td>
								<td class="text-center school-delivery-cell" data-school-id="<?php echo (int) $school['id']; ?>" data-deliver-key="store">
									<span class="school-del-mark <?php echo $del_store ? 'is-on' : 'is-off'; ?>" title="<?php echo $del_store ? 'Store pickup ON' : 'Store pickup OFF'; ?>">
										<i class="isax <?php echo $del_store ? 'isax-tick-circle' : 'isax-close-circle'; ?>"></i>
										<span><?php echo $del_store ? 'ON' : 'OFF'; ?></span>
									</span>
								</td>
								<td class="text-center school-delivery-cell" data-school-id="<?php echo (int) $school['id']; ?>" data-deliver-key="stall">
									<span class="school-del-mark <?php echo $del_stall ? 'is-on' : 'is-off'; ?>" title="<?php echo $del_stall ? 'Stall collection ON' : 'Stall collection OFF'; ?>">
										<i class="isax <?php echo $del_stall ? 'isax-tick-circle' : 'isax-close-circle'; ?>"></i>
										<span><?php echo $del_stall ? 'ON' : 'OFF'; ?></span>
									</span>
								</td>
								<td>
									<div class="form-check form-switch">
										<input class="form-check-input status-toggle border-primary" type="checkbox" 
											data-school-id="<?php echo $school['id']; ?>"
											<?php echo ($school['status'] == 'active') ? 'checked' : ''; ?>>
									</div>
								</td>
								<td><?php echo date('d M Y', strtotime($school['created_at'])); ?></td>
								<td class="text-end">
									<div class="dropdown erp-row-actions d-inline-block">
										<button type="button"
											class="btn btn-sm erp-kebab-btn"
											data-bs-toggle="dropdown"
											data-bs-auto-close="true"
											data-bs-popper-config='{"strategy":"fixed","modifiers":[{"name":"preventOverflow","options":{"boundary":"viewport","padding":8}},{"name":"flip","options":{"fallbackPlacements":["top-end","bottom-start","top-start"]}}]}'
											aria-expanded="false"
											title="Actions">
											<span class="erp-kebab-dots" aria-hidden="true"></span>
										</button>
										<ul class="dropdown-menu dropdown-menu-end shadow-sm">
											<li>
												<button type="button" class="dropdown-item share-unique-url-btn"
													data-school-id="<?php echo (int) $school['id']; ?>"
													data-url="<?php echo htmlspecialchars(isset($school['unique_url']) ? $school['unique_url'] : ''); ?>"
													data-school-name="<?php echo htmlspecialchars($school['school_name']); ?>">
													<i class="isax isax-share me-2"></i>Share Short URL
												</button>
											</li>
											<li>
												<button type="button" class="dropdown-item qr-school-btn" data-school-id="<?php echo (int)$school['id']; ?>" title="QR opens the books / products list for this school">
													<i class="isax isax-scan-barcode me-2"></i>Download Books List QR
												</button>
											</li>
											<li>
												<a class="dropdown-item" href="<?php echo base_url('schools/download_bookset_qr/' . (int)$school['id']); ?>">
													<i class="isax isax-book me-2"></i>Download Bookset QR
												</a>
											</li>
											<li>
												<button type="button" class="dropdown-item view-school-btn" data-school-id="<?php echo (int)$school['id']; ?>">
													<i class="isax isax-eye me-2"></i>View Details
												</button>
											</li>
											<li>
												<button type="button"
													class="dropdown-item delivery-options-btn"
													data-school-id="<?php echo (int)$school['id']; ?>"
													data-school-name="<?php echo htmlspecialchars($school['school_name'], ENT_QUOTES, 'UTF-8'); ?>"
													data-deliver-school="<?php echo (!empty($school['deliver_at_school'])) ? '1' : '0'; ?>"
													data-deliver-home="<?php echo (!isset($school['deliver_at_home']) || (int)$school['deliver_at_home'] === 1) ? '1' : '0'; ?>"
													data-deliver-store="<?php echo (!empty($school['deliver_at_store'])) ? '1' : '0'; ?>"
													data-deliver-stall="<?php echo (!empty($school['deliver_at_stall'])) ? '1' : '0'; ?>"
													data-stall-note="<?php echo htmlspecialchars((string)(isset($school['stall_note']) ? $school['stall_note'] : ''), ENT_QUOTES, 'UTF-8'); ?>"
													data-default-stall-id="<?php echo (int)(isset($school['default_stall_id']) ? $school['default_stall_id'] : 0); ?>">
													<i class="isax isax-truck me-2"></i>Delivery Options
												</button>
											</li>
											<li>
												<a class="dropdown-item" href="<?php echo base_url('schools/edit/' . $school['id']); ?>">
													<i class="isax isax-edit me-2"></i>Edit
												</a>
											</li>
											<li><hr class="dropdown-divider"></li>
											<li>
												<a class="dropdown-item text-danger" href="<?php echo base_url('schools/delete/' . $school['id']); ?>" onclick="return confirm('Are you sure you want to delete this school?');">
													<i class="isax isax-trash me-2"></i>Delete
												</a>
											</li>
										</ul>
									</div>
								</td>
							</tr>
						<?php endforeach; ?>
					<?php else: ?>
						<?php
						ob_start();
						?>
						<a href="<?php echo base_url('schools/add'); ?>" class="btn btn-sm btn-primary">Add your first school</a>
						<?php
						$empty_action = ob_get_clean();
						$this->load->view('vendor/layouts/partials/empty_state', array(
							'colspan' => 14,
							'icon' => 'building',
							'message' => 'No schools found.',
							'action_html' => $empty_action
						));
						?>
					<?php endif; ?>
				</tbody>
			</table>
		</div>
		
		<?php if (!empty($schools)): ?>
			<div class="erp-pager">
				<div class="erp-pager-meta">
					<?php
					$per = isset($per_page) ? (int)$per_page : 10;
					$from = (($current_page - 1) * $per) + 1;
					$to = min((int)$total_schools, $current_page * $per);
					echo 'Showing ' . $from . '–' . $to . ' of ' . (int)$total_schools;
					?>
				</div>
				<?php if ($total_pages > 1): ?>
					<nav aria-label="Page navigation">
						<ul class="pagination mb-0">
							<?php if ($current_page > 1): ?>
								<li class="page-item">
									<a class="page-link" href="<?php echo base_url('schools?' . http_build_query(array_merge($filters, array('page' => $current_page - 1)))); ?>" aria-label="Previous">&lsaquo;</a>
								</li>
							<?php else: ?>
								<li class="page-item disabled">
									<span class="page-link">&lsaquo;</span>
								</li>
							<?php endif; ?>
							
							<?php for ($i = 1; $i <= $total_pages; $i++): ?>
								<?php if ($i == $current_page): ?>
									<li class="page-item active">
										<span class="page-link"><?php echo $i; ?></span>
									</li>
								<?php else: ?>
									<li class="page-item">
										<a class="page-link" href="<?php echo base_url('schools?' . http_build_query(array_merge($filters, array('page' => $i)))); ?>"><?php echo $i; ?></a>
									</li>
								<?php endif; ?>
							<?php endfor; ?>
							
							<?php if ($current_page < $total_pages): ?>
								<li class="page-item">
									<a class="page-link" href="<?php echo base_url('schools?' . http_build_query(array_merge($filters, array('page' => $current_page + 1)))); ?>" aria-label="Next">&rsaquo;</a>
								</li>
							<?php else: ?>
								<li class="page-item disabled">
									<span class="page-link">&rsaquo;</span>
								</li>
							<?php endif; ?>
						</ul>
					</nav>
				<?php else: ?>
					<div></div>
				<?php endif; ?>
			</div>
		<?php endif; ?>
	</div>
</div>

<!-- Unique URL Share Modal -->
<div class="modal fade" id="uniqueUrlShareModal" tabindex="-1" aria-labelledby="uniqueUrlShareModalLabel" aria-hidden="true">
	<div class="modal-dialog modal-dialog-centered modal-sm">
		<div class="modal-content">
			<div class="modal-header py-2">
				<h6 class="modal-title mb-0" id="uniqueUrlShareModalLabel">Share Short URL</h6>
				<button type="button" class="btn-close btn-close-sm" data-bs-dismiss="modal" aria-label="Close"></button>
			</div>
			<div class="modal-body py-3">
				<p class="small text-muted mb-2" id="uniqueUrlSchoolName"></p>
				<p class="small text-muted mb-2">Short URL (for SMS)</p>
				<div class="input-group input-group-sm mb-3">
					<input type="text" class="form-control" id="uniqueUrlInput" readonly>
				</div>
				<div class="d-grid gap-2">
					<button type="button" class="btn btn-outline-primary btn-sm" id="uniqueUrlCopyBtn">
						<i class="isax isax-copy me-1"></i>Copy URL
					</button>
					<a href="#" target="_blank" rel="noopener noreferrer" class="btn btn-success btn-sm" id="uniqueUrlWhatsAppBtn">
						<i class="isax isax-send-2 me-1"></i>Share on WhatsApp
					</a>
					<button type="button" class="btn btn-outline-secondary btn-sm" id="uniqueUrlRegenerateBtn">
						<i class="isax isax-refresh me-1"></i>Regenerate Short URL
					</button>
				</div>
			</div>
		</div>
	</div>
</div>

<!-- School Details Modal -->
<div class="modal fade" id="schoolDetailsModal" tabindex="-1" aria-labelledby="schoolDetailsModalLabel" aria-hidden="true">
	<div class="modal-dialog modal-lg modal-dialog-scrollable">
		<div class="modal-content">
			<div class="modal-header py-2">
				<h6 class="modal-title mb-0" id="schoolDetailsModalLabel">School Details</h6>
				<button type="button" class="btn-close btn-close-sm" data-bs-dismiss="modal" aria-label="Close"></button>
			</div>
			<div class="modal-body py-2" id="schoolDetailsContent" style="max-height: 70vh; overflow-y: auto;">
				<div class="text-center py-4">
					<div class="spinner-border spinner-border-sm text-primary" role="status">
						<span class="visually-hidden">Loading...</span>
					</div>
					<p class="mt-2 text-muted small">Loading school details...</p>
				</div>
			</div>
			<div class="modal-footer py-2">
				<button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Close</button>
			</div>
		</div>
	</div>
</div>

<!-- School QR Code Modal -->
<div class="modal fade" id="qrCodeModal" tabindex="-1" aria-labelledby="qrCodeModalLabel" aria-hidden="true">
	<div class="modal-dialog modal-lg modal-dialog-scrollable">
		<div class="modal-content">
			<div class="modal-header py-2">
				<h6 class="modal-title mb-0" id="qrCodeModalLabel">Download Books List QR Code</h6>
				<button type="button" class="btn-close btn-close-sm" data-bs-dismiss="modal" aria-label="Close"></button>
			</div>
			<div class="modal-body py-3" id="qrCodeContent" style="max-height: 70vh; overflow-y: auto;">
				<!-- Dynamic content loaded via JS -->
			</div>
			<div class="modal-footer py-2">
				<button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Close</button>
			</div>
		</div>
	</div>
</div>

<?php
$_all_active_stalls = array();
$_school_stalls_map = array();
if (isset($this) && isset($this->db) && $this->db->table_exists('erp_purchase_warehouses')) {
	$_st_rows = $this->db->select('id, warehouse_name, school_id')
		->from('erp_purchase_warehouses')
		->where('is_stall', 1)
		->where('status', 1)
		->order_by('warehouse_name', 'ASC')
		->get()->result_array();
	$_stall_by_id = array();
	foreach ($_st_rows as $_sr) {
		$_sid = (int)$_sr['id'];
		$_snm = (string)$_sr['warehouse_name'];
		$_entry = array('id' => $_sid, 'name' => $_snm);
		$_all_active_stalls[] = $_entry;
		$_stall_by_id[$_sid] = $_entry;
		if (!empty($_sr['school_id'])) {
			$_sc_k = (string)(int)$_sr['school_id'];
			if (!isset($_school_stalls_map[$_sc_k])) $_school_stalls_map[$_sc_k] = array();
			$_school_stalls_map[$_sc_k][$_sid] = $_entry;
		}
	}
	if ($this->db->table_exists('erp_stall_schools')) {
		$_map_rows = $this->db->select('stall_id, school_id')->from('erp_stall_schools')->get()->result_array();
		foreach ($_map_rows as $_mr) {
			$_sid = (int)$_mr['stall_id'];
			$_sc_k = (string)(int)$_mr['school_id'];
			if (isset($_stall_by_id[$_sid])) {
				if (!isset($_school_stalls_map[$_sc_k])) $_school_stalls_map[$_sc_k] = array();
				$_school_stalls_map[$_sc_k][$_sid] = $_stall_by_id[$_sid];
			}
		}
	}
	foreach ($_school_stalls_map as $_sc_k => $_arr) {
		$_school_stalls_map[$_sc_k] = array_values($_arr);
	}
}
?>
<script>
window.__allActiveStalls = <?php echo json_encode($_all_active_stalls); ?>;
window.__schoolStallsMap = <?php echo json_encode($_school_stalls_map); ?>;
</script>
<div class="modal fade" id="deliveryOptionsModal" tabindex="-1" aria-labelledby="deliveryOptionsModalLabel" aria-hidden="true">
	<div class="modal-dialog modal-dialog-centered">
		<div class="modal-content">
			<div class="modal-header py-2">
				<h6 class="modal-title mb-0" id="deliveryOptionsModalLabel">Delivery Options — <span id="do_school_name"></span></h6>
				<button type="button" class="btn-close btn-close-sm" data-bs-dismiss="modal" aria-label="Close"></button>
			</div>
			<div class="modal-body py-3">
				<input type="hidden" id="do_school_id" value="">
				<p class="text-muted small mb-3" id="do_help_text">School and Home cannot both be on — choose one. Store can be combined with either. Stall turns off all other options. At least one option is required.</p>
				<div class="form-check form-switch mb-3" id="do_wrap_school">
					<input class="form-check-input border-primary" type="checkbox" id="do_deliver_school">
					<label class="form-check-label" for="do_deliver_school"><strong>Deliver at school</strong><br><span class="text-muted small">Collect from school · student details · no delivery charge</span></label>
				</div>
				<div class="form-check form-switch mb-3" id="do_wrap_home">
					<input class="form-check-input border-primary" type="checkbox" id="do_deliver_home" checked>
					<label class="form-check-label" for="do_deliver_home"><strong>Deliver at home</strong><br><span class="text-muted small">Customer address · delivery charge applies</span></label>
				</div>
				<div class="form-check form-switch mb-3" id="do_wrap_store">
					<input class="form-check-input border-primary" type="checkbox" id="do_deliver_store">
					<label class="form-check-label" for="do_deliver_store"><strong>Collect at store</strong><br><span class="text-muted small">Can work with school or home · Profile store address · no delivery charge</span></label>
				</div>
				<div id="do_store_preview_wrap" class="p-2 rounded border bg-light mb-3" style="display:none;">
					<div class="d-flex align-items-center justify-content-between mb-1">
						<label for="do_store_address_input" class="small fw-semibold mb-0">Store Pickup Address</label>
						<span id="do_store_addr_badge" class="badge bg-secondary-subtle text-secondary" style="font-size:0.68rem;">From Profile</span>
					</div>
					<textarea id="do_store_address_input" class="form-control form-control-sm mb-2" rows="3" placeholder="Enter store pickup address shown on storefront checkout..."></textarea>
					<div class="row g-2 align-items-center">
						<div class="col-6">
							<input type="text" id="do_store_pincode_input" class="form-control form-control-sm" maxlength="20" placeholder="Pincode">
						</div>
						<div class="col-6 text-end">
							<button type="button" class="btn btn-link btn-sm p-0 text-decoration-none" id="do_reset_profile_addr_btn" style="font-size:0.75rem;">Reset to Profile address</button>
						</div>
					</div>
					<div class="text-muted mt-1" style="font-size:0.74rem;">Shown to customers at storefront checkout. Editing here does <strong>not</strong> change your Profile address.</div>
				</div>
				<hr class="my-2">
				<div class="form-check form-switch mb-0" id="do_wrap_stall">
					<input class="form-check-input border-primary" type="checkbox" id="do_deliver_stall">
					<label class="form-check-label" for="do_deliver_stall"><strong>Collect from stall</strong><br><span class="text-muted small">Exclusive · turns off school, home, and store above</span></label>
				</div>
				<div id="do_stall_note_wrap" class="mt-2 p-2 rounded border bg-light" style="display:none;">
					<div class="mb-2">
						<label for="do_default_stall_select" class="form-label mb-1" style="font-size:0.78rem;font-weight:600;">Send Stall Orders To</label>
						<select id="do_default_stall_select" class="form-select form-select-sm">
							<option value="">— Select Stall —</option>
						</select>
						<div class="text-muted mt-1" style="font-size:0.72rem;">Choose which stall receives website orders for this school.</div>
					</div>
					<label for="do_stall_note_input" class="form-label mb-1" style="font-size:0.78rem;font-weight:600;">Stall Note (optional)</label>
					<textarea id="do_stall_note_input" class="form-control form-control-sm" rows="2" placeholder="e.g. Stall near Gate 2, open 9 AM – 5 PM…"></textarea>
					<div class="text-muted mt-1" style="font-size:0.74rem;">Shown to customers in the stall pickup notice at storefront checkout.</div>
				</div>
			</div>
			<div class="modal-footer py-2">
				<button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Cancel</button>
				<button type="button" class="btn btn-sm btn-primary" id="do_save_btn">Save</button>
			</div>
		</div>
	</div>
</div>

<style>
.badge-sm {
	font-size: 0.7rem;
	padding: 0.25em 0.5em;
}
.qr-grid {
	display: grid;
	grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
	gap: 1.5rem;
	justify-items: center;
	margin-top: 1rem;
}
.qr-card {
	background: #fff;
	border: 1px solid #e2e8f0;
	border-radius: 12px;
	padding: 1rem;
	text-align: center;
	box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05), 0 2px 4px -1px rgba(0,0,0,0.02);
	transition: all 0.2s ease-in-out;
	width: 100%;
	max-width: 240px;
}
.qr-card:hover {
	transform: translateY(-4px);
	box-shadow: 0 10px 15px -3px rgba(0,0,0,0.1), 0 4px 6px -2px rgba(0,0,0,0.05);
	border-color: #cbd5e1;
}
.qr-placeholder {
	width: 100%;
	height: 140px;
	margin-bottom: 0.75rem;
	border-radius: 8px;
	border: 1px solid #e2e8f0;
	background: #f8fafc;
	display: flex;
	align-items: center;
	justify-content: center;
}
.qr-placeholder i {
	font-size: 2.8rem;
	color: #64748b;
}
.qr-card-title {
	font-size: 0.9rem;
	font-weight: 600;
	color: #1e293b;
	margin-bottom: 0.25rem;
	line-height: 1.25;
}
.qr-card-subtitle {
	font-size: 0.75rem;
	color: #64748b;
	margin-bottom: 0.75rem;
}
.qr-card .btn-download {
	width: 100%;
	font-weight: 500;
	font-size: 0.8rem;
}
.school-del-mark {
	display: inline-flex;
	align-items: center;
	justify-content: center;
	gap: 0.25rem;
	padding: 0.2rem 0.5rem;
	border-radius: 999px;
	font-size: 0.72rem;
	font-weight: 600;
	line-height: 1.1;
	white-space: nowrap;
}
.school-del-mark i {
	font-size: 0.9rem;
	line-height: 1;
}
.school-del-mark.is-on {
	color: #15803d;
	background: #ecfdf5;
}
.school-del-mark.is-off {
	color: #b91c1c;
	background: #fef2f2;
}
.pay-mode-radios {
	display: inline-flex;
	align-items: center;
	gap: 0.55rem;
	flex-wrap: nowrap;
}
.pay-mode-opt {
	display: inline-flex;
	align-items: center;
	gap: 0.28rem;
	margin: 0;
	cursor: pointer;
	user-select: none;
	font-size: 0.72rem;
	font-weight: 600;
	color: #64748b;
	line-height: 1;
}
.pay-mode-opt input {
	position: absolute;
	opacity: 0;
	pointer-events: none;
}
.pay-mode-dot {
	width: 14px;
	height: 14px;
	border-radius: 50%;
	border: 2px solid #cbd5e1;
	background: #fff;
	box-sizing: border-box;
	flex: 0 0 auto;
	transition: border-color 0.15s ease, box-shadow 0.15s ease, background 0.15s ease;
}
.pay-mode-opt:hover .pay-mode-dot {
	border-color: #94a3b8;
}
.pay-mode-opt input:checked + .pay-mode-dot {
	border-color: #5b4dff;
	background: radial-gradient(circle at center, #5b4dff 0 38%, #fff 42% 100%);
	box-shadow: 0 0 0 2px rgba(91, 77, 255, 0.12);
}
.pay-mode-opt input:checked ~ .pay-mode-lbl {
	color: #312e81;
}
.pay-mode-lbl {
	white-space: nowrap;
}
#do_wrap_school.is-disabled,
#do_wrap_home.is-disabled,
#do_wrap_store.is-disabled {
	opacity: 0.45;
	pointer-events: none;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
	// Payment Block Toggle
	document.querySelectorAll('.payment-block-toggle').forEach(function(toggle) {
		toggle.addEventListener('change', function() {
			const schoolId = this.getAttribute('data-school-id');
			const isBlocked = this.checked ? 1 : 0;
			
			fetch('<?php echo base_url('schools/toggle_payment_block'); ?>', {
				method: 'POST',
				headers: {
					'Content-Type': 'application/x-www-form-urlencoded',
				},
				body: 'school_id=' + schoolId + '&status=' + isBlocked
			})
			.then(response => response.json())
			.then(data => {
				if (data.status === 'success') {
					// Show success message if needed
					console.log(data.message);
				} else {
					// Revert toggle on error
					this.checked = !this.checked;
					alert(data.message || 'Failed to update payment block status');
				}
			})
			.catch(error => {
				console.error('Error:', error);
				this.checked = !this.checked;
				alert('An error occurred. Please try again.');
			});
		});
	});

	// National Delivery Block Toggle
	document.querySelectorAll('.national-block-toggle').forEach(function(toggle) {
		toggle.addEventListener('change', function() {
			const schoolId = this.getAttribute('data-school-id');
			const isBlocked = this.checked ? 1 : 0;
			
			fetch('<?php echo base_url('schools/toggle_national_block'); ?>', {
				method: 'POST',
				headers: {
					'Content-Type': 'application/x-www-form-urlencoded',
				},
				body: 'school_id=' + schoolId + '&status=' + isBlocked
			})
			.then(response => response.json())
			.then(data => {
				if (data.status === 'success') {
					// Show success message if needed
					console.log(data.message);
				} else {
					// Revert toggle on error
					this.checked = !this.checked;
					alert(data.message || 'Failed to update national delivery block status');
				}
			})
			.catch(error => {
				console.error('Error:', error);
				this.checked = !this.checked;
				alert('An error occurred. Please try again.');
			});
		});
	});

	// Payment options: 1 = online, 0 = later, 2 = both (circle radios)
	document.querySelectorAll('.pay-mode-radios').forEach(function(group) {
		group.querySelectorAll('input[type="radio"]').forEach(function(radio) {
			radio.addEventListener('change', function() {
				if (!this.checked) return;
				var schoolId = group.getAttribute('data-school-id');
				var status = parseInt(this.value, 10);
				var prev = group.getAttribute('data-prev-value');
				if (prev === null || prev === undefined) prev = String(status);
				group.setAttribute('data-prev-value', String(status));

				fetch('<?php echo base_url('schools/toggle_payment_required'); ?>', {
					method: 'POST',
					headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
					body: 'school_id=' + schoolId + '&status=' + status
				})
				.then(function(response) { return response.json(); })
				.then(function(data) {
					if (data.status === 'success') {
						console.log(data.message);
						return;
					}
					var revert = group.querySelector('input[value="' + prev + '"]');
					if (revert) revert.checked = true;
					group.setAttribute('data-prev-value', prev);
					alert(data.message || 'Failed to update payment options');
				})
				.catch(function(error) {
					console.error('Error:', error);
					var revert = group.querySelector('input[value="' + prev + '"]');
					if (revert) revert.checked = true;
					group.setAttribute('data-prev-value', prev);
					alert('An error occurred. Please try again.');
				});
			});
		});
	});

	// Private Bookset Toggle
	document.querySelectorAll('.private-bookset-toggle').forEach(function(toggle) {
		toggle.addEventListener('change', function() {
			const schoolId = this.getAttribute('data-school-id');
			const isPrivate = this.checked ? 1 : 0;

			fetch('<?php echo base_url('schools/toggle_private_bookset'); ?>', {
				method: 'POST',
				headers: {
					'Content-Type': 'application/x-www-form-urlencoded',
				},
				body: 'school_id=' + schoolId + '&status=' + isPrivate
			})
			.then(response => response.json())
			.then(data => {
				if (data.status === 'success') {
					console.log(data.message);
				} else {
					this.checked = !this.checked;
					alert(data.message || 'Failed to update private bookset status');
				}
			})
			.catch(error => {
				console.error('Error:', error);
				this.checked = !this.checked;
				alert('An error occurred. Please try again.');
			});
		});
	});

	// Share Short URL (Copy + WhatsApp + Regenerate)
	const uniqueUrlShareModalEl = document.getElementById('uniqueUrlShareModal');
	const uniqueUrlShareModal = uniqueUrlShareModalEl ? new bootstrap.Modal(uniqueUrlShareModalEl) : null;
	const uniqueUrlInput = document.getElementById('uniqueUrlInput');
	const uniqueUrlSchoolName = document.getElementById('uniqueUrlSchoolName');
	const uniqueUrlCopyBtn = document.getElementById('uniqueUrlCopyBtn');
	const uniqueUrlWhatsAppBtn = document.getElementById('uniqueUrlWhatsAppBtn');
	const uniqueUrlRegenerateBtn = document.getElementById('uniqueUrlRegenerateBtn');
	let activeShareSchoolId = '';
	let activeShareBtn = null;

	function setShareModalUrl(url) {
		if (uniqueUrlInput) {
			uniqueUrlInput.value = url || '';
		}
		if (uniqueUrlWhatsAppBtn) {
			uniqueUrlWhatsAppBtn.href = url
				? ('https://wa.me/?text=' + encodeURIComponent('View bookset: ' + url))
				: '#';
		}
		if (activeShareBtn && url) {
			activeShareBtn.setAttribute('data-url', url);
		}
	}

	document.querySelectorAll('.share-unique-url-btn').forEach(function(btn) {
		btn.addEventListener('click', function() {
			const url = this.getAttribute('data-url') || '';
			const schoolName = this.getAttribute('data-school-name') || 'School';
			activeShareSchoolId = this.getAttribute('data-school-id') || '';
			activeShareBtn = this;
			if (!url) {
				alert('Short URL is not available.');
				return;
			}
			if (uniqueUrlSchoolName) {
				uniqueUrlSchoolName.textContent = schoolName;
			}
			setShareModalUrl(url);
			if (uniqueUrlShareModal) {
				uniqueUrlShareModal.show();
			}
		});
	});

	if (uniqueUrlCopyBtn) {
		uniqueUrlCopyBtn.addEventListener('click', function() {
			const url = uniqueUrlInput ? uniqueUrlInput.value : '';
			if (!url) {
				alert('Short URL is not available.');
				return;
			}
			if (navigator.clipboard && navigator.clipboard.writeText) {
				navigator.clipboard.writeText(url).then(function() {
					uniqueUrlCopyBtn.innerHTML = '<i class="isax isax-tick-circle me-1"></i>Copied!';
					setTimeout(function() {
						uniqueUrlCopyBtn.innerHTML = '<i class="isax isax-copy me-1"></i>Copy URL';
					}, 1500);
				}).catch(function() {
					fallbackCopyText(url);
				});
			} else {
				fallbackCopyText(url);
			}
		});
	}

	if (uniqueUrlRegenerateBtn) {
		uniqueUrlRegenerateBtn.addEventListener('click', function() {
			if (!activeShareSchoolId) {
				alert('School not selected.');
				return;
			}
			if (!confirm('Regenerate short URL? The previous link will stop working.')) {
				return;
			}
			uniqueUrlRegenerateBtn.disabled = true;
			fetch('<?php echo base_url('schools/regenerate_short_code'); ?>', {
				method: 'POST',
				headers: {
					'Content-Type': 'application/x-www-form-urlencoded',
				},
				body: 'school_id=' + encodeURIComponent(activeShareSchoolId)
			})
			.then(function(response) { return response.json(); })
			.then(function(data) {
				if (data.status === 'success' && data.data && data.data.unique_url) {
					setShareModalUrl(data.data.unique_url);
					alert(data.message || 'Short URL regenerated.');
				} else {
					alert((data && data.message) ? data.message : 'Failed to regenerate short URL.');
				}
			})
			.catch(function() {
				alert('Failed to regenerate short URL.');
			})
			.finally(function() {
				uniqueUrlRegenerateBtn.disabled = false;
			});
		});
	}

	function fallbackCopyText(text) {
		const input = document.createElement('textarea');
		input.value = text;
		input.setAttribute('readonly', '');
		input.style.position = 'absolute';
		input.style.left = '-9999px';
		document.body.appendChild(input);
		input.select();
		try {
			document.execCommand('copy');
			alert('Short URL copied to clipboard.');
		} catch (e) {
			prompt('Copy this Short URL:', text);
		}
		document.body.removeChild(input);
	}

	// Status Toggle
	document.querySelectorAll('.status-toggle').forEach(function(toggle) {
		toggle.addEventListener('change', function() {
			const schoolId = this.getAttribute('data-school-id');
			const status = this.checked ? 'active' : 'inactive';
			
			fetch('<?php echo base_url('schools/toggle_status'); ?>', {
				method: 'POST',
				headers: {
					'Content-Type': 'application/x-www-form-urlencoded',
				},
				body: 'school_id=' + schoolId + '&status=' + status
			})
			.then(response => response.json())
			.then(data => {
				if (data.status === 'success') {
					// Show success message if needed
					console.log(data.message);
				} else {
					// Revert toggle on error
					this.checked = !this.checked;
					alert(data.message || 'Failed to update status');
				}
			})
			.catch(error => {
				console.error('Error:', error);
				this.checked = !this.checked;
				alert('An error occurred. Please try again.');
			});
		});
	});

	// School Details Modal
	const schoolDetailsModal = new bootstrap.Modal(document.getElementById('schoolDetailsModal'));
	
	document.querySelectorAll('.view-school-btn').forEach(function(btn) {
		btn.addEventListener('click', function() {
			const schoolId = this.getAttribute('data-school-id');
			loadSchoolDetails(schoolId);
		});
	});

	function loadSchoolDetails(schoolId) {
		const modalContent = document.getElementById('schoolDetailsContent');
		modalContent.innerHTML = '<div class="text-center py-5"><div class="spinner-border text-primary" role="status"><span class="visually-hidden">Loading...</span></div><p class="mt-2 text-muted">Loading school details...</p></div>';
		
		schoolDetailsModal.show();
		
		fetch('<?php echo base_url('schools/get_school_details/'); ?>' + schoolId)
			.then(response => response.json())
			.then(data => {
				if (data.success) {
					displaySchoolDetails(data.school, data.branches);
				} else {
					modalContent.innerHTML = '<div class="alert alert-danger">' + (data.message || 'Failed to load school details') + '</div>';
				}
			})
			.catch(error => {
				console.error('Error:', error);
				modalContent.innerHTML = '<div class="alert alert-danger">An error occurred while loading school details. Please try again.</div>';
			});
	}

	function displaySchoolDetails(school, branches) {
		const modalContent = document.getElementById('schoolDetailsContent');
		const modalTitle = document.getElementById('schoolDetailsModalLabel');
		
		modalTitle.textContent = school.school_name || 'School Details';
		
		let html = '<div class="row g-2">';
		
		// School Image (compact)
		if (school.images && school.images.length > 0) {
			const primaryImage = school.images.find(img => img.is_primary == 1) || school.images[0];
			const imageUrl = primaryImage.image_path.startsWith('http') ? primaryImage.image_path : '<?php echo get_vendor_domain_url(); ?>/' + primaryImage.image_path;
			html += '<div class="col-md-12 mb-2 text-center">';
			html += '<img src="' + imageUrl + '" alt="' + (school.school_name || 'School') + '" class="img-fluid rounded" style="max-height: 150px; object-fit: cover;" onerror="this.onerror=null; this.src=\'<?php echo base_url('assets/template/img/placeholder-image.png'); ?>\'">';
			html += '</div>';
		}
		
		// School Basic Information (compact)
		html += '<div class="col-md-6 mb-2">';
		html += '<h6 class="text-primary mb-2 small"><i class="isax isax-building me-1"></i>Basic Info</h6>';
		html += '<table class="table table-sm table-borderless mb-0" style="font-size: 0.875rem;">';
		html += '<tr><td class="fw-bold p-1" style="width: 35%;">Name:</td><td class="p-1">' + (school.school_name || '-') + '</td></tr>';
		html += '<tr><td class="fw-bold p-1">Affiliation:</td><td class="p-1">' + (school.affiliation_no || '-') + '</td></tr>';
		html += '<tr><td class="fw-bold p-1">Strength:</td><td class="p-1">' + (school.total_strength || '-') + '</td></tr>';
		html += '<tr><td class="fw-bold p-1">Status:</td><td class="p-1"><span class="badge bg-' + (school.status == 'active' ? 'success' : 'secondary') + ' badge-sm">' + (school.status ? school.status.charAt(0).toUpperCase() + school.status.slice(1) : '-') + '</span></td></tr>';
		html += '<tr><td class="fw-bold p-1">Orders:</td><td class="p-1"><span class="badge bg-' + (school.is_block_payment == 1 ? 'danger' : 'success') + ' badge-sm">' + (school.is_block_payment == 1 ? 'Blocked' : 'Allowed') + '</span></td></tr>';
		var payMode = parseInt(school.is_payment_required, 10);
		var payLabel = payMode === 0 ? 'Pay later' : (payMode === 2 ? 'Pay online or later' : 'Pay online');
		html += '<tr><td class="fw-bold p-1">Payment:</td><td class="p-1"><span class="badge bg-primary badge-sm">' + payLabel + '</span></td></tr>';
		html += '<tr><td class="fw-bold p-1">National:</td><td class="p-1"><span class="badge bg-' + (school.is_national_block == 1 ? 'danger' : 'success') + ' badge-sm">' + (school.is_national_block == 1 ? 'Blocked' : 'Allowed') + '</span></td></tr>';
		var deliveryBits = [];
		if (parseInt(school.deliver_at_stall, 10) === 1) {
			deliveryBits.push('Stall');
		} else {
			if (parseInt(school.deliver_at_school, 10) === 1) deliveryBits.push('School');
			if (!school.hasOwnProperty('deliver_at_home') || parseInt(school.deliver_at_home, 10) === 1) deliveryBits.push('Home');
			if (parseInt(school.deliver_at_store, 10) === 1) deliveryBits.push('Store');
		}
		html += '<tr><td class="fw-bold p-1">Delivery:</td><td class="p-1">' + (deliveryBits.length ? deliveryBits.join(', ') : '-') + '</td></tr>';
		html += '</table>';
		html += '</div>';
		
		// School Address & Contact (compact)
		html += '<div class="col-md-6 mb-2">';
		html += '<h6 class="text-primary mb-2 small"><i class="isax isax-location me-1"></i>Contact</h6>';
		html += '<table class="table table-sm table-borderless mb-0" style="font-size: 0.875rem;">';
		html += '<tr><td class="fw-bold p-1" style="width: 35%;">Address:</td><td class="p-1">' + (school.address || '-') + '</td></tr>';
		html += '<tr><td class="fw-bold p-1">Location:</td><td class="p-1">' + (school.city_name || '-') + ', ' + (school.state_name || '-') + ' ' + (school.pincode || '') + '</td></tr>';
		html += '<tr><td class="fw-bold p-1">Admin:</td><td class="p-1">' + (school.admin_name || '-') + '</td></tr>';
		html += '<tr><td class="fw-bold p-1">Phone:</td><td class="p-1">' + (school.admin_phone || '-') + '</td></tr>';
		html += '<tr><td class="fw-bold p-1">Email:</td><td class="p-1">' + (school.admin_email || '-') + '</td></tr>';
		html += '</table>';
		html += '</div>';
		
		// School Boards (compact)
		if (school.boards && school.boards.length > 0) {
			html += '<div class="col-md-12 mb-2">';
			html += '<h6 class="text-primary mb-1 small"><i class="isax isax-book me-1"></i>Boards</h6>';
			html += '<div class="d-flex flex-wrap gap-1">';
			school.boards.forEach(function(board) {
				html += '<span class="badge bg-info badge-sm">' + (board.board_name || '') + '</span>';
			});
			html += '</div>';
			html += '</div>';
		}
		
		// School Description (compact, only if exists)
		if (school.school_description) {
			html += '<div class="col-md-12 mb-2">';
			html += '<h6 class="text-primary mb-1 small"><i class="isax isax-document-text me-1"></i>Description</h6>';
			html += '<p class="text-muted small mb-0">' + school.school_description + '</p>';
			html += '</div>';
		}
		
		// Branches Section (compact with boards)
		html += '<div class="col-md-12 mb-2">';
		html += '<h6 class="text-primary mb-2 small"><i class="isax isax-building-3 me-1"></i>Branches (' + (branches ? branches.length : 0) + ')</h6>';
		
		if (branches && branches.length > 0) {
			html += '<div class="table-responsive">';
			html += '<table class="table table-sm table-hover mb-0" style="font-size: 0.8rem;">';
			html += '<thead class="table-light">';
			html += '<tr>';
			html += '<th style="padding: 0.4rem;">Branch</th>';
			html += '<th style="padding: 0.4rem;">Location</th>';
			html += '<th style="padding: 0.4rem;">Boards</th>';
			html += '<th style="padding: 0.4rem;">Status</th>';
			html += '</tr>';
			html += '</thead>';
			html += '<tbody>';
			branches.forEach(function(branch) {
				html += '<tr>';
				html += '<td style="padding: 0.4rem;"><strong>' + (branch.branch_name || '-') + '</strong>';
				if (branch.address) {
					html += '<br><small class="text-muted">' + branch.address + '</small>';
				}
				html += '</td>';
				html += '<td style="padding: 0.4rem;">' + (branch.city_name || '-') + ', ' + (branch.state_name || '-');
				if (branch.pincode) {
					html += '<br><small class="text-muted">' + branch.pincode + '</small>';
				}
				html += '</td>';
				html += '<td style="padding: 0.4rem;">';
				if (branch.boards && branch.boards.length > 0) {
					branch.boards.forEach(function(board) {
						html += '<span class="badge bg-info badge-sm me-1 mb-1" style="font-size: 0.7rem;">' + (board.board_name || '') + '</span>';
					});
				} else {
					html += '<span class="text-muted small">-</span>';
				}
				html += '</td>';
				html += '<td style="padding: 0.4rem;"><span class="badge bg-' + (branch.status == 'active' ? 'success' : 'secondary') + ' badge-sm">' + (branch.status ? branch.status.charAt(0).toUpperCase() + branch.status.slice(1) : '-') + '</span></td>';
				html += '</tr>';
			});
			html += '</tbody>';
			html += '</table>';
			html += '</div>';
		} else {
			html += '<div class="alert alert-info mb-0 py-2" style="font-size: 0.875rem;">No branches found for this school.</div>';
		}
		html += '</div>';
		
		html += '</div>';
		
		modalContent.innerHTML = html;
	}

	// QR Code Modal loading
	const qrCodeModal = new bootstrap.Modal(document.getElementById('qrCodeModal'));
	
	document.querySelectorAll('.qr-school-btn').forEach(function(btn) {
		btn.addEventListener('click', function() {
			const schoolId = this.getAttribute('data-school-id');
			loadSchoolQrCodes(schoolId);
		});
	});

	function loadSchoolQrCodes(schoolId) {
		fetch('<?php echo base_url('schools/get_school_details/'); ?>' + schoolId)
			.then(response => response.json())
			.then(data => {
				if (data.success) {
					const school = data.school;
					const branches = data.branches || [];
					const boards = school.boards || [];
					
					if (boards.length <= 1 && branches.length === 0) {
						// Single board, no branches: download directly!
						const boardId = boards.length === 1 ? boards[0].id : '';
						const downloadUrl = '<?php echo base_url('schools/download_qr/'); ?>' + school.id + (boardId ? '/' + boardId : '');
						window.location.href = downloadUrl;
					} else {
						// Multi-board or has branches: show modal
						const modalContent = document.getElementById('qrCodeContent');
						modalContent.innerHTML = '<div class="text-center py-5"><div class="spinner-border text-primary" role="status"><span class="visually-hidden">Loading...</span></div><p class="mt-2 text-muted">Loading options...</p></div>';
						qrCodeModal.show();
						displaySchoolQrCodes(school, branches);
					}
				} else {
					alert(data.message || 'Failed to load school details');
				}
			})
			.catch(error => {
				console.error('Error:', error);
				alert('An error occurred while loading. Please try again.');
			});
	}

	function displaySchoolQrCodes(school, branches) {
		const modalContent = document.getElementById('qrCodeContent');
		const modalTitle = document.getElementById('qrCodeModalLabel');
		
		modalTitle.textContent = 'Download QR Codes - ' + (school.school_name || 'School');
		
		let html = '';
		
		// 1. School Section
		html += '<h6 class="text-primary border-bottom pb-2 mb-3"><i class="isax isax-building me-2"></i>School QR Codes</h6>';
		html += '<div class="qr-grid mb-4">';
		
		// Check boards
		if (school.boards && school.boards.length > 1) {
			// Multi-board school: generate download for each board
			school.boards.forEach(function(board) {
				const downloadUrl = '<?php echo base_url('schools/download_qr/'); ?>' + school.id + '/' + board.id;
				html += '<div class="qr-card">';
				html += '  <div class="qr-placeholder"><i class="isax isax-scan-barcode"></i></div>';
				html += '  <div class="qr-card-title text-truncate">' + school.school_name + '</div>';
				html += '  <div class="qr-card-subtitle">' + board.board_name + '</div>';
				html += '  <a href="' + downloadUrl + '" class="btn btn-sm btn-primary btn-download"><i class="isax isax-import me-1"></i>Download QR</a>';
				html += '</div>';
			});
		} else {
			// Single board or no board assigned: show download button
			const boardId = school.boards && school.boards.length === 1 ? school.boards[0].id : '';
			const boardName = school.boards && school.boards.length === 1 ? school.boards[0].board_name : '';
			const downloadUrl = '<?php echo base_url('schools/download_qr/'); ?>' + school.id + (boardId ? '/' + boardId : '');
			
			html += '<div class="qr-card">';
			html += '  <div class="qr-placeholder"><i class="isax isax-scan-barcode"></i></div>';
			html += '  <div class="qr-card-title text-truncate">' + school.school_name + '</div>';
			html += '  <div class="qr-card-subtitle">' + (boardName || 'Storefront') + '</div>';
			html += '  <a href="' + downloadUrl + '" class="btn btn-sm btn-primary btn-download"><i class="isax isax-import me-1"></i>Download QR</a>';
			html += '</div>';
		}
		html += '</div>';
		
		// 2. Branches Section (if any branches exist)
		if (branches && branches.length > 0) {
			html += '<h6 class="text-primary border-bottom pb-2 mb-3 mt-4"><i class="isax isax-building-3 me-2"></i>Branch QR Codes</h6>';
			html += '<div class="qr-grid">';
			
			branches.forEach(function(branch) {
				if (branch.boards && branch.boards.length > 1) {
					// Multi-board branch
					branch.boards.forEach(function(board) {
						const downloadUrl = '<?php echo base_url('schools/download_branch_qr/'); ?>' + branch.id + '/' + board.id;
						html += '<div class="qr-card">';
						html += '  <div class="qr-placeholder"><i class="isax isax-scan-barcode"></i></div>';
						html += '  <div class="qr-card-title text-truncate">' + branch.branch_name + '</div>';
						html += '  <div class="qr-card-subtitle">' + board.board_name + '</div>';
						html += '  <a href="' + downloadUrl + '" class="btn btn-sm btn-primary btn-download"><i class="isax isax-import me-1"></i>Download QR</a>';
						html += '</div>';
					});
				} else {
					// Single board branch
					const boardId = branch.boards && branch.boards.length === 1 ? branch.boards[0].id : '';
					const boardName = branch.boards && branch.boards.length === 1 ? branch.boards[0].board_name : '';
					const downloadUrl = '<?php echo base_url('schools/download_branch_qr/'); ?>' + branch.id + (boardId ? '/' + boardId : '');
					
					html += '<div class="qr-card">';
					html += '  <div class="qr-placeholder"><i class="isax isax-scan-barcode"></i></div>';
					html += '  <div class="qr-card-title text-truncate">' + branch.branch_name + '</div>';
					html += '  <div class="qr-card-subtitle">' + (boardName || 'Storefront') + '</div>';
					html += '  <a href="' + downloadUrl + '" class="btn btn-sm btn-primary btn-download"><i class="isax isax-import me-1"></i>Download QR</a>';
					html += '</div>';
				}
			});
			html += '</div>';
		}
		
		modalContent.innerHTML = html;
	}

	// Delivery Options modal
	var deliveryModalEl = document.getElementById('deliveryOptionsModal');
	var deliveryModal = null;
	var currentDeliveryBtn = null;
	if (deliveryModalEl && typeof bootstrap !== 'undefined' && bootstrap.Modal) {
		deliveryModal = bootstrap.Modal.getOrCreateInstance(deliveryModalEl);
	}

	function updateStorePreviewVisibility() {
		var stallOn = document.getElementById('do_deliver_stall') && document.getElementById('do_deliver_stall').checked;
		var storeOn = document.getElementById('do_deliver_store') && document.getElementById('do_deliver_store').checked;
		var wrap = document.getElementById('do_store_preview_wrap');
		if (wrap) wrap.style.display = (!stallOn && storeOn) ? '' : 'none';
	}

	/** Stall exclusive: disables school / home / store. Otherwise school↔home exclusive. */
	function applyStallExclusiveUi() {
		var stallEl = document.getElementById('do_deliver_stall');
		var schoolEl = document.getElementById('do_deliver_school');
		var homeEl = document.getElementById('do_deliver_home');
		var storeEl = document.getElementById('do_deliver_store');
		var stallOn = !!(stallEl && stallEl.checked);
		['do_wrap_school', 'do_wrap_home', 'do_wrap_store'].forEach(function (id) {
			var wrap = document.getElementById(id);
			if (wrap) wrap.classList.toggle('is-disabled', stallOn);
		});
		if (stallOn) {
			if (schoolEl) { schoolEl.checked = false; schoolEl.disabled = true; }
			if (homeEl) { homeEl.checked = false; homeEl.disabled = true; }
			if (storeEl) { storeEl.checked = false; storeEl.disabled = true; }
		} else {
			if (schoolEl) schoolEl.disabled = false;
			if (homeEl) homeEl.disabled = false;
			if (storeEl) storeEl.disabled = false;
		}
		var stallNoteWrap = document.getElementById('do_stall_note_wrap');
		if (stallNoteWrap) stallNoteWrap.style.display = stallOn ? '' : 'none';
		updateStorePreviewVisibility();
	}

	/** School and Home are mutually exclusive; Store can combine with either. */
	function enforceSchoolHomeExclusive(changedId) {
		var stallEl = document.getElementById('do_deliver_stall');
		if (stallEl && stallEl.checked) return;
		var schoolEl = document.getElementById('do_deliver_school');
		var homeEl = document.getElementById('do_deliver_home');
		if (!schoolEl || !homeEl) return;
		if (changedId === 'do_deliver_school' && schoolEl.checked) {
			homeEl.checked = false;
		} else if (changedId === 'do_deliver_home' && homeEl.checked) {
			schoolEl.checked = false;
		} else if (schoolEl.checked && homeEl.checked) {
			homeEl.checked = false;
		}
	}

	document.querySelectorAll('.delivery-options-btn').forEach(function (btn) {
		btn.addEventListener('click', function (e) {
			e.preventDefault();
			e.stopPropagation();
			currentDeliveryBtn = this;
			document.getElementById('do_school_id').value = this.getAttribute('data-school-id') || '';
			document.getElementById('do_school_name').textContent = this.getAttribute('data-school-name') || '';
			var stallOn = this.getAttribute('data-deliver-stall') === '1';
			var schoolOn = this.getAttribute('data-deliver-school') === '1';
			var homeOn = this.getAttribute('data-deliver-home') !== '0';
			var storeOn = this.getAttribute('data-deliver-store') === '1';
			if (stallOn) {
				schoolOn = false;
				homeOn = false;
				storeOn = false;
			} else if (schoolOn && homeOn) {
				homeOn = false;
			}
			document.getElementById('do_deliver_stall').checked = stallOn;
			document.getElementById('do_deliver_school').checked = schoolOn;
			document.getElementById('do_deliver_home').checked = homeOn;
			document.getElementById('do_deliver_store').checked = storeOn;
			var stallNoteEl = document.getElementById('do_stall_note_input');
			var defaultStallNote = 'You have to pickup your order from the stall. Please keep your order confirmation ready when you visit.';
			if (stallNoteEl) {
				var existingStallNote = (this.getAttribute('data-stall-note') || '').trim();
				var existingDefaultStallId = parseInt(this.getAttribute('data-default-stall-id') || '0', 10) || 0;
				var modalSchoolId = String(this.getAttribute('data-school-id') || '');
				var stallSel = document.getElementById('do_default_stall_select');
				if (stallSel && typeof window.__schoolStallsMap === 'object') {
					var list = (window.__schoolStallsMap[modalSchoolId] && window.__schoolStallsMap[modalSchoolId].length)
						? window.__schoolStallsMap[modalSchoolId]
						: (window.__allActiveStalls || []);
					stallSel.innerHTML = '<option value="">— Select Stall —</option>';
					for (var si = 0; si < list.length; si++) {
						var opt = document.createElement('option');
						opt.value = String(list[si].id);
						opt.textContent = list[si].name;
						if (existingDefaultStallId > 0 && Number(list[si].id) === existingDefaultStallId) {
							opt.selected = true;
						}
						stallSel.appendChild(opt);
					}
					if (existingDefaultStallId <= 0 && list.length === 1) {
						stallSel.value = String(list[0].id);
					}
				}
				stallNoteEl.value = existingStallNote !== '' ? existingStallNote : defaultStallNote;
			}
			applyStallExclusiveUi();
			var addrInput = document.getElementById('do_store_address_input');
			var pinInput = document.getElementById('do_store_pincode_input');
			var addrBadge = document.getElementById('do_store_addr_badge');
			if (addrInput) { addrInput.value = ''; addrInput.placeholder = 'Loading…'; }
			if (pinInput) { pinInput.value = ''; }
			fetch('<?php echo base_url('schools/get_store_address_preview'); ?>')
				.then(function (r) { return r.json(); })
				.then(function (data) {
					var addr = (data && data.address) ? data.address : '';
					var pin = (data && data.pincode) ? data.pincode : '';
					if (addrInput) {
						addrInput.value = addr;
						addrInput.placeholder = 'Enter store pickup address shown on storefront checkout...';
						addrInput.setAttribute('data-profile-address', (data && data.profile_address) ? data.profile_address : '');
					}
					if (pinInput) {
						pinInput.value = pin;
						pinInput.setAttribute('data-profile-pincode', (data && data.profile_pincode) ? data.profile_pincode : '');
					}
					if (addrBadge) {
						addrBadge.textContent = (data && data.is_custom) ? 'Custom Store Address' : 'From Profile';
					}
				})
				.catch(function () {
					if (addrInput) addrInput.placeholder = 'Could not load store address.';
				});
			if (deliveryModal) {
				deliveryModal.show();
			} else if (deliveryModalEl && typeof bootstrap !== 'undefined' && bootstrap.Modal) {
				bootstrap.Modal.getOrCreateInstance(deliveryModalEl).show();
			}
		});
	});

	var schoolToggle = document.getElementById('do_deliver_school');
	var homeToggle = document.getElementById('do_deliver_home');
	if (schoolToggle) {
		schoolToggle.addEventListener('change', function () {
			enforceSchoolHomeExclusive('do_deliver_school');
		});
	}
	if (homeToggle) {
		homeToggle.addEventListener('change', function () {
			enforceSchoolHomeExclusive('do_deliver_home');
		});
	}

	var storeToggle = document.getElementById('do_deliver_store');
	if (storeToggle) {
		storeToggle.addEventListener('change', updateStorePreviewVisibility);
	}

	var stallToggle = document.getElementById('do_deliver_stall');
	if (stallToggle) {
		stallToggle.addEventListener('change', function () {
			applyStallExclusiveUi();
		});
	}

	var resetProfileAddrBtn = document.getElementById('do_reset_profile_addr_btn');
	if (resetProfileAddrBtn) {
		resetProfileAddrBtn.addEventListener('click', function () {
			var addrInput = document.getElementById('do_store_address_input');
			var pinInput = document.getElementById('do_store_pincode_input');
			var addrBadge = document.getElementById('do_store_addr_badge');
			if (addrInput) addrInput.value = addrInput.getAttribute('data-profile-address') || '';
			if (pinInput) pinInput.value = pinInput.getAttribute('data-profile-pincode') || '';
			if (addrBadge) addrBadge.textContent = 'From Profile';
		});
	}

	var saveBtn = document.getElementById('do_save_btn');
	if (saveBtn) {
		saveBtn.addEventListener('click', function () {
			var stall = document.getElementById('do_deliver_stall').checked ? 1 : 0;
			var school = 0;
			var home = 0;
			var store = 0;
			if (!stall) {
				enforceSchoolHomeExclusive();
				school = document.getElementById('do_deliver_school').checked ? 1 : 0;
				home = document.getElementById('do_deliver_home').checked ? 1 : 0;
				store = document.getElementById('do_deliver_store').checked ? 1 : 0;
				if (school && home) {
					home = 0;
					document.getElementById('do_deliver_home').checked = false;
				}
			}
			if ((school + home + store + stall) < 1) {
				alert('At least one delivery option must be enabled.');
				return;
			}
			var schoolId = document.getElementById('do_school_id').value;
			var storeAddrVal = document.getElementById('do_store_address_input') ? document.getElementById('do_store_address_input').value.trim() : '';
			var storePinVal = document.getElementById('do_store_pincode_input') ? document.getElementById('do_store_pincode_input').value.trim() : '';
			var stallNoteVal = document.getElementById('do_stall_note_input') ? document.getElementById('do_stall_note_input').value.trim() : '';
			var defaultStallIdVal = document.getElementById('do_default_stall_select') ? (document.getElementById('do_default_stall_select').value || '0') : '0';
			saveBtn.disabled = true;
			fetch('<?php echo base_url('schools/save_delivery_options'); ?>', {
				method: 'POST',
				headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
				body: 'school_id=' + encodeURIComponent(schoolId)
					+ '&deliver_at_school=' + school
					+ '&deliver_at_home=' + home
					+ '&deliver_at_store=' + store
					+ '&deliver_at_stall=' + stall
					+ '&default_stall_id=' + encodeURIComponent(defaultStallIdVal)
					+ '&stall_note=' + encodeURIComponent(stallNoteVal)
					+ '&store_pickup_address=' + encodeURIComponent(storeAddrVal)
					+ '&store_pickup_pincode=' + encodeURIComponent(storePinVal)
			})
			.then(function (r) {
				return r.text().then(function (text) {
					var data = null;
					try { data = JSON.parse(text); } catch (err) { /* non-JSON */ }
					return { ok: r.ok, status: r.status, data: data, text: text };
				});
			})
			.then(function (res) {
				saveBtn.disabled = false;
				if (res.data && res.data.status === 'success') {
					var d = res.data.data || {};
					var sl = parseInt((typeof d.deliver_at_stall !== 'undefined') ? d.deliver_at_stall : stall, 10) === 1 ? 1 : 0;
					var s = parseInt((typeof d.deliver_at_school !== 'undefined') ? d.deliver_at_school : school, 10) === 1 ? 1 : 0;
					var h = parseInt((typeof d.deliver_at_home !== 'undefined') ? d.deliver_at_home : home, 10) === 1 ? 1 : 0;
					var st = parseInt((typeof d.deliver_at_store !== 'undefined') ? d.deliver_at_store : store, 10) === 1 ? 1 : 0;
					if (sl) { s = 0; h = 0; st = 0; }
					if (currentDeliveryBtn) {
						currentDeliveryBtn.setAttribute('data-deliver-school', String(s));
						currentDeliveryBtn.setAttribute('data-deliver-home', String(h));
						currentDeliveryBtn.setAttribute('data-deliver-store', String(st));
						currentDeliveryBtn.setAttribute('data-deliver-stall', String(sl));
						currentDeliveryBtn.setAttribute('data-stall-note', (typeof d.stall_note !== 'undefined') ? String(d.stall_note) : stallNoteVal);
						currentDeliveryBtn.setAttribute('data-default-stall-id', stall ? String(defaultStallIdVal || '0') : '0');
					}
					function setDeliveryMark(key, on, labelOn, labelOff) {
						var cell = document.querySelector('.school-delivery-cell[data-school-id="' + schoolId + '"][data-deliver-key="' + key + '"]');
						if (!cell) return;
						cell.innerHTML = '<span class="school-del-mark ' + (on ? 'is-on' : 'is-off') + '" title="' + (on ? labelOn : labelOff) + '">'
							+ '<i class="isax ' + (on ? 'isax-tick-circle' : 'isax-close-circle') + '"></i>'
							+ '<span>' + (on ? 'ON' : 'OFF') + '</span></span>';
					}
					setDeliveryMark('school', !!s, 'School delivery ON', 'School delivery OFF');
					setDeliveryMark('home', !!h, 'Home delivery ON', 'Home delivery OFF');
					setDeliveryMark('store', !!st, 'Store pickup ON', 'Store pickup OFF');
					setDeliveryMark('stall', !!sl, 'Stall collection ON', 'Stall collection OFF');
					if (deliveryModal) deliveryModal.hide();
				} else {
					var msg = (res.data && res.data.message) ? res.data.message : ('Save failed (HTTP ' + res.status + ').');
					if (!res.data && res.text) {
						msg += '\n' + res.text.replace(/<[^>]+>/g, ' ').substring(0, 300);
					}
					alert(msg);
				}
			})
			.catch(function (err) {
				saveBtn.disabled = false;
				alert('An error occurred. Please try again.' + (err && err.message ? ('\n' + err.message) : ''));
			});
		});
	}
});
</script>

