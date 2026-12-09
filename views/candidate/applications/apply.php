<?php
require_once __DIR__ . '/../_partials/helpers.php'; // nạp helper trước khi view gọi cd_*/rc_*
/**
 * View: candidate/applications/apply
 * Dữ liệu từ controller: $job (kèm skills, questions), $cvs, $hasApplied
 * Form → POST candidate/apply (job_id, cv_id, answers[<id câu hỏi>]).
 */
$job        = $job ?? [];
$cvs        = $cvs ?? [];
$hasApplied = !empty($hasApplied);
$questions  = $job['questions'] ?? [];
$skills     = $job['skills'] ?? [];

$hasOld  = rc_has_old();
$pickCv  = $hasOld ? (string) old('cv_id', '') : '';
if ($pickCv === '') {
    foreach ($cvs as $c) { if (!empty($c['is_primary'])) { $pickCv = (string) $c['id']; break; } }
    if ($pickCv === '' && $cvs) $pickCv = (string) $cvs[0]['id'];
}
$oldAnswers = $hasOld ? (array) old('answers', []) : [];

$must = array_values(array_filter($skills, fn($s) => ($s['kind'] ?? '') === 'must'));
$nice = array_values(array_filter($skills, fn($s) => ($s['kind'] ?? '') !== 'must'));

$cdTitle    = 'Ứng tuyển: ' . ($job['title'] ?? '');
$cdSubtitle = 'Chọn CV muốn gửi và trả lời các câu hỏi sàng lọc của nhà tuyển dụng.';
$cdActions  = '<a class="btn btn-line" href="' . e(url('jobs/show', ['id' => $job['id'] ?? 0])) . '"><i class="bi bi-arrow-left"></i> Xem lại tin tuyển dụng</a>';

require __DIR__ . '/../_partials/layout_start.php';
?>

<?php if ($hasApplied): ?>
    <div class="rc-alert is-info">
        <i class="bi bi-check-circle"></i>
        <div>Bạn đã ứng tuyển vị trí này rồi. Theo dõi tiến độ tại <a href="<?= e(url('candidate/applications')) ?>">Việc đã ứng tuyển</a>.</div>
    </div>
<?php endif; ?>

