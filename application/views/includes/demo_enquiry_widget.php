<?php
$__demo_project = isset($demo_enquiry_source) ? $demo_enquiry_source : 'mlm';
$__demo_panel   = (strpos(uri_string(), 'admincontrol') !== false) ? 'admin' : 'user';
$__demo_src_tag = $__demo_project . '_' . $__demo_panel;
?>
<div id="ny-demo-restricted-modal" style="display:none;position:fixed;inset:0;z-index:99990;background:rgba(5,6,15,0.78);backdrop-filter:blur(4px);align-items:center;justify-content:center;padding:16px;">
  <div style="position:relative;width:100%;max-width:440px;background:#161229;border:1px solid rgba(255,255,255,0.16);border-radius:20px;padding:28px 24px;text-align:center;color:#fff;box-shadow:0 24px 60px rgba(0,0,0,0.55);font-family:Inter,system-ui,sans-serif;">
    <button type="button" id="ny-dr-close-x" style="position:absolute;top:14px;right:14px;background:rgba(255,255,255,0.08);border:0;color:#cbd5e1;width:30px;height:30px;border-radius:50%;cursor:pointer;font-size:16px;">&times;</button>
    <div style="width:54px;height:54px;border-radius:16px;margin:0 auto 14px;background:rgba(245,158,11,0.18);border:1px solid rgba(251,191,36,0.35);display:flex;align-items:center;justify-content:center;color:#fcd34d;font-size:22px;">
      <i class="fas fa-lock"></i>
    </div>
    <h4 style="margin:0 0 8px;font-weight:800;font-size:19px;color:#fff;">Testing Software — Restricted</h4>
    <p style="margin:0 0 20px;font-size:13.5px;line-height:1.55;color:#cbd5e1;">
      This is a <strong style="color:#fcd34d;">testing / demo version</strong> of the software. Create, Edit, Update, and Delete (CRUD) operations are disabled. To unlock full features, please buy the software.
    </p>
    <div style="display:flex;flex-wrap:wrap;gap:10px;justify-content:center;">
      <button type="button" id="ny-dr-enquire-btn" style="border:0;border-radius:10px;padding:10px 18px;font-size:13px;font-weight:700;color:#fff;cursor:pointer;background:linear-gradient(135deg,#752878,#cd1a7e,#fdaea1);">
        <i class="fas fa-shopping-bag me-1"></i> Buy Software / Enquire
      </button>
      <button type="button" id="ny-dr-close-btn" style="border:1px solid rgba(255,255,255,0.2);border-radius:10px;padding:10px 18px;font-size:13px;font-weight:600;color:#e2e8f0;background:rgba(255,255,255,0.06);cursor:pointer;">
        Close
      </button>
    </div>
  </div>
</div>

