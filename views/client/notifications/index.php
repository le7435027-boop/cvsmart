<?php

/**
 * View: client/notifications/index
 * Controller truyền vào: $notifications
 *
 * Hỗ trợ schema hiện tại: notifications(id, user_id, title, body, is_read, created_at).
 * Nếu sau này bổ sung link_url / related_id / type, view sẽ tự sử dụng các trường đó.
 */

$notifications = is_array($notifications ?? null) ? $notifications : [];
$currentUser = function_exists('auth') ? (auth() ?: []) : [];
$roleCode = (string) ($currentUser['role_code'] ?? '');
$userName = (string) ($currentUser['full_name'] ?? 'Bạn');

$esc = static function ($value): string {
    return function_exists('e')
        ? e((string) ($value ?? ''))
        : htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');
};

$billingUrl = url('billing');
$jobsUrl = url('jobs');
$registerUrl = url('register');
$dashboardUrl = $roleCode === 'recruiter' ? url('recruiter/dashboard') : url('candidate/dashboard');
$applicationsUrl = $roleCode === 'recruiter' ? url('recruiter/jobs') : url('candidate/applications');
$myJobsUrl = url('recruiter/jobs');
$postJobUrl = url('recruiter/jobs/create');

$detectNotification = static function (array $item) use ($billingUrl, $jobsUrl, $dashboardUrl, $applicationsUrl, $myJobsUrl, $postJobUrl): array {
    $title = mb_strtolower((string) ($item['title'] ?? ''), 'UTF-8');
    $body = mb_strtolower((string) ($item['body'] ?? ''), 'UTF-8');
    $haystack = $title . ' ' . $body;

    $type = 'system';
    $label = 'Thông báo hệ thống';
    $icon = '🔔';
    $tone = 'violet';
    $target = $dashboardUrl;

    // Ưu tiên URL/đường dẫn liên kết được lưu kèm thông báo nếu là đường dẫn nội bộ.
    $storedUrl = (string) ($item['link_url'] ?? $item['url'] ?? $item['action_url'] ?? '');
    if ($storedUrl !== '' && str_starts_with($storedUrl, '/') && !str_starts_with($storedUrl, '//')) {
        $target = $storedUrl;
    }

    if (
        str_contains($haystack, 'thanh toán') ||
        str_contains($haystack, 'thanh toan') ||
        str_contains($haystack, 'mua gói') ||
        str_contains($haystack, 'mua goi') ||
        str_contains($haystack, 'hoàn tiền') ||
        str_contains($haystack, 'hoan tien') ||
        str_contains($haystack, 'gói đã được kích hoạt') ||
        str_contains($haystack, 'gói dịch vụ')
    ) {
        $type = 'billing';
        $label = 'Thanh toán & gói dịch vụ';
        $icon = '💳';
        $tone = 'green';
        $target = $billingUrl;
    } elseif (
        str_contains($haystack, 'việc làm phù hợp') ||
        str_contains($haystack, 'viec lam phu hop') ||
        str_contains($haystack, 'công việc phù hợp') ||
        str_contains($haystack, 'cong viec phu hop') ||
        str_contains($haystack, 'job phù hợp') ||
        str_contains($haystack, 'matching job')
    ) {
        $type = 'job';
        $label = 'Việc làm phù hợp';
        $icon = '💼';
        $tone = 'blue';
        $jobId = (int) ($item['related_id'] ?? $item['job_id'] ?? 0);
        if ($jobId <= 0 && preg_match('/(?:mã tin|ma tin)\\s*[:#]?\\s*#?(\\d+)/iu', (string) ($item['body'] ?? ''), $match)) {
            $jobId = (int) $match[1];
        }
        $target = $jobId > 0 ? url('jobs/show', ['id' => $jobId]) : $jobsUrl;
    } elseif (str_contains($haystack, 'phỏng vấn')) {
        $type = 'interview';
        $label = 'Lịch phỏng vấn';
        $icon = '📅';
        $tone = 'blue';
        $target = $applicationsUrl;
    } elseif (
        str_contains($haystack, 'ứng viên mới') ||
        str_contains($haystack, 'hồ sơ ứng tuyển') ||
        str_contains($haystack, 'hồ sơ mới')
    ) {
        $type = 'application';
        $label = 'Hồ sơ ứng tuyển';
        $icon = '📄';
        $tone = 'purple';
        $target = $applicationsUrl;
    } elseif (str_contains($haystack, 'tin tuyển dụng')) {
        $type = 'jobpost';
        $label = 'Tin tuyển dụng';
        $icon = '📢';
        $tone = 'blue';
        $target = $myJobsUrl;
    } elseif (str_contains($haystack, 'đã được duyệt')) {
        $type = 'account';
        $label = 'Tài khoản';
        $icon = '✅';
        $tone = 'green';
        $target = $postJobUrl;
    } elseif (
        str_contains($haystack, 'đăng ký') ||
        str_contains($haystack, 'dang ky') ||
        str_contains($haystack, 'tạo tài khoản') ||
        str_contains($haystack, 'tao tai khoan')
    ) {
        $type = 'account';
        $label = 'Tài khoản';
        $icon = '👤';
        $tone = 'purple';
        $target = $dashboardUrl;
    }

    // Cho phép backend chủ động phân loại nếu đã bổ sung cột type.
    $storedType = (string) ($item['type'] ?? '');
    if ($storedType === 'billing') {
        $type = 'billing';
        $label = 'Thanh toán & gói dịch vụ';
        $icon = '💳';
        $tone = 'green';
        $target = $billingUrl;
    } elseif ($storedType === 'job') {
        $type = 'job';
        $label = 'Việc làm phù hợp';
        $icon = '💼';
        $tone = 'blue';
        $jobId = (int) ($item['related_id'] ?? $item['job_id'] ?? 0);
        if ($jobId <= 0 && preg_match('/(?:mã tin|ma tin)\\s*[:#]?\\s*#?(\\d+)/iu', (string) ($item['body'] ?? ''), $match)) {
            $jobId = (int) $match[1];
        }
        $target = $jobId > 0 ? url('jobs/show', ['id' => $jobId]) : $jobsUrl;
    } elseif ($storedType === 'account') {
        $type = 'account';
        $label = 'Tài khoản';
        $icon = '👤';
        $tone = 'purple';
        $target = $dashboardUrl;
    }

    return [
        'type' => $type,
        'label' => $label,
        'icon' => $icon,
        'tone' => $tone,
        'target' => $target,
    ];
};

