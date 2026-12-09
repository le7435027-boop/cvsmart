<?php

class AdminTemplateController extends Controller
{
    public function index()
    {
        $filters = ['status' => $this->input('status'), 'tier' => $this->input('tier'),
                    'layout' => $this->input('layout'), 'q' => $this->input('q')];
        $this->render('admin/templates/index', [
            'filters'   => $filters,
            'templates' => (new CvTemplate())->listing($filters),
        ], 'Quản lý mẫu CV');
    }

    public function create()
    {
        $this->render('admin/templates/form', $this->formData(null), 'Thêm mẫu CV');
    }

    // POST
    public function store()
    {
        [$data, $industryIds, $errors] = $this->parse(null);
        if ($errors) {
            $this->failValidation($errors, 'admin/templates/create');
        }
        $data['usage_count'] = 0;
        (new CvTemplate())->saveWithIndustries(null, $data, $industryIds, $this->userId());
        flash('success', 'Đã thêm mẫu CV.');
        $this->redirect('admin/templates');
    }

    public function edit()
    {
        $tpl = (new CvTemplate())->find($this->intInput('id'));
        if (!$tpl) {
            $this->notFound('Mẫu CV không tồn tại.');
        }
        $this->render('admin/templates/form', $this->formData($tpl), 'Sửa mẫu CV');
    }

    // POST
    public function update()
    {
        $id  = $this->intInput('id');
        $tpl = (new CvTemplate())->find($id);
        if (!$tpl) {
            $this->notFound('Mẫu CV không tồn tại.');
        }
        [$data, $industryIds, $errors] = $this->parse($tpl);
        if ($errors) {
            $this->failValidation($errors, 'admin/templates/edit', ['id' => $id]);
        }
        (new CvTemplate())->saveWithIndustries($id, $data, $industryIds, $this->userId());
        flash('success', 'Đã cập nhật mẫu CV.');
        $this->redirect('admin/templates');
    }

    // POST: xuất bản / chuyển về nháp
    public function toggleStatus()
    {
        $id  = $this->intInput('id');
        $m   = new CvTemplate();
        $tpl = $m->find($id);
        if (!$tpl) {
            $this->notFound('Mẫu CV không tồn tại.');
        }
        $m->update($id, ['status' => $tpl['status'] === 'published' ? 'draft' : 'published',
                         'updated_by' => $this->userId(), 'updated_at' => date('Y-m-d H:i:s')]);
        flash('success', 'Đã đổi trạng thái mẫu.');
        $this->back('admin/templates');
    }

    // POST: chỉ xoá được mẫu chưa có CV nào dùng
    public function delete()
    {
        $id = $this->intInput('id');
        $m  = new CvTemplate();
        if ($m->inUse($id)) {
            flash('error', 'Mẫu đang được CV sử dụng nên không thể xoá. Hãy chuyển sang trạng thái nháp.');
        } else {
            $m->delete($id);
            flash('success', 'Đã xoá mẫu CV.');
        }
        $this->redirect('admin/templates');
    }

    // ---------- nội bộ ----------
    private function formData(?array $tpl): array
    {
        return [
            'template'      => $tpl,
            'industries'    => (new Industry())->all('name ASC'),
            'industryIds'   => $tpl ? (new CvTemplate())->industryIds((int) $tpl['id']) : [],
        ];
    }

    private function parse(?array $current): array
    {
        $data = [
            'code'          => strtoupper((string) $this->input('code', '')),
            'name'          => (string) $this->input('name', ''),
            'description'   => $this->input('description') ?: null,
            'column_layout' => (string) $this->input('column_layout', ''),
            'access_tier'   => (string) $this->input('access_tier', ''),
            'ats_score'     => $this->input('ats_score') !== null && $this->input('ats_score') !== '' ? $this->input('ats_score') : null,
            'status'        => (string) $this->input('status', 'draft'),
            'version'       => $this->input('version') ?: 'v1.0.0',
            'css_layout'    => $this->input('css_layout') ?: null,
        ];

        $errors = $this->validate($data, [
            'code' => 'required|max:100', 'name' => 'required|max:255', 'description' => 'max:2000',
            'column_layout' => 'required|in:1_column,2_column', 'access_tier' => 'required|in:free,pro_vip,enterprise',
            'ats_score' => 'numeric', 'status' => 'required|in:published,draft', 'version' => 'max:50',
        ], ['code' => 'Mã mẫu', 'name' => 'Tên mẫu', 'column_layout' => 'Bố cục', 'access_tier' => 'Hạng truy cập',
            'ats_score' => 'Điểm ATS', 'status' => 'Trạng thái', 'version' => 'Phiên bản']);

        if (!isset($errors['code']) && (new CvTemplate())->codeExists($data['code'], $current['id'] ?? null)) {
            $errors['code'] = 'Mã mẫu đã tồn tại.';
        }
        if (!isset($errors['ats_score']) && $data['ats_score'] !== null && ($data['ats_score'] < 0 || $data['ats_score'] > 100)) {
            $errors['ats_score'] = 'Điểm ATS phải từ 0 đến 100.';
        }

        if (!$errors) {
            try {
                $thumb = upload_image('templates', $_FILES['thumbnail'] ?? null);
                if ($thumb) $data['thumbnail_file'] = $thumb;
            } catch (Exception $e) {
                $errors['thumbnail'] = $e->getMessage();
            }
        }
        return [$data, (array) ($_POST['industries'] ?? []), $errors];
    }
}
