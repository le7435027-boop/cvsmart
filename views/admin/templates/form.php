<?php
/**
 * View: admin/templates/form (thêm / sửa)
 * Dữ liệu từ controller: $template (null khi thêm mới), $industries, $industryIds
 */
$t = $template ?? [];
$adTitle = $template ? 'Studio chỉnh sửa mẫu · ' . ($t['name'] ?? '') : 'Thêm mẫu CV mới';
$adSub   = 'Thiết lập thông tin cơ bản, phân quyền gói, ngành nghề, ảnh xem trước và CSS bố cục của mẫu.';
$adActions = '<a class="ad-btn" href="' . e(url('admin/templates')) . '"><i class="bi bi-arrow-left"></i> Danh sách mẫu CV</a>';
require dirname(__DIR__) . '/_partials/layout_start.php';

$selected = array_map('intval', (array) old('industries', $industryIds));
$thumb    = !empty($t['thumbnail_file']) ? BASE_ASSETS_UPLOADS . $t['thumbnail_file'] : '';
?>

<?php ad_errors(); ?>

<form method="post" action="<?= e(url($template ? 'admin/templates/update' : 'admin/templates/store')) ?>" enctype="multipart/form-data">
    <?= csrf_field() ?>
    <?php if ($template): ?><input type="hidden" name="id" value="<?= (int) $template['id'] ?>"><?php endif; ?>

    <div class="ad-form-wrap" data-tabs>
        <div class="ad-panel">
            <div class="ad-tabs">
                <button type="button" class="on" data-tab="basic"><i class="bi bi-info-circle"></i> Thông tin cơ bản</button>
                <button type="button" data-tab="css"><i class="bi bi-code-slash"></i> CSS &amp; Layout</button>
            </div>

            <div class="ad-form" style="border:0;box-shadow:none;padding:0" data-pane="basic">
                <?php ad_field('name', 'Tên hiển thị mẫu CV', old('name', $t['name'] ?? '')); ?>
                <?php ad_field('code', 'Mã code mẫu', old('code', $t['code'] ?? ''), 'text', 'placeholder="TPL-TECH-08"'); ?>
                <?php ad_select('column_layout', 'Cấu trúc cột', ['1_column' => '1 cột (khuyên dùng ATS)', '2_column' => '2 cột'], old('column_layout', $t['column_layout'] ?? '1_column')); ?>
                <?php ad_field('ats_score', 'Điểm ATS (0–100)', old('ats_score', $t['ats_score'] ?? ''), 'number', 'min="0" max="100" step="0.1"'); ?>

                <?php ad_radio_cards('access_tier', 'Phân quyền gói dịch vụ', [
                    'free'       => ['Miễn phí', 'Cho mọi ứng viên'],
                    'pro_vip'    => ['Gói Pro VIP', 'Candidate Pro'],
                    'enterprise' => ['Doanh nghiệp', 'B2B Custom'],
                ], old('access_tier', $t['access_tier'] ?? 'free')); ?>

                <div class="ad-field full">
                    <span>Ngành nghề đề xuất</span>
                    <div class="ad-checks">
                        <?php foreach ($industries as $i): ?>
                            <label><input type="checkbox" name="industries[]" value="<?= (int) $i['id'] ?>" <?= in_array((int) $i['id'], $selected, true) ? 'checked' : '' ?>><?= e($i['name']) ?></label>
                        <?php endforeach; ?>
                    </div>
                </div>

                <label class="ad-field full"><span>Mô tả</span><textarea name="description"><?= e(old('description', $t['description'] ?? '')) ?></textarea></label>
            </div>

            <div data-pane="css" hidden>
                <label class="ad-field"><span>CSS bố cục</span>
                    <textarea class="code" name="css_layout" spellcheck="false"><?= e(old('css_layout', $t['css_layout'] ?? '')) ?></textarea>
                    <span class="hint">CSS áp dụng cho mẫu khi dựng CV. Giữ bố cục đơn giản, không dùng bảng phức tạp để đạt chuẩn ATS.</span>
                </label>
            </div>
        </div>

        <aside class="ad-panel ad-sec">
            <h3>Xuất bản &amp; hình ảnh</h3>
            <?php ad_select('status', 'Trạng thái', ['draft' => 'Nháp', 'published' => 'Đã xuất bản'], old('status', $t['status'] ?? 'draft')); ?>
            <?php ad_field('version', 'Phiên bản', old('version', $t['version'] ?? 'v1.0.0')); ?>

            <div class="ad-field">
                <span>Ảnh xem trước (tối đa 2MB)</span>
                <div class="ad-upload">
                    <img id="ad-thumb-preview" src="<?= e($thumb) ?>" alt="" <?= $thumb ? '' : 'hidden' ?>>
                    <div class="info"><input type="file" name="thumbnail" accept="image/*" data-preview="#ad-thumb-preview"><span class="hint">PNG/WebP, tỷ lệ A4 (1:1.41).</span></div>
                </div>
                <?php if (errors('thumbnail')): ?><small class="ad-err"><?= e(errors('thumbnail')) ?></small><?php endif; ?>
            </div>

            <div class="ad-formfoot">
                <button class="ad-btn main lg"><i class="bi bi-cloud-check"></i> <?= $template ? 'Lưu thay đổi' : 'Thêm mẫu' ?></button>
                <a class="ad-btn lg" href="<?= e(url('admin/templates')) ?>">Huỷ</a>
            </div>
            <?php if ($template && !empty($t['version'])): ?><small class="hint" style="color:var(--ad-muted)">Phiên bản hiện tại: <?= e($t['version']) ?></small><?php endif; ?>
        </aside>
    </div>
</form>

<?php require dirname(__DIR__) . '/_partials/layout_end.php'; ?>
