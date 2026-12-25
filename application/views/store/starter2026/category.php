<?php
$catCounts = $category_counts ?? [];
$allCount = (int)($all_products_count ?? 0);
$activeSlug = isset($category['slug']) ? $category['slug'] : '';
$initialSearch = $this->input->get('search', true) ?: '';
?>
<style>
.ny-shop-banner {
    background: linear-gradient(120deg, #f1f5f9 0%, #e2e8f0 50%, #f8fafc 100%);
    border-radius: 16px;
    padding: 26px 28px;
    margin: 18px 0 24px;
}
.ny-shop-cat-strip {
    display: flex;
    align-items: center;
    gap: 16px;
    overflow-x: auto;
    scrollbar-width: none;
    padding: 4px 2px;
}
.ny-shop-cat-strip::-webkit-scrollbar { display: none; }
.ny-shop-cat-pill {
    flex: 0 0 auto;
    text-align: center;
    text-decoration: none;
    color: #334155;
    width: 78px;
}
.ny-shop-cat-circle {
    width: 60px;
    height: 60px;
    border-radius: 50%;
    background: #fff;
    border: 2px solid #e2e8f0;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 6px;
    overflow: hidden;
    transition: all .15s ease;
}
.ny-shop-cat-pill.active .ny-shop-cat-circle,
.ny-shop-cat-pill:hover .ny-shop-cat-circle {
    border-color: #22a06b;
    box-shadow: 0 4px 12px rgba(34, 160, 107, 0.18);
}
.ny-shop-cat-circle img { width: 100%; height: 100%; object-fit: cover; }
.ny-shop-sidebar {
    background: #fff;
    border: 1px solid #bfdbfe;
    border-radius: 14px;
    padding: 20px;
}
.ny-shop-sidebar-title {
    font-size: 16px;
    font-weight: 700;
    color: #0f172a;
    margin-bottom: 12px;
    display: flex;
    align-items: center;
    justify-content: space-between;
}
.ny-cat-radio-row {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 6px 4px;
    text-decoration: none;
    color: #334155;
    font-size: 13.5px;
    border-radius: 8px;
}
.ny-cat-radio-row:hover,
.ny-cat-radio-row.active {
    background: #f0f9ff;
    color: #0369a1;
    font-weight: 600;
}
.ny-cat-radio-dot {
    width: 14px;
    height: 14px;
    border-radius: 50%;
    border: 2px solid #94a3b8;
    display: inline-block;
    flex-shrink: 0;
}
.ny-cat-radio-row.active .ny-cat-radio-dot {
    border-color: #0284c7;
    background: radial-gradient(circle, #0284c7 45%, transparent 50%);
}
</style>

<!-- Shop Top Banner + Circular Category Strip -->
<div class="container">
    <div class="ny-shop-banner">
        <div class="row align-items-center g-3">
            <div class="col-lg-3">
                <h2 class="fw-bold mb-1 text-dark"><?= isset($category['name']) ? htmlspecialchars($category['name']) : 'Shop' ?></h2>
                <nav class="small text-muted" aria-label="Breadcrumb">
                    <a href="<?= $home_link ?>" class="text-decoration-none text-muted"><?= __('store.home') ?? 'Home' ?></a>
                    <span class="mx-1">/</span>
                    <a href="<?= $base_url ?>category" class="text-decoration-none text-primary">Shop</a>
                    <?php if (isset($category['name'])): ?>
                        <span class="mx-1">/</span>
                        <span class="text-dark fw-semibold"><?= htmlspecialchars($category['name']) ?></span>
                    <?php endif; ?>
                </nav>
            </div>
            <div class="col-lg-9 d-flex align-items-center gap-2">
                <button type="button" class="btn btn-sm btn-light border rounded-circle flex-shrink-0 d-none d-md-inline-flex" onclick="document.getElementById('nyShopCatStrip').scrollBy({left:-220,behavior:'smooth'})"><i class="fas fa-chevron-left"></i></button>
                <div class="ny-shop-cat-strip flex-grow-1" id="nyShopCatStrip">
                    <a href="<?= $base_url ?>category" class="ny-shop-cat-pill <?= $activeSlug === '' ? 'active' : '' ?>">
                        <div class="ny-shop-cat-circle"><i class="fas fa-th-large text-success fs-5"></i></div>
                        <div class="small fw-semibold">All</div>
                    </a>
                    <?php if (!empty($category_tree)): foreach ($category_tree as $cat):
                        $cImg = !empty($cat['image'])
                            ? base_url('assets/images/product/upload/thumb/' . $cat['image'])
                            : base_url('assets/store/default/img/no-image.png');
                    ?>
                    <a href="<?= base_url('store/category/' . $cat['slug']) ?>" class="ny-shop-cat-pill <?= $activeSlug === $cat['slug'] ? 'active' : '' ?>">
                        <div class="ny-shop-cat-circle">
                            <img src="<?= $cImg ?>" alt="<?= htmlspecialchars($cat['name']) ?>" onerror="this.src='<?= base_url('assets/store/default/img/no-image.png') ?>';">
                        </div>
                        <div class="small text-truncate"><?= htmlspecialchars($cat['name']) ?></div>
                    </a>
                    <?php endforeach; endif; ?>
                </div>
                <button type="button" class="btn btn-sm btn-light border rounded-circle flex-shrink-0 d-none d-md-inline-flex" onclick="document.getElementById('nyShopCatStrip').scrollBy({left:220,behavior:'smooth'})"><i class="fas fa-chevron-right"></i></button>
            </div>
        </div>
    </div>
</div>

<!-- Main Shop Content -->
<section class="pb-5">
    <div class="container">
        <div class="row g-4">
            <!-- Left Filter Sidebar -->
            <div class="col-lg-3 d-none d-lg-block">
                <div class="ny-shop-sidebar" id="s26-sidebar">
                    <!-- Categories -->
                    <div class="mb-4">
                        <div class="ny-shop-sidebar-title">
                            <span>Categories</span>
                            <i class="fas fa-chevron-up small text-muted"></i>
                        </div>
                        <a href="<?= $base_url ?>category" class="ny-cat-radio-row <?= $activeSlug === '' ? 'active' : '' ?>">
                            <span class="ny-cat-radio-dot"></span>
                            <span>All <small class="text-muted">(<?= $allCount ?>)</small></span>
                        </a>
                        <?php if (!empty($category_tree)): foreach ($category_tree as $cat):
                            $cImg = !empty($cat['image'])
                                ? base_url('assets/images/product/upload/thumb/' . $cat['image'])
                                : base_url('assets/store/default/img/no-image.png');
                            $cnt = (int)($catCounts[$cat['id']] ?? 0);
                        ?>
                        <a href="<?= base_url('store/category/' . $cat['slug']) ?>" class="ny-cat-radio-row <?= $activeSlug === $cat['slug'] ? 'active' : '' ?>">
                            <span class="ny-cat-radio-dot"></span>
                            <img src="<?= $cImg ?>" alt="" class="rounded-circle flex-shrink-0" style="width:24px;height:24px;object-fit:cover;" onerror="this.src='<?= base_url('assets/store/default/img/no-image.png') ?>';">
                            <span class="text-truncate"><?= htmlspecialchars($cat['name']) ?> <small class="text-muted">(<?= $cnt ?>)</small></span>
                        </a>
                        <?php endforeach; endif; ?>
                    </div>

                    <hr class="my-3">

                    <!-- Price Range -->
                    <div class="mb-4">
                        <div class="ny-shop-sidebar-title">
                            <span><?= __('store.price') ?? 'Price' ?></span>
                            <i class="fas fa-chevron-up small text-muted"></i>
                        </div>
                        <div id="slider-range" class="my-3"></div>
                        <div class="small text-muted mb-2">
                            Price <strong id="slider-range-value1"></strong> &ndash; <strong id="slider-range-value2"></strong>
                        </div>
                        <a href="javascript:void(0);" id="filter-price-range" class="btn btn-sm btn-outline-primary w-100 rounded-3">
                            <i class="fas fa-filter me-1"></i> <?= __('store.filter') ?? 'Apply Filter' ?>
                        </a>
                        <input type="hidden" name="min-value" value="0">
                        <input type="hidden" name="max-value" value="10000">
                    </div>

                    <hr class="my-3">

                    <!-- Offer Status -->
                    <div class="mb-4">
                        <div class="ny-shop-sidebar-title">
                            <span>Offer Status</span>
                            <i class="fas fa-chevron-up small text-muted"></i>
                        </div>
                        <label class="d-flex align-items-center gap-2 small mb-2" style="cursor:pointer">
                            <input type="radio" name="offer-status" value="0" checked> All (Off Sale + On Sale)
                        </label>
                        <label class="d-flex align-items-center gap-2 small" style="cursor:pointer">
                            <input type="radio" name="offer-status" value="1"> On Sale
                        </label>
                    </div>

                    <hr class="my-3">

                    <!-- Ratings -->
                    <div>
                        <div class="ny-shop-sidebar-title">
                            <span>Ratings</span>
                            <i class="fas fa-chevron-up small text-muted"></i>
                        </div>
                        <label class="d-flex align-items-center gap-2 small mb-2" style="cursor:pointer">
                            <input type="radio" name="rating-filter" value="" id="clear-rating-filter" checked> All
                        </label>
                        <?php for ($r = 5; $r >= 1; $r--): ?>
                        <label class="d-flex align-items-center justify-content-between small mb-1" style="cursor:pointer">
                            <span class="d-flex align-items-center gap-2">
                                <input type="radio" name="rating-filter" value="<?= $r ?>">
                                <span>
                                    <?php for ($s = 1; $s <= 5; $s++): ?>
                                        <i class="<?= $s <= $r ? 'fas text-warning' : 'far text-muted' ?> fa-star"></i>
                                    <?php endfor; ?>
                                </span>
                            </span>
                            <span class="text-muted" style="font-size:11px;">And Up</span>
                        </label>
                        <?php endfor; ?>
                    </div>
                </div>
            </div>

            <!-- Right Product Grid -->
            <div class="col-lg-9">
                <!-- Toolbar: Search + Sort + Grid/List -->
                <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
                    <div class="d-flex flex-wrap align-items-center gap-2">
                        <button class="btn btn-outline-secondary btn-sm d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#s26FilterOffcanvas">
                            <i class="fas fa-sliders-h me-1"></i> <?= __('store.filters') ?? 'Filters' ?>
                        </button>
                        <input id="searchProduct" type="text" class="form-control form-control-sm" style="width:210px;height:38px;"
                               placeholder="Search Product" value="<?= htmlspecialchars($initialSearch) ?>">
                        <select id="sort-by" class="form-select form-select-sm" style="width:180px;height:38px;">
                            <option value="popular" selected>Sort By: Popular</option>
                            <option value="low-to-high">Price: Low to High</option>
                            <option value="high-to-low">Price: High to Low</option>
                            <option value="latest">Newest First</option>
                        </select>
                    </div>
                    <div class="d-flex align-items-center gap-3">
                        <span class="small text-muted">
                            Showing <strong id="show-count">0</strong> / <strong id="total-count">0</strong> results
                        </span>
                        <div class="btn-group btn-group-sm" role="group">
                            <button type="button" class="btn btn-primary active" id="nyGridViewBtn" title="Grid View"><i class="fas fa-th-large"></i></button>
                            <button type="button" class="btn btn-outline-secondary" id="nyListViewBtn" title="List View"><i class="fas fa-list"></i></button>
                        </div>
                    </div>
                </div>

                <!-- Product Grid -->
                <div class="row g-3 product-list"></div>

                <!-- Load More -->
                <div class="text-center mt-4">
                    <a href="javascript:void(0);" class="btn btn-outline-primary rounded-pill px-4 see-more" data-next_page="1" style="display:none">
                        <i class="fas fa-sync-alt me-1"></i> <?= __('store.show_more') ?? 'Show More' ?>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Mobile Filter Offcanvas -->
<div class="offcanvas offcanvas-start d-lg-none" tabindex="-1" id="s26FilterOffcanvas">
    <div class="offcanvas-header border-bottom">
        <h5 class="fw-bold mb-0"><i class="fas fa-sliders-h me-2"></i><?= __('store.filters') ?? 'Filters' ?></h5>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body" id="s26-filter-mobile-body"></div>
</div>

<?php include APPPATH . 'views/store/starter2026/product-list-template.php'; ?>

<script type="text/javascript">
$(document).ready(function() {
    var sidebarHtml = $('#s26-sidebar').html();
    if (sidebarHtml) {
        $('#s26-filter-mobile-body').html(sidebarHtml);
    }

    load_Product($('#searchProduct').val(), {
        category_slug : '<?= addslashes($activeSlug) ?>',
    });

    $(document).on('click', '.see-more', function() {
        load_Product($('#searchProduct').val(), {
            next_page: $(this).data('next_page'),
            category_slug: '<?= addslashes($activeSlug) ?>',
        });
    });

    $('#searchProduct').keyup(function() {
        load_Product($(this).val());
    });

    $(document).on('change', '#sort-by, input[name="offer-status"]', function() {
        load_Product($('#searchProduct').val());
    });

    $(document).on('click', '#filter-price-range', function() {
        load_Product($('#searchProduct').val());
    });

    $(document).on('change', 'input[name="rating-filter"]', function() {
        load_Product($('#searchProduct').val());
    });

    $('#nyGridViewBtn').on('click', function() {
        $(this).addClass('btn-primary active').removeClass('btn-outline-secondary');
        $('#nyListViewBtn').removeClass('btn-primary active').addClass('btn-outline-secondary');
        $('.product-list').removeClass('ny-list-mode');
    });
    $('#nyListViewBtn').on('click', function() {
        $(this).addClass('btn-primary active').removeClass('btn-outline-secondary');
        $('#nyGridViewBtn').removeClass('btn-primary active').addClass('btn-outline-secondary');
        $('.product-list').addClass('ny-list-mode');
    });
});

function load_Product(search, postData) {
    postData = postData || {};
    var data = postData;
    if (typeof data.category_slug === 'undefined') {
        data.category_slug = '<?= addslashes($activeSlug) ?>';
    }
    data.search = search;
    data.order_by = $('#sort-by').val();
    data.min_price = $('input[name="min-value"]').val();
    data.max_price = $('input[name="max-value"]').val();
    data.on_sale = $('input[name="offer-status"]:checked').val() || 0;

    var ratingVal = $('input[name="rating-filter"]:checked').val();
    if (ratingVal) {
        data.product_avg_rating = ratingVal;
    }

    data.request_page = 'category';
    data.limit = 16;

    $.ajax({
        url: "<?= base_url() ?>" + 'Store/load_Product',
        type: 'POST',
        dataType: 'JSON',
        data: data,
        success: function(res) {
            if (res.category) {
                if (postData.next_page && postData.next_page > 1) {
                    $('.product-list').append(Mustache.render($('#product-list-template').html(), res.category));
                } else {
                    $('.product-list').html(Mustache.render($('#product-list-template').html(), res.category));
                }

                $('.see-more').data('next_page', res.category.next_page);
                if (res.category.is_last_page) {
                    $('.see-more').hide();
                } else {
                    $('.see-more').show();
                }

                if (typeof res.category.total_count !== 'undefined') {
                    $('#total-count').text(res.category.total_count);
                }

                if (postData.next_page && postData.next_page > 1) {
                    $('#show-count').text(parseInt($('#show-count').text(), 10) + res.category.count);
                } else {
                    $('#show-count').text(res.category.count);
                }
            }
        }
    });
}

$(function() {
    var rangeSlider = document.getElementById('slider-range');
    if (rangeSlider && typeof wNumb !== 'undefined' && typeof noUiSlider !== 'undefined') {
        var currencySymbol = $('a[data-currency-symbol]').data('currency-symbol') || '₹';
        var moneyFormat = wNumb({
            decimals: 0,
            thousand: ',',
            prefix: currencySymbol,
            edit: function(value) {
                return value == (currencySymbol + "10,000") ? (currencySymbol + "10,000 +") : value;
            }
        });

        noUiSlider.create(rangeSlider, {
            start: [0, 10000],
            step: 50,
            range: { 'min': [0], 'max': [10000] },
            format: moneyFormat,
            connect: true
        });

        rangeSlider.noUiSlider.on('update', function(values) {
            document.getElementById('slider-range-value1').innerHTML = values[0];
            document.getElementById('slider-range-value2').innerHTML = values[1];
            var rawValues = rangeSlider.noUiSlider.get(true);
            var minVal = Math.round(parseFloat(rawValues[0]));
            var maxVal = Math.round(parseFloat(rawValues[1]));
            $('input[name="min-value"]').val(isNaN(minVal) ? 0 : minVal);
            $('input[name="max-value"]').val(isNaN(maxVal) ? 10000 : maxVal);
        });
    }
});
</script>
