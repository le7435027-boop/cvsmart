<?php
/**
 * View: admin/catalog/skills
 * Dữ liệu từ controller: $skills (nhóm theo category: ['Backend' => [[id, name, category], ...], ...])
 */
$adTitle = 'Danh mục Kỹ năng';
$adSub   = 'Quản lý kỹ năng theo nhóm, dùng cho hồ sơ ứng viên và tin tuyển dụng.';
require dirname(__DIR__) . '/_partials/layout_start.php';

$totalSkills = array_sum(array_map('count', $skills));
?>

<?php ad_errors(); ?>

<div class="ad-kpis">
    <?php ad_kpi('Tổng kỹ năng', (string) $totalSkills, 'bi-tags', 'violet'); ?>
    <?php ad_kpi('Số nhóm', (string) count($skills), 'bi-collection', 'cyan'); ?>
</div>

<section class="ad-panel" style="margin-bottom:22px">
    <h3>Thêm kỹ năng</h3>
    <p class="sub">Chọn nhóm có sẵn hoặc nhập tên nhóm mới.</p>
    <form method="post" action="<?= e(url('admin/skills/save')) ?>" class="ad-bar" style="margin:0">
        <?= csrf_field() ?>
        <label class="ad-field grow"><span>Tên kỹ năng</span><input type="text" name="name" required maxlength="100"></label>
        <label class="ad-field grow"><span>Nhóm</span><input type="text" name="category" list="skill-groups" required maxlength="255"></label>
        <datalist id="skill-groups">
            <?php foreach (array_keys($skills) as $group): ?><option value="<?= e($group) ?>"><?php endforeach; ?>
        </datalist>
        <button class="ad-btn main"><i class="bi bi-plus-lg"></i> Thêm</button>
    </form>
</section>

<?php if (!$skills): ?>
    <div class="ad-empty"><i class="bi bi-tags"></i>Chưa có kỹ năng.</div>
<?php endif; ?>

<?php foreach ($skills as $group => $items): ?>
    <div class="ad-table-wrap ad-cat">
        <div class="ad-cat-head"><b><i class="bi bi-folder2-open" style="color:var(--ad-primary)"></i> <?= e($group) ?></b><span class="ad-chip"><?= count($items) ?> kỹ năng</span></div>
        <?php foreach ($items as $s): ?>
            <div class="ad-cat-row">
                <form method="post" action="<?= e(url('admin/skills/save')) ?>" class="ad-rowform">
                    <?= csrf_field() ?>
                    <input type="hidden" name="id" value="<?= (int) $s['id'] ?>">
                    <input type="text" name="name" value="<?= e($s['name']) ?>" required maxlength="100" aria-label="Tên kỹ năng">
                    <input type="text" name="category" value="<?= e($s['category']) ?>" required maxlength="255" aria-label="Nhóm">
                    <button class="ad-btn"><i class="bi bi-check2"></i> Lưu</button>
                </form>
                <?php ad_ico_button('admin/skills/delete', ['id' => $s['id']], 'bi-trash3', 'Xoá kỹ năng', 'Xoá kỹ năng này?', 'danger'); ?>
            </div>
        <?php endforeach; ?>
    </div>
<?php endforeach; ?>

<?php require dirname(__DIR__) . '/_partials/layout_end.php'; ?>
