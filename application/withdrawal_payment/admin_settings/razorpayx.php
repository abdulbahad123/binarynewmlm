<div class="mb-3">
    <label class="form-label">Environment</label>
    <select class="form-control" name="environment">
        <option <?= (int)($setting_data['environment'] ?? 0) === 0 ? 'selected' : '' ?> value="0">Test Mode (Sandbox)</option>
        <option <?= (int)($setting_data['environment'] ?? 0) === 1 ? 'selected' : '' ?> value="1">Live Mode</option>
    </select>
</div>

<div class="mb-3">
    <label class="form-label">Default Bank Transfer Mode</label>
    <select class="form-control" name="default_bank_mode">
        <option <?= ($setting_data['default_bank_mode'] ?? 'IMPS') === 'IMPS' ? 'selected' : '' ?> value="IMPS">IMPS</option>
        <option <?= ($setting_data['default_bank_mode'] ?? '') === 'NEFT' ? 'selected' : '' ?> value="NEFT">NEFT</option>
        <option <?= ($setting_data['default_bank_mode'] ?? '') === 'RTGS' ? 'selected' : '' ?> value="RTGS">RTGS</option>
    </select>
</div>

<hr>
<h6 class="fw-bold mb-3">RazorpayX Test Mode Credentials</h6>

<div class="mb-3">
    <label class="form-label">Test RazorpayX Account Number</label>
    <input type="text" class="form-control" name="test_account_number" value="<?= htmlspecialchars($setting_data['test_account_number'] ?? '2323230058947141') ?>">
</div>

<div class="mb-3">
    <label class="form-label">Test Key ID</label>
    <input type="text" class="form-control" name="test_key_id" value="<?= htmlspecialchars($setting_data['test_key_id'] ?? 'rzp_test_U9tR0kzHR6Mp5B') ?>">
</div>

<div class="mb-3">
    <label class="form-label">Test Key Secret</label>
    <input type="text" class="form-control" name="test_key_secret" value="<?= htmlspecialchars($setting_data['test_key_secret'] ?? 'YWxcuZ9efY7xrMkfOui2aBDE') ?>">
</div>

<hr>
<h6 class="fw-bold mb-3">RazorpayX Live Mode Credentials</h6>

<div class="mb-3">
    <label class="form-label">Live RazorpayX Account Number</label>
    <input type="text" class="form-control" name="live_account_number" value="<?= htmlspecialchars($setting_data['live_account_number'] ?? '') ?>">
</div>

<div class="mb-3">
    <label class="form-label">Live Key ID</label>
    <input type="text" class="form-control" name="live_key_id" value="<?= htmlspecialchars($setting_data['live_key_id'] ?? '') ?>">
</div>

<div class="mb-3">
    <label class="form-label">Live Key Secret</label>
    <input type="text" class="form-control" name="live_key_secret" value="<?= htmlspecialchars($setting_data['live_key_secret'] ?? '') ?>">
</div>

<hr>
<h6 class="fw-bold mb-3">Status Mapping</h6>

<div class="mb-3">
    <label class="form-label">Processed / Success Status</label>
    <select name="success_status_id" class="form-control">
        <?php foreach ($status_list as $status_id => $name): ?>
            <option value="<?= $status_id ?>" <?= ((int)($setting_data['success_status_id'] ?? 1) === (int)$status_id) ? 'selected' : '' ?>><?= $name ?></option>
        <?php endforeach; ?>
    </select>
</div>

<div class="mb-3">
    <label class="form-label">Processing / Queued Status</label>
    <select name="processing_status_id" class="form-control">
        <?php foreach ($status_list as $status_id => $name): ?>
            <option value="<?= $status_id ?>" <?= ((int)($setting_data['processing_status_id'] ?? 7) === (int)$status_id) ? 'selected' : '' ?>><?= $name ?></option>
        <?php endforeach; ?>
    </select>
</div>

<div class="mb-3">
    <label class="form-label">Failed / Reversed Status</label>
    <select name="failed_status_id" class="form-control">
        <?php foreach ($status_list as $status_id => $name): ?>
            <option value="<?= $status_id ?>" <?= ((int)($setting_data['failed_status_id'] ?? 5) === (int)$status_id) ? 'selected' : '' ?>><?= $name ?></option>
        <?php endforeach; ?>
    </select>
</div>
