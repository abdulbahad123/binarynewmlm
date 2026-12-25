<div class="row">
	<div class="col-12">
		<?php if ($this->session->flashdata('success')): ?>
			<div class="alert alert-success"><?= $this->session->flashdata('success') ?></div>
		<?php endif; ?>
		<?php if ($this->session->flashdata('error')): ?>
			<div class="alert alert-danger"><?= $this->session->flashdata('error') ?></div>
		<?php endif; ?>
	</div>

	<div class="col-lg-4">
		<div class="card m-b-30">
			<div class="card-header">
				<h5 class="card-title mb-0"><?= !empty($edit_rank) ? 'Edit Rank' : 'Add Team Rank' ?></h5>
			</div>
			<div class="card-body">
				<form method="post" action="<?= base_url('admincontrol/mlm_rank_save') ?>">
					<input type="hidden" name="id" value="<?= !empty($edit_rank) ? (int)$edit_rank['id'] : 0 ?>">

					<div class="mb-3">
						<label class="form-label">Rank Name</label>
						<input type="text" name="name" class="form-control" required value="<?= htmlspecialchars($edit_rank['name'] ?? '') ?>" placeholder="e.g. Silver Leader">
					</div>

					<div class="mb-3">
						<label class="form-label">Min Purchase Per Team Member (<?= $currency_symbol ?>)</label>
						<input type="number" step="0.01" min="0" name="min_member_purchase" class="form-control" required value="<?= htmlspecialchars($edit_rank['min_member_purchase'] ?? '10000') ?>">
					</div>

					<div class="mb-3">
						<label class="form-label">Qualifying Team Member Count</label>
						<input type="number" min="1" name="qualifying_member_count" class="form-control" required value="<?= (int)($edit_rank['qualifying_member_count'] ?? 5) ?>">
					</div>

					<div class="mb-3">
						<label class="form-label">Team Business Target (<?= $currency_symbol ?>)</label>
						<input type="number" step="0.01" min="0" name="team_business_target" class="form-control" required value="<?= htmlspecialchars($edit_rank['team_business_target'] ?? '50000') ?>">
					</div>

					<div class="mb-3">
						<label class="form-label">Qualification Period (Days)</label>
						<input type="number" min="1" name="qualification_days" class="form-control" required value="<?= (int)($edit_rank['qualification_days'] ?? 30) ?>">
					</div>

					<div class="mb-3">
						<label class="form-label">Rank Reward Amount (<?= $currency_symbol ?>)</label>
						<input type="number" step="0.01" min="0" name="reward_amount" class="form-control" required value="<?= htmlspecialchars($edit_rank['reward_amount'] ?? '0') ?>">
					</div>

					<div class="mb-3">
						<label class="form-label">Reward Title / Perk (Optional)</label>
						<input type="text" name="reward_title" class="form-control" value="<?= htmlspecialchars($edit_rank['reward_title'] ?? '') ?>" placeholder="e.g. Gold Badge + Bonus">
					</div>

					<div class="row">
						<div class="col-6 mb-3">
							<label class="form-label">Sort Order</label>
							<input type="number" min="1" name="sort_order" class="form-control" value="<?= (int)($edit_rank['sort_order'] ?? 1) ?>">
						</div>
						<div class="col-6 mb-3">
							<label class="form-label">Status</label>
							<select name="status" class="form-control">
								<option value="1" <?= (!isset($edit_rank['status']) || (int)$edit_rank['status'] === 1) ? 'selected' : '' ?>>Active</option>
								<option value="0" <?= (isset($edit_rank['status']) && (int)$edit_rank['status'] === 0) ? 'selected' : '' ?>>Inactive</option>
							</select>
						</div>
					</div>

					<button type="submit" class="btn btn-primary"><?= !empty($edit_rank) ? 'Update Rank' : 'Create Rank' ?></button>
					<?php if (!empty($edit_rank)): ?>
						<a href="<?= base_url('admincontrol/mlm_ranks') ?>" class="btn btn-secondary">Cancel</a>
					<?php endif; ?>
				</form>
			</div>
		</div>
	</div>

	<div class="col-lg-8">
		<div class="card m-b-30">
			<div class="card-header d-flex justify-content-between align-items-center">
				<h5 class="card-title mb-0">Configured Team Ranks</h5>
				<a href="<?= base_url('admincontrol/mlm_rank_evaluate') ?>" class="btn btn-success btn-sm">Evaluate All Members Now</a>
			</div>
			<div class="card-body table-responsive">
				<table class="table table-bordered table-striped">
					<thead>
						<tr>
							<th>Rank</th>
							<th>Min/Member</th>
							<th>Qualifying Members</th>
							<th>Team Business</th>
							<th>Period</th>
							<th>Reward</th>
							<th>Status</th>
							<th>Actions</th>
						</tr>
					</thead>
					<tbody>
						<?php if (empty($ranks)): ?>
							<tr><td colspan="8" class="text-center text-muted">No ranks configured yet.</td></tr>
						<?php else: foreach ($ranks as $r): ?>
							<tr>
								<td><strong><?= htmlspecialchars($r['name']) ?></strong><?php if (!empty($r['reward_title'])): ?><br><small class="text-muted"><?= htmlspecialchars($r['reward_title']) ?></small><?php endif; ?></td>
								<td><?= c_format($r['min_member_purchase']) ?></td>
								<td><?= (int)$r['qualifying_member_count'] ?></td>
								<td><?= c_format($r['team_business_target']) ?></td>
								<td><?= (int)$r['qualification_days'] ?> days</td>
								<td><?= c_format($r['reward_amount']) ?></td>
								<td>
									<span class="badge <?= (int)$r['status'] === 1 ? 'badge-success bg-success' : 'badge-secondary bg-secondary' ?>">
										<?= (int)$r['status'] === 1 ? 'Active' : 'Inactive' ?>
									</span>
								</td>
								<td>
									<a href="<?= base_url('admincontrol/mlm_ranks?edit=' . (int)$r['id']) ?>" class="btn btn-sm btn-outline-primary">Edit</a>
									<a href="<?= base_url('admincontrol/mlm_rank_toggle/' . (int)$r['id']) ?>" class="btn btn-sm btn-outline-warning">Toggle</a>
									<a href="<?= base_url('admincontrol/mlm_rank_delete/' . (int)$r['id']) ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete this rank?')">Delete</a>
								</td>
							</tr>
						<?php endforeach; endif; ?>
					</tbody>
				</table>
			</div>
		</div>
	</div>
</div>
