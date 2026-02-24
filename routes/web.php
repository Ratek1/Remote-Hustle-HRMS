<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HRDashboardController;
use App\Http\Controllers\EmployeeDashboardController;

// ------------------------------
// Public / Home page
// ------------------------------
Route::livewire('/', 'home-page')->name('home');

// ------------------------------
// HR Authentication & Dashboard
// ------------------------------
Route::get('/hr/login', [HRDashboardController::class, 'showLoginForm'])
    ->name('hr.login');
Route::post('/hr/login', [HRDashboardController::class, 'login'])
    ->name('hr.login.post');

Route::middleware(['auth', 'can:access-hr-panel'])->prefix('hr')->group(function () {
    Route::get('/dashboard', [HRDashboardController::class, 'index'])
        ->name('hr.dashboard');

    // HR modules (optional Livewire pages)
    Route::livewire('/employees', 'hr.employees')->name('hr.employees');
    Route::livewire('/leave', 'hr.leave')->name('hr.leave');
    Route::livewire('/loan', 'hr.loan')->name('hr.loan');
    Route::livewire('/payslip', 'hr.payslip')->name('hr.payslip');
    Route::livewire('/blog', 'hr.blog')->name('hr.blog');
});

// ------------------------------
// Employee Authentication & Dashboard
// ------------------------------
Route::get('/employee/login', [EmployeeDashboardController::class, 'showLoginForm'])
    ->name('employee.login');
Route::post('/employee/login', [EmployeeDashboardController::class, 'login'])
    ->name('employee.login.post');

Route::middleware(['auth', 'can:access-employee-panel'])->prefix('employee')->group(function () {
    Route::get('/dashboard', [EmployeeDashboardController::class, 'index'])
        ->name('employee.dashboard');

    // Employee Pages
    Route::get('/profile', function () {
        return view('profile');
    })->name('profile');

    Route::get('/leave', function () {
        return view('leave');
    })->name('leave');

    Route::get('/loan', function () {
        return view('loan');
    })->name('loan');

    Route::get('/payslip', function () {
        return view('payslip');
    })->name('payslip');

    Route::get('/blog', function () {
        return view('blog');
    })->name('blog');

    Route::get('/blog/{id}', function ($id) {
        return view('blog-details', ['id' => $id]);
    })->name('blog.details');
});

// ------------------------------
// Optional: Catch-all / fallback route
// ------------------------------
Route::fallback(function () {
    return redirect()->route('home');
});