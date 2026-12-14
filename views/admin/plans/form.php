<?php
/**
 * View: admin/plans/form (thêm / sửa)
 * Dữ liệu từ controller: $plan (null khi thêm mới)
 */
$p = $plan ?? [];
$adTitle = $plan ? 'Sửa gói · ' . ($p['name'] ?? '') : 'Thêm gói dịch vụ';
$adSub   = 'Thông tin gói, giá bán và trạng thái hiển thị trên trang bảng giá.';
$adActions = '<a class="ad-btn" href="' . e(url('admin/plans')) . '"><i class="bi bi-arrow-left"></i> Danh sách gói</a>';
require dirname(__DIR__) . '/_partials/layout_start.php';

$active = errors() ? !empty(old('is_active')) : (bool) ($p['is_active'] ?? 1);
?>

<?php ad_errors(); ?>

<form method="post" action="<?= e(url($plan ? 'admin/plans/update' : 'admin/plans/store')) ?>" class="ad-form" style="max-width:900px">
    <?= csrf_field() ?>
    <?php if ($plan): ?><input type="hidden" name="id" value="<?= (int) $plan['id'] ?>"><?php endif; ?>

    <?php ad_field('code', 'Mã gói', old('code', $p['code'] ?? '')); ?>
    <?php ad_field('name', 'Tên gói', old('name', $p['name'] ?? '')); ?>

    <?php ad_radio_cards('audience', 'Đối tượng', [
        'candidate'  => ['Ứng viên', 'Tạo CV & chấm điểm ATS'],
        'recruiter'  => ['Nhà tuyển dụng', 'Đăng tin & tìm CV'],
        'enterprise' => ['Doanh nghiệp', 'Nhiều seat, tuỳ chỉnh'],
    ], old('audience', $p['audience'] ?? 'candidate')); ?>

    <?php ad_select('product_type', 'Loại sản phẩm', ['subscription' => 'Gói thuê bao', 'custom' => 'Tuỳ chỉnh'], old('product_type', $p['product_type'] ?? 'subscription')); ?>
    <?php ad_field('duration_months', 'Thời hạn (tháng)', old('duration_months', $p['duration_months'] ?? ''), 'number', 'min="0"'); ?>
    <?php ad_field('seats', 'Số seat', old('seats', $p['seats'] ?? ''), 'number', 'min="0"'); ?>
    <div></div>
    <?php ad_field('list_price', 'Giá niêm yết (₫)', old('list_price', $p['list_price'] ?? ''), 'number', 'min="0"'); ?>
    <div class="ad-field"><?php ad_field('sale_price', 'Giá bán (₫)', old('sale_price', $p['sale_price'] ?? ''), 'number', 'min="0"'); ?><small class="hint" data-discount style="color:var(--ad-green);font-weight:700"></small></div>

    <label class="ad-field full"><span>Mô tả</span><textarea name="description"><?= e(old('description', $p['description'] ?? '')) ?></textarea></label>
    <label class="ad-switch full"><span>Đang bán<small>Tắt để ẩn gói khỏi trang bảng giá nhưng vẫn giữ lịch sử giao dịch.</small></span><input type="checkbox" name="is_active" value="1" <?= $active ? 'checked' : '' ?>></label>

    <div class="full ad-formfoot">
        <button class="ad-btn main lg"><i class="bi bi-check2-circle"></i> <?= $plan ? 'Lưu thay đổi' : 'Thêm gói' ?></button>
        <a class="ad-btn lg" href="<?= e(url('admin/plans')) ?>">Huỷ</a>
    </div>
</form>

<?php require dirname(__DIR__) . '/_partials/layout_end.php'; ?>
