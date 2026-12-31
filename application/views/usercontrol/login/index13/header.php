<!doctype html>
<html lang="en">
<head>
<?php
    if($SiteSetting['google_analytics']){ echo $SiteSetting['google_analytics']; }
    if($SiteSetting['faceboook_pixel']){ echo $SiteSetting['faceboook_pixel']; }

    $logo = !empty($SiteSetting['front-side-themes-logo'])
        ? 'assets/images/site/' . $SiteSetting['front-side-themes-logo']
        : (!empty($SiteSetting['admin-side-logo'])
            ? 'assets/images/site/' . $SiteSetting['admin-side-logo']
            : 'assets/images/nooryak_networkloog.png');
    echo '<link rel="icon" href="'. base_url('assets/images/' . ($SiteSetting['favicon'] ? 'site/'.$SiteSetting['favicon'] : 'fav.png')) .'" type="image/*" sizes="16x16">';

    $global_script_status = (array)json_decode($SiteSetting['global_script_status'],1);
    if(in_array('front', $global_script_status)){ echo $SiteSetting['global_script']; }
    $db =& get_instance();
    $products = $db->Product_model;
    $googlerecaptcha = $db->Product_model->getSettings('googlerecaptcha');
    $front_side_font = $db->Product_model->getSettings('site','front_side_font');
    $front_side_font_value = $front_side_font['front_side_font'] ?? '';
    $cookies_menu_setting = $db->Product_model->getSettings('site');
?>

    <?= show_messenger_button($SiteSetting, 'front') ?>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title><?= $title ?></title>
    <meta name="author" content="<?= $meta_author ?>">
    <meta name="keywords" content="<?= $meta_keywords ?>">
    <meta name="description" content="<?= $meta_description ?>">
    <input type="hidden" id="theme_Name" value="<?= ($login['front_template']); ?>">

    <!-- Open Graph tags -->
    <meta property="og:url" content="<?= base_url() ?>" />
    <meta property="og:type" content="website" />
    <meta property="og:title" content="<?= $title ?>" />
    <meta property="og:description" content="<?= $meta_description ?>" />
    <meta property="og:image" content="<?= base_url($logo) ?>" />

    <!-- Bootstrap 5 CSS -->
    <link rel="stylesheet" href="<?= base_url('assets/template/css/bootstrap.min.css') ?>?v=<?= av() ?>">
    <link rel="stylesheet" href="<?= base_url('assets/template/css/bootstrap-icons.css') ?>?v=<?= av() ?>">
    <link rel="stylesheet" href="<?= base_url('assets/template/css/bootstrap-toggle.min.css') ?>?v=<?= av() ?>">

    <!-- Theme 13: Glass Pro CSS -->
    <link href="<?= base_url('assets/login/index13/css/style.css') ?>?v=<?= @filemtime(FCPATH . 'assets/login/index13/css/style.css') ?: 'ny2026' ?>" rel="stylesheet">
    <link href="<?= base_url('assets/template/css/front-dark-mode-base.css') ?>?v=<?= @filemtime(FCPATH . 'assets/template/css/front-dark-mode-base.css') ?: 'ny2026' ?>" rel="stylesheet">
    <link href="<?= base_url('assets/template/css/nooryak-orange-theme.css') ?>?v=<?= @filemtime(FCPATH . 'assets/template/css/nooryak-orange-theme.css') ?: 'ny2026' ?>" rel="stylesheet">
    <script>(function(){try{var t=localStorage.getItem('front_theme_mode');if(t==='dark'||t==='light')document.documentElement.setAttribute('data-bs-theme',t);}catch(e){}})();</script>

    <!-- jQuery -->
    <script src="<?= base_url('assets/template/js/jquery.min.js') ?>?v=<?= av() ?>"></script>

    <?php if (is_rtl()) { ?>
        <link href="<?= base_url('assets/login/index13/css/rtl.css') ?>?v=<?= av() ?>" rel="stylesheet">
    <?php } ?>

    <?php
    /* Dynamic CSS: admin-configured logo size + custom font (requires PHP values) */
    $dynamic_css = '';
    if($SiteSetting['front_custom_logo_size'] && (int)$SiteSetting['front_log_custom_width'] > 0 && (int)$SiteSetting['front_log_custom_height'] > 0) {
        $dynamic_css .= '.customLogoClass{width:' . (int)$SiteSetting['front_log_custom_width'] . 'px!important;height:' . (int)$SiteSetting['front_log_custom_height'] . 'px!important;max-width:none!important;max-height:none!important;object-fit:contain!important;}';
    }
    if($front_side_font_value) {
        $dynamic_css .= 'body,.glass-card,.glass-card *{font-family:' . $front_side_font_value . '!important;}';
    }
    if($dynamic_css) {
        echo '<style>' . $dynamic_css . '</style>';
    }
    ?>
    <?= render_js_error_reporter() ?>
