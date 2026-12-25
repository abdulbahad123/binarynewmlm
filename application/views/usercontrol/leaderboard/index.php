<?php
$topThree = array_slice($populer_users ?? [], 0, 3);
$currentUserId = (int)($userdetails['id'] ?? 0);
$myRank = null;
foreach (($populer_users ?? []) as $idx => $u) {
    if ((int)($u['user_id'] ?? $u['id'] ?? 0) === $currentUserId) {
        $myRank = $idx + 1;
        break;
    }
}
?>
<style>
.lb-hero {
    background: linear-gradient(135deg, #1e1b4b 0%, #4338ca 55%, #6366f1 100%);
    border-radius: 18px;
    padding: 28px 32px;
    color: #fff;
    position: relative;
    overflow: hidden;
}
.lb-hero::after {
    content: "";
    position: absolute;
    right: -40px;
    top: -40px;
    width: 220px;
    height: 220px;
    background: radial-gradient(circle, rgba(255,255,255,0.14) 0%, rgba(255,255,255,0) 70%);
    border-radius: 50%;
}
.lb-podium-card {
    border: 0;
    border-radius: 18px;
    transition: transform .2s ease, box-shadow .2s ease;
    position: relative;
    overflow: hidden;
}
.lb-podium-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 14px 30px rgba(15, 23, 42, .10) !important;
}
.lb-rank-1 { background: linear-gradient(180deg, #fffbeb 0%, #ffffff 65%); border-top: 4px solid #f59e0b !important; }
.lb-rank-2 { background: linear-gradient(180deg, #f8fafc 0%, #ffffff 65%); border-top: 4px solid #94a3b8 !important; }
.lb-rank-3 { background: linear-gradient(180deg, #fff7ed 0%, #ffffff 65%); border-top: 4px solid #ea580c !important; }
.lb-avatar-ring {
    width: 72px;
    height: 72px;
    object-fit: cover;
    border-radius: 50%;
    padding: 3px;
    background: #fff;
    box-shadow: 0 6px 18px rgba(15, 23, 42, 0.12);
}
.lb-table-card {
    border: 0;
    border-radius: 18px;
    overflow: hidden;
}
.lb-row-me {
    background-color: #eef2ff !important;
}
</style>

<div class="row g-4">
    <!-- Hero Header -->
    <div class="col-12">
        <div class="lb-hero shadow-sm d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <span class="badge rounded-pill bg-warning text-dark fw-semibold px-3 py-2 mb-2">
                    <i class="fas fa-trophy me-1"></i> <?= __('user.leaderboard') ?: 'Leaderboard' ?>
                </span>
                <h3 class="fw-bold mb-1"><?= __('user.top_affiliates') ?: 'Top Performing Affiliates' ?></h3>
                <p class="mb-0 opacity-75">Ranked by verified earnings, conversions, and referral traffic across Nooryak-Network.</p>
            </div>
            <div class="d-flex align-items-center gap-3">
                <div class="bg-white bg-opacity-10 rounded-4 px-4 py-3 text-center">
                    <div class="small opacity-75">Your Rank</div>
                    <div class="fs-4 fw-bold"><?= $myRank ? '#' . $myRank : 'Unranked' ?></div>
                </div>
                <div class="bg-white bg-opacity-10 rounded-4 px-4 py-3 text-center">
                    <div class="small opacity-75">Listed Partners</div>
                    <div class="fs-4 fw-bold"><?= count($populer_users ?? []) ?></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Top 3 Podium Cards -->
    <?php if (!empty($topThree)): ?>
        <?php
        $podiumMeta = [
            0 => ['cls' => 'lb-rank-1', 'badge' => 'bg-warning text-dark', 'label' => '#1 Champion', 'icon' => 'fa-crown'],
            1 => ['cls' => 'lb-rank-2', 'badge' => 'bg-secondary text-white', 'label' => '#2 Runner-Up', 'icon' => 'fa-medal'],
            2 => ['cls' => 'lb-rank-3', 'badge' => 'bg-danger text-white', 'label' => '#3 Top Performer', 'icon' => 'fa-award'],
        ];
        foreach ($topThree as $idx => $pu):
            $pm = $podiumMeta[$idx];
            $paName = trim(($pu['firstname'] ?? '') . ' ' . ($pu['lastname'] ?? ''));
            if ($paName === '') $paName = $pu['username'] ?? 'Affiliate';
            $paAvatar = $products->getAvatar($pu['avatar'] ?? '');
            $isMe = ((int)($pu['id'] ?? 0) === $currentUserId);
            $isMe = ((int)($pu['user_id'] ?? $pu['id'] ?? 0) === $currentUserId);
        ?>
        <div class="col-md-4">
            <div class="card lb-podium-card shadow-sm h-100 <?= $pm['cls'] ?>">
                <div class="card-body text-center p-4">
                    <div class="mb-3">
                        <span class="badge rounded-pill <?= $pm['badge'] ?> px-3 py-2">
                            <i class="fas <?= $pm['icon'] ?> me-1"></i><?= $pm['label'] ?>
                        </span>
                        <?php if ($isMe): ?>
                            <span class="badge rounded-pill bg-primary ms-1">You</span>
                        <?php endif; ?>
                    </div>
                    <img src="<?= $paAvatar ?>" alt="<?= htmlspecialchars($paName) ?>" class="lb-avatar-ring mb-3">
                    <h5 class="fw-bold mb-1 text-dark"><?= htmlspecialchars($paName) ?></h5>
                    <div class="text-muted small mb-3">
                        <?php if (!empty($pu['country_code'])): ?>
                            <span class="badge bg-light text-dark border me-1"><?= htmlspecialchars($pu['country_code']) ?></span>
                        <?php endif; ?>
                        <?= htmlspecialchars($pu['country_name'] ?? 'Global') ?>
                    </div>
                    <div class="fs-4 fw-bold text-primary mb-3"><?= $fun_c_format($pu['amount'] ?? 0) ?></div>
                    <div class="d-flex justify-content-center gap-4 pt-3 border-top small text-muted">
                        <div>
                            <div class="fw-bold text-dark"><?= number_format((int)($pu['total_conversions'] ?? 0)) ?></div>
                            <div>Conversions</div>
                        </div>
                        <div>
                            <div class="fw-bold text-dark"><?= number_format((int)($pu['total_clicks'] ?? 0)) ?></div>
                            <div>Clicks</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    <?php endif; ?>

    <!-- Full Ranked Table -->
    <div class="col-12">
        <div class="card lb-table-card shadow-sm">
            <div class="card-header bg-white py-3 px-4 d-flex justify-content-between align-items-center">
                <h5 class="mb-0 fw-bold text-dark">
                    <i class="fas fa-ranking-star text-primary me-2"></i>All Top Affiliates
                </h5>
                <span class="text-muted small">Updated live from verified wallet earnings</span>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr class="text-uppercase text-muted" style="font-size:.74rem;letter-spacing:.5px;">
                            <th class="ps-4" style="width:70px;">Rank</th>
                            <th>Affiliate</th>
                            <th>Country</th>
                            <th class="text-end">Conversions</th>
                            <th class="text-end">Clicks</th>
                            <th class="text-end pe-4">Total Earnings</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($populer_users)): ?>
                            <tr>
                                <td colspan="6" class="text-center py-5 text-muted">No leaderboard data available yet.</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($populer_users as $idx => $pu):
                                $rank = $idx + 1;
                                $paName = trim(($pu['firstname'] ?? '') . ' ' . ($pu['lastname'] ?? ''));
                                if ($paName === '') $paName = $pu['username'] ?? 'Affiliate';
                                $paAvatar = $products->getAvatar($pu['avatar'] ?? '');
                                $isMe = ((int)($pu['id'] ?? 0) === $currentUserId);
                                $isMe = ((int)($pu['user_id'] ?? $pu['id'] ?? 0) === $currentUserId);
                            ?>
                            <tr class="<?= $isMe ? 'lb-row-me' : '' ?>">
                                <td class="ps-4">
                                    <?php if ($rank === 1): ?>
                                        <span class="badge rounded-pill bg-warning text-dark px-2 py-1"><i class="fas fa-crown me-1"></i>1</span>
                                    <?php elseif ($rank === 2): ?>
                                        <span class="badge rounded-pill bg-secondary px-2 py-1"><i class="fas fa-medal me-1"></i>2</span>
                                    <?php elseif ($rank === 3): ?>
                                        <span class="badge rounded-pill bg-danger px-2 py-1"><i class="fas fa-award me-1"></i>3</span>
                                    <?php else: ?>
                                        <span class="fw-semibold text-muted">#<?= $rank ?></span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div class="d-flex align-items-center gap-3">
                                        <img src="<?= $paAvatar ?>" alt="" class="rounded-circle" style="width:38px;height:38px;object-fit:cover;">
                                        <div>
                                            <div class="fw-semibold text-dark">
                                                <?= htmlspecialchars($paName) ?>
                                                <?php if ($isMe): ?>
                                                    <span class="badge bg-primary ms-1">You</span>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td class="text-muted">
                                    <?php if (!empty($pu['country_code'])): ?>
                                        <span class="badge bg-light text-dark border me-1"><?= htmlspecialchars($pu['country_code']) ?></span>
                                    <?php endif; ?>
                                    <?= htmlspecialchars($pu['country_name'] ?? '—') ?>
                                </td>
                                <td class="text-end fw-semibold"><?= number_format((int)($pu['total_conversions'] ?? 0)) ?></td>
                                <td class="text-end text-muted"><?= number_format((int)($pu['total_clicks'] ?? 0)) ?></td>
                                <td class="text-end pe-4 fw-bold text-primary"><?= $fun_c_format($pu['amount'] ?? 0) ?></td>
                            </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

