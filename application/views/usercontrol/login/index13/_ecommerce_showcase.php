<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$showcaseProducts = [];
try {
    $ci =& get_instance();
    if (isset($ci->db)) {
        $q = $ci->db->query("SELECT product_id, product_name, product_price, product_msrp, product_slug, product_featured_image FROM product WHERE product_status = 1 ORDER BY product_id DESC LIMIT 10");
        if ($q && $q->num_rows() > 0) {
            foreach ($q->result_array() as $row) {
                $img = !empty($row['product_featured_image'])
                    ? base_url('assets/images/product/upload/thumb/' . $row['product_featured_image'])
                    : base_url('assets/images/site/nooryak-store-hero.jpg');
                $price = (float) $row['product_price'];
                $mrp = (float) ($row['product_msrp'] ?? 0);
                $showcaseProducts[] = [
                    'title'   => $row['product_name'],
                    'cat'     => 'Store Catalog',
                    'price'   => '₹' . number_format($price, 0),
                    'mrp'     => $mrp > $price ? '₹' . number_format($mrp, 0) : '',
                    'badge'   => 'Featured',
                    'reward'  => 'Partner Rewards',
                    'rating'  => '4.9',
                    'reviews' => '42',
                    'img'     => $img,
                    'url'     => !empty($row['product_slug']) ? base_url('store/product/' . $row['product_slug']) : base_url('store'),
                ];
            }
        }
    }
} catch (Throwable $e) {
    $showcaseProducts = [];
}

if (empty($showcaseProducts)) {
    $showcaseProducts = [
        [
            'title'   => 'Studio Wireless ANC Headphones',
            'cat'     => 'Audio & Tech',
            'price'   => '₹2,499',
            'mrp'     => '₹3,999',
            'badge'   => 'Bestseller',
            'reward'  => '12% Reward',
            'rating'  => '4.9',
            'reviews' => '184',
            'img'     => base_url('assets/images/site/nooryak-store-hero.jpg'),
            'url'     => base_url('store'),
        ],
        [
            'title'   => 'Smart AMOLED Fitness Watch Pro',
            'cat'     => 'Wearables',
            'price'   => '₹3,199',
            'mrp'     => '₹4,799',
            'badge'   => 'Trending',
            'reward'  => '15% Reward',
            'rating'  => '4.8',
            'reviews' => '142',
            'img'     => base_url('assets/store/starter2026/img/demo-slide-1.jpg'),
            'url'     => base_url('store'),
        ],
        [
            'title'   => 'Curated Lifestyle Gift Hamper',
            'cat'     => 'Gift Sets',
            'price'   => '₹1,899',
            'mrp'     => '₹2,699',
            'badge'   => 'Hot Deal',
            'reward'  => '₹220 Reward',
            'rating'  => '4.9',
            'reviews' => '96',
            'img'     => base_url('assets/images/site/nooryak-about.jpg'),
            'url'     => base_url('store'),
        ],
        [
            'title'   => 'Minimalist Everyday Carry Tech Kit',
            'cat'     => 'Accessories',
            'price'   => '₹1,299',
            'mrp'     => '₹1,999',
            'badge'   => 'Partner Pick',
            'reward'  => '10% Reward',
            'rating'  => '4.7',
            'reviews' => '73',
            'img'     => base_url('assets/store/starter2026/img/demo-card-1.jpg'),
            'url'     => base_url('store'),
        ],
        [
            'title'   => 'Express Care Priority Bundle',
            'cat'     => 'Essentials',
            'price'   => '₹999',
            'mrp'     => '₹1,499',
            'badge'   => 'Free Delivery',
            'reward'  => '10% Reward',
            'rating'  => '4.8',
            'reviews' => '118',
            'img'     => base_url('assets/store/starter2026/img/demo-card-2.jpg'),
            'url'     => base_url('store'),
        ],
        [
            'title'   => 'Signature Workspace Desk Set',
            'cat'     => 'Smart Home',
            'price'   => '₹2,799',
            'mrp'     => '₹3,599',
            'badge'   => 'New Arrival',
            'reward'  => '14% Reward',
            'rating'  => '4.9',
            'reviews' => '64',
            'img'     => base_url('assets/store/starter2026/img/demo-slide-2.jpg'),
            'url'     => base_url('store'),
        ],
        [
            'title'   => 'Value Saver Mega Deal Pack',
            'cat'     => 'Value Combos',
            'price'   => '₹1,599',
            'mrp'     => '₹2,399',
            'badge'   => 'Top Rated',
            'reward'  => '₹190 Reward',
            'rating'  => '4.8',
            'reviews' => '211',
            'img'     => base_url('assets/store/starter2026/img/demo-card-3.jpg'),
            'url'     => base_url('store'),
        ],
    ];
}
?>

