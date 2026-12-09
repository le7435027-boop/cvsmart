<?php
require_once __DIR__ . '/../_partials/helpers.php'; // nạp helper trước khi view gọi cd_*/rc_*
/**
 * View: candidate/profile/edit
 * Dữ liệu từ controller: $profile (user + candidate_profiles + skills + certifications), $allSkills (nhóm theo category), $mySkillIds
 * Form → POST candidate/profile/update (multipart: avatar, full_name, phone, headline, …, skills[], certifications[i][name|issuer]).
 */
$profile    = $profile ?? [];
$allSkills  = $allSkills ?? [];
$mySkillIds = $mySkillIds ?? [];

$hasOld = rc_has_old();
$v = function (string $key, $fallback = '') use ($hasOld, $profile) {
    if ($hasOld) return old($key, '');
    return $profile[$key] ?? $fallback;
};

$picked = $hasOld ? array_map('intval', (array) old('skills', [])) : array_map('intval', $mySkillIds);

$certRows = [];
if ($hasOld) {
    foreach ((array) old('certifications', []) as $c) {
        if (is_array($c)) $certRows[] = ['name' => $c['name'] ?? '', 'issuer' => $c['issuer'] ?? ''];
    }
} else {
    foreach (($profile['certifications'] ?? []) as $c) $certRows[] = ['name' => $c['name'], 'issuer' => $c['issuer'] ?? ''];
}
if (!$certRows) $certRows[] = ['name' => '', 'issuer' => ''];

[$pScore, $pMissing] = cd_profile_score($profile);

$avail = $v('availability');
$availOptions = ['open_now' => 'Sẵn sàng đi làm ngay', 'considering' => 'Đang cân nhắc cơ hội'];
if ($avail && !isset($availOptions[$avail])) $availOptions[$avail] = rc_availability($avail)[0];
$modes = ['' => 'Chưa chọn', 'hybrid' => 'Hybrid', 'on_site' => 'Tại văn phòng', 'remote' => 'Remote'];

$cdTitle    = 'Hồ sơ cá nhân';
$cdSubtitle = 'Thông tin này giúp nhà tuyển dụng tìm thấy bạn và là nguồn dữ liệu cho việc tạo CV nhanh hơn.';

require __DIR__ . '/../_partials/layout_start.php';

$inp = function (string $name, string $label, $value, array $o = []) {
    echo '<div class="' . e($o['col'] ?? 'col-md-6') . '"><label class="form-label" for="p_' . e($name) . '">' . e($label) . (!empty($o['required']) ? ' <span class="text-danger">*</span>' : '') . '</label>';
    echo '<input class="form-control' . (errors($name) ? ' is-invalid' : '') . '" id="p_' . e($name) . '" type="' . e($o['type'] ?? 'text') . '" name="' . e($name) . '" value="' . e((string) $value) . '"'
        . (!empty($o['placeholder']) ? ' placeholder="' . e($o['placeholder']) . '"' : '')
        . (isset($o['step']) ? ' step="' . e($o['step']) . '"' : '')
        . (isset($o['min']) ? ' min="' . e($o['min']) . '"' : '')
        . (!empty($o['list']) ? ' list="' . e($o['list']) . '"' : '')
        . (!empty($o['maxlength']) ? ' maxlength="' . (int) $o['maxlength'] . '"' : '')
        . (!empty($o['required']) ? ' required' : '') . '>';
    if (!empty($o['hint'])) echo '<div class="rc-hint">' . e($o['hint']) . '</div>';
    echo rc_field_error($name) . '</div>';
};
?>

