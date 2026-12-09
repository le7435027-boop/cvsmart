<?php
/**
 * Khung giao diện ứng viên: menu bên trái + vùng nội dung (cùng hệ thiết kế với nhà tuyển dụng).
 * Dùng: require __DIR__ . '/../_partials/layout_start.php';  ...nội dung...  require .../layout_end.php;
 * (view nằm trong thư mục con thì thêm một cấp "../"; xem từng view.)
 * Biến tuỳ chọn trước khi require: $cdTitle (tiêu đề trang), $cdSubtitle (mô tả), $cdActions (HTML nút thao tác góc phải).
 */
require_once __DIR__ . '/helpers.php';

$cdAction = $_GET['action'] ?? '';
$cdNav = [
    ['candidate/dashboard',    'bi-grid-1x2',     'Tổng quan hồ sơ',   ['candidate/dashboard']],
    ['candidate/cvs',          'bi-file-earmark-person', 'CV của tôi', ['candidate/cvs', 'candidate/cvs/show', 'candidate/cvs/create', 'candidate/cvs/edit']],
    ['candidate/applications', 'bi-send-check',   'Việc đã ứng tuyển', ['candidate/applications', 'candidate/apply']],
    ['candidate/saved-jobs',   'bi-bookmark-heart', 'Việc đã lưu',     ['candidate/saved-jobs']],
    ['candidate/cover-letters','bi-envelope-paper', 'Thư xin việc',    ['candidate/cover-letters', 'candidate/cover-letters/create', 'candidate/cover-letters/edit']],
    ['candidate/profile',      'bi-person-gear',  'Hồ sơ cá nhân',     ['candidate/profile']],
];
$cdExplore = [
    ['jobs',      'bi-search',      'Tìm việc làm',    ['jobs', 'jobs/show']],
    ['templates', 'bi-layout-text-window', 'Thư viện mẫu CV', ['templates', 'templates/preview']],
];
$cdUser   = auth() ?? [];
$cdUnread = unread_notifications();
$cdUsage  = cd_cv_usage();
$cdBadge  = $cdUnread > 0
    ? '<span style="position:absolute;top:-6px;right:-6px;min-width:18px;height:18px;padding:0 5px;border-radius:9px;background:#e5484d;color:#fff;font-size:10px;font-weight:700;display:grid;place-items:center">' . ($cdUnread > 99 ? '99+' : $cdUnread) . '</span>'
    : '';
$cdCrumb = '';
foreach ($cdNav as [$act, , $label, $matches]) if (in_array($cdAction, $matches, true)) { $cdCrumb = $label; break; }
if ($cdCrumb === '') foreach ($cdExplore as [, , $label, $matches]) if (in_array($cdAction, $matches, true)) { $cdCrumb = $label; break; }
$cdPageTitle = $cdTitle ?? ($title ?? $cdCrumb);
$cdPct = $cdUsage['limit'] ? min(100, (int) round($cdUsage['count'] / max(1, $cdUsage['limit']) * 100)) : 100;
?>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<?php require __DIR__ . '/styles.php'; ?>

