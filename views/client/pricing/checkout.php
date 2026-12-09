<?php

/**
 * Checkout – CVSmart AI
 * Controller truyền vào: $plan, $methods
 */
$plan = is_array($plan ?? null) ? $plan : [];
$methods = is_array($methods ?? null) ? $methods : ['vietqr', 'vnpay', 'momo', 'visa', 'stripe', 'bank_wire'];
$esc = static fn($value): string => e((string) ($value ?? ''));
$moneyValue = static fn($value): string => number_format((float) $value, 0, ',', '.') . ' VNĐ';

$listPrice = (int) ($plan['list_price'] ?? 0);
$salePrice = (int) ($plan['sale_price'] ?? $listPrice);
$planDiscount = max(0, $listPrice - $salePrice);
$duration = max(1, (int) ($plan['duration_months'] ?? 12));
$durationLabel = $duration >= 12 && $duration % 12 === 0
    ? (int) ($duration / 12) . ' năm' : $duration . ' tháng';
$monthlyPrice = (int) round($salePrice / $duration);
$selectedMethod = (string) old('payment_method', 'vietqr');
if (!in_array($selectedMethod, $methods, true)) $selectedMethod = $methods[0] ?? 'vietqr';
$voucherCode = (string) old('voucher_code', '');
$vatRequested = (bool) old('vat_invoice_requested', false);
$planName = (string) ($plan['name'] ?? 'Gói dịch vụ');
$description = (string) ($plan['description'] ?? 'Nâng cấp trải nghiệm và mở khóa toàn bộ quyền lợi của gói.');
$methodLabels = [
    'vietqr' => 'VietQR Ngân hàng',
    'vnpay' => 'Ví VNPAY',
    'momo' => 'Ví MoMo',
    'visa' => 'Thẻ Quốc Tế',
    'stripe' => 'Stripe',
    'bank_wire' => 'Chuyển khoản',
];
?>
<style>
    .checkout-page {
        --ck-primary: #3929dc;
        --ck-purple: #762ce8;
        --ck-ink: #171d35;
        --ck-muted: #777b91;
        color: var(--ck-ink);
        padding: 12px 0 30px;
        font-family: inherit
    }

    .checkout-page * {
        box-sizing: border-box
    }

    .checkout-page .ck-topline {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 14px;
        flex-wrap: wrap;
        background: #f3f3ff;
        border-radius: 17px;
        padding: 17px 22px;
        margin-bottom: 26px;
        font-size: 13px
    }

    .checkout-page .ck-topline a {
        color: var(--ck-primary);
        font-weight: 600;
        text-decoration: none
    }

    .checkout-page .ck-trust {
        display: flex;
        gap: 18px;
        flex-wrap: wrap;
        color: #555a70
    }

    .checkout-page .ck-hero {
        position: relative;
        overflow: hidden;
        border-radius: 22px;
        padding: 28px;
        color: #fff;
        background: linear-gradient(112deg, #3425d2 0%, #4d38e6 55%, #792be8 100%);
        box-shadow: 0 13px 25px #4b35d52b;
        margin-bottom: 30px
    }

    .checkout-page .ck-hero:after {
        content: "";
        position: absolute;
        width: 280px;
        height: 280px;
        border-radius: 50%;
        right: -90px;
        top: -145px;
        background: #ffffff12
    }

    .checkout-page .ck-tag {
        display: inline-block;
        background: #ffffff28;
        border-radius: 30px;
        padding: 5px 12px;
        font-size: 11px;
        letter-spacing: .2px;
        margin-bottom: 12px
    }

    .checkout-page .ck-hero h2 {
        font-size: 27px;
        font-weight: 750;
        margin: 0 0 9px;
        color: white
    }

    .checkout-page .ck-hero p {
        max-width: 690px;
        color: #e6e3ff;
        font-size: 13px;
        line-height: 1.65;
        margin: 0
    }

    .checkout-page .ck-price {
        position: absolute;
        right: 28px;
        top: 50%;
        transform: translateY(-50%);
        background: #ffffff20;
        border-radius: 16px;
        padding: 19px 24px;
        text-align: right;
        min-width: 220px
    }

    .checkout-page .ck-old {
        font-size: 12px;
        text-decoration: line-through;
        color: #e3d9ff
    }

    .checkout-page .ck-price strong {
        display: block;
        font-size: 35px;
        line-height: 1.2;
        color: #fff
    }

    .checkout-page .ck-price small {
        font-size: 13px;
        font-weight: 500
    }

    .checkout-page .ck-month {
        display: inline-block;
        background: #ffffff22;
        border-radius: 20px;
        padding: 4px 10px;
        font-size: 11px;
        margin-top: 5px
    }

    .checkout-page .ck-benefits {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 10px 18px;
        margin-top: 17px;
        font-size: 12px;
        color: #f1efff
    }

    .checkout-page .ck-benefits span:before {
        content: "✓";
        display: inline-grid;
        place-items: center;
        width: 15px;
        height: 15px;
        border: 1.5px solid #c8c1ff;
        border-radius: 50%;
        margin-right: 8px;
        font-weight: 700
    }

    .checkout-page .ck-columns {
        display: grid;
        grid-template-columns: minmax(0, 1.45fr) minmax(330px, 1fr);
        gap: 26px;
        align-items: start
    }

    .checkout-page .ck-card {
        background: #fff;
        border: 1px solid #f0eff8;
        border-radius: 22px;
        padding: 27px;
        box-shadow: 0 2px 3px #24204b08;
        margin-bottom: 20px
    }

    .checkout-page .ck-section-title {
        display: flex;
        align-items: center;
        gap: 12px;
        font-size: 17px;
        font-weight: 700;
        margin: 0 0 22px
    }

    .checkout-page .ck-step {
        display: grid;
        place-items: center;
        width: 29px;
        height: 29px;
        border-radius: 50%;
        background: #e8e4ff;
        color: var(--ck-primary);
        font-size: 13px
    }

    .checkout-page .ck-muted {
        color: var(--ck-muted);
        font-size: 12px
    }

    .checkout-page .ck-methods {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 7px;
        background: #eceeff;
        border-radius: 15px;
        padding: 6px;
        margin-bottom: 19px
    }

    .checkout-page .ck-method {
        position: relative
    }

    .checkout-page .ck-method input {
        position: absolute;
        opacity: 0;
        pointer-events: none
    }

    .checkout-page .ck-method label {
        display: flex;
        align-items: center;
        justify-content: center;
        text-align: center;
        min-height: 42px;
        padding: 8px 5px;
        border-radius: 11px;
        font-size: 12px;
        font-weight: 600;
        color: #555a70;
        cursor: pointer
    }

    .checkout-page .ck-method input:checked+label {
        background: #fff;
        color: var(--ck-primary);
        box-shadow: 0 2px 7px #24204b0c
    }

    .checkout-page .ck-method input:focus-visible+label {
        outline: 2px solid var(--ck-purple)
    }

    .checkout-page .ck-payment-panel {
        background: #f2f3ff;
        border-radius: 17px;
        padding: 17px;
        display: grid;
        grid-template-columns: minmax(150px, .8fr) minmax(0, 1.4fr);
        gap: 16px
    }

    .checkout-page .ck-qr {
        background: white;
        border-radius: 14px;
        padding: 14px;
        text-align: center;
        display: flex;
        flex-direction: column;
        justify-content: center;
        min-height: 210px
    }

    .checkout-page .ck-qr-mark {
        width: 112px;
        height: 112px;
        margin: 12px auto;
        display: grid;
        place-items: center;
        border: 8px solid #171d35;
        border-radius: 5px;
        color: #171d35;
        font-size: 42px;
        font-weight: 900;
        line-height: 1
    }

    .checkout-page .ck-qr .ck-expire {
        color: #dc2626;
        font-size: 11px;
        margin-top: 5px
    }

    .checkout-page .ck-bank-info {
        display: grid;
        gap: 9px
    }

    .checkout-page .ck-info-row {
        background: #fff;
        border-radius: 12px;
        padding: 11px 13px;
        min-width: 0
    }

    .checkout-page .ck-info-row small {
        display: block;
        color: #85899e;
        font-size: 11px;
        margin-bottom: 3px
    }

    .checkout-page .ck-info-row strong {
        font-size: 13px;
        overflow-wrap: anywhere
    }

    .checkout-page .ck-note {
        background: #f3f4ff;
        border-radius: 12px;
        padding: 13px;
        display: flex;
        gap: 10px;
        color: #646980;
        font-size: 12px;
        line-height: 1.55;
        margin-top: 17px
    }

    .checkout-page .ck-summary {
        position: sticky;
        top: 18px;
        padding: 26px 27px
    }

    .checkout-page .ck-summary h3 {
        font-size: 17px;
        font-weight: 700;
        margin: 0
    }

    .checkout-page .ck-pill {
        font-size: 11px;
        color: var(--ck-primary);
        background: #e8e4ff;
        padding: 4px 10px;
        border-radius: 20px;
        font-weight: 700
    }

    .checkout-page .ck-summary-line {
        display: flex;
        justify-content: space-between;
        gap: 15px;
        font-size: 13px;
        margin: 15px 0
    }

    .checkout-page .ck-summary-line span:first-child {
        color: #555a70
    }

    .checkout-page .ck-summary-line strong {
        white-space: nowrap
    }

    .checkout-page .ck-discount {
        color: #792be8 !important
    }

    .checkout-page .ck-total {
        background: #f7f7ff;
        margin: 22px -27px 18px;
        padding: 20px 27px;
        display: flex;
        justify-content: space-between;
        gap: 10px;
        align-items: center
    }

    .checkout-page .ck-total strong {
        font-size: 25px;
        color: var(--ck-primary);
        white-space: nowrap
    }

    .checkout-page .ck-pay-btn {
        width: 100%;
        border: 0;
        border-radius: 13px;
        background: linear-gradient(100deg, #3726d6, #5141e8);
        color: white;
        font-weight: 700;
        padding: 14px 12px;
        font-size: 15px;
        box-shadow: 0 7px 13px #4435d43b
    }

    .checkout-page .ck-pay-btn:hover {
        filter: brightness(1.06)
    }

    .checkout-page .ck-safe {
        text-align: center;
        color: #85899e;
        font-size: 11px;
        margin: 9px 0 20px
    }

    .checkout-page .ck-perks {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 8px
    }

    .checkout-page .ck-perks span {
        background: #eef0ff;
        color: #555a70;
        border-radius: 10px;
        padding: 9px;
        font-size: 10px;
        text-align: center
    }

    .checkout-page .ck-voucher {
        display: flex;
        gap: 8px
    }

    .checkout-page .ck-voucher input {
        min-width: 0;
        flex: 1;
        border: 1px solid #e4e5f2;
        background: #f5f5ff;
        border-radius: 10px;
        padding: 11px 13px;
        font-weight: 600;
        text-transform: uppercase
    }

    .checkout-page .ck-voucher button {
        border: 0;
        background: #e5e8ff;
        color: var(--ck-primary);
        font-weight: 700;
        border-radius: 10px;
        padding: 0 15px
    }

    .checkout-page .ck-vat {
        display: flex;
        gap: 9px;
        align-items: flex-start;
        font-size: 13px;
        margin-top: 24px
    }

    .checkout-page .ck-vat input {
        width: 16px;
        height: 16px;
        accent-color: var(--ck-primary);
        margin-top: 2px
    }

    .checkout-page .ck-review {
        background: #f2f2ff;
        border-radius: 20px;
        padding: 23px;
        margin-bottom: 20px
    }

    .checkout-page .ck-stars {
        color: #4939e5;
        letter-spacing: 2px
    }

    .checkout-page .ck-review blockquote {
        font-size: 13px;
        color: #62667b;
        line-height: 1.6;
        font-style: italic;
        margin: 13px 0
    }

    .checkout-page .ck-footer {
        display: flex;
        justify-content: space-between;
        gap: 15px;
        flex-wrap: wrap;
        color: #777b91;
        font-size: 11px;
        padding: 22px 0
    }

    .checkout-page .ck-footer a {
        color: inherit;
        text-decoration: none;
        margin-left: 16px
    }

    @media(max-width:900px) {
        .checkout-page .ck-columns {
            grid-template-columns: 1fr
        }

        .checkout-page .ck-summary {
            position: static
        }

        .checkout-page .ck-price {
            position: static;
            transform: none;
            text-align: left;
            margin-top: 18px;
            width: max-content
        }

        .checkout-page .ck-benefits {
            grid-template-columns: repeat(2, 1fr)
        }
    }

    @media(max-width:560px) {
        .checkout-page .ck-card {
            padding: 19px
        }

        .checkout-page .ck-hero {
            padding: 22px
        }

        .checkout-page .ck-hero h2 {
            font-size: 22px
        }

        .checkout-page .ck-benefits {
            grid-template-columns: 1fr
        }

        .checkout-page .ck-payment-panel {
            grid-template-columns: 1fr
        }

        .checkout-page .ck-methods {
            grid-template-columns: 1fr
        }

        .checkout-page .ck-total {
            margin-left: -19px;
            margin-right: -19px;
            padding-left: 19px;
            padding-right: 19px
        }

        .checkout-page .ck-total strong {
            font-size: 21px
        }
    }
</style>

<div class="col-12 checkout-page">
    <div class="ck-topline">
        <div><a href="<?= $esc(url('pricing')) ?>">♙ Nâng cấp tài khoản</a><span class="mx-2 text-muted">›</span><strong>Thanh toán <?= $esc($planName) ?></strong></div>
        <div class="ck-trust"><span>♢ Bảo mật SSL 256-bit</span><span>•</span><span>↻ Hỗ trợ trong quá trình thanh toán</span></div>
    </div>

    <section class="ck-hero">
        <span class="ck-tag">★ GÓI DỊCH VỤ DÀNH CHO BẠN</span>
        <h2><?= $esc($planName) ?> — <?= $esc($durationLabel) ?></h2>
        <p><?= $esc($description) ?></p>
        <div class="ck-price">
            <?php if ($listPrice > $salePrice): ?><div class="ck-old"><?= $moneyValue($listPrice) ?></div><?php endif; ?>
            <strong><?= $moneyValue($salePrice) ?></strong>
            <span class="ck-month">~<?= $moneyValue($monthlyPrice) ?> / tháng</span>
        </div>
        <div class="ck-benefits">
            <span>Tạo và chỉnh sửa CV không giới hạn</span>
            <span>Mẫu CV chuyên nghiệp, hiện đại</span>
            <span>Chấm điểm và tối ưu hồ sơ ATS</span>
            <span>Xuất PDF chất lượng cao</span>
            <span>AI hỗ trợ tư vấn 24/7</span>
            <span>Gợi ý Cover Letter chuẩn ngành</span>
        </div>
    </section>

    <form method="post" action="<?= $esc(url('checkout', ['plan' => (int) ($plan['id'] ?? 0)])) ?>" id="checkoutForm">
        <?= csrf_field() ?>
        <div class="ck-columns">
            <div>
                <section class="ck-card">
                    <h3 class="ck-section-title"><span class="ck-step">1</span> Phương thức thanh toán <span class="ck-muted ms-auto fw-normal">Tự động xử lý sau khi xác nhận</span></h3>
                    <div class="ck-methods">
                        <?php
                        $methodGroups = [
                            ['vietqr', 'vnpay', 'momo'],
                            ['visa', 'stripe', 'bank_wire'],
                        ];
                        $visibleMethods = array_values(array_intersect($methods, ['vietqr', 'vnpay', 'momo', 'visa', 'stripe', 'bank_wire']));
                        foreach ($visibleMethods as $i => $method):
                            $label = $methodLabels[$method] ?? ucfirst($method);
                        ?>
                            <div class="ck-method">
                                <input type="radio" name="payment_method" id="method_<?= $esc($method) ?>" value="<?= $esc($method) ?>" <?= $selectedMethod === $method ? 'checked' : '' ?> required>
                                <label for="method_<?= $esc($method) ?>"><?= $method === 'vietqr' ? '▦ ' : ($method === 'momo' ? '▣ ' : ($method === 'visa' ? '▤ ' : '◈ ')) ?><?= $esc($label) ?></label>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <div class="ck-payment-panel" id="bankPanel">
                        <div class="ck-qr">
                            <small class="fw-bold text-primary">VietQR</small>
                            <div class="ck-qr-mark" aria-label="Minh họa mã QR">▦</div>
                            <small class="text-muted">Mã QR thanh toán sẽ được cung cấp khi kết nối cổng thanh toán</small>
                        </div>
                        <div class="ck-bank-info">
                            <div class="ck-info-row"><small>Ngân hàng thụ hưởng</small><strong>Thông tin ngân hàng sẽ hiển thị tại bước xác nhận</strong></div>
                            <div class="ck-info-row"><small>Chủ tài khoản</small><strong>CVSmart AI</strong></div>
                            <div class="ck-info-row"><small>Số tài khoản</small><strong>Được cung cấp bởi cổng thanh toán</strong></div>
                            <div class="ck-info-row"><small>Nội dung chuyển khoản (Bắt buộc)</small><strong>CVSMART <?= $esc(strtoupper((string) ($plan['code'] ?? 'PRO'))) ?> #<?= (int) ($plan['id'] ?? 0) ?></strong></div>
                        </div>
                    </div>
                    <div class="ck-note"><span class="text-primary fw-bold">ⓘ</span><span>Chọn phương thức thanh toán phù hợp. Giao dịch sẽ được xử lý theo cổng thanh toán tương ứng; vui lòng không chuyển khoản vào tài khoản chưa được hệ thống xác thực.</span></div>
                </section>

                <section class="ck-card">
                    <h3 class="ck-section-title"><span class="ck-step">2</span> Ưu đãi &amp; Thông tin xuất hóa đơn</h3>
                    <label for="voucher_code" class="form-label small fw-semibold">Mã khuyến mãi / Voucher ưu đãi</label>
                    <div class="ck-voucher">
                        <input type="text" id="voucher_code" name="voucher_code" value="<?= $esc($voucherCode) ?>" placeholder="Nhập mã ưu đãi" autocomplete="off">
                        <button type="button" id="applyVoucher">Áp dụng</button>
                    </div>
                    <div id="voucherMessage" class="small mt-2 text-muted" aria-live="polite">Ưu đãi sẽ được kiểm tra khi bạn xác nhận thanh toán.</div>
                    <label class="ck-vat">
                        <input type="checkbox" name="vat_invoice_requested" value="1" <?= $vatRequested ? 'checked' : '' ?>>
                        <span><strong>Yêu cầu xuất hóa đơn điện tử VAT (Doanh nghiệp)</strong><small class="d-block text-muted mt-1">Vui lòng cập nhật thông tin doanh nghiệp sau khi tạo hóa đơn.</small></span>
                    </label>
                </section>
            </div>

            <aside>
                <section class="ck-card ck-summary">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h3>Tóm tắt đơn hàng</h3><span class="ck-pill"><?= $esc($durationLabel) ?></span>
                    </div>
                    <div class="ck-summary-line"><span><?= $esc($planName) ?><small class="d-block ck-muted">Thời hạn <?= $duration ?> tháng</small></span><strong><?= $moneyValue($listPrice) ?></strong></div>
                    <?php if ($planDiscount > 0): ?>
                        <div class="ck-summary-line"><span class="ck-discount">％ Ưu đãi thành viên</span><strong class="ck-discount">-<?= $moneyValue($planDiscount) ?></strong></div>
                    <?php endif; ?>
                    <div class="ck-summary-line" id="voucherSummary" hidden><span class="ck-discount">♧ Mã giảm giá</span><strong class="ck-discount" id="voucherAmount">-0 VNĐ</strong></div>
                    <div class="ck-summary-line"><span>Thuế GTGT (VAT 10%)</span><strong>Đã bao gồm</strong></div>
                    <div class="ck-total">
                        <div><strong class="d-block text-dark" style="font-size:16px">Tổng thanh toán:</strong><small class="ck-muted">Thanh toán một lần duy nhất</small></div><strong id="totalAmount"><?= $moneyValue($salePrice) ?></strong>
                    </div>
                    <button type="submit" class="ck-pay-btn">♙ &nbsp; Xác nhận &amp; Hoàn tất thanh toán</button>
                    <div class="ck-safe">♢ Giao dịch được bảo vệ bằng mã hóa SSL 256-bit</div>
                    <div class="ck-perks"><span>☑ Kích hoạt theo trạng thái giao dịch</span><span>◉ Hỗ trợ qua hệ thống CVSmart</span></div>
                </section>
                <section class="ck-review">
                    <div class="d-flex justify-content-between align-items-center"><span class="ck-stars">★★★★★</span><strong class="small">4.9 / 5.0 Đánh giá</strong></div>
                    <blockquote>“CVSmart giúp tôi tối ưu hồ sơ chuyên nghiệp hơn, tiết kiệm nhiều thời gian khi tìm kiếm cơ hội việc làm.”</blockquote>
                    <div class="small fw-semibold">Người dùng CVSmart</div>
                    <div class="small text-muted mt-1">Đồng hành cùng hành trình phát triển sự nghiệp</div>
                </section>
            </aside>
        </div>
    </form>
    <footer class="ck-footer"><span>© <?= date('Y') ?> CVSmart AI Technologies. Built for next-generation career growth.</span><span><a href="#">Security &amp; Encryption</a><a href="#">Privacy Policy</a><a href="#">Terms of Service</a></span></footer>
</div>

<script>
    (function() {
        const radios = document.querySelectorAll('.checkout-page input[name="payment_method"]');
        const bankPanel = document.getElementById('bankPanel');
        const voucherInput = document.getElementById('voucher_code');
        const voucherButton = document.getElementById('applyVoucher');
        const voucherMessage = document.getElementById('voucherMessage');
        const voucherSummary = document.getElementById('voucherSummary');
        const voucherAmount = document.getElementById('voucherAmount');
        const totalAmount = document.getElementById('totalAmount');
        const baseAmount = <?= $salePrice ?>;
        const money = value => new Intl.NumberFormat('vi-VN').format(value) + ' VNĐ';

        radios.forEach(radio => radio.addEventListener('change', function() {
            bankPanel.style.display = ['vietqr', 'bank_wire'].includes(this.value) ? 'grid' : 'none';
        }));
        const checked = document.querySelector('.checkout-page input[name="payment_method"]:checked');
        if (checked) bankPanel.style.display = ['vietqr', 'bank_wire'].includes(checked.value) ? 'grid' : 'none';

        voucherButton.addEventListener('click', async function() {
            const code = voucherInput.value.trim();
            if (!code) {
                voucherMessage.textContent = 'Vui lòng nhập mã ưu đãi.';
                voucherMessage.className = 'small mt-2 text-danger';
                return;
            }
            voucherButton.disabled = true;
            voucherButton.textContent = 'Đang kiểm tra…';
            try {
                const token = document.querySelector('#checkoutForm input[name="_token"]')?.value || '';
                const response = await fetch(<?= json_encode(url('checkout/voucher')) ?>, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded;charset=UTF-8',
                        'X-CSRF-TOKEN': token
                    },
                    body: new URLSearchParams({
                        code
                    })
                });
                const result = await response.json();
                if (!result.valid) throw new Error('Mã giảm giá không hợp lệ hoặc đã hết hạn.');
                const discount = Math.min(Number(result.discount) || 0, baseAmount);
                voucherSummary.hidden = false;
                voucherAmount.textContent = '-' + money(discount);
                totalAmount.textContent = money(baseAmount - discount);
                voucherMessage.textContent = result.note || 'Áp dụng mã giảm giá thành công.';
                voucherMessage.className = 'small mt-2 text-success';
            } catch (error) {
                voucherSummary.hidden = true;
                totalAmount.textContent = money(baseAmount);
                voucherMessage.textContent = error.message || 'Không thể kiểm tra mã. Vui lòng thử lại.';
                voucherMessage.className = 'small mt-2 text-danger';
            } finally {
                voucherButton.disabled = false;
                voucherButton.textContent = 'Áp dụng';
            }
        });
    })();
</script>