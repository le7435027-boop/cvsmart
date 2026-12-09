<?php
require_once __DIR__ . '/../_partials/helpers.php'; // nạp helper trước khi view gọi cd_*/rc_*
/**
 * View: candidate/cover-letters/form  (dùng cho cover-letters/create và cover-letters/edit)
 * Dữ liệu từ controller: $letter (null khi tạo mới), $job (tin tuyển dụng gắn kèm hoặc null)
 * Form tạo → POST candidate/cover-letters/store ; form sửa → POST candidate/cover-letters/update + hidden id.
 */
$letter = $letter ?? null;
$job    = $job ?? null;
$isEdit = !empty($letter);

$hasOld   = rc_has_old();
$fTitle   = $hasOld ? old('title', '')   : ($letter['title'] ?? ($job ? 'Thư ứng tuyển ' . $job['title'] : ''));
$fContent = $hasOld ? old('content', '') : ($letter['content'] ?? '');
$fJobId   = $hasOld ? old('job_id', '')  : ($letter['job_id'] ?? ($job['id'] ?? ''));

$senderName = auth()['full_name'] ?? '';

$cdTitle    = $isEdit ? 'Sửa thư xin việc' : 'Viết thư xin việc';
$cdSubtitle = 'Mở đầu ngắn gọn, nêu rõ điểm phù hợp với vị trí và kết thúc bằng lời đề nghị trao đổi.';
$cdActions  = '<a class="btn btn-line" href="' . e(url('candidate/cover-letters')) . '"><i class="bi bi-arrow-left"></i> Danh sách thư</a>';

require __DIR__ . '/../_partials/layout_start.php';
?>

<div class="rc-grid-2">
    <form method="post" action="<?= e(url($isEdit ? 'candidate/cover-letters/update' : 'candidate/cover-letters/store')) ?>" class="rc-stack" novalidate>
        <?= csrf_field() ?>
        <?php if ($isEdit): ?><input type="hidden" name="id" value="<?= (int) $letter['id'] ?>"><?php endif; ?>
        <?php if ($fJobId !== '' && $fJobId !== null): ?><input type="hidden" name="job_id" value="<?= (int) $fJobId ?>"><?php endif; ?>

        <section class="cd-sec">
            <h2><span class="n"><i class="bi bi-envelope-paper"></i></span> Nội dung thư</h2>
            <p class="d">Tiêu đề chỉ để bạn dễ tìm lại, nhà tuyển dụng không nhìn thấy.</p>
            <div class="mb-3">
                <label class="form-label" for="f_title">Tiêu đề <span class="text-danger">*</span></label>
                <input class="form-control<?= errors('title') ? ' is-invalid' : '' ?>" id="f_title" name="title" value="<?= e((string) $fTitle) ?>" maxlength="255" required>
                <?= rc_field_error('title') ?>
            </div>
            <div class="mb-1">
                <div class="d-flex justify-content-between align-items-center mb-1">
                    <label class="form-label mb-0" for="f_content">Nội dung <span class="text-danger">*</span></label>
                    <button type="button" class="btn btn-soft btn-sm" id="btnSample"><i class="bi bi-magic"></i> Chèn khung gợi ý</button>
                </div>
                <textarea class="form-control<?= errors('content') ? ' is-invalid' : '' ?>" id="f_content" name="content" rows="16" maxlength="10000" required><?= e((string) $fContent) ?></textarea>
                <?= rc_field_error('content') ?>
                <?= rc_field_error('job_id') ?>
                <div class="rc-hint text-end"><span id="cnt">0</span> / 10000 ký tự</div>
            </div>
        </section>

        <div class="rc-sticky-bar">
            <span class="rc-muted" style="font-size:13px"><i class="bi bi-info-circle"></i> Thư được lưu trong tài khoản của bạn để dùng lại.</span>
            <div class="d-flex gap-2">
                <a class="btn btn-line" href="<?= e(url('candidate/cover-letters')) ?>">Huỷ</a>
                <button class="btn btn-primary" type="submit"><i class="bi bi-check2-circle"></i> <?= $isEdit ? 'Lưu thay đổi' : 'Lưu thư' ?></button>
            </div>
        </div>
    </form>

    <aside class="rc-stack">
        <?php if ($job): ?>
            <section class="rc-card">
                <h2>Gắn với tin tuyển dụng</h2>
                <div style="font-weight:800"><?= e($job['title']) ?></div>
                <div class="rc-muted mb-2" style="font-size:13px"><?= e($job['company_name'] ?? '') ?><?= !empty($job['location']) ? ' · ' . e($job['location']) : '' ?></div>
                <a class="btn btn-line btn-sm" href="<?= e(url('jobs/show', ['id' => $job['id']])) ?>" target="_blank" rel="noopener"><i class="bi bi-box-arrow-up-right"></i> Xem tin</a>
                <?php if (cd_job_open($job)): ?>
                    <a class="btn btn-soft btn-sm" href="<?= e(url('candidate/apply', ['job_id' => $job['id']])) ?>"><i class="bi bi-send"></i> Ứng tuyển</a>
                <?php endif; ?>
            </section>
        <?php endif; ?>
        <section class="rc-card">
            <h2>Gợi ý viết thư</h2>
            <ul class="cd-steps">
                <li><i class="bi bi-1-circle"></i><span><b>Mở đầu:</b> nêu vị trí ứng tuyển và lý do bạn quan tâm đến công ty.</span></li>
                <li><i class="bi bi-2-circle"></i><span><b>Thân thư:</b> 2–3 thành tích có số liệu liên quan trực tiếp tới yêu cầu công việc.</span></li>
                <li><i class="bi bi-3-circle"></i><span><b>Kết thư:</b> bày tỏ mong muốn được phỏng vấn và cảm ơn.</span></li>
                <li><i class="bi bi-clock"></i><span>Giữ trong khoảng 200–300 từ.</span></li>
            </ul>
        </section>
    </aside>
</div>

<script>
(function () {
    var ta = document.getElementById('f_content'), cnt = document.getElementById('cnt');
    function upd() { cnt.textContent = ta.value.length; }
    ta.addEventListener('input', upd); upd();

    var company = <?= json_encode($job['company_name'] ?? 'Quý công ty', JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP) ?>;
    var position = <?= json_encode($job['title'] ?? '[Vị trí ứng tuyển]', JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP) ?>;
    var me = <?= json_encode($senderName, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP) ?>;
    document.getElementById('btnSample').addEventListener('click', function () {
        if (ta.value.trim() && !confirm('Thay nội dung hiện tại bằng khung gợi ý?')) return;
        ta.value = 'Kính gửi Bộ phận Tuyển dụng ' + company + ',\n\n'
            + 'Tôi viết thư này để ứng tuyển vị trí ' + position + '. Tôi đặc biệt quan tâm đến ' + company + ' vì [lý do cụ thể].\n\n'
            + 'Với [số] năm kinh nghiệm về [lĩnh vực/công nghệ], tôi đã:\n'
            + '- [Thành tích 1 có số liệu]\n- [Thành tích 2 có số liệu]\n- [Thành tích 3 liên quan trực tiếp tới yêu cầu công việc]\n\n'
            + 'Tôi tin kinh nghiệm này sẽ đóng góp tốt cho đội ngũ của ' + company + '. Rất mong có cơ hội trao đổi thêm với Quý công ty.\n\n'
            + 'Trân trọng,\n' + me;
        upd(); ta.focus();
    });
})();
</script>

<?php require __DIR__ . '/../_partials/layout_end.php'; ?>
