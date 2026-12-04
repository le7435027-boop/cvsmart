<?php

/**
 * Hóa đơn thanh toán – CVSmart AI
 * Controller: PricingController::invoice()
 * Dữ liệu: $invoice (Invoice::detail($id, $this->userId()))
 */
$invoice = is_array($invoice ?? null) ? $invoice : [];

$esc = static fn($value): string => e((string) ($value ?? ''));
$money = static fn($value): string => number_format((float) $value, 0, ',', '.') . ' VNĐ';

$status = (string) ($invoice['status'] ?? 'processing');
$statusMap = [
    'success'    => ['ĐÃ THANH TOÁN', 'success'],
    'processing' => ['CHỜ THANH TOÁN', 'pending'],
    'failed'     => ['THANH TOÁN THẤT BẠI', 'failed'],
    'refunded'   => ['ĐÃ HOÀN TIỀN', 'refunded'],
];
[$statusLabel, $statusClass] = $statusMap[$status] ?? ['KHÔNG XÁC ĐỊNH', 'pending'];

$methodLabels = [
    'vietqr'    => 'VietQR Ngân hàng',
    'vnpay'     => 'Ví VNPAY',
    'momo'      => 'Ví MoMo',
    'visa'      => 'Thẻ Visa / Mastercard',
    'stripe'    => 'Stripe',
    'bank_wire' => 'Chuyển khoản ngân hàng',
];
$method = (string) ($invoice['payment_method'] ?? '');
$methodLabel = $methodLabels[$method] ?? ($invoice['gateway'] ?? 'Chưa xác định');

$invoiceNo = (string) ($invoice['invoice_no'] ?? '');
$createdAt = !empty($invoice['created_at']) ? strtotime((string) $invoice['created_at']) : false;
$invoiceDate = $createdAt ? date('d/m/Y', $createdAt) : '—';
$duration = max(0, (int) ($invoice['duration_months'] ?? 0));
$durationLabel = $duration > 0
    ? ($duration >= 12 && $duration % 12 === 0
        ? (int) ($duration / 12) . ' Năm'
        : $duration . ' Tháng')
    : '';
$planName = (string) ($invoice['plan_name'] ?? 'Gói dịch vụ');
$planTitle = $planName . ($durationLabel !== '' ? ' — ' . $durationLabel : '');
$listAmount = (int) ($invoice['list_amount'] ?? 0);
$discountAmount = max(0, (int) ($invoice['discount_amount'] ?? 0));
$paidAmount = (int) ($invoice['amount'] ?? 0);
$displayAmount = $status === 'refunded' ? abs($paidAmount) : $paidAmount;
$voucherCode = trim((string) ($invoice['voucher_code'] ?? ''));
$gatewayRef = trim((string) ($invoice['gateway_ref'] ?? ''));
$vatIncluded = !empty($invoice['vat_included']);
?>

