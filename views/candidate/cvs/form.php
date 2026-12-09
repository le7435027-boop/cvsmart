<?php
require_once __DIR__ . '/../_partials/helpers.php'; // nạp helper trước khi view gọi cd_*/rc_*
/**
 * View: candidate/cvs/form  (dùng cho candidate/cvs/create và candidate/cvs/edit)
 * Dữ liệu từ controller: $cv (null khi tạo mới), $templates, $allSkills, $cvSkillIds, $defaults, $tier
 * Form tạo → POST candidate/cvs/store ; form sửa → POST candidate/cvs/update + hidden id (theo quy ước README).
 */
$cv         = $cv ?? null;
$templates  = $templates ?? [];
$allSkills  = $allSkills ?? [];
$cvSkillIds = $cvSkillIds ?? [];
$defaults   = $defaults ?? [];
$tier       = $tier ?? 'free';
$isEdit     = !empty($cv);

$hasOld = rc_has_old();
$val = function (string $key, $fromCv, $fallback = '') use ($hasOld, $isEdit) {
    if ($hasOld) return old($key, '');
    return $isEdit ? ($fromCv ?? $fallback) : $fallback;
};

$fTitle   = $val('title',        $cv['title'] ?? '');
$fTarget  = $val('target_title', $cv['target_title'] ?? '');
$fName    = $val('full_name',    $cv['full_name'] ?? '',  $defaults['full_name'] ?? '');
$fEmail   = $val('email',        $cv['email'] ?? '',      $defaults['email'] ?? '');
$fPhone   = $val('phone',        $cv['phone'] ?? '',      $defaults['phone'] ?? '');
$fSummary = $val('summary',      $cv['summary'] ?? '');
$fTpl     = (string) $val('template_id', $cv['template_id'] ?? '');
$fFont    = $val('font',         $cv['font'] ?? 'Plus Jakarta Sans', 'Plus Jakarta Sans');
$fLine    = (string) $val('line_spacing', $cv['line_spacing'] ?? 1.15, 1.15);
$fPaper   = $val('paper_size',   $cv['paper_size'] ?? 'A4', 'A4');

// Kinh nghiệm / học vấn (dữ liệu cũ khi form lỗi, hoặc từ CSDL, hoặc 1 dòng trống)
$expRows = [];
if ($hasOld) {
    foreach ((array) old('experiences', []) as $x) {
        if (!is_array($x)) continue;
        $b = $x['bullets'] ?? '';
        $expRows[] = [
            'company_name' => $x['company_name'] ?? '', 'position' => $x['position'] ?? '', 'location' => $x['location'] ?? '',
            'start_date' => $x['start_date'] ?? '', 'end_date' => $x['end_date'] ?? '',
            'bullets' => is_array($b) ? implode("\n", $b) : (string) $b,
        ];
    }
} elseif ($isEdit) {
    foreach (($cv['experiences'] ?? []) as $x) {
        $expRows[] = [
            'company_name' => $x['company_name'], 'position' => $x['position'], 'location' => $x['location'] ?? '',
            'start_date' => $x['start_date'] ?? '', 'end_date' => $x['end_date'] ?? '',
            'bullets' => implode("\n", array_column($x['bullets'] ?? [], 'content')),
        ];
    }
}
if (!$expRows) $expRows[] = ['company_name' => '', 'position' => '', 'location' => '', 'start_date' => '', 'end_date' => '', 'bullets' => ''];

$eduRows = [];
if ($hasOld) {
    foreach ((array) old('educations', []) as $d) {
        if (is_array($d)) $eduRows[] = ['school' => $d['school'] ?? '', 'degree' => $d['degree'] ?? '', 'start_year' => $d['start_year'] ?? '', 'end_year' => $d['end_year'] ?? ''];
    }
} elseif ($isEdit) {
    foreach (($cv['educations'] ?? []) as $d) {
        $eduRows[] = ['school' => $d['school'], 'degree' => $d['degree'] ?? '', 'start_year' => $d['start_year'] ?? '', 'end_year' => $d['end_year'] ?? ''];
    }
}
if (!$eduRows) $eduRows[] = ['school' => '', 'degree' => '', 'start_year' => '', 'end_year' => ''];

$pickedSkills = $hasOld ? array_map('intval', (array) old('skills', [])) : array_map('intval', $cvSkillIds);
$fonts = ['Plus Jakarta Sans', 'Arial', 'Georgia', 'Times New Roman'];

