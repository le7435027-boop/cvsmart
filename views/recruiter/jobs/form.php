<?php
/**
 * View: recruiter/jobs/form  (dùng cho cả recruiter/jobs/create và recruiter/jobs/edit)
 * Dữ liệu từ controller: $job (null khi tạo mới), $allSkills (nhóm theo category), $mustIds, $niceIds, $questions
 */
require_once dirname(__DIR__) . '/_partials/helpers.php';
$job       = $job ?? null;
$allSkills = $allSkills ?? [];
$isEdit    = !empty($job['id']);
$hasOld    = rc_has_old();

/** Giá trị field: ưu tiên dữ liệu người dùng vừa nhập (khi validate lỗi), sau đó đến dữ liệu tin. */
$val = function (string $key, $default = '') use ($job, $hasOld) {
    if ($hasOld) return old($key, $default);
    return $job[$key] ?? $default;
};
// Checkbox: khi có old thì chỉ cần kiểm tra có gửi lên hay không
$negotiable = $hasOld ? !empty($_SESSION['_old']['salary_negotiable']) : !empty($job['salary_negotiable']);
$hideSalary = $hasOld ? !empty($_SESSION['_old']['hide_salary'])       : ($job && isset($job['show_salary']) && !$job['show_salary']);

$mustSel = $hasOld ? array_map('intval', (array) ($_SESSION['_old']['must_skills'] ?? [])) : array_map('intval', $mustIds ?? []);
$niceSel = $hasOld ? array_map('intval', (array) ($_SESSION['_old']['nice_skills'] ?? [])) : array_map('intval', $niceIds ?? []);

$qList = $hasOld ? array_values((array) ($_SESSION['_old']['questions'] ?? [])) : array_values($questions ?? []);

$workMode = $val('work_mode', 'hybrid') ?: 'hybrid';
$priority = (string) $val('priority', '');
$deadline = $val('deadline', '');
if ($deadline) $deadline = date('Y-m-d', strtotime((string) $deadline)) ?: '';

$formAction = $isEdit ? url('recruiter/jobs/update') : url('recruiter/jobs/store');
$canPublish = (auth()['status'] ?? '') === 'active';

$rcSubtitle = $isEdit
    ? 'Cập nhật nội dung tin, bộ kỹ năng ATS và câu hỏi sàng lọc. Chỉ tiêu không được nhỏ hơn số người đã tuyển.'
    : 'Điền thông tin vị trí, mô tả công việc và bộ kỹ năng để hệ thống chấm điểm khớp (ATS) cho từng hồ sơ ứng tuyển.';
$rcActions  = '<a class="btn btn-line" href="' . e(url('recruiter/jobs')) . '"><i class="bi bi-arrow-left"></i> Quay lại danh sách</a>';

require dirname(__DIR__) . '/_partials/layout_start.php';
?>

<?php if (errors()): ?>
    <div class="rc-alert is-warn" role="alert">
        <i class="bi bi-exclamation-triangle"></i>
        <div><strong>Vui lòng kiểm tra lại <?= count(errors()) ?> mục:</strong>
            <ul style="margin:6px 0 0;padding-left:18px">
                <?php foreach (errors() as $msg): ?><li><?= e($msg) ?></li><?php endforeach; ?>
            </ul>
        </div>
    </div>
<?php endif; ?>

<?php if (!$canPublish && !$isEdit): ?>
    <div class="rc-alert is-info" role="status">
        <i class="bi bi-info-circle"></i>
        <div>Tài khoản của bạn chưa được duyệt nên nút <strong>Đăng tin</strong> sẽ lưu tin ở dạng nháp. Tin sẽ hiển thị công khai sau khi tài khoản được xác minh.</div>
    </div>
<?php endif; ?>

