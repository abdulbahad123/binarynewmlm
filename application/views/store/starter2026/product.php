<?php
/**
 * Starter 2026 — Product Detail Page
 *
 * @contract  Store API v1 — page: product
 * @endpoint  GET store/api/v1/pages/product/{slug}
 *
 * GLOBALS  $store_setting, $client, $home_link, $base_url, $add_tocart_url
 *
 * PAGE VARIABLES
 *   $product              array        Full product row (product_id, product_name, product_price, product_type, product_quantity, etc.)
 *   $categories           array        Categories this product belongs to
 *   $meta_title           string       Page <title> value
 *   $meta_description     string       SEO meta description
 *   $meta_image           string       Absolute URL of featured image for OG tags
 *   $ratings              array        All approved ratings [{rating_number, rating_name, rating_review, ...}]
 *   $avg_rating           float        Average star rating (0–5)
 *   $review_count         int          Total number of approved reviews
 *   $review_list          array        Full review list (same rows as $ratings, with extra detail)
 *   $all_images           array        Additional gallery images [{product_media_upload_path, ...}]
 *   $all_videos           array        Gallery videos [{product_media_upload_path, product_media_upload_video_image}]
 *   $allowReview          bool         true if logged-in user purchased this product and may review
 *   $login_usr            array|false  Logged-in user session (alias of $client; false if guest)
 *   $is_wishlisted_class  string       "w-listed" if product is in user wishlist, else ""
 *   $setting              array        Payment settings (for payment icons display)
 *   $social_share_modal   string       Pre-rendered social share modal HTML
 *   $user_id              int          Affiliate user ID
 *   $add_tocart_url       string       POST endpoint for add-to-cart
 *   $add_coupon_url       string       POST endpoint for applying a coupon code
 *   $order_id             int|null     Order ID if user already purchased this digital product (enables "Start Course" button)
 *   $user                 array|null   Affiliate/vendor user row [{username, store_slug}] — shown in "Promoted by" banner
 *
 * NOTE  $session is NOT used — use the global $client for the logged-in user identity
 */

// ─── Featured Image Resolution ──────────────────────────────────
$product_featured_image = '';
if (!empty($product['product_featured_image'])) {
    if (strpos($product['product_featured_image'], 'http://') === 0 || strpos($product['product_featured_image'], 'https://') === 0) {
        $product_featured_image = $product['product_featured_image'];
    } else {
        $product_featured_image = base_url('assets/images/product/upload/thumb/' . $product['product_featured_image']);
    }
} else {
    $product_featured_image = base_url('assets/store/default/img/pr-img.png');
}

// ─── Gallery Data ───────────────────────────────────────────────
$allimages = $all_images ?? [];
$allvideo  = $all_videos ?? [];

// ─── Rating Aggregates ──────────────────────────────────────────
$avg_rating   = isset($avg_rating) ? $avg_rating : 0;
$review_count = $review_count ?? 0;

// ─── Rating from controller (for display) ───────────────────────
$ratingAvg       = 0;
$totalRating     = 0;
$numberOfRatings = 0;
if (!empty($ratings)) {
    foreach ($ratings as $rating) {
        $totalRating += (int) $rating['rating_number'];
        $numberOfRatings++;
    }
}
if ($totalRating > 0 && $numberOfRatings > 0) {
    $ratingAvg = number_format(($totalRating / $numberOfRatings), 1);
}
$ratingAvgRounded = (int) round($ratingAvg);

// ─── Variations ─────────────────────────────────────────────────
$variations = [];
if (isset($product['product_variations']) && !empty($product['product_variations'])) {
    $variations = json_decode($product['product_variations']);
}

// ─── Price helpers ──────────────────────────────────────────────
$currency       = $store_currency ?? ($store_setting['currency_sign'] ?? '₹');
$has_msrp       = !empty($product['product_msrp']) && (float) $product['product_msrp'] > (float) $product['product_price'];
$discount_pct   = $has_msrp ? round((1 - (float) $product['product_price'] / (float) $product['product_msrp']) * 100) : 0;
$is_digital     = in_array($product['product_type'] ?? '', ['video', 'videolink', 'downloadable']);
$in_stock       = ((int)($product['product_quantity'] ?? 0) > 0 || (int)($product['product_quantity'] ?? 0) == -1);

// ─── YouTube embed helper ───────────────────────────────────────
if (!function_exists('convertToEmbedUrl')) {
    function convertToEmbedUrl($url) {
        if (strpos($url, 'embed') !== false) return $url;
        $videoId = '';
        if (preg_match('/[?&]v=([^&]+)/', $url, $matches))                         $videoId = $matches[1];
        elseif (preg_match('/youtu\.be\/([^?&]+)/', $url, $matches))                $videoId = $matches[1];
        elseif (preg_match('/m\.youtube\.com\/watch\?v=([^&]+)/', $url, $matches))  $videoId = $matches[1];
        if ($videoId) return "https://www.youtube.com/embed/{$videoId}";
        if (strpos($url, 'vimeo.com') !== false && preg_match('/vimeo\.com\/(\d+)/', $url, $matches)) {
            return "https://player.vimeo.com/video/{$matches[1]}";
        }
        return $url;
    }
}

// ─── Current URL ────────────────────────────────────────────────
$actual_link = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]";

// ─── Reviews (provided by controller) ───────────────────────────
$review_list = $review_list ?? [];
?>

<!-- ═══════════════════════════════════════════════════════════════
     JSON-LD STRUCTURED DATA — Product Schema
     ═══════════════════════════════════════════════════════════════ -->
<script type="application/ld+json">
{
    "@context": "https://schema.org",
    "@type": "Product",
    "name": <?= json_encode($product['product_name']) ?>,
    "description": <?= json_encode(strip_tags($product['product_short_description'] ?? '')) ?>,
    "image": <?= json_encode($product_featured_image) ?>,
    "sku": <?= json_encode($product['product_id']) ?>,
    "url": <?= json_encode(current_url()) ?>,
    "offers": {
        "@type": "Offer",
        "price": <?= json_encode(number_format((float)($product['product_price'] ?? 0), 2, '.', '')) ?>,
        "priceCurrency": <?= json_encode($store_setting['currency_code'] ?? 'USD') ?>,
        "availability": "<?= $in_stock ? 'https://schema.org/InStock' : 'https://schema.org/OutOfStock' ?>",
        "url": <?= json_encode(current_url()) ?>
    }
    <?php if ($review_count > 0): ?>,
    "aggregateRating": {
        "@type": "AggregateRating",
        "ratingValue": "<?= $avg_rating ?>",
        "reviewCount": "<?= $review_count ?>"
    }
    <?php endif; ?>
}
</script>

<!-- JSON-LD BreadcrumbList -->
<script type="application/ld+json">
{
    "@context": "https://schema.org",
    "@type": "BreadcrumbList",
    "itemListElement": [
        {"@type": "ListItem", "position": 1, "name": "Home", "item": <?= json_encode($home_link ?? base_url('store')) ?>},
        {"@type": "ListItem", "position": 2, "name": "Products", "item": <?= json_encode(base_url('store/category')) ?>},
        {"@type": "ListItem", "position": 3, "name": <?= json_encode($product['product_name']) ?>}
    ]
}
</script>


<!-- ═══════════════════════════════════════════════════════════════
     BREADCRUMB
     ═══════════════════════════════════════════════════════════════ -->
<div class="container">
    <nav class="s26-breadcrumb" aria-label="Breadcrumb">
        <a href="<?= $home_link ?>"><?= __('store.home') ?></a>
        <span class="separator"><i class="fas fa-chevron-right"></i></span>
        <a href="<?= $base_url ?>category"><?= __('store.categories') ?></a>
        <?php if (!empty($categories)):
            foreach ($categories as $cat): ?>
                <span class="separator"><i class="fas fa-chevron-right"></i></span>
                <a href="<?= base_url('store/category/' . $cat['slug']) ?>"><?= htmlspecialchars($cat['name']) ?></a>
            <?php endforeach;
        endif; ?>
        <span class="separator"><i class="fas fa-chevron-right"></i></span>
        <span class="current"><?= htmlspecialchars($product['product_name'] ?? '') ?></span>
    </nav>
</div>


