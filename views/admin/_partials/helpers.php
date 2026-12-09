<?php
// Hàm nhỏ dùng chung cho các view admin.

function ad_label(string $key): string
{
    static $labels = [
        'active' => 'Hoạt động', 'locked' => 'Bị khoá', 'unverified' => 'Chờ xác minh',
        'published' => 'Đã xuất bản', 'draft' => 'Nháp', 'open' => 'Đang mở', 'paused' => 'Tạm dừng', 'closed' => 'Đã đóng',
        'success' => 'Thành công', 'processing' => 'Đang xử lý', 'refunded' => 'Đã hoàn tiền', 'failed' => 'Thất bại',
        'expired' => 'Hết hạn', 'cancelled' => 'Đã huỷ',
        'candidate' => 'Ứng viên', 'recruiter' => 'Nhà tuyển dụng', 'enterprise' => 'Doanh nghiệp', 'admin' => 'Quản trị viên',
        'free' => 'Free', 'pro_vip' => 'Pro / VIP', '1_column' => '1 cột', '2_column' => '2 cột',
        'subscription' => 'Gói thuê bao', 'custom' => 'Tuỳ chỉnh',
        'vietqr' => 'VietQR', 'vnpay' => 'VNPay', 'momo' => 'MoMo', 'visa' => 'Visa', 'stripe' => 'Stripe', 'bank_wire' => 'Chuyển khoản',
    ];
    return $labels[$key] ?? $key;
}

function ad_badge(string $status): string
{
    return '<span class="ad-badge ad-' . e($status) . '">' . e(ad_label($status)) . '</span>';
}

function ad_pager(array $result, string $action, array $params = []): void
{
    if ($result['pages'] <= 1) return;
    echo '<nav class="ad-pager">';
    for ($i = 1; $i <= $result['pages']; $i++) {
        echo '<a' . ($i === $result['page'] ? ' class="on"' : '') . ' href="' . e(url($action, $params + ['page' => $i])) . '">' . $i . '</a>';
    }
    echo '</nav>';
}

/** Nút POST đơn lẻ (xoá, đổi trạng thái...). */
function ad_button(string $action, array $fields, string $label, string $confirm = '', string $class = ''): void
{
    echo '<form method="post" action="' . e(url($action)) . '" class="ad-inline"'
        . ($confirm ? ' onsubmit="return confirm(\'' . e($confirm) . '\')"' : '') . '>' . csrf_field();
    foreach ($fields as $name => $value) {
        echo '<input type="hidden" name="' . e($name) . '" value="' . e($value) . '">';
    }
    echo '<button class="ad-btn ' . e($class) . '">' . e($label) . '</button></form>';
}

/** Thông báo lỗi validate (mảng lỗi lưu trong session). */
function ad_errors(): void
{
    if (!errors()) return;
    echo '<ul class="ad-errors">';
    foreach (errors() as $message) echo '<li>' . e($message) . '</li>';
    echo '</ul>';
}

/** Ô nhập một trường của form: nhãn + input + lỗi. $value đã gồm old(). */
function ad_field(string $name, string $label, $value = '', string $type = 'text', string $extra = ''): void
{
    echo '<label class="ad-field"><span>' . e($label) . '</span>'
        . '<input type="' . e($type) . '" name="' . e($name) . '" value="' . e($value) . '" ' . $extra . '>';
    if (errors($name)) echo '<small class="ad-err">' . e(errors($name)) . '</small>';
    echo '</label>';
}

function ad_select(string $name, string $label, array $options, $selected = '', bool $blank = false): void
{
    echo '<label class="ad-field"><span>' . e($label) . '</span><select name="' . e($name) . '">';
    if ($blank) echo '<option value="">Tất cả</option>';
    foreach ($options as $value => $text) {
        echo '<option value="' . e($value) . '"' . ((string) $value === (string) $selected ? ' selected' : '') . '>' . e($text) . '</option>';
    }
    echo '</select>';
    if (errors($name)) echo '<small class="ad-err">' . e(errors($name)) . '</small>';
    echo '</label>';
}
