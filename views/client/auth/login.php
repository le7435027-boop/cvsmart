<?php

/** Trang đăng nhập CVSmart AI. Dùng AuthController::login(). */
$loginUrl = url('login');
$registerUrl = url('register');
$oldEmail = e((string) old('email', ''));
$fieldError = static function (string $key): string {
    $message = errors($key);
    return $message ? '<div class="cv-login-error">' . e((string) $message) . '</div>' : '';
};
?>
<style>
    body:has(.cv-login-page) {
        background: #f8f7ff
    }

    body:has(.cv-login-page)>nav,
    body:has(.cv-login-page) .container>h1 {
        display: none !important
    }

    body:has(.cv-login-page) .container {
        max-width: 1180px !important;
        width: calc(100% - 32px);
        padding: 0 !important
    }

    body:has(.cv-login-page) .container>.row {
        margin: 0
    }

    .cv-login-page {
        --purple: #3826d9;
        --purple2: #762be8;
        --ink: #151d33;
        --muted: #626a80;
        max-width: 1080px;
        margin: 22px auto 36px;
        color: var(--ink);
        font-family: Inter, "Segoe UI", Arial, sans-serif
    }

    .cv-login-page * {
        box-sizing: border-box
    }

    .cv-login-layout {
        display: grid;
        grid-template-columns: minmax(0, 1.15fr) minmax(360px, .85fr);
        gap: 42px;
        align-items: center;
        min-height: 690px
    }

    .cv-login-brand {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 38px
    }

    .cv-login-logo {
        width: 40px;
        height: 40px;
        border-radius: 12px;
        background: linear-gradient(135deg, #5144ee, #3826d9);
        color: #fff;
        display: grid;
        place-items: center;
        font-size: 22px;
        box-shadow: 0 4px 9px #3826d933
    }

    .cv-login-brand strong {
        display: block;
        font-size: 17px;
        line-height: 1.2
    }

    .cv-login-brand strong span {
        color: #5137e8
    }

    .cv-login-brand small {
        display: block;
        font-size: 10px;
        letter-spacing: .35px;
        color: #50566a;
        margin-top: 3px
    }

    .cv-login-pill {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: #e4e8ff;
        color: #4a40db;
        border-radius: 30px;
        padding: 7px 13px;
        font-size: 11px;
        font-weight: 600;
        margin-bottom: 24px
    }

    .cv-login-pill:before {
        content: "✿";
        font-size: 13px
    }

    .cv-login-intro h1 {
        font-size: 40px;
        line-height: 1.24;
        letter-spacing: -1.5px;
        font-weight: 800;
        margin: 0 0 24px;
        color: #151d33
    }

    .cv-login-intro h1 span {
        color: #482de0
    }

    .cv-login-description {
        font-size: 15px;
        line-height: 1.75;
        color: #565d70;
        max-width: 500px;
        margin: 0 0 26px
    }

    .cv-login-stats {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 14px;
        margin-bottom: 26px
    }

    .cv-login-stat {
        padding: 18px 16px;
        background: #fff9;
        border: 1px solid #eeedfa;
        border-radius: 13px;
        box-shadow: 0 3px 8px #26254b08
    }

    .cv-login-stat strong {
        display: block;
        font-size: 29px;
        line-height: 1.15;
        color: #5144e8;
        margin-bottom: 5px
    }

    .cv-login-stat:nth-child(2) strong {
        color: #792de8
    }

    .cv-login-stat span {
        font-size: 11px;
        color: #3f4558
    }

    .cv-login-testimonial {
        background: #fff9;
        border: 1px solid #eeedfa;
        border-radius: 14px;
        padding: 19px 20px;
        box-shadow: 0 4px 10px #26254b0b
    }

    .cv-login-rating {
        color: #762be8;
        font-size: 16px;
        letter-spacing: 2px
    }

    .cv-login-rating small {
        font-size: 11px;
        letter-spacing: 0;
        color: #40465a;
        margin-left: 8px
    }

    .cv-login-quote {
        font-size: 12px;
        line-height: 1.7;
        font-style: italic;
        color: #343b51;
        margin: 10px 0 13px
    }

    .cv-login-person {
        display: flex;
        align-items: center;
        gap: 10px;
        font-size: 10px;
        color: #626a80
    }

    .cv-login-avatar {
        width: 38px;
        height: 38px;
        border-radius: 50%;
        background: #e5e8f7;
        display: grid;
        place-items: center;
        font-size: 19px
    }

    .cv-login-person strong {
        display: block;
        color: #202943;
        font-size: 11px;
        margin-bottom: 2px
    }

    .cv-login-security {
        display: flex;
        gap: 20px;
        flex-wrap: wrap;
        margin-top: 46px;
        color: #52596c;
        font-size: 10px
    }

    .cv-login-security span:before {
        content: "◈";
        color: #4b36e5;
        margin-right: 6px
    }

    .cv-login-card {
        background: #fff;
        border-radius: 16px;
        padding: 38px 36px 34px;
        box-shadow: 0 14px 28px #24223b1a
    }

    .cv-login-card h2 {
        font-size: 23px;
        line-height: 1.3;
        font-weight: 800;
        margin: 0 0 5px;
        color: #151d33
    }

    .cv-login-subtitle {
        font-size: 12px;
        color: #626a80;
        line-height: 1.6;
        margin: 0 0 20px
    }

    .cv-login-social {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 7px;
        margin-bottom: 10px
    }

    .cv-login-social button {
        height: 45px;
        border: 0;
        border-radius: 12px;
        background: #f1f2ff;
        color: #202943;
        font-size: 12px;
        font-weight: 600;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 9px;
        cursor: not-allowed;
        opacity: .9
    }

    .cv-login-social .google {
        grid-column: 1/-1
    }

    .cv-login-social b {
        font-size: 17px
    }

    .cv-login-google {
        font-weight: 900;
        background: conic-gradient(from -45deg, #4285f4 0 25%, #34a853 0 50%, #fbbc05 0 75%, #ea4335 0);
        background-clip: text;
        -webkit-text-fill-color: transparent
    }

    .cv-login-linkedin {
        color: #3730d9
    }

    .cv-login-github {
        color: #202943
    }

    .cv-login-divider {
        display: flex;
        align-items: center;
        gap: 12px;
        color: #81869a;
        font-size: 10px;
        margin: 17px 0
    }

    .cv-login-divider:before,
    .cv-login-divider:after {
        content: "";
        height: 1px;
        background: #e5e6f5;
        flex: 1
    }

    .cv-login-field {
        margin-bottom: 16px
    }

    .cv-login-label {
        display: block;
        font-size: 11px;
        font-weight: 600;
        color: #202943;
        margin: 0 0 7px
    }

    .cv-login-label em {
        font-style: normal;
        color: #df3e54
    }

    .cv-login-input-wrap {
        position: relative
    }

    .cv-login-input {
        width: 100%;
        height: 45px;
        border: 1px solid transparent;
        border-radius: 12px;
        background: #f1f2ff;
        padding: 0 14px 0 43px;
        color: #202943;
        font-size: 13px;
        outline: none;
        transition: .18s
    }

    .cv-login-input::placeholder {
        color: #969daf
    }

    .cv-login-input:focus {
        border-color: #9a8dff;
        background: #fff;
        box-shadow: 0 0 0 3px #6c54f01a
    }

    .cv-login-input.is-invalid {
        border-color: #dc5268
    }

    .cv-login-input-icon {
        position: absolute;
        left: 14px;
        top: 50%;
        transform: translateY(-50%);
        font-size: 15px;
        color: #51566b;
        pointer-events: none
    }

    .cv-login-toggle {
        position: absolute;
        right: 11px;
        top: 50%;
        transform: translateY(-50%);
        border: 0;
        background: transparent;
        color: #555b70;
        padding: 5px;
        cursor: pointer;
        font-size: 15px
    }

    .cv-login-error {
        font-size: 11px;
        color: #d02f4c;
        margin: 5px 2px 0
    }

    .cv-login-alert {
        background: #fff0f1;
        color: #b52d46;
        border: 1px solid #ffd9df;
        border-radius: 9px;
        padding: 10px 12px;
        font-size: 11px;
        margin: 0 0 14px
    }

    .cv-login-options {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin: 4px 0 20px;
        font-size: 11px;
        color: #62677a
    }

    .cv-login-remember {
        display: flex;
        align-items: center;
        gap: 8px
    }

    .cv-login-remember input {
        width: 16px;
        height: 16px;
        margin: 0;
        accent-color: #3826d9
    }

    .cv-login-options a,
    .cv-login-register a {
        color: #3826d9;
        font-weight: 600;
        text-decoration: none
    }

    .cv-login-forgot {
        color: #3826d9;
        font-weight: 600;
        cursor: default
    }

    .cv-login-submit {
        width: 100%;
        height: 48px;
        border: 0;
        border-radius: 12px;
        color: #fff;
        font-weight: 700;
        font-size: 13px;
        background: linear-gradient(100deg, #5144e8, #762be8);
        box-shadow: 0 7px 13px #4b2cce35;
        cursor: pointer;
        transition: transform .18s, box-shadow .18s
    }

    .cv-login-submit:hover {
        transform: translateY(-1px);
        box-shadow: 0 10px 18px #4b2cce45
    }

    .cv-login-register {
        text-align: center;
        color: #62677a;
        font-size: 12px;
        margin: 23px 0 15px
    }

    .cv-login-terms {
        border-top: 1px solid #eeeef7;
        padding-top: 10px;
        text-align: center;
        color: #85899a;
        font-size: 10px;
        line-height: 1.6;
        margin: 0
    }

    @media(max-width:900px) {
        .cv-login-layout {
            grid-template-columns: 1fr minmax(330px, .9fr);
            gap: 24px
        }

        .cv-login-intro h1 {
            font-size: 34px
        }

        .cv-login-card {
            padding: 30px 25px
        }
    }

    @media(max-width:700px) {
        body:has(.cv-login-page) .container {
            width: calc(100% - 24px)
        }

        .cv-login-page {
            margin: 15px auto 28px
        }

        .cv-login-layout {
            grid-template-columns: 1fr;
            gap: 22px;
            min-height: 0
        }

        .cv-login-brand {
            margin-bottom: 20px
        }

        .cv-login-intro h1 {
            font-size: 31px
        }

        .cv-login-description {
            font-size: 13px;
            margin-bottom: 18px
        }

        .cv-login-stats {
            margin-bottom: 16px
        }

        .cv-login-testimonial {
            padding: 15px
        }

        .cv-login-security {
            margin-top: 18px
        }

        .cv-login-card {
            padding: 26px 22px
        }

        .cv-login-intro {
            padding: 0 4px
        }
    }

    @media(max-width:420px) {
        body:has(.cv-login-page) .container {
            width: calc(100% - 18px)
        }

        .cv-login-stats {
            gap: 8px
        }

        .cv-login-stat {
            padding: 14px 12px
        }

        .cv-login-stat strong {
            font-size: 25px
        }

        .cv-login-card {
            padding: 23px 17px
        }

        .cv-login-options {
            font-size: 10px
        }
    }
</style>
<div class="cv-login-page">
    <div class="cv-login-layout">
        <section class="cv-login-intro" aria-label="Giới thiệu CVSmart AI">
            <div class="cv-login-brand"><span class="cv-login-logo">✦</span><span><strong>CVSmart</strong><small>NEXT-GEN CAREER COPILOT</small></span></div>
            <div class="cv-login-pill">Công nghệ phân tích chuẩn ATS Quốc tế</div>
            <h1>Kiến tạo hồ sơ<br><span>chuẩn ATS số 1.</span><br></h1>
            <p class="cv-login-description">Tối ưu từ khóa theo tin tuyển dụng trong 10 giây, vượt qua 99.8% hệ thống sàng lọc của Fortune 500 và các tập đoàn công nghệ hàng đầu.</p>
            <div class="cv-login-stats">
                <div class="cv-login-stat"><strong>99.8%</strong><span>Tương thích ATS Harvard &amp; Taleo</span></div>
                <div class="cv-login-stat"><strong>150k+</strong><span>Ứng viên nhận offer thành công</span></div>
            </div>
            <div class="cv-login-testimonial">
                <div class="cv-login-rating">★★★★★ <small>5.0 / 5.0 Rating</small></div>
                <p class="cv-login-quote">“Nhờ tính năng ATS Matcher của CVSmart, CV của mình đã qua vòng hồ sơ Shopee và VNG ngay trong tuần đầu tiên nộp đơn.”</p>
                <div class="cv-login-person"><span class="cv-login-avatar">👩🏻‍💻</span><span><strong>Trần Mai Chi</strong>Senior Product Designer @ Fintech Hub</span></div>
            </div>
            <div class="cv-login-security"><span>Bảo mật SSL 256-bit</span><span>Chuẩn bảo vệ dữ liệu GDPR</span></div>
        </section>

        <section class="cv-login-card" aria-label="Đăng nhập">
            <h2>Chào mừng trở lại!</h2>
            <p class="cv-login-subtitle">Đăng nhập để tiếp tục quản lý và tạo CV tối ưu với AI</p>
            <div class="cv-login-social" aria-label="Đăng nhập mạng xã hội">
                <button class="google" type="button" disabled><b class="cv-login-google">G</b>Tiếp tục với Google</button>
                <button type="button" disabled><b class="cv-login-linkedin">in</b>LinkedIn</button>
                <button type="button" disabled><b class="cv-login-github">◉</b>GitHub</button>
            </div>
            <div class="cv-login-divider">HOẶC BẰNG EMAIL</div>
            <?php if (function_exists('flash') && ($loginError = flash('error'))): ?>
                <div class="cv-login-alert" role="alert"><?= e((string) $loginError) ?></div>
            <?php endif; ?>
            <form method="post" action="<?= e($loginUrl) ?>" autocomplete="on">
                <?= csrf_field() ?>
                <div class="cv-login-field">
                    <label class="cv-login-label" for="login_email">Email hoặc Số điện thoại <em>*</em></label>
                    <div class="cv-login-input-wrap"><span class="cv-login-input-icon">✉</span><input class="cv-login-input<?= errors('email') ? ' is-invalid' : '' ?>" type="text" id="login_email" name="email" value="<?= $oldEmail ?>" placeholder="name@company.com hoặc 0912..." autocomplete="username" required></div>
                    <?= $fieldError('email') ?>
                </div>
                <div class="cv-login-field">
                    <label class="cv-login-label" for="login_password">Mật khẩu <em>*</em></label>
                    <div class="cv-login-input-wrap"><span class="cv-login-input-icon">♙</span><input class="cv-login-input" style="padding-right:44px" type="password" id="login_password" name="password" placeholder="Tối thiểu 8 ký tự" autocomplete="current-password" required><button class="cv-login-toggle" type="button" id="cvLoginToggle" aria-label="Hiện mật khẩu">◉</button></div>
                    <?= $fieldError('password') ?>
                </div>
                <div class="cv-login-options"><label class="cv-login-remember"><input type="checkbox" name="remember" value="1"> Ghi nhớ đăng nhập</label><span class="cv-login-forgot" title="Chức năng khôi phục mật khẩu chưa được tích hợp">Quên mật khẩu?</span></div>
                <button class="cv-login-submit" type="submit">Đăng nhập ngay <span aria-hidden="true">➜</span></button>
            </form>
            <p class="cv-login-register">Chưa có tài khoản CVSmart AI? <a href="<?= e($registerUrl) ?>">Đăng ký ngay miễn phí</a></p>
            <p class="cv-login-terms">Việc tiếp tục đồng nghĩa với bạn chấp thuận Điều khoản dịch vụ và Chính sách bảo mật của CVSmart AI.</p>
        </section>
    </div>
</div>
<script>
    (() => {
        const button = document.getElementById('cvLoginToggle');
        const password = document.getElementById('login_password');
        if (!button || !password) return;
        button.addEventListener('click', () => {
            const show = password.type === 'password';
            password.type = show ? 'text' : 'password';
            button.setAttribute('aria-label', show ? 'Ẩn mật khẩu' : 'Hiện mật khẩu');
        });
    })();
</script>