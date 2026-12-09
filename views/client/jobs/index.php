<?php

/**
 * View: client/jobs/index
 * Controller truyền vào: $filters, $result, $skills
 */

$filters = is_array($filters ?? null) ? $filters : [];
$result  = is_array($result ?? null) ? $result : [];
$jobs    = is_array($result['data'] ?? null) ? $result['data'] : [];
$skills  = is_array($skills ?? null) ? $skills : [];

$e = static function ($value): string {
    return function_exists('e')
        ? e((string) ($value ?? ''))
        : htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');
};

$me = function_exists('auth') ? (auth() ?: []) : [];
$userName = (string) ($me['full_name'] ?? 'Ứng viên');
$initial = function_exists('mb_substr')
    ? mb_strtoupper(mb_substr($userName, 0, 1, 'UTF-8'), 'UTF-8')
    : strtoupper(substr($userName, 0, 1));

$jobsUrl = url('jobs');
$showUrl = static fn($id) => url('jobs/show', ['id' => (int) $id]);
$loginUrl = url('login');
$pricingUrl = url('pricing');
$dashboardUrl = url('candidate/dashboard');
$createCvUrl = url('candidate/cvs/create');

$q = (string) ($filters['q'] ?? '');
$location = (string) ($filters['location'] ?? '');
$workMode = (string) ($filters['work_mode'] ?? '');
$level = (string) ($filters['level'] ?? '');
$minSalary = (string) ($filters['min_salary'] ?? '');
$skillId = (string) ($filters['skill_id'] ?? '');
$total = (int) ($result['total'] ?? count($jobs));
$page = max(1, (int) ($result['page'] ?? 1));
$pages = max(1, (int) ($result['pages'] ?? 1));

$formatSalary = static function (array $job): string {
    if (function_exists('salary_range')) {
        return (string) salary_range($job);
    }
    if (!empty($job['salary_negotiable']) || empty($job['show_salary'])) {
        return 'Thỏa thuận';
    }
    $min = (int) ($job['salary_min'] ?? 0);
    $max = (int) ($job['salary_max'] ?? 0);
    if ($min <= 0 && $max <= 0) return 'Thỏa thuận';
    if ($min > 0 && $max > 0) return number_format($min) . ' – ' . number_format($max) . ' triệu VND';
    return number_format(max($min, $max)) . ' triệu VND';
};

$workModeLabel = static function ($mode): string {
    $map = [
        'onsite' => 'Tại văn phòng',
        'remote' => 'Remote',
        'hybrid' => 'Hybrid',
    ];
    return $map[$mode] ?? ((string) $mode ?: 'Chưa cập nhật');
};

$levelLabel = static function ($level): string {
    $map = [
        'intern' => 'Thực tập',
        'fresher' => 'Fresher',
        'junior' => 'Junior',
        'middle' => 'Middle',
        'senior' => 'Senior',
        'lead' => 'Lead',
        'manager' => 'Manager',
    ];
    return $map[strtolower((string) $level)] ?? ((string) $level ?: 'Mọi cấp bậc');
};

$selectedJob = is_array($selectedJob ?? null) ? $selectedJob : ($jobs[0] ?? null);
$selectedJobId = (int) ($selectedJob['id'] ?? 0);
$selectJobUrl = static function ($id) use ($jobsUrl): string {
    $query = array_merge($_GET, ['selected_job' => (int) $id]);
    return url('jobs', $query);
};
$detailText = static function ($value) use ($e): string {
    $value = trim((string) ($value ?? ''));
    return $value === '' ? '<span class="jobs-detail-muted">Nhà tuyển dụng chưa cập nhật nội dung này.</span>' : nl2br($e($value));
};
// Ứng viên đã đăng nhập: dùng chung khung (sidebar/topbar) của không gian ứng viên.
$jobsEmbed = !empty($me) && ($me['role_code'] ?? '') === 'candidate';
$flashSuccess = function_exists('flash') ? flash('success') : null;
$flashError = function_exists('flash') ? flash('error') : null;
?>

