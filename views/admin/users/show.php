<?php
/**
 * View: admin/users/show
 * Dữ liệu từ controller: $user, $subscriptions, $invoices
 *   candidate: $profile, $cvs, $applications  |  recruiter: $company, $jobs
 */
require dirname(__DIR__) . '/_partials/layout_start.php';

$isSelf = (int) $user['id'] === (int) auth()['id'];
?>

<p><a href="<?= e(url('admin/users')) ?>">← Danh sách người dùng</a></p>
<?php ad_errors(); ?>

<h2>Thông tin tài khoản</h2>
<dl class="ad-dl">
    <dt>Mã người dùng</dt><dd><?= e($user['user_code']) ?></dd>
    <dt>Họ tên</dt><dd><?= e($user['full_name']) ?></dd>
    <dt>Email</dt><dd><?= e($user['email']) ?></dd>
    <dt>Điện thoại</dt><dd><?= e($user['phone'] ?? '—') ?></dd>
    <dt>Vai trò</dt><dd><?= e($user['role_name']) ?></dd>
    <dt>Trạng thái</dt><dd><?= ad_badge($user['status']) ?> <?= e($user['note'] ?? '') ?></dd>
    <dt>Ngày tạo</dt><dd><?= e($user['created_at']) ?></dd>
    <dt>Đăng nhập cuối</dt><dd><?= e($user['last_login_at'] ?? '—') ?></dd>
</dl>

<h2>Quản lý tài khoản</h2>
<?php if ($user['role_code'] === 'recruiter' && $user['status'] === 'unverified'): ?>
    <p><?php ad_button('admin/users/approve', ['id' => $user['id']], 'Duyệt nhà tuyển dụng (xác minh GPKD)', '', 'main'); ?></p>
<?php endif; ?>

<div class="ad-cols">
    <?php if (!$isSelf): ?>
        <form method="post" action="<?= e(url('admin/users/status')) ?>" class="ad-bar">
            <?= csrf_field() ?>
            <input type="hidden" name="id" value="<?= (int) $user['id'] ?>">
            <?php ad_select('status', 'Đổi trạng thái', ['active' => 'Hoạt động', 'unverified' => 'Chờ xác minh', 'locked' => 'Bị khoá'], $user['status']); ?>
            <label class="ad-field grow"><span>Ghi chú</span><input type="text" name="note" value="<?= e($user['note'] ?? '') ?>"></label>
            <button class="ad-btn main">Cập nhật</button>
        </form>
    <?php endif; ?>

    <form method="post" action="<?= e(url('admin/users/password')) ?>" class="ad-bar" onsubmit="return confirm('Đặt lại mật khẩu người dùng này?')">
        <?= csrf_field() ?>
        <input type="hidden" name="id" value="<?= (int) $user['id'] ?>">
        <label class="ad-field grow"><span>Mật khẩu mới (tối thiểu 8 ký tự)</span><input type="text" name="new_password"></label>
        <button class="ad-btn">Đặt lại mật khẩu</button>
    </form>
</div>

<?php if ($user['role_code'] === 'candidate'): ?>
    <h2>Hồ sơ ứng viên</h2>
    <dl class="ad-dl">
        <dt>Tiêu đề hồ sơ</dt><dd><?= e($profile['headline'] ?? '—') ?></dd>
        <dt>Công ty hiện tại</dt><dd><?= e($profile['current_company'] ?? '—') ?></dd>
        <dt>Địa điểm</dt><dd><?= e($profile['location'] ?? '—') ?></dd>
        <dt>Kinh nghiệm</dt><dd><?= isset($profile['years_experience']) ? e($profile['years_experience']) . ' năm' : '—' ?></dd>
        <dt>Học vấn</dt><dd><?= e($profile['education'] ?? '—') ?></dd>
        <dt>Kỹ năng</dt><dd><?= !empty($profile['skills']) ? e(implode(', ', array_column($profile['skills'], 'name'))) : '—' ?></dd>
    </dl>

    <h2>CV (<?= count($cvs) ?>)</h2>
    <?php if (!$cvs): ?>
        <div class="ad-empty">Chưa có CV.</div>
    <?php else: ?>
        <div class="ad-table-wrap"><table>
            <tr><th>Tiêu đề</th><th>Mẫu</th><th class="num">ATS</th><th class="num">Hoàn thiện</th><th>Cập nhật</th></tr>
            <?php foreach ($cvs as $c): ?>
                <tr>
                    <td><?= e($c['title']) ?><?= $c['is_primary'] ? ' <small>CV chính</small>' : '' ?></td>
                    <td><?= e($c['template_name'] ?? '—') ?></td>
                    <td class="num"><?= e($c['ats_score'] ?? '—') ?></td>
                    <td class="num"><?= (int) $c['completeness'] ?>%</td>
                    <td><?= e($c['updated_at']) ?></td>
                </tr>
            <?php endforeach; ?>
        </table></div>
    <?php endif; ?>

    <h2>Đơn ứng tuyển (<?= count($applications) ?>)</h2>
    <?php if (!$applications): ?>
        <div class="ad-empty">Chưa ứng tuyển tin nào.</div>
    <?php else: ?>
        <div class="ad-table-wrap"><table>
            <tr><th>Vị trí</th><th>Công ty</th><th>Giai đoạn</th><th class="num">ATS</th><th>Ngày nộp</th></tr>
            <?php foreach ($applications as $a): ?>
                <tr>
                    <td><?= e($a['job_title']) ?><small><?= e($a['job_code']) ?></small></td>
                    <td><?= e($a['company_name']) ?></td>
                    <td><?= e($a['stage_name']) ?></td>
                    <td class="num"><?= e($a['ats_score'] ?? '—') ?></td>
                    <td><?= e($a['applied_at']) ?></td>
                </tr>
            <?php endforeach; ?>
        </table></div>
    <?php endif; ?>
