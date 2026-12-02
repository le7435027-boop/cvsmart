<?php

class Interview extends BaseModel
{
    protected $table = 'interviews';
    protected $fillable = ['application_id', 'round', 'interviewer_name', 'mode', 'scheduled_at', 'score', 'feedback', 'csat'];

    public function byApplication(int $applicationId): array
    {
        return $this->fetchAll("SELECT * FROM interviews WHERE application_id = ? ORDER BY scheduled_at", [$applicationId]);
    }

    /** Đặt lịch phỏng vấn (kiểm tra hồ sơ thuộc tin của nhà tuyển dụng) và báo cho ứng viên. */
    public function schedule(int $applicationId, int $recruiterId, array $data): ?int
    {
        $app = $this->fetchOne(
            "SELECT a.candidate_id, j.title FROM applications a JOIN jobs j ON j.id = a.job_id
             WHERE a.id = ? AND j.recruiter_id = ?",
            [$applicationId, $recruiterId]
        );
        if (!$app) return null;

        $id = $this->insert([
            'application_id'   => $applicationId,
            'round'            => $data['round'],
            'interviewer_name' => $data['interviewer_name'] ?? null,
            'mode'             => ($data['mode'] ?? 'online') === 'offline' ? 'offline' : 'online',
            'scheduled_at'     => date('Y-m-d H:i:s', strtotime($data['scheduled_at'])),
        ]);
        (new Notification())->push(
            (int) $app['candidate_id'],
            'Lịch phỏng vấn mới',
            'Bạn có lịch phỏng vấn ' . $data['round'] . ' cho vị trí ' . $app['title'] . ' lúc ' . date('H:i d/m/Y', strtotime($data['scheduled_at'])) . '.'
        );
        return $id;
    }

    /** Ghi điểm + nhận xét sau phỏng vấn. */
    public function saveResult(int $id, int $recruiterId, ?float $score, ?string $feedback): bool
    {
        return $this->run(
            "UPDATE interviews i
             JOIN applications a ON a.id = i.application_id
             JOIN jobs j ON j.id = a.job_id
             SET i.score = ?, i.feedback = ?
             WHERE i.id = ? AND j.recruiter_id = ?",
            [$score, $feedback, $id, $recruiterId]
        )->rowCount() > 0;
    }

    public function upcomingForRecruiter(int $recruiterId, int $limit = 10): array
    {
        $limit = max(1, min(100, $limit));
        return $this->fetchAll(
            "SELECT i.*, u.full_name AS candidate_name, j.title AS job_title, a.id AS application_id
             FROM interviews i
             JOIN applications a ON a.id = i.application_id
             JOIN jobs j ON j.id = a.job_id
             JOIN users u ON u.id = a.candidate_id
             WHERE j.recruiter_id = ? AND i.scheduled_at >= NOW()
             ORDER BY i.scheduled_at LIMIT $limit",
            [$recruiterId]
        );
    }

    public function upcomingForCandidate(int $candidateId, int $limit = 10): array
    {
        $limit = max(1, min(100, $limit));
        return $this->fetchAll(
            "SELECT i.*, j.title AS job_title, c.name AS company_name
             FROM interviews i
             JOIN applications a ON a.id = i.application_id
             JOIN jobs j ON j.id = a.job_id
             JOIN companies c ON c.id = j.company_id
             WHERE a.candidate_id = ? AND i.scheduled_at >= NOW()
             ORDER BY i.scheduled_at LIMIT $limit",
            [$candidateId]
        );
    }
}
