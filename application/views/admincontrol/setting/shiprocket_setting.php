<?php
$enabled         = (int)($shiprocket['enabled'] ?? 0);
$api_email       = $shiprocket['api_email'] ?? '';
$api_password    = $shiprocket['api_password'] ?? '';
$pickup_location = $shiprocket['pickup_location'] ?? 'Primary';
$default_weight  = $shiprocket['default_weight'] ?? '0.5';
$default_length  = $shiprocket['default_length'] ?? '15';
$default_breadth = $shiprocket['default_breadth'] ?? '15';
$default_height  = $shiprocket['default_height'] ?? '10';
$webhook_url     = base_url('store/shipping_webhook');
?>

<div class="container-fluid py-3">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-dark text-white py-3 d-flex align-items-center justify-content-between">
                    <h5 class="mb-0 fw-bold"><i class="fas fa-shipping-fast me-2 text-warning"></i>Shiprocket Shipping &amp; Tracking Settings</h5>
                    <a href="<?= base_url('admincontrol/listorders') ?>" class="btn btn-sm btn-outline-light">Back to Orders</a>
                </div>
                <div class="card-body p-4">
                    <?php if ($this->session->flashdata('success')): ?>
                        <div class="alert alert-success"><?= $this->session->flashdata('success') ?></div>
                    <?php endif; ?>
                    <?php if ($this->session->flashdata('error')): ?>
                        <div class="alert alert-danger"><?= $this->session->flashdata('error') ?></div>
                    <?php endif; ?>

                    <form method="post" action="<?= base_url('admincontrol/shiprocket_setting') ?>">
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Shiprocket Integration Status</label>
                            <select name="shiprocket[enabled]" class="form-select">
                                <option value="0" <?= $enabled === 0 ? 'selected' : '' ?>>Disabled</option>
                                <option value="1" <?= $enabled === 1 ? 'selected' : '' ?>>Enabled</option>
                            </select>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">Shiprocket API User Email</label>
                                <input type="email" name="shiprocket[api_email]" class="form-control" value="<?= htmlspecialchars($api_email) ?>" placeholder="api-user@yourcompany.com" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">Shiprocket API Password</label>
                                <input type="password" name="shiprocket[api_password]" class="form-control" value="<?= htmlspecialchars($api_password) ?>" placeholder="Enter API User password" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Default Pickup Location Name</label>
                            <input type="text" name="shiprocket[pickup_location]" class="form-control" value="<?= htmlspecialchars($pickup_location) ?>" placeholder="Primary">
                            <small class="text-muted">Must match your Pickup Address nickname in Shiprocket → Settings → Pickup Addresses.</small>
                        </div>

                        <div class="row">
                            <div class="col-6 col-md-3 mb-3">
                                <label class="form-label fw-semibold">Weight (kg)</label>
                                <input type="number" step="0.01" min="0.05" name="shiprocket[default_weight]" class="form-control" value="<?= htmlspecialchars($default_weight) ?>">
                            </div>
                            <div class="col-6 col-md-3 mb-3">
                                <label class="form-label fw-semibold">Length (cm)</label>
                                <input type="number" step="0.1" min="1" name="shiprocket[default_length]" class="form-control" value="<?= htmlspecialchars($default_length) ?>">
                            </div>
                            <div class="col-6 col-md-3 mb-3">
                                <label class="form-label fw-semibold">Breadth (cm)</label>
                                <input type="number" step="0.1" min="1" name="shiprocket[default_breadth]" class="form-control" value="<?= htmlspecialchars($default_breadth) ?>">
                            </div>
                            <div class="col-6 col-md-3 mb-3">
                                <label class="form-label fw-semibold">Height (cm)</label>
                                <input type="number" step="0.1" min="1" name="shiprocket[default_height]" class="form-control" value="<?= htmlspecialchars($default_height) ?>">
                            </div>
                        </div>

                        <div class="alert alert-info">
                            <strong>Shiprocket Webhook URL:</strong><br>
                            <code><?= htmlspecialchars($webhook_url) ?></code>
                            <div class="small mt-1">Paste this URL in Shiprocket → Settings → API → Webhooks to auto-sync live delivery status.</div>
                        </div>

                        <button type="submit" class="btn btn-primary px-4 fw-semibold">
                            <i class="fas fa-save me-2"></i>Save Shiprocket Settings
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