</head>

<body class="glass-pro-body">

<!-- Animated Background Shapes -->
<div class="bg-shapes">
    <div class="shape shape-1"></div>
    <div class="shape shape-2"></div>
    <div class="shape shape-3"></div>
    <div class="shape shape-4"></div>
    <div class="shape shape-5"></div>
</div>

<!-- Top Navigation -->
<nav class="navbar navbar-expand-lg glass-navbar fixed-top">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center" href="<?= base_url() ?>">
            <img src="<?= base_url($logo) ?>"
                 class="me-2"
                 style="height:60px;max-height:60px;width:auto;object-fit:contain;filter:drop-shadow(0 2px 10px rgba(0,0,0,0.45));"
                 alt="<?= htmlspecialchars($SiteSetting['name'] ?? 'Nooryak-Network') ?>">
        </a>

        <div class="d-flex align-items-center gap-2 gap-md-3 ms-auto">
            <div class="d-none d-lg-flex align-items-center gap-2 ny-top-links">
                <a href="<?= base_url('store') ?>" class="ny-nav-pill">
                    <i class="bi bi-shop me-1"></i>Store
                </a>
                <a href="<?= base_url('about') ?>" class="ny-nav-pill <?= (isset($childPage) && $childPage === 'about') ? 'active' : '' ?>">
                    <i class="bi bi-info-circle me-1"></i>About Us
                </a>
                <a href="<?= base_url('terms-of-use') ?>" class="ny-nav-pill <?= (isset($childPage) && $childPage === 'terms-of-use') ? 'active' : '' ?>">
                    <i class="bi bi-file-text me-1"></i>Terms of Use
                </a>
            </div>
            <?php /* Language switcher removed for clean Nooryak header */ ?>
            <button class="front-theme-toggle" title="Toggle dark mode">
                <i class="bi bi-moon-fill"></i>
                <i class="bi bi-sun-fill" style="display:none"></i>
            </button>
            <button type="button"
                    class="btn btn-sm ny-nav-cta d-none d-sm-inline-flex align-items-center gap-1"
                    data-bs-toggle="offcanvas"
                    data-bs-target="#glassAuthOffcanvas">
                <i class="bi bi-box-arrow-in-right"></i>Sign In
            </button>
        </div>
    </div>
</nav>

<!-- Main Content Wrapper -->
<div class="glass-pro-wrapper">
    <div class="container">
        <div class="row align-items-center justify-content-between g-4">

<?php if (empty($ny_custom_page)): ?>
            <!-- Left Panel: hero + trust + stats + CTA -->
            <div class="col-12 col-lg-7 d-flex left-panel">
                <div class="left-panel-content text-center text-lg-start text-white">
                    <div class="ny-hero-eyebrow mb-3">
                        <span class="ny-hero-dot"></span>
                        <span>Nooryak-Network Commerce &amp; Partner Platform</span>
                    </div>
                    <h1 class="display-5 fw-bold mb-3 ny-hero-title" style="color:#fff"><?= $setting['heading'] ?? '' ?></h1>
<?php endif; ?>
