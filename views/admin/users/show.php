<?php
/**
 * View: admin/users/show
 * Dữ liệu từ controller: $user, $subscriptions, $invoices
 *   candidate: $profile, $cvs, $applications  |  recruiter: $company, $jobs
 */
$adTitle = 'Chi tiết người dùng';
$adSub   = 'Thông tin tài khoản, phân quyền, hồ sơ và lịch sử giao dịch.';
$adActions = '<a class="ad-btn" href="' . e(url('admin/users')) . '"><i class="bi bi-arrow-left"></i> Danh sách người dùng</a>';
require dirname(__DIR__) . '/_partials/layout_start.php';

$isSelf  = (int) $user['id'] === (int) auth()['id'];
$pending = $user['role_code'] === 'recruiter' && $user['status'] === 'unverified';
$paid    = array_sum(array_map(fn($i) => $i['status'] === 'success' ? (float) $i['amount'] : 0, $invoices ?? []));
?>

<?php ad_errors(); ?>

<div class="ad-hero">
    <?= ad_avatar((string) $user['full_name'], 'lg') ?>
    <div>
        <h2><?= e($user['full_name']) ?></h2>
        <div class="sub mono"><?= e($user['email']) ?> · #<?= e($user['user_code']) ?></div>
        <div class="tags"><?= ad_chip($user['role_code'], $user['role_name']) ?> <?= ad_badge($user['status']) ?><?php if ($user['note']): ?> <span class="sm" style="display:inline"><?= e($user['note']) ?></span><?php endif; ?></div>
    </div>
    <?php if ($pending): ?><div><?php ad_button('admin/users/approve', ['id' => $user['id']], 'Duyệt nhà tuyển dụng (xác minh GPKD)', '', 'main lg'); ?></div><?php endif; ?>
</div>

<div class="ad-kpis">
    <?php if ($user['role_code'] === 'candidate'): ?>
        <?php ad_kpi('CV', (string) count($cvs ?? []), 'bi-file-earmark-person', 'violet'); ?>
        <?php ad_kpi('Đơn ứng tuyển', (string) count($applications ?? []), 'bi-send-check', 'cyan'); ?>
    <?php elseif ($user['role_code'] === 'recruiter'): ?>
        <?php ad_kpi('Tin tuyển dụng', (string) count($jobs ?? []), 'bi-briefcase', 'cyan'); ?>
        <?php ad_kpi('Xác minh', !empty($company['verified']) ? 'Đã xác minh' : 'Chưa xác minh', 'bi-patch-check', !empty($company['verified']) ? 'green' : 'amber'); ?>
    <?php endif; ?>
    <?php ad_kpi('Gói đã đăng ký', (string) count($subscriptions ?? []), 'bi-gem', 'violet'); ?>
    <?php ad_kpi('Đã thanh toán', ad_money_short($paid) . ' ₫', 'bi-cash-stack', 'green', count($invoices ?? []) . ' hoá đơn'); ?>
</div>

<div class="ad-cols">
    <section class="ad-panel">
        <h3>Thông tin tài khoản</h3>
        <p class="sub">Dữ liệu định danh và hoạt động gần nhất.</p>
        <dl class="ad-dl">
            <dt>Mã người dùng</dt><dd class="mono"><?= e($user['user_code']) ?></dd>
            <dt>Họ tên</dt><dd><?= e($user['full_name']) ?></dd>
            <dt>Email</dt><dd><?= e($user['email']) ?></dd>
            <dt>Điện thoại</dt><dd><?= e($user['phone'] ?? '—') ?></dd>
            <dt>Vai trò</dt><dd><?= e($user['role_name']) ?></dd>
            <dt>Trạng thái</dt><dd><?= ad_badge($user['status']) ?> <?= e($user['note'] ?? '') ?></dd>
            <dt>Ngày tạo</dt><dd><?= e($user['created_at']) ?></dd>
            <dt>Đăng nhập cuối</dt><dd><?= e($user['last_login_at'] ?? '—') ?></dd>
        </dl>
    </section>

    <section class="ad-panel">
        <h3>Quản lý tài khoản</h3>
        <p class="sub">Đổi trạng thái hoặc đặt lại mật khẩu.</p>
        <div class="ad-sec">
            <?php if (!$isSelf): ?>
                <form method="post" action="<?= e(url('admin/users/status')) ?>" class="ad-sec">
                    <?= csrf_field() ?>
                    <input type="hidden" name="id" value="<?= (int) $user['id'] ?>">
                    <?php ad_select('status', 'Đổi trạng thái', ['active' => 'Hoạt động', 'unverified' => 'Chờ xác minh', 'locked' => 'Bị khoá'], $user['status']); ?>
                    <label class="ad-field"><span>Ghi chú</span><input type="text" name="note" value="<?= e($user['note'] ?? '') ?>"></label>
                    <div><button class="ad-btn main"><i class="bi bi-check2"></i> Cập nhật trạng thái</button></div>
                </form>
            <?php else: ?>
                <div class="ad-note"><i class="bi bi-info-circle"></i><div>Đây là tài khoản của bạn nên không thể tự đổi trạng thái.</div></div>
            <?php endif; ?>

            <form method="post" id="doi-mat-khau" action="<?= e(url('admin/users/password')) ?>" class="ad-sec" style="padding-top:14px;border-top:1px solid var(--ad-line)" onsubmit="return confirm('Đặt lại mật khẩu người dùng này?')">
                <?= csrf_field() ?>
                <input type="hidden" name="id" value="<?= (int) $user['id'] ?>">
                <label class="ad-field"><span>Mật khẩu mới</span><input type="text" name="new_password" autocomplete="off"><span class="hint">Tối thiểu 8 ký tự.</span></label>
                <div><button class="ad-btn"><i class="bi bi-key"></i> Đặt lại mật khẩu</button></div>
            </form>
        </div>
    </section>
