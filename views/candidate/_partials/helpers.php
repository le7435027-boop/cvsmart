<?php
/**
 * Helper riêng cho giao diện ứng viên (chỉ dùng trong views/candidate/*).
 * Dùng chung hệ thiết kế "rc-*" với giao diện nhà tuyển dụng nên nạp luôn helper + CSS của recruiter.
 * Mọi hàm đều bọc function_exists để require nhiều lần không lỗi.
 */
require_once __DIR__ . '/../../recruiter/_partials/helpers.php';

if (!function_exists('cd_stage')) {
    /** Giai đoạn tuyển dụng → [nhãn ngắn cho ứng viên, class badge, icon]. */
    function cd_stage(?string $code): array
    {
        return match ($code) {
            'new'            => ['Đã nộp hồ sơ', 'rc-b-gray', 'bi-send-check'],
            'screened'       => ['Đã sàng lọc', 'rc-b-blue', 'bi-funnel'],
            'tech_interview' => ['Phỏng vấn chuyên môn', 'rc-b-violet', 'bi-chat-dots'],
            'culture_offer'  => ['Văn hoá & Offer', 'rc-b-amber', 'bi-envelope-paper'],
            'hired'          => ['Trúng tuyển', 'rc-b-green', 'bi-patch-check'],
            default          => [(string) $code, 'rc-b-gray', 'bi-circle'],
        };
    }
}

if (!function_exists('cd_stage_codes')) {
    function cd_stage_codes(): array
    {
        return ['new', 'screened', 'tech_interview', 'culture_offer', 'hired'];
    }
}

if (!function_exists('cd_tier_label')) {
    function cd_tier_label(?string $tier): string
    {
        return match ($tier) {
            'pro_vip'    => 'Gói Pro',
            'enterprise' => 'Gói Enterprise',
            default      => 'Gói Free',
        };
    }
}

if (!function_exists('cd_cv_usage')) {
    /** @return array{count:int,limit:?int,tier:string} số CV đã tạo / hạn mức theo gói (null = không giới hạn). */
    function cd_cv_usage(): array
    {
        static $cache = null;
        if ($cache !== null) return $cache;
        $uid = (int) (auth()['id'] ?? 0);
        try {
            $tier  = (new Subscription())->tierFor($uid);
            $count = (new Cv())->countByUser($uid);
        } catch (Throwable $e) {
            $tier = 'free';
            $count = 0;
        }
        return $cache = ['count' => $count, 'limit' => $tier === 'free' ? FREE_CV_LIMIT : null, 'tier' => $tier];
    }
}

if (!function_exists('cd_ago')) {
    /** "2 giờ trước", "3 ngày trước"… từ chuỗi datetime. */
    function cd_ago(?string $dt): string
    {
        if (!$dt || !($t = strtotime($dt))) return '—';
        $d = time() - $t;
        if ($d < 60)        return 'Vừa xong';
        if ($d < 3600)      return floor($d / 60) . ' phút trước';
        if ($d < 86400)     return floor($d / 3600) . ' giờ trước';
        if ($d < 86400 * 30) return floor($d / 86400) . ' ngày trước';
        return date('d/m/Y', $t);
    }
}

if (!function_exists('cd_my')) {
    /** Tháng/năm cho mốc kinh nghiệm: 03/2021. */
    function cd_my(?string $d): string
    {
        return ($d && strtotime($d)) ? date('m/Y', strtotime($d)) : '';
    }
}

if (!function_exists('cd_profile_score')) {
    /**
     * Độ hoàn thiện hồ sơ cá nhân (0-100) và các mục còn thiếu.
     * @return array{0:int,1:array<int,string>}
     */
    function cd_profile_score(?array $p): array
    {
        $p = $p ?? [];
        $checks = [
            ['Ảnh đại diện',           !empty($p['avatar_url']),                                      10],
            ['Số điện thoại',          !empty($p['phone']),                                           10],
            ['Chức danh nghề nghiệp',  !empty($p['headline']),                                        15],
            ['Địa điểm làm việc',      !empty($p['location']),                                        10],
            ['Số năm kinh nghiệm',     isset($p['years_experience']) && $p['years_experience'] !== '', 10],
            ['Học vấn',                !empty($p['education']),                                       10],
            ['Kỹ năng (từ 3 kỹ năng)', count($p['skills'] ?? []) >= 3,                                15],
            ['Mức lương mong muốn',    !empty($p['expected_salary_min']) || !empty($p['expected_salary_max']), 10],
            ['Liên kết LinkedIn / GitHub / Portfolio', !empty($p['linkedin_url']) || !empty($p['github_url']) || !empty($p['portfolio_url']), 10],
        ];
        $score = 0;
        $missing = [];
        foreach ($checks as [$label, $ok, $w]) {
            if ($ok) $score += $w; else $missing[] = $label;
        }
        return [$score, $missing];
    }
}

if (!function_exists('cd_old')) {
    /** Giá trị ô nhập: ưu tiên dữ liệu cũ khi form vừa bị lỗi, nếu không thì lấy từ CSDL. */
    function cd_old(string $key, $fallback = '')
    {
        return rc_has_old() ? old($key, '') : $fallback;
    }
}

if (!function_exists('cd_excerpt')) {
    function cd_excerpt(?string $text, int $len = 160): string
    {
        $text = trim(preg_replace('/\s+/u', ' ', (string) $text));
        return mb_strlen($text) > $len ? mb_substr($text, 0, $len - 1) . '…' : $text;
    }
}

if (!function_exists('cd_score_ring')) {
    /** Vòng tròn điểm 0-100 (dùng lại .rc-ring). */
    function cd_score_ring($score, int $size = 64): string
    {
        if ($score === null || $score === '') {
            return '<span class="rc-score rc-s-none" title="Chưa có điểm ATS">—</span>';
        }
        $s = max(0, min(100, (int) $score));
        $in = max(10, $size - 20);
        return '<div class="rc-ring" style="--p:' . $s . ';width:' . $size . 'px;height:' . $size . 'px"><span style="width:' . $in . 'px;height:' . $in . 'px;font-size:' . round($size * 0.27) . 'px">' . $s . '</span></div>';
    }
}

if (!function_exists('cd_job_open')) {
    /** Tin còn nhận hồ sơ: đang mở và chưa quá hạn. */
    function cd_job_open(array $j): bool
    {
        if (($j['status'] ?? '') !== 'open') return false;
        if (!empty($j['deadline']) && strtotime($j['deadline'] . ' 23:59:59') < time()) return false;
        return true;
    }
}