<style>
    .cv-invoice-page {
        --inv-primary: #4030c9;
        --inv-purple: #762ce8;
        --inv-ink: #171923;
        --inv-muted: #737887;
        color: var(--inv-ink);
        padding: 12px 0 34px;
        font-family: inherit;
    }

    .cv-invoice-page * {
        box-sizing: border-box;
    }

    .cv-invoice-page .inv-breadcrumb {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 8px;
        min-height: 46px;
        padding: 12px 16px;
        margin-bottom: 22px;
        border-radius: 13px;
        background: #f0f2fc;
        color: #555b72;
        font-size: 13px;
    }

    .cv-invoice-page .inv-breadcrumb a {
        color: #4434bd;
        text-decoration: none;
    }

    .cv-invoice-page .inv-breadcrumb strong {
        color: #171923;
        font-weight: 600;
    }

    .cv-invoice-page .inv-sheet {
        overflow: hidden;
        background: #fff;
        border: 1px solid #ececf4;
        border-radius: 22px;
        box-shadow: 0 7px 24px rgba(36, 32, 90, .07);
    }

    .cv-invoice-page .inv-hero {
        position: relative;
        overflow: hidden;
        padding: 29px 46px 27px;
        color: #fff;
        background: linear-gradient(112deg, #3023bb 0%, #4d39d8 55%, #7628d5 100%);
    }

    .cv-invoice-page .inv-hero:after {
        content: "";
        position: absolute;
        width: 260px;
        height: 260px;
        right: -80px;
        top: -155px;
        border-radius: 50%;
        background: rgba(255, 255, 255, .07);
    }

    .cv-invoice-page .inv-heading {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 13px;
        position: relative;
        z-index: 1;
    }

    .cv-invoice-page .inv-heading h1 {
        margin: 0;
        color: #fff;
        font-size: clamp(25px, 3vw, 34px);
        line-height: 1.25;
        font-weight: 750;
    }

    .cv-invoice-page .inv-status {
        display: inline-flex;
        align-items: center;
        padding: 6px 12px;
        border-radius: 30px;
        font-size: 11px;
        font-weight: 800;
        letter-spacing: .2px;
    }

    .cv-invoice-page .inv-status.success {
        color: #17683e;
        background: #c9f4d8;
    }

    .cv-invoice-page .inv-status.pending {
        color: #80510b;
        background: #fff0c9;
    }

    .cv-invoice-page .inv-status.failed {
        color: #a32132;
        background: #ffe0e4;
    }

    .cv-invoice-page .inv-status.refunded {
        color: #4e4b70;
        background: #e7e5f5;
    }

    .cv-invoice-page .inv-subtitle {
        position: relative;
        z-index: 1;
        margin: 7px 0 0;
        color: #e1ddff;
        font-size: 15px;
    }

    .cv-invoice-page .inv-content {
        padding: 30px 46px 38px;
    }

    .cv-invoice-page .inv-parties {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 18px;
        margin-bottom: 28px;
    }

    .cv-invoice-page .inv-party {
        min-width: 0;
        padding: 19px 21px;
        border-radius: 17px;
        background: #f0f2f8;
    }

    .cv-invoice-page .inv-party-label {
        margin: 0 0 7px;
        color: #727786;
        font-size: 12px;
        text-transform: uppercase;
        letter-spacing: .25px;
    }

    .cv-invoice-page .inv-party strong {
        display: block;
        margin-bottom: 4px;
        font-size: 15px;
        font-weight: 750;
    }

    .cv-invoice-page .inv-party p {
        margin: 3px 0;
        font-size: 14px;
        line-height: 1.5;
        overflow-wrap: anywhere;
    }

    .cv-invoice-page .inv-table-wrap {
        overflow: hidden;
        border: 1px solid #d9dbe4;
        border-radius: 14px;
    }

    .cv-invoice-page .inv-table {
        width: 100%;
        border-collapse: collapse;
    }

    .cv-invoice-page .inv-table th {
        padding: 15px 20px;
        background: #f0f2f8;
        font-size: 14px;
        font-weight: 750;
        text-align: left;
    }

    .cv-invoice-page .inv-table th:last-child,
    .cv-invoice-page .inv-table td:last-child {
        text-align: right;
        white-space: nowrap;
    }

    .cv-invoice-page .inv-table td {
        padding: 15px 20px;
        border-top: 1px solid #d9dbe4;
        font-size: 14px;
    }

    .cv-invoice-page .inv-table .inv-item-title {
        display: block;
        font-weight: 600;
    }

    .cv-invoice-page .inv-table small {
        display: block;
        margin-top: 3px;
        color: var(--inv-muted);
        font-size: 12px;
    }

    .cv-invoice-page .inv-discount td:last-child {
        color: #858895;
    }

    .cv-invoice-page .inv-total-row {
        display: flex;
        justify-content: flex-end;
        margin-top: 27px;
    }

    .cv-invoice-page .inv-total-card {
        width: min(100%, 365px);
        padding: 22px 23px;
        border-radius: 17px;
        background: #f0f2f8;
        text-align: right;
    }

    .cv-invoice-page .inv-total-label {
        margin: 0;
        font-size: 15px;
        font-weight: 700;
    }

    .cv-invoice-page .inv-total-amount {
        margin: 2px 0 0;
        color: #4935ae;
        font-size: 30px;
        line-height: 1.25;
        font-weight: 800;
    }

    .cv-invoice-page .inv-vat {
        margin: 3px 0 0;
        color: #555b68;
        font-size: 12px;
    }

    .cv-invoice-page .inv-payment {
        margin-top: 15px;
        padding-top: 13px;
        border-top: 1px solid #d7d9e3;
    }

    .cv-invoice-page .inv-payment-label {
        margin: 0 0 4px;
        color: #656a78;
        font-size: 12px;
    }

    .cv-invoice-page .inv-payment-value {
        margin: 0;
        font-size: 13px;
        font-weight: 700;
        overflow-wrap: anywhere;
    }

    .cv-invoice-page .inv-reference {
        margin-top: 5px;
        color: #737887;
        font-size: 11px;
        overflow-wrap: anywhere;
    }

    .cv-invoice-page .inv-footer {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        flex-wrap: wrap;
        margin-top: 25px;
        padding-top: 25px;
        border-top: 1px solid #d9dbe4;
    }

    .cv-invoice-page .inv-note {
        margin: 0;
        color: #777c89;
        font-size: 12px;
    }

    .cv-invoice-page .inv-actions {
        display: flex;
        justify-content: flex-end;
        gap: 9px;
        flex-wrap: wrap;
    }

    .cv-invoice-page .inv-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        min-height: 40px;
        padding: 9px 15px;
        border: 1px solid #bdb8d8;
        border-radius: 11px;
        background: #fff;
        color: #4b3c99;
        font-size: 13px;
        font-weight: 650;
        text-decoration: none;
        cursor: pointer;
        transition: .18s ease;
    }

    .cv-invoice-page .inv-btn:hover {
        background: #f5f3ff;
        border-color: #7968c7;
        color: #3929a8;
    }

    .cv-invoice-page .inv-btn.secondary {
        color: #858895;
        border-color: #d2d3da;
    }

    .cv-invoice-page .inv-btn svg {
        width: 16px;
        height: 16px;
    }

    @media (max-width: 700px) {
        .cv-invoice-page .inv-hero {
            padding: 25px 22px;
        }

        .cv-invoice-page .inv-content {
            padding: 22px 18px 27px;
        }

        .cv-invoice-page .inv-parties {
            grid-template-columns: 1fr;
        }

        .cv-invoice-page .inv-table th,
        .cv-invoice-page .inv-table td {
            padding: 12px 11px;
            font-size: 12px;
        }

        .cv-invoice-page .inv-total-card {
            width: 100%;
        }

        .cv-invoice-page .inv-footer {
            align-items: stretch;
        }

        .cv-invoice-page .inv-actions {
            width: 100%;
        }

        .cv-invoice-page .inv-btn {
            flex: 1;
        }
    }

    @media print {
        @page {
            size: A4;
            margin: 12mm;
        }

        body {
            background: #fff !important;
        }

        .cv-invoice-page {
            padding: 0 !important;
        }

        .cv-invoice-page .inv-breadcrumb,
        .cv-invoice-page .inv-actions {
            display: none !important;
        }

        .cv-invoice-page .inv-sheet {
            border: 0;
            border-radius: 0;
            box-shadow: none;
        }

        .cv-invoice-page .inv-hero {
            print-color-adjust: exact;
            -webkit-print-color-adjust: exact;
        }

        .cv-invoice-page .inv-party,
        .cv-invoice-page .inv-total-card,
        .cv-invoice-page .inv-table th {
            print-color-adjust: exact;
            -webkit-print-color-adjust: exact;
        }
    }
