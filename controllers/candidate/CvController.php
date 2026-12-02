<?php

class CvController extends Controller
{
    public function index()
    {
        $uid = $this->userId();
        $tier = (new Subscription())->tierFor($uid);
        $cvs = (new Cv())->byUser($uid);
        $this->render('candidate/cvs/index', [
            'cvs'       => $cvs,
            'tier'      => $tier,
            'limit'     => $tier === 'free' ? FREE_CV_LIMIT : null,
            'canCreate' => $tier !== 'free' || count($cvs) < FREE_CV_LIMIT,
        ], 'CV của tôi');
    }

    public function show()
    {
        $cv = (new Cv())->detail($this->intInput('id'), $this->userId());
        if (!$cv) {
            $this->notFound('CV không tồn tại.');
        }
        $this->render('candidate/cvs/show', ['cv' => $cv], $cv['title']);
    }

    // GET: form tạo CV mới
    public function create()
    {
        $uid  = $this->userId();
        $tier = (new Subscription())->tierFor($uid);
        if ($tier === 'free' && (new Cv())->countByUser($uid) >= FREE_CV_LIMIT) {
            flash('error', 'Gói Free chỉ được tạo tối đa ' . FREE_CV_LIMIT . ' CV. Hãy nâng cấp để tạo không giới hạn.');
            $this->redirect('pricing');
        }
        $this->render('candidate/cvs/form', $this->formData(null), 'Tạo CV mới');
    }

    // POST
    public function store()
    {
        $uid  = $this->userId();
        $cvModel = new Cv();
        $tier = (new Subscription())->tierFor($uid);
        if ($tier === 'free' && $cvModel->countByUser($uid) >= FREE_CV_LIMIT) {
            flash('error', 'Bạn đã đạt giới hạn số CV của gói Free.');
            $this->redirect('pricing');
        }

        [$data, $experiences, $educations, $skillIds, $errors] = $this->parseInput($tier);
        if ($errors) {
            $this->failValidation($errors, 'candidate/cvs/create');
        }

        $id = $cvModel->saveFull($uid, $data, $experiences, $educations, $skillIds);
        if (!empty($data['template_id'])) {
            (new CvTemplate())->incrementUsage((int) $data['template_id']);
        }
        flash('success', 'Đã tạo CV.');
        $this->redirect('candidate/cvs/show', ['id' => $id]);
    }

    // GET: form sửa
    public function edit()
    {
        $cv = (new Cv())->detail($this->intInput('id'), $this->userId());
        if (!$cv) {
            $this->notFound('CV không tồn tại.');
        }
        $this->render('candidate/cvs/form', $this->formData($cv), 'Sửa CV');
    }

    // POST
    public function update()
    {
        $uid     = $this->userId();
        $id      = $this->intInput('id');
        $cvModel = new Cv();
        $current = $cvModel->detail($id, $uid);
        if (!$current) {
            $this->notFound('CV không tồn tại.');
        }

        [$data, $experiences, $educations, $skillIds, $errors] = $this->parseInput((new Subscription())->tierFor($uid), $current);
        if ($errors) {
            $this->failValidation($errors, 'candidate/cvs/edit', ['id' => $id]);
        }

        $cvModel->saveFull($uid, $data, $experiences, $educations, $skillIds, $id);
        if (!empty($data['template_id']) && (int) $data['template_id'] !== (int) $current['template_id']) {
            (new CvTemplate())->incrementUsage((int) $data['template_id']);
        }
        flash('success', 'Đã lưu CV.');
        $this->redirect('candidate/cvs/show', ['id' => $id]);
    }

    // POST
    public function delete()
    {
        if ((new Cv())->deleteOwned($this->intInput('id'), $this->userId())) {
            flash('success', 'Đã xoá CV.');
        } else {
            flash('error', 'Không thể xoá CV này (CV không tồn tại hoặc đã được dùng để ứng tuyển).');
        }
        $this->redirect('candidate/cvs');
    }

    // POST: đặt làm CV chính
    public function setPrimary()
    {
        (new Cv())->setPrimary($this->userId(), $this->intInput('id'));
        flash('success', 'Đã đặt làm CV chính.');
        $this->redirect('candidate/cvs');
    }

