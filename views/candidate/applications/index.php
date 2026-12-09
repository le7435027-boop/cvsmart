<?php
require_once __DIR__ . '/../_partials/helpers.php'; // nạp helper trước khi view gọi cd_*/rc_*
/**
 * View: candidate/applications/index
 * Dữ liệu từ controller: $applications, $interviews
 */
$applications = $applications ?? [];
$interviews   = $interviews ?? [];

$codes  = cd_stage_codes();
$counts = array_fill_keys($codes, 0);
foreach ($applications as $a) {
    if (isset($counts[$a['stage_code']])) $counts[$a['stage_code']]++;
}

$cdTitle    = 'Việc đã ứng tuyển';
$cdSubtitle = 'Theo dõi tiến độ từng hồ sơ qua các vòng tuyển dụng. Bạn chỉ có thể rút hồ sơ khi nhà tuyển dụng chưa xử lý.';
$cdActions  = '<a class="btn btn-primary" href="' . e(url('jobs')) . '"><i class="bi bi-search"></i> Tìm thêm việc làm</a>';

require __DIR__ . '/../_partials/layout_start.php';
?>

<div class="rc-funnel">
    <?php foreach ($codes as $i => $code): [$lbl, , $ico] = cd_stage($code); ?>
        <div class="rc-fstep <?= $code === 'hired' ? 'is-last' : '' ?>">
            <div class="r"><span>Bước <?= $i + 1 ?></span><i class="bi <?= e($ico) ?>"></i></div>
            <div class="n"><?= (int) $counts[$code] ?></div>
            <div class="l"><?= e($lbl) ?></div>
        </div>
    <?php endforeach; ?>
</div>

