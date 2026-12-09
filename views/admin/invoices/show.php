<?php
/**
 * View: admin/invoices/show
 * Dữ liệu từ controller: $invoice (Invoice::detail)
 */
require dirname(__DIR__) . '/_partials/layout_start.php';
?>

<p><a href="<?= e(url('admin/invoices')) ?>">← Danh sách hoá đơn</a></p>

<h2><?= e($invoice['invoice_no']) ?> <?= ad_badge($invoice['status']) ?></h2>
<dl class="ad-dl">
    <dt>Khách hàng</dt><dd><a href="<?= e(url('admin/users/show', ['id' => $invoice['user_id']])) ?>"><?= e($invoice['full_name']) ?></a> · <?= e($invoice['email']) ?></dd>
    <?php if ($invoice['company_name']): ?>
        <dt>Công ty</dt><dd><?= e($invoice['company_name']) ?><?= $invoice['tax_code'] ? ' · MST ' . e($invoice['tax_code']) : '' ?></dd>
    <?php endif; ?>
    <dt>Gói</dt><dd><?= e($invoice['plan_name']) ?> (<?= e($invoice['plan_code']) ?>)<?= $invoice['duration_months'] ? ' · ' . (int) $invoice['duration_months'] . ' tháng' : '' ?></dd>
    <dt>Giá niêm yết</dt><dd><?= e(money($invoice['list_amount'])) ?></dd>
    <dt>Giảm giá</dt><dd><?= e(money($invoice['discount_amount'])) ?><?= $invoice['voucher_code'] ? ' · mã ' . e($invoice['voucher_code']) : '' ?></dd>
    <dt>Thanh toán</dt><dd><b><?= e(money($invoice['amount'])) ?></b> <?= $invoice['vat_included'] ? '(đã gồm VAT)' : '' ?></dd>
    <dt>Xuất hoá đơn VAT</dt><dd><?= $invoice['vat_invoice_requested'] ? 'Có yêu cầu' : 'Không' ?></dd>
    <dt>Phương thức</dt><dd><?= e(ad_label($invoice['payment_method'])) ?><?= $invoice['gateway'] ? ' · ' . e($invoice['gateway']) : '' ?></dd>
    <dt>Mã giao dịch</dt><dd><?= e($invoice['gateway_ref'] ?? '—') ?></dd>
    <dt>Ghi chú</dt><dd><?= e($invoice['note'] ?? '—') ?></dd>
    <dt>Ngày tạo</dt><dd><?= e($invoice['created_at']) ?></dd>
</dl>

<?php if ($invoice['status'] === 'processing'): ?>
    <h2>Đối soát giao dịch</h2>
    <div class="ad-cols">
        <form method="post" action="<?= e(url('admin/invoices/confirm')) ?>" class="ad-bar" onsubmit="return confirm('Xác nhận đã nhận tiền và kích hoạt gói?')">
            <?= csrf_field() ?>
            <input type="hidden" name="id" value="<?= (int) $invoice['id'] ?>">
            <label class="ad-field grow"><span>Mã giao dịch ngân hàng / cổng</span><input type="text" name="gateway_ref" value="<?= e($invoice['gateway_ref'] ?? '') ?>"></label>
            <button class="ad-btn main">Xác nhận thanh toán</button>
        </form>
        <form method="post" action="<?= e(url('admin/invoices/fail')) ?>" class="ad-bar" onsubmit="return confirm('Đánh dấu giao dịch thất bại?')">
            <?= csrf_field() ?>
            <input type="hidden" name="id" value="<?= (int) $invoice['id'] ?>">
            <label class="ad-field grow"><span>Lý do thất bại</span><input type="text" name="note"></label>
            <button class="ad-btn danger">Đánh dấu thất bại</button>
        </form>
    </div>
<?php elseif ($invoice['status'] === 'success'): ?>
    <h2>Hoàn tiền</h2>
    <form method="post" action="<?= e(url('admin/invoices/refund')) ?>" class="ad-bar" onsubmit="return confirm('Hoàn tiền và huỷ gói liên quan?')">
        <?= csrf_field() ?>
        <input type="hidden" name="id" value="<?= (int) $invoice['id'] ?>">
        <label class="ad-field grow"><span>Lý do hoàn tiền</span><input type="text" name="note"></label>
        <button class="ad-btn danger">Hoàn tiền</button>
    </form>
<?php endif; ?>

<?php require dirname(__DIR__) . '/_partials/layout_end.php'; ?>
