<?php

class HomeController extends Controller
{
    public function index()
    {
        $this->render('client/home', [
            'latestJobs' => (new Job())->latestOpen(6),
            'templates'  => array_slice((new CvTemplate())->published(), 0, 4),
            'plans'      => (new SubscriptionPlan())->active('candidate'),
            'companies'  => array_slice((new Company())->withOpenJobs(), 0, 8),
        ], APP_NAME);
    }
}
