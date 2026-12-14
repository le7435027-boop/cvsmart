<?php
/**
 * View: admin/vouchers/form (thêm / sửa)
 * Dữ liệu từ controller: $voucher (null khi thêm mới)
 */
$v = $voucher ?? [];
$adTitle = $voucher ? 'Sửa mã · ' . ($v['code'] ?? '') : 'Thêm mã giảm giá';
$adSub   = 'Số tiền giảm cố định, đối tượng áp dụng và thời hạn của voucher.';
$adActions = '<a class="ad-btn" href="' . e(url('admin/vouchers')) . '"><i class="bi bi-arrow-left"></i> Danh sách mã</a>';
require dirname(__DIR__) . '/_partials/layout_start.php';

$active = errors() ? !empty(old('is_active')) : (bool) ($v['is_active'] ?? 1);
$expiry = old('expires_at', isset($v['expires_at']) ? substr($v['expires_at'], 0, 10) : '');
?>

<?php ad_errors(); ?>

<form method="post" action="<?= e(url($voucher ? 'admin/vouchers/update' : 'admin/vouchers/store')) ?>" class="ad-form" style="max-width:760px">
    <?= csrf_field() ?>
    <?php if ($voucher): ?><input type="hidden" name="id" value="<?= (int) $voucher['id'] ?>"><?php endif; ?>

    <div class="ad-field">
        <span>Mã giảm giá</span>
        <div class="ad-rowform"><input type="text" id="ad-vcode" name="code" value="<?= e(old('code', $v['code'] ?? '')) ?>" style="text-transform:uppercase"><button type="button" class="ad-btn" data-gen-code="#ad-vcode"><i class="bi bi-magic"></i> Tạo mã</button></div>
        <?php if (errors('code')): ?><small class="ad-err"><?= e(errors('code')) ?></small><?php endif; ?>
    </div>
    <?php ad_field('discount_amount', 'Số tiền giảm (₫)', old('discount_amount', $v['discount_amount'] ?? ''), 'number', 'min="1"'); ?>
    <?php ad_field('audience_note', 'Đối tượng áp dụng', old('audience_note', $v['audience_note'] ?? '')); ?>
    <?php ad_field('expires_at', 'Ngày hết hạn (để trống nếu không giới hạn)', $expiry, 'date'); ?>
    <label class="ad-switch full"><span>Đang bật<small>Tắt để tạm ngưng sử dụng mã này.</small></span><input type="checkbox" name="is_active" value="1" <?= $active ? 'checked' : '' ?>></label>

    <div class="full ad-formfoot">
        <button class="ad-btn main lg"><i class="bi bi-check2-circle"></i> <?= $voucher ? 'Lưu thay đổi' : 'Thêm mã' ?></button>
        <a class="ad-btn lg" href="<?= e(url('admin/vouchers')) ?>">Huỷ</a>
    </div>
</form>

<?php require dirname(__DIR__) . '/_partials/layout_end.php'; ?>
