<?php
/**
 * View: admin/plans/form (thêm / sửa)
 * Dữ liệu từ controller: $plan (null khi thêm mới)
 */
require dirname(__DIR__) . '/_partials/layout_start.php';

$p      = $plan ?? [];
$active = errors() ? !empty(old('is_active')) : (bool) ($p['is_active'] ?? 1);
?>

<p><a href="<?= e(url('admin/plans')) ?>">← Danh sách gói</a></p>
<?php ad_errors(); ?>

<form method="post" action="<?= e(url($plan ? 'admin/plans/update' : 'admin/plans/store')) ?>" class="ad-form">
    <?= csrf_field() ?>
    <?php if ($plan): ?><input type="hidden" name="id" value="<?= (int) $plan['id'] ?>"><?php endif; ?>

    <?php ad_field('code', 'Mã gói', old('code', $p['code'] ?? '')); ?>
    <?php ad_field('name', 'Tên gói', old('name', $p['name'] ?? '')); ?>
    <?php ad_select('audience', 'Đối tượng', ['candidate' => 'Ứng viên', 'recruiter' => 'Nhà tuyển dụng', 'enterprise' => 'Doanh nghiệp'], old('audience', $p['audience'] ?? 'candidate')); ?>
    <?php ad_select('product_type', 'Loại sản phẩm', ['subscription' => 'Gói thuê bao', 'custom' => 'Tuỳ chỉnh'], old('product_type', $p['product_type'] ?? 'subscription')); ?>
    <?php ad_field('duration_months', 'Thời hạn (tháng)', old('duration_months', $p['duration_months'] ?? ''), 'number', 'min="0"'); ?>
    <?php ad_field('seats', 'Số seat', old('seats', $p['seats'] ?? ''), 'number', 'min="0"'); ?>
    <?php ad_field('list_price', 'Giá niêm yết (₫)', old('list_price', $p['list_price'] ?? ''), 'number', 'min="0"'); ?>
    <?php ad_field('sale_price', 'Giá bán (₫)', old('sale_price', $p['sale_price'] ?? ''), 'number', 'min="0"'); ?>

    <label class="ad-field full"><span>Mô tả</span><textarea name="description"><?= e(old('description', $p['description'] ?? '')) ?></textarea></label>
    <label class="ad-field ad-check full"><input type="checkbox" name="is_active" value="1" <?= $active ? 'checked' : '' ?>> Đang bán</label>

    <div class="full"><button class="ad-btn main"><?= $plan ? 'Lưu thay đổi' : 'Thêm gói' ?></button></div>
</form>

<?php require dirname(__DIR__) . '/_partials/layout_end.php'; ?>
