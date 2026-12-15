<?php

class AuthController extends Controller
{
    /** Trang chủ theo vai trò sau khi đăng nhập. */
    public static function homeFor(string $role): string
    {
        return match ($role) {
            'admin'     => 'admin/dashboard',
            'recruiter' => 'recruiter/dashboard',
            default     => 'candidate/dashboard',
        };
    }

    // GET: hiển thị form | POST: xử lý đăng nhập
    public function login()
    {
        if ($this->isPost()) {
            $this->attemptLogin();
            return;
        }
        if (auth()) {
            $this->redirect(self::homeFor(auth()['role_code']));
        }
        $this->render('client/auth/login', [], 'Đăng nhập');
    }

    private function attemptLogin(): void
    {
        $email    = strtolower((string) $this->input('email', ''));
        $password = (string) ($_POST['password'] ?? '');

        $errors = $this->validate(
            ['email' => $email, 'password' => $password],
            ['email' => 'required|email', 'password' => 'required'],
            ['email' => 'Email', 'password' => 'Mật khẩu']
        );
        if ($errors) {
            unset($_POST['password']);
            $this->failValidation($errors, 'login');
        }

        $userModel = new User();
        $user      = $userModel->findByEmail($email);

        if (!$user || !User::verifyPassword($password, $user['password'])) {
            unset($_POST['password']);
            $_SESSION['_old'] = $_POST;
            flash('error', 'Email hoặc mật khẩu không đúng.');
            $this->redirect('login');
        }
        if ($user['status'] === 'locked') {
            flash('error', 'Tài khoản của bạn đã bị khoá. Vui lòng liên hệ quản trị viên.');
            $this->redirect('login');
        }

        session_regenerate_id(true);
        $_SESSION['remember']    = !empty($_POST['remember']);
        $_SESSION['last_active'] = time();
        if ($_SESSION['remember']) {   // tích "Ghi nhớ": cookie phiên sống 30 ngày
            setcookie(session_name(), session_id(), [
                'expires' => time() + REMEMBER_DAYS * 86400, 'path' => '/',
                'httponly' => true, 'samesite' => 'Lax',
            ]);
        }
        $_SESSION['user'] = [
            'id'         => (int) $user['id'],
            'user_code'  => $user['user_code'],
            'full_name'  => $user['full_name'],
            'email'      => $user['email'],
            'avatar_url' => $user['avatar_url'],
            'role_code'  => $user['role_code'],
            'role_name'  => $user['role_name'],
            'status'     => $user['status'],
        ];
        $userModel->touchLogin((int) $user['id']);

        // Quay lại trang đang xem dở (chỉ chấp nhận đường dẫn nội bộ)
        $intended = $_SESSION['_intended'] ?? null;
        unset($_SESSION['_intended']);
        if ($intended && str_starts_with($intended, '/') && !str_starts_with($intended, '//')) {
            header('Location: ' . $intended);
            exit;
        }
        $this->redirect(self::homeFor($user['role_code']));
    }

    // GET: form (?role=recruiter để đăng ký nhà tuyển dụng) | POST: tạo tài khoản
    public function register()
    {
        if ($this->isPost()) {
            $this->createAccount();
            return;
        }
        if (auth()) {
            $this->redirect(self::homeFor(auth()['role_code']));
        }

        // Giữ lại trang đích nội bộ (ví dụ mẫu CV vừa chọn) qua bước đăng ký/đăng nhập.
        $next = (string) $this->input('next', '');
        if ($next !== '') {
            $parts = parse_url($next);
            $basePath = rtrim((string) parse_url(BASE_URL, PHP_URL_PATH), '/');
            $path = (string) ($parts['path'] ?? '');
            $sameHost = isset($parts['host']) && strcasecmp((string)$parts['host'], (string)($_SERVER['HTTP_HOST'] ?? '')) === 0;
            $insideApp = $path !== '' && ($basePath === '' || str_starts_with($path, $basePath . '/'));
            if ($sameHost && $insideApp) {
                $_SESSION['_intended'] = $path . (!empty($parts['query']) ? '?' . $parts['query'] : '');
            }
        }

        $role = $this->input('role') === 'recruiter' ? 'recruiter' : 'candidate';
        $this->render('client/auth/register', ['role' => $role], 'Đăng ký');
    }

