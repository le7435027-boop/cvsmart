<?php

// Quản trị viên
return [
    'admin/dashboard'          => route(AdminDashboardController::class, 'index', 'admin'),

    // Người dùng
    'admin/users'              => route(AdminUserController::class, 'index', 'admin'),
    'admin/users/show'         => route(AdminUserController::class, 'show', 'admin'),
    'admin/users/status'       => route(AdminUserController::class, 'setStatus', 'admin', 'POST'),
    'admin/users/approve'      => route(AdminUserController::class, 'approveRecruiter', 'admin', 'POST'),
    'admin/users/password'     => route(AdminUserController::class, 'resetPassword', 'admin', 'POST'),

    // Mẫu CV
    'admin/templates'          => route(AdminTemplateController::class, 'index', 'admin'),
    'admin/templates/create'   => route(AdminTemplateController::class, 'create', 'admin'),
    'admin/templates/store'    => route(AdminTemplateController::class, 'store', 'admin', 'POST'),
    'admin/templates/edit'     => route(AdminTemplateController::class, 'edit', 'admin'),
    'admin/templates/update'   => route(AdminTemplateController::class, 'update', 'admin', 'POST'),
    'admin/templates/toggle'   => route(AdminTemplateController::class, 'toggleStatus', 'admin', 'POST'),
    'admin/templates/delete'   => route(AdminTemplateController::class, 'delete', 'admin', 'POST'),

    // Gói dịch vụ
    'admin/plans'              => route(AdminPlanController::class, 'index', 'admin'),
    'admin/plans/create'       => route(AdminPlanController::class, 'create', 'admin'),
    'admin/plans/store'        => route(AdminPlanController::class, 'store', 'admin', 'POST'),
    'admin/plans/edit'         => route(AdminPlanController::class, 'edit', 'admin'),
    'admin/plans/update'       => route(AdminPlanController::class, 'update', 'admin', 'POST'),
    'admin/plans/delete'       => route(AdminPlanController::class, 'delete', 'admin', 'POST'),

    // Mã giảm giá
    'admin/vouchers'           => route(AdminVoucherController::class, 'index', 'admin'),
    'admin/vouchers/create'    => route(AdminVoucherController::class, 'create', 'admin'),
    'admin/vouchers/store'     => route(AdminVoucherController::class, 'store', 'admin', 'POST'),
    'admin/vouchers/edit'      => route(AdminVoucherController::class, 'edit', 'admin'),
    'admin/vouchers/update'    => route(AdminVoucherController::class, 'update', 'admin', 'POST'),
    'admin/vouchers/delete'    => route(AdminVoucherController::class, 'delete', 'admin', 'POST'),

    // Hoá đơn
    'admin/invoices'           => route(AdminInvoiceController::class, 'index', 'admin'),
    'admin/invoices/show'      => route(AdminInvoiceController::class, 'show', 'admin'),
    'admin/invoices/confirm'   => route(AdminInvoiceController::class, 'confirm', 'admin', 'POST'),
    'admin/invoices/fail'      => route(AdminInvoiceController::class, 'fail', 'admin', 'POST'),
    'admin/invoices/refund'    => route(AdminInvoiceController::class, 'refund', 'admin', 'POST'),

    // Tin tuyển dụng
    'admin/jobs'               => route(AdminJobController::class, 'index', 'admin'),
    'admin/jobs/status'        => route(AdminJobController::class, 'setStatus', 'admin', 'POST'),

    // Danh mục
    'admin/skills'             => route(AdminCatalogController::class, 'skills', 'admin'),
    'admin/skills/save'        => route(AdminCatalogController::class, 'saveSkill', 'admin', 'POST'),
    'admin/skills/delete'      => route(AdminCatalogController::class, 'deleteSkill', 'admin', 'POST'),
    'admin/industries'         => route(AdminCatalogController::class, 'industries', 'admin'),
    'admin/industries/save'    => route(AdminCatalogController::class, 'saveIndustry', 'admin', 'POST'),
    'admin/industries/delete'  => route(AdminCatalogController::class, 'deleteIndustry', 'admin', 'POST'),
];
