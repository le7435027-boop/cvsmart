<?php

class RecruiterJobController extends Controller
{
    public function index()
    {
        $status = $this->input('status');
        $this->render('recruiter/jobs/index', [
            'jobs'   => (new Job())->byRecruiter($this->userId(), $status ?: null),
            'status' => $status,
        ], 'Tin tuyển dụng của tôi');
    }

    // GET
    public function create()
    {
        $this->render('recruiter/jobs/form', $this->formData(null), 'Đăng tin tuyển dụng');
    }

    // POST
    public function store()
    {
        $uid     = $this->userId();
        $company = (new Company())->findByRecruiter($uid);
        if (!$company) {
            flash('error', 'Tài khoản chưa được gắn với công ty nào.');
            $this->redirect('recruiter/dashboard');
        }

        [$data, $must, $nice, $questions, $errors] = $this->parseInput();
        if ($errors) {
            $this->failValidation($errors, 'recruiter/jobs/create');
        }

        $data['company_id']   = (int) $company['id'];
        $data['recruiter_id'] = $uid;
        $data['status']       = $this->resolveStatus($this->input('status'), 'draft');

        $id = (new Job())->createFull($data, $must, $nice, $questions);
        flash('success', $data['status'] === 'open' ? 'Đã đăng tin tuyển dụng.' : 'Đã lưu bản nháp.');
        $this->redirect('recruiter/pipeline', ['job_id' => $id]);
    }

    // GET
    public function edit()
    {
        $job = $this->ownedJob();
        $this->render('recruiter/jobs/form', $this->formData($job), 'Sửa tin tuyển dụng');
    }

    // POST
    public function update()
    {
        $job = $this->ownedJob();

        [$data, $must, $nice, $questions, $errors] = $this->parseInput();
        if ($errors) {
            $this->failValidation($errors, 'recruiter/jobs/edit', ['id' => $job['id']]);
        }
        if ((int) $data['headcount'] < (int) $job['hired_count']) {
            $this->failValidation(['headcount' => 'Chỉ tiêu không được nhỏ hơn số người đã tuyển (' . $job['hired_count'] . ').'],
                                  'recruiter/jobs/edit', ['id' => $job['id']]);
        }

        (new Job())->updateFull((int) $job['id'], $data, $must, $nice, $questions);
        flash('success', 'Đã cập nhật tin tuyển dụng.');
        $this->redirect('recruiter/jobs');
    }

    // POST: đổi trạng thái (open | paused | closed | draft)
    public function setStatus()
    {
        $job    = $this->ownedJob();
        $status = $this->resolveStatus($this->input('status'), null);
        if ($status === null) {
            flash('error', 'Trạng thái không hợp lệ.');
            $this->redirect('recruiter/jobs');
        }
        (new Job())->setStatus((int) $job['id'], $status);
        flash('success', 'Đã cập nhật trạng thái tin.');
        $this->redirect('recruiter/jobs');
    }

    // POST: chỉ xoá được tin chưa có ứng viên
    public function delete()
    {
        $job   = $this->ownedJob();
        $model = new Job();
        if ($model->hasApplications((int) $job['id'])) {
            flash('error', 'Tin đã có ứng viên nên không thể xoá. Hãy chuyển sang trạng thái "Đã đóng".');
        } else {
            $model->delete((int) $job['id']);
            flash('success', 'Đã xoá tin tuyển dụng.');
        }
        $this->redirect('recruiter/jobs');
    }

    // ---------- nội bộ ----------
    private function ownedJob(): array
    {
        $id  = $this->intInput('id');
        $job = (new Job())->find($id);
        if (!$job || (int) $job['recruiter_id'] !== $this->userId()) {
            $this->notFound('Tin tuyển dụng không tồn tại.');
        }
        return $job;
    }

