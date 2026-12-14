<?php
/**
 * View: admin/jobs/index
 * Dữ liệu từ controller: $filters (status, q), $result
 */
$adTitle = 'Quản lý Tin tuyển dụng';
$adSub   = 'Kiểm duyệt và điều chỉnh trạng thái các tin tuyển dụng do nhà tuyển dụng đăng.';
require dirname(__DIR__) . '/_partials/layout_start.php';

$statuses = ['draft' => 'Nháp', 'open' => 'Đang mở', 'paused' => 'Tạm dừng', 'closed' => 'Đã đóng'];
$params   = array_filter($filters, fn($v) => $v !== null && $v !== '');
$rows     = $result['data'];
?>

<form method="get" class="ad-toolbar">
    <input type="hidden" name="action" value="admin/jobs">
    <label class="ad-field grow ad-search"><i class="bi bi-search"></i><input type="text" name="q" value="<?= e($filters['q']) ?>" placeholder="Tìm theo tên tin, mã tin hoặc công ty"></label>
    <?php ad_select('status', 'Trạng thái', $statuses, $filters['status'], true); ?>
    <button class="ad-btn main"><i class="bi bi-funnel"></i> Lọc</button>
    <a class="ad-btn" href="<?= e(url('admin/jobs')) ?>" title="Xoá lọc"><i class="bi bi-arrow-clockwise"></i></a>
</form>

<?php ad_pills($statuses, (string) $filters['status'], 'admin/jobs', $params); ?>

<p class="ad-meta"><b><?= number_format((int) $result['total'], 0, ',', '.') ?></b> tin tuyển dụng</p>

<?php if (!$rows): ?>
    <div class="ad-empty"><i class="bi bi-briefcase"></i>Không có tin phù hợp.</div>
<?php else: ?>
    <div class="ad-table-wrap">
        <table>
            <tr><th>Tin tuyển dụng</th><th>Công ty</th><th>Nhà tuyển dụng</th><th>Đã tuyển</th><th class="num">Ứng viên</th><th>Hạn nộp</th><th>Trạng thái</th></tr>
            <?php foreach ($rows as $j): ?>
                <?php $hc = max(1, (int) $j['headcount']); $pct = min(100, round(100 * (int) $j['hired_count'] / $hc)); ?>
                <tr>
                    <td><b class="name"><?= e($j['title']) ?></b><small class="mono"><?= e($j['job_code']) ?></small></td>
                    <td><?= e($j['company_name']) ?></td>
                    <td><div class="ad-user"><?= ad_avatar((string) $j['recruiter_name'], 'sm') ?><b><?= e($j['recruiter_name']) ?></b></div></td>
                    <td style="min-width:120px"><div class="ad-quota"><div class="t"><span><?= (int) $j['hired_count'] ?>/<?= (int) $j['headcount'] ?></span><span><?= $pct ?>%</span></div><div class="ad-bar-cell green"><i style="width:<?= $pct ?>%"></i></div></div></td>
                    <td class="num"><b><?= (int) $j['applicant_count'] ?></b></td>
                    <td><?= e($j['deadline'] ?? '—') ?></td>
                    <td>
                        <form method="post" action="<?= e(url('admin/jobs/status')) ?>" class="ad-inline">
                            <?= csrf_field() ?>
                            <input type="hidden" name="id" value="<?= (int) $j['id'] ?>">
                            <select name="status" style="width:auto;padding:7px 10px" data-autosubmit>
                                <?php foreach ($statuses as $value => $label): ?>
                                    <option value="<?= e($value) ?>" <?= $value === $j['status'] ? 'selected' : '' ?>><?= e($label) ?></option>
                                <?php endforeach; ?>
                            </select>
                            <noscript><button class="ad-btn">Lưu</button></noscript>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>
    </div>
    <?php ad_pager($result, 'admin/jobs', $params); ?>
<?php endif; ?>

<?php require dirname(__DIR__) . '/_partials/layout_end.php'; ?>
