<?php
/**
 * View: admin/users/index
 * Dữ liệu từ controller: $filters (role, status, q), $result (data, total, page, pages), $roles
 * Tuỳ chọn (nếu controller cung cấp): $summary = ['total','active','today','alerts']; mỗi dòng có thể có
 *   ai_quota_used / ai_quota_limit để hiện thanh hạn mức AI.
 */
$adTitle = 'Quản lý Tài khoản & Phân quyền Người dùng';
$adSub   = 'Kiểm soát truy cập, phân định vai trò, duyệt nhà tuyển dụng và giám sát an toàn tài khoản trên toàn hệ thống.';
$adActions = '<button type="button" class="ad-btn" data-export-csv="#ad-users-table" data-name="nguoi-dung"><i class="bi bi-download"></i> Xuất CSV (trang này)</button>';
require dirname(__DIR__) . '/_partials/layout_start.php';

$roleOptions = [];
$roleTotal = 0;
foreach ($roles as $r) { $roleOptions[$r['code']] = $r['name'] . ' (' . $r['total'] . ')'; $roleTotal += (int) $r['total']; }
$params = array_filter($filters, fn($v) => $v !== null && $v !== '');
$summary = $summary ?? [];
$nf = fn($n) => number_format((int) $n, 0, ',', '.');
?>

<div class="ad-kpis">
    <?php ad_kpi('Tổng người dùng', $nf($summary['total'] ?? $roleTotal), 'bi-people', 'violet', 'Bao gồm mọi vai trò'); ?>
    <?php foreach (array_slice($roles, 0, 3) as $k => $r): ?>
        <?php ad_kpi($r['name'], $nf($r['total']), ['bi-person-badge', 'bi-building', 'bi-shield-check'][$k] ?? 'bi-person', ['cyan', 'green', 'amber'][$k] ?? 'violet', 'Tài khoản', url('admin/users', ['role' => $r['code']])); ?>
    <?php endforeach; ?>
    <?php if (isset($summary['alerts'])) ad_kpi('Cảnh báo / cần xử lý', $nf($summary['alerts']), 'bi-exclamation-triangle', 'red', 'Chờ xác minh · bị khoá'); ?>
</div>

<form method="get" class="ad-toolbar">
    <input type="hidden" name="action" value="admin/users">
    <label class="ad-field grow ad-search"><i class="bi bi-search"></i><input type="text" name="q" value="<?= e($filters['q']) ?>" placeholder="Tìm theo tên, email hoặc mã người dùng #USR-…"></label>
    <?php ad_select('role', 'Vai trò', $roleOptions, $filters['role'], true); ?>
    <?php ad_select('status', 'Trạng thái', ['active' => 'Hoạt động', 'unverified' => 'Chờ xác minh', 'locked' => 'Bị khoá'], $filters['status'], true); ?>
    <button class="ad-btn main"><i class="bi bi-funnel"></i> Lọc</button>
    <a class="ad-btn" href="<?= e(url('admin/users')) ?>" title="Xoá lọc"><i class="bi bi-arrow-clockwise"></i></a>
</form>

<?php ad_pills(['active' => 'Hoạt động', 'unverified' => 'Chờ xác minh', 'locked' => 'Bị khoá'], (string) $filters['status'], 'admin/users', $params); ?>

<p class="ad-meta"><b><?= $nf($result['total']) ?></b> người dùng phù hợp</p>

<?php if (!$result['data']): ?>
    <div class="ad-empty"><i class="bi bi-person-x"></i>Không có người dùng phù hợp.</div>
