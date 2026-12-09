<?php

/**
 * View: client/pricing/index
 * Dữ liệu từ PricingController::index(): $candidatePlans, $recruiterPlans, $enterprisePlans
 * Không truy vấn database tại view; nút mua sử dụng route checkout hiện có.
 */
$candidatePlans  = is_array($candidatePlans ?? null) ? $candidatePlans : [];
$recruiterPlans  = is_array($recruiterPlans ?? null) ? $recruiterPlans : [];
$enterprisePlans = is_array($enterprisePlans ?? null) ? $enterprisePlans : [];
$esc = static fn($value): string => e((string) ($value ?? ''));
$money = static fn($value): string => number_format((float) $value, 0, ',', '.') . ' VNĐ';
$user = function_exists('auth') ? auth() : null;
$role = (string) ($user['role_code'] ?? '');
$isLoggedIn = !empty($user);

// Chọn đúng gói Pro Candidate 1 năm. Không lấy candidatePlans[0] vì
// danh sách được sắp theo giá và Free Member (0đ) luôn đứng đầu.
$candidatePlan = null;
foreach ($candidatePlans as $plan) {
    $code = strtoupper((string) ($plan['code'] ?? ''));
    $name = mb_strtolower((string) ($plan['name'] ?? ''), 'UTF-8');
    if ($code === 'PRO_CAND_1Y' || (str_contains($name, 'pro candidate') && (int) ($plan['duration_months'] ?? 0) === 12)) {
        $candidatePlan = $plan;
        break;
    }
}
// Dự phòng nếu gói PRO_CAND_1Y chưa được cấu hình.
if (!$candidatePlan) {
    foreach ($candidatePlans as $plan) {
        if ((int) ($plan['sale_price'] ?? 0) > 0) {
            $candidatePlan = $plan;
            break;
        }
    }
}
$recruiterPlan = $recruiterPlans[0] ?? ($enterprisePlans[0] ?? null);
$enterprisePlan = $enterprisePlans[0] ?? null;

$durationText = static function (array $plan): string {
    $months = max(1, (int) ($plan['duration_months'] ?? 1));
    if ($months >= 12 && $months % 12 === 0) return (int) ($months / 12) . ' năm';
    return $months . ' tháng';
};
$planPrice = static function (array $plan): int {
    return (int) ($plan['sale_price'] ?? $plan['list_price'] ?? 0);
};
$planListPrice = static function (array $plan): int {
    return (int) ($plan['list_price'] ?? $plan['sale_price'] ?? 0);
};
$discountPercent = static function (array $plan) use ($planListPrice, $planPrice): int {
    $list = $planListPrice($plan);
    return $list > 0 ? (int) round(max(0, $list - $planPrice($plan)) / $list * 100) : 0;
};
$featuresFor = static function (?array $plan, array $fallback): array {
    if (!$plan) return $fallback;
    $description = trim((string) ($plan['description'] ?? ''));
    if ($description === '') return $fallback;
    // Cho phép quản trị viên nhập quyền lợi theo từng dòng hoặc phân cách bằng dấu chấm phẩy.
    $parts = preg_split('/[\r\n;]+/', $description);
    $parts = array_values(array_filter(array_map('trim', $parts), static fn($v) => $v !== ''));
    return $parts ?: $fallback;
};
// Quyền lợi theo đúng bảng giá thiết kế; description trong DB có thể chỉ
// chứa một dòng mô tả ngắn nên không dùng nó thay cho danh sách này.
$proFeatures = [
    '48+ mẫu Harvard',
    'PDF không watermark',
    'Tạo & sửa CV không giới hạn',
    'Chấm điểm & tối ưu từ khóa ATS',
    'AI Chatbot tư vấn 24/7',
];
$recruiterFeatures = [
    '3 seats',
    'Gói tuyển dụng cơ bản',
    'Hạn ngạch ATS 20.000 hồ sơ',
];

$canBuyCandidate = $isLoggedIn && $role === 'candidate';
$canBuyRecruiter = $isLoggedIn && $role === 'recruiter';
$candidateCta = !$isLoggedIn ? url('login') : ($canBuyCandidate && $candidatePlan ? url('checkout', ['plan' => (int) $candidatePlan['id']]) : url('register'));
$recruiterCta = !$isLoggedIn ? url('login') : ($canBuyRecruiter && $recruiterPlan ? url('checkout', ['plan' => (int) $recruiterPlan['id']]) : url('register'));
?>

