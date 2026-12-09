<?php
/**
 * View: recruiter/dashboard
 * Dữ liệu từ controller: $company, $stats, $subscription, $isVerified
 */
$company      = $company ?? null;
$stats        = $stats ?? [];
$subscription = $subscription ?? null;
$isVerified   = !empty($isVerified);

$byStatus = [];
foreach (($stats['jobs_by_status'] ?? []) as $r) {
    $byStatus[$r['status']] = (int) $r['total'];
}
$totalJobs  = array_sum($byStatus);
$openJobs   = $byStatus['open'] ?? 0;

$stages     = $stats['applications_by_stage'] ?? [];
$totalApps  = array_sum(array_map(fn($s) => (int) $s['total'], $stages));
$maxStage   = max(1, ...array_map(fn($s) => (int) $s['total'], $stages ?: [['total' => 0]]));

$progress   = $stats['job_progress'] ?? [];
$sumHired   = array_sum(array_map(fn($p) => (int) $p['hired_count'], $progress));
$sumHead    = array_sum(array_map(fn($p) => (int) $p['headcount'], $progress));
$interviews = $stats['upcoming_interviews'] ?? [];

$rcSubtitle = 'Tổng quan hoạt động tuyển dụng: tin đăng, hồ sơ ứng tuyển và lịch phỏng vấn sắp tới.';
$rcActions  = '<a class="btn btn-primary" href="' . e(url('recruiter/jobs/create')) . '"><i class="bi bi-plus-lg"></i> Đăng tin mới</a>'
            . '<a class="btn btn-line" href="' . e(url('recruiter/candidates')) . '"><i class="bi bi-search"></i> Tìm ứng viên</a>';

require __DIR__ . '/_partials/layout_start.php';
?>

<?php if (!$isVerified): ?>
    <div class="rc-alert is-warn" role="alert">
        <i class="bi bi-hourglass-split"></i>
        <div><strong>Tài khoản đang chờ duyệt.</strong> Bạn vẫn có thể soạn tin, nhưng tin sẽ được lưu ở dạng nháp và chưa hiển thị công khai cho đến khi quản trị viên xác minh tài khoản.</div>
    </div>
<?php endif; ?>

<?php if (!$company): ?>
    <div class="rc-alert is-warn" role="alert">
        <i class="bi bi-building-exclamation"></i>
        <div><strong>Tài khoản chưa được gắn với công ty nào.</strong> Bạn cần có thông tin công ty trước khi đăng tin tuyển dụng. Vui lòng liên hệ quản trị viên.</div>
    </div>
<?php endif; ?>

<section class="rc-card">
    <div style="display:flex;gap:16px;align-items:center;justify-content:space-between;flex-wrap:wrap">
        <div style="display:flex;gap:14px;align-items:center">
            <span class="rc-brand-icon" style="width:52px;height:52px;border-radius:15px;font-size:24px"><i class="bi bi-building"></i></span>
            <div>
                <div style="font-size:19px;font-weight:800"><?= e($company['name'] ?? 'Chưa có công ty') ?></div>
                <div class="rc-muted" style="font-size:13px">
                    <?= e($company['job_title'] ?? 'Nhà tuyển dụng') ?>
                    <?php if (!empty($company['industry'])): ?> · <?= e($company['industry']) ?><?php endif; ?>
                </div>
            </div>
        </div>
        <div style="display:flex;gap:8px;flex-wrap:wrap">
            <?php if (!empty($company)): ?>
                <span class="rc-badge <?= !empty($company['verified']) ? 'rc-b-green' : 'rc-b-amber' ?>">
                    <i class="bi <?= !empty($company['verified']) ? 'bi-patch-check-fill' : 'bi-clock' ?>"></i>
                    <?= !empty($company['verified']) ? 'Công ty đã xác minh' : 'Công ty chưa xác minh' ?>
                </span>
            <?php endif; ?>
            <span class="rc-badge <?= $isVerified ? 'rc-b-green' : 'rc-b-amber' ?>">
                <i class="bi <?= $isVerified ? 'bi-check-circle-fill' : 'bi-hourglass-split' ?>"></i>
                <?= $isVerified ? 'Tài khoản đã duyệt' : 'Chờ duyệt' ?>
            </span>
        </div>
    </div>
