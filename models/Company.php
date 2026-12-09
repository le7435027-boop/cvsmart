<?php

class Company extends BaseModel
{
    protected $table = 'companies';
    protected $fillable = ['name', 'tax_code', 'industry', 'website', 'verified'];

    /** Tìm theo mã số thuế; nếu chưa có thì tạo công ty mới (chưa xác minh). */
    public function findOrCreate(array $data): int
    {
        if (!empty($data['tax_code'])) {
            $existing = $this->findBy('tax_code', $data['tax_code']);
            if ($existing) {
                return (int) $existing['id'];
            }
        }
        $data['verified'] = 0;
        return $this->insert($data);
    }

    /** Công ty của một nhà tuyển dụng (kèm chức danh). */
    public function findByRecruiter(int $userId): ?array
    {
        return $this->fetchOne(
            "SELECT c.*, rp.job_title
             FROM recruiter_profiles rp JOIN companies c ON c.id = rp.company_id
             WHERE rp.user_id = ?",
            [$userId]
        );
    }

    public function setVerified(int $id, bool $verified): void
    {
        $this->run("UPDATE companies SET verified = ? WHERE id = ?", [$verified ? 1 : 0, $id]);
    }

    /** Công ty đang tuyển (cho trang danh sách công ty). */
    public function withOpenJobs(): array
    {
        return $this->fetchAll(
            "SELECT c.*, COUNT(j.id) AS open_jobs
             FROM companies c LEFT JOIN jobs j ON j.company_id = c.id AND j.status = 'open'
             GROUP BY c.id ORDER BY open_jobs DESC, c.name"
        );
    }
}
