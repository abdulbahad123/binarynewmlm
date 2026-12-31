<?php
/**
 * Starter 2026 — Main Theme Layout
 *
 * @contract  Store API v1 — global layout wrapper (wraps ALL store pages)
 *
 * ALL GLOBALS are available (injected by Storeapp::view()):
 *   $store_setting   array   All store settings (name, logo, theme, colors, fonts, etc.)
 *   $SiteSetting     array   Global site settings (cookie consent, custom fonts, etc.)
 *   $client          array   Logged-in customer session (empty if guest)
 *   $home_link       string  URL of the store homepage
 *   $base_url        string  Full site base URL
 *   $store_currency  string  Active currency code
 *   $LanguageHtml    string  Rendered language switcher HTML
 *   $CurrencyHtml    string  Rendered currency switcher HTML
 *   $category_tree   array   Full nested category tree for navigation
 *   $googlerecaptcha array   reCAPTCHA settings
 *   $add_tocart_url  string  POST URL for add-to-cart action
 *
 * LAYOUT-SPECIFIC VARIABLES
 *   $page   string  Current page identifier (home|category|product|cart|checkout|profile|...)
 *   $title  string  <title> tag value (if set by the controller)
 *
 * LAYOUT-SPECIFIC VARIABLES (injected alongside globals by Storeapp::view())
 *   $content                string  The rendered inner page HTML (set by Storeapp). Use: <?php $this->load->view($content, $data); ?> or echo $content_view.
 *   $page                   string  Current page identifier (home|category|product|cart|checkout|profile|...)
 *   $meta_title             string  Value for the <title> tag (falls back to $store_setting['name'])
 *   $meta_description       string  Meta description for SEO
 *   $meta_image             string  OG image URL for social sharing
 *   $canonical_url          string  Canonical URL for the current page
 *   $settings               array   Store settings alias (same as $store_setting, used in footer)
 *   $user_id                int     Affiliate user ID (used in canonical URL / tracking JS)
 *   $affiliate_localstorage_init  string  JS snippet to init affiliate tracking in localStorage
 *   $page_custom_script     string  Optional custom JS snippet injected at end of <body>
 *   $is_logged              array|false  Alias of $client — logged-in user (set from session check in layout)
 *
 * NOTE  The layout echoes page content via the variable $content (not $content_view).
 *       $title is never used — page title comes from $meta_title + $store_setting['name'].
 */
// Settings come from Storeapp::view() — SiteSetting[] has all 'site' type rows
$cart_store_side_font  = $SiteSetting['cart_store_side_font']  ?? '';
$cookies_consent       = $SiteSetting['cookies_consent']       ?? '0';
$cookies_consent_mesag = $SiteSetting['cookies_consent_mesag'] ?? '';

// Session & login (use Storeapp-injected variables)
$client    = $client ?? [];
$user      = $user   ?? [];
$is_logged = (isset($client['id']) && $client['id'] > 0) || isset($is_logged) && $is_logged;

// RTL support
$is_rtl = (isset($store_setting['store_direction']) && $store_setting['store_direction'] == 'rtl');

// $category_tree is always set by Storeapp::view() fallback — no DB call needed here

// Logo helpers
$_site_logo_setting = $this->Product_model->getSettings('site');
if (!empty($store_setting['logo'])) {
    $logo = base_url('assets/images/site/' . $store_setting['logo']);
} elseif (!empty($_site_logo_setting['front-side-themes-logo'])) {
    $logo = base_url('assets/images/site/' . $_site_logo_setting['front-side-themes-logo']);
} elseif (!empty($_site_logo_setting['admin-side-logo'])) {
    $logo = base_url('assets/images/site/' . $_site_logo_setting['admin-side-logo']);
} else {
    $logo = base_url('assets/images/nooryak_networkloog.png');
}

$storelogoheight    = 36;
$storelogowidthstr  = '';
if (!empty($store_setting['store_custom_logo_size']) && $store_setting['store_custom_logo_size'] != 0) {
    $storelogoheight   = $store_setting['store_logo_custom_height'];
    $storelogowidthstr = 'width="' . $store_setting['store_logo_custom_width'] . '"';
}

// Store font
$font_family = !empty($cart_store_side_font)
    ? $cart_store_side_font
    : "'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif";

// Notification bar items — mirrors the default theme: the bar is ALWAYS visible.
// Custom messages are shown when the admin has configured them (notification_enabled = 1);
// otherwise a built-in welcome fallback is used so the store never looks empty.
$notification_items = [];
if (!empty($store_setting['notification'])) {
    $decoded = json_decode($store_setting['notification'], true);
    if (is_array($decoded)) {
        $notification_items = array_filter($decoded, function($v) {
            return !empty(trim($v));
        });
        $notification_items = array_values($notification_items);
    }
}
// Fallback — always show a welcome message when no custom messages are configured
if (empty($notification_items)) {
    $store_name = !empty($store_setting['name']) ? htmlspecialchars($store_setting['name']) : 'our store';
    $fallback   = __('store.demo_notif_welcome');
    $notification_items = [
        !empty($fallback) ? $fallback : ('🎉 Welcome to ' . $store_name . '! Free shipping on orders over ₹999.'),
    ];
}

// Canonical URL
$actual_link = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http')
    . '://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
?>
<!DOCTYPE html>
<html lang="<?= $store_setting['store_language'] ?? 'en' ?>" <?= $is_rtl ? 'dir="rtl"' : '' ?>>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
    <meta name="author" content="">

    <!-- Open Graph / SEO -->
    <meta property="og:url" content="<?= htmlspecialchars($actual_link) ?>">
    <?php if (isset($meta_title)): ?>
        <meta property="og:title" content="<?= htmlspecialchars($meta_title) ?>">
    <?php endif; ?>
    <?php if (isset($meta_description)): ?>
        <meta name="description" content="<?= htmlspecialchars($meta_description) ?>">
        <meta property="og:description" content="<?= htmlspecialchars($meta_description) ?>">
    <?php endif; ?>
    <?php if (isset($meta_image)): ?>
        <meta property="og:image" content="<?= $meta_image ?>">
    <?php endif; ?>
    <meta name="twitter:card" content="summary_large_image">

    <!-- Favicon -->
    <?php if (!empty($store_setting['favicon'])): ?>
        <link rel="icon" href="<?= base_url('assets/images/site/' . $store_setting['favicon']) ?>" type="image/*" sizes="16x16">
    <?php endif; ?>

    <!-- Canonical -->
    <?php
    if (isset($product) && isset($product['product_slug']) && isset($user_id)) {
        $canonical_url = base_url('store/' . base64_encode((int)$user_id) . '/product/' . $product['product_slug']);
        echo '<link rel="canonical" href="' . $canonical_url . '">';
    } elseif (isset($canonical_url) && !empty($canonical_url)) {
        echo '<link rel="canonical" href="' . $canonical_url . '">';
    } else {
        echo '<link rel="canonical" href="' . $actual_link . '">';
    }
    ?>

    <title><?= htmlspecialchars($store_setting['name'] ?? '') ?><?= isset($meta_title) ? ' - ' . htmlspecialchars($meta_title) : '' ?></title>

    <!-- ═══════════ CSS ═══════════ -->
    <link rel="stylesheet" href="<?= base_url('assets/template/css/bootstrap.min.css') ?>?v=<?= av() ?>">
    <link rel="stylesheet" href="<?= base_url('assets/store/shared/fonts/fonts.css') ?>?v=<?= av() ?>">
    <link rel="stylesheet" href="<?= base_url('assets/store/shared/css/placeholder-loading.css') ?>?v=<?= av() ?>">
    <link rel="stylesheet" href="<?= base_url('assets/template/css/sweetalert2.min.css') ?>?v=<?= av() ?>">
    <link rel="stylesheet" href="<?= base_url('assets/store/shared/css/nouislider.css') ?>?v=<?= av() ?>">
    <link rel="stylesheet" href="<?= base_url('assets/template/css/bootstrap-icons.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/store/shared/fontawesome/css/all.min.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/store/default/slick/slick.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/store/default/slick/slick-theme.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/store/starter2026/css/theme.css') ?>?v=<?= @filemtime(FCPATH . 'assets/store/starter2026/css/theme.css') ?: 'ny2026' ?>">

    <!-- RTL -->
    <?php if ($is_rtl): ?>
        <link rel="stylesheet" href="<?= base_url('assets/store/default/css/rtl.css') ?>?v=<?= av() ?>">
    <?php endif; ?>

    <!-- ═══════════ JS (Head) ═══════════ -->
    <script src="<?= base_url('assets/store/shared/js/jquery.min.js') ?>"></script>
    <script src="<?= base_url('assets/template/js/bootstrap.bundle.min.js') ?>?v=<?= av() ?>"></script>
    <script src="<?= base_url('assets/plugins/store/jquery.star-rating-svg.js') ?>"></script>
    <script src="<?= base_url('assets/store/shared/js/nouislider.min.js') ?>"></script>
    <script src="<?= base_url('assets/template/js/sweetalert2.all.min.js') ?>?v=<?= av() ?>"></script>
    <script src="<?= base_url('assets/plugins/mustache.js') ?>"></script>
    <script src="<?= base_url('assets/store/default/slick/slick.min.js') ?>"></script>

    <!-- Google Analytics (external allowed) -->
    <?php if (!empty($store_setting['google_analytics'])): ?>
    <script type="text/javascript">
    <?= $store_setting['google_analytics']; ?>
    </script>
    <?php endif; ?>

    <!-- Custom per_task scripts (CSS/HTML/JS) in head -->
    <?php
    if (isset($store_setting['per_task']) && !empty($store_setting['per_task'])) {
        $per_tasks = json_decode($store_setting['per_task'], true);
        if (!empty($per_tasks)) {
            foreach ($per_tasks as $per_task) {
                $per_task_clean = trim($per_task);
                if (strpos($per_task_clean, '<style') !== false || strpos($per_task_clean, '</style>') !== false) {
                    echo $per_task_clean;
                } elseif (strpos($per_task_clean, '<') !== false && strpos($per_task_clean, '<script') === false) {
                    echo $per_task_clean;
                } elseif (strpos($per_task_clean, '<script') !== false) {
                    echo $per_task_clean;
                } else {
                    $per_task_js = preg_replace('/<script[^>]*>/', '', $per_task_clean);
                    $per_task_js = preg_replace('/<\/script>/', '', $per_task_js);
                    ?>
                    <script type="text/javascript">
                    try { <?= $per_task_js; ?> } catch(e) { console.log('Script error:', e); }
                    </script>
                    <?php
                }
            }
        }
    }
    ?>

    <!-- Global script -->
    <?php
    if (isset($SiteSetting['global_script_status'])) {
        $global_script_status = (array)json_decode($SiteSetting['global_script_status'], 1);
        if (in_array('store', $global_script_status)) {
            echo $SiteSetting['global_script'];
        }
    }
    ?>

    <!-- Restore $ after per_task / global_script may have called jQuery.noConflict() -->
    <script>if(typeof jQuery!=='undefined'&&typeof $==='undefined'){window.$=jQuery;}</script>

    <!-- jQuery btn plugin & formDataFilter -->
    <script type="text/javascript">
        (function($) {
            $.fn.btn = function(action) {
                var self = $(this);
                if (action == 'loading') {
                    if ($(self).attr("disabled") == "disabled") {}
                    $(self).attr("disabled", "disabled");
                    $(self).attr('data-btn-text', $(self).html());
                    $(self).html('<div class="spinner-border spinner-border-sm"></div>&nbsp;' + $(self).text());
                }
                if (action == 'reset') {
                    $(self).html($(self).attr('data-btn-text'));
                    $(self).removeAttr("disabled");
                }
            }
        })(jQuery);

        var formDataFilter = function(formData) {
            if (!(window.FormData && formData instanceof window.FormData)) return formData;
            if (!formData.keys) return formData;
            var newFormData = new window.FormData();
            Array.from(formData.entries()).forEach(function(entry) {
                var value = entry[1];
                if (value instanceof window.File && value.name === '' && value.size === 0) {
                    newFormData.append(entry[0], new window.Blob([]), '');
                } else {
                    newFormData.append(entry[0], value);
                }
            });
            return newFormData;
        }
    </script>

    <style>:root{--s26-font:<?= $font_family ?>}</style>
