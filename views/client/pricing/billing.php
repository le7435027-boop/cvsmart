<?php

/**
 * View: client/pricing/billing
 *
 * Dữ liệu từ PricingController::billing():
 * - $current: gói đang hoạt động (Subscription::activeFor)
 * - $subscriptions: lịch sử đăng ký (Subscription::history)
 * - $invoices: lịch sử hóa đơn (Invoice::byUser)
 *
 * Các thao tác sử dụng route/controller hiện có:
 * - GET billing/invoice&id=...: xem/in hóa đơn
 * - POST billing/subscription: bật/tắt tự gia hạn hoặc hủy gói
 */
$current = is_array($current ?? null) ? $current : null;
$subscriptions = is_array($subscriptions ?? null) ? $subscriptions : [];
$invoices = is_array($invoices ?? null) ? $invoices : [];

$esc = static fn($value): string => e((string) ($value ?? ''));
$money = static fn($value): string => number_format((float) $value, 0, ',', '.') . ' VNĐ';

$statusLabels = [
    'success' => ['Thành công', 'success'],
    'processing' => ['Đang xử lý', 'warning'],
    'refunded' => ['Đã hoàn tiền', 'secondary'],
    'failed' => ['Thất bại', 'danger'],
];
$methodLabels = [
    'vietqr' => 'VietQR / Ngân hàng',
    'vnpay' => 'VNPAY',
    'momo' => 'MoMo',
    'visa' => 'Visa / Mastercard',
    'stripe' => 'Stripe',
    'bank_wire' => 'Chuyển khoản ngân hàng',
];
$activeStatus = (string) ($current['status'] ?? '');
$expiresAt = !empty($current['expires_at']) ? strtotime($current['expires_at']) : false;
$daysLeft = $expiresAt ? max(0, (int) ceil(($expiresAt - time()) / 86400)) : null;
$latestMethod = $invoices[0]['payment_method'] ?? null;
?>

