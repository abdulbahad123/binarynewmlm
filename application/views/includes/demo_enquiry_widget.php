<?php
$__demo_project = isset($demo_enquiry_source) ? $demo_enquiry_source : 'mlm';
$__demo_panel   = (strpos(uri_string(), 'admincontrol') !== false) ? 'admin' : 'user';
$__demo_src_tag = $__demo_project . '_' . $__demo_panel;
?>
<style>
.ny-dm-overlay{display:none;position:fixed;inset:0;z-index:99995;background:rgba(6,4,14,.8);backdrop-filter:blur(10px);align-items:center;justify-content:center;padding:16px;font-family:Inter,system-ui,-apple-system,sans-serif;box-sizing:border-box}
.ny-dm-card{position:relative;width:100%;max-width:560px;max-height:92vh;overflow-y:auto;overflow-x:hidden;background:rgba(19,15,38,.96);border:1px solid rgba(255,255,255,.15);border-radius:24px;box-shadow:0 28px 80px rgba(0,0,0,.65);color:#fff;animation:nyDmFadeUp .28s cubic-bezier(.22,1,.36,1)}
.ny-dm-card--sm{max-width:440px;text-align:center}
.ny-dm-bar{height:6px;width:100%;background:linear-gradient(90deg,#752878,#cd1a7e 55%,#37d4c7)}
.ny-dm-body{padding:28px 26px}
.ny-dm-close{position:absolute;top:18px;right:16px;width:34px;height:34px;border-radius:50%;border:0;background:rgba(255,255,255,.07);color:#cbd5e1;font-size:18px;line-height:1;cursor:pointer;display:flex;align-items:center;justify-content:center;transition:background .2s,color .2s}
.ny-dm-close:hover{background:rgba(255,255,255,.16);color:#fff}
.ny-dm-badge{display:inline-flex;align-items:center;gap:6px;padding:4px 10px;border-radius:999px;font-size:10px;font-weight:700;letter-spacing:.06em;text-transform:uppercase;border:1px solid rgba(55,212,199,.32);background:rgba(55,212,199,.1);color:#5eead4}
.ny-dm-badge--amber{border-color:rgba(251,191,36,.32);background:rgba(245,158,11,.12);color:#fcd34d}
.ny-dm-head{display:flex;align-items:flex-start;gap:14px;margin-bottom:22px;padding-right:36px}
.ny-dm-icon{width:48px;height:48px;border-radius:16px;flex-shrink:0;display:flex;align-items:center;justify-content:center;background:linear-gradient(135deg,#752878,#cd1a7e,#fdaea1);color:#fff;font-size:20px;box-shadow:0 10px 24px rgba(205,26,126,.3)}
.ny-dm-icon--lock{width:64px;height:64px;margin:0 auto 14px;background:linear-gradient(135deg,rgba(245,158,11,.22),rgba(244,63,94,.22));border:1px solid rgba(251,191,36,.35);color:#fcd34d;font-size:24px;box-shadow:none}
.ny-dm-icon--ok{width:64px;height:64px;margin:0 auto 14px;background:rgba(16,185,129,.2);border:1px solid rgba(52,211,153,.35);color:#6ee7b7;font-size:26px;box-shadow:none}
.ny-dm-title{margin:6px 0 2px;font-size:20px;font-weight:800;color:#fff;line-height:1.25}
.ny-dm-sub{margin:0;font-size:12.5px;color:#94a3b8;line-height:1.45}
.ny-dm-grid{display:grid;grid-template-columns:1fr 1fr;gap:14px;margin-bottom:14px}
.ny-dm-label{display:block;margin-bottom:6px;font-size:11px;font-weight:700;letter-spacing:.04em;text-transform:uppercase;color:#cbd5e1}
.ny-dm-field{position:relative}
.ny-dm-field i{position:absolute;left:13px;top:50%;transform:translateY(-50%);color:#94a3b8;font-size:13px;pointer-events:none}
.ny-dm-input,.ny-dm-textarea{width:100%;box-sizing:border-box;border-radius:12px;border:1px solid rgba(255,255,255,.15);background:rgba(0,0,0,.45);color:#fff;font-size:13.5px;padding:10px 13px;outline:none;transition:border-color .2s,box-shadow .2s}
.ny-dm-input{padding-left:40px !important}
.ny-dm-textarea{resize:none}
.ny-dm-input::placeholder,.ny-dm-textarea::placeholder{color:#64748b}
.ny-dm-input:focus,.ny-dm-textarea:focus{border-color:#37d4c7;box-shadow:0 0 0 3px rgba(55,212,199,.18)}
.ny-dm-actions{display:flex;justify-content:flex-end;gap:10px;margin-top:18px;flex-wrap:wrap}
.ny-dm-actions--center{justify-content:center}
.ny-dm-btn{border:0;border-radius:12px;padding:11px 22px;font-size:13.5px;font-weight:700;cursor:pointer;display:inline-flex;align-items:center;justify-content:center;gap:8px;transition:filter .2s,transform .15s}
.ny-dm-btn:hover{filter:brightness(1.07)}
.ny-dm-btn--teal{background:linear-gradient(135deg,#37d4c7,#14b8a6);color:#062124;box-shadow:0 8px 22px rgba(55,212,199,.28)}
.ny-dm-btn--pink{background:linear-gradient(135deg,#752878,#cd1a7e,#fdaea1);color:#fff;box-shadow:0 8px 22px rgba(205,26,126,.3)}
.ny-dm-btn--ghost{background:rgba(255,255,255,.06);border:1px solid rgba(255,255,255,.16);color:#e2e8f0;font-weight:600}
.ny-dm-err{display:none;margin-bottom:14px;padding:10px 14px;border-radius:12px;background:rgba(244,63,94,.16);border:1px solid rgba(244,63,94,.35);color:#fecdd3;font-size:12.5px}
@keyframes nyDmFadeUp{from{opacity:0;transform:translateY(14px)}to{opacity:1;transform:translateY(0)}}
@media(max-width:540px){
  .ny-dm-grid{grid-template-columns:1fr}
  .ny-dm-body{padding:22px 18px}
  .ny-dm-actions{flex-direction:column-reverse}
  .ny-dm-btn{width:100%}
}
</style>

<div id="ny-demo-restricted-modal" class="ny-dm-overlay" style="z-index:99990;">
  <div class="ny-dm-card ny-dm-card--sm">
    <div class="ny-dm-bar"></div>
    <div class="ny-dm-body">
      <button type="button" id="ny-dr-close-x" class="ny-dm-close" aria-label="Close">&times;</button>
      <div class="ny-dm-icon ny-dm-icon--lock"><i class="fas fa-lock"></i></div>
      <span class="ny-dm-badge ny-dm-badge--amber"><i class="fas fa-sparkles"></i> Demo Environment</span>
      <h4 class="ny-dm-title" style="margin-top:12px;">Testing Software &mdash; Restricted</h4>
      <p class="ny-dm-sub" style="margin:8px 0 0;font-size:13.5px;color:#cbd5e1;">
        This is a <strong style="color:#fcd34d;">testing / demo version</strong> of the software. Create, Edit, Update, and Delete (CRUD) operations are disabled. To unlock full features, please purchase the software.
      </p>
      <div class="ny-dm-actions ny-dm-actions--center" style="margin-top:22px;">
        <button type="button" id="ny-dr-enquire-btn" class="ny-dm-btn ny-dm-btn--pink">
          <i class="fas fa-shopping-bag"></i> Buy Software / Enquire
        </button>
        <button type="button" id="ny-dr-close-btn" class="ny-dm-btn ny-dm-btn--ghost">Close</button>
      </div>
    </div>
  </div>
</div>

<div id="ny-demo-enquiry-modal" class="ny-dm-overlay">
  <div class="ny-dm-card">
    <div class="ny-dm-bar"></div>
    <div class="ny-dm-body">
      <button type="button" id="ny-enq-close-x" class="ny-dm-close" aria-label="Close">&times;</button>
      <div id="ny-enq-form-wrap">
        <div class="ny-dm-head">
          <div class="ny-dm-icon"><i class="fas fa-comment-dots"></i></div>
          <div>
            <span class="ny-dm-badge">Quick Demo Enquiry</span>
            <h4 class="ny-dm-title">Buy / Request Full Software</h4>
            <p class="ny-dm-sub">Share your details and our team will reach out with pricing &amp; live setup.</p>
          </div>
        </div>
        <div id="ny-enq-error" class="ny-dm-err"></div>
        <form id="ny-enq-form">
          <div class="ny-dm-grid">
            <div>
              <label class="ny-dm-label">Full Name *</label>
              <div class="ny-dm-field">
                <i class="fas fa-user"></i>
                <input type="text" id="ny-enq-name" class="ny-dm-input" required placeholder="Your full name">
              </div>
            </div>
            <div>
              <label class="ny-dm-label">Email Address *</label>
              <div class="ny-dm-field">
                <i class="fas fa-envelope"></i>
                <input type="email" id="ny-enq-email" class="ny-dm-input" required placeholder="you@example.com">
              </div>
            </div>
          </div>
          <div class="ny-dm-grid">
            <div>
              <label class="ny-dm-label">Phone / WhatsApp</label>
              <div class="ny-dm-field">
                <i class="fas fa-phone"></i>
                <input type="text" id="ny-enq-phone" class="ny-dm-input" placeholder="+91 98765 43210">
              </div>
            </div>
            <div>
              <label class="ny-dm-label">Company (Optional)</label>
              <div class="ny-dm-field">
                <i class="fas fa-building"></i>
                <input type="text" id="ny-enq-company" class="ny-dm-input" placeholder="Your company name">
              </div>
            </div>
          </div>
          <div>
            <label class="ny-dm-label">Message / Requirement *</label>
            <textarea id="ny-enq-message" class="ny-dm-textarea" required rows="3" placeholder="Tell us which features, customizations, or timeline you need..."></textarea>
          </div>
          <div class="ny-dm-actions">
            <button type="button" id="ny-enq-later-btn" class="ny-dm-btn ny-dm-btn--ghost">Later</button>
            <button type="submit" id="ny-enq-submit-btn" class="ny-dm-btn ny-dm-btn--teal">
              <i class="fas fa-paper-plane"></i> Submit Enquiry
            </button>
          </div>
        </form>
      </div>
      <div id="ny-enq-success-wrap" style="display:none;text-align:center;padding:24px 8px;">
        <div class="ny-dm-icon ny-dm-icon--ok"><i class="fas fa-check"></i></div>
        <h4 class="ny-dm-title">Enquiry Submitted!</h4>
        <p class="ny-dm-sub" style="max-width:340px;margin:8px auto 22px;font-size:13.5px;color:#cbd5e1;">
          Thank you for your interest. Our team will contact you shortly with pricing, live demo access, and deployment details.
        </p>
        <button type="button" id="ny-enq-done-btn" class="ny-dm-btn ny-dm-btn--teal">Continue Exploring</button>
      </div>
    </div>
  </div>
</div>

<script>
(function () {
  var ENQUIRY_URL = 'https://binary-crypto.nooryak.com/api/enquiries';
  var SOURCE = <?= json_encode($__demo_src_tag) ?>;
  var restrictedModal = document.getElementById('ny-demo-restricted-modal');
  var enquiryModal = document.getElementById('ny-demo-enquiry-modal');
  var currentSource = SOURCE;

  function showRestricted() { restrictedModal.style.display = 'flex'; }
  function hideRestricted() { restrictedModal.style.display = 'none'; }
  function showEnquiry(src) {
    currentSource = src || SOURCE;
    document.getElementById('ny-enq-form-wrap').style.display = 'block';
    document.getElementById('ny-enq-success-wrap').style.display = 'none';
    document.getElementById('ny-enq-error').style.display = 'none';
    enquiryModal.style.display = 'flex';
  }
  function hideEnquiry() { enquiryModal.style.display = 'none'; }

  document.getElementById('ny-dr-close-x').onclick = hideRestricted;
  document.getElementById('ny-dr-close-btn').onclick = hideRestricted;
  document.getElementById('ny-dr-enquire-btn').onclick = function () {
    hideRestricted();
    showEnquiry(SOURCE + '_restricted');
  };
  document.getElementById('ny-enq-close-x').onclick = hideEnquiry;
  document.getElementById('ny-enq-later-btn').onclick = hideEnquiry;
  document.getElementById('ny-enq-done-btn').onclick = hideEnquiry;

  // Auto-popup enquiry form after 35 seconds once per session
  if (!sessionStorage.getItem('ny_enquiry_popup_shown')) {
    setTimeout(function () {
      sessionStorage.setItem('ny_enquiry_popup_shown', '1');
      showEnquiry(SOURCE);
    }, 35000);
  }

  document.getElementById('ny-enq-form').addEventListener('submit', function (e) {
    e.preventDefault();
    var btn = document.getElementById('ny-enq-submit-btn');
    var errBox = document.getElementById('ny-enq-error');
    btn.disabled = true;
    btn.textContent = 'Submitting...';
    errBox.style.display = 'none';

    fetch(ENQUIRY_URL, {
      method: 'POST',
      headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
      body: JSON.stringify({
        name: document.getElementById('ny-enq-name').value.trim(),
        email: document.getElementById('ny-enq-email').value.trim(),
        phone: document.getElementById('ny-enq-phone').value.trim(),
        company: document.getElementById('ny-enq-company').value.trim(),
        message: document.getElementById('ny-enq-message').value.trim(),
        source: currentSource
      })
    })
      .then(function (r) {
        if (!r.ok) return r.json().catch(function () { return {}; }).then(function (d) { throw new Error(d.message || 'Submission failed.'); });
        return r.json();
      })
      .then(function () {
        document.getElementById('ny-enq-form').reset();
        document.getElementById('ny-enq-form-wrap').style.display = 'none';
        document.getElementById('ny-enq-success-wrap').style.display = 'block';
      })
      .catch(function (err) {
        errBox.textContent = err.message || 'Failed to submit enquiry.';
        errBox.style.display = 'block';
      })
      .finally(function () {
        btn.disabled = false;
        btn.innerHTML = '<i class="fas fa-paper-plane"></i> Submit Enquiry';
      });
  });

  function isCrudUrl(url) {
    if (!url) return false;
    var u = String(url).toLowerCase();
    if (u.indexOf('binary-crypto.nooryak.com/api/enquiries') !== -1) return false;
    if (/\/(login|logout|search|filter|list|get|fetch|datatable|chart|stats|report|tree|export|check|load|view|details)/.test(u)) return false;
    return /(save|update|delete|remove|destroy|create|add_|edit|approve|reject|status|toggle|setting|store_product|change_password|withdraw_request|send_mail|upload|bulk|action|submit)/.test(u);
  }

  document.addEventListener('submit', function (e) {
    var form = e.target;
    if (!form || form.id === 'ny-enq-form') return;
    var method = (form.getAttribute('method') || 'get').toLowerCase();
    var action = form.getAttribute('action') || window.location.pathname;
    if (method === 'post' && isCrudUrl(action)) {
      e.preventDefault();
      e.stopPropagation();
      showRestricted();
    }
  }, true);

  if (window.jQuery) {
    window.jQuery(document).ajaxSend(function (event, jqXHR, settings) {
      var m = (settings.type || settings.method || 'GET').toUpperCase();
      if (m === 'POST' || m === 'PUT' || m === 'PATCH' || m === 'DELETE') {
        if (isCrudUrl(settings.url || '')) {
          jqXHR.abort();
          showRestricted();
        }
      }
    });
  }
})();
</script>
