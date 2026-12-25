<?php
$saved = isset($gateway_data_for_form) && is_array($gateway_data_for_form) ? $gateway_data_for_form : [];
$mode  = strtoupper($saved['payout_mode'] ?? 'IMPS');
?>
<div class="mb-3">
    <label class="form-label fw-semibold">Payout Method</label>
    <select name="payout_mode" id="rpx_payout_mode" class="form-control">
        <option value="IMPS" <?= $mode === 'IMPS' ? 'selected' : '' ?>>Bank Transfer (IMPS)</option>
        <option value="NEFT" <?= $mode === 'NEFT' ? 'selected' : '' ?>>Bank Transfer (NEFT)</option>
        <option value="UPI" <?= $mode === 'UPI' ? 'selected' : '' ?>>UPI ID (VPA)</option>
    </select>
</div>

<div class="mb-3">
    <label class="form-label fw-semibold">Account Holder Name *</label>
    <input type="text" name="account_holder_name" class="form-control" value="<?= htmlspecialchars($saved['account_holder_name'] ?? '') ?>" placeholder="Full name as per bank / UPI" required>
</div>

<div class="row">
    <div class="col-md-6 mb-3">
        <label class="form-label fw-semibold">Mobile Number *</label>
        <input type="text" name="contact_phone" class="form-control" value="<?= htmlspecialchars($saved['contact_phone'] ?? '') ?>" placeholder="10-digit mobile number" required>
    </div>
    <div class="col-md-6 mb-3">
        <label class="form-label fw-semibold">Email (Optional)</label>
        <input type="email" name="contact_email" class="form-control" value="<?= htmlspecialchars($saved['contact_email'] ?? '') ?>" placeholder="you@example.com">
    </div>
</div>

<div id="rpx_bank_fields" style="<?= $mode === 'UPI' ? 'display:none;' : '' ?>">
    <div class="mb-3">
        <label class="form-label fw-semibold">Bank Account Number *</label>
        <input type="text" name="account_number" class="form-control" value="<?= htmlspecialchars($saved['account_number'] ?? '') ?>" placeholder="Enter bank account number">
    </div>
    <div class="mb-3">
        <label class="form-label fw-semibold">IFSC Code *</label>
        <input type="text" name="ifsc" class="form-control text-uppercase" value="<?= htmlspecialchars($saved['ifsc'] ?? '') ?>" placeholder="e.g. HDFC0001234">
    </div>
</div>

<div id="rpx_upi_fields" style="<?= $mode === 'UPI' ? '' : 'display:none;' ?>">
    <div class="mb-3">
        <label class="form-label fw-semibold">UPI ID (VPA) *</label>
        <input type="text" name="upi_id" class="form-control" value="<?= htmlspecialchars($saved['upi_id'] ?? '') ?>" placeholder="e.g. name@okicici">
    </div>
</div>

<script type="text/javascript">
    $("#rpx_payout_mode").on("change", function () {
        if ($(this).val() === "UPI") {
            $("#rpx_bank_fields").hide();
            $("#rpx_upi_fields").show();
        } else {
            $("#rpx_upi_fields").hide();
            $("#rpx_bank_fields").show();
        }
    });

    $("#payment-form-razorpayx").submit(function (e) {
        e.preventDefault();
        var $this = $(this);
        $.ajax({
            url: '<?= base_url('payment/call_payment_function/razorpayx/saveUserSubmit') ?>',
            type: 'POST',
            dataType: 'json',
            data: $this.serialize(),
            beforeSend: function () {
                $this.find('.btn-submit').btn("loading");
                $this.find('.btn-submit').attr("disabled", "disabled");
            },
            complete: function () {
                $this.find('.btn-submit').btn("reset");
                $this.find('.btn-submit').removeAttr("disabled");
            },
            success: function (json) {
                $this.find(".is-invalid").removeClass("is-invalid");
                $this.find("span.invalid-feedback, small.text-danger").remove();

                if (json['success']) {
                    $("#withdrawal-payments").modal("hide");
                    Swal.fire({
                        title: '<?= __('admin.success') ?>',
                        text: "<?= __('admin.withdrawal_request_sent_successfully') ?>",
                        icon: 'success'
                    }).then(function () {
                        window.location.reload();
                    });
                }

                if (json['errors']) {
                    $.each(json['errors'], function (i, j) {
                        var $ele = $this.find('[name="' + i + '"]');
                        if ($ele.length) {
                            $ele.addClass("is-invalid").after("<small class='text-danger d-block'>" + j + "</small>");
                        }
                    });
                }
            }
        });
        return false;
    });
</script>
