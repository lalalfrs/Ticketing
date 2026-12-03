<?php

use App\Http\Controllers\Admin\ActivityLogController;
use App\Http\Controllers\Admin\NotificationManagementController;
use App\Http\Controllers\Admin\TicketHistoryController;
use App\Http\Controllers\Admin\TicketTrackingController;
use App\Http\Controllers\Admin\UserManagementController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Middleware\EnsureUserIsAdmin;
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
});

require __DIR__.'/auth.php';
