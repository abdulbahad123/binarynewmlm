<?php
/**
 * Starter 2026 — Mustache Product Card Template (client-side partial)
 *
 * @contract  Store API v1 — fragment: product_card_template
 * @note      This is a Mustache.js client-side template rendered by JavaScript.
 *            It is NOT a PHP view — the PHP wrapper just outputs the raw Mustache HTML.
 *            Variable names are Mustache tokens populated by the AJAX fragment endpoint.
 *
 * AJAX ENDPOINT  POST store/load_Product
 *
 * MUSTACHE TOKENS (populated by AJAX response)
 *   {{product_details_href}}         string  URL to product detail page
 *   {{product_image_src}}            string  URL of product featured image
 *   {{product_name}}                 string  Product name
 *   {{product_price}}                string  Formatted price with currency
 *   {{product_avg_rating_stars}}     string  Pre-rendered star HTML
 *   {{product_short_description}}    string  Short description (HTML stripped)
 *   {{country_code}}                 string  Seller country ISO code
 *   {{country_flag_src}}             string  URL of country flag image
 *   {{country_name}}                 string  Seller country name
 *   {{state_name}}                   string  Seller state/region name
 */
?>

<script id="product-list-template" type="text/template">
{{^products}}
{{^show_dummy}}
<div class="col-12">
    <div class="s26-empty-state" style="padding:60px 20px">
        <div class="s26-empty-state__icon" style="width:64px;height:64px;margin:0 auto 16px;background:var(--s26-light,#f1f5f9);border-radius:50%;display:flex;align-items:center;justify-content:center">
            <i class="fas fa-box-open" style="font-size:24px;color:var(--s26-text-muted,#94a3b8)"></i>
        </div>
        <p style="font-size:15px;color:var(--s26-text-muted,#94a3b8);font-weight:600;margin:0"><?= __('store.loading') ?? 'Loading...' ?></p>
    </div>
</div>
{{/show_dummy}}
{{#show_dummy}}
<div class="col-12">
    <div class="s26-empty-state" style="padding:60px 20px">
        <div class="s26-empty-state__icon" style="width:64px;height:64px;margin:0 auto 16px;background:var(--s26-danger-light,#fef2f2);border-radius:50%;display:flex;align-items:center;justify-content:center">
            <i class="fas fa-search" style="font-size:24px;color:var(--s26-danger,#ef4444)"></i>
        </div>
        <h3 style="font-size:18px;font-weight:800;color:var(--s26-dark,#0f172a);margin-bottom:6px"><?= __('store.no_products_available') ?? 'No products found' ?></h3>
        <p style="font-size:14px;color:var(--s26-text-muted,#94a3b8);margin:0"><?= __('store.try_different_search') ?? 'Try adjusting your search or filter criteria.' ?></p>
    </div>
</div>
{{/show_dummy}}
{{/products}}

{{#products}}
<div class="col-6 col-md-4 col-lg-3 s26-reveal visible">
    <div class="card border rounded-3 h-100 p-3 text-center shadow-sm-hover" style="border-color:#e5e7eb!important;">
        <a href="{{product_details_href}}" class="d-flex align-items-center justify-content-center mb-3" style="height:155px;overflow:hidden;">
            <img src="{{product_image_src}}"
                 alt="{{product_name}}"
                 loading="lazy"
                 style="max-height:100%;max-width:100%;object-fit:contain;"
                 onerror="this.src='<?= base_url('assets/store/default/img/no-image.png') ?>'">
        </a>
        <a href="{{product_details_href}}" class="fw-bold text-primary text-decoration-none mb-1" style="font-size:14px;display:-webkit-box;-webkit-line-clamp:1;-webkit-box-orient:vertical;overflow:hidden;">{{product_name}}</a>
        <div class="small mb-1">{{{product_avg_rating_stars}}}</div>
        <div class="fw-bold text-primary mb-3" style="font-size:15px;">{{product_price}}</div>
        <div class="d-flex justify-content-center gap-2 mt-auto">
            <button type="button" class="btn btn-sm btn-light border text-primary rounded-2 px-2 ny-hover-cart-btn" data-product_id="{{product_id}}" title="Add to Cart"><i class="fas fa-shopping-cart"></i></button>
            <button type="button" class="btn btn-sm btn-light border text-primary rounded-2 px-2 ny-quick-view-btn" data-product_id="{{product_id}}" title="Quick View"><i class="fas fa-eye"></i></button>
            <button type="button" class="btn btn-sm btn-light border text-primary rounded-2 px-2 ny-wishlist-btn" data-product_id="{{product_id}}" title="Wishlist"><i class="far fa-heart"></i></button>
        </div>
    </div>
</div>
{{/products}}
</script>

<script type="text/javascript">
// Reinitialize reveal animations for new elements
if (typeof IntersectionObserver !== 'undefined') {
    var productObserver = new IntersectionObserver(function(entries) {
        entries.forEach(function(entry) {
            if (entry.isIntersecting) {
                entry.target.classList.add('visible');
                productObserver.unobserve(entry.target);
            }
        });
    }, { threshold: 0.1 });

    $(document).on('DOMNodeInserted', '.s26-reveal:not(.visible)', function(){
        productObserver.observe(this);
    });
}
</script>
