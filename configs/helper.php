<?php

if (!function_exists('debug')) {
    function debug($data)
    {
        echo '<pre>';
        print_r($data);
        die;
    }
}

if (!function_exists('upload_file')) {
    function upload_file($folder, $file)
    {
        $targetFile = $folder . '/' . time() . '-' . $file["name"];

        if (move_uploaded_file($file["tmp_name"], PATH_ASSETS_UPLOADS . $targetFile)) {
            return $targetFile;
        }

        throw new Exception('Upload file không thành công!');
    }
}

if (!function_exists('upload_image')) {
    function upload_image(string $folder, ?array $file): ?string
    {
        if (!$file || ($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
            return null;
        }
        if ($file['error'] !== UPLOAD_ERR_OK) {
            throw new Exception('Upload ảnh không thành công!');
        }
        if ($file['size'] > UPLOAD_MAX_SIZE) {
            throw new Exception('Ảnh tối đa 2MB.');
        }
        $mime = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
        if (!in_array($mime, UPLOAD_IMAGE_TYPES, true)) {
            throw new Exception('Ảnh phải có định dạng jpeg, png, jpg, gif hoặc webp.');
        }
        if (!is_dir(PATH_ASSETS_UPLOADS . $folder)) {
            mkdir(PATH_ASSETS_UPLOADS . $folder, 0775, true);
        }
        $file['name'] = preg_replace('/[^A-Za-z0-9._-]/', '_', $file['name']);
        return upload_file($folder, $file);
    }
}


if (!function_exists('e')) {
    function e($value): string
    {
        return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
    }
}


if (!function_exists('url')) {
    function url(string $action = '', array $params = []): string
    {
        if ($action === '' || $action === '/') {
            return BASE_URL . ($params ? '?' . http_build_query($params) : '');
        }
        return BASE_URL . '?' . http_build_query(['action' => $action] + $params);
    }
}

if (!function_exists('redirect')) {
    function redirect(string $action = '', array $params = []): void
    {
        header('Location: ' . url($action, $params));
        exit;
    }
}


if (!function_exists('flash')) {
    function flash(string $key, $value = null)
    {
        if ($value !== null) {
            $_SESSION['_flash'][$key] = $value;
            return null;
        }
        $v = $_SESSION['_flash'][$key] ?? null;
        unset($_SESSION['_flash'][$key]);
        return $v;
    }
}

if (!function_exists('old')) {
    function old(string $key, $default = '')
    {
        return $_SESSION['_old'][$key] ?? $default;
    }
}

if (!function_exists('errors')) {
    function errors(?string $key = null)
    {
        $all = $_SESSION['_errors'] ?? [];
        return $key === null ? $all : ($all[$key] ?? null);
    }
}


if (!function_exists('auth')) {

    function auth(): ?array
    {
        return $_SESSION['user'] ?? null;
    }
}

if (!function_exists('auth_is')) {
    function auth_is(string ...$roles): bool
    {
        return isset($_SESSION['user']) && in_array($_SESSION['user']['role_code'], $roles, true);
    }
}


if (!function_exists('csrf_token')) {
    function csrf_token(): string
    {
        if (empty($_SESSION['_csrf'])) {
            $_SESSION['_csrf'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['_csrf'];
    }
}


if (!function_exists('csrf_field')) {
    function csrf_field(): string
    {
        return '<input type="hidden" name="_token" value="' . csrf_token() . '">';
    }
}

if (!function_exists('csrf_valid')) {
    function csrf_valid(): bool
    {
        $sent = $_POST['_token'] ?? ($_SERVER['HTTP_X_CSRF_TOKEN'] ?? '');
        return $sent !== '' && hash_equals(csrf_token(), $sent);
    }
}


if (!function_exists('money')) {
    function money($amount): string
    {
        return number_format((float) $amount, 0, ',', '.') . ' ₫';
    }
}



if (!function_exists('salary_range')) {
    function salary_range(array $job): string
    {
        // Lấy dữ liệu an toàn, tránh Undefined array key
        $salaryMin = $job['salary_min'] ?? null;
        $salaryMax = $job['salary_max'] ?? null;

        $negotiable = !empty($job['salary_negotiable']);
        $showSalary = $job['show_salary'] ?? true;

        // Lương thỏa thuận
        if ($negotiable) {
            return 'Thỏa thuận';
        }

        // Không công khai mức lương
        if (!$showSalary) {
            return 'Hấp dẫn';
        }

        // Chuyển về số để kiểm tra
        $salaryMin = is_numeric($salaryMin) ? (float) $salaryMin : 0;
        $salaryMax = is_numeric($salaryMax) ? (float) $salaryMax : 0;

        // Có cả lương tối thiểu và tối đa
        if ($salaryMin > 0 && $salaryMax > 0) {
            return "{$salaryMin} - {$salaryMax} triệu";
        }

        // Chỉ có lương tối đa
        if ($salaryMax > 0) {
            return "Tới {$salaryMax} triệu";
        }

        // Chỉ có lương tối thiểu
        if ($salaryMin > 0) {
            return "Từ {$salaryMin} triệu";
        }

        // Không có dữ liệu lương
        return 'Thỏa thuận';
    }
}


if (!function_exists('unread_notifications')) {
    /** Số thông báo chưa đọc của người dùng đang đăng nhập (dùng cho chuông trên menu). */
    function unread_notifications(): int
    {
        static $cache = null;
        if ($cache !== null) return $cache;
        $uid = (int) (auth()['id'] ?? 0);
        if ($uid <= 0) return $cache = 0;
        try {
            return $cache = (new Notification())->unreadCount($uid);
        } catch (Throwable $e) {
            return $cache = 0;
        }
    }
}
