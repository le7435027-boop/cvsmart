<?php
/**
 * View: recruiter/candidates/index
 * Dữ liệu từ controller: $filters (q, location, availability, english_level, min_years, skill_ids[]), $result (phân trang), $skills (nhóm theo category)
 */
$filters = $filters ?? [];
$result  = $result ?? ['data' => [], 'total' => 0, 'page' => 1, 'pages' => 1];
$skills  = $skills ?? [];
$rows    = $result['data'] ?? [];

$selSkills = array_map('intval', (array) ($filters['skill_ids'] ?? []));
$activeFilters = 0;
foreach (['q', 'location', 'availability', 'english_level', 'min_years'] as $k) if (!empty($filters[$k])) $activeFilters++;
$activeFilters += count($selSkills) ? 1 : 0;

$availabilities = [
    'open_now'         => 'Sẵn sàng đi làm ngay',
    'considering'      => 'Đang cân nhắc',
    'recently_applied' => 'Mới ứng tuyển',
    'contacted'        => 'Đã liên hệ',
];

$rcSubtitle = 'Tìm kiếm ứng viên đang hoạt động theo kỹ năng, kinh nghiệm và mức độ sẵn sàng. Email/SĐT chỉ hiển thị khi ứng viên đã nộp hồ sơ vào tin của bạn.';
$rcActions  = '<a class="btn btn-line" href="' . e(url('recruiter/candidates/saved')) . '"><i class="bi bi-bookmark-heart"></i> Ứng viên đã lưu</a>';

require dirname(__DIR__) . '/_partials/layout_start.php';
?>

