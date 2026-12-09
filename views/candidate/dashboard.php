<?php
require_once __DIR__ . '/_partials/helpers.php'; // nạp helper trước khi view gọi cd_*/rc_*
/**
 * View: candidate/dashboard
 * Dữ liệu từ controller: $stats, $cvs, $applications, $profile
 */
$stats        = $stats ?? [];
$cvs          = $cvs ?? [];
$applications = $applications ?? [];
$profile      = $profile ?? null;

$name       = $profile['full_name'] ?? (auth()['full_name'] ?? 'bạn');
$tier       = $stats['tier'] ?? 'free';
$cvLimit    = $tier === 'free' ? FREE_CV_LIMIT : null;
$interviews = $stats['upcoming_interviews'] ?? [];
[$pScore, $pMissing] = cd_profile_score($profile);

// CV chính (nếu có) để hiện điểm ATS nổi bật
$primary = null;
foreach ($cvs as $c) {
    if (!empty($c['is_primary'])) { $primary = $c; break; }
}
$primary = $primary ?? ($cvs[0] ?? null);

if ($interviews) {
    $first = $interviews[0];
    $heroText = 'Bạn có lịch phỏng vấn ' . $first['round'] . ' tại ' . $first['company_name'] . ' lúc ' . date('H:i d/m', strtotime($first['scheduled_at'])) . '. Chuẩn bị thật tốt nhé!';
} elseif ($pScore < 100) {
    $heroText = 'Hồ sơ của bạn đã hoàn thiện ' . $pScore . '%. Bổ sung các mục còn thiếu để nhà tuyển dụng dễ tìm thấy bạn hơn.';
} else {
    $heroText = 'Hồ sơ của bạn đã đầy đủ. Hãy tiếp tục ứng tuyển những vị trí phù hợp nhất.';
}

$cdTitle    = 'Xin chào, ' . $name . '!';
$cdSubtitle = 'Tổng quan CV, tiến độ ứng tuyển và lịch phỏng vấn của bạn.';

require __DIR__ . '/_partials/layout_start.php';
?>

<section class="cd-hero">
    <div>
        <span class="tag"><i class="bi bi-lightning-charge-fill"></i> <?= e(cd_tier_label($tier)) ?></span>
        <h2>Hồ sơ sẵn sàng cho cơ hội tiếp theo</h2>
        <p><?= e($heroText) ?></p>
    </div>
    <div class="acts">
        <a class="btn btn-light" href="<?= e(url('candidate/cvs/create')) ?>"><i class="bi bi-magic"></i> Tạo CV mới</a>
        <a class="btn btn-ghost" href="<?= e(url('jobs')) ?>"><i class="bi bi-search"></i> Tìm việc phù hợp</a>
    </div>
</section>

<div class="rc-kpis">
    <div class="rc-kpi">
        <span class="i"><i class="bi bi-file-earmark-person"></i></span>
        <div class="l">CV đã tạo</div>
        <div class="v"><?= (int) ($stats['cv_count'] ?? 0) ?><?php if ($cvLimit): ?> <small>/ <?= (int) $cvLimit ?></small><?php endif; ?></div>
        <div class="n"><?= $cvLimit ? 'Gói Free giới hạn ' . (int) $cvLimit . ' CV' : 'Không giới hạn số CV' ?></div>
    </div>
    <div class="rc-kpi">
        <span class="i"><i class="bi bi-send-check"></i></span>
        <div class="l">Đơn ứng tuyển</div>
        <div class="v"><?= (int) ($stats['application_count'] ?? 0) ?></div>
        <div class="n"><a href="<?= e(url('candidate/applications')) ?>">Xem tiến độ</a></div>
    </div>
    <div class="rc-kpi">
        <span class="i"><i class="bi bi-bookmark-heart"></i></span>
        <div class="l">Việc đã lưu</div>
        <div class="v"><?= (int) ($stats['saved_job_count'] ?? 0) ?></div>
        <div class="n"><a href="<?= e(url('candidate/saved-jobs')) ?>">Xem danh sách</a></div>
    </div>
    <div class="rc-kpi">
        <span class="i"><i class="bi bi-calendar2-event"></i></span>
        <div class="l">Phỏng vấn sắp tới</div>
        <div class="v"><?= count($interviews) ?></div>
        <div class="n"><?= ($primary && ($primary['ats_score'] ?? null) !== null) ? 'Điểm ATS CV chính: ' . (int) $primary['ats_score'] . '/100' : 'Chưa có điểm ATS' ?></div>
    </div>