</div>

<?php if ($user['role_code'] === 'candidate'): ?>
    <h2>Hồ sơ ứng viên</h2>
    <div class="ad-panel">
        <dl class="ad-dl">
            <dt>Tiêu đề hồ sơ</dt><dd><?= e($profile['headline'] ?? '—') ?></dd>
            <dt>Công ty hiện tại</dt><dd><?= e($profile['current_company'] ?? '—') ?></dd>
            <dt>Địa điểm</dt><dd><?= e($profile['location'] ?? '—') ?></dd>
            <dt>Kinh nghiệm</dt><dd><?= isset($profile['years_experience']) ? e($profile['years_experience']) . ' năm' : '—' ?></dd>
            <dt>Học vấn</dt><dd><?= e($profile['education'] ?? '—') ?></dd>
            <dt>Kỹ năng</dt><dd><?php if (!empty($profile['skills'])): ?><div class="ad-tags"><?php foreach ($profile['skills'] as $s): ?><span><?= e($s['name']) ?></span><?php endforeach; ?></div><?php else: ?>—<?php endif; ?></dd>
        </dl>
    </div>

    <h2>CV <small><?= count($cvs) ?></small></h2>
    <?php if (!$cvs): ?>
        <div class="ad-empty"><i class="bi bi-file-earmark-x"></i>Chưa có CV.</div>
    <?php else: ?>
        <div class="ad-table-wrap"><table>
            <tr><th>Tiêu đề</th><th>Mẫu</th><th class="num">ATS</th><th>Hoàn thiện</th><th>Cập nhật</th></tr>
            <?php foreach ($cvs as $c): ?>
                <tr>
                    <td><b class="name"><?= e($c['title']) ?></b><?= $c['is_primary'] ? ' <span class="ad-chip ad-chip-pro_vip">CV chính</span>' : '' ?></td>
                    <td><?= e($c['template_name'] ?? '—') ?></td>
                    <td class="num"><b><?= e($c['ats_score'] ?? '—') ?></b></td>
                    <td style="min-width:140px"><div class="ad-bar-cell"><i style="width:<?= (int) $c['completeness'] ?>%"></i></div><small><?= (int) $c['completeness'] ?>%</small></td>
                    <td><?= e($c['updated_at']) ?></td>
                </tr>
            <?php endforeach; ?>
        </table></div>
    <?php endif; ?>

    <h2>Đơn ứng tuyển <small><?= count($applications) ?></small></h2>
    <?php if (!$applications): ?>
        <div class="ad-empty"><i class="bi bi-send-x"></i>Chưa ứng tuyển tin nào.</div>
    <?php else: ?>
        <div class="ad-table-wrap"><table>
            <tr><th>Vị trí</th><th>Công ty</th><th>Giai đoạn</th><th class="num">ATS</th><th>Ngày nộp</th></tr>
            <?php foreach ($applications as $a): ?>
                <tr>
                    <td><b class="name"><?= e($a['job_title']) ?></b><small class="mono"><?= e($a['job_code']) ?></small></td>
                    <td><?= e($a['company_name']) ?></td>
                    <td><span class="ad-chip"><?= e($a['stage_name']) ?></span></td>
                    <td class="num"><b><?= e($a['ats_score'] ?? '—') ?></b></td>
                    <td><?= e($a['applied_at']) ?></td>
                </tr>
            <?php endforeach; ?>
        </table></div>
    <?php endif; ?>
