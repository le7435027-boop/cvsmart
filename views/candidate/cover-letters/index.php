<?php
/**
 * View: candidate/cover-letters/index
 * Dữ liệu từ controller: $letters (title, content, job_title, company_name, created_at)
 */
$letters = $letters ?? [];

$cdTitle    = 'Thư xin việc';
$cdSubtitle = 'Soạn sẵn thư xin việc để dùng lại cho từng vị trí ứng tuyển.';
$cdActions  = '<a class="btn btn-primary" href="' . e(url('candidate/cover-letters/create')) . '"><i class="bi bi-plus-lg"></i> Viết thư mới</a>';

require __DIR__ . '/../_partials/layout_start.php';
?>

<?php if (!$letters): ?>
    <div class="rc-card">
        <div class="rc-empty">
            <i class="bi bi-envelope-paper"></i>
            Bạn chưa có thư xin việc nào. Một thư ngắn, đúng trọng tâm giúp hồ sơ nổi bật hơn.
            <div class="mt-3"><a class="btn btn-primary" href="<?= e(url('candidate/cover-letters/create')) ?>"><i class="bi bi-plus-lg"></i> Viết thư mới</a></div>
        </div>
    </div>
<?php else: ?>
    <div class="cd-jobs">
        <?php foreach ($letters as $l): ?>
            <article class="cd-letter">
                <div>
                    <h3><a href="<?= e(url('candidate/cover-letters/edit', ['id' => $l['id']])) ?>"><?= e($l['title']) ?></a></h3>
                    <div class="rc-muted" style="font-size:12px;margin-top:3px">
                        <?php if (!empty($l['job_title'])): ?>
                            <i class="bi bi-briefcase"></i> <?= e($l['job_title']) ?><?= !empty($l['company_name']) ? ' · ' . e($l['company_name']) : '' ?>
                        <?php else: ?>
                            <i class="bi bi-envelope"></i> Thư dùng chung
                        <?php endif; ?>
                    </div>
                </div>
                <p><?= e(cd_excerpt($l['content'] ?? '', 190)) ?></p>
                <div class="foot">
                    <span class="rc-muted" style="font-size:12px;margin-right:auto"><i class="bi bi-clock-history"></i> <?= e(cd_ago($l['created_at'] ?? null)) ?></span>
                    <a class="btn btn-line btn-sm" href="<?= e(url('candidate/cover-letters/edit', ['id' => $l['id']])) ?>"><i class="bi bi-pencil"></i> Sửa</a>
                    <form method="post" action="<?= e(url('candidate/cover-letters/delete')) ?>" onsubmit="return confirm('Xoá thư xin việc này?');">
                        <?= csrf_field() ?>
                        <input type="hidden" name="id" value="<?= (int) $l['id'] ?>">
                        <button class="btn btn-danger-soft btn-sm" type="submit" title="Xoá"><i class="bi bi-trash3"></i></button>
                    </form>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<?php require __DIR__ . '/../_partials/layout_end.php'; ?>