<div class="rc-grid-2">
    <section class="rc-card">
        <h2>Hồ sơ của tôi <small><?= count($applications) ?> đơn</small></h2>

        <?php if ($applications): ?>
            <div class="rc-pills mb-3" id="stageFilter">
                <a href="#" class="is-active" data-stage="">Tất cả</a>
                <?php foreach ($codes as $code): if (!$counts[$code]) continue; ?>
                    <a href="#" data-stage="<?= e($code) ?>"><?= e(cd_stage($code)[0]) ?> (<?= (int) $counts[$code] ?>)</a>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <?php if (!$applications): ?>
            <div class="rc-empty">
                <i class="bi bi-send"></i>
                Bạn chưa ứng tuyển vị trí nào. Hãy chọn một tin tuyển dụng và nộp hồ sơ bằng CV của bạn.
                <div class="mt-3"><a class="btn btn-primary btn-sm" href="<?= e(url('jobs')) ?>">Khám phá việc làm</a></div>
            </div>
        <?php else: ?>
            <?php foreach ($applications as $a):
                [$sl, $sc] = cd_stage($a['stage_code'] ?? null);
                $idx = array_search($a['stage_code'], $codes, true);
                $idx = $idx === false ? 0 : $idx;
                $canWithdraw = ($a['stage_code'] ?? '') === STAGE_NEW;
                $hasOffer = !empty($a['offered_salary']) || !empty($a['offer_deadline']) || !empty($a['onboarding_date']);
            ?>
                <article class="cd-app" data-stage="<?= e($a['stage_code']) ?>">
                    <div style="min-width:0">
                        <h3><a href="<?= e(url('jobs/show', ['id' => $a['job_id']])) ?>"><?= e($a['job_title']) ?></a></h3>
                        <div class="meta">
                            <span><i class="bi bi-building"></i><?= e($a['company_name']) ?></span>
                            <?php if (!empty($a['location'])): ?><span><i class="bi bi-geo-alt"></i><?= e($a['location']) ?></span><?php endif; ?>
                            <span><i class="bi bi-calendar-check"></i>Nộp <?= e(rc_date($a['applied_at'] ?? null)) ?></span>
                            <?php if (!empty($a['cv_title'])): ?><span><i class="bi bi-file-earmark-person"></i><?= e($a['cv_title']) ?></span><?php endif; ?>
                        </div>
                        <div class="cd-track <?= $a['stage_code'] === 'hired' ? 'is-hired' : '' ?>" aria-label="Tiến độ: <?= e($sl) ?>">
                            <?php foreach ($codes as $k => $c): ?><i class="<?= $k < $idx ? 'is-done' : ($k === $idx ? 'is-now' : '') ?>"></i><?php endforeach; ?>
                        </div>
                        <?php if (($a['job_status'] ?? '') !== 'open' && $a['stage_code'] !== 'hired'): ?>
                            <div class="rc-hint"><i class="bi bi-info-circle"></i> Tin tuyển dụng này hiện <?= ($a['job_status'] ?? '') === 'paused' ? 'đang tạm dừng' : 'đã đóng' ?>.</div>
                        <?php endif; ?>
                        <?php if ($hasOffer): ?>
                            <div class="cd-offer">
                                <?php if (!empty($a['offered_salary'])): ?><span><i class="bi bi-cash-coin"></i> Offer: <b><?= e(money($a['offered_salary'])) ?></b></span><?php endif; ?>
                                <?php if (!empty($a['offer_deadline'])): ?><span><i class="bi bi-hourglass-split"></i> Phản hồi trước <b><?= e(rc_date($a['offer_deadline'])) ?></b></span><?php endif; ?>
                                <?php if (!empty($a['onboarding_date'])): ?><span><i class="bi bi-door-open"></i> Nhận việc <b><?= e(rc_date($a['onboarding_date'])) ?></b></span><?php endif; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                    <div class="side">
                        <span class="rc-badge <?= e($sc) ?>"><?= e($sl) ?></span>
                        <span class="rc-score <?= e(rc_score_class($a['ats_score'] ?? null)) ?>" title="Điểm ATS của hồ sơ"><?= ($a['ats_score'] ?? null) !== null ? (int) $a['ats_score'] . ' ATS' : 'Chưa chấm' ?></span>
                        <?php if ($canWithdraw): ?>
                            <form method="post" action="<?= e(url('candidate/applications/withdraw')) ?>" onsubmit="return confirm('Rút hồ sơ ứng tuyển này?');">
                                <?= csrf_field() ?>
                                <input type="hidden" name="id" value="<?= (int) $a['id'] ?>">
                                <button class="btn btn-danger-soft btn-sm" type="submit"><i class="bi bi-x-circle"></i> Rút hồ sơ</button>
                            </form>
                        <?php endif; ?>
                    </div>
                </article>
            <?php endforeach; ?>
            <div class="rc-empty" id="noMatch" style="display:none"><i class="bi bi-funnel"></i> Không có hồ sơ nào ở giai đoạn này.</div>
        <?php endif; ?>
    </section>

    <div class="rc-stack">
        <section class="rc-card">
            <h2>Lịch phỏng vấn sắp tới</h2>
            <?php if (!$interviews): ?>
                <div class="rc-hint" style="margin:0">Chưa có lịch phỏng vấn. Khi nhà tuyển dụng đặt lịch, bạn sẽ nhận được thông báo.</div>
            <?php else: ?>
                <?php foreach ($interviews as $iv): $ts = strtotime($iv['scheduled_at']); ?>
                    <div class="cd-iv">
                        <div class="cd-date"><b><?= date('d', $ts) ?></b><small>Th<?= date('n', $ts) ?></small></div>
                        <div style="min-width:0">
                            <div style="font-weight:800;font-size:14px"><?= e($iv['job_title']) ?></div>
                            <div class="rc-muted" style="font-size:12px"><?= e($iv['company_name']) ?></div>
                            <div style="font-size:12px;margin-top:3px">
                                <span class="rc-badge rc-b-violet"><?= e($iv['round']) ?></span>
                                <span class="ms-1"><i class="bi bi-clock"></i> <?= date('H:i', $ts) ?></span>
                                <span class="ms-1"><i class="bi <?= ($iv['mode'] ?? '') === 'offline' ? 'bi-geo-alt' : 'bi-camera-video' ?>"></i> <?= ($iv['mode'] ?? '') === 'offline' ? 'Trực tiếp' : 'Online' ?></span>
                            </div>
                            <?php if (!empty($iv['interviewer_name'])): ?><div class="rc-muted" style="font-size:12px;margin-top:3px">Người phỏng vấn: <?= e($iv['interviewer_name']) ?></div><?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </section>

        <section class="rc-card">
            <h2>Mẹo tăng tỉ lệ được phản hồi</h2>
            <ul class="cd-steps">
                <li><i class="bi bi-check2-circle"></i><span>Chọn CV có kỹ năng khớp nhiều nhất với tin tuyển dụng.</span></li>
                <li><i class="bi bi-check2-circle"></i><span>Viết <a href="<?= e(url('candidate/cover-letters/create')) ?>">thư xin việc</a> riêng cho từng công ty.</span></li>
                <li><i class="bi bi-check2-circle"></i><span>Giữ trạng thái sẵn sàng đi làm trong <a href="<?= e(url('candidate/profile')) ?>">hồ sơ cá nhân</a> luôn cập nhật.</span></li>
            </ul>
        </section>
    </div>
</div>

<script>
(function () {
    var bar = document.getElementById('stageFilter');
    if (!bar) return;
    bar.addEventListener('click', function (ev) {
        var a = ev.target.closest('a[data-stage]');
        if (!a) return;
        ev.preventDefault();
        var stage = a.dataset.stage, shown = 0;
        bar.querySelectorAll('a').forEach(function (x) { x.classList.toggle('is-active', x === a); });
        document.querySelectorAll('.cd-app').forEach(function (el) {
            var ok = !stage || el.dataset.stage === stage;
            el.style.display = ok ? '' : 'none';
            if (ok) shown++;
        });
        var nm = document.getElementById('noMatch');
        if (nm) nm.style.display = shown ? 'none' : '';
    });
})();
</script>

<?php require __DIR__ . '/../_partials/layout_end.php'; ?>
