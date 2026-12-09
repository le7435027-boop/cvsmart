<?php

class Application extends BaseModel
{
    protected $table = 'applications';
    protected $fillable = [
        'job_id', 'candidate_id', 'cv_id', 'stage_id', 'ats_score', 'rating',
        'offered_salary', 'offer_deadline', 'onboarding_date', 'applied_at',
    ];

    /**
     * Điểm khớp ATS (0-100): 70% theo kỹ năng bắt buộc + 30% theo kỹ năng ưu tiên.
     * Kỹ năng lấy từ CV nếu có, ngược lại từ hồ sơ ứng viên. Trả về null nếu tin chưa khai báo kỹ năng.
     * (Đây là chỗ để thay bằng mô hình AI thật sau này.)
     */
    public function calcAtsScore(int $jobId, int $candidateId, ?int $cvId): ?int
    {
        $req = $this->fetchAll("SELECT skill_id, kind FROM job_skills WHERE job_id = ?", [$jobId]);
        if (!$req) return null;

        $have = $cvId
            ? $this->fetchAll("SELECT skill_id FROM cv_skills WHERE cv_id = ?", [$cvId])
            : $this->fetchAll("SELECT skill_id FROM candidate_skills WHERE user_id = ?", [$candidateId]);
        $have = array_map('intval', array_column($have, 'skill_id'));

        $ratio = function (string $kind) use ($req, $have): float {
            $ids = array_map('intval', array_column(array_filter($req, fn($r) => $r['kind'] === $kind), 'skill_id'));
            return $ids ? count(array_intersect($ids, $have)) / count($ids) : 1.0;
        };

        return (int) round(100 * (0.7 * $ratio('must_have') + 0.3 * $ratio('nice_to_have')));
    }

    /** Ứng tuyển. Ném RuntimeException với thông báo tiếng Việt nếu không hợp lệ. */
    public function apply(int $jobId, int $candidateId, ?int $cvId): int
    {
        $job = $this->fetchOne("SELECT id, title, status, recruiter_id, (deadline IS NOT NULL AND deadline < CURDATE()) AS is_expired FROM jobs WHERE id = ?", [$jobId]);
        if (!$job || $job['status'] !== 'open') {
            throw new RuntimeException('Tin tuyển dụng này hiện không nhận hồ sơ.');
        }
        if ($job['is_expired']) {
            throw new RuntimeException('Tin tuyển dụng đã hết hạn nộp hồ sơ.');
        }
        if ($this->count('job_id = ? AND candidate_id = ?', [$jobId, $candidateId]) > 0) {
            throw new RuntimeException('Bạn đã ứng tuyển vị trí này rồi.');
        }
        if ($cvId && !$this->fetchValue("SELECT id FROM cvs WHERE id = ? AND user_id = ?", [$cvId, $candidateId])) {
            throw new RuntimeException('CV được chọn không hợp lệ.');
        }

        $stageNew = (new PipelineStage())->idByCode(STAGE_NEW);

        return $this->transaction(function () use ($job, $jobId, $candidateId, $cvId, $stageNew) {
            $id = $this->insert([
                'job_id'       => $jobId,
                'candidate_id' => $candidateId,
                'cv_id'        => $cvId,
                'stage_id'     => $stageNew,
                'ats_score'    => $this->calcAtsScore($jobId, $candidateId, $cvId),
                'applied_at'   => date('Y-m-d H:i:s'),
            ]);
            (new Notification())->push(
                (int) $job['recruiter_id'],
                'Có ứng viên mới ứng tuyển',
                'Có hồ sơ mới cho vị trí ' . $job['title'] . '.'
            );
            return $id;
        });
    }

    // ---------- Ứng viên ----------
    public function byCandidate(int $candidateId): array
    {
        return $this->fetchAll(
            "SELECT a.*, j.title AS job_title, j.job_code, j.location, j.status AS job_status,
                    c.name AS company_name, s.code AS stage_code, s.name AS stage_name, s.sort_order AS stage_order,
                    cv.title AS cv_title
             FROM applications a
             JOIN jobs j ON j.id = a.job_id
             JOIN companies c ON c.id = j.company_id
             JOIN pipeline_stages s ON s.id = a.stage_id
             LEFT JOIN cvs cv ON cv.id = a.cv_id
             WHERE a.candidate_id = ? ORDER BY a.applied_at DESC, a.id DESC",
            [$candidateId]
        );
    }

    public function hasApplied(int $jobId, int $candidateId): bool
    {
        return $this->count('job_id = ? AND candidate_id = ?', [$jobId, $candidateId]) > 0;
    }

    /** Rút hồ sơ — chỉ khi còn ở giai đoạn 'new'. */
    public function withdraw(int $id, int $candidateId): bool
    {
        return $this->run(
            "DELETE a FROM applications a JOIN pipeline_stages s ON s.id = a.stage_id
             WHERE a.id = ? AND a.candidate_id = ? AND s.code = ?",
            [$id, $candidateId, STAGE_NEW]
        )->rowCount() > 0;
    }

