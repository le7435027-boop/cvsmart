<?php

/**
 * Quản lý tài khoản cá nhân: dùng cho ứng viên (candidate) và nhà tuyển dụng (recruiter).
 *   account           : xem + form sửa thông tin + form đổi mật khẩu + nút đăng xuất
 *   account/update    : (POST) sửa họ tên, số điện thoại, ảnh đại diện (+ chức danh với nhà tuyển dụng)
 *   account/password  : (POST) đổi mật khẩu
 */
class AccountController extends Controller
{
    public function index()
    {
        $user = (new User())->findWithRole($this->userId());
        if (!$user) {
            $this->notFound('Tài khoản không tồn tại.');
        }
        $company = null;
        if ($user['role_code'] === 'recruiter') {
            $company = (new Company())->findByRecruiter((int) $user['id']);
        }
        $this->render('client/account/index', [
            'account' => $user,
            'company' => $company,
        ], 'Tài khoản của tôi');
    }

    // POST
    public function update()
    {
        $uid  = $this->userId();
        $role = (string) (auth()['role_code'] ?? '');

        $data = [
            'full_name' => (string) $this->input('full_name', ''),
            'phone'     => (string) $this->input('phone', ''),
            'job_title' => (string) $this->input('job_title', ''),
        ];
        $errors = $this->validate($data, [
            'full_name' => 'required|max:255',
            'phone'     => 'max:20',
            'job_title' => 'max:255',
        ], ['full_name' => 'Họ tên', 'phone' => 'Số điện thoại', 'job_title' => 'Chức danh']);

        if (!isset($errors['phone']) && $data['phone'] !== '' && !preg_match('/^[0-9+\s().-]{8,20}$/', $data['phone'])) {
            $errors['phone'] = 'Số điện thoại không hợp lệ.';
        }

        // Ảnh đại diện (không bắt buộc)
        $avatar = null;
        if (!$errors) {
            try {
                $avatar = upload_image('avatars', $_FILES['avatar'] ?? null);
            } catch (Exception $e) {
                $errors['avatar'] = $e->getMessage();
            }
        }
        if ($errors) {
            $this->failValidation($errors, 'account');
        }

        $changes = ['full_name' => $data['full_name'], 'phone' => $data['phone'] !== '' ? $data['phone'] : null];
        if ($avatar) {
            $changes['avatar_url'] = $avatar;
        } elseif (!empty($_POST['remove_avatar'])) {
            $changes['avatar_url'] = null;
        }

        $users = new User();
        $users->transaction(function () use ($users, $uid, $changes, $role, $data) {
            $users->update($uid, $changes);
            if ($role === 'recruiter') {
                $users->setRecruiterJobTitle($uid, $data['job_title'] !== '' ? $data['job_title'] : null);
            }
        });

        // Đồng bộ session để tên/ảnh trên menu đổi ngay
        $_SESSION['user']['full_name'] = $changes['full_name'];
        if (array_key_exists('avatar_url', $changes)) {
            $_SESSION['user']['avatar_url'] = $changes['avatar_url'];
        }

        flash('success', 'Đã cập nhật thông tin tài khoản.');
        $this->redirect('account');
    }

    // POST
    public function changePassword()
    {
        $uid     = $this->userId();
        $current = (string) ($_POST['current_password'] ?? '');
        $new     = (string) ($_POST['new_password'] ?? '');
        $confirm = (string) ($_POST['new_password_confirmation'] ?? '');

        $fresh  = (new User())->find($uid);
        $errors = [];

        if ($current === '') {
            $errors['current_password'] = 'Vui lòng nhập mật khẩu hiện tại.';
        } elseif (!$fresh || !User::verifyPassword($current, (string) $fresh['password'])) {
            $errors['current_password'] = 'Mật khẩu hiện tại không đúng.';
        }

        if ($new === '') {
            $errors['new_password'] = 'Vui lòng nhập mật khẩu mới.';
        } elseif (mb_strlen($new) < 8 || mb_strlen($new) > 72) {
            $errors['new_password'] = 'Mật khẩu mới phải từ 8 đến 72 ký tự.';
        } elseif (!preg_match('/[a-z]/', $new) || !preg_match('/[A-Z]/', $new)
            || !preg_match('/[0-9]/', $new) || !preg_match('/[^A-Za-z0-9]/', $new)) {
            $errors['new_password'] = 'Mật khẩu cần có chữ hoa, chữ thường, chữ số và ký tự đặc biệt.';
        } elseif ($new === $current) {
            $errors['new_password'] = 'Mật khẩu mới phải khác mật khẩu hiện tại.';
        }

        if (!isset($errors['new_password']) && $new !== $confirm) {
            $errors['new_password_confirmation'] = 'Mật khẩu nhập lại không khớp.';
        }

        if ($errors) {
            unset($_POST['current_password'], $_POST['new_password'], $_POST['new_password_confirmation']);
            $this->failValidation($errors, 'account');
        }

        (new User())->update($uid, ['password' => $new]);
        session_regenerate_id(true);

        flash('success', 'Đã đổi mật khẩu.');
        $this->redirect('account');
    }
}
