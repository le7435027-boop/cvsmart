<?php

class ErrorController extends Controller
{
    public function show404(): void
    {
        $this->notFound('Không tìm thấy trang bạn yêu cầu.');
    }

    public function show405(): void
    {
        http_response_code(405);
        $this->render('errors/405', ['message' => 'Phương thức không được hỗ trợ.'], '405');
    }

    public function show419(): void
    {
        http_response_code(419);
        $this->render('errors/419', ['message' => 'Phiên làm việc đã hết hạn, vui lòng tải lại trang và thử lại.'], '419');
    }
}
