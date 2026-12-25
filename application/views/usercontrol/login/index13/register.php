<?php
/**
 * Referral register URLs — same landing as login; offcanvas opens on Register (Theme 1 parity).
 */
include_once "header.php";
?>

<?= $hook_floating_pulse ?? '' ?>

<div class="d-none" data-glass-auth-autoshow="1" aria-hidden="true"></div>

                    <div class="glass-hero-intro-wrap mt-3">
                        <div class="glass-hero-intro glass-hero-intro--collapsible">
                            <div class="glass-hero-intro-inner">
                                <p class="glass-hero-body"><?= $setting['content'] ?? '' ?></p>
                            </div>
                        </div>
                        <button type="button"
                                class="btn btn-link glass-hero-readmore-btn p-0 mt-2 text-decoration-none fw-semibold d-none"
                                data-read-more="<?= htmlspecialchars(__('front.idx1_read_more'), ENT_QUOTES, 'UTF-8') ?>"
                                data-read-less="<?= htmlspecialchars(__('front.idx1_read_less'), ENT_QUOTES, 'UTF-8') ?>">
                            <span class="glass-hero-readmore-label" style="color:rgba(255,255,255,0.7)"><?= __('front.idx1_read_more') ?></span>
                        </button>
                    </div>

                    <div class="trust-badges d-flex justify-content-center justify-content-lg-start gap-3 mt-4 flex-wrap">
                        <div class="trust-badge ny-feature-pill">
                            <i class="bi bi-bag-check-fill fs-5 text-info"></i>
                            <div class="text-start">
                                <div class="fw-semibold small">Curated Store</div>
                                <div class="ny-pill-sub">Verified INR Products</div>
                            </div>
                        </div>
                        <div class="trust-badge ny-feature-pill">
                            <i class="bi bi-share-fill fs-5 text-warning"></i>
                            <div class="text-start">
                                <div class="fw-semibold small">Share &amp; Earn</div>
                                <div class="ny-pill-sub">Multi-Level Rewards</div>
                            </div>
                        </div>
                        <div class="trust-badge ny-feature-pill">
                            <i class="bi bi-currency-rupee fs-5 text-success"></i>
                            <div class="text-start">
                                <div class="fw-semibold small">Fast INR Payouts</div>
                                <div class="ny-pill-sub">Live Wallet Tracking</div>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex flex-wrap justify-content-center justify-content-lg-start gap-3 mt-4 ny-hero-cta-row">
                        <button type="button"
                                class="btn glass-btn-primary glass-cta-hero"
                                data-bs-toggle="offcanvas"
                                data-bs-target="#glassAuthOffcanvas"
                                aria-controls="glassAuthOffcanvas">
                            <i class="bi bi-rocket-takeoff me-2"></i><?= __('front.idx1_join_or_login') ?>
                        </button>
                        <a href="<?= base_url('store') ?>" class="btn ny-btn-ghost-store">
                            <i class="bi bi-shop me-2"></i>Explore Store
                        </a>
                    </div>

                </div>
            </div>

            <div class="col-12 col-lg-5 d-flex glass-stats-col">
                <div class="glass-stats-zone glass-stats-zone--side w-100">
                    <div class="ny-showcase-card">
                        <div class="ny-showcase-media mb-3">
                            <img src="<?= base_url('assets/images/site/why-nooryak-banner.jpg') ?>" onerror="this.src='<?= base_url('assets/images/site/nooryak-store-hero.jpg') ?>';" alt="Why Nooryak-Network" class="ny-showcase-img">
                            <div class="ny-showcase-media-badges">
                                <span class="ny-showcase-badge"><i class="bi bi-stars me-1"></i>Why Nooryak-Network</span>
                                <span class="ny-inr-chip"><i class="bi bi-currency-rupee"></i>INR Ready</span>
                            </div>
                        </div>
                        <h5 class="fw-bold text-white mb-2">One Platform. Shop, Sell &amp; Grow.</h5>
                        <p class="small text-white-50 mb-3">Shop curated products, launch your vendor catalog, or build a referral network—all with transparent ₹ INR payouts.</p>
                        <div class="ny-showcase-list mb-3">
                            <div class="ny-showcase-item">
                                <span class="ny-showcase-ico bg-primary bg-opacity-25 text-info"><i class="bi bi-cart-check"></i></span>
                                <div>
                                    <div class="fw-semibold small text-white">Direct E-Commerce Store</div>
                                    <div class="ny-item-sub">Browse categories, apply coupons &amp; track orders</div>
                                </div>
                            </div>
                            <div class="ny-showcase-item">
                                <span class="ny-showcase-ico bg-success bg-opacity-25 text-success"><i class="bi bi-diagram-3"></i></span>
                                <div>
                                    <div class="fw-semibold small text-white">Referral &amp; Team Rewards</div>
                                    <div class="ny-item-sub">Real-time wallet credits in ₹ INR on completed orders</div>
                                </div>
                            </div>
                            <div class="ny-showcase-item">
                                <span class="ny-showcase-ico bg-warning bg-opacity-25 text-warning"><i class="bi bi-shield-check"></i></span>
                                <div>
                                    <div class="fw-semibold small text-white">Transparent Terms &amp; Support</div>
                                    <div class="ny-item-sub">Clear policies, ticket helpdesk &amp; secure payouts</div>
                                </div>
                            </div>
                        </div>
                        <div class="d-flex flex-wrap gap-2 pt-2 border-top border-white border-opacity-10">
                            <a href="<?= base_url('about') ?>" class="btn btn-sm ny-glass-mini-btn">
                                <i class="bi bi-info-circle me-1"></i>About Us
                            </a>
                            <a href="<?= base_url('terms-of-use') ?>" class="btn btn-sm ny-glass-mini-btn">
                                <i class="bi bi-file-text me-1"></i>Terms of Use
                            </a>
                            <a href="<?= base_url('store') ?>" class="btn btn-sm ny-glass-mini-btn ms-auto">
                                Open Store <i class="bi bi-arrow-up-right ms-1"></i>
                            </a>
                        </div>
                    </div>
                    <?= $hook_form_bottom ?? '' ?>
                </div>
            </div>

<?php include_once "_ecommerce_showcase.php"; ?>

<?php
$glass_auth_panel = 'register';
include_once "footer.php";
?>
