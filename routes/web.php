<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Karyawan\ExportController;
use App\Http\Controllers\Admin\ExportController as AdminExportController;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\EmployeeController;
use App\Http\Controllers\Admin\LeaveController;
use App\Http\Controllers\Atasan\DashboardController as AtasanDashboardController;
use App\Http\Controllers\Atasan\LeaveController as AtasanLeaveController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\KaryawanController;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->name('login.attempt');
});

Route::post('/logout', [LoginController::class, 'logout'])->middleware('auth')->name('logout');

Route::get('/dashboard', function () {
    $user = Auth::user();
    if (!$user) {
        return redirect()->route('login');
    }
    if ($user->role === 'admin') {
        return redirect()->route('admin.dashboard');
    }
    if ($user->role === 'atasan') {
        return redirect()->route('atasan.dashboard');
    }
    return view('dashboard.karyawan');
})->middleware('auth')->name('dashboard');

// Dashboard export endpoints
Route::middleware('auth')->group(function(){
    Route::get('/dashboard/export/pdf', [ExportController::class, 'exportPdf'])->name('dashboard.export.pdf');
    Route::get('/dashboard/export/excel', [ExportController::class, 'exportExcel'])->name('dashboard.export.excel');
});

// Profile routes
Route::middleware('auth')->group(function () {
    Route::post('/profile', [ProfileController::class, 'updateProfile'])->name('profile.update');
    Route::post('/password', [ProfileController::class, 'updatePassword'])->name('password.update');
});

// Admin routes
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('employees', EmployeeController::class)->only(['index','create','store','show','edit','update','destroy']);
    Route::get('leaves', [LeaveController::class, 'index'])->name('leaves.index');
    Route::get('leaves/{leave}', [LeaveController::class, 'show'])->name('leaves.show');
    Route::get('approvals', [LeaveController::class, 'approvals'])->name('leaves.approvals');
    Route::post('leaves/{leave}/approve', [LeaveController::class, 'approve'])->name('leaves.approve');
    Route::post('leaves/{leave}/reject', [LeaveController::class, 'reject'])->name('leaves.reject');
    
    // Admin export routes
    Route::get('/export/excel', [AdminExportController::class, 'exportExcel'])->name('export.excel');
    Route::get('/export/pdf', [AdminExportController::class, 'exportPdf'])->name('export.pdf');
});

// Atasan routes
Route::middleware(['auth', 'atasan'])->prefix('atasan')->name('atasan.')->group(function () {
    Route::get('/dashboard', [AtasanDashboardController::class, 'index'])->name('dashboard');
    Route::get('leaves', [AtasanLeaveController::class, 'index'])->name('leaves.index');
    Route::get('leaves/form', [AtasanLeaveController::class, 'form'])->name('leaves.form');
    Route::post('leaves', [AtasanLeaveController::class, 'store'])->name('leaves.store');
    Route::get('leaves/history', [AtasanLeaveController::class, 'history'])->name('leaves.history');
    Route::get('leaves/{leave}', [AtasanLeaveController::class, 'show'])->name('leaves.show');
    Route::get('approvals', [AtasanLeaveController::class, 'approvals'])->name('leaves.approvals');
    Route::post('leaves/{leave}/approve', [AtasanLeaveController::class, 'approve'])->name('leaves.approve');
    Route::post('leaves/{leave}/reject', [AtasanLeaveController::class, 'reject'])->name('leaves.reject');
});

// Karyawan routes (auth only)
Route::middleware('auth')->name('karyawan.')->group(function(){
    Route::get('/leave', [KaryawanController::class, 'form'])->name('leave.form');
    Route::post('/leave', [KaryawanController::class, 'store'])->name('leave.store');
    Route::get('/history', [KaryawanController::class, 'history'])->name('history');
    Route::get('/employees', [KaryawanController::class, 'employees'])->name('employees');
});
