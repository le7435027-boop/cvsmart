<?php

/**
 * CVSmart - Danh sách doanh nghiệp
 * Dữ liệu từ JobController::companies(): $companies
 */

$companies = is_array($companies ?? null) ? $companies : [];

$e = static function ($value): string {
    return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');
};

$me = function_exists('auth') ? (auth() ?: []) : [];
$userName = (string) ($me['full_name'] ?? 'Ứng viên');
$initial = function_exists('mb_substr')
    ? mb_strtoupper(mb_substr($userName, 0, 1, 'UTF-8'), 'UTF-8')
    : strtoupper(substr($userName, 0, 1));

$homeUrl = url('/');
$jobsUrl = url('jobs');
$companiesUrl = url('companies');
$templatesUrl = url('templates');
$pricingUrl = url('pricing');
$loginUrl = url('login');
$dashboardUrl = url('candidate/dashboard');

/*
 * Khi chưa có dữ liệu database, dùng dữ liệu minh họa để hoàn thiện giao diện.
 * Khi controller trả về danh sách công ty, dữ liệu thật sẽ được ưu tiên hiển thị.
 */
$isDemo = count($companies) === 0;
if ($isDemo) {
    $companies = [
        ['id' => 0, 'name' => 'Công ty Công nghệ FPT', 'industry' => 'Công nghệ thông tin', 'website' => 'https://fpt.com.vn', 'verified' => 1, 'open_jobs' => 12],
        ['id' => 0, 'name' => 'VNG Corporation', 'industry' => 'Công nghệ thông tin', 'website' => 'https://vng.com.vn', 'verified' => 1, 'open_jobs' => 8],
        ['id' => 0, 'name' => 'Viettel Digital', 'industry' => 'Viễn thông', 'website' => 'https://viettel.com.vn', 'verified' => 1, 'open_jobs' => 6],
        ['id' => 0, 'name' => 'Momo', 'industry' => 'Tài chính - Ngân hàng', 'website' => 'https://momo.vn', 'verified' => 1, 'open_jobs' => 5],
        ['id' => 0, 'name' => 'Vietcombank', 'industry' => 'Tài chính - Ngân hàng', 'website' => 'https://vietcombank.com.vn', 'verified' => 1, 'open_jobs' => 4],
        ['id' => 0, 'name' => 'Shopee Việt Nam', 'industry' => 'Thương mại điện tử', 'website' => 'https://shopee.vn', 'verified' => 1, 'open_jobs' => 9],
    ];
}

$totalCompanies = count($companies);
$totalJobs = array_sum(array_map(static fn($company) => (int) ($company['open_jobs'] ?? 0), $companies));

$industries = [];
foreach ($companies as $company) {
    $industry = trim((string) ($company['industry'] ?? 'Khác'));
    if ($industry !== '') $industries[$industry] = true;
}
$industries = array_keys($industries);
sort($industries, SORT_NATURAL | SORT_FLAG_CASE);

$companyInitial = static function ($name): string {
    $name = trim((string) $name);
    if ($name === '') return 'C';
    return function_exists('mb_substr')
        ? mb_strtoupper(mb_substr($name, 0, 1, 'UTF-8'), 'UTF-8')
        : strtoupper(substr($name, 0, 1));
};
?>

