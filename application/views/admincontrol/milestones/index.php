<div class="row">
	<div class="col-12">
		<?php if ($this->session->flashdata('success')): ?>
			<div class="alert alert-success alert-dismissible fade show" role="alert">
				<?= htmlspecialchars($this->session->flashdata('success')) ?>
				<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
			</div>
		<?php endif; ?>
		<?php if ($this->session->flashdata('error')): ?>
			<div class="alert alert-danger alert-dismissible fade show" role="alert">
				<?= htmlspecialchars($this->session->flashdata('error')) ?>
				<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
			</div>
		<?php endif; ?>
	</div>

	<!-- Add / Edit Milestone Rule -->
	<div class="col-lg-4 mb-4">
		<div class="card shadow-sm border-0">
			<div class="card-header bg-primary text-white">
				<h5 class="mb-0">
					<i class="fas fa-trophy me-2"></i>
					<?= !empty($edit_rule) ? 'Edit Milestone Rule' : 'Add Milestone Rule' ?>
				</h5>
			</div>
			<div class="card-body">
				<form method="post" action="<?= base_url('admincontrol/milestone_save') ?>">
					<input type="hidden" name="id" value="<?= !empty($edit_rule['id']) ? (int)$edit_rule['id'] : 0 ?>">

					<div class="mb-3">
						<label class="form-label fw-semibold">Milestone Type</label>
						<select name="rule_type" class="form-select" required>
							<option value="referral_purchase_count" <?= (!empty($edit_rule) && $edit_rule['rule_type'] === 'referral_purchase_count') ? 'selected' : '' ?>>
								Referred User Product Purchase Count
							</option>
							<option value="referral_count" <?= (!empty($edit_rule) && $edit_rule['rule_type'] === 'referral_count') ? 'selected' : '' ?>>
								Total Referred Affiliates Count
							</option>
						</select>
						<small class="text-muted d-block mt-1">
							<strong>Product Purchase Count:</strong> Pays referrer when a referred buyer reaches N completed product units.<br>
							<strong>Affiliates Count:</strong> Pays referrer when they refer N total affiliates.
						</small>
					</div>

					<div class="mb-3">
						<label class="form-label fw-semibold">Rule Title</label>
						<input type="text" name="title" class="form-control"
							   placeholder="e.g. 50 Affiliates Milestone Bonus"
							   value="<?= !empty($edit_rule['title']) ? htmlspecialchars($edit_rule['title']) : '' ?>">
					</div>

					<div class="mb-3">
						<label class="form-label fw-semibold">Target Milestone Number</label>
						<input type="number" name="target_count" class="form-control" min="1" step="1" required
							   placeholder="e.g. 40 or 50"
							   value="<?= !empty($edit_rule['target_count']) ? (int)$edit_rule['target_count'] : '' ?>">
					</div>

					<div class="mb-3">
						<label class="form-label fw-semibold">Bonus Amount (₹)</label>
						<div class="input-group">
							<span class="input-group-text">₹</span>
							<input type="number" name="bonus_amount" class="form-control" min="0.01" step="0.01" required
								   placeholder="e.g. 500.00"
								   value="<?= !empty($edit_rule['bonus_amount']) ? htmlspecialchars($edit_rule['bonus_amount']) : '' ?>">
						</div>
					</div>

					<div class="mb-3">
						<label class="form-label fw-semibold">Status</label>
						<select name="status" class="form-select">
							<option value="1" <?= (!isset($edit_rule['status']) || (int)$edit_rule['status'] === 1) ? 'selected' : '' ?>>Active</option>
							<option value="0" <?= (isset($edit_rule['status']) && (int)$edit_rule['status'] === 0) ? 'selected' : '' ?>>Inactive</option>
						</select>
					</div>

					<div class="d-flex gap-2">
						<button type="submit" class="btn btn-primary flex-grow-1">
							<i class="fas fa-save me-1"></i> <?= !empty($edit_rule) ? 'Update Rule' : 'Save Rule' ?>
						</button>
						<?php if (!empty($edit_rule)): ?>
							<a href="<?= base_url('admincontrol/milestones') ?>" class="btn btn-secondary">Cancel</a>
						<?php endif; ?>
					</div>
				</form>
			</div>
		</div>
	</div>

	<!-- Configured Milestone Rules -->
	<div class="col-lg-8 mb-4">
		<div class="card shadow-sm border-0">
			<div class="card-header bg-white d-flex justify-content-between align-items-center">
				<h5 class="mb-0 fw-bold"><i class="fas fa-list-check me-2 text-primary"></i>Milestone &amp; Reward Rules</h5>
				<a href="<?= base_url('admincontrol/milestone_recalculate') ?>"
				   class="btn btn-sm btn-outline-success"
				   onclick="return confirm('Check all existing users and completed orders for pending milestone bonuses?');">
					<i class="fas fa-sync-alt me-1"></i> Recalculate Pending Milestones
				</a>
			</div>
			<div class="card-body p-0">
				<div class="table-responsive">
					<table class="table table-hover align-middle mb-0">
						<thead class="table-light">
							<tr>
								<th>Title</th>
								<th>Type</th>
								<th>Milestone</th>
								<th>Bonus</th>
								<th>Status</th>
								<th class="text-end">Actions</th>
							</tr>
						</thead>
						<tbody>
							<?php if (empty($rules)): ?>
								<tr>
									<td colspan="6" class="text-center text-muted py-4">No milestone rules configured yet. Add one on the left.</td>
								</tr>
							<?php else: ?>
								<?php foreach ($rules as $r): ?>
									<tr>
										<td class="fw-semibold"><?= htmlspecialchars($r['title']) ?></td>
										<td>
											<?php if ($r['rule_type'] === 'referral_count'): ?>
												<span class="badge bg-info text-dark">Referred Affiliates</span>
											<?php else: ?>
												<span class="badge bg-primary">Buyer Product Count</span>
											<?php endif; ?>
										</td>
										<td><strong><?= (int)$r['target_count'] ?></strong></td>
										<td class="fw-bold text-success">₹<?= number_format((float)$r['bonus_amount'], 2) ?></td>
										<td>
											<a href="<?= base_url('admincontrol/milestone_toggle/' . (int)$r['id']) ?>"
											   class="badge text-decoration-none <?= (int)$r['status'] === 1 ? 'bg-success' : 'bg-secondary' ?>">
												<?= (int)$r['status'] === 1 ? 'Active' : 'Inactive' ?>
											</a>
										</td>
										<td class="text-end">
											<a href="<?= base_url('admincontrol/milestones?edit=' . (int)$r['id']) ?>" class="btn btn-sm btn-outline-primary">
												<i class="fas fa-edit"></i>
											</a>
											<a href="<?= base_url('admincontrol/milestone_delete/' . (int)$r['id']) ?>"
											   class="btn btn-sm btn-outline-danger"
											   onclick="return confirm('Delete this milestone rule?');">
												<i class="fas fa-trash"></i>
											</a>
										</td>
									</tr>
								<?php endforeach; ?>
							<?php endif; ?>
						</tbody>
					</table>
				</div>
			</div>
		</div>
	</div>

	<!-- Milestone Payout History -->
	<div class="col-12">
		<div class="card shadow-sm border-0">
			<div class="card-header bg-white">
				<h5 class="mb-0 fw-bold"><i class="fas fa-coins me-2 text-warning"></i>Milestone Bonus Payouts</h5>
			</div>
			<div class="card-body p-0">
				<div class="table-responsive">
					<table class="table table-striped align-middle mb-0">
						<thead class="table-light">
							<tr>
								<th>#</th>
								<th>Beneficiary (Referrer)</th>
								<th>Rule</th>
								<th>Referred Buyer</th>
								<th>Achieved Count</th>
								<th>Bonus Credited</th>
								<th>Date</th>
							</tr>
						</thead>
						<tbody>
							<?php if (empty($payouts)): ?>
								<tr>
									<td colspan="7" class="text-center text-muted py-4">No milestone bonuses awarded yet.</td>
								</tr>
							<?php else: ?>
								<?php foreach ($payouts as $p): ?>
									<tr>
										<td><?= (int)$p['id'] ?></td>
										<td>
											<?= htmlspecialchars(trim(($p['user_firstname'] ?? '') . ' ' . ($p['user_lastname'] ?? ''))) ?>
											<small class="text-muted">(@<?= htmlspecialchars($p['user_username'] ?? ('#' . $p['user_id'])) ?>)</small>
										</td>
										<td><?= htmlspecialchars($p['rule_title'] ?? ('Rule #' . $p['rule_id'])) ?></td>
										<td>
											<?= !empty($p['related_username']) ? '@' . htmlspecialchars($p['related_username']) : '—' ?>
										</td>
										<td><?= (int)$p['achieved_count'] ?></td>
										<td class="fw-bold text-success">+₹<?= number_format((float)$p['bonus_amount'], 2) ?></td>
										<td><?= htmlspecialchars($p['created_at']) ?></td>
									</tr>
								<?php endforeach; ?>
							<?php endif; ?>
						</tbody>
					</table>
				</div>
			</div>
		</div>
	</div>
</div>

