<?php
/**
 * View: admin/dashboard
 * Dữ liệu từ controller: $stats (Stats::admin())
 */
require __DIR__ . '/_partials/layout_start.php';

$maxMonth = max(array_merge([1], array_map('intval', array_column($stats['revenue_by_month'], 'revenue'))));
?>

<h2>Cần xử lý</h2>
<div class="ad-cards">
    <a class="ad-card <?= $stats['pending_recruiters'] ? 'warn' : '' ?>" href="<?= e(url('admin/users', ['role' => 'recruiter', 'status' => 'unverified'])) ?>">
        <b><?= $stats['pending_recruiters'] ?></b><small>Nhà tuyển dụng chờ duyệt</small>
    </a>
    <a class="ad-card <?= $stats['processing_invoices'] ? 'warn' : '' ?>" href="<?= e(url('admin/invoices', ['status' => 'processing'])) ?>">
        <b><?= $stats['processing_invoices'] ?></b><small>Hoá đơn đang xử lý</small>
    </a>
</div>

<h2>Tổng quan</h2>
<div class="ad-cards">
    <?php foreach ($stats['users_by_role'] as $r): ?>
        <a class="ad-card" href="<?= e(url('admin/users', ['role' => $r['code']])) ?>"><b><?= (int) $r['total'] ?></b><small><?= e($r['name']) ?></small></a>
    <?php endforeach; ?>
    <a class="ad-card" href="<?= e(url('admin/jobs', ['status' => 'open'])) ?>"><b><?= $stats['open_jobs'] ?></b><small>Tin đang mở</small></a>
    <div class="ad-card"><b><?= $stats['total_applications'] ?></b><small>Lượt ứng tuyển</small></div>
    <div class="ad-card"><b><?= $stats['total_cvs'] ?></b><small>CV đã tạo</small></div>
    <div class="ad-card"><b><?= e(money($stats['total_revenue'])) ?></b><small>Tổng doanh thu</small></div>
</div>

<div class="ad-cols">
    <section>
        <h2>Doanh thu theo tháng</h2>
        <?php if (!$stats['revenue_by_month']): ?>
            <div class="ad-empty">Chưa có giao dịch thành công.</div>
        <?php else: ?>
            <table>
                <tr><th>Tháng</th><th></th><th class="num">Doanh thu</th><th class="num">Hoá đơn</th></tr>
                <?php foreach ($stats['revenue_by_month'] as $m): ?>
                    <tr>
                        <td><?= e($m['month']) ?></td>
                        <td><div class="ad-bar-cell"><i style="width:<?= round(100 * $m['revenue'] / $maxMonth) ?>%"></i></div></td>
                        <td class="num"><?= e(money($m['revenue'])) ?></td>
                        <td class="num"><?= (int) $m['invoices'] ?></td>
                    </tr>
                <?php endforeach; ?>
            </table>
        <?php endif; ?>
    </section>

    <section>
        <h2>Doanh thu theo gói</h2>
        <?php if (!$stats['revenue_by_plan']): ?>
            <div class="ad-empty">Chưa có dữ liệu.</div>
        <?php else: ?>
            <table>
                <tr><th>Gói</th><th>Đối tượng</th><th class="num">Giao dịch</th><th class="num">Doanh thu</th></tr>
                <?php foreach ($stats['revenue_by_plan'] as $p): ?>
                    <tr>
                        <td><?= e($p['plan']) ?></td>
                        <td><?= e(ad_label($p['audience'])) ?></td>
                        <td class="num"><?= (int) $p['so_giao_dich'] ?></td>
                        <td class="num"><?= e(money($p['doanh_thu'])) ?></td>
                    </tr>
                <?php endforeach; ?>
            </table>
        <?php endif; ?>
    </section>

    <section>
        <h2>Người dùng mới theo tháng</h2>
        <table>
            <tr><th>Tháng</th><th class="num">Đăng ký mới</th></tr>
            <?php foreach ($stats['signups_by_month'] as $s): ?>
                <tr><td><?= e($s['month']) ?></td><td class="num"><?= (int) $s['users'] ?></td></tr>
            <?php endforeach; ?>
        </table>
    </section>

    <section>
        <h2>Mẫu CV được dùng nhiều</h2>
        <table>
            <tr><th>Mẫu</th><th class="num">Lượt dùng</th></tr>
            <?php foreach ($stats['top_templates'] as $t): ?>
                <tr>
                    <td><a href="<?= e(url('admin/templates/edit', ['id' => $t['id']])) ?>"><?= e($t['name']) ?></a><small><?= e($t['code']) ?></small></td>
                    <td class="num"><?= (int) $t['usage_count'] ?></td>
                </tr>
            <?php endforeach; ?>
        </table>
    </section>
</div>

<h2>Hoá đơn gần đây</h2>
<?php if (!$stats['recent_invoices']): ?>
    <div class="ad-empty">Chưa có hoá đơn.</div>
<?php else: ?>
    <div class="ad-table-wrap">
        <table>
            <tr><th>Mã hoá đơn</th><th>Khách hàng</th><th class="num">Số tiền</th><th>Trạng thái</th><th>Ngày tạo</th></tr>
            <?php foreach ($stats['recent_invoices'] as $i): ?>
                <tr>
                    <td><?= e($i['invoice_no']) ?></td>
                    <td><?= e($i['full_name']) ?></td>
                    <td class="num"><?= e(money($i['amount'])) ?></td>
                    <td><?= ad_badge($i['status']) ?></td>
                    <td><?= e(date('d/m/Y H:i', strtotime($i['created_at']))) ?></td>
                </tr>
            <?php endforeach; ?>
        </table>
    </div>
<?php endif; ?>

<?php require __DIR__ . '/_partials/layout_end.php'; ?>
