<?php
/**
 * View: admin/vouchers/form (thêm / sửa)
 * Dữ liệu từ controller: $voucher (null khi thêm mới)
 */
require dirname(__DIR__) . '/_partials/layout_start.php';

$v      = $voucher ?? [];
$active = errors() ? !empty(old('is_active')) : (bool) ($v['is_active'] ?? 1);
$expiry = old('expires_at', isset($v['expires_at']) ? substr($v['expires_at'], 0, 10) : '');
?>

<p><a href="<?= e(url('admin/vouchers')) ?>">← Danh sách mã giảm giá</a></p>
<?php ad_errors(); ?>

<form method="post" action="<?= e(url($voucher ? 'admin/vouchers/update' : 'admin/vouchers/store')) ?>" class="ad-form">
    <?= csrf_field() ?>
    <?php if ($voucher): ?><input type="hidden" name="id" value="<?= (int) $voucher['id'] ?>"><?php endif; ?>

    <?php ad_field('code', 'Mã giảm giá', old('code', $v['code'] ?? '')); ?>
    <?php ad_field('discount_amount', 'Số tiền giảm (₫)', old('discount_amount', $v['discount_amount'] ?? ''), 'number', 'min="1"'); ?>
    <?php ad_field('audience_note', 'Đối tượng áp dụng', old('audience_note', $v['audience_note'] ?? '')); ?>
    <?php ad_field('expires_at', 'Ngày hết hạn (để trống nếu không giới hạn)', $expiry, 'date'); ?>
    <label class="ad-field ad-check full"><input type="checkbox" name="is_active" value="1" <?= $active ? 'checked' : '' ?>> Đang bật</label>

    <div class="full"><button class="ad-btn main"><?= $voucher ? 'Lưu thay đổi' : 'Thêm mã' ?></button></div>
</form>

<?php require dirname(__DIR__) . '/_partials/layout_end.php'; ?>