<?php else: ?>
    <div class="ad-table-wrap">
        <table id="ad-users-table">
            <tr>
                <th class="cb" data-skip><input type="checkbox" data-check-all=".ad-user-cb" aria-label="Chọn tất cả"></th>
                <th>Hồ sơ người dùng</th><th>Vai trò</th><th>Gói dịch vụ</th><th>Hạn mức AI</th><th>Ngày tạo &amp; đăng nhập cuối</th><th>Trạng thái</th><th data-skip>Thao tác</th>
            </tr>
            <?php foreach ($result['data'] as $u): ?>
                <?php
                $isSelf = (int) $u['id'] === (int) (auth()['id'] ?? 0);
                $locked = $u['status'] === 'locked';
                $pending = $u['role_code'] === 'recruiter' && $u['status'] === 'unverified';
                $hasQuota = isset($u['ai_quota_used'], $u['ai_quota_limit']) && (int) $u['ai_quota_limit'] > 0;
                ?>
                <tr>
                    <td class="cb" data-skip><input class="ad-user-cb" type="checkbox" value="<?= (int) $u['id'] ?>"></td>
                    <td>
                        <div class="ad-user">
                            <?= ad_avatar((string) $u['full_name']) ?>
                            <div>
                                <a href="<?= e(url('admin/users/show', ['id' => $u['id']])) ?>" style="color:inherit;text-decoration:none"><b><?= e($u['full_name']) ?></b></a>
                                <span class="sm mono"><?= e($u['email']) ?></span>
                                <span class="sm mono">#<?= e($u['user_code']) ?><?php if ($u['note']): ?> · <span class="ad-err"><?= e($u['note']) ?></span><?php endif; ?></span>
                            </div>
                        </div>
                    </td>
                    <td><?= ad_chip($u['role_code'], $u['role_name']) ?></td>
                    <td><?= $u['plan_name'] ? ad_chip('pro_vip', $u['plan_name']) : ad_chip('free', 'Free') ?></td>
                    <td class="ad-quota">
                        <?php if ($hasQuota): $pct = min(100, round(100 * $u['ai_quota_used'] / $u['ai_quota_limit'])); ?>
                            <div class="t"><span><?= number_format((int) $u['ai_quota_used']) ?> / <?= number_format((int) $u['ai_quota_limit']) ?></span><span><?= $pct ?>%</span></div>
                            <div class="ad-bar-cell <?= $pct >= 90 ? 'red' : '' ?>"><i style="width:<?= $pct ?>%"></i></div>
                        <?php else: ?>—<?php endif; ?>
                    </td>
                    <td><?= e(date('d/m/Y', strtotime($u['created_at']))) ?><small><?= $u['last_login_at'] ? e(ad_ago($u['last_login_at'])) : 'Chưa đăng nhập' ?></small></td>
                    <td><?= ad_badge($u['status']) ?></td>
                    <td data-skip>
                        <div class="ad-actions">
                            <a class="ad-ico" href="<?= e(url('admin/users/show', ['id' => $u['id']])) ?>" title="Xem / chỉnh sửa"><i class="bi bi-pencil"></i></a>
                            <a class="ad-ico" href="<?= e(url('admin/users/show', ['id' => $u['id']])) ?>#doi-mat-khau" title="Đặt lại mật khẩu"><i class="bi bi-key"></i></a>
                            <?php if ($pending): ?>
                                <?php ad_ico_button('admin/users/approve', ['id' => $u['id']], 'bi-patch-check', 'Duyệt nhà tuyển dụng', 'Duyệt nhà tuyển dụng này?', 'ok'); ?>
                            <?php endif; ?>
                            <?php if (!$isSelf): ?>
                                <?php if ($locked): ?>
                                    <?php ad_ico_button('admin/users/status', ['id' => $u['id'], 'status' => 'active', 'note' => ''], 'bi-unlock', 'Mở khoá tài khoản', 'Mở khoá tài khoản này?', 'ok'); ?>
                                <?php else: ?>
                                    <?php ad_ico_button('admin/users/status', ['id' => $u['id'], 'status' => 'locked', 'note' => 'Khoá bởi quản trị viên'], 'bi-lock', 'Khoá tài khoản', 'Khoá tài khoản này?', 'danger'); ?>
                                <?php endif; ?>
                            <?php endif; ?>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>
    </div>
    <?php ad_pager($result, 'admin/users', $params); ?>
<?php endif; ?>

<?php require dirname(__DIR__) . '/_partials/layout_end.php'; ?>