<div id="ny-demo-enquiry-modal" style="display:none;position:fixed;inset:0;z-index:99995;background:rgba(5,6,15,0.78);backdrop-filter:blur(4px);align-items:center;justify-content:center;padding:16px;">
  <div style="position:relative;width:100%;max-width:500px;background:#161229;border:1px solid rgba(255,255,255,0.16);border-radius:20px;padding:26px 24px;color:#fff;box-shadow:0 24px 60px rgba(0,0,0,0.55);font-family:Inter,system-ui,sans-serif;">
    <button type="button" id="ny-enq-close-x" style="position:absolute;top:14px;right:14px;background:rgba(255,255,255,0.08);border:0;color:#cbd5e1;width:30px;height:30px;border-radius:50%;cursor:pointer;font-size:16px;">&times;</button>
    <div id="ny-enq-form-wrap">
      <div style="margin-bottom:16px;">
        <h4 style="margin:0 0 4px;font-weight:800;font-size:18px;color:#fff;">Buy / Request Full Software</h4>
        <p style="margin:0;font-size:12.5px;color:#94a3b8;">Share your details and our team will contact you shortly.</p>
      </div>
      <div id="ny-enq-error" style="display:none;margin-bottom:10px;padding:8px 12px;border-radius:10px;background:rgba(244,63,94,0.16);border:1px solid rgba(244,63,94,0.35);color:#fecdd3;font-size:12px;"></div>
      <form id="ny-enq-form">
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;margin-bottom:10px;">
          <input type="text" id="ny-enq-name" required placeholder="Full Name *" style="width:100%;padding:10px 12px;border-radius:10px;border:1px solid rgba(255,255,255,0.16);background:rgba(0,0,0,0.38);color:#fff;font-size:12.5px;box-sizing:border-box;">
          <input type="email" id="ny-enq-email" required placeholder="Email *" style="width:100%;padding:10px 12px;border-radius:10px;border:1px solid rgba(255,255,255,0.16);background:rgba(0,0,0,0.38);color:#fff;font-size:12.5px;box-sizing:border-box;">
        </div>
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;margin-bottom:10px;">
          <input type="text" id="ny-enq-phone" placeholder="Phone / WhatsApp" style="width:100%;padding:10px 12px;border-radius:10px;border:1px solid rgba(255,255,255,0.16);background:rgba(0,0,0,0.38);color:#fff;font-size:12.5px;box-sizing:border-box;">
          <input type="text" id="ny-enq-company" placeholder="Company (Optional)" style="width:100%;padding:10px 12px;border-radius:10px;border:1px solid rgba(255,255,255,0.16);background:rgba(0,0,0,0.38);color:#fff;font-size:12.5px;box-sizing:border-box;">
        </div>
        <textarea id="ny-enq-message" required rows="3" placeholder="Tell us about your requirement *" style="width:100%;padding:10px 12px;border-radius:10px;border:1px solid rgba(255,255,255,0.16);background:rgba(0,0,0,0.38);color:#fff;font-size:12.5px;box-sizing:border-box;margin-bottom:14px;"></textarea>
        <div style="display:flex;justify-content:flex-end;gap:8px;">
          <button type="button" id="ny-enq-later-btn" style="border:1px solid rgba(255,255,255,0.2);border-radius:10px;padding:9px 16px;font-size:12.5px;font-weight:600;color:#cbd5e1;background:rgba(255,255,255,0.06);cursor:pointer;">Later</button>
          <button type="submit" id="ny-enq-submit-btn" style="border:0;border-radius:10px;padding:9px 18px;font-size:12.5px;font-weight:700;color:#0f172a;background:#37d4c7;cursor:pointer;">Submit Enquiry</button>
        </div>
      </form>
    </div>
    <div id="ny-enq-success-wrap" style="display:none;text-align:center;padding:18px 8px;">
      <div style="width:52px;height:52px;border-radius:16px;margin:0 auto 12px;background:rgba(16,185,129,0.2);border:1px solid rgba(16,185,129,0.35);display:flex;align-items:center;justify-content:center;color:#34d399;font-size:22px;">
        <i class="fas fa-check"></i>
      </div>
      <h4 style="margin:0 0 6px;font-weight:800;font-size:18px;color:#fff;">Enquiry Submitted!</h4>
      <p style="margin:0 0 18px;font-size:13px;color:#cbd5e1;">Thank you! Our team will contact you shortly.</p>
      <button type="button" id="ny-enq-done-btn" style="border:0;border-radius:10px;padding:9px 22px;font-size:13px;font-weight:700;color:#0f172a;background:#37d4c7;cursor:pointer;">Continue</button>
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

  // Auto-popup enquiry form after 1 minute once per session
  if (!sessionStorage.getItem('ny_enquiry_popup_shown')) {
    setTimeout(function () {
      sessionStorage.setItem('ny_enquiry_popup_shown', '1');
      showEnquiry(SOURCE);
    }, 60000);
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
        btn.textContent = 'Submit Enquiry';
      });
  });

  // Restrict mutating CRUD form submissions in demo mode (leave search/login/filter alone)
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