<style>
    body:has(.companies-page) {
        margin: 0;
        background: #f8f7ff;
        color: #171d32;
        font-family: Inter, "Segoe UI", Arial, sans-serif;
    }

    body:has(.companies-page)>nav,
    body:has(.companies-page) .container>h1 {
        display: none !important;
    }

    body:has(.companies-page) .container {
        width: 100%;
        max-width: 100% !important;
        padding: 0 !important;
    }

    body:has(.companies-page) .container>.row {
        margin: 0;
    }

    .companies-page {
        --purple: #3926db;
        --violet: #792be8;
        --ink: #171d32;
        --muted: #777d92;
        --line: #e9eaf5;
        min-height: 100vh;
        font-size: 14px;
    }

    .companies-page * {
        box-sizing: border-box;
    }

    .companies-page a {
        text-decoration: none;
    }

    .companies-shell {
        display: grid;
        grid-template-columns: 220px minmax(0, 1fr);
        min-height: 100vh;
    }

    /* Sidebar */
    .companies-sidebar {
        position: sticky;
        top: 0;
        height: 100vh;
        padding: 22px 15px;
        background: #f0efff;
        border-right: 1px solid #e7e6f7;
        display: flex;
        flex-direction: column;
        z-index: 5;
    }

    .companies-brand {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 0 7px 30px;
        color: var(--ink);
    }

    .companies-brand-logo {
        width: 36px;
        height: 36px;
        display: grid;
        place-items: center;
        border-radius: 11px;
        color: #fff;
        background: linear-gradient(135deg, #6046ef, #3926db);
        font-size: 20px;
        font-weight: 800;
        box-shadow: 0 5px 13px #3926db30;
    }

    .companies-brand strong {
        display: block;
        font-size: 16px;
        line-height: 1.1;
    }

    .companies-brand small {
        display: block;
        margin-top: 4px;
        color: #7564db;
        font-size: 10px;
        font-weight: 650;
    }

    .companies-side-label {
        margin: 0 8px 10px;
        color: #85899c;
        font-size: 10px;
        font-weight: 800;
        letter-spacing: .7px;
        text-transform: uppercase;
    }

    .companies-side-link {
        display: flex;
        align-items: center;
        gap: 11px;
        padding: 11px 10px;
        margin: 2px 0;
        border-radius: 10px;
        color: #4c5268;
        font-size: 12px;
        font-weight: 650;
        transition: .18s ease;
    }

    .companies-side-link:hover,
    .companies-side-link.active {
        color: var(--purple);
        background: #e3e1ff;
    }

    .companies-side-icon {
        width: 20px;
        text-align: center;
        font-size: 16px;
    }

    .companies-sidebar-bottom {
        margin-top: auto;
    }

    .companies-help-card {
        padding: 14px;
        margin-bottom: 12px;
        border: 1px solid #e0ddff;
        border-radius: 13px;
        background: #e8e6ff;
    }

    .companies-help-card strong {
        display: block;
        color: #4033c9;
        font-size: 12px;
    }

    .companies-help-card p {
        margin: 7px 0 11px;
        color: #70748c;
        font-size: 11px;
        line-height: 1.55;
    }

    .companies-help-card a {
        display: block;
        padding: 9px;
        border-radius: 8px;
        color: #fff;
        background: linear-gradient(100deg, #3926db, #792be8);
        text-align: center;
        font-size: 11px;
        font-weight: 750;
    }

    /* Main */
    .companies-main {
        min-width: 0;
    }

    .companies-topbar {
        min-height: 68px;
        padding: 12px 30px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 18px;
        background: #fff;
        border-bottom: 1px solid #eeeff8;
    }

    .companies-global-search {
        width: min(430px, 52%);
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 11px 14px;
        border: 1px solid #efeff7;
        border-radius: 11px;
        background: #f7f7fc;
        color: #85899d;
    }

    .companies-global-search input {
        width: 100%;
        border: 0;
        outline: 0;
        background: transparent;
        color: var(--ink);
        font-size: 12px;
    }

    .companies-top-actions {
        display: flex;
        align-items: center;
        gap: 17px;
    }

    .companies-top-link {
        color: #62687d;
        font-size: 12px;
        font-weight: 650;
    }

    .companies-top-link:hover {
        color: var(--purple);
    }

    .companies-notification {
        width: 35px;
        height: 35px;
        display: grid;
        place-items: center;
        border: 1px solid var(--line);
        border-radius: 10px;
        color: #62687d;
        background: #fff;
        font-size: 16px;
    }

    .companies-user {
        display: flex;
        align-items: center;
        gap: 9px;
        color: var(--ink);
        font-size: 12px;
        font-weight: 700;
    }

    .companies-avatar {
        width: 34px;
        height: 34px;
        display: grid;
        place-items: center;
        border-radius: 50%;
        color: #fff;
        background: linear-gradient(135deg, #6046ef, #9b45e9);
        font-weight: 800;
    }

    .companies-content {
        max-width: 1440px;
        padding: 30px;
        margin: 0 auto;
    }

    .companies-breadcrumb {
        margin-bottom: 12px;
        color: #9296a8;
        font-size: 11px;
    }

    .companies-breadcrumb a {
        color: #777d92;
    }

    .companies-heading {
        display: flex;
        justify-content: space-between;
        align-items: flex-end;
        gap: 20px;
        margin-bottom: 24px;
    }

    .companies-eyebrow {
        margin-bottom: 8px;
        color: var(--purple);
        font-size: 10px;
        font-weight: 800;
        letter-spacing: 1.1px;
        text-transform: uppercase;
    }

    .companies-heading h1 {
        margin: 0;
        color: var(--ink);
        font-size: 28px;
        font-weight: 800;
        letter-spacing: -.7px;
    }

    .companies-heading p {
        margin: 9px 0 0;
        color: var(--muted);
        font-size: 13px;
    }

    .companies-heading-cta {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 11px 15px;
        border-radius: 10px;
        color: #fff;
        background: linear-gradient(100deg, #3926db, #792be8);
        box-shadow: 0 5px 13px #5036df25;
        font-size: 12px;
        font-weight: 750;
        white-space: nowrap;
    }

    .companies-heading-cta:hover {
        color: #fff;
        filter: brightness(1.06);
    }

    .companies-stats {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 14px;
        margin-bottom: 22px;
    }

    .companies-stat {
        display: flex;
        align-items: center;
        gap: 13px;
        padding: 17px 18px;
        border: 1px solid var(--line);
        border-radius: 13px;
        background: #fff;
    }

    .companies-stat-icon {
        width: 42px;
        height: 42px;
        display: grid;
        place-items: center;
        border-radius: 12px;
        background: #eeecff;
        color: #5541df;
        font-size: 19px;
    }

    .companies-stat:nth-child(2) .companies-stat-icon {
        background: #e8f8f1;
        color: #15966b;
    }

    .companies-stat:nth-child(3) .companies-stat-icon {
        background: #fff3e8;
        color: #e58a32;
    }

    .companies-stat small {
        display: block;
        color: #85899b;
        font-size: 11px;
    }

    .companies-stat strong {
        display: block;
        margin-top: 4px;
        color: var(--ink);
        font-size: 20px;
        font-weight: 800;
    }

    .companies-toolbar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 14px;
        padding: 15px 17px;
        margin-bottom: 16px;
        border: 1px solid var(--line);
        border-radius: 13px;
        background: #fff;
    }

    .companies-filter-left {
        display: flex;
        align-items: center;
        gap: 10px;
        flex: 1;
    }

    .companies-search {
        width: min(340px, 55%);
        display: flex;
        align-items: center;
        gap: 9px;
        padding: 10px 12px;
        border: 1px solid #e9eaf2;
        border-radius: 9px;
        color: #8a8fa2;
        background: #fbfbfe;
    }

    .companies-search input {
        width: 100%;
        border: 0;
        outline: 0;
        background: transparent;
        font-size: 12px;
    }

    .companies-select {
        min-width: 185px;
        padding: 10px 30px 10px 12px;
        border: 1px solid #e9eaf2;
        border-radius: 9px;
        color: #62687d;
        background: #fff;
        font-size: 12px;
        outline: 0;
    }

    .companies-result-count {
        color: #85899b;
        font-size: 11px;
        white-space: nowrap;
    }

    .companies-result-count strong {
        color: var(--ink);
    }

    .companies-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 16px;
    }

    .company-card {
        min-width: 0;
        padding: 19px;
        border: 1px solid var(--line);
        border-radius: 14px;
        background: #fff;
        transition: .2s ease;
    }

    .company-card:hover {
        transform: translateY(-3px);
        border-color: #d8d3ff;
        box-shadow: 0 10px 28px #3020a00d;
    }

    .company-card-top {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 10px;
    }

    .company-logo {
        width: 54px;
        height: 54px;
        display: grid;
        place-items: center;
        border: 1px solid #e9e7ff;
        border-radius: 14px;
        color: #5140d8;
        background: linear-gradient(145deg, #f2f0ff, #e8e5ff);
        font-size: 22px;
        font-weight: 850;
    }

    .company-verified {
        padding: 5px 8px;
        border-radius: 20px;
        color: #13845e;
        background: #e9f8f1;
        font-size: 9px;
        font-weight: 750;
    }

    .company-card h2 {
        margin: 17px 0 6px;
        color: var(--ink);
        font-size: 15px;
        font-weight: 800;
        line-height: 1.4;
    }

    .company-industry {
        min-height: 18px;
        color: #85899b;
        font-size: 11px;
    }

    .company-card-divider {
        height: 1px;
        margin: 17px 0 13px;
        background: #f0f0f6;
    }

    .company-card-meta {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
    }

    .company-jobs {
        color: #62687d;
        font-size: 11px;
    }

    .company-jobs strong {
        color: var(--purple);
        font-size: 15px;
    }

    .company-card-actions {
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .company-link {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 8px 10px;
        border: 1px solid #e5e3ff;
        border-radius: 8px;
        color: var(--purple);
        background: #f8f7ff;
        font-size: 10px;
        font-weight: 750;
    }

    .company-link:hover {
        color: #fff;
        border-color: var(--purple);
        background: var(--purple);
    }

    .company-link.primary {
        color: #fff;
        border-color: var(--purple);
        background: var(--purple);
    }

    .company-link.primary:hover {
        background: #2d1dbb;
    }

    .companies-empty {
        grid-column: 1 / -1;
        padding: 55px 20px;
        border: 1px dashed #dcd9f5;
        border-radius: 14px;
        background: #fff;
        text-align: center;
    }

    .companies-empty-icon {
        font-size: 34px;
    }

    .companies-empty h3 {
        margin: 12px 0 6px;
        font-size: 16px;
    }

    .companies-empty p {
        margin: 0;
        color: var(--muted);
        font-size: 12px;
    }

    .companies-demo-note {
        margin-top: 18px;
        padding: 11px 14px;
        border-radius: 9px;
        color: #77718f;
        background: #f0efff;
        font-size: 11px;
        line-height: 1.5;
    }

    .companies-footer {
        padding: 22px 0 8px;
        color: #999daf;
        text-align: center;
        font-size: 10px;
    }

    @media (max-width: 1100px) {
        .companies-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .companies-content {
            padding: 24px;
        }
    }

    @media (max-width: 760px) {
        .companies-shell {
            grid-template-columns: 1fr;
        }

        .companies-sidebar {
            position: static;
            width: 100%;
            height: auto;
            padding: 13px 16px;
        }

        .companies-brand {
            padding: 0 4px 12px;
        }

        .companies-side-label,
        .companies-sidebar nav,
        .companies-sidebar-bottom {
            display: none;
        }

        .companies-topbar {
            padding: 11px 16px;
        }

        .companies-global-search {
            width: 100%;
        }

        .companies-top-link,
        .companies-user-name {
            display: none;
        }

        .companies-content {
            padding: 22px 16px;
        }

        .companies-heading {
            align-items: flex-start;
            flex-direction: column;
        }

        .companies-heading h1 {
            font-size: 24px;
        }

        .companies-stats {
            gap: 8px;
        }

        .companies-stat {
            padding: 12px 10px;
            gap: 8px;
        }

        .companies-stat-icon {
            width: 34px;
            height: 34px;
            font-size: 15px;
        }

        .companies-stat strong {
            font-size: 16px;
        }

        .companies-toolbar {
            align-items: stretch;
            flex-direction: column;
        }

        .companies-filter-left {
            align-items: stretch;
            flex-direction: column;
        }

        .companies-search,
        .companies-select {
            width: 100%;
        }

        .companies-result-count {
            text-align: right;
        }
    }

    @media (max-width: 520px) {
        .companies-grid {
            grid-template-columns: 1fr;
        }

        .companies-stats {
            grid-template-columns: 1fr;
        }

        .companies-stat {
            padding: 12px 14px;
        }

        .company-card {
            padding: 16px;
        }

        .company-card-meta {
            align-items: flex-start;
            flex-direction: column;
        }

        .company-card-actions {
            width: 100%;
        }

        .company-link {
            flex: 1;
        }
    }
</style>

<div class="companies-page">
    <div class="companies-shell">
        <aside class="companies-sidebar">
            <a class="companies-brand" href="<?= $e($homeUrl) ?>">
                <span class="companies-brand-logo">✦</span>
                <span><strong>CVSmart</strong><small>Smart Career Companion</small></span>
            </a>

            <div class="companies-side-label">Không gian làm việc</div>
            <nav>
                <a class="companies-side-link" href="<?= $e($dashboardUrl) ?>"><span class="companies-side-icon">▦</span>Tổng quan</a>
                <a class="companies-side-link" href="<?= $e($jobsUrl) ?>"><span class="companies-side-icon">⌕</span>Tìm việc làm</a>
                <a class="companies-side-link active" href="<?= $e($companiesUrl) ?>"><span class="companies-side-icon">▤</span>Doanh nghiệp</a>
                <a class="companies-side-link" href="<?= $e($templatesUrl) ?>"><span class="companies-side-icon">▧</span>Mẫu CV</a>
                <a class="companies-side-link" href="<?= $e($pricingUrl) ?>"><span class="companies-side-icon">◇</span>Bảng giá</a>
            </nav>

            <div class="companies-sidebar-bottom">
                <div class="companies-help-card">
                    <strong>✨ Nâng cấp CVSmart</strong>
                    <p>Mở khóa thêm công cụ AI và tối ưu hồ sơ nghề nghiệp của bạn.</p>
                    <a href="<?= $e($pricingUrl) ?>">Khám phá gói dịch vụ</a>
                </div>
                <a class="companies-side-link" href="<?= $e($homeUrl) ?>"><span class="companies-side-icon">←</span>Về trang chủ</a>
            </div>
        </aside>

        <main class="companies-main">
            <header class="companies-topbar">
                <label class="companies-global-search">
                    <span>⌕</span>
                    <input type="search" id="companiesGlobalSearch" placeholder="Tìm kiếm công việc, doanh nghiệp...">
                </label>
                <div class="companies-top-actions">
                    <a class="companies-top-link" href="<?= $e($jobsUrl) ?>">Việc làm</a>
                    <a class="companies-top-link" href="<?= $e($templatesUrl) ?>">Tạo CV</a>
                    <a class="companies-notification" href="<?= $e($loginUrl) ?>" aria-label="Thông báo">♧</a>
                    <?php if (!empty($me)): ?>
                        <a class="companies-user" href="<?= $e($dashboardUrl) ?>">
                            <span class="companies-avatar"><?= $e($initial) ?></span>
                            <span class="companies-user-name"><?= $e($userName) ?></span>
                        </a>
                    <?php else: ?>
                        <a class="companies-top-link" href="<?= $e($loginUrl) ?>">Đăng nhập</a>
                    <?php endif; ?>
                </div>
            </header>

            <section class="companies-content">
                <div class="companies-breadcrumb"><a href="<?= $e($homeUrl) ?>">Trang chủ</a>　/　Doanh nghiệp</div>

                <div class="companies-heading">
                    <div>
                        <div class="companies-eyebrow">Khám phá nhà tuyển dụng</div>
                        <h1>Doanh nghiệp hàng đầu</h1>
                        <p>Tìm hiểu môi trường làm việc và khám phá cơ hội nghề nghiệp phù hợp với bạn.</p>
                    </div>
                    <a class="companies-heading-cta" href="<?= $e($jobsUrl) ?>">⌕　Tìm việc ngay</a>
                </div>

                <div class="companies-stats">
                    <div class="companies-stat">
                        <span class="companies-stat-icon">▤</span>
                        <div><small>Doanh nghiệp</small><strong><?= number_format($totalCompanies) ?>+</strong></div>
                    </div>
                    <div class="companies-stat">
                        <span class="companies-stat-icon">♧</span>
                        <div><small>Vị trí đang tuyển</small><strong><?= number_format($totalJobs) ?>+</strong></div>
                    </div>
                    <div class="companies-stat">
                        <span class="companies-stat-icon">✓</span>
                        <div><small>Lĩnh vực hoạt động</small><strong><?= number_format(count($industries)) ?></strong></div>
                    </div>
                </div>

                <div class="companies-toolbar">
                    <div class="companies-filter-left">
                        <label class="companies-search">
                            <span>⌕</span>
                            <input type="search" id="companySearch" placeholder="Nhập tên doanh nghiệp...">
                        </label>
                        <select class="companies-select" id="industryFilter">
                            <option value="">Tất cả lĩnh vực</option>
                            <?php foreach ($industries as $industry): ?>
                                <option value="<?= $e(function_exists('mb_strtolower') ? mb_strtolower($industry, 'UTF-8') : strtolower($industry)) ?>"><?= $e($industry) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="companies-result-count">Hiển thị <strong id="visibleCompanyCount"><?= $totalCompanies ?></strong> doanh nghiệp</div>
                </div>

                <div class="companies-grid" id="companiesGrid">
                    <?php foreach ($companies as $company): ?>
                        <?php
                        $name = (string) ($company['name'] ?? 'Doanh nghiệp');
                        $industry = (string) ($company['industry'] ?? 'Chưa cập nhật lĩnh vực');
                        $openJobs = (int) ($company['open_jobs'] ?? 0);
                        $verified = !empty($company['verified']);
                        $companyId = (int) ($company['id'] ?? 0);
                        $companyWebsite = trim((string) ($company['website'] ?? ''));
                        $jobsByCompanyUrl = $companyId > 0
                            ? url('jobs', ['company_id' => $companyId])
                            : $jobsUrl;
                        ?>
                        <article class="company-card"
                            data-name="<?= $e(function_exists('mb_strtolower') ? mb_strtolower($name, 'UTF-8') : strtolower($name)) ?>"
                            data-industry="<?= $e(function_exists('mb_strtolower') ? mb_strtolower($industry, 'UTF-8') : strtolower($industry)) ?>">
                            <div class="company-card-top">
                                <div class="company-logo"><?= $e($companyInitial($name)) ?></div>
                                <?php if ($verified): ?><span class="company-verified">✓ Đã xác minh</span><?php endif; ?>
                            </div>
                            <h2><?= $e($name) ?></h2>
                            <div class="company-industry"><?= $e($industry) ?></div>
                            <div class="company-card-divider"></div>
                            <div class="company-card-meta">
                                <div class="company-jobs"><strong><?= number_format($openJobs) ?></strong> vị trí đang tuyển</div>
                                <div class="company-card-actions">
                                    <?php if ($companyWebsite !== '' && filter_var($companyWebsite, FILTER_VALIDATE_URL)): ?>
                                        <a class="company-link" href="<?= $e($companyWebsite) ?>" target="_blank" rel="noopener noreferrer">Website ↗</a>
                                    <?php endif; ?>
                                    <a class="company-link primary" href="<?= $e($jobsByCompanyUrl) ?>">Xem việc làm</a>
                                </div>
                            </div>
                        </article>
                    <?php endforeach; ?>

                    <div class="companies-empty" id="companiesEmpty" style="display:none;">
                        <div class="companies-empty-icon">⌕</div>
                        <h3>Không tìm thấy doanh nghiệp</h3>
                        <p>Thử thay đổi từ khóa hoặc chọn lĩnh vực khác nhé.</p>
                    </div>
                </div>

                <?php if ($isDemo): ?>
                    <div class="companies-demo-note">
                        Đây là dữ liệu minh họa để hoàn thiện giao diện trong giai đoạn chưa kết nối database. Khi có dữ liệu doanh nghiệp, trang sẽ tự động hiển thị danh sách do controller truyền vào.
                    </div>
                <?php endif; ?>

                <footer class="companies-footer">© <?= date('Y') ?> CVSmart. Đồng hành cùng hành trình phát triển sự nghiệp của bạn.</footer>
            </section>
        </main>
    </div>
</div>

<script>
    (() => {
        const searchInput = document.getElementById('companySearch');
        const globalSearch = document.getElementById('companiesGlobalSearch');
        const industryFilter = document.getElementById('industryFilter');
        const cards = Array.from(document.querySelectorAll('.company-card'));
        const emptyState = document.getElementById('companiesEmpty');
        const count = document.getElementById('visibleCompanyCount');

        const normalize = value => (value || '').toLocaleLowerCase('vi').trim();

        function filterCompanies() {
            const keyword = normalize(searchInput ? searchInput.value : '');
            const industry = normalize(industryFilter ? industryFilter.value : '');
            let visible = 0;

            cards.forEach(card => {
                const name = normalize(card.dataset.name);
                const cardIndustry = normalize(card.dataset.industry);
                const matches = (!keyword || name.includes(keyword) || cardIndustry.includes(keyword)) &&
                    (!industry || cardIndustry === industry);

                card.style.display = matches ? '' : 'none';
                if (matches) visible++;
            });

            if (count) count.textContent = visible;
            if (emptyState) emptyState.style.display = visible === 0 ? 'block' : 'none';
        }

        if (searchInput) searchInput.addEventListener('input', filterCompanies);
        if (industryFilter) industryFilter.addEventListener('change', filterCompanies);
        if (globalSearch && searchInput) {
            globalSearch.addEventListener('input', () => {
                searchInput.value = globalSearch.value;
                filterCompanies();
            });
        }
    })();
</script>