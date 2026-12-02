<?php

/**
 * Controller nền: render view, redirect, validate, flash message.
 * Mọi controller khác đều extends Controller.
 */
abstract class Controller
{
    // ---------- Hiển thị ----------
    /**
     * Render $view (vd 'client/home') bên trong layout views/main.php.
     * Nếu file view chưa tồn tại, hiển thị khung "view chưa tạo" kèm dữ liệu
     * để bạn dựng view sau mà vẫn chạy thử được controller.
     */
    protected function render(string $view, array $data = [], ?string $title = null): void
    {
        extract($data, EXTR_SKIP);
        $title    = $title ?? ($data['title'] ?? APP_NAME);
        $viewData = $data;

        if (!is_file(PATH_VIEW . $view . '.php')) {
            $missingView = $view;
            $view        = '_placeholder';
        }

        require_once PATH_VIEW_MAIN;

        // Lỗi/old input chỉ hiển thị một lần
        unset($_SESSION['_errors'], $_SESSION['_old']);
    }

    protected function json($data, int $status = 200): void
    {
        http_response_code($status);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($data, JSON_UNESCAPED_UNICODE);
        exit;
    }

    protected function redirect(string $action = '', array $params = []): void
    {
        redirect($action, $params);
    }

    protected function back(string $fallback = ''): void
    {
        $ref = $_SERVER['HTTP_REFERER'] ?? null;
        if ($ref) {
            header('Location: ' . $ref);
            exit;
        }
        redirect($fallback);
    }

    protected function notFound(string $message = 'Không tìm thấy trang.'): void
    {
        http_response_code(404);
        $this->render('errors/404', ['message' => $message], '404');
        exit;
    }

    protected function forbidden(string $message = 'Bạn không có quyền truy cập.'): void
    {
        http_response_code(403);
        $this->render('errors/403', ['message' => $message], '403');
        exit;
    }

    // ---------- Request ----------
    protected function isPost(): bool
    {
        return $_SERVER['REQUEST_METHOD'] === 'POST';
    }

    protected function input(string $key, $default = null)
    {
        $v = $_POST[$key] ?? $_GET[$key] ?? $default;
        return is_string($v) ? trim($v) : $v;
    }

    protected function intInput(string $key, int $default = 0): int
    {
        return (int) ($this->input($key, $default));
    }

    protected function user(): ?array
    {
        return auth();
    }

    protected function userId(): int
    {
        return (int) (auth()['id'] ?? 0);
    }

    protected function page(): int
    {
        return max(1, (int) ($_GET['page'] ?? 1));
    }

    // ---------- Validate ----------
    /**
     * Rules dạng chuỗi: 'required|email|max:100|min:6|numeric|int|date|in:a,b,c'
     * Trả về mảng lỗi [field => message]; rỗng nghĩa là hợp lệ.
     */
    protected function validate(array $data, array $rules, array $labels = []): array
    {
        $errors = [];

        foreach ($rules as $field => $ruleString) {
            $value = $data[$field] ?? null;
            $value = is_string($value) ? trim($value) : $value;
            $label = $labels[$field] ?? $field;
            $empty = $value === null || $value === '' || $value === [];

            foreach (explode('|', $ruleString) as $rule) {
                [$name, $arg] = array_pad(explode(':', $rule, 2), 2, null);

                if ($name === 'required') {
                    if ($empty) { $errors[$field] = "$label không được để trống."; break; }
                    continue;
                }
                if ($empty) continue;   // các rule còn lại chỉ áp dụng khi có giá trị

                $msg = match ($name) {
                    'email'   => filter_var($value, FILTER_VALIDATE_EMAIL) ? null : "$label không đúng định dạng email.",
                    'max'     => mb_strlen((string) $value) > (int) $arg ? "$label tối đa $arg ký tự." : null,
                    'min'     => mb_strlen((string) $value) < (int) $arg ? "$label tối thiểu $arg ký tự." : null,
                    'numeric' => is_numeric($value) ? null : "$label phải là số.",
                    'int'     => filter_var($value, FILTER_VALIDATE_INT) !== false ? null : "$label phải là số nguyên.",
                    'date'    => (bool) strtotime((string) $value) ? null : "$label không phải ngày hợp lệ.",
                    'in'      => in_array((string) $value, explode(',', (string) $arg), true) ? null : "$label không hợp lệ.",
                    default   => null,
                };
                if ($msg) { $errors[$field] = $msg; break; }
            }
        }

        return $errors;
    }

    /** Lưu lỗi + dữ liệu cũ vào session rồi quay lại form. */
    protected function failValidation(array $errors, string $redirectAction, array $params = []): void
    {
        $_SESSION['_errors'] = $errors;
        $_SESSION['_old']    = $_POST;
        redirect($redirectAction, $params);
    }
}
