<?php
/**
 * View: admin/catalog/industries
 * Dữ liệu từ controller: $industries (id, name)
 */
$adTitle = 'Danh mục Ngành nghề';
$adSub   = 'Quản lý ngành nghề, dùng để phân loại công ty, tin tuyển dụng và mẫu CV.';
require dirname(__DIR__) . '/_partials/layout_start.php';
?>

<?php ad_errors(); ?>

<div class="ad-kpis">
    <?php ad_kpi('Tổng ngành nghề', (string) count($industries), 'bi-diagram-3', 'violet'); ?>
</div>

<section class="ad-panel" style="margin-bottom:22px">
    <h3>Thêm ngành nghề</h3>
    <form method="post" action="<?= e(url('admin/industries/save')) ?>" class="ad-bar" style="margin:12px 0 0">
        <?= csrf_field() ?>
        <label class="ad-field grow"><span>Tên ngành</span><input type="text" name="name" required maxlength="100"></label>
        <button class="ad-btn main"><i class="bi bi-plus-lg"></i> Thêm</button>
    </form>
</section>

<h2>Danh sách <small><?= count($industries) ?></small></h2>
<?php if (!$industries): ?>
    <div class="ad-empty"><i class="bi bi-diagram-3"></i>Chưa có ngành nghề.</div>
<?php else: ?>
    <div class="ad-table-wrap ad-cat">
        <?php foreach ($industries as $i): ?>
            <div class="ad-cat-row">
                <form method="post" action="<?= e(url('admin/industries/save')) ?>" class="ad-rowform">
                    <?= csrf_field() ?>
                    <input type="hidden" name="id" value="<?= (int) $i['id'] ?>">
                    <input type="text" name="name" value="<?= e($i['name']) ?>" required maxlength="100" aria-label="Tên ngành">
                    <button class="ad-btn"><i class="bi bi-check2"></i> Lưu</button>
                </form>
                <?php ad_ico_button('admin/industries/delete', ['id' => $i['id']], 'bi-trash3', 'Xoá ngành', 'Xoá ngành này?', 'danger'); ?>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<?php require dirname(__DIR__) . '/_partials/layout_end.php'; ?>
