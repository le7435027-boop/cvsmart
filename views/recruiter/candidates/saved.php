<?php
/**
 * View: recruiter/candidates/saved
 * Dữ liệu từ controller: $candidates (id, full_name, avatar_url, headline, current_company, location, years_experience, availability, saved_at, note)
 */
$candidates = $candidates ?? [];

$rcSubtitle = 'Danh sách ứng viên bạn đã lưu kèm ghi chú riêng. Ghi chú chỉ mình bạn nhìn thấy.';
$rcActions  = '<a class="btn btn-primary" href="' . e(url('recruiter/candidates')) . '"><i class="bi bi-search"></i> Tìm thêm ứng viên</a>';

require dirname(__DIR__) . '/_partials/layout_start.php';
?>

<?php if (!$candidates): ?>
    <section class="rc-card rc-empty">
        <i class="bi bi-bookmark-heart"></i>
        Bạn chưa lưu ứng viên nào.<br>Mở hồ sơ một ứng viên và chọn “Lưu ứng viên” để theo dõi tại đây.<br>
        <a class="btn btn-primary btn-sm" style="margin-top:12px" href="<?= e(url('recruiter/candidates')) ?>">Tìm ứng viên</a>
    </section>
<?php else: ?>
    <div class="rc-muted" style="font-size:13px"><b style="color:var(--rc-ink)"><?= count($candidates) ?></b> ứng viên đã lưu</div>

    <?php foreach ($candidates as $c):
        [$avLabel, $avClass] = rc_availability($c['availability'] ?? null);
        $href = url('recruiter/candidates/show', ['id' => (int) $c['id']]);
        $cid  = (int) $c['id']; ?>
        <article class="rc-card" style="display:grid;grid-template-columns:auto minmax(0,1fr) minmax(260px,340px);gap:18px;align-items:start">
            <a href="<?= e($href) ?>"><?= rc_avatar($c, 56) ?></a>

            <div style="min-width:0">
                <div style="display:flex;gap:8px;align-items:center;flex-wrap:wrap">
                    <a href="<?= e($href) ?>" style="font-size:16px;font-weight:800;color:var(--rc-ink)"><?= e($c['full_name']) ?></a>
                    <span class="rc-badge <?= e($avClass) ?>"><?= e($avLabel) ?></span>
                </div>
                <div style="color:var(--rc-primary);font-weight:700;font-size:14px"><?= e($c['headline'] ?: 'Chưa cập nhật chức danh') ?></div>
                <div class="rc-muted" style="font-size:13px;margin-top:4px;display:flex;flex-wrap:wrap;gap:4px 14px">
                    <?php if (!empty($c['current_company'])): ?><span><i class="bi bi-building"></i> <?= e($c['current_company']) ?></span><?php endif; ?>
                    <?php if ($c['years_experience'] !== null): ?><span><i class="bi bi-clock-history"></i> <?= e(rc_num($c['years_experience'])) ?> năm</span><?php endif; ?>
                    <?php if (!empty($c['location'])): ?><span><i class="bi bi-geo-alt"></i> <?= e($c['location']) ?></span><?php endif; ?>
                    <span><i class="bi bi-bookmark"></i> Lưu ngày <?= e(rc_date($c['saved_at'])) ?></span>
                </div>
                <div style="margin-top:12px;display:flex;gap:8px;flex-wrap:wrap">
                    <a class="btn btn-soft btn-sm" href="<?= e($href) ?>"><i class="bi bi-eye"></i> Xem hồ sơ</a>
                    <form method="post" action="<?= e(url('recruiter/candidates/save')) ?>" onsubmit="return confirm('Bỏ lưu ứng viên này? Ghi chú đi kèm cũng sẽ bị xoá.');">
                        <?= csrf_field() ?>
                        <input type="hidden" name="candidate_id" value="<?= $cid ?>">
                        <button class="btn btn-danger-soft btn-sm" type="submit"><i class="bi bi-bookmark-x"></i> Bỏ lưu</button>
                    </form>
                </div>
            </div>

            <form method="post" action="<?= e(url('recruiter/candidates/note')) ?>">
                <?= csrf_field() ?>
                <input type="hidden" name="candidate_id" value="<?= $cid ?>">
                <label class="form-label" for="note-<?= $cid ?>"><i class="bi bi-sticky"></i> Ghi chú của bạn</label>
                <textarea class="form-control" id="note-<?= $cid ?>" name="note" rows="3" maxlength="255" placeholder="VD: Liên hệ lại sau Tết, phù hợp vị trí Tech Lead…"><?= e($c['note'] ?? '') ?></textarea>
                <button class="btn btn-line btn-sm" type="submit" style="margin-top:8px"><i class="bi bi-save"></i> Lưu ghi chú</button>
            </form>
        </article>
    <?php endforeach; ?>
<?php endif; ?>

<style>@media (max-width:860px){.rc article.rc-card[style*="grid-template-columns"]{grid-template-columns:auto minmax(0,1fr)!important}.rc article.rc-card>form{grid-column:1/-1}}</style>

<?php require dirname(__DIR__) . '/_partials/layout_end.php'; ?>
