<?php

/**
 * Thư viện mẫu CV công khai dành cho Guest và người dùng đã đăng nhập.
 * Dữ liệu được TemplateController truyền vào: $filters, $templates, $industries, $userTier.
 */
$filters   = is_array($filters ?? null) ? $filters : [];
$templates = is_array($templates ?? null) ? $templates : [];
$industries = is_array($industries ?? null) ? $industries : [];
$userTier  = (string)($userTier ?? 'free');

$h = static fn($value): string => e((string)($value ?? ''));
$templatesUrl = url('templates');
$loginUrl = url('login');
$registerUrl = url('register');
$pricingUrl = url('pricing');

$publishedCount = count($templates);
$selectedTier = (string)($filters['tier'] ?? '');
$selectedLayout = (string)($filters['layout'] ?? '');
$selectedIndustry = (string)($filters['industry_id'] ?? '');
$selectedSort = (string)($filters['sort'] ?? 'popular');
$keyword = (string)($filters['q'] ?? '');

$formatUsage = static function ($count): string {
    $count = (int)$count;
    if ($count >= 1000) return number_format($count / 1000, 1, ',', '.') . 'k';
    return number_format($count, 0, ',', '.');
};
?>
<style>
    body:has(.cv-library-page) {
        background: #f8f7ff;
        color: #182039;
    }

    body:has(.cv-library-page)>nav,
    body:has(.cv-library-page) .container>h1 {
        display: none !important;
    }

    body:has(.cv-library-page) .container {
        width: 100%;
        max-width: 100% !important;
        padding: 0 !important;
    }

    body:has(.cv-library-page) .container>.row {
        margin: 0;
    }

    .cv-library-page {
        --cv-purple: #402bdc;
        --cv-violet: #7938e8;
        --cv-ink: #182039;
        --cv-muted: #747b91;
        --cv-line: #e9e9f5;
        font-family: Inter, "Segoe UI", Arial, sans-serif;
        color: var(--cv-ink);
        overflow: hidden
    }

    .cv-library-page * {
        box-sizing: border-box
    }

    .cv-wrap {
        width: min(1180px, calc(100% - 42px));
        margin: auto
    }

    .cv-topline {
        background: #f0efff;
        color: #5144c9;
        font-size: 11px;
        padding: 8px 0
    }

    .cv-topline .cv-wrap {
        display: flex;
        justify-content: space-between;
        gap: 12px;
        align-items: center
    }

    .cv-header {
        height: 68px;
        background: #fff;
        border-bottom: 1px solid #eeeef7;
        display: flex;
        align-items: center
    }

    .cv-header-inner {
        display: flex;
        align-items: center;
        gap: 30px
    }

    .cv-brand {
        display: flex;
        align-items: center;
        gap: 9px;
        text-decoration: none;
        color: var(--cv-ink);
        white-space: nowrap
    }

    .cv-brand-mark {
        width: 37px;
        height: 37px;
        border-radius: 12px;
        background: linear-gradient(135deg, #5141e9, #7d37e9);
        color: white;
        display: grid;
        place-items: center;
        font-size: 19px;
        box-shadow: 0 5px 12px #5842df30
    }

    .cv-brand b {
        display: block;
        font-size: 15px;
        line-height: 1.1
    }

    .cv-brand b span {
        color: #6540e6
    }

    .cv-brand small {
        display: block;
        color: #85899b;
        font-size: 9px;
        margin-top: 4px
    }

    .cv-nav {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 24px;
        flex: 1
    }

    .cv-nav a,
    .cv-header-actions a {
        font-size: 11px;
        font-weight: 650;
        color: #555c70;
        text-decoration: none;
        white-space: nowrap
    }

    .cv-nav a:hover,
    .cv-header-actions a:hover {
        color: var(--cv-purple)
    }

    .cv-header-actions {
        display: flex;
        align-items: center;
        gap: 16px
    }

    .cv-button {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        padding: 10px 15px;
        border-radius: 10px;
        text-decoration: none;
        font-size: 11px;
        font-weight: 750;
        border: 0;
        cursor: pointer;
        transition: .18s
    }

    .cv-button-primary {
        background: linear-gradient(100deg, #4433e1, #7834e8);
        color: #fff !important;
        box-shadow: 0 5px 12px #5034db25
    }

    .cv-button-primary:hover {
        color: #fff;
        transform: translateY(-1px);
        box-shadow: 0 8px 16px #5034db35
    }

    .cv-button-soft {
        background: #efefff;
        color: #4937d6 !important
    }

    .cv-avatar {
        width: 32px;
        height: 32px;
        border-radius: 50%;
        background: #eceaff;
        color: #4a38dc;
        display: grid;
        place-items: center
    }

    .cv-hero {
        padding: 34px 0 25px;
        text-align: center;
        background: linear-gradient(120deg, #faf9ff, #f2f1ff 70%, #faf5ff)
    }

    .cv-pill {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 7px 13px;
        border-radius: 30px;
        background: #fff;
        border: 1px solid #e7e5ff;
        color: #4a38d8;
        font-size: 10px;
        font-weight: 800;
        letter-spacing: .25px
    }

    .cv-hero h2 {
        font-size: clamp(25px, 3vw, 35px);
        font-weight: 850;
        letter-spacing: -1px;
        margin: 13px 0 7px
    }

    .cv-hero-copy {
        font-size: 12px;
        line-height: 1.7;
        color: #70778d;
        max-width: 730px;
        margin: 0 auto
    }

    .cv-searchbar {
        max-width: 850px;
        margin: 22px auto 13px;
        display: grid;
        grid-template-columns: minmax(220px, 1fr) 190px auto;
        gap: 8px
    }

    .cv-search-input,
    .cv-search-select {
        height: 42px;
        border: 1px solid #e5e5f2;
        background: #fff;
        border-radius: 10px;
        padding: 0 13px;
        font-size: 11px;
        color: #3c4359;
        outline: none;
        min-width: 0
    }

    .cv-search-input:focus,
    .cv-search-select:focus {
        border-color: #a69bf5;
        box-shadow: 0 0 0 3px #5e4be716
    }

    .cv-search-button {
        height: 42px;
        padding: 0 19px
    }

    .cv-filter-chips {
        display: flex;
        justify-content: center;
        flex-wrap: wrap;
        gap: 8px;
        margin: 13px auto 0
    }

    .cv-chip {
        border: 1px solid #e7e7f1;
        background: #fff;
        border-radius: 30px;
        padding: 8px 13px;
        color: #5d6478;
        text-decoration: none;
        font-size: 10px;
        font-weight: 650
    }

    .cv-chip.active,
    .cv-chip:hover {
        background: #4431d9;
        border-color: #4431d9;
        color: #fff
    }

    .cv-stats {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 10px;
        max-width: 900px;
        margin: 25px auto 0;
        text-align: left
    }

    .cv-stat {
        background: #fff;
        border: 1px solid #eeeef7;
        border-radius: 12px;
        padding: 14px 16px;
        display: flex;
        align-items: center;
        gap: 11px;
        box-shadow: 0 4px 14px #24243b06
    }

    .cv-stat-icon {
        width: 32px;
        height: 32px;
        flex: 0 0 32px;
        border-radius: 9px;
        background: #f0efff;
        color: #5140dd;
        display: grid;
        place-items: center;
        font-size: 15px
    }

    .cv-stat b {
        display: block;
        font-size: 12px;
        color: #252b40
    }

    .cv-stat small {
        font-size: 10px;
        color: #858b9e;
        line-height: 1.4
    }

    .cv-section {
        padding: 34px 0 40px
    }

    .cv-section-heading {
        display: flex;
        justify-content: space-between;
        align-items: flex-end;
        gap: 16px;
        margin-bottom: 17px
    }

    .cv-eyebrow {
        font-size: 10px;
        color: #5646d8;
        font-weight: 800;
        letter-spacing: .5px;
        text-transform: uppercase
    }

    .cv-section-heading h2 {
        font-size: 22px;
        font-weight: 850;
        letter-spacing: -.5px;
        margin: 5px 0 3px
    }

    .cv-section-heading p {
        font-size: 11px;
        color: #7b8193;
        margin: 0
    }

    .cv-sort {
        display: flex;
        align-items: center;
        gap: 7px;
        color: #777e91;
        font-size: 10px;
        white-space: nowrap
    }

    .cv-sort select {
        border: 1px solid #e8e8f2;
        background: white;
        border-radius: 8px;
        padding: 8px 10px;
        color: #444b60;
        font-size: 10px
    }

    .cv-template-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 18px
    }

    .cv-template-card {
        background: #fff;
        border: 1px solid #ececf5;
        border-radius: 14px;
        overflow: hidden;
        box-shadow: 0 5px 18px #29264b08;
        transition: .2s;
        min-width: 0
    }

    .cv-template-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 12px 26px #29264b12
    }

    .cv-template-art {
        height: 258px;
        background: linear-gradient(135deg, #e9eaf3, #dfe2ef);
        position: relative;
        display: flex;
        justify-content: center;
        align-items: flex-end;
        padding: 13px 22px 0;
        overflow: hidden
    }

    .cv-template-art:before {
        content: "";
        position: absolute;
        inset: 0;
        background: radial-gradient(circle at 20% 20%, #ffffff9c, transparent 40%), linear-gradient(120deg, #ffffff20, #353d5b0b)
    }

    .cv-template-art[data-tone="blue"] {
        background: linear-gradient(135deg, #e2edf8, #c3d0e2)
    }

    .cv-template-art[data-tone="violet"] {
        background: linear-gradient(135deg, #eee8fa, #d7c9ef)
    }

    .cv-template-art[data-tone="teal"] {
        background: linear-gradient(135deg, #e0efeb, #c6ded9)
    }

    .cv-art-label {
        position: absolute;
        z-index: 2;
        top: 12px;
        left: 12px;
        background: #4432d9;
        color: white;
        border-radius: 6px;
        padding: 6px 9px;
        font-size: 9px;
        font-weight: 800;
        box-shadow: 0 3px 8px #29204a24
    }

    .cv-art-score {
        position: absolute;
        z-index: 2;
        right: 12px;
        top: 13px;
        background: #fff;
        color: #394057;
        border-radius: 6px;
        padding: 5px 7px;
        font-size: 9px;
        font-weight: 750
    }

    .cv-paper {
        position: relative;
        z-index: 1;
        width: 76%;
        height: 92%;
        background: #fff;
        box-shadow: 0 5px 18px #252b4430;
        padding: 17px 15px 12px;
        overflow: hidden;
        color: #273047
    }

    .cv-paper.two-col {
        width: 82%;
        display: grid;
        grid-template-columns: 34% 1fr;
        gap: 10px;
        padding: 0
    }

    .cv-paper-side {
        background: #edf0f8;
        padding: 17px 9px
    }

    .cv-paper-name {
        font-family: Georgia, serif;
        font-size: 13px;
        font-weight: 800;
        text-align: center;
        letter-spacing: .7px;
        border-bottom: 2px solid #2e3545;
        padding-bottom: 7px;
        margin-bottom: 9px
    }

    .cv-paper-role {
        text-align: center;
        font-size: 6px;
        letter-spacing: 1px;
        margin-bottom: 9px;
        color: #687087
    }

    .cv-paper-section {
        font-size: 7px;
        font-weight: 850;
        letter-spacing: .6px;
        border-bottom: 1px solid #687087;
        padding-bottom: 3px;
        margin: 8px 0 5px
    }

    .cv-paper-line {
        height: 3px;
        border-radius: 4px;
        background: #c9ced9;
        margin: 4px 0
    }

    .cv-paper-line.dark {
        background: #81899b
    }

    .cv-paper-line.short {
        width: 58%
    }

    .cv-paper-line.mid {
        width: 78%
    }

    .cv-paper-side .cv-paper-line {
        height: 3px;
        background: #b8c2d3;
        margin: 5px 0
    }

    .cv-template-info {
        padding: 13px 14px 15px
    }

    .cv-template-title-row {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 8px
    }

    .cv-template-title {
        font-size: 13px;
        font-weight: 850;
        color: #252c42;
        margin: 0
    }

    .cv-free-label {
        font-size: 9px;
        font-weight: 750;
        color: #0b806d;
        background: #e5f7f2;
        border-radius: 5px;
        padding: 5px 7px;
        white-space: nowrap
    }

    .cv-template-desc {
        font-size: 10px;
        color: #7a8193;
        line-height: 1.55;
        margin: 7px 0 10px;
        min-height: 32px
    }

    .cv-template-meta {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px
    }

    .cv-color-dots {
        display: flex;
        align-items: center;
        gap: 5px
    }

    .cv-color-dots span {
        width: 11px;
        height: 11px;
        border-radius: 50%;
        display: block;
        border: 1px solid #00000012
    }

    .cv-card-actions {
        display: flex;
        gap: 7px;
        align-items: center
    }

    .cv-card-actions a {
        font-size: 10px;
        font-weight: 750;
        text-decoration: none;
        color: #4a39d8
    }

    .cv-card-actions a:hover {
        text-decoration: underline
    }

    .cv-empty {
        grid-column: 1/-1;
        text-align: center;
        background: #fff;
        border: 1px dashed #dcdcf0;
        border-radius: 14px;
        padding: 45px 20px;
        color: #777e91
    }

    .cv-empty strong {
        display: block;
        color: #333a50;
        margin-bottom: 5px
    }

    .cv-ats-section {
        background: linear-gradient(120deg, #f0efff, #f6f3ff);
        padding: 38px 0
    }

    .cv-ats-heading {
        text-align: center;
        margin-bottom: 22px
    }

    .cv-ats-heading h2 {
        font-size: 22px;
        font-weight: 850;
        margin: 7px 0
    }

    .cv-ats-heading p {
        font-size: 11px;
        color: #70778c;
        max-width: 760px;
        margin: auto;
        line-height: 1.6
    }

    .cv-compare {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 18px
    }

    .cv-compare-card {
        background: #fff;
        border: 1px solid #e9e8f4;
        border-radius: 14px;
        padding: 19px;
        box-shadow: 0 5px 16px #29264b08
    }

    .cv-compare-title {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 8px;
        margin-bottom: 15px;
        font-size: 12px;
        font-weight: 850
    }

    .cv-compare-title span {
        font-size: 10px;
        border-radius: 6px;
        padding: 6px 8px;
        background: #fff0ed;
        color: #c24c43
    }

    .cv-compare-card.good .cv-compare-title span {
        background: #eeeaff;
        color: #5742dc
    }

    .cv-compare-item {
        padding: 11px 12px;
        border-radius: 9px;
        background: #f8f7fc;
        margin-top: 8px
    }

    .cv-compare-item b {
        font-size: 10px;
        display: block;
        margin-bottom: 4px
    }

    .cv-compare-item p {
        font-size: 9px;
        color: #777e91;
        line-height: 1.5;
        margin: 0
    }

    .cv-verify {
        margin-top: 16px;
        background: #fff;
        border: 1px solid #e8e7f4;
        border-radius: 10px;
        padding: 13px 16px;
        display: flex;
        justify-content: space-between;
        gap: 10px;
        font-size: 10px;
        color: #646b80
    }

    .cv-verify a {
        color: #4c39d9;
        font-weight: 750;
        text-decoration: none;
        white-space: nowrap
    }

    .cv-cta {
        margin: 38px auto;
        background: linear-gradient(105deg, #4333df, #7835e8);
        border-radius: 18px;
        padding: 27px 30px;
        color: #fff;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 18px;
        box-shadow: 0 12px 28px #5035d52a
    }

    .cv-cta h2 {
        font-size: 19px;
        font-weight: 850;
        margin: 7px 0
    }

    .cv-cta p {
        font-size: 10px;
        line-height: 1.6;
        color: #e8e4ff;
        margin: 0;
        max-width: 590px
    }

    .cv-cta-actions {
        display: flex;
        gap: 9px;
        flex-wrap: wrap
    }

    .cv-cta .cv-button {
        background: #fff;
        color: #4935d9 !important
    }

    .cv-cta .cv-button-outline {
        background: #ffffff20;
        color: #fff !important;
        border: 1px solid #ffffff55
    }

    .cv-footer {
        background: #fff;
        border-top: 1px solid #ededf5;
        padding: 30px 0 18px
    }

    .cv-footer-grid {
        display: grid;
        grid-template-columns: 1.4fr 1fr 1fr 1fr;
        gap: 25px
    }

    .cv-footer h4 {
        font-size: 11px;
        font-weight: 850;
        margin: 0 0 11px
    }

    .cv-footer p,
    .cv-footer a {
        font-size: 10px;
        line-height: 1.7;
        color: #7b8192;
        text-decoration: none
    }

    .cv-footer a {
        display: block;
        margin: 4px 0
    }

    .cv-footer a:hover {
        color: #4c39d9
    }

    .cv-footer-bottom {
        border-top: 1px solid #eeeef5;
        margin-top: 20px;
        padding-top: 14px;
        display: flex;
        justify-content: space-between;
        gap: 10px;
        font-size: 9px;
        color: #8b90a0
    }

    @media(max-width:900px) {
        .cv-nav {
            gap: 12px
        }

        .cv-nav a {
            font-size: 10px
        }

        .cv-template-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr))
        }

        .cv-template-art {
            height: 245px
        }
    }

    @media(max-width:650px) {
        .cv-topline .cv-wrap {
            justify-content: center;
            text-align: center
        }

        .cv-topline .cv-wrap span:last-child {
            display: none
        }

        .cv-header {
            height: auto;
            padding: 12px 0
        }

        .cv-header-inner {
            flex-wrap: wrap;
            gap: 12px
        }

        .cv-nav {
            order: 3;
            flex-basis: 100%;
            justify-content: flex-start;
            overflow: auto;
            padding: 5px 0
        }

        .cv-header-actions {
            margin-left: auto
        }

        .cv-header-actions>a:not(.cv-button) {
            display: none
        }

        .cv-searchbar {
            grid-template-columns: 1fr
        }

        .cv-stats {
            grid-template-columns: repeat(2, 1fr)
        }

        .cv-section-heading {
            align-items: flex-start;
            flex-direction: column
        }

        .cv-template-grid {
            grid-template-columns: 1fr
        }

        .cv-template-art {
            height: 300px
        }

        .cv-compare {
            grid-template-columns: 1fr
        }

        .cv-cta {
            align-items: flex-start;
            flex-direction: column
        }

        .cv-footer-grid {
            grid-template-columns: 1fr 1fr
        }

        .cv-footer-bottom {
            flex-direction: column
        }

        .cv-wrap {
            width: min(100% - 28px, 1180px)
        }
    }
</style>

<div class="cv-library-page">
    <div class="cv-topline">
        <div class="cv-wrap">
            <span>● Bạn đang trải nghiệm chế độ Khách (Guest) – Dùng thử miễn phí không cần đăng ký tài khoản</span>
            <span>◎ Chuẩn Harvard ATS &nbsp; | &nbsp; Lưu bản nháp trực tuyến</span>
        </div>
    </div>

    <header class="cv-header">
        <div class="cv-wrap cv-header-inner">
            <a class="cv-brand" href="<?= $h(url('')) ?>">
                <span class="cv-brand-mark">✦</span>
                <span><b>CVSmart <span>AI</span></b><small>Guest Workspace</small></span>
            </a>
            <nav class="cv-nav">
                <a href="<?= $h(url('')) ?>">Trang chủ</a>
                <a href="<?= $h(url('templates')) ?>">Mẫu CV nổi bật</a>
                <a href="<?= $h(url('register')) ?>">Tạo thử CV với AI</a>
                <a href="<?= $h(url('jobs')) ?>">Tìm năng AI</a>
                <a href="<?= $h(url('pricing')) ?>">Bảng giá</a>
            </nav>
            <div class="cv-header-actions">
                <a href="<?= $h($loginUrl) ?>">Đăng nhập</a>
                <a class="cv-button cv-button-primary" href="<?= $h($registerUrl) ?>">✧ Tạo CV ngay</a>
                <span class="cv-avatar">♙</span>
            </div>
        </div>
    </header>

    <section class="cv-hero">
        <div class="cv-wrap">
            <span class="cv-pill">● THƯ VIỆN MỞ CHO KHÁCH (GUEST OPEN ACCESS) &nbsp; · &nbsp; Không cần thẻ tín dụng & Không đăng nhập</span>
            <h2>Khám phá <?= number_format($publishedCount) ?>+ mẫu CV chuẩn ATS được chuyên gia tuyển dụng khuyên dùng</h2>
            <p class="cv-hero-copy">Khách có thể xem trước đầy đủ, chọn màu sắc trực tiếp và cùng thang lập tức mà không cần tạo tài khoản. Vượt mọi rào cản thuật toán quốc tế.</p>

            <form class="cv-searchbar" method="get" action="<?= $h($templatesUrl) ?>">
                <input class="cv-search-input" type="search" name="q" value="<?= $h($keyword) ?>" placeholder="⌕  Tìm theo chức danh, ngành nghề, kỹ năng (ví dụ: Data Analyst)">
                <select class="cv-search-select" name="industry_id">
                    <option value="">Mọi ngành nghề</option>
                    <?php foreach ($industries as $industry): ?>
                        <option value="<?= (int)$industry['id'] ?>" <?= $selectedIndustry === (string)$industry['id'] ? 'selected' : '' ?>><?= $h($industry['name']) ?></option>
                    <?php endforeach; ?>
                </select>
                <button class="cv-button cv-button-primary cv-search-button" type="submit">⌕ Lọc mẫu</button>
            </form>

            <div class="cv-filter-chips">
                <a class="cv-chip <?= $selectedTier === '' && $selectedLayout === '' ? 'active' : '' ?>" href="<?= $h($templatesUrl) ?>">Tất cả (<?= $publishedCount ?>)</a>
                <a class="cv-chip <?= $selectedTier === 'free' ? 'active' : '' ?>" href="<?= $h(url('templates', ['tier' => 'free'])) ?>">◎ Miễn phí</a>
                <a class="cv-chip <?= $selectedLayout === '1_column' ? 'active' : '' ?>" href="<?= $h(url('templates', ['layout' => '1_column'])) ?>">Hiện đại & Tối giản</a>
                <a class="cv-chip <?= $selectedLayout === '2_column' ? 'active' : '' ?>" href="<?= $h(url('templates', ['layout' => '2_column'])) ?>">Sáng tạo & Portfolio</a>
                <a class="cv-chip <?= $selectedTier === 'enterprise' ? 'active' : '' ?>" href="<?= $h(url('templates', ['tier' => 'enterprise'])) ?>">Executive / Quản lý cấp cao</a>
            </div>

            <div class="cv-stats">
                <div class="cv-stat"><span class="cv-stat-icon">✓</span>
                    <div><b>99.8%</b><small>Tương thích ATS thế giới</small></div>
                </div>
                <div class="cv-stat"><span class="cv-stat-icon">ϟ</span>
                    <div><b>3 phút</b><small>Hoàn thiện cùng AI Copilot</small></div>
                </div>
                <div class="cv-stat"><span class="cv-stat-icon">♙</span>
                    <div><b>100% Free</b><small>Dành cho khách trải nghiệm</small></div>
                </div>
                <div class="cv-stat"><span class="cv-stat-icon">▤</span>
                    <div><b>PDF / Word</b><small>Xuất file chuẩn vector</small></div>
                </div>
            </div>
        </div>
    </section>

    <section class="cv-section">
        <div class="cv-wrap">
            <div class="cv-section-heading">
                <div>
                    <span class="cv-eyebrow">✧ BỘ SƯU TẬP TUYỂN CHỌN</span>
                    <h2>Danh sách mẫu CV tối ưu tuyển dụng</h2>
                    <p><?= $publishedCount ?> mẫu CV đã xuất bản · Chọn mẫu phù hợp với định hướng nghề nghiệp của bạn</p>
                </div>
                <form class="cv-sort" method="get" action="<?= $h($templatesUrl) ?>">
                    <?php if ($keyword !== ''): ?><input type="hidden" name="q" value="<?= $h($keyword) ?>"><?php endif; ?>
                    <?php if ($selectedIndustry !== ''): ?><input type="hidden" name="industry_id" value="<?= $h($selectedIndustry) ?>"><?php endif; ?>
                    <?php if ($selectedTier !== ''): ?><input type="hidden" name="tier" value="<?= $h($selectedTier) ?>"><?php endif; ?>
                    <?php if ($selectedLayout !== ''): ?><input type="hidden" name="layout" value="<?= $h($selectedLayout) ?>"><?php endif; ?>
                    <label for="cvSort">Sắp xếp theo:</label>
                    <select id="cvSort" name="sort" onchange="this.form.submit()">
                        <option value="popular" <?= $selectedSort === 'popular' ? 'selected' : '' ?>>Được tuyển chọn nhiều nhất</option>
                        <option value="ats" <?= $selectedSort === 'ats' ? 'selected' : '' ?>>Điểm ATS cao nhất</option>
                        <option value="name" <?= $selectedSort === 'name' ? 'selected' : '' ?>>Tên mẫu A–Z</option>
                    </select>
                </form>
            </div>

            <div class="cv-template-grid">
                <?php if (!$templates): ?>
                    <div class="cv-empty">
                        <strong>Không tìm thấy mẫu CV phù hợp</strong>
                        Thử thay đổi từ khóa hoặc bộ lọc để xem thêm mẫu.
                        <div class="mt-3"><a class="cv-button cv-button-soft" href="<?= $h($templatesUrl) ?>">Xóa bộ lọc</a></div>
                    </div>
                <?php endif; ?>

                <?php foreach ($templates as $index => $template):
                    $id = (int)($template['id'] ?? 0);
                    $name = (string)($template['name'] ?? 'Mẫu CV');
                    $desc = (string)($template['description'] ?? '');
                    $score = (float)($template['ats_score'] ?? 0);
                    $tier = (string)($template['access_tier'] ?? 'free');
                    $locked = !empty($template['locked']);
                    $isTwoColumn = ($template['column_layout'] ?? '') === '2_column';
                    $tone = $isTwoColumn ? 'violet' : ($index % 3 === 0 ? 'blue' : ($index % 3 === 1 ? 'teal' : 'violet'));
                    $industriesText = trim((string)($template['industry_names'] ?? ''));
                    $previewUrl = url('templates/preview', ['id' => $id]);
                    $chooseUrl = url('candidate/cvs/create', ['template_id' => $id]);
                    $badgeText = $tier === 'free' ? 'Miễn phí cho Guest' : ($tier === 'enterprise' ? 'Enterprise' : 'Dành cho Pro');
                    $paperName = strtoupper($index % 2 === 0 ? 'ALEX NGUYEN' : 'NGUYEN VAN AN');
                ?>
                    <article class="cv-template-card">
                        <div class="cv-template-art" data-tone="<?= $h($tone) ?>">
                            <span class="cv-art-label"><?= $h($industriesText !== '' ? explode(',', $industriesText)[0] : ($isTwoColumn ? 'Sáng tạo & Portfolio' : 'Chuẩn ATS')) ?></span>
                            <span class="cv-art-score"><?= $h(number_format($score, 0)) ?>% Tỷ lệ phỏng vấn</span>
                            <div class="cv-paper <?= $isTwoColumn ? 'two-col' : '' ?>">
                                <?php if ($isTwoColumn): ?>
                                    <aside class="cv-paper-side">
                                        <div class="cv-paper-name" style="font-size:10px;text-align:left"><?= $h($paperName) ?></div>
                                        <div class="cv-paper-section">CONTACT</div>
                                        <?php for ($j = 0; $j < 4; $j++): ?><div class="cv-paper-line"></div><?php endfor; ?>
                                        <div class="cv-paper-section">SKILLS</div>
                                        <?php for ($j = 0; $j < 5; $j++): ?><div class="cv-paper-line"></div><?php endfor; ?>
                                    </aside>
                                    <div style="padding:16px 10px">
                                        <div class="cv-paper-name" style="text-align:left"><?= $h($paperName) ?></div>
                                        <div class="cv-paper-role" style="text-align:left">PRODUCT DESIGNER</div>
                                        <?php foreach (['PROFILE', 'EXPERIENCE', 'PROJECTS', 'EDUCATION'] as $section): ?>
                                            <div class="cv-paper-section"><?= $h($section) ?></div>
                                            <div class="cv-paper-line dark"></div>
                                            <div class="cv-paper-line"></div>
                                            <div class="cv-paper-line mid"></div>
                                        <?php endforeach; ?>
                                    </div>
                                <?php else: ?>
                                    <div class="cv-paper-name"><?= $h($paperName) ?></div>
                                    <div class="cv-paper-role">PROFESSIONAL RESUME</div>
                                    <?php foreach (['PROFESSIONAL SUMMARY', 'WORK EXPERIENCE', 'EDUCATION', 'SKILLS'] as $section): ?>
                                        <div class="cv-paper-section"><?= $h($section) ?></div>
                                        <div class="cv-paper-line dark"></div>
                                        <div class="cv-paper-line"></div>
                                        <div class="cv-paper-line mid"></div>
                                        <div class="cv-paper-line short"></div>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div class="cv-template-info">
                            <div class="cv-template-title-row">
                                <h3 class="cv-template-title"><?= $h($name) ?></h3>
                                <span class="cv-free-label"><?= $h($badgeText) ?></span>
                            </div>
                            <p class="cv-template-desc"><?= $h($desc) ?></p>
                            <div class="cv-template-meta">
                                <div class="cv-color-dots" aria-label="Bảng màu mẫu">
                                    <span style="background:#27334b"></span><span style="background:#4b3ddd"></span><span style="background:#16a6a0"></span><span style="background:#e4a2a7"></span>
                                </div>
                                <div class="cv-card-actions">
                                    <a href="<?= $h($previewUrl) ?>">Xem trước</a>
                                    <?php if ($locked): ?>
                                        <a href="<?= $h($pricingUrl) ?>">Nâng cấp để chọn →</a>
                                    <?php else: ?>
                                        <a href="<?= $h($chooseUrl) ?>">Chọn mẫu →</a>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section class="cv-ats-section">
        <div class="cv-wrap">
            <div class="cv-ats-heading">
                <span class="cv-eyebrow">✧ KHOA HỌC TUYỂN DỤNG & CÔNG NGHỆ ATS</span>
                <h2>Vì sao 98% mẫu CVSmart AI vượt qua vòng quét tự động?</h2>
                <p>Các hệ thống ATS (Applicant Tracking Systems như Taleo, Workday, Greenhouse) thường loại bỏ hơn 75% CV trước khi đến mắt nhà tuyển dụng do lỗi định dạng và bố cục.</p>
            </div>
            <div class="cv-compare">
                <div class="cv-compare-card">
                    <div class="cv-compare-title">⊗ Mẫu CV Photoshop / Canva thường gặp <span>Tỷ lệ rớt ATS: 78%</span></div>
                    <div class="cv-compare-item"><b>▤ Sử dụng bảng phức tạp & Layer lồng ghép</b>
                        <p>Hệ thống phân tích cú pháp (Parser) dễ đọc lộn xộn các dòng chữ, giảm khả năng máy quét thông tin kinh nghiệm cốt lõi.</p>
                    </div>
                    <div class="cv-compare-item"><b>◉ Thanh thước lược kỹ năng dạng thanh / chấm tròn</b>
                        <p>Robot tuyển dụng không hiểu đồ họa tiếng Anh 4/5 sao hay Python 80%. Dữ liệu kỹ năng bị xem là rỗng.</p>
                    </div>
                    <div class="cv-compare-item"><b>Ττ Lỗi font chữ tiếng Việt & thiếu từ khóa ngữ cảnh</b>
                        <p>Xuất file PDF bị biến dạng chữ có dấu, mã hóa ký tự thành ký tự lạ khiến thuật toán chấm điểm hiểu sai.</p>
                    </div>
                </div>
                <div class="cv-compare-card good">
                    <div class="cv-compare-title">✓ Mẫu CV CVSmart AI (Chuẩn Harvard ATS) <span>Tỷ lệ qua ATS: 98%</span></div>
                    <div class="cv-compare-item"><b>▤ Cấu trúc phân luồng tuyển tính rõ ràng</b>
                        <p>Tiêu đề mục chuẩn quốc tế (Work Experience, Education, Technical Skills), parser quét trích xuất đúng 100% trường dữ liệu.</p>
                    </div>
                    <div class="cv-compare-item"><b>А Mã hóa Text Layer chuẩn UTF-8 & từ khóa chuyên môn</b>
                        <p>Tích hợp từ khóa chuyên ngành chuẩn vị trí, tự động đồng bộ Job Description (JD) mà nhà tuyển dụng đăng tải.</p>
                    </div>
                    <div class="cv-compare-item"><b>✧ Định lượng thành tựu theo nguyên tắc STAR & Google XYZ</b>
                        <p>AI tự động gợi ý viết lại từng gạch đầu dòng với số liệu tăng trưởng, thời gian tiết kiệm và ngân sách quản lý.</p>
                    </div>
                </div>
            </div>
            <div class="cv-verify"><span>♧ Bảo chứng bởi CVSmart ATS Verification Engine – Đã thử nghiệm trên 12,000+ bản quét hồ sơ đa quốc gia.</span><a href="<?= $h(url('register')) ?>">Tìm hiểu chi tiết tiêu chuẩn ATS →</a></div>
        </div>
    </section>

    <div class="cv-wrap">
        <section class="cv-cta">
            <div>
                <span class="cv-pill" style="background:#ffffff20;border-color:#ffffff35;color:#fff">ϟ Chế độ trải nghiệm thử (No Signup Required)</span>
                <h2>Tìm thấy mẫu ứng ý? Hãy để AI CV giúp bạn ghi điểm trong 3 phút!</h2>
                <p>Chỉ cần cung cấp vị trí ứng tuyển, AI sẽ tự động phân tích và tạo nội dung chuẩn định dạng Harvard ATS. Tải bản nháp PDF hoàn toàn miễn phí.</p>
            </div>
            <div class="cv-cta-actions">
                <a class="cv-button" href="<?= $h($registerUrl) ?>">✧ Tạo thử CV với mẫu ngay</a>
                <a class="cv-button cv-button-outline" href="<?= $h(url('')) ?>">◎ Xem cách hoạt động</a>
            </div>
        </section>
    </div>

    <footer class="cv-footer">
        <div class="cv-wrap">
            <div class="cv-footer-grid">
                <div>
                    <a class="cv-brand" href="<?= $h(url('')) ?>"><span class="cv-brand-mark">✦</span><span><b>CVSmart <span>AI</span></b></span></a>
                    <p class="mt-3">Nền tảng kiến tạo và tối ưu hóa hồ sơ sự nghiệp thế hệ mới ứng dụng Trí Tuệ Nhân Tạo. Giúp ứng viên chinh phục nhà tuyển dụng với bộ chuẩn xuất Harvard ATS quốc tế.</p>
                    <p>⚙ Bảo chứng chuẩn ATS tương thích 99.8% hệ thống tuyển dụng.</p>
                </div>
                <div>
                    <h4>Khám phá & Trải nghiệm</h4><a href="<?= $h(url('templates')) ?>">Mẫu CV Harvard ATS</a><a href="<?= $h(url('register')) ?>">Tạo CV thử nghiệm</a><a href="<?= $h(url('jobs')) ?>">Công cụ chấm điểm AI</a><a href="<?= $h(url('pricing')) ?>">Gói nâng cấp Pro</a>
                </div>
                <div>
                    <h4>Hỗ trợ & Hướng dẫn</h4><a href="<?= $h(url('')) ?>">Trung tâm trợ giúp 24/7</a><a href="<?= $h(url('')) ?>">Cẩm nang viết CV chuẩn</a><a href="<?= $h(url('')) ?>">Kiểm tra tương thích ATS</a><a href="<?= $h(url('')) ?>">Liên hệ tư vấn viên</a>
                </div>
                <div>
                    <h4>Pháp lý & Minh bạch</h4><a href="<?= $h(url('')) ?>">Chính sách bảo mật</a><a href="<?= $h(url('')) ?>">Điều khoản sử dụng</a><a href="<?= $h(url('')) ?>">Bảo mật dữ liệu ứng viên</a><a href="<?= $h(url('')) ?>">Tiêu chuẩn định dạng</a>
                </div>
            </div>
            <div class="cv-footer-bottom"><span>© 2025 CVSmart AI Inc. Bản quyền được bảo hộ toàn cầu. Chuẩn xuất khẩu hồ sơ Harvard ATS tối ưu.</span><span>◉ Chứng nhận an toàn SSL &nbsp; · &nbsp; Chế độ Khách (Guest Session Active)</span></div>
        </div>
    </footer>
</div>