<div class="rc-grid-2" style="grid-template-columns:minmax(0,1.7fr) minmax(0,1fr)">
    <form method="post" action="<?= e(url('candidate/profile/update')) ?>" enctype="multipart/form-data" class="rc-stack" novalidate>
        <?= csrf_field() ?>

        <section class="cd-sec">
            <h2><span class="n"><i class="bi bi-person-circle"></i></span> Ảnh đại diện</h2>
            <p class="d">Ảnh vuông, định dạng JPG/PNG/GIF/WebP, tối đa <?= (int) (UPLOAD_MAX_SIZE / 1048576) ?>MB.</p>
            <div class="cd-avatarbox">
                <span id="avatarWrap"><?= rc_avatar(['full_name' => $profile['full_name'] ?? '', 'avatar_url' => $profile['avatar_url'] ?? null], 88) ?></span>
                <div>
                    <input class="form-control" type="file" name="avatar" id="p_avatar" accept="image/jpeg,image/png,image/gif,image/webp">
                    <?= rc_field_error('avatar') ?>
                </div>
            </div>
        </section>

        <section class="cd-sec">
            <h2><span class="n"><i class="bi bi-person-vcard"></i></span> Thông tin cơ bản</h2>
            <p class="d">Trường có dấu <span class="text-danger">*</span> là bắt buộc.</p>
            <div class="row g-3">
                <?php
                $inp('full_name', 'Họ và tên', $v('full_name'), ['required' => true, 'maxlength' => 255]);
                $inp('headline', 'Chức danh nghề nghiệp', $v('headline'), ['maxlength' => 255, 'placeholder' => 'VD: Senior Java Backend Engineer']);
                ?>
                <div class="col-md-6">
                    <label class="form-label">Email</label>
                    <input class="form-control" value="<?= e($profile['email'] ?? '') ?>" disabled>
                    <div class="rc-hint">Đổi email / mật khẩu tại <a href="<?= e(url('account')) ?>">Tài khoản &amp; bảo mật</a>.</div>
                </div>
                <?php
                $inp('phone', 'Số điện thoại', $v('phone'), ['maxlength' => 20]);
                $inp('current_company', 'Công ty hiện tại', $v('current_company'), ['maxlength' => 255]);
                $inp('location', 'Địa điểm', $v('location'), ['maxlength' => 255, 'placeholder' => 'VD: Quận 1, TP. Hồ Chí Minh']);
                $inp('years_experience', 'Số năm kinh nghiệm', $v('years_experience'), ['type' => 'number', 'step' => '0.5', 'min' => '0']);
                $inp('education', 'Học vấn', $v('education'), ['maxlength' => 255, 'placeholder' => 'VD: Đại học Bách Khoa Hà Nội']);
                $inp('english_level', 'Trình độ tiếng Anh', $v('english_level'), ['maxlength' => 50, 'list' => 'engLevels', 'placeholder' => 'VD: IELTS 7.0']);
                ?>
                <datalist id="engLevels"><option value="Cơ bản"><option value="Giao tiếp"><option value="Thành thạo"><option value="IELTS 6.5"><option value="IELTS 7.0"><option value="TOEIC 800"></datalist>
            </div>
        </section>

        <section class="cd-sec">
            <h2><span class="n"><i class="bi bi-briefcase"></i></span> Mong muốn công việc</h2>
            <p class="d">Giúp nhà tuyển dụng biết bạn phù hợp với vị trí nào. Mức lương tính theo <b>triệu VNĐ / tháng</b>.</p>
            <div class="row g-3">
                <?php
                $inp('expected_salary_min', 'Lương mong muốn từ (triệu)', $v('expected_salary_min'), ['type' => 'number', 'min' => '0', 'col' => 'col-md-3']);
                $inp('expected_salary_max', 'đến (triệu)', $v('expected_salary_max'), ['type' => 'number', 'min' => '0', 'col' => 'col-md-3']);
                ?>
                <div class="col-md-3">
                    <label class="form-label" for="p_work_mode_pref">Hình thức làm việc</label>
                    <select class="form-select" id="p_work_mode_pref" name="work_mode_pref">
                        <?php foreach ($modes as $k => $lbl): ?><option value="<?= e($k) ?>" <?= (string) $v('work_mode_pref') === (string) $k ? 'selected' : '' ?>><?= e($lbl) ?></option><?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label" for="p_availability">Trạng thái</label>
                    <select class="form-select<?= errors('availability') ? ' is-invalid' : '' ?>" id="p_availability" name="availability">
                        <option value="">Chưa chọn</option>
                        <?php foreach ($availOptions as $k => $lbl): ?><option value="<?= e($k) ?>" <?= (string) $avail === (string) $k ? 'selected' : '' ?>><?= e($lbl) ?></option><?php endforeach; ?>
                    </select>
                    <?= rc_field_error('availability') ?>
                </div>
                <div class="col-12"><?= rc_field_error('expected_salary_max') ?></div>
            </div>
        </section>

        <section class="cd-sec">
            <h2><span class="n"><i class="bi bi-link-45deg"></i></span> Liên kết</h2>
            <div class="row g-3">
                <?php
                $inp('linkedin_url', 'LinkedIn', $v('linkedin_url'), ['maxlength' => 255, 'placeholder' => 'linkedin.com/in/ten-ban']);
                $inp('github_url', 'GitHub', $v('github_url'), ['maxlength' => 255, 'placeholder' => 'github.com/ten-ban']);
                $inp('portfolio_url', 'Portfolio / Website', $v('portfolio_url'), ['maxlength' => 255, 'col' => 'col-12']);
                ?>
            </div>
        </section>

        <section class="cd-sec">
            <h2><span class="n"><i class="bi bi-lightning-charge"></i></span> Kỹ năng</h2>
            <p class="d">Chọn các kỹ năng thật sự của bạn. Nhà tuyển dụng tìm ứng viên theo các kỹ năng này.</p>
            <div class="cd-skillbox">
                <?php foreach ($allSkills as $cat => $list): ?>
                    <h4><?= e($cat) ?></h4>
                    <?php foreach ($list as $s): ?>
                        <label class="cd-tag"><input type="checkbox" name="skills[]" value="<?= (int) $s['id'] ?>" <?= in_array((int) $s['id'], $picked, true) ? 'checked' : '' ?>><span><?= e($s['name']) ?></span></label>
                    <?php endforeach; ?>
                <?php endforeach; ?>
                <?php if (!$allSkills): ?><div class="rc-hint">Chưa có danh mục kỹ năng.</div><?php endif; ?>
            </div>
        </section>

        <section class="cd-sec">
            <h2><span class="n"><i class="bi bi-award"></i></span> Chứng chỉ</h2>
            <p class="d">Tên chứng chỉ và đơn vị cấp. Dòng để trống sẽ được bỏ qua.</p>
            <div id="certList">
                <?php foreach ($certRows as $i => $c): ?>
                    <div class="cd-rep" data-row>
                        <button type="button" class="btn btn-danger-soft btn-sm rm" data-remove title="Xoá"><i class="bi bi-x-lg"></i></button>
                        <div class="row g-3">
                            <div class="col-md-7"><label class="form-label">Tên chứng chỉ</label><input class="form-control" name="certifications[<?= $i ?>][name]" value="<?= e($c['name']) ?>"></div>
                            <div class="col-md-5"><label class="form-label">Đơn vị cấp</label><input class="form-control" name="certifications[<?= $i ?>][issuer]" value="<?= e($c['issuer']) ?>"></div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            <button type="button" class="btn btn-soft btn-sm" id="addCert"><i class="bi bi-plus-lg"></i> Thêm chứng chỉ</button>
        </section>

        <div class="rc-sticky-bar">
            <span class="rc-muted" style="font-size:13px"><i class="bi bi-info-circle"></i> Thay đổi áp dụng ngay cho hồ sơ công khai của bạn.</span>
            <div class="d-flex gap-2">
                <a class="btn btn-line" href="<?= e(url('candidate/dashboard')) ?>">Huỷ</a>
                <button class="btn btn-primary" type="submit"><i class="bi bi-check2-circle"></i> Lưu thay đổi</button>
            </div>
        </div>
    </form>

    <aside class="rc-stack">
        <section class="rc-card">
            <h2>Độ hoàn thiện hồ sơ</h2>
            <div class="d-flex gap-3 align-items-center mb-3">
                <div class="rc-ring" style="--p:<?= (int) $pScore ?>"><span><?= (int) $pScore ?>%</span></div>
                <div class="rc-muted" style="font-size:13px"><?= $pScore >= 100 ? 'Hồ sơ đã đầy đủ.' : 'Hồ sơ càng đầy đủ, nhà tuyển dụng càng dễ tìm thấy bạn.' ?></div>
            </div>
            <?php if ($pMissing): ?>
                <ul class="cd-steps">
                    <?php foreach ($pMissing as $m): ?><li><i class="bi bi-plus-circle"></i><span><?= e($m) ?></span></li><?php endforeach; ?>
                </ul>
            <?php endif; ?>
            <p class="rc-hint mt-3 mb-0">Tỉ lệ tính trên dữ liệu đã lưu; bấm "Lưu thay đổi" để cập nhật.</p>
        </section>

        <section class="rc-card">
            <h2>Tài khoản</h2>
            <dl class="rc-kv">
                <dt>Mã ứng viên</dt><dd><?= e($profile['user_code'] ?? '—') ?></dd>
                <dt>Email</dt><dd><?= e($profile['email'] ?? '—') ?></dd>
                <dt>Kỹ năng</dt><dd><?= count($picked) ?> kỹ năng</dd>
            </dl>
            <a class="btn btn-line btn-sm mt-3" href="<?= e(url('account')) ?>"><i class="bi bi-shield-lock"></i> Mật khẩu &amp; bảo mật</a>
        </section>
    </aside>