</style>

<div class="cv-invoice-page">
    <nav class="inv-breadcrumb" aria-label="Breadcrumb">
        <a href="<?= e(url('billing')) ?>">♧ Nâng cấp tài khoản</a>
        <span aria-hidden="true">›</span>
        <strong>Hóa đơn thanh toán #<?= $esc($invoiceNo) ?></strong>
    </nav>

    <article class="inv-sheet">
        <header class="inv-hero">
            <div class="inv-heading">
                <h1>Hóa đơn #<?= $esc($invoiceNo) ?></h1>
                <span class="inv-status <?= $esc($statusClass) ?>"><?= $esc($statusLabel) ?></span>
            </div>
            <p class="inv-subtitle">
                Ngày xuất hóa đơn: <?= $esc($invoiceDate) ?>
                <?php if ($gatewayRef !== ''): ?>
                    <span aria-hidden="true"> • </span>Mã giao dịch: <?= $esc($gatewayRef) ?>
                <?php endif; ?>
            </p>
        </header>

        <div class="inv-content">
            <section class="inv-parties" aria-label="Thông tin hóa đơn">
                <div class="inv-party">
                    <p class="inv-party-label">Đơn vị cung cấp dịch vụ</p>
                    <strong>CÔNG TY CP CÔNG NGHỆ CVSMART</strong>
                    <p>Vietcombank (CN TP.HCM)</p>
                    <p>Số tài khoản: 1038 9898 6688</p>
                </div>
                <div class="inv-party">
                    <p class="inv-party-label">Thông tin khách hàng</p>
                    <strong><?= $esc($invoice['full_name'] ?? 'Khách hàng') ?></strong>
                    <p>Email: <?= $esc($invoice['email'] ?? '—') ?></p>
                    <?php if (!empty($invoice['company_name'])): ?>
                        <p>Đơn vị: <?= $esc($invoice['company_name']) ?></p>
                    <?php endif; ?>
                    <p>Gói đăng ký: <?= $esc($planTitle) ?></p>
                    <?php if (!empty($invoice['tax_code'])): ?>
                        <p>Mã số thuế: <?= $esc($invoice['tax_code']) ?></p>
                    <?php endif; ?>
                </div>
            </section>

            <section class="inv-table-wrap" aria-label="Chi tiết thanh toán">
                <table class="inv-table">
                    <thead>
                        <tr>
                            <th scope="col">Nội dung thanh toán</th>
                            <th scope="col">Thành tiền</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>
                                <span class="inv-item-title"><?= $esc($planTitle) ?></span>
                                <small><?= $esc($invoice['note'] ?? 'Quyền sử dụng dịch vụ CVSmart') ?></small>
                            </td>
                            <td><?= $money($listAmount) ?></td>
                        </tr>
                        <?php if ($discountAmount > 0): ?>
                            <tr class="inv-discount">
                                <td>
                                    <span class="inv-item-title">Ưu đãi / giảm giá<?= $voucherCode !== '' ? ' (' . $esc($voucherCode) . ')' : '' ?></span>
                                    <small>Tổng mức giảm được áp dụng cho hóa đơn</small>
                                </td>
                                <td>−<?= $money($discountAmount) ?></td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </section>

            <div class="inv-total-row">
                <section class="inv-total-card" aria-label="Tổng thanh toán">
                    <p class="inv-total-label"><?= $status === 'refunded' ? 'Số tiền đã hoàn:' : 'Tổng thanh toán:' ?></p>
                    <p class="inv-total-amount"><?= $money($displayAmount) ?></p>
                    <p class="inv-vat"><?= $vatIncluded ? 'Đã bao gồm VAT theo hóa đơn' : 'Chưa bao gồm VAT' ?></p>
                    <div class="inv-payment">
                        <p class="inv-payment-label">Phương thức thanh toán:</p>
                        <p class="inv-payment-value">♧ <?= $esc($methodLabel) ?></p>
                        <?php if ($gatewayRef !== ''): ?>
                            <p class="inv-reference">Mã tham chiếu: <?= $esc($gatewayRef) ?></p>
                        <?php endif; ?>
                    </div>
                </section>
            </div>

            <footer class="inv-footer">
                <p class="inv-note">Cảm ơn bạn đã tin tưởng và sử dụng dịch vụ CVSmart AI.</p>
                <div class="inv-actions">
                    <button class="inv-btn secondary" type="button" onclick="window.print()" aria-label="In hóa đơn">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M6 9V3h12v6M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2" />
                            <path d="M6 14h12v7H6zM18 12h.01" />
                        </svg>
                        In hóa đơn
                    </button>
                    <button class="inv-btn" type="button" onclick="window.print()" aria-label="Tải hóa đơn PDF">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M12 3v12m-5-5 5 5 5-5M4 17v4h16v-4" />
                        </svg>
                        Tải PDF
                    </button>
                </div>
            </footer>
        </div>
    </article>
</div>