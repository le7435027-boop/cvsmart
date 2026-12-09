<?php

/**
 * View: client/pricing/checkoutSuccess
 *
 * Dữ liệu truyền vào:
 * - $invoice: kết quả Invoice::detail(), gồm invoice_no, plan_name, plan_code,
 *   duration_months, list_amount, discount_amount, amount, payment_method,
 *   gateway, gateway_ref, status, created_at, voucher_code.
 *
 * Lưu ý: chỉ hiển thị trạng thái thành công khi invoices.status = success.
 */
$invoice = is_array($invoice ?? null) ? $invoice : [];

$esc = static fn($value): string => e((string) ($value ?? ''));
$money = static fn($value): string => number_format((float) ($value ?? 0), 0, ',', '.') . ' VNĐ';

$status = (string) ($invoice['status'] ?? 'processing');
$isSuccess = $status === 'success';
$isFailed = $status === 'failed';
$isRefunded = $status === 'refunded';

$statusLabels = [
    'success'   => 'Đã thanh toán',
    'processing' => 'Đang xử lý',
    'failed'    => 'Thanh toán thất bại',
    'refunded'  => 'Đã hoàn tiền',
];
$statusLabel = $statusLabels[$status] ?? 'Chưa xác định';

$methodLabels = [
    'vietqr'    => 'VietQR',
    'vnpay'     => 'Ví VNPAY',
    'momo'      => 'Ví MoMo',
    'visa'      => 'Thẻ Visa / Mastercard',
    'stripe'    => 'Stripe',
    'bank_wire' => 'Chuyển khoản ngân hàng',
];

$planName = (string) ($invoice['plan_name'] ?? $invoice['note'] ?? 'Gói dịch vụ CVSmart AI');
$duration = max(0, (int) ($invoice['duration_months'] ?? 0));
$durationLabel = $duration > 0
    ? ($duration >= 12 && $duration % 12 === 0
        ? (int) ($duration / 12) . ' năm'
        : $duration . ' tháng')
    : 'Theo gói đã chọn';

$listAmount = (int) ($invoice['list_amount'] ?? 0);
$discountAmount = max(0, (int) ($invoice['discount_amount'] ?? 0));
$paidAmount = abs((int) ($invoice['amount'] ?? 0));
$paymentMethod = $methodLabels[$invoice['payment_method'] ?? ''] ?? 'Chưa xác định';
$invoiceNo = (string) ($invoice['invoice_no'] ?? '');
$paidAt = !empty($invoice['created_at'])
    ? date('d/m/Y H:i', strtotime((string) $invoice['created_at']))
    : 'Đang cập nhật';

$role = (string) (auth()['role_code'] ?? '');
$primaryUrl = $role === 'candidate'
    ? url('candidate/cvs/create')
    : ($role === 'recruiter' ? url('recruiter/dashboard') : url('billing'));
