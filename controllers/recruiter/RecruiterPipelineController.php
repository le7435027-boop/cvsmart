<?php

class RecruiterPipelineController extends Controller
{
    // Bảng Kanban của một tin: ?job_id=
    public function board()
    {
        $job = $this->ownedJob($this->intInput('job_id'));
        $this->render('recruiter/pipeline/board', [
            'job'    => $job,
            'stages' => (new Application())->board((int) $job['id']),
        ], 'Pipeline: ' . $job['title']);
    }

    // Chi tiết một hồ sơ ứng tuyển: ?id=
    public function show()
    {
        $app = (new Application())->detailForRecruiter($this->intInput('id'), $this->userId());
        if (!$app) {
            $this->notFound('Hồ sơ không tồn tại.');
        }
        $cv = $app['cv_id'] ? (new Cv())->detail((int) $app['cv_id']) : null;

        $this->render('recruiter/pipeline/show', [
            'app'    => $app,
            'cv'     => $cv,
            'stages' => (new PipelineStage())->ordered(),
        ], $app['full_name']);
    }

    // POST: chuyển giai đoạn (id, stage_id)
    public function move()
    {
        $ok = (new Application())->moveStage($this->intInput('id'), $this->intInput('stage_id'), $this->userId());

        if ($this->input('ajax')) {
            $this->json(['ok' => $ok], $ok ? 200 : 422);
        }
        flash($ok ? 'success' : 'error', $ok ? 'Đã chuyển giai đoạn.' : 'Không thể chuyển giai đoạn.');
        $this->back('recruiter/jobs');
    }

    // POST: chấm sao 0-5
    public function rate()
    {
        $rating = (float) $this->input('rating', 0);
        $ok = (new Application())->rate($this->intInput('id'), $rating, $this->userId());
        flash($ok ? 'success' : 'error', $ok ? 'Đã lưu đánh giá.' : 'Không thể lưu đánh giá.');
        $this->back('recruiter/jobs');
    }

    // POST: gửi offer (offered_salary, offer_deadline, onboarding_date)
    public function offer()
    {
        $id = $this->intInput('id');
        $errors = $this->validate($_POST, [
            'offered_salary' => 'required|int', 'offer_deadline' => 'date', 'onboarding_date' => 'date',
        ], ['offered_salary' => 'Mức lương offer', 'offer_deadline' => 'Hạn phản hồi', 'onboarding_date' => 'Ngày nhận việc']);
        if ($errors) {
            $this->failValidation($errors, 'recruiter/applications/show', ['id' => $id]);
        }

        $ok = (new Application())->setOffer($id, $this->userId(), (int) $_POST['offered_salary'],
                                            $this->input('offer_deadline'), $this->input('onboarding_date'));
        flash($ok ? 'success' : 'error', $ok ? 'Đã lưu thông tin offer.' : 'Không thể lưu offer.');
        $this->redirect('recruiter/applications/show', ['id' => $id]);
    }

    // POST: đặt lịch phỏng vấn (application_id, round, interviewer_name, mode, scheduled_at)
    public function scheduleInterview()
    {
        $appId  = $this->intInput('application_id');
        $errors = $this->validate($_POST, [
            'round' => 'required|max:255', 'interviewer_name' => 'max:255',
            'mode' => 'required|in:online,offline', 'scheduled_at' => 'required|date',
        ], ['round' => 'Vòng phỏng vấn', 'interviewer_name' => 'Người phỏng vấn', 'mode' => 'Hình thức', 'scheduled_at' => 'Thời gian']);
        if ($errors) {
            $this->failValidation($errors, 'recruiter/applications/show', ['id' => $appId]);
        }

        $id = (new Interview())->schedule($appId, $this->userId(), [
            'round' => $this->input('round'), 'interviewer_name' => $this->input('interviewer_name'),
            'mode' => $this->input('mode'), 'scheduled_at' => $this->input('scheduled_at'),
        ]);
        flash($id ? 'success' : 'error', $id ? 'Đã đặt lịch phỏng vấn.' : 'Không thể đặt lịch cho hồ sơ này.');
        $this->redirect('recruiter/applications/show', ['id' => $appId]);
    }

    // POST: ghi điểm + nhận xét (id = interview, application_id để quay lại)
    public function interviewResult()
    {
        $score = $this->input('score') !== null && $this->input('score') !== '' ? (float) $this->input('score') : null;
        if ($score !== null && ($score < 0 || $score > 10)) {
            flash('error', 'Điểm phải nằm trong khoảng 0 - 10.');
        } else {
            $ok = (new Interview())->saveResult($this->intInput('id'), $this->userId(), $score, $this->input('feedback') ?: null);
            flash($ok ? 'success' : 'error', $ok ? 'Đã lưu kết quả phỏng vấn.' : 'Không thể lưu kết quả.');
        }
        $this->redirect('recruiter/applications/show', ['id' => $this->intInput('application_id')]);
    }

    private function ownedJob(int $jobId): array
    {
        $job = (new Job())->find($jobId);
        if (!$job || (int) $job['recruiter_id'] !== $this->userId()) {
            $this->notFound('Tin tuyển dụng không tồn tại.');
        }
        return $job;
    }
}
