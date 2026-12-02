<?php

class JobController extends Controller
{
    // Danh sách việc làm + bộ lọc
    public function index()
    {
        $filters = [
            'q'          => $this->input('q'),
            'location'   => $this->input('location'),
            'work_mode'  => $this->input('work_mode'),
            'level'      => $this->input('level'),
            'min_salary' => $this->input('min_salary'),
            'skill_id'   => $this->input('skill_id'),
            'company_id' => $this->input('company_id'),
            'priority'   => $this->input('priority'),
        ];

        $this->render('client/jobs/index', [
            'filters' => $filters,
            'result'  => (new Job())->searchOpen($filters, $this->page()),
            'skills'  => (new Skill())->grouped(),
        ], 'Việc làm');
    }

    // Chi tiết một tin
    public function show()
    {
        $id  = $this->intInput('id');
        $job = (new Job())->detail($id);
        if (!$job) {
            $this->notFound('Tin tuyển dụng không tồn tại.');
        }

        // Tin nháp/tạm dừng/đã đóng chỉ chủ tin và admin xem được
        $me = auth();
        if ($job['status'] !== 'open') {
            $canSee = $me && ($me['role_code'] === 'admin' || (int) $me['id'] === (int) $job['recruiter_id']);
            if (!$canSee) $this->notFound('Tin tuyển dụng không tồn tại.');
        }

        $isCandidate = $me && $me['role_code'] === 'candidate';

        $this->render('client/jobs/show', [
            'job'        => $job,
            'isSaved'    => $isCandidate && (new SavedItem())->isJobSaved((int) $me['id'], $id),
            'hasApplied' => $isCandidate && (new Application())->hasApplied($id, (int) $me['id']),
            'canApply'   => $isCandidate && $job['status'] === 'open' && !$job['is_expired'],
            'related'    => array_slice((new Job())->searchOpen(['company_id' => $job['company_id']])['data'], 0, 4),
        ], $job['title']);
    }

    // Danh sách công ty đang tuyển
    public function companies()
    {
        $this->render('client/companies/index', ['companies' => (new Company())->withOpenJobs()], 'Công ty');
    }

    // POST (ứng viên): lưu / bỏ lưu tin
    public function toggleSave()
    {
        $jobId = $this->intInput('job_id');
        if (!(new Job())->find($jobId)) {
            $this->notFound('Tin tuyển dụng không tồn tại.');
        }
        $saved = (new SavedItem())->toggleJob($this->userId(), $jobId);

        if ($this->input('ajax')) {
            $this->json(['saved' => $saved]);
        }
        flash('success', $saved ? 'Đã lưu tin tuyển dụng.' : 'Đã bỏ lưu tin.');
        $this->back('jobs');
    }

    // JSON: gợi ý kỹ năng cho ô tìm kiếm (?q=java)
    public function skillSearch()
    {
        $q = (string) $this->input('q', '');
        $this->json($q === '' ? [] : (new Skill())->search($q, 10));
    }
}