<style>
    .pricing-page {
        --pr-ink: #19192f;
        --pr-muted: #77798c;
        --pr-purple: #4934c5;
        --pr-purple-2: #783ecb;
        color: var(--pr-ink);
        padding: 10px 0 28px;
        font-family: inherit;
    }

    .pricing-page *,
    .pricing-page *::before,
    .pricing-page *::after {
        box-sizing: border-box;
    }

    .pricing-page a {
        text-decoration: none;
    }

    .pricing-page .pr-shell {
        max-width: 1240px;
        margin: 0 auto;
    }

    .pricing-page .pr-crumb {
        display: flex;
        align-items: center;
        gap: 9px;
        padding: 14px 18px;
        margin-bottom: 22px;
        border: 1px solid #eeecf8;
        border-radius: 15px;
        background: #f5f4fc;
        color: #26234c;
        font-size: 13px;
        font-weight: 600;
    }

    .pricing-page .pr-crumb span {
        color: #9996ad;
        font-size: 18px;
        font-weight: 400;
    }

    .pricing-page .pr-plans {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 20px;
        align-items: stretch;
        margin-bottom: 28px;
    }

    .pricing-page .pr-card {
        min-width: 0;
        display: flex;
        flex-direction: column;
        padding: 25px 23px 23px;
        border: 1px solid #e9e7f0;
        border-radius: 19px;
        background: #fff;
        box-shadow: 0 3px 12px rgba(30, 25, 70, .045);
    }

    .pricing-page .pr-card.featured {
        border: 2px solid #6244a4;
        padding: 24px 22px 22px;
        box-shadow: 0 10px 24px rgba(73, 52, 150, .15);
    }

    .pricing-page .pr-audience {
        min-height: 54px;
        margin: 0 0 17px;
        font-size: 20px;
        line-height: 1.35;
        font-weight: 500;
    }

    .pricing-page .pr-name {
        margin: 0 0 7px;
        font-size: 20px;
        line-height: 1.35;
        font-weight: 700;
    }

    .pricing-page .pr-price {
        margin: 0;
        font-size: clamp(26px, 2.7vw, 34px);
        line-height: 1.2;
        letter-spacing: -.8px;
        font-weight: 750;
        white-space: nowrap;
    }

    .pricing-page .pr-price small {
        font-size: 17px;
        letter-spacing: 0;
        font-weight: 600;
    }

    .pricing-page .pr-old {
        min-height: 23px;
        margin-top: 7px;
        color: #858592;
        font-size: 14px;
        text-decoration: line-through;
    }

    .pricing-page .pr-saving {
        display: inline-block;
        align-self: flex-start;
        margin-top: 8px;
        padding: 5px 9px;
        border-radius: 7px;
        background: #edf3fc;
        color: #293c5c;
        font-size: 13px;
    }

    .pricing-page .pr-rule {
        border: 0;
        border-top: 1px solid #e8e6ed;
        margin: 23px 0 18px;
        opacity: 1;
    }

    .pricing-page .pr-features {
        list-style: none;
        margin: 0 0 25px;
        padding: 0;
        flex: 1;
    }

    .pricing-page .pr-features li {
        position: relative;
        padding: 0 0 0 22px;
        margin: 0 0 15px;
        font-size: 14px;
        line-height: 1.5;
    }

    .pricing-page .pr-features li::before {
        content: '';
        position: absolute;
        top: 6px;
        left: 0;
        width: 12px;
        height: 12px;
        border-radius: 50%;
        background: #5a4aa3;
        box-shadow: inset 0 0 0 4px #eeebfa;
    }

    .pricing-page .pr-btn {
        display: flex;
        justify-content: center;
        align-items: center;
        width: 100%;
        min-height: 43px;
        padding: 10px 15px;
        border: 0;
        border-radius: 10px;
        background: linear-gradient(100deg, #382bb7, #7540c9);
        color: #fff;
        font-size: 14px;
        font-weight: 650;
        text-align: center;
        box-shadow: 0 3px 7px rgba(61, 43, 168, .18);
        transition: transform .18s, filter .18s;
    }

    .pricing-page .pr-btn:hover {
        color: #fff;
        filter: brightness(1.07);
        transform: translateY(-1px);
    }

    .pricing-page .pr-btn.muted {
        background: #e8e8ed;
        color: #777987;
        box-shadow: none;
        cursor: default;
    }

    .pricing-page .pr-section {
        padding: 22px 23px 25px;
        border: 1px solid #eeedf3;
        border-radius: 19px;
        background: #fff;
        box-shadow: 0 3px 12px rgba(30, 25, 70, .035);
    }

    .pricing-page .pr-section h2 {
        margin: 0 0 19px;
        font-size: 19px;
        font-weight: 650;
    }

    .pricing-page .pr-feature-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 20px 24px;
    }

    .pricing-page .pr-feature {
        display: flex;
        gap: 12px;
        min-width: 0;
        align-items: flex-start;
    }

    .pricing-page .pr-feature-icon {
        display: grid;
        place-items: center;
        flex: 0 0 34px;
        width: 34px;
        height: 34px;
        border-radius: 10px;
        background: #f0eff9;
        color: #51418f;
        font-size: 17px;
    }

    .pricing-page .pr-feature strong {
        display: block;
        margin: 1px 0 3px;
        font-size: 13px;
        font-weight: 650;
    }

    .pricing-page .pr-feature small {
        display: block;
        color: #55576a;
        font-size: 12px;
        line-height: 1.5;
    }

    .pricing-page .pr-empty {
        padding: 13px 14px;
        border: 1px dashed #d9d5e8;
        border-radius: 10px;
        color: var(--pr-muted);
        font-size: 13px;
    }

    @media (max-width: 900px) {
        .pricing-page .pr-plans {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .pricing-page .pr-card:last-child {
            grid-column: 1 / -1;
        }

        .pricing-page .pr-feature-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 600px) {
        .pricing-page {
            padding-top: 4px;
        }

        .pricing-page .pr-plans,
        .pricing-page .pr-feature-grid {
            grid-template-columns: 1fr;
        }

        .pricing-page .pr-card:last-child {
            grid-column: auto;
        }

        .pricing-page .pr-card,
        .pricing-page .pr-card.featured {
            padding: 21px 18px;
        }

        .pricing-page .pr-audience {
            min-height: 0;
            margin-bottom: 15px;
            font-size: 18px;
        }

        .pricing-page .pr-price {
            white-space: normal;
        }

        .pricing-page .pr-section {
            padding: 20px 17px;
        }
    }
</style>

<div class="col-12 pricing-page">
    <div class="pr-shell">
        <div class="pr-crumb">Bảng giá dịch vụ <span>›</span></div>

        <section class="pr-plans" aria-label="Các gói dịch vụ">
            <!-- Gói miễn phí -->
            <article class="pr-card">
                <p class="pr-audience">Dành cho Ứng viên</p>
                <h2 class="pr-name">Free Member</h2>
                <p class="pr-price">Miễn phí</p>
                <div class="pr-old">&nbsp;</div>
                <hr class="pr-rule">
                <ul class="pr-features">
                    <li>1 bản xuất PDF chuẩn ATS</li>
                </ul>
                <?php if ($isLoggedIn && $role === 'candidate'): ?>
                    <span class="pr-btn muted">Gói miễn phí</span>
                <?php else: ?>
                    <a class="pr-btn muted" href="<?= $esc(url($isLoggedIn ? 'register' : 'register')) ?>">Chọn Gói Miễn phí</a>
                <?php endif; ?>
            </article>

            <!-- Gói ứng viên -->
            <article class="pr-card featured">
                <p class="pr-audience">Dành cho Ứng viên</p>
                <h2 class="pr-name"><?= $candidatePlan ? $esc($candidatePlan['name'] ?? 'Pro Candidate') : 'Pro Candidate' ?></h2>
                <?php if ($candidatePlan): ?>
                    <?php $candidateList = $planListPrice($candidatePlan);
                    $candidateSale = $planPrice($candidatePlan); ?>
                    <p class="pr-price"><?= $money($candidateSale) ?></p>
                    <div class="pr-old"><?= $candidateList > $candidateSale ? $money($candidateList) : '&nbsp;' ?></div>
                    <?php if ($discountPercent($candidatePlan) > 0): ?><span class="pr-saving">Tiết kiệm <?= $discountPercent($candidatePlan) ?>%</span><?php endif; ?>
                <?php else: ?>
                    <p class="pr-price">Đang cập nhật</p>
                    <div class="pr-old">&nbsp;</div>
                <?php endif; ?>
                <hr class="pr-rule">
                <ul class="pr-features">
                    <?php foreach ($proFeatures as $feature): ?><li><?= $esc($feature) ?></li><?php endforeach; ?>
                </ul>
                <?php if ($candidatePlan): ?>
                    <a class="pr-btn" href="<?= $esc($candidateCta) ?>"><?= $canBuyCandidate ? 'Đăng ký Gói Pro' : 'Đăng nhập để đăng ký' ?></a>
                <?php else: ?><span class="pr-btn muted">Chưa có gói đang bán</span><?php endif; ?>
            </article>

            <!-- Gói nhà tuyển dụng -->
            <article class="pr-card">
                <p class="pr-audience">Dành cho Nhà tuyển dụng &amp; Doanh nghiệp</p>
                <h2 class="pr-name"><?= $recruiterPlan ? $esc($recruiterPlan['name'] ?? 'Pro Recruiter') : 'Pro Recruiter' ?></h2>
                <?php if ($recruiterPlan): ?>
                    <?php $recruiterList = $planListPrice($recruiterPlan);
                    $recruiterSale = $planPrice($recruiterPlan); ?>
                    <p class="pr-price"><?= $money($recruiterSale) ?><small> / <?= $esc($durationText($recruiterPlan)) ?></small></p>
                    <div class="pr-old"><?= $recruiterList > $recruiterSale ? $money($recruiterList) : '&nbsp;' ?></div>
                <?php else: ?>
                    <p class="pr-price">Liên hệ</p>
                    <div class="pr-old">&nbsp;</div>
                <?php endif; ?>
                <hr class="pr-rule">
                <ul class="pr-features">
                    <?php foreach ($recruiterFeatures as $feature): ?><li><?= $esc($feature) ?></li><?php endforeach; ?>
                </ul>
                <?php if ($recruiterPlan): ?>
                    <a class="pr-btn" href="<?= $esc($recruiterCta) ?>"><?= $canBuyRecruiter ? 'Chọn Gói Tuyển dụng' : 'Đăng nhập để đăng ký' ?></a>
                <?php else: ?><span class="pr-btn muted">Chưa có gói đang bán</span><?php endif; ?>
            </article>
        </section>

        <section class="pr-section" aria-labelledby="pr-core-title">
            <h2 id="pr-core-title">Các tính năng cốt lõi</h2>
            <div class="pr-feature-grid">
                <div class="pr-feature"><span class="pr-feature-icon" aria-hidden="true">♧</span>
                    <div><strong>1 bản xuất PDF chuẩn ATS</strong><small>Xuất CV rõ ràng, thân thiện với hệ thống tuyển dụng ATS.</small></div>
                </div>
                <div class="pr-feature"><span class="pr-feature-icon" aria-hidden="true">▤</span>
                    <div><strong>PDF không watermark</strong><small>Tải xuống hồ sơ chuyên nghiệp, không gắn hình mờ.</small></div>
                </div>
                <div class="pr-feature"><span class="pr-feature-icon" aria-hidden="true">▧</span>
                    <div><strong>Mẫu CV chuyên nghiệp</strong><small>Nhiều mẫu CV hiện đại, phù hợp nhiều ngành nghề.</small></div>
                </div>
                <div class="pr-feature"><span class="pr-feature-icon" aria-hidden="true">☷</span>
                    <div><strong>Tạo &amp; sửa CV</strong><small>Tạo và cập nhật nội dung CV thuận tiện, nhanh chóng.</small></div>
                </div>
                <div class="pr-feature"><span class="pr-feature-icon" aria-hidden="true">♧</span>
                    <div><strong>Chấm điểm &amp; tối ưu từ khóa ATS</strong><small>Phân tích CV và gợi ý cải thiện mức độ phù hợp.</small></div>
                </div>
                <div class="pr-feature"><span class="pr-feature-icon" aria-hidden="true">✧</span>
                    <div><strong>AI Chatbot tư vấn 24/7</strong><small>Hỗ trợ giải đáp và định hướng hoàn thiện hồ sơ.</small></div>
                </div>
            </div>
        </section>
    </div>
</div>