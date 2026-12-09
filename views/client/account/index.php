<?php
/**
 * View: client/account/index  (route: account)
 * Controller truyền vào: $account (users + role_code, role_name, plan_name), $company (nhà tuyển dụng) hoặc null
 */
$account = $account ?? [];
$company = $company ?? null;
$role    = (string) ($account['role_code'] ?? '');

$statusMap = [
    'active'     => ['Đang hoạt động', 'success'],
    'unverified' => ['Chờ xác minh', 'warning'],
    'locked'     => ['Đã bị khoá', 'danger'],
];
[$stText, $stClass] = $statusMap[$account['status'] ?? ''] ?? ['Không xác định', 'secondary'];

$fmt = static fn($d) => $d ? date('H:i d/m/Y', strtotime((string) $d)) : '—';

$name   = (string) ($account['full_name'] ?? '');
$avatar = trim((string) ($account['avatar_url'] ?? ''));
$avatarSrc = $avatar === '' ? '' : (preg_match('#^https?://#i', $avatar) ? $avatar : BASE_ASSETS_UPLOADS . ltrim($avatar, '/'));
$parts = preg_split('/\s+/u', trim($name), -1, PREG_SPLIT_NO_EMPTY) ?: [];
$initials = $parts ? mb_strtoupper(mb_substr($parts[0], 0, 1) . (count($parts) > 1 ? mb_substr(end($parts), 0, 1) : '')) : '?';

$roleLinks = match ($role) {
    'candidate' => [['Hồ sơ nghề nghiệp & kỹ năng', url('candidate/profile')], ['CV của tôi', url('candidate/cvs')], ['Gói & hoá đơn', url('billing')]],
    default     => [['Tin tuyển dụng của tôi', url('recruiter/jobs')], ['Gói & hoá đơn', url('billing')]],   // recruiter
};

/** Ô lỗi dưới từng field. */
$err = static function (string $key): string {
    $m = errors($key);
    return $m ? '<div class="invalid-feedback d-block">' . e($m) . '</div>' : '';
};
?>

<?php if (errors()): ?>
    <div class="col-12">
        <div class="alert alert-warning" role="alert">
            <strong>Vui lòng kiểm tra lại:</strong>
            <ul class="mb-0">
                <?php foreach (errors() as $msg): ?><li><?= e($msg) ?></li><?php endforeach; ?>
            </ul>
        </div>
    </div>
<?php endif; ?>

