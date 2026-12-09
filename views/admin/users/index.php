<?php
/**
 * View: admin/users/index
 * Dữ liệu từ controller: $filters (role, status, q), $result (data, total, page, pages), $roles
 */
require dirname(__DIR__) . '/_partials/layout_start.php';

$roleOptions = [];
foreach ($roles as $r) $roleOptions[$r['code']] = $r['name'] . ' (' . $r['total'] . ')';
$params = array_filter($filters, fn($v) => $v !== null && $v !== '');
?>

<form method="get" class="ad-bar">
    <input type="hidden" name="action" value="admin/users">
    <label class="ad-field grow"><span>Tìm kiếm</span><input type="text" name="q" value="<?= e($filters['q']) ?>" placeholder="Tên, email hoặc mã người dùng"></label>
    <?php ad_select('role', 'Vai trò', $roleOptions, $filters['role'], true); ?>
    <?php ad_select('status', 'Trạng thái', ['active' => 'Hoạt động', 'unverified' => 'Chờ xác minh', 'locked' => 'Bị khoá'], $filters['status'], true); ?>
    <button class="ad-btn main">Lọc</button>
    <a class="ad-btn" href="<?= e(url('admin/users')) ?>">Xoá lọc</a>
</form>

<p><?= (int) $result['total'] ?> người dùng</p>

<?php if (!$result['data']): ?>
    <div class="ad-empty">Không có người dùng phù hợp.</div>
<?php else: ?>
    <div class="ad-table-wrap">
        <table>
            <tr><th>Người dùng</th><th>Vai trò</th><th>Gói</th><th>Trạng thái</th><th>Ngày tạo</th><th>Đăng nhập cuối</th><th></th></tr>
            <?php foreach ($result['data'] as $u): ?>
                <tr>
                    <td><?= e($u['full_name']) ?><small><?= e($u['email']) ?> · <?= e($u['user_code']) ?></small></td>
                    <td><?= e($u['role_name']) ?></td>
                    <td><?= e($u['plan_name'] ?? '—') ?></td>
                    <td><?= ad_badge($u['status']) ?><?php if ($u['note']): ?><small><?= e($u['note']) ?></small><?php endif; ?></td>
                    <td><?= e(date('d/m/Y', strtotime($u['created_at']))) ?></td>
                    <td><?= $u['last_login_at'] ? e(date('d/m/Y H:i', strtotime($u['last_login_at']))) : '—' ?></td>
                    <td>
                        <div class="ad-actions">
                            <a class="ad-btn" href="<?= e(url('admin/users/show', ['id' => $u['id']])) ?>">Chi tiết</a>
                            <?php if ($u['role_code'] === 'recruiter' && $u['status'] === 'unverified'): ?>
                                <?php ad_button('admin/users/approve', ['id' => $u['id']], 'Duyệt', '', 'main'); ?>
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
