<?php

/** Số liệu cho dashboard. */
class Stats extends BaseModel
{
    // ---------- Admin ----------
    public function admin(): array
    {
        return [
            'users_by_role'    => (new User())->countByRole(),
            'open_jobs'        => (int) $this->fetchValue("SELECT COUNT(*) FROM jobs WHERE status = 'open'"),
            'total_applications' => (int) $this->fetchValue("SELECT COUNT(*) FROM applications"),
            'total_cvs'        => (int) $this->fetchValue("SELECT COUNT(*) FROM cvs"),
            'total_revenue'    => (int) $this->fetchValue("SELECT COALESCE(SUM(amount), 0) FROM invoices WHERE status = 'success'"),
            'pending_recruiters' => (int) $this->fetchValue(
                "SELECT COUNT(*) FROM users u JOIN roles r ON r.id = u.role_id WHERE r.code = 'recruiter' AND u.status = 'unverified'"
            ),
            'processing_invoices' => (int) $this->fetchValue("SELECT COUNT(*) FROM invoices WHERE status = 'processing'"),
            'revenue_by_plan'  => $this->fetchAll(
                "SELECT p.name AS plan, p.audience, COUNT(*) AS so_giao_dich, SUM(i.amount) AS doanh_thu
                 FROM invoices i JOIN subscription_plans p ON p.id = i.plan_id
                 WHERE i.status = 'success'
                 GROUP BY p.id ORDER BY doanh_thu DESC"
            ),
            'revenue_by_month' => $this->fetchAll(
                "SELECT DATE_FORMAT(created_at, '%Y-%m') AS month, SUM(amount) AS revenue, COUNT(*) AS invoices
                 FROM invoices WHERE status = 'success'
                 GROUP BY month ORDER BY month DESC LIMIT 12"
            ),
            'signups_by_month' => $this->fetchAll(
                "SELECT DATE_FORMAT(created_at, '%Y-%m') AS month, COUNT(*) AS users
                 FROM users GROUP BY month ORDER BY month DESC LIMIT 12"
            ),
            'top_templates'    => $this->fetchAll("SELECT id, code, name, usage_count FROM cv_templates ORDER BY usage_count DESC LIMIT 5"),
            'recent_invoices'  => $this->fetchAll(
                "SELECT i.invoice_no, i.amount, i.status, i.created_at, u.full_name
                 FROM invoices i JOIN users u ON u.id = i.user_id ORDER BY i.created_at DESC LIMIT 8"
            ),
        ];
    }

    // ---------- Nhà tuyển dụng ----------
    public function recruiter(int $recruiterId): array
    {
        return [
            'jobs_by_status' => $this->fetchAll(
                "SELECT status, COUNT(*) AS total FROM jobs WHERE recruiter_id = ? GROUP BY status",
                [$recruiterId]
            ),
            'applications_by_stage' => $this->fetchAll(
                "SELECT s.code, s.name, COUNT(a.id) AS total
                 FROM pipeline_stages s
                 LEFT JOIN (SELECT a.* FROM applications a JOIN jobs j ON j.id = a.job_id WHERE j.recruiter_id = ?) a ON a.stage_id = s.id
                 GROUP BY s.id ORDER BY s.sort_order",
                [$recruiterId]
            ),
            'job_progress' => $this->fetchAll(
                "SELECT j.job_code, j.title, j.status, j.hired_count, j.headcount,
                        ROUND(100.0 * j.hired_count / j.headcount) AS pct_tuyen_xong,
                        (SELECT COUNT(*) FROM applications a WHERE a.job_id = j.id) AS so_ung_vien
                 FROM jobs j
                 WHERE j.recruiter_id = ? ORDER BY j.created_at DESC",
                [$recruiterId]
            ),
            'upcoming_interviews' => (new Interview())->upcomingForRecruiter($recruiterId, 5),
        ];
    }

    // ---------- Ứng viên ----------
    public function candidate(int $userId): array
    {
        return [
            'cv_count'          => (new Cv())->countByUser($userId),
            'application_count' => (int) $this->fetchValue("SELECT COUNT(*) FROM applications WHERE candidate_id = ?", [$userId]),
            'saved_job_count'   => (int) $this->fetchValue("SELECT COUNT(*) FROM saved_jobs WHERE user_id = ?", [$userId]),
            'upcoming_interviews' => (new Interview())->upcomingForCandidate($userId, 5),
            'tier'              => (new Subscription())->tierFor($userId),
        ];
    }
}
