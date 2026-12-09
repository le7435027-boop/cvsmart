<?php
/**
 * View: admin/jobs/index
 * Dữ liệu từ controller: $filters (status, q), $result
 */
require dirname(__DIR__) . '/_partials/layout_start.php';

$statuses = ['draft' => 'Nháp', 'open' => 'Đang mở', 'paused' => 'Tạm dừng', 'closed' => 'Đã đóng'];
$params   = array_filter($filters, fn($v) => $v !== null && $v !== '');
?>

<form method="get" class="ad-bar">
    <input type="hidden" name="action" value="admin/jobs">
    <label class="ad-field grow"><span>Tìm kiếm</span><input type="text" name="q" value="<?= e($filters['q']) ?>" placeholder="Tên tin, mã tin hoặc công ty"></label>
    <?php ad_select('status', 'Trạng thái', $statuses, $filters['status'], true); ?>
    <button class="ad-btn main">Lọc</button>
    <a class="ad-btn" href="<?= e(url('admin/jobs')) ?>">Xoá lọc</a>
</form>

<p><?= (int) $result['total'] ?> tin tuyển dụng</p>

<?php if (!$result['data']): ?>
    <div class="ad-empty">Không có tin phù hợp.</div>
<?php else: ?>
    <div class="ad-table-wrap">
        <table>
            <tr><th>Tin tuyển dụng</th><th>Công ty</th><th>Nhà tuyển dụng</th><th class="num">Tuyển</th><th class="num">Ứng viên</th><th>Hạn nộp</th><th>Trạng thái</th></tr>
            <?php foreach ($result['data'] as $j): ?>
                <tr>
                    <td><?= e($j['title']) ?><small><?= e($j['job_code']) ?></small></td>
                    <td><?= e($j['company_name']) ?></td>
                    <td><?= e($j['recruiter_name']) ?></td>
                    <td class="num"><?= (int) $j['hired_count'] ?>/<?= (int) $j['headcount'] ?></td>
                    <td class="num"><?= (int) $j['applicant_count'] ?></td>
                    <td><?= e($j['deadline'] ?? '—') ?></td>
                    <td>
                        <form method="post" action="<?= e(url('admin/jobs/status')) ?>" class="ad-inline">
                            <?= csrf_field() ?>
                            <input type="hidden" name="id" value="<?= (int) $j['id'] ?>">
                            <select name="status">
                                <?php foreach ($statuses as $value => $label): ?>
                                    <option value="<?= e($value) ?>" <?= $value === $j['status'] ? 'selected' : '' ?>><?= e($label) ?></option>
                                <?php endforeach; ?>
                            </select>
                            <button class="ad-btn">Lưu</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>
    </div>
    <?php ad_pager($result, 'admin/jobs', $params); ?>
<?php endif; ?>

<?php require dirname(__DIR__) . '/_partials/layout_end.php'; ?>
