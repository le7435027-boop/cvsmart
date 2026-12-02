<?php

class AdminPlanController extends Controller
{
    public function index()
    {
        $this->render('admin/plans/index', ['plans' => (new SubscriptionPlan())->all('audience ASC, sale_price ASC')], 'Quản lý gói dịch vụ');
    }

    public function create()
    {
        $this->render('admin/plans/form', ['plan' => null], 'Thêm gói dịch vụ');
    }

    // POST
    public function store()
    {
        [$data, $errors] = $this->parse(null);
        if ($errors) {
            $this->failValidation($errors, 'admin/plans/create');
        }
        (new SubscriptionPlan())->insert($data);
        flash('success', 'Đã thêm gói dịch vụ.');
        $this->redirect('admin/plans');
    }

    public function edit()
    {
        $plan = (new SubscriptionPlan())->find($this->intInput('id'));
        if (!$plan) {
            $this->notFound('Gói dịch vụ không tồn tại.');
        }
        $this->render('admin/plans/form', ['plan' => $plan], 'Sửa gói dịch vụ');
    }

    // POST
    public function update()
    {
        $id   = $this->intInput('id');
        $plan = (new SubscriptionPlan())->find($id);
        if (!$plan) {
            $this->notFound('Gói dịch vụ không tồn tại.');
        }
        [$data, $errors] = $this->parse($plan);
        if ($errors) {
            $this->failValidation($errors, 'admin/plans/edit', ['id' => $id]);
        }
        (new SubscriptionPlan())->update($id, $data);
        flash('success', 'Đã cập nhật gói dịch vụ.');
        $this->redirect('admin/plans');
    }

    // POST: gói đã có hoá đơn thì chỉ tắt bán, không xoá
    public function delete()
    {
        $id = $this->intInput('id');
        $m  = new SubscriptionPlan();
        if ($m->hasInvoices($id)) {
            $m->update($id, ['is_active' => 0]);
            flash('success', 'Gói đã có giao dịch nên được chuyển sang ngừng bán thay vì xoá.');
        } else {
            $m->delete($id);
            flash('success', 'Đã xoá gói dịch vụ.');
        }
        $this->redirect('admin/plans');
    }

    private function parse(?array $current): array
    {
        $opt = fn(string $k) => $this->input($k) !== null && $this->input($k) !== '' ? $this->input($k) : null;
        $data = [
            'code'            => strtoupper((string) $this->input('code', '')),
            'name'            => (string) $this->input('name', ''),
            'audience'        => (string) $this->input('audience', ''),
            'product_type'    => (string) $this->input('product_type', 'subscription'),
            'duration_months' => $opt('duration_months'),
            'list_price'      => $opt('list_price'),
            'sale_price'      => $opt('sale_price'),
            'seats'           => $opt('seats'),
            'description'     => $this->input('description') ?: null,
            'is_active'       => !empty($_POST['is_active']) ? 1 : 0,
        ];

        $errors = $this->validate($data, [
            'code' => 'required|max:100', 'name' => 'required|max:255',
            'audience' => 'required|in:candidate,recruiter,enterprise', 'product_type' => 'required|in:subscription,custom',
            'duration_months' => 'int', 'list_price' => 'required|int', 'sale_price' => 'required|int', 'seats' => 'int',
        ], ['code' => 'Mã gói', 'name' => 'Tên gói', 'audience' => 'Đối tượng', 'product_type' => 'Loại sản phẩm',
            'duration_months' => 'Thời hạn (tháng)', 'list_price' => 'Giá niêm yết', 'sale_price' => 'Giá bán', 'seats' => 'Số seat']);

        if (!isset($errors['code']) && (new SubscriptionPlan())->codeExists($data['code'], $current['id'] ?? null)) {
            $errors['code'] = 'Mã gói đã tồn tại.';
        }
        foreach (['list_price', 'sale_price'] as $k) {
            if (!isset($errors[$k]) && (int) $data[$k] < 0) $errors[$k] = 'Giá không được âm.';
        }
        if (!$errors && (int) $data['sale_price'] > (int) $data['list_price']) {
            $errors['sale_price'] = 'Giá bán không được lớn hơn giá niêm yết.';
        }
        return [$data, $errors];
    }
}