$formatTime = static function ($value): array {
    if (!$value) return ['Vừa xong', ''];
    $timestamp = strtotime((string) $value);
    if (!$timestamp) return ['Vừa xong', ''];
    $diff = max(0, time() - $timestamp);
    if ($diff < 60) return ['Vừa xong', date('H:i', $timestamp)];
    if ($diff < 3600) return [floor($diff / 60) . ' phút trước', date('H:i', $timestamp)];
    if ($diff < 86400) return [floor($diff / 3600) . ' giờ trước', date('H:i', $timestamp)];
    if ($diff < 604800) return [floor($diff / 86400) . ' ngày trước', date('d/m/Y H:i', $timestamp)];
    return [date('d/m/Y', $timestamp), date('H:i', $timestamp)];
};

$totalCount = count($notifications);
$unreadCount = count(array_filter($notifications, static fn($n) => empty($n['is_read'])));
$filter = (string) ($_GET['filter'] ?? 'all');
if (!in_array($filter, ['all', 'unread', 'read'], true)) $filter = 'all';

$visibleNotifications = array_values(array_filter($notifications, static function ($n) use ($filter) {
    if ($filter === 'unread') return empty($n['is_read']);
    if ($filter === 'read') return !empty($n['is_read']);
    return true;
}));
?>

