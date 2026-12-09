<?php
/**
 * View: admin/catalog/industries
 * Dữ liệu từ controller: $industries (id, name)
 */
require dirname(__DIR__) . '/_partials/layout_start.php';
?>

<?php ad_errors(); ?>

<h2>Thêm ngành nghề</h2>
<form method="post" action="<?= e(url('admin/industries/save')) ?>" class="ad-bar">
    <?= csrf_field() ?>
    <label class="ad-field"><span>Tên ngành</span><input type="text" name="name" required maxlength="100"></label>
    <button class="ad-btn main">Thêm</button>
</form>

<h2>Danh sách (<?= count($industries) ?>)</h2>
<?php if (!$industries): ?>
    <div class="ad-empty">Chưa có ngành nghề.</div>
<?php else: ?>
    <div class="ad-table-wrap">
        <table>
            <?php foreach ($industries as $i): ?>
                <tr>
                    <td>
                        <form method="post" action="<?= e(url('admin/industries/save')) ?>" class="ad-inline">
                            <?= csrf_field() ?>
                            <input type="hidden" name="id" value="<?= (int) $i['id'] ?>">
                            <input type="text" name="name" value="<?= e($i['name']) ?>" required maxlength="100">
                            <button class="ad-btn">Lưu</button>
                        </form>
                    </td>
                    <td class="num"><?php ad_button('admin/industries/delete', ['id' => $i['id']], 'Xoá', 'Xoá ngành này?', 'danger'); ?></td>
                </tr>
            <?php endforeach; ?>
        </table>
    </div>
<?php endif; ?>

<?php require dirname(__DIR__) . '/_partials/layout_end.php'; ?>