$cdTitle    = $isEdit ? 'Sửa CV' : 'Tạo CV mới';
$cdSubtitle = 'Điền thông tin ở bên trái, bản xem trước CV cập nhật ngay ở bên phải.';
$cdActions  = '<a class="btn btn-line" href="' . e(url('candidate/cvs')) . '"><i class="bi bi-arrow-left"></i> Danh sách CV</a>';

require __DIR__ . '/../_partials/layout_start.php';

// Vẽ một ô nhập một dòng
$inp = function (string $name, string $label, $value, array $o = []) {
    $type = $o['type'] ?? 'text';
    $req  = !empty($o['required']);
    echo '<div class="' . e($o['col'] ?? 'col-md-6') . '"><label class="form-label" for="f_' . e($name) . '">' . e($label) . ($req ? ' <span class="text-danger">*</span>' : '') . '</label>';
    echo '<input class="form-control' . (errors($name) ? ' is-invalid' : '') . '" id="f_' . e($name) . '" type="' . e($type) . '" name="' . e($name) . '" value="' . e((string) $value) . '"'
        . (!empty($o['placeholder']) ? ' placeholder="' . e($o['placeholder']) . '"' : '')
        . (!empty($o['maxlength']) ? ' maxlength="' . (int) $o['maxlength'] . '"' : '')
        . ($req ? ' required' : '') . '>';
    echo rc_field_error($name) . '</div>';
};
?>

