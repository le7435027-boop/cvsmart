<?php
/**
 * Khung giao diện nhà tuyển dụng: menu bên trái + vùng nội dung.
 * Dùng: require __DIR__ . '/../_partials/layout_start.php';  ...nội dung...  require .../layout_end.php;
 * Biến tuỳ chọn trước khi require: $rcSubtitle (mô tả dưới tiêu đề), $rcActions (HTML nút thao tác góc phải).
 */
require_once __DIR__ . '/helpers.php';

$rcAction = $_GET['action'] ?? '';
$rcNav = [
    ['recruiter/dashboard',        'bi-grid-1x2',        'Tổng quan',          ['recruiter/dashboard']],
    ['recruiter/jobs',             'bi-briefcase',       'Tin tuyển dụng',     ['recruiter/jobs', 'recruiter/pipeline', 'recruiter/applications/show']],
    ['recruiter/applications',     'bi-inboxes',         'Hồ sơ ứng tuyển',    ['recruiter/applications']],
    ['recruiter/jobs/create',      'bi-plus-square',     'Đăng tin mới',       ['recruiter/jobs/create', 'recruiter/jobs/edit']],
    ['recruiter/candidates',       'bi-search',          'Tìm ứng viên',       ['recruiter/candidates', 'recruiter/candidates/show']],
    ['recruiter/candidates/saved', 'bi-bookmark-heart',  'Ứng viên đã lưu',    ['recruiter/candidates/saved']],
];
$rcUser = auth() ?? [];
$rcUnread = unread_notifications();
$rcBadge = $rcUnread > 0
    ? '<span style="position:absolute;top:-6px;right:-6px;min-width:18px;height:18px;padding:0 5px;border-radius:9px;background:#e5484d;color:#fff;font-size:10px;font-weight:700;display:grid;place-items:center">' . ($rcUnread > 99 ? '99+' : $rcUnread) . '</span>'
    : '';
$rcCrumb = '';
foreach ($rcNav as [$act, , $label, $matches]) if (in_array($rcAction, $matches, true)) { $rcCrumb = $label; break; }
$rcPageTitle = $rcTitle ?? ($title ?? $rcCrumb);
?>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<?php require __DIR__ . '/styles.php'; ?>

<div class="col-12">
<div class="rc">
    <aside class="rc-side">
        <div class="rc-brand">
            <span class="rc-brand-icon"><i class="bi bi-stars"></i></span>
            <span><strong><?= e(APP_NAME) ?></strong><small>Recruiter Workspace</small></span>
        </div>
        <div class="rc-nav-label">Tuyển dụng</div>
        <nav class="rc-nav">
            <?php foreach ($rcNav as [$act, $icon, $label, $matches]): ?>
                <a href="<?= e(url($act)) ?>" class="<?= in_array($rcAction, $matches, true) ? 'is-active' : '' ?>">
                    <i class="bi <?= e($icon) ?>"></i><span><?= e($label) ?></span>
                </a>
            <?php endforeach; ?>
        </nav>
        <div class="rc-plan">
            <div class="t"><i class="bi bi-gem"></i> Gói Doanh nghiệp</div>
            <p>Mở rộng quyền truy cập kho ứng viên và công cụ tuyển dụng.</p>
            <a class="btn btn-primary btn-sm w-100" href="<?= e(url('pricing')) ?>">Xem các gói</a>
        </div>
        <div class="rc-side-foot">
            <a href="<?= e(url('billing')) ?>"><i class="bi bi-credit-card-2-front"></i> Gói &amp; thanh toán</a>
            <a href="<?= e(url('account')) ?>"><i class="bi bi-person-gear"></i> Tài khoản của tôi</a>
            <a href="<?= e(url('notifications')) ?>"><i class="bi bi-bell"></i> Thông báo<?= $rcUnread > 0 ? ' <b style="color:#e5484d">(' . $rcUnread . ')</b>' : '' ?></a>
            <form method="post" action="<?= e(url('logout')) ?>" style="margin:0">
                <?= csrf_field() ?>
                <button type="submit" class="btn btn-line btn-sm w-100"><i class="bi bi-box-arrow-right"></i> Đăng xuất</button>
            </form>
            <?php if (!empty($rcUser['full_name'])): ?>
                <div class="rc-me"><?= rc_avatar(['full_name' => $rcUser['full_name'], 'avatar_url' => $rcUser['avatar_url'] ?? null], 34) ?>
                    <span><strong><?= e($rcUser['full_name']) ?></strong><small>Nhà tuyển dụng</small></span></div>
            <?php endif; ?>
        </div>
    </aside>

    <main class="rc-main">
        <div class="rc-topbar">
            <form method="get" action="<?= e(BASE_URL) ?>" class="rc-search" role="search">
                <input type="hidden" name="action" value="recruiter/candidates">
                <i class="bi bi-search"></i>
                <input type="search" name="q" placeholder="Tìm ứng viên Java, AI Engineer, Marketing…" aria-label="Tìm ứng viên">
            </form>
            <div class="rc-top-right">
                <span class="rc-pill"><i class="bi bi-dot"></i> Talent Suite</span>
                <a class="rc-iconbtn" style="position:relative" href="<?= e(url('notifications')) ?>" title="Thông báo"><i class="bi bi-bell"></i><?= $rcBadge ?></a>
                <a class="rc-user" href="<?= e(url('account')) ?>" title="Tài khoản của tôi" style="text-decoration:none;color:inherit"><?= rc_avatar(['full_name' => $rcUser['full_name'] ?? '', 'avatar_url' => $rcUser['avatar_url'] ?? null], 34) ?>
                    <span><strong><?= e($rcUser['full_name'] ?? '') ?></strong><small>Nhà tuyển dụng</small></span></a>
            </div>
        </div>
        <div class="rc-titlebar">
            <div class="rc-crumb">Tuyển dụng thông minh <i class="bi bi-chevron-right"></i> <b><?= e($rcCrumb) ?></b></div>
            <h1 class="rc-title"><?= e($rcPageTitle) ?></h1>
        </div>
        <?php if (!empty($rcSubtitle) || !empty($rcActions)): ?>
            <div class="rc-head">
                <p class="rc-sub"><?= e($rcSubtitle ?? '') ?></p>
                <?php if (!empty($rcActions)): ?><div class="rc-head-actions"><?= $rcActions /* HTML dựng sẵn trong view, đã e() từng phần */ ?></div><?php endif; ?>
            </div>
        <?php endif; ?>
