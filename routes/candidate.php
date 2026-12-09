<?php

// Ứng viên
return [
    'candidate/dashboard'          => route(CandidateDashboardController::class, 'index', 'candidate'),

    'candidate/profile'            => route(CandidateProfileController::class, 'edit', 'candidate'),
    'candidate/profile/update'     => route(CandidateProfileController::class, 'update', 'candidate', 'POST'),

    // CV
    'candidate/cvs'                => route(CvController::class, 'index', 'candidate'),
    'candidate/cvs/show'           => route(CvController::class, 'show', 'candidate'),
    'candidate/cvs/create'         => route(CvController::class, 'create', 'candidate'),
    'candidate/cvs/store'          => route(CvController::class, 'store', 'candidate', 'POST'),
    'candidate/cvs/edit'           => route(CvController::class, 'edit', 'candidate'),
    'candidate/cvs/update'         => route(CvController::class, 'update', 'candidate', 'POST'),
    'candidate/cvs/delete'         => route(CvController::class, 'delete', 'candidate', 'POST'),
    'candidate/cvs/primary'        => route(CvController::class, 'setPrimary', 'candidate', 'POST'),

    // Thư xin việc
    'candidate/cover-letters'          => route(CoverLetterController::class, 'index', 'candidate'),
    'candidate/cover-letters/create'   => route(CoverLetterController::class, 'create', 'candidate'),
    'candidate/cover-letters/store'    => route(CoverLetterController::class, 'store', 'candidate', 'POST'),
    'candidate/cover-letters/edit'     => route(CoverLetterController::class, 'edit', 'candidate'),
    'candidate/cover-letters/update'   => route(CoverLetterController::class, 'update', 'candidate', 'POST'),
    'candidate/cover-letters/delete'   => route(CoverLetterController::class, 'delete', 'candidate', 'POST'),

    // Ứng tuyển
    'candidate/applications'           => route(CandidateApplicationController::class, 'index', 'candidate'),
    'candidate/apply'                  => route(CandidateApplicationController::class, 'apply', 'candidate'),
    'candidate/applications/withdraw'  => route(CandidateApplicationController::class, 'withdraw', 'candidate', 'POST'),
    'candidate/saved-jobs'             => route(CandidateApplicationController::class, 'saved', 'candidate'),
];
