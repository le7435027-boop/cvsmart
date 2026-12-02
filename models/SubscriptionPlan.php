<?php

class SubscriptionPlan extends BaseModel
{
    protected $table = 'subscription_plans';
    protected $fillable = [
        'code', 'name', 'audience', 'product_type', 'duration_months',
        'list_price', 'sale_price', 'seats', 'description', 'is_active',
    ];

    /** Gói đang bán, lọc theo đối tượng: candidate | recruiter | enterprise. */
    public function active(?string $audience = null): array
    {
        $sql    = "SELECT * FROM subscription_plans WHERE is_active = 1";
        $params = [];
        if ($audience) {
            $sql .= " AND audience = ?";
            $params[] = $audience;
        }
        return $this->fetchAll($sql . " ORDER BY sale_price, id", $params);
    }

    public function codeExists(string $code, ?int $exceptId = null): bool
    {
        return $this->count('code = ? AND id <> ?', [$code, $exceptId ?? 0]) > 0;
    }

    public function hasInvoices(int $id): bool
    {
        return (int) $this->fetchValue("SELECT COUNT(*) FROM invoices WHERE plan_id = ?", [$id]) > 0;
    }
}
