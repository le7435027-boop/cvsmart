<?php

/**
 * Quản lý hồ sơ ứng tuyển của nhà tuyển dụng trên TẤT CẢ các tin (khác bảng Kanban chỉ theo một tin).
 *   recruiter/applications : danh sách + lọc (từ khoá, tin, giai đoạn, ATS tối thiểu) + sắp xếp + phân trang
 * Đổi giai đoạn dùng lại route POST recruiter/applications/move; xem chi tiết dùng recruiter/applications/show.
 */
class RecruiterApplicationController extends Controller
{
    public function index()
    {
        $rid = $this->userId();

        $sort = (string) $this->input('sort', 'newest');
        if (!in_array($sort, ['newest', 'oldest', 'ats', 'rating'], true)) {
            $sort = 'newest';
        }

        $filters = [
            'q'        => trim((string) $this->input('q', '')),
            'job_id'   => $this->intInput('job_id'),
            'stage_id' => $this->intInput('stage_id'),
            'min_ats'  => $this->input('min_ats'),
            'sort'     => $sort,
        ];

        $apps = new Application();
        $this->render('recruiter/applications/index', [
            'filters'     => $filters,
            'result'      => $apps->listForRecruiter($rid, $filters, $this->page()),
            'stages'      => (new PipelineStage())->ordered(),
            'stageCounts' => $apps->stageCountsForRecruiter($rid, $filters['job_id']),
            'jobs'        => $apps->jobOptionsForRecruiter($rid),
        ], 'Hồ sơ ứng tuyển');
    }
}