<form method="post" action="<?= e($formAction) ?>" id="job-form" novalidate class="rc-stack">
    <?= csrf_field() ?>
    <?php if ($isEdit): ?><input type="hidden" name="id" value="<?= (int) $job['id'] ?>"><?php endif; ?>

    <!-- 1. Thông tin vị trí -->
    <section class="rc-card">
        <h2><span><i class="bi bi-briefcase"></i> 1. Thông tin vị trí tuyển dụng</span><small>Trường có dấu * là bắt buộc</small></h2>
        <div class="row g-3">
            <div class="col-12">
                <label class="form-label" for="f-title">Chức danh công việc *</label>
                <input class="form-control <?= errors('title') ? 'is-invalid' : '' ?>" id="f-title" name="title" maxlength="255" required
                       value="<?= e($val('title')) ?>" placeholder="VD: Senior Java Backend Engineer">
                <?= rc_field_error('title') ?>
            </div>
            <div class="col-md-4">
                <label class="form-label" for="f-level">Cấp bậc</label>
                <input class="form-control <?= errors('level') ? 'is-invalid' : '' ?>" id="f-level" name="level" maxlength="50" list="level-list"
                       value="<?= e($val('level')) ?>" placeholder="VD: Senior">
                <datalist id="level-list"><?php foreach (['Intern', 'Fresher', 'Junior', 'Mid-level', 'Senior', 'Lead', 'Manager', 'Director'] as $lv): ?><option value="<?= e($lv) ?>"><?php endforeach; ?></datalist>
                <?= rc_field_error('level') ?>
            </div>
            <div class="col-md-4">
                <label class="form-label" for="f-dep">Phòng ban</label>
                <input class="form-control <?= errors('department') ? 'is-invalid' : '' ?>" id="f-dep" name="department" maxlength="255"
                       value="<?= e($val('department')) ?>" placeholder="VD: Core Platform">
                <?= rc_field_error('department') ?>
            </div>
            <div class="col-md-4">
                <label class="form-label" for="f-loc">Địa điểm làm việc</label>
                <input class="form-control <?= errors('location') ? 'is-invalid' : '' ?>" id="f-loc" name="location" maxlength="255"
                       value="<?= e($val('location')) ?>" placeholder="VD: TP. Hồ Chí Minh">
                <?= rc_field_error('location') ?>
            </div>
            <div class="col-12">
                <div class="form-label">Hình thức làm việc</div>
                <div class="rc-seg">
                    <?php foreach (['hybrid' => ['bi-arrow-left-right', 'Hybrid'], 'on_site' => ['bi-building', 'Tại văn phòng'], 'remote' => ['bi-house-door', 'Remote']] as $v => [$ic, $lb]): ?>
                        <label><input type="radio" name="work_mode" value="<?= $v ?>" <?= $workMode === $v ? 'checked' : '' ?>><span><i class="bi <?= $ic ?>"></i> <?= e($lb) ?></span></label>
                    <?php endforeach; ?>
                </div>
                <?= rc_field_error('work_mode') ?>
            </div>
            <div class="col-md-4">
                <label class="form-label" for="f-head">Chỉ tiêu tuyển *</label>
                <input class="form-control <?= errors('headcount') ? 'is-invalid' : '' ?>" id="f-head" type="number" min="<?= $isEdit ? max(1, (int) $job['hired_count']) : 1 ?>" name="headcount" required
                       value="<?= e($val('headcount', 1)) ?>">
                <?php if ($isEdit): ?><div class="rc-hint">Đã tuyển <?= (int) $job['hired_count'] ?> người.</div><?php endif; ?>
                <?= rc_field_error('headcount') ?>
            </div>
            <div class="col-md-4">
                <label class="form-label" for="f-prio">Mức ưu tiên</label>
                <select class="form-select" id="f-prio" name="priority">
                    <option value="" <?= $priority === '' ? 'selected' : '' ?>>Bình thường</option>
                    <option value="urgent" <?= $priority === 'urgent' ? 'selected' : '' ?>>Cần gấp</option>
                    <option value="strategic" <?= $priority === 'strategic' ? 'selected' : '' ?>>Chiến lược</option>
                </select>
                <?= rc_field_error('priority') ?>
            </div>
            <div class="col-md-4">
                <label class="form-label" for="f-dl">Hạn nộp hồ sơ</label>
                <input class="form-control <?= errors('deadline') ? 'is-invalid' : '' ?>" id="f-dl" type="date" name="deadline" value="<?= e($deadline) ?>">
                <?= rc_field_error('deadline') ?>
            </div>
        </div>

        <div style="margin-top:18px;padding:16px;border-radius:14px;background:var(--rc-bg);border:1px solid var(--rc-line)">
            <div class="form-label"><i class="bi bi-cash-coin"></i> Mức lương &amp; chế độ công khai <span class="rc-muted" style="font-weight:500">(đơn vị: triệu VNĐ / tháng)</span></div>
            <div class="row g-3 align-items-end">
                <div class="col-sm-4">
                    <label class="form-label" for="f-smin">Tối thiểu</label>
                    <input class="form-control <?= errors('salary_min') ? 'is-invalid' : '' ?>" id="f-smin" type="number" min="0" name="salary_min" value="<?= e($val('salary_min')) ?>" placeholder="VD: 38" data-salary>
                    <?= rc_field_error('salary_min') ?>
                </div>
                <div class="col-sm-4">
                    <label class="form-label" for="f-smax">Tối đa</label>
                    <input class="form-control <?= errors('salary_max') ? 'is-invalid' : '' ?>" id="f-smax" type="number" min="0" name="salary_max" value="<?= e($val('salary_max')) ?>" placeholder="VD: 55" data-salary>
                    <?= rc_field_error('salary_max') ?>
                </div>
                <div class="col-sm-4">
                    <div class="form-check"><input class="form-check-input" type="checkbox" id="f-neg" name="salary_negotiable" value="1" <?= $negotiable ? 'checked' : '' ?>><label class="form-check-label" for="f-neg">Thoả thuận theo năng lực</label></div>
                    <div class="form-check"><input class="form-check-input" type="checkbox" id="f-hide" name="hide_salary" value="1" <?= $hideSalary ? 'checked' : '' ?>><label class="form-check-label" for="f-hide">Ẩn mức lương (hiện "Hấp dẫn")</label></div>
                </div>
            </div>
        </div>
    </section>

    <!-- 2. JD -->
    <section class="rc-card">
        <h2><span><i class="bi bi-file-text"></i> 2. Mô tả công việc chi tiết</span></h2>
        <div class="row g-3">
            <div class="col-12">
                <label class="form-label" for="f-resp">Mô tả công việc (Responsibilities)</label>
                <textarea class="form-control" id="f-resp" name="responsibilities" rows="6" placeholder="Mỗi ý một dòng, bắt đầu bằng động từ hành động…"><?= e($val('responsibilities')) ?></textarea>
            </div>
            <div class="col-12">
                <label class="form-label" for="f-req">Yêu cầu chuyên môn (Requirements)</label>
                <textarea class="form-control" id="f-req" name="requirements" rows="6" placeholder="Số năm kinh nghiệm, công nghệ, học vấn…"><?= e($val('requirements')) ?></textarea>
            </div>
            <div class="col-12">
                <label class="form-label" for="f-ben">Quyền lợi &amp; đãi ngộ (Benefits)</label>
                <textarea class="form-control" id="f-ben" name="benefits" rows="5" placeholder="Lương thưởng, bảo hiểm, đào tạo, môi trường làm việc…"><?= e($val('benefits')) ?></textarea>
            </div>
        </div>
    </section>

    <!-- 3. Kỹ năng ATS -->
    <section class="rc-card">
        <h2><span><i class="bi bi-funnel"></i> 3. Bộ kỹ năng chấm điểm ATS</span><small>Bắt buộc chiếm 70% điểm · Cộng điểm chiếm 30%</small></h2>
        <?php if (!$allSkills): ?>
            <div class="rc-empty"><i class="bi bi-tags"></i>Chưa có danh mục kỹ năng. Vui lòng liên hệ quản trị viên.</div>
        <?php else: ?>
            <div style="display:flex;gap:12px;align-items:center;flex-wrap:wrap;margin-bottom:12px">
                <input type="search" class="form-control" id="skill-search" style="max-width:320px" placeholder="Tìm kỹ năng…" aria-label="Tìm kỹ năng">
                <span class="rc-muted" style="font-size:13px">Đã chọn: <b id="cnt-must" style="color:var(--rc-primary)">0</b> bắt buộc · <b id="cnt-nice" style="color:var(--rc-green)">0</b> cộng điểm</span>
            </div>
            <div id="skill-groups" style="display:grid;grid-template-columns:repeat(auto-fill,minmax(300px,1fr));gap:16px 28px">
                <?php foreach ($allSkills as $category => $list): ?>
                    <div class="skill-group">
                        <div style="font-size:12px;font-weight:800;text-transform:uppercase;letter-spacing:.05em;color:var(--rc-muted);margin-bottom:4px"><?= e($category) ?></div>
                        <?php foreach ($list as $s): $sid = (int) $s['id']; ?>
                            <div class="rc-skillrow" data-name="<?= e(mb_strtolower($s['name'])) ?>">
                                <span style="font-weight:600"><?= e($s['name']) ?></span>
                                <label title="Kỹ năng bắt buộc"><input type="checkbox" name="must_skills[]" value="<?= $sid ?>" data-kind="must" <?= in_array($sid, $mustSel, true) ? 'checked' : '' ?>><span>Bắt buộc</span></label>
                                <label title="Kỹ năng cộng điểm"><input type="checkbox" name="nice_skills[]" value="<?= $sid ?>" data-kind="nice" <?= in_array($sid, $niceSel, true) && !in_array($sid, $mustSel, true) ? 'checked' : '' ?>><span>Cộng điểm</span></label>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endforeach; ?>
            </div>
            <div class="rc-hint">Một kỹ năng chỉ thuộc một nhóm. Nếu không chọn kỹ năng nào, hồ sơ ứng tuyển sẽ chưa có điểm ATS.</div>
        <?php endif; ?>
    </section>

    <!-- 4. Câu hỏi sàng lọc -->
    <section class="rc-card">
        <h2><span><i class="bi bi-question-diamond"></i> 4. Câu hỏi sàng lọc (Knockout)</span>
            <button type="button" class="btn btn-soft btn-sm" id="add-q"><i class="bi bi-plus-lg"></i> Thêm câu hỏi</button></h2>
        <p class="rc-muted" style="font-size:13px;margin-top:-6px">Ứng viên trả lời khi nộp hồ sơ. Dòng để trống sẽ bị bỏ qua khi lưu.</p>
        <div id="q-list">
            <?php foreach ($qList as $i => $q): ?>
                <div class="rc-q" data-q>
                    <input class="form-control" name="questions[<?= (int) $i ?>][question]" maxlength="255" value="<?= e($q['question'] ?? '') ?>" placeholder="VD: Bạn có sẵn sàng làm việc Hybrid tại TP.HCM?" aria-label="Nội dung câu hỏi">
                    <select class="form-select" name="questions[<?= (int) $i ?>][answer_type]" aria-label="Loại câu trả lời">
                        <option value="yes_no" <?= ($q['answer_type'] ?? 'yes_no') === 'yes_no' ? 'selected' : '' ?>>Có / Không</option>
                        <option value="multiple_choice" <?= ($q['answer_type'] ?? '') === 'multiple_choice' ? 'selected' : '' ?>>Lựa chọn</option>
                    </select>
                    <label class="form-check" style="margin:0;white-space:nowrap">
                        <input type="hidden" name="questions[<?= (int) $i ?>][is_required]" value="0">
                        <input class="form-check-input" type="checkbox" name="questions[<?= (int) $i ?>][is_required]" value="1" <?= !isset($q['is_required']) || !empty($q['is_required']) ? 'checked' : '' ?>>
                        <span class="form-check-label">Bắt buộc</span>
                    </label>
                    <button type="button" class="btn btn-danger-soft btn-sm" data-remove-q title="Xoá câu hỏi"><i class="bi bi-trash3"></i></button>
                </div>
            <?php endforeach; ?>
        </div>
        <div class="rc-empty" id="q-empty" style="padding:18px;<?= $qList ? 'display:none' : '' ?>">Chưa có câu hỏi sàng lọc nào.</div>
    </section>

    <!-- Thanh hành động -->
    <div class="rc-sticky-bar">
        <span class="rc-muted" style="font-size:13px"><i class="bi bi-shield-check"></i> <?= $isEdit ? 'Thay đổi áp dụng ngay sau khi lưu.' : 'Bạn có thể lưu nháp và hoàn thiện sau.' ?></span>
        <div style="display:flex;gap:8px;flex-wrap:wrap">
            <a class="btn btn-line" href="<?= e(url('recruiter/jobs')) ?>">Huỷ</a>
            <?php if ($isEdit): ?>
                <button type="submit" class="btn btn-primary"><i class="bi bi-check2-circle"></i> Lưu thay đổi</button>
            <?php else: ?>
                <button type="submit" name="status" value="draft" class="btn btn-soft"><i class="bi bi-save"></i> Lưu bản nháp</button>
                <button type="submit" name="status" value="open" class="btn btn-primary"><i class="bi bi-rocket-takeoff"></i> Đăng tin</button>
            <?php endif; ?>
        </div>
    </div>
