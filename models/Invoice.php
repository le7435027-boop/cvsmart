<?php

class Invoice extends BaseModel
{
    protected $table = 'invoices';
    protected $fillable = [
        'invoice_no',
        'user_id',
        'company_id',
        'plan_id',
        'voucher_id',
        'list_amount',
        'discount_amount',
        'amount',
        'vat_included',
        'vat_invoice_requested',
        'payment_method',
        'gateway',
        'gateway_ref',
        'status',
        'note',
        'created_at',
    ];

    public const METHODS  = ['vietqr', 'vnpay', 'momo', 'visa', 'stripe', 'bank_wire'];
    private const GATEWAY = [
        'vietqr' => 'VNPAY / VietQR',
        'vnpay' => 'VNPAY / VietQR',
        'momo' => 'MoMo',
        'visa'   => 'Visa / Mastercard',
        'stripe' => 'Stripe',
        'bank_wire' => null,
    ];

    private function nextInvoiceNo(): string
    {
        do {
            $no = 'INV-' . date('Y') . '-' . random_int(1000, 99999);
        } while ($this->count('invoice_no = ?', [$no]) > 0);
        return $no;
    }

    /**
     * Tạo hoá đơn. Quy ước tính tiền (khớp dữ liệu mẫu):
     *   list_amount     = giá niêm yết
     *   discount_amount = (niêm yết - giá bán) + voucher
     *   amount          = giá bán - voucher
     * Hoá đơn 0đ (gói Free) thành công ngay; còn lại ở trạng thái 'processing' chờ cổng thanh toán/đối soát.
     * Ném RuntimeException nếu voucher hoặc phương thức thanh toán không hợp lệ.
     */
    public function checkout(array $user, array $plan, string $method, ?string $voucherCode = null, bool $vatRequested = false): array
    {
        if (!in_array($method, self::METHODS, true)) {
            throw new RuntimeException('Phương thức thanh toán không hợp lệ.');
        }
        if (empty($plan['is_active'])) {
            throw new RuntimeException('Gói này hiện không được bán.');
        }

        $voucher = null;
        if ($voucherCode !== null && trim($voucherCode) !== '') {
            $voucher = (new Voucher())->findValid($voucherCode);
            if (!$voucher) {
                throw new RuntimeException('Mã giảm giá không tồn tại hoặc đã hết hạn.');
            }
        }

        $list      = (int) $plan['list_price'];
        $sale      = (int) $plan['sale_price'];
        $voucherOff = $voucher ? min((int) $voucher['discount_amount'], $sale) : 0;
        $amount    = $sale - $voucherOff;

        $companyId = null;
        if (in_array($plan['audience'], ['recruiter', 'enterprise'], true)) {
            $company   = (new Company())->findByRecruiter((int) $user['id']);
            $companyId = $company['id'] ?? null;
        }

        $id = $this->insert([
            'invoice_no'            => $this->nextInvoiceNo(),
            'user_id'               => $user['id'],
            'company_id'            => $companyId,
            'plan_id'               => $plan['id'],
            'voucher_id'            => $voucher['id'] ?? null,
            'list_amount'           => $list,
            'discount_amount'       => ($list - $sale) + $voucherOff,
            'amount'                => $amount,
            'vat_included'          => 1,
            'vat_invoice_requested' => $vatRequested ? 1 : 0,
            'payment_method'        => $method,
            'gateway'               => self::GATEWAY[$method],
            'status'                => 'processing',
            'note'                  => $plan['name'],
            'created_at'            => date('Y-m-d H:i:s'),
        ]);

        if ($amount === 0) {
            $this->markSuccess($id);
        }
        return $this->find($id);
    }

    /** Xác nhận đã nhận tiền: hoá đơn → success và kích hoạt gói. */
    public function markSuccess(int $id, ?string $gatewayRef = null): bool
    {
        $inv = $this->find($id);
        if (!$inv || $inv['status'] !== 'processing') {
            return false;
        }
        $plan = (new SubscriptionPlan())->find($inv['plan_id']);

        $this->transaction(function () use ($id, $inv, $plan, $gatewayRef) {
            $this->run("UPDATE invoices SET status = 'success', gateway_ref = COALESCE(?, gateway_ref) WHERE id = ?", [$gatewayRef, $id]);
            (new Subscription())->activate((int) $inv['user_id'], $plan, $id);
            (new Notification())->push((int) $inv['user_id'], 'Thanh toán thành công', 'Gói ' . $plan['name'] . ' đã được kích hoạt.');
        });
        return true;
    }

