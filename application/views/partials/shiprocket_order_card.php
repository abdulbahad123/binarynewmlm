<?php
$sr_order_id   = $order['shiprocket_order_id'] ?? '';
$sr_awb        = $order['shiprocket_awb'] ?? ($order['shipping_tracking_number'] ?? '');
$sr_courier    = $order['shiprocket_courier'] ?? ($order['shipping_carrier'] ?? '');
$sr_status     = $order['shiprocket_status'] ?? '';
$sr_label_url  = $order['shiprocket_label_url'] ?? '';
$sr_track_url  = $order['shiprocket_tracking_url'] ?? '';
$sr_prefix     = isset($sr_base_route) ? $sr_base_route : 'admincontrol';
?>
<div class="card shadow-sm border-0 mb-4">
    <div class="card-header bg-dark text-white py-3 d-flex align-items-center justify-content-between">
        <h5 class="mb-0 fw-bold"><i class="fas fa-shipping-fast me-2 text-warning"></i>Shiprocket Shipping &amp; Tracking</h5>
        <?php if (!empty($sr_status)): ?>
            <span class="badge bg-warning text-dark"><?= htmlspecialchars($sr_status) ?></span>
        <?php endif; ?>
    </div>
    <div class="card-body">
        <?php if (empty($sr_order_id) && empty($sr_awb)): ?>
            <form method="post" action="<?= base_url($sr_prefix . '/shiprocket_ship/' . (int)$order['id']) ?>" class="row g-3 align-items-end">
                <div class="col-md-5">
                    <label class="form-label fw-semibold">Pickup Location</label>
                    <input type="text" name="pickup_location" class="form-control" placeholder="Default (from Shiprocket Settings)">
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-semibold">Package Weight (kg)</label>
                    <input type="number" step="0.01" min="0.05" name="weight" class="form-control" value="0.5">
                </div>
                <div class="col-md-4">
                    <button type="submit" class="btn btn-success w-100 fw-semibold">
                        <i class="fas fa-paper-plane me-2"></i>Ship via Shiprocket
                    </button>
                </div>
            </form>
        <?php else: ?>
            <div class="row g-3 mb-3">
                <div class="col-md-3">
                    <div class="small text-muted">Shiprocket Order ID</div>
                    <div class="fw-bold"><?= htmlspecialchars($sr_order_id ?: '-') ?></div>
                </div>
                <div class="col-md-3">
                    <div class="small text-muted">AWB Tracking Number</div>
                    <div class="fw-bold text-primary"><?= htmlspecialchars($sr_awb ?: 'Pending AWB') ?></div>
                </div>
                <div class="col-md-3">
                    <div class="small text-muted">Courier Partner</div>
                    <div class="fw-bold"><?= htmlspecialchars($sr_courier ?: '-') ?></div>
                </div>
                <div class="col-md-3">
                    <div class="small text-muted">Shipping Status</div>
                    <div class="fw-bold"><?= htmlspecialchars($sr_status ?: 'Order Created') ?></div>
                </div>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <?php if (!empty($sr_awb)): ?>
                    <a href="<?= base_url($sr_prefix . '/shiprocket_sync/' . (int)$order['id']) ?>" class="btn btn-primary btn-sm">
                        <i class="fas fa-sync-alt me-1"></i>Sync Live Tracking
                    </a>
                <?php endif; ?>
                <?php if (!empty($sr_label_url)): ?>
                    <a href="<?= htmlspecialchars($sr_label_url) ?>" target="_blank" class="btn btn-outline-dark btn-sm">
                        <i class="fas fa-print me-1"></i>Download Shipping Label
                    </a>
                <?php endif; ?>
                <?php if (!empty($sr_track_url)): ?>
                    <a href="<?= htmlspecialchars($sr_track_url) ?>" target="_blank" class="btn btn-outline-success btn-sm">
                        <i class="fas fa-external-link-alt me-1"></i>Open Shiprocket Tracker
                    </a>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>
</div>
