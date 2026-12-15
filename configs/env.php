<?php


define('APP_NAME',          'CVSmart');

define('APP_DEBUG',         false);

define('REMEMBER_DAYS',      30);     // số ngày giữ đăng nhập khi tích "Ghi nhớ"
define('IDLE_TIMEOUT',       300);    // giây không hoạt động thì tự đăng xuất (khi không tích)   

// Tự nhận diện URL gốc: chạy được cả Laragon trong thư mục con và PHP built-in server.
$cvsmartScheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
$cvsmartHost = $_SERVER['HTTP_HOST'] ?? 'localhost';
$cvsmartScriptDir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/'));
$cvsmartBasePath = rtrim($cvsmartScriptDir, '/');
if ($cvsmartBasePath === '.' || $cvsmartBasePath === '/') {
    $cvsmartBasePath = '';
}
define('BASE_URL', $cvsmartScheme . '://' . $cvsmartHost . $cvsmartBasePath . '/');

define('PATH_ROOT',         __DIR__ . '/../');

define('PATH_VIEW',         PATH_ROOT . 'views/');

define('PATH_VIEW_MAIN',    PATH_ROOT . 'views/main.php');

define('BASE_ASSETS_UPLOADS',   BASE_URL . 'assets/uploads/');

define('PATH_ASSETS_UPLOADS',   PATH_ROOT . 'assets/uploads/');

define('PATH_CONTROLLER',       PATH_ROOT . 'controllers/');

define('PATH_MODEL',            PATH_ROOT . 'models/');

define('DB_HOST',     'sql304.infinityfree.com');
define('DB_PORT',     '3306');
define('DB_USERNAME', 'if0_43669795');
define('DB_PASSWORD', 'wheyywx0GX3PFXX');
define('DB_NAME',     'if0_43669795_cvsmart');
define('DB_OPTIONS', [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
]);


define('PASSWORD_ITERATIONS', 100000);     
define('FREE_CV_LIMIT',       3);       
define('PER_PAGE',            10);        
define('UPLOAD_MAX_SIZE',     2 * 1024 * 1024);   
define('UPLOAD_IMAGE_TYPES',  ['image/jpeg', 'image/png', 'image/gif', 'image/webp']);

define('STAGE_NEW',   'new');
define('STAGE_HIRED', 'hired');