<?php endif; ?>

<?php if ($user['role_code'] === 'recruiter'): ?>
    <h2>Công ty</h2>
    <?php if (!$company): ?>
        <div class="ad-empty">Chưa có công ty.</div>
    <?php else: ?>
        <dl class="ad-dl">
            <dt>Tên công ty</dt><dd><?= e($company['name']) ?></dd>
            <dt>Mã số thuế</dt><dd><?= e($company['tax_code'] ?? '—') ?></dd>
            <dt>Lĩnh vực</dt><dd><?= e($company['industry'] ?? '—') ?></dd>
            <dt>Website</dt><dd><?= e($company['website'] ?? '—') ?></dd>
            <dt>Chức danh</dt><dd><?= e($company['job_title'] ?? '—') ?></dd>
            <dt>Xác minh</dt><dd><?= $company['verified'] ? 'Đã xác minh' : 'Chưa xác minh' ?></dd>
        </dl>
    <?php endif; ?>

    <h2>Tin tuyển dụng (<?= count($jobs) ?>)</h2>
    <?php if (!$jobs): ?>
        <div class="ad-empty">Chưa đăng tin.</div>
    <?php else: ?>
        <div class="ad-table-wrap"><table>
            <tr><th>Tin</th><th>Trạng thái</th><th class="num">Ứng viên</th><th>Hạn nộp</th></tr>
            <?php foreach ($jobs as $j): ?>
                <tr>
                    <td><?= e($j['title']) ?><small><?= e($j['job_code']) ?></small></td>
                    <td><?= ad_badge($j['status']) ?></td>
                    <td class="num"><?= (int) $j['applicant_count'] ?></td>
                    <td><?= e($j['deadline'] ?? '—') ?></td>
                </tr>
            <?php endforeach; ?>
        </table></div>
    <?php endif; ?>
<?php endif; ?>

<h2>Lịch sử gói đăng ký</h2>
<?php if (!$subscriptions): ?>
    <div class="ad-empty">Chưa có gói nào.</div>
<?php else: ?>
    <div class="ad-table-wrap"><table>
        <tr><th>Gói</th><th>Bắt đầu</th><th>Hết hạn</th><th>Trạng thái</th><th>Hoá đơn</th></tr>
        <?php foreach ($subscriptions as $s): ?>
            <tr>
                <td><?= e($s['plan_name']) ?></td>
                <td><?= e($s['started_at']) ?></td>
                <td><?= e($s['expires_at'] ?? '—') ?></td>
                <td><?= ad_badge($s['status']) ?></td>
                <td><?= e($s['invoice_no'] ?? '—') ?></td>
            </tr>
        <?php endforeach; ?>
    </table></div>
<?php endif; ?>

<h2>Hoá đơn</h2>
<?php if (!$invoices): ?>
    <div class="ad-empty">Chưa có hoá đơn.</div>
<?php else: ?>
    <div class="ad-table-wrap"><table>
        <tr><th>Mã</th><th>Gói</th><th class="num">Số tiền</th><th>Trạng thái</th><th>Ngày tạo</th></tr>
        <?php foreach ($invoices as $i): ?>
            <tr>
                <td><a href="<?= e(url('admin/invoices/show', ['id' => $i['id']])) ?>"><?= e($i['invoice_no']) ?></a></td>
                <td><?= e($i['plan_name']) ?></td>
                <td class="num"><?= e(money($i['amount'])) ?></td>
                <td><?= ad_badge($i['status']) ?></td>
                <td><?= e($i['created_at']) ?></td>
            </tr>
        <?php endforeach; ?>
    </table></div>
<?php endif; ?>

<?php require dirname(__DIR__) . '/_partials/layout_end.php'; ?>
