
<?php

class HomeController
{
    public function index()
    {
        $templates = [];
        $plans = [];
        $latestJobs = [];
        $companies = [];

        require PATH_VIEW . 'client/home.php';
    }
}
