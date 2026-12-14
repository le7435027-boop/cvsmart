<?php
/**
 * View: admin/dashboard
 * Dữ liệu từ controller: $stats (Stats::admin())
 */
$adTitle = 'Tổng quan Hệ thống & Báo cáo Doanh thu';
$adSub   = 'Theo dõi dòng tiền, đăng ký gói, người dùng mới và các việc cần xử lý trên toàn nền tảng.';
$adActions = '<a class="ad-btn" href="' . e(url('admin/invoices')) . '"><i class="bi bi-receipt"></i> Hoá đơn</a>'
           . '<a class="ad-btn main" href="' . e(url('admin/invoices', ['status' => 'processing'])) . '"><i class="bi bi-hourglass-split"></i> Hoá đơn chờ xử lý</a>';
require __DIR__ . '/_partials/layout_start.php';

// Dữ liệu biểu đồ: sắp xếp tháng tăng dần
$months = $stats['revenue_by_month'] ?? [];
usort($months, fn($a, $b) => strcmp((string) $a['month'], (string) $b['month']));
$totalInvoices = array_sum(array_map(fn($m) => (int) $m['invoices'], $months));
$totalRevenue  = (float) ($stats['total_revenue'] ?? 0);
$arpu          = $totalInvoices > 0 ? $totalRevenue / $totalInvoices : 0;
$lastRev       = $months ? (float) end($months)['revenue'] : 0;
$prevRev       = count($months) > 1 ? (float) $months[count($months) - 2]['revenue'] : 0;
$growth        = $prevRev > 0 ? round(($lastRev - $prevRev) / $prevRev * 100, 1) : null;

// SVG area chart
$W = 640; $H = 230; $padL = 12; $padR = 12; $padT = 16; $padB = 28;
$maxRev = max(array_merge([1], array_map(fn($m) => (float) $m['revenue'], $months)));
$pts = []; $n = count($months);
foreach ($months as $i => $m) {
    $x = $n > 1 ? $padL + $i * ($W - $padL - $padR) / ($n - 1) : $W / 2;
    $y = $H - $padB - ((float) $m['revenue'] / $maxRev) * ($H - $padT - $padB);
    $pts[] = [round($x, 1), round($y, 1), $m];
}
$line = implode(' ', array_map(fn($p) => $p[0] . ',' . $p[1], $pts));
$area = $pts ? 'M' . $pts[0][0] . ',' . ($H - $padB) . ' L' . implode(' L', array_map(fn($p) => $p[0] . ',' . $p[1], $pts)) . ' L' . end($pts)[0] . ',' . ($H - $padB) . ' Z' : '';

// Donut theo gói
$plans = $stats['revenue_by_plan'] ?? [];
$planTotal = array_sum(array_map(fn($p) => (float) $p['doanh_thu'], $plans));
$palette = ['#3d2fd0', '#8b5cf6', '#22b8cf', '#10b981', '#f59e0b', '#ef4444', '#64748b'];
$stops = []; $acc = 0;
foreach ($plans as $i => $p) {
    $share = $planTotal > 0 ? (float) $p['doanh_thu'] / $planTotal * 100 : 0;
    $stops[] = $palette[$i % count($palette)] . ' ' . round($acc, 2) . '% ' . round($acc + $share, 2) . '%';
    $acc += $share;
}
$donut = $stops ? 'conic-gradient(' . implode(',', $stops) . ')' : '#eceaf6';
$maxTpl = max(array_merge([1], array_map(fn($t) => (int) $t['usage_count'], $stats['top_templates'] ?? [])));
$maxSign = max(array_merge([1], array_map(fn($s) => (int) $s['users'], $stats['signups_by_month'] ?? [])));
?>

<?php if (!empty($stats['pending_recruiters']) || !empty($stats['processing_invoices'])): ?>
    <div class="ad-note" style="background:#fff8e8;border-color:#f2d6a8">
        <i class="bi bi-exclamation-triangle" style="color:#d98a00"></i>
        <div><b>Cần xử lý:</b>
            <?php if (!empty($stats['pending_recruiters'])): ?><a href="<?= e(url('admin/users', ['role' => 'recruiter', 'status' => 'unverified'])) ?>"><?= (int) $stats['pending_recruiters'] ?> nhà tuyển dụng chờ duyệt</a><?php endif; ?>
            <?php if (!empty($stats['pending_recruiters']) && !empty($stats['processing_invoices'])): ?> · <?php endif; ?>
            <?php if (!empty($stats['processing_invoices'])): ?><a href="<?= e(url('admin/invoices', ['status' => 'processing'])) ?>"><?= (int) $stats['processing_invoices'] ?> hoá đơn đang xử lý</a><?php endif; ?>
        </div>
    </div>