<?= render_js_error_reporter() ?>
</head>

<body style="font-family: <?= $font_family ?> !important;">

    <!-- FB Messenger -->
    <?php
    if (isset($SiteSetting['fbmessager_status'])) {
        $fbmessager_status = (array)json_decode($SiteSetting['fbmessager_status'], 1);
        if (in_array('store', $fbmessager_status)) {
            echo $SiteSetting['fbmessager_script'];
        }
    }
    if (function_exists('show_messenger_button') && isset($SiteSetting)) {
        show_messenger_button($SiteSetting, 'store');
    }
    ?>

    <!-- ═══════════════════════════════════════════════════════════
         ANNOUNCEMENT BAR
         ═══════════════════════════════════════════════════════════ -->
    <?php if (!empty($notification_items)): ?>
    <div class="s26-announcement-bar" id="s26-announcement">
        <div class="container">
            <div class="d-flex align-items-center justify-content-center gap-2">
                <i class="fas fa-bullhorn" style="font-size:12px;opacity:0.8"></i>
                <span class="s26-announcement-text"><?= $notification_items[0]; ?></span>
            </div>
        </div>
        <button type="button" class="s26-announcement-close" onclick="document.getElementById('s26-announcement').style.display='none'" aria-label="Close">
            <i class="fas fa-times"></i>
        </button>
    </div>
    <?php endif; ?>

    <?php
    $sf = [];
    if (!empty($store_setting['storefront_sections'])) {
        $sf = is_array($store_setting['storefront_sections'])
            ? $store_setting['storefront_sections']
            : (json_decode($store_setting['storefront_sections'], true) ?: []);
    }
    $tickerEnabled = ($sf['ticker_enabled'] ?? '1') !== '0';
    $tickerItemsRaw = !empty($sf['ticker_items'])
        ? $sf['ticker_items']
        : '20% Offer, Best Sellers, New Arrivals, Free Delivery Over ₹999, Top Deals, Special Discounts';
    $tickerItems = array_values(array_filter(array_map('trim', explode(',', $tickerItemsRaw))));
    ?>
    <?php if ($tickerEnabled && !empty($tickerItems)): ?>
    <div class="ny-ticker-bar">
        <div class="ny-ticker-track">
            <?php for ($rep = 0; $rep < 3; $rep++): ?>
                <?php foreach ($tickerItems as $ti): ?>
                    <a href="<?= $base_url ?>category" class="ny-ticker-item"><?= htmlspecialchars($ti) ?></a>
                <?php endforeach; ?>
            <?php endfor; ?>
        </div>
    </div>
    <?php endif; ?>

    <!-- ═══════════════════════════════════════════════════════════
         HEADER — Clean Marketplace Header (Reference Layout)
         ═══════════════════════════════════════════════════════════ -->
    <style>
    .ny-ticker-bar {
        background: #f97316;
        color: #fff;
        font-size: 13px;
        font-weight: 600;
        overflow: hidden;
        white-space: nowrap;
        padding: 7px 0;
    }
    .ny-ticker-track {
        display: inline-flex;
        gap: 44px;
        animation: nyTickerScroll 28s linear infinite;
        padding-left: 24px;
    }
    .ny-ticker-bar:hover .ny-ticker-track { animation-play-state: paused; }
    .ny-ticker-item {
        color: #fff !important;
        text-decoration: none;
        letter-spacing: 0.2px;
    }
    @keyframes nyTickerScroll {
        0%   { transform: translateX(0); }
        100% { transform: translateX(-33.33%); }
    }
    .ny-header-search {
        display: flex;
        align-items: center;
        border: 1px solid #d1d5db;
        border-radius: 10px;
        background: #fff;
        height: 44px;
        max-width: 410px;
        width: 100%;
        position: relative;
    }
    .ny-header-search select {
        border: 0;
        background: transparent;
        font-size: 13px;
        font-weight: 600;
        color: #1e293b;
        padding: 0 10px 0 14px;
        outline: none;
        max-width: 130px;
        border-right: 1px solid #e2e8f0;
        height: 24px;
    }
    .ny-header-search input {
        border: 0 !important;
        box-shadow: none !important;
        background: transparent !important;
        font-size: 13px;
        padding: 0 12px !important;
        flex: 1;
        min-width: 0;
    }
    .ny-header-search .ny-search-btn {
        border: 0;
        background: transparent;
        color: #475569;
        padding: 0 14px;
        cursor: pointer;
    }
    .s26-nav-link { font-weight: 600; font-size: 14.5px; color: #1e293b !important; }
    .s26-nav-link.active { color: #22a06b !important; }
    .s26-footer { background: #0b0f19 !important; color: #e2e8f0 !important; border-top: 1px solid #1e293b; padding: 54px 0 28px !important; }
    .s26-footer h6 { color: #ffffff !important; font-weight: 700 !important; font-size: 16px !important; margin-bottom: 16px !important; }
    .s26-footer ul li, .s26-footer ul li span, .s26-footer p, .s26-footer small { color: #cbd5e1 !important; }
    .s26-footer ul li a { color: #e2e8f0 !important; font-size: 14px !important; }
    .s26-footer ul li a:hover { color: #fb923c !important; }
    .s26-footer .text-dark, .s26-footer .text-muted { color: #e2e8f0 !important; }
    .s26-footer-bottom { border-top: 1px solid #1e293b; padding-top: 20px; margin-top: 28px; color: #cbd5e1 !important; }
    .s26-footer-copy { color: #cbd5e1 !important; }
    .s26-mobile-nav {
        background: #0b0f19 !important;
        border-top: 1px solid #1e293b !important;
    }
    .s26-mobile-nav a,
    .s26-mobile-nav a i,
    .s26-mobile-nav a span {
        color: #ffffff !important;
    }
    .s26-mobile-nav a.active,
    .s26-mobile-nav a.active i,
    .s26-mobile-nav a.active span {
        color: #fb923c !important;
    }
    html, body {
        overflow-x: hidden !important;
        max-width: 100% !important;
    }
    img, video, iframe {
        max-width: 100%;
    }
    .s26-main, main, section {
        max-width: 100%;
        overflow-x: clip;
    }
    @media (max-width: 991.98px) {
        body {
            padding-bottom: 66px;
        }
        .s26-announcement-bar {
            font-size: 12px !important;
            padding: 6px 32px 6px 12px !important;
        }
    }
    @media (max-width: 575.98px) {
        .s26-breadcrumb {
            font-size: 12px;
            flex-wrap: wrap;
            gap: 4px;
            padding: 10px 0;
        }
        .s26-checkout-card,
        .s26-cart-summary,
        .s26-profile-card,
        .s26-auth-card,
        .s26-contact-form-card {
            padding: 16px !important;
        }
        .s26-coupon-input-group {
            max-width: 100%;
            flex-wrap: nowrap;
        }
        .s26-coupon-input-group input {
            min-width: 0;
            flex: 1;
        }
    }
    </style>

    <header class="s26-header bg-white border-bottom" id="s26Header">
        <div class="container">
            <div class="d-flex align-items-center justify-content-between gap-3 w-100" style="height:76px">

                <!-- Logo -->
                <a class="s26-logo flex-shrink-0" href="<?= $home_link ?>">
                    <img alt="<?= htmlspecialchars($store_setting['name'] ?? 'Nooryak Network') ?>"
                         src="<?= $logo ?>"
                         onerror="this.src='<?= base_url('assets/images/nooryak_networkloog.png') ?>';"
                         height="48"
                         style="width:auto;max-height:50px;object-fit:contain;"
                    >
                </a>

                <!-- Center Search with Category Selector -->
                <form action="<?= $base_url ?>category" method="get" class="ny-header-search d-none d-md-flex" id="nyHeaderSearchForm">
                    <select id="nyHeaderCatSelect" aria-label="Category">
                        <option value=""><?= __('store.all_categories') ?? 'All Category' ?></option>
                        <?php if (!empty($category_tree)): foreach ($category_tree as $cat): ?>
                            <option value="<?= htmlspecialchars($cat['slug']) ?>"><?= htmlspecialchars($cat['name']) ?></option>
                        <?php endforeach; endif; ?>
                    </select>
                    <input type="text"
                           name="search"
                           class="store-search-input"
                           placeholder="<?= __('store.search_products') ?? 'Search for products, categories' ?>"
                           id="s26-search-input"
                           autocomplete="off">
                    <button type="submit" class="ny-search-btn" aria-label="Search"><i class="fas fa-search"></i></button>
                    <div id="s26-search-results" class="s26-search-dropdown" style="display:none;top:46px;left:0;right:0;"></div>
                </form>

                <!-- Desktop Navigation -->
                <nav class="d-none d-xl-flex align-items-center gap-4">
                    <a href="<?= $home_link ?>" class="s26-nav-link <?= (isset($page) && $page == 'home') ? 'active' : '' ?>">
                        <?= __('store.home') ?? 'Home' ?>
                    </a>
                    <a href="<?= $base_url ?>category" class="s26-nav-link <?= (isset($page) && in_array($page, ['product','product_list','category'])) ? 'active' : '' ?>">
                        <?= __('store.shop') ?? 'Shop' ?>
                    </a>
                    <a href="<?= $base_url ?>about" class="s26-nav-link <?= (isset($page) && $page == 'about') ? 'active' : '' ?>">
                        <?= __('store.about') ?? 'About Us' ?>
                    </a>
                    <a href="<?= $base_url ?>contact" class="s26-nav-link <?= (isset($page) && $page == 'contact') ? 'active' : '' ?>">
                        <?= __('store.contact') ?? 'Contact' ?>
                    </a>
                </nav>

                <!-- Right Side: Account + Wishlist + Cart -->
                <div class="d-flex align-items-center gap-3 flex-shrink-0">

                    <!-- User / Login -->
                    <?php if ($is_logged): ?>
                        <div class="dropdown">
                            <?php
                            $avatar = (!empty($client['avatar']))
                                ? base_url('assets/images/users/' . $client['avatar'])
                                : base_url('assets/store/default/img/blog1.png');
                            $clientName = trim(($client['firstname'] ?? '') . ' ' . ($client['lastname'] ?? '')) ?: ($client['username'] ?? 'Account');
                            ?>
                            <a href="javascript:void(0)"
                               class="d-flex align-items-center gap-2 text-decoration-none text-dark dropdown-toggle"
                               data-bs-toggle="dropdown"
                               aria-expanded="false"
                               id="s26UserDropdown">
                                <img alt="<?= __('store.image') ?>" src="<?= $avatar ?>"
                                     width="34" height="34"
                                     onerror="this.src='<?= base_url('assets/template/images/avatar-1.jpg') ?>';"
                                     style="width:34px;height:34px;min-width:34px;border-radius:50%;object-fit:cover;flex-shrink:0;display:block;">
                                <span class="d-none d-lg-block text-start" style="line-height:1.15;">
                                    <small class="d-block text-muted" style="font-size:11px;">My Account</small>
                                    <strong style="font-size:13px;"><?= htmlspecialchars($clientName) ?></strong>
                                </span>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end s26-mega-menu" style="min-width:200px" aria-labelledby="s26UserDropdown">
                                <li><a class="dropdown-item py-2" href="<?= $base_url ?>profile"><i class="fas fa-user me-2 text-muted"></i><?= __('store.profile') ?></a></li>
                                <li><a class="dropdown-item py-2" href="<?= $base_url ?>order"><i class="fas fa-gift me-2 text-muted"></i><?= __('store.order') ?></a></li>
                                <li><a class="dropdown-item py-2" href="<?= $base_url ?>my_courses"><i class="fas fa-graduation-cap me-2 text-muted"></i><?= __('store.my_courses') ?></a></li>
                                <li><a class="dropdown-item py-2" href="<?= $base_url ?>shipping"><i class="fas fa-truck me-2 text-muted"></i><?= __('store.shipping') ?></a></li>
                                <li><a class="dropdown-item py-2" href="<?= $base_url ?>wishlist"><i class="fas fa-heart me-2 text-muted"></i><?= __('store.wishlist') ?></a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item py-2 text-danger" href="<?= $base_url ?>logout"><i class="fas fa-power-off me-2"></i><?= __('store.logout') ?></a></li>
                            </ul>
                        </div>
                    <?php else: ?>
                        <a href="<?= $base_url ?>login" class="d-none d-lg-flex align-items-center gap-2 text-decoration-none text-dark">
                            <i class="far fa-user fs-5 text-secondary"></i>
                            <span style="line-height:1.15;">
                                <small class="d-block text-muted" style="font-size:11px;">My Account</small>
                                <strong style="font-size:13px;">Greetings, log in</strong>
                            </span>
                        </a>
                    <?php endif; ?>

                    <!-- Wishlist Icon -->
                    <a href="<?= $base_url ?>wishlist" class="position-relative text-dark text-decoration-none" title="<?= __('store.wishlist') ?? 'Wishlist' ?>">
                        <i class="far fa-heart fs-5"></i>
                    </a>

                    <!-- Cart Icon -->
                    <div class="position-relative cart-top" style="cursor:pointer">
                        <span class="s26-icon-btn position-relative">
                            <i class="fas fa-shopping-cart fs-5 text-dark"></i>
                            <span class="cart-count badge rounded-pill bg-warning text-dark" style="display:none;position:absolute;top:-6px;right:-8px;font-size:10px;">0</span>
                        </span>
                        <div id="ny-cart-added-popover" style="display:none;position:absolute;top:calc(100% + 12px);right:-6px;z-index:1090;min-width:255px;max-width:300px;background:#ffffff;border:1px solid rgba(16,185,129,0.28);border-radius:12px;box-shadow:0 12px 32px rgba(15,23,42,0.16);padding:10px 14px;pointer-events:auto;">
                            <div style="position:absolute;top:-6px;right:18px;width:12px;height:12px;background:#ffffff;border-left:1px solid rgba(16,185,129,0.28);border-top:1px solid rgba(16,185,129,0.28);transform:rotate(45deg);"></div>
                            <div class="d-flex align-items-center gap-2">
                                <span class="d-inline-flex align-items-center justify-content-center rounded-circle flex-shrink-0" style="width:28px;height:28px;background:rgba(16,185,129,0.14);color:#10b981;">
                                    <i class="fas fa-check" style="font-size:13px;"></i>
                                </span>
                                <div class="flex-grow-1" style="min-width:0;">
                                    <div style="font-size:12px;font-weight:700;color:#0f172a;line-height:1.25;">Product added to cart</div>
                                    <div id="ny-cart-added-name" class="text-truncate" style="font-size:11px;color:#64748b;margin-top:2px;"></div>
                                </div>
                            </div>
                        </div>
                        <small id="cart-sub-total" class="d-none"></small>
                        <!-- Cart Dropdown -->
                        <div class="cart-dropdown s26-cart-flyout" style="display:none">
                            <div class="cart-empty text-center py-4">
                                <i class="fas fa-shopping-bag" style="font-size:36px;color:var(--s26-border);margin-bottom:12px;display:block"></i>
                                <p class="text-muted mb-0"><?= __('store.cart_is_blank') ?></p>
                            </div>
                        </div>
                    </div>

                    <!-- Mobile menu toggle -->
                    <button class="btn btn-sm d-xl-none s26-icon-btn" type="button"
                            data-bs-toggle="offcanvas" data-bs-target="#s26MobileMenu"
                            aria-label="<?= __('store.menu') ?>">
                        <i class="fas fa-bars fa-lg"></i>
                    </button>
                </div>
            </div>
        </div>
    </header>
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        var f = document.getElementById('nyHeaderSearchForm');
        var sel = document.getElementById('nyHeaderCatSelect');
        if (f && sel) {
            f.addEventListener('submit', function() {
                var slug = sel.value;
                f.action = '<?= $base_url ?>category' + (slug ? '/' + encodeURIComponent(slug) : '');
            });
        }
    });
    </script>

    <!-- ═══════════════════════════════════════════════════════════
         MOBILE OFFCANVAS MENU
         ═══════════════════════════════════════════════════════════ -->
    <div class="offcanvas offcanvas-<?= $is_rtl ? 'end' : 'start' ?>" tabindex="-1" id="s26MobileMenu">
        <div class="offcanvas-header border-bottom">
            <a href="<?= $home_link ?>" class="s26-logo">
                <img alt="<?= htmlspecialchars($store_setting['name'] ?? 'Store') ?>"
                     src="<?= $logo ?>"
                     onerror="this.src='<?= base_url('assets/store/default/img/logo.png') ?>';"
                     height="32">
            </a>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>
        <div class="offcanvas-body">
            <!-- Mobile Search -->
            <div class="mb-3">
                <div class="instant-search-wrapper position-relative">
                    <i class="fas fa-search search-icon"></i>
                    <input type="text" class="form-control rounded-pill store-search-input"
                           placeholder="<?= __('store.search_products') ?? 'Search...' ?>">
                </div>
            </div>

            <!-- Mobile Nav Links -->
            <nav class="nav flex-column gap-1">
                <a href="<?= $home_link ?>" class="nav-link text-dark fw-medium <?= (isset($page) && $page == 'home') ? 'text-primary' : '' ?>">
                    <i class="fas fa-home me-2"></i><?= __('store.products') ?>
                </a>

                <?php if (!empty($category_tree)): ?>
                <div class="py-2">
                    <p class="text-uppercase small fw-bold text-muted mb-2 px-3" style="font-size:11px;letter-spacing:0.05em">
                        <?= __('store.categories') ?>
                    </p>
                    <?php foreach ($category_tree as $cat): ?>
                    <a href="<?= base_url('store/category/' . $cat['slug']) ?>" class="nav-link text-dark py-1">
                        <i class="fas fa-tag me-2 text-muted" style="font-size:12px"></i><?= htmlspecialchars($cat['name']) ?>
                    </a>
                    <?php endforeach; ?>
                    <a href="<?= base_url('store/category/') ?>" class="nav-link text-primary fw-medium py-1">
                        <i class="fas fa-th-large me-2"></i><?= __('store.all_categories') ?>
                    </a>
                </div>
                <?php endif; ?>

                <hr class="my-2">

                <a href="<?= $base_url ?>about" class="nav-link text-dark fw-medium">
                    <i class="fas fa-info-circle me-2"></i><?= __('store.about') ?>
                </a>
                <a href="<?= $base_url ?>contact" class="nav-link text-dark fw-medium">
                    <i class="fas fa-envelope me-2"></i><?= __('store.contact') ?>
                </a>

                <hr class="my-2">

                <a href="<?= $base_url ?>cart" class="nav-link text-dark fw-medium">
                    <i class="fas fa-shopping-bag me-2"></i><?= __('store.my_cart') ?>
                </a>

                <?php if ($is_logged): ?>
                <a href="<?= $base_url ?>profile" class="nav-link text-dark fw-medium">
                    <i class="fas fa-user me-2"></i><?= __('store.profile') ?>
                </a>
                <a href="<?= $base_url ?>order" class="nav-link text-dark fw-medium">
                    <i class="fas fa-gift me-2"></i><?= __('store.order') ?>
                </a>
                <a href="<?= $base_url ?>wishlist" class="nav-link text-dark fw-medium">
                    <i class="fas fa-heart me-2"></i><?= __('store.wishlist') ?>
                </a>
                <a href="<?= $base_url ?>logout" class="nav-link text-danger fw-medium">
                    <i class="fas fa-power-off me-2"></i><?= __('store.logout') ?>
                </a>
                <?php else: ?>
                <a href="<?= $base_url ?>login" class="nav-link fw-medium">
                    <i class="fas fa-sign-in-alt me-2"></i><?= __('store.login') ?>
                </a>
                <?php endif; ?>
            </nav>
        </div>
    </div>

    <!-- ═══════════════════════════════════════════════════════════
         PAGE CONTENT
         ═══════════════════════════════════════════════════════════ -->
    <main class="s26-main">
        <div class="page-wrapper">
            <?= $content; ?>
        </div>
    </main>

    <!-- Flash Messages -->
    <div class="print-message" style="position:fixed;top:80px;right:20px;z-index:9999;max-width:400px">
        <?php if (function_exists('print_message')): ?>
            <?php print_message($this); ?>
        <?php endif; ?>
    </div>

    <!-- ═══════════════════════════════════════════════════════════
         RECENTLY VIEWED (rendered by v14-store.js)
         ═══════════════════════════════════════════════════════════ -->
    <div class="container recently-viewed-section" id="s26-recently-viewed-wrap" style="display:none; margin-bottom:40px">
        <h5 class="s26-section-title" style="font-size:1.25rem"><i class="fas fa-history me-2 text-muted"></i><?= __('store.recently_viewed') ?? 'Recently Viewed' ?></h5>
        <div id="recently-viewed-container"></div>
    </div>

    <!-- ═══════════════════════════════════════════════════════════
         FOOTER
         ═══════════════════════════════════════════════════════════ -->
    <footer class="s26-footer">
        <div class="container">
            <div class="row g-4">
                <!-- Column 1: Logo & Contact Info -->
                <?php
                $footerPhone   = !empty($store_setting['contact_number']) ? $store_setting['contact_number'] : '+91 63749 13298';
                $footerEmail   = !empty($store_setting['email']) ? $store_setting['email'] : 'support@nooryak.com';
                $footerAddress = !empty($store_setting['address']) ? $store_setting['address'] : 'Bengaluru, Karnataka, India';
                $footerHours   = !empty($sf['footer_hours']) ? $sf['footer_hours'] : '10:00 - 18:00, Mon - Sat';
                ?>
                <div class="col-lg-3 col-md-6">
                    <div class="mb-3">
                        <a href="<?= $home_link ?>">
                            <img src="<?= $logo ?>" alt="<?= htmlspecialchars($store_setting['name'] ?? 'Nooryak Network') ?>"
                                 onerror="this.src='<?= base_url('assets/images/nooryak_networkloog.png') ?>';"
                                 height="48"
                                 style="width:auto;max-height:52px;object-fit:contain;">
                        </a>
                    </div>
                    <ul class="list-unstyled small" style="color:#475569;">
                        <li class="d-flex align-items-start gap-2 mb-2">
                            <i class="fas fa-map-marker-alt mt-1 text-success"></i>
                            <span><?= htmlspecialchars($footerAddress) ?></span>
                        </li>
                        <li class="d-flex align-items-start gap-2 mb-2">
                            <i class="fas fa-phone-alt mt-1 text-success"></i>
                            <span>Need help? Call Us: <a href="tel:<?= preg_replace('/[^0-9+]/', '', $footerPhone) ?>" class="text-dark fw-semibold text-decoration-none"><?= htmlspecialchars($footerPhone) ?></a></span>
                        </li>
                        <li class="d-flex align-items-start gap-2 mb-2">
                            <i class="fas fa-envelope mt-1 text-success"></i>
                            <span>Just Mail Us: <a href="mailto:<?= htmlspecialchars($footerEmail) ?>" class="text-dark fw-semibold text-decoration-none"><?= htmlspecialchars($footerEmail) ?></a></span>
                        </li>
                        <li class="d-flex align-items-start gap-2 mb-2">
                            <i class="fas fa-clock mt-1 text-success"></i>
                            <span>Hours : <?= htmlspecialchars($footerHours) ?></span>
                        </li>
                    </ul>
                </div>

                <!-- Column 2: Quick Links -->
                <div class="col-lg-2 col-md-6 col-6">
                    <h6>Quick Links</h6>
                    <ul class="list-unstyled">
                        <li class="mb-2"><a href="<?= $base_url ?>about"><?= __('store.about') ?? 'About Us' ?></a></li>
                        <li class="mb-2"><a href="<?= $base_url ?>contact"><?= __('store.contact') ?? 'Contact Us' ?></a></li>
                        <li class="mb-2"><a href="<?= $base_url ?>category"><?= __('store.shop') ?? 'Shop' ?></a></li>
                    </ul>
                </div>

                <!-- Column 3: Pages -->
                <div class="col-lg-2 col-md-6 col-6">
                    <h6>Pages</h6>
                    <ul class="list-unstyled">
                        <li class="mb-2"><a href="<?= $base_url ?>policy"><?= __('store.policy') ?? 'Privacy Policy' ?></a></li>
                        <li class="mb-2"><a href="<?= $base_url ?>cart"><?= __('store.my_cart') ?? 'My Cart' ?></a></li>
                        <?php if ($is_logged): ?>
                        <li class="mb-2"><a href="<?= $base_url ?>order"><?= __('store.order') ?? 'Orders' ?></a></li>
                        <?php else: ?>
                        <li class="mb-2"><a href="<?= $base_url ?>login"><?= __('store.login') ?? 'Login' ?></a></li>
                        <?php endif; ?>
                    </ul>
                </div>

                <!-- Column 4: Categories -->
                <div class="col-lg-2 col-md-6 col-6">
                    <h6>Categories</h6>
                    <ul class="list-unstyled">
                        <?php if (!empty($category_tree)): ?>
                            <?php foreach (array_slice($category_tree, 0, 5) as $cat): ?>
                            <li class="mb-2"><a href="<?= base_url('store/category/' . $cat['slug']) ?>"><?= htmlspecialchars($cat['name']) ?></a></li>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </ul>
                </div>

                <!-- Column 5: Subscribe Us / Get Our App -->
                <div class="col-lg-3 col-md-6 col-6">
                    <h6>Subscribe Us</h6>
                    <p class="small text-muted text-uppercase mb-2" style="font-size:11px;letter-spacing:.5px;">Stay Connected</p>
                    <a href="<?= $base_url ?>category" class="btn btn-dark rounded-3 px-3 py-2 d-inline-flex align-items-center gap-2">
                        <i class="fas fa-shopping-bag text-warning"></i>
                        <span class="text-start" style="line-height:1.1;">
                            <small class="d-block" style="font-size:9px;opacity:.8;">EXPLORE CATALOG</small>
                            <strong style="font-size:12px;">Shop Now</strong>
                        </span>
                    </a>
                </div>

                <!-- Dynamic Footer Menu columns (if configured) -->
                <?php if (!empty($store_setting['footer_menu'])): ?>
                <?php $footer_menu = json_decode($store_setting['footer_menu'], true); ?>
                <?php if (!empty($footer_menu) && is_array($footer_menu)): ?>
                    <?php foreach ($footer_menu as $fm): ?>
                    <div class="col-lg-2 col-md-6 col-6">
                        <h6><?= htmlspecialchars($fm['title'] ?? '') ?></h6>
                        <ul class="list-unstyled">
                            <?php if (!empty($fm['links']) && is_array($fm['links'])): ?>
                                <?php foreach ($fm['links'] as $flink): ?>
                                <li><a href="<?= $flink['url'] ?? '#' ?>"><?= htmlspecialchars($flink['title'] ?? '') ?></a></li>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </ul>
                    </div>
                    <?php endforeach; ?>
                <?php endif; ?>
                <?php endif; ?>
            </div>

            <!-- Footer Bottom -->
            <div class="s26-footer-bottom d-flex flex-wrap align-items-center justify-content-between gap-3">
                <div class="d-flex flex-wrap align-items-center gap-3">
                    <span class="s26-footer-copy">
                        <?php if (isset($settings['footer']) && $settings['footer'] != ''): ?>
                            <?= $settings['footer'] ?>
                        <?php else: ?>
                            &copy; <?= date('Y') ?> <?= htmlspecialchars($store_setting['name'] ?? 'Nooryak-Network Store') ?>. <?= __('store.all_rights_reserved') ?? 'All rights reserved.' ?>
                        <?php endif; ?>
                    </span>
                    <a href="<?= $base_url ?>policy" class="s26-footer-policy-link text-light"><?= __('store.policy') ?></a>
                    <button type="button" class="ny-store-disclaimer-btn" data-bs-toggle="modal" data-bs-target="#nyDisclaimerModal">
                        <i class="fas fa-exclamation-triangle me-1"></i>Demo Disclaimer Notice
                    </button>
                </div>
            </div>
        </div>
    </footer>

    <div style="display:none;">
        <a href="<?= base_url() ?>"><?= __('store.affiliate_pro') ?></a>
    </div>

    <!-- ═══════════════════════════════════════════════════════════
         MOBILE BOTTOM NAVIGATION BAR
         ═══════════════════════════════════════════════════════════ -->
    <div class="s26-mobile-nav d-lg-none">
        <a href="<?= $home_link ?>" class="<?= (isset($page) && $page == 'home') ? 'active' : '' ?>">
            <i class="fas fa-home"></i><span><?= __('store.home') ?? 'Home' ?></span>
        </a>
        <a href="<?= $base_url ?>category" class="<?= (isset($page) && $page == 'category') ? 'active' : '' ?>">
            <i class="fas fa-th-large"></i><span><?= __('store.categories') ?></span>
        </a>
        <a href="<?= $base_url ?>cart" class="<?= (isset($page) && $page == 'cart') ? 'active' : '' ?>">
            <i class="fas fa-shopping-bag"></i><span><?= __('store.cart') ?? 'Cart' ?></span>
        </a>
        <a href="<?= $is_logged ? $base_url . 'profile' : $base_url . 'login' ?>" class="<?= (isset($page) && in_array($page, ['profile','account'])) ? 'active' : '' ?>">
            <i class="fas fa-user"></i><span><?= $is_logged ? (__('store.my_account') ?? 'Account') : (__('store.login') ?? 'Login') ?></span>
        </a>
    </div>

    <!-- ═══════════════════════════════════════════════════════════
         ADD-TO-CART CONFIRMATION MODAL
         ═══════════════════════════════════════════════════════════ -->
    <div class="modal fade" id="cart-confirm" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content" style="border:none;border-radius:var(--s26-radius-lg);overflow:hidden">
                <div class="text-center py-5 px-4">
                    <div style="width:64px;height:64px;border-radius:50%;background:var(--s26-success-light);display:inline-flex;align-items:center;justify-content:center;margin-bottom:20px">
                        <i class="fas fa-check" style="font-size:28px;color:var(--s26-success)"></i>
                    </div>
                    <h5 id="product-name-prev" class="fw-bold mb-2"></h5>
                    <p class="text-muted mb-4"><?= __('store.has_beent_added_to_your_cart') ?></p>
                    <div class="d-flex flex-column gap-2" style="max-width:280px;margin:0 auto">
                        <a href="<?= $base_url ?>checkout" class="s26-btn-primary w-100 justify-content-center">
                            <?= __('store.procceed_to_checkout') ?>
                        </a>
                        <button type="button" class="s26-btn-outline w-100 justify-content-center" data-bs-dismiss="modal">
                            <?= __('store.continue_shopping') ?>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ═══════════════════════════════════════════════════════════
         DEMO DISCLAIMER MODAL
         ═══════════════════════════════════════════════════════════ -->
    <div class="modal fade" id="nyDisclaimerModal" tabindex="-1" aria-labelledby="nyStoreDisclaimerLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content" style="border:none;border-radius:var(--s26-radius-lg);overflow:hidden">
                <div class="modal-header border-0 px-4 pt-4 pb-2" style="background:linear-gradient(135deg,#0f172a,#1e1b4b);color:#fff;">
                    <h5 class="modal-title fw-bold d-flex align-items-center gap-2" id="nyStoreDisclaimerLabel">
                        <i class="fas fa-exclamation-triangle text-warning"></i>
                        <span>Demonstration Notice &amp; Disclaimer</span>
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body px-4 py-4" style="font-size:14.5px;line-height:1.7;color:var(--s26-text);">
                    <p class="mb-3">
                        <strong>Nooryak-Network</strong> is a <strong>demonstration website</strong> created strictly for technical preview, UI/UX showcase, and software evaluation purposes.
                    </p>
                    <ul class="ps-3 mb-3">
                        <li class="mb-2">This is <strong>not a live client business website</strong> or an active public MLM/investment platform.</li>
                        <li class="mb-2">All product listings, INR (&#8377;) values, referral commissions, and sample payouts shown here are demo data only.</li>
                        <li>No financial solicitation, income guarantee, or legal offer is implied or made on this site.</li>
                    </ul>
                    <div class="p-3 rounded-3 small" style="background:#fef3c7;border:1px solid #fcd34d;color:#92400e;">
                        <i class="fas fa-shield-alt me-1"></i> Displayed strictly for software demonstration without commercial or legal obligations.
                    </div>
                </div>
                <div class="modal-footer border-0 px-4 pb-4 pt-0">
                    <button type="button" class="s26-btn-primary w-100 justify-content-center" data-bs-dismiss="modal">I Understand</button>
                </div>
            </div>
        </div>
    </div>

    <!-- ═══════════════════════════════════════════════════════════
         COOKIES CONSENT
         ═══════════════════════════════════════════════════════════ -->
    <?php include APPPATH . 'views/store/starter2026/cookies_consent.php'; ?>

    <!-- ═══════════════════════════════════════════════════════════
         SCRIPTS — End of Body
         ═══════════════════════════════════════════════════════════ -->

    <!-- Cookie consent script (inline fallback for legacy) -->
    <?php if (!empty($cookies_consent) && $cookies_consent == 1): ?>
    <script>
    document.addEventListener("DOMContentLoaded", function() {
        if (!localStorage.getItem("cookieConsent")) {
            var popup = document.getElementById("cookie-consent-popup");
            if (popup) popup.style.display = "flex";
        }
        var acceptBtn = document.getElementById("cookie-consent-accept");
        if (acceptBtn) acceptBtn.addEventListener("click", function() {
            localStorage.setItem("cookieConsent", "accepted");
            $("#cookie-consent-popup").remove();
        });
        var declineBtn = document.getElementById("cookie-consent-decline");
        if (declineBtn) declineBtn.addEventListener("click", function() {
            localStorage.setItem("cookieConsent", "declined");
            $("#cookie-consent-popup").remove();
        });
    });
    </script>
    <?php endif; ?>

    <!-- Flash message auto-remove -->
    <script type="text/javascript">
    window.nyShowCartAddedPopover = function(productName) {
        var $popover = $('#ny-cart-added-popover');
        $('#ny-cart-added-name').text(productName || 'Item');
        $popover.stop(true, true).fadeIn(180);
        var $cartIcon = $('.cart-top .s26-icon-btn');
        $cartIcon.css({transition: 'transform 0.2s ease', transform: 'scale(1.18)'});
        setTimeout(function() { $cartIcon.css('transform', 'scale(1)'); }, 220);
        clearTimeout(window._nyCartPopoverTimer);
        window._nyCartPopoverTimer = setTimeout(function() {
            $popover.fadeOut(250);
        }, 3200);
    };

    function removeAlertsAfterTimeout() {
        window.setTimeout(function() {
            $(".alert").not(".ny-persist-alert, #min-purchase-warning-banner, #below-min-alert").fadeTo(500, 0).slideUp(500, function() { $(this).remove(); });
        }, 4000);
    }
    removeAlertsAfterTimeout();
    </script>

    <!-- ═══════════════════════════════════════════════════════════
         MAIN STORE JAVASCRIPT
         ═══════════════════════════════════════════════════════════ -->
    <script type="text/javascript">
    var store_base_url = '<?= $base_url ?>';

    /* ── Tooltip for cart buttons ── */
    $(function() {
        $(document).tooltip && $('.btn-cart').tooltip({ trigger: 'click', placement: 'top' });
    });

    function setTooltip(message) {
        $('.btn-cart').tooltip('hide').attr('data-original-title', message).tooltip('show');
    }
    function hideTooltip() {
        $('.btn-cart').tooltip('hide');
    }

    /* ── Add to cart ── */
    $(function() {
        $(document).on('click', '.btn-cart', function() {
            var quantity = ($('input#product-quantity').length) ? $('input#product-quantity').val() : 1;
            var product_name = $(this).data('product_name');
            var product_id = $(this).data('product_id');
            var $this = $(this);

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
                var warningMessage = '<?= __('store.please_select') ?>' + ' ';
                for (var i = 0; i < variationNotSelected.length; i++) {
                    warningMessage += (i == 0) ? variationNotSelected[i] : ', ' + variationNotSelected[i];
                }
                if (typeof setTooltip === 'function') setTooltip(warningMessage + ' ' + '<?= __('store.before_add_to_cart') ?>');
            } else {
                $.ajax({
                    url: '<?= isset($add_tocart_url) ? $add_tocart_url : $base_url . "add_to_cart" ?>',
                    type: 'POST',
                    dataType: 'json',
                    data: {
                        quantity: quantity,
                        product_id: product_id,
                        variation: variationSelected,
                    },
                    beforeSend: function() { $this.btn("loading"); },
                    complete: function() { $this.btn("reset"); },
                    success: function(json) {
        if (json['location']) {
            updateCart();
            window.nyShowCartAddedPopover(product_name);
        } else {
                            if (json['error']) {
                                $(".print-message").html(
                                    '<div class="alert alert-danger alert-dismissible fade show" role="alert">' +
                                    '<i class="bi bi-exclamation-triangle-fill me-2"></i>&nbsp;' + json['error'] +
                                    '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>'
                                );
                                removeAlertsAfterTimeout();
                            }
                        }
                    },
                    error: function() {
                        $(".print-message").html('<div class="alert alert-danger alert-dismissible fade show">An error occurred. Please try again later.<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>');
                        removeAlertsAfterTimeout();
                    }
                });
            }
        });

        /* ── Remove from mini-cart ── */
        $(document).on('click', '.cart-dropdown .btn-remove-cart', function() {
            var $this = $(this);
            $.ajax({
                url: $this.attr('data-href'),
                type: 'POST',
                dataType: 'json',
                success: function() { updateCart(); }
            });
            return false;
        });

        /* ── Cart flyout toggle ── */
        $(document).on('click', '.cart-top', function(e) {
            if ($(e.target).closest('.btn-remove-cart, a').length) return;
            $('.cart-dropdown').slideToggle(200);
        });

        /* ── Close dropdowns on outside click ── */
        $(document).on('click', function(e) {
            if (!$(e.target).closest('.cart-top').length) {
                $('.cart-dropdown').slideUp(200);
            }
        });

        /* ── Init cart on load ── */
        updateCart();
    });

    /* ── Login form mobile fix ── */
    $(function() {
        $("#login-form input, #register-form input").focus(function() {
            if ($(document).width() <= 408) {
                $(".s26-header, .s26-footer").hide();
            }
        });
        $("#login-form input, #register-form input").blur(function() {
            $(".s26-header, .s26-footer").show();
        });
    });

    /* ── Language / Currency dropdown toggle ── */
    $(function() {
        // Toggle language dropdown
        $(document).on('click', '#store_lang_menu > a.js-link, #store_lang_menu_mobile > a.js-link', function(e) {
            e.preventDefault();
            e.stopPropagation();
            var $parent = $(this).closest('[id^="store_lang_menu"]');
            var $list = $parent.find('.js-dropdown-list');
            // Close currency dropdown if open
            $('.js-dropdown-list1').removeClass('s26-dd-show');
            $('[id^="store_currency_menu"]').removeClass('s26-dd-open');
            // Toggle this one
            $list.toggleClass('s26-dd-show');
            $parent.toggleClass('s26-dd-open');
        });
        // Toggle currency dropdown
        $(document).on('click', '#store_currency_menu > a.js-link1, #store_currency_menu_mobile > a.js-link1', function(e) {
            e.preventDefault();
            e.stopPropagation();
            var $parent = $(this).closest('[id^="store_currency_menu"]');
            var $list = $parent.find('.js-dropdown-list1');
            // Close language dropdown if open
            $('.js-dropdown-list').removeClass('s26-dd-show');
            $('[id^="store_lang_menu"]').removeClass('s26-dd-open');
            // Toggle this one
            $list.toggleClass('s26-dd-show');
            $parent.toggleClass('s26-dd-open');
        });
        // Close dropdowns when clicking elsewhere
        $(document).on('click', function() {
            $('.js-dropdown-list, .js-dropdown-list1').removeClass('s26-dd-show');
            $('[id^="store_lang_menu"], [id^="store_currency_menu"]').removeClass('s26-dd-open');
        });
        // Prevent closing when clicking inside the dropdown list
        $(document).on('click', '.js-dropdown-list, .js-dropdown-list1', function(e) {
            e.stopPropagation();
        });
    });

    /* ── Currency symbol updater ── */
    $(function() {
        function updateSymbol() {
            var selected = $(".currency-selector option:selected");
            $(".currency-symbol").text(selected.data("symbol"));
            $(".currency-amount").prop("placeholder", selected.data("placeholder"));
            $(".currency-addon-fixed").text(selected.text());
        }
        $(".currency-selector").on("change", updateSymbol);
        updateSymbol();
    });


    /* ── Recently Viewed: show wrapper only when valid items exist ── */
    $(function() {
        var wrap = document.getElementById('s26-recently-viewed-wrap');
        if (!wrap) return;
        var inner = document.getElementById('recently-viewed-container');
        if (!inner) return;

        // Inline SVG data-URI placeholder (no external file needed)
        var noImgSrc = "data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='200' height='200' viewBox='0 0 200 200'%3E%3Crect fill='%23f1f5f9' width='200' height='200'/%3E%3Cg transform='translate(100,90)' text-anchor='middle'%3E%3Crect x='-30' y='-24' width='60' height='44' rx='6' fill='none' stroke='%23cbd5e1' stroke-width='2'/%3E%3Ccircle cx='-14' cy='-10' r='5' fill='%23cbd5e1'/%3E%3Cpath d='M-26 14 L-10-2 L0 8 L10-6 L26 14Z' fill='%23cbd5e1'/%3E%3Ctext y='44' font-family='sans-serif' font-size='11' fill='%2394a3b8'%3ENo Image%3C/text%3E%3C/g%3E%3C/svg%3E";

        function processRecentlyViewed() {
            if (inner.style.display === 'none' || inner.children.length === 0) return;
            var items = inner.querySelectorAll('.recently-viewed-item');
            var validCount = 0;
            items.forEach(function(item) {
                var nameEl = item.querySelector('.name');
                var imgEl = item.querySelector('img');
                var href = item.getAttribute('href') || '';
                // Hide item if name is missing/empty or URL is invalid
                if (!nameEl || !nameEl.textContent.trim() || !href || href === 'undefined' || href.indexOf('http') !== 0) {
                    item.style.display = 'none';
                    return;
                }
                if (imgEl) {
                    var imgSrc = imgEl.getAttribute('src') || '';
                    // If src is "undefined" or empty, replace immediately
                    if (!imgSrc || imgSrc === 'undefined' || imgSrc.indexOf('undefined') !== -1) {
                        imgEl.src = noImgSrc;
                        imgEl.classList.add('s26-img-fallback');
                    } else {
                        imgEl.onerror = function() {
                            this.onerror = null;
                            this.src = noImgSrc;
                            this.classList.add('s26-img-fallback');
                        };
                        if (imgEl.complete && imgEl.naturalWidth === 0) {
                            imgEl.src = noImgSrc;
                            imgEl.classList.add('s26-img-fallback');
                        }
                    }
                }
                validCount++;
            });
            if (validCount > 0) {
                wrap.style.display = '';
            }
        }

        var mo = new MutationObserver(function() { processRecentlyViewed(); });
        mo.observe(inner, { childList: true, attributes: true });
        // Also check immediately (in case v14 already ran)
        processRecentlyViewed();
    });

    /* ── Header scroll effect ── */
    (function() {
        var header = document.getElementById('s26Header');
        if (header) {
            var lastScroll = 0;
            window.addEventListener('scroll', function() {
                var st = window.pageYOffset || document.documentElement.scrollTop;
                if (st > 10) {
                    header.classList.add('scrolled');
                } else {
                    header.classList.remove('scrolled');
                }
                lastScroll = st;
            }, { passive: true });
        }
    })();
    </script>

    <!-- Announcement bar rotation -->
    <?php if (!empty($notification_items) && count($notification_items) > 1): ?>
    <script type="text/javascript">
    $(document).ready(function() {
        var items = <?= json_encode(array_values($notification_items)); ?>;
        var $text = $('.s26-announcement-text');
        var idx = 0;
        if (items.length > 1) {
            setInterval(function() {
                idx = (idx + 1) % items.length;
                $text.fadeOut(300, function() {
                    $text.text(items[idx]).fadeIn(300);
                });
            }, 4000);
        }
    });
    </script>
    <?php endif; ?>

    <!-- updateCart() AJAX function -->
    <script type="text/javascript">
    function updateCart() {
        $.ajax({
            url: store_base_url + 'mini_cart',
            type: 'POST',
            dataType: 'json',
            success: function(json) {
                if (json) {
                    $(".cart-top .cart-dropdown").html(json['cart']);
                    var total = parseInt(json['total']) || 0;
                    $(".cart-top .cart-count").html(total);
                    if (total > 0) {
                        $(".cart-top .cart-count").show();
                    } else {
                        $(".cart-top .cart-count").hide();
                    }
                    if ($('#cart-sub-total').length) {
                        $('#cart-sub-total').text(json['sub_total']);
                    }
                }
            }
        });
    }
    </script>

    <!-- Affiliate localStorage handler -->
    <script>
    <?php if (!empty($affiliate_localstorage_init)): ?>
        var setLocalStorageAffiliateAjax = <?= $affiliate_localstorage_init ?>;
        setWithExpiry("affiliate_id", setLocalStorageAffiliateAjax[0], setLocalStorageAffiliateAjax[1]);
    <?php endif; ?>

    function setWithExpiry(key, value, ttl) {
        var now = new Date();
        var item = { value: value, expiry: now.getTime() + ttl };
        localStorage.setItem(key, JSON.stringify(item));
    }

    function getWithExpiry(key) {
        var itemStr = localStorage.getItem(key);
        if (!itemStr) return 1;
        var item = JSON.parse(itemStr);
        var now = new Date();
        if (now.getTime() > item.expiry) {
            localStorage.removeItem(key);
            return 1;
        }
        return item.value;
    }
    </script>

    <!-- Page custom script -->
    <?php if (isset($page_custom_script)): ?>
        <?= $page_custom_script; ?>
    <?php endif; ?>

    <!-- V14 Store Config & Enhancement -->
    <script>
    window.storeConfig = {
        base_url: '<?= base_url() ?>',
        store_url: '<?= base_url("store") ?>',
        currency: <?= json_encode($store_currency) ?>,
        social_proof: <?= (!empty($store_setting['social_proof_enabled'])) ? 'true' : 'false' ?>
    };
    </script>
    <script src="<?= base_url('assets/store/shared/js/store.js') ?>?v=<?= av() ?>"></script>

    <!-- Store Search Functionality -->
    <script type="text/javascript">
    $(function() {
        var searchTimer;
        $(document).on('keyup', '.store-search-input', function() {
            var $input = $(this);
            var query = $input.val().trim();
            var $results = $('#s26-search-results');

            clearTimeout(searchTimer);

            if (query.length < 2) {
                $results.hide();
                return;
            }

            searchTimer = setTimeout(function() {
                $.ajax({
                    url: store_base_url + 'search',
                    type: 'GET',
                    data: { q: query },
                    dataType: 'json',
                    success: function(data) {
                        if (data && data.length > 0) {
                            var html = '<div class="s26-search-list">';
                            $.each(data, function(i, item) {
                                var img = item.image || '<?= base_url("assets/store/default/img/pr-img.png") ?>';
                                html += '<a href="' + item.url + '" class="s26-search-item">';
                                html += '<img src="' + img + '" alt="">';
                                html += '<div><strong>' + item.name + '</strong>';
                                if (item.price) html += '<span class="text-primary fw-bold d-block">' + item.price + '</span>';
                                html += '</div></a>';
                            });
                            html += '</div>';
                            $results.html(html).show();
                        } else {
                            $results.html('<div class="p-3 text-center text-muted small">No products found</div>').show();
                        }
                    }
                });
            }, 300);
        });

        // Submit search on Enter
        $(document).on('keypress', '.store-search-input', function(e) {
            if (e.which === 13) {
                var query = $(this).val().trim();
                if (query.length > 0) {
                    window.location.href = store_base_url + 'search?q=' + encodeURIComponent(query);
                }
            }
        });

        // Close search results on outside click
        $(document).on('click', function(e) {
            if (!$(e.target).closest('.instant-search-wrapper').length) {
                $('#s26-search-results').hide();
            }
        });
    });
    </script>

    <!-- Intersection Observer for scroll animations -->
    <script>
    (function() {
        if ('IntersectionObserver' in window) {
            var observer = new IntersectionObserver(function(entries) {
                entries.forEach(function(entry) {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('visible');
                        observer.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.1, rootMargin: '0px 0px -40px 0px' });

            document.querySelectorAll('.s26-reveal, .store-fade-in').forEach(function(el) {
                observer.observe(el);
            });
        }
    })();
    </script>

<?php include APPPATH . 'views/store/includes/store_img_error_fallback.php'; ?>

<!-- ═══════════════════════════════════════════════════════════
     QUICK VIEW MODAL (Reference Style + Variants Support)
     ═══════════════════════════════════════════════════════════ -->
<div class="modal fade" id="nyQuickViewModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" style="max-width:860px;">
        <div class="modal-content border-0 shadow-lg" style="border-radius:18px;overflow:visible;position:relative;">
            <button type="button" class="btn border-0 shadow" data-bs-dismiss="modal" aria-label="Close"
                    style="position:absolute;top:-14px;right:-14px;width:36px;height:36px;border-radius:10px;background:#f43f5e;color:#fff;z-index:10;display:flex;align-items:center;justify-content:center;">
                <i class="fas fa-times"></i>
            </button>
            <div class="modal-body p-4 p-lg-5">
                <div class="row g-4 align-items-start">
                    <!-- Left: Thumbnails + Main Image -->
                    <div class="col-md-6">
                        <div class="d-flex gap-3">
                            <div id="nyQvThumbs" class="d-flex flex-column gap-2" style="width:64px;"></div>
                            <div class="flex-grow-1 bg-light rounded-4 d-flex align-items-center justify-content-center p-3" style="min-height:320px;border:1px solid #e2e8f0;">
                                <img id="nyQvMainImg" src="data:image/gif;base64,R0lGODlhAQABAIAAAAAAAP///yH5BAEAAAAALAAAAAABAAEAAAIBRAA7"
                                     alt="Product" class="img-fluid rounded-3" style="max-height:300px;object-fit:contain;">
                            </div>
                        </div>
                    </div>
                    <!-- Right: Details + Variants + Cart -->
                    <div class="col-md-6">
                        <h4 id="nyQvTitle" class="fw-bold text-dark mb-2"></h4>
                        <div class="d-flex align-items-center gap-2 flex-wrap mb-3">
                            <span id="nyQvStars" class="small text-warning"></span>
                            <span id="nyQvReviews" class="small text-muted"></span>
                            <span id="nyQvStock" class="badge rounded-pill"></span>
                        </div>
                        <div class="d-flex align-items-baseline gap-2 mb-3">
                            <span id="nyQvPrice" class="fs-3 fw-bold" style="color:#15803d;"></span>
                            <span id="nyQvMsrp" class="text-muted text-decoration-line-through fs-6"></span>
                        </div>
                        <p id="nyQvDesc" class="text-muted small mb-3"></p>
                        <div id="nyQvSkuWrap" class="small text-muted mb-3">SKU: <strong id="nyQvSku" class="text-dark"></strong></div>

                        <!-- Dynamic Variants -->
                        <div id="nyQvVariants" class="mb-3"></div>

                        <!-- Qty + Wishlist -->
                        <div class="d-flex align-items-center gap-2 mb-3">
                            <div class="d-inline-flex align-items-center border rounded-3 bg-light" style="height:42px;">
                                <button type="button" class="btn btn-sm px-3 fw-bold" onclick="var i=document.getElementById('nyQvQty');if(+i.value>1)i.value=+i.value-1;">-</button>
                                <input type="text" id="nyQvQty" value="1" readonly class="border-0 bg-transparent text-center fw-bold" style="width:40px;outline:none;">
                                <button type="button" class="btn btn-sm px-3 fw-bold" onclick="var i=document.getElementById('nyQvQty');i.value=+i.value+1;">+</button>
                            </div>
                            <button type="button" id="nyQvWishlistBtn" class="btn btn-outline-primary rounded-3 d-inline-flex align-items-center justify-content-center" style="width:42px;height:42px;" title="Wishlist">
                                <i class="far fa-heart"></i>
                            </button>
                        </div>

                        <!-- Add To Cart CTA -->
                        <button type="button" id="nyQvAddCartBtn" class="btn text-white fw-bold px-4 py-2 rounded-3 mb-3 w-100" style="background:#166534;height:44px;">
                            <i class="fas fa-cart-plus me-2"></i>Add To Cart
                        </button>

                        <!-- Share Now -->
                        <div class="d-flex align-items-center gap-2 pt-2 border-top small text-muted">
                            <span>Share Now :</span>
                            <a id="nyQvShareWa" href="#" target="_blank" class="btn btn-sm rounded-circle text-white" style="width:30px;height:30px;background:#166534;display:inline-flex;align-items:center;justify-content:center;"><i class="fab fa-whatsapp"></i></a>
                            <a id="nyQvShareFb" href="#" target="_blank" class="btn btn-sm rounded-circle text-white" style="width:30px;height:30px;background:#166534;display:inline-flex;align-items:center;justify-content:center;"><i class="fab fa-facebook-f"></i></a>
                            <a id="nyQvShareTw" href="#" target="_blank" class="btn btn-sm rounded-circle text-white" style="width:30px;height:30px;background:#166534;display:inline-flex;align-items:center;justify-content:center;"><i class="fab fa-twitter"></i></a>
                            <a id="nyQvFullLink" href="#" class="ms-auto small fw-semibold text-decoration-none">Full Details &rarr;</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
(function($) {
    var qvProduct = null;
    var qvSelectedVars = {};

    function updateQvPrice() {
        if (!qvProduct) return;
        var base = parseFloat(qvProduct.product_price) || 0;
        var extra = 0;
        Object.keys(qvSelectedVars).forEach(function(k) {
            extra += parseFloat(qvSelectedVars[k].price || 0) || 0;
        });
        var finalPrice = base + extra;
        $('#nyQvPrice').text('<?= $store_currency ?? "₹" ?>' + finalPrice.toFixed(2));
    }

    $(document).on('click', '.ny-quick-view-btn', function(e) {
        e.preventDefault();
        var pid = $(this).data('product_id');
        if (!pid) return;

        $.getJSON('<?= base_url("Store/quick_view_data/") ?>' + pid, function(res) {
            if (!res || !res.status) return;
            qvProduct = res;
            qvSelectedVars = {};

            $('#nyQvTitle').text(res.product_name || '');
            $('#nyQvDesc').text(res.product_short_description || '');
            $('#nyQvSku').text(res.product_sku || '—');
            $('#nyQvSkuWrap').toggle(!!res.product_sku);
            $('#nyQvPrice').text(res.product_price_formatted || ('₹' + res.product_price));
            $('#nyQvMsrp').text(res.product_msrp_formatted || '').toggle(!!res.product_msrp_formatted);
            $('#nyQvQty').val(1);
            $('#nyQvFullLink').attr('href', res.product_url || '#');

            var starsHtml = '';
            var avg = Math.round(parseFloat(res.avg_rating || 0));
            for (var s = 1; s <= 5; s++) {
                starsHtml += '<i class="' + (s <= avg ? 'fas' : 'far') + ' fa-star"></i>';
            }
            $('#nyQvStars').html(starsHtml);
            $('#nyQvReviews').text(res.avg_rating + ' (' + (res.review_count || 0) + ' Reviews)');

            if (res.in_stock) {
                $('#nyQvStock').removeClass('bg-danger-subtle text-danger').addClass('bg-success-subtle text-success').html('<i class="fas fa-check me-1"></i>In Stock');
                $('#nyQvAddCartBtn').prop('disabled', false);
            } else {
                $('#nyQvStock').removeClass('bg-success-subtle text-success').addClass('bg-danger-subtle text-danger').html('<i class="fas fa-times me-1"></i>Out of Stock');
                $('#nyQvAddCartBtn').prop('disabled', true);
            }

            // Images
            var imgs = res.images || [];
            $('#nyQvMainImg').attr('src', imgs[0] || '');
            var thumbsHtml = '';
            imgs.forEach(function(src, idx) {
                thumbsHtml += '<img src="' + src + '" class="img-thumbnail p-1 ' + (idx === 0 ? 'border-success' : '') + '" style="width:60px;height:60px;object-fit:cover;cursor:pointer;border-radius:10px;" onclick="document.getElementById(\'nyQvMainImg\').src=this.src;">';
            });
            $('#nyQvThumbs').html(thumbsHtml);

            // Variants
            var varsHtml = '';
            if (res.variations && typeof res.variations === 'object') {
                Object.keys(res.variations).forEach(function(vKey) {
                    var opts = res.variations[vKey] || [];
                    if (!opts.length) return;
                    var label = vKey.charAt(0).toUpperCase() + vKey.slice(1);
                    varsHtml += '<div class="mb-2"><div class="small fw-semibold mb-1">Select ' + $('<div>').text(label).html() + ':</div><div class="d-flex flex-wrap gap-2">';
                    opts.forEach(function(opt, oi) {
                        var oName = (typeof opt === 'object' && opt !== null) ? (opt.name || opt.code || '') : opt;
                        var oPrice = (typeof opt === 'object' && opt !== null) ? (parseFloat(opt.price || 0) || 0) : 0;
                        var oVal = (vKey === 'colors' && typeof opt === 'object' && opt.code) ? opt.code : oName;
                        if (oi === 0) {
                            qvSelectedVars[vKey] = { option: oVal, price: oPrice };
                        }
                        varsHtml += '<button type="button" class="btn btn-sm ' + (oi === 0 ? 'btn-success' : 'btn-outline-secondary') + ' ny-qv-var-btn" data-vkey="' + $('<div>').text(vKey).html() + '" data-vopt="' + $('<div>').text(oVal).html() + '" data-vprice="' + oPrice + '">' + $('<div>').text(oName).html() + (oPrice > 0 ? ' (+₹' + oPrice + ')' : '') + '</button>';
                    });
                    varsHtml += '</div></div>';
                });
            }
            $('#nyQvVariants').html(varsHtml);
            updateQvPrice();

            // Wishlist state
            $('#nyQvWishlistBtn').data('product_id', res.product_id);
            $('#nyQvWishlistBtn i').attr('class', res.is_wishlisted ? 'fas fa-heart text-danger' : 'far fa-heart');

            // Share links
            var encUrl = encodeURIComponent(res.product_url || window.location.href);
            var encTitle = encodeURIComponent(res.product_name || '');
            $('#nyQvShareWa').attr('href', 'https://api.whatsapp.com/send?text=' + encTitle + '%20' + encUrl);
            $('#nyQvShareFb').attr('href', 'https://www.facebook.com/sharer/sharer.php?u=' + encUrl);
            $('#nyQvShareTw').attr('href', 'https://twitter.com/intent/tweet?text=' + encTitle + '&url=' + encUrl);

            bootstrap.Modal.getOrCreateInstance(document.getElementById('nyQuickViewModal')).show();
        });
    });

    $(document).on('click', '.ny-qv-var-btn', function() {
        var $b = $(this);
        var k = $b.data('vkey');
        $b.closest('.d-flex').find('.ny-qv-var-btn').removeClass('btn-success').addClass('btn-outline-secondary');
        $b.removeClass('btn-outline-secondary').addClass('btn-success');
        qvSelectedVars[k] = { option: $b.data('vopt'), price: parseFloat($b.data('vprice')) || 0 };
        updateQvPrice();
    });

    $('#nyQvAddCartBtn').on('click', function() {
        if (!qvProduct) return;
        var $btn = $(this);
        var qty = parseInt($('#nyQvQty').val(), 10) || 1;
        var variationPayload = {};
        Object.keys(qvSelectedVars).forEach(function(k) {
            variationPayload[k] = qvSelectedVars[k].option;
        });
        $btn.prop('disabled', true).text('Adding...');
        $.ajax({
            url: '<?= $add_tocart_url ?>',
            type: 'POST',
            dataType: 'json',
            data: { product_id: qvProduct.product_id, quantity: qty, variation: variationPayload },
            success: function(res) {
                $btn.prop('disabled', false).html('<i class="fas fa-cart-plus me-2"></i>Add To Cart');
                if (res && res.error) {
                    alert(res.error);
                    return;
                }
                bootstrap.Modal.getOrCreateInstance(document.getElementById('nyQuickViewModal')).hide();
                if (typeof updateCart === 'function') { updateCart(); }
                if (typeof window.nyShowCartAddedPopover === 'function') {
                    window.nyShowCartAddedPopover(qvProduct.product_name || 'Product');
                }
            },
            error: function() {
                $btn.prop('disabled', false).html('<i class="fas fa-cart-plus me-2"></i>Add To Cart');
            }
        });
    });

    // Hover Cart Icon click
    $(document).on('click', '.ny-hover-cart-btn', function(e) {
        e.preventDefault();
        var $btn = $(this);
        var pid = $btn.data('product_id');
        if (!pid) return;
        $btn.prop('disabled', true);
        $.ajax({
            url: '<?= $add_tocart_url ?>',
            type: 'POST',
            dataType: 'json',
            data: { product_id: pid, quantity: 1 },
            success: function(res) {
                $btn.prop('disabled', false);
                if (res && res.error) { alert(res.error); return; }
                if (typeof updateCart === 'function') { updateCart(); }
                var pName = $btn.closest('.ny-prod-card, .product-card, .s26-product-card').find('.ny-prod-title, .product-title, h3, h4, h5, a').first().text().trim() || 'Product';
                if (typeof window.nyShowCartAddedPopover === 'function') {
                    window.nyShowCartAddedPopover(pName);
                }
            },
            error: function() { $btn.prop('disabled', false); }
        });
    });

    // Hover Wishlist / QuickView Wishlist click
    $(document).on('click', '.ny-wishlist-btn, #nyQvWishlistBtn', function(e) {
        e.preventDefault();
        var $btn = $(this);
        var pid = $btn.data('product_id');
        if (!pid) return;
        $.ajax({
            url: '<?= base_url("Store/toggle_wishlist") ?>',
            type: 'POST',
            data: { product_id: pid },
            success: function(raw) {
                if (typeof raw === 'string' && raw.indexOf('login') !== -1 && raw.indexOf('<html') !== -1) {
                    window.location.href = '<?= $base_url ?>login';
                    return;
                }
                $btn.toggleClass('active');
                var $icon = $btn.find('i');
                $icon.toggleClass('far fas text-danger');
            }
        });
    });
})(jQuery);
</script>

</body>
</html>
