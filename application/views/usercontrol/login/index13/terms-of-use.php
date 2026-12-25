<?php
$ny_custom_page = true;
include_once "header.php";
?>

<div class="col-12">
    <div class="ny-page-card ny-page-card--narrow mx-auto">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 pb-4 mb-4 border-bottom border-white border-opacity-10">
            <div>
                <div class="ny-hero-eyebrow mb-2">
                    <span class="ny-hero-dot"></span>
                    <span>Legal &amp; Policies</span>
                </div>
                <h1 class="h2 fw-bold text-white mb-1"><?= !empty($tnc['heading']) ? htmlspecialchars($tnc['heading']) : 'Terms of Use' ?></h1>
                <p class="text-white-50 mb-0 small">Guidelines governing Nooryak-Network store orders, partner accounts, and INR payouts.</p>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <a href="<?= base_url() ?>" class="btn btn-sm ny-glass-mini-btn">
                    <i class="bi bi-arrow-left me-1"></i>Back to Home
                </a>
                <a href="<?= base_url('store') ?>" class="btn btn-sm ny-nav-cta">
                    <i class="bi bi-shop me-1"></i>Visit Store
                </a>
            </div>
        </div>

        <div class="ny-page-prose">
            <?= !empty($tnc['content'])
                ? $tnc['content']
                : '<p>Please review the Nooryak-Network Terms of Use for shopping, vendor listings, referral commissions, and INR wallet withdrawals.</p>'; ?>
        </div>
    </div>
</div>

<?php include_once "footer.php"; ?>

