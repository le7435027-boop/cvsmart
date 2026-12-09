<?php
/**
 * View: recruiter/pipeline/show  (route recruiter/applications/show)
 * Dữ liệu từ controller: $app (hồ sơ ứng tuyển + ứng viên + interviews + skills), $cv (CV đã nộp hoặc null), $stages
 */
require_once dirname(__DIR__) . '/_partials/helpers.php';
$app    = $app ?? [];
$cv     = $cv ?? null;
$stages = $stages ?? [];
$appId  = (int) ($app['id'] ?? 0);

$ats    = $app['ats_score'] ?? null;
$hasOffer = $app['offered_salary'] !== null && $app['offered_salary'] !== '';
$isHired  = ($app['stage_code'] ?? '') === STAGE_HIRED;

$links = array_filter([
    'LinkedIn'  => rc_link($app['linkedin_url'] ?? null),
    'GitHub'    => rc_link($app['github_url'] ?? null),
    'Portfolio' => rc_link($app['portfolio_url'] ?? null),
]);

$rcSubtitle = 'Chi tiết hồ sơ ứng tuyển cho vị trí ' . ($app['job_title'] ?? '') . ' (' . ($app['job_code'] ?? '') . ').';
$rcActions  = '<a class="btn btn-line" href="' . e(url('recruiter/pipeline', ['job_id' => (int) ($app['job_id'] ?? 0)])) . '"><i class="bi bi-kanban"></i> Về bảng pipeline</a>';

require dirname(__DIR__) . '/_partials/layout_start.php';
?>

<!-- Tổng quan hồ sơ -->
<section class="rc-card">
    <div style="display:flex;gap:18px;align-items:center;flex-wrap:wrap;justify-content:space-between">
        <div style="display:flex;gap:16px;align-items:center;min-width:0">
            <?= rc_avatar($app, 72) ?>
            <div style="min-width:0">
                <div style="font-size:21px;font-weight:800;line-height:1.2"><?= e($app['full_name'] ?? '') ?></div>
                <div style="color:var(--rc-primary);font-weight:700"><?= e($app['headline'] ?? 'Chưa cập nhật chức danh') ?></div>
                <div class="rc-muted" style="font-size:13px;margin-top:3px">
                    Nộp ngày <?= e(rc_date($app['applied_at'] ?? null, 'd/m/Y H:i')) ?>
                    <?php if (!empty($app['current_company'])): ?> · <i class="bi bi-building"></i> <?= e($app['current_company']) ?><?php endif; ?>
                </div>
                <div style="margin-top:8px;display:flex;gap:8px;flex-wrap:wrap;align-items:center">
                    <span class="rc-badge <?= $isHired ? 'rc-b-green' : 'rc-b-violet' ?>"><i class="bi bi-flag"></i> <?= e($app['stage_name'] ?? '') ?></span>
                    <?= rc_stars($app['rating'] ?? null) ?>
                    <a href="<?= e(url('recruiter/candidates/show', ['id' => (int) ($app['candidate_id'] ?? 0)])) ?>" style="font-size:13px">Xem hồ sơ năng lực →</a>
                </div>
            </div>
        </div>
        <div style="display:flex;gap:16px;align-items:center">
            <div class="rc-ring" style="--p:<?= $ats !== null ? max(0, min(100, (int) $ats)) : 0 ?>" title="Điểm khớp ATS"><span><?= $ats !== null ? (int) $ats : '—' ?></span></div>
            <div style="font-size:12px" class="rc-muted"><b style="color:var(--rc-ink);font-size:13px">Điểm khớp ATS</b><br><?= $ats !== null ? 'Trên thang 100' : 'Chưa tính được' ?></div>
        </div>
    </div>

    <div class="row g-3" style="margin-top:18px;padding-top:16px;border-top:1px solid var(--rc-line)">
        <div class="col-md-6">
            <form method="post" action="<?= e(url('recruiter/applications/move')) ?>" class="d-flex gap-2 align-items-end">
                <?= csrf_field() ?>
                <input type="hidden" name="id" value="<?= $appId ?>">
                <div style="flex:1"><label class="form-label" for="stage-sel">Chuyển giai đoạn</label>
                    <select class="form-select" id="stage-sel" name="stage_id">
                        <?php foreach ($stages as $s): ?>
                            <option value="<?= (int) $s['id'] ?>" <?= (int) $s['id'] === (int) ($app['stage_id'] ?? 0) ? 'selected' : '' ?>><?= e($s['name']) ?></option>
                        <?php endforeach; ?>
                    </select></div>
                <button class="btn btn-primary" type="submit">Cập nhật</button>
            </form>
        </div>
        <div class="col-md-6">
            <form method="post" action="<?= e(url('recruiter/applications/rate')) ?>" class="d-flex gap-2 align-items-end">
                <?= csrf_field() ?>
                <input type="hidden" name="id" value="<?= $appId ?>">
                <div style="flex:1"><label class="form-label" for="rate-in">Đánh giá hồ sơ (0 – 5 sao)</label>
                    <input class="form-control" id="rate-in" type="number" name="rating" min="0" max="5" step="0.5" required
                           value="<?= e($app['rating'] ?? '') ?>" placeholder="VD: 4.5"></div>
                <button class="btn btn-soft" type="submit"><i class="bi bi-star"></i> Lưu</button>
            </form>
        </div>
    </div>