    public function markFailed(int $id, ?string $note = null): bool
    {
        return $this->run(
            "UPDATE invoices SET status = 'failed', note = COALESCE(?, note) WHERE id = ? AND status = 'processing'",
            [$note, $id]
        )->rowCount() > 0;
    }

    /** Hoàn tiền: số tiền ghi âm (như dữ liệu mẫu), huỷ gói liên quan, đưa người dùng về Free (ứng viên). */
    public function refund(int $id, ?string $note = null): bool
    {
        $inv = $this->find($id);
        if (!$inv || $inv['status'] !== 'success') {
            return false;
        }
        $this->transaction(function () use ($id, $inv, $note) {
            $this->run(
                "UPDATE invoices SET status = 'refunded', amount = ?, note = COALESCE(?, note) WHERE id = ?",
                [-abs((int) $inv['amount']), $note, $id]
            );
            $this->run("UPDATE subscriptions SET status = 'cancelled', auto_renew = 0 WHERE invoice_id = ?", [$id]);

            $audience = $this->fetchValue("SELECT audience FROM subscription_plans WHERE id = ?", [$inv['plan_id']]);
            (new User())->setPlan((int) $inv['user_id'], $audience === 'candidate' ? 1 : null);
            (new Notification())->push(
                (int) $inv['user_id'],
                'Hoàn tiền thành công',
                'Hoá đơn ' . $inv['invoice_no'] .
                    ' đã được hoàn tiền. Vui lòng kiểm tra chi tiết giao dịch trong mục Gói & hoá đơn.'
            );
        });
        return true;
    }

    public function byUser(int $userId): array
    {
        return $this->fetchAll(
            "SELECT i.*, p.name AS plan_name FROM invoices i JOIN subscription_plans p ON p.id = i.plan_id
             WHERE i.user_id = ? ORDER BY i.created_at DESC",
            [$userId]
        );
    }

    public function detail(int $id, ?int $userId = null): ?array
    {
        $sql    = "SELECT i.*, p.name AS plan_name, p.code AS plan_code, p.duration_months, u.full_name, u.email,
                          c.name AS company_name, c.tax_code, v.code AS voucher_code
                   FROM invoices i
                   JOIN subscription_plans p ON p.id = i.plan_id
                   JOIN users u ON u.id = i.user_id
                   LEFT JOIN companies c ON c.id = i.company_id
                   LEFT JOIN vouchers v ON v.id = i.voucher_id
                   WHERE i.id = ?";
        $params = [$id];
        if ($userId !== null) {
            $sql .= " AND i.user_id = ?";
            $params[] = $userId;
        }
        return $this->fetchOne($sql, $params);
    }

    /** Admin: lọc status, method, q (mã hoá đơn/tên/email). */
    public function search(array $f = [], int $page = 1): array
    {
        $where  = ['1=1'];
        $params = [];
        if (!empty($f['status'])) {
            $where[] = 'i.status = ?';
            $params[] = $f['status'];
        }
        if (!empty($f['method'])) {
            $where[] = 'i.payment_method = ?';
            $params[] = $f['method'];
        }
        if (!empty($f['q'])) {
            $where[] = '(i.invoice_no LIKE ? OR u.full_name LIKE ? OR u.email LIKE ?)';
            array_push($params, "%{$f['q']}%", "%{$f['q']}%", "%{$f['q']}%");
        }
        $sql = "SELECT i.*, p.name AS plan_name, u.full_name, u.email
                FROM invoices i
                JOIN subscription_plans p ON p.id = i.plan_id
                JOIN users u ON u.id = i.user_id
                WHERE " . implode(' AND ', $where) . " ORDER BY i.created_at DESC, i.id DESC";
        return $this->paginate($sql, $params, $page);
    }
}
