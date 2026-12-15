<?php
/**
 * View: recruiter/pipeline/board
 * Dữ liệu từ controller: $job (tin đang xem), $stages (mỗi giai đoạn kèm 'applications')
 */
require_once dirname(__DIR__) . '/_partials/helpers.php';
$job    = $job ?? [];
$stages = $stages ?? [];

$allApps    = [];
foreach ($stages as $s) foreach ($s['applications'] as $a) $allApps[] = $a;
$totalApps  = count($allApps);
$scored     = array_filter(array_column($allApps, 'ats_score'), fn($v) => $v !== null && $v !== '');
$avgAts     = $scored ? round(array_sum($scored) / count($scored)) : null;
$topCount   = count(array_filter($scored, fn($v) => (int) $v >= 85));
$headcount  = max(1, (int) ($job['headcount'] ?? 1));
$hired      = (int) ($job['hired_count'] ?? 0);
[$stLabel, $stClass] = rc_job_status($job['status'] ?? '');
[$dlText, $dlClass]  = rc_days_left($job['deadline'] ?? null);

$rcSubtitle = 'Kéo thả hồ sơ giữa các cột để chuyển giai đoạn. Ứng viên sẽ được thông báo mỗi khi hồ sơ thay đổi giai đoạn.';
$rcActions  = '<a class="btn btn-line" href="' . e(url('recruiter/jobs')) . '"><i class="bi bi-arrow-left"></i> Danh sách tin</a>'
            . '<a class="btn btn-soft" href="' . e(url('recruiter/jobs/edit', ['id' => (int) ($job['id'] ?? 0)])) . '"><i class="bi bi-pencil-square"></i> Sửa tin</a>';

require dirname(__DIR__) . '/_partials/layout_start.php';
?>

<section class="rc-card" style="display:flex;gap:16px;justify-content:space-between;align-items:center;flex-wrap:wrap">
    <div style="min-width:0">
        <div style="display:flex;gap:8px;align-items:center;flex-wrap:wrap">
            <span style="font-size:19px;font-weight:800"><?= e($job['title'] ?? '') ?></span>
            <span class="rc-badge <?= e($stClass) ?>"><?= e($stLabel) ?></span>
        </div>
        <div class="rc-muted" style="font-size:13px;margin-top:4px">
            <?= e($job['job_code'] ?? '') ?>
            <?php if (!empty($job['location'])): ?> · <i class="bi bi-geo-alt"></i> <?= e($job['location']) ?><?php endif; ?>
            · Hạn nộp: <?= e(rc_date($job['deadline'] ?? null)) ?> (<span class="<?= e($dlClass) ?>"><?= e($dlText) ?></span>)
        </div>
    </div>
    <div style="min-width:220px">
        <div style="display:flex;justify-content:space-between;font-size:12px;margin-bottom:5px"><span class="rc-muted">Tiến độ tuyển</span><b><?= $hired ?>/<?= (int) ($job['headcount'] ?? 0) ?> chỉ tiêu</b></div>
        <div class="rc-bar is-green"><i style="width:<?= min(100, round(100 * $hired / $headcount)) ?>%" id="hired-bar"></i></div>
    </div>
</section>

<section class="rc-kpis">
    <div class="rc-kpi"><span class="i"><i class="bi bi-people"></i></span><div class="l">Tổng ứng viên</div><div class="v"><?= $totalApps ?></div><div class="n">Trong tất cả giai đoạn</div></div>
    <div class="rc-kpi"><span class="i"><i class="bi bi-speedometer2"></i></span><div class="l">Điểm ATS trung bình</div><div class="v"><?= $avgAts !== null ? $avgAts : '—' ?><?php if ($avgAts !== null): ?><small>/100</small><?php endif; ?></div><div class="n"><?= count($scored) ?> hồ sơ đã có điểm</div></div>
    <div class="rc-kpi"><span class="i"><i class="bi bi-stars"></i></span><div class="l">Hồ sơ ≥ 85 điểm</div><div class="v"><?= $topCount ?></div><div class="n">Ứng viên khớp cao</div></div>
    <div class="rc-kpi"><span class="i"><i class="bi bi-person-check"></i></span><div class="l">Còn thiếu</div><div class="v"><?= max(0, (int) ($job['headcount'] ?? 0) - $hired) ?></div><div class="n">Vị trí cần tuyển thêm</div></div>
