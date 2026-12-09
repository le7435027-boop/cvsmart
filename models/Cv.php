<?php

class Cv extends BaseModel
{
    protected $table = 'cvs';
    protected $fillable = [
        'user_id', 'template_id', 'title', 'target_title', 'full_name', 'email', 'phone', 'summary',
        'font', 'line_spacing', 'paper_size', 'ats_score', 'completeness', 'is_primary',
        'created_at', 'updated_at',
    ];

    public function byUser(int $userId): array
    {
        return $this->fetchAll(
            "SELECT c.*, t.name AS template_name
             FROM cvs c LEFT JOIN cv_templates t ON t.id = c.template_id
             WHERE c.user_id = ?
             ORDER BY c.is_primary DESC, c.updated_at DESC",
            [$userId]
        );
    }

    public function countByUser(int $userId): int
    {
        return $this->count('user_id = ?', [$userId]);
    }

    /** CV đầy đủ: template, kinh nghiệm (kèm bullets), học vấn, kỹ năng. $userId để kiểm tra chủ sở hữu. */
    public function detail(int $id, ?int $userId = null): ?array
    {
        $sql    = "SELECT c.*, t.name AS template_name, t.code AS template_code,
                          t.column_layout, t.css_layout, t.access_tier
                   FROM cvs c LEFT JOIN cv_templates t ON t.id = c.template_id
                   WHERE c.id = ?";
        $params = [$id];
        if ($userId !== null) {
            $sql .= " AND c.user_id = ?";
            $params[] = $userId;
        }
        $cv = $this->fetchOne($sql, $params);
        if (!$cv) return null;

        $experiences = $this->fetchAll(
            "SELECT * FROM cv_experiences WHERE cv_id = ? ORDER BY sort_order, start_date DESC",
            [$id]
        );
        $bullets = $this->fetchAll(
            "SELECT b.* FROM cv_bullets b JOIN cv_experiences e ON e.id = b.experience_id
             WHERE e.cv_id = ? ORDER BY b.sort_order, b.id",
            [$id]
        );
        $byExp = [];
        foreach ($bullets as $b) {
            $byExp[$b['experience_id']][] = $b;
        }
        foreach ($experiences as &$e) {
            $e['bullets'] = $byExp[$e['id']] ?? [];
        }
        unset($e);

        $cv['experiences'] = $experiences;
        $cv['educations']  = $this->fetchAll("SELECT * FROM cv_educations WHERE cv_id = ? ORDER BY end_year DESC, id", [$id]);
        $cv['skills']      = $this->fetchAll(
            "SELECT s.* FROM cv_skills cs JOIN skills s ON s.id = cs.skill_id WHERE cs.cv_id = ? ORDER BY s.category, s.name",
            [$id]
        );
        return $cv;
    }

