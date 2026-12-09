<?php
/**
 * View: admin/catalog/skills
 * Dữ liệu từ controller: $skills (nhóm theo category: ['Backend' => [[id, name, category], ...], ...])
 */
require dirname(__DIR__) . '/_partials/layout_start.php';
?>

<?php ad_errors(); ?>

<h2>Thêm kỹ năng</h2>
<form method="post" action="<?= e(url('admin/skills/save')) ?>" class="ad-bar">
    <?= csrf_field() ?>
    <label class="ad-field"><span>Tên kỹ năng</span><input type="text" name="name" required maxlength="100"></label>
    <label class="ad-field"><span>Nhóm</span><input type="text" name="category" list="skill-groups" required maxlength="255"></label>
    <datalist id="skill-groups">
        <?php foreach (array_keys($skills) as $group): ?><option value="<?= e($group) ?>"><?php endforeach; ?>
    </datalist>
    <button class="ad-btn main">Thêm</button>
</form>

<?php if (!$skills): ?>
    <div class="ad-empty">Chưa có kỹ năng.</div>
<?php endif; ?>

<?php foreach ($skills as $group => $items): ?>
    <h2><?= e($group) ?> (<?= count($items) ?>)</h2>
    <div class="ad-table-wrap">
        <table>
            <?php foreach ($items as $s): ?>
                <tr>
                    <td>
                        <form method="post" action="<?= e(url('admin/skills/save')) ?>" class="ad-inline">
                            <?= csrf_field() ?>
                            <input type="hidden" name="id" value="<?= (int) $s['id'] ?>">
                            <input type="text" name="name" value="<?= e($s['name']) ?>" required maxlength="100">
                            <input type="text" name="category" value="<?= e($s['category']) ?>" required maxlength="255">
                            <button class="ad-btn">Lưu</button>
                        </form>
                    </td>
                    <td class="num"><?php ad_button('admin/skills/delete', ['id' => $s['id']], 'Xoá', 'Xoá kỹ năng này?', 'danger'); ?></td>
                </tr>
            <?php endforeach; ?>
        </table>
    </div>
<?php endforeach; ?>

<?php require dirname(__DIR__) . '/_partials/layout_end.php'; ?>