$primaryLabel = $role === 'candidate' ? 'Bắt đầu tạo CV với AI' : 'Đến trang tổng quan';
?>
<style>
    .checkout-success {
        --cs-primary: #3929dc;
        --cs-purple: #762ce8;
        --cs-ink: #171d35;
        --cs-muted: #777b91;
        color: var(--cs-ink);
        padding: 12px 0 30px;
    }

    .checkout-success * {
        box-sizing: border-box;
    }

    .checkout-success .cs-shell {
        max-width: 1120px;
        margin: 0 auto;
    }

    .checkout-success .cs-topbar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 14px;
        flex-wrap: wrap;
        padding: 14px 20px;
        margin-bottom: 24px;
        background: #f5f4ff;
        border: 1px solid #e9e6ff;
        border-radius: 14px;
    }

    .checkout-success .cs-brand {
        font-weight: 800;
        color: var(--cs-ink);
        letter-spacing: -.4px;
    }

    .checkout-success .cs-brand span {
        color: var(--cs-primary);
    }

    .checkout-success .cs-toplinks {
        display: flex;
        gap: 18px;
        flex-wrap: wrap;
    }

    .checkout-success a {
        text-decoration: none;
    }

    .checkout-success .cs-toplinks a {
        color: #555a70;
        font-size: 13px;
    }

    .checkout-success .cs-steps {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 0;
        margin: 0 auto 22px;
        padding: 12px 16px;
        max-width: 860px;
        border: 1px dashed #a9a1ff;
        border-radius: 8px;
        color: #777b91;
        font-size: 12px;
    }

    .checkout-success .cs-step {
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .checkout-success .cs-step+.cs-step:before {
        content: "";
        width: 52px;
        height: 1px;
        background: #d7d2ff;
        margin: 0 12px;
    }

    .checkout-success .cs-step-dot {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 20px;
        height: 20px;
        border-radius: 50%;
        background: #e8e5ff;
        color: var(--cs-primary);
        font-weight: 700;
    }

    .checkout-success .cs-step.active {
        color: var(--cs-primary);
        font-weight: 700;
    }

    .checkout-success .cs-step.active .cs-step-dot {
        color: #fff;
        background: var(--cs-primary);
    }

    .checkout-success .cs-hero {
        text-align: center;
        padding: 34px 20px 30px;
        margin-bottom: 22px;
        border: 1px dashed #a9a1ff;
        border-radius: 8px;
        background: #fff;
    }

    .checkout-success .cs-check {
        width: 58px;
        height: 58px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 18px;
        border-radius: 50%;
        color: #fff;
        background: #13866c;
        box-shadow: 0 0 0 10px #e7f5f0;
        font-size: 28px;
    }

    .checkout-success .cs-hero h1 {
        margin: 0 0 10px;
        font-size: clamp(25px, 3vw, 34px);
        font-weight: 800;
        letter-spacing: -1px;
    }

    .checkout-success .cs-hero p {
        color: var(--cs-muted);
        margin: 0 auto 14px;
        max-width: 620px;
        font-size: 14px;
    }

    .checkout-success .cs-status {
        display: inline-block;
        padding: 6px 13px;
        border-radius: 30px;
        color: #08785d;
        background: #e7f6f0;
        font-size: 11px;
        font-weight: 800;
    }

    .checkout-success .cs-status.pending {
        color: #936000;
        background: #fff4d8;
    }

    .checkout-success .cs-status.failed {
        color: #a52834;
        background: #fdebed;
    }

    .checkout-success .cs-actions {
        display: flex;
        justify-content: center;
        gap: 10px;
        flex-wrap: wrap;
        margin-top: 20px;
    }

    .checkout-success .cs-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 9px;
        min-height: 42px;
        padding: 10px 18px;
        border-radius: 9px;
        font-size: 13px;
        font-weight: 700;
        border: 1px solid #dedafc;
        color: var(--cs-ink);
        background: #fff;
    }

    .checkout-success .cs-btn.primary {
        color: #fff;
        background: var(--cs-primary);
        border-color: var(--cs-primary);
    }

    .checkout-success .cs-columns {
        display: grid;
        grid-template-columns: 1.08fr .92fr;
        gap: 18px;
    }

    .checkout-success .cs-card {
        background: #fff;
        border: 1px solid #e9e8f2;
        border-radius: 16px;
        padding: 22px;
        box-shadow: 0 8px 28px rgba(32, 28, 88, .045);
    }

    .checkout-success .cs-card h2 {
        font-size: 17px;
        font-weight: 800;
        margin: 0 0 20px;
    }

    .checkout-success .cs-row {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 14px;
        padding: 10px 0;
        font-size: 13px;
        border-bottom: 1px solid #f0eff6;
    }

    .checkout-success .cs-row:last-of-type {
        border-bottom: 0;
    }

    .checkout-success .cs-row span {
        color: var(--cs-muted);
    }

    .checkout-success .cs-row strong {
        text-align: right;
        overflow-wrap: anywhere;
    }

    .checkout-success .cs-total {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        padding: 17px;
        margin: 14px 0;
        border-radius: 12px;
        background: #f3f1ff;
    }

    .checkout-success .cs-total small {
        display: block;
        color: var(--cs-muted);
        margin-top: 4px;
    }

    .checkout-success .cs-total strong {
        color: var(--cs-primary);
        font-size: clamp(19px, 2vw, 25px);
        font-weight: 800;
        text-align: right;
    }

    .checkout-success .cs-perks {
        min-height: 100%;
        padding: 26px;
        border-radius: 18px;
        color: #fff;
        background: linear-gradient(135deg, #3921ce 0%, #762ce8 100%);
    }

    .checkout-success .cs-perks .cs-tag {
        display: inline-block;
        padding: 6px 10px;
        border-radius: 6px;
        background: rgba(255, 255, 255, .17);
        font-size: 10px;
        font-weight: 800;
    }

    .checkout-success .cs-perks h2 {
        margin: 18px 0 12px;
        color: #fff;
        font-size: 23px;
        line-height: 1.35;
    }

    .checkout-success .cs-perks p {
        color: rgba(255, 255, 255, .78);
        font-size: 12px;
        line-height: 1.7;
    }

    .checkout-success .cs-perks ul {
        list-style: none;
        padding: 0;
        margin: 18px 0 0;
    }

    .checkout-success .cs-perks li {
        display: flex;
        gap: 10px;
        margin: 13px 0;
        font-size: 12px;
        color: #fff;
    }

    .checkout-success .cs-perks li:before {
        content: "✓";
        font-weight: 800;
    }

    .checkout-success .cs-help {
        margin-top: 20px;
        padding: 14px;
        text-align: center;
        border: 1px dashed #a9a1ff;
        border-radius: 8px;
        color: var(--cs-muted);
        font-size: 12px;
    }

    .checkout-success .cs-help a {
        color: var(--cs-primary);
        font-weight: 700;
    }

    .checkout-success .cs-footer {
        display: flex;
        justify-content: space-between;
        gap: 12px;
        flex-wrap: wrap;
        padding: 22px 4px 0;
        margin-top: 22px;
        border-top: 1px solid #ecebf4;
        color: var(--cs-muted);
        font-size: 11px;
    }

    .checkout-success .cs-footer-links {
        display: flex;
        gap: 18px;
        flex-wrap: wrap;
    }

    .checkout-success .cs-footer a {
        color: var(--cs-muted);
    }

    @media(max-width:767.98px) {
        .checkout-success .cs-columns {
            grid-template-columns: 1fr;
        }

        .checkout-success .cs-card {
            padding: 18px;
        }

        .checkout-success .cs-steps {
            font-size: 10px;
            padding: 10px 6px;
        }

        .checkout-success .cs-step+.cs-step:before {
            width: 18px;
            margin: 0 5px;
        }

        .checkout-success .cs-toplinks {
            gap: 10px;
        }

        .checkout-success .cs-perks {
            min-height: auto;
        }
    }
</style>

<div class="col-12 checkout-success">
    <div class="cs-shell">
        <header class="cs-topbar">
            <div class="cs-brand">✦ CVSmart<span>.AI</span> <small class="text-muted fw-normal">CAREER SUITE</small></div>
            <nav class="cs-toplinks" aria-label="Điều hướng">
                <a href="<?= $esc(url('billing')) ?>">Gói &amp; hoá đơn</a>
                <a href="<?= $esc(url('pricing')) ?>">Bảng giá</a>
                <a href="<?= $esc(url($role === 'recruiter' ? 'recruiter/dashboard' : 'candidate/dashboard')) ?>">Tổng quan</a>
            </nav>
        </header>

        <div class="cs-steps" aria-label="Tiến trình thanh toán">
            <div class="cs-step"><span class="cs-step-dot">✓</span> Chọn gói Pro</div>
            <div class="cs-step"><span class="cs-step-dot">✓</span> Thanh toán</div>
            <div class="cs-step active"><span class="cs-step-dot"><?= $isSuccess ? '✓' : '3' ?></span> Hoàn tất</div>
        </div>

        <section class="cs-hero">
            <div class="cs-check" style="<?= !$isSuccess ? 'background:' . ($isFailed || $isRefunded ? '#b54752' : '#c28a18') . ';' : '' ?>">
                <?= $isSuccess ? '✓' : ($isFailed || $isRefunded ? '!' : '…') ?>
            </div>
            <h1>
                <?php if ($isSuccess): ?>
                    Thanh toán thành công!
                <?php elseif ($isFailed): ?>
                    Thanh toán chưa thành công
                <?php elseif ($isRefunded): ?>
                    Giao dịch đã được hoàn tiền
                <?php else: ?>
                    Đang chờ xác nhận thanh toán
                <?php endif; ?>
            </h1>
            <p>
                <?php if ($isSuccess): ?>
                    Chúc mừng bạn! Gói <?= $esc($planName) ?> đã được kích hoạt và sẵn sàng sử dụng.
                <?php elseif ($isFailed): ?>
                    Giao dịch chưa được ghi nhận thành công. Bạn có thể kiểm tra lại hoá đơn hoặc thực hiện thanh toán khác.
                <?php elseif ($isRefunded): ?>
                    Hoá đơn này đã được hoàn tiền. Quyền lợi của gói có thể không còn hiệu lực.
                <?php else: ?>
                    Hoá đơn đã được tạo. Quyền lợi gói dịch vụ chỉ được kích hoạt sau khi hệ thống xác nhận đã nhận tiền.
                <?php endif; ?>
            </p>
            <span class="cs-status <?= $isSuccess ? '' : ($isFailed || $isRefunded ? 'failed' : 'pending') ?>">
                <?= $isSuccess ? '✓ ' : '' ?><?= $esc($statusLabel) ?>
            </span>
            <div class="cs-actions">
                <?php if ($isSuccess): ?>
                    <a class="cs-btn primary" href="<?= $esc($primaryUrl) ?>"><?= $esc($primaryLabel) ?> <span>→</span></a>
                <?php elseif ($isFailed): ?>
                    <a class="cs-btn primary" href="<?= $esc(url('pricing')) ?>">Thử thanh toán lại <span>→</span></a>
                <?php else: ?>
                    <?php $invId = (int) ($invoice['id'] ?? 0); ?>
                    <form method="post" action="<?= $esc(url('checkout/pay')) ?>" style="display:inline">
                        <?= csrf_field() ?>
                        <input type="hidden" name="id" value="<?= $invId ?>">
                        <button type="submit" class="cs-btn primary" style="border:0;cursor:pointer;font:inherit">Thanh toán ngay <span>→</span></button>
                    </form>
                    <form method="post" action="<?= $esc(url('checkout/cancel')) ?>" style="display:inline"
                          onsubmit="return confirm('Huỷ giao dịch này?');">
                        <?= csrf_field() ?>
                        <input type="hidden" name="id" value="<?= $invId ?>">
                        <button type="submit" class="cs-btn" style="cursor:pointer;font:inherit">Huỷ giao dịch</button>
                    </form>
                    <a class="cs-btn" href="<?= $esc(url('billing/invoice', ['id' => $invId])) ?>">Xem hoá đơn</a>
                <?php endif; ?>
                <a class="cs-btn" href="<?= $esc(url('billing')) ?>">Về trang gói &amp; hoá đơn</a>
            </div>
        </section>

        <div class="cs-columns">
            <section class="cs-card">
                <div class="d-flex justify-content-between align-items-center gap-2 mb-3">
                    <h2 class="mb-0">Chi tiết thanh toán</h2>
                    <span class="cs-status <?= $isSuccess ? '' : 'pending' ?>"><?= $esc($statusLabel) ?></span>
                </div>
                <div class="cs-row">
                    <span>Gói dịch vụ</span>
                    <strong><?= $esc($planName) ?></strong>
                </div>
                <div class="cs-row">
                    <span>Thời hạn</span>
                    <strong><?= $esc($durationLabel) ?></strong>
                </div>
                <?php if ($invoiceNo !== ''): ?>
                    <div class="cs-row">
                        <span>Mã hoá đơn</span>
                        <strong><?= $esc($invoiceNo) ?></strong>
                    </div>
                <?php endif; ?>
                <div class="cs-row">
                    <span>Giá niêm yết</span>
                    <strong><?= $money($listAmount) ?></strong>
                </div>
                <?php if ($discountAmount > 0): ?>
                    <div class="cs-row">
                        <span>Ưu đãi / giảm giá<?= !empty($invoice['voucher_code']) ? ' (' . $esc($invoice['voucher_code']) . ')' : '' ?></span>
                        <strong class="text-success">-<?= $money($discountAmount) ?></strong>
                    </div>
                <?php endif; ?>
                <div class="cs-row">
                    <span>Phương thức</span>
                    <strong><?= $esc($paymentMethod) ?></strong>
                </div>
                <div class="cs-row">
                    <span>Thời gian tạo hoá đơn</span>
                    <strong><?= $esc($paidAt) ?></strong>
                </div>
                <?php if (!empty($invoice['gateway_ref'])): ?>
                    <div class="cs-row">
                        <span>Mã giao dịch</span>
                        <strong><?= $esc($invoice['gateway_ref']) ?></strong>
                    </div>
                <?php endif; ?>
                <div class="cs-total">
                    <div><strong class="text-dark">Tổng thanh toán</strong><small><?= $isSuccess ? 'Giao dịch đã được xác nhận' : 'Số tiền trên hoá đơn' ?></small></div>
                    <strong><?= $money($paidAmount) ?></strong>
                </div>
                <a class="cs-btn w-100" href="<?= $esc(url('billing/invoice', ['id' => (int) ($invoice['id'] ?? 0)])) ?>">Xem / in hoá đơn</a>
            </section>

            <aside class="cs-perks">
                <span class="cs-tag">✦ CVSMART AI PRO</span>

                <h2>
                    <?= $isRefunded
                        ? 'Giao dịch đã được hoàn tiền'
                        : ($isSuccess
                            ? 'Sẵn sàng cho bước tiến sự nghiệp mới'
                            : 'Các quyền lợi sẽ được mở khi kích hoạt') ?>
                </h2>

                <p>
                    <?= $isRefunded
                        ? 'Giao dịch đã được hoàn tiền. Gói dịch vụ liên quan đã bị huỷ và quyền lợi tương ứng không còn hiệu lực.'
                        : ($isSuccess
                            ? 'Mọi công cụ bạn cần để tạo hồ sơ nổi bật đã được mở khóa trong thời hạn gói dịch vụ.'
                            : 'Sau khi giao dịch được xác nhận thành công, hệ thống sẽ tự động kích hoạt các quyền lợi tương ứng với gói bạn đã chọn.') ?>
                </p>

                <?php if (!$isRefunded): ?>
                    <ul>
                        <li>Tạo và chỉnh sửa CV theo quyền lợi gói</li>
                        <li>Mẫu CV chuyên nghiệp, chuẩn ATS</li>
                        <li>Chấm điểm và tối ưu từ khóa ATS</li>
                        <li>Xuất PDF theo quyền lợi gói</li>
                        <li>Hỗ trợ trong quá trình sử dụng CVSmart</li>
                    </ul>
                <?php endif; ?>

                <hr style="border-color:rgba(255,255,255,.2);margin:22px 0">

                <small>
                    ♢ <?= $isRefunded
                            ? 'Quyền lợi gói dịch vụ đã được thu hồi.'
                            : ($isSuccess
                                ? 'Tài khoản của bạn đã được cập nhật quyền lợi.'
                                : 'Trạng thái kích hoạt được cập nhật theo trạng thái giao dịch.') ?>
                </small>
            </aside>
        </div>

        <div class="cs-help">
            Cần hỗ trợ về giao dịch?
            <div class="mt-1">Đội ngũ CVSmart luôn sẵn sàng hỗ trợ qua <a href="<?= $esc(url('billing')) ?>">trang hoá đơn</a>.</div>
        </div>

        <footer class="cs-footer">
            <span>© <?= date('Y') ?> CVSmart AI Technologies. Built for next-generation career growth.</span>
            <span class="cs-footer-links"><a href="#">Security &amp; Encryption</a><a href="#">Privacy Policy</a><a href="#">Terms of Service</a></span>
        </footer>
    </div>
</div>