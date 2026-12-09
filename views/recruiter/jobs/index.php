<?php
/**
 * View: recruiter/jobs/index
 * Dữ liệu từ controller: $jobs (mảng tin của recruiter, đã lọc theo $status), $status
 */
$jobs   = $jobs ?? [];
$status = $status ?? '';

$tabs = [
    ''       => 'Tất cả',
    'open'   => 'Đang mở',
    'paused' => 'Tạm dừng',
    'closed' => 'Đã đóng',
    'draft'  => 'Bản nháp',
];

$totalApplicants = array_sum(array_map(fn($j) => (int) $j['applicant_count'], $jobs));
$totalHeadcount  = array_sum(array_map(fn($j) => (int) $j['headcount'], $jobs));
$totalHired      = array_sum(array_map(fn($j) => (int) $j['hired_count'], $jobs));
$openCount       = count(array_filter($jobs, fn($j) => $j['status'] === 'open'));

$rcSubtitle = 'Quản lý các tin tuyển dụng của bạn: theo dõi tiến độ, đổi trạng thái và mở bảng pipeline ứng viên.';
$rcActions  = '<a class="btn btn-primary" href="' . e(url('recruiter/jobs/create')) . '"><i class="bi bi-plus-lg"></i> Tạo tin tuyển dụng mới</a>';

require dirname(__DIR__) . '/_partials/layout_start.php';
?>

<section class="rc-kpis">
    <div class="rc-kpi"><span class="i"><i class="bi bi-briefcase"></i></span><div class="l">Số tin hiển thị</div><div class="v"><?= count($jobs) ?></div><div class="n"><?= $openCount ?> tin đang mở</div></div>
    <div class="rc-kpi"><span class="i"><i class="bi bi-people"></i></span><div class="l">Lượt ứng tuyển</div><div class="v"><?= number_format($totalApplicants, 0, ',', '.') ?></div><div class="n">Tổng hồ sơ nhận được</div></div>
    <div class="rc-kpi"><span class="i"><i class="bi bi-person-check"></i></span><div class="l">Đã tuyển</div><div class="v"><?= $totalHired ?> <small>/ <?= $totalHeadcount ?> chỉ tiêu</small></div>
        <div class="rc-bar is-green" style="margin-top:8px"><i style="width:<?= $totalHeadcount > 0 ? min(100, round(100 * $totalHired / $totalHeadcount)) : 0 ?>%"></i></div></div>
    <div class="rc-kpi is-hero"><span class="i"><i class="bi bi-lightning-charge"></i></span><div class="l">Cần tuyển thêm</div><div class="v"><?= max(0, $totalHeadcount - $totalHired) ?> <small style="color:rgba(255,255,255,.8)">vị trí</small></div><div class="n">Chỉ tiêu còn thiếu</div></div>
</section>

<div class="rc-pills">
    <?php foreach ($tabs as $key => $label): ?>
        <a href="<?= e($key === '' ? url('recruiter/jobs') : url('recruiter/jobs', ['status' => $key])) ?>"
           class="<?= (string) $status === (string) $key ? 'is-active' : '' ?>"><?= e($label) ?></a>
    <?php endforeach; ?>
</div>

<?php if (!$jobs): ?>
    <section class="rc-card rc-empty">
        <i class="bi bi-briefcase"></i>
        <?= $status ? 'Không có tin nào ở trạng thái này.' : 'Bạn chưa đăng tin tuyển dụng nào.' ?><br>
        <a class="btn btn-primary btn-sm" style="margin-top:12px" href="<?= e(url('recruiter/jobs/create')) ?>">Tạo tin tuyển dụng</a>
    </section>
<?php endif; ?>

