<?php

use App\Http\Controllers\Admin\ActivityLogController;
use App\Http\Controllers\Admin\NotificationManagementController;
use App\Http\Controllers\Admin\TicketHistoryController;
use App\Http\Controllers\Admin\TicketTrackingController;
use App\Http\Controllers\Admin\UserManagementController;
use App\Http\Controllers\ApplicationController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Dewan\ApprovalRequestController as DewanApprovalRequestController;
use App\Http\Controllers\Dewan\DashboardController as DewanDashboardController;
use App\Http\Controllers\Dewan\NotificationController as DewanNotificationController;
use App\Http\Controllers\Dewan\TicketHistoryController as DewanTicketHistoryController;
use App\Http\Controllers\Dewan\TicketManagementController as DewanTicketManagementController;
use App\Http\Controllers\ItHead\ApprovalRequestController as ItHeadApprovalRequestController;
use App\Http\Controllers\ItHead\NotificationController as ItHeadNotificationController;
use App\Http\Controllers\ItHead\TicketCreationController as ItHeadTicketCreationController;
use App\Http\Controllers\ItHead\TicketManagementController as ItHeadTicketManagementController;
use App\Http\Controllers\ItHead\TicketMonitoringController as ItHeadTicketMonitoringController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Staff\AccountController as StaffAccountController;
use App\Http\Controllers\Staff\HelpCenterController as StaffHelpCenterController;
use App\Http\Controllers\Staff\NotificationController as StaffNotificationController;
use App\Http\Controllers\Staff\TicketController as StaffTicketController;
use App\Http\Controllers\Staff\TicketHistoryController as StaffTicketHistoryController;
use App\Http\Middleware\EnsureUserCanManageApplications;
use App\Http\Middleware\EnsureUserIsAdmin;
use App\Http\Middleware\EnsureUserIsDewan;
use App\Http\Middleware\EnsureUserIsHeadOfIt;
use App\Http\Middleware\EnsureUserIsStaff;
use Illuminate\Support\Facades\Route;

// Index website (/) langsung menampilkan halaman login untuk pengunjung yang belum masuk,
// dan mengarahkan pengguna yang sudah login ke halaman landing dashboard.
Route::get('/', [AuthenticatedSessionController::class, 'create'])
    ->middleware('guest')
    ->name('home');

