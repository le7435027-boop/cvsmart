<?php

class Subscription extends BaseModel
{
    protected $table = 'subscriptions';
    protected $fillable = ['user_id', 'plan_id', 'invoice_id', 'started_at', 'expires_at', 'auto_renew', 'status'];

    /** Gói đang có hiệu lực của người dùng (kèm thông tin gói), hoặc null. */
    public function activeFor(int $userId): ?array
    {
        return $this->fetchOne(
            "SELECT s.*, p.code AS plan_code, p.name AS plan_name, p.audience, p.sale_price, p.seats
             FROM subscriptions s JOIN subscription_plans p ON p.id = s.plan_id
             WHERE s.user_id = ? AND s.status = 'active' AND (s.expires_at IS NULL OR s.expires_at >= NOW())
             ORDER BY s.started_at DESC, s.id DESC LIMIT 1",
            [$userId]
        );
    }

    public function history(int $userId): array
    {
        return $this->fetchAll(
            "SELECT s.*, p.name AS plan_name, i.invoice_no
             FROM subscriptions s
             JOIN subscription_plans p ON p.id = s.plan_id
             LEFT JOIN invoices i ON i.id = s.invoice_id
             WHERE s.user_id = ? ORDER BY s.started_at DESC",
            [$userId]
        );
    }

    /**
     * Hạng truy cập mẫu CV của người dùng: free | pro_vip | enterprise.
     * Ưu tiên gói trong bảng subscriptions; nếu người dùng chưa từng có subscription nào
     * thì dựa vào users.plan_id.
     */
    public function tierFor(int $userId): string
    {
        $plan = $this->activeFor($userId);

        if (!$plan) {
            $hasAny = $this->count('user_id = ?', [$userId]) > 0;
            if ($hasAny) return 'free';   // đã từng có gói nhưng hết hạn/huỷ
            $plan = $this->fetchOne(
                "SELECT p.audience, p.sale_price FROM users u
                 JOIN subscription_plans p ON p.id = u.plan_id WHERE u.id = ?",
                [$userId]
            );
        }

        if (!$plan) return 'free';
        if ($plan['audience'] === 'enterprise') return 'enterprise';
        return ((int) $plan['sale_price'] > 0) ? 'pro_vip' : 'free';
    }

    /** Kích hoạt gói sau khi hoá đơn thanh toán thành công. */
    public function activate(int $userId, array $plan, int $invoiceId): int
    {
        $now     = date('Y-m-d H:i:s');
        $months  = (int) ($plan['duration_months'] ?: 12);
        $expires = date('Y-m-d H:i:s', strtotime("+$months months"));

        $this->run("UPDATE subscriptions SET status = 'expired' WHERE user_id = ? AND status = 'active'", [$userId]);
        $id = $this->insert([
            'user_id'    => $userId,
            'plan_id'    => $plan['id'],
            'invoice_id' => $invoiceId,
            'started_at' => $now,
            'expires_at' => $expires,
            'auto_renew' => 0,
            'status'     => 'active',
        ]);
        (new User())->setPlan($userId, (int) $plan['id']);
        return $id;
    }

    public function setAutoRenew(int $id, int $userId, bool $on): void
    {
        $this->run("UPDATE subscriptions SET auto_renew = ? WHERE id = ? AND user_id = ?", [$on ? 1 : 0, $id, $userId]);
    }

    public function cancel(int $id, int $userId): void
    {
        $this->run("UPDATE subscriptions SET status = 'cancelled', auto_renew = 0 WHERE id = ? AND user_id = ?", [$id, $userId]);
    }
}
