<?php
/**
 * View: candidate/cvs/show
 * Dữ liệu từ controller: $cv (kèm experiences[bullets], educations, skills, template)
 */
$cv = $cv ?? [];

$font = trim(preg_replace('/[^A-Za-z0-9 \-]/', '', (string) ($cv['font'] ?? '')));
$font = $font !== '' ? $font : 'Plus Jakarta Sans';
$lh   = max(1.0, min(2.0, (float) ($cv['line_spacing'] ?? 1.15)));
$twoCol = ($cv['column_layout'] ?? '') === '2_column';
$isLetter = ($cv['paper_size'] ?? 'A4') === 'Letter';

$skillsByCat = [];
foreach (($cv['skills'] ?? []) as $s) {
    $skillsByCat[$s['category']][] = $s['name'];
}

$cdTitle    = $cv['title'] ?? 'CV';
$cdSubtitle = !empty($cv['target_title']) ? 'Vị trí ứng tuyển: ' . $cv['target_title'] : 'Xem trước CV của bạn.';
$cdActions  = '<a class="btn btn-primary" href="' . e(url('candidate/cvs/edit', ['id' => $cv['id']])) . '"><i class="bi bi-pencil"></i> Sửa CV</a>'
            . '<button type="button" class="btn btn-line" onclick="window.print()"><i class="bi bi-printer"></i> In / Lưu PDF</button>'
            . '<a class="btn btn-line" href="' . e(url('candidate/cvs')) . '"><i class="bi bi-arrow-left"></i> Danh sách</a>';

require __DIR__ . '/../_partials/layout_start.php';

// Khối "kinh nghiệm", "học vấn", "kỹ năng" dùng lại cho cả 1 cột và 2 cột
$renderExp = function () use ($cv) {
    foreach (($cv['experiences'] ?? []) as $x) {
        $from = cd_my($x['start_date'] ?? null);
        $to   = !empty($x['end_date']) ? cd_my($x['end_date']) : 'Hiện tại';
        echo '<div class="ex"><div class="h"><div>' . e($x['company_name']) . '</div><span>' . e($from) . ' – ' . e($to) . '</span></div>';
        echo '<div class="p">' . e($x['position']) . (!empty($x['location']) ? ' · ' . e($x['location']) : '') . '</div>';
        if (!empty($x['bullets'])) {
            echo '<ul>';
            foreach ($x['bullets'] as $b) echo '<li>' . e($b['content']) . '</li>';
            echo '</ul>';
        }
        echo '</div>';
    }
};
$renderEdu = function () use ($cv) {
    foreach (($cv['educations'] ?? []) as $d) {
        $yrs = trim(($d['start_year'] ?? '') . (!empty($d['end_year']) ? ' – ' . $d['end_year'] : ''), ' –');
        echo '<div class="ex"><div class="h"><div>' . e($d['school']) . '</div><span>' . e($yrs) . '</span></div>';
        if (!empty($d['degree'])) echo '<div class="p">' . e($d['degree']) . '</div>';
        echo '</div>';
    }
};
$renderSkills = function () use ($skillsByCat) {
    foreach ($skillsByCat as $cat => $names) {
        echo '<div class="mb-2"><div style="font-size:11px;color:#777;font-weight:700;margin-bottom:3px">' . e($cat) . '</div><div class="sk">';
        foreach ($names as $n) echo '<b>' . e($n) . '</b>';
        echo '</div></div>';
    }
};
?>
<style>
@media print{
  body *{visibility:hidden}
  #cdPaper,#cdPaper *{visibility:visible}
  #cdPaper{position:absolute;left:0;top:0;width:100%;box-shadow:none;border:0}
}
</style>

