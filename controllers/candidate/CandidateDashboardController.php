<?php

class CandidateDashboardController extends Controller
{
    public function index()
    {
        $uid = $this->userId();
        $this->render('candidate/dashboard', [
            'stats'        => (new Stats())->candidate($uid),
            'cvs'          => array_slice((new Cv())->byUser($uid), 0, 3),
            'applications' => array_slice((new Application())->byCandidate($uid), 0, 5),
            'profile'      => (new CandidateProfile())->full($uid),
        ], 'Bảng điều khiển');
    }
}
