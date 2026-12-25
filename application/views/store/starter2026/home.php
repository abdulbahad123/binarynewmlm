<?php
$currency = $store_currency ?? ($store_setting['currency_sign'] ?? '₹');
$sf = [];
if (!empty($store_setting['storefront_sections'])) {
    $sf = is_array($store_setting['storefront_sections'])
        ? $store_setting['storefront_sections']
        : (json_decode($store_setting['storefront_sections'], true) ?: []);
}
$sfVal = function($k, $default = '') use ($sf) {
    return isset($sf[$k]) && $sf[$k] !== '' ? $sf[$k] : $default;
};

$home_categories = !empty($category) ? $category : (!empty($category_tree) ? $category_tree : []);
$catCounts = $category_counts ?? [];
$_products = isset($new_products) ? $new_products : [];
$_best_sellers = isset($best_sellers) ? $best_sellers : [];
$popular_items_list = !empty($_best_sellers) ? $_best_sellers : $_products;

$catById = [];
foreach ($home_categories as $hc) {
    $catById[(int)$hc['id']] = $hc;
}

// Map product_id -> primary category row for client-side tab filtering
$prodCatMap = [];
$allHomeIds = array_unique(array_merge(array_column($_products, 'product_id'), array_column($popular_items_list, 'product_id')));
if (!empty($allHomeIds)) {
    $CI =& get_instance();
    $idsStr = implode(',', array_map('intval', $allHomeIds));
    $pcRows = $CI->db->query("SELECT pc.product_id, c.id AS cat_id, c.name AS cat_name, c.slug AS cat_slug FROM product_categories pc INNER JOIN categories c ON c.id = pc.category_id WHERE pc.product_id IN ({$idsStr})")->result_array();
    foreach ($pcRows as $pcr) {
        if (!isset($prodCatMap[(int)$pcr['product_id']])) {
            $prodCatMap[(int)$pcr['product_id']] = $pcr;
        }
    }
}

$heroImg = $sfVal('hero_image', 'assets/images/site/nooryak-store-hero.jpg');
$hero2Img = $sfVal('hero2_image', $heroImg);
$hero3Img = $sfVal('hero3_image', $heroImg);
$promo1Img = $sfVal('promo1_image', 'assets/images/site/nooryak-store-hero.jpg');
$promo2Img = $sfVal('promo2_image', 'assets/images/site/nooryak-store-hero.jpg');
$splitImg = $sfVal('split_promo_image', 'assets/images/site/nooryak-store-hero.jpg');
$newsImg = $sfVal('newsletter_image', 'assets/images/site/nooryak-store-hero.jpg');
?>