<style>
    .notifications-page {
        --noti-primary: #432bd7;
        --noti-purple: #7637e8;
        --noti-ink: #1c2038;
        --noti-muted: #777c91;
        --noti-border: #ececf5;
        color: var(--noti-ink);
        padding: 18px 0 36px;
        font-family: Inter, "Segoe UI", Arial, sans-serif;
    }

    .notifications-page * {
        box-sizing: border-box;
    }

    .notifications-page a {
        text-decoration: none;
    }

    .noti-breadcrumb {
        display: flex;
        align-items: center;
        gap: 8px;
        margin: 0 0 14px;
        color: #85899b;
        font-size: 12px;
    }

    .noti-breadcrumb a {
        color: #6255d5;
        font-weight: 650;
    }

    .noti-hero {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 16px;
        margin-bottom: 20px;
    }

    .noti-eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        margin-bottom: 8px;
        color: #6555d9;
        font-size: 11px;
        font-weight: 750;
    }

    .noti-hero h1 {
        margin: 0 0 6px;
        color: var(--noti-ink);
        font-size: clamp(23px, 3vw, 30px);
        font-weight: 850;
        letter-spacing: -.6px;
    }

    .noti-hero p {
        margin: 0;
        color: var(--noti-muted);
        font-size: 12px;
        line-height: 1.65;
    }

    .noti-mark-all {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        white-space: nowrap;
        padding: 10px 13px;
        border: 1px solid #e6e3ff;
        border-radius: 10px;
        background: #f4f2ff;
        color: #5141d3;
        font-size: 11px;
        font-weight: 750;
        cursor: pointer;
    }

    .noti-mark-all:hover {
        background: #eae7ff;
    }

    .noti-summary {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 12px;
        margin-bottom: 17px;
    }

    .noti-summary-card {
        display: flex;
        align-items: center;
        gap: 11px;
        min-height: 75px;
        padding: 14px;
        border: 1px solid var(--noti-border);
        border-radius: 13px;
        background: #fff;
        box-shadow: 0 3px 12px rgba(35, 31, 90, .035);
    }

    .noti-summary-icon {
        width: 39px;
        height: 39px;
        flex: 0 0 39px;
        display: grid;
        place-items: center;
        border-radius: 11px;
        background: #f0edff;
        font-size: 18px;
    }

    .noti-summary-card strong {
        display: block;
        font-size: 19px;
        font-weight: 850;
        line-height: 1.15;
    }

    .noti-summary-card small {
        display: block;
        margin-top: 4px;
        color: var(--noti-muted);
        font-size: 10px;
    }

    .noti-panel {
        overflow: hidden;
        border: 1px solid var(--noti-border);
        border-radius: 15px;
        background: #fff;
        box-shadow: 0 4px 16px rgba(35, 31, 90, .04);
    }

    .noti-panel-head {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        padding: 15px 17px;
        border-bottom: 1px solid #f0f0f6;
    }

    .noti-panel-head h2 {
        margin: 0;
        font-size: 14px;
        font-weight: 800;
    }

    .noti-tabs {
        display: flex;
        flex-wrap: wrap;
        gap: 5px;
    }

    .noti-tab {
        padding: 7px 11px;
        border-radius: 8px;
        color: #777c91;
        font-size: 10px;
        font-weight: 700;
    }

    .noti-tab:hover {
        background: #f5f4ff;
        color: #5141d3;
    }

    .noti-tab.active {
        background: #eeecff;
        color: #4b39d6;
    }

    .noti-list {
        padding: 0;
    }

    .noti-item {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        padding: 16px 17px;
        border-bottom: 1px solid #f1f1f7;
        transition: background .16s;
    }

    .noti-item:last-child {
        border-bottom: 0;
    }

    .noti-item:hover {
        background: #fbfaff;
    }

    .noti-item.unread {
        background: #fbfaff;
    }

    .noti-item.unread:hover {
        background: #f6f4ff;
    }

    .noti-icon {
        width: 42px;
        height: 42px;
        flex: 0 0 42px;
        display: grid;
        place-items: center;
        border-radius: 12px;
        background: #f0edff;
        font-size: 18px;
    }

    .noti-icon.green {
        background: #e9f8f0;
    }

    .noti-icon.blue {
        background: #eaf2ff;
    }

    .noti-icon.purple {
        background: #f1eaff;
    }

    .noti-item-main {
        flex: 1;
        min-width: 0;
    }

    .noti-item-top {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 7px;
        margin-bottom: 5px;
    }

    .noti-item-title {
        color: var(--noti-ink);
        font-size: 12px;
        font-weight: 800;
        line-height: 1.45;
    }

    .noti-kind {
        padding: 4px 7px;
        border-radius: 20px;
        background: #f0efff;
        color: #6154cf;
        font-size: 9px;
        font-weight: 700;
    }

    .noti-kind.green {
        background: #e9f8f0;
        color: #18804d;
    }

    .noti-kind.blue {
        background: #eaf2ff;
        color: #3266bf;
    }

    .noti-kind.purple {
        background: #f1eaff;
        color: #7041c5;
    }

    .noti-unread-dot {
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: #5a43e8;
    }

    .noti-item-body {
        margin: 0;
        color: #72778b;
        font-size: 11px;
        line-height: 1.65;
        overflow-wrap: anywhere;
    }

    .noti-item-bottom {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 10px;
        margin-top: 9px;
    }

    .noti-time {
        color: #9699a9;
        font-size: 9px;
    }

    .noti-open {
        color: #5141d3;
        font-size: 10px;
        font-weight: 750;
    }

    .noti-open:hover {
        color: #7b35dc;
        text-decoration: underline;
    }

    .noti-read-form {
        margin-left: auto;
    }

    .noti-read-btn {
        padding: 5px 8px;
        border: 1px solid #e9e8f3;
        border-radius: 7px;
        background: #fff;
        color: #777c91;
        font-size: 9px;
        cursor: pointer;
    }

    .noti-read-btn:hover {
        border-color: #c9c3ff;
        color: #5141d3;
    }

    .noti-empty {
        padding: 48px 18px;
        text-align: center;
    }

    .noti-empty-icon {
        width: 58px;
        height: 58px;
        display: grid;
        place-items: center;
        margin: 0 auto 13px;
        border-radius: 18px;
        background: #f1efff;
        font-size: 25px;
    }

    .noti-empty h3 {
        margin: 0 0 6px;
        font-size: 14px;
        font-weight: 800;
    }

    .noti-empty p {
        max-width: 360px;
        margin: 0 auto 15px;
        color: var(--noti-muted);
        font-size: 11px;
        line-height: 1.6;
    }

    .noti-empty a {
        display: inline-flex;
        padding: 9px 13px;
        border-radius: 9px;
        background: var(--noti-primary);
        color: #fff;
        font-size: 10px;
        font-weight: 750;
    }

    .noti-footer-note {
        margin: 13px 2px 0;
        color: #9296a7;
        font-size: 10px;
        line-height: 1.6;
    }

    @media(max-width:680px) {
        .notifications-page {
            padding-top: 12px;
        }

        .noti-hero {
            display: block;
        }

        .noti-mark-all {
            margin-top: 13px;
        }

        .noti-summary {
            gap: 7px;
        }

        .noti-summary-card {
            min-height: 66px;
            padding: 9px;
            gap: 7px;
        }

        .noti-summary-icon {
            width: 31px;
            height: 31px;
            flex-basis: 31px;
            font-size: 15px;
        }

        .noti-summary-card strong {
            font-size: 16px;
        }

        .noti-summary-card small {
            font-size: 9px;
        }

        .noti-panel-head {
            align-items: flex-start;
            flex-direction: column;
        }

        .noti-item {
            padding: 13px 11px;
            gap: 9px;
        }

        .noti-icon {
            width: 35px;
            height: 35px;
            flex-basis: 35px;
            font-size: 16px;
        }
    }
