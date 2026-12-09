<?php
/**
 * View: recruiter/applications/index  (route: recruiter/applications)
 * Dữ liệu từ controller: $filters (q, job_id, stage_id, min_ats, sort), $result (phân trang),
 *                        $stages (giai đoạn pipeline), $stageCounts [stage_id => số hồ sơ], $jobs (id, title, job_code, total)
 */
require_once dirname(__DIR__) . '/_partials/helpers.php';

$filters     = $filters ?? [];
$result      = $result ?? ['data' => [], 'total' => 0, 'page' => 1, 'pages' => 1];
$stages      = $stages ?? [];
$stageCounts = $stageCounts ?? [];
$jobs        = $jobs ?? [];
$rows        = $result['data'] ?? [];

$totalAll   = array_sum($stageCounts);
$curStage   = (int) ($filters['stage_id'] ?? 0);
$curJob     = (int) ($filters['job_id'] ?? 0);
$hasFilter  = ($filters['q'] ?? '') !== '' || $curJob || $curStage || ($filters['min_ats'] ?? '') !== '' || ($filters['sort'] ?? 'newest') !== 'newest';

/** Link bộ lọc: giữ các tham số hiện tại, bỏ page. */
$link = static function (array $over) use ($filters): string {
    $q = array_merge([
        'action'   => 'recruiter/applications',
        'q'        => $filters['q'] ?? '',
        'job_id'   => $filters['job_id'] ?? 0,
        'stage_id' => $filters['stage_id'] ?? 0,
        'min_ats'  => $filters['min_ats'] ?? '',
        'sort'     => $filters['sort'] ?? 'newest',
    ], $over);
    $q = array_filter($q, static fn($v) => $v !== '' && $v !== 0 && $v !== '0' && $v !== null);
    return BASE_URL . '?' . http_build_query($q);
};

$stageBadge = static function (string $code): string {
    return match ($code) {
        'hired'          => 'rc-b-green',
        'culture_offer'  => 'rc-b-blue',
        'tech_interview' => 'rc-b-violet',
        'screened'       => 'rc-b-amber',
        default          => 'rc-b-gray',
    };
};

$rcSubtitle = 'Toàn bộ hồ sơ ứng tuyển vào các tin của bạn: lọc theo tin, giai đoạn, điểm ATS và chuyển giai đoạn nhanh ngay trong danh sách.';
$rcActions  = '<a class="btn btn-line" href="' . e(url('recruiter/jobs')) . '"><i class="bi bi-kanban"></i> Chọn tin để xem Kanban</a>';

require dirname(__DIR__) . '/_partials/layout_start.php';
?>

<!-- Tab giai đoạn -->
<nav class="rc-pills" aria-label="Lọc theo giai đoạn">
    <a href="<?= e($link(['stage_id' => 0])) ?>" class="<?= $curStage === 0 ? 'is-active' : '' ?>">Tất cả (<?= (int) $totalAll ?>)</a>
    <?php foreach ($stages as $s): ?>
        <a href="<?= e($link(['stage_id' => (int) $s['id']])) ?>" class="<?= $curStage === (int) $s['id'] ? 'is-active' : '' ?>">
            <?= e($s['name']) ?> (<?= (int) ($stageCounts[(int) $s['id']] ?? 0) ?>)
        </a>
    <?php endforeach; ?>
</nav>

<!-- Bộ lọc -->
<form class="rc-card" method="get" action="<?= e(BASE_URL) ?>" style="display:flex;gap:12px;flex-wrap:wrap;align-items:flex-end">
    <input type="hidden" name="action" value="recruiter/applications">
    <?php if ($curStage): ?><input type="hidden" name="stage_id" value="<?= $curStage ?>"><?php endif; ?>

    <div style="flex:2;min-width:200px">
        <label class="form-label" for="f-q">Từ khoá</label>
        <input class="form-control" id="f-q" type="search" name="q" value="<?= e($filters['q'] ?? '') ?>" placeholder="Tên ứng viên, chức danh, email…">
    </div>
    <div style="flex:2;min-width:200px">
        <label class="form-label" for="f-job">Tin tuyển dụng</label>
        <select class="form-select" id="f-job" name="job_id">
            <option value="">Tất cả tin</option>
            <?php foreach ($jobs as $j): ?>
                <option value="<?= (int) $j['id'] ?>" <?= $curJob === (int) $j['id'] ? 'selected' : '' ?>><?= e($j['title']) ?> (<?= (int) $j['total'] ?>)</option>
            <?php endforeach; ?>
        </select>
    </div>
    <div style="width:130px">
        <label class="form-label" for="f-ats">ATS tối thiểu</label>
        <input class="form-control" id="f-ats" type="number" min="0" max="100" name="min_ats" value="<?= e($filters['min_ats'] ?? '') ?>" placeholder="VD: 70">
    </div>
    <div style="min-width:170px">
        <label class="form-label" for="f-sort">Sắp xếp</label>
        <select class="form-select" id="f-sort" name="sort">
            <?php foreach (['newest' => 'Mới nộp nhất', 'oldest' => 'Cũ nhất', 'ats' => 'Điểm ATS cao nhất', 'rating' => 'Đánh giá cao nhất'] as $v => $l): ?>
                <option value="<?= $v ?>" <?= ($filters['sort'] ?? 'newest') === $v ? 'selected' : '' ?>><?= e($l) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div style="display:flex;gap:8px">
        <button class="btn btn-primary" type="submit"><i class="bi bi-funnel"></i> Lọc</button>
        <?php if ($hasFilter): ?><a class="btn btn-line" href="<?= e(url('recruiter/applications')) ?>">Đặt lại</a><?php endif; ?>
    </div>