</div>

<div class="rc-grid-2">
    <div class="rc-stack">
        <section class="rc-card">
            <h2>CV của tôi
                <small><a href="<?= e(url('candidate/cvs')) ?>">Xem tất cả <i class="bi bi-arrow-right"></i></a></small>
            </h2>
            <?php if (!$cvs): ?>
                <div class="rc-empty">
                    <i class="bi bi-file-earmark-plus"></i>
                    Bạn chưa có CV nào. Tạo CV đầu tiên để bắt đầu ứng tuyển.
                    <div class="mt-3"><a class="btn btn-primary btn-sm" href="<?= e(url('candidate/cvs/create')) ?>"><i class="bi bi-plus-lg"></i> Tạo CV mới</a></div>
                </div>
            <?php else: ?>
                <?php foreach ($cvs as $cv): ?>
                    <div class="cd-cv-row">
                        <div class="cd-cv-ico"><i class="bi bi-file-earmark-text"></i></div>
                        <div style="min-width:0">
                            <div class="t">
                                <a href="<?= e(url('candidate/cvs/show', ['id' => $cv['id']])) ?>" style="color:inherit"><?= e($cv['title']) ?></a>
                                <?php if (!empty($cv['is_primary'])): ?><span class="rc-badge rc-b-violet ms-1">CV chính</span><?php endif; ?>
                            </div>
                            <div class="m">
                                Cập nhật <?= e(cd_ago($cv['updated_at'] ?? null)) ?>
                                <?php if (!empty($cv['template_name'])): ?> · Mẫu <?= e($cv['template_name']) ?><?php endif; ?>
                                · Hoàn thiện <?= (int) ($cv['completeness'] ?? 0) ?>%
                            </div>
                            <div class="rc-bar mt-2" style="max-width:260px"><i style="width:<?= (int) ($cv['completeness'] ?? 0) ?>%"></i></div>
                        </div>
                        <div class="d-flex gap-2 align-items-center">
                            <span class="rc-score <?= e(rc_score_class($cv['ats_score'] ?? null)) ?>" title="Điểm ATS"><?= ($cv['ats_score'] ?? null) !== null ? (int) $cv['ats_score'] . ' ATS' : '—' ?></span>
                            <a class="btn btn-line btn-sm" href="<?= e(url('candidate/cvs/edit', ['id' => $cv['id']])) ?>" title="Sửa CV"><i class="bi bi-pencil"></i></a>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </section>

        <section class="rc-card">
            <h2>Đơn ứng tuyển gần đây
                <small><a href="<?= e(url('candidate/applications')) ?>">Xem tất cả <i class="bi bi-arrow-right"></i></a></small>
            </h2>
            <?php if (!$applications): ?>
                <div class="rc-empty">
                    <i class="bi bi-send"></i>
                    Bạn chưa ứng tuyển vị trí nào.
                    <div class="mt-3"><a class="btn btn-soft btn-sm" href="<?= e(url('jobs')) ?>">Khám phá việc làm</a></div>
                </div>
            <?php else: ?>
                <div class="rc-table-wrap">
                    <table class="rc-table">
                        <thead><tr><th>Vị trí</th><th>Giai đoạn</th><th>ATS</th><th>Nộp lúc</th></tr></thead>
                        <tbody>
                        <?php foreach ($applications as $a): [$sl, $sc] = cd_stage($a['stage_code'] ?? null); ?>
                            <tr>
                                <td>
                                    <a href="<?= e(url('jobs/show', ['id' => $a['job_id']])) ?>"><strong><?= e($a['job_title']) ?></strong></a><br>
                                    <small class="rc-muted"><?= e($a['company_name']) ?></small>
                                </td>
                                <td><span class="rc-badge <?= e($sc) ?>"><?= e($sl) ?></span></td>
                                <td><span class="rc-score <?= e(rc_score_class($a['ats_score'] ?? null)) ?>"><?= ($a['ats_score'] ?? null) !== null ? (int) $a['ats_score'] : '—' ?></span></td>
                                <td class="rc-muted"><?= e(rc_date($a['applied_at'] ?? null)) ?></td>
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
            <h2>Hồ sơ cá nhân <small><a href="<?= e(url('candidate/profile')) ?>">Chỉnh sửa</a></small></h2>
            <div class="d-flex gap-3 align-items-center mb-3">
                <div class="rc-ring" style="--p:<?= (int) $pScore ?>"><span><?= (int) $pScore ?>%</span></div>
                <div>
                    <div style="font-weight:800"><?= e($profile['headline'] ?? 'Chưa có chức danh') ?></div>
                    <div class="rc-muted" style="font-size:13px">
                        <?= !empty($profile['location']) ? e($profile['location']) : 'Chưa cập nhật địa điểm' ?>
                        <?php if (isset($profile['years_experience'])): ?> · <?= e(rc_num($profile['years_experience'])) ?> năm KN<?php endif; ?>
                    </div>
                </div>
            </div>
            <?php if ($pMissing): ?>
                <div class="rc-hint mb-2" style="font-weight:700">Còn thiếu:</div>
                <ul class="cd-steps">
                    <?php foreach (array_slice($pMissing, 0, 4) as $m): ?>
                        <li><i class="bi bi-plus-circle"></i><span><?= e($m) ?></span></li>
                    <?php endforeach; ?>
                </ul>
            <?php else: ?>
                <div class="rc-alert is-info"><i class="bi bi-check-circle"></i><div>Hồ sơ đã đầy đủ thông tin.</div></div>
            <?php endif; ?>
        </section>

        <section class="rc-card">
            <h2>Lịch phỏng vấn sắp tới</h2>
            <?php if (!$interviews): ?>
                <div class="rc-hint" style="margin:0">Chưa có lịch phỏng vấn nào. Khi nhà tuyển dụng đặt lịch, bạn sẽ thấy tại đây và trong mục Thông báo.</div>
            <?php else: ?>
                <?php foreach ($interviews as $iv): $ts = strtotime($iv['scheduled_at']); ?>
                    <div class="cd-iv">
                        <div class="cd-date"><b><?= date('d', $ts) ?></b><small>Th<?= date('n', $ts) ?></small></div>
                        <div style="min-width:0">
                            <div style="font-weight:800;font-size:14px"><?= e($iv['job_title']) ?></div>
                            <div class="rc-muted" style="font-size:12px"><?= e($iv['company_name']) ?> · <?= e($iv['round']) ?></div>
                            <div style="font-size:12px;margin-top:3px"><i class="bi bi-clock"></i> <?= date('H:i', $ts) ?> · <?= ($iv['mode'] ?? '') === 'offline' ? 'Trực tiếp' : 'Online' ?></div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </section>

        <section class="rc-card">
            <h2>Lối tắt</h2>
            <div class="cd-quick">
                <a href="<?= e(url('candidate/cvs/create')) ?>"><i class="bi bi-file-earmark-plus"></i> Tạo CV</a>
                <a href="<?= e(url('candidate/cover-letters/create')) ?>"><i class="bi bi-envelope-plus"></i> Viết thư xin việc</a>
                <a href="<?= e(url('templates')) ?>"><i class="bi bi-layout-text-window"></i> Mẫu CV</a>
                <a href="<?= e(url('pricing')) ?>"><i class="bi bi-gem"></i> Nâng cấp</a>
            </div>
        </section>
    </div>
</div>

<?php require __DIR__ . '/_partials/layout_end.php'; ?>