</section>

<section class="rc-kpis">
    <div class="rc-kpi is-hero">
        <span class="i"><i class="bi bi-megaphone"></i></span>
        <div class="l">Tin đang mở</div>
        <div class="v"><?= $openJobs ?> <small>/ <?= $totalJobs ?> tin</small></div>
        <div class="n"><?= (int) ($byStatus['draft'] ?? 0) ?> nháp · <?= (int) ($byStatus['paused'] ?? 0) ?> tạm dừng · <?= (int) ($byStatus['closed'] ?? 0) ?> đã đóng</div>
    </div>
    <div class="rc-kpi">
        <span class="i"><i class="bi bi-people"></i></span>
        <div class="l">Hồ sơ ứng tuyển</div>
        <div class="v"><?= number_format($totalApps, 0, ',', '.') ?></div>
        <div class="n">Trên tất cả các tin của bạn</div>
    </div>
    <div class="rc-kpi">
        <span class="i"><i class="bi bi-person-check"></i></span>
        <div class="l">Đã tuyển / Chỉ tiêu</div>
        <div class="v"><?= $sumHired ?> <small>/ <?= $sumHead ?></small></div>
        <div class="rc-bar is-green" style="margin-top:8px"><i style="width:<?= $sumHead > 0 ? min(100, round(100 * $sumHired / $sumHead)) : 0 ?>%"></i></div>
    </div>
    <div class="rc-kpi">
        <span class="i"><i class="bi bi-calendar-event"></i></span>
        <div class="l">Phỏng vấn sắp tới</div>
        <div class="v"><?= count($interviews) ?></div>
        <div class="n"><?= $interviews ? 'Gần nhất: ' . e(rc_date($interviews[0]['scheduled_at'], 'H:i d/m')) : 'Chưa có lịch' ?></div>
    </div>
</section>

