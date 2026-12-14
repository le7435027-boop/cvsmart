<?php
/**
 * View: admin/invoices/show
 * Dữ liệu từ controller: $invoice (Invoice::detail)
 */
$adTitle = 'Hoá đơn #' . $invoice['invoice_no'];
$adSub   = 'Chi tiết giao dịch, đối soát thanh toán và hoàn tiền.';
$adActions = '<a class="ad-btn" href="' . e(url('admin/invoices')) . '"><i class="bi bi-arrow-left"></i> Danh sách hoá đơn</a>';
require dirname(__DIR__) . '/_partials/layout_start.php';
?>

<?php ad_errors(); ?>

<div class="ad-hero">
    <?= ad_avatar((string) $invoice['full_name'], 'lg') ?>
    <div>
        <h2><a href="<?= e(url('admin/users/show', ['id' => $invoice['user_id']])) ?>" style="color:inherit;text-decoration:none"><?= e($invoice['full_name']) ?></a></h2>
        <div class="sub"><?= e($invoice['email']) ?><?php if ($invoice['company_name']): ?> · <?= e($invoice['company_name']) ?><?= $invoice['tax_code'] ? ' · MST ' . e($invoice['tax_code']) : '' ?><?php endif; ?></div>
        <div class="tags"><?= ad_badge($invoice['status']) ?> <span class="ad-chip"><i class="bi <?= e(ad_icon_method((string) $invoice['payment_method'])) ?>"></i> <?= e(ad_label($invoice['payment_method'])) ?></span><?php if ($invoice['vat_invoice_requested']): ?> <span class="ad-chip ad-chip-pro_vip">Yêu cầu hoá đơn VAT</span><?php endif; ?></div>
    </div>
    <div style="text-align:right"><small class="sm">Số tiền thanh toán</small><div class="ad-amount" style="margin:0"><?= e(money($invoice['amount'])) ?></div><small class="sm"><?= $invoice['vat_included'] ? 'Đã gồm VAT' : '' ?></small></div>
</div>

<div class="ad-cols">
    <section class="ad-panel">
        <h3>Chi tiết giao dịch</h3>
        <p class="sub">Thông tin gói, giá và cổng thanh toán.</p>
        <dl class="ad-dl">
            <dt>Mã hoá đơn</dt><dd class="mono"><?= e($invoice['invoice_no']) ?></dd>
            <dt>Gói</dt><dd><?= e($invoice['plan_name']) ?> <span class="mono">(<?= e($invoice['plan_code']) ?>)</span><?= $invoice['duration_months'] ? ' · ' . (int) $invoice['duration_months'] . ' tháng' : '' ?></dd>
            <dt>Giá niêm yết</dt><dd><?= e(money($invoice['list_amount'])) ?></dd>
            <dt>Giảm giá</dt><dd><?= e(money($invoice['discount_amount'])) ?><?= $invoice['voucher_code'] ? ' · mã <span class="ad-vcode" style="padding:2px 8px">' . e($invoice['voucher_code']) . '</span>' : '' ?></dd>
            <dt>Thanh toán</dt><dd><b><?= e(money($invoice['amount'])) ?></b> <?= $invoice['vat_included'] ? '(đã gồm VAT)' : '' ?></dd>
            <dt>Xuất hoá đơn VAT</dt><dd><?= $invoice['vat_invoice_requested'] ? 'Có yêu cầu' : 'Không' ?></dd>
            <dt>Phương thức</dt><dd><?= e(ad_label($invoice['payment_method'])) ?><?= $invoice['gateway'] ? ' · ' . e($invoice['gateway']) : '' ?></dd>
            <dt>Mã giao dịch</dt><dd class="mono"><?= e($invoice['gateway_ref'] ?? '—') ?></dd>
            <dt>Ghi chú</dt><dd><?= e($invoice['note'] ?? '—') ?></dd>
            <dt>Ngày tạo</dt><dd><?= e($invoice['created_at']) ?></dd>
        </dl>
    </section>

    <section class="ad-sec">
        <?php if ($invoice['status'] === 'processing'): ?>
            <div class="ad-panel">
                <h3><i class="bi bi-check2-circle" style="color:var(--ad-green)"></i> Xác nhận thanh toán</h3>
                <p class="sub">Đối soát với ngân hàng / cổng thanh toán rồi kích hoạt gói cho khách hàng.</p>
                <form method="post" action="<?= e(url('admin/invoices/confirm')) ?>" class="ad-sec" onsubmit="return confirm('Xác nhận đã nhận tiền và kích hoạt gói?')">
                    <?= csrf_field() ?>
                    <input type="hidden" name="id" value="<?= (int) $invoice['id'] ?>">
                    <label class="ad-field"><span>Mã giao dịch ngân hàng / cổng</span><input type="text" name="gateway_ref" value="<?= e($invoice['gateway_ref'] ?? '') ?>"></label>
                    <div><button class="ad-btn main"><i class="bi bi-check2"></i> Xác nhận thanh toán</button></div>
                </form>
            </div>
            <div class="ad-panel">
                <h3><i class="bi bi-x-octagon" style="color:var(--ad-red)"></i> Đánh dấu thất bại</h3>
                <p class="sub">Dùng khi không nhận được tiền hoặc giao dịch bị từ chối.</p>
                <form method="post" action="<?= e(url('admin/invoices/fail')) ?>" class="ad-sec" onsubmit="return confirm('Đánh dấu giao dịch thất bại?')">
                    <?= csrf_field() ?>
                    <input type="hidden" name="id" value="<?= (int) $invoice['id'] ?>">
                    <label class="ad-field"><span>Lý do thất bại</span><input type="text" name="note"></label>
                    <div><button class="ad-btn danger"><i class="bi bi-x-lg"></i> Đánh dấu thất bại</button></div>
                </form>
            </div>
        <?php elseif ($invoice['status'] === 'success'): ?>
            <div class="ad-panel">
                <h3><i class="bi bi-arrow-counterclockwise" style="color:var(--ad-red)"></i> Hoàn tiền</h3>
                <p class="sub">Hoàn tiền sẽ huỷ gói đăng ký liên quan.</p>
                <form method="post" action="<?= e(url('admin/invoices/refund')) ?>" class="ad-sec" onsubmit="return confirm('Hoàn tiền và huỷ gói liên quan?')">
                    <?= csrf_field() ?>
                    <input type="hidden" name="id" value="<?= (int) $invoice['id'] ?>">
                    <label class="ad-field"><span>Lý do hoàn tiền</span><input type="text" name="note"></label>
                    <div><button class="ad-btn danger"><i class="bi bi-arrow-counterclockwise"></i> Hoàn tiền</button></div>
                </form>
            </div>
        <?php else: ?>
            <div class="ad-note"><i class="bi bi-info-circle"></i><div>Hoá đơn ở trạng thái <b><?= e(ad_label($invoice['status'])) ?></b> nên không còn thao tác xử lý.</div></div>
        <?php endif; ?>
    </section>
</div>

<?php require dirname(__DIR__) . '/_partials/layout_end.php'; ?>
