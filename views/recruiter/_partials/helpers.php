<?php
/**
 * Helper riêng cho giao diện nhà tuyển dụng (chỉ dùng trong views/recruiter/*).
 * Mọi hàm đều bọc function_exists để require nhiều lần không lỗi.
 */

if (!function_exists('rc_job_status')) {
    /** @return array{0:string,1:string} [nhãn, class badge] */
    function rc_job_status(?string $status): array
    {
        return match ($status) {
            'open'   => ['Đang mở', 'rc-b-green'],
            'paused' => ['Tạm dừng', 'rc-b-amber'],
            'closed' => ['Đã đóng', 'rc-b-gray'],
            'draft'  => ['Bản nháp', 'rc-b-violet'],
            default  => [(string) $status, 'rc-b-gray'],
        };
    }
}

if (!function_exists('rc_availability')) {
    /** @return array{0:string,1:string} */
    function rc_availability(?string $v): array
    {
        return match ($v) {
            'open_now'         => ['Sẵn sàng đi làm ngay', 'rc-b-green'],
            'considering'      => ['Đang cân nhắc', 'rc-b-amber'],
            'recently_applied' => ['Mới ứng tuyển', 'rc-b-blue'],
            'contacted'        => ['Đã liên hệ', 'rc-b-gray'],
            default            => ['Chưa cập nhật', 'rc-b-gray'],
        };
    }
}

if (!function_exists('rc_work_mode')) {
    function rc_work_mode(?string $v): string
    {
        return match ($v) {
            'hybrid'  => 'Hybrid',
            'on_site' => 'Tại văn phòng',
            'remote'  => 'Remote',
            default   => $v ? (string) $v : '—',
        };
    }
}

if (!function_exists('rc_date')) {
    function rc_date(?string $d, string $fmt = 'd/m/Y'): string
    {
        if (!$d || !($t = strtotime($d))) return '—';
        return date($fmt, $t);
    }
}

if (!function_exists('rc_num')) {
    /** Số có tối đa 1 chữ số thập phân, bỏ ",0" thừa: 30 -> "30", 4.5 -> "4,5". */
    function rc_num($v): string
    {
        $s = number_format((float) $v, 1, ',', '.');
        return str_ends_with($s, ',0') ? substr($s, 0, -2) : $s;
    }
}

if (!function_exists('rc_m')) {
    /** Lương tính theo "triệu" (đúng quy ước của jobs / candidate_profiles). */
    function rc_m($v): string
    {
        if ($v === null || $v === '') return '—';
        return rc_num($v) . ' triệu';
    }
}

if (!function_exists('rc_range_m')) {
    function rc_range_m($min, $max): string
    {
        if ($min && $max) return rc_num($min) . ' - ' . rc_m($max);
        if ($max) return 'Tới ' . rc_m($max);
        if ($min) return 'Từ ' . rc_m($min);
        return 'Chưa cập nhật';
    }
}

if (!function_exists('rc_days_left')) {
    /** @return array{0:string,1:string} [văn bản, class màu] */
    function rc_days_left(?string $deadline): array
    {
        if (!$deadline) return ['Không giới hạn', 'rc-muted'];
        $diff = (int) floor((strtotime($deadline . ' 23:59:59') - time()) / 86400);
        if ($diff < 0)  return ['Đã quá hạn ' . abs($diff) . ' ngày', 'rc-danger'];
        if ($diff === 0) return ['Hết hạn hôm nay', 'rc-danger'];
        if ($diff <= 7) return ['Còn ' . $diff . ' ngày', 'rc-warn'];
        return ['Còn ' . $diff . ' ngày', 'rc-muted'];
    }
}

if (!function_exists('rc_initials')) {
    function rc_initials(?string $name): string
    {
        $parts = preg_split('/\s+/u', trim((string) $name), -1, PREG_SPLIT_NO_EMPTY);
        if (!$parts) return '?';
        $first = mb_substr($parts[0], 0, 1);
        $last  = count($parts) > 1 ? mb_substr(end($parts), 0, 1) : '';
        return mb_strtoupper($first . $last);
    }
}

