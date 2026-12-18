<?php

use App\Http\Controllers\Admin\AnnouncementController as AdminAnnouncementController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\ComplaintController as AdminComplaintController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\SettingsController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ComplaintController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\MediaController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\Officer\TaskController;
use App\Http\Controllers\PasswordResetController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', [LandingController::class, 'index'])->name('home');
Route::get('/pengumuman', [LandingController::class, 'announcements'])->name('announcements.index');
Route::get('/pengumuman/{announcement}', [LandingController::class, 'announcement'])->name('announcements.show');

Route::get('/masuk', [AuthController::class, 'showLogin'])->name('login');
Route::post('/masuk', [AuthController::class, 'login'])->middleware('throttle:6,1')->name('login.store');
Route::get('/daftar', [AuthController::class, 'showRegistration'])->name('register');
Route::post('/daftar', [AuthController::class, 'register'])->middleware('throttle:6,1')->name('register.store');
Route::get('/lupa-kata-sandi', [PasswordResetController::class, 'create'])->name('password.request');
Route::post('/lupa-kata-sandi', [PasswordResetController::class, 'sendLink'])->middleware('throttle:5,1')->name('password.email');
Route::get('/reset-kata-sandi/{user}/{token}', [PasswordResetController::class, 'edit'])->middleware('signed')->name('password.reset');
Route::post('/reset-kata-sandi/{user}/{token}', [PasswordResetController::class, 'update'])->middleware('signed')->name('password.update');

Route::middleware('auth')->group(function (): void {
    Route::post('/keluar', [AuthController::class, 'logout'])->name('logout');
    Route::get('/profil', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profil', [ProfileController::class, 'update'])->name('profile.update');
    Route::get('/notifikasi', [NotificationController::class, 'index'])->name('notifications.index');
    Route::patch('/notifikasi/baca-semua', [NotificationController::class, 'markAllRead'])->name('notifications.read-all');
    Route::patch('/notifikasi/{notification}/baca', [NotificationController::class, 'markRead'])->name('notifications.read');
    Route::middleware('role:admin,masyarakat,petugas')->group(function (): void {
        Route::get('/bukti-pengaduan/{image}', [MediaController::class, 'complaintImage'])->name('media.complaint-image');
        Route::get('/dokumentasi-pekerjaan/{document}', [MediaController::class, 'workDocument'])->name('media.work-document');
    });
});

Route::get('/gambar-pengumuman/{announcement}', [MediaController::class, 'announcementImage'])->name('media.announcement-image');

Route::middleware(['auth', 'role:masyarakat'])->prefix('masyarakat')->name('resident.')->group(function (): void {
    Route::get('/dashboard', [DashboardController::class, 'resident'])->name('dashboard');
    Route::get('/pengaduan', [ComplaintController::class, 'index'])->name('complaints.index');
    Route::get('/pengaduan/buat', [ComplaintController::class, 'create'])->name('complaints.create');
    Route::post('/pengaduan', [ComplaintController::class, 'store'])->name('complaints.store');
    Route::get('/pengaduan/{complaint}', [ComplaintController::class, 'show'])->name('complaints.show');
    Route::post('/pengaduan/{complaint}/komentar', [ComplaintController::class, 'comment'])->name('complaints.comment');
    Route::put('/pengaduan/{complaint}/penilaian', [ComplaintController::class, 'rate'])->name('complaints.rate');
    Route::patch('/pengaduan/{complaint}/batal', [ComplaintController::class, 'cancel'])->name('complaints.cancel');
});

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function (): void {
    Route::get('/dashboard', [DashboardController::class, 'admin'])->name('dashboard');
    Route::get('/pengaduan', [AdminComplaintController::class, 'index'])->name('complaints.index');
    Route::get('/pengaduan/{complaint}', [AdminComplaintController::class, 'show'])->name('complaints.show');
    Route::patch('/pengaduan/{complaint}/verifikasi', [AdminComplaintController::class, 'verify'])->name('complaints.verify');
    Route::patch('/pengaduan/{complaint}/tolak', [AdminComplaintController::class, 'reject'])->name('complaints.reject');
    Route::patch('/pengaduan/{complaint}/prioritas', [AdminComplaintController::class, 'updatePriority'])->name('complaints.priority');
    Route::post('/pengaduan/{complaint}/penugasan', [AdminComplaintController::class, 'assign'])->name('complaints.assign');
    Route::patch('/pengaduan/{complaint}/validasi-selesai', [AdminComplaintController::class, 'validateCompletion'])->name('complaints.validate-completion');

    Route::get('/kategori', [CategoryController::class, 'index'])->name('categories.index');
    Route::post('/kategori', [CategoryController::class, 'store'])->name('categories.store');
    Route::put('/kategori/{category}', [CategoryController::class, 'update'])->name('categories.update');
    Route::delete('/kategori/{category}', [CategoryController::class, 'destroy'])->name('categories.destroy');

    Route::get('/pengumuman', [AdminAnnouncementController::class, 'index'])->name('announcements.index');
    Route::get('/pengumuman/buat', [AdminAnnouncementController::class, 'create'])->name('announcements.create');
    Route::post('/pengumuman', [AdminAnnouncementController::class, 'store'])->name('announcements.store');
    Route::get('/pengumuman/{announcement}/ubah', [AdminAnnouncementController::class, 'edit'])->name('announcements.edit');
    Route::put('/pengumuman/{announcement}', [AdminAnnouncementController::class, 'update'])->name('announcements.update');
    Route::delete('/pengumuman/{announcement}', [AdminAnnouncementController::class, 'destroy'])->name('announcements.destroy');

    Route::get('/pengguna', [UserController::class, 'index'])->name('users.index');
    Route::get('/pengguna/buat', [UserController::class, 'create'])->name('users.create');
    Route::post('/pengguna', [UserController::class, 'store'])->name('users.store');
    Route::get('/pengguna/{user}/ubah', [UserController::class, 'edit'])->name('users.edit');
    Route::put('/pengguna/{user}', [UserController::class, 'update'])->name('users.update');
    Route::delete('/pengguna/{user}', [UserController::class, 'destroy'])->name('users.destroy');

    Route::get('/laporan', [ReportController::class, 'index'])->name('reports.index');
    Route::get('/pengaturan-desa', [SettingsController::class, 'edit'])->name('settings.edit');
    Route::put('/pengaturan-desa', [SettingsController::class, 'update'])->name('settings.update');
});

Route::middleware(['auth', 'role:petugas'])->prefix('petugas')->name('officer.')->group(function (): void {
    Route::get('/dashboard', [DashboardController::class, 'officer'])->name('dashboard');
    Route::get('/tugas', [TaskController::class, 'index'])->name('tasks.index');
    Route::get('/tugas/{assignment}', [TaskController::class, 'show'])->name('tasks.show');
    Route::patch('/tugas/{assignment}/progres', [TaskController::class, 'updateProgress'])->name('tasks.progress');
    Route::post('/tugas/{assignment}/dokumentasi', [TaskController::class, 'storeDocument'])->name('tasks.documents.store');
});