<!-- Thẻ tóm tắt tài khoản -->
<div class="col-lg-4 mb-4">
    <div class="card shadow-sm h-100">
        <div class="card-body text-center">
            <?php if ($avatarSrc !== ''): ?>
                <img src="<?= e($avatarSrc) ?>" alt="<?= e($name) ?>" class="rounded-circle mb-3" style="width:96px;height:96px;object-fit:cover">
            <?php else: ?>
                <div class="rounded-circle bg-primary-subtle text-primary d-inline-flex align-items-center justify-content-center mb-3 fw-bold"
                     style="width:96px;height:96px;font-size:32px"><?= e($initials) ?></div>
            <?php endif; ?>
            <h5 class="mb-1"><?= e($name) ?></h5>
            <div class="text-muted small mb-2"><?= e($account['email'] ?? '') ?></div>
            <span class="badge text-bg-primary"><?= e($account['role_name'] ?? $role) ?></span>
            <span class="badge text-bg-<?= $stClass ?>"><?= e($stText) ?></span>
        </div>
        <ul class="list-group list-group-flush small">
            <li class="list-group-item d-flex justify-content-between"><span class="text-muted">Mã tài khoản</span><b><?= e($account['user_code'] ?? '—') ?></b></li>
            <li class="list-group-item d-flex justify-content-between"><span class="text-muted">Gói hiện tại</span><b><?= e($account['plan_name'] ?? 'Chưa có') ?></b></li>
            <?php if ($company): ?>
                <li class="list-group-item d-flex justify-content-between"><span class="text-muted">Công ty</span><b><?= e($company['name']) ?></b></li>
                <li class="list-group-item d-flex justify-content-between"><span class="text-muted">Xác minh</span><b><?= !empty($company['verified']) ? 'Đã xác minh' : 'Chưa xác minh' ?></b></li>
            <?php endif; ?>
            <li class="list-group-item d-flex justify-content-between"><span class="text-muted">Ngày tạo</span><b><?= e($fmt($account['created_at'] ?? null)) ?></b></li>
            <li class="list-group-item d-flex justify-content-between"><span class="text-muted">Đăng nhập gần nhất</span><b><?= e($fmt($account['last_login_at'] ?? null)) ?></b></li>
        </ul>
        <div class="card-body">
            <div class="d-grid gap-2">
                <?php foreach ($roleLinks as [$label, $href]): ?>
                    <a class="btn btn-outline-secondary btn-sm" href="<?= e($href) ?>"><?= e($label) ?></a>
                <?php endforeach; ?>
                <form method="post" action="<?= e(url('logout')) ?>" onsubmit="return confirm('Bạn muốn đăng xuất?');">
                    <?= csrf_field() ?>
                    <button type="submit" class="btn btn-danger btn-sm w-100">Đăng xuất</button>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="col-lg-8">
    <!-- Sửa thông tin -->
    <div class="card shadow-sm mb-4">
        <div class="card-header fw-semibold">Thông tin cá nhân</div>
        <form class="card-body" method="post" action="<?= e(url('account/update')) ?>" enctype="multipart/form-data" novalidate>
            <?= csrf_field() ?>
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label" for="a-name">Họ và tên *</label>
                    <input class="form-control <?= errors('full_name') ? 'is-invalid' : '' ?>" id="a-name" name="full_name" maxlength="255" required
                           value="<?= e(old('full_name', $account['full_name'] ?? '')) ?>">
                    <?= $err('full_name') ?>
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="a-phone">Số điện thoại</label>
                    <input class="form-control <?= errors('phone') ? 'is-invalid' : '' ?>" id="a-phone" name="phone" maxlength="20"
                           value="<?= e(old('phone', $account['phone'] ?? '')) ?>" placeholder="VD: 0901 234 567">
                    <?= $err('phone') ?>
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="a-email">Email đăng nhập</label>
                    <input class="form-control" id="a-email" value="<?= e($account['email'] ?? '') ?>" disabled>
                    <div class="form-text">Email không thể thay đổi.</div>
                </div>
                <?php if ($role === 'recruiter'): ?>
                    <div class="col-md-6">
                        <label class="form-label" for="a-title">Chức danh tại công ty</label>
                        <input class="form-control <?= errors('job_title') ? 'is-invalid' : '' ?>" id="a-title" name="job_title" maxlength="255"
                               value="<?= e(old('job_title', $company['job_title'] ?? '')) ?>" placeholder="VD: HR Manager">
                        <?= $err('job_title') ?>
                    </div>
                <?php endif; ?>
                <div class="col-12">
                    <label class="form-label" for="a-avatar">Ảnh đại diện</label>
                    <input class="form-control <?= errors('avatar') ? 'is-invalid' : '' ?>" type="file" id="a-avatar" name="avatar" accept="image/jpeg,image/png,image/gif,image/webp">
                    <div class="form-text">JPG, PNG, GIF hoặc WEBP, tối đa 2MB.</div>
                    <?= $err('avatar') ?>
                    <?php if ($avatarSrc !== ''): ?>
                        <div class="form-check mt-2">
                            <input class="form-check-input" type="checkbox" id="a-rm" name="remove_avatar" value="1">
                            <label class="form-check-label" for="a-rm">Xoá ảnh đại diện hiện tại</label>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
            <div class="mt-3 text-end">
                <button type="submit" class="btn btn-primary">Lưu thay đổi</button>
            </div>
        </form>
    </div>

    <!-- Đổi mật khẩu -->
    <div class="card shadow-sm mb-4">
        <div class="card-header fw-semibold">Đổi mật khẩu</div>
        <form class="card-body" method="post" action="<?= e(url('account/password')) ?>" autocomplete="off" novalidate>
            <?= csrf_field() ?>
            <div class="row g-3">
                <div class="col-12">
                    <label class="form-label" for="p-cur">Mật khẩu hiện tại</label>
                    <input class="form-control <?= errors('current_password') ? 'is-invalid' : '' ?>" type="password" id="p-cur" name="current_password" required autocomplete="current-password">
                    <?= $err('current_password') ?>
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="p-new">Mật khẩu mới</label>
                    <input class="form-control <?= errors('new_password') ? 'is-invalid' : '' ?>" type="password" id="p-new" name="new_password" required minlength="8" maxlength="72" autocomplete="new-password">
                    <div class="form-text">Tối thiểu 8 ký tự, gồm chữ hoa, chữ thường, chữ số và ký tự đặc biệt.</div>
                    <?= $err('new_password') ?>
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="p-cf">Nhập lại mật khẩu mới</label>
                    <input class="form-control <?= errors('new_password_confirmation') ? 'is-invalid' : '' ?>" type="password" id="p-cf" name="new_password_confirmation" required autocomplete="new-password">
                    <?= $err('new_password_confirmation') ?>
                </div>
            </div>
            <div class="mt-3 text-end">
                <button type="submit" class="btn btn-outline-primary">Đổi mật khẩu</button>
            </div>
        </form>
    </div>
</div>
