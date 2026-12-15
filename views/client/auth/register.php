<?php

/**
 * Trang đăng ký CVSmart AI.
 * Controller cung cấp: $role; session cung cấp old() và errors().
 */
$role = ($role ?? 'candidate') === 'recruiter' ? 'recruiter' : 'candidate';
$oldValue = static fn(string $key, string $default = ''): string => e((string) old($key, $default));
$fieldError = static function (string $key): string {
    $message = errors($key);
    return $message ? '<div class="register-error">' . e((string) $message) . '</div>' : '';
};
$hasError = static fn(string $key): string => errors($key) ? ' is-invalid' : '';
$checked = static fn(string $key, bool $default = false): string => old($key, $default ? '1' : '') ? 'checked' : '';
$registerUrl = url('register');
$loginUrl = url('login');
?>
<style>
    body:has(.cv-register-page) {
        background: #f8f7ff;
    }

    body:has(.cv-register-page)>nav,
    body:has(.cv-register-page) .container>h1 {
        display: none !important;
    }

    body:has(.cv-register-page) .container {
        max-width: 100%;
        padding: 0 24px;
    }

    body:has(.cv-register-page) .container>.row {
        margin: 0;
    }

    .cv-register-page {
        --purple: #3826d9;
        --purple2: #762be8;
        --ink: #151d33;
        --muted: #687087;
        max-width: 1440px;
        margin: 28px auto 48px;
        color: var(--ink);
        font-family: Inter, "Segoe UI", Arial, sans-serif
    }

    .cv-register-page * {
        box-sizing: border-box
    }

    .cv-register-banner {
        min-height: 150px;
        padding: 28px 30px;
        border-radius: 16px;
        background: linear-gradient(110deg, #3524d8 0%, #4246d8 52%, #7a28e9 100%);
        color: #fff;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 24px;
        box-shadow: 0 12px 24px #3022a329
    }

    .cv-register-banner-main {
        display: flex;
        align-items: flex-start;
        gap: 16px;
        max-width: 850px
    }

    .cv-register-spark {
        width: 48px;
        height: 48px;
        flex: 0 0 48px;
        border-radius: 13px;
        background: #ffffff25;
        display: grid;
        place-items: center;
        font-size: 27px
    }

    .cv-register-kicker {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: #ffffff30;
        border-radius: 30px;
        padding: 4px 12px;
        font-size: 10px;
        letter-spacing: .3px;
        margin-bottom: 8px
    }

    .cv-register-kicker:before {
        content: "";
        width: 7px;
        height: 7px;
        background: #9ee7ff;
        border-radius: 50%
    }

    .cv-register-banner h2 {
        font-size: 20px;
        line-height: 1.35;
        font-weight: 800;
        margin: 0 0 5px;
        color: #fff
    }

    .cv-register-banner p {
        font-size: 13px;
        line-height: 1.6;
        margin: 0;
        color: #eeeaff
    }

    .cv-register-perks {
        display: flex;
        align-items: center;
        flex: 0 0 auto;
        background: #ffffff22;
        border-radius: 13px;
        padding: 14px 20px;
        gap: 20px;
        text-align: center
    }

    .cv-register-perks strong {
        display: block;
        font-size: 27px;
        line-height: 1.1;
        color: #fff
    }

    .cv-register-perks span {
        font-size: 10px;
        color: #eeeaff
    }

    .cv-register-perks .perk-divider {
        height: 38px;
        width: 1px;
        background: #ffffff45
    }

    .cv-register-grid {
        display: grid;
        grid-template-columns: minmax(0, 1.2fr) minmax(340px, .85fr);
        gap: 28px;
        align-items: start;
        margin-top: 28px
    }

    .cv-register-card,
    .cv-register-feature,
    .cv-register-review {
        background: #fff;
        border-radius: 17px;
        box-shadow: 0 10px 22px #20243a12
    }

    .cv-register-card {
        padding: 36px 38px 32px
    }

    .cv-register-heading {
        font-size: 28px;
        font-weight: 800;
        letter-spacing: -.8px;
        margin: 0 0 7px;
        color: #151d33
    }

    .cv-register-subtitle {
        font-size: 13px;
        color: #656b7d;
        margin: 0 0 26px;
        line-height: 1.6
    }

    .cv-register-social {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 12px;
        margin-bottom: 20px
    }

    .cv-register-social button {
        height: 46px;
        border: 0;
        border-radius: 12px;
        background: #f2f3ff;
        color: #202943;
        font-size: 13px;
        font-weight: 600;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 12px;
        cursor: not-allowed;
        opacity: .8
    }

    .cv-register-social b {
        font-size: 17px
    }

    .google-g {
        font-weight: 900;
        background: conic-gradient(from -45deg, #4285f4 0 25%, #34a853 0 50%, #fbbc05 0 75%, #ea4335 0);
        background-clip: text;
        -webkit-text-fill-color: transparent
    }

    .linkedin-in {
        color: #0a66c2
    }

    .cv-register-divider {
        display: flex;
        align-items: center;
        gap: 14px;
        color: #6d7182;
        font-size: 10px;
        margin: 22px 0
    }

    .cv-register-divider:before,
    .cv-register-divider:after {
        content: "";
        height: 1px;
        background: #e1e4ff;
        flex: 1
    }

    .cv-register-label {
        display: block;
        font-size: 11px;
        font-weight: 700;
        color: #202943;
        margin: 0 0 7px
    }

    .cv-register-label em {
        color: #e13b55;
        font-style: normal
    }

    .cv-register-role {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 12px;
        margin-bottom: 22px
    }

    .cv-register-role-option {
        position: relative;
        display: flex;
        gap: 11px;
        align-items: flex-start;
        padding: 15px 13px;
        background: #f3f3fc;
        border: 1px solid transparent;
        border-radius: 13px;
        cursor: pointer;
        min-height: 68px;
        transition: .18s
    }

    .cv-register-role-option:has(input:checked) {
        border-color: #d6d2ff;
        background: #f1f0ff
    }

    .cv-register-role-option input {
        accent-color: var(--purple);
        width: 18px;
        height: 18px;
        margin: 1px 0 0;
        flex: 0 0 auto
    }

    .cv-register-role-option strong {
        display: block;
        font-size: 12px;
        margin-bottom: 4px;
        color: #202943
    }

    .cv-register-role-option small {
        display: block;
        color: #73788b;
        font-size: 10px;
        line-height: 1.4
    }

    .cv-register-field {
        margin-bottom: 17px
    }

    .cv-register-control {
        width: 100%;
        height: 46px;
        border: 1px solid transparent;
        border-radius: 12px;
        background: #f1f2ff;
        padding: 0 14px;
        color: #202943;
        font-size: 13px;
        outline: none;
        transition: .18s
    }

    .cv-register-control::placeholder {
        color: #a0a6b8
    }

    .cv-register-control:focus {
        border-color: #9a8dff;
        background: #fff;
        box-shadow: 0 0 0 3px #6c54f01a
    }

    .cv-register-control.is-invalid {
        border-color: #dc5268
    }

    .cv-register-input-wrap {
        position: relative
    }

    .cv-register-input-wrap .cv-register-control {
        padding-left: 41px
    }

    .cv-register-input-icon {
        position: absolute;
        left: 14px;
        top: 50%;
        transform: translateY(-50%);
        font-size: 16px;
        color: #51566b;
        pointer-events: none
    }

    .cv-register-input-wrap .cv-register-toggle {
        position: absolute;
        right: 12px;
        top: 50%;
        transform: translateY(-50%);
        border: 0;
        background: transparent;
        color: #555b70;
        padding: 4px;
        cursor: pointer
    }

    .cv-register-two {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 14px
    }

    .cv-register-error {
        font-size: 11px;
        color: #d02f4c;
        margin: 5px 2px 0
    }

    .cv-register-strength {
        background: #f1f2ff;
        border-radius: 12px;
        padding: 13px;
        margin-top: -9px;
        margin-bottom: 17px;
        font-size: 10px;
        color: #555b70
    }

    .cv-register-strength-head {
        display: flex;
        justify-content: space-between;
        margin-bottom: 7px
    }

    .cv-register-strength-track {
        height: 5px;
        border-radius: 8px;
        background: #d9dcf7;
        overflow: hidden;
        margin-bottom: 12px
    }

    .cv-register-strength-fill {
        height: 100%;
        width: 0;
        background: linear-gradient(90deg, #f0b33d, #27a879);
        transition: width .2s
    }

    .cv-register-rules {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 8px
    }

    .cv-register-rule {
        display: flex;
        gap: 6px;
        align-items: center;
        color: #969bad
    }

    .cv-register-rule:before {
        content: "○";
        font-size: 13px
    }

    .cv-register-rule.valid {
        color: #328d70
    }

    .cv-register-rule.valid:before {
        content: "✓"
    }

    .cv-register-check {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        font-size: 11px;
        line-height: 1.55;
        color: #62677a;
        margin: 12px 0
    }

    .cv-register-check input {
        width: 18px;
        height: 18px;
        flex: 0 0 18px;
        margin: 0;
        accent-color: var(--purple)
    }

    .cv-register-check a {
        color: #3826d9;
        text-decoration: none;
        font-weight: 600
    }

    .cv-register-submit {
        width: 100%;
        height: 49px;
        border: 0;
        border-radius: 12px;
        color: #fff;
        font-weight: 700;
        font-size: 13px;
        background: linear-gradient(100deg, #3826d9, #7729e8);
        box-shadow: 0 7px 13px #4b2cce35;
        margin-top: 8px;
        transition: transform .18s, box-shadow .18s
    }

    .cv-register-submit:hover {
        transform: translateY(-1px);
        box-shadow: 0 10px 18px #4b2cce45
    }

    .cv-register-login {
        text-align: center;
        color: #62677a;
        font-size: 13px;
        margin: 28px 0 4px
    }

    .cv-register-login a {
        color: #3826d9;
        font-weight: 700;
        text-decoration: none
    }

    .cv-register-aside {
        display: flex;
        flex-direction: column;
        gap: 22px
    }

    .cv-register-feature {
        overflow: hidden
    }

    .cv-register-hero {
        height: 205px;
        background: linear-gradient(0deg, #10182bbd, #10182b08 65%), url('https://images.unsplash.com/photo-1521737711867-e3b97375f902?auto=format&fit=crop&w=1200&q=85') center 43%/cover;
        display: flex;
        flex-direction: column;
        justify-content: flex-end;
        padding: 22px;
        color: #fff
    }

    .cv-register-hero-badge {
        font-size: 10px;
        background: #ffffff35;
        backdrop-filter: blur(5px);
        border-radius: 20px;
        padding: 5px 10px;
        width: max-content;
        margin-bottom: 8px
    }

    .cv-register-hero h3 {
        font-size: 17px;
        font-weight: 700;
        margin: 0;
        color: #fff
    }

    .cv-register-benefits {
        padding: 22px;
        display: flex;
        flex-direction: column;
        gap: 19px
    }

    .cv-register-benefit {
        display: flex;
        gap: 14px;
        align-items: flex-start
    }

    .cv-register-benefit-icon {
        width: 39px;
        height: 39px;
        border-radius: 12px;
        background: #efedff;
        color: #4b35dc;
        display: grid;
        place-items: center;
        font-size: 18px;
        flex: 0 0 39px
    }

    .cv-register-benefit:nth-child(2) .cv-register-benefit-icon {
        background: #f3eaff;
        color: #8736e8
    }

    .cv-register-benefit:nth-child(3) .cv-register-benefit-icon {
        background: #e8f5f4;
        color: #147a83
    }

    .cv-register-benefit strong {
        display: block;
        font-size: 12px;
        margin-bottom: 4px
    }

    .cv-register-benefit p {
        font-size: 11px;
        line-height: 1.5;
        color: #666b7d;
        margin: 0
    }

    .cv-register-review {
        padding: 20px 22px;
        background: linear-gradient(120deg, #eef0ff, #e9eaff)
    }

    .cv-register-rating {
        color: #087d91;
        letter-spacing: 2px;
        font-size: 17px
    }

    .cv-register-rating strong {
        color: #202943;
        letter-spacing: 0;
        font-size: 11px;
        margin-left: 8px
    }

    .cv-register-quote {
        font-size: 12px;
        line-height: 1.65;
        color: #343b51;
        font-style: italic;
        margin: 10px 0 14px
    }

    .cv-register-reviewer {
        display: flex;
        align-items: center;
        gap: 10px;
        font-size: 10px;
        color: #666b7d
    }

    .cv-register-avatar {
        width: 38px;
        height: 38px;
        border-radius: 50%;
        background: #d7d9e8;
        display: grid;
        place-items: center;
        font-size: 18px
    }

    .cv-register-reviewer strong {
        display: block;
        color: #202943;
        font-size: 11px;
        margin-bottom: 2px
    }

    .cv-register-company {
        display: none;
        padding: 16px;
        background: #fafaff;
        border: 1px solid #e7e5ff;
        border-radius: 12px;
        margin: -5px 0 18px
    }

    .cv-register-company.show {
        display: block
    }

    .cv-register-company-title {
        font-size: 12px;
        font-weight: 700;
        margin: 0 0 12px
    }

    /* Bố cục gọn: giới hạn chiều rộng tổng thể, không kéo tràn màn hình lớn */
    body:has(.cv-register-page) .container {
        max-width: 1180px !important;
        width: calc(100% - 32px);
        padding: 0 !important;
    }

    .cv-register-page {
        max-width: 1080px;
        margin: 22px auto 36px;
    }

    .cv-register-banner {
        min-height: 126px;
        padding: 22px 26px;
    }

    .cv-register-grid {
        grid-template-columns: minmax(0, 1.15fr) minmax(280px, .82fr);
        gap: 22px;
        margin-top: 22px;
    }

    .cv-register-card {
        padding: 28px 30px 26px;
    }

    .cv-register-heading {
        font-size: 25px;
    }

    .cv-register-subtitle {
        margin-bottom: 20px;
    }

    .cv-register-aside {
        gap: 16px;
    }

    .cv-register-hero {
        height: 175px;
    }

    .cv-register-benefits {
        padding: 18px;
        gap: 15px;
    }

    .cv-register-review {
        padding: 17px 18px;
    }

    @media(max-width:900px) {
        body:has(.cv-register-page) .container {
            width: calc(100% - 24px)
        }

        .cv-register-grid {
            grid-template-columns: 1fr
        }

        .cv-register-aside {
            display: grid;
            grid-template-columns: 1fr 1fr
        }

        .cv-register-feature {
            grid-row: span 2
        }
    }

    @media(max-width:600px) {
        body:has(.cv-register-page) .container {
            width: calc(100% - 20px);
            padding: 0 !important
        }

        .cv-register-page {
            margin: 12px auto 28px
        }

        .cv-register-banner {
            padding: 18px;
            min-height: 0
        }

        .cv-register-banner-main {
            gap: 10px
        }

        .cv-register-spark {
            display: none
        }

        .cv-register-banner h2 {
            font-size: 16px
        }

        .cv-register-banner p {
            font-size: 11px
        }

        .cv-register-perks {
            display: none
        }

        .cv-register-grid {
            margin-top: 16px;
            gap: 16px
        }

        .cv-register-card {
            padding: 22px 18px
        }

        .cv-register-heading {
            font-size: 22px
        }

        .cv-register-two,
        .cv-register-role,
        .cv-register-social {
            grid-template-columns: 1fr
        }

        .cv-register-aside {
            display: flex
        }

        .cv-register-hero {
            height: 180px
        }

        .cv-register-rules {
            grid-template-columns: 1fr 1fr
        }
    }
</style>

<div class="col-12 cv-register-page">
    <section class="cv-register-banner" aria-label="Ưu đãi đăng ký">
        <div class="cv-register-banner-main">
            <div class="cv-register-spark" aria-hidden="true">✦</div>
            <div>
                <div class="cv-register-kicker">QUÀ TẶNG KÍCH HOẠT TÀI KHOẢN</div>
                <h2>Đăng ký nhận ngay 3 lượt phân tích CV bằng miễn phí &amp; 1 bản xuất PDF chuẩn ATS không watermark</h2>
                <p>Tối ưu hóa cơ hội lọt qua bộ lọc hồ sơ tự động của hơn 500+ doanh nghiệp hàng đầu trong và ngoài nước.</p>
            </div>
        </div>
        <div class="cv-register-perks">
            <div><strong>3×</strong><span>Audit AI</span></div>
            <div class="perk-divider"></div>
            <div><strong>0đ</strong><span>ATS PDF Pro</span></div>
        </div>
    </section>

    <div class="cv-register-grid">
        <section class="cv-register-card">
            <h1 class="cv-register-heading">Bắt đầu kiến tạo sự nghiệp</h1>
            <p class="cv-register-subtitle">Hoàn thiện thông tin tài khoản để truy cập hệ thống sinh hồ sơ ứng tuyển tự động bằng AI.</p>

            <?php if ($message = flash('error')): ?><div class="alert alert-danger py-2 small"><?= e($message) ?></div><?php endif; ?>
            <?php if ($message = flash('success')): ?><div class="alert alert-success py-2 small"><?= e($message) ?></div><?php endif; ?>

            <div class="cv-register-social" aria-label="Đăng ký mạng xã hội">
                <button type="button" title="Đăng ký Google chưa được cấu hình"><b class="google-g">G</b> Đăng ký với Google</button>
                <button type="button" title="Đăng ký LinkedIn chưa được cấu hình"><b class="linkedin-in">in</b> Đăng ký với LinkedIn</button>
            </div>
            <div class="cv-register-divider">HOẶC ĐĂNG KÝ BẰNG THÔNG TIN EMAIL</div>

            <form action="<?= e($registerUrl) ?>" method="post" id="cvRegisterForm" novalidate>
            <?= csrf_field() ?>    
            <label class="cv-register-label">Bạn tham gia CVSmart AI với tư cách: <em>*</em></label>
                <div class="cv-register-role">
                    <label class="cv-register-role-option"><input type="radio" name="role" value="candidate" <?= $role === 'candidate' ? 'checked' : '' ?>><span><strong>Tôi là Ứng viên</strong><small>Tìm việc &amp; Tạo CV tối ưu điểm ATS</small></span></label>
                    <label class="cv-register-role-option"><input type="radio" name="role" value="recruiter" <?= $role === 'recruiter' ? 'checked' : '' ?>><span><strong>Tôi là Nhà tuyển dụng</strong><small>Đăng tin &amp; Lọc hồ sơ ATS thông minh</small></span></label>
                </div>

                <div class="cv-register-company <?= $role === 'recruiter' ? 'show' : '' ?>" id="cvRecruiterFields">
                    <p class="cv-register-company-title">Thông tin doanh nghiệp</p>
                    <div class="cv-register-field"><label class="cv-register-label" for="company_name">Tên công ty <em>*</em></label><input class="cv-register-control" id="company_name" name="company_name" value="<?= $oldValue('company_name') ?>" placeholder="Tên doanh nghiệp" maxlength="255"></div>
                    <div class="cv-register-two">
                        <div class="cv-register-field"><label class="cv-register-label" for="tax_code">Mã số thuế <em>*</em></label><input class="cv-register-control" id="tax_code" name="tax_code" value="<?= $oldValue('tax_code') ?>" placeholder="Mã số thuế"></div>
                        <div class="cv-register-field"><label class="cv-register-label" for="industry">Ngành nghề</label><input class="cv-register-control" id="industry" name="industry" value="<?= $oldValue('industry') ?>" placeholder="Ví dụ: Công nghệ"></div>
                    </div>
                    <div class="cv-register-two">
                        <div class="cv-register-field"><label class="cv-register-label" for="website">Website</label><input class="cv-register-control" id="website" name="website" value="<?= $oldValue('website') ?>" placeholder="https://..." maxlength="255"></div>
                        <div class="cv-register-field"><label class="cv-register-label" for="job_title">Chức danh</label><input class="cv-register-control" id="job_title" name="job_title" value="<?= $oldValue('job_title') ?>" placeholder="HR Manager"></div>
                    </div>
                </div>

                <div class="cv-register-field">
                    <label class="cv-register-label" for="full_name">Họ và tên đầy đủ <em>*</em></label>
                    <div class="cv-register-input-wrap"><span class="cv-register-input-icon">♙</span><input class="cv-register-control<?= $hasError('full_name') ?>" id="full_name" name="full_name" value="<?= $oldValue('full_name') ?>" placeholder="Nguyễn Văn A" autocomplete="name" maxlength="255" required></div>
                    <?= $fieldError('full_name') ?>
                </div>
                <div class="cv-register-two">
                    <div class="cv-register-field">
                        <label class="cv-register-label" for="email">Địa chỉ Email <em>*</em></label>
                        <div class="cv-register-input-wrap"><span class="cv-register-input-icon">✉</span><input type="email" class="cv-register-control<?= $hasError('email') ?>" id="email" name="email" value="<?= $oldValue('email') ?>" placeholder="name@company.com" autocomplete="email" maxlength="100" required></div>
                        <?= $fieldError('email') ?>
                    </div>
                    <div class="cv-register-field">
                        <label class="cv-register-label" for="phone">Số điện thoại liên hệ</label>
                        <div class="cv-register-input-wrap"><span class="cv-register-input-icon">♧</span><input type="tel" class="cv-register-control<?= $hasError('phone') ?>" id="phone" name="phone" value="<?= $oldValue('phone') ?>" placeholder="0912 345 678" autocomplete="tel" maxlength="20"></div>
                        <?= $fieldError('phone') ?>
                    </div>
                </div>
                <div class="cv-register-field">
                    <label class="cv-register-label" for="password">Mật khẩu bảo mật <em>*</em></label>
                    <div class="cv-register-input-wrap"><span class="cv-register-input-icon">♙</span><input type="password" class="cv-register-control<?= $hasError('password') ?>" id="password" name="password" placeholder="Tối thiểu 8 ký tự..." autocomplete="new-password" minlength="8" maxlength="72" required><button class="cv-register-toggle" type="button" data-toggle-password="password" aria-label="Hiện mật khẩu">◉</button></div>
                    <?= $fieldError('password') ?>
                </div>
                <div class="cv-register-strength" aria-live="polite">
                    <div class="cv-register-strength-head"><span>Độ mạnh mật khẩu:</span><strong id="cvPasswordStrength">Chưa nhập</strong></div>
                    <div class="cv-register-strength-track">
                        <div class="cv-register-strength-fill" id="cvPasswordBar"></div>
                    </div>
                    <div class="cv-register-rules">
                        <span class="cv-register-rule" data-rule="length">Ít nhất 8 ký tự</span>
                        <span class="cv-register-rule" data-rule="number">Có chứa ít nhất 1 chữ số</span>
                        <span class="cv-register-rule" data-rule="special">Chứa ký tự đặc biệt (@, #, $,...)</span>
                        <span class="cv-register-rule" data-rule="case">Chứa hoa và chữ thường</span>
                    </div>
                </div>
                <div class="cv-register-field">
                    <label class="cv-register-label" for="password_confirmation">Xác nhận lại mật khẩu <em>*</em></label>
                    <div class="cv-register-input-wrap"><span class="cv-register-input-icon">⟲</span><input type="password" class="cv-register-control<?= $hasError('password_confirmation') ?>" id="password_confirmation" name="password_confirmation" placeholder="Nhập lại chính xác mật khẩu" autocomplete="new-password" required><button class="cv-register-toggle" type="button" data-toggle-password="password_confirmation" aria-label="Hiện mật khẩu">◉</button></div>
                    <?= $fieldError('password_confirmation') ?>
                </div>

                <label class="cv-register-check"><input type="checkbox" name="terms_accepted" value="1" required <?= $checked('terms_accepted') ?>><span>Tôi đồng ý với Điều khoản dịch vụ và Chính sách quyền riêng tư của CVSmart AI. <em style="color:#e13b55">*</em></span></label>
                <?php if ($message = errors('terms_accepted')): ?><div class="cv-register-error"><?= e($message) ?></div><?php endif; ?>
                <label class="cv-register-check"><input type="checkbox" name="marketing_opt_in" value="1" <?= $checked('marketing_opt_in', true) ?>><span>Nhận thông báo việc làm phù hợp và mẹo phỏng vấn hàng tuần qua email cá nhân.</span></label>

                <button type="submit" class="cv-register-submit">Tạo tài khoản miễn phí ngay <span aria-hidden="true">→</span></button>
            </form>
            <p class="cv-register-login">Đã có tài khoản? <a href="<?= e($loginUrl) ?>">Đăng nhập tại đây</a></p>
        </section>

        <aside class="cv-register-aside">
            <section class="cv-register-feature">
                <div class="cv-register-hero"><span class="cv-register-hero-badge">◉ &nbsp;99.4% Vượt qua hệ thống ATS</span>
                    <h3>Cơ hội việc làm rộng mở hơn</h3>
                </div>
                <div class="cv-register-benefits">
                    <div class="cv-register-benefit"><span class="cv-register-benefit-icon">▣</span>
                        <div><strong>Chấm điểm ATS chuẩn xác</strong>
                            <p>Phân tích từ khóa so với bản mô tả công việc (JD), chỉ rõ lỗi chính tả và định dạng.</p>
                        </div>
                    </div>
                    <div class="cv-register-benefit"><span class="cv-register-benefit-icon">♧</span>
                        <div><strong>Đề xuất viết lại thành tích</strong>
                            <p>Tự động cấu trúc bullet points theo mô hình STAR/XYZ chuẩn các tập đoàn đa quốc gia.</p>
                        </div>
                    </div>
                    <div class="cv-register-benefit"><span class="cv-register-benefit-icon">▤</span>
                        <div><strong>Xuất PDF bảo mật, chuyên nghiệp</strong>
                            <p>Mẫu CV được thiết kế tối ưu hóa mật độ đọc của HR và phần mềm quét tự động.</p>
                        </div>
                    </div>
                </div>
            </section>
            <section class="cv-register-review">
                <div class="cv-register-rating">★★★★★ <strong>4.9/5 từ 20,000+ ứng viên</strong></div>
                <p class="cv-register-quote">“Nhờ 3 lượt phân tích CV miễn phí lúc mới đăng ký, tôi phát hiện ra hồ sơ cũ của mình bị chấm 35 điểm do lỗi font bảng biểu. Sau khi sửa theo gợi ý AI, tôi nhận được 2 lời mời phỏng vấn chỉ sau 1 tuần!”</p>
                <div class="cv-register-reviewer"><span class="cv-register-avatar">👩🏻</span><span><strong>Hoàng Thùy Linh</strong>Product Manager tại Tech Corp</span></div>
            </section>
        </aside>
    </div>
</div>

<script>
    (() => {
        const form = document.getElementById('cvRegisterForm');
        if (!form) return;
        const password = document.getElementById('password');
        const confirmation = document.getElementById('password_confirmation');
        const bar = document.getElementById('cvPasswordBar');
        const strength = document.getElementById('cvPasswordStrength');
        const recruiterFields = document.getElementById('cvRecruiterFields');
        const updateRole = () => {
            const recruiter = form.querySelector('input[name="role"]:checked')?.value === 'recruiter';
            recruiterFields.classList.toggle('show', recruiter);
            ['company_name', 'tax_code'].forEach(id => document.getElementById(id).required = recruiter);
        };
        form.querySelectorAll('input[name="role"]').forEach(input => input.addEventListener('change', updateRole));
        updateRole();

        const updateStrength = () => {
            const value = password.value;
            const checks = {
                length: value.length >= 8,
                number: /\d/.test(value),
                special: /[^A-Za-z0-9]/.test(value),
                case: /[a-z]/.test(value) && /[A-Z]/.test(value)
            };
            Object.entries(checks).forEach(([key, valid]) => document.querySelector(`[data-rule="${key}"]`).classList.toggle('valid', valid));
            const score = Object.values(checks).filter(Boolean).length;
            bar.style.width = `${score * 25}%`;
            strength.textContent = value.length === 0 ? 'Chưa nhập' : ['Yếu', 'Yếu', 'Trung bình', 'Tốt', 'Rất mạnh'][score];
        };
        password.addEventListener('input', updateStrength);
        document.querySelectorAll('[data-toggle-password]').forEach(button => button.addEventListener('click', () => {
            const field = document.getElementById(button.dataset.togglePassword);
            field.type = field.type === 'password' ? 'text' : 'password';
            button.setAttribute('aria-label', field.type === 'password' ? 'Hiện mật khẩu' : 'Ẩn mật khẩu');
        }));
        form.addEventListener('submit', event => {
            const rulesPassed = password.value.length >= 8 && /\d/.test(password.value) && /[^A-Za-z0-9]/.test(password.value) && /[a-z]/.test(password.value) && /[A-Z]/.test(password.value);
            if (!rulesPassed) {
                event.preventDefault();
                password.focus();
                strength.textContent = 'Cần đáp ứng đủ 4 tiêu chí';
            } else if (password.value !== confirmation.value) {
                event.preventDefault();
                confirmation.setCustomValidity('Mật khẩu nhập lại không khớp.');
                confirmation.reportValidity();
            } else confirmation.setCustomValidity('');
        });
        confirmation.addEventListener('input', () => confirmation.setCustomValidity(''));
    })();
</script>