<?php

/**
 * Khai báo một route: route(Controller::class, 'method', guard, httpMethod)
 *   guard      : null = công khai | 'auth' = đã đăng nhập | 'candidate' | 'recruiter' | 'admin'
 *                (có thể ghép nhiều vai trò: 'recruiter|admin')
 *   httpMethod : null = GET/POST đều được | 'POST' = chỉ nhận POST (hành động thay đổi dữ liệu)
 */
function route(string $controller, string $method, ?string $guard = null, ?string $httpMethod = null): array
{
    return ['controller' => $controller, 'method' => $method, 'guard' => $guard, 'http' => $httpMethod];
}

$routes = array_merge(
    require __DIR__ . '/client.php',      // công khai + dùng chung
    require __DIR__ . '/candidate.php',   // action bắt đầu bằng candidate/
    require __DIR__ . '/recruiter.php',   // action bắt đầu bằng recruiter/
    require __DIR__ . '/admin.php'        // action bắt đầu bằng admin/
);

$action = $_GET['action'] ?? '/';
$def    = $routes[$action] ?? null;

if ($def === null) {
    (new ErrorController)->show404();
    exit;
}

// Chỉ cho phép đúng phương thức HTTP
if ($def['http'] !== null && $_SERVER['REQUEST_METHOD'] !== $def['http']) {
    (new ErrorController)->show405();
    exit;
}

// Mọi request POST đều phải có CSRF token (form dùng <?= csrf_field() ?>)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !csrf_valid()) {
    (new ErrorController)->show419();
    exit;
}

// Phân quyền
if ($def['guard'] !== null) {
    $me = auth();

    if (!$me) {
        $_SESSION['_intended'] = $_SERVER['REQUEST_URI'] ?? null;
        flash('error', 'Vui lòng đăng nhập để tiếp tục.');
        redirect('login');
    }

    // Đồng bộ trạng thái mới nhất: tài khoản bị khoá sẽ bị đăng xuất ngay
    $fresh = (new User())->find($me['id']);
    if (!$fresh || $fresh['status'] === 'locked') {
        $_SESSION = [];
        session_destroy();
        session_start();
        flash('error', 'Tài khoản của bạn đã bị khoá hoặc không còn tồn tại.');
        redirect('login');
    }
    $_SESSION['user']['status'] = $fresh['status'];

    if ($def['guard'] !== 'auth' && !in_array($me['role_code'], explode('|', $def['guard']), true)) {
        (new class extends Controller {
            public function deny() { $this->forbidden(); }
        })->deny();
        exit;
    }
}

(new $def['controller'])->{$def['method']}();
