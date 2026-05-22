<?php

use Illuminate\Support\Facades\Route;

Route::get('/student', function () {
    return view('student', [
        'name' => 'Juan Dela Cruz',
        'course' => 'BS Information Technology',
        'subjects' => [
            'Programming (Java)',
            'Database Management',
            'Networking Fundamentals',
            'Web Development',
            'Mobile App Development'
        ],
        'isEnrolled' => true
    ]);
});

// Not enrolled version for testing
Route::get('/student-not-enrolled', function () {
    return view('student', [
        'name' => 'Maria Santos',
        'course' => 'BS Computer Science',
        'subjects' => [],
        'isEnrolled' => false
    ]);
});