<?php endif; ?>

<?php if ($user['role_code'] === 'recruiter'): ?>
    <h2>Công ty</h2>
    <?php if (!$company): ?>
        <div class="ad-empty"><i class="bi bi-building-x"></i>Chưa có công ty.</div>
    <?php else: ?>
        <div class="ad-panel">
            <dl class="ad-dl">
                <dt>Tên công ty</dt><dd><?= e($company['name']) ?></dd>
                <dt>Mã số thuế</dt><dd class="mono"><?= e($company['tax_code'] ?? '—') ?></dd>
                <dt>Lĩnh vực</dt><dd><?= e($company['industry'] ?? '—') ?></dd>
                <dt>Website</dt><dd><?= e($company['website'] ?? '—') ?></dd>
                <dt>Chức danh</dt><dd><?= e($company['job_title'] ?? '—') ?></dd>
                <dt>Xác minh</dt><dd><?= $company['verified'] ? ad_badge('active') : ad_badge('unverified') ?></dd>
            </dl>
        </div>
    <?php endif; ?>

    <h2>Tin tuyển dụng <small><?= count($jobs) ?></small></h2>
    <?php if (!$jobs): ?>
        <div class="ad-empty"><i class="bi bi-briefcase"></i>Chưa đăng tin.</div>
    <?php else: ?>
        <div class="ad-table-wrap"><table>
            <tr><th>Tin</th><th>Trạng thái</th><th class="num">Ứng viên</th><th>Hạn nộp</th></tr>
            <?php foreach ($jobs as $j): ?>
                <tr>
                    <td><b class="name"><?= e($j['title']) ?></b><small class="mono"><?= e($j['job_code']) ?></small></td>
                    <td><?= ad_badge($j['status']) ?></td>
                    <td class="num"><b><?= (int) $j['applicant_count'] ?></b></td>
                    <td><?= e($j['deadline'] ?? '—') ?></td>
                </tr>
            <?php endforeach; ?>
        </table></div>
    <?php endif; ?>
<?php endif; ?>

<h2>Lịch sử gói đăng ký</h2>
<?php if (!$subscriptions): ?>
    <div class="ad-empty"><i class="bi bi-gem"></i>Chưa có gói nào.</div>
<?php else: ?>
    <div class="ad-table-wrap"><table>
        <tr><th>Gói</th><th>Bắt đầu</th><th>Hết hạn</th><th>Trạng thái</th><th>Hoá đơn</th></tr>
        <?php foreach ($subscriptions as $s): ?>
            <tr>
                <td><b class="name"><?= e($s['plan_name']) ?></b></td>
                <td><?= e($s['started_at']) ?></td>
                <td><?= e($s['expires_at'] ?? '—') ?></td>
                <td><?= ad_badge($s['status']) ?></td>
                <td class="mono"><?= e($s['invoice_no'] ?? '—') ?></td>
            </tr>
        <?php endforeach; ?>
    </table></div>
<?php endif; ?>

<h2>Hoá đơn</h2>
<?php if (!$invoices): ?>
    <div class="ad-empty"><i class="bi bi-receipt"></i>Chưa có hoá đơn.</div>
<?php else: ?>
    <div class="ad-table-wrap"><table>
        <tr><th>Mã</th><th>Gói</th><th class="num">Số tiền</th><th>Trạng thái</th><th>Ngày tạo</th></tr>
        <?php foreach ($invoices as $i): ?>
            <tr>
                <td><a class="ad-inv-no" href="<?= e(url('admin/invoices/show', ['id' => $i['id']])) ?>"><?= e($i['invoice_no']) ?></a></td>
                <td><?= e($i['plan_name']) ?></td>
                <td class="num"><b><?= e(money($i['amount'])) ?></b></td>
                <td><?= ad_badge($i['status']) ?></td>
                <td><?= e($i['created_at']) ?></td>
            </tr>
        <?php endforeach; ?>
    </table></div>
<?php endif; ?>

<?php require dirname(__DIR__) . '/_partials/layout_end.php'; ?>