    private function createAccount(): void
    {
        $role = $this->input('role') === 'recruiter' ? 'recruiter' : 'candidate';
        $data = [
            'role'         => $role,
            'full_name'    => (string) $this->input('full_name', ''),
            'email'        => strtolower((string) $this->input('email', '')),
            'phone'        => (string) $this->input('phone', ''),
            'password'     => (string) ($_POST['password'] ?? ''),
            'marketing_opt_in' => !empty($_POST['marketing_opt_in']),
            'company_name' => (string) $this->input('company_name', ''),
            'tax_code'     => (string) $this->input('tax_code', ''),
            'website'      => (string) $this->input('website', ''),
            'industry'     => (string) $this->input('industry', ''),
            'job_title'    => (string) $this->input('job_title', ''),
        ];

        $rules = [
            'full_name' => 'required|max:255',
            'email'     => 'required|email|max:100',
            'phone'     => 'max:20',
            'password'  => 'required|min:8|max:72',
        ];
        if ($role === 'recruiter') {
            $rules += ['company_name' => 'required|max:255', 'tax_code' => 'required|max:100',
                       'website' => 'max:255', 'industry' => 'max:255', 'job_title' => 'max:255'];
        }
        $errors = $this->validate($data, $rules, [
            'full_name' => 'Họ tên', 'email' => 'Email', 'phone' => 'Số điện thoại', 'password' => 'Mật khẩu',
            'company_name' => 'Tên công ty', 'tax_code' => 'Mã số thuế', 'website' => 'Website',
            'industry' => 'Ngành', 'job_title' => 'Chức danh',
        ]);

        if (!isset($errors['email']) && (new User())->emailExists($data['email'])) {
            $errors['email'] = 'Email này đã được đăng ký.';
        }
        if (!isset($errors['password'])) {
            $password = $data['password'];
            if (!preg_match('/[a-z]/', $password) || !preg_match('/[A-Z]/', $password)
                || !preg_match('/[0-9]/', $password) || !preg_match('/[^A-Za-z0-9]/', $password)) {
                $errors['password'] = 'Mật khẩu cần có chữ hoa, chữ thường, chữ số và ký tự đặc biệt.';
            }
        }
        if ($data['password'] !== (string) ($_POST['password_confirmation'] ?? '')) {
            $errors['password_confirmation'] = 'Mật khẩu nhập lại không khớp.';
        }
        if (empty($_POST['terms_accepted'])) {
            $errors['terms_accepted'] = 'Bạn cần đồng ý với điều khoản và chính sách quyền riêng tư.';
        }
        if ($errors) {
            unset($_POST['password'], $_POST['password_confirmation']);
            $this->failValidation($errors, 'register', ['role' => $role]);
        }

        try {
            (new User())->register($data);
        } catch (Throwable $e) {
            flash('error', 'Không thể tạo tài khoản: ' . $e->getMessage());
            unset($_POST['password'], $_POST['password_confirmation']);
            $_SESSION['_old'] = $_POST;
            $this->redirect('register', ['role' => $role]);
        }

        flash('success', $role === 'recruiter'
            ? 'Đăng ký thành công. Tài khoản nhà tuyển dụng sẽ được kích hoạt sau khi quản trị viên duyệt giấy phép kinh doanh.'
            : 'Đăng ký thành công. Hãy đăng nhập để bắt đầu tạo CV.');
        $this->redirect('login');
    }

    // POST
    public function logout()
    {
        $_SESSION = [];
        session_destroy();
        session_start();
        flash('success', 'Bạn đã đăng xuất.');
        $this->redirect('login');
    }
}
