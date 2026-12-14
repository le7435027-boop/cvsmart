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
        'free' => 'Miễn phí', 'pro_vip' => 'Pro / VIP', '1_column' => '1 cột', '2_column' => '2 cột',
        'subscription' => 'Gói thuê bao', 'custom' => 'Tuỳ chỉnh',
        'vietqr' => 'VietQR', 'vnpay' => 'VNPay', 'momo' => 'MoMo', 'visa' => 'Visa', 'stripe' => 'Stripe', 'bank_wire' => 'Chuyển khoản',
    ];
    return $labels[$key] ?? $key;
}

function ad_badge(string $status): string
{
    return '<span class="ad-badge ad-' . e($status) . '">' . e(ad_label($status)) . '</span>';
}

/** Chip vai trò / hạng với màu theo mã. */
function ad_chip(string $code, ?string $text = null): string
{
    return '<span class="ad-chip ad-chip-' . e($code) . '">' . e($text ?? ad_label($code)) . '</span>';
}

function ad_icon_method(string $m): string
{
    static $icons = [
        'vietqr' => 'bi-qr-code', 'vnpay' => 'bi-qr-code-scan', 'momo' => 'bi-phone', 'visa' => 'bi-credit-card-2-front',
        'stripe' => 'bi-globe2', 'bank_wire' => 'bi-bank',
    ];
    return $icons[$m] ?? 'bi-wallet2';
}

/** Ký tự đầu (an toàn UTF-8, không cần mbstring). */
function ad_first_char(string $s): string
{
    return preg_match('/^./us', $s, $m) ? $m[0] : '';
}

function ad_upper(string $s): string
{
    return function_exists('mb_strtoupper') ? mb_strtoupper($s) : strtoupper($s);
}

function ad_lower(string $s): string
{
    return function_exists('mb_strtolower') ? mb_strtolower($s) : strtolower($s);
}

function ad_initials(string $name): string
{
    $parts = preg_split('/\s+/u', trim($name)) ?: [];
    if (!$parts || $parts[0] === '') return '?';
    $first = ad_first_char($parts[0]);
    $last  = count($parts) > 1 ? ad_first_char((string) end($parts)) : '';
    return ad_upper($first . $last);
}

/** Avatar chữ cái đầu, màu cố định theo tên. */
function ad_avatar(string $name, string $size = ''): string
{
    $tone = crc32($name) % 6;
    return '<span class="ad-av ad-av' . $tone . ($size ? ' ad-av-' . e($size) : '') . '">' . e(ad_initials($name)) . '</span>';
}

/** Rút gọn tiền: 1.48 Tỷ, 980 Tr, 12 K. */
function ad_money_short($n): string
{
    $n = (float) $n;
    if ($n >= 1e9) return rtrim(rtrim(number_format($n / 1e9, 2, ',', '.'), '0'), ',') . ' tỷ';
    if ($n >= 1e6) return rtrim(rtrim(number_format($n / 1e6, 1, ',', '.'), '0'), ',') . ' tr';
    if ($n >= 1e3) return rtrim(rtrim(number_format($n / 1e3, 1, ',', '.'), '0'), ',') . 'k';
    return number_format($n, 0, ',', '.');
}

/** "5 phút trước", "Hôm qua"... */
function ad_ago(?string $datetime): string
{
    if (!$datetime) return '—';
    $diff = time() - strtotime($datetime);
    if ($diff < 0) return date('d/m/Y', strtotime($datetime));
    if ($diff < 60) return 'Vừa xong';
    if ($diff < 3600) return floor($diff / 60) . ' phút trước';
    if ($diff < 86400) return floor($diff / 3600) . ' giờ trước';
    if ($diff < 86400 * 30) return floor($diff / 86400) . ' ngày trước';
    return date('d/m/Y', strtotime($datetime));
}

/** Thẻ số liệu. $tone: violet|cyan|green|red|amber */
function ad_kpi(string $label, string $value, string $icon = 'bi-bar-chart', string $tone = 'violet', string $sub = '', string $href = ''): void
{
    $tag = $href ? 'a href="' . e($href) . '"' : 'div';
    $end = $href ? 'a' : 'div';
    echo '<' . $tag . ' class="ad-kpi ad-t-' . e($tone) . '"><div class="ad-kpi-top"><span>' . e($label) . '</span><i class="bi ' . e($icon) . '"></i></div>'
        . '<b>' . e($value) . '</b>' . ($sub !== '' ? '<small>' . e($sub) . '</small>' : '') . '</' . $end . '>';
}