<style>
    body:has(.jobs-index-page:not(.jobs-embedded)) {
        background: #f8f7ff;
        color: #171d32;
    }

    body:has(.jobs-index-page:not(.jobs-embedded))>nav,
    body:has(.jobs-index-page:not(.jobs-embedded)) .container>h1 {
        display: none !important;
    }

    body:has(.jobs-index-page:not(.jobs-embedded)) .container {
        width: 100%;
        max-width: 100% !important;
        padding: 0 !important;
    }

    body:has(.jobs-index-page:not(.jobs-embedded)) .container>.row {
        margin: 0;
    }

    .jobs-index-page {
        --purple: #3926db;
        --violet: #762be8;
        --ink: #171d32;
        --muted: #74798e;
        --line: #e9eaf5;
        font-family: Inter, "Segoe UI", Arial, sans-serif;
        min-height: 100vh;
        color: var(--ink);
        font-size: 13px;
    }

    .jobs-index-page * {
        box-sizing: border-box;
    }

    .jobs-index-page a {
        text-decoration: none;
    }

    .jobs-shell {
        display: grid;
        grid-template-columns: 198px minmax(0, 1fr);
        min-height: 100vh;
    }

    .jobs-sidebar {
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

    .jobs-brand {
        display: flex;
        align-items: center;
        gap: 9px;
        padding: 0 6px 27px;
        color: var(--ink);
    }

    .jobs-brand-logo {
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

    .jobs-brand strong {
        display: block;
        font-size: 14px;
        line-height: 1.1;
    }

    .jobs-brand small {
        display: block;
        margin-top: 3px;
        color: #7564db;
        font-size: 9px;
        font-weight: 600;
    }

    .jobs-side-label {
        margin: 0 7px 9px;
        color: #7d8195;
        font-size: 9px;
        font-weight: 800;
        letter-spacing: .45px;
    }

    .jobs-side-link {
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

    .jobs-side-link:hover,
    .jobs-side-link.active {
        color: var(--purple);
        background: #e3e1ff;
    }

    .jobs-side-icon {
        width: 18px;
        text-align: center;
        font-size: 15px;
    }

    .jobs-sidebar-bottom {
        margin-top: auto;
    }

    .jobs-usage {
        padding: 12px;
        margin-bottom: 9px;
        border-radius: 12px;
        background: #e4e6ff;
    }

    .jobs-usage strong {
        display: flex;
        justify-content: space-between;
        color: #4538d4;
        font-size: 9px;
    }

    .jobs-usage-track {
        height: 6px;
        margin: 8px 0;
        border-radius: 10px;
        background: #fff;
        overflow: hidden;
    }

    .jobs-usage-track span {
        display: block;
        width: 72%;
        height: 100%;
        border-radius: inherit;
        background: linear-gradient(90deg, #4935df, #8a42ec);
    }

    .jobs-usage small {
        color: #73788f;
        font-size: 9px;
        line-height: 1.4;
    }

    .jobs-upgrade {
        display: flex;
        justify-content: center;
        align-items: center;
        padding: 9px 8px;
        border-radius: 9px;
        color: #fff;
        background: linear-gradient(100deg, #3926db, #792be8);
        font-size: 10px;
        font-weight: 750;
    }

    .jobs-upgrade:hover {
        color: #fff;
        filter: brightness(1.06);
    }

    .jobs-main {
        min-width: 0;
    }

    .jobs-topbar {
        min-height: 57px;
        padding: 10px 23px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        background: #fff;
        border-bottom: 1px solid #eeeff8;
    }

    .jobs-global-search {
        width: min(390px, 45%);
        display: flex;
        align-items: center;
        gap: 9px;
        padding: 9px 12px;
        border-radius: 10px;
        background: #f4f4fc;
        color: #81869a;
    }

    .jobs-global-search input {
        width: 100%;
        border: 0;
        outline: 0;
        background: transparent;
        color: var(--ink);
        font-size: 10px;
    }

    .jobs-top-actions {
        display: flex;
        align-items: center;
        gap: 13px;
    }

    .jobs-pro-status {
        padding: 6px 11px;
        border-radius: 20px;
        background: #efedff;
        color: #5142dc;
        font-size: 9px;
        font-weight: 750;
    }

    .jobs-top-icon {
        width: 29px;
        height: 29px;
        display: grid;
        place-items: center;
        border-radius: 50%;
        background: #f2f2fa;
        color: #646a80;
    }

    .jobs-user {
        display: flex;
        align-items: center;
        gap: 8px;
        text-align: right;
    }

    .jobs-user strong {
        display: block;
        font-size: 10px;
    }

    .jobs-user small {
        display: block;
        color: var(--muted);
        font-size: 9px;
    }

    .jobs-avatar {
        width: 29px;
        height: 29px;
        display: grid;
        place-items: center;
        border-radius: 50%;
        color: #fff;
        background: var(--purple);
        font-weight: 800;
    }

    .jobs-content {
        padding: 21px 22px 35px;
        max-width: 1500px;
        margin: 0 auto;
    }

    .jobs-breadcrumb {
        display: flex;
        align-items: center;
        gap: 7px;
        margin-bottom: 9px;
        color: #7b8094;
        font-size: 10px;
    }

    .jobs-breadcrumb a {
        color: #555b70;
    }

    .jobs-breadcrumb span:last-child {
        color: var(--purple);
        font-weight: 700;
    }

    .jobs-heading-row {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 20px;
        margin-bottom: 17px;
    }

    .jobs-heading h1 {
        margin: 0 0 5px;
        font-size: clamp(22px, 2.5vw, 29px);
        line-height: 1.2;
        font-weight: 850;
        letter-spacing: -.65px;
    }

    .jobs-heading p {
        max-width: 720px;
        margin: 0;
        color: var(--muted);
        font-size: 11px;
        line-height: 1.6;
    }

    .jobs-match-pill {
        flex: 0 0 auto;
        padding: 8px 12px;
        border-radius: 10px;
        background: #eeecff;
        color: #5142dc;
        font-size: 10px;
        font-weight: 750;
    }

    .jobs-stats {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 11px;
        margin-bottom: 17px;
    }

    .jobs-stat {
        min-height: 66px;
        display: flex;
        align-items: center;
        gap: 11px;
        padding: 12px;
        border: 1px solid #f0eff8;
        border-radius: 12px;
        background: #fff;
    }

    .jobs-stat-icon {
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

    .jobs-stat strong {
        display: block;
        font-size: 15px;
        font-weight: 800;
        line-height: 1.2;
    }

    .jobs-stat small {
        display: block;
        margin-top: 4px;
        color: var(--muted);
        font-size: 9px;
        line-height: 1.3;
    }

    .jobs-filterbar {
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

    .jobs-filterbar form {
        display: flex;
        flex: 1;
        min-width: 220px;
        gap: 7px;
        flex-wrap: wrap;
    }

    .jobs-filterbar input,
    .jobs-filterbar select {
        min-width: 0;
        padding: 8px 10px;
        border: 1px solid #e9eaf5;
        border-radius: 8px;
        outline: 0;
        background: #fafaff;
        color: #454b61;
        font-size: 10px;
    }

    .jobs-filterbar input[name=q] {
        flex: 1;
        min-width: 160px;
    }

    .jobs-filterbar button {
        border: 0;
        border-radius: 8px;
        padding: 8px 13px;
        color: #fff;
        background: var(--purple);
        font-size: 10px;
        font-weight: 700;
        cursor: pointer;
    }

    .jobs-clear {
        padding: 7px 10px;
        border-radius: 8px;
        background: #f0efff;
        color: #5e53d8;
        font-size: 10px;
        font-weight: 700;
    }

    .jobs-layout {
        display: grid;
        grid-template-columns: minmax(270px, .78fr) minmax(0, 1.22fr);
        gap: 16px;
        align-items: start;
    }

    .jobs-list-column,
    .jobs-detail-column {
        min-width: 0;
    }

    .jobs-list-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        margin: 2px 3px 10px;
    }

    .jobs-list-head strong {
        font-size: 11px;
    }

    .jobs-list-head small {
        color: var(--muted);
        font-size: 9px;
    }

    .jobs-card {
        display: block;
        margin-bottom: 10px;
        padding: 13px;
        border: 1px solid #f0eff8;
        border-radius: 13px;
        background: #fff;
        color: var(--ink);
        box-shadow: 0 3px 9px #25234a05;
        transition: .18s;
    }

    .jobs-card:hover {
        color: var(--ink);
        border-color: #b9b2ff;
        transform: translateY(-1px);
    }

    .jobs-card.selected {
        border: 1.5px solid #5a49f0;
        box-shadow: 0 0 0 2px #5a49f012;
    }

    .jobs-card-company {
        display: flex;
        align-items: center;
        gap: 9px;
        margin-bottom: 9px;
    }

    .jobs-company-logo {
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

    .jobs-card-company strong {
        display: block;
        font-size: 10px;
    }

    .jobs-card-company small {
        display: block;
        margin-top: 2px;
        color: var(--muted);
        font-size: 9px;
    }

    .jobs-card h3 {
        margin: 0 0 7px;
        font-size: 12px;
        line-height: 1.45;
        font-weight: 800;
    }

    .jobs-meta {
        display: flex;
        flex-wrap: wrap;
        gap: 9px;
        color: #5c52df;
        font-size: 9px;
        font-weight: 650;
    }

    .jobs-meta span:nth-child(2) {
        color: #777d91;
        font-weight: 500;
    }

    .jobs-card-skills {
        display: flex;
        flex-wrap: wrap;
        gap: 5px;
        margin-top: 9px;
    }

    .jobs-skill {
        padding: 4px 7px;
        border-radius: 6px;
        background: #f0efff;
        color: #6257c9;
        font-size: 8px;
        font-weight: 650;
    }

    .jobs-card-actions {
        display: flex;
        gap: 7px;
        margin-top: 11px;
    }

    .jobs-card-btn {
        flex: 1;
        padding: 7px 8px;
        border-radius: 8px;
        text-align: center;
        background: #eeedff;
        color: #5142dc;
        font-size: 9px;
        font-weight: 750;
    }

    .jobs-card-btn.primary {
        color: #fff;
        background: linear-gradient(100deg, #3926db, #792be8);
    }

    .jobs-empty {
        padding: 22px;
        border-radius: 12px;
        background: #fff;
        color: var(--muted);
        text-align: center;
        font-size: 11px;
    }

    .jobs-detail-card {
        padding: 17px;
        margin-bottom: 12px;
        border: 1px solid #efeff8;
        border-radius: 14px;
        background: #fff;
        box-shadow: 0 3px 10px #25234a08;
    }

    .jobs-company-head {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        margin-bottom: 14px;
    }

    .jobs-company-main {
        display: flex;
        align-items: center;
        gap: 10px;
        min-width: 0;
    }

    .jobs-company-main .jobs-company-logo {
        width: 42px;
        height: 42px;
        flex-basis: 42px;
    }

    .jobs-company-main strong {
        display: block;
        font-size: 13px;
    }

    .jobs-company-main small {
        display: block;
        margin-top: 3px;
        color: var(--muted);
        font-size: 9px;
    }

    .jobs-verified {
        color: #5744ed;
    }

    .jobs-detail-card h2 {
        margin: 0 0 8px;
        font-size: 17px;
        line-height: 1.4;
        font-weight: 850;
    }

    .jobs-salary {
        margin: 0 0 10px;
        color: #4934e4;
        font-size: 17px;
        font-weight: 850;
    }

    .jobs-tags {
        display: flex;
        flex-wrap: wrap;
        gap: 7px;
        margin-bottom: 14px;
    }

    .jobs-tag {
        padding: 6px 9px;
        border-radius: 20px;
        background: #f0efff;
        color: #5c53c7;
        font-size: 9px;
        font-weight: 650;
    }

    .jobs-detail-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
    }

    .jobs-detail-actions a {
        flex: 1;
        min-width: 150px;
        padding: 10px 12px;
        border-radius: 9px;
        text-align: center;
        background: linear-gradient(100deg, #3926db, #792be8);
        color: #fff;
        font-size: 10px;
        font-weight: 750;
    }

    .jobs-detail-actions a.secondary {
        background: #eeedff;
        color: #5142dc;
    }

    .jobs-detail-section h3 {
        margin: 0 0 10px;
        font-size: 14px;
    }

    .jobs-detail-section p,
    .jobs-detail-section li {
        color: #70758a;
        font-size: 11px;
        line-height: 1.75;
    }

    .jobs-detail-section ul {
        padding-left: 18px;
        margin: 0;
    }

    .jobs-pagination {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 6px;
        margin: 15px 0;
    }

    .jobs-pagination a,
    .jobs-pagination span {
        min-width: 29px;
        padding: 7px 9px;
        border-radius: 7px;
        text-align: center;
        background: #fff;
        color: #5142dc;
        font-size: 10px;
        font-weight: 700;
    }

    .jobs-pagination .current {
        background: var(--purple);
        color: #fff;
    }

    .jobs-flash {
        padding: 10px 13px;
        margin-bottom: 12px;
        border-radius: 9px;
        background: #e8f8ef;
        color: #167344;
        font-size: 11px;
    }

    .jobs-flash.error {
        background: #fff0f0;
        color: #b42318;
    }

    @media(max-width:1050px) {
        .jobs-shell {
            grid-template-columns: 175px minmax(0, 1fr);
        }

        .jobs-layout {
            grid-template-columns: minmax(250px, .9fr) minmax(0, 1.1fr);
        }

        .jobs-stats {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .jobs-filterbar select {
            flex: 1;
        }
    }

    @media(max-width:760px) {
        .jobs-shell {
            display: block;
        }

        .jobs-sidebar {
            position: relative;
            width: 100%;
            height: auto;
            padding: 12px;
        }

        .jobs-brand {
            padding-bottom: 10px;
        }

        .jobs-side-label,
        .jobs-sidebar-bottom {
            display: none;
        }

        .jobs-sidebar nav {
            display: flex;
            overflow: auto;
            gap: 5px;
        }

        .jobs-side-link {
            white-space: nowrap;
            padding: 8px;
        }

        .jobs-topbar {
            padding: 10px 13px;
        }

        .jobs-global-search {
            width: 45%;
        }

        .jobs-pro-status,
        .jobs-top-icon {
            display: none;
        }

        .jobs-content {
            padding: 16px 12px 25px;
        }

        .jobs-heading-row {
            display: block;
        }

        .jobs-match-pill {
            display: inline-block;
            margin-top: 10px;
        }

        .jobs-layout {
            grid-template-columns: 1fr;
        }

        .jobs-detail-column {
            grid-row: 1;
        }

        .jobs-stats {
            gap: 7px;
        }

        .jobs-stat {
            padding: 9px;
        }
    }

    @media(max-width:430px) {
        .jobs-user>span:first-child {
            display: none;
        }

        .jobs-global-search {
            width: 55%;
        }

        .jobs-stats {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .jobs-filterbar form {
            min-width: 100%;
        }

        .jobs-filterbar select {
            width: 100%;
        }
    }

    /* Detail panel: đồng bộ với card, màu sắc và nhịp chữ của CVSmart */
    .jobs-detail-column { min-width:0; }
    .jobs-detail-card { padding:17px; margin-bottom:12px; border:1px solid #efeff8; border-radius:14px; background:#fff; box-shadow:0 3px 10px #25234a08; }
    .jobs-company-head { display:flex; justify-content:space-between; align-items:center; gap:12px; margin-bottom:14px; }
    .jobs-company-main { display:flex; align-items:center; gap:10px; min-width:0; }
    .jobs-company-main .jobs-company-logo { width:42px; height:42px; flex:0 0 42px; font-size:16px; }
    .jobs-company-main strong { display:block; font-size:13px; }
    .jobs-company-main small { display:block; margin-top:3px; color:var(--muted); font-size:9px; }
    .jobs-verified { color:#5746e7; }
    .jobs-detail-card h2 { margin:0 0 8px; font-size:19px; line-height:1.4; font-weight:850; letter-spacing:-.25px; }
    .jobs-detail-card h3 { margin:0 0 11px; font-size:14px; font-weight:800; }
    .jobs-salary { margin:0 0 11px; color:#4935e4; font-size:18px; font-weight:850; }
    .jobs-tags { display:flex; flex-wrap:wrap; gap:7px; margin-bottom:14px; }
    .jobs-tag { padding:6px 9px; border-radius:20px; background:#efefff; color:#5752ad; font-size:9px; font-weight:650; }
    .jobs-detail-actions { display:flex; flex-wrap:wrap; gap:8px; }
    .jobs-detail-actions a { flex:1; min-width:145px; display:flex; align-items:center; justify-content:center; padding:10px 12px; border-radius:9px; background:linear-gradient(100deg,#3926db,#762be8); color:#fff; text-align:center; font-size:10px; font-weight:750; }
    .jobs-detail-actions a.secondary { background:#eeedff; color:#5142dc; }
    .jobs-detail-section { color:#697087; font-size:11px; line-height:1.75; }
    .jobs-detail-section p { margin:0; white-space:normal; overflow-wrap:anywhere; }
    .jobs-detail-section ul { padding-left:18px; margin:0; }
    .jobs-detail-section li { margin:3px 0; }
    .jobs-detail-muted { color:#969bad; font-style:italic; }
    .jobs-detail-info-grid { display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:9px; }
    .jobs-detail-info { min-width:0; padding:10px; border-radius:9px; background:#f5f5ff; }
    .jobs-detail-info small { display:block; color:var(--muted); font-size:9px; }
    .jobs-detail-info strong { display:block; margin-top:4px; color:var(--ink); font-size:10px; overflow-wrap:anywhere; }
    .jobs-detail-skill-groups { display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:9px; }
    .jobs-detail-skill-group { padding:11px; border-radius:10px; background:#f4f3ff; }
    .jobs-detail-skill-group strong { display:block; margin-bottom:8px; color:#5142dc; font-size:10px; }
    .jobs-detail-skill-group.nice strong { color:#087b76; }
    .jobs-detail-skill-pills { display:flex; flex-wrap:wrap; gap:6px; }
    .jobs-detail-skill-pills span { padding:5px 8px; border:1px solid #dedbff; border-radius:6px; background:#fff; color:#5142dc; font-size:9px; }
    .jobs-detail-skill-group.nice .jobs-detail-skill-pills span { border-color:#c9ece7; color:#087b76; }
    .jobs-detail-footer { display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:10px; color:var(--muted); font-size:9px; }
    .jobs-card.selected { border:1.5px solid #5a49f0; box-shadow:0 0 0 2px #5a49f012; }
    .jobs-card { cursor:pointer; }
    @media(max-width:760px) {
        .jobs-detail-column { grid-row:auto; }
        .jobs-detail-skill-groups,.jobs-detail-info-grid { grid-template-columns:1fr; }
    }

    /* Nhúng trong khung ứng viên (rc-main) */
    .jobs-embedded { min-height: 0; font-family: inherit; }
    .jobs-embedded .jobs-shell { display: block; min-height: 0; }
    .jobs-embedded .jobs-content { padding: 0; max-width: none; margin: 0; }
    .jobs-embedded .jobs-breadcrumb { display: none; }
</style>

<?php
if ($jobsEmbed) {
    $cdTitle = 'Việc làm phù hợp';
    $cdSubtitle = '';
    require __DIR__ . '/../../candidate/_partials/layout_start.php';
}
?>
<div class="jobs-index-page<?= $jobsEmbed ? ' jobs-embedded' : '' ?>">
    <div class="jobs-shell">
        <?php if (!$jobsEmbed): ?>
        <aside class="jobs-sidebar">
            <a class="jobs-brand" href="<?= $e($dashboardUrl) ?>">
                <span class="jobs-brand-logo">C</span>
                <span><strong>CVSmart</strong><small>Candidate Workspace</small></span>
            </a>

            <div class="jobs-side-label">DANH MỤC LÀM VIỆC</div>
            <nav>
                <a class="jobs-side-link" href="<?= $e($dashboardUrl) ?>"><span class="jobs-side-icon">▦</span>Tổng quan hồ sơ</a>
                <a class="jobs-side-link" href="<?= $e($createCvUrl) ?>"><span class="jobs-side-icon">▤</span>Trình tạo CV</a>
                <a class="jobs-side-link" href="<?= $e($dashboardUrl) ?>"><span class="jobs-side-icon">▣</span>Chấm điểm ATS</a>
                <a class="jobs-side-link active" href="<?= $e($jobsUrl) ?>"><span class="jobs-side-icon">▱</span>Việc làm phù hợp</a>
                <a class="jobs-side-link" href="<?= $e($dashboardUrl) ?>"><span class="jobs-side-icon">⚙</span>Cài đặt tài khoản</a>
            </nav>

            <div class="jobs-sidebar-bottom">
                <div class="jobs-usage">
                    <strong><span>Lượt tạo tháng này</span><span>18/25</span></strong>
                    <div class="jobs-usage-track"><span></span></div>
                    <small>Nâng cấp Pro để mở khóa không giới hạn hạn mức</small>
                </div>
                <a class="jobs-upgrade" href="<?= $e($pricingUrl) ?>">♙ Gói Pro Candidate</a>
            </div>
        </aside>
        <?php endif; ?>

        <main class="jobs-main">
            <?php if (!$jobsEmbed): ?>
            <header class="jobs-topbar">
                <form class="jobs-global-search" method="get" action="<?= $e($jobsUrl) ?>">
                    <span>⌕</span>
                    <input type="text" name="q" value="<?= $e($q) ?>" placeholder="Tìm CV, từ khóa năng lực, JD tuyển dụng...">
                </form>
                <div class="jobs-top-actions">
                    <span class="jobs-pro-status">✿ Trạng thái: Gói Free</span>
                    <span class="jobs-top-icon">?</span>
                    <a class="jobs-top-icon" href="<?= $e(url('notifications')) ?>">♧</a>
                    <div class="jobs-user">
                        <span><strong><?= $e($userName) ?></strong><small>Ứng viên</small></span>
                        <span class="jobs-avatar"><?= $e($initial) ?></span>
                    </div>
                </div>
            </header>
            <?php endif; ?>

            <div class="jobs-content">
                <div class="jobs-breadcrumb">
                    <a href="<?= $e($dashboardUrl) ?>">Không gian ứng viên</a><span>›</span>
                    <span>Việc làm phù hợp</span>
                </div>

                <?php if ($flashSuccess): ?><div class="jobs-flash"><?= $e($flashSuccess) ?></div><?php endif; ?>
                <?php if ($flashError): ?><div class="jobs-flash error"><?= $e($flashError) ?></div><?php endif; ?>

                <div class="jobs-heading-row">
                    <div class="jobs-heading">
                        <h1>Việc làm phù hợp với Hồ sơ &amp; Năng lực của bạn</h1>
                        <p>Khám phá các cơ hội nghề nghiệp phù hợp với kỹ năng, kinh nghiệm và định hướng phát triển của bạn.</p>
                    </div>
                    <span class="jobs-match-pill">✦ Gợi ý việc làm mới</span>
                </div>

                <section class="jobs-stats">
                    <div class="jobs-stat"><span class="jobs-stat-icon">∞</span><span><strong><?= number_format($total) ?></strong><small>Việc làm đang tuyển</small></span></div>
                    <div class="jobs-stat"><span class="jobs-stat-icon">◎</span><span><strong><?= count($jobs) ?></strong><small>Kết quả trên trang này</small></span></div>
                    <div class="jobs-stat"><span class="jobs-stat-icon">▣</span><span><strong><?= $pages ?></strong><small>Trang kết quả</small></span></div>
                    <div class="jobs-stat"><span class="jobs-stat-icon">⌕</span><span><strong><?= $q !== '' ? 'Đã lọc' : 'Tất cả' ?></strong><small>Trạng thái tìm kiếm</small></span></div>
                </section>

                <section class="jobs-filterbar">
                    <form method="get" action="<?= $e($jobsUrl) ?>">
                        <input type="text" name="q" value="<?= $e($q) ?>" placeholder="Tên vị trí, công ty, từ khóa...">
                        <input type="text" name="location" value="<?= $e($location) ?>" placeholder="Địa điểm">
                        <select name="work_mode">
                            <option value="">Hình thức làm việc</option>
                            <option value="onsite" <?= $workMode === 'onsite' ? 'selected' : '' ?>>Tại văn phòng</option>
                            <option value="hybrid" <?= $workMode === 'hybrid' ? 'selected' : '' ?>>Hybrid</option>
                            <option value="remote" <?= $workMode === 'remote' ? 'selected' : '' ?>>Remote</option>
                        </select>
                        <select name="level">
                            <option value="">Cấp bậc</option>
                            <?php foreach (['intern' => 'Thực tập', 'fresher' => 'Fresher', 'junior' => 'Junior', 'middle' => 'Middle', 'senior' => 'Senior', 'lead' => 'Lead', 'manager' => 'Manager'] as $value => $label): ?>
                                <option value="<?= $e($value) ?>" <?= strtolower($level) === $value ? 'selected' : '' ?>><?= $e($label) ?></option>
                            <?php endforeach; ?>
                        </select>
                        <input type="number" name="min_salary" min="0" value="<?= $e($minSalary) ?>" placeholder="Lương tối thiểu (triệu)">
                        <?php if ($skillId !== ''): ?><input type="hidden" name="skill_id" value="<?= $e($skillId) ?>"><?php endif; ?>
                        <button type="submit">Tìm việc</button>
                    </form>
                    <a class="jobs-clear" href="<?= $e($jobsUrl) ?>">Xóa bộ lọc</a>
                </section>

                <div class="jobs-layout">
                    <section class="jobs-list-column">
                        <div class="jobs-list-head">
                            <strong>Đang hiển thị <?= count($jobs) ?> việc làm</strong>
                            <small>Tổng <?= number_format($total) ?> kết quả</small>
                        </div>

                        <?php if (!$jobs): ?>
                            <div class="jobs-empty">
                                <div style="font-size:28px;margin-bottom:8px">⌕</div>
                                <strong>Không tìm thấy việc làm phù hợp</strong>
                                <p>Thử thay đổi từ khóa hoặc nới rộng bộ lọc tìm kiếm.</p>
                                <a class="jobs-card-btn" href="<?= $e($jobsUrl) ?>">Xem tất cả việc làm</a>
                            </div>
                        <?php else: ?>
                            <?php foreach ($jobs as $index => $job): ?>
                                <?php
                                $jobId = (int) ($job['id'] ?? 0);
                                $company = (string) ($job['company_name'] ?? 'Nhà tuyển dụng');
                                $skillsOfJob = is_array($job['skills'] ?? null) ? $job['skills'] : [];
                                $deadline = !empty($job['deadline']) ? strtotime((string) $job['deadline']) : false;
                                $isUrgent = ($job['priority'] ?? '') === 'urgent';
                                ?>
                                <a class="jobs-card <?= $jobId === $selectedJobId ? 'selected' : '' ?>" href="<?= $e($selectJobUrl($jobId)) ?>" aria-current="<?= $jobId === $selectedJobId ? 'true' : 'false' ?>">
                                    <div class="jobs-card-company">
                                        <span class="jobs-company-logo"><?= $e(function_exists('mb_substr') ? mb_strtoupper(mb_substr($company, 0, 1, 'UTF-8'), 'UTF-8') : strtoupper(substr($company, 0, 1))) ?></span>
                                        <span><strong><?= $e($company) ?> <?= !empty($job['company_verified']) ? '<span class="jobs-verified">✓</span>' : '' ?></strong><small><?= $e($job['department'] ?? 'Đang tuyển dụng') ?></small></span>
                                    </div>
                                    <h3><?= $e($job['title'] ?? 'Vị trí tuyển dụng') ?></h3>
                                    <div class="jobs-meta">
                                        <span>▣ <?= $e($formatSalary($job)) ?></span>
                                        <span>⌖ <?= $e($job['location'] ?? 'Chưa cập nhật địa điểm') ?> · <?= $e($workModeLabel($job['work_mode'] ?? '')) ?></span>
                                    </div>
                                    <div class="jobs-meta" style="margin-top:6px;color:#777d91">
                                        <span><?= $e($levelLabel($job['level'] ?? '')) ?></span>
                                        <?php if ($deadline): ?><span>Hạn nộp: <?= date('d/m/Y', $deadline) ?></span><?php endif; ?>
                                        <?php if ($isUrgent): ?><span style="color:#d04444">Ưu tiên tuyển gấp</span><?php endif; ?>
                                    </div>
                                    <?php if ($skillsOfJob): ?>
                                        <div class="jobs-card-skills">
                                            <?php foreach (array_slice($skillsOfJob, 0, 4) as $skill): ?>
                                                <span class="jobs-skill"><?= $e($skill['name'] ?? '') ?></span>
                                            <?php endforeach; ?>
                                            <?php if (count($skillsOfJob) > 4): ?><span class="jobs-skill">+<?= count($skillsOfJob) - 4 ?> kỹ năng</span><?php endif; ?>
                                        </div>
                                    <?php endif; ?>
                                    <div class="jobs-card-actions"><span class="jobs-card-btn primary">Xem chi tiết việc làm →</span></div>
                                </a>
                            <?php endforeach; ?>

                            <?php if ($pages > 1): ?>
                                <nav class="jobs-pagination" aria-label="Phân trang">
                                    <?php for ($p = 1; $p <= $pages; $p++): ?>
                                        <?php
                                        $query = $_GET;
                                        $query['page'] = $p;
                                        $pageUrl = $jobsUrl . '?' . http_build_query($query);
                                        ?>
                                        <?php if ($p === $page): ?><span class="current"><?= $p ?></span>
                                        <?php else: ?><a href="<?= $e($pageUrl) ?>"><?= $p ?></a><?php endif; ?>
                                    <?php endfor; ?>
                                </nav>
                            <?php endif; ?>
                        <?php endif; ?>
                    </section>

                    <aside class="jobs-detail-column" id="job-detail">
                        <?php if ($selectedJob): ?>
                            <?php
                            $selectedCompany = (string) ($selectedJob['company_name'] ?? 'Nhà tuyển dụng');
                            $selectedSkills = is_array($selectedJob['skills'] ?? null) ? $selectedJob['skills'] : [];
                            $mustSkills = array_values(array_filter($selectedSkills, static fn($skill) => ($skill['kind'] ?? '') === 'must_have'));
                            $niceSkills = array_values(array_filter($selectedSkills, static fn($skill) => ($skill['kind'] ?? '') !== 'must_have'));
                            $selectedDeadline = !empty($selectedJob['deadline']) ? strtotime((string) $selectedJob['deadline']) : false;
                            $isExpired = !empty($selectedJob['is_expired']);
                            $statusLabel = $isExpired ? 'Đã hết hạn' : 'Đang tuyển';
                            $detailUrl = $showUrl((int) ($selectedJob['id'] ?? 0));
                            $applyUrl = $detailUrl;
                            $logoInitial = function_exists('mb_substr')
                                ? mb_strtoupper(mb_substr($selectedCompany, 0, 1, 'UTF-8'), 'UTF-8')
                                : strtoupper(substr($selectedCompany, 0, 1));
                            ?>
                            <article class="jobs-detail-card">
                                <div class="jobs-company-head">
                                    <div class="jobs-company-main">
                                        <span class="jobs-company-logo"><?= $e($logoInitial) ?></span>
                                        <span>
                                            <strong><?= $e($selectedCompany) ?> <?= !empty($selectedJob['company_verified']) ? '<span class="jobs-verified">✓</span>' : '' ?></strong>
                                            <small><?= $e($selectedJob['location'] ?? 'Địa điểm chưa cập nhật') ?></small>
                                        </span>
                                    </div>
                                    <span class="jobs-tag"><?= $e($statusLabel) ?></span>
                                </div>

                                <h2><?= $e($selectedJob['title'] ?? 'Vị trí tuyển dụng') ?></h2>
                                <p class="jobs-salary"><?= $e($formatSalary($selectedJob)) ?></p>

                                <div class="jobs-tags">
                                    <span class="jobs-tag"><?= $e($levelLabel($selectedJob['level'] ?? '')) ?></span>
                                    <span class="jobs-tag"><?= $e($workModeLabel($selectedJob['work_mode'] ?? '')) ?></span>
                                    <?php if ($selectedDeadline): ?>
                                        <span class="jobs-tag">Hạn nộp <?= date('d/m/Y', $selectedDeadline) ?></span>
                                    <?php endif; ?>
                                    <?php if (!empty($selectedJob['priority']) && $selectedJob['priority'] === 'urgent'): ?>
                                        <span class="jobs-tag" style="background:#fff0f0;color:#c43b45">Tuyển gấp</span>
                                    <?php endif; ?>
                                </div>

                                <div class="jobs-detail-actions">
                                    <a href="<?= $e($applyUrl) ?>"><?= $isExpired ? 'Xem thông tin công việc' : 'Ứng tuyển ngay →' ?></a>
                                    <a class="secondary" href="<?= $e($loginUrl) ?>">Đăng nhập</a>
                                </div>
                            </article>

                            <article class="jobs-detail-card">
                                <h3>Thông tin tuyển dụng</h3>
                                <div class="jobs-detail-info-grid">
                                    <div class="jobs-detail-info"><small>Công ty</small><strong><?= $e($selectedCompany) ?></strong></div>
                                    <div class="jobs-detail-info"><small>Cấp bậc</small><strong><?= $e($levelLabel($selectedJob['level'] ?? '')) ?></strong></div>
                                    <div class="jobs-detail-info"><small>Hình thức làm việc</small><strong><?= $e($workModeLabel($selectedJob['work_mode'] ?? '')) ?></strong></div>
                                    <div class="jobs-detail-info"><small>Địa điểm</small><strong><?= $e($selectedJob['location'] ?? 'Chưa cập nhật') ?></strong></div>
                                    <div class="jobs-detail-info"><small>Số lượng tuyển</small><strong><?= (int) ($selectedJob['headcount'] ?? 0) > 0 ? number_format((int) $selectedJob['headcount']) . ' nhân sự' : 'Theo nhu cầu' ?></strong></div>
                                    <div class="jobs-detail-info"><small>Ngày đăng</small><strong><?= !empty($selectedJob['created_at']) ? date('d/m/Y', strtotime((string) $selectedJob['created_at'])) : 'Chưa cập nhật' ?></strong></div>
                                    <?php if (!empty($selectedJob['recruiter_name'])): ?>
                                        <div class="jobs-detail-info"><small>Người đăng tuyển</small><strong><?= $e($selectedJob['recruiter_name']) ?></strong></div>
                                    <?php endif; ?>
                                    <?php if (!empty($selectedJob['company_industry'])): ?>
                                        <div class="jobs-detail-info"><small>Lĩnh vực</small><strong><?= $e($selectedJob['company_industry']) ?></strong></div>
                                    <?php endif; ?>
                                </div>
                            </article>

                            <?php if ($selectedSkills): ?>
                                <article class="jobs-detail-card">
                                    <h3>Kỹ năng nhà tuyển dụng yêu cầu</h3>
                                    <div class="jobs-detail-skill-groups">
                                        <?php if ($mustSkills): ?>
                                            <div class="jobs-detail-skill-group">
                                                <strong>● Kỹ năng bắt buộc</strong>
                                                <div class="jobs-detail-skill-pills">
                                                    <?php foreach ($mustSkills as $skill): ?>
                                                        <span><?= $e($skill['name'] ?? '') ?></span>
                                                    <?php endforeach; ?>
                                                </div>
                                            </div>
                                        <?php endif; ?>
                                        <?php if ($niceSkills): ?>
                                            <div class="jobs-detail-skill-group nice">
                                                <strong>● Kỹ năng ưu tiên</strong>
                                                <div class="jobs-detail-skill-pills">
                                                    <?php foreach ($niceSkills as $skill): ?>
                                                        <span><?= $e($skill['name'] ?? '') ?></span>
                                                    <?php endforeach; ?>
                                                </div>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </article>
                            <?php endif; ?>

                            <article class="jobs-detail-card jobs-detail-section">
                                <h3>Mô tả công việc &amp; Trách nhiệm chính</h3>
                                <p><?= $detailText($selectedJob['responsibilities'] ?? '') ?></p>
                            </article>

                            <article class="jobs-detail-card jobs-detail-section">
                                <h3>Yêu cầu ứng viên</h3>
                                <p><?= $detailText($selectedJob['requirements'] ?? '') ?></p>
                            </article>

                            <article class="jobs-detail-card jobs-detail-section">
                                <h3>Quyền lợi &amp; Đãi ngộ</h3>
                                <p><?= $detailText($selectedJob['benefits'] ?? '') ?></p>
                            </article>

                            <article class="jobs-detail-card">
                                <div class="jobs-detail-footer">
                                    <span>✓ Thông tin được cung cấp bởi nhà tuyển dụng</span>
                                    <a href="<?= $e($detailUrl) ?>" style="color:#5142dc;font-weight:750">Xem trang ứng tuyển đầy đủ →</a>
                                </div>
                            </article>
                        <?php else: ?>
                            <div class="jobs-detail-card jobs-empty">
                                <div style="font-size:28px;margin-bottom:8px">⌕</div>
                                <strong>Chưa có tin tuyển dụng để hiển thị</strong>
                                <p>Hãy thay đổi bộ lọc hoặc quay lại sau để xem các cơ hội mới.</p>
                            </div>
                        <?php endif; ?>
                    </aside>
                </div>
            </div>
        </main>
    </div>
</div>
<?php if ($jobsEmbed) require __DIR__ . '/../../candidate/_partials/layout_end.php'; ?>