</form>

<!-- Danh sách -->
<section class="rc-card" style="min-width:0">
    <div class="rc-card-title">
        <span><b style="font-size:18px"><?= number_format((int) $result['total'], 0, ',', '.') ?></b> hồ sơ</span>
        <small>Trang <?= (int) $result['page'] ?>/<?= (int) $result['pages'] ?></small>
    </div>

    <?php if (!$rows): ?>
        <div class="rc-empty"><i class="bi bi-inbox"></i>
            <?= $hasFilter ? 'Không có hồ sơ nào khớp bộ lọc.' : 'Chưa có ứng viên nào nộp hồ sơ vào tin của bạn.' ?><br>
            <?php if ($hasFilter): ?><a href="<?= e(url('recruiter/applications')) ?>">Xoá bộ lọc</a><?php endif; ?>
        </div>
    <?php else: ?>
        <div class="rc-table-wrap">
            <table class="rc-table">
                <thead>
                <tr>
                    <th>Ứng viên</th>
                    <th>Vị trí ứng tuyển</th>
                    <th>Giai đoạn</th>
                    <th>ATS</th>
                    <th>Đánh giá</th>
                    <th>Ngày nộp</th>
                    <th></th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($rows as $a):
                    $appId = (int) $a['id'];
                    $detail = url('recruiter/applications/show', ['id' => $appId]); ?>
                    <tr>
                        <td>
                            <div style="display:flex;gap:10px;align-items:center;min-width:200px">
                                <?= rc_avatar($a, 38) ?>
                                <div style="min-width:0">
                                    <a href="<?= e($detail) ?>" style="font-weight:700"><?= e($a['full_name']) ?></a>
                                    <div class="rc-muted" style="font-size:12px"><?= e($a['headline'] ?: 'Chưa cập nhật chức danh') ?></div>
                                </div>
                            </div>
                        </td>
                        <td>
                            <a href="<?= e(url('recruiter/pipeline', ['job_id' => (int) $a['job_id']])) ?>"><?= e($a['job_title']) ?></a>
                            <div class="rc-muted" style="font-size:12px"><?= e($a['job_code']) ?></div>
                        </td>
                        <td>
                            <form method="post" action="<?= e(url('recruiter/applications/move')) ?>" style="display:flex;gap:6px;align-items:center">
                                <?= csrf_field() ?>
                                <input type="hidden" name="id" value="<?= $appId ?>">
                                <select name="stage_id" class="form-select form-select-sm" style="min-width:150px"
                                        aria-label="Giai đoạn của <?= e($a['full_name']) ?>" onchange="this.form.submit()">
                                    <?php foreach ($stages as $s): ?>
                                        <option value="<?= (int) $s['id'] ?>" <?= (int) $s['id'] === (int) $a['stage_id'] ? 'selected' : '' ?>><?= e($s['name']) ?></option>
                                    <?php endforeach; ?>
                                </select>
                                <noscript><button class="btn btn-line btn-sm" type="submit"><i class="bi bi-arrow-right"></i></button></noscript>
                            </form>
                        </td>
                        <td><span class="rc-score <?= e(rc_score_class($a['ats_score'])) ?>"><?= $a['ats_score'] !== null ? (int) $a['ats_score'] : '—' ?></span></td>
                        <td><?= rc_stars($a['rating']) ?></td>
                        <td style="white-space:nowrap"><?= e(rc_date($a['applied_at'])) ?></td>
                        <td style="white-space:nowrap">
                            <a class="btn btn-soft btn-sm" href="<?= e($detail) ?>"><i class="bi bi-eye"></i> Chi tiết</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?= rc_pagination($result) ?>
    <?php endif; ?>
</section>

<?php require dirname(__DIR__) . '/_partials/layout_end.php'; ?>
