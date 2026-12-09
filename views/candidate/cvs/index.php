<?php
/**
 * View: candidate/cvs/index
 * Dữ liệu từ controller: $cvs, $tier, $limit, $canCreate
 */
$cvs       = $cvs ?? [];
$tier      = $tier ?? 'free';
$limit     = $limit ?? null;
$canCreate = !empty($canCreate);

$cdTitle    = 'CV của tôi';
$cdSubtitle = 'Quản lý các phiên bản CV, chọn CV chính và tạo CV mới cho từng vị trí ứng tuyển.';
$cdActions  = $canCreate
    ? '<a class="btn btn-primary" href="' . e(url('candidate/cvs/create')) . '"><i class="bi bi-plus-lg"></i> Tạo CV mới</a>'
    : '<a class="btn btn-primary" href="' . e(url('pricing')) . '"><i class="bi bi-gem"></i> Nâng cấp để tạo thêm</a>';

require __DIR__ . '/../_partials/layout_start.php';
?>

<?php if ($limit): ?>
    <div class="rc-card">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-2">
            <strong><?= e(cd_tier_label($tier)) ?>: <?= count($cvs) ?> / <?= (int) $limit ?> CV</strong>
            <?php if (!$canCreate): ?><span class="rc-badge rc-b-amber"><i class="bi bi-exclamation-circle"></i> Đã đạt giới hạn</span><?php endif; ?>
        </div>
        <div class="rc-bar"><i style="width:<?= min(100, (int) round(count($cvs) / max(1, (int) $limit) * 100)) ?>%"></i></div>
        <?php if (!$canCreate): ?>
            <p class="rc-hint mb-0 mt-2">Bạn đã tạo tối đa số CV của gói Free. <a href="<?= e(url('pricing')) ?>">Nâng cấp gói</a> để tạo không giới hạn và dùng mẫu CV cao cấp.</p>
        <?php endif; ?>
    </div>
<?php endif; ?>

<?php if (!$cvs): ?>
    <div class="rc-card">
        <div class="rc-empty">
            <i class="bi bi-file-earmark-plus"></i>
            Bạn chưa có CV nào. Hãy tạo CV đầu tiên — CV đầu tiên sẽ tự động là CV chính.
            <?php if ($canCreate): ?>
                <div class="mt-3"><a class="btn btn-primary" href="<?= e(url('candidate/cvs/create')) ?>"><i class="bi bi-plus-lg"></i> Tạo CV mới</a></div>
            <?php endif; ?>
        </div>
    </div>
<?php else: ?>
    <div class="cd-cvgrid">
        <?php foreach ($cvs as $cv): $isPrimary = !empty($cv['is_primary']); $comp = (int) ($cv['completeness'] ?? 0); ?>
            <article class="cd-cv <?= $isPrimary ? 'is-primary' : '' ?>">
                <div class="row1">
                    <?= cd_score_ring($cv['ats_score'] ?? null, 62) ?>
                    <div style="min-width:0">
                        <h3><a href="<?= e(url('candidate/cvs/show', ['id' => $cv['id']])) ?>"><?= e($cv['title']) ?></a></h3>
                        <div class="sub"><?= !empty($cv['target_title']) ? e($cv['target_title']) : 'Chưa nhập vị trí ứng tuyển' ?></div>
                    </div>
                </div>
                <div class="d-flex gap-2 flex-wrap">
                    <?php if ($isPrimary): ?><span class="rc-badge rc-b-violet"><i class="bi bi-star-fill"></i> CV chính</span><?php endif; ?>
                    <?php if (!empty($cv['template_name'])): ?><span class="rc-chip"><?= e($cv['template_name']) ?></span><?php endif; ?>
                    <span class="rc-chip"><?= e($cv['paper_size'] ?? 'A4') ?></span>
                </div>
                <div class="meter">
                    <small><span>Độ hoàn thiện</span><b><?= $comp ?>%</b></small>
                    <div class="rc-bar <?= $comp >= 80 ? 'is-green' : '' ?>"><i style="width:<?= $comp ?>%"></i></div>
                </div>
                <div class="sub"><i class="bi bi-clock-history"></i> Cập nhật <?= e(cd_ago($cv['updated_at'] ?? null)) ?></div>
                <div class="foot">
                    <a class="btn btn-soft btn-sm" href="<?= e(url('candidate/cvs/show', ['id' => $cv['id']])) ?>"><i class="bi bi-eye"></i> Xem</a>
                    <a class="btn btn-line btn-sm" href="<?= e(url('candidate/cvs/edit', ['id' => $cv['id']])) ?>"><i class="bi bi-pencil"></i> Sửa</a>
                    <?php if (!$isPrimary): ?>
                        <form method="post" action="<?= e(url('candidate/cvs/primary')) ?>">
                            <?= csrf_field() ?>
                            <input type="hidden" name="id" value="<?= (int) $cv['id'] ?>">
                            <button class="btn btn-line btn-sm" type="submit" title="Đặt làm CV chính"><i class="bi bi-star"></i></button>
                        </form>
                    <?php endif; ?>
                    <form method="post" action="<?= e(url('candidate/cvs/delete')) ?>" onsubmit="return confirm('Xoá CV này? Hành động không thể hoàn tác.');">
                        <?= csrf_field() ?>
                        <input type="hidden" name="id" value="<?= (int) $cv['id'] ?>">
                        <button class="btn btn-danger-soft btn-sm" type="submit" title="Xoá CV"><i class="bi bi-trash3"></i></button>
                    </form>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
    <p class="rc-hint">CV đã dùng để ứng tuyển sẽ không xoá được nhằm giữ nguyên lịch sử hồ sơ của bạn.</p>
<?php endif; ?>

<?php require __DIR__ . '/../_partials/layout_end.php'; ?>