    // ---------- nội bộ ----------
    private function formData(?array $cv): array
    {
        $uid  = $this->userId();
        $tier = (new Subscription())->tierFor($uid);
        $tpls = (new CvTemplate())->published();
        foreach ($tpls as &$t) {
            $t['locked'] = !CvTemplate::tierAllows($tier, $t['access_tier']);
        }
        unset($t);

        // Điền sẵn thông tin liên hệ từ tài khoản khi tạo mới
        $me = (new User())->find($uid);
        return [
            'cv'        => $cv,
            'templates' => $tpls,
            'allSkills' => (new Skill())->grouped(),
            'cvSkillIds'=> $cv ? array_map('intval', array_column($cv['skills'], 'id')) : [],
            'defaults'  => ['full_name' => $me['full_name'], 'email' => $me['email'], 'phone' => $me['phone']],
            'tier'      => $tier,
        ];
    }

    /** @return array [data, experiences, educations, skillIds, errors] */
    private function parseInput(string $tier, ?array $current = null): array
    {
        $data = [
            'title'        => (string) $this->input('title', ''),
            'target_title' => $this->input('target_title') ?: null,
            'full_name'    => $this->input('full_name') ?: null,
            'email'        => $this->input('email') ?: null,
            'phone'        => $this->input('phone') ?: null,
            'summary'      => $this->input('summary') ?: null,
            'template_id'  => $this->input('template_id') ?: null,
            'font'         => $this->input('font') ?: 'Plus Jakarta Sans',
            'line_spacing' => $this->input('line_spacing') ?: 1.15,
            'paper_size'   => $this->input('paper_size') ?: 'A4',
        ];

        $errors = $this->validate($data, [
            'title' => 'required|max:255', 'target_title' => 'max:255', 'full_name' => 'max:255',
            'email' => 'email|max:255', 'phone' => 'max:20', 'summary' => 'max:5000',
            'template_id' => 'int', 'font' => 'max:255', 'line_spacing' => 'numeric', 'paper_size' => 'in:A4,Letter',
        ], ['title' => 'Tên CV', 'target_title' => 'Vị trí ứng tuyển', 'full_name' => 'Họ tên', 'phone' => 'Số điện thoại',
            'summary' => 'Giới thiệu', 'line_spacing' => 'Giãn dòng', 'paper_size' => 'Khổ giấy']);

        // Mẫu phải tồn tại, đã xuất bản và nằm trong quyền của gói hiện tại (giữ nguyên mẫu cũ nếu không đổi)
        if (!$errors && $data['template_id']) {
            $tpl = (new CvTemplate())->find((int) $data['template_id']);
            $unchanged = $current && (int) $current['template_id'] === (int) $data['template_id'];
            if (!$tpl || ($tpl['status'] !== 'published' && !$unchanged)) {
                $errors['template_id'] = 'Mẫu CV không tồn tại.';
            } elseif (!$unchanged && !CvTemplate::tierAllows($tier, $tpl['access_tier'])) {
                $errors['template_id'] = 'Mẫu này cần nâng cấp gói để sử dụng.';
            }
        }

        $experiences = [];
        foreach ((array) ($_POST['experiences'] ?? []) as $e) {
            if (!is_array($e)) continue;
            $bullets = $e['bullets'] ?? [];
            if (is_string($bullets)) {
                $bullets = preg_split('/\R/u', $bullets);   // mỗi dòng một gạch đầu dòng
            }
            $experiences[] = [
                'company_name' => $e['company_name'] ?? '', 'position' => $e['position'] ?? '',
                'location'     => $e['location'] ?? '', 'start_date' => $e['start_date'] ?? '',
                'end_date'     => $e['end_date'] ?? '', 'bullets' => $bullets,
            ];
        }
        foreach ($experiences as $i => $e) {
            $filled = trim($e['company_name']) !== '' || trim($e['position']) !== '';
            if ($filled && (trim($e['company_name']) === '' || trim($e['position']) === '')) {
                $errors["experiences.$i"] = 'Kinh nghiệm cần có đủ tên công ty và vị trí.';
            }
            if ($filled && $e['start_date'] !== '' && $e['end_date'] !== '' && strtotime($e['end_date']) < strtotime($e['start_date'])) {
                $errors["experiences.$i.end_date"] = 'Ngày kết thúc phải sau ngày bắt đầu.';
            }
        }

        $educations = [];
        foreach ((array) ($_POST['educations'] ?? []) as $e) {
            if (is_array($e)) {
                $educations[] = ['school' => $e['school'] ?? '', 'degree' => $e['degree'] ?? '',
                                 'start_year' => $e['start_year'] ?? '', 'end_year' => $e['end_year'] ?? ''];
            }
        }

        return [$data, $experiences, $educations, (array) ($_POST['skills'] ?? []), $errors];
    }
}