if (!function_exists('rc_avatar')) {
    /** Ảnh đại diện; chưa có ảnh thì hiện chữ cái đầu trên nền màu theo tên. */
    function rc_avatar(array $row, int $size = 44): string
    {
        $name = (string) ($row['full_name'] ?? '');
        $url  = trim((string) ($row['avatar_url'] ?? ''));
        $style = 'width:' . $size . 'px;height:' . $size . 'px;font-size:' . round($size * 0.36) . 'px';
        if ($url !== '') {
            $src = preg_match('#^https?://#i', $url) ? $url : BASE_ASSETS_UPLOADS . ltrim($url, '/');
            return '<img class="rc-avatar" style="' . $style . '" src="' . e($src) . '" alt="' . e($name) . '">';
        }
        $hues = [248, 262, 200, 165, 28, 340, 220];
        $h = $hues[abs(crc32($name)) % count($hues)];
        return '<span class="rc-avatar" style="' . $style . ';background:hsl(' . $h . ' 70% 93%);color:hsl(' . $h . ' 60% 36%)">'
             . e(rc_initials($name)) . '</span>';
    }
}

if (!function_exists('rc_score_class')) {
    function rc_score_class($score): string
    {
        if ($score === null || $score === '') return 'rc-s-none';
        $s = (float) $score;
        if ($s >= 85) return 'rc-s-high';
        if ($s >= 70) return 'rc-s-mid';
        return 'rc-s-low';
    }
}

if (!function_exists('rc_stars')) {
    /** Hiển thị sao dạng chữ: ★ 4.9 */
    function rc_stars($rating): string
    {
        if ($rating === null || $rating === '') return '<span class="rc-muted">Chưa chấm</span>';
        return '<span class="rc-star"><i class="bi bi-star-fill"></i> ' . e(rtrim(rtrim(number_format((float) $rating, 2, '.', ''), '0'), '.') ?: '0') . '</span>';
    }
}

if (!function_exists('rc_page_url')) {
    /** URL trang hiện tại, giữ nguyên bộ lọc (kể cả ?action=) và đổi số trang. */
    function rc_page_url(int $page): string
    {
        $q = $_GET;
        $q['page'] = $page;
        return BASE_URL . '?' . http_build_query($q);
    }
}

if (!function_exists('rc_pagination')) {
    function rc_pagination(array $result): string
    {
        $pages = (int) ($result['pages'] ?? 1);
        $page  = (int) ($result['page'] ?? 1);
        if ($pages <= 1) return '';

        $nums = array_unique(array_filter([1, 2, $page - 1, $page, $page + 1, $pages - 1, $pages], fn($n) => $n >= 1 && $n <= $pages));
        sort($nums);

        $html = '<nav class="rc-pager" aria-label="Phân trang">';
        $html .= $page > 1
            ? '<a href="' . e(rc_page_url($page - 1)) . '" aria-label="Trang trước"><i class="bi bi-chevron-left"></i></a>'
            : '<span class="is-disabled"><i class="bi bi-chevron-left"></i></span>';
        $prev = 0;
        foreach ($nums as $n) {
            if ($prev && $n - $prev > 1) $html .= '<span class="is-gap">…</span>';
            $html .= $n === $page
                ? '<span class="is-active">' . $n . '</span>'
                : '<a href="' . e(rc_page_url($n)) . '">' . $n . '</a>';
            $prev = $n;
        }
        $html .= $page < $pages
            ? '<a href="' . e(rc_page_url($page + 1)) . '" aria-label="Trang sau"><i class="bi bi-chevron-right"></i></a>'
            : '<span class="is-disabled"><i class="bi bi-chevron-right"></i></span>';
        return $html . '</nav>';
    }
}

if (!function_exists('rc_field_error')) {
    function rc_field_error(string $key): string
    {
        $msg = errors($key);
        return $msg ? '<div class="rc-field-error">' . e($msg) . '</div>' : '';
    }
}

if (!function_exists('rc_has_old')) {
    function rc_has_old(): bool
    {
        return !empty($_SESSION['_old']);
    }
}

if (!function_exists('rc_link')) {
    /** Chuẩn hoá URL ngoài do ứng viên nhập; chỉ cho phép http/https (chặn javascript:, data:…). Trả null nếu không hợp lệ. */
    function rc_link(?string $url): ?string
    {
        $url = trim((string) $url);
        if ($url === '') return null;
        if (preg_match('#^https?://#i', $url)) return $url;
        if (preg_match('#^[a-z][a-z0-9+.\-]*:#i', $url)) return null;   // scheme khác → từ chối
        return 'https://' . ltrim($url, '/');
    }
}
