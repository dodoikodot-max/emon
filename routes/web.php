<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AuditAssignmentController;
use App\Http\Controllers\FindingController;
use App\Http\Controllers\FollowUpController;
use App\Http\Controllers\VerificationController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\PasswordController;

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');
Route::middleware(['auth'])->group(function () {
    Route::get('/password/change', [PasswordController::class, 'edit'])->name('password.change');
    Route::put('/password/change', [PasswordController::class, 'update'])->name('password.update');

    Route::get('/', fn () => redirect()->route('dashboard'));
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/{notification}/read', [NotificationController::class, 'read'])->name('notifications.read');
    Route::middleware('role:administrator,auditor')->group(function () {
        Route::resource('assignments', AuditAssignmentController::class);
        Route::resource('findings', FindingController::class);
        Route::get('monitoring', [FollowUpController::class, 'monitoring'])->name('monitoring.index');
        Route::get('verifications', [VerificationController::class, 'index'])->name('verifications.index');
        Route::post('recommendations/{recommendation}/verify', [VerificationController::class, 'store'])->name('verifications.store');
        Route::get('reports', [ReportController::class, 'index'])->name('reports.index');
        Route::get('reports/export/{format}', [ReportController::class, 'export'])->name('reports.export');
    });
    Route::middleware('role:auditee')->group(function () {
        Route::get('unit-findings', [FollowUpController::class, 'unitIndex'])->name('unit-findings.index');
        Route::get('recommendations/{recommendation}/follow-up', [FollowUpController::class, 'create'])->name('follow-ups.create');
        Route::post('recommendations/{recommendation}/follow-up', [FollowUpController::class, 'store'])->name('follow-ups.store');
    });
});