</form>

<script>
(function () {
    var form = document.getElementById('job-form');
    if (!form) return;

    // --- Kỹ năng: loại trừ lẫn nhau, đếm, tìm kiếm ---
    function countSkills() {
        var m = form.querySelectorAll('input[data-kind="must"]:checked').length;
        var n = form.querySelectorAll('input[data-kind="nice"]:checked').length;
        var cm = document.getElementById('cnt-must'), cn = document.getElementById('cnt-nice');
        if (cm) cm.textContent = m;
        if (cn) cn.textContent = n;
    }
    form.addEventListener('change', function (e) {
        var t = e.target;
        if (!t.matches || !t.matches('input[data-kind]')) return;
        if (t.checked) {
            var row = t.closest('.rc-skillrow');
            var other = row.querySelector('input[data-kind="' + (t.dataset.kind === 'must' ? 'nice' : 'must') + '"]');
            if (other) other.checked = false;
        }
        countSkills();
    });
    countSkills();

    var search = document.getElementById('skill-search');
    if (search) search.addEventListener('input', function () {
        var q = search.value.trim().toLowerCase();
        form.querySelectorAll('.rc-skillrow').forEach(function (r) {
            r.style.display = !q || r.dataset.name.indexOf(q) !== -1 ? '' : 'none';
        });
        form.querySelectorAll('.skill-group').forEach(function (g) {
            var any = Array.prototype.some.call(g.querySelectorAll('.rc-skillrow'), function (r) { return r.style.display !== 'none'; });
            g.style.display = any ? '' : 'none';
        });
    });

    // --- Câu hỏi sàng lọc: thêm / xoá dòng ---
    var list = document.getElementById('q-list'), empty = document.getElementById('q-empty');
    var next = list.querySelectorAll('[data-q]').length + 100;   // chỉ số duy nhất, không trùng dòng có sẵn
    function syncEmpty() { empty.style.display = list.querySelector('[data-q]') ? 'none' : ''; }
    document.getElementById('add-q').addEventListener('click', function () {
        var i = next++;
        var div = document.createElement('div');
        div.className = 'rc-q'; div.setAttribute('data-q', '');
        div.innerHTML =
            '<input class="form-control" name="questions[' + i + '][question]" maxlength="255" placeholder="Nhập câu hỏi sàng lọc…" aria-label="Nội dung câu hỏi">' +
            '<select class="form-select" name="questions[' + i + '][answer_type]" aria-label="Loại câu trả lời"><option value="yes_no">Có / Không</option><option value="multiple_choice">Lựa chọn</option></select>' +
            '<label class="form-check" style="margin:0;white-space:nowrap"><input type="hidden" name="questions[' + i + '][is_required]" value="0">' +
            '<input class="form-check-input" type="checkbox" name="questions[' + i + '][is_required]" value="1" checked> <span class="form-check-label">Bắt buộc</span></label>' +
            '<button type="button" class="btn btn-danger-soft btn-sm" data-remove-q title="Xoá câu hỏi"><i class="bi bi-trash3"></i></button>';
        list.appendChild(div); syncEmpty();
        div.querySelector('input').focus();
    });
    list.addEventListener('click', function (e) {
        var b = e.target.closest('[data-remove-q]');
        if (b) { b.closest('[data-q]').remove(); syncEmpty(); }
    });

    // --- Lương: kiểm tra nhanh phía client (server vẫn kiểm tra lại) ---
    var smin = document.getElementById('f-smin'), smax = document.getElementById('f-smax');
    function checkSalary() {
        var a = parseInt(smin.value, 10), b = parseInt(smax.value, 10);
        smax.setCustomValidity(!isNaN(a) && !isNaN(b) && b < a ? 'Lương tối đa phải lớn hơn hoặc bằng lương tối thiểu.' : '');
    }
    smin.addEventListener('input', checkSalary); smax.addEventListener('input', checkSalary);
    form.addEventListener('submit', function (e) {
        checkSalary();
        if (!form.checkValidity()) { e.preventDefault(); form.reportValidity(); }
    });
})();
</script>

<?php require dirname(__DIR__) . '/_partials/layout_end.php'; ?>
