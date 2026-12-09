<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= $title ?? 'Home' ?></title>

    <!-- Latest compiled and minified CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Latest compiled JavaScript -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</head>

<body>

    <nav class="navbar navbar-expand-xxl bg-light justify-content-center">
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