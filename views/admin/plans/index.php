<?php
/**
 * View: admin/plans/index
 * Dữ liệu từ controller: $plans
 */
require dirname(__DIR__) . '/_partials/layout_start.php';
?>

<p><a class="ad-btn main" href="<?= e(url('admin/plans/create')) ?>">Thêm gói dịch vụ</a></p>

<?php if (!$plans): ?>
    <div class="ad-empty">Chưa có gói dịch vụ.</div>
<?php else: ?>
    <div class="ad-table-wrap">
        <table>
            <tr><th>Gói</th><th>Đối tượng</th><th>Loại</th><th class="num">Thời hạn</th><th class="num">Giá niêm yết</th><th class="num">Giá bán</th><th class="num">Seat</th><th>Trạng thái</th><th></th></tr>
            <?php foreach ($plans as $p): ?>
                <tr>
                    <td><?= e($p['name']) ?><small><?= e($p['code']) ?></small></td>
                    <td><?= e(ad_label($p['audience'])) ?></td>
                    <td><?= e(ad_label($p['product_type'])) ?></td>
                    <td class="num"><?= $p['duration_months'] ? (int) $p['duration_months'] . ' tháng' : '—' ?></td>
                    <td class="num"><?= e(money($p['list_price'])) ?></td>
                    <td class="num"><?= e(money($p['sale_price'])) ?></td>
                    <td class="num"><?= e($p['seats'] ?? '—') ?></td>
                    <td><?= $p['is_active'] ? ad_badge('active') : ad_badge('draft') ?></td>
                    <td>
                        <div class="ad-actions">
                            <a class="ad-btn" href="<?= e(url('admin/plans/edit', ['id' => $p['id']])) ?>">Sửa</a>
                            <?php ad_button('admin/plans/delete', ['id' => $p['id']], 'Xoá', 'Xoá gói này? Gói đã có giao dịch sẽ chuyển sang ngừng bán.', 'danger'); ?>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>
    </div>
<?php endif; ?>

<?php require dirname(__DIR__) . '/_partials/layout_end.php'; ?>