<style>
    .billing-page {
        --bill-primary: #4030cf;
        --bill-purple: #7138d5;
        --bill-ink: #191b35;
        --bill-muted: #74788d;
        color: var(--bill-ink);
        padding: 12px 0 30px;
    }

    .billing-page * {
        box-sizing: border-box;
    }

    .billing-page .bill-breadcrumb {
        background: #f4f3ff;
        border: 1px solid #eeecfb;
        border-radius: 15px;
        padding: 16px 20px;
        margin-bottom: 22px;
        font-size: 13px;
    }

    .billing-page .bill-breadcrumb a {
        color: var(--bill-primary);
        text-decoration: none;
        font-weight: 650;
    }

    .billing-page .bill-top-grid {
        display: grid;
        grid-template-columns: minmax(0, 1fr) minmax(320px, 1fr);
        gap: 22px;
        margin-bottom: 28px;
    }

    .billing-page .bill-card {
        background: #fff;
        border: 1px solid #eeedf5;
        border-radius: 19px;
        box-shadow: 0 3px 12px rgba(34, 28, 90, .045);
        padding: 23px;
        min-width: 0;
    }

    .billing-page .bill-plan {
        position: relative;
        overflow: hidden;
        color: #fff;
        border: 0;
        background: linear-gradient(115deg, #392bbd 0%, #5637d5 58%, #793bd2 100%);
        box-shadow: 0 12px 24px rgba(66, 48, 190, .18);
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        min-height: 235px;
    }

    .billing-page .bill-plan:after {
        content: "";
        position: absolute;
        width: 230px;
        height: 230px;
        border-radius: 50%;
        right: -100px;
        top: -125px;
        background: rgba(255, 255, 255, .08);
        pointer-events: none;
    }

    .billing-page .bill-plan>* {
        position: relative;
        z-index: 1;
    }

    .billing-page .bill-plan h2 {
        font-size: 23px;
        line-height: 1.3;
        color: #fff;
        font-weight: 750;
        margin: 0 0 8px;
    }

    .billing-page .bill-plan .bill-subtitle {
        color: #e9e5ff;
        font-size: 13px;
        margin: 0;
    }

    .billing-page .bill-active {
        display: inline-block;
        margin-left: 7px;
        padding: 5px 10px;
        border-radius: 20px;
        background: rgba(110, 231, 183, .22);
        color: #e1fff0;
        font-size: 11px;
        vertical-align: middle;
        white-space: nowrap;
    }

    .billing-page .bill-price {
        margin: 22px 0;
        font-size: 13px;
        color: #e8e4ff;
    }

    .billing-page .bill-price strong {
        color: #fff;
        font-size: clamp(25px, 3vw, 32px);
        letter-spacing: -.7px;
    }

    .billing-page .bill-actions {
        display: flex;
        gap: 9px;
        flex-wrap: wrap;
    }

    .billing-page .bill-btn {
        display: inline-flex;
        justify-content: center;
        align-items: center;
        gap: 7px;
        min-height: 39px;
        border: 0;
        border-radius: 10px;
        padding: 9px 16px;
        background: linear-gradient(100deg, #3929c7, #6240d5);
        color: #fff;
        text-decoration: none;
        font-size: 13px;
        font-weight: 650;
        cursor: pointer;
    }

    .billing-page .bill-btn:hover {
        color: #fff;
        filter: brightness(1.06);
    }

    .billing-page .bill-btn-light {
        background: #fff;
        color: #332b79;
        border: 1px solid #e8e6f4;
    }

    .billing-page .bill-btn-light:hover {
        color: #332b79;
        background: #f8f7ff;
    }

    .billing-page .bill-plan .bill-btn {
        flex: 1 1 145px;
    }

    .billing-page .bill-section-title {
        font-size: 18px;
        font-weight: 720;
        margin: 0 0 18px;
    }

    .billing-page .bill-muted {
        color: var(--bill-muted);
    }

    .billing-page .bill-method {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        border: 1px solid #e7e6ef;
        border-radius: 12px;
        padding: 13px 14px;
        margin-bottom: 9px;
        font-size: 13px;
    }

    .billing-page .bill-method-name {
        font-weight: 650;
    }

    .billing-page .bill-method small {
        color: var(--bill-muted);
    }

    .billing-page .bill-method-current {
        color: #696d7e;
        font-size: 11px;
        white-space: nowrap;
    }

    .billing-page .bill-table-wrap {
        overflow-x: auto;
    }

    .billing-page .bill-table {
        width: 100%;
        min-width: 690px;
        border-collapse: collapse;
        font-size: 13px;
    }

    .billing-page .bill-table th {
        background: #f5f4fc;
        color: #303149;
        font-weight: 700;
        white-space: nowrap;
        padding: 13px 15px;
        text-align: left;
    }

    .billing-page .bill-table td {
        padding: 14px 15px;
        border-top: 1px solid #eeedf3;
        vertical-align: middle;
    }

    .billing-page .bill-table a {
        color: #332a88;
        text-decoration: none;
        font-weight: 650;
    }

    .billing-page .bill-table a:hover {
        text-decoration: underline;
    }

    .billing-page .bill-status {
        display: inline-block;
        border-radius: 7px;
        padding: 5px 9px;
        font-size: 11px;
        font-weight: 650;
        white-space: nowrap;
    }

    .billing-page .bill-status.success {
        color: #146c43;
        background: #d8f3e5;
    }

    .billing-page .bill-status.warning {
        color: #8a5a00;
        background: #fff0c2;
    }

    .billing-page .bill-status.secondary {
        color: #555968;
        background: #ececf1;
    }

    .billing-page .bill-status.danger {
        color: #a52834;
        background: #f8dce0;
    }

    .billing-page .bill-empty {
        padding: 28px 15px;
        text-align: center;
        color: var(--bill-muted);
        font-size: 13px;
    }

    .billing-page .bill-management {
        border-top: 1px solid #eeedf3;
        margin-top: 22px;
        padding-top: 20px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 18px;
        flex-wrap: wrap;
    }

    .billing-page .bill-management h3 {
        font-size: 16px;
        font-weight: 700;
        margin: 0 0 5px;
    }

    .billing-page .bill-management p {
        font-size: 12px;
        color: var(--bill-muted);
        margin: 0;
    }

    .billing-page .bill-inline-form {
        display: inline-flex;
        margin: 0;
    }

    .billing-page .bill-outline {
        background: #f1efff;
        color: #4030bd;
    }

    .billing-page .bill-danger {
        background: #fff0f0;
        color: #b42332;
        border: 1px solid #f5d4d7;
    }

    .billing-page .bill-history {
        margin-top: 24px;
    }

    .billing-page .bill-history-list {
        display: grid;
        gap: 9px;
    }

    .billing-page .bill-history-item {
        display: flex;
        justify-content: space-between;
        gap: 12px;
        align-items: center;
        border: 1px solid #eeedf3;
        border-radius: 11px;
        padding: 12px 14px;
        font-size: 12px;
    }

    .billing-page .bill-history-item strong {
        display: block;
        font-size: 13px;
        margin-bottom: 3px;
    }

    .billing-page .bill-history-item span {
        color: var(--bill-muted);
    }

    @media (max-width: 800px) {
        .billing-page .bill-top-grid {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 560px) {
        .billing-page .bill-card {
            padding: 18px;
        }

        .billing-page .bill-plan h2 {
            font-size: 20px;
        }

        .billing-page .bill-actions {
            flex-direction: column;
        }

        .billing-page .bill-actions .bill-btn {
            width: 100%;
        }

        .billing-page .bill-management {
            align-items: stretch;
        }

        .billing-page .bill-management .bill-actions {
            width: 100%;
        }
    }
</style>

<div class="col-12 billing-page">
    <nav class="bill-breadcrumb" aria-label="Điều hướng">
        <a href="<?= $esc(url('pricing')) ?>">Billing &amp; Plans</a>
        <span class="mx-2" aria-hidden="true">›</span>
        <strong>Quản lý thanh toán</strong>
    </nav>

    <div class="bill-top-grid">
        <section class="bill-card bill-plan">
            <?php if ($current): ?>
                <div>
                    <h2>
                        <?= $esc($current['plan_name'] ?? 'Gói dịch vụ') ?>
                        <span class="bill-active">Đang hoạt động</span>
                    </h2>
                    <p class="bill-subtitle">
                        <?php if ($expiresAt): ?>
                            Gia hạn đến: <?= $esc(date('d/m/Y', $expiresAt)) ?>
                            <?php if ($daysLeft !== null): ?>
                                · Còn <?= (int) $daysLeft ?> ngày
                            <?php endif; ?>
                        <?php else: ?>
                            Gói không có ngày hết hạn
                        <?php endif; ?>
                    </p>
                </div>
                <div class="bill-price">
                    <strong><?= $money($current['sale_price'] ?? 0) ?></strong>
                    <?php
                    $months = max(1, (int) ($current['duration_months'] ?? 12));
                    echo $months >= 12 && $months % 12 === 0
                        ? '/ ' . (int) ($months / 12) . ' năm'
                        : '/ ' . $months . ' tháng';
                    ?>
                </div>
                <div class="bill-actions">
                    <a class="bill-btn bill-btn-light" href="<?= $esc(url('pricing')) ?>">Xem các gói dịch vụ</a>
                    <a class="bill-btn bill-btn-light" href="<?= $esc(url('pricing')) ?>">Nâng cấp / Thay đổi</a>
                </div>
            <?php else: ?>
                <div>
                    <h2>Gói Free Member</h2>
                    <p class="bill-subtitle">Bạn chưa có gói trả phí đang hoạt động.</p>
                </div>
                <div class="bill-price"><strong>Miễn phí</strong></div>
                <div class="bill-actions">
                    <a class="bill-btn bill-btn-light" href="<?= $esc(url('pricing')) ?>">Khám phá các gói dịch vụ</a>
                </div>
            <?php endif; ?>
        </section>

        <section class="bill-card">
            <h2 class="bill-section-title">Phương thức thanh toán gần đây</h2>
            <?php if ($latestMethod): ?>
                <div class="bill-method">
                    <div>
                        <div class="bill-method-name"><?= $esc($methodLabels[$latestMethod] ?? $latestMethod) ?></div>
                        <small>Phương thức dùng trong hóa đơn gần nhất</small>
                    </div>
                    <span class="bill-method-current">Gần nhất</span>
                </div>
                <?php
                $shownMethods = [];
                foreach ($invoices as $invoice) {
                    $method = (string) ($invoice['payment_method'] ?? '');
                    if ($method !== '' && !in_array($method, $shownMethods, true)) {
                        $shownMethods[] = $method;
                    }
                }
                ?>
                <?php foreach (array_slice($shownMethods, 1, 3) as $method): ?>
                    <div class="bill-method">
                        <div class="bill-method-name"><?= $esc($methodLabels[$method] ?? $method) ?></div>
                        <small>Đã sử dụng trước đây</small>
                    </div>
                <?php endforeach; ?>
                <p class="bill-muted mb-0 mt-3" style="font-size:11px">
                    Hệ thống hiện lưu phương thức thanh toán theo từng hóa đơn; chưa có chức năng lưu hoặc thêm thẻ thanh toán.
                </p>
            <?php else: ?>
                <div class="bill-empty">Bạn chưa có lịch sử thanh toán.</div>
            <?php endif; ?>
        </section>
    </div>

    <section class="bill-card">
        <h2 class="bill-section-title">Lịch sử thanh toán &amp; hóa đơn</h2>
        <?php if ($invoices): ?>
            <div class="bill-table-wrap">
                <table class="bill-table">
                    <thead>
                        <tr>
                            <th>Mã hóa đơn</th>
                            <th>Ngày</th>
                            <th>Mô tả</th>
                            <th>Số tiền</th>
                            <th>Phương thức</th>
                            <th>Trạng thái</th>
                            <th>Hành động</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($invoices as $invoice): ?>
                            <?php
                            $status = (string) ($invoice['status'] ?? '');
                            [$statusText, $statusClass] = $statusLabels[$status] ?? ['Không xác định', 'secondary'];
                            $invoiceDate = !empty($invoice['created_at'])
                                ? date('d/m/Y', strtotime($invoice['created_at']))
                                : '—';
                            $invoiceId = (int) ($invoice['id'] ?? 0);
                            ?>
                            <tr>
                                <td>
                                    <a href="<?= $esc(url('billing/invoice', ['id' => $invoiceId])) ?>">
                                        <?= $esc($invoice['invoice_no'] ?? ('#' . $invoiceId)) ?>
                                    </a>
                                </td>
                                <td><?= $esc($invoiceDate) ?></td>
                                <td><?= $esc($invoice['plan_name'] ?? 'Gói dịch vụ CVSmart') ?></td>
                                <td><strong><?= $money($invoice['amount'] ?? 0) ?></strong></td>
                                <td><?= $esc($methodLabels[$invoice['payment_method'] ?? ''] ?? ($invoice['payment_method'] ?? '—')) ?></td>
                                <td><span class="bill-status <?= $esc($statusClass) ?>"><?= $esc($statusText) ?></span></td>
                                <td>
                                    <?php if ($status === 'processing'): ?>
                                        <a class="bill-btn"
                                            href="<?= $esc(url('checkoutSuccess', ['id' => $invoiceId])) ?>">
                                            Thanh toán
                                        </a>
                                    <?php elseif ($status === 'refunded'): ?>
                                        <a class="bill-btn"
                                            href="<?= $esc(url('checkoutSuccess', ['id' => $invoiceId])) ?>">
                                            Xem thông báo hoàn tiền
                                        </a>
                                    <?php else: ?>
                                        <a class="bill-btn"
                                            href="<?= $esc(url('billing/invoice', ['id' => $invoiceId])) ?>">
                                            Xem / Tải PDF
                                        </a>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div class="bill-empty">Chưa có hóa đơn nào. Khi bạn đăng ký hoặc thanh toán gói dịch vụ, hóa đơn sẽ xuất hiện tại đây.</div>
        <?php endif; ?>

        <?php if ($current): ?>
            <div class="bill-management">
                <div>
                    <h3>Quản lý gói đăng ký</h3>
                    <p>
                        Tự động gia hạn: <?= !empty($current['auto_renew']) ? 'Đang bật' : 'Đang tắt' ?>.
                        Bạn có thể thay đổi thiết lập bên dưới.
                    </p>
                </div>
                <div class="bill-actions">
                    <form class="bill-inline-form" method="post" action="<?= $esc(url('billing/subscription')) ?>">
                        <?= csrf_field() ?>
                        <input type="hidden" name="id" value="<?= (int) ($current['id'] ?? 0) ?>">
                        <input type="hidden" name="auto_renew" value="<?= empty($current['auto_renew']) ? '1' : '0' ?>">
                        <button class="bill-btn bill-outline" type="submit">
                            <?= empty($current['auto_renew']) ? 'Bật tự động gia hạn' : 'Tắt tự động gia hạn' ?>
                        </button>
                    </form>
                    <form class="bill-inline-form" method="post" action="<?= $esc(url('billing/subscription')) ?>"
                        onsubmit="return confirm('Bạn có chắc chắn muốn hủy gói đăng ký này?');">
                        <?= csrf_field() ?>
                        <input type="hidden" name="id" value="<?= (int) ($current['id'] ?? 0) ?>">
                        <input type="hidden" name="do" value="cancel">
                        <button class="bill-btn bill-danger" type="submit">Hủy gói</button>
                    </form>
                </div>
            </div>
        <?php endif; ?>

        <?php if ($subscriptions): ?>
            <div class="bill-history">
                <h3 class="bill-section-title">Lịch sử gói đăng ký</h3>
                <div class="bill-history-list">
                    <?php foreach ($subscriptions as $subscription): ?>
                        <?php
                        $subStatus = (string) ($subscription['status'] ?? '');
                        $subStatusText = [
                            'active' => 'Đang hoạt động',
                            'expired' => 'Đã hết hạn',
                            'cancelled' => 'Đã hủy',
                        ][$subStatus] ?? $subStatus;
                        ?>
                        <div class="bill-history-item">
                            <div>
                                <strong><?= $esc($subscription['plan_name'] ?? 'Gói dịch vụ') ?></strong>
                                <span>
                                    <?= !empty($subscription['started_at']) ? $esc(date('d/m/Y', strtotime($subscription['started_at']))) : '—' ?>
                                    →
                                    <?= !empty($subscription['expires_at']) ? $esc(date('d/m/Y', strtotime($subscription['expires_at']))) : 'Không thời hạn' ?>
                                </span>
                            </div>
                            <span class="bill-status <?= $subStatus === 'active' ? 'success' : 'secondary' ?>">
                                <?= $esc($subStatusText) ?>
                            </span>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>
    </section>
</div>