<form method="get" action="<?= e(BASE_URL) ?>" class="rc-split" id="cand-filter">
    <input type="hidden" name="action" value="recruiter/candidates">

    <!-- Bộ lọc -->
    <aside class="rc-card rc-filter">
        <div class="rc-card-title" style="margin-bottom:6px"><span><i class="bi bi-funnel"></i> Bộ lọc</span>
            <?php if ($activeFilters): ?><a href="<?= e(url('recruiter/candidates')) ?>" style="font-size:12px;font-weight:700">Đặt lại (<?= $activeFilters ?>)</a><?php endif; ?></div>

        <div style="margin-bottom:12px"><label class="form-label" for="fq">Từ khoá</label>
            <input class="form-control" id="fq" type="search" name="q" value="<?= e($filters['q'] ?? '') ?>" placeholder="Tên hoặc chức danh…"></div>
        <div style="margin-bottom:12px"><label class="form-label" for="floc">Địa điểm</label>
            <input class="form-control" id="floc" name="location" value="<?= e($filters['location'] ?? '') ?>" placeholder="VD: Hà Nội"></div>
        <div style="margin-bottom:12px"><label class="form-label" for="fav">Mức độ sẵn sàng</label>
            <select class="form-select" id="fav" name="availability">
                <option value="">Tất cả</option>
                <?php foreach ($availabilities as $v => $l): ?><option value="<?= $v ?>" <?= ($filters['availability'] ?? '') === $v ? 'selected' : '' ?>><?= e($l) ?></option><?php endforeach; ?>
            </select></div>
        <div style="margin-bottom:12px"><label class="form-label" for="fyr">Kinh nghiệm tối thiểu (năm)</label>
            <input class="form-control" id="fyr" type="number" min="0" step="0.5" name="min_years" value="<?= e($filters['min_years'] ?? '') ?>" placeholder="VD: 3"></div>
        <div style="margin-bottom:12px"><label class="form-label" for="fen">Tiếng Anh</label>
            <input class="form-control" id="fen" name="english_level" value="<?= e($filters['english_level'] ?? '') ?>" placeholder="VD: IELTS 7.5"></div>

        <?php if ($skills): ?>
            <div style="border-top:1px solid var(--rc-line);padding-top:10px">
                <div class="form-label" style="margin-bottom:2px">Kỹ năng <span class="rc-muted" style="font-weight:500">(phải có đủ tất cả)</span></div>
                <?php foreach ($skills as $cat => $list):
                    $hasSel = (bool) array_filter($list, fn($s) => in_array((int) $s['id'], $selSkills, true)); ?>
                    <details <?= $hasSel ? 'open' : '' ?>>
                        <summary><span><?= e($cat) ?></span><span class="rc-muted" style="font-weight:600"><?= count($list) ?></span></summary>
                        <div class="opts">
                            <?php foreach ($list as $s): $sid = (int) $s['id']; ?>
                                <label class="form-check" style="margin:0">
                                    <input class="form-check-input" type="checkbox" name="skill_ids[]" value="<?= $sid ?>" <?= in_array($sid, $selSkills, true) ? 'checked' : '' ?>>
                                    <span class="form-check-label"><?= e($s['name']) ?></span>
                                </label>
                            <?php endforeach; ?>
                        </div>
                    </details>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <button class="btn btn-primary w-100" type="submit" style="margin-top:14px"><i class="bi bi-search"></i> Áp dụng bộ lọc</button>
    </aside>

    <!-- Kết quả -->
    <section class="rc-card" style="min-width:0">
        <div class="rc-card-title" style="margin-bottom:4px">
            <span><b style="font-size:18px"><?= number_format((int) $result['total'], 0, ',', '.') ?></b> ứng viên phù hợp</span>
            <small>Trang <?= (int) $result['page'] ?>/<?= (int) $result['pages'] ?> · sắp xếp theo kinh nghiệm giảm dần</small>
        </div>

        <?php if (!$rows): ?>
            <div class="rc-empty"><i class="bi bi-person-x"></i>Không tìm thấy ứng viên nào khớp bộ lọc.<br>
                <?php if ($activeFilters): ?><a href="<?= e(url('recruiter/candidates')) ?>">Xoá bộ lọc</a> hoặc thử bớt tiêu chí kỹ năng.<?php endif; ?></div>
        <?php endif; ?>

        <?php foreach ($rows as $c):
            [$avLabel, $avClass] = rc_availability($c['availability'] ?? null);
            $skillList = $c['skill_names'] ? explode(', ', $c['skill_names']) : [];
            $showSkills = array_slice($skillList, 0, 8);
            $href = url('recruiter/candidates/show', ['id' => (int) $c['id']]); ?>
            <article class="rc-cand">
                <a href="<?= e($href) ?>"><?= rc_avatar($c, 56) ?></a>
                <div style="min-width:0">
                    <div style="display:flex;gap:8px;align-items:center;flex-wrap:wrap">
                        <a class="nm" href="<?= e($href) ?>"><?= e($c['full_name']) ?></a>
                        <span class="rc-badge <?= e($avClass) ?>"><?= e($avLabel) ?></span>
                    </div>
                    <div class="hl"><?= e($c['headline'] ?: 'Chưa cập nhật chức danh') ?></div>
                    <div class="meta">
                        <?php if (!empty($c['current_company'])): ?><span><i class="bi bi-building"></i><?= e($c['current_company']) ?></span><?php endif; ?>
                        <?php if ($c['years_experience'] !== null): ?><span><i class="bi bi-clock-history"></i><?= e(rc_num($c['years_experience'])) ?> năm kinh nghiệm</span><?php endif; ?>
                        <?php if (!empty($c['location'])): ?><span><i class="bi bi-geo-alt"></i><?= e($c['location']) ?></span><?php endif; ?>
                        <?php if (!empty($c['expected_salary_min']) || !empty($c['expected_salary_max'])): ?><span><i class="bi bi-cash-coin"></i><?= e(rc_range_m($c['expected_salary_min'], $c['expected_salary_max'])) ?></span><?php endif; ?>
                        <?php if (!empty($c['english_level']) && $c['english_level'] !== '—'): ?><span><i class="bi bi-translate"></i><?= e($c['english_level']) ?></span><?php endif; ?>
                        <?php if (!empty($c['work_mode_pref'])): ?><span><i class="bi bi-laptop"></i><?= e(rc_work_mode($c['work_mode_pref'])) ?></span><?php endif; ?>
                    </div>
                    <?php if ($showSkills): ?>
                        <div class="rc-chips">
                            <?php foreach ($showSkills as $sn): ?><span class="rc-chip"><?= e($sn) ?></span><?php endforeach; ?>
                            <?php if (count($skillList) > count($showSkills)): ?><span class="rc-chip" style="background:transparent">+<?= count($skillList) - count($showSkills) ?></span><?php endif; ?>
                        </div>
                    <?php endif; ?>
                </div>
                <div><a class="btn btn-soft btn-sm" href="<?= e($href) ?>"><i class="bi bi-eye"></i> Xem hồ sơ</a></div>
            </article>
        <?php endforeach; ?>

        <?= rc_pagination($result) ?>
    </section>
</form>

<?php require dirname(__DIR__) . '/_partials/layout_end.php'; ?>
