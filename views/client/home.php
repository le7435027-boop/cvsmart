<?php

/**
 * Trang chủ công khai dành cho khách (Guest).
 * Dữ liệu được HomeController truyền vào: $templates, $plans, $latestJobs, $companies.
 */
$templates = is_array($templates ?? null) ? $templates : [];
$plans = is_array($plans ?? null) ? $plans : [];
$registerUrl = url('register');
$loginUrl = url('login');
$templatesUrl = url('templates');
$jobsUrl = url('jobs');
$pricingUrl = url('pricing');

$sampleTemplates = [
    ['name' => 'Tech Minimalist ATS', 'category' => 'IT & Kỹ thuật', 'score' => 99, 'description' => 'Bố cục 1 cột sạch sẽ, tối ưu hóa phần Skills, Projects và Git repositories.', 'tone' => 'blue'],
    ['name' => 'Corporate Executive Elite', 'category' => 'Quản trị & Tài chính', 'score' => 98, 'description' => 'Phù hợp ứng viên cấp Quản lý, Giám đốc tài chính hoặc Chuyên viên tư vấn.', 'tone' => 'navy'],
    ['name' => 'Modern Creative Impact', 'category' => 'Marketing & Sáng tạo', 'score' => 96, 'description' => 'Tôn vinh chiến dịch marketing, số liệu tăng trưởng (ROAS, GMV, Leads).', 'tone' => 'violet'],
    ['name' => 'Academic & Research Clean', 'category' => 'Giáo dục & Nghiên cứu', 'score' => 100, 'description' => 'Cấu trúc chuẩn mực quốc tế cho nghiên cứu sinh, giảng viên và học bổng.', 'tone' => 'teal'],
    ['name' => 'Nordic Hybrid Split', 'category' => 'Đa ngành / Chuyên gia', 'score' => 97, 'description' => 'Phong cách hiện đại, phù hợp ứng tuyển cấp trung-cao và hành trình phát triển nghề nghiệp.', 'tone' => 'slate'],
    ['name' => 'Entry-Level FastTrack', 'category' => 'Sinh viên mới tốt nghiệp', 'score' => 99, 'description' => 'Tập trung làm nổi bật dự án, hoạt động ngoại khóa và kinh nghiệm thực tế.', 'tone' => 'rose'],
];
$displayTemplates = array_slice($templates, 0, 6);
if (!$displayTemplates) $displayTemplates = $sampleTemplates;
?>
<style>
    body:has(.guest-home) {
        background: #f8f7ff;
        color: #171d32
    }

    body:has(.guest-home)>nav,
    body:has(.guest-home) .container>h1 {
        display: none !important
    }

    body:has(.guest-home) .container {
        max-width: 100% !important;
        width: 100%;
        padding: 0 !important
    }

    body:has(.guest-home) .container>.row {
        margin: 0
    }

    /* Khi đã đăng nhập: ẩn các thành phần chỉ dành cho khách */
    body.is-authenticated .guest-home .guest-actions,
    body.is-authenticated .guest-home .guest-notice,
    body.is-authenticated .guest-home a[href*="action=login"],
    body.is-authenticated .guest-home a[href*="action=register"] {
        display: none !important;
    }

    .guest-home {
        --g-purple: #3926db;
        --g-violet: #772be8;
        --g-ink: #171d32;
        --g-muted: #687087;
        --g-line: #e8e9f7;
        font-family: Inter, "Segoe UI", Arial, sans-serif;
        color: var(--g-ink);
        overflow: hidden
    }

    .guest-home * {
        box-sizing: border-box
    }

    .guest-wrap {
        width: min(1180px, calc(100% - 40px));
        margin: 0 auto
    }

    .guest-header {
        height: 66px;
        background: #fff;
        border-bottom: 1px solid #eeeff8;
        display: flex;
        align-items: center
    }

    .guest-header-inner {
        width: min(1180px, calc(100% - 40px));
        margin: auto;
        display: flex;
        align-items: center;
        gap: 34px
    }

    .guest-brand {
        display: flex;
        align-items: center;
        gap: 9px;
        text-decoration: none;
        color: var(--g-ink);
        flex: 0 0 auto
    }

    .guest-logo {
        width: 38px;
        height: 38px;
        border-radius: 11px;
        background: linear-gradient(135deg, #5145ef, #3926db);
        display: grid;
        place-items: center;
        color: #fff;
        font-size: 20px;
        box-shadow: 0 4px 10px #3926db30
    }

    .guest-brand strong {
        font-size: 15px;
        display: block;
        line-height: 1.1
    }

    .guest-brand strong span {
        color: #563ce8
    }

    .guest-brand small {
        font-size: 9px;
        color: #6d7284;
        display: block;
        margin-top: 3px;
        letter-spacing: .2px
    }

    .guest-nav {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 26px;
        flex: 1
    }

    .guest-nav a {
        font-size: 11px;
        color: #454b60;
        text-decoration: none;
        font-weight: 600;
        white-space: nowrap
    }

    .guest-nav a:hover {
        color: var(--g-purple)
    }

    .guest-actions {
        display: flex;
        align-items: center;
        gap: 9px
    }

    .guest-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        border: 0;
        border-radius: 10px;
        padding: 10px 15px;
        font-size: 11px;
        font-weight: 700;
        text-decoration: none;
        cursor: pointer;
        transition: .18s
    }

    .guest-btn-primary {
        background: linear-gradient(100deg, #4434e5, #762be8);
        color: #fff;
        box-shadow: 0 4px 10px #4a32d52b
    }

    .guest-btn-primary:hover {
        color: #fff;
        transform: translateY(-1px);
        box-shadow: 0 7px 14px #4a32d540
    }

    .guest-btn-ghost {
        background: #f0f1ff;
        color: #3926db
    }

    .guest-btn-ghost:hover {
        background: #e7e8ff;
        color: #3020c7
    }

    .guest-icon-btn {
        width: 34px;
        height: 34px;
        padding: 0;
        border-radius: 50%;
        background: #f0efff;
        color: #4434dc
    }

    .guest-notice {
        background: linear-gradient(90deg, #4337df, #6436e7);
        color: #fff;
        font-size: 10px
    }

    .guest-notice-inner {
        min-height: 32px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px
    }

    .guest-notice-copy {
        opacity: .95
    }

    .guest-notice-actions {
        display: flex;
        gap: 7px;
        white-space: nowrap
    }

    .guest-notice-actions a {
        padding: 5px 11px;
        border-radius: 7px;
        background: #fff;
        color: #4434dc;
        text-decoration: none;
        font-size: 9px;
        font-weight: 700
    }

    .guest-notice-actions a:last-child {
        background: #7e48ec;
        color: #fff
    }

    .guest-hero {
        padding: 34px 0 36px;
        background: linear-gradient(115deg, #f8f7ff 0%, #f2f2ff 72%, #f7f1ff 100%)
    }

    .guest-kicker {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        border-radius: 30px;
        background: #e5e8ff;
        color: #4b3ce0;
        padding: 6px 11px;
        font-size: 9px;
        font-weight: 700;
        letter-spacing: .15px
    }

    .guest-hero-title {
        font-size: clamp(25px, 3vw, 34px);
        line-height: 1.18;
        letter-spacing: -1px;
        margin: 10px 0 5px;
        font-weight: 850;
        color: #171d32
    }

    .guest-hero-sub {
        font-size: 11px;
        line-height: 1.65;
        color: #697087;
        margin: 0;
        max-width: 760px
    }

    .guest-status {
        font-size: 9px;
        color: #596176;
        white-space: nowrap
    }

    .guest-demo-grid {
        display: grid;
        grid-template-columns: 1.02fr .98fr;
        gap: 20px;
        margin-top: 20px;
        align-items: stretch
    }

    .guest-panel {
        background: #fff;
        border: 1px solid #eeeff8;
        border-radius: 14px;
        box-shadow: 0 5px 14px #24243b0c;
        min-width: 0
    }

    .guest-panel-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        padding: 16px 17px 12px
    }

    .guest-panel-title {
        display: flex;
        align-items: center;
        gap: 9px;
        font-size: 12px;
        font-weight: 800;
        margin: 0
    }

    .guest-panel-icon {
        width: 24px;
        height: 24px;
        border-radius: 7px;
        background: #e9e8ff;
        color: #4d3fe2;
        display: grid;
        place-items: center;
        font-size: 13px
    }

    .guest-mini-badge {
        font-size: 8px;
        padding: 4px 7px;
        border-radius: 20px;
        background: #f0efff;
        color: #5a4be1;
        white-space: nowrap
    }

    .guest-form {
        padding: 0 17px 15px
    }

    .guest-field {
        margin-bottom: 11px
    }

    .guest-label {
        display: block;
        font-size: 9px;
        font-weight: 700;
        margin-bottom: 6px;
        color: #30374c
    }

    .guest-label em {
        font-style: normal;
        color: #e14a60
    }

    .guest-select,
    .guest-textarea {
        width: 100%;
        border: 1px solid transparent;
        background: #f1f2ff;
        border-radius: 9px;
        padding: 9px 11px;
        color: #353c52;
        font-size: 10px;
        outline: none
    }

    .guest-select:focus,
    .guest-textarea:focus {
        border-color: #aaa0ff;
        background: #fff;
        box-shadow: 0 0 0 3px #6d5af019
    }

    .guest-upload {
        border: 1.5px dashed #d4d6f5;
        border-radius: 10px;
        background: #f1f2ff;
        min-height: 105px;
        display: flex;
        align-items: center;
        justify-content: center;
        text-align: center;
        padding: 14px;
        cursor: pointer;
        transition: .2s
    }

    .guest-upload:hover,
    .guest-upload.dragover {
        border-color: #7665ef;
        background: #eeedff
    }

    .guest-upload-icon {
        width: 31px;
        height: 31px;
        margin: 0 auto 7px;
        border-radius: 50%;
        background: #fff;
        color: #4d3be1;
        display: grid;
        place-items: center;
        font-size: 15px
    }

    .guest-upload strong {
        display: block;
        font-size: 10px;
        color: #30374c;
        margin-bottom: 4px
    }

    .guest-upload small {
        display: block;
        font-size: 8px;
        color: #81879a;
        line-height: 1.5
    }

    .guest-upload input {
        display: none
    }

    .guest-or {
        display: flex;
        align-items: center;
        gap: 8px;
        color: #858a9c;
        font-size: 8px;
        margin: 9px 0
    }

    .guest-or:before,
    .guest-or:after {
        content: "";
        height: 1px;
        background: #e7e8f5;
        flex: 1
    }

    .guest-textarea {
        height: 67px;
        resize: vertical;
        line-height: 1.5
    }

    .guest-textarea::placeholder {
        color: #a1a6b6
    }

    .guest-analyze {
        width: 100%;
        height: 39px;
        border: 0;
        border-radius: 9px;
        background: linear-gradient(100deg, #3f2bdb, #772be8);
        color: #fff;
        font-size: 10px;
        font-weight: 800;
        box-shadow: 0 4px 9px #4d35d52b
    }

    .guest-analyze:hover {
        filter: brightness(1.05)
    }

    .guest-form-note {
        text-align: center;
        font-size: 8px;
        color: #7d8396;
        margin: 8px 0 0
    }

    .guest-form-note b {
        color: #16806c
    }

    .guest-results {
        padding: 0 15px 14px
    }

    .guest-score-box {
        display: grid;
        grid-template-columns: 100px 1fr;
        gap: 12px;
        padding: 12px;
        border-radius: 10px;
        background: #f0f1ff
    }

    .guest-score {
        text-align: center;
        background: #fff;
        border-radius: 8px;
        padding: 9px 5px
    }

    .guest-score small {
        display: block;
        font-size: 8px;
        color: #73798d
    }

    .guest-score strong {
        font-size: 28px;
        line-height: 1.1;
        color: #3e2cdb
    }

    .guest-score span {
        font-size: 8px;
        color: #70768b
    }

    .guest-score em {
        display: inline-block;
        font-style: normal;
        font-size: 7px;
        font-weight: 700;
        background: #dcf5ed;
        color: #087d68;
        border-radius: 4px;
        padding: 2px 5px
    }

    .guest-metrics {
        display: flex;
        flex-direction: column;
        justify-content: center;
        gap: 8px
    }

    .guest-metric {
        font-size: 8px;
        color: #52596e
    }

    .guest-metric-head {
        display: flex;
        justify-content: space-between;
        gap: 8px;
        margin-bottom: 4px
    }

    .guest-meter {
        height: 5px;
        background: #dfe2f5;
        border-radius: 8px;
        overflow: hidden
    }

    .guest-meter span {
        height: 100%;
        display: block;
        border-radius: 8px;
        background: #4938e1
    }

    .guest-metric:nth-child(2) .guest-meter span {
        background: #087b79
    }

    .guest-metric:nth-child(3) .guest-meter span {
        background: #862fe7
    }

    .guest-suggestion {
        margin-top: 9px;
        border-radius: 10px;
        background: #f0f1ff;
        padding: 12px;
        display: flex;
        gap: 9px;
        align-items: flex-start
    }

    .guest-suggestion-icon {
        color: #137c78;
        font-size: 14px
    }

    .guest-suggestion strong {
        display: block;
        font-size: 9px;
        margin-bottom: 3px
    }

    .guest-suggestion p {
        font-size: 8px;
        line-height: 1.55;
        color: #687087;
        margin: 0
    }

    .guest-locked-list {
        display: grid;
        gap: 7px;
        margin-top: 9px
    }

    .guest-locked {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        padding: 10px;
        border-radius: 9px;
        background: #fafaff;
        border: 1px solid #f0f0fa;
        font-size: 8px;
        color: #343b50
    }

    .guest-locked span {
        min-width: 0
    }

    .guest-locked b {
        font-size: 8px;
        color: #4a37dc;
        white-space: nowrap
    }

    .guest-result-footer {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        margin-top: 10px;
        font-size: 8px;
        color: #666d82
    }

    .guest-result-footer .guest-btn {
        padding: 8px 12px;
        font-size: 8px;
        white-space: nowrap
    }

    .guest-section {
        padding: 32px 0 36px
    }

    .guest-section-soft {
        background: #f0f1ff
    }

    .guest-section-heading {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        gap: 15px;
        margin-bottom: 16px
    }

    .guest-section-title {
        font-size: 25px;
        line-height: 1.15;
        letter-spacing: -.7px;
        font-weight: 850;
        margin: 7px 0 4px;
        color: #171d32
    }

    .guest-section-desc {
        font-size: 10px;
        line-height: 1.6;
        color: #687087;
        margin: 0;
        max-width: 680px
    }

    .guest-preview-note {
        font-size: 9px;
        color: #5e4de3;
        white-space: nowrap
    }

    .guest-template-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 14px
    }

    .guest-template-card {
        background: #fff;
        border: 1px solid #e8e9f5;
        border-radius: 11px;
        overflow: hidden;
        box-shadow: 0 3px 9px #24243b08
    }

    .guest-template-thumb {
        height: 150px;
        position: relative;
        overflow: hidden;
        background: linear-gradient(135deg, #e8edf8, #d8def0);
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 15px
    }

    .guest-template-thumb:before {
        content: "";
        position: absolute;
        inset: 0;
        background: linear-gradient(120deg, #ffffff10, #252c4c0b)
    }

    .guest-template-thumb[data-tone="blue"] {
        background: linear-gradient(135deg, #dce8f6, #aabdd7)
    }

    .guest-template-thumb[data-tone="navy"] {
        background: linear-gradient(135deg, #d8e0ea, #aebbcf)
    }

    .guest-template-thumb[data-tone="violet"] {
        background: linear-gradient(135deg, #e7def8, #c8b9ec)
    }

    .guest-template-thumb[data-tone="teal"] {
        background: linear-gradient(135deg, #dcece9, #b7d6d1)
    }

    .guest-template-thumb[data-tone="slate"] {
        background: linear-gradient(135deg, #e4e8ed, #c4cdd7)
    }

    .guest-template-thumb[data-tone="rose"] {
        background: linear-gradient(135deg, #f4e5e8, #e6c8d0)
    }

    .guest-cv-paper {
        position: relative;
        width: 58%;
        height: 125px;
        background: #fff;
        box-shadow: 0 5px 15px #1d29452b;
        padding: 10px 11px;
        display: grid;
        grid-template-columns: 27% 1fr;
        gap: 7px;
        transform: rotate(-1deg)
    }

    .guest-cv-sidebar {
        background: #e9edf5;
        padding: 6px 4px
    }

    .guest-cv-main {
        padding-top: 2px
    }

    .guest-cv-line {
        height: 3px;
        background: #c7cedc;
        border-radius: 3px;
        margin-bottom: 5px
    }

    .guest-cv-line.dark {
        height: 6px;
        background: #293958;
        width: 72%;
        margin-bottom: 7px
    }

    .guest-cv-line.short {
        width: 54%
    }

    .guest-cv-line.mid {
        width: 78%
    }

    .guest-cv-line.purple {
        background: #8675e9
    }

    .guest-cv-section {
        height: 4px;
        width: 60%;
        background: #8e9bb2;
        margin: 8px 0 5px
    }

    .guest-template-tag {
        position: absolute;
        left: 9px;
        top: 9px;
        background: #fff;
        color: #4a3cdb;
        padding: 4px 7px;
        border-radius: 20px;
        font-size: 7px;
        font-weight: 700;
        z-index: 1
    }

    .guest-template-ats {
        position: absolute;
        right: 9px;
        top: 9px;
        background: #4534dd;
        color: #fff;
        padding: 4px 7px;
        border-radius: 20px;
        font-size: 7px;
        z-index: 1
    }

    .guest-template-body {
        padding: 11px 12px 13px
    }

    .guest-template-title {
        display: flex;
        justify-content: space-between;
        gap: 8px;
        align-items: flex-start;
        margin-bottom: 5px
    }

    .guest-template-title strong {
        font-size: 10px;
        line-height: 1.35
    }

    .guest-template-title span {
        font-size: 8px;
        color: #087c72;
        font-weight: 800;
        white-space: nowrap
    }

    .guest-template-body p {
        font-size: 8px;
        line-height: 1.55;
        color: #6c7285;
        margin: 0;
        min-height: 26px
    }

    .guest-template-link {
        display: inline-block;
        margin-top: 8px;
        font-size: 8px;
        font-weight: 700;
        color: #4a37dc;
        text-decoration: none
    }

    .guest-pricing {
        padding: 36px 0 42px;
        background: #faf9ff
    }

    .guest-pricing-head {
        text-align: center;
        max-width: 680px;
        margin: 0 auto 20px
    }

    .guest-pricing-head .guest-kicker {
        font-size: 8px
    }

    .guest-pricing-head .guest-section-title {
        font-size: 25px;
        margin: 8px 0
    }

    .guest-pricing-head p {
        font-size: 10px;
        line-height: 1.6;
        color: #687087;
        margin: 0
    }

    .guest-price-table-wrap {
        overflow-x: auto;
        border: 1px solid #e6e7f5;
        border-radius: 12px;
        background: #fff;
        box-shadow: 0 4px 10px #25243b0b
    }

    .guest-price-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 650px;
        font-size: 9px
    }

    .guest-price-table th,
    .guest-price-table td {
        padding: 12px 14px;
        border-bottom: 1px solid #ececf7;
        text-align: center
    }

    .guest-price-table thead th {
        background: #f0f1ff;
        font-size: 10px;
        font-weight: 800
    }

    .guest-price-table thead th:first-child,
    .guest-price-table tbody td:first-child {
        text-align: left;
        width: 40%
    }

    .guest-price-table thead th:nth-child(3),
    .guest-price-table tbody td:nth-child(3) {
        background: #f5f4ff
    }

    .guest-price-table thead th:nth-child(3) {
        color: #4a37dc
    }

    .guest-price-table tbody td:first-child strong {
        display: block;
        font-size: 9px;
        margin-bottom: 3px
    }

    .guest-price-table tbody td:first-child small {
        display: block;
        font-size: 8px;
        color: #83899a
    }

    .guest-no {
        color: #dc4355
    }

    .guest-yes {
        color: #07826f;
        font-weight: 800
    }

    .guest-free {
        color: #4b39df;
        font-weight: 800
    }

    .guest-price-table tfoot td {
        background: #f7f7ff;
        padding: 10px
    }

    .guest-price-table tfoot a {
        display: block;
        border-radius: 8px;
        padding: 8px 10px;
        text-decoration: none;
        background: #4b38df;
        color: #fff;
        font-size: 8px;
        font-weight: 800
    }

    .guest-cta {
        padding: 32px 0 38px;
        background: #faf9ff
    }

    .guest-cta-box {
        max-width: 1000px;
        margin: auto;
        border-radius: 13px;
        background: linear-gradient(110deg, #402bdc, #762be8);
        padding: 27px 30px;
        color: #fff;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 22px;
        box-shadow: 0 9px 18px #4b2cce2b
    }

    .guest-cta h2 {
        font-size: 25px;
        line-height: 1.15;
        margin: 8px 0;
        font-weight: 850;
        color: #fff;
        letter-spacing: -.5px
    }

    .guest-cta p {
        font-size: 9px;
        line-height: 1.6;
        color: #eeeaff;
        margin: 0;
        max-width: 570px
    }

    .guest-cta-actions {
        display: grid;
        gap: 8px;
        min-width: 190px
    }

    .guest-cta-actions a {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        border-radius: 8px;
        padding: 10px;
        background: #fff;
        color: #3225c5;
        text-decoration: none;
        font-size: 9px;
        font-weight: 800
    }

    .guest-cta-actions a:last-child {
        background: #ffffff22;
        color: #fff;
        border: 1px solid #ffffff35
    }

    .guest-footer {
        background: #f0f1ff;
        padding: 27px 0 17px
    }

    .guest-footer-grid {
        display: grid;
        grid-template-columns: 1.35fr 1fr 1fr 1fr;
        gap: 25px
    }

    .guest-footer-brand {
        font-size: 12px;
        font-weight: 800;
        display: flex;
        align-items: center;
        gap: 7px;
        margin-bottom: 10px
    }

    .guest-footer-brand .guest-logo {
        width: 26px;
        height: 26px;
        font-size: 14px;
        border-radius: 7px
    }

    .guest-footer p {
        font-size: 8px;
        line-height: 1.7;
        color: #6d7387;
        margin: 0 0 10px
    }

    .guest-footer h4 {
        font-size: 9px;
        font-weight: 800;
        margin: 4px 0 10px
    }

    .guest-footer a {
        display: block;
        text-decoration: none;
        color: #697087;
        font-size: 8px;
        margin: 7px 0
    }

    .guest-footer a:hover {
        color: #4434dc
    }

    .guest-footer-bottom {
        display: flex;
        justify-content: space-between;
        gap: 12px;
        border-top: 1px solid #e0e2f3;
        margin-top: 20px;
        padding-top: 13px;
        color: #7b8193;
        font-size: 8px
    }

    .guest-toast {
        display: none;
        margin-top: 8px;
        padding: 9px 10px;
        border-radius: 8px;
        background: #fff8e9;
        color: #8a5a0a;
        border: 1px solid #f5dfad;
        font-size: 9px;
        line-height: 1.5
    }

    .guest-toast.show {
        display: block
    }

    @media(max-width:900px) {
        .guest-header-inner {
            gap: 16px
        }

        .guest-nav {
            gap: 13px
        }

        .guest-demo-grid {
            grid-template-columns: 1fr
        }

        .guest-template-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr))
        }

        .guest-footer-grid {
            grid-template-columns: 1fr 1fr
        }
    }

    @media(max-width:650px) {

        .guest-wrap,
        .guest-header-inner {
            width: calc(100% - 28px)
        }

        .guest-header {
            height: auto;
            padding: 11px 0
        }

        .guest-header-inner {
            flex-wrap: wrap
        }

        .guest-brand {
            margin-right: auto
        }

        .guest-nav {
            order: 3;
            flex-basis: 100%;
            overflow-x: auto;
            justify-content: flex-start;
            padding: 5px 0 1px
        }

        .guest-actions .guest-btn-ghost {
            display: none
        }

        .guest-notice-inner {
            padding: 7px 0;
            align-items: flex-start
        }

        .guest-notice-copy {
            line-height: 1.5
        }

        .guest-notice-actions a:first-child {
            display: none
        }

        .guest-hero {
            padding: 25px 0
        }

        .guest-hero-title {
            font-size: 26px
        }

        .guest-demo-grid {
            gap: 13px
        }

        .guest-panel-head {
            padding: 13px 13px 10px
        }

        .guest-form {
            padding: 0 13px 13px
        }

        .guest-results {
            padding: 0 12px 13px
        }

        .guest-score-box {
            grid-template-columns: 85px 1fr;
            padding: 9px;
            gap: 8px
        }

        .guest-template-grid {
            grid-template-columns: 1fr 1fr;
            gap: 9px
        }

        .guest-template-thumb {
            height: 112px;
            padding: 9px
        }

        .guest-cv-paper {
            height: 95px;
            width: 68%;
            padding: 7px
        }

        .guest-template-body {
            padding: 9px
        }

        .guest-template-title {
            display: block
        }

        .guest-template-title span {
            display: block;
            margin-top: 3px
        }

        .guest-section {
            padding: 25px 0
        }

        .guest-section-heading {
            display: block
        }

        .guest-preview-note {
            display: block;
            margin-top: 8px
        }

        .guest-section-title {
            font-size: 22px
        }

        .guest-pricing {
            padding: 28px 0
        }

        .guest-cta-box {
            display: block;
            padding: 22px
        }

        .guest-cta h2 {
            font-size: 22px
        }

        .guest-cta-actions {
            margin-top: 16px;
            grid-template-columns: 1fr 1fr
        }

        .guest-footer-grid {
            gap: 17px
        }

        .guest-footer-bottom {
            display: block;
            line-height: 1.8
        }
    }

    @media(max-width:390px) {
        .guest-template-grid {
            grid-template-columns: 1fr
        }

        .guest-template-thumb {
            height: 145px
        }

        .guest-template-title {
            display: flex
        }

        .guest-cta-actions {
            grid-template-columns: 1fr
        }

        .guest-result-footer {
            align-items: flex-start;
            flex-direction: column
        }

        .guest-result-footer .guest-btn {
            width: 100%
        }
    }

    /* Typography refresh: readable desktop-first sizing */
    .guest-home {
        font-size: 15px;
        line-height: 1.55
    }

    .guest-wrap,
    .guest-header-inner {
        width: min(1200px, calc(100% - 64px))
    }

    .guest-header {
        height: 76px
    }

    .guest-header-inner {
        gap: 38px
    }

    .guest-logo {
        width: 42px;
        height: 42px;
        font-size: 22px
    }

    .guest-brand strong {
        font-size: 18px
    }

    .guest-brand small {
        font-size: 11px
    }

    .guest-nav {
        gap: 30px
    }

    .guest-nav a {
        font-size: 14px
    }

    .guest-actions {
        gap: 11px
    }

    .guest-btn {
        font-size: 14px;
        padding: 11px 17px
    }

    .guest-icon-btn {
        width: 38px;
        height: 38px
    }

    .guest-notice {
        font-size: 12px
    }

    .guest-notice-inner {
        min-height: 40px
    }

    .guest-notice-actions a {
        font-size: 11px;
        padding: 6px 12px
    }

    .guest-hero {
        padding: 46px 0 48px
    }

    .guest-kicker {
        font-size: 12px;
        padding: 7px 13px
    }

    .guest-hero-title {
        font-size: clamp(34px, 3.2vw, 44px);
        line-height: 1.16;
        letter-spacing: -1.2px;
        margin: 13px 0 9px
    }

    .guest-hero-sub {
        font-size: 15px;
        line-height: 1.7;
        max-width: 800px
    }

    .guest-status {
        font-size: 12px
    }

    .guest-demo-grid {
        gap: 26px;
        margin-top: 26px
    }

    .guest-panel {
        border-radius: 16px
    }

    .guest-panel-head {
        padding: 21px 22px 16px
    }

    .guest-panel-title {
        font-size: 16px
    }

    .guest-panel-icon {
        width: 30px;
        height: 30px;
        font-size: 16px
    }

    .guest-mini-badge {
        font-size: 10px;
        padding: 5px 9px
    }

    .guest-form {
        padding: 0 22px 21px
    }

    .guest-field {
        margin-bottom: 15px
    }

    .guest-label {
        font-size: 13px;
        margin-bottom: 7px
    }

    .guest-select,
    .guest-textarea {
        font-size: 14px;
        padding: 12px 14px;
        border-radius: 10px
    }

    .guest-upload {
        min-height: 132px;
        padding: 18px
    }

    .guest-upload-icon {
        width: 38px;
        height: 38px;
        font-size: 18px;
        margin-bottom: 9px
    }

    .guest-upload strong {
        font-size: 14px;
        margin-bottom: 5px
    }

    .guest-upload small {
        font-size: 11px
    }

    .guest-or {
        font-size: 11px;
        margin: 12px 0
    }

    .guest-textarea {
        height: 88px;
        line-height: 1.55
    }

    .guest-analyze {
        height: 48px;
        font-size: 14px;
        border-radius: 10px
    }

    .guest-form-note {
        font-size: 11px;
        margin-top: 10px
    }

    .guest-results {
        padding: 0 20px 20px
    }

    .guest-score-box {
        grid-template-columns: 120px 1fr;
        gap: 16px;
        padding: 15px;
        border-radius: 12px
    }

    .guest-score {
        padding: 12px 7px
    }

    .guest-score small {
        font-size: 11px
    }

    .guest-score strong {
        font-size: 36px
    }

    .guest-score span {
        font-size: 10px
    }

    .guest-score em {
        font-size: 9px;
        padding: 3px 6px
    }

    .guest-metrics {
        gap: 11px
    }

    .guest-metric {
        font-size: 11px
    }

    .guest-meter {
        height: 6px
    }

    .guest-suggestion {
        margin-top: 12px;
        padding: 15px;
        gap: 11px
    }

    .guest-suggestion-icon {
        font-size: 18px
    }

    .guest-suggestion strong {
        font-size: 13px;
        margin-bottom: 4px
    }

    .guest-suggestion p {
        font-size: 11px;
        line-height: 1.6
    }

    .guest-locked-list {
        gap: 9px;
        margin-top: 12px
    }

    .guest-locked {
        padding: 13px;
        font-size: 11px;
        border-radius: 10px
    }

    .guest-locked b {
        font-size: 11px
    }

    .guest-result-footer {
        margin-top: 13px;
        font-size: 11px;
        gap: 12px
    }

    .guest-result-footer .guest-btn {
        padding: 10px 14px;
        font-size: 11px
    }

    .guest-section {
        padding: 44px 0 48px
    }

    .guest-section-heading {
        margin-bottom: 22px
    }

    .guest-section-title {
        font-size: 32px;
        line-height: 1.18;
        letter-spacing: -.8px;
        margin: 9px 0 6px
    }

    .guest-section-desc {
        font-size: 14px;
        line-height: 1.65;
        max-width: 760px
    }

    .guest-preview-note {
        font-size: 12px
    }

    .guest-template-grid {
        gap: 18px
    }

    .guest-template-thumb {
        height: 190px
    }

    .guest-cv-paper {
        height: 150px
    }

    .guest-template-tag,
    .guest-template-ats {
        font-size: 10px;
        padding: 5px 8px
    }

    .guest-template-body {
        padding: 15px 16px 17px
    }

    .guest-template-title {
        margin-bottom: 7px
    }

    .guest-template-title strong {
        font-size: 14px;
        line-height: 1.4
    }

    .guest-template-title span {
        font-size: 11px
    }

    .guest-template-body p {
        font-size: 12px;
        line-height: 1.6;
        min-height: 38px
    }

    .guest-template-link {
        font-size: 12px;
        margin-top: 10px
    }

    .guest-pricing {
        padding: 48px 0 54px
    }

    .guest-pricing-head {
        max-width: 760px;
        margin-bottom: 26px
    }

    .guest-pricing-head .guest-kicker {
        font-size: 11px
    }

    .guest-pricing-head .guest-section-title {
        font-size: 32px;
        margin: 10px 0
    }

    .guest-pricing-head p {
        font-size: 14px;
        line-height: 1.65
    }

    .guest-price-table {
        min-width: 760px;
        font-size: 13px
    }

    .guest-price-table th,
    .guest-price-table td {
        padding: 15px 17px
    }

    .guest-price-table thead th {
        font-size: 14px
    }

    .guest-price-table tbody td:first-child strong {
        font-size: 13px;
        margin-bottom: 4px
    }

    .guest-price-table tbody td:first-child small {
        font-size: 11px
    }

    .guest-price-table tfoot td {
        padding: 12px
    }

    .guest-price-table tfoot a {
        padding: 10px 12px;
        font-size: 12px
    }

    .guest-cta {
        padding: 44px 0 48px
    }

    .guest-cta-box {
        max-width: 1040px;
        padding: 34px 38px;
        border-radius: 16px
    }

    .guest-cta h2 {
        font-size: 34px;
        line-height: 1.18;
        margin: 10px 0
    }

    .guest-cta p {
        font-size: 13px;
        line-height: 1.7;
        max-width: 600px
    }

    .guest-cta-actions {
        min-width: 220px;
        gap: 10px
    }

    .guest-cta-actions a {
        padding: 13px;
        font-size: 12px
    }

    .guest-footer {
        padding: 36px 0 20px
    }

    .guest-footer-grid {
        gap: 32px
    }

    .guest-footer-brand {
        font-size: 15px;
        margin-bottom: 12px
    }

    .guest-footer-brand .guest-logo {
        width: 30px;
        height: 30px;
        font-size: 16px
    }

    .guest-footer p {
        font-size: 11px;
        line-height: 1.7;
        margin-bottom: 12px
    }

    .guest-footer h4 {
        font-size: 13px;
        margin: 5px 0 12px
    }

    .guest-footer a {
        font-size: 11px;
        margin: 9px 0
    }

    .guest-footer-bottom {
        margin-top: 24px;
        padding-top: 15px;
        font-size: 10px
    }

    .guest-toast {
        margin-top: 10px;
        padding: 12px;
        font-size: 12px;
        line-height: 1.6
    }

    @media(max-width:900px) {

        .guest-wrap,
        .guest-header-inner {
            width: calc(100% - 40px)
        }

        .guest-header-inner {
            gap: 18px
        }

        .guest-nav {
            gap: 16px
        }

        .guest-nav a {
            font-size: 12px
        }

        .guest-hero-title {
            font-size: 36px
        }

        .guest-template-thumb {
            height: 160px
        }
    }

    @media(max-width:650px) {

        .guest-wrap,
        .guest-header-inner {
            width: calc(100% - 28px)
        }

        .guest-header {
            height: auto;
            padding: 12px 0
        }

        .guest-brand strong {
            font-size: 16px
        }

        .guest-brand small {
            font-size: 10px
        }

        .guest-nav a {
            font-size: 12px
        }

        .guest-actions .guest-btn {
            font-size: 12px;
            padding: 9px 11px
        }

        .guest-notice {
            font-size: 11px
        }

        .guest-notice-actions a {
            font-size: 10px
        }

        .guest-hero {
            padding: 30px 0
        }

        .guest-kicker {
            font-size: 11px
        }

        .guest-hero-title {
            font-size: 30px;
            letter-spacing: -.7px
        }

        .guest-hero-sub {
            font-size: 14px
        }

        .guest-panel-head {
            padding: 16px 15px 12px
        }

        .guest-panel-title {
            font-size: 14px
        }

        .guest-form {
            padding: 0 15px 16px
        }

        .guest-label {
            font-size: 12px
        }

        .guest-select,
        .guest-textarea {
            font-size: 13px
        }

        .guest-upload strong {
            font-size: 13px
        }

        .guest-upload small {
            font-size: 10px
        }

        .guest-analyze {
            font-size: 13px
        }

        .guest-results {
            padding: 0 14px 15px
        }

        .guest-suggestion strong {
            font-size: 12px
        }

        .guest-suggestion p {
            font-size: 10px
        }

        .guest-section {
            padding: 30px 0
        }

        .guest-section-title,
        .guest-pricing-head .guest-section-title {
            font-size: 25px
        }

        .guest-section-desc,
        .guest-pricing-head p {
            font-size: 13px
        }

        .guest-template-grid {
            grid-template-columns: 1fr 1fr;
            gap: 10px
        }

        .guest-template-thumb {
            height: 118px;
            padding: 9px
        }

        .guest-cv-paper {
            height: 98px;
            width: 68%;
            padding: 7px
        }

        .guest-template-body {
            padding: 10px
        }

        .guest-template-title strong {
            font-size: 12px
        }

        .guest-template-title span {
            font-size: 10px
        }

        .guest-template-body p {
            font-size: 10px;
            min-height: 0
        }

        .guest-template-link {
            font-size: 10px
        }

        .guest-cta-box {
            padding: 22px
        }

        .guest-cta h2 {
            font-size: 25px
        }

        .guest-cta p {
            font-size: 12px
        }

        .guest-cta-actions {
            grid-template-columns: 1fr
        }

        .guest-footer-grid {
            gap: 20px
        }

        .guest-footer p,
        .guest-footer a {
            font-size: 10px
        }

        .guest-footer h4 {
            font-size: 12px
        }

        .guest-footer-bottom {
            font-size: 9px;
            line-height: 1.7
        }
    }

    /* HOME CLIENT VIEW — TYPOGRAPHY STANDARD */
    .guest-home {
        font-size: 16px;
        line-height: 1.6
    }

    .guest-wrap,
    .guest-header-inner {
        width: min(1200px, calc(100% - 48px))
    }

    .guest-header {
        height: 72px
    }

    .guest-header-inner {
        gap: 30px
    }

    .guest-logo {
        width: 40px;
        height: 40px;
        font-size: 21px
    }

    .guest-brand strong {
        font-size: 17px
    }

    .guest-brand small {
        font-size: 11px
    }

    .guest-nav {
        gap: 24px
    }

    .guest-nav a {
        font-size: 14px
    }

    .guest-actions {
        gap: 10px
    }

    .guest-btn {
        font-size: 14px;
        padding: 11px 16px
    }

    .guest-icon-btn {
        width: 38px;
        height: 38px
    }

    .guest-notice {
        font-size: 12px
    }

    .guest-notice-inner {
        min-height: 38px
    }

    .guest-notice-actions a {
        font-size: 11px;
        padding: 6px 12px
    }

    .guest-hero {
        padding: 42px 0 44px
    }

    .guest-kicker {
        font-size: 12px;
        padding: 7px 13px
    }

    .guest-hero-title {
        font-size: clamp(34px, 3.2vw, 44px);
        line-height: 1.18;
        letter-spacing: -1px;
        margin: 12px 0 8px
    }

    .guest-hero-sub {
        font-size: 16px;
        line-height: 1.7;
        max-width: 780px
    }

    .guest-status {
        font-size: 12px
    }

    .guest-demo-grid {
        gap: 24px;
        margin-top: 24px
    }

    .guest-panel {
        border-radius: 15px
    }

    .guest-panel-head {
        padding: 20px 21px 15px
    }

    .guest-panel-title {
        font-size: 16px
    }

    .guest-panel-icon {
        width: 30px;
        height: 30px;
        font-size: 16px
    }

    .guest-mini-badge {
        font-size: 10px;
        padding: 5px 8px
    }

    .guest-form {
        padding: 0 21px 20px
    }

    .guest-field {
        margin-bottom: 14px
    }

    .guest-label {
        font-size: 13px;
        margin-bottom: 7px
    }

    .guest-select,
    .guest-textarea {
        font-size: 14px;
        padding: 12px 13px;
        border-radius: 10px
    }

    .guest-upload {
        min-height: 125px;
        padding: 17px
    }

    .guest-upload-icon {
        width: 38px;
        height: 38px;
        font-size: 18px;
        margin-bottom: 8px
    }

    .guest-upload strong {
        font-size: 14px;
        margin-bottom: 5px
    }

    .guest-upload small {
        font-size: 11px;
        line-height: 1.55
    }

    .guest-or {
        font-size: 11px;
        margin: 11px 0
    }

    .guest-textarea {
        height: 82px;
        line-height: 1.6
    }

    .guest-analyze {
        height: 46px;
        font-size: 14px;
        border-radius: 10px
    }

    .guest-form-note {
        font-size: 11px;
        margin-top: 9px
    }

    .guest-results {
        padding: 0 19px 19px
    }

    .guest-score-box {
        grid-template-columns: 112px 1fr;
        gap: 14px;
        padding: 14px
    }

    .guest-score {
        padding: 11px 6px
    }

    .guest-score small {
        font-size: 11px
    }

    .guest-score strong {
        font-size: 34px
    }

    .guest-score span {
        font-size: 11px
    }

    .guest-score em {
        font-size: 9px;
        padding: 3px 6px
    }

    .guest-metrics {
        gap: 9px
    }

    .guest-metric {
        font-size: 11px
    }

    .guest-meter {
        height: 6px
    }

    .guest-suggestion {
        margin-top: 11px;
        padding: 14px;
        gap: 10px
    }

    .guest-suggestion-icon {
        font-size: 17px
    }

    .guest-suggestion strong {
        font-size: 13px;
        margin-bottom: 4px
    }

    .guest-suggestion p {
        font-size: 11px;
        line-height: 1.6
    }

    .guest-locked-list {
        gap: 8px;
        margin-top: 11px
    }

    .guest-locked {
        padding: 12px;
        font-size: 11px;
        border-radius: 10px
    }

    .guest-locked b {
        font-size: 11px
    }

    .guest-result-footer {
        margin-top: 12px;
        font-size: 11px;
        gap: 12px
    }

    .guest-result-footer .guest-btn {
        padding: 10px 13px;
        font-size: 11px
    }

    .guest-section {
        padding: 42px 0 46px
    }

    .guest-section-heading {
        margin-bottom: 22px
    }

    .guest-section-title {
        font-size: 30px;
        line-height: 1.2;
        letter-spacing: -.6px;
        margin: 8px 0 6px
    }

    .guest-section-desc {
        font-size: 15px;
        line-height: 1.65;
        max-width: 780px
    }

    .guest-preview-note {
        font-size: 12px
    }

    .guest-template-grid {
        gap: 18px
    }

    .guest-template-thumb {
        height: 190px
    }

    .guest-cv-paper {
        height: 150px
    }

    .guest-template-tag,
    .guest-template-ats {
        font-size: 10px;
        padding: 5px 8px
    }

    .guest-template-body {
        padding: 15px 16px 17px
    }

    .guest-template-title {
        margin-bottom: 7px
    }

    .guest-template-title strong {
        font-size: 15px;
        line-height: 1.4
    }

    .guest-template-title span {
        font-size: 11px
    }

    .guest-template-body p {
        font-size: 13px;
        line-height: 1.6;
        min-height: 40px
    }

    .guest-template-link {
        font-size: 13px;
        margin-top: 10px
    }

    .guest-pricing {
        padding: 46px 0 52px
    }

    .guest-pricing-head {
        max-width: 780px;
        margin-bottom: 25px
    }

    .guest-pricing-head .guest-kicker {
        font-size: 11px
    }

    .guest-pricing-head .guest-section-title {
        font-size: 30px;
        margin: 10px 0
    }

    .guest-pricing-head p {
        font-size: 15px;
        line-height: 1.65
    }

    .guest-price-table {
        min-width: 780px;
        font-size: 13px
    }

    .guest-price-table th,
    .guest-price-table td {
        padding: 14px 16px
    }

    .guest-price-table thead th {
        font-size: 14px
    }

    .guest-price-table tbody td:first-child strong {
        font-size: 14px;
        margin-bottom: 4px
    }

    .guest-price-table tbody td:first-child small {
        font-size: 12px
    }

    .guest-price-table tfoot td {
        padding: 12px
    }

    .guest-price-table tfoot a {
        padding: 10px 12px;
        font-size: 12px
    }

    .guest-cta {
        padding: 44px 0 48px
    }

    .guest-cta-box {
        max-width: 1080px;
        padding: 34px 38px;
        border-radius: 16px
    }

    .guest-cta h2 {
        font-size: 34px;
        line-height: 1.2;
        margin: 10px 0
    }

    .guest-cta p {
        font-size: 14px;
        line-height: 1.7;
        max-width: 620px
    }

    .guest-cta-actions {
        min-width: 230px;
        gap: 10px
    }

    .guest-cta-actions a {
        padding: 13px;
        font-size: 13px
    }

    .guest-footer {
        padding: 36px 0 21px
    }

    .guest-footer-grid {
        gap: 30px
    }

    .guest-footer-brand {
        font-size: 16px;
        margin-bottom: 12px
    }

    .guest-footer-brand .guest-logo {
        width: 32px;
        height: 32px;
        font-size: 17px
    }

    .guest-footer p {
        font-size: 12px;
        line-height: 1.7;
        margin-bottom: 12px
    }

    .guest-footer h4 {
        font-size: 14px;
        margin: 5px 0 12px
    }

    .guest-footer a {
        font-size: 12px;
        margin: 9px 0
    }

    .guest-footer-bottom {
        margin-top: 24px;
        padding-top: 15px;
        font-size: 11px
    }

    .guest-toast {
        padding: 13px;
        font-size: 13px;
        line-height: 1.6
    }

    @media(max-width:900px) {

        .guest-wrap,
        .guest-header-inner {
            width: calc(100% - 36px)
        }

        .guest-header-inner {
            gap: 18px
        }

        .guest-nav {
            gap: 14px
        }

        .guest-nav a {
            font-size: 12px
        }

        .guest-hero-title {
            font-size: 36px
        }

        .guest-template-thumb {
            height: 165px
        }
    }

    @media(max-width:650px) {

        .guest-wrap,
        .guest-header-inner {
            width: calc(100% - 28px)
        }

        .guest-header {
            height: auto;
            min-height: 62px;
            padding: 10px 0
        }

        .guest-brand strong {
            font-size: 16px
        }

        .guest-brand small {
            font-size: 10px
        }

        .guest-nav {
            gap: 10px
        }

        .guest-nav a {
            font-size: 11px
        }

        .guest-actions .guest-btn {
            font-size: 12px;
            padding: 9px 11px
        }

        .guest-notice {
            font-size: 11px
        }

        .guest-notice-actions a {
            font-size: 10px
        }

        .guest-hero {
            padding: 30px 0
        }

        .guest-kicker {
            font-size: 11px
        }

        .guest-hero-title {
            font-size: 30px;
            letter-spacing: -.5px
        }

        .guest-hero-sub {
            font-size: 14px
        }

        .guest-panel-head {
            padding: 16px 15px 12px
        }

        .guest-panel-title {
            font-size: 14px
        }

        .guest-form {
            padding: 0 15px 16px
        }

        .guest-label {
            font-size: 12px
        }

        .guest-select,
        .guest-textarea {
            font-size: 13px
        }

        .guest-upload strong {
            font-size: 13px
        }

        .guest-upload small {
            font-size: 10px
        }

        .guest-analyze {
            font-size: 13px
        }

        .guest-results {
            padding: 0 14px 15px
        }

        .guest-suggestion strong {
            font-size: 12px
        }

        .guest-suggestion p {
            font-size: 10px
        }

        .guest-section {
            padding: 30px 0
        }

        .guest-section-title,
        .guest-pricing-head .guest-section-title {
            font-size: 25px
        }

        .guest-section-desc,
        .guest-pricing-head p {
            font-size: 13px
        }

        .guest-template-grid {
            grid-template-columns: 1fr 1fr;
            gap: 11px
        }

        .guest-template-thumb {
            height: 125px;
            padding: 9px
        }

        .guest-cv-paper {
            height: 102px;
            width: 68%;
            padding: 7px
        }

        .guest-template-body {
            padding: 10px
        }

        .guest-template-title strong {
            font-size: 12px
        }

        .guest-template-title span {
            font-size: 10px
        }

        .guest-template-body p {
            font-size: 11px;
            min-height: 0
        }

        .guest-template-link {
            font-size: 11px
        }

        .guest-cta-box {
            padding: 22px
        }

        .guest-cta h2 {
            font-size: 26px
        }

        .guest-cta p {
            font-size: 12px
        }

        .guest-cta-actions {
            grid-template-columns: 1fr
        }

        .guest-footer-grid {
            gap: 20px
        }

        .guest-footer p,
        .guest-footer a {
            font-size: 11px
        }

        .guest-footer h4 {
            font-size: 12px
        }

        .guest-footer-bottom {
            font-size: 10px;
            line-height: 1.7
        }
    }
</style>

<div class="col-12 p-0 guest-home">
    <header class="guest-header">
        <div class="guest-header-inner">
            <a class="guest-brand" href="<?= e(url('/')) ?>">
                <span class="guest-logo">✦</span><span><strong>CVSmart </strong><small>Smart Career Companion</small></span>
            </a>
            <nav class="guest-nav" aria-label="Điều hướng chính">
                <a href="<?= e($templatesUrl) ?>">Khám phá mẫu CV</a>
                <a href="#guest-demo">Tính năng</a>
                <a href="<?= e($pricingUrl) ?>">Bảng giá</a>
                <a href="#guest-footer">Tài nguyên hướng dẫn</a>
            </nav>
            <div class="guest-actions">
                <?php if (!auth()): ?>
                    <a class="guest-btn guest-btn-ghost" href="<?= e($loginUrl) ?>">Đăng nhập</a>
                    <a class="guest-btn guest-btn-primary" href="<?= e($registerUrl) ?>">✦ Dùng thử miễn phí</a>
                <?php endif; ?>
                <a class="guest-btn guest-icon-btn" href="<?= e($loginUrl) ?>" aria-label="Tài khoản">♙</a>
            </div>
        </div>
    </header>

                <?php if (!auth()): ?>
    <div class="guest-notice">
        <div class="guest-wrap guest-notice-inner">
            <div class="guest-notice-copy">ⓘ Bạn đang duyệt với tư cách Khách. Hãy đăng nhập để lưu trữ không giới hạn và xuất bản CV chuẩn ATS không có watermark.</div>
            <div class="guest-notice-actions"><a href="<?= e($loginUrl) ?>">Thử ngay 1 phút</a><a href="<?= e($registerUrl) ?>">Đăng ký ngay →</a></div>
        </div>
    </div>
                    <?php endif; ?>


    <section class="guest-hero" id="guest-demo">
        <div class="guest-wrap">
            <div style="display:flex;align-items:flex-end;justify-content:space-between;gap:15px;flex-wrap:wrap">
                <div>
                                    <?php if (!auth()): ?>

                    <span class="guest-kicker">♧ CHẾ ĐỘ THỬ NGHIỆM GUEST SANDBOX</span>
                                    <?php endif; ?>

                    <h1 class="guest-hero-title">Thử nghiệm Phân tích CV chuẩn ATS</h1>
                    <p class="guest-hero-sub">Trải nghiệm thuật toán phân tích độ tương thích và quyết định dạng lỗi hồ sơ tức thì mà không cần cài đặt hay nhập thẻ tín dụng.</p>
                </div>
                <span class="guest-status">● Hệ thống phân tích sẵn sàng</span>
            </div>

            <div class="guest-demo-grid">
                <section class="guest-panel">
                    <div class="guest-panel-head">
                        <h2 class="guest-panel-title"><span class="guest-panel-icon">▤</span>Thử nghiệm phân tích CV nhanh</h2><span class="guest-mini-badge">1 lần thử duy nhất</span>
                    </div>
                    <form class="guest-form" id="guestAnalyzer" onsubmit="return false">
                        <div class="guest-field">
                            <label class="guest-label" for="guestIndustry">Ngành nghề mục tiêu <em>*</em></label>
                            <select class="guest-select" id="guestIndustry" required>
                                <option value="IT & Kỹ thuật">Lập trình viên / Kỹ sư phần mềm (IT & Tech)</option>
                                <option value="Kinh doanh">Kinh doanh & Phát triển thị trường</option>
                                <option value="Marketing">Marketing & Truyền thông</option>
                                <option value="Tài chính">Tài chính & Kế toán</option>
                                <option value="Nhân sự">Nhân sự & Hành chính</option>
                                <option value="Thiết kế">Thiết kế & Sáng tạo</option>
                            </select>
                        </div>
                        <div class="guest-field">
                            <label class="guest-label">Tải lên file CV (PDF, DOCX)</label>
                            <label class="guest-upload" id="guestDropzone" for="guestCvFile">
                                <input type="file" id="guestCvFile" accept=".pdf,.doc,.docx,application/pdf,application/msword,application/vnd.openxmlformats-officedocument.wordprocessingml.document">
                                <span><span class="guest-upload-icon">⇧</span><strong id="guestFileName">Kéo thả file CV của bạn vào đây</strong><small>Hỗ trợ PDF, DOCX tối đa 5MB (Chế độ xem trước demo)<br><u>hoặc duyệt tệp từ máy tính</u></small></span>
                            </label>
                        </div>
                        <div class="guest-or">HOẶC DÁN VĂN BẢN MẪU CV</div>
                        <div class="guest-field">
                            <textarea class="guest-textarea" id="guestCvText" placeholder="Ví dụ: Họ tên, tóm tắt kỹ năng (React, Node.js, SQL), kinh nghiệm làm việc 3 năm tại công ty công nghệ..."></textarea>
                        </div>
                        <button class="guest-analyze" type="button" id="guestAnalyzeBtn">✦ Phân tích thử miễn phí </button>
                        <div class="guest-toast" id="guestToast" role="status"></div>
                        <p class="guest-form-note">♙ File xử lý trong bộ nhớ tạm thời và tự động hủy sau 15 phút</p>
                    </form>
                </section>

                <section class="guest-panel">
                    <div class="guest-panel-head">
                        <h2 class="guest-panel-title"><span class="guest-panel-icon" style="background:#e8f4f1;color:#13816f">⌁</span>Kết quả xem trước (Demo)</h2><span class="guest-mini-badge" style="background:#ffe7e8;color:#c83b48">Bản chưa kích hoạt</span>
                    </div>
                    <div class="guest-results">
                        <div class="guest-score-box">
                            <div class="guest-score"><small>Điểm ATS ước tính</small><strong>78</strong><span>/100</span><br><em>Khá tốt</em></div>
                            <div class="guest-metrics">
                                <div class="guest-metric">
                                    <div class="guest-metric-head"><span>Mức độ tương thích JD</span><b>72%</b></div>
                                    <div class="guest-meter"><span style="width:72%"></span></div>
                                </div>
                                <div class="guest-metric">
                                    <div class="guest-metric-head"><span>Định dạng & Bố cục ATS</span><b>85%</b></div>
                                    <div class="guest-meter"><span style="width:85%"></span></div>
                                </div>
                                <div class="guest-metric">
                                    <div class="guest-metric-head"><span>Mật độ từ khóa phù hợp</span><b>60%</b></div>
                                    <div class="guest-meter"><span style="width:60%"></span></div>
                                </div>
                            </div>
                        </div>
                        <div class="guest-suggestion"><span class="guest-suggestion-icon">ⓘ</span>
                            <div><strong>GỢI Ý TỐI ƯU MIỄN PHÍ</strong>
                                <p>Tối ưu định dạng Font chữ ATS. Hồ sơ dùng font sans-serif đọc được. Tuy nhiên, nên điều chỉnh độ giãn dòng từ 1.15 lên 1.3 và chuẩn hóa định dạng heading trước ATS đọc nhóm mục.</p>
                            </div>
                        </div>
                                        <?php if (!auth()): ?>

                        <div class="guest-locked-list">
                            <div class="guest-locked"><span>♙ Đề xuất chiến lược nâng cao & Tối ưu từ khóa JD</span><b>Đăng ký để mở khóa</b></div>
                        </div>
                        
                        <div class="guest-result-footer"><span>Đăng ký tài khoản miễn phí để nhận báo cáo chi tiết 5 trang và tải về PDF.</span><a class="guest-btn guest-btn-primary" href="<?= e($registerUrl) ?>">Đăng ký xem toàn bộ kết quả</a></div>
                        <?php endif; ?>

                    </div>
                </section>
            </div>
        </div>
    </section>

    <section class="guest-section guest-section-soft" id="guest-templates">
        <div class="guest-wrap">
            <div class="guest-section-heading">
                <div><span class="guest-kicker">♧ KHO MẪU CV CHUẨN QUỐC TẾ</span>
                    <h2 class="guest-section-title">6 Mẫu CV phổ biến hàng đầu</h2>
                    <p class="guest-section-desc">Tất cả mẫu đều vượt qua 100% bài kiểm tra phần mềm ATS (Workday, Taleo, Greenhouse). Bạn có thể xem thử bố cục trước khi tạo.</p>
                </div>
                <span class="guest-preview-note">◉ Chế độ: Xem thử (Preview Only)</span>
            </div>
            <div class="guest-template-grid">
                <?php foreach ($displayTemplates as $index => $template):
                    $fallback = $sampleTemplates[$index % count($sampleTemplates)];
                    $name = (string)($template['name'] ?? $fallback['name']);
                    $category = (string)($template['industry_names'] ?? $template['category'] ?? $fallback['category']);
                    $score = (int)($template['ats_score'] ?? $fallback['score']);
                    $description = (string)($template['description'] ?? $fallback['description']);
                    $tone = $fallback['tone'];
                    $templateId = isset($template['id']) ? (int)$template['id'] : 0;
                ?>
                    <article class="guest-template-card">
                        <div class="guest-template-thumb" data-tone="<?= e($tone) ?>">
                            <span class="guest-template-tag"><?= e($category) ?></span><span class="guest-template-ats">Xem thử (Preview Only)</span>
                            <div class="guest-cv-paper" aria-hidden="true">
                                <div class="guest-cv-sidebar">
                                    <div class="guest-cv-line dark"></div>
                                    <div class="guest-cv-line"></div>
                                    <div class="guest-cv-line short"></div>
                                    <div class="guest-cv-section"></div>
                                    <div class="guest-cv-line"></div>
                                    <div class="guest-cv-line mid"></div>
                                    <div class="guest-cv-section"></div>
                                    <div class="guest-cv-line short"></div>
                                </div>
                                <div class="guest-cv-main">
                                    <div class="guest-cv-line dark"></div>
                                    <div class="guest-cv-line short"></div>
                                    <div class="guest-cv-section"></div>
                                    <div class="guest-cv-line mid"></div>
                                    <div class="guest-cv-line"></div>
                                    <div class="guest-cv-line short"></div>
                                    <div class="guest-cv-section"></div>
                                    <div class="guest-cv-line mid"></div>
                                    <div class="guest-cv-line"></div>
                                </div>
                            </div>
                        </div>
                        <div class="guest-template-body">
                            <div class="guest-template-title"><strong><?= e($name) ?></strong><span>ATS <?= $score ?>%</span></div>
                            <p><?= e($description) ?></p><a class="guest-template-link" href="<?= e($templateId ? url('templates', ['q' => $name]) : $templatesUrl) ?>">Xem mẫu CV →</a>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section class="guest-pricing" id="guest-pricing">
        <div class="guest-wrap">
            <div class="guest-pricing-head"><span class="guest-kicker">✦ QUYỀN LỢI MINH BẠCH</span>
                <h2 class="guest-section-title">So sánh quyền lợi giữa các cấp độ tài khoản</h2>
                                <?php if (!auth()): ?>

                
                <p>Bạn đang sử dụng quyền Khách vãng lai. Chỉ cần tạo tài khoản thành viên miễn phí để mở khóa gần như toàn bộ tính năng chủ chốt.</p>
                            <?php endif; ?>

            </div>
            <div class="guest-price-table-wrap">
                <table class="guest-price-table">
                    <thead>
                        <tr>
                            <th>Tính năng & Công cụ</th>
                            <th>Khách (Guest)<small style="display:block;font-size:7px;font-weight:400">Trải nghiệm hạn chế</small></th>
                            <th>Thành viên (User) ☺<small style="display:block;font-size:7px;font-weight:400">Miễn phí trọn đời</small></th>
                            <th>Gói Chuyên gia (Pro)<small style="display:block;font-size:7px;font-weight:400">Tăng tốc ứng tuyển</small></th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><strong>Yêu cầu đăng ký tài khoản</strong><small>Tiếp cận nhanh, không cần email</small></td>
                            <td class="guest-yes">Không cần</td>
                            <td>Chỉ 30 giây (Email/Google)</td>
                            <td>Có</td>
                        </tr>
                        <tr>
                            <td><strong>Số lượt phân tích thử CV ATS</strong><small>Quét lỗi định dạng và đánh giá độ tương thích</small></td>
                            <td>1 lần thử sơ bộ</td>
                            <td class="guest-free">5 lượt / tháng</td>
                            <td class="guest-free">Không giới hạn</td>
                        </tr>
                        <tr>
                            <td><strong>Lưu trữ mẫu & Quản lý phiên bản</strong><small>Lưu các CV đã tạo để chỉnh sửa lại sau</small></td>
                            <td class="guest-no">×</td>
                            <td>Tối đa 3 bản CV</td>
                            <td class="guest-yes">Không giới hạn</td>
                        </tr>
                        <tr>
                            <td><strong>Xuất file PDF chuẩn ATS không Watermark</strong><small>File chuẩn in ấn và nộp cho nhà tuyển dụng</small></td>
                            <td class="guest-no">Có Watermark mờ</td>
                            <td class="guest-yes">✓</td>
                            <td class="guest-yes">✓</td>
                        </tr>

                        <tr>
                            <td><strong>Đo lường độ khớp Job Description (JD Match)</strong><small>So sánh CV với mô tả công việc của công ty ứng tuyển</small></td>
                            <td class="guest-no">×</td>
                            <td>Xem % tỷ lệ tổng quát</td>
                            <td class="guest-free">Phân tích sâu + Bổ sung từ khóa</td>
                        </tr>
                    </tbody>
                    <tfoot>
                        <tr>
                            <td></td>
                            <td><span style="font-size:15px;color:#7c8294">Đang dùng</span></td>
                            <td><a href="<?= e($registerUrl) ?>">Tạo tài khoản miễn phí</a></td>
                            <td><a href="<?= e($pricingUrl) ?>">Nâng cấp Pro</a></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </section>

                    <?php if (!auth()): ?>

    <section class="guest-cta">
        <div class="guest-wrap">
            <div class="guest-cta-box">
                <div><span class="guest-kicker" style="background:#ffffff22;color:#fff">ϟ Nhanh chóng • Hoàn toàn miễn phí • Không cần thẻ</span>
                    <h2>Tạo tài khoản miễn phí chỉ<br>trong 30 giây</h2>
                    <p>Lưu giữ kết quả phân tích và CV, thỏa sức sử dụng kho 20+ mẫu CV chuyên nghiệp và tự tin chinh phục nhà tuyển dụng ngay hôm nay.</p>
                </div>
                <div class="guest-cta-actions"><a href="<?= e($registerUrl) ?>"><b style="color:#4285f4">G</b> Đăng ký nhanh bằng Google</a><a href="<?= e($registerUrl) ?>">✉ Tiếp tục với Email cá nhân</a></div>
            </div>
        </div>
    </section>
                    <?php endif; ?>


    <footer class="guest-footer" id="guest-footer">
        <div class="guest-wrap">
            <div class="guest-footer-grid">
                <div>
                    <div class="guest-footer-brand"><span class="guest-logo">✦</span>CVSmart</div>
                    <p>Nền tảng kiến tạo và đánh giá hồ sơ nghề nghiệp tự động với trí tuệ nhân tạo thế hệ mới. Đạt chuẩn ATS 100%, nâng cao 3.5 lần tỷ lệ trúng tuyển phỏng vấn.</p>
                    <p>◈ Chuẩn bảo mật dữ liệu người dùng ISO/IEC 27001</p>
                </div>
                <div>
                    <h4>Sản phẩm</h4><a href="<?= e($templatesUrl) ?>">Bộ tạo CV thông minh</a><a href="#guest-demo">Trình chấm điểm ATS Radar</a><a href="#guest-demo">Tối ưu từ ngữ Cover Letter</a><a href="#guest-demo">Gợi ý việc làm tự động Match-JD</a>
                </div>
                <div>
                    <h4>Tài nguyên</h4><a href="<?= e($templatesUrl) ?>">Cẩm nang viết CV công nghệ</a><a href="<?= e($templatesUrl) ?>">Bộ từ khóa ATS theo ngành</a><a href="<?= e($templatesUrl) ?>">Kho template chuẩn quốc tế</a><a href="#guest-footer">Câu hỏi phỏng vấn theo vị trí</a>
                </div>
                <div>
                    <h4>Doanh nghiệp & Pháp lý</h4><a href="<?= e(url('companies')) ?>">Về CVSmart Việt Nam</a><a href="#guest-footer">Chính sách quyền riêng tư</a><a href="#guest-footer">Điều khoản sử dụng dịch vụ</a><a href="#guest-footer">Liên hệ & Hỗ trợ kỹ thuật</a>
                </div>
            </div>
            <div class="guest-footer-bottom"><span>© 2025 CVSmart Inc. Tất cả quyền được bảo lưu.</span><span>Ngôn ngữ: Tiếng Việt (VN)　•　Máy chủ: Hà Nội, TP. Hồ Chí Minh</span></div>
        </div>
    </footer>
</div>

<script>
    (() => {
        const fileInput = document.getElementById('guestCvFile');
        const fileName = document.getElementById('guestFileName');
        const dropzone = document.getElementById('guestDropzone');
        const analyze = document.getElementById('guestAnalyzeBtn');
        const textArea = document.getElementById('guestCvText');
        const toast = document.getElementById('guestToast');
        if (fileInput && fileName) {
            fileInput.addEventListener('change', () => {
                const file = fileInput.files && fileInput.files[0];
                if (!file) {
                    fileName.textContent = 'Kéo thả file CV của bạn vào đây';
                    return;
                }
                if (file.size > 5 * 1024 * 1024) {
                    fileInput.value = '';
                    fileName.textContent = 'Kéo thả file CV của bạn vào đây';
                    toast.textContent = 'File vượt quá 5MB. Vui lòng chọn file nhỏ hơn.';
                    toast.classList.add('show');
                    return;
                }
                fileName.textContent = file.name;
                toast.classList.remove('show');
            });
        }
        if (dropzone) {
            ['dragenter', 'dragover'].forEach(type => dropzone.addEventListener(type, e => {
                e.preventDefault();
                dropzone.classList.add('dragover');
            }));
            ['dragleave', 'drop'].forEach(type => dropzone.addEventListener(type, e => {
                e.preventDefault();
                dropzone.classList.remove('dragover');
            }));
            dropzone.addEventListener('drop', e => {
                const file = e.dataTransfer.files && e.dataTransfer.files[0];
                if (!file) return;
                const transfer = new DataTransfer();
                transfer.items.add(file);
                fileInput.files = transfer.files;
                fileInput.dispatchEvent(new Event('change'));
            });
        }
        if (analyze) analyze.addEventListener('click', () => {
            const file = fileInput && fileInput.files && fileInput.files[0];
            const text = textArea ? textArea.value.trim() : '';
            if (!file && !text) {
                toast.textContent = 'Vui lòng tải lên CV hoặc dán nội dung CV để bắt đầu trải nghiệm.';
                toast.classList.add('show');
                return;
            }
            toast.textContent = 'Đây là bản Guest Sandbox minh họa. Để phân tích nội dung CV thực tế và nhận báo cáo cá nhân hóa, vui lòng tạo tài khoản miễn phí.';
            toast.classList.add('show');
        });
    })();
</script>