<?php

class Voucher extends BaseModel
{
    protected $table = 'vouchers';
    protected $fillable = ['code', 'discount_amount', 'audience_note', 'expires_at', 'is_active'];

    /** Voucher còn hiệu lực (đang bật và chưa hết hạn), hoặc null. */
    public function findValid(string $code): ?array
    {
        return $this->fetchOne(
            "SELECT * FROM vouchers
             WHERE code = ? AND is_active = 1 AND (expires_at IS NULL OR expires_at >= NOW())",
            [strtoupper(trim($code))]
        );
    }

    public function codeExists(string $code, ?int $exceptId = null): bool
    {
        return $this->count('code = ? AND id <> ?', [strtoupper(trim($code)), $exceptId ?? 0]) > 0;
    }

    public function hasInvoices(int $id): bool
    {
        return (int) $this->fetchValue("SELECT COUNT(*) FROM invoices WHERE voucher_id = ?", [$id]) > 0;
    }
}
