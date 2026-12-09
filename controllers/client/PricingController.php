<?php

class PricingController extends Controller
{
    // Bảng giá
    public function index()
    {
        $plans = new SubscriptionPlan();
        $this->render('client/pricing/index', [
            'candidatePlans'  => $plans->active('candidate'),
            'recruiterPlans'  => $plans->active('recruiter'),
            'enterprisePlans' => $plans->active('enterprise'),
        ], 'Bảng giá');
    }

    // GET ?plan=ID: trang thanh toán | POST: tạo hoá đơn
    public function checkout()
    {
        $plan = (new SubscriptionPlan())->find($this->intInput('plan'));
        if (!$plan || !$plan['is_active']) {
            $this->notFound('Gói dịch vụ không tồn tại.');
        }
        $this->assertPlanMatchesRole($plan);

        if ($this->isPost()) {
            $this->createInvoice($plan);
            return;
        }

        $this->render('client/pricing/checkout', [
            'plan'    => $plan,
            'methods' => Invoice::METHODS,
        ], 'Thanh toán');
    }

    private function createInvoice(array $plan): void
    {
        $user = (new User())->findWithRole($this->userId());
        try {
            $invoice = (new Invoice())->checkout(
                $user,
                $plan,
                (string) $this->input('payment_method', ''),
                $this->input('voucher_code'),
                !empty($_POST['vat_invoice_requested'])
            );
        } catch (RuntimeException $e) {
            $_SESSION['_old'] = $_POST;
            flash('error', $e->getMessage());
            $this->redirect('checkout', ['plan' => $plan['id']]);
        }

        flash('success', $invoice['status'] === 'success'
            ? 'Gói đã được kích hoạt.'
            : 'Hoá đơn đã được tạo. Vui lòng hoàn tất thanh toán để kích hoạt gói.');
        $this->redirect('checkoutSuccess', [
            'id' => $invoice['id']
        ]);
    }

    // JSON (POST): kiểm tra mã giảm giá khi nhập ở trang thanh toán
    public function checkVoucher()
    {
        $v = (new Voucher())->findValid((string) $this->input('code', ''));
        $this->json($v
            ? ['valid' => true, 'discount' => (int) $v['discount_amount'], 'note' => $v['audience_note']]
            : ['valid' => false]);
    }

    // Lịch sử hoá đơn + gói hiện tại
    public function billing()
    {
        $sub = new Subscription();
        $this->render('client/pricing/billing', [
            'current'       => $sub->activeFor($this->userId()),
            'subscriptions' => $sub->history($this->userId()),
            'invoices'      => (new Invoice())->byUser($this->userId()),
        ], 'Gói & hoá đơn');
    }

    public function invoice()
    {
        $invoice = (new Invoice())->detail($this->intInput('id'), $this->userId());
        if (!$invoice) {
            $this->notFound('Hoá đơn không tồn tại.');
        }
        $this->render('client/pricing/invoice', ['invoice' => $invoice], 'Hoá đơn ' . $invoice['invoice_no']);
    }

    // POST: bật/tắt tự gia hạn  |  huỷ gói (action=cancel)
    public function manageSubscription()
    {
        $sub = new Subscription();
        $id  = $this->intInput('id');
        if ($this->input('do') === 'cancel') {
            $sub->cancel($id, $this->userId());
            flash('success', 'Đã huỷ gói. Quyền lợi vẫn được giữ đến hết hạn nếu bạn chưa nhận hoàn tiền.');
        } else {
            $sub->setAutoRenew($id, $this->userId(), !empty($_POST['auto_renew']));
            flash('success', 'Đã cập nhật tự động gia hạn.');
        }
        $this->redirect('billing');
    }

    // Ứng viên chỉ mua gói candidate; nhà tuyển dụng mua gói recruiter/enterprise
    private function assertPlanMatchesRole(array $plan): void
    {
        $role = auth()['role_code'];
        $ok   = ($role === 'candidate' && $plan['audience'] === 'candidate')
            || ($role === 'recruiter' && in_array($plan['audience'], ['recruiter', 'enterprise'], true));
        if (!$ok) {
            $this->forbidden('Tài khoản của bạn không thể mua gói này.');
        }
    }
    // POST: xác nhận đã thanh toán (giả lập cổng thanh toán) → hoá đơn success, kích hoạt gói
    public function pay()
    {
        $invoice = (new Invoice())->detail($this->intInput('id'), $this->userId());
        if (!$invoice) {
            $this->notFound('Hoá đơn không tồn tại.');
        }
        $ref = 'SIM-' . strtoupper(bin2hex(random_bytes(4)));
        if ((new Invoice())->markSuccess((int) $invoice['id'], $ref)) {
            flash('success', 'Thanh toán thành công. Gói đã được kích hoạt.');
        } else {
            flash('error', 'Hoá đơn này không còn ở trạng thái chờ thanh toán.');
        }
        $this->redirect('checkoutSuccess', ['id' => $invoice['id']]);
    }

    // POST: người dùng huỷ giao dịch đang chờ → hoá đơn failed
    public function cancelPayment()
    {
        $invoice = (new Invoice())->detail($this->intInput('id'), $this->userId());
        if (!$invoice) {
            $this->notFound('Hoá đơn không tồn tại.');
        }
        if ((new Invoice())->markFailed((int) $invoice['id'], 'Người dùng huỷ thanh toán')) {
            flash('success', 'Đã huỷ giao dịch.');
        } else {
            flash('error', 'Chỉ huỷ được hoá đơn đang chờ thanh toán.');
        }
        $this->redirect('checkoutSuccess', ['id' => $invoice['id']]);
    }

    // Trang kết quả thanh toán
    public function checkoutSuccess()
    {
        $invoice = (new Invoice())->detail(
            $this->intInput('id'),
            $this->userId()
        );

        if (!$invoice) {
            $this->notFound('Hoá đơn không tồn tại.');
        }

        $this->render(
            'client/pricing/checkoutSuccess',
            ['invoice' => $invoice],
            'Kết quả thanh toán'
        );
    }
}
