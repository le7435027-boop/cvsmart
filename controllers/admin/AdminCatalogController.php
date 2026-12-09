<?php

/** Danh mục dùng chung: kỹ năng (skills) và ngành nghề (industries). */
class AdminCatalogController extends Controller
{
    // ---------- Kỹ năng ----------
    public function skills()
    {
        $this->render('admin/catalog/skills', ['skills' => (new Skill())->grouped()], 'Danh mục kỹ năng');
    }

    // POST: thêm (không có id) hoặc sửa (có id)
    public function saveSkill()
    {
        $id   = $this->intInput('id');
        $data = ['name' => (string) $this->input('name', ''), 'category' => (string) $this->input('category', '')];
        $errors = $this->validate($data, ['name' => 'required|max:100', 'category' => 'required|max:255'],
                                  ['name' => 'Tên kỹ năng', 'category' => 'Nhóm']);
        $m = new Skill();
        $dup = $m->findBy('name', $data['name']);
        if (!isset($errors['name']) && $dup && (int) $dup['id'] !== $id) {
            $errors['name'] = 'Kỹ năng đã tồn tại.';
        }
        if ($errors) {
            $this->failValidation($errors, 'admin/skills');
        }
        $id ? $m->update($id, $data) : $m->insert($data);
        flash('success', 'Đã lưu kỹ năng.');
        $this->redirect('admin/skills');
    }

    // POST
    public function deleteSkill()
    {
        try {
            (new Skill())->delete($this->intInput('id'));
            flash('success', 'Đã xoá kỹ năng.');
        } catch (PDOException $e) {
            flash('error', 'Kỹ năng đang được sử dụng (hồ sơ, CV hoặc tin tuyển dụng) nên không thể xoá.');
        }
        $this->redirect('admin/skills');
    }

    // ---------- Ngành nghề ----------
    public function industries()
    {
        $this->render('admin/catalog/industries', ['industries' => (new Industry())->all('name ASC')], 'Danh mục ngành nghề');
    }

    // POST
    public function saveIndustry()
    {
        $id   = $this->intInput('id');
        $data = ['name' => (string) $this->input('name', '')];
        $errors = $this->validate($data, ['name' => 'required|max:100'], ['name' => 'Tên ngành']);
        $m   = new Industry();
        $dup = $m->findBy('name', $data['name']);
        if (!isset($errors['name']) && $dup && (int) $dup['id'] !== $id) {
            $errors['name'] = 'Ngành đã tồn tại.';
        }
        if ($errors) {
            $this->failValidation($errors, 'admin/industries');
        }
        $id ? $m->update($id, $data) : $m->insert($data);
        flash('success', 'Đã lưu ngành nghề.');
        $this->redirect('admin/industries');
    }

    // POST
    public function deleteIndustry()
    {
        try {
            (new Industry())->delete($this->intInput('id'));
            flash('success', 'Đã xoá ngành nghề.');
        } catch (PDOException $e) {
            flash('error', 'Ngành đang được gắn với mẫu CV nên không thể xoá.');
        }
        $this->redirect('admin/industries');
    }
}
