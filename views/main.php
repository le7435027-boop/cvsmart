<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= $title ?? 'Home' ?></title>

    <!-- Latest compiled and minified CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        body{font-family:'Plus Jakarta Sans',system-ui,sans-serif;background:#f6f5ff;color:#1b1b3a}
        .navbar{background:rgba(255,255,255,.94)!important;border-bottom:1px solid #e8e6f6;box-shadow:0 2px 12px rgba(27,27,58,.04);padding:12px 24px}
        .navbar .navbar-nav{width:100%;max-width:1440px;align-items:center;gap:8px}
        .navbar .nav-link{color:#555573;font-size:14px;font-weight:600;border-radius:10px;padding:9px 13px!important}
        .navbar .nav-link:hover,.navbar .nav-link:focus{background:#eeedfd;color:#3d2fd0}
        .navbar .nav-link.text-uppercase{color:#3d2fd0;font-weight:800;letter-spacing:.02em}
        .dropdown-menu{border:1px solid #e8e6f6;border-radius:12px;box-shadow:0 12px 30px rgba(27,27,58,.1);padding:7px}
        .dropdown-item{border-radius:8px;font-size:13px;padding:9px 12px}
        .container{max-width:1440px}.container>h1{font-weight:800;color:#1b1b3a}
        .alert{border:0;border-radius:12px;font-size:14px}
        @media(max-width:767px){.navbar{padding:8px 12px}.navbar .navbar-nav{align-items:stretch}.navbar .nav-link{padding:8px 10px!important}}
    </style>
    <!-- Latest compiled JavaScript -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</head>

<body>

    <nav class="navbar navbar-expand-xxl navbar-light justify-content-center">
        <ul class="navbar-nav">
            <li class="nav-item">
                <a class="nav-link text-uppercase" href="<?= BASE_URL ?>"><b>Home</b></a>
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
                            <li><hr class="dropdown-divider"></li>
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

</body>

</html>