<?php endif; ?>

<div class="ad-kpis">
    <?php ad_kpi('Tổng doanh thu', ad_money_short($totalRevenue) . ' ₫', 'bi-cash-stack', 'violet', $growth === null ? 'Doanh thu các giao dịch thành công' : (($growth >= 0 ? '▲ +' : '▼ ') . $growth . '% so với tháng trước')); ?>
    <?php ad_kpi('Doanh thu TB / hoá đơn', ad_money_short($arpu) . ' ₫', 'bi-receipt-cutoff', 'cyan', $totalInvoices . ' hoá đơn thành công'); ?>
    <?php ad_kpi('Hoá đơn đang xử lý', (string) (int) ($stats['processing_invoices'] ?? 0), 'bi-hourglass-split', 'amber', 'Cần đối soát / duyệt', url('admin/invoices', ['status' => 'processing'])); ?>
    <?php ad_kpi('Nhà tuyển dụng chờ duyệt', (string) (int) ($stats['pending_recruiters'] ?? 0), 'bi-patch-exclamation', 'red', 'Xác minh GPKD', url('admin/users', ['role' => 'recruiter', 'status' => 'unverified'])); ?>
</div>

<div class="ad-kpis">
    <?php foreach ($stats['users_by_role'] ?? [] as $r): ?>
        <?php ad_kpi($r['name'], number_format((int) $r['total'], 0, ',', '.'), 'bi-people', 'violet', 'Tài khoản', url('admin/users', ['role' => $r['code']])); ?>
    <?php endforeach; ?>
    <?php ad_kpi('Tin đang mở', number_format((int) ($stats['open_jobs'] ?? 0), 0, ',', '.'), 'bi-briefcase', 'green', 'Tin tuyển dụng', url('admin/jobs', ['status' => 'open'])); ?>
    <?php ad_kpi('Lượt ứng tuyển', number_format((int) ($stats['total_applications'] ?? 0), 0, ',', '.'), 'bi-send-check', 'cyan'); ?>
    <?php ad_kpi('CV đã tạo', number_format((int) ($stats['total_cvs'] ?? 0), 0, ',', '.'), 'bi-file-earmark-person', 'violet'); ?>
</div>

<div class="ad-grid-2">
    <section class="ad-panel">
        <h3>Xu hướng doanh thu theo tháng</h3>
        <p class="sub">Doanh thu các giao dịch thành công, theo từng tháng.</p>
        <?php if (!$pts): ?>
            <div class="ad-empty"><i class="bi bi-graph-up"></i>Chưa có giao dịch thành công.</div>
        <?php else: ?>
            <svg class="ad-chart" viewBox="0 0 <?= $W ?> <?= $H ?>" role="img" aria-label="Biểu đồ doanh thu theo tháng">
                <defs><linearGradient id="adg" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#6d3cf0" stop-opacity=".28"/><stop offset="1" stop-color="#6d3cf0" stop-opacity="0"/></linearGradient></defs>
                <?php for ($g = 0; $g <= 3; $g++): $gy = $padT + $g * ($H - $padT - $padB) / 3; ?>
                    <line x1="<?= $padL ?>" x2="<?= $W - $padR ?>" y1="<?= round($gy, 1) ?>" y2="<?= round($gy, 1) ?>" stroke="#eeedf8"/>
                <?php endfor; ?>
                <?php if ($n > 1): ?><path d="<?= $area ?>" fill="url(#adg)"/><polyline points="<?= $line ?>" fill="none" stroke="#3d2fd0" stroke-width="3" stroke-linejoin="round" stroke-linecap="round"/><?php endif; ?>
                <?php foreach ($pts as $i => $p): ?>
                    <circle cx="<?= $p[0] ?>" cy="<?= $p[1] ?>" r="4.5" fill="#fff" stroke="#3d2fd0" stroke-width="2.5"><title><?= e($p[2]['month'] . ': ' . money($p[2]['revenue'])) ?></title></circle>
                    <text x="<?= $p[0] ?>" y="<?= $H - 8 ?>" text-anchor="<?= $i === 0 && $n > 1 ? 'start' : ($i === $n - 1 && $n > 1 ? 'end' : 'middle') ?>"><?= e($p[2]['month']) ?></text>
                <?php endforeach; ?>
            </svg>
        <?php endif; ?>
    </section>

    <section class="ad-panel">
        <h3>Nguồn thu theo gói</h3>
        <p class="sub">Tỷ trọng doanh thu từng gói dịch vụ.</p>
        <?php if (!$plans): ?>
            <div class="ad-empty">Chưa có dữ liệu.</div>
        <?php else: ?>
            <div class="ad-donut" style="background:<?= e($donut) ?>"><div class="ad-donut-c"><b><?= e(ad_money_short($planTotal)) ?></b><small>VNĐ</small></div></div>
            <div class="ad-legend">
                <?php foreach ($plans as $i => $p): $share = $planTotal > 0 ? round($p['doanh_thu'] / $planTotal * 100) : 0; ?>
                    <div><i style="background:<?= e($palette[$i % count($palette)]) ?>"></i><span title="<?= e($p['plan']) ?>"><?= e($p['plan']) ?></span><b><?= e(ad_money_short($p['doanh_thu'])) ?> · <?= $share ?>%</b></div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </section>
