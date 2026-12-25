        </div>
        <!-- /row -->
    </div>
</div>
<!-- End Glass Pro Wrapper -->

<?php
$__glass_offcanvas_vars = [];
if (isset($glass_auth_panel)) {
	$__glass_offcanvas_vars['glass_auth_panel'] = $glass_auth_panel;
}
if (isset($glass_drawer_include_forgot)) {
	$__glass_offcanvas_vars['glass_drawer_include_forgot'] = $glass_drawer_include_forgot;
}
$this->load->view('usercontrol/login/index13/glass_auth_offcanvas', $__glass_offcanvas_vars);
?>

<?= $hook_page_footer ?? '' ?>

<!-- Footer -->
<footer class="glass-footer">
    <div class="container">
        <div class="row align-items-center">

            <!-- Footer Navigation -->
            <div class="col-lg-8">
                <nav class="navbar navbar-expand-lg p-0">
                    <button class="navbar-toggler border-0 text-white" 
                            type="button" 
                            data-bs-toggle="collapse" 
                            data-bs-target="#footernav" 
                            aria-controls="footernav" 
                            aria-expanded="false" 
                            aria-label="Toggle navigation">
                        <i class="bi bi-three-dots text-white fs-4"></i>
                    </button>

                    <div class="collapse navbar-collapse" id="footernav">
                        <ul class="navbar-nav flex-wrap">

                            <li class="nav-item me-2 mb-2">
                                <a class="nav-link glass-footer-link px-3 py-2 rounded-pill"
                                   href="<?= base_url('terms-of-use') ?>">
                                    <i class="bi bi-file-text me-1"></i><?= __('front.terms_of_use') ?>
                                </a>
                            </li>

                            <li class="nav-item me-2 mb-2">
                                <a class="nav-link glass-footer-link px-3 py-2 rounded-pill"
                                   href="<?= base_url('about') ?>">
                                    <i class="bi bi-info-circle me-1"></i><?= __('front.about') ?>
                                </a>
                            </li>

                            <?php
                            $store_setting = $this->Product_model->getSettings('store');
                            if(!empty($store_setting['status']) && $store_setting['menu_on_front']){ ?>
                                <li class="nav-item me-2 mb-2 <?php if(base_url(uri_string()) == base_url('/store')){ echo 'active'; } ?>">
                                    <a class="nav-link glass-footer-link px-3 py-2 rounded-pill"
                                       href="<?= base_url('/store') ?>">
                                        <i class="bi bi-shop me-1"></i><?= __('front.my_store') ?>
                                    </a>
                                </li>
                            <?php } ?>

                            <?php if($cookies_menu_setting['cookies_menu']){ ?>
                                <li class="nav-item me-2 mb-2">
                                    <a class="nav-link glass-footer-link px-3 py-2 rounded-pill"
                                       href="#"
                                       data-bs-toggle="modal"
                                       data-bs-target="#cookie-preferences-modal">
                                        <i class="bi bi-cookie me-1"></i><?= __('front.cookie_preferences') ?>
                                    </a>
                                </li>
                            <?php } ?>

                            <li class="nav-item me-2 mb-2">
                                <button type="button"
                                        class="nav-link glass-footer-link ny-disclaimer-btn px-3 py-2 rounded-pill"
                                        data-bs-toggle="modal"
                                        data-bs-target="#nyDisclaimerModal">
                                    <i class="bi bi-exclamation-triangle me-1"></i>Demo Disclaimer
                                </button>
                            </li>

                        </ul>
                    </div>
                </nav>
            </div>

            <!-- Footer Contact & Copyright -->
            <div class="col-lg-4 text-center text-lg-end mt-3 mt-lg-0">
                <div class="d-flex flex-wrap justify-content-center justify-content-lg-end gap-3 mb-1" style="font-size:0.9rem;color:#e2e8f0;font-weight:500;">
                    <a href="mailto:support@nooryak.com" class="text-decoration-none" style="color:inherit;">
                        <i class="bi bi-envelope me-1"></i>support@nooryak.com
                    </a>
                    <a href="tel:+916374913298" class="text-decoration-none" style="color:inherit;">
                        <i class="bi bi-telephone me-1"></i>+91 63749 13298
                    </a>
                </div>
                <div class="glass-footer-text">
                    <?= $footer ?>
                </div>
            </div>

        </div>
    </div>
</footer>

<!-- Demo Site Disclaimer Modal -->
<div class="modal fade" id="nyDisclaimerModal" tabindex="-1" aria-labelledby="nyDisclaimerModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="background:#131633;color:#f1f5f9;border:1px solid rgba(255,255,255,0.16);border-radius:1.25rem;">
            <div class="modal-header border-bottom border-white border-opacity-10">
                <h5 class="modal-title fw-bold d-flex align-items-center gap-2 text-white" id="nyDisclaimerModalLabel">
                    <i class="bi bi-exclamation-triangle-fill text-warning"></i>
                    <span>Demonstration Notice &amp; Disclaimer</span>
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" style="line-height:1.7;color:#e2e8f0;font-size:0.95rem;">
                <p class="mb-3">
                    <strong>Nooryak-Network</strong> is a <strong>demonstration &amp; showcase website</strong> created solely for software demonstration, UI/UX preview, and technical evaluation purposes.
                </p>
                <ul class="ps-3 mb-3">
                    <li class="mb-2">This is <strong>not a live commercial client platform</strong> or an active public MLM/investment offering.</li>
                    <li class="mb-2">All products, INR (&#8377;) prices, referral trees, wallet balances, and payout flows shown here are simulated demo data.</li>
                    <li>No real financial solicitation, income guarantee, or binding legal offer is made through this demonstration site.</li>
                </ul>
                <div class="p-3 rounded-3 small" style="background:rgba(245,158,11,0.12);border:1px solid rgba(251,191,36,0.3);color:#fde68a;">
                    <i class="bi bi-shield-check me-1"></i> Intended strictly for preview &amp; evaluation.
                </div>
            </div>
            <div class="modal-footer border-top border-white border-opacity-10">
                <button type="button" class="btn ny-nav-cta px-4" data-bs-dismiss="modal">I Understand</button>
            </div>
        </div>
    </div>
</div>

<!-- Bootstrap 5 JS Files -->
<script src="<?= base_url('assets/template/js/jquery-3.6.0.min.js'); ?>?v=<?= av() ?>"></script>
<script src="<?= base_url('assets/template/js/bootstrap.bundle.min.js'); ?>?v=<?= av() ?>"></script>

<script src="<?= base_url('assets/template/js/main.js') ?>?v=<?= av() ?>"></script>

<?php include __DIR__ . "/../cookies_consent.php"; ?>

<!-- reCAPTCHA -->
<?= render_recaptcha_scripts(['login', 'forgot']) ?>

<!-- Theme 13: Glass Pro JS -->
<script src="<?= base_url('assets/login/index13/js/theme.js') ?>?v=<?= av() ?>"></script>
<script src="<?= base_url('assets/template/js/front-dark-mode.js') ?>?v=<?= av() ?>"></script>

</body>
</html>
