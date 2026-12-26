<div class="row">
	<div class="col-12">
		<?php if ($this->session->flashdata('success')): ?>
			<div class="alert alert-success"><?= $this->session->flashdata('success') ?></div>
		<?php endif; ?>
		<?php if ($this->session->flashdata('error')): ?>
			<div class="alert alert-danger"><?= $this->session->flashdata('error') ?></div>
		<?php endif; ?>
	</div>

	<div class="col-md-4">
		<div class="card m-b-30">
			<div class="card-body">
				<h6 class="text-muted">Active MLM Members</h6>
				<h3><?= (int)$report['active_members'] ?></h3>
			</div>
		</div>
	</div>
	<div class="col-md-4">
		<div class="card m-b-30">
			<div class="card-body">
				<h6 class="text-muted">Earning Cap Per Member</h6>
				<h3><?= $report['cap'] > 0 ? c_format($report['cap']) : 'Unlimited' ?></h3>
			</div>
		</div>
	</div>
	<div class="col-md-4">
		<div class="card m-b-30">
			<div class="card-body d-flex justify-content-between align-items-center">
				<div>
					<h6 class="text-muted">Monthly Payout Day</h6>
					<h3>Day <?= (int)$report['settings']['monthly_payout_day'] ?></h3>
				</div>
				<div>
					<a href="<?= base_url('admincontrol/mlm_run_monthly_payout?force=1') ?>" class="btn btn-primary btn-sm" onclick="return confirm('Run monthly payout now for all eligible approved balances?')">Run Payout Now</a>
				</div>
			</div>
		</div>
	</div>

	<div class="col-12">
		<div class="card m-b-30">
			<div class="card-header d-flex justify-content-between align-items-center">
				<h5 class="card-title mb-0">Admin Wallet Fund (Added: <?= c_format($report['admin_funds_total'] ?? 0) ?>)</h5>
			</div>
			<div class="card-body">
				<form method="post" action="<?= base_url('admincontrol/mlm_add_admin_fund') ?>" class="row g-2 align-items-end mb-3">
					<div class="col-md-4">
						<label class="form-label">Amount (₹)</label>
						<input type="number" step="0.01" name="amount" class="form-control" placeholder="e.g. 75000" required>
					</div>
					<div class="col-md-6">
						<label class="form-label">Note</label>
						<input type="text" name="note" class="form-control" placeholder="e.g. Company Capital / Admin Wallet Top-up">
					</div>
					<div class="col-md-2">
						<button type="submit" class="btn btn-success w-100">Add Fund</button>
					</div>
				</form>
				<?php if (!empty($report['admin_funds'])): ?>
					<div class="table-responsive">
						<table class="table table-sm table-bordered mb-0">
							<thead>
								<tr><th>Amount</th><th>Note</th><th>Date</th></tr>
							</thead>
							<tbody>
								<?php foreach ($report['admin_funds'] as $af): ?>
									<tr>
										<td><strong><?= c_format($af['amount']) ?></strong></td>
										<td><?= htmlspecialchars($af['note']) ?></td>
										<td><?= htmlspecialchars($af['created_at']) ?></td>
									</tr>
								<?php endforeach; ?>
							</tbody>
						</table>
					</div>
				<?php endif; ?>
			</div>
		</div>
	</div>

	<div class="col-lg-6">
		<div class="card m-b-30">
			<div class="card-header d-flex justify-content-between align-items-center">
				<h5 class="card-title mb-0">Member Earnings vs. Cap</h5>
			</div>
			<div class="card-body table-responsive">
				<table class="table table-sm table-bordered">
					<thead>
						<tr>
							<th>Member</th>
							<th>Total Earned</th>
							<th>Cap Status</th>
						</tr>
					</thead>
					<tbody>
						<?php if (empty($report['top_earners'])): ?>
							<tr><td colspan="3" class="text-center text-muted">No earnings recorded yet.</td></tr>
						<?php else: foreach ($report['top_earners'] as $te):
							$pct = $report['cap'] > 0 ? min(100, round(((float)$te['total_earned'] / $report['cap']) * 100, 1)) : 0;
						?>
							<tr>
								<td><?= htmlspecialchars($te['firstname'] . ' ' . $te['lastname'] . ' (' . $te['username'] . ')') ?></td>
								<td><?= c_format($te['total_earned']) ?></td>
								<td><?= $report['cap'] > 0 ? $pct . '%' : 'N/A' ?></td>
							</tr>
						<?php endforeach; endif; ?>
					</tbody>
				</table>
			</div>
		</div>
	</div>

	<div class="col-lg-6">
		<div class="card m-b-30">
			<div class="card-header d-flex justify-content-between align-items-center">
				<h5 class="card-title mb-0">Recent Rank Awards</h5>
				<a href="<?= base_url('admincontrol/mlm_rank_evaluate') ?>" class="btn btn-success btn-sm">Evaluate Ranks</a>
			</div>
			<div class="card-body table-responsive">
				<table class="table table-sm table-bordered">
					<thead>
						<tr>
							<th>Member</th>
							<th>Rank</th>
							<th>Team Business</th>
							<th>Reward</th>
							<th>Date</th>
						</tr>
					</thead>
					<tbody>
						<?php if (empty($report['rank_awards'])): ?>
							<tr><td colspan="5" class="text-center text-muted">No rank awards yet.</td></tr>
						<?php else: foreach ($report['rank_awards'] as $ra): ?>
							<tr>
								<td><?= htmlspecialchars($ra['username'] ?: ($ra['firstname'] . ' ' . $ra['lastname'])) ?></td>
								<td><?= htmlspecialchars($ra['rank_name']) ?></td>
								<td><?= c_format($ra['team_business']) ?> (<?= (int)$ra['qualifying_members'] ?>)</td>
								<td><?= c_format($ra['reward_amount']) ?></td>
								<td><?= htmlspecialchars($ra['awarded_at']) ?></td>
							</tr>
						<?php endforeach; endif; ?>
					</tbody>
				</table>
			</div>
		</div>
	</div>

	<div class="col-12">
		<div class="card m-b-30">
			<div class="card-header">
				<h5 class="card-title mb-0">Monthly Payout Runs</h5>
			</div>
			<div class="card-body table-responsive">
				<table class="table table-sm table-bordered">
					<thead>
						<tr>
							<th>Month</th>
							<th>Member</th>
							<th>Amount</th>
							<th>Wallet Request ID</th>
							<th>Created At</th>
						</tr>
					</thead>
					<tbody>
						<?php if (empty($report['monthly_payouts'])): ?>
							<tr><td colspan="5" class="text-center text-muted">No monthly payouts processed yet.</td></tr>
						<?php else: foreach ($report['monthly_payouts'] as $mp): ?>
							<tr>
								<td><?= htmlspecialchars($mp['payout_month']) ?></td>
								<td><?= htmlspecialchars($mp['username'] ?: ($mp['firstname'] . ' ' . $mp['lastname'])) ?></td>
								<td><?= c_format($mp['amount']) ?></td>
								<td>#<?= (int)$mp['wallet_request_id'] ?></td>
								<td><?= htmlspecialchars($mp['created_at']) ?></td>
							</tr>
						<?php endforeach; endif; ?>
					</tbody>
				</table>
			</div>
		</div>
	</div>
</div>