<div class="col-12 ny-landing-ecom mt-5">

    <!-- Curated Store Collections Strip -->
    <div class="ny-ecom-cat-grid mb-4">
        <a href="<?= base_url('store/category') ?>" class="ny-ecom-cat-card">
            <span class="ny-ecom-cat-ico bg-primary bg-opacity-25 text-info"><i class="bi bi-headphones"></i></span>
            <div>
                <div class="fw-semibold text-white small">Audio &amp; Gadgets</div>
                <div class="ny-ecom-cat-sub">Starting ₹899</div>
            </div>
        </a>
        <a href="<?= base_url('store/category') ?>" class="ny-ecom-cat-card">
            <span class="ny-ecom-cat-ico bg-success bg-opacity-25 text-success"><i class="bi bi-smartwatch"></i></span>
            <div>
                <div class="fw-semibold text-white small">Smart Wearables</div>
                <div class="ny-ecom-cat-sub">Up to 35% Off</div>
            </div>
        </a>
        <a href="<?= base_url('store/category') ?>" class="ny-ecom-cat-card">
            <span class="ny-ecom-cat-ico bg-warning bg-opacity-25 text-warning"><i class="bi bi-gift"></i></span>
            <div>
                <div class="fw-semibold text-white small">Lifestyle &amp; Gifts</div>
                <div class="ny-ecom-cat-sub">Free Shipping ₹999+</div>
            </div>
        </a>
        <a href="<?= base_url('store') ?>" class="ny-ecom-cat-card">
            <span class="ny-ecom-cat-ico bg-info bg-opacity-25 text-info"><i class="bi bi-diagram-3"></i></span>
            <div>
                <div class="fw-semibold text-white small">Partner Top Picks</div>
                <div class="ny-ecom-cat-sub">Up to 15% Commission</div>
            </div>
        </a>
    </div>

    <!-- Scrolling Storefront Showcase -->
    <div class="ny-ecom-showcase-box mb-4">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-3">
            <div>
                <div class="ny-hero-eyebrow mb-2">
                    <span class="ny-hero-dot"></span>
                    <span>Nooryak-Network Storefront</span>
                </div>
                <h2 class="h4 fw-bold text-white mb-1">Trending Products &amp; Partner Rewards</h2>
                <p class="small text-white-50 mb-0">Explore curated INR products — shop directly or share referral links to earn multi-level commissions.</p>
            </div>
            <div class="d-flex align-items-center gap-2">
                <button type="button" class="ny-scroll-btn" id="nyProdPrev" aria-label="Scroll products left">
                    <i class="bi bi-chevron-left"></i>
                </button>
                <button type="button" class="ny-scroll-btn" id="nyProdNext" aria-label="Scroll products right">
                    <i class="bi bi-chevron-right"></i>
                </button>
                <a href="<?= base_url('store') ?>" class="btn btn-sm ny-nav-cta ms-1">
                    Browse Store <i class="bi bi-arrow-right ms-1"></i>
                </a>
            </div>
        </div>

        <div class="ny-prod-marquee-wrap" id="nyProdScroller">
            <div class="ny-prod-track" id="nyProdTrack">
                <?php foreach (array_merge($showcaseProducts, $showcaseProducts) as $p): ?>
                <div class="ny-prod-card">
                    <div class="ny-prod-media">
                        <img src="<?= htmlspecialchars($p['img'], ENT_QUOTES, 'UTF-8') ?>"
                             alt="<?= htmlspecialchars($p['title'], ENT_QUOTES, 'UTF-8') ?>"
                             loading="lazy">
                        <span class="ny-prod-badge"><?= htmlspecialchars($p['badge'], ENT_QUOTES, 'UTF-8') ?></span>
                        <span class="ny-prod-reward"><i class="bi bi-stars me-1"></i><?= htmlspecialchars($p['reward'], ENT_QUOTES, 'UTF-8') ?></span>
                    </div>
                    <div class="ny-prod-body">
                        <div class="d-flex align-items-center justify-content-between mb-1">
                            <span class="ny-prod-cat"><?= htmlspecialchars($p['cat'], ENT_QUOTES, 'UTF-8') ?></span>
                            <span class="ny-prod-rate"><i class="bi bi-star-fill text-warning me-1"></i><?= $p['rating'] ?> (<?= $p['reviews'] ?>)</span>
                        </div>
                        <h3 class="ny-prod-title"><?= htmlspecialchars($p['title'], ENT_QUOTES, 'UTF-8') ?></h3>
                        <div class="d-flex align-items-center justify-content-between mt-auto pt-2">
                            <div>
                                <span class="ny-prod-price"><?= htmlspecialchars($p['price'], ENT_QUOTES, 'UTF-8') ?></span>
                                <?php if (!empty($p['mrp'])): ?>
                                <span class="ny-prod-mrp"><?= htmlspecialchars($p['mrp'], ENT_QUOTES, 'UTF-8') ?></span>
                                <?php endif; ?>
                            </div>
                            <a href="<?= htmlspecialchars($p['url'], ENT_QUOTES, 'UTF-8') ?>" class="ny-prod-cta">
                                View <i class="bi bi-bag-check ms-1"></i>
                            </a>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

    <!-- Dual Ecommerce & Network Promo Banners -->
    <div class="row g-3">
        <div class="col-12 col-lg-7">
            <div class="ny-promo-banner ny-promo-banner--store h-100">
                <div class="row g-3 align-items-center">
                    <div class="col-sm-8">
                        <span class="ny-showcase-badge mb-2 d-inline-flex"><i class="bi bi-truck me-1"></i>Free Delivery ₹999+</span>
                        <h4 class="fw-bold text-white mb-2">Shop Curated Products in INR (₹)</h4>
                        <p class="small text-white-50 mb-3">Transparent rupee pricing, verified quality checks, and instant order tracking inside the Nooryak-Network Store.</p>
                        <a href="<?= base_url('store') ?>" class="btn btn-sm ny-nav-cta">
                            <i class="bi bi-shop me-1"></i>Open Nooryak-Network Store
                        </a>
                    </div>
                    <div class="col-sm-4 d-none d-sm-block">
                        <div class="ny-promo-thumb">
                            <img src="<?= base_url('assets/images/site/nooryak-about.jpg') ?>" alt="Nooryak-Network Products">
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-12 col-lg-5">
            <div class="ny-promo-banner ny-promo-banner--partner h-100 d-flex flex-column justify-content-between">
                <div>
                    <span class="ny-inr-chip mb-2 d-inline-flex"><i class="bi bi-diagram-3 me-1"></i>20-Level Partner Network</span>
                    <h4 class="fw-bold text-white mb-2">Earn While You Share</h4>
                    <p class="small text-white-50 mb-3">Join Nooryak-Network as a partner or vendor to share product links and track commissions live in your dashboard.</p>
                </div>
                <div class="d-flex flex-wrap gap-2">
                    <button type="button" class="btn btn-sm glass-btn-primary px-3 py-2" data-bs-toggle="offcanvas" data-bs-target="#glassAuthOffcanvas">
                        <i class="bi bi-person-plus me-1"></i>Join / Sign In
                    </button>
                    <a href="<?= base_url('about') ?>" class="btn btn-sm ny-glass-mini-btn px-3 py-2">
                        Learn More <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
