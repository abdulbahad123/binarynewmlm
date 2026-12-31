<?php
/**
 * Starter 2026 — Checkout Page
 *
 * @contract  Store API v1 — page: checkout
 * @endpoint  GET store/api/v1/pages/checkout
 *
 * GLOBALS  $store_setting, $client, $home_link, $base_url, $googlerecaptcha
 *
 * PAGE VARIABLES
 *   $products               array        Cart items
 *   $totals                 array        Subtotal, shipping, coupon, grand_total
 *   $is_logged              array|false  Logged-in customer (false = guest)
 *   $settings               array        Store settings
 *   $paymentsetting         array        Enabled payment methods and public keys
 *   $allow_shipping         bool         Whether shipping is required for this order
 *   $allow_upload_file      bool         Whether proof-of-payment upload is enabled
 *   $shipping_error_message string       Error shown when shipping is unavailable to user country
 *   $show_blue_message      bool         Show shipping restriction notice
 *   $is_guest_flow          bool         Whether this is a guest checkout session
 *   $confirm_html           string       Pre-rendered payment confirmation step HTML
 *   $order_comment_setting  array        Order comment/note configuration
 *   $checkout_url           string       Form POST action URL
 *   $cart_update_url        string       URL for cart quantity-update AJAX calls
 *   $sub_total              string       Formatted subtotal (before shipping/tax)
 *   $total                  string       Formatted total (alias of sub_total at checkout stage)
 *
 * PARTIALS INCLUDED
 *   checkout_cart.php      — cart summary sidebar
 *   checkout_shipping.php  — shipping address step
 *   checkout_confirm.php   — order confirmation step
 *   payment_methods.php    — payment method selector
 */
$currency = $store_currency ?? ($store_setting['currency_sign'] ?? '₹');
$is_rtl = (isset($store_setting['store_direction']) && $store_setting['store_direction'] == 'rtl');
?>

<link rel="stylesheet" href="<?= base_url('assets/plugins/tel/css/intlTelInput.css') ?>?v=<?= av() ?>">
<script src="<?= base_url('assets/plugins/tel/js/intlTelInput.js') ?>"></script>

<div class="container">
    <nav class="s26-breadcrumb" aria-label="Breadcrumb">
        <a href="<?= $home_link ?? $base_url ?>"><?= __('store.home') ?? 'Home' ?></a>
        <span class="separator"><i class="fas fa-chevron-right"></i></span>
        <a href="<?= $base_url ?>cart"><?= __('store.cart') ?? 'Cart' ?></a>
        <span class="separator"><i class="fas fa-chevron-right"></i></span>
        <span class="current"><?= __('store.checkout') ?? 'Checkout' ?></span>
    </nav>
</div>

<!-- ═══════════════ CHECKOUT PROGRESS STEPS ═══════════════ -->
<div class="container">
    <div class="s26-checkout-steps">
        <div class="s26-checkout-step completed" data-step="1">
            <div class="s26-checkout-step__icon">
                <i class="fas fa-shopping-bag"></i>
            </div>
            <span class="s26-checkout-step__label"><?= __('store.cart') ?? 'Cart' ?></span>
        </div>
        <div class="s26-checkout-step__line completed"></div>
        <div class="s26-checkout-step active" data-step="2">
            <div class="s26-checkout-step__icon">
                <i class="fas fa-truck"></i>
            </div>
            <span class="s26-checkout-step__label"><?= __('store.shipping') ?? 'Shipping' ?></span>
        </div>
        <div class="s26-checkout-step__line"></div>
        <div class="s26-checkout-step" data-step="3">
            <div class="s26-checkout-step__icon">
                <i class="fas fa-credit-card"></i>
            </div>
            <span class="s26-checkout-step__label"><?= __('store.payment') ?? 'Payment' ?></span>
        </div>
        <div class="s26-checkout-step__line"></div>
        <div class="s26-checkout-step" data-step="4">
            <div class="s26-checkout-step__icon">
                <i class="fas fa-check-circle"></i>
            </div>
            <span class="s26-checkout-step__label"><?= __('store.confirm') ?? 'Confirm' ?></span>
        </div>
    </div>
</div>