</section>

<?php if (!$totalApps): ?>
    <div class="rc-alert is-info"><i class="bi bi-info-circle"></i><div>Tin này chưa có hồ sơ ứng tuyển. Hồ sơ sẽ xuất hiện ở cột đầu tiên khi ứng viên nộp.</div></div>
<?php endif; ?>

<div class="rc-board" id="board" data-endpoint="<?= e(url('recruiter/applications/move')) ?>" data-token="<?= e(csrf_token()) ?>">
    <?php foreach ($stages as $s): $isHired = $s['code'] === STAGE_HIRED; ?>
        <section class="rc-col <?= $isHired ? 'is-hired' : '' ?>" data-stage="<?= (int) $s['id'] ?>" data-hired="<?= $isHired ? 1 : 0 ?>" aria-label="<?= e($s['name']) ?>">
            <div class="rc-col-head"><span><?= e($s['name']) ?></span><span class="c" data-count><?= count($s['applications']) ?></span></div>

            <?php foreach ($s['applications'] as $a): ?>
                <article class="rc-app" draggable="true" data-app="<?= (int) $a['id'] ?>">
                    <div class="rc-app-top">
                        <?= rc_avatar($a, 38) ?>
                        <div style="min-width:0">
                            <a class="nm" href="<?= e(url('recruiter/applications/show', ['id' => (int) $a['id']])) ?>"><?= e($a['full_name']) ?></a>
                            <div class="hl"><?= e($a['headline'] ?: 'Chưa cập nhật chức danh') ?></div>
                        </div>
                    </div>
                    <div class="rc-app-meta">
                        <span class="rc-score <?= e(rc_score_class($a['ats_score'])) ?>" title="Điểm khớp ATS"><?= $a['ats_score'] !== null ? 'ATS ' . (int) $a['ats_score'] : 'Chưa có ATS' ?></span>
                        <?= rc_stars($a['rating']) ?>
                        <?php if ($a['years_experience'] !== null): ?><span><i class="bi bi-clock-history"></i> <?= e(rc_num($a['years_experience'])) ?> năm</span><?php endif; ?>
                    </div>
                    <?php if (!empty($a['current_company'])): ?><div class="rc-muted" style="font-size:12px;margin-bottom:8px"><i class="bi bi-building"></i> <?= e($a['current_company']) ?></div><?php endif; ?>
                    <div class="rc-muted" style="font-size:11px;margin-bottom:8px">Nộp ngày <?= e(rc_date($a['applied_at'])) ?></div>

                    <!-- Dự phòng khi không dùng kéo-thả (bàn phím / thiết bị cảm ứng / tắt JS) -->
                    <form method="post" action="<?= e(url('recruiter/applications/move')) ?>">
                        <?= csrf_field() ?>
                        <input type="hidden" name="id" value="<?= (int) $a['id'] ?>">
                        <select name="stage_id" class="form-select form-select-sm" aria-label="Chuyển giai đoạn cho <?= e($a['full_name']) ?>">
                            <?php foreach ($stages as $opt): ?>
                                <option value="<?= (int) $opt['id'] ?>" <?= (int) $opt['id'] === (int) $s['id'] ? 'selected' : '' ?>><?= e($opt['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                        <button class="btn btn-line btn-sm" type="submit" title="Chuyển giai đoạn"><i class="bi bi-arrow-right"></i></button>
                    </form>
                </article>
            <?php endforeach; ?>

            <div class="rc-muted text-center" data-empty style="font-size:12px;padding:14px 4px;<?= $s['applications'] ? 'display:none' : '' ?>">Kéo hồ sơ vào đây</div>
        </section>
    <?php endforeach; ?>
</div>

<div id="board-toast" class="rc-alert is-warn" role="alert" style="display:none"></div>

<script>
(function () {
    var board = document.getElementById('board');
    if (!board) return;
    var endpoint = board.dataset.endpoint, token = board.dataset.token;
    var dragging = null, origin = null, originNext = null;
    var toast = document.getElementById('board-toast');

    function showError(msg) {
        toast.innerHTML = '<i class="bi bi-exclamation-triangle"></i><div></div>';
        toast.lastChild.textContent = msg;
        toast.style.display = '';
        clearTimeout(showError.t); showError.t = setTimeout(function () { toast.style.display = 'none'; }, 4000);
    }
    function refreshCounts() {
        board.querySelectorAll('.rc-col').forEach(function (col) {
            var n = col.querySelectorAll('.rc-app').length;
            col.querySelector('[data-count]').textContent = n;
            col.querySelector('[data-empty]').style.display = n ? 'none' : '';
        });
    }

    board.addEventListener('dragstart', function (e) {
        var card = e.target.closest && e.target.closest('.rc-app');
        if (!card) return;
        dragging = card; origin = card.parentNode; originNext = card.nextSibling;
        card.classList.add('is-dragging');
        e.dataTransfer.effectAllowed = 'move';
        try { e.dataTransfer.setData('text/plain', card.dataset.app); } catch (err) {}
    });
    board.addEventListener('dragend', function () {
        if (dragging) dragging.classList.remove('is-dragging');
        board.querySelectorAll('.rc-col.is-over').forEach(function (c) { c.classList.remove('is-over'); });
        dragging = null;
    });
    board.addEventListener('dragover', function (e) {
        var col = e.target.closest && e.target.closest('.rc-col');
        if (!col || !dragging) return;
        e.preventDefault();
        board.querySelectorAll('.rc-col.is-over').forEach(function (c) { if (c !== col) c.classList.remove('is-over'); });
        col.classList.add('is-over');
    });
    board.addEventListener('drop', function (e) {
        var col = e.target.closest && e.target.closest('.rc-col');
        if (!col || !dragging) return;
        e.preventDefault();
        col.classList.remove('is-over');
        if (col === origin) return;

        var card = dragging, from = origin, fromNext = originNext, empty = col.querySelector('[data-empty]');
        col.insertBefore(card, empty);                // chuyển ngay trên giao diện (lạc quan)
        card.querySelector('select').value = col.dataset.stage;
        refreshCounts();

        var fd = new FormData();
        fd.append('id', card.dataset.app); fd.append('stage_id', col.dataset.stage);
        fd.append('ajax', '1'); fd.append('_token', token);

        fetch(endpoint, { method: 'POST', body: fd, headers: { 'X-CSRF-Token': token, 'Accept': 'application/json' }, credentials: 'same-origin' })
            .then(function (r) { return r.json().then(function (j) { return { ok: r.ok && j.ok, status: r.status }; }); })
            .then(function (res) {
                if (!res.ok) throw new Error('fail');
                // Tin có thể đổi số người tuyển khi vào/ra cột "Tuyển thành công" → tải lại để số liệu chính xác
                if (col.dataset.hired === '1' || from.dataset.hired === '1') window.location.reload();
            })
            .catch(function () {
                from.insertBefore(card, fromNext && fromNext.parentNode === from ? fromNext : from.querySelector('[data-empty]'));   // hoàn tác
                card.querySelector('select').value = from.dataset.stage;
                refreshCounts();
                showError('Không thể chuyển giai đoạn. Vui lòng thử lại.');
            });
    });
})();
</script>

<?php require dirname(__DIR__) . '/_partials/layout_end.php'; ?>