<div class="rc-grid-2">
    <form method="post" action="<?= e(url('candidate/apply')) ?>" class="rc-stack" novalidate>
        <?= csrf_field() ?>
        <input type="hidden" name="job_id" value="<?= (int) ($job['id'] ?? 0) ?>">

        <section class="cd-sec">
            <h2><span class="n"><i class="bi bi-file-earmark-person"></i></span> Chọn CV ứng tuyển</h2>
            <p class="d">Nhà tuyển dụng sẽ xem CV này. Điểm ATS được tính theo độ khớp kỹ năng của CV với tin tuyển dụng.</p>
            <?php if (!$cvs): ?>
                <div class="rc-alert is-warn">
                    <i class="bi bi-exclamation-triangle"></i>
                    <div>Bạn chưa có CV nào. Bạn vẫn có thể nộp hồ sơ bằng thông tin trong hồ sơ cá nhân, nhưng nên <a href="<?= e(url('candidate/cvs/create')) ?>">tạo CV</a> để tăng cơ hội được chọn.</div>
                </div>
            <?php else: ?>
                <div class="cd-pick">
                    <?php foreach ($cvs as $c): ?>
                        <label>
                            <input type="radio" name="cv_id" value="<?= (int) $c['id'] ?>" <?= $pickCv === (string) $c['id'] ? 'checked' : '' ?>>
                            <div>
                                <div class="t"><?= e($c['title']) ?> <?php if (!empty($c['is_primary'])): ?><span class="rc-badge rc-b-violet ms-1">CV chính</span><?php endif; ?></div>
                                <div class="m"><?= e($c['target_title'] ?? '') ?: 'Chưa có vị trí ứng tuyển' ?> · Hoàn thiện <?= (int) ($c['completeness'] ?? 0) ?>% · Cập nhật <?= e(cd_ago($c['updated_at'] ?? null)) ?></div>
                            </div>
                            <span class="rc-score <?= e(rc_score_class($c['ats_score'] ?? null)) ?>"><?= ($c['ats_score'] ?? null) !== null ? (int) $c['ats_score'] . ' ATS' : '—' ?></span>
                        </label>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </section>

        <?php if ($questions): ?>
            <section class="cd-sec">
                <h2><span class="n"><i class="bi bi-ui-checks"></i></span> Câu hỏi sàng lọc</h2>
                <p class="d">Các câu có dấu <span class="text-danger">*</span> là bắt buộc.</p>
                <?php foreach ($questions as $q): $qid = (int) $q['id']; $ans = (string) ($oldAnswers[$qid] ?? ''); ?>
                    <div class="mb-3">
                        <label class="form-label" for="q_<?= $qid ?>"><?= e($q['question']) ?><?= !empty($q['is_required']) ? ' <span class="text-danger">*</span>' : '' ?></label>
                        <?php if (($q['answer_type'] ?? '') === 'yes_no'): ?>
                            <div class="rc-seg">
                                <label><input type="radio" name="answers[<?= $qid ?>]" value="Có" <?= $ans === 'Có' ? 'checked' : '' ?>><span>Có</span></label>
                                <label><input type="radio" name="answers[<?= $qid ?>]" value="Không" <?= $ans === 'Không' ? 'checked' : '' ?>><span>Không</span></label>
                            </div>
                        <?php else: ?>
                            <input class="form-control<?= errors("answers.$qid") ? ' is-invalid' : '' ?>" id="q_<?= $qid ?>" name="answers[<?= $qid ?>]" value="<?= e($ans) ?>" maxlength="500">
                        <?php endif; ?>
                        <?= rc_field_error("answers.$qid") ?>
                    </div>
                <?php endforeach; ?>
            </section>
        <?php endif; ?>

        <section class="cd-sec">
            <h2><span class="n"><i class="bi bi-envelope-paper"></i></span> Thư xin việc</h2>
            <p class="d">Một thư xin việc riêng cho công ty giúp hồ sơ nổi bật hơn. Bạn có thể soạn trước rồi quay lại nộp.</p>
            <a class="btn btn-soft btn-sm" target="_blank" rel="noopener" href="<?= e(url('candidate/cover-letters/create', ['job_id' => $job['id'] ?? 0])) ?>"><i class="bi bi-pencil-square"></i> Viết thư cho vị trí này</a>
        </section>

        <div class="rc-sticky-bar">
            <span class="rc-muted" style="font-size:13px"><i class="bi bi-shield-check"></i> Hồ sơ sẽ được gửi tới <?= e($job['company_name'] ?? 'nhà tuyển dụng') ?>.</span>
            <div class="d-flex gap-2">
                <a class="btn btn-line" href="<?= e(url('jobs/show', ['id' => $job['id'] ?? 0])) ?>">Huỷ</a>
                <button class="btn btn-primary" type="submit" <?= $hasApplied ? 'disabled' : '' ?>><i class="bi bi-send"></i> Nộp hồ sơ</button>
            </div>
        </div>
    </form>

    <aside class="rc-stack">
        <section class="rc-card">
            <h2>Vị trí ứng tuyển</h2>
            <div style="font-weight:800;font-size:17px"><?= e($job['title'] ?? '') ?></div>
            <div class="rc-muted mb-3" style="font-size:13px">
                <?= e($job['company_name'] ?? '') ?>
                <?php if (!empty($job['company_verified'])): ?><i class="bi bi-patch-check-fill" style="color:var(--rc-blue)" title="Công ty đã xác minh"></i><?php endif; ?>
            </div>
            <dl class="rc-kv">
                <dt>Mức lương</dt><dd><strong><?= e(salary_range($job)) ?></strong></dd>
                <dt>Địa điểm</dt><dd><?= e($job['location'] ?? '—') ?></dd>
                <dt>Hình thức</dt><dd><?= e(rc_work_mode($job['work_mode'] ?? null)) ?></dd>
                <?php if (!empty($job['level'])): ?><dt>Cấp bậc</dt><dd><?= e($job['level']) ?></dd><?php endif; ?>
                <?php if (!empty($job['deadline'])): [$dl, $dc] = rc_days_left($job['deadline']); ?><dt>Hạn nộp</dt><dd><?= e(rc_date($job['deadline'])) ?> · <span class="<?= e($dc) ?>"><?= e($dl) ?></span></dd><?php endif; ?>
            </dl>
        </section>

        <?php if ($must || $nice): ?>
            <section class="rc-card">
                <h2>Kỹ năng được yêu cầu</h2>
                <?php if ($must): ?>
                    <div class="rc-hint" style="margin:0 0 6px;font-weight:700">Bắt buộc</div>
                    <div class="rc-chips mb-3"><?php foreach ($must as $s): ?><span class="rc-chip is-must"><?= e($s['name']) ?></span><?php endforeach; ?></div>
                <?php endif; ?>
                <?php if ($nice): ?>
                    <div class="rc-hint" style="margin:0 0 6px;font-weight:700">Ưu tiên</div>
                    <div class="rc-chips"><?php foreach ($nice as $s): ?><span class="rc-chip is-nice"><?= e($s['name']) ?></span><?php endforeach; ?></div>
                <?php endif; ?>
                <p class="rc-hint mt-3 mb-0">Điểm ATS = 70% kỹ năng bắt buộc + 30% kỹ năng ưu tiên khớp với CV bạn chọn.</p>
            </section>
        <?php endif; ?>
    </aside>
</div>

<?php require __DIR__ . '/../_partials/layout_end.php'; ?>