<!-- ═══════════════════════════════════════════════════════════════
     PRODUCT DETAIL — Main Grid (Enhanced Modern UI/UX)
     ═══════════════════════════════════════════════════════════════ -->
<style>
.s26-product-detail {
    padding: 28px 0 60px;
}
.s26-gallery {
    background: #fff;
    border: 1px solid #e5e7eb;
    border-radius: 18px;
    padding: 0;
    overflow: hidden;
    box-shadow: 0 10px 30px rgba(15, 23, 42, 0.05);
}
.s26-gallery-main {
    background: #ffffff;
    border-radius: 0;
    width: 100%;
    height: 480px;
    min-height: 480px;
    display: block;
    overflow: hidden;
    padding: 0 !important;
}
.s26-gallery-main img {
    width: 100% !important;
    height: 100% !important;
    max-width: none !important;
    max-height: none !important;
    object-fit: cover !important;
    display: block;
    transition: transform .3s ease;
}
.s26-gallery-main:hover img {
    transform: scale(1.04);
}
.s26-gallery-thumbs {
    display: flex;
    gap: 10px;
    padding: 14px 18px 18px;
    margin-top: 0;
    flex-wrap: wrap;
}
.s26-gallery-thumbs img {
    width: 68px;
    height: 68px;
    object-fit: cover;
    border-radius: 10px;
    border: 2px solid #e2e8f0;
    cursor: pointer;
    transition: all .15s ease;
}
.s26-gallery-thumbs img.active,
.s26-gallery-thumbs img:hover {
    border-color: #22a06b;
    transform: translateY(-2px);
}
.s26-product-info {
    background: #fff;
    border: 1px solid #e5e7eb;
    border-radius: 18px;
    padding: 28px;
    box-shadow: 0 10px 30px rgba(15, 23, 42, 0.05);
}
.s26-product-info .product-title {
    font-size: 24px;
    font-weight: 800;
    color: #1e293b;
    margin-bottom: 8px;
    line-height: 1.25;
}
.s26-pdp-rating-row {
    display: flex;
    align-items: center;
    gap: 10px;
    flex-wrap: wrap;
    margin-bottom: 12px;
}
.s26-pdp-rating-row .s26-star-single {
    color: #f59e0b;
    font-size: 15px;
}
.s26-pdp-rating-row .s26-rating-text {
    font-size: 14px;
    font-weight: 500;
    color: #64748b;
}
.s26-stock-pill {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 4px 10px;
    border-radius: 6px;
    font-size: 12.5px;
    font-weight: 700;
}
.s26-stock-pill--in {
    background: #d1fae5;
    color: #065f46;
}
.s26-stock-pill--low {
    background: #fef3c7;
    color: #92400e;
}
.s26-stock-pill--out {
    background: #fee2e2;
    color: #991b1b;
}
.s26-price-box {
    display: flex;
    align-items: baseline;
    gap: 10px;
    flex-wrap: wrap;
    margin: 6px 0 12px;
    background: transparent !important;
    border: 0 !important;
    padding: 0 !important;
}
.s26-price-box .current-price {
    font-size: 26px;
    font-weight: 800;
    color: #2563eb;
    line-height: 1.1;
}
.s26-price-box .original-price {
    font-size: 20px;
    font-weight: 600;
    color: #64748b;
    text-decoration: line-through;
}
.s26-pdp-short-desc {
    font-size: 14px;
    color: #64748b;
    line-height: 1.55;
    margin-bottom: 12px;
}
.s26-sku-line {
    font-size: 13.5px;
    color: #334155;
    margin-bottom: 14px;
}
.s26-sku-line strong {
    color: #0f172a;
    font-weight: 700;
}
.s26-variation-group .s26-variation-label {
    display: block;
    font-size: 14px;
    font-weight: 700;
    color: #1d4ed8;
    margin-bottom: 8px;
}
.s26-variation-options {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
}
.s26-variation-chip {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 7px 16px;
    border: 1px solid #cbd5e1;
    border-radius: 8px;
    background: #ffffff;
    color: #1e293b;
    font-size: 13.5px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.15s ease;
}
.s26-variation-chip:hover {
    border-color: #2563eb;
    color: #1d4ed8;
}
.s26-variation-chip.active {
    border-color: #2563eb;
    background: #eff6ff;
    color: #1d4ed8;
    box-shadow: 0 0 0 1px #2563eb;
}
/* Single Row Action Bar */
.product-action-single-row {
    display: flex;
    align-items: center;
    flex-wrap: nowrap;
    gap: 10px;
    margin: 16px 0 14px;
}
.product-action-single-row .s26-quantity-selector {
    display: inline-flex;
    align-items: center;
    border: 1px solid #e2e8f0;
    border-radius: 8px;
    height: 42px;
    background: #fff;
    overflow: hidden;
    flex-shrink: 0;
}
.product-action-single-row .s26-quantity-selector button {
    width: 34px;
    height: 100%;
    border: 0;
    background: transparent;
    color: #334155;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
}
.product-action-single-row .s26-quantity-selector button:hover {
    background: #f8fafc;
}
.product-action-single-row .s26-quantity-selector input {
    width: 36px;
    height: 100%;
    border: 0;
    text-align: center;
    font-size: 14px;
    font-weight: 600;
    color: #0f172a;
    outline: none;
    background: transparent;
}
.btn-add-to-cart-single {
    height: 42px;
    padding: 0 22px;
    border-radius: 8px;
    background: #2563eb;
    color: #ffffff;
    border: 0;
    font-size: 14px;
    font-weight: 700;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 7px;
    cursor: pointer;
    white-space: nowrap;
    transition: background 0.2s ease;
}
.btn-add-to-cart-single:hover {
    background: #1d4ed8;
    color: #ffffff;
}
.btn-wishlist-square {
    width: 42px;
    height: 42px;
    border-radius: 8px;
    border: 1px solid #cbd5e1;
    background: #ffffff;
    color: #334155;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 16px;
    cursor: pointer;
    flex-shrink: 0;
    transition: all 0.15s ease;
}
.btn-wishlist-square:hover {
    border-color: #ef4444;
    color: #ef4444;
}
.btn-wishlist-square.w-listed {
    border-color: #ef4444;
    background: #fef2f2;
    color: #ef4444;
}
/* High-Conversion BUY NOW Card */
.product-buy-now-wrapper {
    margin: 14px 0 18px;
}
.product-buy-now-card {
    background: linear-gradient(135deg, #15552f 0%, #0e3d21 100%);
    border-radius: 14px;
    padding: 10px 16px 12px;
    cursor: pointer;
    box-shadow: 0 8px 22px rgba(14, 61, 33, 0.22);
    transition: transform 0.2s ease, box-shadow 0.2s ease;
    color: #ffffff;
}
.product-buy-now-card:hover {
    transform: translateY(-1px);
    box-shadow: 0 10px 26px rgba(14, 61, 33, 0.3);
}
.product-buy-now-card .buy-now-shipping-tag {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    font-size: 11px;
    font-weight: 800;
    letter-spacing: 0.4px;
    color: #ffffff;
    padding-bottom: 7px;
    margin-bottom: 8px;
    border-bottom: 1px solid rgba(255, 255, 255, 0.12);
}
.product-buy-now-card .pulse-dot {
    width: 7px;
    height: 7px;
    border-radius: 50%;
    background: #26e36d;
    display: inline-block;
    box-shadow: 0 0 0 0 rgba(38, 227, 109, 0.7);
    animation: s26PulseGreen 1.8s infinite;
}
@keyframes s26PulseGreen {
    0% { box-shadow: 0 0 0 0 rgba(38, 227, 109, 0.7); }
    70% { box-shadow: 0 0 0 7px rgba(38, 227, 109, 0); }
    100% { box-shadow: 0 0 0 0 rgba(38, 227, 109, 0); }
}
.product-buy-now-card .buy-now-main-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: nowrap;
}
.product-buy-now-card .buy-now-left-col {
    display: flex;
    align-items: center;
}
.product-buy-now-card .buy-now-heading-text {
    font-size: 18px;
    font-weight: 900;
    color: #ffffff !important;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    white-space: nowrap;
}
.product-buy-now-card .buy-now-arrow-btn {
    width: 26px;
    height: 26px;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.22);
    color: #ffffff;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 11px;
    margin-left: 8px;
    flex-shrink: 0;
}
.product-buy-now-card .buy-now-payment-capsule {
    background: rgba(0, 0, 0, 0.35);
    border: 1px solid rgba(255, 255, 255, 0.14);
    border-radius: 30px;
    padding: 3px 10px;
    display: inline-flex;
    align-items: center;
    gap: 5px;
    margin-left: 10px;
    flex-shrink: 0;
}
.product-buy-now-card .pay-logo-badge {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-weight: 700;
}
.product-buy-now-card .pay-logo-badge.gpay {
    width: 22px;
    height: 22px;
    background: #ffffff;
    border-radius: 50%;
}
.product-buy-now-card .pay-logo-badge.phonepe {
    background: #5f259f;
    color: #ffffff;
    width: 22px;
    height: 22px;
    border-radius: 50%;
    font-size: 12px;
}
.product-buy-now-card .pay-logo-badge.paytm {
    background: #00b9f5;
    color: #ffffff;
    border-radius: 4px;
    padding: 1px 6px;
    font-size: 10px;
    font-weight: 800;
}
.product-buy-now-card .buy-now-price-col {
    display: flex;
    align-items: center;
}
.product-buy-now-card .buy-now-v-divider {
    width: 1px;
    height: 34px;
    background-color: rgba(255, 255, 255, 0.2);
    margin-right: 12px;
    flex-shrink: 0;
}
.product-buy-now-card .buy-now-old-price {
    font-size: 13px;
    font-weight: 600;
    color: rgba(255, 255, 255, 0.7);
    text-decoration: line-through;
    margin-right: 6px;
    white-space: nowrap;
}
.product-buy-now-card .buy-now-current-price {
    font-size: 24px;
    font-weight: 900;
    color: #26e36d !important;
    line-height: 1;
    letter-spacing: -0.5px;
    white-space: nowrap;
}
.product-buy-now-card .buy-now-save-tag {
    background: rgba(0, 0, 0, 0.42);
    color: #ffffff;
    font-size: 10px;
    font-weight: 700;
    padding: 2px 8px;
    border-radius: 5px;
    display: inline-block;
    margin-top: 3px;
    white-space: nowrap;
}
.buy-now-trust-footer {
    font-size: 12px;
    color: #166534;
    font-weight: 600;
    margin-top: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    text-align: center;
}
/* Horizontal Ticket Coupons */
.product-coupons-wrapper {
    width: 100%;
    margin-top: 14px;
    margin-bottom: 12px;
}
.coupons-scroll-track {
    display: flex;
    gap: 14px;
    overflow-x: auto;
    padding: 4px 2px 12px;
    -webkit-overflow-scrolling: touch;
    scrollbar-width: thin;
    scrollbar-color: #cbd5e1 transparent;
}
.coupon-ticket-item {
    flex: 0 0 auto;
    min-width: 280px;
    max-width: 315px;
    background: #ffffff;
    border: 1px solid #ede8e1;
    border-radius: 18px;
    box-shadow: 0 4px 14px rgba(0, 0, 0, 0.05);
    display: flex;
    align-items: center;
    position: relative;
    overflow: hidden;
    padding: 12px 10px;
    transition: transform 0.2s ease, box-shadow 0.2s ease;
}
.coupon-ticket-item:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 22px rgba(0, 0, 0, 0.09);
}
.coupon-ticket-item .ticket-info-box {
    flex: 1 1 auto;
    padding-right: 6px;
}
.coupon-ticket-item .ticket-badge-pill {
    display: inline-flex;
    align-items: center;
    background: #f1f5f9;
    border-radius: 20px;
    padding: 2px 6px 2px 4px;
    margin-bottom: 6px;
}
.coupon-ticket-item .ticket-badge-pill span {
    background: linear-gradient(135deg, #f97316 0%, #ea580c 100%);
    color: #ffffff;
    padding: 2px 9px;
    border-radius: 12px;
    font-size: 10px;
    font-weight: 700;
}
.coupon-ticket-item .ticket-title-text {
    font-size: 15px;
    font-weight: 800;
    color: #111827;
    margin: 0 0 3px;
    line-height: 1.25;
}
.coupon-ticket-item .ticket-desc-text {
    font-size: 11px;
    color: #64748b;
    margin: 0;
    line-height: 1.35;
}
.coupon-ticket-item .ticket-perforation {
    width: 1px;
    height: 100%;
    position: relative;
    display: flex;
    flex-direction: column;
    align-items: center;
    margin: 0 10px;
    min-height: 66px;
}
.coupon-ticket-item .ticket-perforation .dashed-stitch {
    width: 1px;
    height: 100%;
    border-left: 1.5px dashed #cbd5e1;
}
.coupon-ticket-item .ticket-perforation .notch {
    width: 14px;
    height: 14px;
    background-color: #faf7f2;
    border-radius: 50%;
    position: absolute;
    left: -7px;
    z-index: 2;
    border: 1px solid #ede8e1;
}
.coupon-ticket-item .ticket-perforation .top-cut { top: -18px; }
.coupon-ticket-item .ticket-perforation .bottom-cut { bottom: -18px; }
.coupon-ticket-item .ticket-action-box {
    flex: 0 0 auto;
    text-align: center;
    padding-left: 4px;
    cursor: pointer;
}
.coupon-ticket-item .tap-copy-hint {
    display: block;
    font-size: 9px;
    font-weight: 700;
    color: #64748b;
    letter-spacing: 0.6px;
    text-transform: uppercase;
    margin-bottom: 4px;
}
.coupon-ticket-item .coupon-code-pill {
    border: 1.5px dashed #f97316;
    background: #fff7ed;
    border-radius: 8px;
    padding: 5px 10px;
    font-size: 13px;
    font-weight: 800;
    color: #ea580c;
    display: inline-flex;
    align-items: center;
    gap: 5px;
    transition: all 0.2s ease;
}
.coupon-ticket-item .coupon-code-pill:hover {
    background: #ffedd5;
    border-style: solid;
}
@media (max-width: 575px) {
    .product-buy-now-card { padding: 7px 10px 8px; border-radius: 12px; }
    .product-buy-now-card .buy-now-shipping-tag { font-size: 9.5px; }
    .product-buy-now-card .buy-now-heading-text { font-size: 14px; }
    .product-buy-now-card .buy-now-arrow-btn { width: 20px; height: 20px; font-size: 9px; margin-left: 4px; }
    .product-buy-now-card .buy-now-payment-capsule { padding: 2px 6px; gap: 3px; margin-left: 5px; }
    .product-buy-now-card .pay-logo-badge.gpay,
    .product-buy-now-card .pay-logo-badge.phonepe { width: 17px; height: 17px; font-size: 9px; }
    .product-buy-now-card .pay-logo-badge.paytm { font-size: 8px; padding: 1px 4px; }
    .product-buy-now-card .buy-now-v-divider { height: 26px; margin-right: 6px; }
    .product-buy-now-card .buy-now-old-price { font-size: 10.5px; }
    .product-buy-now-card .buy-now-current-price { font-size: 17px; }
    .product-buy-now-card .buy-now-save-tag { font-size: 8.5px; padding: 1px 5px; }
    .buy-now-trust-footer { font-size: 11px; }
}
.s26-btn-addcart,
.btn-cart-add {
    background: linear-gradient(135deg, #22a06b, #15803d) !important;
    border: 0 !important;
    color: #fff !important;
    border-radius: 12px !important;
    font-weight: 700 !important;
    padding: 12px 24px !important;
    box-shadow: 0 8px 18px rgba(34, 160, 107, 0.25);
}
.s26-btn-addcart:hover,
.btn-cart-add:hover {
    filter: brightness(1.05);
}
@media (max-width: 767.98px) {
    .s26-product-detail { padding: 16px 0 40px; }
    .s26-gallery { padding: 0; border-radius: 14px; }
    .s26-gallery-main { height: 340px; min-height: 340px; padding: 0 !important; }
    .s26-gallery-main img { width: 100% !important; height: 100% !important; max-height: none !important; object-fit: cover !important; }
    .s26-gallery-thumbs { padding: 12px; }
    .s26-product-info { padding: 18px 16px; border-radius: 14px; }
    .s26-product-info .product-title { font-size: 20px; }
    .product-action-single-row.s26-add-to-cart {
        display: flex !important;
        flex-direction: row !important;
        flex-wrap: nowrap !important;
        align-items: center !important;
        gap: 8px !important;
        width: 100% !important;
    }
    .product-action-single-row.s26-add-to-cart .s26-quantity-selector {
        flex: 0 0 auto !important;
        width: auto !important;
        max-width: none !important;
        margin: 0 !important;
    }
    .product-action-single-row.s26-add-to-cart .s26-quantity-selector button { width: 28px !important; }
    .product-action-single-row.s26-add-to-cart .s26-quantity-selector input { width: 28px !important; }
    .product-action-single-row.s26-add-to-cart .btn-add-to-cart-single {
        flex: 1 1 auto !important;
        min-width: 0 !important;
        width: auto !important;
        padding: 0 12px !important;
        font-size: 13px !important;
    }
    .product-action-single-row.s26-add-to-cart .btn-wishlist-square {
        flex: 0 0 42px !important;
        width: 42px !important;
        margin: 0 !important;
    }
    .s26-trust-strip { flex-wrap: wrap; gap: 10px; }
}
</style>
<section class="s26-product-detail single-product" data-product-id="<?= $product['product_id'] ?>" data-product-image="<?= htmlspecialchars($product_featured_image) ?>">
    <div class="container">
        <div class="row g-4 g-lg-5">

            <!-- ────────────────────────────────────────────────────
                 LEFT COLUMN — Image Gallery
                 ──────────────────────────────────────────────────── -->
            <div class="col-lg-6">
                <div class="s26-gallery">
                    <!-- Main Image -->
                    <div class="s26-gallery-main product-main-image" id="s26-main-image-wrap">
                        <img src="<?= $product_featured_image ?>"
                             alt="<?= htmlspecialchars($product['product_name']) ?>"
                             id="s26-main-image"
                             onerror="this.src='<?= base_url('assets/store/default/img/no-image.png') ?>';">
                    </div>

                    <!-- Thumbnails -->
                    <div class="s26-gallery-thumbs" id="s26-thumbs">
                        <!-- Featured image thumb -->
                        <img src="<?= $product_featured_image ?>"
                             alt="<?= __('store.featured_image') ?>"
                             class="active"
                             data-type="image"
                             data-full="<?= $product_featured_image ?>"
                             onerror="this.src='<?= base_url('assets/store/default/img/no-image.png') ?>';">

                        <?php foreach ($allimages as $img):
                            $imgPath = $img['product_media_upload_path'] ?? '';
                            $imgSrc = (strpos($imgPath, 'http://') === 0 || strpos($imgPath, 'https://') === 0 || strpos($imgPath, 's3://') === 0)
                                ? $imgPath
                                : (!empty($imgPath) ? base_url('assets/images/product/upload/thumb/' . $imgPath) : base_url('assets/store/default/img/pr-img.png'));
                        ?>
                        <img src="<?= $imgSrc ?>"
                             alt="<?= __('store.product_image') ?>"
                             data-type="image"
                             data-full="<?= $imgSrc ?>"
                             onerror="this.src='<?= base_url('assets/store/default/img/no-image.png') ?>';">
                        <?php endforeach; ?>

                        <?php foreach ($allvideo as $vid):
                            $vidThumb = (!empty($vid['product_media_upload_video_image']))
                                ? base_url('assets/images/product/upload/thumb/' . $vid['product_media_upload_video_image'])
                                : base_url('assets/store/default/img/pr-img.png');
                            $vidSrc = convertToEmbedUrl($vid['product_media_upload_path'] ?? '');
                        ?>
                        <img src="<?= $vidThumb ?>"
                             alt="<?= __('store.product_video_image') ?? 'Video' ?>"
                             data-type="video"
                             data-video="<?= $vidSrc ?>"
                             onerror="this.src='<?= base_url('assets/store/default/img/no-image.png') ?>';"
                             style="position:relative;">
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>


            <!-- ────────────────────────────────────────────────────
                 RIGHT COLUMN — Product Info
                 ──────────────────────────────────────────────────── -->
            <div class="col-lg-6">
                <div class="s26-product-info product-single-details" id="product-category"
                     data-product_id="<?= $product['product_id'] ?>"
                     data-category_id="<?= !empty($categories) ? $categories[0]['id'] ?? '' : '' ?>">

                    <!-- Product Name -->
                    <h1 class="product-title"><?= htmlspecialchars($product['product_name'] ?? '') ?></h1>

                    <!-- Single Row: ★ Rating + (X Reviews) + Green In Stock Badge -->
                    <div class="s26-pdp-rating-row">
                        <i class="fas fa-star s26-star-single"></i>
                        <a href="#s26-reviews-tab" class="s26-pdp-review-link s26-rating-text">
                            <?= number_format((float)$ratingAvg, 1) ?> (<?= (int)$numberOfRatings ?> <?= $numberOfRatings == 1 ? 'Review' : 'Reviews' ?>)
                        </a>

                        <?php if ($in_stock): ?>
                            <?php if ((int) $product['product_quantity'] > 0 && (int) $product['product_quantity'] <= 10): ?>
                            <span class="s26-stock-pill s26-stock-pill--low">
                                <i class="fas fa-exclamation-circle"></i>
                                Only <?= (int)$product['product_quantity'] ?> left
                            </span>
                            <?php else: ?>
                            <span class="s26-stock-pill s26-stock-pill--in">
                                <i class="fas fa-check"></i>
                                <?= __('store.in_stock') ?? 'In Stock' ?>
                            </span>
                            <?php endif; ?>
                        <?php else: ?>
                        <span class="s26-stock-pill s26-stock-pill--out">
                            <i class="fas fa-times"></i>
                            <?= __('store.out_of_stock') ?>
                        </span>
                        <?php endif; ?>
                    </div>

                    <!-- Large Accent Price + Strikethrough MRP -->
                    <div class="s26-price-box">
                        <span class="current-price sale-price product-price" data-price="<?= $product['product_price'] ?>">
                            <?= (!empty($product['product_price'])) ? c_format($product['product_price']) : '' ?>
                        </span>
                        <?php if ($has_msrp): ?>
                        <span class="original-price regular-price" data-price="<?= $product['product_msrp'] ?>">
                            <?= c_format($product['product_msrp']) ?>
                        </span>
                        <?php endif; ?>
                    </div>

                    <!-- Short Description -->
                    <?php if (!empty($product['product_short_description'])): ?>
                    <div class="s26-pdp-short-desc">
                        <?= $product['product_short_description'] ?>
                    </div>
                    <?php endif; ?>

                    <!-- SKU Line -->
                    <?php if (!empty($product['product_sku'])): ?>
                    <div class="s26-sku-line">
                        <strong>SKU :</strong> <?= htmlspecialchars($product['product_sku']) ?>
                    </div>
                    <?php endif; ?>

                    <!-- Variations -->
                    <?php if (!empty($variations)):
                        foreach ($variations as $key => $value): ?>
                    <div class="s26-variation-group mb-3 variation-row <?= ($key != 'colors') ? 'ft-variation-row' : 'ft-color-row' ?>">
                        <label class="s26-variation-label">Select <?= ucwords(strtolower($key)) ?>:</label>
                        <div class="s26-variation-options variations">
                            <?php for ($i = 0; $i < sizeOf($value); $i++):
                                $this_price = isset($value[$i]->price) ? $value[$i]->price : 0;
                                if ($key == 'colors'):
                            ?>
                            <span class="s26-variation-chip s26-variation-chip--color"
                                  data-variation-type="<?= $key ?>"
                                  data-variation-price="<?= $this_price ?>"
                                  data-variation-code="<?= $value[$i]->code ?>"
                                  data-variation-name="<?= $value[$i]->name ?>">
                                <i class="s26-color-dot" style="background:<?= $value[$i]->code ?>"></i>
                                <?= $value[$i]->name ?>
                            </span>
                            <?php else:
                                $this_name = isset($value[$i]->name) ? $value[$i]->name : $value[$i];
                            ?>
                            <span class="s26-variation-chip"
                                  data-variation-type="<?= $key ?>"
                                  data-variation-price="<?= $this_price ?>"
                                  data-variation-option="<?= $this_name ?>">
                                <?= $this_name ?>
                            </span>
                            <?php
                                endif;
                            endfor; ?>
                        </div>
                    </div>
                    <?php endforeach;
                    endif; ?>

                    <!-- Single-Row Action Bar: [- 1 +] + Add To Cart + Wishlist Heart -->
                    <div class="product-action-single-row s26-add-to-cart">
                        <div class="s26-quantity-selector" id="field1">
                            <button type="button" id="sub" class="sub" <?= $is_digital ? 'disabled' : '' ?>>
                                <i class="fas fa-minus" style="font-size:11px"></i>
                            </button>
                            <input type="text" id="product-quantity" min="1" name="quantity" value="1" <?= $is_digital ? 'disabled' : '' ?>>
                            <button type="button" id="add" class="add" <?= $is_digital ? 'disabled' : '' ?>>
                                <i class="fas fa-plus" style="font-size:11px"></i>
                            </button>
                        </div>

                        <?php if (isset($order_id) && $order_id && $is_digital): ?>
                            <?php $urls = base_url('store/vieworderdetails/' . $order_id . '?referance=' . $product['product_id']); ?>
                            <button class="btn-add-to-cart-single" onclick="location.href='<?= $urls ?>'">
                                <i class="fas fa-play-circle"></i>
                                <span><?= __('store.start_course') ?></span>
                            </button>
                        <?php elseif ($in_stock): ?>
                            <button type="button" class="btn-add-to-cart-single btn-cart"
                                    data-product_id="<?= $product['product_id'] ?>"
                                    data-product_name="<?= htmlspecialchars($product['product_name'] ?? 'Product') ?>">
                                <i class="fas fa-cart-plus"></i>
                                <span>Add To Cart</span>
                            </button>
                        <?php else: ?>
                            <button type="button" class="btn-add-to-cart-single" disabled style="opacity:.5;cursor:not-allowed">
                                <i class="fas fa-ban"></i>
                                <span><?= __('store.out_of_stock') ?></span>
                            </button>
                        <?php endif; ?>

                        <button type="button" id="btn-add-to-wishlist" class="btn-wishlist-square <?= $is_wishlisted_class ?? '' ?>" title="<?= __('store.wishlist') ?? 'Wishlist' ?>">
                            <i class="far fa-heart"></i>
                        </button>
                    </div>

                    <?php if ($in_stock && !(isset($order_id) && $order_id && $is_digital)): ?>
                    <?php
                        $buyNowCurrent = (float)($product['product_price'] ?? 0);
                        $buyNowOld     = $has_msrp ? (float)($product['product_msrp'] ?? 0) : 0;
                        $buyNowSavings = ($buyNowOld > $buyNowCurrent) ? ($buyNowOld - $buyNowCurrent) : 0;
                    ?>
                    <!-- High-Conversion Dark Green BUY NOW Banner -->
                    <div class="product-buy-now-wrapper">
                        <div class="product-buy-now-card" onclick="buyNowProductDetails()" role="button" tabindex="0" title="Click to Buy Now">
                            <div class="buy-now-shipping-tag">
                                <span class="pulse-dot"></span>
                                <i class="fas fa-bolt text-warning"></i>
                                <span>EXTRA FAST SHIPPING ON PREPAID ORDERS</span>
                            </div>

                            <div class="buy-now-main-row">
                                <div class="buy-now-left-col">
                                    <span class="buy-now-heading-text">BUY NOW</span>
                                    <span class="buy-now-arrow-btn"><i class="fas fa-arrow-right"></i></span>

                                    <div class="buy-now-payment-capsule">
                                        <span class="pay-logo-badge gpay" title="Google Pay">
                                            <svg width="16" height="16" viewBox="0 0 24 24"><path fill="#4285F4" d="M23.745 12.27c0-.7-.06-1.4-.19-2.07H12v4.51h6.6c-.29 1.52-1.14 2.8-2.4 3.65v3h3.88c2.27-2.09 3.66-5.17 3.66-9.09z"/><path fill="#34A853" d="M12 24c3.24 0 5.95-1.08 7.93-2.91l-3.88-3c-1.08.72-2.45 1.16-4.05 1.16-3.12 0-5.77-2.1-6.72-4.93H1.25v3.1C3.27 21.43 7.35 24 12 24z"/><path fill="#FBBC05" d="M5.28 14.32c-.25-.72-.38-1.49-.38-2.32s.13-1.6.38-2.32V6.58H1.25C.45 8.18 0 9.99 0 12s.45 3.82 1.25 5.42l4.03-3.1z"/><path fill="#EA4335" d="M12 4.75c1.77 0 3.35.61 4.6 1.8l3.42-3.42C17.95 1.19 15.24 0 12 0 7.35 0 3.27 2.57 1.25 6.58l4.03 3.1c.95-2.83 3.6-4.93 6.72-4.93z"/></svg>
                                        </span>
                                        <span class="pay-logo-badge phonepe" title="PhonePe">पे</span>
                                        <span class="pay-logo-badge paytm" title="Paytm">Paytm</span>
                                    </div>
                                </div>

                                <div class="buy-now-price-col">
                                    <div class="buy-now-v-divider"></div>
                                    <div class="text-end">
                                        <div class="d-flex align-items-baseline justify-content-end gap-1">
                                            <?php if ($buyNowOld > $buyNowCurrent): ?>
                                            <span id="buy_now_old_price" class="buy-now-old-price regular-price-sync">
                                                <?= c_format($buyNowOld) ?>
                                            </span>
                                            <?php endif; ?>
                                            <span id="buy_now_current_price" class="buy-now-current-price sale-price-sync">
                                                <?= c_format($buyNowCurrent) ?>
                                            </span>
                                        </div>
                                        <?php if ($buyNowSavings > 0): ?>
                                        <div id="buy_now_save_tag" class="buy-now-save-tag">
                                            Save <?= c_format($buyNowSavings) ?>
                                        </div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="buy-now-trust-footer">
                            <i class="fas fa-check-circle text-success"></i>
                            <span>86% of customers choose Pay Online for faster, hassle-free delivery</span>
                        </div>
                    </div>
                    <?php endif; ?>

                    <!-- Horizontal Coupon Offer Cards Strip -->
                    <?php
                        $activeCoupons = [];
                        try {
                            $CI =& get_instance();
                            $today = date('Y-m-d');
                            $activeCoupons = $CI->db->query(
                                "SELECT * FROM `coupon` WHERE status = '1' AND (date_start = '0000-00-00' OR date_start <= ?) AND (date_end = '0000-00-00' OR date_end >= ?) ORDER BY coupon_id DESC LIMIT 6",
                                [$today, $today]
                            )->result_array();
                        } catch (\Throwable $e) {
                            $activeCoupons = [];
                        }
                        if (empty($activeCoupons)) {
                            $activeCoupons = [
                                ['code' => 'NEW100', 'name' => 'Flat ₹100 OFF', 'badge' => 'SPECIAL Offer 🎁', 'desc' => 'For All Prepaid Orders'],
                                ['code' => 'SAVE10', 'name' => '10% Instant OFF', 'badge' => 'EXCLUSIVE Offer 🎁', 'desc' => 'On Orders Above ₹499']
                            ];
                        }
                    ?>
                    <div class="product-coupons-wrapper">
                        <div class="coupons-scroll-track">
                            <?php foreach ($activeCoupons as $cp):
                                $cpCode  = $cp['code'] ?? '';
                                $cpName  = !empty($cp['name']) ? $cp['name'] : (($cp['type'] ?? '') === 'P' ? (($cp['discount'] ?? 0) . '% OFF') : ('Flat ' . c_format($cp['discount'] ?? 0) . ' OFF'));
                                $cpBadge = !empty($cp['badge']) ? $cp['badge'] : 'SPECIAL Offer 🎁';
                                $cpDesc  = !empty($cp['desc']) ? $cp['desc'] : 'For All Prepaid Orders';
                            ?>
                            <div class="coupon-ticket-item">
                                <div class="ticket-info-box">
                                    <div class="ticket-badge-pill"><span><?= htmlspecialchars($cpBadge) ?></span></div>
                                    <h4 class="ticket-title-text"><?= htmlspecialchars($cpName) ?></h4>
                                    <p class="ticket-desc-text"><?= htmlspecialchars($cpDesc) ?></p>
                                </div>
                                <div class="ticket-perforation">
                                    <span class="notch top-cut"></span>
                                    <span class="dashed-stitch"></span>
                                    <span class="notch bottom-cut"></span>
                                </div>
                                <div class="ticket-action-box" onclick="copyAndApplyCoupon('<?= htmlspecialchars($cpCode, ENT_QUOTES) ?>', this)" title="Click to copy &amp; apply">
                                    <span class="tap-copy-hint">TAP TO COPY</span>
                                    <div class="coupon-code-pill">
                                        <span class="coupon-code-val"><?= htmlspecialchars($cpCode) ?></span>
                                        <i class="far fa-copy copy-ico"></i>
                                    </div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <!-- Coupon Code Manual Input (hidden or compact for apply) -->
                    <div class="s26-coupon-row">
                        <div class="s26-coupon-input-group">
                            <i class="fas fa-ticket-alt" style="color:var(--s26-text-muted);font-size:14px"></i>
                            <input type="text" class="coupon-code" name="coupon" placeholder="<?= __('store.enter_coupon_code') ?>">
                            <button type="button" class="btn-apply-coupon"><?= __('store.apply') ?></button>
                        </div>
                        <div class="coupon-msg mt-2"></div>
                    </div>

                    <!-- Tags -->
                    <?php
                    $product_tags_arr = parse_product_tags($product['product_tags'] ?? '');
                    if (!empty($product_tags_arr)):
                    ?>
                    <div class="s26-pdp-tags mt-4">
                        <span class="s26-pdp-tags-label">
                            <i class="fas fa-tags"></i> <?= __('store.tags') ?>:
                        </span>
                        <?php foreach ($product_tags_arr as $tag): ?>
                        <a href="<?= base_url('store/category?tag=' . urlencode($tag)) ?>" class="s26-tag-chip"><?= htmlspecialchars($tag) ?></a>
                        <?php endforeach; ?>
                    </div>
                    <?php endif; ?>

                    <!-- Trust Signals -->
                    <div class="s26-trust-strip mt-4">
                        <div class="s26-trust-item">
                            <i class="fas fa-shield-alt"></i>
                            <span><?= __('store.secure_payment') ?? 'Secure Payment' ?></span>
                        </div>
                        <div class="s26-trust-item">
                            <i class="fas fa-truck"></i>
                            <span><?= __('store.fast_delivery') ?? 'Fast Delivery' ?></span>
                        </div>
                        <div class="s26-trust-item">
                            <i class="fas fa-undo"></i>
                            <span><?= __('store.easy_returns') ?? 'Easy Returns' ?></span>
                        </div>
                    </div>

                </div><!-- /.s26-product-info -->
            </div><!-- /.col-lg-6 -->
        </div><!-- /.row -->


        <!-- ═══════════════════════════════════════════════════════
             PRODUCT TABS — Description + Reviews
             ═══════════════════════════════════════════════════════ -->
        <div class="s26-product-tabs">
            <ul class="nav nav-tabs" id="s26ProductTabs" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="s26-desc-tab"
                            data-bs-toggle="tab" data-bs-target="#s26-desc-pane"
                            type="button" role="tab" aria-selected="true">
                        <i class="fas fa-file-alt me-1" style="font-size:13px"></i>
                        <?= __('store.description') ?>
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="s26-reviews-tab"
                            data-bs-toggle="tab" data-bs-target="#s26-reviews-pane"
                            type="button" role="tab" aria-selected="false">
                        <i class="fas fa-star me-1" style="font-size:13px"></i>
                        <?= __('store.reviews') ?> (<?= $numberOfRatings ?>)
                    </button>
                </li>
            </ul>

            <div class="tab-content" id="s26ProductTabContent">

                <!-- Description Tab -->
                <div class="tab-pane fade show active" id="s26-desc-pane" role="tabpanel">
                    <?php if (!empty($product['product_description'])): ?>
                        <iframe class="s26-desc-iframe" id="s26DescIframe" srcdoc="" frameborder="0" scrolling="no"
                                style="width:100%;border:none;overflow:hidden;min-height:60px"></iframe>
                        <script>
                        (function(){
                            var raw = <?= json_encode(html_entity_decode($product['product_description'])) ?>;
                            var iframe = document.getElementById('s26DescIframe');
                            var doc = '<html><head><style>body{margin:0;padding:0;font-family:inherit;font-size:15px;line-height:1.8;color:#1e293b;overflow:hidden}img{max-width:100%;height:auto}a{color:#2563eb}</style></head><body>' + raw + '</body></html>';
                            iframe.setAttribute('srcdoc', doc);
                            // Auto-resize iframe to content height
                            iframe.onload = function(){
                                try {
                                    var h = iframe.contentDocument.body.scrollHeight;
                                    iframe.style.height = (h + 20) + 'px';
                                } catch(e){}
                            };
                        })();
                        </script>
                    <?php else: ?>
                        <div class="text-center py-5">
                            <i class="fas fa-file-alt" style="font-size:48px;color:var(--s26-border);margin-bottom:16px;display:block"></i>
                            <p class="text-muted"><?= __('store.product_description_not_available') ?></p>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Reviews Tab -->
                <div class="tab-pane fade" id="s26-reviews-pane" role="tabpanel">

                    <!-- Reviews Summary Bar -->
                    <div class="s26-reviews-summary">
                        <div class="s26-reviews-summary__score">
                            <span class="s26-reviews-summary__number"><?= number_format($ratingAvg, 1) ?></span>
                            <div>
                                <div class="s26-stars" style="font-size:16px">
                                    <?php for ($i = 1; $i <= 5; $i++): ?>
                                        <i class="<?= $i <= $ratingAvgRounded ? 'fas' : 'far' ?> fa-star"></i>
                                    <?php endfor; ?>
                                </div>
                                <small class="text-muted"><?= $numberOfRatings ?> <?= __('store.customer_reviews') ?></small>
                            </div>
                        </div>
                    </div>

                    <!-- Reviews List -->
                    <div class="s26-reviews-list">
                        <?php if (!empty($review_list)):
                            foreach ($review_list as $rev):
                                $rev_stars = (int)($rev['rating_number'] ?? 0);
                        ?>
                        <div class="s26-review-card">
                            <div class="d-flex align-items-start gap-3">
                                <div class="s26-review-avatar">
                                    <?= strtoupper(substr($rev['user_name'] ?? 'U', 0, 1)) ?>
                                </div>
                                <div class="flex-fill">
                                    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-1">
                                        <div>
                                            <span class="reviewer-name"><?= htmlspecialchars($rev['user_name'] ?? __('store.anonymous') ?? 'Anonymous') ?></span>
                                            <span class="review-date ms-2"><?= !empty($rev['rating_created']) ? date('M d, Y', strtotime($rev['rating_created'])) : '' ?></span>
                                        </div>
                                        <div class="s26-stars" style="font-size:12px">
                                            <?php for ($s = 1; $s <= 5; $s++): ?>
                                                <i class="<?= $s <= $rev_stars ? 'fas' : 'far' ?> fa-star"></i>
                                            <?php endfor; ?>
                                        </div>
                                    </div>
                                    <p class="review-text mb-0"><?= htmlspecialchars($rev['rating_comment'] ?? '') ?></p>
                                </div>
                            </div>
                        </div>
                        <?php endforeach;
                        else: ?>
                            <div class="text-center py-5">
                                <i class="far fa-comment-dots" style="font-size:48px;color:var(--s26-border);margin-bottom:16px;display:block"></i>
                                <p class="text-muted mb-0"><?= __('store.there_are_no_reviews_for_this_product') ?></p>
                            </div>
                        <?php endif; ?>
                    </div>

                    <!-- Write a Review Form (logged-in users) -->
                    <?php if (isset($allowReview) && $allowReview): ?>
                    <div class="s26-review-form-wrap mt-4">
                        <h5 class="fw-bold mb-3" style="font-size:16px;letter-spacing:-0.01em">
                            <i class="fas fa-pen me-2" style="font-size:14px;color:var(--s26-primary)"></i>
                            <?= __('store.write_a_review') ?>
                        </h5>
                        <div id="createRatting" class="create_Rating">
                            <input type="hidden" name="user_id" id="user_id" value="<?= !empty($client) ? (int)$client['id'] : '' ?>">
                            <input type="hidden" name="product_id" id="product_id" value="<?= $product['product_id'] ?>">

                            <div class="mb-3">
                                <label class="form-label fw-semibold" style="font-size:13px"><?= __('store.rating') ?></label>
                                <div class="give-rating"></div>
                                <input type="hidden" name="rating" value="0" id="rating_star">
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-semibold" style="font-size:13px"><?= __('store.your_review') ?></label>
                                <textarea name="comment" id="comment"
                                          class="form-control"
                                          placeholder="<?= __('store.enter_your_review') ?>"
                                          rows="4"
                                          style="border-radius:var(--s26-radius-sm);border-color:var(--s26-border);font-size:14px"></textarea>
                                <small class="text-muted mt-1 d-block">
                                    <span class="text-danger"><?= __('store.note') ?></span> <?= __('store.html_is_not_translated') ?>
                                </small>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-semibold" style="font-size:13px"><?= __('store.email') ?></label>
                                <input type="email" name="email" id="post_email"
                                       class="form-control"
                                       placeholder="<?= __('store.enter_your_email') ?>"
                                       style="border-radius:var(--s26-radius-sm);border-color:var(--s26-border);font-size:14px">
                            </div>

                            <button type="button" class="s26-btn-primary" id="submit" onclick="processRating()">
                                <i class="fas fa-paper-plane"></i>
                                <?= __('store.leave_a_review') ?>
                            </button>
                        </div>
                    </div>
                    <?php endif; ?>

                </div><!-- /#s26-reviews-pane -->
            </div><!-- /.tab-content -->
        </div><!-- /.s26-product-tabs -->

    </div><!-- /.container -->
</section>


<!-- ═══════════════════════════════════════════════════════════════
     RELATED PRODUCTS
     ═══════════════════════════════════════════════════════════════ -->
<section class="s26-related-products">
    <div class="container">
        <div class="s26-section-header">
            <div>
                <p class="s26-section-eyebrow"><?= __('store.you_may_also_like') ?? 'You May Also Like' ?></p>
                <h2 class="s26-section-title"><?= __('store.similar_products') ?></h2>
            </div>
        </div>
        <div class="row g-3 g-lg-4 product-list-related"></div>
        <div class="text-center mt-4">
            <a href="javascript:void(0);" class="s26-btn-outline see-more see-more-related" data-next_page="1" style="display:none">
                <i class="fas fa-sync-alt me-1"></i> <?= __('store.show_more') ?>
            </a>
        </div>
    </div>
</section>


<!-- Social Share Modal -->
<?php if (isset($social_share_modal)) echo $social_share_modal; ?>

<!-- Mustache Template for Related Products -->
<?php include APPPATH . 'views/store/starter2026/product-list-template.php'; ?>


<!-- ═══════════════════════════════════════════════════════════════
     STICKY ADD-TO-CART BAR (appears on scroll)
     ═══════════════════════════════════════════════════════════════ -->
<div class="s26-sticky-bar" id="s26-sticky-bar">
    <div class="container">
        <div class="d-flex align-items-center justify-content-between gap-3">
            <div class="d-flex align-items-center gap-3 min-width-0">
                <img src="<?= $product_featured_image ?>" alt=""
                     class="s26-sticky-bar__img"
                     onerror="this.src='<?= base_url('assets/store/default/img/no-image.png') ?>';">
                <div class="d-none d-md-block" style="min-width:0">
                    <p class="mb-0 fw-bold text-truncate" style="font-size:14px;max-width:280px"><?= htmlspecialchars($product['product_name']) ?></p>
                    <p class="mb-0 fw-bold" style="font-size:16px;color:var(--s26-primary)"><?= c_format($product['product_price']) ?></p>
                </div>
            </div>
            <?php if ($in_stock && !(isset($order_id) && $order_id && $is_digital)): ?>
            <button type="button"
                    class="s26-btn-primary btn-cart"
                    data-product_id="<?= $product['product_id'] ?>"
                    data-product_name="<?= htmlspecialchars($product['product_name'] ?? 'Product') ?>"
                    style="white-space:nowrap">
                <i class="fas fa-shopping-bag"></i>
                <?= __('store.add_to_cart') ?>
            </button>
            <?php endif; ?>
        </div>
    </div>
</div>


<!-- ═══════════════════════════════════════════════════════════════
     PRODUCT PAGE INLINE STYLES
     ═══════════════════════════════════════════════════════════════ -->

<!-- ═══════════════════════════════════════════════════════════════
     PRODUCT PAGE JAVASCRIPT
     ═══════════════════════════════════════════════════════════════ -->
<script type="text/javascript">
$(document).ready(function() {

    // ── Image Gallery ────────────────────────────────────────────
    $(document).on('click', '#s26-thumbs img', function() {
        var $this = $(this);
        $('#s26-thumbs img').removeClass('active');
        $this.addClass('active');

        var type = $this.data('type');
        var $mainWrap = $('#s26-main-image-wrap');

        if (type === 'video') {
            var videoUrl = $this.data('video');
            $mainWrap.html('<iframe class="s26-video-frame" src="' + videoUrl + '" frameborder="0" allow="accelerometer; autoplay; encrypted-media; gyroscope; picture-in-picture" allowfullscreen style="width:100%;height:100%;min-height:400px;border-radius:var(--s26-radius-lg);"></iframe>');
        } else {
            var fullSrc = $this.data('full');
            $mainWrap.html('<img src="' + fullSrc + '" alt="Product" id="s26-main-image" onerror="this.src=\'<?= base_url('assets/store/default/img/no-image.png') ?>\';">');
        }
    });

    // ── Quantity Controls ────────────────────────────────────────
    $(document).on('click', '.s26-quantity-selector .add', function() {
        var $inp = $(this).siblings('input');
        if (parseInt($inp.val()) < 350) $inp.val(parseInt($inp.val()) + 1);
    });
    $(document).on('click', '.s26-quantity-selector .sub', function() {
        var $inp = $(this).siblings('input');
        if (parseInt($inp.val()) > 1) $inp.val(parseInt($inp.val()) - 1);
    });

    // ── Variation Selection ──────────────────────────────────────
    $(document).on('click', '.s26-variation-options span', function() {
        $(this).parent().find('.active').removeClass('active');
        $(this).addClass('active');
        $('.btn-cart').removeAttr('data-original-title');
        if (typeof hideTooltip === 'function') hideTooltip();
        display_price_changes();
    });

    // ── Fix DOM if description HTML broke tab structure ─────────
    (function() {
        var tabContent = document.getElementById('s26ProductTabContent');
        var reviewsPane = document.getElementById('s26-reviews-pane');
        if (tabContent && reviewsPane && reviewsPane.parentNode !== tabContent) {
            tabContent.appendChild(reviewsPane);
        }
    })();

    // ── Manual Tab Switching (bypass Bootstrap Tab API) ──────────
    $('#s26ProductTabs button[data-bs-toggle="tab"]').on('click', function(e) {
        e.preventDefault();
        e.stopPropagation();
        var target = $(this).attr('data-bs-target');
        // Deactivate all tab buttons
        $('#s26ProductTabs .nav-link').removeClass('active').attr('aria-selected', 'false');
        // Activate clicked tab button
        $(this).addClass('active').attr('aria-selected', 'true');
        // Hide all panes
        $('#s26ProductTabContent > .tab-pane').removeClass('show active');
        // Show target pane
        $(target).addClass('show active');
    });

    // ── Tab switching via review link (in product header) ────────
    $(document).on('click', '.s26-pdp-review-link', function(e) {
        e.preventDefault();
        var $btn = $('#s26-reviews-tab');
        if ($btn.length) {
            $btn.trigger('click');
            $btn[0].scrollIntoView({ behavior: 'smooth', block: 'start' });
        }
    });

    // ── Wishlist Toggle ──────────────────────────────────────────
    $(document).on('click', '#btn-add-to-wishlist', function() {
        <?php if (isset($login_usr) && $login_usr == false): ?>
            window.location.replace('<?= base_url('store/login') ?>');
        <?php else: ?>
            $(this).toggleClass('w-listed');
            $.ajax({
                url: '<?= base_url('Store/toggle_wishlist') ?>',
                type: 'POST',
                dataType: 'json',
                data: { product_id: <?= $product['product_id'] ?> },
                success: function(json) { }
            });
        <?php endif; ?>
    });

    // ── Star Rating Widget ───────────────────────────────────────
    if ($('.give-rating').length) {
        $('.give-rating').starRating({
            initialRating: 0,
            starSize: 24,
            readOnly: false,
            disableAfterRate: false,
            callback: function(currentRating, $el) {
                $('#rating_star').val(currentRating);
            }
        });
    }

    // ── Coupon Apply ─────────────────────────────────────────────
    $(document).on('click', '.btn-apply-coupon', function() {
        var coupon_code = $(".s26-coupon-input-group .coupon-code").val();
        var product_id  = '<?= $product['product_id'] ?>';
        if (coupon_code != '' && coupon_code != null) {
            var $this = $(this);
            $.ajax({
                url: '<?= isset($add_coupon_url) ? $add_coupon_url : '' ?>',
                type: 'POST',
                dataType: 'json',
                data: { product_id: product_id, coupon_code: coupon_code },
                beforeSend: function() { $this.btn("loading"); },
                complete:   function() { $this.btn("reset"); },
                success: function(json) {
                    $(".coupon-msg").html('');
                    if (json['success']) {
                        $(".coupon-msg").html('<div class="alert alert-success" style="border-radius:var(--s26-radius-sm);font-size:13px;padding:10px 16px">' + json['success'] + '</div>');
                    }
                    if (json['error']) {
                        $(".coupon-msg").html('<div class="alert alert-danger" style="border-radius:var(--s26-radius-sm);font-size:13px;padding:10px 16px">' + json['error'] + '</div>');
                    }
                }
            });
        }
    });

    // ── Related Products Load ────────────────────────────────────
    load_Product(null, {
        product_id:  $('#product-category').data('product_id'),
        category_id: $('#product-category').data('category_id')
    });

    $(document).on('click', '.see-more-related', function() {
        load_Product(null, {
            next_page:   $(this).data('next_page'),
            product_id:  $('#product-category').data('product_id'),
            category_id: $('#product-category').data('category_id')
        });
    });

    // ── Sticky Bar on Scroll ─────────────────────────────────────
    var $stickyBar = $('#s26-sticky-bar');
    var $addToCart = $('.s26-add-to-cart');
    if ($stickyBar.length && $addToCart.length) {
        $(window).on('scroll', function() {
            var cartBottom = $addToCart.offset().top + $addToCart.outerHeight();
            if ($(window).scrollTop() > cartBottom) {
                $stickyBar.addClass('visible');
            } else {
                $stickyBar.removeClass('visible');
            }
        });
    }
});

// ── Process Rating (AJAX) ────────────────────────────────────────
function processRating() {
    var name        = ($('#name').length > 0) ? $('#name').val() : '';
    var email       = $('#post_email').val();
    var rating_star = $('#rating_star').val();
    var product_id  = $('#product_id').val();
    var user_id     = $('#user_id').val();
    var comment     = $('#comment').val();

    if (comment != '' && rating_star != 0) {
        $('#submit').prop('disabled', true);
        $.ajax({
            type: 'POST',
            url: '<?= base_url() ?>product/rating',
            data: 'product_id=' + product_id + '&user_id=' + user_id + '&comment=' + comment + '&name=' + name + '&email=' + email + '&number=' + rating_star,
            success: function(data) {
                window.location.reload();
                $('#submit').prop('disabled', false);
            }
        });
    } else {
        Swal.fire({
            icon: 'warning',
            title: '<?= __('store.please_write_some_comment') ?>',
            confirmButtonColor: 'var(--s26-primary)'
        });
    }
}

// ── Load Related Products ────────────────────────────────────────
function load_Product(search, postData) {
    postData = postData || {};
    var data = postData;
    data.search = search;
    data.request_page = 'product-details';
    var ajaxReq = 'ToCancelPrevReq';
    ajaxReq = $.ajax({
        url: '<?= base_url() ?>Store/load_Product',
        type: 'POST',
        dataType: 'JSON',
        data: data,
        beforeSend: function() {
            if (ajaxReq != 'ToCancelPrevReq' && ajaxReq.readyState < 4) ajaxReq.abort();
        },
        success: function(res) {
            if (res.related) {
                if (postData.next_page && postData.next_page > 1) {
                    $('.product-list-related').append(Mustache.render($('#product-list-template').html(), res.related));
                } else {
                    $('.product-list-related').html(Mustache.render($('#product-list-template').html(), res.related));
                }
                $('.see-more-related').data('next_page', res.related.next_page);
                if (res.related.is_last_page) {
                    $('.see-more-related').hide();
                } else {
                    $('.see-more-related').show();
                }
            }
        }
    });
}

// ── Display Price Changes (Variations) ───────────────────────────
function display_price_changes() {
    var variationSelectedPrice = 0;
    if ($('.variation-row .variations').length != 0) {
        $('.variation-row .variations').each(function() {
            var optionSpan = $(this).find('.active');
            variationSelectedPrice += optionSpan.length ? parseFloat(optionSpan.data('variation-price')) : 0;
        });
    }

    var currencyRatio        = '<?= str_replace(',', '', c_format(1, false)) ?>';
    var currency             = $('a[data-currency-symbol]').data('currency-symbol');
    var product_regular_price = $('.regular-price').attr('data-price');
    var product_sale_price    = $('.sale-price').attr('data-price');

    $.ajax({
        type: 'POST',
        url: '<?= base_url() ?>product/displayprice',
        data: 'currencyRatio=' + currencyRatio + '&currency=' + currency + '&variationSelectedPrice=' + variationSelectedPrice + '&product_regular_price=' + product_regular_price + '&product_sale_price=' + product_sale_price,
        success: function(response) {
            var obj = jQuery.parseJSON(response);
            $('.sale-price').text(obj.value1);
            $('.regular-price').text(obj.value2);
            $('.sale-price-sync').text(obj.value1);
            $('.regular-price-sync').text(obj.value2);
        }
    });
}

function copyAndApplyCoupon(code, elem) {
    if (navigator.clipboard && window.isSecureContext) {
        navigator.clipboard.writeText(code);
    } else {
        var ta = document.createElement('textarea');
        ta.value = code;
        ta.style.position = 'fixed';
        ta.style.opacity = '0';
        document.body.appendChild(ta);
        ta.select();
        document.execCommand('copy');
        document.body.removeChild(ta);
    }
    var $hint = $(elem).find('.tap-copy-hint');
    var origText = $hint.text();
    $hint.text('COPIED!');
    setTimeout(function() { $hint.text(origText); }, 1800);
    $('.s26-coupon-input-group .coupon-code').val(code);
    $('.btn-apply-coupon').trigger('click');
}

function buyNowProductDetails() {
    var quantity = ($('input#product-quantity').length) ? $('input#product-quantity').val() : 1;
    var product_id = '<?= $product['product_id'] ?>';
    var variationNotSelected = [];
    var variationSelected = {};

    if ($('.variation-row .variations').length != 0) {
        $('.variation-row .variations').each(function() {
            var type = $(this).find('span:first-child').data('variation-type');
            var optionSpan = $(this).find('.active');
            if (optionSpan.length) {
                variationSelected['price'] = optionSpan.data('variation-price');
                if (type == 'colors') {
                    variationSelected[type] = optionSpan.data('variation-code') + '-' + optionSpan.data('variation-name');
                } else {
                    variationSelected[type] = optionSpan.data('variation-option');
                }
            } else {
                variationNotSelected.push(type);
            }
        });
    }

    if (variationNotSelected.length) {
        var warningMessage = '<?= __('store.please_select') ?>' + ' ' + variationNotSelected.join(', ');
        if (typeof setTooltip === 'function') {
            setTooltip(warningMessage + ' <?= __('store.before_add_to_cart') ?>');
        } else {
            alert(warningMessage);
        }
        return;
    }

    $.ajax({
        url: '<?= isset($add_tocart_url) ? $add_tocart_url : base_url("store/add_to_cart") ?>',
        type: 'POST',
        dataType: 'json',
        data: {
            quantity: quantity,
            product_id: product_id,
            variation: variationSelected
        },
        success: function(json) {
            if (json && json['location']) {
                window.location.href = '<?= base_url('store/checkout') ?>';
            } else if (json && json['error']) {
                alert(json['error']);
            }
        },
        error: function() {
            window.location.href = '<?= base_url('store/checkout') ?>';
        }
    });
}
</script>