<section class="s26-checkout-page">
    <div class="container">

        <?php if (!$is_logged) { ?>
        <!-- ═══════════════ AUTH SECTION ═══════════════ -->
        <div class="s26-checkout-auth" id="s26-auth-section" style="<?= !empty($is_guest_flow) ? 'display:none' : '' ?>">
            <div class="s26-checkout-card">
                <div class="s26-checkout-card__header">
                    <i class="fas fa-user-circle"></i>
                    <h3><?= __('store.personal_details') ?? 'Personal Details' ?></h3>
                </div>
                <?php
                    // $googlerecaptcha is provided by Storeapp::view()
                ?>
                <div class="s26-checkout-card__body">
                    <style>
                        .s26-auth-shell {
                            max-width: 720px;
                            margin: 0 auto;
                            background: linear-gradient(180deg, #f8fafc 0%, #ffffff 100%);
                            border: 1px solid #e2e8f0;
                            border-radius: 18px;
                            padding: 28px 32px;
                            box-shadow: 0 10px 30px rgba(15, 23, 42, 0.06);
                        }
                        @media (max-width: 576px) {
                            .s26-auth-shell { padding: 20px 16px; }
                        }
                        .s26-auth-tabs {
                            display: flex;
                            gap: 8px;
                            background: #e2e8f0;
                            padding: 5px;
                            border-radius: 12px;
                            margin: 0 auto 24px;
                        }
                        .s26-auth-tab-btn {
                            flex: 1;
                            border: 0;
                            background: transparent;
                            padding: 12px 16px;
                            border-radius: 9px;
                            font-weight: 600;
                            font-size: 0.95rem;
                            color: #475569;
                            cursor: pointer;
                            transition: all 0.2s ease;
                            display: flex;
                            align-items: center;
                            justify-content: center;
                            gap: 8px;
                        }
                        .s26-auth-tab-btn.active {
                            background: linear-gradient(135deg, #6366f1, #4f46e5);
                            color: #ffffff;
                            box-shadow: 0 4px 12px rgba(79, 70, 229, 0.28);
                        }
                        .s26-pw-wrap {
                            position: relative;
                        }
                        .s26-pw-wrap .s26-form-control {
                            padding-right: 42px;
                        }
                        .s26-pw-toggle {
                            position: absolute;
                            right: 12px;
                            top: 50%;
                            transform: translateY(-50%);
                            border: 0;
                            background: transparent;
                            color: #64748b;
                            cursor: pointer;
                            padding: 4px;
                            line-height: 1;
                        }
                        .s26-pw-toggle:hover {
                            color: #4f46e5;
                        }
                    </style>

                    <div class="s26-auth-shell">
                        <div class="s26-auth-tabs" role="tablist">
                            <button type="button" class="s26-auth-tab-btn active" data-checkout-auth-tab="login">
                                <i class="fas fa-sign-in-alt"></i>
                                <?= __('store.login_with_existing_account') ?? 'Login' ?>
                            </button>
                            <button type="button" class="s26-auth-tab-btn" data-checkout-auth-tab="register">
                                <i class="fas fa-user-plus"></i>
                                <?= __('store.create_a_new_account') ?? 'Create New Account' ?>
                            </button>
                        </div>

                        <!-- Login -->
                        <div id="checkout-auth-panel-login" class="s26-auth-box border-0 p-0 shadow-none bg-transparent">
                            <form id="login-form">
                                <input type="hidden" name="store_checkout" value="1">
                                <div class="mb-3">
                                    <label class="s26-form-label"><?= __('store.username') ?? 'Username' ?></label>
                                    <input type="text" name="username" class="s26-form-control" placeholder="<?= __('store.username') ?>">
                                </div>
                                <div class="mb-3">
                                    <label class="s26-form-label"><?= __('store.password') ?? 'Password' ?></label>
                                    <div class="s26-pw-wrap">
                                        <input type="password" name="password" class="s26-form-control" placeholder="<?= __('store.password') ?>">
                                        <button type="button" class="s26-pw-toggle" aria-label="Toggle password visibility">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                    </div>
                                </div>
                                <?php if (isset($googlerecaptcha['client_login']) && $googlerecaptcha['client_login']) { ?>
                                <div class="mb-3">
                                    <div class="g-recaptcha" id='client_login'></div>
                                    <input type="hidden" name="captch_response">
                                </div>
                                <?php } ?>
                                <button type="submit" class="s26-btn-primary w-100 justify-content-center py-2">
                                    <i class="fas fa-sign-in-alt me-1"></i> <?= __('store.login') ?? 'Login' ?>
                                </button>
                            </form>
                            <div class="text-center mt-3 small text-muted">
                                New here? <a href="#" class="fw-semibold text-primary" onclick="document.querySelector('[data-checkout-auth-tab=\'register\']').click(); return false;">Create a new account</a> to purchase &amp; join.
                            </div>
                        </div>

                        <!-- Register -->
                        <div id="checkout-auth-panel-register" class="s26-auth-box border-0 p-0 shadow-none bg-transparent d-none">
                            <form id="register-form">
                                <input type="hidden" name="store_checkout" value="1">
                                <input type="hidden" name="PhoneNumberInput" value="">
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="s26-form-label"><?= __('store.first_name') ?></label>
                                        <input type="text" name="f_name" class="s26-form-control" placeholder="<?= __('store.first_name') ?>">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="s26-form-label"><?= __('store.last_name') ?></label>
                                        <input type="text" name="l_name" class="s26-form-control" placeholder="<?= __('store.last_name') ?>">
                                    </div>
                                </div>
                                <div class="row g-3 mt-1">
                                    <div class="col-md-6">
                                        <label class="s26-form-label"><?= __('store.username') ?></label>
                                        <input type="text" name="username" class="s26-form-control" placeholder="<?= __('store.username') ?>">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="s26-form-label"><?= __('store.email') ?></label>
                                        <input type="email" name="email" class="s26-form-control" placeholder="<?= __('store.email') ?>">
                                    </div>
                                </div>
                                <div class="row g-3 mt-1 mb-3">
                                    <div class="col-md-6">
                                        <label class="s26-form-label"><?= __('store.phone_number') ?></label>
                                        <input type="text" name="phone" id="phoneregister" onkeypress="return isNumberKey(event);" class="s26-form-control">
                                    </div>
                                    <?php
                                        $CI_ref =& get_instance();
                                        $CI_ref->load->model('Cart');
                                        $CI_ref->load->model('Mlm_rules_model');
                                        $lockedRefId = (int)$CI_ref->Cart->getReferId();
                                        $lockedRefCode = $lockedRefId > 0 ? $CI_ref->Mlm_rules_model->ensureUserReferralCode($lockedRefId) : '';
                                    ?>
                                    <div class="col-md-6">
                                        <label class="s26-form-label">
                                            Referral Code <?= $lockedRefId > 0 ? '' : '(Optional)' ?>
                                        </label>
                                        <input type="text"
                                               name="referral_code"
                                               class="s26-form-control"
                                               value="<?= htmlspecialchars($lockedRefCode) ?>"
                                               placeholder="Enter referral code if any"
                                               <?= $lockedRefId > 0 ? 'readonly style="background:#f1f5f9;cursor:not-allowed;"' : '' ?>>
                                        <?php if ($lockedRefId > 0): ?>
                                            <small class="text-success d-block mt-1"><i class="fas fa-lock me-1"></i>Referral locked from invite link</small>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                <script type="text/javascript">
                                    var tel_inputre = intlTelInput(document.querySelector("#phoneregister"), {
                                        initialCountry: "in",
                                        preferredCountries: ["in", "us", "gb", "ae"],
                                        utilsScript: "<?= base_url('/assets/plugins/tel/js/utils.js?1562189064761') ?>",
                                        separateDialCode: true,
                                        dropdownContainer: document.body,
                                        placeholderNumberType: "MOBILE",
                                        autoPlaceholder: "aggressive"
                                    });
                                </script>
                                <div class="row g-3 mt-1 mb-3">
                                    <div class="col-12">
                                        <label class="s26-form-label"><?= __('store.address') ?? 'Address' ?></label>
                                        <input type="text" name="address" class="s26-form-control" placeholder="<?= __('store.address') ?? 'Full street address' ?>">
                                    </div>
                                    <div class="col-md-4">
                                        <label class="s26-form-label"><?= __('store.city') ?? 'City' ?></label>
                                        <input type="text" name="city" class="s26-form-control" placeholder="<?= __('store.city') ?? 'City' ?>">
                                    </div>
                                    <div class="col-md-4">
                                        <label class="s26-form-label"><?= __('store.state') ?? 'State' ?></label>
                                        <input type="text" name="state" class="s26-form-control" placeholder="<?= __('store.state') ?? 'State' ?>">
                                    </div>
                                    <div class="col-md-4">
                                        <label class="s26-form-label"><?= __('store.postal_code') ?? 'PIN / Postal Code' ?></label>
                                        <input type="text" name="zip_code" class="s26-form-control" placeholder="<?= __('store.postal_code') ?? 'PIN Code' ?>">
                                    </div>
                                </div>
                                <div class="row g-3 mb-3">
                                    <div class="col-md-6">
                                        <label class="s26-form-label"><?= __('store.password') ?></label>
                                        <div class="s26-pw-wrap">
                                            <input type="password" name="password" class="s26-form-control" placeholder="<?= __('store.password') ?>">
                                            <button type="button" class="s26-pw-toggle" aria-label="Toggle password visibility">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="s26-form-label"><?= __('store.confirm_password') ?></label>
                                        <div class="s26-pw-wrap">
                                            <input type="password" name="c_password" class="s26-form-control" placeholder="<?= __('store.confirm_password') ?>">
                                            <button type="button" class="s26-pw-toggle" aria-label="Toggle password visibility">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                                <?php if (isset($googlerecaptcha['client_register']) && $googlerecaptcha['client_register']) { ?>
                                <div class="mb-3">
                                    <div class="g-recaptcha" id='client_register'></div>
                                    <input type="hidden" name="captch_response">
                                </div>
                                <?php } ?>
                                <?php if (
                                    (isset($googlerecaptcha['client_register']) && $googlerecaptcha['client_register']) ||
                                    (isset($googlerecaptcha['client_login']) && $googlerecaptcha['client_login'])
                                ) { ?>
                                <script async defer src='https://www.google.com/recaptcha/api.js?onload=onloadCallback&render=explicit'></script>
                                <script type="text/javascript">
                                    var gcaptch = {};
                                    var onloadCallback = function() {
                                        var recaptchas = document.querySelectorAll('div[class=g-recaptcha]');
                                        for (var i = 0; i < recaptchas.length; i++) {
                                            gcaptch[recaptchas[i].id] = grecaptcha.render(recaptchas[i].id, {
                                                'sitekey' : '<?= $googlerecaptcha['sitekey'] ?>',
                                            });
                                        }
                                    }
                                </script>
                                <?php } ?>
                                <button type="submit" class="s26-btn-primary w-100 justify-content-center py-2">
                                    <i class="fas fa-user-plus me-1"></i> <?= __('store.register') ?? 'Register & Continue' ?>
                                </button>
                                <div class="text-center mt-3 small text-muted">
                                    Already have an account? <a href="#" class="fw-semibold text-primary" onclick="document.querySelector('[data-checkout-auth-tab=\'login\']').click(); return false;">Login here</a>.
                                </div>
                            </form>
                        </div>
                    </div>

                    <script type="text/javascript">
                        document.querySelectorAll('[data-checkout-auth-tab]').forEach(function(btn) {
                            btn.addEventListener('click', function() {
                                var target = this.getAttribute('data-checkout-auth-tab');
                                document.querySelectorAll('[data-checkout-auth-tab]').forEach(function(b) {
                                    b.classList.toggle('active', b.getAttribute('data-checkout-auth-tab') === target);
                                });
                                document.getElementById('checkout-auth-panel-login').classList.toggle('d-none', target !== 'login');
                                document.getElementById('checkout-auth-panel-register').classList.toggle('d-none', target !== 'register');
                            });
                        });

                        document.querySelectorAll('.s26-pw-toggle').forEach(function(btn) {
                            btn.addEventListener('click', function() {
                                var input = this.parentElement.querySelector('input');
                                var icon = this.querySelector('i');
                                if (!input) return;
                                var isPwd = input.type === 'password';
                                input.type = isPwd ? 'text' : 'password';
                                if (icon) {
                                    icon.classList.toggle('fa-eye', !isPwd);
                                    icon.classList.toggle('fa-eye-slash', isPwd);
                                }
                            });
                        });
                    </script>
                </div>
            </div>
        </div>
        <?php } ?>

        <!-- ═══════════════ RESPONSIVE 2-COL CHECKOUT (hidden until logged in) ═══════════════ -->
        <div class="checkout-main-grid" style="<?= (!$is_logged && empty($is_guest_flow)) ? 'display:none;' : '' ?>">
        <?php
            $CI_chk =& get_instance();
            $CI_chk->load->model('Mlm_rules_model');
            $CI_chk->load->model('Cart');
            $mlmCheckoutRules = $CI_chk->Mlm_rules_model->getSettings();
            $loggedBuyer = $CI_chk->Cart->is_logged();
            $loggedBuyerId = !empty($loggedBuyer['id']) ? (int)$loggedBuyer['id'] : 0;
            $minPurchaseReq = $CI_chk->Mlm_rules_model->isMinPurchaseRequiredForUser($loggedBuyerId) ? (float)($mlmCheckoutRules['min_purchase_amount'] ?? 0) : 0;
            $currentGrandTotal = isset($totals['total']['amount']) ? (float)$totals['total']['amount'] : 0;
            if ($currentGrandTotal <= 0 && !empty($totals)) {
                $lastTot = end($totals);
                $currentGrandTotal = (float)($lastTot['amount'] ?? 0);
            }
            $belowMinPurchase = ($minPurchaseReq > 0 && $currentGrandTotal < $minPurchaseReq);
            $shortBy = max(0, $minPurchaseReq - $currentGrandTotal);
        ?>
        <div class="alert ny-persist-alert d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4 shadow-sm <?= $belowMinPurchase ? '' : 'd-none' ?>" id="min-purchase-warning-banner" style="border-radius:14px;background:linear-gradient(135deg,#fffbeb 0%,#fef3c7 100%);border:1px solid rgba(245,158,11,0.45);padding:14px 18px;">
            <div class="d-flex align-items-center gap-3">
                <span class="d-inline-flex align-items-center justify-content-center rounded-circle flex-shrink-0" style="width:42px;height:42px;background:rgba(245,158,11,0.2);color:#d97706;">
                    <i class="fas fa-exclamation-triangle fa-lg"></i>
                </span>
                <div>
                    <div class="fw-bold" style="color:#92400e;font-size:15px;">Minimum Purchase Required: <?= c_format($minPurchaseReq, true, false, true) ?></div>
                    <div class="small" style="color:#78350f;">Please add <strong id="min-purchase-short-amt"><?= c_format($shortBy, true, false, true) ?></strong> more to proceed with checkout and activate your membership.</div>
                </div>
            </div>
            <a href="<?= $base_url ?>category" class="btn btn-warning btn-sm fw-semibold px-3 py-2 text-dark flex-shrink-0" style="border-radius:8px;">
                <i class="fas fa-plus-circle me-1"></i> Shop More Products
            </a>
        </div>

        <div class="row g-4 align-items-start">
        <div class="col-lg-5 cart-wrapper">
            <div class="s26-checkout-card checkout-setp cart-step">
                <div class="s26-checkout-card__header">
                    <i class="fas fa-receipt"></i>
                    <h3><?= __('store.purchase_of_details') ?? 'Order Summary' ?></h3>
                </div>
                <div class="s26-checkout-card__body">
                    <div class="cart-loader"></div>
                    <div class="cart-body"></div>
                </div>
            </div>
        </div>

        <!-- ═══════════════ SHIPPING & PAYMENT FORM (Right Column) ═══════════════ -->
        <div class="col-lg-7 non-confirm">
            <?php if(!empty($is_guest_flow) || $allow_shipping){ ?>
            <div class="checkout-form" <?= (!$is_logged) ? (empty($is_guest_flow) ? 'style="display:none;"' : "") : ""; ?>>
                <div class="s26-checkout-card checkout-setp shipping-step">
                    <div class="s26-checkout-card__header">
                        <i class="fas fa-map-marker-alt"></i>
                        <h3><?php echo $allow_shipping == 1 ? __('store.billing_shipping_address') : __('store.billing_address'); ?></h3>
                    </div>
                    <div class="s26-checkout-card__body">
                        <?php if(isset($shipping_error_message) && $shipping_error_message !== ''){ ?>
                            <div class="alert alert-danger s26-alert">
                                <i class="fas fa-exclamation-triangle"></i>
                                <?= htmlspecialchars($shipping_error_message) ?>
                            </div>
                        <?php } ?>
                        <div class="cart-loader"></div>
                        <div class="cart-body">
                            <?php if (!$allow_shipping && !$is_logged): ?>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="s26-form-label"><?= __('store.enter_your_first_name') ?></label>
                                        <input type="text" placeholder="<?= __('store.enter_your_first_name') ?>" name="firstname" class="s26-form-control" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="s26-form-label"><?= __('store.enter_your_last_name') ?></label>
                                        <input type="text" placeholder="<?= __('store.enter_your_last_name') ?>" name="lastname" class="s26-form-control" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="s26-form-label"><?= __('store.enter_your_email_address') ?></label>
                                        <input type="email" placeholder="<?= __('store.enter_your_email_address') ?>" name="email" class="s26-form-control" required>
                                        <input type="hidden" name="classified_checkout" value="1">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="s26-form-label"><?= __('store.phone') ?></label>
                                        <input type="hidden" id="phonenumber-input" name='PhoneNumberInput' value="" class="s26-form-control">
                                        <div>
                                            <input onkeypress="return isNumberKey(event);" id="phoneguest" placeholder="<?= __('store.phone') ?>" class="s26-form-control" type="text" name="phone" value="">
                                        </div>
                                    </div>
                                    <script type="text/javascript">
                                        var tel_input = intlTelInput(document.querySelector("#phoneguest"), {
                                            initialCountry: "auto",
                                            utilsScript: "<?= base_url() ?>assets/plugins/tel/js/utils.js?1562189064761",
                                            separateDialCode: true,
                                            dropdownContainer: document.body,
                                            placeholderNumberType: "MOBILE",
                                            autoPlaceholder: "aggressive",
                                            geoIpLookup: function(success, failure) {
                                                $.get("https://ipinfo.io", function() {}, "jsonp").always(function(resp) {
                                                    var countryCode = (resp && resp.country) ? resp.country : "";
                                                    success(countryCode);
                                                });
                                            },
                                        });
                                    </script>
                                </div>
                            </div>
                            <?php endif ?>
                        </div>
                    </div>
                </div>
            </div>
            <?php } ?>

            <!-- ═══════════════ PAYMENT SECTION (Right Column) ═══════════════ -->
            <?php
            $check_total_for_skip_payment = 1;
            foreach ($totals as $key => $value) {
                $check_total_for_skip_payment = $value['amount'];
            }

            if($check_total_for_skip_payment > 0) { ?>
            <div class="checkout-payments <?= (!empty($is_guest_flow) || $allow_shipping) ? 'mt-4' : '' ?>" <?= (!$is_logged) ? (empty($is_guest_flow) ? 'style="display:none;"' : "") : ""; ?>>
                <div class="s26-checkout-card checkout-setp">
                    <div class="s26-checkout-card__header">
                        <i class="fas fa-credit-card"></i>
                        <h3><?= __('store.payment_methods') ?? 'Payment Method' ?></h3>
                    </div>
                    <div class="s26-checkout-card__body">
                        <div class="dynamic-payment"></div>

                        <?php if($allow_upload_file){ ?>
                        <div class="s26-file-upload mt-4">
                            <p class="s26-form-label">
                                <i class="fas fa-paperclip"></i>
                                <?= __('store.add_files_to_your_order') ?>
                                <small class="text-muted d-block">(gif, jpeg, jpg, png, pdf, doc, docx, zip, tar)</small>
                            </p>
                            <link rel="stylesheet" type="text/css" href="<?= base_url('assets/template/css/jquery.uploadPreviewer.css') ?>?v=<?= av() ?>">
                            <div class="s26-upload-zone">
                                <div class="s26-upload-btn">
                                    <i class="fas fa-cloud-upload-alt"></i>
                                    <?= __('store.order_upload_file') ?? 'Upload Files' ?>
                                    <input type="file" class="downloadable_file_input" multiple="">
                                </div>
                                <div id="priview-table" class="table-responsive mt-3" style="display:none;">
                                    <table class="table table-sm"><tbody></tbody></table>
                                </div>
                            </div>
                        </div>
                        <?php } ?>

                        <!-- Order Comment -->
                        <div class="s26-order-comment mt-4">
                            <label class="s26-form-label" for="orderComment">
                                <i class="fas fa-comment-dots me-1"></i>
                                <?= __('store.order_comments') ?? 'Order Notes' ?>
                            </label>
                            <textarea name="order_comment" id="orderComment" class="s26-form-control" rows="3" placeholder="<?= __('store.order_comments') ?? 'Notes about your order...' ?>"></textarea>
                        </div>

                        <!-- Agree + Confirm Section -->
                        <div class="s26-checkout-confirm-wrap mt-4">
                            <div class="s26-agree-row">
                                <div class="form-check d-flex align-items-start gap-2">
                                    <input type="checkbox" class="form-check-input s26-agree-check" id="customCheck" name="agree" value="1">
                                    <label class="form-check-label s26-agree-label" for="customCheck"><?= __('store.agree_text') ?></label>
                                </div>
                            </div>

                            <div class="warning-div mt-3"></div>

                            <div class="mt-4">
                                <div id="below-min-alert" class="alert alert-danger ny-persist-alert small mb-3 <?= $belowMinPurchase ? '' : 'd-none' ?>">
                                    <i class="fas fa-ban me-1"></i>
                                    Order total is below the minimum required purchase of <strong><?= c_format($minPurchaseReq, true, false, true) ?></strong>.
                                </div>
                                <button type="button" class="s26-btn-primary s26-btn--lg w-100 justify-content-center confirm-order" <?= $belowMinPurchase ? 'disabled style="opacity:0.55;cursor:not-allowed;"' : '' ?>>
                                    <i class="fas fa-lock me-2"></i>
                                    <?= __('store.confirm_and_pay') ?? 'Confirm & Pay' ?>
                                </button>
                                <p class="s26-secure-note text-center mt-3">
                                    <i class="fas fa-shield-alt me-1"></i>
                                    <?= __('store.secure_checkout') ?? 'Your payment information is encrypted and secure.' ?>
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php } else { ?>
            <div class="checkout-payments <?= (!empty($is_guest_flow) || $allow_shipping) ? 'mt-4' : '' ?>" <?= (!$is_logged) ? (empty($is_guest_flow) ? 'style="display:none;"' : "") : ""; ?>>
                <div class="s26-checkout-card checkout-setp">
                    <div class="s26-checkout-card__body">
                        <div class="s26-checkout-confirm-wrap">
                            <div class="s26-agree-row">
                                <div class="form-check d-flex align-items-start gap-2">
                                    <input type="checkbox" class="form-check-input s26-agree-check" id="customCheck" name="agree" value="1">
                                    <label class="form-check-label s26-agree-label" for="customCheck"><?= __('store.agree_text') ?></label>
                                </div>
                            </div>
                            <div class="warning-div mt-3"></div>
                            <div class="mt-4">
                                <button type="button" class="s26-btn-primary s26-btn--lg w-100 justify-content-center confirm-order">
                                    <i class="fas fa-check-circle me-2"></i>
                                    <?= __('store.confirm_order') ?? 'Confirm Order' ?>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php } ?>
        </div>
        </div>
        </div>

        <!-- ═══════════════ CONFIRM STEP (hidden by default) ═══════════════ -->
        <div class="confirm-checkout" style="display:none;">
            <div class="row g-4 align-items-start mt-2">
                <!-- Left Column: Product & Order Summary -->
                <div class="col-lg-5">
                    <div class="s26-checkout-card checkout-setp">
                        <div class="s26-checkout-card__header">
                            <i class="fas fa-shopping-bag text-primary"></i>
                            <h3><?= __('store.order_summary') ?? 'Order Summary' ?></h3>
                        </div>
                        <div class="s26-checkout-card__body">
                            <?php if (!empty($products)): ?>
                                <div class="d-flex flex-column gap-3 mb-3">
                                    <?php foreach ($products as $prod): ?>
                                        <div class="d-flex align-items-center gap-3 pb-3 border-bottom">
                                            <?php
                                                $pImg = !empty($prod['product_featured_image'])
                                                    ? base_url('assets/images/product/upload/thumb/' . $prod['product_featured_image'])
                                                    : base_url('assets/images/no_product_image.png');
                                            ?>
                                            <img src="<?= $pImg ?>" alt="<?= htmlspecialchars($prod['product_name'] ?? '') ?>" class="rounded-2 border" style="width:56px;height:56px;object-fit:cover;flex-shrink:0;">
                                            <div class="flex-grow-1 min-w-0">
                                                <div class="fw-semibold text-dark text-truncate"><?= htmlspecialchars($prod['product_name'] ?? '') ?></div>
                                                <small class="text-muted">Qty: <?= (int)($prod['quantity'] ?? 1) ?> &times; <?= c_format($prod['product_price'] ?? 0) ?></small>
                                            </div>
                                            <div class="fw-bold text-dark text-nowrap"><?= c_format($prod['total'] ?? 0) ?></div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            <?php endif; ?>

                            <?php if (!empty($totals)): ?>
                                <div class="d-flex flex-column gap-2">
                                    <?php foreach ($totals as $tKey => $tVal):
                                        $isGrand = ($tKey === 'total');
                                    ?>
                                        <div class="d-flex justify-content-between align-items-center <?= $isGrand ? 'pt-2 mt-1 border-top fw-bold fs-5 text-primary' : 'small text-muted' ?>">
                                            <span><?= htmlspecialchars($tVal['title'] ?? ucfirst($tKey)) ?></span>
                                            <span><?= c_format($tVal['amount'] ?? 0) ?></span>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <!-- Right Column: Payment Gateway & Proof Upload -->
                <div class="col-lg-7">
                    <div class="s26-checkout-card checkout-setp confirm-step">
                        <div class="s26-checkout-card__header">
                            <i class="fas fa-qrcode text-primary"></i>
                            <h3><?= __('store.complete_your_order') ?? 'Complete Payment' ?></h3>
                        </div>
                        <div class="s26-checkout-card__body" id="checkout-confirm">
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</section>

<!-- ═══════════════ CHECKOUT JAVASCRIPT ═══════════════ -->
<script type="text/javascript">
var isGuest = '<?= !empty($is_guest_flow) ? 1 : '' ?>';
var allow_shipping = '<?= $allow_shipping ?>';

$('[name="payment_gateway"]').on('change', function(){
    if($(this).val() == 'bank_transfer'){
        $('.bank-transfer-instruction').slideDown();
    } else {
        $('.bank-transfer-instruction').slideUp();
    }
});

$(".cart-step").delegate(".btn-remove-cart", "click", function(){
    $this = $(this);
    $.ajax({
        url: $this.attr("data-href"),
        type: 'POST',
        dataType: 'json',
        success: function(json){ getCart(); }
    });
    return false;
});

$(".cart-step").on('click', '.btn-apply-coupon', function() {
    var $btn = $(this);
    var $wrap = $btn.closest('.s26-coupon-input-group');
    var coupon_code = $wrap.find('.coupon-code').val().trim();
    var product_id  = $wrap.find('.first-product-id').val();
    if (!coupon_code) return;
    $btn.prop('disabled', true).css('opacity', '0.7');
    $.ajax({
        url: '<?= base_url('store/add_coupon') ?>',
        type: 'POST',
        dataType: 'json',
        data: { coupon_code: coupon_code, product_id: product_id },
        success: function(json) {
            if (json['success']) {
                getCart();
            } else if (json['error']) {
                $(".cart-step .coupon-msg").html('<span style="color:#ef4444">' + json['error'] + '</span>');
                $btn.prop('disabled', false).css('opacity', '1');
            }
        },
        error: function() {
            $btn.prop('disabled', false).css('opacity', '1');
        }
    });
});

$(".cart-step").on('click', '.btn-remove-coupon', function(e) {
    e.preventDefault();
    $.ajax({
        url: '<?= base_url('store/clear_coupon') ?>',
        type: 'POST',
        dataType: 'json',
        success: function() {
            getCart();
            if (typeof updateCart === 'function') {
                updateCart();
            }
        }
    });
});

var xhr;
$(".cart-step").delegate(".qty-input", "change", function(){
    if(xhr && xhr.readyState != 4) xhr.abort();
    $this = $(this);
    xhr = $.ajax({
        url: '<?= $cart_update_url ?>',
        type: 'POST',
        dataType: 'json',
        data: $("#checkout-cart-form").serialize(),
        success: function(json){
            getCart();
            updateCart();
            if(json.success == false){
                $(".print-message").html(
                    '<div class="alert alert-danger fade show rounded shadow d-flex align-items-center" role="alert">' +
                    '<i class="bi bi-exclamation-triangle-fill mr-2 flex-shrink-0"></i>' +
                    '<strong class="flex-grow-1">' + json['message'] + '</strong>' +
                    '<button type="button" class="close ml-2 flex-shrink-0" onclick="$(this).closest(\'.alert\').fadeOut(300,function(){$(this).remove()})" aria-label="Close"><span aria-hidden="true">&times;</span></button>' +
                    '</div>'
                );
                removeAlertsAfterTimeout();
            }
        }
    });
    return false;
});

var cart_xhr;
function getCart() {
    if(cart_xhr && cart_xhr.readyState != 4) cart_xhr.abort();
    cart_xhr = $.ajax({
        url: '<?= base_url('store/checkout-cart') ?>',
        type: 'POST',
        dataType: 'html',
        beforeSend: function(){
            $(".cart-step .cart-body").html('<div class="text-center p-4"><div class="spinner-border spinner-border-sm text-primary"></div> <span class="text-muted ms-2"><?= __('store.loading') ?? 'Loading...' ?></span></div>');
        },
        success: function(html){
            $(".cart-step .cart-body").html(html);
            syncMinPurchaseState();
        },
        error: function(){ $(".cart-step .cart-body").html('<div class="text-danger p-3"><?= __('store.error_updating_cart') ?? 'Error updating cart.' ?></div>'); }
    });
}

function getShipping(countryCode) {
    countryCode = countryCode || null;
    if(countryCode != null) {
        $(".shipping-step .cart-body").load('<?= base_url('store/checkout_shipping') ?>/' + countryCode);
    } else {
        $(".shipping-step .cart-body").load('<?= base_url('store/checkout_shipping') ?>');
    }
}

function getPaymentMethods(){
    $.ajax({
        url: '<?= base_url('store/get_payment_mothods') ?>',
        type: 'POST',
        dataType: 'json',
        data: { data: $("#checkout-cart-form").serialize() },
        success: function(json){ $(".dynamic-payment").html(json['html']); }
    });
}

<?php if(!$allow_shipping){ ?>
    getCart();
<?php } ?>
if(allow_shipping) getShipping();
getPaymentMethods();

$('.shipping-step').delegate('[name="country"]', "change", function(){
    $this = $(this);
    let countryCode = $(this).val();
    if(isGuest) renderStateAndCart(countryCode);
    else getShipping(countryCode);
});

function renderStateAndCart(countryCode) {
    $.ajax({
        url: '<?= base_url('store/getState') ?>',
        type: 'POST',
        dataType: 'json',
        data: { id: countryCode, checkShipping: true },
        beforeSend: function(){ $('[name="state"]').prop("disabled", true); },
        complete: function(){ $('[name="state"]').prop("disabled", false); },
        success: function(json){
            $(".shipping-warning").html('');
            var html = '<option value=""><?= __('store.select_state') ?></option>';
            $.each(json['states'], function(i,j){
                var s = '';
                if(selected_state && selected_state == j['id']){ s = 'selected'; selected_state = 0; }
                html += "<option " + s + " value='" + j['id'] + "'>" + j['name'] + "</option>";
            });
            $('[name="state"]').html(html);
            getCart();
        }
    });
}

$(".confirm-order").on('click', function(){
    let phoneNumberInp = null;
    if($("#phone").length) phoneNumberInp = $("#phone");
    else if($("#phoneguest").length) phoneNumberInp = $("#phoneguest");

    if(phoneNumberInp !== null) {
        var errorMap = ['<?= __('store.invalid_number') ?>','<?= __('store.invalid_country_code') ?>','<?= __('store.too_short') ?>','<?= __('store.too_long') ?>','<?= __('store.invalid_number') ?>'];
        var is_valid = false;
        var errorInnerHTML = '';
        if (phoneNumberInp.val().trim()) {
            if (tel_input.isValidNumber()) {
                is_valid = true;
                tel_input.setNumber(phoneNumberInp.val().trim());
                $("#phonenumber-input").val("+" + tel_input.getSelectedCountryData().dialCode + ' ' + phoneNumberInp.val().trim());
            } else {
                var errorCode = tel_input.getValidationError();
                errorInnerHTML = errorMap[errorCode];
            }
        } else {
            errorInnerHTML = '<?= __('store.mobile_number_is_required') ?>';
        }
        $(".checkout-form .text-danger").remove();
        if(!is_valid){
            phoneNumberInp.parents(".form-group").addClass("has-error");
            phoneNumberInp.parents(".form-group").find('> div').after("<span class='text-danger'>" + errorInnerHTML + "</span>");
            return false;
        }
    }

    $this = $(this);
    $container = $(".checkout-setp");
    var formData = new FormData();
    $container.find("input[type=text],input[type=email],input[type=tel],input[type=hidden],input[type=file],select,input[type=checkbox]:checked,input[type=radio]:checked,textarea").each(function(i,j){
        formData.append($(j).attr("name"), $(j).val());
    });
    if(typeof fileArray != 'undefined'){
        $.each(fileArray, function(i,j){ formData.append("downloadable_file[]", j.rawData); });
    }
    formData = formDataFilter(formData);

    $.ajax({
        url: '<?= $base_url ?>confirm_order',
        type: 'POST',
        cache: false,
        contentType: false,
        processData: false,
        data: formData,
        beforeSend: function(){ $this.btn("loading"); },
        complete: function(){ $this.btn("reset"); },
        success: function(result){
            $container.find(".has-error").removeClass("has-error");
            $container.find("span.text-danger,.alert-danger").remove();
            if(IsJsonString(result)){
                var result = $.parseJSON(result);
                if(result['confirm']){
                    $("#checkout-confirm").html(result['confirm']);
                    $(".confirm-checkout").show();
                    $(".checkout-main-grid, .non-confirm, .cart-step, #min-purchase-warning-banner").hide();
                    // Update step indicators to show confirm as active
                    $(".s26-checkout-step").each(function(){
                        var step = $(this).data('step');
                        if(step < 4) $(this).removeClass('active').addClass('completed');
                        if(step == 4) $(this).addClass('active');
                    });
                    $(".s26-checkout-step__line").addClass('completed');
                    // Scroll to confirm section
                    $('html, body').animate({ scrollTop: $(".confirm-checkout").offset().top - 100 }, 400);
                }
                if(result['error']){
                    $(".warning-div").html('<div class="alert alert-danger alert-dismissible fade show"><i class="fas fa-exclamation-triangle me-2"></i>' + result['error'] + '<button type="button" onclick="$(this).parent().remove()" style="background:transparent;border:0;font-size:1.4rem;line-height:1;font-weight:700;opacity:.8;cursor:pointer;padding:0 2px;" aria-label="Close">&times;</button></div>');
                    $('html,body').animate({ scrollTop: $(".warning-div").offset().top - 80 }, 300);
                }
                if(result['errors']){
                    var unmatchedErrs = [];
                    $.each(result['errors'], function(i,j){
                        $ele = $container.find('[name="' + i + '"]');
                        if($ele.length){
                            $ele.parents(".form-group").addClass("has-error");
                            $ele.after("<span class='text-danger'>" + j + "</span>");
                        } else {
                            unmatchedErrs.push(j);
                        }
                    });
                    if (unmatchedErrs.length) {
                        var warnHtml = '<div class="alert alert-danger alert-dismissible fade show"><i class="fas fa-exclamation-triangle me-2"></i>' + unmatchedErrs.join('<br>') + '<button type="button" onclick="$(this).parent().remove()" style="background:transparent;border:0;font-size:1.4rem;line-height:1;font-weight:700;opacity:.8;cursor:pointer;padding:0 2px;" aria-label="Close">&times;</button></div>';
                        $(".warning-div").html(($(".warning-div").html() || '') + warnHtml);
                    }
                    $('html,body').animate({ scrollTop: $(".warning-div").offset().top - 80 }, 300);
                }
            } else {
                $("#checkout-confirm").html(result);
                $(".confirm-checkout").show();
                $(".checkout-main-grid, .non-confirm, .cart-step, #min-purchase-warning-banner").hide();
                // Update step indicators
                $(".s26-checkout-step").each(function(){
                    var step = $(this).data('step');
                    if(step < 4) $(this).removeClass('active').addClass('completed');
                    if(step == 4) $(this).addClass('active');
                });
                $(".s26-checkout-step__line").addClass('completed');
                $('html, body').animate({ scrollTop: $(".confirm-checkout").offset().top - 100 }, 400);
            }
        }
    });
});

function syncMinPurchaseState() {
    var minReq = <?= (float)$minPurchaseReq ?>;
    var grandTotal = parseFloat($('#checkout-cart-form').attr('data-grand-total') || '0');
    if (isNaN(grandTotal)) grandTotal = 0;
    var below = (minReq > 0 && grandTotal < minReq);
    var shortBy = Math.max(0, minReq - grandTotal);
    var $btn = $('.confirm-order');
    var $banner = $('#min-purchase-warning-banner');
    var $alert = $('#below-min-alert');
    if (below) {
        $btn.prop('disabled', true).css({opacity: 0.55, cursor: 'not-allowed'});
        $banner.removeClass('d-none');
        $alert.removeClass('d-none');
        $('#min-purchase-short-amt').text('₹' + shortBy.toLocaleString('en-IN', {maximumFractionDigits: 2}));
    } else {
        $btn.prop('disabled', false).css({opacity: '', cursor: ''});
        $banner.addClass('d-none');
        $alert.addClass('d-none');
    }
}

function IsJsonString(str) { try { JSON.parse(str); } catch (e) { return false; } return true; }
function backCheckout(){
    $("#checkout-confirm").html('');
    $(".confirm-checkout").hide();
    $(".checkout-main-grid, .non-confirm, .cart-step").show();
    syncMinPurchaseState();
    // Reset step indicators
    $(".s26-checkout-step").each(function(){
        var step = $(this).data('step');
        if(step == 1) $(this).addClass('completed').removeClass('active');
        if(step == 2) $(this).addClass('active').removeClass('completed');
        if(step == 3 || step == 4) $(this).removeClass('active completed');
    });
    $(".s26-checkout-step__line").eq(0).addClass('completed');
    $(".s26-checkout-step__line").eq(1).removeClass('completed');
    $(".s26-checkout-step__line").eq(2).removeClass('completed');
    $('html, body').animate({ scrollTop: 0 }, 300);
}

$("#login-form").on('submit', function(){
    $this = $(this);
    $.ajax({
        url: '<?= $base_url ?>ajax_login',
        type: 'POST',
        dataType: 'json',
        data: $this.serialize(),
        beforeSend: function(){ $this.find("button[type=submit]").btn("loading"); },
        complete: function(){ $this.find("button[type=submit]").btn("reset"); },
        success: function(result){
            $this.find(".has-error").removeClass("has-error");
            $this.find("span.text-danger").remove();
            if(result['success']) {
                try { sessionStorage.setItem('ny_reg_success_toast', '1'); } catch (e) {}
                location = '<?= $checkout_url ?>';
            }
            if(result['errors']){
                $.each(result['errors'], function(i,j){
                    if(i=='captch_response' && typeof gcaptch['client_login'] != 'undefined') grecaptcha.reset(gcaptch['client_login']);
                    $ele = $this.find('[name="' + i + '"]');
                    if($ele.length){
                        var $wrap = $ele.closest('.col-md-6, .mb-3, .form-group');
                        $wrap.addClass("has-error");
                        $wrap.append("<span class='text-danger small d-block mt-1'>" + j + "</span>");
                    }
                });
            }
        }
    });
    return false;
});

$("#register-form").on('submit', function(e){
    e.preventDefault();
    $this = $(this);
    var errorMap = ['<?= __('store.invalid_number') ?>','<?= __('store.invalid_country_code') ?>','<?= __('store.too_short') ?>','<?= __('store.too_long') ?>','<?= __('store.invalid_number') ?>'];
    var is_valid = false, errorInnerHTML = '';
    var phoneVal = $("#phoneregister").val().trim();
    if (phoneVal) {
        var dialCode = (tel_inputre.getSelectedCountryData && tel_inputre.getSelectedCountryData().dialCode) ? tel_inputre.getSelectedCountryData().dialCode : '91';
        if (typeof tel_inputre.isValidNumber === 'function' && !tel_inputre.isValidNumber() && phoneVal.length < 7) {
            errorInnerHTML = errorMap[tel_inputre.getValidationError()] || 'Invalid phone number';
        } else {
            is_valid = true;
            $("#register-form").find('input[name="PhoneNumberInput"]').val("+" + dialCode + ' ' + phoneVal);
        }
    } else { errorInnerHTML = '<?= __('store.mobile_number_is_required') ?>'; }
    $("#phoneregister").closest(".col-md-6, .form-group").removeClass("has-error");
    $("#register-form .text-danger").remove();
    if(!is_valid){
        $("#phoneregister").closest(".col-md-6, .form-group").addClass("has-error").append("<span class='text-danger small d-block mt-1'>" + (errorInnerHTML || 'Invalid phone number') + "</span>");
        return false;
    }
    $.ajax({
        url: '<?= $base_url ?>ajax_register',
        type: 'POST',
        dataType: 'json',
        data: $this.serialize(),
        beforeSend: function(){ $this.find("button[type=submit]").btn("loading"); },
        complete: function(){ $this.find("button[type=submit]").btn("reset"); },
        success: function(result){
            $this.find(".has-error").removeClass("has-error");
            $this.find("span.text-danger").remove();
            if(result['success']) {
                try { sessionStorage.setItem('ny_reg_success_toast', '1'); } catch (e) {}
                location = '<?= $checkout_url ?>';
            }
            if(result['errors']){
                $.each(result['errors'], function(i,j){
                    if(i=='captch_response' && typeof gcaptch['client_register'] != 'undefined') grecaptcha.reset(gcaptch['client_register']);
                    $ele = $this.find('[name="' + i + '"]');
                    if($ele.length){
                        var $wrap = $ele.closest('.col-md-6, .mb-3, .form-group');
                        $wrap.addClass("has-error");
                        $wrap.append("<span class='text-danger small d-block mt-1'>" + j + "</span>");
                    }
                });
            }
        }
    });
    return false;
});

$(document).delegate(".cart-counter button", "click", function(){
    var val = $(this).parent().find("input").val();
    if($(this).hasClass("plus")) val++;
    else val--;
    if(val <= 0) val = 1;
    $(this).parent().find("input").val(val).trigger("change");
});

var fileArray = [];
$('.downloadable_file_input').on('change', function(e){
    $.each(e.target.files, function(index, value){
        var fileReader = new FileReader();
        fileReader.readAsDataURL(value);
        fileReader.name = value.name;
        fileReader.rawData = value;
        fileArray.push(fileReader);
    });
    render_priview();
});

function render_priview() {
    var html = '';
    $.each(fileArray, function(i,j){
        html += '<tr><td>' + j.name + '</td><td><button type="button" class="btn btn-sm btn-danger" onClick="removeTr(this)" data-id="' + i + '"><?= __('store.remove') ?? 'Remove' ?></button></td></tr>';
    });
    $("#priview-table tbody").html(html);
    html ? $("#priview-table").show() : $("#priview-table").hide();
}
function removeTr(t){ if(!confirm('<?= __('store.are_you_sure') ?>')) return false; fileArray.splice($(t).attr("data-id"), 1); render_priview(); }

$("#btnGuestcontinues").click(function(){
    $.ajax({
        url: '<?= base_url() ?>store/guestCheckout',
        type: 'POST',
        dataType: 'json',
        success: function(result){
            if(result.status) {
                $(".checkout-form").show();
                $(".checkout-payments").show();
                $("#s26-auth-section").hide();
                window.location.reload();
            }
        }
    });
});

function isNumberKey(evt){
    var charCode = (evt.which) ? evt.which : event.keyCode;
    if (charCode != 46 && charCode != 45 && charCode > 31 && (charCode < 48 || charCode > 57)) return false;
    return true;
}
</script>
<?php if(!empty($confirm_html) && $is_logged): ?>
<script>
$(function(){
    $("#checkout-confirm").html(<?= json_encode($confirm_html) ?>);
    $(".confirm-checkout").show();
    $(".checkout-main-grid, .non-confirm, .cart-step, #min-purchase-warning-banner").hide();
    $('html,body').animate({ scrollTop: $(".confirm-checkout").offset().top - 80 }, 400);
});
</script>
<?php endif; ?>

<script>
$(function() {
    try {
        if (sessionStorage.getItem('ny_reg_success_toast') === '1') {
            sessionStorage.removeItem('ny_reg_success_toast');
            var $toast = $(
                '<div id="ny-reg-success-toast" class="shadow-lg" style="position:fixed;top:20px;right:20px;z-index:1095;max-width:380px;background:#ffffff;border:1px solid rgba(16,185,129,0.35);border-left:4px solid #10b981;border-radius:12px;padding:14px 16px;display:flex;align-items:flex-start;gap:12px;">' +
                    '<span class="d-inline-flex align-items-center justify-content-center rounded-circle flex-shrink-0" style="width:32px;height:32px;background:rgba(16,185,129,0.14);color:#10b981;"><i class="fas fa-check"></i></span>' +
                    '<div class="flex-grow-1">' +
                        '<div style="font-size:13.5px;font-weight:700;color:#0f172a;">Registration Successful!</div>' +
                        '<div style="font-size:12.5px;color:#475569;margin-top:2px;">You registered successfully. Purchase a product to activate your membership.</div>' +
                    '</div>' +
                    '<button type="button" class="btn-close btn-sm flex-shrink-0" onclick="$(this).closest(\'#ny-reg-success-toast\').fadeOut(200,function(){$(this).remove();});" aria-label="Close"></button>' +
                '</div>'
            ).hide().appendTo('body').fadeIn(220);
            setTimeout(function() { $toast.fadeOut(350, function() { $(this).remove(); }); }, 6500);
        }
    } catch (e) {}
});
</script>
