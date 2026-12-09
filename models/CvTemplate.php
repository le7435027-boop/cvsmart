<?php

class CvTemplate extends BaseModel
{
    protected $table = 'cv_templates';
    protected $fillable = [
        'code', 'name', 'description', 'column_layout', 'access_tier', 'ats_score', 'usage_count',
        'status', 'thumbnail_file', 'css_layout', 'version', 'updated_by', 'updated_at',
    ];

    /** Thư viện mẫu công khai. Lọc: tier, layout, industry_id, q. */
    public function published(array $f = []): array
    {
        return $this->listing(array_merge($f, ['status' => 'published']));
    }

    /** Danh sách cho admin (mọi trạng thái). */
    public function listing(array $f = []): array
    {
        $where  = ['1=1'];
        $params = [];
        if (!empty($f['status']))  { $where[] = 't.status = ?';        $params[] = $f['status']; }
        if (!empty($f['tier']))    { $where[] = 't.access_tier = ?';   $params[] = $f['tier']; }
        if (!empty($f['layout']))  { $where[] = 't.column_layout = ?'; $params[] = $f['layout']; }
        if (!empty($f['q']))       { $where[] = '(t.name LIKE ? OR t.code LIKE ?)'; array_push($params, "%{$f['q']}%", "%{$f['q']}%"); }
        if (!empty($f['industry_id'])) {
            $where[]  = 'EXISTS (SELECT 1 FROM cv_template_industries x WHERE x.template_id = t.id AND x.industry_id = ?)';
            $params[] = (int) $f['industry_id'];
        }

        return $this->fetchAll(
            "SELECT t.*,
                    (SELECT GROUP_CONCAT(i.name ORDER BY i.name SEPARATOR ', ')
                       FROM cv_template_industries ti JOIN industries i ON i.id = ti.industry_id
                      WHERE ti.template_id = t.id) AS industry_names
             FROM cv_templates t
             WHERE " . implode(' AND ', $where) . "
             ORDER BY t.usage_count DESC, t.id",
            $params
        );
    }

    /** Tên ngành nghề đã gắn với một mẫu CV. */
    public function industryNames(int $templateId): array
    {
        return array_column(
            $this->fetchAll(
                "SELECT i.name
                   FROM cv_template_industries ti
                   JOIN industries i ON i.id = ti.industry_id
                  WHERE ti.template_id = ?
                  ORDER BY i.name ASC",
                [$templateId]
            ),
            'name'
        );
    }

    public function industryIds(int $templateId): array
    {
        return array_map('intval', array_column(
            $this->fetchAll("SELECT industry_id FROM cv_template_industries WHERE template_id = ?", [$templateId]),
            'industry_id'
        ));
    }

    /** Tạo/cập nhật mẫu + ngành áp dụng. Trả về id. */
    public function saveWithIndustries(?int $id, array $data, array $industryIds, int $adminId): int
    {
        return $this->transaction(function () use ($id, $data, $industryIds, $adminId) {
            $data['updated_by'] = $adminId;
            $data['updated_at'] = date('Y-m-d H:i:s');

            if ($id) {
                $this->update($id, $data);
            } else {
                $id = $this->insert($data);
            }

            $this->run("DELETE FROM cv_template_industries WHERE template_id = ?", [$id]);
            foreach (Skill::cleanIds($industryIds) as $iid) {
                $this->run("INSERT INTO cv_template_industries (template_id, industry_id) VALUES (?, ?)", [$id, $iid]);
            }
            return (int) $id;
        });
    }

    public function codeExists(string $code, ?int $exceptId = null): bool
    {
        return $this->count('code = ? AND id <> ?', [$code, $exceptId ?? 0]) > 0;
    }

    public function incrementUsage(int $id): void
    {
        $this->run("UPDATE cv_templates SET usage_count = usage_count + 1 WHERE id = ?", [$id]);
    }

    public function inUse(int $id): bool
    {
        return (int) $this->fetchValue("SELECT COUNT(*) FROM cvs WHERE template_id = ?", [$id]) > 0;
    }

    /** Hạng truy cập của người dùng có được dùng mẫu $tier hay không. */
    public static function tierAllows(string $userTier, string $templateTier): bool
    {
        $rank = ['free' => 0, 'pro_vip' => 1, 'enterprise' => 2];
        return ($rank[$userTier] ?? 0) >= ($rank[$templateTier] ?? 0);
    }
}