</style>

<div class="notifications-page">
    <div class="noti-breadcrumb">
        <a href="<?= $esc($dashboardUrl) ?>">Không gian làm việc</a>
        <span>›</span>
        <span>Thông báo</span>
    </div>

    <section class="noti-hero">
        <div>
            <div class="noti-eyebrow">✦ CẬP NHẬT TỪ CVSMART</div>
            <h1>Thông báo</h1>
            <p>Xin chào <?= $esc($userName) ?>! Theo dõi các cập nhật tài khoản, thanh toán và cơ hội việc làm mới nhất.</p>
        </div>

        <?php if ($unreadCount > 0): ?>
            <form method="post" action="<?= $esc(url('notifications/read-all')) ?>">
                <?= function_exists('csrf_field') ? csrf_field() : '' ?>
                <button class="noti-mark-all" type="submit">✓ Đánh dấu tất cả đã đọc</button>
            </form>
        <?php endif; ?>
    </section>

    <section class="noti-summary">
        <div class="noti-summary-card">
            <span class="noti-summary-icon">🔔</span>
            <span><strong><?= number_format($totalCount) ?></strong><small>Tổng thông báo</small></span>
        </div>
        <div class="noti-summary-card">
            <span class="noti-summary-icon" style="background:#fff2e8">📩</span>
            <span><strong><?= number_format($unreadCount) ?></strong><small>Chưa đọc</small></span>
        </div>
        <div class="noti-summary-card">
            <span class="noti-summary-icon" style="background:#e9f8f0">✓</span>
            <span><strong><?= number_format(max(0, $totalCount - $unreadCount)) ?></strong><small>Đã đọc</small></span>
        </div>
    </section>

    <section class="noti-panel">
        <div class="noti-panel-head">
            <h2>Hộp thư thông báo</h2>
            <nav class="noti-tabs" aria-label="Lọc thông báo">
                <a class="noti-tab <?= $filter === 'all' ? 'active' : '' ?>" href="<?= $esc(url('notifications')) ?>">Tất cả (<?= $totalCount ?>)</a>
                <a class="noti-tab <?= $filter === 'unread' ? 'active' : '' ?>" href="<?= $esc(url('notifications', ['filter' => 'unread'])) ?>">Chưa đọc (<?= $unreadCount ?>)</a>
                <a class="noti-tab <?= $filter === 'read' ? 'active' : '' ?>" href="<?= $esc(url('notifications', ['filter' => 'read'])) ?>">Đã đọc</a>
            </nav>
        </div>

        <?php if (!$visibleNotifications): ?>
            <div class="noti-empty">
                <div class="noti-empty-icon">🔔</div>
                <h3><?= $filter === 'unread' ? 'Bạn đã xem hết thông báo' : 'Chưa có thông báo nào' ?></h3>
                <p>
                    <?php if ($filter === 'unread'): ?>
                        Hiện tại không còn thông báo chưa đọc. Những cập nhật mới sẽ xuất hiện tại đây.
                    <?php else: ?>
                        Khi có cập nhật tài khoản, thanh toán thành công hoặc công việc phù hợp với hồ sơ, CVSmart sẽ thông báo cho bạn tại đây.
                    <?php endif; ?>
                </p>
                <a href="<?= $esc($filter === 'read' ? url('notifications') : ($roleCode === 'candidate' ? $jobsUrl : $dashboardUrl)) ?>">
                    <?= $roleCode === 'candidate' ? 'Khám phá việc làm' : 'Về trang tổng quan' ?>
                </a>
            </div>
        <?php else: ?>
            <div class="noti-list">
                <?php foreach ($visibleNotifications as $notification): ?>
                    <?php
                    $meta = $detectNotification($notification);
                    [$timeLabel, $fullTime] = $formatTime($notification['created_at'] ?? null);
                    $isRead = !empty($notification['is_read']);
                    $target = $meta['target'];

                    // Nếu backend truyền link nội bộ cụ thể, ưu tiên link đó.
                    $explicitLink = (string) ($notification['link_url'] ?? $notification['url'] ?? $notification['action_url'] ?? '');
                    if ($explicitLink !== '' && str_starts_with($explicitLink, '/') && !str_starts_with($explicitLink, '//')) {
                        $target = $explicitLink;
                    }
                    ?>
                    <article class="noti-item <?= !$isRead ? 'unread' : '' ?>">
                        <span class="noti-icon <?= $esc($meta['tone']) ?>"><?= $esc($meta['icon']) ?></span>
                        <div class="noti-item-main">
                            <div class="noti-item-top">
                                <span class="noti-item-title"><?= $esc($notification['title'] ?? 'Thông báo mới') ?></span>
                                <span class="noti-kind <?= $esc($meta['tone']) ?>"><?= $esc($meta['label']) ?></span>
                                <?php if (!$isRead): ?><span class="noti-unread-dot" title="Chưa đọc"></span><?php endif; ?>
                            </div>
                            <?php if (!empty($notification['body'])): ?>
                                <p class="noti-item-body"><?= nl2br($esc($notification['body'])) ?></p>
                            <?php endif; ?>
                            <div class="noti-item-bottom">
                                <span class="noti-time" title="<?= $esc($fullTime) ?>">◷ <?= $esc($timeLabel) ?></span>
                                <a class="noti-open" href="<?= $esc($target) ?>" data-noti-id="<?= (int) ($notification['id'] ?? 0) ?>" data-unread="<?= $isRead ? '0' : '1' ?>">
                                    <?= $meta['type'] === 'billing' ? 'Xem gói & hóa đơn →' : ($meta['type'] === 'job' ? 'Xem việc làm →' : 'Xem chi tiết →') ?>
                                </a>
                                <?php if (!$isRead): ?>
                                    <form class="noti-read-form" method="post" action="<?= $esc(url('notifications/read')) ?>">
                                        <?= function_exists('csrf_field') ? csrf_field() : '' ?>
                                        <input type="hidden" name="id" value="<?= (int) ($notification['id'] ?? 0) ?>">
                                        <button class="noti-read-btn" type="submit">Đánh dấu đã đọc</button>
                                    </form>
                                <?php endif; ?>
                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </section>

    <p class="noti-footer-note">Thông báo chỉ hiển thị với tài khoản đã đăng nhập. Vui lòng không chia sẻ thông tin đăng nhập hoặc dữ liệu thanh toán của bạn.</p>
</div>

<script>
// Bấm "Xem chi tiết" thì tự đánh dấu thông báo đã đọc (không chặn việc chuyển trang).
document.querySelectorAll('.noti-open[data-unread="1"]').forEach(function (a) {
    a.addEventListener('click', function () {
        if (!navigator.sendBeacon) return;
        var fd = new FormData();
        fd.append('_token', <?= json_encode(csrf_token()) ?>);
        fd.append('id', a.dataset.notiId);
        fd.append('ajax', '1');
        navigator.sendBeacon(<?= json_encode(url('notifications/read')) ?>, fd);
    });
});
</script>
