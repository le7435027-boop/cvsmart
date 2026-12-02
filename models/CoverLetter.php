<?php

class CoverLetter extends BaseModel
{
    protected $table = 'cover_letters';
    protected $fillable = ['user_id', 'job_id', 'title', 'content', 'created_at'];

    public function byUser(int $userId): array
    {
        return $this->fetchAll(
            "SELECT cl.*, j.title AS job_title, c.name AS company_name
             FROM cover_letters cl
             LEFT JOIN jobs j ON j.id = cl.job_id
             LEFT JOIN companies c ON c.id = j.company_id
             WHERE cl.user_id = ? ORDER BY cl.created_at DESC",
            [$userId]
        );
    }

    public function findOwned(int $id, int $userId): ?array
    {
        return $this->fetchOne("SELECT * FROM cover_letters WHERE id = ? AND user_id = ?", [$id, $userId]);
    }

    public function deleteOwned(int $id, int $userId): bool
    {
        return $this->run("DELETE FROM cover_letters WHERE id = ? AND user_id = ?", [$id, $userId])->rowCount() > 0;
    }
}
