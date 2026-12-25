<?php
$affCount = (int)($progress['affiliate_count'] ?? 0);
$totalEarned = (float)($progress['total_earned'] ?? 0);
$unlockedCount = (int)($progress['unlocked_count'] ?? 0);
$referralRules = $progress['referral_rules'] ?? [];
$purchaseRules = $progress['purchase_rules'] ?? [];
$buyerProgress = $progress['buyer_progress'] ?? [];
?>
<style>
.ms-hero {
    background: linear-gradient(135deg, #2e1065 0%, #5b21b6 45%, #c2410c 82%, #ff7a18 100%);
    border-radius: 18px;
    padding: 28px 32px;
    color: #fff;
}
.ms-stat-pill {
    background: rgba(255,255,255,0.16);
    border-radius: 14px;
    padding: 14px 22px;
    min-width: 140px;
}
.ms-rule-card {
    border: 0;
    border-radius: 16px;
    transition: transform .2s ease, box-shadow .2s ease;
}
.ms-rule-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 12px 26px rgba(15, 23, 42, .08) !important;
}
</style>

<div class="row g-4">
    <!-- Hero Summary -->
    <div class="col-12">
        <div class="ms-hero shadow-sm d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <span class="badge rounded-pill bg-white text-dark fw-semibold px-3 py-2 mb-2">
                    <i class="fas fa-flag-checkered text-danger me-1"></i> Milestones &amp; Rewards Tracker
                </span>
                <h3 class="fw-bold mb-1">Track Your Growth Goals</h3>
                <p class="mb-0 opacity-75">See how close you are to unlocking affiliate referral and referred-buyer purchase bonuses.</p>
            </div>
            <div class="d-flex flex-wrap gap-3">
                <div class="ms-stat-pill text-center">
                    <div class="small opacity-75">Direct Affiliates</div>
                    <div class="fs-3 fw-bold"><?= $affCount ?></div>
                </div>
                <div class="ms-stat-pill text-center">
                    <div class="small opacity-75">Unlocked</div>
                    <div class="fs-3 fw-bold"><?= $unlockedCount ?></div>
                </div>
                <div class="ms-stat-pill text-center">
                    <div class="small opacity-75">Milestone Earnings</div>
                    <div class="fs-3 fw-bold"><?= c_format($totalEarned) ?></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Referred Affiliates Milestones -->
    <div class="col-12">
        <h5 class="fw-bold mb-3"><i class="fas fa-users text-success me-2"></i>Referred Affiliates Milestones</h5>
        <?php if (empty($referralRules)): ?>
            <div class="card border-0 shadow-sm rounded-4 p-4 text-center text-muted">No active referred-affiliate milestone rules right now.</div>
        <?php else: ?>
            <div class="row g-3">
                <?php foreach ($referralRules as $rr): ?>
                <div class="col-md-6 col-lg-4">
                    <div class="card ms-rule-card shadow-sm h-100 p-4">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <span class="badge rounded-pill <?= $rr['achieved'] ? 'bg-success' : 'bg-warning text-dark' ?>">
                                <i class="fas <?= $rr['achieved'] ? 'fa-check-circle' : 'fa-hourglass-half' ?> me-1"></i>
                                <?= $rr['achieved'] ? 'Unlocked & Paid' : 'In Progress' ?>
                            </span>
                            <span class="fs-5 fw-bold text-success">+<?= c_format($rr['bonus_amount']) ?></span>
                        </div>
                        <h6 class="fw-bold mb-1"><?= htmlspecialchars($rr['title']) ?></h6>
                        <p class="text-muted small mb-3">
                            Refer <strong><?= (int)$rr['target_count'] ?></strong> direct affiliates
                        </p>
                        <div class="progress rounded-pill mb-2" style="height:10px;">
                            <div class="progress-bar <?= $rr['achieved'] ? 'bg-success' : 'bg-warning' ?>"
                                 role="progressbar"
                                 style="width: <?= (int)$rr['pct'] ?>%"></div>
                        </div>
                        <div class="d-flex justify-content-between small">
                            <span class="fw-semibold"><?= (int)$rr['current_count'] ?> / <?= (int)$rr['target_count'] ?> Affiliates</span>
                            <span class="text-muted">
                                <?= $rr['remaining'] > 0 ? ($rr['remaining'] . ' more needed') : 'Goal Reached!' ?>
                            </span>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>

    <!-- Referred Buyer Product Order Milestones -->
    <div class="col-12">
        <h5 class="fw-bold mb-3"><i class="fas fa-box-open text-primary me-2"></i>Referred User Product Order Milestones</h5>
        <?php if (!empty($purchaseRules)): ?>
            <div class="row g-3 mb-3">
                <?php foreach ($purchaseRules as $pr): ?>
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm rounded-4 p-3 h-100">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <div class="fw-bold"><?= htmlspecialchars($pr['title']) ?></div>
                                <div class="small text-muted">When any referred user buys <strong><?= (int)$pr['target_count'] ?></strong> products</div>
                            </div>
                            <span class="badge rounded-pill bg-primary px-3 py-2">+<?= c_format($pr['bonus_amount']) ?></span>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
            <div class="card-header bg-white py-3 px-4">
                <h6 class="mb-0 fw-bold">Your Referred Buyers Progress</h6>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr class="small text-uppercase text-muted">
                            <th class="ps-4">Referred User</th>
                            <th>Completed Products</th>
                            <th style="min-width:220px;">Progress to Next Goal</th>
                            <th>Remaining</th>
                            <th class="pe-4">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($buyerProgress)): ?>
                            <tr>
                                <td colspan="5" class="text-center py-4 text-muted">No referred users yet. Share your referral link to start tracking!</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($buyerProgress as $bp): ?>
                            <tr>
                                <td class="ps-4">
                                    <div class="fw-semibold"><?= htmlspecialchars($bp['name']) ?></div>
                                    <small class="text-muted">@<?= htmlspecialchars($bp['username']) ?></small>
                                </td>
                                <td class="fw-bold"><?= (int)$bp['total_qty'] ?></td>
                                <td>
                                    <div class="progress rounded-pill mb-1" style="height:8px;">
                                        <div class="progress-bar <?= $bp['all_unlocked'] ? 'bg-success' : 'bg-primary' ?>" style="width:<?= (int)$bp['pct'] ?>%"></div>
                                    </div>
                                    <small class="text-muted">
                                        <?= (int)$bp['total_qty'] ?> / <?= (int)$bp['next_target'] ?>
                                        <?= $bp['next_bonus'] > 0 ? ' (Bonus: ' . c_format($bp['next_bonus']) . ')' : '' ?>
                                    </small>
                                </td>
                                <td>
                                    <?= $bp['remaining'] > 0 ? '<span class="fw-semibold text-dark">' . (int)$bp['remaining'] . ' more</span>' : '<span class="text-success fw-semibold">Completed</span>' ?>
                                </td>
                                <td class="pe-4">
                                    <?php if ($bp['all_unlocked']): ?>
                                        <span class="badge rounded-pill bg-success"><i class="fas fa-check me-1"></i>Unlocked</span>
                                    <?php elseif ($bp['unlocked_cnt'] > 0): ?>
                                        <span class="badge rounded-pill bg-info text-dark"><?= (int)$bp['unlocked_cnt'] ?> Unlocked</span>
                                    <?php else: ?>
                                        <span class="badge rounded-pill bg-warning text-dark">In Progress</span>
                                    <?php endif; ?>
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

