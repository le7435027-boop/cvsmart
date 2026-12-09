<?php

// Công khai + dùng chung cho mọi vai trò
return [
    '/'                      => route(HomeController::class, 'index'),

    // Tài khoản
    'login'                  => route(AuthController::class, 'login'),
    'register'               => route(AuthController::class, 'register'),
    'logout'                 => route(AuthController::class, 'logout', 'auth', 'POST'),

    // Việc làm & công ty
    'jobs'                   => route(JobController::class, 'index'),
    'jobs/show'              => route(JobController::class, 'show'),
    'jobs/save'              => route(JobController::class, 'toggleSave', 'candidate', 'POST'),
    'companies'              => route(JobController::class, 'companies'),
    'skills/search'          => route(JobController::class, 'skillSearch'),

    // Mẫu CV
    'templates'              => route(TemplateController::class, 'index'),
    // Tương thích URL cũ: ?action=show cũng mở thư viện mẫu CV.
    'show'                   => route(TemplateController::class, 'index'),
    'templates/preview'      => route(TemplateController::class, 'preview'),

    // Bảng giá, thanh toán, hoá đơn
    'pricing'                => route(PricingController::class, 'index'),
    'checkout'               => route(PricingController::class, 'checkout', 'candidate|recruiter'),
    'checkout/voucher'       => route(PricingController::class, 'checkVoucher', 'auth', 'POST'),
    'checkout/pay'           => route(PricingController::class, 'pay', 'candidate|recruiter', 'POST'),
    'checkout/cancel'        => route(PricingController::class, 'cancelPayment', 'candidate|recruiter', 'POST'),
    'billing'                => route(PricingController::class, 'billing', 'candidate|recruiter'),
    'billing/invoice'        => route(PricingController::class, 'invoice', 'candidate|recruiter'),
    'billing/subscription'   => route(PricingController::class, 'manageSubscription', 'candidate|recruiter', 'POST'),

    // Tài khoản cá nhân (ứng viên + nhà tuyển dụng)
    'account'                => route(AccountController::class, 'index', 'candidate|recruiter'),
    'account/update'         => route(AccountController::class, 'update', 'candidate|recruiter', 'POST'),
    'account/password'       => route(AccountController::class, 'changePassword', 'candidate|recruiter', 'POST'),

    // Thông báo
    'notifications'          => route(NotificationController::class, 'index', 'auth'),
    'notifications/count'    => route(NotificationController::class, 'unreadCount', 'auth'),
    'notifications/read'     => route(NotificationController::class, 'markRead', 'auth', 'POST'),
    'notifications/read-all' => route(NotificationController::class, 'markAllRead', 'auth', 'POST'),


    //checkoutSuccess
    'checkoutSuccess' => route(
        PricingController::class,
        'checkoutSuccess',
        'candidate|recruiter'
    ),
];
