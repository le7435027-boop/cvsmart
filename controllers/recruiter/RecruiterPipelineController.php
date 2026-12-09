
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
        $app = (new Application())->detailForRecruiter(
            $this->intInput('id'),
            $this->userId()
        );

        if (!$app) {
            $this->notFound('Hồ sơ không tồn tại.');
        }

        $cv = !empty($app['cv_id'])
            ? (new Cv())->detail((int) $app['cv_id'])
            : null;

        $this->render('recruiter/pipeline/show', [
            'app'    => $app,
            'cv'     => $cv,
            'stages' => (new PipelineStage())->ordered(),
        ], $app['full_name']);
    }

    // POST: chuyển giai đoạn (id, stage_id)
    public function move()
    {
        $id      = $this->intInput('id');
        $stageId = $this->intInput('stage_id');

        if ($id <= 0 || $stageId <= 0) {
            flash('error', 'Thông tin hồ sơ hoặc giai đoạn không hợp lệ.');
            $this->back('recruiter/jobs');
        }

        $stage = (new PipelineStage())->find($stageId);

        if (!$stage) {
            flash('error', 'Giai đoạn tuyển dụng không tồn tại.');
            $this->back('recruiter/jobs');
        }

        $ok = (new Application())->moveStage(
            $id,
            $stageId,
            $this->userId()
        );

        if ($this->input('ajax')) {
            $this->json(['ok' => $ok], $ok ? 200 : 422);
        }

        flash(
            $ok ? 'success' : 'error',
            $ok ? 'Đã chuyển giai đoạn.' : 'Không thể chuyển giai đoạn.'
        );

        $this->back('recruiter/jobs');
    }

    // POST: chấm sao 0-5
    public function rate()
    {
        $id = $this->intInput('id');
        $ratingInput = $this->input('rating');

        if ($id <= 0 || !is_numeric($ratingInput)) {
            flash('error', 'Thông tin đánh giá không hợp lệ.');
            $this->back('recruiter/jobs');
        }

        $rating = (float) $ratingInput;

        if ($rating < 0 || $rating > 5) {
            flash('error', 'Điểm đánh giá phải nằm trong khoảng 0 - 5.');
            $this->back('recruiter/jobs');
        }

        $ok = (new Application())->rate(
            $id,
            $rating,
            $this->userId()
        );

        flash(
            $ok ? 'success' : 'error',
            $ok ? 'Đã lưu đánh giá.' : 'Không thể lưu đánh giá.'
        );

        $this->back('recruiter/jobs');
    }

    // POST: gửi offer (offered_salary, offer_deadline, onboarding_date)
    public function offer()
    {
        $id = $this->intInput('id');

        if ($id <= 0) {
            $this->notFound('Hồ sơ không tồn tại.');
        }

        $errors = $this->validate($_POST, [
            'offered_salary' => 'required|int',
            'offer_deadline' => 'date',
            'onboarding_date' => 'date',
        ], [
            'offered_salary' => 'Mức lương offer',
            'offer_deadline' => 'Hạn phản hồi',
            'onboarding_date' => 'Ngày nhận việc',
        ]);

        if ($errors) {
            $this->failValidation(
                $errors,
                'recruiter/applications/show',
                ['id' => $id]
            );
        }

        $salary = (int) $this->input('offered_salary');

        if ($salary <= 0) {
            $this->failValidation(
                ['offered_salary' => 'Mức lương offer phải lớn hơn 0.'],
                'recruiter/applications/show',
                ['id' => $id]
            );
        }

        $ok = (new Application())->setOffer(
            $id,
            $this->userId(),
            $salary,
            $this->input('offer_deadline'),
            $this->input('onboarding_date')
        );

        flash(
            $ok ? 'success' : 'error',
            $ok ? 'Đã lưu thông tin offer.' : 'Không thể lưu offer.'
        );

        $this->redirect('recruiter/applications/show', ['id' => $id]);
    }

    // POST: đặt lịch phỏng vấn
    public function scheduleInterview()
    {
        $appId = $this->intInput('application_id');

        if ($appId <= 0) {
            $this->notFound('Hồ sơ ứng tuyển không tồn tại.');
        }

        $errors = $this->validate($_POST, [
            'round' => 'required|max:255',
            'interviewer_name' => 'max:255',
            'mode' => 'required|in:online,offline',
            'scheduled_at' => 'required|date',
        ], [
            'round' => 'Vòng phỏng vấn',
            'interviewer_name' => 'Người phỏng vấn',
            'mode' => 'Hình thức',
            'scheduled_at' => 'Thời gian',
        ]);

        if ($errors) {
            $this->failValidation(
                $errors,
                'recruiter/applications/show',
                ['id' => $appId]
            );
        }

        $scheduledAt = strtotime($this->input('scheduled_at'));

        if ($scheduledAt === false || $scheduledAt < time()) {
            $this->failValidation(
                ['scheduled_at' => 'Thời gian phỏng vấn phải hợp lệ và không được ở trong quá khứ.'],
                'recruiter/applications/show',
                ['id' => $appId]
            );
        }

        $id = (new Interview())->schedule(
            $appId,
            $this->userId(),
            [
                'round' => trim($this->input('round')),
                'interviewer_name' => trim($this->input('interviewer_name') ?? ''),
                'mode' => $this->input('mode'),
                'scheduled_at' => $this->input('scheduled_at'),
            ]
        );

        flash(
            $id ? 'success' : 'error',
            $id ? 'Đã đặt lịch phỏng vấn.' : 'Không thể đặt lịch cho hồ sơ này.'
        );

        $this->redirect('recruiter/applications/show', ['id' => $appId]);
    }

    // POST: ghi điểm + nhận xét phỏng vấn
    public function interviewResult()
    {
        $interviewId = $this->intInput('id');
        $applicationId = $this->intInput('application_id');

        if ($interviewId <= 0 || $applicationId <= 0) {
            $this->notFound('Thông tin lịch phỏng vấn không hợp lệ.');
        }

        $scoreInput = $this->input('score');
        $score = ($scoreInput !== null && $scoreInput !== '')
            ? $scoreInput
            : null;

        if ($score !== null && !is_numeric($score)) {
            flash('error', 'Điểm phỏng vấn phải là số.');
        } elseif ($score !== null && ((float) $score < 0 || (float) $score > 10)) {
            flash('error', 'Điểm phải nằm trong khoảng 0 - 10.');
        } else {
            $ok = (new Interview())->saveResult(
                $interviewId,
                $this->userId(),
                $score !== null ? (float) $score : null,
                $this->input('feedback') ?: null
            );

            flash(
                $ok ? 'success' : 'error',
                $ok ? 'Đã lưu kết quả phỏng vấn.' : 'Không thể lưu kết quả.'
            );
        }

        $this->redirect(
            'recruiter/applications/show',
            ['id' => $applicationId]
        );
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
