<?php

class AdminInvoiceController extends Controller
{
    public function index()
    {
        $filters = ['status' => $this->input('status'), 'method' => $this->input('method'), 'q' => $this->input('q')];
        $this->render('admin/invoices/index', [
            'filters' => $filters,
            'result'  => (new Invoice())->search($filters, $this->page()),
            'methods' => Invoice::METHODS,
        ], 'Quản lý hoá đơn');
    }

    public function show()
    {
        $invoice = (new Invoice())->detail($this->intInput('id'));
        if (!$invoice) {
            $this->notFound('Hoá đơn không tồn tại.');
        }
        $this->render('admin/invoices/show', ['invoice' => $invoice], 'Hoá đơn ' . $invoice['invoice_no']);
    }

    // POST: đối soát thành công → kích hoạt gói (id, gateway_ref)
    public function confirm()
    {
        $ok = (new Invoice())->markSuccess($this->intInput('id'), $this->input('gateway_ref') ?: null);
        flash($ok ? 'success' : 'error', $ok ? 'Đã xác nhận thanh toán và kích hoạt gói.' : 'Chỉ xác nhận được hoá đơn đang xử lý.');
        $this->redirect('admin/invoices/show', ['id' => $this->intInput('id')]);
    }

    // POST: đánh dấu thất bại (id, note)
    public function fail()
    {
        $ok = (new Invoice())->markFailed($this->intInput('id'), $this->input('note') ?: null);
        flash($ok ? 'success' : 'error', $ok ? 'Đã đánh dấu giao dịch thất bại.' : 'Chỉ đánh dấu được hoá đơn đang xử lý.');
        $this->redirect('admin/invoices/show', ['id' => $this->intInput('id')]);
    }

    // POST: hoàn tiền (id, note)
    public function refund()
    {
        $ok = (new Invoice())->refund($this->intInput('id'), $this->input('note') ?: null);
        flash($ok ? 'success' : 'error', $ok ? 'Đã hoàn tiền và huỷ gói liên quan.' : 'Chỉ hoàn tiền được hoá đơn đã thanh toán thành công.');
        $this->redirect('admin/invoices/show', ['id' => $this->intInput('id')]);
    }
}