<?php foreach ($jobs as $j):
    [$stLabel, $stClass] = rc_job_status($j['status']);
    $headcount = max(1, (int) $j['headcount']);
    $hired     = (int) $j['hired_count'];
    $pct       = min(100, round(100 * $hired / $headcount));
    [$dlText, $dlClass] = rc_days_left($j['deadline']);
    $isExpired = !empty($j['is_expired']);
    $hasApps   = (int) $j['applicant_count'] > 0;
    $jid       = (int) $j['id']; ?>
    <article class="rc-card rc-job">
        <div style="min-width:0">
            <div style="display:flex;gap:8px;align-items:center;flex-wrap:wrap">
                <h3><a href="<?= e(url('recruiter/pipeline', ['job_id' => $jid])) ?>"><?= e($j['title']) ?></a></h3>
                <span class="rc-badge <?= e($stClass) ?>"><?= e($stLabel) ?></span>
                <?php if ($j['priority'] === 'urgent'): ?><span class="rc-badge rc-b-red"><i class="bi bi-fire"></i> Cần gấp</span><?php endif; ?>
                <?php if ($j['priority'] === 'strategic'): ?><span class="rc-badge rc-b-violet"><i class="bi bi-bullseye"></i> Chiến lược</span><?php endif; ?>
                <?php if ($isExpired && $j['status'] === 'open'): ?><span class="rc-badge rc-b-red">Quá hạn nộp</span><?php endif; ?>
            </div>
            <div class="meta">
                <span><i class="bi bi-hash"></i><?= e($j['job_code']) ?></span>
                <?php if ($j['department']): ?><span><i class="bi bi-diagram-3"></i><?= e($j['department']) ?></span><?php endif; ?>
                <?php if ($j['level']): ?><span><i class="bi bi-layers"></i><?= e($j['level']) ?></span><?php endif; ?>
                <span><i class="bi bi-geo-alt"></i><?= e($j['location'] ?: 'Chưa rõ địa điểm') ?> · <?= e(rc_work_mode($j['work_mode'])) ?></span>
                <span><i class="bi bi-cash-coin"></i><?= e(salary_range($j)) ?></span>
            </div>
            <div class="prog">
                <div>
                    <small><span>Tiến độ tuyển</span><b><?= $hired ?>/<?= (int) $j['headcount'] ?> chỉ tiêu</b></small>
                    <div class="rc-bar is-green"><i style="width:<?= $pct ?>%"></i></div>
                </div>
                <div>
                    <small><span>Hồ sơ ứng tuyển</span><b><?= (int) $j['applicant_count'] ?></b></small>
                    <a href="<?= e(url('recruiter/pipeline', ['job_id' => $jid])) ?>" style="font-size:13px;font-weight:700">Xem pipeline →</a>
                </div>
                <div>
                    <small><span>Hạn nộp hồ sơ</span><b><?= e(rc_date($j['deadline'])) ?></b></small>
                    <span class="<?= e($dlClass) ?>" style="font-size:13px;font-weight:700"><?= e($dlText) ?></span>
                    <?php if ($j['status'] === 'paused' && $j['paused_at']): ?><div class="rc-muted" style="font-size:12px">Tạm dừng từ <?= e(rc_date($j['paused_at'])) ?></div><?php endif; ?>
                </div>
            </div>
        </div>

        <div class="rc-actions">
            <a class="btn btn-primary btn-sm" href="<?= e(url('recruiter/pipeline', ['job_id' => $jid])) ?>"><i class="bi bi-kanban"></i> Pipeline</a>
            <a class="btn btn-soft btn-sm" href="<?= e(url('recruiter/jobs/edit', ['id' => $jid])) ?>"><i class="bi bi-pencil-square"></i> Chỉnh sửa</a>

            <form method="post" action="<?= e(url('recruiter/jobs/status')) ?>" class="d-flex gap-1">
                <?= csrf_field() ?>
                <input type="hidden" name="id" value="<?= $jid ?>">
                <select name="status" class="form-select form-select-sm" aria-label="Đổi trạng thái">
                    <?php foreach (['open' => 'Đang mở', 'paused' => 'Tạm dừng', 'closed' => 'Đã đóng', 'draft' => 'Bản nháp'] as $v => $l): ?>
                        <option value="<?= $v ?>" <?= $j['status'] === $v ? 'selected' : '' ?>><?= e($l) ?></option>
                    <?php endforeach; ?>
                </select>
                <button class="btn btn-line btn-sm" style="width:auto" type="submit" title="Cập nhật trạng thái"><i class="bi bi-check2"></i></button>
            </form>

            <?php if (!$hasApps): ?>
                <form method="post" action="<?= e(url('recruiter/jobs/delete')) ?>" onsubmit="return confirm('Xoá tin &quot;<?= e(addslashes($j['title'])) ?>&quot;? Hành động này không thể hoàn tác.');">
                    <?= csrf_field() ?>
                    <input type="hidden" name="id" value="<?= $jid ?>">
                    <button class="btn btn-danger-soft btn-sm" type="submit"><i class="bi bi-trash3"></i> Xoá tin</button>
                </form>
            <?php endif; ?>
        </div>
    </article>
<?php endforeach; ?>

<?php require dirname(__DIR__) . '/_partials/layout_end.php'; ?>
