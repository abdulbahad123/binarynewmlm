<?php
$ny_custom_page = true;
include_once "header.php";
?>

<div class="col-12">
    <div class="ny-page-card mx-auto">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 pb-4 mb-4 border-bottom border-white border-opacity-10">
            <div>
                <div class="ny-hero-eyebrow mb-2">
                    <span class="ny-hero-dot"></span>
                    <span>About Nooryak-Network</span>
                </div>
                <h1 class="h2 fw-bold text-white mb-1"><?= htmlspecialchars($SiteSetting['name'] ?? 'Nooryak-Network') ?> — About Us</h1>
                <p class="text-white-50 mb-0 small">Curated e-commerce &amp; transparent partner rewards in INR (₹).</p>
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

        <div class="row g-4 align-items-center">
            <div class="col-12 col-lg-5">
                <div class="ny-page-media rounded-4 overflow-hidden">
                    <img src="<?= base_url('assets/images/site/nooryak-about.jpg') ?>" alt="About Nooryak" class="w-100 h-100 object-fit-cover">
                </div>
            </div>
            <div class="col-12 col-lg-7">
                <div class="ny-page-prose">
                    <?= !empty($setting['about_content'])
                        ? $setting['about_content']
                        : '<p>Welcome to Nooryak-Network — a modern multi-vendor marketplace and referral partner network built around transparent INR (₹) pricing, verified sellers, and real-time reward tracking.</p>'; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include_once "footer.php"; ?>