</div>

<template id="tplCert">
    <div class="cd-rep" data-row>
        <button type="button" class="btn btn-danger-soft btn-sm rm" data-remove title="Xoá"><i class="bi bi-x-lg"></i></button>
        <div class="row g-3">
            <div class="col-md-7"><label class="form-label">Tên chứng chỉ</label><input class="form-control" name="certifications[__i__][name]"></div>
            <div class="col-md-5"><label class="form-label">Đơn vị cấp</label><input class="form-control" name="certifications[__i__][issuer]"></div>
        </div>
    </div>
</template>

<script>
(function () {
    var n = <?= count($certRows) ?>, list = document.getElementById('certList');
    function add() {
        list.insertAdjacentHTML('beforeend', document.getElementById('tplCert').innerHTML.replace(/__i__/g, n++));
    }
    document.getElementById('addCert').addEventListener('click', add);
    list.addEventListener('click', function (ev) {
        var b = ev.target.closest('[data-remove]');
        if (!b) return;
        b.closest('[data-row]').remove();
        if (!list.querySelector('[data-row]')) add();
    });

    // Xem trước ảnh đại diện đã chọn
    document.getElementById('p_avatar').addEventListener('change', function () {
        var f = this.files && this.files[0];
        if (!f || !/^image\//.test(f.type)) return;
        var img = document.createElement('img');
        img.className = 'rc-avatar';
        img.style.cssText = 'width:88px;height:88px';
        img.alt = '';
        img.src = URL.createObjectURL(f);
        var w = document.getElementById('avatarWrap');
        w.innerHTML = '';
        w.appendChild(img);
    });
})();
</script>

<?php require __DIR__ . '/../_partials/layout_end.php'; ?>
