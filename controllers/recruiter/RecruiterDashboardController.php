<?php

class RecruiterDashboardController extends Controller
{
    public function index()
    {
        $uid = $this->userId();
        $this->render('recruiter/dashboard', [
            'company'      => (new Company())->findByRecruiter($uid),
            'stats'        => (new Stats())->recruiter($uid),
            'subscription' => (new Subscription())->activeFor($uid),
            'isVerified'   => auth()['status'] === 'active',
        ], 'Bảng điều khiển tuyển dụng');
    }
}
