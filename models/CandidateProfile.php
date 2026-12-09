<?php

class CandidateProfile extends BaseModel
{
    protected $table = 'candidate_profiles';
    protected $primaryKey = 'user_id';
    protected $fillable = [
        'user_id', 'headline', 'current_company', 'location', 'years_experience',
        'expected_salary_min', 'expected_salary_max', 'work_mode_pref', 'availability',
        'education', 'english_level', 'linkedin_url', 'github_url', 'portfolio_url',
    ];

    /** Hồ sơ đầy đủ của ứng viên: user + profile + skills + chứng chỉ. */
    public function full(int $userId): ?array
    {
        $row = $this->fetchOne(
            "SELECT u.id, u.user_code, u.full_name, u.email, u.phone, u.avatar_url, u.plan_id,
                    cp.*
             FROM users u LEFT JOIN candidate_profiles cp ON cp.user_id = u.id
             WHERE u.id = ?",
            [$userId]
        );
        if (!$row) return null;

        $row['skills']         = $this->skills($userId);
        $row['certifications'] = $this->certifications($userId);
        return $row;
    }

    /** Thêm mới hoặc cập nhật hồ sơ. */
    public function save(int $userId, array $data): void
    {
        unset($data['user_id']);
        if ($this->find($userId)) {
            $this->update($userId, $data);
        } else {
            $this->insert(['user_id' => $userId] + $data);
        }
    }

    public function skills(int $userId): array
    {
        return $this->fetchAll(
            "SELECT s.* FROM candidate_skills cs JOIN skills s ON s.id = cs.skill_id
             WHERE cs.user_id = ? ORDER BY s.category, s.name",
            [$userId]
        );
    }

    public function syncSkills(int $userId, array $skillIds): void
    {
        $this->transaction(function () use ($userId, $skillIds) {
            $this->run("DELETE FROM candidate_skills WHERE user_id = ?", [$userId]);
            foreach (Skill::cleanIds($skillIds) as $sid) {
                $this->run("INSERT INTO candidate_skills (user_id, skill_id) VALUES (?, ?)", [$userId, $sid]);
            }
        });
    }

    public function certifications(int $userId): array
    {
        return $this->fetchAll("SELECT * FROM candidate_certifications WHERE user_id = ? ORDER BY id", [$userId]);
    }

    /** $items: [['name' => ..., 'issuer' => ...], ...] — thay thế toàn bộ danh sách. */
    public function syncCertifications(int $userId, array $items): void
    {
        $this->transaction(function () use ($userId, $items) {
            $this->run("DELETE FROM candidate_certifications WHERE user_id = ?", [$userId]);
            foreach ($items as $it) {
                $name = trim($it['name'] ?? '');
                if ($name === '') continue;
                $this->run(
                    "INSERT INTO candidate_certifications (user_id, name, issuer) VALUES (?, ?, ?)",
                    [$userId, $name, trim($it['issuer'] ?? '') ?: null]
                );
            }
        });
    }

    /**
     * Nhà tuyển dụng tìm ứng viên. Lọc: q (headline/tên), location, availability,
     * min_years, english_level, skill_ids[] (phải có đủ tất cả kỹ năng).
     */
    public function searchCandidates(array $f = [], int $page = 1): array
    {
        $where  = ["r.code = 'candidate'", "u.status = 'active'"];
        $params = [];

        if (!empty($f['q'])) {
            $where[] = '(u.full_name LIKE ? OR cp.headline LIKE ?)';
            array_push($params, "%{$f['q']}%", "%{$f['q']}%");
        }
        if (!empty($f['location']))      { $where[] = 'cp.location LIKE ?';        $params[] = "%{$f['location']}%"; }
        if (!empty($f['availability']))  { $where[] = 'cp.availability = ?';       $params[] = $f['availability']; }
        if (!empty($f['english_level'])) { $where[] = 'cp.english_level = ?';      $params[] = $f['english_level']; }
        if (!empty($f['min_years']))     { $where[] = 'cp.years_experience >= ?';  $params[] = (float) $f['min_years']; }

        $skillIds = Skill::cleanIds($f['skill_ids'] ?? []);
        if ($skillIds) {
            $in = implode(',', array_fill(0, count($skillIds), '?'));
            $where[] = "(SELECT COUNT(DISTINCT cs.skill_id) FROM candidate_skills cs
                         WHERE cs.user_id = u.id AND cs.skill_id IN ($in)) = " . count($skillIds);
            array_push($params, ...$skillIds);
        }

        $sql = "SELECT u.id, u.user_code, u.full_name, u.avatar_url,
                       cp.headline, cp.current_company, cp.location, cp.years_experience,
                       cp.expected_salary_min, cp.expected_salary_max, cp.work_mode_pref,
                       cp.availability, cp.english_level,
                       (SELECT GROUP_CONCAT(s.name ORDER BY s.name SEPARATOR ', ')
                          FROM candidate_skills cs JOIN skills s ON s.id = cs.skill_id
                         WHERE cs.user_id = u.id) AS skill_names
                FROM users u
                JOIN roles r ON r.id = u.role_id
                LEFT JOIN candidate_profiles cp ON cp.user_id = u.id
                WHERE " . implode(' AND ', $where) . "
                ORDER BY cp.years_experience DESC, u.id";

        return $this->paginate($sql, $params, $page);
    }
}
