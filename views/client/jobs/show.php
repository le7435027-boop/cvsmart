<?php

/**
 * View: client/jobs/show
 * Controller truyền vào: $job, $isSaved, $hasApplied, $canApply, $related
 */

$job = is_array($job ?? null) ? $job : [];
$related = is_array($related ?? null) ? $related : [];
$isSaved = (bool) ($isSaved ?? false);
$hasApplied = (bool) ($hasApplied ?? false);
$canApply = (bool) ($canApply ?? false);

$esc = static function ($value): string {
    return function_exists('e')
        ? e((string) ($value ?? ''))
        : htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');
};

$jobId = (int) ($job['id'] ?? 0);
$jobTitle = (string) ($job['title'] ?? 'Vị trí tuyển dụng');
$companyName = (string) ($job['company_name'] ?? 'Nhà tuyển dụng');
$companyVerified = !empty($job['company_verified']);
$salaryText = function_exists('salary_range')
    ? salary_range($job)
    : (!empty($job['salary_negotiable']) ? 'Thỏa thuận' : 'Liên hệ nhà tuyển dụng');

$workModes = [
    'hybrid' => 'Hybrid',
    'on_site' => 'Tại văn phòng',
    'remote' => 'Remote',
];
$workMode = $workModes[$job['work_mode'] ?? ''] ?? 'Linh hoạt';

$level = trim((string) ($job['level'] ?? ''));
$location = trim((string) ($job['location'] ?? ''));
$department = trim((string) ($job['department'] ?? ''));
$deadline = !empty($job['deadline'])
    ? date('d/m/Y', strtotime((string) $job['deadline']))
    : 'Theo thông báo';
$createdAt = !empty($job['created_at'])
    ? date('d/m/Y', strtotime((string) $job['created_at']))
    : '';

$skills = is_array($job['skills'] ?? null) ? $job['skills'] : [];
$mustSkills = array_values(array_filter($skills, static fn($s) => ($s['kind'] ?? '') === 'must_have'));
$niceSkills = array_values(array_filter($skills, static fn($s) => ($s['kind'] ?? '') === 'nice_to_have'));
$questions = is_array($job['questions'] ?? null) ? $job['questions'] : [];

$splitText = static function ($value): array {
    $value = trim((string) ($value ?? ''));
    if ($value === '') return [];
    return array_values(array_filter(
        preg_split('/\r\n|\r|\n/', $value),
        static fn($line) => trim($line) !== ''
    ));
};

$responsibilities = $splitText($job['responsibilities'] ?? '');
$requirements = $splitText($job['requirements'] ?? '');
$benefits = $splitText($job['benefits'] ?? '');

$me = function_exists('auth') ? auth() : null;
$userName = (string) ($me['full_name'] ?? 'Ứng viên');
$userRole = ($me['role_code'] ?? '') === 'candidate' ? 'Ứng viên' : 'Thành viên';
$avatarInitial = mb_strtoupper(mb_substr($userName, 0, 1, 'UTF-8'), 'UTF-8');

$jobsUrl = url('jobs');
$dashboardUrl = url('candidate/dashboard');
$createCvUrl = url('candidate/cvs/create');
$applyUrl = url('candidate/apply', ['job_id' => $jobId]);
$saveUrl = url('jobs/save');
$loginUrl = url('login');
$companyWebsite = trim((string) ($job['company_website'] ?? ''));

$relatedJobs = array_values(array_filter($related, static function ($item) use ($jobId) {
    return (int) ($item['id'] ?? 0) !== $jobId;
}));
$relatedJobs = array_slice($relatedJobs, 0, 4);

$formatSalary = static function ($item): string {
    return function_exists('salary_range')
        ? salary_range($item)
        : 'Thỏa thuận';
};

// Ứng viên đã đăng nhập: dùng chung khung (sidebar/topbar) của không gian ứng viên.
$jobsEmbed = !empty($me) && ($me['role_code'] ?? '') === 'candidate';
$flashSuccess = function_exists('flash') ? flash('success') : null;
$flashError = function_exists('flash') ? flash('error') : null;
?>

