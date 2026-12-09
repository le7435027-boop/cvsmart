<?php
/**
 * View: admin/vouchers/index
 * Dữ liệu từ controller: $vouchers
 */
require dirname(__DIR__) . '/_partials/layout_start.php';
?>

<p><a class="ad-btn main" href="<?= e(url('admin/vouchers/create')) ?>">Thêm mã giảm giá</a></p>

<?php if (!$vouchers): ?>
    <div class="ad-empty">Chưa có mã giảm giá.</div>
<?php else: ?>
    <div class="ad-table-wrap">
        <table>
            <tr><th>Mã</th><th class="num">Giảm</th><th>Đối tượng</th><th>Hết hạn</th><th>Trạng thái</th><th></th></tr>
            <?php foreach ($vouchers as $v): ?>
                <?php $expired = $v['expires_at'] && strtotime($v['expires_at']) < time(); ?>
                <tr>
                    <td><?= e($v['code']) ?></td>
                    <td class="num"><?= e(money($v['discount_amount'])) ?></td>
                    <td><?= e($v['audience_note'] ?? '—') ?></td>
                    <td><?= $v['expires_at'] ? e(date('d/m/Y', strtotime($v['expires_at']))) : 'Không giới hạn' ?></td>
                    <td><?= $expired ? ad_badge('expired') : ($v['is_active'] ? ad_badge('active') : ad_badge('draft')) ?></td>
                    <td>
                        <div class="ad-actions">
                            <a class="ad-btn" href="<?= e(url('admin/vouchers/edit', ['id' => $v['id']])) ?>">Sửa</a>
                            <?php ad_button('admin/vouchers/delete', ['id' => $v['id']], 'Xoá', 'Xoá mã này? Mã đã được dùng sẽ chỉ bị tắt.', 'danger'); ?>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>
    </div>
<?php endif; ?>

<?php require dirname(__DIR__) . '/_partials/layout_end.php'; ?>
