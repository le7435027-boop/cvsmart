<?php

class RecruiterCandidateController extends Controller
{
    // Tìm kiếm kho ứng viên
    public function index()
    {
        $filters = [
            'q'             => $this->input('q'),
            'location'      => $this->input('location'),
            'availability'  => $this->input('availability'),
            'english_level' => $this->input('english_level'),
            'min_years'     => $this->input('min_years'),
            'skill_ids'     => (array) ($_GET['skill_ids'] ?? []),
        ];
        $this->render('recruiter/candidates/index', [
            'filters' => $filters,
            'result'  => (new CandidateProfile())->searchCandidates($filters, $this->page()),
            'skills'  => (new Skill())->grouped(),
        ], 'Tìm ứng viên');
    }

    // Hồ sơ một ứng viên (chỉ ứng viên đang hoạt động)
    public function show()
    {
        $id      = $this->intInput('id');
        $profile = (new CandidateProfile())->full($id);
        $user    = (new User())->findWithRole($id);
        if (!$profile || !$user || $user['role_code'] !== 'candidate' || $user['status'] !== 'active') {
            $this->notFound('Ứng viên không tồn tại.');
        }
        // Không lộ email/SĐT trong kho ứng viên khi chưa có hồ sơ ứng tuyển vào tin của mình
        $applied = (new Application())->count(
            'candidate_id = ? AND job_id IN (SELECT id FROM jobs WHERE recruiter_id = ?)',
            [$id, $this->userId()]
        ) > 0;
        if (!$applied) {
            unset($profile['email'], $profile['phone']);
        }

        $this->render('recruiter/candidates/show', [
            'profile'     => $profile,
            'contactShown'=> $applied,
            'isSaved'     => in_array($id, array_map('intval', array_column((new SavedItem())->savedCandidates($this->userId()), 'id')), true),
        ], $profile['full_name']);
    }

    // POST: lưu / bỏ lưu ứng viên
    public function toggleSave()
    {
        $candidateId = $this->intInput('candidate_id');
        $candidate   = (new User())->findWithRole($candidateId);
        if (!$candidate || $candidate['role_code'] !== 'candidate') {
            $this->notFound('Ứng viên không tồn tại.');
        }
        $saved = (new SavedItem())->toggleCandidate($this->userId(), $candidateId, $this->input('note') ?: null);

        if ($this->input('ajax')) {
            $this->json(['saved' => $saved]);
        }
        flash('success', $saved ? 'Đã lưu ứng viên.' : 'Đã bỏ lưu ứng viên.');
        $this->back('recruiter/candidates/saved');
    }

    public function saved()
    {
        $this->render('recruiter/candidates/saved', [
            'candidates' => (new SavedItem())->savedCandidates($this->userId()),
        ], 'Ứng viên đã lưu');
    }

    // POST: sửa ghi chú
    public function updateNote()
    {
        (new SavedItem())->updateCandidateNote($this->userId(), $this->intInput('candidate_id'), $this->input('note') ?: null);
        flash('success', 'Đã lưu ghi chú.');
        $this->redirect('recruiter/candidates/saved');
    }
}
