<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\DashboardController;

Route::get('/', function () {
    return view('welcome');
})->name('welcome');

// Public announcement check
Route::get('/pengumuman', [App\Http\Controllers\User\AnnouncementController::class, 'index'])->name('announcement.public');
Route::post('/pengumuman/cek', [App\Http\Controllers\User\AnnouncementController::class, 'check'])->name('announcement.check');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', function () {
        if (auth()->user()->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }
        return redirect()->route('user.dashboard');
    })->name('dashboard');
    
    // Notifications
    Route::get('/notifikasi', [App\Http\Controllers\NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifikasi/tandai-semua-dibaca', [App\Http\Controllers\NotificationController::class, 'markAllRead'])->name('notifications.markAllAsRead');
    Route::get('/notifikasi/{id}/baca', [App\Http\Controllers\NotificationController::class, 'markAsRead'])->name('notifications.markAsRead');
});

// Admin Routes
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Registration Management
    Route::get('/pendaftaran', [App\Http\Controllers\Admin\RegistrationController::class, 'index'])->name('registration.index');
    Route::get('/pendaftaran/{id}', [App\Http\Controllers\Admin\RegistrationController::class, 'detail'])->name('registration.detail');
    Route::post('/pendaftaran/{id}/verify', [App\Http\Controllers\Admin\RegistrationController::class, 'verify'])->name('registration.verify');
    Route::put('/pendaftaran/{id}/status', [App\Http\Controllers\Admin\RegistrationController::class, 'updateStatus'])->name('registration.update-status');
    Route::get('/pendaftaran-export', [App\Http\Controllers\Admin\RegistrationController::class, 'export'])->name('registration.export');
    Route::get('/pendaftaran/{id}/export-pdf', [App\Http\Controllers\Admin\RegistrationController::class, 'exportPdf'])->name('registration.export-pdf');
    Route::delete('/pendaftaran/{id}', [App\Http\Controllers\Admin\RegistrationController::class, 'destroy'])->name('registration.destroy');
    
    // File viewer
    Route::get('/file/{path}', [App\Http\Controllers\Admin\FileController::class, 'show'])->name('file.show')->where('path', '.*');
    
    // Announcement Management
    Route::get('/pengumuman', [App\Http\Controllers\Admin\AnnouncementController::class, 'index'])->name('announcement.index');
    Route::get('/pengumuman/create', [App\Http\Controllers\Admin\AnnouncementController::class, 'create'])->name('announcement.create');
    Route::post('/pengumuman', [App\Http\Controllers\Admin\AnnouncementController::class, 'store'])->name('announcement.store');
    Route::post('/pengumuman/import', [App\Http\Controllers\Admin\AnnouncementController::class, 'import'])->name('announcement.import');
    Route::get('/pengumuman/template', [App\Http\Controllers\Admin\AnnouncementController::class, 'downloadTemplate'])->name('announcement.template');
});

// User Routes
Route::middleware(['auth', 'role:user'])->group(function () {
    Route::get('/dashboard', [App\Http\Controllers\User\DashboardController::class, 'index'])->name('user.dashboard');
    Route::get('/profil', [App\Http\Controllers\User\ProfileController::class, 'index'])->name('user.profile');
    
    Route::get('/pendaftaran', [App\Http\Controllers\User\RegistrationController::class, 'index'])->name('user.registration');
    
    Route::get('/kartu-pendaftaran', [App\Http\Controllers\User\RegistrationCardController::class, 'download'])->name('user.registration-card.download');
    Route::get('/kartu-pendaftaran/preview', [App\Http\Controllers\User\RegistrationCardController::class, 'view'])->name('user.registration-card.view');
    
    Route::get('/hasil-seleksi', [App\Http\Controllers\User\AnnouncementController::class, 'index'])->name('user.announcement.index');
    Route::post('/hasil-seleksi/cek', [App\Http\Controllers\User\AnnouncementController::class, 'check'])->name('user.announcement.check');
});

require __DIR__.'/auth.php';