</section>

<div class="rc-grid-2">
    <div class="rc-stack">

        <!-- Phỏng vấn -->
        <section class="rc-card">
            <h2><span><i class="bi bi-calendar2-check"></i> Phỏng vấn</span><small><?= count($app['interviews'] ?? []) ?> vòng</small></h2>

            <?php if (empty($app['interviews'])): ?>
                <div class="rc-empty" style="padding:20px"><i class="bi bi-calendar2"></i>Chưa có lịch phỏng vấn nào.</div>
            <?php endif; ?>

            <?php foreach (($app['interviews'] ?? []) as $iv):
                $past    = strtotime($iv['scheduled_at']) < time();
                $hasRes  = $iv['score'] !== null && $iv['score'] !== ''; ?>
                <div style="border:1px solid var(--rc-line);border-radius:14px;padding:14px;margin-bottom:12px">
                    <div style="display:flex;justify-content:space-between;gap:10px;flex-wrap:wrap">
                        <div>
                            <div style="font-weight:800"><?= e($iv['round']) ?></div>
                            <div class="rc-muted" style="font-size:13px">
                                <i class="bi bi-clock"></i> <?= e(rc_date($iv['scheduled_at'], 'H:i d/m/Y')) ?>
                                · <i class="bi <?= ($iv['mode'] ?? '') === 'offline' ? 'bi-geo-alt' : 'bi-camera-video' ?>"></i> <?= ($iv['mode'] ?? '') === 'offline' ? 'Trực tiếp' : 'Online' ?>
                                <?php if (!empty($iv['interviewer_name'])): ?> · <i class="bi bi-person"></i> <?= e($iv['interviewer_name']) ?><?php endif; ?>
                            </div>
                        </div>
                        <div>
                            <?php if ($hasRes): ?><span class="rc-badge rc-b-green">Điểm <?= e(rc_num($iv['score'])) ?>/10</span>
                            <?php elseif ($past): ?><span class="rc-badge rc-b-amber">Chờ nhập kết quả</span>
                            <?php else: ?><span class="rc-badge rc-b-blue">Sắp diễn ra</span><?php endif; ?>
                        </div>
                    </div>

                    <?php if (!empty($iv['feedback'])): ?>
                        <p style="margin:10px 0 0;font-size:14px;background:var(--rc-bg);border-radius:10px;padding:10px 12px;white-space:pre-line"><?= e($iv['feedback']) ?></p>
                    <?php endif; ?>

                    <details style="margin-top:10px" <?= $past && !$hasRes ? 'open' : '' ?>>
                        <summary style="cursor:pointer;font-size:13px;font-weight:700;color:var(--rc-primary)"><?= $hasRes ? 'Sửa kết quả' : 'Nhập điểm & nhận xét' ?></summary>
                        <form method="post" action="<?= e(url('recruiter/interviews/result')) ?>" class="row g-2" style="margin-top:8px">
                            <?= csrf_field() ?>
                            <input type="hidden" name="id" value="<?= (int) $iv['id'] ?>">
                            <input type="hidden" name="application_id" value="<?= $appId ?>">
                            <div class="col-sm-3"><label class="form-label">Điểm (0–10)</label>
                                <input class="form-control" type="number" name="score" min="0" max="10" step="0.1" value="<?= e($iv['score'] ?? '') ?>"></div>
                            <div class="col-sm-9"><label class="form-label">Nhận xét</label>
                                <textarea class="form-control" name="feedback" rows="2" placeholder="Điểm mạnh, điểm cần cải thiện, đề xuất…"><?= e($iv['feedback'] ?? '') ?></textarea></div>
                            <div class="col-12"><button class="btn btn-soft btn-sm" type="submit"><i class="bi bi-save"></i> Lưu kết quả</button></div>
                        </form>
                    </details>
                </div>
            <?php endforeach; ?>

            <details style="border-top:1px solid var(--rc-line);padding-top:12px" <?= errors('round') || errors('scheduled_at') || errors('mode') ? 'open' : '' ?>>
                <summary style="cursor:pointer;font-weight:800;font-size:14px"><i class="bi bi-plus-circle"></i> Đặt lịch phỏng vấn mới</summary>
                <form method="post" action="<?= e(url('recruiter/interviews/schedule')) ?>" class="row g-3" style="margin-top:6px">
                    <?= csrf_field() ?>
                    <input type="hidden" name="application_id" value="<?= $appId ?>">
                    <div class="col-md-6"><label class="form-label" for="iv-round">Vòng phỏng vấn *</label>
                        <input class="form-control <?= errors('round') ? 'is-invalid' : '' ?>" id="iv-round" name="round" maxlength="255" required value="<?= e(old('round')) ?>" placeholder="VD: Technical Round 1">
                        <?= rc_field_error('round') ?></div>
                    <div class="col-md-6"><label class="form-label" for="iv-who">Người phỏng vấn</label>
                        <input class="form-control" id="iv-who" name="interviewer_name" maxlength="255" value="<?= e(old('interviewer_name')) ?>" placeholder="VD: Hoàng Nam (Tech Lead)"></div>
                    <div class="col-md-6"><label class="form-label" for="iv-mode">Hình thức *</label>
                        <select class="form-select" id="iv-mode" name="mode" required>
                            <option value="online" <?= old('mode', 'online') === 'online' ? 'selected' : '' ?>>Online</option>
                            <option value="offline" <?= old('mode') === 'offline' ? 'selected' : '' ?>>Trực tiếp (offline)</option>
                        </select><?= rc_field_error('mode') ?></div>
                    <div class="col-md-6"><label class="form-label" for="iv-at">Thời gian *</label>
                        <input class="form-control <?= errors('scheduled_at') ? 'is-invalid' : '' ?>" id="iv-at" type="datetime-local" name="scheduled_at" required value="<?= e(old('scheduled_at')) ?>">
                        <?= rc_field_error('scheduled_at') ?></div>
                    <div class="col-12"><button class="btn btn-primary btn-sm" type="submit"><i class="bi bi-calendar-plus"></i> Đặt lịch &amp; thông báo ứng viên</button></div>
                </form>
            </details>
        </section>

        <!-- Offer -->
        <section class="rc-card">
            <h2><span><i class="bi bi-envelope-paper"></i> Offer</span>
                <?php if ($hasOffer): ?><span class="rc-badge rc-b-green">Đã có offer</span><?php endif; ?></h2>
            <?php if ($hasOffer): ?>
                <dl class="rc-kv" style="margin-bottom:14px">
                    <dt>Lương offer</dt><dd><b><?= e(rc_m($app['offered_salary'])) ?></b> / tháng</dd>
                    <dt>Hạn phản hồi</dt><dd><?= e(rc_date($app['offer_deadline'] ?? null)) ?></dd>
                    <dt>Ngày nhận việc</dt><dd><?= e(rc_date($app['onboarding_date'] ?? null)) ?></dd>
                </dl>
            <?php endif; ?>
            <?php if (!empty($app['expected_salary_min']) || !empty($app['expected_salary_max'])): ?>
                <p class="rc-muted" style="font-size:13px">Lương mong muốn của ứng viên: <b style="color:var(--rc-ink)"><?= e(rc_range_m($app['expected_salary_min'] ?? null, $app['expected_salary_max'] ?? null)) ?></b></p>
            <?php endif; ?>
            <form method="post" action="<?= e(url('recruiter/applications/offer')) ?>" class="row g-3">
                <?= csrf_field() ?>
                <input type="hidden" name="id" value="<?= $appId ?>">
                <div class="col-md-4"><label class="form-label" for="of-sal">Mức lương offer (triệu VNĐ) *</label>
                    <input class="form-control <?= errors('offered_salary') ? 'is-invalid' : '' ?>" id="of-sal" type="number" min="0" name="offered_salary" required
                           value="<?= e(old('offered_salary', $app['offered_salary'] ?? '')) ?>">
                    <?= rc_field_error('offered_salary') ?></div>
                <div class="col-md-4"><label class="form-label" for="of-dl">Hạn phản hồi</label>
                    <input class="form-control <?= errors('offer_deadline') ? 'is-invalid' : '' ?>" id="of-dl" type="date" name="offer_deadline"
                           value="<?= e(old('offer_deadline', $app['offer_deadline'] ?? '')) ?>"><?= rc_field_error('offer_deadline') ?></div>
                <div class="col-md-4"><label class="form-label" for="of-on">Ngày nhận việc</label>
                    <input class="form-control <?= errors('onboarding_date') ? 'is-invalid' : '' ?>" id="of-on" type="date" name="onboarding_date"
                           value="<?= e(old('onboarding_date', $app['onboarding_date'] ?? '')) ?>"><?= rc_field_error('onboarding_date') ?></div>
                <div class="col-12"><button class="btn btn-primary btn-sm" type="submit"><i class="bi bi-send"></i> <?= $hasOffer ? 'Cập nhật offer' : 'Lưu thông tin offer' ?></button>
                    <span class="rc-hint" style="margin-left:8px">Lưu offer không tự đổi giai đoạn — hãy chuyển sang "Culture Fit &amp; Offer" / "Tuyển thành công" ở phía trên.</span></div>
            </form>
        </section>

        <!-- CV -->
        <section class="rc-card rc-cv">
            <h2><span><i class="bi bi-file-earmark-person"></i> CV đã nộp</span>
                <?php if ($cv): ?><small><?= e($cv['title'] ?? '') ?><?= !empty($cv['template_name']) ? ' · mẫu ' . e($cv['template_name']) : '' ?></small><?php endif; ?></h2>
            <?php if (!$cv): ?>
                <div class="rc-empty" style="padding:20px"><i class="bi bi-file-earmark-x"></i>Ứng viên nộp hồ sơ mà không đính kèm CV.<br>Điểm ATS được tính theo kỹ năng trong hồ sơ năng lực.</div>
            <?php else: ?>
                <?php if (!empty($cv['target_title'])): ?><div style="font-size:17px;font-weight:800;margin-bottom:6px"><?= e($cv['target_title']) ?></div><?php endif; ?>
                <?php if (!empty($cv['summary'])): ?><h4>Tóm tắt nghề nghiệp</h4><p style="font-size:14px;white-space:pre-line;margin:0"><?= e($cv['summary']) ?></p><?php endif; ?>

                <?php if (!empty($cv['experiences'])): ?><h4>Kinh nghiệm làm việc</h4>
                    <?php foreach ($cv['experiences'] as $x): ?>
                        <div class="rc-tl">
                            <div style="font-weight:800;font-size:14px"><?= e($x['position']) ?> · <?= e($x['company_name']) ?></div>
                            <div class="rc-muted" style="font-size:12px"><?= e(rc_date($x['start_date'], 'm/Y')) ?> – <?= $x['end_date'] ? e(rc_date($x['end_date'], 'm/Y')) : 'Hiện tại' ?><?= !empty($x['location']) ? ' · ' . e($x['location']) : '' ?></div>
                            <?php if (!empty($x['bullets'])): ?><ul><?php foreach ($x['bullets'] as $b): ?><li><?= e($b['content']) ?></li><?php endforeach; ?></ul><?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>

                <?php if (!empty($cv['educations'])): ?><h4>Học vấn</h4>
                    <?php foreach ($cv['educations'] as $ed): ?>
                        <div style="font-size:14px;margin-bottom:6px"><b><?= e($ed['school']) ?></b><?= !empty($ed['degree']) ? ' — ' . e($ed['degree']) : '' ?>
                            <span class="rc-muted">(<?= e($ed['start_year'] ?: '?') ?> – <?= e($ed['end_year'] ?: 'nay') ?>)</span></div>
                    <?php endforeach; ?>
                <?php endif; ?>

                <?php if (!empty($cv['skills'])): ?><h4>Kỹ năng trong CV</h4>
                    <div class="rc-chips"><?php foreach ($cv['skills'] as $sk): ?><span class="rc-chip"><?= e($sk['name']) ?></span><?php endforeach; ?></div>
                <?php endif; ?>
            <?php endif; ?>
        </section>
    </div>

    <!-- Cột phải -->
    <div class="rc-stack">
        <section class="rc-card">
            <h2><span><i class="bi bi-person-lines-fill"></i> Liên hệ</span></h2>
            <dl class="rc-kv" style="grid-template-columns:90px 1fr">
                <dt>Email</dt><dd><?= !empty($app['email']) ? '<a href="mailto:' . e($app['email']) . '">' . e($app['email']) . '</a>' : '—' ?></dd>
                <dt>Điện thoại</dt><dd><?= !empty($app['phone']) ? '<a href="tel:' . e(preg_replace('/[^\d+]/', '', $app['phone'])) . '">' . e($app['phone']) . '</a>' : '—' ?></dd>
                <?php foreach ($links as $label => $href): ?>
                    <dt><?= e($label) ?></dt><dd><a href="<?= e($href) ?>" target="_blank" rel="noopener noreferrer nofollow"><?= e(preg_replace('#^https?://#i', '', $href)) ?></a></dd>
                <?php endforeach; ?>
            </dl>
        </section>

        <section class="rc-card">
            <h2><span><i class="bi bi-person-badge"></i> Hồ sơ năng lực</span></h2>
            <dl class="rc-kv" style="grid-template-columns:110px 1fr">
                <dt>Kinh nghiệm</dt><dd><?= isset($app['years_experience']) && $app['years_experience'] !== null ? e(rc_num($app['years_experience'])) . ' năm' : '—' ?></dd>
                <dt>Địa điểm</dt><dd><?= e($app['location'] ?: '—') ?></dd>
                <dt>Tiếng Anh</dt><dd><?= e($app['english_level'] ?: '—') ?></dd>
                <dt>Lương mong muốn</dt><dd><?= e(rc_range_m($app['expected_salary_min'] ?? null, $app['expected_salary_max'] ?? null)) ?></dd>
            </dl>
        </section>

        <section class="rc-card">
            <h2><span><i class="bi bi-tags"></i> Kỹ năng</span><small><?= count($app['skills'] ?? []) ?></small></h2>
            <?php if (empty($app['skills'])): ?><span class="rc-muted" style="font-size:13px">Ứng viên chưa khai báo kỹ năng.</span>
            <?php else: ?><div class="rc-chips"><?php foreach ($app['skills'] as $sk): ?><span class="rc-chip"><?= e($sk['name']) ?></span><?php endforeach; ?></div><?php endif; ?>
        </section>
    </div>
</div>

<?php require dirname(__DIR__) . '/_partials/layout_end.php'; ?>
