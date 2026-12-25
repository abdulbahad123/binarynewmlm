<div class="row">
	<div class="col-md-4 mb-3">
		<div class="card h-100">
			<div class="card-body">
				<h6 class="text-muted">Your Referral Code</h6>
				<h4 class="mb-2"><code><?= htmlspecialchars($summary['referral_code']) ?></code></h4>
				<small class="text-muted">Share your referral code or link to build your 10-level team.</small>
			</div>
		</div>
	</div>

	<div class="col-md-4 mb-3">
		<div class="card h-100">
			<div class="card-body">
				<h6 class="text-muted">Qualifying Direct Referrals</h6>
				<h4 class="mb-2"><?= (int)$summary['qualifying_direct_count'] ?> / <?= (int)$summary['settings']['direct_referral_target'] ?></h4>
				<small class="text-muted">
					Total Direct Referrals: <?= (int)$summary['direct_count'] ?> |
					Min Qualifying Purchase: <?= c_format($summary['settings']['min_purchase_amount']) ?>
				</small>
			</div>
		</div>
	</div>

	<div class="col-md-4 mb-3">
		<div class="card h-100">
			<div class="card-body">
				<h6 class="text-muted">Earning Limit Progress</h6>
				<h5 class="mb-2">
					<?= c_format($summary['total_earned']) ?>
					<?php if ($summary['max_earning_limit'] > 0): ?>
						/ <?= c_format($summary['max_earning_limit']) ?>
					<?php endif; ?>
				</h5>
				<?php if ($summary['max_earning_limit'] > 0): ?>
					<div class="progress" style="height: 10px;">
						<div class="progress-bar bg-success" role="progressbar" style="width: <?= $summary['cap_percent'] ?>%;"></div>
					</div>
					<small class="text-muted"><?= $summary['cap_percent'] ?>% of lifetime cap reached | 10-Level Commissions: <?= c_format($summary['level_commissions']) ?></small>
				<?php endif; ?>
			</div>
		</div>
	</div>

	<div class="col-lg-6 mb-3">
		<div class="card h-100">
			<div class="card-header">
				<h5 class="card-title mb-0">Rank &amp; Team Business Progress</h5>
			</div>
			<div class="card-body">
				<?php if (!empty($summary['next_rank']) && !empty($summary['next_rank_metrics'])):
					$nr = $summary['next_rank'];
					$nm = $summary['next_rank_metrics'];
				?>
					<p class="mb-1"><strong>Next Rank:</strong> <?= htmlspecialchars($nr['name']) ?> (Reward: <?= c_format($nr['reward_amount']) ?>)</p>
					<p class="mb-1"><strong>Team Business (Last <?= (int)$nr['qualification_days'] ?> days):</strong> <?= c_format($nm['team_business']) ?> / <?= c_format($nr['team_business_target']) ?></p>
					<p class="mb-2"><strong>Qualifying Members (&ge; <?= c_format($nr['min_member_purchase']) ?> each):</strong> <?= (int)$nm['qualifying_members'] ?> / <?= (int)$nr['qualifying_member_count'] ?></p>
				<?php else: ?>
					<p class="text-muted mb-2">All configured ranks achieved or no active ranks configured.</p>
				<?php endif; ?>

				<h6>Achieved Ranks &amp; Rewards</h6>
				<?php if (empty($summary['awarded_ranks'])): ?>
					<p class="text-muted mb-0">No ranks achieved yet.</p>
				<?php else: ?>
					<ul class="list-group list-group-flush">
						<?php foreach ($summary['awarded_ranks'] as $ar): ?>
							<li class="list-group-item d-flex justify-content-between align-items-center px-0">
								<span><strong><?= htmlspecialchars($ar['rank_name']) ?></strong> <small class="text-muted">(<?= htmlspecialchars($ar['awarded_at']) ?>)</small></span>
								<span class="badge bg-success"><?= c_format($ar['reward_amount']) ?></span>
							</li>
						<?php endforeach; ?>
					</ul>
				<?php endif; ?>
			</div>
		</div>
	</div>

	<div class="col-lg-6 mb-3">
		<div class="card h-100">
			<div class="card-header d-flex justify-content-between align-items-center">
				<h5 class="card-title mb-0">Monthly Payouts (Day <?= (int)$summary['settings']['monthly_payout_day'] ?> of Month)</h5>
				<a href="<?= base_url('usercontrol/my_network') ?>" class="btn btn-sm btn-outline-primary">View Team Tree</a>
			</div>
			<div class="card-body table-responsive">
				<table class="table table-sm table-bordered mb-0">
					<thead>
						<tr>
							<th>Month</th>
							<th>Amount</th>
							<th>Status</th>
							<th>Date</th>
						</tr>
					</thead>
					<tbody>
						<?php if (empty($summary['payouts'])): ?>
							<tr><td colspan="4" class="text-center text-muted">No monthly payouts yet.</td></tr>
						<?php else: foreach ($summary['payouts'] as $p): ?>
							<tr>
								<td><?= htmlspecialchars($p['payout_month']) ?></td>
								<td><?= c_format($p['amount']) ?></td>
								<td><?= htmlspecialchars($p['status']) ?></td>
								<td><?= htmlspecialchars($p['created_at']) ?></td>
							</tr>
						<?php endforeach; endif; ?>
					</tbody>
				</table>
			</div>
		</div>
	</div>

	<div class="col-12">
		<div class="card">
			<div class="card-header">
				<h5 class="card-title mb-0">Direct Referrals &amp; Qualifying Purchase Status</h5>
			</div>
			<div class="card-body table-responsive">
				<table class="table table-sm table-bordered">
					<thead>
						<tr>
							<th>Member</th>
							<th>Email</th>
							<th>MLM Status</th>
							<th>Approved Purchases</th>
							<th>Qualifies (&ge; <?= c_format($summary['settings']['min_purchase_amount']) ?>)</th>
						</tr>
					</thead>
					<tbody>
						<?php if (empty($summary['direct_referrals'])): ?>
							<tr><td colspan="5" class="text-center text-muted">No direct referrals yet.</td></tr>
						<?php else: foreach ($summary['direct_referrals'] as $dr):
							$qualifies = (float)$dr['approved_purchase_total'] >= (float)$summary['settings']['min_purchase_amount'];
						?>
							<tr>
								<td><?= htmlspecialchars($dr['firstname'] . ' ' . $dr['lastname'] . ' (' . $dr['username'] . ')') ?></td>
								<td><?= htmlspecialchars($dr['email']) ?></td>
								<td>
									<span class="badge <?= !empty($dr['is_mlm_active']) ? 'bg-success' : 'bg-secondary' ?>">
										<?= !empty($dr['is_mlm_active']) ? 'Active' : 'Pending' ?>
									</span>
								</td>
								<td><?= c_format($dr['approved_purchase_total']) ?></td>
								<td>
									<span class="badge <?= $qualifies ? 'bg-success' : 'bg-warning text-dark' ?>">
										<?= $qualifies ? 'Yes' : 'No' ?>
									</span>
								</td>
							</tr>
						<?php endforeach; endif; ?>
					</tbody>
				</table>
			</div>
		</div>
	</div>
</div>
