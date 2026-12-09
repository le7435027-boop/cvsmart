<?php

class Job extends BaseModel
{
    protected $table = 'jobs';
    protected $fillable = [
        'job_code', 'company_id', 'recruiter_id', 'title', 'level', 'department', 'work_mode', 'location',
        'salary_min', 'salary_max', 'salary_negotiable', 'show_salary', 'responsibilities', 'requirements',
        'benefits', 'headcount', 'hired_count', 'priority', 'status', 'deadline', 'created_at', 'paused_at',
    ];

    private const LIST_COLUMNS = "j.id, j.job_code, j.title, j.level, j.department, j.work_mode, j.location,
        j.salary_min, j.salary_max, j.salary_negotiable, j.show_salary, j.headcount, j.hired_count,
        j.priority, j.status, j.deadline, j.created_at,
        c.id AS company_id, c.name AS company_name, c.verified AS company_verified,
        (j.deadline IS NOT NULL AND j.deadline < CURDATE()) AS is_expired";

    // ---------- Công khai ----------
    /** Lọc: q, location, work_mode, level, min_salary (triệu), company_id, skill_id, priority. */
    public function searchOpen(array $f = [], int $page = 1): array
    {
        $where  = ["j.status = 'open'"];
        $params = [];

        if (!empty($f['q'])) {
            $where[] = '(j.title LIKE ? OR j.department LIKE ? OR c.name LIKE ?)';
            array_push($params, "%{$f['q']}%", "%{$f['q']}%", "%{$f['q']}%");
        }
        if (!empty($f['location']))   { $where[] = 'j.location LIKE ?'; $params[] = "%{$f['location']}%"; }
        if (!empty($f['work_mode']))  { $where[] = 'j.work_mode = ?';   $params[] = $f['work_mode']; }
        if (!empty($f['level']))      { $where[] = 'j.level LIKE ?';    $params[] = "%{$f['level']}%"; }
        if (!empty($f['priority']))   { $where[] = 'j.priority = ?';    $params[] = $f['priority']; }
        if (!empty($f['company_id'])) { $where[] = 'j.company_id = ?';  $params[] = (int) $f['company_id']; }
        if (!empty($f['min_salary'])) { $where[] = 'j.salary_max >= ?'; $params[] = (int) $f['min_salary']; }
        if (!empty($f['skill_id'])) {
            $where[]  = 'EXISTS (SELECT 1 FROM job_skills js WHERE js.job_id = j.id AND js.skill_id = ?)';
            $params[] = (int) $f['skill_id'];
        }

        $sql = "SELECT " . self::LIST_COLUMNS . "
                FROM jobs j JOIN companies c ON c.id = j.company_id
                WHERE " . implode(' AND ', $where) . "
                ORDER BY (j.priority = 'urgent') DESC, (j.priority = 'strategic') DESC, j.created_at DESC, j.id DESC";

        $result         = $this->paginate($sql, $params, $page);
        $result['data'] = $this->attachSkills($result['data']);
        return $result;
    }

    public function latestOpen(int $limit = 6): array
    {
        $limit = max(1, min(50, $limit));
        $rows  = $this->fetchAll(
            "SELECT " . self::LIST_COLUMNS . "
             FROM jobs j JOIN companies c ON c.id = j.company_id
             WHERE j.status = 'open'
             ORDER BY (j.priority = 'urgent') DESC, j.created_at DESC LIMIT $limit"
        );
        return $this->attachSkills($rows);
    }

    /** Chi tiết tin: job + công ty + người đăng + kỹ năng + câu hỏi sàng lọc. */
    public function detail(int $id): ?array
    {
        $job = $this->fetchOne(
            "SELECT j.*, c.name AS company_name, c.website AS company_website, c.industry AS company_industry,
                    c.verified AS company_verified, u.full_name AS recruiter_name,
                    (j.deadline IS NOT NULL AND j.deadline < CURDATE()) AS is_expired
             FROM jobs j
             JOIN companies c ON c.id = j.company_id
             JOIN users u ON u.id = j.recruiter_id
             WHERE j.id = ?",
            [$id]
        );
        if (!$job) return null;

        $job['skills']    = $this->skillsOf($id);
        $job['questions'] = $this->questionsOf($id);
        return $job;
    }

    public function skillsOf(int $jobId): array
    {
        return $this->fetchAll(
            "SELECT s.id, s.name, s.category, js.kind
             FROM job_skills js JOIN skills s ON s.id = js.skill_id
             WHERE js.job_id = ? ORDER BY js.kind, s.name",
            [$jobId]
        );
    }

    public function questionsOf(int $jobId): array
    {
        return $this->fetchAll("SELECT * FROM job_knockout_questions WHERE job_id = ? ORDER BY sort_order, id", [$jobId]);
    }

    /** Gắn mảng 'skills' (tên kỹ năng) vào danh sách job — 1 truy vấn cho cả trang. */
    private function attachSkills(array $jobs): array
    {
        if (!$jobs) return $jobs;
        $ids  = array_column($jobs, 'id');
        $in   = implode(',', array_fill(0, count($ids), '?'));
        $rows = $this->fetchAll(
            "SELECT js.job_id, s.id, s.name, js.kind
             FROM job_skills js JOIN skills s ON s.id = js.skill_id
             WHERE js.job_id IN ($in) ORDER BY js.kind, s.name",
            $ids
        );
        $map = [];
        foreach ($rows as $r) {
            $map[$r['job_id']][] = ['id' => $r['id'], 'name' => $r['name'], 'kind' => $r['kind']];
        }
        foreach ($jobs as &$j) {
            $j['skills'] = $map[$j['id']] ?? [];
        }
        return $jobs;
    }

