<?php

class AdminDashboardController extends Controller
{
    public function index()
    {
        $this->render('admin/dashboard', ['stats' => (new Stats())->admin()], 'Tổng quan hệ thống');
    }
}
