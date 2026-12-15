<?php

require_once './configs/env.php';
require_once './configs/helper.php';

ini_set('session.gc_maxlifetime', (string) (REMEMBER_DAYS * 86400));
session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
session_start();

// Không tích "Ghi nhớ đăng nhập": hết phiên sau IDLE_TIMEOUT giây không hoạt động
if (isset($_SESSION['user']) && empty($_SESSION['remember'])
    && time() - ($_SESSION['last_active'] ?? 0) > IDLE_TIMEOUT) {
    unset($_SESSION['user']);
}
$_SESSION['last_active'] = time();

// Lỗi không bắt được: ghi log, chỉ hiện chi tiết khi APP_DEBUG = true
set_exception_handler(function (Throwable $e) {
    error_log((string) $e);
    http_response_code(500);
    echo APP_DEBUG
        ? '<pre>' . e(get_class($e) . ': ' . $e->getMessage() . "\n" . $e->getTraceAsString()) . '</pre>'
        : 'Đã xảy ra lỗi hệ thống. Vui lòng thử lại sau.';
});

// Autoload: quét đệ quy models/ và controllers/ (kể cả controllers/admin, client...).
// Tên file = tên class, nên mỗi class phải có tên duy nhất.
spl_autoload_register(function ($class) {
    static $map = null;

    if ($map === null) {
        $map = [];
        foreach ([PATH_MODEL, PATH_CONTROLLER] as $dir) {
            $it = new RecursiveIteratorIterator(
                new RecursiveDirectoryIterator($dir, FilesystemIterator::SKIP_DOTS)
            );
            foreach ($it as $file) {
                if ($file->getExtension() === 'php') {
                    $map[$file->getBasename('.php')] = $file->getPathname();
                }
            }
        }
    }

    if (isset($map[$class])) {
        require_once $map[$class];
    }
});

// Điều hướng
require_once './routes/index.php';
