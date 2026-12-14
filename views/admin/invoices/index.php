<?php
/**
 * View: admin/invoices/index
 * Dữ liệu từ controller: $filters (status, method, q), $result, $methods
 */
$adTitle = 'Quản lý Giao dịch & Hoá đơn';
$adSub   = 'Theo dõi thanh toán, đối soát giao dịch chuyển khoản, xử lý hoàn tiền và hoá đơn VAT theo thời gian thực.';
$adActions = '<button type="button" class="ad-btn" data-export-csv="#ad-inv-table" data-name="hoa-don"><i class="bi bi-file-earmark-excel"></i> Xuất CSV (trang này)</button>';
require dirname(__DIR__) . '/_partials/layout_start.php';

$methodOptions = [];
foreach ($methods as $m) $methodOptions[$m] = ad_label($m);
$params  = array_filter($filters, fn($v) => $v !== null && $v !== '');
$rows    = $result['data'];
$pageOk  = array_sum(array_map(fn($i) => $i['status'] === 'success' ? (float) $i['amount'] : 0, $rows));
$pageRef = array_sum(array_map(fn($i) => $i['status'] === 'refunded' ? (float) $i['amount'] : 0, $rows));
$pageProc = count(array_filter($rows, fn($i) => $i['status'] === 'processing'));
$summary = $summary ?? []; // tuỳ chọn: ['revenue','processing','refunded']
?>

<div class="ad-kpis">
    <?php ad_kpi('Tổng hoá đơn (theo bộ lọc)', number_format((int) $result['total'], 0, ',', '.'), 'bi-receipt', 'violet', 'Trang ' . (int) $result['page'] . ' / ' . max(1, (int) $result['pages'])); ?>
    <?php ad_kpi(isset($summary['revenue']) ? 'Doanh thu thành công' : 'Thu thành công (trang này)', ad_money_short($summary['revenue'] ?? $pageOk) . ' ₫', 'bi-cash-coin', 'green'); ?>
    <?php ad_kpi(isset($summary['processing']) ? 'Đang xử lý' : 'Đang xử lý (trang này)', (string) ($summary['processing'] ?? $pageProc), 'bi-hourglass-split', 'amber', 'Chờ đối soát / duyệt', url('admin/invoices', ['status' => 'processing'])); ?>
    <?php ad_kpi(isset($summary['refunded']) ? 'Đã hoàn tiền' : 'Hoàn tiền (trang này)', ad_money_short($summary['refunded'] ?? $pageRef) . ' ₫', 'bi-arrow-counterclockwise', 'red'); ?>
</div>

<form method="get" class="ad-toolbar">
    <input type="hidden" name="action" value="admin/invoices">
    <label class="ad-field grow ad-search"><i class="bi bi-search"></i><input type="text" name="q" value="<?= e($filters['q']) ?>" placeholder="Tìm theo mã hoá đơn #INV-…, tên hoặc email khách hàng"></label>
    <?php ad_select('method', 'Phương thức', $methodOptions, $filters['method'], true); ?>
    <?php ad_select('status', 'Trạng thái', ['processing' => 'Đang xử lý', 'success' => 'Thành công', 'failed' => 'Thất bại', 'refunded' => 'Đã hoàn tiền'], $filters['status'], true); ?>
    <button class="ad-btn main"><i class="bi bi-funnel"></i> Lọc</button>
    <a class="ad-btn" href="<?= e(url('admin/invoices')) ?>" title="Xoá lọc"><i class="bi bi-arrow-clockwise"></i></a>
</form>

<?php ad_pills(['processing' => 'Đang xử lý', 'success' => 'Thành công', 'failed' => 'Thất bại', 'refunded' => 'Đã hoàn tiền'], (string) $filters['status'], 'admin/invoices', $params); ?>

<?php if (!$rows): ?>
    <div class="ad-empty"><i class="bi bi-receipt"></i>Không có hoá đơn phù hợp.</div>
<?php else: ?>
    <div class="ad-table-wrap">
        <table id="ad-inv-table">
            <tr><th>Mã hoá đơn</th><th>Khách hàng / Đơn vị</th><th>Gói dịch vụ</th><th class="num">Số tiền</th><th>Phương thức</th><th>Thời gian</th><th>Trạng thái</th><th data-skip>Thao tác</th></tr>
            <?php foreach ($rows as $i): ?>
                <?php $refund = $i['status'] === 'refunded'; ?>
                <tr>
                    <td><a class="ad-inv-no" href="<?= e(url('admin/invoices/show', ['id' => $i['id']])) ?>">#<?= e($i['invoice_no']) ?></a><?php if (!empty($i['vat_invoice_requested'])): ?><span class="ad-vat">VAT</span><?php endif; ?></td>
                    <td>
                        <div class="ad-user"><?= ad_avatar((string) $i['full_name'], 'sm') ?><div><b><?= e($i['full_name']) ?></b><span class="sm"><?= e(!empty($i['company_name']) ? $i['company_name'] . (!empty($i['tax_code']) ? ' · MST ' . $i['tax_code'] : '') : $i['email']) ?></span></div></div>
                    </td>
                    <td><b class="name"><?= e($i['plan_name']) ?></b></td>
                    <td class="num <?= $refund ? 'ad-neg' : 'ad-pos' ?>"><?= $refund ? '−' : '+' ?><?= e(money($i['amount'])) ?></td>
                    <td><span class="ad-method"><i class="bi <?= e(ad_icon_method((string) $i['payment_method'])) ?>"></i><?= e(ad_label($i['payment_method'])) ?></span></td>
                    <td><?= e(date('d/m/Y H:i', strtotime($i['created_at']))) ?><small><?= e(ad_ago($i['created_at'])) ?></small></td>
                    <td><?= ad_badge($i['status']) ?></td>
                    <td data-skip>
                        <div class="ad-actions">
                            <a class="ad-ico" href="<?= e(url('admin/invoices/show', ['id' => $i['id']])) ?>" title="Xem chi tiết"><i class="bi bi-eye"></i></a>
                            <?php if ($i['status'] === 'processing'): ?><a class="ad-btn main" href="<?= e(url('admin/invoices/show', ['id' => $i['id']])) ?>">Duyệt</a><?php endif; ?>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>
    </div>
    <?php ad_pager($result, 'admin/invoices', $params); ?>
<?php endif; ?>

<?php require dirname(__DIR__) . '/_partials/layout_end.php'; ?>
