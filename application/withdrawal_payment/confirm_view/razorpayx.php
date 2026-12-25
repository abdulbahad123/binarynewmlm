<?php if (isset($request)):
    $user_data = json_decode($request['settings'], true);
    if (!is_array($user_data)) $user_data = [];
    $mode   = strtoupper($user_data['payout_mode'] ?? 'IMPS');
    $holder = $user_data['account_holder_name'] ?? '-';
    $phone  = $user_data['contact_phone'] ?? '-';
?>
<div class="card">
    <div class="card-header bg-dark text-white">
        <h5 class="card-title mb-0">
            <i class="fas fa-bolt me-2 text-warning"></i>RazorpayX Automated Payout
        </h5>
    </div>
    <div class="card-body">
        <div class="row mb-3">
            <div class="col-md-4"><strong>Amount:</strong> <?= c_format($request['total']) ?></div>
            <div class="col-md-4"><strong>Mode:</strong> <span class="badge bg-primary"><?= htmlspecialchars($mode) ?></span></div>
            <div class="col-md-4"><strong>Status:</strong> <?= withdrwal_status($request['status']) ?></div>
        </div>

        <div class="bg-light p-3 rounded mb-3">
            <div class="row">
                <div class="col-md-6"><strong>Account Holder:</strong> <?= htmlspecialchars($holder) ?></div>
                <div class="col-md-6"><strong>Mobile:</strong> <?= htmlspecialchars($phone) ?></div>
            </div>
            <div class="row mt-2">
                <?php if ($mode === 'UPI'): ?>
                    <div class="col-md-12"><strong>UPI ID (VPA):</strong> <?= htmlspecialchars($user_data['upi_id'] ?? '-') ?></div>
                <?php else: ?>
                    <div class="col-md-6"><strong>Account Number:</strong> <?= htmlspecialchars($user_data['account_number'] ?? '-') ?></div>
                    <div class="col-md-6"><strong>IFSC Code:</strong> <?= htmlspecialchars($user_data['ifsc'] ?? '-') ?></div>
                <?php endif; ?>
            </div>
        </div>

        <div class="d-flex flex-wrap align-items-center gap-2">
            <button type="button" class="btn btn-success btn-lg" onclick="payWithRazorpayX()">
                <i class="fas fa-paper-plane me-2"></i>Send Payout via RazorpayX
            </button>
            <button type="button" class="btn btn-secondary" onclick="window.history.back()">
                <i class="fas fa-arrow-left me-2"></i><?= __('admin.go_back') ?>
            </button>
        </div>
    </div>
</div>

<script type="text/javascript">
function payWithRazorpayX() {
    Swal.fire({
        title: 'Confirm RazorpayX Payout?',
        html: 'Send <strong><?= c_format($request['total']) ?></strong> to <strong><?= htmlspecialchars($holder) ?></strong> via <strong><?= htmlspecialchars($mode) ?></strong>?',
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#28a745',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Yes, Send Payout',
        showLoaderOnConfirm: true,
        preConfirm: function () {
            window.location.href = '<?= base_url('payment/call_payment_function/razorpayx/doPayment/' . (int)$request['id']) ?>';
        }
    });
}
</script>
<?php endif; ?>