<form method="post" action="<?= e(url($isEdit ? 'candidate/cvs/update' : 'candidate/cvs/store')) ?>" id="cvForm" novalidate>
    <?= csrf_field() ?>
    <?php if ($isEdit): ?><input type="hidden" name="id" value="<?= (int) $cv['id'] ?>"><?php endif; ?>

    <div class="cd-formgrid">
        <div class="rc-stack">

            <section class="cd-sec" id="sec-general">
                <h2><span class="n">1</span> Thông tin chung</h2>
                <p class="d">Tên CV chỉ để bạn phân biệt; các thông tin liên hệ sẽ hiển thị trên CV.</p>
                <div class="row g-3">
                    <?php
                    $inp('title', 'Tên CV', $fTitle, ['required' => true, 'maxlength' => 255, 'placeholder' => 'VD: CV Java Backend – 2026']);
                    $inp('target_title', 'Vị trí ứng tuyển', $fTarget, ['maxlength' => 255, 'placeholder' => 'VD: Senior Java Backend Engineer']);
                    $inp('full_name', 'Họ và tên', $fName, ['maxlength' => 255]);
                    $inp('email', 'Email', $fEmail, ['type' => 'email', 'maxlength' => 255]);
                    $inp('phone', 'Số điện thoại', $fPhone, ['maxlength' => 20]);
                    ?>
                </div>
            </section>

            <section class="cd-sec" id="sec-summary">
                <h2><span class="n">2</span> Tóm tắt chuyên môn</h2>
                <p class="d">Viết 2–4 câu nêu số năm kinh nghiệm, công nghệ chính và thành tích nổi bật (tối thiểu 30 ký tự để tính điểm hoàn thiện).</p>
                <textarea class="form-control<?= errors('summary') ? ' is-invalid' : '' ?>" name="summary" id="f_summary" rows="5" maxlength="5000"><?= e((string) $fSummary) ?></textarea>
                <?= rc_field_error('summary') ?>
                <div class="rc-hint text-end"><span id="sumCount">0</span> / 5000 ký tự</div>
            </section>

            <section class="cd-sec" id="sec-exp">
                <h2><span class="n">3</span> Kinh nghiệm làm việc</h2>
                <p class="d">Mỗi dòng trong ô "Thành tích" là một gạch đầu dòng. Ưu tiên số liệu cụ thể (%, số người dùng, doanh thu…). Để trống ngày kết thúc nếu bạn đang làm ở đây.</p>
                <div id="expList">
                    <?php foreach ($expRows as $i => $x): ?>
                        <div class="cd-rep" data-row>
                            <button type="button" class="btn btn-danger-soft btn-sm rm" data-remove title="Xoá mục này"><i class="bi bi-x-lg"></i></button>
                            <div class="row g-3">
                                <div class="col-md-6"><label class="form-label">Công ty</label><input class="form-control" name="experiences[<?= $i ?>][company_name]" value="<?= e($x['company_name']) ?>" data-pv="exp"></div>
                                <div class="col-md-6"><label class="form-label">Vị trí</label><input class="form-control" name="experiences[<?= $i ?>][position]" value="<?= e($x['position']) ?>" data-pv="exp"></div>
                                <div class="col-md-4"><label class="form-label">Địa điểm</label><input class="form-control" name="experiences[<?= $i ?>][location]" value="<?= e($x['location']) ?>" data-pv="exp"></div>
                                <div class="col-md-4"><label class="form-label">Bắt đầu</label><input class="form-control" type="date" name="experiences[<?= $i ?>][start_date]" value="<?= e((string) $x['start_date']) ?>" data-pv="exp"></div>
                                <div class="col-md-4"><label class="form-label">Kết thúc</label><input class="form-control" type="date" name="experiences[<?= $i ?>][end_date]" value="<?= e((string) $x['end_date']) ?>" data-pv="exp"></div>
                                <div class="col-12"><label class="form-label">Thành tích / trách nhiệm (mỗi dòng một ý)</label><textarea class="form-control" rows="4" name="experiences[<?= $i ?>][bullets]" data-pv="exp"><?= e($x['bullets']) ?></textarea></div>
                            </div>
                            <?= rc_field_error("experiences.$i") ?><?= rc_field_error("experiences.$i.end_date") ?>
                        </div>
                    <?php endforeach; ?>
                </div>
                <button type="button" class="btn btn-soft btn-sm" id="addExp"><i class="bi bi-plus-lg"></i> Thêm kinh nghiệm</button>
            </section>

            <section class="cd-sec" id="sec-edu">
                <h2><span class="n">4</span> Học vấn</h2>
                <p class="d">Trường, bằng cấp và năm học.</p>
                <div id="eduList">
                    <?php foreach ($eduRows as $i => $d): ?>
                        <div class="cd-rep" data-row>
                            <button type="button" class="btn btn-danger-soft btn-sm rm" data-remove title="Xoá mục này"><i class="bi bi-x-lg"></i></button>
                            <div class="row g-3">
                                <div class="col-md-6"><label class="form-label">Trường</label><input class="form-control" name="educations[<?= $i ?>][school]" value="<?= e($d['school']) ?>" data-pv="edu"></div>
                                <div class="col-md-6"><label class="form-label">Bằng cấp / Ngành</label><input class="form-control" name="educations[<?= $i ?>][degree]" value="<?= e($d['degree']) ?>" data-pv="edu"></div>
                                <div class="col-md-6"><label class="form-label">Từ năm</label><input class="form-control" type="number" min="1950" max="2100" name="educations[<?= $i ?>][start_year]" value="<?= e((string) $d['start_year']) ?>" data-pv="edu"></div>
                                <div class="col-md-6"><label class="form-label">Đến năm</label><input class="form-control" type="number" min="1950" max="2100" name="educations[<?= $i ?>][end_year]" value="<?= e((string) $d['end_year']) ?>" data-pv="edu"></div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
                <button type="button" class="btn btn-soft btn-sm" id="addEdu"><i class="bi bi-plus-lg"></i> Thêm học vấn</button>
            </section>

            <section class="cd-sec" id="sec-skills">
                <h2><span class="n">5</span> Kỹ năng</h2>
                <p class="d">Chọn các kỹ năng bạn thật sự có (từ 3 kỹ năng để đạt đủ điểm hoàn thiện). Kỹ năng khớp với tin tuyển dụng sẽ giúp điểm ATS cao hơn.</p>
                <div class="cd-skillbox">
                    <?php foreach ($allSkills as $cat => $list): ?>
                        <h4><?= e($cat) ?></h4>
                        <?php foreach ($list as $s): ?>
                            <label class="cd-tag"><input type="checkbox" name="skills[]" value="<?= (int) $s['id'] ?>" data-name="<?= e($s['name']) ?>" <?= in_array((int) $s['id'], $pickedSkills, true) ? 'checked' : '' ?>><span><?= e($s['name']) ?></span></label>
                        <?php endforeach; ?>
                    <?php endforeach; ?>
                    <?php if (!$allSkills): ?><div class="rc-hint">Chưa có danh mục kỹ năng.</div><?php endif; ?>
                </div>
            </section>

            <section class="cd-sec" id="sec-style">
                <h2><span class="n">6</span> Mẫu &amp; định dạng</h2>
                <p class="d">Mẫu có biểu tượng khoá cần nâng cấp gói. Bạn đang dùng <strong><?= e(cd_tier_label($tier)) ?></strong>.</p>
                <?= rc_field_error('template_id') ?>
                <div class="cd-tplpick mb-3">
                    <label>
                        <input type="radio" name="template_id" value="" <?= $fTpl === '' ? 'checked' : '' ?> data-cols="1_column">
                        <div class="thumb"><i></i><i></i><i></i></div>
                        <span class="tn">Mặc định</span><span class="ts">1 cột · Cơ bản</span>
                    </label>
                    <?php foreach ($templates as $t): $locked = !empty($t['locked']); $two = ($t['column_layout'] ?? '') === '2_column'; ?>
                        <label class="<?= $locked ? 'is-locked' : '' ?>" title="<?= $locked ? 'Cần nâng cấp gói để dùng mẫu này' : e($t['description'] ?? '') ?>">
                            <input type="radio" name="template_id" value="<?= (int) $t['id'] ?>" data-cols="<?= e($t['column_layout'] ?? '1_column') ?>" <?= $fTpl === (string) $t['id'] ? 'checked' : '' ?> <?= $locked ? 'disabled' : '' ?>>
                            <div class="thumb <?= $two ? 'c2' : '' ?>"><i></i><i></i><?= $two ? '' : '<i></i>' ?></div>
                            <span class="tn"><?= e($t['name']) ?> <?php if ($locked): ?><i class="bi bi-lock-fill" style="color:var(--rc-amber)"></i><?php endif; ?></span>
                            <span class="ts"><?= $two ? '2 cột' : '1 cột' ?> · <?= $t['access_tier'] === 'free' ? 'Free' : ($t['access_tier'] === 'pro_vip' ? 'Pro' : 'Enterprise') ?><?= ($t['ats_score'] ?? null) !== null ? ' · ATS ' . e(rc_num($t['ats_score'])) : '' ?></span>
                        </label>
                    <?php endforeach; ?>
                </div>
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label" for="f_font">Phông chữ</label>
                        <select class="form-select" name="font" id="f_font">
                            <?php foreach ($fonts as $f): ?><option value="<?= e($f) ?>" <?= $fFont === $f ? 'selected' : '' ?>><?= e($f) ?></option><?php endforeach; ?>
                            <?php if (!in_array($fFont, $fonts, true)): ?><option value="<?= e($fFont) ?>" selected><?= e($fFont) ?></option><?php endif; ?>
                        </select>
                        <?= rc_field_error('font') ?>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label" for="f_line">Giãn dòng</label>
                        <select class="form-select" name="line_spacing" id="f_line">
                            <?php foreach (['1', '1.15', '1.5', '2'] as $ls): ?><option value="<?= $ls ?>" <?= (float) $fLine === (float) $ls ? 'selected' : '' ?>><?= $ls ?></option><?php endforeach; ?>
                        </select>
                        <?= rc_field_error('line_spacing') ?>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label d-block">Khổ giấy</label>
                        <div class="rc-seg">
                            <?php foreach (['A4', 'Letter'] as $ps): ?>
                                <label><input type="radio" name="paper_size" value="<?= $ps ?>" <?= $fPaper === $ps ? 'checked' : '' ?>><span><?= $ps ?></span></label>
                            <?php endforeach; ?>
                        </div>
                        <?= rc_field_error('paper_size') ?>
                    </div>
                </div>
            </section>
        </div>

        <aside class="cd-livewrap">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <strong style="font-size:13px"><i class="bi bi-eye"></i> Xem trước trực tiếp</strong>
                <span class="rc-chip" id="pvPaper"><?= e($fPaper) ?></span>
            </div>
            <div class="cd-paper" id="cdLive" style="--lh:1.15"></div>
        </aside>
    </div>

    <div class="rc-sticky-bar mt-3">
        <span class="rc-muted" style="font-size:13px"><i class="bi bi-info-circle"></i> Điểm hoàn thiện được tính lại khi bạn lưu.</span>
        <div class="d-flex gap-2">
            <a class="btn btn-line" href="<?= e(url($isEdit ? 'candidate/cvs/show' : 'candidate/cvs', $isEdit ? ['id' => $cv['id']] : [])) ?>">Huỷ</a>
            <button class="btn btn-primary" type="submit"><i class="bi bi-check2-circle"></i> <?= $isEdit ? 'Lưu thay đổi' : 'Tạo CV' ?></button>
        </div>
    </div>
