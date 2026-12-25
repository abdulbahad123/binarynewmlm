<div class="row">
	<div class="col-12">
		<div class="card m-b-30">
			<div class="card-header d-flex justify-content-between align-items-center">
				<h4 class="card-title mb-0">MLM Business Rules &amp; Commission Settings</h4>
				<div>
					<a href="<?= base_url('admincontrol/mlm_ranks') ?>" class="btn btn-outline-primary btn-sm">Manage Ranks</a>
					<a href="<?= base_url('admincontrol/mlm_business_reports') ?>" class="btn btn-outline-info btn-sm">View Reports</a>
				</div>
			</div>
			<div class="card-body">
				<?php if ($this->session->flashdata('success')): ?>
					<div class="alert alert-success"><?= $this->session->flashdata('success') ?></div>
				<?php endif; ?>
				<?php if ($this->session->flashdata('error')): ?>
					<div class="alert alert-danger"><?= $this->session->flashdata('error') ?></div>
				<?php endif; ?>

				<form method="post" action="<?= base_url('admincontrol/mlm_business_settings') ?>">
					<div class="row">
						<div class="col-md-6 mb-3">
							<div class="custom-control custom-switch">
								<input type="checkbox" class="custom-control-input" id="enabled" name="enabled" value="1" <?= !empty($rules['enabled']) ? 'checked' : '' ?>>
								<label class="custom-control-label" for="enabled"><strong>Enable MLM Business Rules Engine</strong></label>
							</div>
							<small class="text-muted">Master toggle for minimum purchase qualification, member activation, earning cap, rank rewards, and monthly payouts.</small>
						</div>

						<div class="col-md-6 mb-3">
							<div class="custom-control custom-switch">
								<input type="checkbox" class="custom-control-input" id="activate_member_on_order_approval" name="activate_member_on_order_approval" value="1" <?= !empty($rules['activate_member_on_order_approval']) ? 'checked' : '' ?>>
								<label class="custom-control-label" for="activate_member_on_order_approval"><strong>Activate Member After Admin Order/Proof Approval</strong></label>
							</div>
							<small class="text-muted">Automatically activates customer as an MLM member when an order >= minimum purchase is approved.</small>
						</div>

						<div class="col-md-4 mb-3">
							<label class="form-label">Minimum Purchase Amount (<?= $currency_symbol ?>)</label>
							<input type="number" step="0.01" min="0" name="min_purchase_amount" class="form-control" value="<?= htmlspecialchars($rules['min_purchase_amount']) ?>" required>
							<small class="text-muted">Minimum order total for member activation &amp; qualifying purchase (e.g. 1000).</small>
						</div>

						<div class="col-md-4 mb-3 d-flex align-items-center">
							<div class="custom-control custom-switch mt-3">
								<input type="checkbox" class="custom-control-input" id="enforce_min_purchase_checkout" name="enforce_min_purchase_checkout" value="1" <?= !empty($rules['enforce_min_purchase_checkout']) ? 'checked' : '' ?>>
								<label class="custom-control-label" for="enforce_min_purchase_checkout">Enforce Min Purchase at Checkout</label>
							</div>
						</div>

						<div class="col-md-4 mb-3">
							<label class="form-label">Maximum Earning Limit Per Member (<?= $currency_symbol ?>)</label>
							<input type="number" step="0.01" min="0" name="max_earning_limit" class="form-control" value="<?= htmlspecialchars($rules['max_earning_limit']) ?>" required>
							<small class="text-muted">Commissions stop once cumulative earnings reach this limit (e.g. 1000000 for ₹10 Lakhs). 0 = unlimited.</small>
						</div>

						<div class="col-md-4 mb-3">
							<label class="form-label">Qualifying Direct Referrals Target (Members)</label>
							<input type="number" min="1" name="direct_referral_target" class="form-control" value="<?= (int)$rules['direct_referral_target'] ?>" required>
							<small class="text-muted">Number of direct referrals with qualifying purchases (e.g. 5).</small>
						</div>

						<div class="col-md-4 mb-3">
							<label class="form-label">Direct Referral Qualifying Bonus (<?= $currency_symbol ?>)</label>
							<input type="number" step="0.01" min="0" name="direct_referral_bonus" class="form-control" value="<?= htmlspecialchars($rules['direct_referral_bonus']) ?>" required>
							<small class="text-muted">Bonus credited when direct referral qualifying target is met.</small>
						</div>

						<div class="col-md-4 mb-3 d-flex align-items-center">
							<div class="custom-control custom-switch mt-3">
								<input type="checkbox" class="custom-control-input" id="rank_system_enabled" name="rank_system_enabled" value="1" <?= !empty($rules['rank_system_enabled']) ? 'checked' : '' ?>>
								<label class="custom-control-label" for="rank_system_enabled">Enable Team-Business Rank System</label>
							</div>
						</div>

						<div class="col-md-4 mb-3 d-flex align-items-center">
							<div class="custom-control custom-switch mt-3">
								<input type="checkbox" class="custom-control-input" id="monthly_payout_enabled" name="monthly_payout_enabled" value="1" <?= !empty($rules['monthly_payout_enabled']) ? 'checked' : '' ?>>
								<label class="custom-control-label" for="monthly_payout_enabled">Enable Monthly Scheduled Payout</label>
							</div>
						</div>

						<div class="col-md-4 mb-3">
							<label class="form-label">Monthly Payout Day of Month (1–28)</label>
							<input type="number" min="1" max="28" name="monthly_payout_day" class="form-control" value="<?= (int)$rules['monthly_payout_day'] ?>" required>
							<small class="text-muted">Default is 5 (5th of every month). Cron URL: <code><?= base_url('cronJob/monthly_payout') ?></code></small>
						</div>

						<div class="col-12 mt-2"><hr><h6 class="text-primary">UPI / QR Checkout Payment Settings</h6></div>

						<div class="col-md-4 mb-3 d-flex align-items-center">
							<div class="custom-control custom-switch mt-3">
								<input type="checkbox" class="custom-control-input" id="upi_only_checkout" name="upi_only_checkout" value="1" <?= !empty($rules['upi_only_checkout']) ? 'checked' : '' ?>>
								<label class="custom-control-label" for="upi_only_checkout">Show Only UPI / QR &amp; Bank Transfer on Checkout</label>
							</div>
						</div>

						<div class="col-md-4 mb-3">
							<label class="form-label">UPI ID (for QR &amp; Copy)</label>
							<input type="text" name="upi_id" class="form-control" value="<?= htmlspecialchars($rules['upi_id'] ?? 'nooryak@upi') ?>" placeholder="e.g. yourname@upi">
						</div>

						<div class="col-md-4 mb-3">
							<label class="form-label">UPI Payee Name</label>
							<input type="text" name="upi_name" class="form-control" value="<?= htmlspecialchars($rules['upi_name'] ?? 'Nooryak Network') ?>" placeholder="e.g. Nooryak Network">
						</div>
					</div>

					<hr>
					<button type="submit" class="btn btn-primary">Save MLM Business Settings</button>
					<a href="<?= base_url('admincontrol/mlm_settings') ?>" class="btn btn-outline-secondary">Configure 10-Level Percentages</a>
				</form>
			</div>
		</div>
	</div>
</div>
