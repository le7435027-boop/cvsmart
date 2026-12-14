<?php
/**
 * View: admin/vouchers/index
 * Dữ liệu từ controller: $vouchers
 */
$adTitle = 'Quản lý Mã giảm giá';
$adSub   = 'Tạo và theo dõi voucher khuyến mãi áp dụng khi thanh toán gói dịch vụ.';
$adActions = '<a class="ad-btn main" href="' . e(url('admin/vouchers/create')) . '"><i class="bi bi-plus-circle"></i> Thêm mã giảm giá</a>';
require dirname(__DIR__) . '/_partials/layout_start.php';

$list = $vouchers ?: [];
$isExpired = fn($v) => $v['expires_at'] && strtotime($v['expires_at']) < time();
$cntExpired = count(array_filter($list, $isExpired));
$cntActive  = count(array_filter($list, fn($v) => !$isExpired($v) && !empty($v['is_active'])));
?>

<div class="ad-kpis">
    <?php ad_kpi('Tổng số mã', (string) count($list), 'bi-ticket-perforated', 'violet'); ?>
    <?php ad_kpi('Đang hiệu lực', (string) $cntActive, 'bi-check2-circle', 'green'); ?>
    <?php ad_kpi('Đã hết hạn', (string) $cntExpired, 'bi-hourglass-bottom', 'amber'); ?>
    <?php ad_kpi('Đã tắt', (string) (count($list) - $cntActive - $cntExpired), 'bi-slash-circle', 'red'); ?>
</div>

<?php if (!$list): ?>
    <div class="ad-empty"><i class="bi bi-ticket-perforated"></i>Chưa có mã giảm giá.</div>
<?php else: ?>
    <div class="ad-table-wrap">
        <table>
            <tr><th>Mã</th><th class="num">Giảm</th><th>Đối tượng</th><th>Hết hạn</th><th>Trạng thái</th><th></th></tr>
            <?php foreach ($list as $v): ?>
                <?php $expired = $isExpired($v); ?>
                <tr>
                    <td><span class="ad-vcode"><?= e($v['code']) ?><button type="button" data-copy="<?= e($v['code']) ?>" title="Sao chép"><i class="bi bi-clipboard"></i></button></span></td>
                    <td class="num"><b><?= e(money($v['discount_amount'])) ?></b></td>
                    <td><?= e($v['audience_note'] ?? '—') ?></td>
                    <td><?= $v['expires_at'] ? e(date('d/m/Y', strtotime($v['expires_at']))) : 'Không giới hạn' ?></td>
                    <td><?= $expired ? ad_badge('expired') : ($v['is_active'] ? ad_badge('active') : ad_badge('draft')) ?></td>
                    <td>
                        <div class="ad-actions">
                            <a class="ad-ico" href="<?= e(url('admin/vouchers/edit', ['id' => $v['id']])) ?>" title="Sửa"><i class="bi bi-pencil"></i></a>
                            <?php ad_ico_button('admin/vouchers/delete', ['id' => $v['id']], 'bi-trash3', 'Xoá mã', 'Xoá mã này? Mã đã được dùng sẽ chỉ bị tắt.', 'danger'); ?>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>
    </div>
<?php endif; ?>

<?php require dirname(__DIR__) . '/_partials/layout_end.php'; ?>
