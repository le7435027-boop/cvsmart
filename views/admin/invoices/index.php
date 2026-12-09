<?php
/**
 * View: admin/invoices/index
 * Dữ liệu từ controller: $filters (status, method, q), $result, $methods
 */
require dirname(__DIR__) . '/_partials/layout_start.php';

$methodOptions = [];
foreach ($methods as $m) $methodOptions[$m] = ad_label($m);
$params = array_filter($filters, fn($v) => $v !== null && $v !== '');
?>

<form method="get" class="ad-bar">
    <input type="hidden" name="action" value="admin/invoices">
    <label class="ad-field grow"><span>Tìm kiếm</span><input type="text" name="q" value="<?= e($filters['q']) ?>" placeholder="Mã hoá đơn, tên hoặc email"></label>
    <?php ad_select('status', 'Trạng thái', ['processing' => 'Đang xử lý', 'success' => 'Thành công', 'failed' => 'Thất bại', 'refunded' => 'Đã hoàn tiền'], $filters['status'], true); ?>
    <?php ad_select('method', 'Thanh toán', $methodOptions, $filters['method'], true); ?>
    <button class="ad-btn main">Lọc</button>
    <a class="ad-btn" href="<?= e(url('admin/invoices')) ?>">Xoá lọc</a>
</form>

<p><?= (int) $result['total'] ?> hoá đơn</p>

<?php if (!$result['data']): ?>
    <div class="ad-empty">Không có hoá đơn phù hợp.</div>
<?php else: ?>
    <div class="ad-table-wrap">
        <table>
            <tr><th>Mã hoá đơn</th><th>Khách hàng</th><th>Gói</th><th class="num">Số tiền</th><th>Thanh toán</th><th>Trạng thái</th><th>Ngày tạo</th><th></th></tr>
            <?php foreach ($result['data'] as $i): ?>
                <tr>
                    <td><?= e($i['invoice_no']) ?></td>
                    <td><?= e($i['full_name']) ?><small><?= e($i['email']) ?></small></td>
                    <td><?= e($i['plan_name']) ?></td>
                    <td class="num"><?= e(money($i['amount'])) ?></td>
                    <td><?= e(ad_label($i['payment_method'])) ?></td>
                    <td><?= ad_badge($i['status']) ?></td>
                    <td><?= e(date('d/m/Y H:i', strtotime($i['created_at']))) ?></td>
                    <td><a class="ad-btn" href="<?= e(url('admin/invoices/show', ['id' => $i['id']])) ?>">Chi tiết</a></td>
                </tr>
            <?php endforeach; ?>
        </table>
    </div>
    <?php ad_pager($result, 'admin/invoices', $params); ?>
<?php endif; ?>

<?php require dirname(__DIR__) . '/_partials/layout_end.php'; ?>