/** Dải lọc nhanh dạng pill: $items [value => label]; giữ nguyên các tham số lọc khác. */
function ad_pills(array $items, string $current, string $action, array $params = [], string $key = 'status', string $allLabel = 'Tất cả'): void
{
    unset($params[$key], $params['page']);
    echo '<div class="ad-pills"><a class="' . ($current === '' ? 'on' : '') . '" href="' . e(url($action, $params)) . '">' . e($allLabel) . '</a>';
    foreach ($items as $value => $label) {
        echo '<a class="' . ((string) $value === $current ? 'on' : '') . '" href="' . e(url($action, $params + [$key => $value])) . '">' . e($label) . '</a>';
    }
    echo '</div>';
}

function ad_pager(array $result, string $action, array $params = []): void
{
    if ($result['pages'] <= 1) return;
    $page = (int) $result['page'];
    $pages = (int) $result['pages'];
    $link = fn(int $i, string $text, string $cls = '') => '<a' . ($cls ? ' class="' . $cls . '"' : '') . ' href="' . e(url($action, $params + ['page' => $i])) . '">' . $text . '</a>';
    echo '<div class="ad-pagebar"><span>Trang <b>' . $page . '</b> / ' . $pages . ' · ' . (int) $result['total'] . ' bản ghi</span><nav class="ad-pager">';
    if ($page > 1) echo $link($page - 1, '<i class="bi bi-chevron-left"></i>');
    $shown = array_unique(array_filter([1, $page - 1, $page, $page + 1, $pages], fn($i) => $i >= 1 && $i <= $pages));
    sort($shown);
    $prev = 0;
    foreach ($shown as $i) {
        if ($i - $prev > 1) echo '<span class="gap">…</span>';
        echo $link($i, (string) $i, $i === $page ? 'on' : '');
        $prev = $i;
    }
    if ($page < $pages) echo $link($page + 1, '<i class="bi bi-chevron-right"></i>');
    echo '</nav></div>';
}

/** Nút POST đơn lẻ (xoá, đổi trạng thái...). */
function ad_button(string $action, array $fields, string $label, string $confirm = '', string $class = '', string $icon = ''): void
{
    echo '<form method="post" action="' . e(url($action)) . '" class="ad-inline"'
        . ($confirm ? ' onsubmit="return confirm(\'' . e($confirm) . '\')"' : '') . '>' . csrf_field();
    foreach ($fields as $name => $value) {
        echo '<input type="hidden" name="' . e($name) . '" value="' . e($value) . '">';
    }
    echo '<button class="ad-btn ' . e($class) . '"' . ($icon ? ' title="' . e($label) . '"' : '') . '>'
        . ($icon ? '<i class="bi ' . e($icon) . '"></i>' : '') . ($icon && $class === 'ico' ? '' : e($label)) . '</button></form>';
}

/** Nút icon tròn (POST). */
function ad_ico_button(string $action, array $fields, string $icon, string $title, string $confirm = '', string $class = ''): void
{
    echo '<form method="post" action="' . e(url($action)) . '" class="ad-inline"'
        . ($confirm ? ' onsubmit="return confirm(\'' . e($confirm) . '\')"' : '') . '>' . csrf_field();
    foreach ($fields as $name => $value) {
        echo '<input type="hidden" name="' . e($name) . '" value="' . e($value) . '">';
    }
    echo '<button class="ad-ico ' . e($class) . '" title="' . e($title) . '" aria-label="' . e($title) . '"><i class="bi ' . e($icon) . '"></i></button></form>';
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

/** Nhóm lựa chọn dạng thẻ (radio). $options: [value => [title, sub]] */
function ad_radio_cards(string $name, string $label, array $options, $selected = ''): void
{
    echo '<div class="ad-field full"><span>' . e($label) . '</span><div class="ad-radios">';
    foreach ($options as $value => $info) {
        echo '<label class="ad-radio"><input type="radio" name="' . e($name) . '" value="' . e($value) . '"' . ((string) $value === (string) $selected ? ' checked' : '') . '>'
            . '<b>' . e($info[0]) . '</b><small>' . e($info[1] ?? '') . '</small></label>';
    }
    echo '</div>';
    if (errors($name)) echo '<small class="ad-err">' . e(errors($name)) . '</small>';
    echo '</div>';
}