    // ---------- Nhà tuyển dụng ----------
    public function byRecruiter(int $recruiterId, ?string $status = null): array
    {
        $sql    = "SELECT j.*, (SELECT COUNT(*) FROM applications a WHERE a.job_id = j.id) AS applicant_count,
                          (j.deadline IS NOT NULL AND j.deadline < CURDATE()) AS is_expired
                   FROM jobs j WHERE j.recruiter_id = ?";
        $params = [$recruiterId];
        if ($status) {
            $sql .= " AND j.status = ?";
            $params[] = $status;
        }
        return $this->fetchAll($sql . " ORDER BY j.created_at DESC, j.id DESC", $params);
    }

    /** Admin: mọi tin, lọc status, q (tên tin/công ty/mã). */
    public function adminList(array $f = [], int $page = 1): array
    {
        $where  = ['1=1'];
        $params = [];
        if (!empty($f['status'])) { $where[] = 'j.status = ?'; $params[] = $f['status']; }
        if (!empty($f['q'])) {
            $where[] = '(j.title LIKE ? OR j.job_code LIKE ? OR c.name LIKE ?)';
            array_push($params, "%{$f['q']}%", "%{$f['q']}%", "%{$f['q']}%");
        }
        $sql = "SELECT j.id, j.job_code, j.title, j.status, j.priority, j.headcount, j.hired_count, j.deadline, j.created_at,
                       c.name AS company_name, u.full_name AS recruiter_name,
                       (SELECT COUNT(*) FROM applications a WHERE a.job_id = j.id) AS applicant_count
                FROM jobs j
                JOIN companies c ON c.id = j.company_id
                JOIN users u ON u.id = j.recruiter_id
                WHERE " . implode(' AND ', $where) . " ORDER BY j.created_at DESC, j.id DESC";
        return $this->paginate($sql, $params, $page);
    }

    public function isOwnedBy(int $jobId, int $recruiterId): bool
    {
        return $this->count('id = ? AND recruiter_id = ?', [$jobId, $recruiterId]) > 0;
    }

    private function nextJobCode(): string
    {
        do {
            $code = 'JOB-' . date('Y') . '-' . strtoupper(bin2hex(random_bytes(3)));
        } while ($this->count('job_code = ?', [$code]) > 0);
        return $code;
    }

    /**
     * Tạo tin + kỹ năng bắt buộc/ưu tiên + câu hỏi sàng lọc trong một transaction.
     * $questions: [['question' => '', 'answer_type' => 'yes_no|multiple_choice', 'is_required' => 1], ...]
     */
    public function createFull(array $data, array $mustIds, array $niceIds, array $questions): int
    {
        return $this->transaction(function () use ($data, $mustIds, $niceIds, $questions) {
            $data['job_code']   = $this->nextJobCode();
            $data['created_at'] = date('Y-m-d H:i:s');
            $data['status']     = $data['status'] ?? 'draft';
            $id = $this->insert($data);
            $this->syncSkills($id, $mustIds, $niceIds);
            $this->syncQuestions($id, $questions);
            return $id;
        });
    }

    public function updateFull(int $id, array $data, array $mustIds, array $niceIds, array $questions): void
    {
        $this->transaction(function () use ($id, $data, $mustIds, $niceIds, $questions) {
            unset($data['job_code'], $data['company_id'], $data['recruiter_id'], $data['created_at'], $data['hired_count']);
            $this->update($id, $data);
            $this->syncSkills($id, $mustIds, $niceIds);
            $this->syncQuestions($id, $questions);
        });
    }

    public function syncSkills(int $jobId, array $mustIds, array $niceIds): void
    {
        $mustIds = Skill::cleanIds($mustIds);
        $niceIds = array_values(array_diff(Skill::cleanIds($niceIds), $mustIds));   // một kỹ năng chỉ thuộc một nhóm

        $this->run("DELETE FROM job_skills WHERE job_id = ?", [$jobId]);
        foreach ($mustIds as $sid) {
            $this->run("INSERT INTO job_skills (job_id, skill_id, kind) VALUES (?, ?, 'must_have')", [$jobId, $sid]);
        }
        foreach ($niceIds as $sid) {
            $this->run("INSERT INTO job_skills (job_id, skill_id, kind) VALUES (?, ?, 'nice_to_have')", [$jobId, $sid]);
        }
    }

    public function syncQuestions(int $jobId, array $questions): void
    {
        $this->run("DELETE FROM job_knockout_questions WHERE job_id = ?", [$jobId]);
        $order = 0;
        foreach ($questions as $q) {
            $text = trim($q['question'] ?? '');
            if ($text === '') continue;
            $type = ($q['answer_type'] ?? 'yes_no') === 'multiple_choice' ? 'multiple_choice' : 'yes_no';
            $this->run(
                "INSERT INTO job_knockout_questions (job_id, question, answer_type, is_required, sort_order) VALUES (?, ?, ?, ?, ?)",
                [$jobId, mb_substr($text, 0, 255), $type, !empty($q['is_required']) ? 1 : 0, $order++]
            );
        }
    }

    /** draft|open|paused|closed. Tạm dừng ghi paused_at; mở lại thì xoá. */
    public function setStatus(int $id, string $status): void
    {
        $this->run(
            "UPDATE jobs SET status = ?, paused_at = ? WHERE id = ?",
            [$status, $status === 'paused' ? date('Y-m-d H:i:s') : null, $id]
        );
    }

    public function adjustHired(int $id, int $delta): void
    {
        $this->run("UPDATE jobs SET hired_count = GREATEST(0, hired_count + ?) WHERE id = ?", [$delta, $id]);
    }

    public function hasApplications(int $id): bool
    {
        return (int) $this->fetchValue("SELECT COUNT(*) FROM applications WHERE job_id = ?", [$id]) > 0;
    }
}