<div class="rc-grid-2">
    <div class="rc-stack">
        <section class="rc-card">
            <h2><span><i class="bi bi-funnel"></i> Phễu chuyển đổi tuyển dụng</span><small>Tổng <?= $totalApps ?> hồ sơ</small></h2>
            <?php if (!$stages): ?>
                <div class="rc-empty"><i class="bi bi-inbox"></i>Chưa có dữ liệu giai đoạn.</div>
            <?php else: ?>
                <div class="rc-funnel">
                    <?php $last = count($stages) - 1;
                    foreach ($stages as $idx => $s):
                        $n = (int) $s['total'];
                        $share = $totalApps > 0 ? round(100 * $n / $totalApps) : 0; ?>
                        <div class="rc-fstep <?= $idx === $last ? 'is-last' : '' ?>">
                            <div class="r"><span>Vòng <?= $idx + 1 ?></span><span><?= $share ?>%</span></div>
                            <div class="n"><?= $n ?></div>
                            <div class="l"><?= e($s['name']) ?></div>
                            <div class="rc-bar <?= $idx === $last ? 'is-green' : '' ?>"><i style="width:<?= round(100 * $n / $maxStage) ?>%"></i></div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </section>

        <section class="rc-card">
            <h2><span><i class="bi bi-bar-chart-steps"></i> Tiến độ theo tin tuyển dụng</span><a href="<?= e(url('recruiter/jobs')) ?>" style="font-size:12px">Quản lý tin →</a></h2>
            <?php if (!$progress): ?>
                <div class="rc-empty"><i class="bi bi-briefcase"></i>Bạn chưa có tin tuyển dụng nào.<br><a href="<?= e(url('recruiter/jobs/create')) ?>">Đăng tin đầu tiên</a></div>
            <?php else: ?>
                <div class="rc-table-wrap">
                <table class="rc-table">
                    <thead><tr><th>Vị trí</th><th>Trạng thái</th><th style="text-align:center">Ứng viên</th><th style="min-width:150px">Tiến độ tuyển</th></tr></thead>
                    <tbody>
                    <?php foreach ($progress as $p):
                        [$stLabel, $stClass] = rc_job_status($p['status']);
                        $pct = max(0, min(100, (int) $p['pct_tuyen_xong'])); ?>
                        <tr>
                            <td><div style="font-weight:700"><?= e($p['title']) ?></div><div class="rc-muted" style="font-size:12px"><?= e($p['job_code']) ?></div></td>
                            <td><span class="rc-badge <?= e($stClass) ?>"><?= e($stLabel) ?></span></td>
                            <td style="text-align:center;font-weight:800"><?= (int) $p['so_ung_vien'] ?></td>
                            <td>
                                <div style="display:flex;justify-content:space-between;font-size:12px;margin-bottom:4px"><b><?= (int) $p['hired_count'] ?>/<?= (int) $p['headcount'] ?></b><span class="rc-muted"><?= $pct ?>%</span></div>
                                <div class="rc-bar is-green"><i style="width:<?= $pct ?>%"></i></div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
                </div>
            <?php endif; ?>
        </section>
    </div>

    <div class="rc-stack">
        <section class="rc-card">
            <h2><span><i class="bi bi-calendar-check"></i> Lịch phỏng vấn sắp tới</span></h2>
            <?php if (!$interviews): ?>
                <div class="rc-empty"><i class="bi bi-calendar2"></i>Chưa có lịch phỏng vấn nào sắp diễn ra.</div>
            <?php else: ?>
                <div style="display:flex;flex-direction:column;gap:12px">
                    <?php foreach ($interviews as $iv): ?>
                        <a href="<?= e(url('recruiter/applications/show', ['id' => (int) $iv['application_id']])) ?>"
                           style="display:flex;gap:12px;padding:12px;border:1px solid var(--rc-line);border-radius:13px;color:var(--rc-ink)">
                            <div style="text-align:center;min-width:54px;background:var(--rc-primary-soft);border-radius:11px;padding:6px 4px;color:var(--rc-primary)">
                                <div style="font-size:20px;font-weight:800;line-height:1"><?= e(rc_date($iv['scheduled_at'], 'd')) ?></div>
                                <div style="font-size:11px;font-weight:700">Th<?= e(rc_date($iv['scheduled_at'], 'm')) ?></div>
                            </div>
                            <div style="min-width:0">
                                <div style="font-weight:800;font-size:14px"><?= e($iv['candidate_name']) ?></div>
                                <div class="rc-muted" style="font-size:12px"><?= e($iv['job_title']) ?></div>
                                <div style="font-size:12px;margin-top:3px">
                                    <i class="bi bi-clock"></i> <?= e(rc_date($iv['scheduled_at'], 'H:i')) ?> · <?= e($iv['round']) ?>
                                    · <i class="bi <?= ($iv['mode'] ?? '') === 'offline' ? 'bi-geo-alt' : 'bi-camera-video' ?>"></i> <?= ($iv['mode'] ?? '') === 'offline' ? 'Trực tiếp' : 'Online' ?>
                                </div>
                            </div>
                        </a>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </section>

        <section class="rc-card">
            <h2><span><i class="bi bi-gem"></i> Gói dịch vụ</span></h2>
            <?php if ($subscription): ?>
                <div style="font-size:18px;font-weight:800"><?= e($subscription['plan_name']) ?></div>
                <dl class="rc-kv" style="margin-top:10px">
                    <dt>Bắt đầu</dt><dd><?= e(rc_date($subscription['started_at'])) ?></dd>
                    <dt>Hết hạn</dt><dd><?= $subscription['expires_at'] ? e(rc_date($subscription['expires_at'])) : 'Không thời hạn' ?></dd>
                    <?php if (!empty($subscription['seats'])): ?><dt>Số ghế</dt><dd><?= (int) $subscription['seats'] ?></dd><?php endif; ?>
                    <dt>Tự gia hạn</dt><dd><?= !empty($subscription['auto_renew']) ? 'Bật' : 'Tắt' ?></dd>
                </dl>
                <a class="btn btn-line btn-sm" style="margin-top:12px" href="<?= e(url('billing')) ?>">Quản lý gói</a>
            <?php else: ?>
                <p class="rc-muted" style="font-size:14px;margin-bottom:12px">Bạn chưa có gói doanh nghiệp đang hiệu lực. Nâng cấp để mở rộng quyền truy cập kho ứng viên.</p>
                <a class="btn btn-primary btn-sm" href="<?= e(url('pricing')) ?>">Xem các gói</a>
            <?php endif; ?>
        </section>
    </div>
</div>

<?php require __DIR__ . '/_partials/layout_end.php'; ?>