    // ---------- Nhà tuyển dụng ----------
    /** Chi tiết một hồ sơ ứng tuyển, kèm kiểm tra tin thuộc nhà tuyển dụng ($recruiterId). */
    public function detailForRecruiter(int $id, int $recruiterId): ?array
    {
        $app = $this->fetchOne(
            "SELECT a.*, j.title AS job_title, j.job_code, j.recruiter_id, j.headcount, j.hired_count,
                    u.full_name, u.email, u.phone, u.avatar_url,
                    cp.headline, cp.current_company, cp.location, cp.years_experience,
                    cp.expected_salary_min, cp.expected_salary_max, cp.english_level,
                    cp.linkedin_url, cp.github_url, cp.portfolio_url,
                    s.code AS stage_code, s.name AS stage_name
             FROM applications a
             JOIN jobs j ON j.id = a.job_id
             JOIN users u ON u.id = a.candidate_id
             LEFT JOIN candidate_profiles cp ON cp.user_id = u.id
             JOIN pipeline_stages s ON s.id = a.stage_id
             WHERE a.id = ? AND j.recruiter_id = ?",
            [$id, $recruiterId]
        );
        if (!$app) return null;

        $app['interviews'] = (new Interview())->byApplication($id);
        $app['skills']     = (new CandidateProfile())->skills((int) $app['candidate_id']);
        return $app;
    }

    /** Bảng pipeline kiểu Kanban: mỗi giai đoạn kèm danh sách ứng viên (điểm ATS cao xếp trước). */
    public function board(int $jobId): array
    {
        $stages = (new PipelineStage())->ordered();
        $apps   = $this->fetchAll(
            "SELECT a.id, a.stage_id, a.ats_score, a.rating, a.applied_at, a.candidate_id,
                    u.full_name, u.avatar_url, cp.headline, cp.current_company, cp.years_experience
             FROM applications a
             JOIN users u ON u.id = a.candidate_id
             LEFT JOIN candidate_profiles cp ON cp.user_id = u.id
             WHERE a.job_id = ?
             ORDER BY a.ats_score DESC, a.applied_at ASC",
            [$jobId]
        );
        $byStage = [];
        foreach ($apps as $a) {
            $byStage[$a['stage_id']][] = $a;
        }
        foreach ($stages as &$s) {
            $s['applications'] = $byStage[$s['id']] ?? [];
        }
        return $stages;
    }

    /** Chuyển giai đoạn. Tự cập nhật hired_count của tin và gửi thông báo cho ứng viên. */
    public function moveStage(int $id, int $stageId, int $recruiterId): bool
    {
        $app = $this->fetchOne(
            "SELECT a.id, a.job_id, a.candidate_id, a.stage_id, j.title
             FROM applications a JOIN jobs j ON j.id = a.job_id
             WHERE a.id = ? AND j.recruiter_id = ?",
            [$id, $recruiterId]
        );
        $stage = (new PipelineStage())->find($stageId);
        if (!$app || !$stage || (int) $app['stage_id'] === $stageId) {
            return false;
        }

        $hiredId = (new PipelineStage())->idByCode(STAGE_HIRED);

        $this->transaction(function () use ($app, $stage, $stageId, $hiredId) {
            $this->update($app['id'], ['stage_id' => $stageId]);

            $job = new Job();
            if ($stageId === $hiredId)                    $job->adjustHired((int) $app['job_id'], +1);
            elseif ((int) $app['stage_id'] === $hiredId)  $job->adjustHired((int) $app['job_id'], -1);

            (new Notification())->push(
                (int) $app['candidate_id'],
                'Cập nhật hồ sơ ứng tuyển',
                'Hồ sơ của bạn cho vị trí ' . $app['title'] . ' đã chuyển sang giai đoạn "' . $stage['name'] . '".'
            );
        });
        return true;
    }

    public function rate(int $id, float $rating, int $recruiterId): bool
    {
        return $this->run(
            "UPDATE applications a JOIN jobs j ON j.id = a.job_id SET a.rating = ?
             WHERE a.id = ? AND j.recruiter_id = ?",
            [max(0, min(5, $rating)), $id, $recruiterId]
        )->rowCount() > 0;
    }

    public function setOffer(int $id, int $recruiterId, int $salary, ?string $offerDeadline, ?string $onboardingDate): bool
    {
        return $this->run(
            "UPDATE applications a JOIN jobs j ON j.id = a.job_id
             SET a.offered_salary = ?, a.offer_deadline = ?, a.onboarding_date = ?
             WHERE a.id = ? AND j.recruiter_id = ?",
            [$salary, $offerDeadline ?: null, $onboardingDate ?: null, $id, $recruiterId]
        )->rowCount() > 0;
    }
}
