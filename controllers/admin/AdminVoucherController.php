<?php

class AdminVoucherController extends Controller
{
    public function index()
    {
        $this->render('admin/vouchers/index', ['vouchers' => (new Voucher())->all('id DESC')], 'Mã giảm giá');
    }

    public function create()
    {
        $this->render('admin/vouchers/form', ['voucher' => null], 'Thêm mã giảm giá');
    }

    // POST
    public function store()
    {
        [$data, $errors] = $this->parse(null);
        if ($errors) {
            $this->failValidation($errors, 'admin/vouchers/create');
        }
        (new Voucher())->insert($data);
        flash('success', 'Đã thêm mã giảm giá.');
        $this->redirect('admin/vouchers');
    }

    public function edit()
    {
        $voucher = (new Voucher())->find($this->intInput('id'));
        if (!$voucher) {
            $this->notFound('Mã giảm giá không tồn tại.');
        }
        $this->render('admin/vouchers/form', ['voucher' => $voucher], 'Sửa mã giảm giá');
    }

    // POST
    public function update()
    {
        $id = $this->intInput('id');
        $m  = new Voucher();
        $voucher = $m->find($id);
        if (!$voucher) {
            $this->notFound('Mã giảm giá không tồn tại.');
        }
        [$data, $errors] = $this->parse($voucher);
        if ($errors) {
            $this->failValidation($errors, 'admin/vouchers/edit', ['id' => $id]);
        }
        $m->update($id, $data);
        flash('success', 'Đã cập nhật mã giảm giá.');
        $this->redirect('admin/vouchers');
    }

    // POST: đã dùng trong hoá đơn thì chỉ tắt, không xoá
    public function delete()
    {
        $id = $this->intInput('id');
        $m  = new Voucher();
        if ($m->hasInvoices($id)) {
            $m->update($id, ['is_active' => 0]);
            flash('success', 'Mã đã được sử dụng nên được tắt thay vì xoá.');
        } else {
            $m->delete($id);
            flash('success', 'Đã xoá mã giảm giá.');
        }
        $this->redirect('admin/vouchers');
    }

    private function parse(?array $current): array
    {
        $data = [
            'code'            => strtoupper((string) $this->input('code', '')),
            'discount_amount' => $this->input('discount_amount'),
            'audience_note'   => $this->input('audience_note') ?: null,
            'expires_at'      => $this->input('expires_at') ?: null,
            'is_active'       => !empty($_POST['is_active']) ? 1 : 0,
        ];
        $errors = $this->validate($data, [
            'code' => 'required|max:100', 'discount_amount' => 'required|int', 'audience_note' => 'max:255', 'expires_at' => 'date',
        ], ['code' => 'Mã', 'discount_amount' => 'Số tiền giảm', 'audience_note' => 'Đối tượng', 'expires_at' => 'Ngày hết hạn']);

        if (!isset($errors['discount_amount']) && (int) $data['discount_amount'] <= 0) {
            $errors['discount_amount'] = 'Số tiền giảm phải lớn hơn 0.';
        }
        if (!isset($errors['code']) && (new Voucher())->codeExists($data['code'], $current['id'] ?? null)) {
            $errors['code'] = 'Mã giảm giá đã tồn tại.';
        }
        return [$data, $errors];
    }
}
