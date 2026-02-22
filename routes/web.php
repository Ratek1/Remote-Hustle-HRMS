<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HRDashboardController;
use App\Http\Controllers\EmployeeDashboardController;

// Home route
Route::get('/', function () {
    return view('welcome');
});

Route::get('/hr/login', [HRDashboardController::class, 'showLoginForm'])->name('hr.login');
Route::post('/hr/login', [HRDashboardController::class, 'login'])->name('hr.login.post');


Route::middleware(['auth', 'can:access-hr-panel'])->prefix('hr')->group(function () {
    Route::get('/dashboard', [HRDashboardController::class, 'index'])->name('hr.dashboard');
});


// Employee Login
Route::get('/employee/login', [EmployeeDashboardController::class, 'showLoginForm'])->name('employee.login');
Route::post('/employee/login', [EmployeeDashboardController::class, 'login'])->name('employee.login.post');

// Employee Dashboard (after login)
Route::middleware(['auth', 'can:access-employee-panel'])->prefix('employee')->group(function () {
    Route::get('/dashboard', [EmployeeDashboardController::class, 'index'])->name('employee.dashboard');
});