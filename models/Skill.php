<?php

class Skill extends BaseModel
{
    protected $table = 'skills';
    protected $fillable = ['name', 'category'];

    /** Kỹ năng nhóm theo category: ['Backend' => [[id,name,...], ...], ...] */
    public function grouped(): array
    {
        $out = [];
        foreach ($this->all('category ASC, name ASC') as $s) {
            $out[$s['category']][] = $s;
        }
        return $out;
    }

    public function search(string $q, int $limit = 10): array
    {
        $limit = max(1, min(50, $limit));
        return $this->fetchAll("SELECT * FROM skills WHERE name LIKE ? ORDER BY name LIMIT $limit", ["%$q%"]);
    }

    /** Chuẩn hoá mảng id từ form: chỉ giữ số nguyên dương, bỏ trùng. */
    public static function cleanIds($ids): array
    {
        return array_values(array_unique(array_filter(array_map('intval', (array) $ids), fn($i) => $i > 0)));
    }
}