<style>
    body:has(.job-show-page:not(.jobs-embedded)) {
        background: #f8f7ff;
        color: #171d32;
    }

    body:has(.job-show-page:not(.jobs-embedded))>nav,
    body:has(.job-show-page:not(.jobs-embedded)) .container>h1 {
        display: none !important;
    }

    body:has(.job-show-page:not(.jobs-embedded)) .container {
        max-width: 100% !important;
        width: 100%;
        padding: 0 !important;
    }

    body:has(.job-show-page:not(.jobs-embedded)) .container>.row {
        margin: 0;
    }

    .job-show-page {
        --js-purple: #3926db;
        --js-violet: #762be8;
        --js-ink: #171d32;
        --js-muted: #70778d;
        --js-line: #e9eaf5;
        min-height: 100vh;
        color: var(--js-ink);
        font-family: Inter, "Segoe UI", Arial, sans-serif;
        font-size: 13px;
    }

    .job-show-page * {
        box-sizing: border-box;
    }

    .job-show-page a {
        text-decoration: none;
    }

    .job-show-shell {
        display: grid;
        grid-template-columns: 198px minmax(0, 1fr);
        min-height: 100vh;
    }

    .job-sidebar {
        position: sticky;
        top: 0;
        height: 100vh;
        padding: 19px 13px;
        background: #f0efff;
        border-right: 1px solid #e7e6f7;
        display: flex;
        flex-direction: column;
        z-index: 5;
    }

    .job-brand {
        display: flex;
        align-items: center;
        gap: 9px;
        padding: 0 6px 27px;
        color: var(--js-ink);
    }

    .job-brand-logo {
        width: 31px;
        height: 31px;
        display: grid;
        place-items: center;
        border-radius: 9px;
        color: #fff;
        background: linear-gradient(135deg, #6046ef, #3926db);
        font-size: 17px;
        font-weight: 800;
        box-shadow: 0 4px 10px #3926db30;
    }

    .job-brand strong {
        display: block;
        font-size: 14px;
        line-height: 1.1;
    }

    .job-brand small {
        display: block;
        margin-top: 3px;
        color: #7564db;
        font-size: 9px;
        font-weight: 600;
    }

    .job-sidebar-label {
        margin: 0 7px 9px;
        color: #7d8195;
        font-size: 9px;
        font-weight: 800;
        letter-spacing: .45px;
        text-transform: uppercase;
    }

    .job-side-link {
        display: flex;
        align-items: center;
        gap: 9px;
        padding: 10px 8px;
        margin: 2px 0;
        border-radius: 9px;
        color: #454b61;
        font-size: 11px;
        font-weight: 600;
        transition: .18s;
    }

    .job-side-link:hover,
    .job-side-link.active {
        color: var(--js-purple);
        background: #e3e1ff;
    }

    .job-side-icon {
        width: 18px;
        text-align: center;
        font-size: 15px;
    }

    .job-sidebar-bottom {
        margin-top: auto;
    }

    .job-usage-card {
        padding: 12px;
        margin-bottom: 9px;
        border-radius: 12px;
        background: #e4e6ff;
    }

    .job-usage-card strong {
        display: flex;
        justify-content: space-between;
        color: #4538d4;
        font-size: 9px;
    }

    .job-usage-track {
        height: 6px;
        margin: 8px 0;
        border-radius: 10px;
        background: #fff;
        overflow: hidden;
    }

    .job-usage-track span {
        display: block;
        width: 72%;
        height: 100%;
        border-radius: inherit;
        background: linear-gradient(90deg, #4935df, #8a42ec);
    }

    .job-usage-card small {
        color: #73788f;
        font-size: 9px;
        line-height: 1.4;
    }

    .job-upgrade {
        display: flex;
        justify-content: center;
        align-items: center;
        padding: 9px 8px;
        border-radius: 9px;
        color: #fff;
        background: linear-gradient(100deg, #3926db, #792be8);
        font-size: 10px;
        font-weight: 750;
        box-shadow: 0 4px 10px #3926db28;
    }

    .job-upgrade:hover {
        color: #fff;
        filter: brightness(1.06);
    }

    .job-main {
        min-width: 0;
    }

    .job-topbar {
        min-height: 57px;
        padding: 10px 23px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        background: #fff;
        border-bottom: 1px solid #eeeff8;
    }

    .job-search {
        width: min(390px, 45%);
        display: flex;
        align-items: center;
        gap: 9px;
        padding: 9px 12px;
        border-radius: 10px;
        background: #f4f4fc;
        color: #81869a;
    }

    .job-search input {
        width: 100%;
        border: 0;
        outline: 0;
        background: transparent;
        color: var(--js-ink);
        font-size: 10px;
    }

    .job-top-actions {
        display: flex;
        align-items: center;
        gap: 13px;
    }

    .job-pro-status {
        padding: 6px 11px;
        border-radius: 20px;
        background: #efedff;
        color: #5142dc;
        font-size: 9px;
        font-weight: 750;
    }

    .job-top-icon {
        width: 29px;
        height: 29px;
        display: grid;
        place-items: center;
        border-radius: 50%;
        background: #f2f2fa;
        color: #646a80;
        font-size: 13px;
    }

    .job-user {
        display: flex;
        align-items: center;
        gap: 8px;
        text-align: right;
    }

    .job-user strong {
        display: block;
        font-size: 10px;
    }

    .job-user small {
        display: block;
        color: var(--js-muted);
        font-size: 9px;
    }

    .job-user-avatar {
        width: 29px;
        height: 29px;
        display: grid;
        place-items: center;
        border-radius: 50%;
        color: #fff;
        background: var(--js-purple);
        font-weight: 800;
    }

    .job-content {
        padding: 21px 22px 35px;
        max-width: 1500px;
        margin: 0 auto;
    }

    .job-breadcrumb {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 7px;
        margin-bottom: 9px;
        color: #7b8094;
        font-size: 10px;
    }

    .job-breadcrumb a {
        color: #555b70;
    }

    .job-breadcrumb a:hover {
        color: var(--js-purple);
    }

    .job-breadcrumb span:last-child {
        color: var(--js-purple);
        font-weight: 700;
    }

    .job-heading-row {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 20px;
        margin-bottom: 17px;
    }

    .job-heading h1 {
        margin: 0 0 5px;
        color: var(--js-ink);
        font-size: clamp(22px, 2.5vw, 29px);
        line-height: 1.2;
        font-weight: 850;
        letter-spacing: -.65px;
    }

    .job-heading p {
        max-width: 720px;
        margin: 0;
        color: var(--js-muted);
        font-size: 11px;
        line-height: 1.6;
    }

    .job-heading-actions {
        display: flex;
        gap: 7px;
        flex: 0 0 auto;
    }

    .job-icon-button {
        width: 34px;
        height: 34px;
        border: 1px solid #e9e9f5;
        border-radius: 10px;
        background: #fff;
        color: #646a80;
        cursor: pointer;
        font-size: 15px;
    }

    .job-icon-button:hover {
        color: var(--js-purple);
        border-color: #c9c4ff;
    }

    .job-stats {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 11px;
        margin-bottom: 17px;
    }

    .job-stat {
        min-height: 66px;
        display: flex;
        align-items: center;
        gap: 11px;
        padding: 12px;
        border: 1px solid #f0eff8;
        border-radius: 12px;
        background: #fff;
        box-shadow: 0 3px 10px #25234a06;
    }

    .job-stat-icon {
        width: 36px;
        height: 36px;
        flex: 0 0 36px;
        display: grid;
        place-items: center;
        border-radius: 10px;
        background: #eeecff;
        color: #5844e8;
        font-size: 17px;
    }

    .job-stat strong {
        display: block;
        color: var(--js-ink);
        font-size: 15px;
        font-weight: 800;
        line-height: 1.2;
    }

    .job-stat small {
        display: block;
        margin-top: 4px;
        color: var(--js-muted);
        font-size: 9px;
        line-height: 1.3;
    }

    .job-filterbar {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 9px;
        padding: 11px 12px;
        margin-bottom: 17px;
        border: 1px solid #efeff8;
        border-radius: 12px;
        background: #fff;
    }

    .job-filterbar form {
        display: flex;
        flex: 1;
        min-width: 220px;
        gap: 7px;
    }

    .job-filterbar input {
        flex: 1;
        min-width: 0;
        border: 0;
        outline: 0;
        padding: 6px 8px;
        background: #f4f4fc;
        border-radius: 8px;
        color: var(--js-ink);
        font-size: 10px;
    }

    .job-filterbar button {
        border: 0;
        border-radius: 8px;
        padding: 6px 12px;
        color: #fff;
        background: var(--js-purple);
        font-size: 10px;
        font-weight: 700;
    }

    .job-filter-chip {
        padding: 6px 10px;
        border-radius: 20px;
        background: #f0efff;
        color: #6257c9;
        font-size: 9px;
        font-weight: 650;
    }

    .job-filter-chip.active {
        background: #4936dc;
        color: #fff;
    }

    .job-layout {
        display: grid;
        grid-template-columns: minmax(270px, .78fr) minmax(0, 1.22fr);
        gap: 16px;
        align-items: start;
    }

    .job-list-column {
        min-width: 0;
    }

    .job-list-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        margin: 2px 3px 10px;
    }

    .job-list-head strong {
        font-size: 11px;
    }

    .job-list-head small {
        color: var(--js-muted);
        font-size: 9px;
    }

    .job-list-card {
        display: block;
        margin-bottom: 10px;
        padding: 13px;
        border: 1px solid #f0eff8;
        border-radius: 13px;
        background: #fff;
        color: var(--js-ink);
        box-shadow: 0 3px 9px #25234a05;
        transition: .18s;
    }

    .job-list-card:hover {
        color: var(--js-ink);
        border-color: #b9b2ff;
        transform: translateY(-1px);
    }

    .job-list-card.current {
        border: 1.5px solid #5a49f0;
        box-shadow: 0 0 0 2px #5a49f012;
    }

    .job-list-company {
        display: flex;
        align-items: center;
        gap: 9px;
        margin-bottom: 9px;
    }

    .job-company-logo {
        width: 34px;
        height: 34px;
        flex: 0 0 34px;
        display: grid;
        place-items: center;
        border-radius: 9px;
        background: #f0f1ff;
        color: #5041df;
        font-size: 13px;
        font-weight: 800;
    }

    .job-list-company strong {
        display: block;
        font-size: 10px;
    }

    .job-list-company small {
        display: block;
        color: var(--js-muted);
        font-size: 9px;
        margin-top: 2px;
    }

    .job-list-card h3 {
        margin: 0 0 7px;
        font-size: 12px;
        line-height: 1.45;
        font-weight: 800;
    }

    .job-list-meta {
        display: flex;
        flex-wrap: wrap;
        gap: 9px;
        color: #5c52df;
        font-size: 9px;
        font-weight: 650;
    }

    .job-list-meta span:nth-child(2) {
        color: #777d91;
        font-weight: 500;
    }

    .job-list-card p {
        margin: 8px 0 0;
        color: var(--js-muted);
        font-size: 9px;
        line-height: 1.5;
    }

    .job-list-empty {
        padding: 18px;
        border-radius: 12px;
        background: #fff;
        color: var(--js-muted);
        font-size: 11px;
    }

    .job-detail-column {
        min-width: 0;
    }

    .job-detail-card {
        padding: 17px;
        margin-bottom: 12px;
        border: 1px solid #efeff8;
        border-radius: 14px;
        background: #fff;
        box-shadow: 0 3px 10px #25234a08;
    }

    .job-company-head {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        margin-bottom: 14px;
    }

    .job-company-main {
        display: flex;
        align-items: center;
        gap: 10px;
        min-width: 0;
    }

    .job-company-main .job-company-logo {
        width: 42px;
        height: 42px;
        flex-basis: 42px;
        font-size: 16px;
    }

    .job-company-main strong {
        display: block;
        font-size: 13px;
    }

    .job-company-main small {
        display: block;
        margin-top: 3px;
        color: var(--js-muted);
        font-size: 9px;
    }

    .job-company-actions {
        display: flex;
        gap: 6px;
    }

    .job-detail-card h2 {
        margin: 0 0 7px;
        font-size: 19px;
        line-height: 1.35;
        font-weight: 850;
    }

    .job-salary {
        margin: 0 0 10px;
        color: #4935e4;
        font-size: 17px;
        font-weight: 850;
    }

    .job-tags {
        display: flex;
        flex-wrap: wrap;
        gap: 6px;
        margin-bottom: 13px;
    }

    .job-tag {
        padding: 5px 9px;
        border-radius: 20px;
        background: #efefff;
        color: #5752ad;
        font-size: 9px;
        font-weight: 650;
    }

    .job-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
    }

    .job-apply-button,
    .job-secondary-button {
        min-height: 39px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 0 13px;
        border: 0;
        border-radius: 9px;
        font-size: 10px;
        font-weight: 750;
        cursor: pointer;
    }

    .job-apply-button {
        flex: 1;
        color: #fff;
        background: linear-gradient(100deg, #3926db, #762be8);
        box-shadow: 0 4px 10px #3926db25;
    }

    .job-apply-button:hover {
        color: #fff;
        filter: brightness(1.06);
    }

    .job-apply-button:disabled {
        opacity: .55;
        cursor: not-allowed;
    }

    .job-secondary-button {
        background: #efefff;
        color: #4a3bd9;
    }

    .job-secondary-button:hover {
        background: #e6e4ff;
        color: #3926db;
    }

    .job-save-form {
        display: inline-flex;
    }

    .job-save-form input {
        display: none;
    }

    .job-section-title {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 10px;
        margin: 0 0 13px;
        font-size: 14px;
        font-weight: 800;
    }

    .job-section-title small {
        color: var(--js-muted);
        font-size: 9px;
        font-weight: 600;
    }

    .job-skill-groups {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 9px;
    }

    .job-skill-box {
        padding: 12px;
        border-radius: 10px;
        background: #f3f3ff;
    }

    .job-skill-box strong {
        display: block;
        margin-bottom: 9px;
        font-size: 10px;
    }

    .job-skill-box.must strong {
        color: #5141df;
    }

    .job-skill-box.nice strong {
        color: #087b76;
    }

    .job-skill-pills {
        display: flex;
        flex-wrap: wrap;
        gap: 6px;
    }

    .job-skill-pill {
        padding: 5px 8px;
        border-radius: 6px;
        background: #fff;
        color: #51566c;
        font-size: 9px;
    }

    .job-skill-pill.must {
        border: 1px solid #dcd8ff;
        color: #5041df;
    }

    .job-skill-pill.nice {
        border: 1px solid #c9ece7;
        color: #087b76;
    }

    .job-skill-empty {
        color: var(--js-muted);
        font-size: 10px;
    }

    .job-content-text {
        color: #697087;
        font-size: 11px;
        line-height: 1.75;
    }

    .job-content-text p {
        margin: 0 0 10px;
        white-space: pre-line;
    }

    .job-content-text ul {
        padding-left: 18px;
        margin: 0 0 13px;
    }

    .job-content-text li {
        margin: 3px 0;
    }

    .job-content-text h4 {
        margin: 14px 0 7px;
        color: var(--js-ink);
        font-size: 11px;
        font-weight: 800;
    }

    .job-info-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 9px;
    }

    .job-info-item {
        padding: 10px;
        border-radius: 9px;
        background: #f5f5ff;
    }

    .job-info-item small {
        display: block;
        color: var(--js-muted);
        font-size: 9px;
    }

    .job-info-item strong {
        display: block;
        margin-top: 4px;
        color: var(--js-ink);
        font-size: 10px;
        overflow-wrap: anywhere;
    }

    .job-verified {
        color: #5746e7;
    }

    .job-alert {
        padding: 9px 12px;
        margin-bottom: 12px;
        border-radius: 9px;
        font-size: 10px;
    }

    .job-alert.success {
        background: #e8f7f0;
        color: #117c5e;
    }

    .job-alert.error {
        background: #fff0f0;
        color: #b42332;
    }

    .job-questions {
        display: grid;
        gap: 8px;
    }

    .job-question {
        padding: 10px;
        border-radius: 9px;
        background: #f5f5ff;
        color: #454b60;
        font-size: 10px;
    }

    .job-question small {
        color: #8a8ea1;
    }

    .job-footer {
        display: flex;
        justify-content: space-between;
        gap: 12px;
        padding: 20px 22px;
        color: #777d91;
        background: #f1f0ff;
        font-size: 9px;
    }

    .job-footer-links {
        display: flex;
        flex-wrap: wrap;
        gap: 15px;
    }

    .job-footer a {
        color: inherit;
    }

    @media (max-width: 1100px) {
        .job-show-shell {
            grid-template-columns: 175px minmax(0, 1fr);
        }

        .job-content {
            padding: 18px 15px 28px;
        }

        .job-layout {
            grid-template-columns: minmax(240px, .8fr) minmax(0, 1.2fr);
            gap: 11px;
        }

        .job-stats {
            gap: 8px;
        }
    }

    @media (max-width: 820px) {
        .job-show-shell {
            grid-template-columns: 1fr;
        }

        .job-sidebar {
            position: static;
            height: auto;
            padding: 10px 14px;
        }

        .job-brand {
            padding-bottom: 9px;
        }

        .job-sidebar-label,
        .job-sidebar-bottom {
            display: none;
        }

        .job-sidebar nav {
            display: flex;
            flex-wrap: wrap;
            gap: 4px;
        }

        .job-side-link {
            padding: 7px 9px;
        }

        .job-layout {
            grid-template-columns: 1fr;
        }

        .job-list-column {
            order: 2;
        }

        .job-detail-column {
            order: 1;
        }
    }

    @media (max-width: 560px) {
        .job-topbar {
            padding: 9px 12px;
        }

        .job-search {
            width: 52%;
        }

        .job-user>div:first-child,
        .job-top-actions .job-top-icon {
            display: none;
        }

        .job-content {
            padding: 15px 11px 24px;
        }

        .job-heading-row {
            flex-direction: column;
        }

        .job-stats {
            grid-template-columns: 1fr 1fr;
        }

        .job-filterbar form {
            min-width: 100%;
        }

        .job-skill-groups,
        .job-info-grid {
            grid-template-columns: 1fr;
        }

        .job-detail-card {
            padding: 14px;
        }

        .job-detail-card h2 {
            font-size: 17px;
        }

        .job-footer {
            flex-direction: column;
        }
    }
    /* Nhúng trong khung ứng viên (rc-main) */
    .job-show-page.jobs-embedded { min-height: 0; font-family: inherit; }
    .jobs-embedded .job-show-shell { display: block; min-height: 0; }
    .jobs-embedded .job-content { padding: 0; max-width: none; margin: 0; }
    .jobs-embedded .job-breadcrumb { margin-top: 0; }
    .jobs-embedded .job-footer { display: none; }
</style>

<?php
if ($jobsEmbed) {
    $cdTitle = 'Chi tiết việc làm';
    $cdSubtitle = '';
    require __DIR__ . '/../../candidate/_partials/layout_start.php';
}
?>
<div class="job-show-page<?= $jobsEmbed ? ' jobs-embedded' : '' ?>">
    <div class="job-show-shell">
        <?php if (!$jobsEmbed): ?>
        <!-- Sidebar -->
        <aside class="job-sidebar">
            <a class="job-brand" href="<?= $esc($dashboardUrl) ?>">
                <span class="job-brand-logo">C</span>
                <span>
                    <strong>CVSmart</strong>
                    <small>Candidate Workspace</small>
                </span>
            </a>

            <div class="job-sidebar-label">Danh mục làm việc</div>
            <nav>
                <a class="job-side-link" href="<?= $esc($dashboardUrl) ?>">
                    <span class="job-side-icon">▦</span> Tổng quan hồ sơ
                </a>
                <a class="job-side-link" href="<?= $esc($createCvUrl) ?>">
                    <span class="job-side-icon">▤</span> Trình tạo CV
                </a>
                <a class="job-side-link" href="<?= $esc(url('candidate/cvs')) ?>">
                    <span class="job-side-icon">▣</span> CV của tôi
                </a>
                <a class="job-side-link active" href="<?= $esc($jobsUrl) ?>">
                    <span class="job-side-icon">▱</span> Việc làm phù hợp
                </a>
                <a class="job-side-link" href="<?= $esc(url('candidate/applications')) ?>">
                    <span class="job-side-icon">▧</span> Việc đã ứng tuyển
                </a>
                <a class="job-side-link" href="<?= $esc(url('candidate/saved-jobs')) ?>">
                    <span class="job-side-icon">☆</span> Việc làm đã lưu
                </a>
                <a class="job-side-link" href="<?= $esc(url('candidate/profile')) ?>">
                    <span class="job-side-icon">⚙</span> Cài đặt tài khoản
                </a>
            </nav>

            <div class="job-sidebar-bottom">
                <div class="job-usage-card">
                    <strong><span>Lượt tạo tháng này</span><span>18/25</span></strong>
                    <div class="job-usage-track"><span></span></div>
                    <small>Nâng cấp Pro để mở khóa không giới hạn</small>
                </div>
                <a class="job-upgrade" href="<?= $esc(url('pricing')) ?>">♙ Gói Pro Candidate</a>
            </div>
        </aside>
        <?php endif; ?>

        <!-- Main content -->
        <main class="job-main">
            <?php if (!$jobsEmbed): ?>
            <header class="job-topbar">
                <form class="job-search" method="get" action="<?= $esc($jobsUrl) ?>">
                    <span>⌕</span>
                    <input type="hidden" name="action" value="jobs">
                    <input type="search" name="q" placeholder="Tìm CV, từ khóa năng lực, JD tuyển dụng...">
                </form>

                <div class="job-top-actions">
                    <span class="job-pro-status">✥ Trạng thái: Gói Pro</span>
                    <span class="job-top-icon">?</span>
                    <span class="job-top-icon">♧</span>
                    <div class="job-user">
                        <div>
                            <strong><?= $esc($userName) ?></strong>
                            <small><?= $esc($userRole) ?></small>
                        </div>
                        <span class="job-user-avatar"><?= $esc($avatarInitial) ?></span>
                    </div>
                </div>
            </header>
            <?php endif; ?>

            <div class="job-content">

                <nav class="job-breadcrumb" aria-label="Breadcrumb">
                    <a href="<?= $esc($dashboardUrl) ?>">Không gian ứng viên</a>
                    <span>›</span>
                    <a href="<?= $esc($jobsUrl) ?>">Việc làm phù hợp</a>
                    <span>›</span>
                    <span>Chi tiết việc làm</span>
                </nav>

                <?php if ($flashSuccess): ?>
                    <div class="job-alert success"><?= $esc($flashSuccess) ?></div>
                <?php endif; ?>
                <?php if ($flashError): ?>
                    <div class="job-alert error"><?= $esc($flashError) ?></div>
                <?php endif; ?>

                <div class="job-heading-row">
                    <div class="job-heading">
                        <h1><?= $esc($jobTitle) ?></h1>
                        <p>
                            Khám phá thông tin tuyển dụng, yêu cầu kỹ năng và quyền lợi
                            của vị trí tại <?= $esc($companyName) ?>.
                        </p>
                    </div>
                    <div class="job-heading-actions">
                        <button class="job-icon-button" type="button" title="Chia sẻ tin tuyển dụng"
                            onclick="if (navigator.share) { navigator.share({title: <?= json_encode($jobTitle, JSON_UNESCAPED_UNICODE) ?>, url: location.href}); } else { navigator.clipboard.writeText(location.href); this.textContent='✓'; }">↗</button>
                        <?php if (($me['role_code'] ?? '') === 'candidate'): ?>
                            <form class="job-save-form" method="post" action="<?= $esc($saveUrl) ?>">
                                <?= csrf_field() ?>
                                <input type="hidden" name="job_id" value="<?= $jobId ?>">
                                <button class="job-icon-button" type="submit"
                                    title="<?= $isSaved ? 'Bỏ lưu tin' : 'Lưu tin' ?>"
                                    aria-label="<?= $isSaved ? 'Bỏ lưu tin' : 'Lưu tin' ?>">
                                    <?= $isSaved ? '★' : '☆' ?>
                                </button>
                            </form>
                        <?php else: ?>
                            <a class="job-icon-button d-grid" href="<?= $esc($loginUrl) ?>" title="Đăng nhập để lưu tin">☆</a>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Các thông tin chính -->
                <section class="job-stats">
                    <div class="job-stat">
                        <span class="job-stat-icon">＄</span>
                        <div>
                            <strong><?= $esc($salaryText) ?></strong>
                            <small>Mức lương</small>
                        </div>
                    </div>
                    <div class="job-stat">
                        <span class="job-stat-icon">◎</span>
                        <div>
                            <strong><?= $esc($level !== '' ? $level : 'Đang cập nhật') ?></strong>
                            <small>Cấp bậc tuyển dụng</small>
                        </div>
                    </div>
                    <div class="job-stat">
                        <span class="job-stat-icon">⌖</span>
                        <div>
                            <strong><?= $esc($location !== '' ? $location : 'Linh hoạt') ?></strong>
                            <small>Địa điểm làm việc</small>
                        </div>
                    </div>
                    <div class="job-stat">
                        <span class="job-stat-icon">◷</span>
                        <div>
                            <strong><?= $esc($deadline) ?></strong>
                            <small>Hạn nộp hồ sơ</small>
                        </div>
                    </div>
                </section>

                <!-- Tìm kiếm nhanh -->
                <section class="job-filterbar">
                    <form method="get" action="<?= $esc($jobsUrl) ?>">
                        <input type="hidden" name="action" value="jobs">
                        <input type="search" name="q" placeholder="Tìm vị trí, công ty hoặc kỹ năng...">
                        <button type="submit">Tìm việc</button>
                    </form>
                    <span class="job-filter-chip active">✦ <?= $esc($workMode) ?></span>
                    <?php if ($level !== ''): ?>
                        <span class="job-filter-chip"><?= $esc($level) ?></span>
                    <?php endif; ?>
                    <?php if ($department !== ''): ?>
                        <span class="job-filter-chip"><?= $esc($department) ?></span>
                    <?php endif; ?>
                </section>

                <div class="job-layout">

                    <!-- Danh sách việc liên quan -->
                    <section class="job-list-column">
                        <div class="job-list-head">
                            <strong>Việc làm liên quan</strong>
                            <small><?= count($relatedJobs) ?> vị trí</small>
                        </div>

                        <a class="job-list-card current" href="<?= $esc(url('jobs/show', ['id' => $jobId])) ?>">
                            <div class="job-list-company">
                                <span class="job-company-logo"><?= $esc(mb_strtoupper(mb_substr($companyName, 0, 1, 'UTF-8'), 'UTF-8')) ?></span>
                                <span>
                                    <strong><?= $esc($companyName) ?> <?= $companyVerified ? '✓' : '' ?></strong>
                                    <small><?= $esc($job['company_industry'] ?? 'Nhà tuyển dụng') ?></small>
                                </span>
                            </div>
                            <h3><?= $esc($jobTitle) ?></h3>
                            <div class="job-list-meta">
                                <span>＄ <?= $esc($salaryText) ?></span>
                                <span>⌖ <?= $esc($location ?: 'Linh hoạt') ?></span>
                            </div>
                            <p>Vị trí đang được xem · <?= $esc($workMode) ?></p>
                        </a>

                        <?php foreach ($relatedJobs as $item): ?>
                            <?php
                            $itemCompany = (string) ($item['company_name'] ?? $companyName);
                            $itemSalary = $formatSalary($item);
                            ?>
                            <a class="job-list-card" href="<?= $esc(url('jobs/show', ['id' => (int) ($item['id'] ?? 0)])) ?>">
                                <div class="job-list-company">
                                    <span class="job-company-logo"><?= $esc(mb_strtoupper(mb_substr($itemCompany, 0, 1, 'UTF-8'), 'UTF-8')) ?></span>
                                    <span>
                                        <strong><?= $esc($itemCompany) ?></strong>
                                        <small><?= $esc($item['department'] ?? 'Cơ hội nghề nghiệp') ?></small>
                                    </span>
                                </div>
                                <h3><?= $esc($item['title'] ?? 'Vị trí tuyển dụng') ?></h3>
                                <div class="job-list-meta">
                                    <span>＄ <?= $esc($itemSalary) ?></span>
                                    <span>⌖ <?= $esc($item['location'] ?? 'Linh hoạt') ?></span>
                                </div>
                                <p><?= $esc($item['level'] ?? 'Đang tuyển') ?> · <?= $esc($workModes[$item['work_mode'] ?? ''] ?? 'Linh hoạt') ?></p>
                            </a>
                        <?php endforeach; ?>

                        <?php if (!$relatedJobs): ?>
                            <div class="job-list-empty">
                                Chưa có tin tuyển dụng liên quan khác. Bạn có thể xem thêm các cơ hội việc làm mới.
                                <a class="d-block mt-2 fw-bold" href="<?= $esc($jobsUrl) ?>">Khám phá tất cả việc làm →</a>
                            </div>
                        <?php endif; ?>
                    </section>

                    <!-- Chi tiết công việc -->
                    <div class="job-detail-column">

                        <section class="job-detail-card">
                            <div class="job-company-head">
                                <div class="job-company-main">
                                    <span class="job-company-logo"><?= $esc(mb_strtoupper(mb_substr($companyName, 0, 1, 'UTF-8'), 'UTF-8')) ?></span>
                                    <span>
                                        <strong>
                                            <?= $esc($companyName) ?>
                                            <?php if ($companyVerified): ?>
                                                <span class="job-verified" title="Công ty đã xác minh">✥</span>
                                            <?php endif; ?>
                                        </strong>
                                        <small>
                                            <?= $esc($job['company_industry'] ?? 'Doanh nghiệp') ?>
                                            <?php if ($location !== ''): ?> · <?= $esc($location) ?><?php endif; ?>
                                        </small>
                                    </span>
                                </div>
                                <div class="job-company-actions">
                                    <?php if ($companyWebsite !== ''): ?>
                                        <a class="job-icon-button d-grid" href="<?= $esc($companyWebsite) ?>" target="_blank" rel="noopener" title="Website công ty">↗</a>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <h2><?= $esc($jobTitle) ?></h2>
                            <p class="job-salary"><?= $esc($salaryText) ?><?= !empty($job['show_salary']) && empty($job['salary_negotiable']) ? ' / tháng' : '' ?></p>

                            <div class="job-tags">
                                <span class="job-tag"><?= $esc($workMode) ?></span>
                                <?php if ($level !== ''): ?><span class="job-tag"><?= $esc($level) ?></span><?php endif; ?>
                                <?php if ($department !== ''): ?><span class="job-tag"><?= $esc($department) ?></span><?php endif; ?>
                                <?php if (!empty($job['priority'])): ?><span class="job-tag"><?= $job['priority'] === 'urgent' ? 'Ưu tiên tuyển gấp' : 'Vị trí chiến lược' ?></span><?php endif; ?>
                            </div>

                            <div class="job-actions">
                                <?php if ($hasApplied): ?>
                                    <button type="button" class="job-apply-button" disabled>✓ Bạn đã ứng tuyển vị trí này</button>
                                <?php elseif ($canApply): ?>
                                    <a class="job-apply-button" href="<?= $esc($applyUrl) ?>">▷ Nộp hồ sơ ngay</a>
                                <?php elseif (($me['role_code'] ?? '') === 'candidate'): ?>
                                    <button type="button" class="job-apply-button" disabled>Vị trí hiện không nhận hồ sơ</button>
                                <?php else: ?>
                                    <a class="job-apply-button" href="<?= $esc($loginUrl) ?>">Đăng nhập để ứng tuyển</a>
                                <?php endif; ?>

                                <a class="job-secondary-button" href="<?= $esc($createCvUrl) ?>">✧ Tạo / cập nhật CV</a>
                            </div>
                        </section>

                        <section class="job-detail-card">
                            <h3 class="job-section-title">
                                Đối chiếu kỹ năng của vị trí
                                <small><?= count($mustSkills) ?> kỹ năng bắt buộc</small>
                            </h3>

                            <div class="job-skill-groups">
                                <div class="job-skill-box must">
                                    <strong>● Kỹ năng chuyên môn (Bắt buộc)</strong>
                                    <?php if ($mustSkills): ?>
                                        <div class="job-skill-pills">
                                            <?php foreach ($mustSkills as $skill): ?>
                                                <span class="job-skill-pill must"><?= $esc($skill['name'] ?? '') ?></span>
                                            <?php endforeach; ?>
                                        </div>
                                    <?php else: ?>
                                        <span class="job-skill-empty">Nhà tuyển dụng chưa chỉ định kỹ năng bắt buộc.</span>
                                    <?php endif; ?>
                                </div>

                                <div class="job-skill-box nice">
                                    <strong>● Kỹ năng ưu tiên</strong>
                                    <?php if ($niceSkills): ?>
                                        <div class="job-skill-pills">
                                            <?php foreach ($niceSkills as $skill): ?>
                                                <span class="job-skill-pill nice"><?= $esc($skill['name'] ?? '') ?></span>
                                            <?php endforeach; ?>
                                        </div>
                                    <?php else: ?>
                                        <span class="job-skill-empty">Chưa có kỹ năng ưu tiên được cung cấp.</span>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <p class="job-content-text mt-3 mb-0">
                                Danh sách trên được lấy từ yêu cầu tuyển dụng của nhà tuyển dụng.
                                Điểm tương thích ATS cá nhân sẽ được tính khi bạn chọn CV và ứng tuyển.
                            </p>
                        </section>

                        <section class="job-detail-card">
                            <h3 class="job-section-title">Thông tin tuyển dụng</h3>
                            <div class="job-info-grid">
                                <div class="job-info-item">
                                    <small>Mã tuyển dụng</small>
                                    <strong><?= $esc($job['job_code'] ?? 'Đang cập nhật') ?></strong>
                                </div>
                                <div class="job-info-item">
                                    <small>Số lượng cần tuyển</small>
                                    <strong><?= (int) ($job['headcount'] ?? 1) ?> người</strong>
                                </div>
                                <div class="job-info-item">
                                    <small>Ngày đăng</small>
                                    <strong><?= $esc($createdAt ?: 'Đang cập nhật') ?></strong>
                                </div>
                                <div class="job-info-item">
                                    <small>Hạn nộp hồ sơ</small>
                                    <strong><?= $esc($deadline) ?></strong>
                                </div>
                                <div class="job-info-item">
                                    <small>Người đăng tuyển</small>
                                    <strong><?= $esc($job['recruiter_name'] ?? 'Nhà tuyển dụng') ?></strong>
                                </div>
                                <div class="job-info-item">
                                    <small>Website công ty</small>
                                    <strong>
                                        <?php if ($companyWebsite !== ''): ?>
                                            <a href="<?= $esc($companyWebsite) ?>" target="_blank" rel="noopener"><?= $esc($companyWebsite) ?></a>
                                        <?php else: ?>
                                            Chưa cập nhật
                                        <?php endif; ?>
                                    </strong>
                                </div>
                            </div>
                        </section>

                        <section class="job-detail-card">
                            <h3 class="job-section-title">Mô tả công việc &amp; Trách nhiệm chính</h3>
                            <div class="job-content-text">
                                <?php if ($responsibilities): ?>
                                    <ul>
                                        <?php foreach ($responsibilities as $line): ?>
                                            <li><?= $esc($line) ?></li>
                                        <?php endforeach; ?>
                                    </ul>
                                <?php else: ?>
                                    <p>Nhà tuyển dụng chưa cập nhật mô tả công việc.</p>
                                <?php endif; ?>
                            </div>
                        </section>

                        <section class="job-detail-card">
                            <h3 class="job-section-title">Yêu cầu ứng viên</h3>
                            <div class="job-content-text">
                                <?php if ($requirements): ?>
                                    <ul>
                                        <?php foreach ($requirements as $line): ?>
                                            <li><?= $esc($line) ?></li>
                                        <?php endforeach; ?>
                                    </ul>
                                <?php else: ?>
                                    <p>Nhà tuyển dụng chưa cập nhật yêu cầu ứng viên.</p>
                                <?php endif; ?>
                            </div>
                        </section>

                        <section class="job-detail-card">
                            <h3 class="job-section-title">Quyền lợi &amp; Đãi ngộ đặc biệt</h3>
                            <div class="job-content-text">
                                <?php if ($benefits): ?>
                                    <ul>
                                        <?php foreach ($benefits as $line): ?>
                                            <li><?= $esc($line) ?></li>
                                        <?php endforeach; ?>
                                    </ul>
                                <?php else: ?>
                                    <p>Thông tin quyền lợi sẽ được nhà tuyển dụng trao đổi trong quá trình tuyển dụng.</p>
                                <?php endif; ?>
                            </div>
                        </section>

                        <?php if ($questions): ?>
                            <section class="job-detail-card">
                                <h3 class="job-section-title">Câu hỏi sàng lọc</h3>
                                <div class="job-questions">
                                    <?php foreach ($questions as $index => $question): ?>
                                        <div class="job-question">
                                            <strong><?= $index + 1 ?>. <?= $esc($question['question'] ?? '') ?></strong>
                                            <small class="d-block mt-1">
                                                <?= ($question['answer_type'] ?? '') === 'multiple_choice' ? 'Câu hỏi trắc nghiệm' : 'Câu hỏi Có / Không' ?>
                                                <?= !empty($question['is_required']) ? ' · Bắt buộc' : ' · Không bắt buộc' ?>
                                            </small>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            </section>
                        <?php endif; ?>

                        <section class="job-detail-card">
                            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
                                <span class="job-content-text mb-0">◎ CV của bạn có thể được dùng để ứng tuyển vị trí này.</span>
                                <?php if ($hasApplied): ?>
                                    <span class="job-tag">Bạn đã nộp hồ sơ</span>
                                <?php elseif ($canApply): ?>
                                    <a class="job-apply-button" href="<?= $esc($applyUrl) ?>">Ứng tuyển ngay bây giờ →</a>
                                <?php endif; ?>
                            </div>
                        </section>

                    </div>
                </div>
            </div>

            <footer class="job-footer">
                <span>© <?= date('Y') ?> CVSmart AI Technologies. Built for next-generation career growth.</span>
                <span class="job-footer-links">
                    <a href="#">Security &amp; Encryption</a>
                    <a href="#">Privacy Policy</a>
                    <a href="#">Terms of Service</a>
                </span>
            </footer>
        </main>
    </div>
</div>
<?php if ($jobsEmbed) require __DIR__ . '/../../candidate/_partials/layout_end.php'; ?>
