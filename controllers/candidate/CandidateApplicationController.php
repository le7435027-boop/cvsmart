<?php

class CandidateApplicationController extends Controller
{
    // Danh sách hồ sơ đã nộp + lịch phỏng vấn sắp tới
    public function index()
    {
        $uid = $this->userId();
        $this->render('candidate/applications/index', [
            'applications' => (new Application())->byCandidate($uid),
            'interviews'   => (new Interview())->upcomingForCandidate($uid),
        ], 'Việc đã ứng tuyển');
    }

    // GET ?job_id=: form chọn CV + trả lời câu hỏi sàng lọc | POST: nộp hồ sơ
    public function apply()
    {
        $jobId = $this->intInput('job_id');
        $job   = (new Job())->detail($jobId);
        if (!$job || $job['status'] !== 'open') {
            $this->notFound('Tin tuyển dụng không tồn tại hoặc đã đóng.');
        }

        if ($this->isPost()) {
            $this->submit($job);
            return;
        }

        $uid = $this->userId();
        $this->render('candidate/applications/apply', [
            'job'        => $job,
            'cvs'        => (new Cv())->byUser($uid),
            'hasApplied' => (new Application())->hasApplied($jobId, $uid),
        ], 'Ứng tuyển: ' . $job['title']);
    }

    private function submit(array $job): void
    {
        $uid  = $this->userId();
        $cvId = $this->input('cv_id') ? $this->intInput('cv_id') : null;

        // Câu hỏi sàng lọc bắt buộc phải được trả lời
        $answers = (array) ($_POST['answers'] ?? []);
        $errors  = [];
        foreach ($job['questions'] as $q) {
            if ($q['is_required'] && trim((string) ($answers[$q['id']] ?? '')) === '') {
                $errors["answers.{$q['id']}"] = 'Vui lòng trả lời câu hỏi này.';
            }
        }
        if ($errors) {
            $this->failValidation($errors, 'candidate/apply', ['job_id' => $job['id']]);
        }

        try {
            (new Application())->apply((int) $job['id'], $uid, $cvId);
        } catch (RuntimeException $e) {
            flash('error', $e->getMessage());
            $this->redirect('jobs/show', ['id' => $job['id']]);
        }

        flash('success', 'Đã nộp hồ sơ ứng tuyển thành công.');
        $this->redirect('candidate/applications');
    }

    // POST: rút hồ sơ (chỉ khi chưa được nhà tuyển dụng xử lý)
    public function withdraw()
    {
        if ((new Application())->withdraw($this->intInput('id'), $this->userId())) {
            flash('success', 'Đã rút hồ sơ.');
        } else {
            flash('error', 'Không thể rút hồ sơ đã được nhà tuyển dụng xử lý.');
        }
        $this->redirect('candidate/applications');
    }

    // Việc làm đã lưu
    public function saved()
    {
        $this->render('candidate/saved-jobs', [
            'jobs' => (new SavedItem())->savedJobs($this->userId()),
        ], 'Việc làm đã lưu');
    }
}
