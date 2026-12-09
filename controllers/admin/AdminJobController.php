<?php

class AdminJobController extends Controller
{
    public function index()
    {
        $filters = ['status' => $this->input('status'), 'q' => $this->input('q')];
        $this->render('admin/jobs/index', [
            'filters' => $filters,
            'result'  => (new Job())->adminList($filters, $this->page()),
        ], 'Kiểm duyệt tin tuyển dụng');
    }

    // POST: gỡ tin / mở lại (id, status)
    public function setStatus()
    {
        $id     = $this->intInput('id');
        $status = (string) $this->input('status', '');
        $jobs   = new Job();
        $job    = $jobs->find($id);
        if (!$job || !in_array($status, ['draft', 'open', 'paused', 'closed'], true)) {
            $this->notFound('Tin tuyển dụng không tồn tại.');
        }
        $jobs->setStatus($id, $status);
        if ($status === 'closed' || $status === 'paused') {
            (new Notification())->push((int) $job['recruiter_id'], 'Tin tuyển dụng bị thay đổi trạng thái',
                'Tin "' . $job['title'] . '" đã được quản trị viên chuyển sang trạng thái ' . $status . '.');
        }
        flash('success', 'Đã cập nhật trạng thái tin.');
        $this->back('admin/jobs');
    }
}