<div class="rc-grid-2" style="grid-template-columns:minmax(0,1.7fr) minmax(0,1fr)">
    <div class="cd-paper <?= $twoCol ? 'is-2col' : '' ?> <?= $isLetter ? 'is-letter' : '' ?>" id="cdPaper" style="font-family:'<?= e($font) ?>',system-ui,sans-serif;--lh:<?= e((string) $lh) ?>">
        <h3 class="nm"><?= e($cv['full_name'] ?: 'Họ và tên') ?></h3>
        <?php if (!empty($cv['target_title'])): ?><div class="tt"><?= e($cv['target_title']) ?></div><?php endif; ?>
        <div class="ct"><?= e(implode('  •  ', array_filter([$cv['email'] ?? '', $cv['phone'] ?? '']))) ?></div>

        <?php if ($twoCol): ?>
            <div class="cols">
                <div>
                    <?php if (!empty($cv['summary'])): ?><h5>Tóm tắt</h5><div><?= nl2br(e($cv['summary'])) ?></div><?php endif; ?>
                    <?php if (!empty($cv['experiences'])): ?><h5>Kinh nghiệm làm việc</h5><?php $renderExp(); ?><?php endif; ?>
                </div>
                <aside>
                    <?php if (!empty($cv['skills'])): ?><h5 style="margin-top:0">Kỹ năng</h5><?php $renderSkills(); ?><?php endif; ?>
                    <?php if (!empty($cv['educations'])): ?><h5>Học vấn</h5><?php $renderEdu(); ?><?php endif; ?>
                </aside>
            </div>
        <?php else: ?>
            <?php if (!empty($cv['summary'])): ?><h5>Tóm tắt chuyên môn</h5><div><?= nl2br(e($cv['summary'])) ?></div><?php endif; ?>
            <?php if (!empty($cv['experiences'])): ?><h5>Kinh nghiệm làm việc</h5><?php $renderExp(); ?><?php endif; ?>
            <?php if (!empty($cv['educations'])): ?><h5>Học vấn</h5><?php $renderEdu(); ?><?php endif; ?>
            <?php if (!empty($cv['skills'])): ?><h5>Kỹ năng</h5><?php $renderSkills(); ?><?php endif; ?>
        <?php endif; ?>

        <?php if (empty($cv['summary']) && empty($cv['experiences']) && empty($cv['educations']) && empty($cv['skills'])): ?>
            <p class="empty mt-4">CV này chưa có nội dung. Bấm "Sửa CV" để bổ sung.</p>
        <?php endif; ?>
    </div>

    <div class="rc-stack">
        <section class="rc-card">
            <h2>Điểm &amp; độ hoàn thiện</h2>
            <div class="d-flex gap-3 align-items-center mb-3">
                <?= cd_score_ring($cv['ats_score'] ?? null, 84) ?>
                <div>
                    <div style="font-weight:800">Điểm ATS</div>
                    <div class="rc-muted" style="font-size:13px"><?= ($cv['ats_score'] ?? null) !== null ? 'Tính theo độ khớp kỹ năng với tin ứng tuyển.' : 'Điểm sẽ có khi bạn ứng tuyển.' ?></div>
                </div>
            </div>
            <?php $comp = (int) ($cv['completeness'] ?? 0); ?>
            <div class="d-flex justify-content-between" style="font-size:13px;font-weight:700"><span>Độ hoàn thiện</span><span><?= $comp ?>%</span></div>
            <div class="rc-bar mt-1 <?= $comp >= 80 ? 'is-green' : '' ?>"><i style="width:<?= $comp ?>%"></i></div>
            <?php if ($comp < 100): ?><p class="rc-hint mt-2 mb-0">Đầy đủ liên hệ, tóm tắt (≥ 30 ký tự), kinh nghiệm, học vấn và ≥ 3 kỹ năng để đạt 100%.</p><?php endif; ?>
        </section>

        <section class="rc-card">
            <h2>Thông tin CV</h2>
            <dl class="rc-kv">
                <dt>Trạng thái</dt><dd><?= !empty($cv['is_primary']) ? '<span class="rc-badge rc-b-violet"><i class="bi bi-star-fill"></i> CV chính</span>' : 'CV phụ' ?></dd>
                <dt>Mẫu CV</dt><dd><?= e($cv['template_name'] ?? 'Mặc định') ?></dd>
                <dt>Bố cục</dt><dd><?= $twoCol ? '2 cột' : '1 cột' ?></dd>
                <dt>Phông chữ</dt><dd><?= e($font) ?></dd>
                <dt>Giãn dòng</dt><dd><?= e(rc_num($lh)) ?></dd>
                <dt>Khổ giấy</dt><dd><?= e($cv['paper_size'] ?? 'A4') ?></dd>
                <dt>Cập nhật</dt><dd><?= e(rc_date($cv['updated_at'] ?? null, 'd/m/Y H:i')) ?></dd>
            </dl>
        </section>

        <section class="rc-card">
            <h2>Thao tác</h2>
            <div class="rc-actions" style="min-width:0">
                <a class="btn btn-primary" href="<?= e(url('candidate/cvs/edit', ['id' => $cv['id']])) ?>"><i class="bi bi-pencil"></i> Sửa CV</a>
                <?php if (empty($cv['is_primary'])): ?>
                    <form method="post" action="<?= e(url('candidate/cvs/primary')) ?>">
                        <?= csrf_field() ?><input type="hidden" name="id" value="<?= (int) $cv['id'] ?>">
                        <button class="btn btn-soft" type="submit"><i class="bi bi-star"></i> Đặt làm CV chính</button>
                    </form>
                <?php endif; ?>
                <form method="post" action="<?= e(url('candidate/cvs/delete')) ?>" onsubmit="return confirm('Xoá CV này? Hành động không thể hoàn tác.');">
                    <?= csrf_field() ?><input type="hidden" name="id" value="<?= (int) $cv['id'] ?>">
                    <button class="btn btn-danger-soft" type="submit"><i class="bi bi-trash3"></i> Xoá CV</button>
                </form>
            </div>
        </section>
    </div>
</div>

<?php require __DIR__ . '/../_partials/layout_end.php'; ?>
