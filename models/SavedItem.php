<?php

/** Việc làm đã lưu (ứng viên) và ứng viên đã lưu (nhà tuyển dụng). Cả hai bảng đều dùng khoá chính kép. */
class SavedItem extends BaseModel
{
    /** Bật/tắt lưu tin. Trả về true nếu sau khi gọi tin đang ở trạng thái "đã lưu". */
    public function toggleJob(int $userId, int $jobId): bool
    {
        $exists = $this->fetchValue("SELECT 1 FROM saved_jobs WHERE user_id = ? AND job_id = ?", [$userId, $jobId]);
        if ($exists) {
            $this->run("DELETE FROM saved_jobs WHERE user_id = ? AND job_id = ?", [$userId, $jobId]);
            return false;
        }
        $this->run("INSERT INTO saved_jobs (user_id, job_id, saved_at) VALUES (?, ?, ?)", [$userId, $jobId, date('Y-m-d H:i:s')]);
        return true;
    }

    public function isJobSaved(int $userId, int $jobId): bool
    {
        return (bool) $this->fetchValue("SELECT 1 FROM saved_jobs WHERE user_id = ? AND job_id = ?", [$userId, $jobId]);
    }

    public function savedJobs(int $userId): array
    {
        return $this->fetchAll(
            "SELECT j.id, j.job_code, j.title, j.location, j.work_mode, j.salary_min, j.salary_max,
                    j.salary_negotiable, j.show_salary, j.status, j.deadline, c.name AS company_name, sj.saved_at
             FROM saved_jobs sj
             JOIN jobs j ON j.id = sj.job_id
             JOIN companies c ON c.id = j.company_id
             WHERE sj.user_id = ? ORDER BY sj.saved_at DESC",
            [$userId]
        );
    }

    public function toggleCandidate(int $recruiterId, int $candidateId, ?string $note = null): bool
    {
        $exists = $this->fetchValue("SELECT 1 FROM saved_candidates WHERE recruiter_id = ? AND candidate_id = ?", [$recruiterId, $candidateId]);
        if ($exists) {
            $this->run("DELETE FROM saved_candidates WHERE recruiter_id = ? AND candidate_id = ?", [$recruiterId, $candidateId]);
            return false;
        }
        $this->run(
            "INSERT INTO saved_candidates (recruiter_id, candidate_id, saved_at, note) VALUES (?, ?, ?, ?)",
            [$recruiterId, $candidateId, date('Y-m-d H:i:s'), $note]
        );
        return true;
    }

    public function savedCandidates(int $recruiterId): array
    {
        return $this->fetchAll(
            "SELECT u.id, u.full_name, u.avatar_url, cp.headline, cp.current_company, cp.location,
                    cp.years_experience, cp.availability, sc.saved_at, sc.note
             FROM saved_candidates sc
             JOIN users u ON u.id = sc.candidate_id
             LEFT JOIN candidate_profiles cp ON cp.user_id = u.id
             WHERE sc.recruiter_id = ? ORDER BY sc.saved_at DESC",
            [$recruiterId]
        );
    }

    public function updateCandidateNote(int $recruiterId, int $candidateId, ?string $note): void
    {
        $this->run("UPDATE saved_candidates SET note = ? WHERE recruiter_id = ? AND candidate_id = ?", [$note, $recruiterId, $candidateId]);
    }
}
