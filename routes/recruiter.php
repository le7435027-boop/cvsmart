<?php

// Nhà tuyển dụng
return [
    'recruiter/dashboard'            => route(RecruiterDashboardController::class, 'index', 'recruiter'),

    // Tin tuyển dụng
    'recruiter/jobs'                 => route(RecruiterJobController::class, 'index', 'recruiter'),
    'recruiter/jobs/create'          => route(RecruiterJobController::class, 'create', 'recruiter'),
    'recruiter/jobs/store'           => route(RecruiterJobController::class, 'store', 'recruiter', 'POST'),
    'recruiter/jobs/edit'            => route(RecruiterJobController::class, 'edit', 'recruiter'),
    'recruiter/jobs/update'          => route(RecruiterJobController::class, 'update', 'recruiter', 'POST'),
    'recruiter/jobs/status'          => route(RecruiterJobController::class, 'setStatus', 'recruiter', 'POST'),
    'recruiter/jobs/delete'          => route(RecruiterJobController::class, 'delete', 'recruiter', 'POST'),

    // Pipeline & hồ sơ ứng tuyển
    'recruiter/pipeline'             => route(RecruiterPipelineController::class, 'board', 'recruiter'),
    'recruiter/applications'         => route(RecruiterApplicationController::class, 'index', 'recruiter'),
    'recruiter/applications/show'    => route(RecruiterPipelineController::class, 'show', 'recruiter'),
    'recruiter/applications/move'    => route(RecruiterPipelineController::class, 'move', 'recruiter', 'POST'),
    'recruiter/applications/rate'    => route(RecruiterPipelineController::class, 'rate', 'recruiter', 'POST'),
    'recruiter/applications/offer'   => route(RecruiterPipelineController::class, 'offer', 'recruiter', 'POST'),
    'recruiter/interviews/schedule'  => route(RecruiterPipelineController::class, 'scheduleInterview', 'recruiter', 'POST'),
    'recruiter/interviews/result'    => route(RecruiterPipelineController::class, 'interviewResult', 'recruiter', 'POST'),

    // Kho ứng viên
    'recruiter/candidates'           => route(RecruiterCandidateController::class, 'index', 'recruiter'),
    'recruiter/candidates/show'      => route(RecruiterCandidateController::class, 'show', 'recruiter'),
    'recruiter/candidates/save'      => route(RecruiterCandidateController::class, 'toggleSave', 'recruiter', 'POST'),
    'recruiter/candidates/saved'     => route(RecruiterCandidateController::class, 'saved', 'recruiter'),
    'recruiter/candidates/note'      => route(RecruiterCandidateController::class, 'updateNote', 'recruiter', 'POST'),
];
