<?php
/**
 * View: admin/templates/form (thêm / sửa)
 * Dữ liệu từ controller: $template (null khi thêm mới), $industries, $industryIds
 */
require dirname(__DIR__) . '/_partials/layout_start.php';

$t        = $template ?? [];
$selected = array_map('intval', (array) old('industries', $industryIds));
?>

<p><a href="<?= e(url('admin/templates')) ?>">← Danh sách mẫu CV</a></p>
<?php ad_errors(); ?>

<form method="post" action="<?= e(url($template ? 'admin/templates/update' : 'admin/templates/store')) ?>" enctype="multipart/form-data" class="ad-form">
    <?= csrf_field() ?>
    <?php if ($template): ?><input type="hidden" name="id" value="<?= (int) $template['id'] ?>"><?php endif; ?>

    <?php ad_field('code', 'Mã mẫu', old('code', $t['code'] ?? '')); ?>
    <?php ad_field('name', 'Tên mẫu', old('name', $t['name'] ?? '')); ?>
    <?php ad_select('column_layout', 'Bố cục', ['1_column' => '1 cột', '2_column' => '2 cột'], old('column_layout', $t['column_layout'] ?? '1_column')); ?>
    <?php ad_select('access_tier', 'Hạng truy cập', ['free' => 'Free', 'pro_vip' => 'Pro / VIP', 'enterprise' => 'Doanh nghiệp'], old('access_tier', $t['access_tier'] ?? 'free')); ?>
    <?php ad_field('ats_score', 'Điểm ATS (0–100)', old('ats_score', $t['ats_score'] ?? ''), 'number', 'min="0" max="100" step="0.1"'); ?>
    <?php ad_field('version', 'Phiên bản', old('version', $t['version'] ?? 'v1.0.0')); ?>
    <?php ad_select('status', 'Trạng thái', ['draft' => 'Nháp', 'published' => 'Đã xuất bản'], old('status', $t['status'] ?? 'draft')); ?>

    <label class="ad-field">
        <span>Ảnh xem trước (tối đa 2MB)</span>
        <input type="file" name="thumbnail" accept="image/*">
        <?php if (errors('thumbnail')): ?><small class="ad-err"><?= e(errors('thumbnail')) ?></small><?php endif; ?>
        <?php if (!empty($t['thumbnail_file'])): ?><img class="ad-thumb" src="<?= e(BASE_ASSETS_UPLOADS . $t['thumbnail_file']) ?>" alt=""><?php endif; ?>
    </label>

    <label class="ad-field full"><span>Mô tả</span><textarea name="description"><?= e(old('description', $t['description'] ?? '')) ?></textarea></label>
    <label class="ad-field full"><span>CSS bố cục</span><textarea name="css_layout"><?= e(old('css_layout', $t['css_layout'] ?? '')) ?></textarea></label>

    <div class="ad-field full">
        <span>Ngành nghề phù hợp</span>
        <div class="ad-checks">
            <?php foreach ($industries as $i): ?>
                <label><input type="checkbox" name="industries[]" value="<?= (int) $i['id'] ?>" <?= in_array((int) $i['id'], $selected, true) ? 'checked' : '' ?>> <?= e($i['name']) ?></label>
            <?php endforeach; ?>
        </div>
    </div>

    <div class="full"><button class="ad-btn main"><?= $template ? 'Lưu thay đổi' : 'Thêm mẫu' ?></button></div>
</form>

<?php require dirname(__DIR__) . '/_partials/layout_end.php'; ?>
