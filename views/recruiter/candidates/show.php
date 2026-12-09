<?php
/**
 * View: recruiter/candidates/show
 * Dữ liệu từ controller: $profile (user + candidate_profiles + skills + certifications; email/phone chỉ có khi $contactShown), $contactShown, $isSaved
 */
require_once dirname(__DIR__) . '/_partials/helpers.php';
$profile      = $profile ?? [];
$contactShown = !empty($contactShown);
$isSaved      = !empty($isSaved);
[$avLabel, $avClass] = rc_availability($profile['availability'] ?? null);
$cid = (int) ($profile['id'] ?? 0);

$links = array_filter([
    'LinkedIn'  => rc_link($profile['linkedin_url'] ?? null),
    'GitHub'    => rc_link($profile['github_url'] ?? null),
    'Portfolio' => rc_link($profile['portfolio_url'] ?? null),
]);

$rcSubtitle = 'Hồ sơ năng lực của ứng viên. Lưu lại để theo dõi và ghi chú riêng cho bạn.';
$rcActions  = '<a class="btn btn-line" href="' . e(url('recruiter/candidates')) . '"><i class="bi bi-arrow-left"></i> Về kết quả tìm kiếm</a>';

require dirname(__DIR__) . '/_partials/layout_start.php';
?>

<section class="rc-card">
    <div style="display:flex;gap:18px;align-items:center;justify-content:space-between;flex-wrap:wrap">
        <div style="display:flex;gap:16px;align-items:center;min-width:0">
            <?= rc_avatar($profile, 80) ?>
            <div style="min-width:0">
                <div style="display:flex;gap:8px;align-items:center;flex-wrap:wrap">
                    <span style="font-size:22px;font-weight:800"><?= e($profile['full_name'] ?? '') ?></span>
                    <span class="rc-badge <?= e($avClass) ?>"><?= e($avLabel) ?></span>
                </div>
                <div style="color:var(--rc-primary);font-weight:700"><?= e($profile['headline'] ?? 'Chưa cập nhật chức danh') ?></div>
                <div class="rc-muted" style="font-size:13px;margin-top:3px">
                    <?php if (!empty($profile['current_company'])): ?><i class="bi bi-building"></i> <?= e($profile['current_company']) ?><?php endif; ?>
                    <?php if (!empty($profile['location'])): ?> · <i class="bi bi-geo-alt"></i> <?= e($profile['location']) ?><?php endif; ?>
                    <?php if (!empty($profile['user_code'])): ?> · <?= e($profile['user_code']) ?><?php endif; ?>
                </div>
            </div>
        </div>

        <form method="post" action="<?= e(url('recruiter/candidates/save')) ?>" style="display:flex;gap:8px;align-items:center;flex-wrap:wrap">
            <?= csrf_field() ?>
            <input type="hidden" name="candidate_id" value="<?= $cid ?>">
            <?php if (!$isSaved): ?>
                <input class="form-control" name="note" maxlength="255" style="width:230px" placeholder="Ghi chú (tuỳ chọn)…" aria-label="Ghi chú khi lưu">
            <?php endif; ?>
            <button class="btn <?= $isSaved ? 'btn-line' : 'btn-primary' ?>" type="submit">
                <i class="bi <?= $isSaved ? 'bi-bookmark-check-fill' : 'bi-bookmark-plus' ?>"></i> <?= $isSaved ? 'Đã lưu · Bỏ lưu' : 'Lưu ứng viên' ?>
            </button>
            <?php if ($isSaved): ?><a class="btn btn-soft" href="<?= e(url('recruiter/candidates/saved')) ?>">Sửa ghi chú</a><?php endif; ?>
        </form>
    </div>
</section>