<div class="col-12">
<div class="rc cd">
    <aside class="rc-side">
        <div class="rc-brand">
            <span class="rc-brand-icon"><i class="bi bi-stars"></i></span>
            <span><strong><?= e(APP_NAME) ?></strong><small>Candidate Workspace</small></span>
        </div>
        <div class="rc-nav-label">Danh mục làm việc</div>
        <nav class="rc-nav">
            <?php foreach ($cdNav as [$act, $icon, $label, $matches]): ?>
                <a href="<?= e(url($act)) ?>" class="<?= in_array($cdAction, $matches, true) ? 'is-active' : '' ?>">
                    <i class="bi <?= e($icon) ?>"></i><span><?= e($label) ?></span>
                </a>
            <?php endforeach; ?>
        </nav>
        <div class="rc-nav-label">Khám phá</div>
        <nav class="rc-nav">
            <?php foreach ($cdExplore as [$act, $icon, $label, $matches]): ?>
                <a href="<?= e(url($act)) ?>" class="<?= in_array($cdAction, $matches, true) ? 'is-active' : '' ?>"><i class="bi <?= e($icon) ?>"></i><span><?= e($label) ?></span></a>
            <?php endforeach; ?>
        </nav>

        <div class="cd-usage">
            <div class="t"><span>CV đã tạo</span><span><?= (int) $cdUsage['count'] ?><?= $cdUsage['limit'] ? ' / ' . (int) $cdUsage['limit'] : '' ?></span></div>
            <div class="rc-bar"><i style="width:<?= $cdPct ?>%"></i></div>
            <?php if ($cdUsage['limit']): ?>
                <p>Gói Free tối đa <?= (int) $cdUsage['limit'] ?> CV. Nâng cấp để tạo không giới hạn và mở khoá mẫu cao cấp.</p>
                <a class="btn btn-primary btn-sm w-100" href="<?= e(url('pricing')) ?>"><i class="bi bi-gem"></i> Nâng cấp gói</a>
            <?php else: ?>
                <p><?= e(cd_tier_label($cdUsage['tier'])) ?> — không giới hạn số CV.</p>
                <a class="btn btn-line btn-sm w-100" href="<?= e(url('billing')) ?>">Gói &amp; thanh toán</a>
            <?php endif; ?>
        </div>

        <div class="rc-side-foot">
            <a href="<?= e(url('billing')) ?>"><i class="bi bi-credit-card-2-front"></i> Gói &amp; thanh toán</a>
            <a href="<?= e(url('account')) ?>"><i class="bi bi-shield-lock"></i> Tài khoản &amp; bảo mật</a>
            <a href="<?= e(url('notifications')) ?>"><i class="bi bi-bell"></i> Thông báo<?= $cdUnread > 0 ? ' <b style="color:#e5484d">(' . $cdUnread . ')</b>' : '' ?></a>
            <form method="post" action="<?= e(url('logout')) ?>" style="margin:0">
                <?= csrf_field() ?>
                <button type="submit" class="btn btn-line btn-sm w-100"><i class="bi bi-box-arrow-right"></i> Đăng xuất</button>
            </form>
            <?php if (!empty($cdUser['full_name'])): ?>
                <div class="rc-me"><?= rc_avatar(['full_name' => $cdUser['full_name'], 'avatar_url' => $cdUser['avatar_url'] ?? null], 34) ?>
                    <span><strong><?= e($cdUser['full_name']) ?></strong><small>Ứng viên</small></span></div>
            <?php endif; ?>
        </div>
    </aside>

    <main class="rc-main">
        <div class="rc-topbar">
            <form method="get" action="<?= e(BASE_URL) ?>" class="rc-search" role="search">
                <input type="hidden" name="action" value="jobs">
                <i class="bi bi-search"></i>
                <input type="search" name="q" placeholder="Tìm việc: Java Backend, Marketing, AI Engineer…" aria-label="Tìm việc làm">
            </form>
            <div class="rc-top-right">
                <span class="rc-pill"><i class="bi bi-patch-check"></i>&nbsp;<?= e(cd_tier_label($cdUsage['tier'])) ?></span>
                <a class="rc-iconbtn" style="position:relative" href="<?= e(url('notifications')) ?>" title="Thông báo"><i class="bi bi-bell"></i><?= $cdBadge ?></a>
                <a class="rc-user" href="<?= e(url('candidate/profile')) ?>" title="Hồ sơ cá nhân" style="text-decoration:none;color:inherit"><?= rc_avatar(['full_name' => $cdUser['full_name'] ?? '', 'avatar_url' => $cdUser['avatar_url'] ?? null], 34) ?>
                    <span><strong><?= e($cdUser['full_name'] ?? '') ?></strong><small>Ứng viên</small></span></a>
            </div>
        </div>
        <div class="rc-titlebar">
            <div class="rc-crumb">Không gian ứng viên <i class="bi bi-chevron-right"></i> <b><?= e($cdCrumb) ?></b></div>
            <h1 class="rc-title"><?= e($cdPageTitle) ?></h1>
        </div>
        <?php if (!empty($cdSubtitle) || !empty($cdActions)): ?>
            <div class="rc-head">
                <p class="rc-sub"><?= e($cdSubtitle ?? '') ?></p>
                <?php if (!empty($cdActions)): ?><div class="rc-head-actions"><?= $cdActions /* HTML dựng sẵn trong view, đã e() từng phần */ ?></div><?php endif; ?>
            </div>
        <?php endif; ?>