</form>

<!-- Mẫu dòng mới cho kinh nghiệm / học vấn -->
<template id="tplExp">
    <div class="cd-rep" data-row>
        <button type="button" class="btn btn-danger-soft btn-sm rm" data-remove title="Xoá mục này"><i class="bi bi-x-lg"></i></button>
        <div class="row g-3">
            <div class="col-md-6"><label class="form-label">Công ty</label><input class="form-control" name="experiences[__i__][company_name]" data-pv="exp"></div>
            <div class="col-md-6"><label class="form-label">Vị trí</label><input class="form-control" name="experiences[__i__][position]" data-pv="exp"></div>
            <div class="col-md-4"><label class="form-label">Địa điểm</label><input class="form-control" name="experiences[__i__][location]" data-pv="exp"></div>
            <div class="col-md-4"><label class="form-label">Bắt đầu</label><input class="form-control" type="date" name="experiences[__i__][start_date]" data-pv="exp"></div>
            <div class="col-md-4"><label class="form-label">Kết thúc</label><input class="form-control" type="date" name="experiences[__i__][end_date]" data-pv="exp"></div>
            <div class="col-12"><label class="form-label">Thành tích / trách nhiệm (mỗi dòng một ý)</label><textarea class="form-control" rows="4" name="experiences[__i__][bullets]" data-pv="exp"></textarea></div>
        </div>
    </div>
