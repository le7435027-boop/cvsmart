<?php

class CoverLetterController extends Controller
{
    public function index()
    {
        $this->render('candidate/cover-letters/index', [
            'letters' => (new CoverLetter())->byUser($this->userId()),
        ], 'Thư xin việc');
    }

    // GET (?job_id= để gắn với một tin)
    public function create()
    {
        $this->render('candidate/cover-letters/form', [
            'letter' => null,
            'job'    => $this->input('job_id') ? (new Job())->detail($this->intInput('job_id')) : null,
        ], 'Viết thư xin việc');
    }

    // POST
    public function store()
    {
        [$data, $errors] = $this->parse();
        if ($errors) {
            $this->failValidation($errors, 'candidate/cover-letters/create');
        }
        $data['user_id']    = $this->userId();
        $data['created_at'] = date('Y-m-d H:i:s');
        (new CoverLetter())->insert($data);

        flash('success', 'Đã lưu thư xin việc.');
        $this->redirect('candidate/cover-letters');
    }

    // GET
    public function edit()
    {
        $letter = (new CoverLetter())->findOwned($this->intInput('id'), $this->userId());
        if (!$letter) {
            $this->notFound('Thư xin việc không tồn tại.');
        }
        $this->render('candidate/cover-letters/form', [
            'letter' => $letter,
            'job'    => $letter['job_id'] ? (new Job())->detail((int) $letter['job_id']) : null,
        ], 'Sửa thư xin việc');
    }

    // POST
    public function update()
    {
        $id = $this->intInput('id');
        $model = new CoverLetter();
        if (!$model->findOwned($id, $this->userId())) {
            $this->notFound('Thư xin việc không tồn tại.');
        }
        [$data, $errors] = $this->parse();
        if ($errors) {
            $this->failValidation($errors, 'candidate/cover-letters/edit', ['id' => $id]);
        }
        $model->update($id, $data);

        flash('success', 'Đã cập nhật thư xin việc.');
        $this->redirect('candidate/cover-letters');
    }

    // POST
    public function delete()
    {
        (new CoverLetter())->deleteOwned($this->intInput('id'), $this->userId());
        flash('success', 'Đã xoá thư xin việc.');
        $this->redirect('candidate/cover-letters');
    }

    private function parse(): array
    {
        $data = [
            'title'   => (string) $this->input('title', ''),
            'content' => (string) $this->input('content', ''),
            'job_id'  => $this->input('job_id') ?: null,
        ];
        $errors = $this->validate($data, ['title' => 'required|max:255', 'content' => 'required|max:10000', 'job_id' => 'int'],
                                  ['title' => 'Tiêu đề', 'content' => 'Nội dung']);
        if (!$errors && $data['job_id'] && !(new Job())->find((int) $data['job_id'])) {
            $errors['job_id'] = 'Tin tuyển dụng không tồn tại.';
        }
        return [$data, $errors];
    }
}