</div>

<div class="ad-cols">
    <section class="ad-panel">
        <h3>Doanh thu theo gói</h3>
        <p class="sub">Số giao dịch và doanh thu của từng gói.</p>
        <?php if (!$plans): ?>
            <div class="ad-empty">Chưa có dữ liệu.</div>
        <?php else: ?>
            <div class="ad-table-wrap" style="border:0;box-shadow:none"><table>
                <tr><th>Gói</th><th class="num">Giao dịch</th><th class="num">Doanh thu</th></tr>
                <?php foreach ($plans as $p): ?>
                    <tr><td><b class="name"><?= e($p['plan']) ?></b><small><?= e(ad_label($p['audience'])) ?></small></td><td class="num"><?= (int) $p['so_giao_dich'] ?></td><td class="num"><b><?= e(money($p['doanh_thu'])) ?></b></td></tr>
                <?php endforeach; ?>
            </table></div>
        <?php endif; ?>
    </section>

    <section class="ad-panel">
        <h3>Người dùng mới theo tháng</h3>
        <p class="sub">Số tài khoản đăng ký mới.</p>
        <?php if (empty($stats['signups_by_month'])): ?>
            <div class="ad-empty">Chưa có dữ liệu.</div>
        <?php else: ?>
            <ul class="ad-list">
                <?php foreach ($stats['signups_by_month'] as $s): ?>
                    <li><span><?= e($s['month']) ?></span><b><?= (int) $s['users'] ?></b><div class="ad-bar-cell"><i style="width:<?= round(100 * $s['users'] / $maxSign) ?>%"></i></div></li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </section>

    <section class="ad-panel">
        <h3>Mẫu CV được dùng nhiều</h3>
        <p class="sub">Xếp theo lượt dùng.</p>
        <?php if (empty($stats['top_templates'])): ?>
            <div class="ad-empty">Chưa có dữ liệu.</div>
        <?php else: ?>
            <ul class="ad-list">
                <?php foreach ($stats['top_templates'] as $t): ?>
                    <li>
                        <a href="<?= e(url('admin/templates/edit', ['id' => $t['id']])) ?>" style="color:inherit;text-decoration:none"><b class="name"><?= e($t['name']) ?></b> <span class="sm" style="display:inline"><?= e($t['code']) ?></span></a>
                        <b><?= number_format((int) $t['usage_count'], 0, ',', '.') ?></b>
                        <div class="ad-bar-cell"><i style="width:<?= round(100 * $t['usage_count'] / $maxTpl) ?>%"></i></div>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </section>
</div>

<h2>Hoá đơn gần đây <a class="ad-btn" style="margin-left:auto" href="<?= e(url('admin/invoices')) ?>">Xem tất cả</a></h2>
<?php if (empty($stats['recent_invoices'])): ?>
    <div class="ad-empty"><i class="bi bi-receipt"></i>Chưa có hoá đơn.</div>
<?php else: ?>
    <div class="ad-table-wrap">
        <table>
            <tr><th>Mã hoá đơn</th><th>Khách hàng</th><th class="num">Số tiền</th><th>Trạng thái</th><th>Ngày tạo</th></tr>
            <?php foreach ($stats['recent_invoices'] as $i): ?>
                <tr>
                    <td><?php if (!empty($i['id'])): ?><a class="ad-inv-no" href="<?= e(url('admin/invoices/show', ['id' => $i['id']])) ?>"><?= e($i['invoice_no']) ?></a><?php else: ?><b class="ad-inv-no"><?= e($i['invoice_no']) ?></b><?php endif; ?></td>
                    <td><div class="ad-user"><?= ad_avatar((string) $i['full_name'], 'sm') ?><b><?= e($i['full_name']) ?></b></div></td>
                    <td class="num"><b><?= e(money($i['amount'])) ?></b></td>
                    <td><?= ad_badge($i['status']) ?></td>
                    <td><?= e(date('d/m/Y H:i', strtotime($i['created_at']))) ?><small><?= e(ad_ago($i['created_at'])) ?></small></td>
                </tr>
            <?php endforeach; ?>
        </table>
    </div>
<?php endif; ?>

<?php require __DIR__ . '/_partials/layout_end.php'; ?>