<style>
.ny-section-head {
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 12px;
    margin-bottom: 22px;
}
.ny-section-title {
    font-size: 22px;
    font-weight: 800;
    color: #0f172a;
    margin: 0;
    position: relative;
    padding-bottom: 8px;
}
.ny-section-title::after {
    content: "";
    position: absolute;
    left: 0;
    bottom: 0;
    width: 64px;
    height: 3px;
    background: #22a06b;
    border-radius: 99px;
}
.ny-bento-hero {
    border-radius: 16px;
    overflow: hidden;
    min-height: 390px;
    position: relative;
    display: flex;
    align-items: center;
    background: #0f172a;
}
.ny-bento-hero__content {
    position: relative;
    z-index: 2;
    padding: 36px 40px;
    max-width: 470px;
}
.ny-bento-pill {
    display: inline-block;
    background: rgba(255, 255, 255, 0.92);
    color: #9a3412;
    font-size: 12.5px;
    font-weight: 700;
    padding: 7px 14px;
    border-radius: 8px;
    margin-bottom: 16px;
}
.ny-bento-title {
    font-size: 32px;
    font-weight: 800;
    color: #0f172a;
    line-height: 1.2;
    margin-bottom: 22px;
}
.ny-bento-hero__img {
    position: absolute;
    inset: 0;
    width: 100%;
    height: 100%;
    object-fit: cover;
    z-index: 0;
}
.ny-side-promo {
    border-radius: 14px;
    overflow: hidden;
    background: #1e293b;
    min-height: 185px;
    position: relative;
    display: flex;
    align-items: center;
    padding: 24px 26px;
}
.ny-side-promo__content { position: relative; z-index: 2; max-width: 72%; }
.ny-side-promo h4 { font-size: 19px; font-weight: 800; color: #0f172a; margin-bottom: 14px; }
.ny-side-promo img {
    position: absolute;
    inset: 0;
    width: 100%;
    height: 100%;
    object-fit: cover;
    z-index: 0;
}
.ny-cat-strip {
    display: flex;
    gap: 16px;
    overflow-x: auto;
    scroll-behavior: smooth;
    padding: 4px 2px 10px;
    scrollbar-width: none;
}
.ny-cat-strip::-webkit-scrollbar { display: none; }
.ny-cat-card {
    flex: 0 0 182px;
    background: #fff;
    border: 1px solid #e5e7eb;
    border-radius: 12px;
    padding: 18px 14px;
    text-align: center;
    text-decoration: none;
    transition: all .2s ease;
}
.ny-cat-card:hover {
    border-color: #22a06b;
    box-shadow: 0 8px 20px rgba(15, 23, 42, 0.06);
    transform: translateY(-2px);
}
.ny-cat-card img {
    width: 108px;
    height: 108px;
    object-fit: cover;
    border-radius: 10px;
    margin-bottom: 12px;
}
.ny-cat-card .ny-cat-name { font-size: 14px; font-weight: 700; color: #0f172a; margin-bottom: 2px; }
.ny-cat-card .ny-cat-cnt { font-size: 12px; color: #64748b; }
.ny-tab-btn {
    border: 1px solid transparent;
    background: transparent;
    color: #334155;
    font-size: 13.5px;
    font-weight: 600;
    padding: 6px 14px;
    border-radius: 8px;
    cursor: pointer;
    transition: all .15s ease;
}
.ny-tab-btn.active,
.ny-tab-btn:hover {
    background: #ecfdf5;
    color: #16a34a;
    border-color: #bbf7d0;
}
.ny-prod-card {
    background: #fff;
    border: 1px solid #e5e7eb;
    border-radius: 12px;
    padding: 14px;
    height: 100%;
    display: flex;
    flex-direction: column;
    position: relative;
    transition: all .2s ease;
}
.ny-prod-card:hover {
    border-color: #22a06b;
    box-shadow: 0 10px 24px rgba(15, 23, 42, 0.07);
}
.ny-prod-actions {
    position: absolute;
    top: 12px;
    right: 12px;
    display: flex;
    flex-direction: column;
    gap: 6px;
    opacity: 0;
    transform: translateX(6px);
    transition: all .18s ease;
    z-index: 3;
}
.ny-prod-card:hover .ny-prod-actions {
    opacity: 1;
    transform: translateX(0);
}
.ny-prod-action-btn {
    width: 32px;
    height: 32px;
    border-radius: 8px;
    background: #ffffff;
    border: 1px solid #e2e8f0;
    color: #334155;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 13px;
    box-shadow: 0 4px 10px rgba(15, 23, 42, 0.08);
    cursor: pointer;
    transition: all .15s ease;
}
.ny-prod-action-btn:hover,
.ny-prod-action-btn.active {
    background: #16a34a;
    border-color: #16a34a;
    color: #ffffff;
}
.ny-prod-badge {
    position: absolute;
    top: 12px;
    left: 12px;
    background: #f59e0b;
    color: #fff;
    font-size: 11px;
    font-weight: 700;
    padding: 3px 8px;
    border-radius: 6px;
    z-index: 2;
}
.ny-prod-img-wrap {
    height: 155px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 10px;
    overflow: hidden;
    border-radius: 8px;
}
.ny-prod-img-wrap img {
    max-height: 100%;
    max-width: 100%;
    object-fit: contain;
}
.ny-qty-box {
    display: inline-flex;
    align-items: center;
    border: 1px solid #e2e8f0;
    border-radius: 8px;
    background: #f8fafc;
    height: 34px;
}
.ny-qty-box button {
    border: 0;
    background: transparent;
    width: 26px;
    height: 100%;
    font-weight: 700;
    color: #334155;
    cursor: pointer;
}
.ny-qty-box input {
    width: 28px;
    border: 0;
    background: transparent;
    text-align: center;
    font-size: 12.5px;
    font-weight: 700;
    outline: none;
}
.ny-buy-btn {
    background: #1e3a4c;
    color: #fff;
    border: 0;
    border-radius: 8px;
    height: 34px;
    font-size: 12.5px;
    font-weight: 600;
    padding: 0 12px;
    flex: 1;
    transition: background .15s ease;
}
.ny-buy-btn:hover { background: #0f2938; color: #fff; }
.ny-split-promo {
    background: #f5f2eb;
    border-radius: 14px;
    padding: 26px 22px;
    height: 100%;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
}
.ny-newsletter-banner {
    background: #001166;
    border-radius: 16px;
    overflow: hidden;
    color: #fff;
    position: relative;
    min-height: 250px;
}
.ny-trust-card {
    background: #fff;
    border: 1px solid #e5e7eb;
    border-radius: 12px;
    padding: 16px 14px;
    display: flex;
    align-items: center;
    gap: 12px;
    height: 100%;
}
.ny-trust-icon {
    width: 40px;
    height: 40px;
    border-radius: 10px;
    background: #f1f5f9;
    color: #1e3a4c;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 18px;
    flex-shrink: 0;
}
.ny-pop-tabs {
    display: flex;
    flex-wrap: nowrap;
    overflow-x: auto;
    -webkit-overflow-scrolling: touch;
    scrollbar-width: none;
    max-width: 100%;
    padding-bottom: 2px;
}
.ny-pop-tabs::-webkit-scrollbar { display: none; }
.ny-pop-tabs .ny-tab-btn {
    white-space: nowrap;
    flex-shrink: 0;
}
@media (max-width: 767.98px) {
    .ny-bento-hero {
        flex-direction: column-reverse;
        align-items: stretch;
        min-height: 0;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        padding: 12px;
        gap: 12px;
    }
    .ny-bento-hero__img {
        position: static;
        width: 100%;
        height: 200px;
        border-radius: 12px;
        object-fit: cover;
    }
    .ny-bento-hero__content {
        padding: 8px 6px 4px;
        max-width: 100%;
    }
    .ny-bento-pill {
        font-size: 11.5px;
        padding: 5px 10px;
        margin-bottom: 10px;
        background: #fff7ed;
    }
    .ny-bento-title {
        font-size: 22px;
        margin-bottom: 14px;
    }
    #nyHeroCarousel .carousel-indicators {
        bottom: 6px;
    }
}
@media (max-width: 575.98px) {
    .ny-prod-card {
        padding: 10px;
    }
    .ny-prod-img-wrap {
        height: 125px;
    }
    .ny-card-cta {
        flex-direction: column;
        align-items: stretch !important;
        gap: 6px !important;
    }
    .ny-card-cta .ny-qty-box {
        width: 100%;
        justify-content: space-between;
        height: 32px;
    }
    .ny-card-cta .ny-buy-btn {
        width: 100%;
        flex: none;
        height: 34px;
        white-space: nowrap;
    }
}
</style>

<!-- ═══════════════════════════════════════════════════════════════
     SECTION 1 — BENTO HERO + 2 SIDE PROMO CARDS
     ═══════════════════════════════════════════════════════════════ -->
<section class="py-4">
    <div class="container">
        <div class="row g-3">
            <div class="col-lg-8">
                <div id="nyHeroCarousel" class="carousel slide" data-bs-ride="carousel" data-bs-interval="4500">
                    <div class="carousel-indicators" style="z-index:3;">
                        <button type="button" data-bs-target="#nyHeroCarousel" data-bs-slide-to="0" class="active" aria-current="true"></button>
                        <button type="button" data-bs-target="#nyHeroCarousel" data-bs-slide-to="1"></button>
                        <button type="button" data-bs-target="#nyHeroCarousel" data-bs-slide-to="2"></button>
                    </div>
                    <div class="carousel-inner" style="border-radius:16px;">
                        <div class="carousel-item active">
                            <div class="ny-bento-hero shadow-sm">
                                <img src="<?= base_url($heroImg) ?>" alt="Hero Banner 1" class="ny-bento-hero__img"
                                     onerror="this.src='<?= base_url('assets/images/site/nooryak-store-hero.jpg') ?>';">
                                <div class="ny-bento-hero__content">
                                    <span class="ny-bento-pill"><?= htmlspecialchars($sfVal('hero_badge', 'Get fresh curated products delivered to your doorstep')) ?></span>
                                    <h1 class="ny-bento-title"><?= htmlspecialchars($sfVal('hero_title', 'Fresh Curated Deals 20% OFF Today')) ?></h1>
                                    <a href="<?= htmlspecialchars($sfVal('hero_btn_link', base_url('store/category'))) ?>" class="btn btn-success px-4 py-2 fw-semibold rounded-3" style="background:#3bb77e;border-color:#3bb77e;">
                                        <?= htmlspecialchars($sfVal('hero_btn_text', 'Shop Now')) ?>
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div class="carousel-item">
                            <div class="ny-bento-hero shadow-sm">
                                <img src="<?= base_url($hero2Img) ?>" alt="Hero Banner 2" class="ny-bento-hero__img"
                                     onerror="this.src='<?= base_url('assets/images/site/nooryak-store-hero.jpg') ?>';">
                                <div class="ny-bento-hero__content">
                                    <span class="ny-bento-pill"><?= htmlspecialchars($sfVal('hero2_badge', 'Limited Time Flash Deals')) ?></span>
                                    <h2 class="ny-bento-title"><?= htmlspecialchars($sfVal('hero2_title', 'Trending Lifestyle & Beauty Offers')) ?></h2>
                                    <a href="<?= htmlspecialchars($sfVal('hero_btn_link', base_url('store/category'))) ?>" class="btn btn-success px-4 py-2 fw-semibold rounded-3" style="background:#3bb77e;border-color:#3bb77e;">
                                        <?= htmlspecialchars($sfVal('hero2_btn_text', 'Explore Deals')) ?>
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div class="carousel-item">
                            <div class="ny-bento-hero shadow-sm">
                                <img src="<?= base_url($hero3Img) ?>" alt="Hero Banner 3" class="ny-bento-hero__img"
                                     onerror="this.src='<?= base_url('assets/images/site/nooryak-store-hero.jpg') ?>';">
                                <div class="ny-bento-hero__content">
                                    <span class="ny-bento-pill"><?= htmlspecialchars($sfVal('hero3_badge', 'Partner Exclusive Rewards')) ?></span>
                                    <h2 class="ny-bento-title"><?= htmlspecialchars($sfVal('hero3_title', 'New Arrivals With Fast INR Cashback')) ?></h2>
                                    <a href="<?= htmlspecialchars($sfVal('hero_btn_link', base_url('store/category'))) ?>" class="btn btn-success px-4 py-2 fw-semibold rounded-3" style="background:#3bb77e;border-color:#3bb77e;">
                                        <?= htmlspecialchars($sfVal('hero3_btn_text', 'Browse Store')) ?>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 d-flex flex-column gap-3">
                <div class="ny-side-promo shadow-sm flex-fill">
                    <img src="<?= base_url($promo1Img) ?>" alt="Promo 1" onerror="this.src='<?= base_url('assets/images/site/nooryak-store-hero.jpg') ?>';">
                    <div class="ny-side-promo__content">
                        <h4><?= htmlspecialchars($sfVal('promo1_title', 'GET 20% DISCOUNT')) ?></h4>
                        <a href="<?= htmlspecialchars($sfVal('promo1_link', base_url('store/category'))) ?>" class="btn btn-sm px-3 py-2 fw-semibold text-white rounded-3" style="background:#f97316;">
                            <?= htmlspecialchars($sfVal('promo1_btn_text', 'Explore More')) ?> <i class="fas fa-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>
                <div class="ny-side-promo shadow-sm flex-fill">
                    <img src="<?= base_url($promo2Img) ?>" alt="Promo 2" onerror="this.src='<?= base_url('assets/images/site/nooryak-store-hero.jpg') ?>';">
                    <div class="ny-side-promo__content">
                        <h4><?= htmlspecialchars($sfVal('promo2_title', 'GET 10% DISCOUNT')) ?></h4>
                        <a href="<?= htmlspecialchars($sfVal('promo2_link', base_url('store/category'))) ?>" class="btn btn-sm px-3 py-2 fw-semibold text-white rounded-3" style="background:#3bb77e;">
                            <?= htmlspecialchars($sfVal('promo2_btn_text', 'Explore More')) ?> <i class="fas fa-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ═══════════════════════════════════════════════════════════════
     SECTION 2 — FEATURED CATEGORIES
     ═══════════════════════════════════════════════════════════════ -->
<section class="py-4">
    <div class="container">
        <div class="ny-section-head">
            <h2 class="ny-section-title"><?= __('store.featured_categories') ?: 'Categories' ?></h2>
            <div class="d-flex gap-2">
                <button type="button" class="btn btn-sm btn-light border rounded-circle" onclick="document.getElementById('nyCatStrip').scrollBy({left:-260,behavior:'smooth'})"><i class="fas fa-chevron-left"></i></button>
                <button type="button" class="btn btn-sm btn-light border rounded-circle" onclick="document.getElementById('nyCatStrip').scrollBy({left:260,behavior:'smooth'})"><i class="fas fa-chevron-right"></i></button>
            </div>
        </div>

        <div class="ny-cat-strip" id="nyCatStrip">
            <?php foreach ($home_categories as $cat):
                $catImg = !empty($cat['image'])
                    ? base_url('assets/images/product/upload/thumb/' . $cat['image'])
                    : base_url('assets/store/default/img/no-image.png');
                $cnt = (int)($catCounts[$cat['id']] ?? 0);
            ?>
            <a href="<?= base_url('store/category/' . $cat['slug']) ?>" class="ny-cat-card">
                <img src="<?= $catImg ?>" alt="<?= htmlspecialchars($cat['name']) ?>" onerror="this.src='<?= base_url('assets/store/default/img/no-image.png') ?>';">
                <div class="ny-cat-name"><?= htmlspecialchars($cat['name']) ?></div>
                <div class="ny-cat-cnt"><?= $cnt ?> <?= $cnt === 1 ? 'Item' : 'Items' ?></div>
            </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ═══════════════════════════════════════════════════════════════
     SECTION 3 — POPULAR PRODUCTS WITH CATEGORY FILTER TABS
     ═══════════════════════════════════════════════════════════════ -->
<section class="py-4" id="s26-featured">
    <div class="container">
        <div class="ny-section-head">
            <h2 class="ny-section-title"><?= __('store.popular_products') ?? 'Popular Products' ?></h2>
            <div class="ny-pop-tabs gap-1" id="nyPopTabs">
                <button type="button" class="ny-tab-btn active" data-cat="all">All</button>
                <?php foreach (array_slice($home_categories, 0, 6) as $cat): ?>
                    <button type="button" class="ny-tab-btn" data-cat="<?= (int)$cat['id'] ?>"><?= htmlspecialchars($cat['name']) ?></button>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="row row-cols-2 row-cols-md-3 row-cols-lg-5 g-3" id="nyPopularGrid">
            <?php if (empty($_products)): ?>
                <div class="col-12 text-center py-5 text-muted">No products available yet.</div>
            <?php else: ?>
                <?php foreach ($_products as $p):
                    $pid = (int)$p['product_id'];
                    $pImg = !empty($p['product_featured_image'])
                        ? base_url('assets/images/product/upload/thumb/' . $p['product_featured_image'])
                        : base_url('assets/store/default/img/no-image.png');
                    $pCat = $prodCatMap[$pid] ?? null;
                    $pCatId = $pCat ? (int)$pCat['cat_id'] : 0;
                    $pCatName = $pCat ? $pCat['cat_name'] : 'Store';
                    $pHref = base_url('store/' . base64_encode((int)($user_id ?? 0)) . '/product/' . $p['product_slug']);
                    $price = (float)$p['product_price'];
                    $msrp = (float)$p['product_msrp'];
                    $discPct = ($msrp > $price && $msrp > 0) ? round((($msrp - $price) / $msrp) * 100) : 0;
                    $rInfo = $product_ratings[$pid] ?? ['avg_star' => 0, 'cnt' => 0];
                ?>
                <div class="col ny-pop-item" data-cat-id="<?= $pCatId ?>">
                    <div class="ny-prod-card">
                        <span class="ny-prod-badge"><?= $discPct > 0 ? $discPct . '%' : 'Sale!' ?></span>
                        <div class="ny-prod-actions">
                            <button type="button" class="ny-prod-action-btn ny-quick-view-btn" data-product_id="<?= $pid ?>" title="Quick View"><i class="far fa-eye"></i></button>
                            <button type="button" class="ny-prod-action-btn ny-hover-cart-btn" data-product_id="<?= $pid ?>" title="Add to Cart"><i class="fas fa-shopping-cart"></i></button>
                            <button type="button" class="ny-prod-action-btn ny-wishlist-btn" data-product_id="<?= $pid ?>" title="Wishlist"><i class="far fa-heart"></i></button>
                        </div>
                        <a href="<?= $pHref ?>" class="ny-prod-img-wrap">
                            <img src="<?= $pImg ?>" alt="<?= htmlspecialchars($p['product_name']) ?>" onerror="this.src='<?= base_url('assets/store/default/img/no-image.png') ?>';">
                        </a>
                        <div class="text-muted small mb-1" style="font-size:11.5px;"><?= htmlspecialchars($pCatName) ?></div>
                        <a href="<?= $pHref ?>" class="fw-bold text-dark text-decoration-none mb-1" style="font-size:13.5px;display:-webkit-box;-webkit-line-clamp:1;-webkit-box-orient:vertical;overflow:hidden;">
                            <?= htmlspecialchars($p['product_name']) ?>
                        </a>
                        <div class="small text-muted mb-2" style="font-size:11.5px;">
                            <?php $avg = (int)round((float)($rInfo['avg_star'] ?? 0)); ?>
                            <?php for ($s = 1; $s <= 5; $s++): ?>
                                <i class="<?= $s <= $avg ? 'fas text-warning' : 'far text-muted' ?> fa-star"></i>
                            <?php endfor; ?>
                            <span>(<?= (int)($rInfo['cnt'] ?? 0) ?>)</span>
                        </div>
                        <div class="mb-2 mt-auto">
                            <span class="fw-bold text-success" style="font-size:14.5px;"><?= c_format($price) ?></span>
                            <?php if ($msrp > $price): ?>
                                <small class="text-muted text-decoration-line-through ms-1" style="font-size:11.5px;"><?= c_format($msrp) ?></small>
                            <?php endif; ?>
                        </div>
                        <div class="d-flex align-items-center gap-2 ny-card-cta">
                            <div class="ny-qty-box">
                                <button type="button" onclick="var i=this.nextElementSibling;if(+i.value>1)i.value=+i.value-1;">-</button>
                                <input type="text" value="1" readonly>
                                <button type="button" onclick="var i=this.previousElementSibling;i.value=+i.value+1;">+</button>
                            </div>
                            <button type="button" class="ny-buy-btn ny-quick-buy" data-product_id="<?= $pid ?>">Buy Now</button>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- ═══════════════════════════════════════════════════════════════
     SECTION 4 — SPLIT PROMO BANNER + POPULAR ITEMS
     ═══════════════════════════════════════════════════════════════ -->
<section class="py-4">
    <div class="container">
        <div class="row g-3 align-items-stretch">
            <div class="col-lg-3">
                <div class="ny-split-promo shadow-sm">
                    <div>
                        <h4 class="fw-bold text-dark mb-3"><?= htmlspecialchars($sfVal('split_promo_title', 'Get 5% Discount')) ?></h4>
                        <a href="<?= htmlspecialchars($sfVal('split_promo_link', base_url('store/category'))) ?>" class="btn btn-warning text-white fw-semibold px-3 py-2 rounded-3" style="background:#f59e0b;border-color:#f59e0b;">
                            <?= htmlspecialchars($sfVal('split_promo_btn_text', 'Shop')) ?> <i class="fas fa-caret-right ms-1"></i>
                        </a>
                    </div>
                    <?php if ($splitImg): ?>
                    <div class="text-center mt-4">
                        <img src="<?= base_url($splitImg) ?>" alt="Promo" class="img-fluid rounded-circle" style="max-height:190px;object-fit:cover;">
                    </div>
                    <?php endif; ?>
                </div>
            </div>
            <div class="col-lg-9">
                <div class="ny-section-head">
                    <h2 class="ny-section-title">Popular Items</h2>
                    <a href="<?= base_url('store/category') ?>" class="btn btn-sm btn-outline-success rounded-pill px-3">View All <i class="fas fa-arrow-right ms-1"></i></a>
                </div>
                <div class="row g-3">
                    <?php foreach (array_slice($popular_items_list, 0, 4) as $p):
                        $pid = (int)$p['product_id'];
                        $pImg = !empty($p['product_featured_image'])
                            ? base_url('assets/images/product/upload/thumb/' . $p['product_featured_image'])
                            : base_url('assets/store/default/img/no-image.png');
                        $pCat = $prodCatMap[$pid] ?? null;
                        $pCatName = $pCat ? $pCat['cat_name'] : 'Store';
                        $pHref = base_url('store/' . base64_encode((int)($user_id ?? 0)) . '/product/' . $p['product_slug']);
                        $price = (float)$p['product_price'];
                        $msrp = (float)$p['product_msrp'];
                        $discPct = ($msrp > $price && $msrp > 0) ? round((($msrp - $price) / $msrp) * 100) : 0;
                    ?>
                    <div class="col-6 col-md-3">
                        <div class="ny-prod-card">
                            <span class="ny-prod-badge"><?= $discPct > 0 ? $discPct . '%' : 'Sale!' ?></span>
                            <div class="ny-prod-actions">
                                <button type="button" class="ny-prod-action-btn ny-quick-view-btn" data-product_id="<?= $pid ?>" title="Quick View"><i class="far fa-eye"></i></button>
                                <button type="button" class="ny-prod-action-btn ny-hover-cart-btn" data-product_id="<?= $pid ?>" title="Add to Cart"><i class="fas fa-shopping-cart"></i></button>
                                <button type="button" class="ny-prod-action-btn ny-wishlist-btn" data-product_id="<?= $pid ?>" title="Wishlist"><i class="far fa-heart"></i></button>
                            </div>
                            <a href="<?= $pHref ?>" class="ny-prod-img-wrap">
                                <img src="<?= $pImg ?>" alt="<?= htmlspecialchars($p['product_name']) ?>" onerror="this.src='<?= base_url('assets/store/default/img/no-image.png') ?>';">
                            </a>
                            <div class="text-muted small mb-1" style="font-size:11.5px;"><?= htmlspecialchars($pCatName) ?></div>
                            <a href="<?= $pHref ?>" class="fw-bold text-dark text-decoration-none mb-2" style="font-size:13.5px;display:-webkit-box;-webkit-line-clamp:1;-webkit-box-orient:vertical;overflow:hidden;">
                                <?= htmlspecialchars($p['product_name']) ?>
                            </a>
                            <div class="mb-2 mt-auto">
                                <span class="fw-bold text-success" style="font-size:14.5px;"><?= c_format($price) ?></span>
                                <?php if ($msrp > $price): ?>
                                    <small class="text-muted text-decoration-line-through ms-1" style="font-size:11.5px;"><?= c_format($msrp) ?></small>
                                <?php endif; ?>
                            </div>
                            <div class="d-flex align-items-center gap-2 ny-card-cta">
                                <div class="ny-qty-box">
                                    <button type="button" onclick="var i=this.nextElementSibling;if(+i.value>1)i.value=+i.value-1;">-</button>
                                    <input type="text" value="1" readonly>
                                    <button type="button" onclick="var i=this.previousElementSibling;i.value=+i.value+1;">+</button>
                                </div>
                                <button type="button" class="ny-buy-btn ny-quick-buy" data-product_id="<?= $pid ?>">Buy Now</button>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ═══════════════════════════════════════════════════════════════
     SECTION 5 — NEWSLETTER DARK BANNER + 5 TRUST BADGES
     ═══════════════════════════════════════════════════════════════ -->
<section class="py-4">
    <div class="container">
        <div class="ny-newsletter-banner shadow-sm mb-4">
            <div class="row g-0 align-items-center">
                <div class="col-lg-6 p-4 p-lg-5">
                    <h3 class="fw-bold mb-2"><?= htmlspecialchars($sfVal('newsletter_title', 'Subscribe to Our Newsletter and Enjoy Weekly 50% Discount Offer')) ?></h3>
                    <p class="opacity-75 small mb-4"><?= htmlspecialchars($sfVal('newsletter_subtitle', 'Start Your Daily Shopping with ' . ($store_setting['name'] ?? 'Nooryak'))) ?></p>
                    <form action="<?= base_url('store/category') ?>" method="get" class="bg-white rounded-3 p-1 d-flex align-items-center" style="max-width:430px;">
                        <input type="email" class="form-control border-0 shadow-none" placeholder="Your email address" required>
                        <button type="submit" class="btn px-3 py-2 fw-semibold text-white rounded-2 flex-shrink-0" style="background:#476a8a;">
                            <?= htmlspecialchars($sfVal('newsletter_btn_text', 'Continue Your Shopping')) ?>
                        </button>
                    </form>
                </div>
                <div class="col-lg-6 d-none d-lg-block" style="height:260px;">
                    <img src="<?= base_url($newsImg) ?>" alt="Newsletter" class="w-100 h-100" style="object-fit:cover;"
                         onerror="this.src='<?= base_url('assets/images/site/nooryak-store-hero.jpg') ?>';">
                </div>
            </div>
        </div>

        <div class="row g-3">
            <?php
            $trustDefaults = [
                1 => ['fa-paper-plane', 'Free Delivery', 'From all orders over ₹1000'],
                2 => ['fa-undo-alt', 'Easy Returns', '30 Days Return Policy'],
                3 => ['fa-shield-alt', 'Secure Payment', '100% Safe Checkout'],
                4 => ['fa-headset', '24/7 Support', 'Dedicated Assistance'],
                5 => ['fa-gift', 'Best Offers', 'Great Discounts Daily'],
            ];
            foreach ($trustDefaults as $ti => $td):
            ?>
            <div class="col-6 col-md">
                <div class="ny-trust-card">
                    <div class="ny-trust-icon"><i class="fas <?= $td[0] ?>"></i></div>
                    <div>
                        <div class="fw-bold text-dark" style="font-size:13.5px;"><?= htmlspecialchars($sfVal("feature{$ti}_title", $td[1])) ?></div>
                        <div class="text-muted" style="font-size:11.5px;"><?= htmlspecialchars($sfVal("feature{$ti}_sub", $td[2])) ?></div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Category tabs filter on Popular Products
    document.querySelectorAll('#nyPopTabs .ny-tab-btn').forEach(function(btn) {
        btn.addEventListener('click', function() {
            document.querySelectorAll('#nyPopTabs .ny-tab-btn').forEach(function(b) { b.classList.remove('active'); });
            btn.classList.add('active');
            var cat = btn.getAttribute('data-cat');
            document.querySelectorAll('#nyPopularGrid .ny-pop-item').forEach(function(card) {
                if (cat === 'all' || card.getAttribute('data-cat-id') === cat) {
                    card.style.display = '';
                } else {
                    card.style.display = 'none';
                }
            });
        });
    });

    // Quick Buy Now button
    $(document).on('click', '.ny-quick-buy', function() {
        var $btn = $(this);
        var pid = $btn.data('product_id');
        var qty = parseInt($btn.closest('.d-flex').find('input').val(), 10) || 1;
        $btn.prop('disabled', true).text('Adding...');
        $.ajax({
            url: '<?= $add_tocart_url ?>',
            type: 'POST',
            dataType: 'json',
            data: { product_id: pid, quantity: qty },
            success: function() {
                window.location.href = '<?= $base_url ?>cart';
            },
            error: function() {
                $btn.prop('disabled', false).text('Buy Now');
            }
        });
    });
});
</script>