(function() {
    var wrap = document.getElementById('nyProdScroller');
    var track = document.getElementById('nyProdTrack');
    var prevBtn = document.getElementById('nyProdPrev');
    var nextBtn = document.getElementById('nyProdNext');
    if (!wrap || !track) return;

    var paused = false;
    var speed = 0.65;
    wrap.addEventListener('mouseenter', function() { paused = true; });
    wrap.addEventListener('mouseleave', function() { paused = false; });
    wrap.addEventListener('touchstart', function() { paused = true; }, { passive: true });
    wrap.addEventListener('touchend', function() { setTimeout(function(){ paused = false; }, 1800); });

    if (prevBtn) {
        prevBtn.addEventListener('click', function() {
            wrap.scrollBy({ left: -290, behavior: 'smooth' });
        });
    }
    if (nextBtn) {
        nextBtn.addEventListener('click', function() {
            wrap.scrollBy({ left: 290, behavior: 'smooth' });
        });
    }

    function step() {
        if (!paused) {
            wrap.scrollLeft += speed;
            var half = track.scrollWidth / 2;
            if (half > 0 && wrap.scrollLeft >= half) {
                wrap.scrollLeft -= half;
            }
        }
        window.requestAnimationFrame(step);
    }
    window.requestAnimationFrame(step);
})();
</script>
