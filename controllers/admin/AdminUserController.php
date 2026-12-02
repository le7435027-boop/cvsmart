<?php

class AdminUserController extends Controller
{
    public function index()
    {
        $filters = ['role' => $this->input('role'), 'status' => $this->input('status'), 'q' => $this->input('q')];
        $this->render('admin/users/index', [
            'filters' => $filters,
            'result'  => (new User())->search($filters, $this->page()),
            'roles'   => (new User())->countByRole(),
        ], 'Quản lý người dùng');
    }

    public function show()
    {
        $id   = $this->intInput('id');
        $user = (new User())->findWithRole($id);
        if (!$user) {
            $this->notFound('Người dùng không tồn tại.');
        }
        unset($user['password_hash']);

        $data = ['user' => $user];
        if ($user['role_code'] === 'candidate') {
            $data['profile']      = (new CandidateProfile())->full($id);
            $data['cvs']          = (new Cv())->byUser($id);
            $data['applications'] = (new Application())->byCandidate($id);
        } elseif ($user['role_code'] === 'recruiter') {
            $data['company'] = (new Company())->findByRecruiter($id);
            $data['jobs']    = (new Job())->byRecruiter($id);
        }
        $data['subscriptions'] = (new Subscription())->history($id);
        $data['invoices']      = (new Invoice())->byUser($id);

        $this->render('admin/users/show', $data, $user['full_name']);
    }

    // POST: khoá / mở khoá / đặt chờ xác minh (id, status, note)
    public function setStatus()
    {
        $id     = $this->intInput('id');
        $status = (string) $this->input('status', '');
        if (!in_array($status, ['active', 'locked', 'unverified'], true)) {
            flash('error', 'Trạng thái không hợp lệ.');
            $this->back('admin/users');
        }
        if ($id === $this->userId()) {
            flash('error', 'Bạn không thể thay đổi trạng thái của chính mình.');
            $this->back('admin/users');
        }
        $users = new User();
        if (!$users->find($id)) {
            $this->notFound('Người dùng không tồn tại.');
        }
        $users->setStatus($id, $status, $this->input('note') ?: null);

        if ($status === 'locked') {
            (new Notification())->push($id, 'Tài khoản bị khoá', 'Tài khoản của bạn đã bị quản trị viên khoá.');
        }
        flash('success', 'Đã cập nhật trạng thái tài khoản.');
        $this->back('admin/users');
    }

    // POST: duyệt nhà tuyển dụng (xác minh GPKD) — user active + công ty verified
    public function approveRecruiter()
    {
        $id   = $this->intInput('id');
        $users = new User();
        $user  = $users->findWithRole($id);
        if (!$user || $user['role_code'] !== 'recruiter') {
            $this->notFound('Nhà tuyển dụng không tồn tại.');
        }
        $company = (new Company())->findByRecruiter($id);

        $users->transaction(function () use ($users, $id, $company) {
            $users->setStatus($id, 'active', null);
            if ($company) (new Company())->setVerified((int) $company['id'], true);
            (new Notification())->push($id, 'Tài khoản đã được duyệt', 'Bạn có thể đăng tin tuyển dụng ngay bây giờ.');
        });
        flash('success', 'Đã duyệt nhà tuyển dụng.');
        $this->back('admin/users');
    }

    // POST: đặt lại mật khẩu (id, new_password)
    public function resetPassword()
    {
        $id = $this->intInput('id');
        $pw = (string) ($_POST['new_password'] ?? '');
        $errors = $this->validate(['new_password' => $pw], ['new_password' => 'required|min:8|max:72'], ['new_password' => 'Mật khẩu mới']);
        if ($errors) {
            $this->failValidation($errors, 'admin/users/show', ['id' => $id]);
        }
        $users = new User();
        if (!$users->find($id)) {
            $this->notFound('Người dùng không tồn tại.');
        }
        $users->update($id, ['password_hash' => User::hashPassword($pw)]);
        flash('success', 'Đã đặt lại mật khẩu.');
        $this->redirect('admin/users/show', ['id' => $id]);
    }
}
