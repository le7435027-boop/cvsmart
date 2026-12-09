<?php
/**
 * View: candidate/saved-jobs
 * Dữ liệu từ controller: $jobs (id, job_code, title, location, work_mode, salary_*, status, deadline, company_name, saved_at)
 */
$jobs = $jobs ?? [];

$cdTitle    = 'Việc làm đã lưu';
$cdSubtitle = 'Những tin tuyển dụng bạn đánh dấu để xem lại và ứng tuyển sau.';
$cdActions  = '<a class="btn btn-primary" href="' . e(url('jobs')) . '"><i class="bi bi-search"></i> Tìm thêm việc làm</a>';

require __DIR__ . '/_partials/layout_start.php';
?>

<?php if (!$jobs): ?>
    <div class="rc-card">
        <div class="rc-empty">
            <i class="bi bi-bookmark-heart"></i>
            Bạn chưa lưu tin tuyển dụng nào. Bấm biểu tượng lưu ở trang chi tiết tin để thêm vào đây.
            <div class="mt-3"><a class="btn btn-primary btn-sm" href="<?= e(url('jobs')) ?>">Khám phá việc làm</a></div>
        </div>
    </div>
<?php else: ?>
    <div class="cd-jobs">
        <?php foreach ($jobs as $j):
            $open = cd_job_open($j);
            [$stLabel, $stClass] = rc_job_status($j['status'] ?? null);
            if (($j['status'] ?? '') === 'open' && !$open) { $stLabel = 'Đã hết hạn'; $stClass = 'rc-b-gray'; }
        ?>
            <article class="cd-job <?= $open ? '' : 'is-off' ?>">
                <div class="d-flex justify-content-between align-items-start gap-2">
                    <span class="co"><?= e($j['company_name']) ?></span>
                    <span class="rc-badge <?= e($stClass) ?>"><?= e($stLabel) ?></span>
                </div>
                <h3><a href="<?= e(url('jobs/show', ['id' => $j['id']])) ?>"><?= e($j['title']) ?></a></h3>
                <div class="sal"><?= e(salary_range($j)) ?></div>
                <div class="meta">
                    <?php if (!empty($j['location'])): ?><span><i class="bi bi-geo-alt"></i><?= e($j['location']) ?></span><?php endif; ?>
                    <?php if (!empty($j['work_mode'])): ?><span><i class="bi bi-laptop"></i><?= e(rc_work_mode($j['work_mode'])) ?></span><?php endif; ?>
                    <?php if (!empty($j['deadline'])): [$dl, $dc] = rc_days_left($j['deadline']); ?><span class="<?= e($dc) ?>"><i class="bi bi-hourglass-split"></i><?= e($dl) ?></span><?php endif; ?>
                </div>
                <div class="rc-hint" style="margin:0"><i class="bi bi-bookmark-check"></i> Đã lưu <?= e(cd_ago($j['saved_at'] ?? null)) ?></div>
                <div class="foot">
                    <a class="btn btn-line btn-sm" href="<?= e(url('jobs/show', ['id' => $j['id']])) ?>">Chi tiết</a>
                    <?php if ($open): ?>
                        <a class="btn btn-primary btn-sm" href="<?= e(url('candidate/apply', ['job_id' => $j['id']])) ?>"><i class="bi bi-send"></i> Ứng tuyển</a>
                    <?php endif; ?>
                    <form method="post" action="<?= e(url('jobs/save')) ?>" class="ms-auto">
                        <?= csrf_field() ?>
                        <input type="hidden" name="job_id" value="<?= (int) $j['id'] ?>">
                        <button class="btn btn-danger-soft btn-sm" type="submit" title="Bỏ lưu"><i class="bi bi-bookmark-x"></i></button>
                    </form>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<?php require __DIR__ . '/_partials/layout_end.php'; ?>