Route::post('/', [AuthenticatedSessionController::class, 'store'])
    ->middleware(['guest', 'throttle:10,1'])
    ->name('home.login');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/profile/detail', [ProfileController::class, 'show'])->name('profile.show');
    Route::get('/profile/sessions', [ProfileController::class, 'sessions'])->name('profile.sessions');
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/aplikasi/daftar', [ApplicationController::class, 'list'])->name('applications.list');

    Route::prefix('manajemen-aplikasi')
        ->name('applications.')
        ->middleware(EnsureUserCanManageApplications::class)
        ->group(function () {
            Route::get('/', [ApplicationController::class, 'index'])->name('index');
            Route::post('/', [ApplicationController::class, 'store'])->name('store');
            Route::patch('/{application}', [ApplicationController::class, 'update'])->name('update');
            Route::delete('/{application}', [ApplicationController::class, 'destroy'])->name('destroy');
        });

    Route::prefix('admin')->name('admin.')->middleware(EnsureUserIsAdmin::class)->group(function () {
        Route::get('/tiket-tracking', [TicketTrackingController::class, 'index'])->name('tickets.tracking');
        Route::patch('/tiket-tracking/{ticket}/progress', [TicketTrackingController::class, 'updateProgress'])->name('tickets.progress');
        Route::patch('/tiket-tracking/{ticket}/complete', [TicketTrackingController::class, 'complete'])->name('tickets.complete');
        Route::get('/tiket-tracking/{ticket}', [TicketTrackingController::class, 'show'])->name('tickets.show');

        Route::get('/activity-logs', [ActivityLogController::class, 'index'])->name('activity-logs.index');

        Route::get('/history-ticket', [TicketHistoryController::class, 'index'])->name('tickets.history');
        Route::delete('/history-ticket/{ticket}', [TicketHistoryController::class, 'destroy'])->name('tickets.history.destroy');

        Route::get('/notifikasi', [NotificationManagementController::class, 'index'])->name('notifications.index');
        Route::post('/notifikasi', [NotificationManagementController::class, 'store'])->name('notifications.store');
        Route::delete('/notifikasi/{notification}', [NotificationManagementController::class, 'destroy'])->name('notifications.destroy');

        Route::get('/manajemen-pengguna', [UserManagementController::class, 'index'])->name('users.index');
        Route::post('/manajemen-pengguna', [UserManagementController::class, 'store'])->name('users.store');
        Route::delete('/manajemen-pengguna/{user}', [UserManagementController::class, 'destroy'])->name('users.destroy');
    });

    Route::prefix('staff')->name('staff.')->middleware(EnsureUserIsStaff::class)->group(function () {
        Route::get('/membuat-tiket', [StaffTicketController::class, 'create'])->name('tickets.create');
        Route::post('/membuat-tiket', [StaffTicketController::class, 'store'])->name('tickets.store');
        Route::get('/tiket/{ticket}', [StaffTicketController::class, 'show'])->name('tickets.show');
        Route::patch('/tiket/{ticket}/complete', [StaffTicketController::class, 'complete'])->name('tickets.complete');

        Route::get('/history-ticket', [StaffTicketHistoryController::class, 'index'])->name('tickets.history');
        Route::delete('/history-ticket/{ticket}', [StaffTicketHistoryController::class, 'destroy'])->name('tickets.history.destroy');

        Route::get('/pusat-bantuan', [StaffHelpCenterController::class, 'index'])->name('help-center.index');

        Route::get('/akun', [StaffAccountController::class, 'index'])->name('account.index');

        Route::get('/notifikasi', [StaffNotificationController::class, 'index'])->name('notifications.index');
    });

    Route::prefix('it-head')->name('it-head.')->middleware(EnsureUserIsHeadOfIt::class)->group(function () {
        Route::get('/manajemen-tiket', [ItHeadTicketManagementController::class, 'index'])->name('tickets.index');
        Route::patch('/manajemen-tiket/{ticket}/approve', [ItHeadTicketManagementController::class, 'approve'])->name('tickets.approve');
        Route::patch('/manajemen-tiket/{ticket}/reject', [ItHeadTicketManagementController::class, 'reject'])->name('tickets.reject');
        Route::get('/manajemen-tiket/{ticket}/rejected', [ItHeadTicketManagementController::class, 'showRejected'])->name('tickets.rejected');

        Route::get('/monitoring-tiket', [ItHeadTicketMonitoringController::class, 'index'])->name('monitoring.index');
        Route::get('/monitoring-tiket/{ticket}', [ItHeadTicketMonitoringController::class, 'show'])->name('monitoring.show');

        Route::get('/persetujuan-permintaan', [ItHeadApprovalRequestController::class, 'index'])->name('approvals.index');
        Route::patch('/persetujuan-permintaan/{ticket}/approve', [ItHeadApprovalRequestController::class, 'approve'])->name('approvals.approve');
        Route::patch('/persetujuan-permintaan/{ticket}/reject', [ItHeadApprovalRequestController::class, 'reject'])->name('approvals.reject');

        Route::get('/pembuatan-tiket', [ItHeadTicketCreationController::class, 'create'])->name('tickets.create');
        Route::post('/pembuatan-tiket', [ItHeadTicketCreationController::class, 'store'])->name('tickets.store');
        Route::patch('/pembuatan-tiket/{ticket}/complete', [ItHeadTicketCreationController::class, 'complete'])->name('tickets.complete');

        Route::get('/notifikasi', [ItHeadNotificationController::class, 'index'])->name('notifications.index');
        Route::get('/notifikasi/{notification}', [ItHeadNotificationController::class, 'show'])->name('notifications.show');
        Route::delete('/notifikasi/{notification}', [ItHeadNotificationController::class, 'destroy'])->name('notifications.destroy');
    });

    Route::prefix('dewan')->name('dewan.')->middleware(EnsureUserIsDewan::class)->group(function () {
        Route::get('/dashboard', [DewanDashboardController::class, 'index'])->name('dashboard');

        Route::get('/manajemen-tiket', [DewanTicketManagementController::class, 'index'])->name('tickets.index');
        Route::get('/manajemen-tiket/{ticket}', [DewanTicketManagementController::class, 'show'])->name('tickets.show');
        Route::get('/manajemen-tiket/{ticket}/rejected', [DewanTicketManagementController::class, 'showRejected'])->name('tickets.rejected');

        Route::get('/persetujuan-permintaan', [DewanApprovalRequestController::class, 'index'])->name('approvals.index');
        Route::patch('/persetujuan-permintaan/{ticket}/approve', [DewanApprovalRequestController::class, 'approve'])->name('approvals.approve');
        Route::patch('/persetujuan-permintaan/{ticket}/reject', [DewanApprovalRequestController::class, 'reject'])->name('approvals.reject');

        Route::get('/history-tiket', [DewanTicketHistoryController::class, 'index'])->name('history.index');
        Route::get('/history-tiket/{ticket}', [DewanTicketHistoryController::class, 'show'])->name('history.show');

        Route::get('/notifikasi', [DewanNotificationController::class, 'index'])->name('notifications.index');
        Route::get('/notifikasi/{notification}', [DewanNotificationController::class, 'show'])->name('notifications.show');
        Route::delete('/notifikasi/{notification}', [DewanNotificationController::class, 'destroy'])->name('notifications.destroy');
    });
});

require __DIR__.'/auth.php';
