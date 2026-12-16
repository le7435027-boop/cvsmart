<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <?php
    // SEO metadata dùng chung cho toàn bộ website; từng trang có thể ghi đè bằng $metaTitle,
    // $metaDescription, $metaKeywords, $metaImage và $metaRobots từ Controller.
    $seoAction = (string) ($_GET['action'] ?? '/');
    $seoName = APP_NAME . ' - Nền tảng tạo CV và tìm việc thông minh';

    $seoPageTitles = [
        '/'                  => 'Tạo CV chuyên nghiệp bằng AI',
        'jobs'               => 'Tìm việc làm phù hợp',
        'jobs/show'          => 'Chi tiết việc làm',
        'templates'           => 'Thư viện mẫu CV chuyên nghiệp',
        'templates/preview'  => 'Xem mẫu CV',
        'companies'           => 'Khám phá công ty tuyển dụng',
        'pricing'              => 'Bảng giá dịch vụ',
        'login'                => 'Đăng nhập tài khoản',
        'register'             => 'Tạo tài khoản mới',
    ];
    $seoDefaultTitle = $seoPageTitles[$seoAction] ?? ($title ?? $seoName);
    if ($seoAction === 'jobs/show' && !empty($job['title'])) {
        $seoDefaultTitle = (string) $job['title'] . ' - Tuyển dụng';
    } elseif ($seoAction === 'templates/preview' && !empty($template['name'])) {
        $seoDefaultTitle = 'Mẫu CV ' . (string) $template['name'];
    }

    $seoTitle = trim((string) ($metaTitle ?? $seoDefaultTitle));
    if ($seoTitle === '') $seoTitle = $seoName;
    if (stripos($seoTitle, APP_NAME) === false) $seoTitle .= ' | ' . APP_NAME;

    $seoDescriptions = [
        '/' => 'CVSmart AI giúp bạn tạo CV chuyên nghiệp, tối ưu nội dung hồ sơ, khám phá mẫu CV hiện đại và tìm kiếm cơ hội việc làm phù hợp.',
        'jobs' => 'Khám phá hàng nghìn cơ hội việc làm, lọc theo ngành nghề, địa điểm, cấp bậc và mức lương tại CVSmart.',
        'jobs/show' => 'Xem thông tin tuyển dụng, mô tả công việc, yêu cầu ứng viên và cơ hội ứng tuyển tại CVSmart.',
        'templates' => 'Khám phá thư viện mẫu CV chuyên nghiệp, hiện đại, phù hợp nhiều ngành nghề và tối ưu cho hệ thống ATS.',
        'templates/preview' => 'Xem trước mẫu CV chuyên nghiệp và lựa chọn thiết kế phù hợp với mục tiêu nghề nghiệp của bạn.',
        'companies' => 'Tìm hiểu doanh nghiệp đang tuyển dụng và khám phá cơ hội nghề nghiệp phù hợp.',
        'pricing' => 'Tham khảo các gói dịch vụ CVSmart, lựa chọn giải pháp phù hợp để phát triển hồ sơ và sự nghiệp.',
        'login' => 'Đăng nhập CVSmart để quản lý hồ sơ, CV, đơn ứng tuyển và các cơ hội nghề nghiệp.',
        'register' => 'Tạo tài khoản CVSmart miễn phí để xây dựng CV, khám phá việc làm và phát triển sự nghiệp.',
    ];
    $seoDefaultDescription = $seoDescriptions[$seoAction] ?? 'CVSmart là nền tảng hỗ trợ tạo CV chuyên nghiệp, tối ưu hồ sơ ứng tuyển và kết nối ứng viên với cơ hội việc làm.';
    if ($seoAction === 'jobs/show' && !empty($job['title'])) {
        $seoDefaultDescription = 'Tìm hiểu vị trí ' . (string) $job['title'] . ', yêu cầu công việc và thông tin ứng tuyển tại CVSmart.';
    }
    $seoDescription = trim((string) ($metaDescription ?? $seoDefaultDescription));
    $seoDescription = mb_substr($seoDescription, 0, 160, 'UTF-8');

    $seoKeywords = (string) ($metaKeywords ?? 'CVSmart, tạo CV online, tạo CV bằng AI, mẫu CV chuyên nghiệp, tìm việc làm, tuyển dụng, hồ sơ xin việc');
    $seoRobots = (string) ($metaRobots ?? (in_array($seoAction, ['/', 'jobs', 'jobs/show', 'templates', 'templates/preview', 'companies', 'pricing'], true) ? 'index, follow, max-image-preview:large' : 'noindex, nofollow'));
    $seoCanonical = $canonicalUrl ?? ($seoAction === '/'
        ? BASE_URL
        : BASE_URL . '?action=' . rawurlencode($seoAction));
    if ($seoAction === 'jobs/show' && isset($_GET['id'])) {
        $seoCanonical = BASE_URL . '?action=jobs%2Fshow&amp;id=' . rawurlencode((string) $_GET['id']);
    } elseif ($seoAction === 'templates/preview' && isset($_GET['id'])) {
        $seoCanonical = BASE_URL . '?action=templates%2Fpreview&amp;id=' . rawurlencode((string) $_GET['id']);
    }
    $seoShareImage = (string) ($metaImage ?? (BASE_URL . 'assets/images/og-cover.png'));
    $seoSiteName = APP_NAME;
    $seoLocale = 'vi_VN';
    ?>

    <title><?= e($seoTitle) ?></title>
    <meta name="description" content="<?= e($seoDescription) ?>">
    <meta name="keywords" content="<?= e($seoKeywords) ?>">
    <meta name="author" content="<?= e(APP_NAME) ?>">
    <meta name="application-name" content="<?= e(APP_NAME) ?>">
    <meta name="theme-color" content="#4434e5">
    <meta name="robots" content="<?= e($seoRobots) ?>">
    <meta name="googlebot" content="<?= e($seoRobots) ?>">
    <link rel="canonical" href="<?= e(html_entity_decode($seoCanonical, ENT_QUOTES, 'UTF-8')) ?>">

    <!-- Favicon và biểu tượng thiết bị -->
    <link rel="icon" type="image/svg+xml" href="<?= e(BASE_URL) ?>assets/images/favicon.svg">
    <link rel="icon" type="image/png" sizes="32x32" href="<?= e(BASE_URL) ?>assets/images/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="<?= e(BASE_URL) ?>assets/images/favicon-16x16.png">
    <link rel="apple-touch-icon" sizes="180x180" href="<?= e(BASE_URL) ?>assets/images/apple-touch-icon.png">
    <link rel="manifest" href="<?= e(BASE_URL) ?>assets/site.webmanifest">

    <!-- Open Graph: hiển thị đẹp khi chia sẻ website lên Facebook, Zalo... -->
    <meta property="og:locale" content="<?= e($seoLocale) ?>">
    <meta property="og:type" content="<?= $seoAction === 'jobs/show' ? 'article' : 'website' ?>">
    <meta property="og:site_name" content="<?= e($seoSiteName) ?>">
    <meta property="og:title" content="<?= e($seoTitle) ?>">
    <meta property="og:description" content="<?= e($seoDescription) ?>">
    <meta property="og:url" content="<?= e(html_entity_decode($seoCanonical, ENT_QUOTES, 'UTF-8')) ?>">
    <meta property="og:image" content="<?= e($seoShareImage) ?>">
    <meta property="og:image:type" content="image/png">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:image:alt" content="<?= e($seoTitle) ?>">
    <meta name="twitter:image" content="<?= e($seoShareImage) ?>">

    <!-- Twitter / X Card -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?= e($seoTitle) ?>">
    <meta name="twitter:description" content="<?= e($seoDescription) ?>">

    <!-- Kết nối sớm tới CDN sử dụng trong giao diện -->
    <link rel="preconnect" href="https://cdn.jsdelivr.net" crossorigin>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <?php if ($seoAction === '/'): ?>
        <script type="application/ld+json">
            <?= json_encode([
                '@context' => 'https://schema.org',
                '@type' => 'WebSite',
                'name' => APP_NAME,
                'url' => BASE_URL,
                'inLanguage' => 'vi-VN',
                'description' => $seoDescription,
            ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>
        </script>
    <?php endif; ?>

    <style>
        body {
            font-family: 'Plus Jakarta Sans', system-ui, sans-serif;
            background: #f6f5ff;
            color: #1b1b3a
        }

        .navbar {
            background: rgba(255, 255, 255, .94) !important;
            border-bottom: 1px solid #e8e6f6;
            box-shadow: 0 2px 12px rgba(27, 27, 58, .04);
            padding: 12px 24px
        }

        .navbar .navbar-nav {
            width: 100%;
            max-width: 1440px;
            align-items: center;
            gap: 8px
        }

        .navbar .nav-link {
            color: #555573;
            font-size: 14px;
            font-weight: 600;
            border-radius: 10px;
            padding: 9px 13px !important
        }

        .navbar .nav-link:hover,
        .navbar .nav-link:focus {
            background: #eeedfd;
            color: #3d2fd0
        }

        .navbar .nav-link.text-uppercase {
            color: #3d2fd0;
            font-weight: 800;
            letter-spacing: .02em
        }

        .dropdown-menu {
            border: 1px solid #e8e6f6;
            border-radius: 12px;
            box-shadow: 0 12px 30px rgba(27, 27, 58, .1);
            padding: 7px
        }

        .dropdown-item {
            border-radius: 8px;
            font-size: 13px;
            padding: 9px 12px
        }

        .container {
            max-width: 1440px
        }

        .container>h1 {
            font-weight: 800;
            color: #1b1b3a
        }

        .alert {
            border: 0;
            border-radius: 12px;
            font-size: 14px
        }

        @media(max-width:767px) {
            .navbar {
                padding: 8px 12px
            }

            .navbar .navbar-nav {
                align-items: stretch
            }

            .navbar .nav-link {
                padding: 8px 10px !important
            }
        }
    </style>
</head>

<body class="<?= auth() ? 'is-authenticated' : 'is-guest' ?>">

    <nav class="navbar navbar-expand-xxl navbar-light justify-content-center">
        <ul class="navbar-nav">
            <li class="nav-item">
                <a class="nav-link text-uppercase" href="<?= BASE_URL ?>">Home</a>
            </li>
            <?php if (auth()): $unread = unread_notifications(); ?>
                <li class="nav-item">
                    <a class="nav-link" href="<?= e(url('notifications')) ?>">
                        🔔 Thông báo
                        <?php if ($unread > 0): ?>
                            <span class="badge rounded-pill text-bg-danger"><?= $unread > 99 ? '99+' : $unread ?></span>
                        <?php endif; ?>
                    </a>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <?= e(auth()['full_name'] ?? 'Tài khoản') ?>
                    </a>
                    <ul class="dropdown-menu">
                        <?php if (in_array(auth()['role_code'] ?? '', ['candidate', 'recruiter'], true)): ?>
                            <li><a class="dropdown-item" href="<?= e(url('account')) ?>">Tài khoản của tôi</a></li>
                            <li>
                                <hr class="dropdown-divider">
                            </li>
                        <?php endif; ?>
                        <li>
                            <form method="post" action="<?= e(url('logout')) ?>">
                                <?= csrf_field() ?>
                                <button type="submit" class="dropdown-item">Đăng xuất</button>
                            </form>
                        </li>
                    </ul>
                </li>
            <?php endif; ?>
        </ul>
    </nav>

    <div class="container">
        <h1 class="mt-3 mb-3"><?= e($title ?? 'Home') ?></h1>

        <?php foreach (['success' => 'success', 'error' => 'danger'] as $key => $class): ?>
            <?php if ($msg = flash($key)): ?>
                <div class="alert alert-<?= $class ?>"><?= e($msg) ?></div>
            <?php endif; ?>
        <?php endforeach; ?>

        <div class="row">
            <?php
            if (isset($view)) {
                require_once PATH_VIEW . $view . '.php';
            }
            ?>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" defer></script>
</body>

</html>