    /** Chỉ nhà tuyển dụng đã được duyệt mới được mở tin (open). */
    private function resolveStatus(?string $status, ?string $default): ?string
    {
        if (!in_array($status, ['draft', 'open', 'paused', 'closed'], true)) {
            return $default;
        }
        if ($status === 'open' && auth()['status'] !== 'active') {
            flash('error', 'Tài khoản chưa được duyệt nên chưa thể đăng tin công khai. Tin được lưu ở dạng nháp.');
            return $default ?? 'draft';
        }
        return $status;
    }

    private function formData(?array $job): array
    {
        $jobModel = new Job();
        $skills   = $job ? $jobModel->skillsOf((int) $job['id']) : [];
        return [
            'job'       => $job,
            'allSkills' => (new Skill())->grouped(),
            'mustIds'   => array_map('intval', array_column(array_filter($skills, fn($s) => $s['kind'] === 'must_have'), 'id')),
            'niceIds'   => array_map('intval', array_column(array_filter($skills, fn($s) => $s['kind'] === 'nice_to_have'), 'id')),
            'questions' => $job ? $jobModel->questionsOf((int) $job['id']) : [],
        ];
    }

    /** @return array [data, mustIds, niceIds, questions, errors] */
    private function parseInput(): array
    {
        $num = fn(string $k) => $this->input($k) !== null && $this->input($k) !== '' ? $this->input($k) : null;

        $data = [
            'title'             => (string) $this->input('title', ''),
            'level'             => $this->input('level') ?: null,
            'department'        => $this->input('department') ?: null,
            'work_mode'         => $this->input('work_mode') ?: null,
            'location'          => $this->input('location') ?: null,
            'salary_min'        => $num('salary_min'),
            'salary_max'        => $num('salary_max'),
            'salary_negotiable' => !empty($_POST['salary_negotiable']) ? 1 : 0,
            'show_salary'       => !empty($_POST['hide_salary']) ? 0 : 1,
            'responsibilities'  => $this->input('responsibilities') ?: null,
            'requirements'      => $this->input('requirements') ?: null,
            'benefits'          => $this->input('benefits') ?: null,
            'headcount'         => $num('headcount') ?? 1,
            'priority'          => $this->input('priority') ?: null,
            'deadline'          => $this->input('deadline') ?: null,
        ];

        $errors = $this->validate($data, [
            'title' => 'required|max:255', 'level' => 'max:50', 'department' => 'max:255',
            'work_mode' => 'in:hybrid,on_site,remote', 'location' => 'max:255',
            'salary_min' => 'int', 'salary_max' => 'int', 'headcount' => 'required|int',
            'priority' => 'in:urgent,strategic', 'deadline' => 'date',
        ], ['title' => 'Chức danh', 'level' => 'Cấp bậc', 'department' => 'Phòng ban', 'work_mode' => 'Hình thức làm việc',
            'location' => 'Địa điểm', 'salary_min' => 'Lương tối thiểu', 'salary_max' => 'Lương tối đa',
            'headcount' => 'Chỉ tiêu', 'priority' => 'Mức ưu tiên', 'deadline' => 'Hạn nộp hồ sơ']);

        if (!isset($errors['headcount']) && (int) $data['headcount'] < 1) {
            $errors['headcount'] = 'Chỉ tiêu tối thiểu là 1.';
        }
        if (!isset($errors['salary_max']) && $data['salary_min'] !== null && $data['salary_max'] !== null
            && (int) $data['salary_max'] < (int) $data['salary_min']) {
            $errors['salary_max'] = 'Lương tối đa phải lớn hơn hoặc bằng lương tối thiểu.';
        }

        $questions = [];
        foreach ((array) ($_POST['questions'] ?? []) as $q) {
            if (is_array($q)) {
                $questions[] = ['question' => $q['question'] ?? '', 'answer_type' => $q['answer_type'] ?? 'yes_no',
                                'is_required' => $q['is_required'] ?? 0];
            }
        }

        return [$data, (array) ($_POST['must_skills'] ?? []), (array) ($_POST['nice_skills'] ?? []), $questions, $errors];
    }
}