<div class="rc-grid-2">
    <div class="rc-stack">
        <section class="rc-card">
            <h2><span><i class="bi bi-person-vcard"></i> Thông tin nghề nghiệp</span></h2>
            <dl class="rc-kv">
                <dt>Kinh nghiệm</dt><dd><?= isset($profile['years_experience']) && $profile['years_experience'] !== null ? e(rc_num($profile['years_experience'])) . ' năm' : '—' ?></dd>
                <dt>Công ty hiện tại</dt><dd><?= e($profile['current_company'] ?? '') ?: '—' ?></dd>
                <dt>Học vấn</dt><dd><?= e($profile['education'] ?? '') ?: '—' ?></dd>
                <dt>Tiếng Anh</dt><dd><?= e($profile['english_level'] ?? '') ?: '—' ?></dd>
                <dt>Lương mong muốn</dt><dd><?= e(rc_range_m($profile['expected_salary_min'] ?? null, $profile['expected_salary_max'] ?? null)) ?> / tháng</dd>
                <dt>Hình thức làm việc</dt><dd><?= e(rc_work_mode($profile['work_mode_pref'] ?? null)) ?></dd>
                <dt>Địa điểm</dt><dd><?= e($profile['location'] ?? '') ?: '—' ?></dd>
            </dl>
        </section>

        <section class="rc-card">
            <h2><span><i class="bi bi-tags"></i> Kỹ năng</span><small><?= count($profile['skills'] ?? []) ?> kỹ năng</small></h2>
            <?php if (empty($profile['skills'])): ?>
                <span class="rc-muted" style="font-size:13px">Ứng viên chưa khai báo kỹ năng.</span>
            <?php else:
                $byCat = [];
                foreach ($profile['skills'] as $s) $byCat[$s['category'] ?: 'Khác'][] = $s; ?>
                <?php foreach ($byCat as $cat => $list): ?>
                    <div style="margin-bottom:12px">
                        <div style="font-size:12px;font-weight:800;text-transform:uppercase;letter-spacing:.05em;color:var(--rc-muted);margin-bottom:6px"><?= e($cat) ?></div>
                        <div class="rc-chips"><?php foreach ($list as $s): ?><span class="rc-chip"><?= e($s['name']) ?></span><?php endforeach; ?></div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </section>

        <?php if (!empty($profile['certifications'])): ?>
            <section class="rc-card">
                <h2><span><i class="bi bi-award"></i> Chứng chỉ</span></h2>
                <?php foreach ($profile['certifications'] as $cert): ?>
                    <div style="display:flex;gap:10px;align-items:center;padding:8px 0;border-bottom:1px solid var(--rc-line)">
                        <i class="bi bi-patch-check" style="color:var(--rc-primary);font-size:18px"></i>
                        <div><div style="font-weight:700;font-size:14px"><?= e($cert['name']) ?></div>
                            <?php if (!empty($cert['issuer'])): ?><div class="rc-muted" style="font-size:12px"><?= e($cert['issuer']) ?></div><?php endif; ?></div>
                    </div>
                <?php endforeach; ?>
            </section>
        <?php endif; ?>
    </div>

    <div class="rc-stack">
        <section class="rc-card">
            <h2><span><i class="bi bi-person-lines-fill"></i> Liên hệ</span></h2>
            <?php if ($contactShown): ?>
                <dl class="rc-kv" style="grid-template-columns:90px 1fr">
                    <dt>Email</dt><dd><?= !empty($profile['email']) ? '<a href="mailto:' . e($profile['email']) . '">' . e($profile['email']) . '</a>' : '—' ?></dd>
                    <dt>Điện thoại</dt><dd><?= !empty($profile['phone']) ? '<a href="tel:' . e(preg_replace('/[^\d+]/', '', $profile['phone'])) . '">' . e($profile['phone']) . '</a>' : '—' ?></dd>
                </dl>
            <?php else: ?>
                <div class="rc-alert is-info" style="padding:12px"><i class="bi bi-lock"></i>
                    <div style="font-size:13px">Email và số điện thoại được ẩn cho đến khi ứng viên nộp hồ sơ vào một tin tuyển dụng của bạn.</div></div>
            <?php endif; ?>
            <?php if ($links): ?>
                <dl class="rc-kv" style="grid-template-columns:90px 1fr;margin-top:12px">
                    <?php foreach ($links as $label => $href): ?>
                        <dt><?= e($label) ?></dt><dd><a href="<?= e($href) ?>" target="_blank" rel="noopener noreferrer nofollow"><?= e(preg_replace('#^https?://#i', '', $href)) ?></a></dd>
                    <?php endforeach; ?>
                </dl>
            <?php elseif (!$contactShown): ?>
                <p class="rc-muted" style="font-size:13px;margin:12px 0 0">Ứng viên chưa cung cấp liên kết công khai.</p>
            <?php endif; ?>
        </section>
    </div>
</div>

<?php require dirname(__DIR__) . '/_partials/layout_end.php'; ?>