    /**
     * Tạo hoặc cập nhật toàn bộ CV trong một transaction.
     *  $experiences: [['company_name','position','location','start_date','end_date','bullets'=>['..','..']], ...]
     *  $educations : [['school','degree','start_year','end_year'], ...]
     * Trả về id CV.
     */
    public function saveFull(int $userId, array $data, array $experiences, array $educations, array $skillIds, ?int $cvId = null): int
    {
        $skillIds    = Skill::cleanIds($skillIds);
        $experiences = array_values(array_filter($experiences, fn($e) => trim($e['company_name'] ?? '') !== '' && trim($e['position'] ?? '') !== ''));
        $educations  = array_values(array_filter($educations, fn($e) => trim($e['school'] ?? '') !== ''));

        return $this->transaction(function () use ($userId, $data, $experiences, $educations, $skillIds, $cvId) {
            $now = date('Y-m-d H:i:s');
            $row = $data;
            $row['completeness'] = self::completeness($data, $experiences, $educations, $skillIds);
            $row['updated_at']   = $now;
            unset($row['user_id'], $row['id'], $row['is_primary']);

            if ($cvId) {
                $this->update($cvId, $row);
                $this->run("DELETE FROM cv_experiences WHERE cv_id = ?", [$cvId]);   // bullets xoá theo (CASCADE)
                $this->run("DELETE FROM cv_educations WHERE cv_id = ?", [$cvId]);
                $this->run("DELETE FROM cv_skills WHERE cv_id = ?", [$cvId]);
            } else {
                $row['user_id']    = $userId;
                $row['created_at'] = $now;
                $row['is_primary'] = $this->countByUser($userId) === 0 ? 1 : 0;   // CV đầu tiên là CV chính
                $cvId = $this->insert($row);
            }

            foreach ($experiences as $i => $e) {
                $this->run(
                    "INSERT INTO cv_experiences (cv_id, company_name, position, location, start_date, end_date, sort_order)
                     VALUES (?, ?, ?, ?, ?, ?, ?)",
                    [
                        $cvId, trim($e['company_name']), trim($e['position']),
                        trim($e['location'] ?? '') ?: null,
                        ($e['start_date'] ?? '') ?: date('Y-m-d'),
                        ($e['end_date'] ?? '') ?: null,       // NULL = đang làm
                        $i,
                    ]
                );
                $expId = (int) $this->pdo->lastInsertId();
                $order = 0;
                foreach ((array) ($e['bullets'] ?? []) as $text) {
                    $text = trim((string) $text);
                    if ($text === '') continue;
                    $this->run(
                        "INSERT INTO cv_bullets (experience_id, content, sort_order) VALUES (?, ?, ?)",
                        [$expId, $text, $order++]
                    );
                }
            }

            foreach ($educations as $e) {
                $this->run(
                    "INSERT INTO cv_educations (cv_id, school, degree, start_year, end_year) VALUES (?, ?, ?, ?, ?)",
                    [$cvId, trim($e['school']), trim($e['degree'] ?? '') ?: null,
                     ($e['start_year'] ?? '') ?: null, ($e['end_year'] ?? '') ?: null]
                );
            }

            foreach ($skillIds as $sid) {
                $this->run("INSERT INTO cv_skills (cv_id, skill_id) VALUES (?, ?)", [$cvId, $sid]);
            }

            return (int) $cvId;
        });
    }

    /**
     * Độ hoàn thiện (0-100): liên hệ 20 + giới thiệu 20 + kinh nghiệm 25 + học vấn 15 + kỹ năng 20 (đủ khi >= 3).
     */
    public static function completeness(array $data, array $experiences, array $educations, array $skillIds): int
    {
        $score = 0;
        if (!empty($data['full_name']) && !empty($data['email']) && !empty($data['phone'])) $score += 20;
        if (mb_strlen(trim($data['summary'] ?? '')) >= 30) $score += 20;
        if (count($experiences) >= 1) $score += 25;
        if (count($educations) >= 1) $score += 15;
        $score += (int) round(min(count($skillIds), 3) / 3 * 20);
        return $score;
    }

    public function setPrimary(int $userId, int $cvId): void
    {
        $this->transaction(function () use ($userId, $cvId) {
            $this->run("UPDATE cvs SET is_primary = 0 WHERE user_id = ?", [$userId]);
            $this->run("UPDATE cvs SET is_primary = 1 WHERE id = ? AND user_id = ?", [$cvId, $userId]);
        });
    }

    public function usedInApplications(int $cvId): bool
    {
        return (int) $this->fetchValue("SELECT COUNT(*) FROM applications WHERE cv_id = ?", [$cvId]) > 0;
    }

    /** Xoá CV của chính chủ. Trả về false nếu CV đã được dùng để ứng tuyển (giữ lịch sử). */
    public function deleteOwned(int $cvId, int $userId): bool
    {
        $cv = $this->fetchOne("SELECT id, is_primary FROM cvs WHERE id = ? AND user_id = ?", [$cvId, $userId]);
        if (!$cv || $this->usedInApplications($cvId)) {
            return false;
        }
        $this->delete($cvId);

        if ($cv['is_primary']) {   // chuyển CV chính sang CV mới nhất còn lại
            $next = $this->fetchValue("SELECT id FROM cvs WHERE user_id = ? ORDER BY updated_at DESC LIMIT 1", [$userId]);
            if ($next) $this->setPrimary($userId, (int) $next);
        }
        return true;
    }

    public function skillIds(int $cvId): array
    {
        return array_map('intval', array_column($this->fetchAll("SELECT skill_id FROM cv_skills WHERE cv_id = ?", [$cvId]), 'skill_id'));
    }
}