</template>
<template id="tplEdu">
    <div class="cd-rep" data-row>
        <button type="button" class="btn btn-danger-soft btn-sm rm" data-remove title="Xoá mục này"><i class="bi bi-x-lg"></i></button>
        <div class="row g-3">
            <div class="col-md-6"><label class="form-label">Trường</label><input class="form-control" name="educations[__i__][school]" data-pv="edu"></div>
            <div class="col-md-6"><label class="form-label">Bằng cấp / Ngành</label><input class="form-control" name="educations[__i__][degree]" data-pv="edu"></div>
            <div class="col-md-6"><label class="form-label">Từ năm</label><input class="form-control" type="number" min="1950" max="2100" name="educations[__i__][start_year]" data-pv="edu"></div>
            <div class="col-md-6"><label class="form-label">Đến năm</label><input class="form-control" type="number" min="1950" max="2100" name="educations[__i__][end_year]" data-pv="edu"></div>
        </div>
    </div>
</template>

<script>
(function () {
    var form = document.getElementById('cvForm');
    var live = document.getElementById('cdLive');
    var counters = {exp: <?= count($expRows) ?>, edu: <?= count($eduRows) ?>};

    function esc(s) { var d = document.createElement('div'); d.textContent = s == null ? '' : s; return d.innerHTML; }
    function val(name) { var el = form.elements[name]; return el ? (el.value || '').trim() : ''; }
    function my(d) { if (!d) return ''; var p = d.split('-'); return p.length >= 2 ? p[1] + '/' + p[0] : d; }

    function rows(kind) {
        var out = [];
        document.querySelectorAll('#' + kind + 'List [data-row]').forEach(function (row) {
            var o = {};
            row.querySelectorAll('[name]').forEach(function (inp) {
                var m = inp.name.match(/\[([a-z_]+)\]$/);
                if (m) o[m[1]] = (inp.value || '').trim();
            });
            out.push(o);
        });
        return out;
    }

    function render() {
        var checked = form.querySelector('input[name="template_id"]:checked');
        var two = checked && checked.dataset.cols === '2_column';
        var font = val('font') || 'Plus Jakarta Sans';
        live.style.fontFamily = "'" + font.replace(/[^A-Za-z0-9 \-]/g, '') + "',system-ui,sans-serif";
        live.style.setProperty('--lh', val('line_spacing') || '1.15');
        live.classList.toggle('is-2col', !!two);
        document.getElementById('pvPaper').textContent = (form.querySelector('input[name="paper_size"]:checked') || {}).value || 'A4';

        var contact = [val('email'), val('phone')].filter(Boolean).map(esc).join('  •  ');
        var exps = rows('exp').filter(function (x) { return x.company_name || x.position; });
        var edus = rows('edu').filter(function (x) { return x.school; });
        var skills = Array.prototype.map.call(form.querySelectorAll('input[name="skills[]"]:checked'), function (c) { return c.dataset.name; });

        var expHtml = exps.map(function (x) {
            var lis = (x.bullets || '').split(/\r?\n/).filter(function (l) { return l.trim(); }).map(function (l) { return '<li>' + esc(l.trim()) + '</li>'; }).join('');
            return '<div class="ex"><div class="h"><div>' + esc(x.company_name) + '</div><span>' + esc(my(x.start_date)) + (x.start_date ? ' – ' + (x.end_date ? esc(my(x.end_date)) : 'Hiện tại') : '') + '</span></div>'
                + '<div class="p">' + esc(x.position) + (x.location ? ' · ' + esc(x.location) : '') + '</div>' + (lis ? '<ul>' + lis + '</ul>' : '') + '</div>';
        }).join('');
        var eduHtml = edus.map(function (x) {
            var yrs = [x.start_year, x.end_year].filter(Boolean).join(' – ');
            return '<div class="ex"><div class="h"><div>' + esc(x.school) + '</div><span>' + esc(yrs) + '</span></div>' + (x.degree ? '<div class="p">' + esc(x.degree) + '</div>' : '') + '</div>';
        }).join('');
        var skHtml = skills.length ? '<div class="sk">' + skills.map(function (s) { return '<b>' + esc(s) + '</b>'; }).join('') + '</div>' : '';
        var summary = val('summary');
        var sumHtml = summary ? '<div>' + esc(summary).replace(/\n/g, '<br>') + '</div>' : '';

        var head = '<h3 class="nm">' + esc(val('full_name') || 'Họ và tên') + '</h3>'
            + (val('target_title') ? '<div class="tt">' + esc(val('target_title')) + '</div>' : '')
            + '<div class="ct">' + (contact || '&nbsp;') + '</div>';
        var body;
        if (two) {
            body = '<div class="cols"><div>' + (sumHtml ? '<h5>Tóm tắt</h5>' + sumHtml : '') + (expHtml ? '<h5>Kinh nghiệm làm việc</h5>' + expHtml : '') + '</div>'
                + '<aside>' + (skHtml ? '<h5 style="margin-top:0">Kỹ năng</h5>' + skHtml : '') + (eduHtml ? '<h5>Học vấn</h5>' + eduHtml : '') + '</aside></div>';
        } else {
            body = (sumHtml ? '<h5>Tóm tắt chuyên môn</h5>' + sumHtml : '') + (expHtml ? '<h5>Kinh nghiệm làm việc</h5>' + expHtml : '')
                + (eduHtml ? '<h5>Học vấn</h5>' + eduHtml : '') + (skHtml ? '<h5>Kỹ năng</h5>' + skHtml : '');
        }
        if (!sumHtml && !expHtml && !eduHtml && !skHtml) body += '<p class="empty">Nội dung CV sẽ hiện ở đây khi bạn nhập.</p>';
        live.innerHTML = head + body;

        var c = document.getElementById('sumCount');
        if (c) c.textContent = (document.getElementById('f_summary').value || '').length;
    }

    function addRow(kind, listId, tplId) {
        var html = document.getElementById(tplId).innerHTML.replace(/__i__/g, counters[kind]++);
        document.getElementById(listId).insertAdjacentHTML('beforeend', html);
        render();
    }
    document.getElementById('addExp').addEventListener('click', function () { addRow('exp', 'expList', 'tplExp'); });
    document.getElementById('addEdu').addEventListener('click', function () { addRow('edu', 'eduList', 'tplEdu'); });

    form.addEventListener('click', function (ev) {
        var btn = ev.target.closest('[data-remove]');
        if (!btn) return;
        var row = btn.closest('[data-row]');
        var list = row.parentNode;
        row.remove();
        if (!list.querySelector('[data-row]')) addRow(list.id === 'expList' ? 'exp' : 'edu', list.id, list.id === 'expList' ? 'tplExp' : 'tplEdu');
        render();
    });
    form.addEventListener('input', render);
    form.addEventListener('change', render);
    render();
})();
</script>

<?php require __DIR__ . '/../_partials/layout_end.php'; ?>
