<?php

class User extends BaseModel
{
    protected $table = 'users';
    protected $fillable = [
        'user_code', 'role_id', 'full_name', 'email', 'phone', 'password_hash', 'avatar_url',
        'plan_id', 'status', 'note', 'marketing_opt_in', 'signup_provider', 'created_at', 'last_login_at',
    ];

    // ---------- Mật khẩu: định dạng pbkdf2_sha256$iterations$salt$hash (khớp dữ liệu mẫu) ----------
    public static function hashPassword(string $password): string
    {
        $salt = bin2hex(random_bytes(8));
        $hash = hash_pbkdf2('sha256', $password, $salt, PASSWORD_ITERATIONS, 64);   // 64 ký tự hex
        return sprintf('pbkdf2_sha256$%d$%s$%s', PASSWORD_ITERATIONS, $salt, $hash);
    }

    public static function verifyPassword(string $password, string $stored): bool
    {
        $parts = explode('$', $stored);
        if (count($parts) !== 4 || $parts[0] !== 'pbkdf2_sha256') {
            return false;
        }
        [, $iterations, $salt, $expected] = $parts;

        // Salt có thể được dùng nguyên chuỗi (kiểu Django) hoặc là bytes giải mã từ hex
        $candidates = [$salt];
        $bin = @hex2bin($salt);
        if ($bin !== false && $bin !== '') {
            $candidates[] = $bin;
        }

        foreach ($candidates as $s) {
            $calc = hash_pbkdf2('sha256', $password, $s, (int) $iterations, strlen($expected));
            if (hash_equals($expected, $calc)) {
                return true;
            }
        }
        return false;
    }

    // ---------- Truy vấn ----------
    public function findByEmail(string $email): ?array
    {
        return $this->fetchOne(
            "SELECT u.*, r.code AS role_code, r.name AS role_name
             FROM users u JOIN roles r ON r.id = u.role_id
             WHERE u.email = ?",
            [$email]
        );
    }

    public function findWithRole(int $id): ?array
    {
        return $this->fetchOne(
            "SELECT u.*, r.code AS role_code, r.name AS role_name, p.name AS plan_name, p.code AS plan_code
             FROM users u
             JOIN roles r ON r.id = u.role_id
             LEFT JOIN subscription_plans p ON p.id = u.plan_id
             WHERE u.id = ?",
            [$id]
        );
    }

    public function emailExists(string $email, ?int $exceptId = null): bool
    {
        return $this->count('email = ? AND id <> ?', [$email, $exceptId ?? 0]) > 0;
    }

    public function roleId(string $code): int
    {
        $id = $this->fetchValue("SELECT id FROM roles WHERE code = ?", [$code]);
        if (!$id) {
            throw new InvalidArgumentException("Vai trò không tồn tại: $code");
        }
        return (int) $id;
    }

    private function nextUserCode(): string
    {
        do {
            $code = 'USR-' . random_int(1000, 9999);
        } while ($this->count('user_code = ?', [$code]) > 0);
        return $code;
    }

    /**
     * Đăng ký tài khoản. $d: role (candidate|recruiter), full_name, email, phone, password,
     * và với recruiter: company_name, tax_code, website, industry, job_title.
     * Ứng viên active ngay; nhà tuyển dụng ở trạng thái 'unverified' chờ admin duyệt GPKD.
     */
    public function register(array $d): int
    {
        return $this->transaction(function () use ($d) {
            $role   = ($d['role'] ?? 'candidate') === 'recruiter' ? 'recruiter' : 'candidate';
            $userId = $this->insert([
                'user_code'        => $this->nextUserCode(),
                'role_id'          => $this->roleId($role),
                'full_name'        => $d['full_name'],
                'email'            => $d['email'],
                'phone'            => $d['phone'] ?? null,
                'password_hash'    => self::hashPassword($d['password']),
                'plan_id'          => $role === 'candidate' ? 1 : null,   // 1 = FREE
                'status'           => $role === 'candidate' ? 'active' : 'unverified',
                'note'             => $role === 'recruiter' ? 'Chờ duyệt GPKD' : null,
                'marketing_opt_in' => !empty($d['marketing_opt_in']) ? 1 : 0,
                'signup_provider'  => $d['signup_provider'] ?? 'email',
                'created_at'       => date('Y-m-d H:i:s'),
            ]);

            if ($role === 'candidate') {
                $this->run("INSERT INTO candidate_profiles (user_id) VALUES (?)", [$userId]);
            } else {
                $company   = new Company();
                $companyId = $company->findOrCreate([
                    'name'     => $d['company_name'],
                    'tax_code' => $d['tax_code'] ?: null,
                    'industry' => $d['industry'] ?? null,
                    'website'  => $d['website'] ?? null,
                ]);
                $this->run(
                    "INSERT INTO recruiter_profiles (user_id, company_id, job_title) VALUES (?, ?, ?)",
                    [$userId, $companyId, $d['job_title'] ?? null]
                );
            }
            return $userId;
        });
    }

    public function touchLogin(int $id): void
    {
        $this->run("UPDATE users SET last_login_at = ? WHERE id = ?", [date('Y-m-d H:i:s'), $id]);
    }

    public function setStatus(int $id, string $status, ?string $note = null): void
    {
        $this->run("UPDATE users SET status = ?, note = ? WHERE id = ?", [$status, $note, $id]);
    }

    public function setPlan(int $id, ?int $planId): void
    {
        $this->run("UPDATE users SET plan_id = ? WHERE id = ?", [$planId, $id]);
    }

    // ---------- Admin ----------
    /** Lọc: role (code), status, q (tên/email/mã). */
    public function search(array $f = [], int $page = 1): array
    {
        $where  = ['1=1'];
        $params = [];
        if (!empty($f['role']))   { $where[] = 'r.code = ?';   $params[] = $f['role']; }
        if (!empty($f['status'])) { $where[] = 'u.status = ?'; $params[] = $f['status']; }
        if (!empty($f['q'])) {
            $where[] = '(u.full_name LIKE ? OR u.email LIKE ? OR u.user_code LIKE ?)';
            array_push($params, "%{$f['q']}%", "%{$f['q']}%", "%{$f['q']}%");
        }

        $sql = "SELECT u.id, u.user_code, u.full_name, u.email, u.phone, u.status, u.note,
                       u.created_at, u.last_login_at, r.code AS role_code, r.name AS role_name,
                       p.name AS plan_name
                FROM users u
                JOIN roles r ON r.id = u.role_id
                LEFT JOIN subscription_plans p ON p.id = u.plan_id
                WHERE " . implode(' AND ', $where) . "
                ORDER BY u.created_at DESC, u.id DESC";

        return $this->paginate($sql, $params, $page);
    }

    public function countByRole(): array
    {
        return $this->fetchAll(
            "SELECT r.code, r.name, COUNT(u.id) AS total
             FROM roles r LEFT JOIN users u ON u.role_id = r.id
             GROUP BY r.id ORDER BY r.id"
        );
    }
}
