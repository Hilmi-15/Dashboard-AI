<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CameraController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\PeopleController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SettingController;
use Illuminate\Support\Facades\Route;





// =======================================
// AUTH ROUTES
// =======================================

// 🔹 Halaman awal (cek apakah sudah login)
Route::get('/', function () {
    if (auth('admin')->check()) {
        return redirect()->route('dashboard');
    }
    return redirect()->route('login');
});

// 🔹 Menampilkan form login
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');

// 🔹 Proses login
Route::post('/login', [AuthController::class, 'login'])->name('login.process');

// 🔹 Logout
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// =======================================
// PROTEKSI UNTUK ADMIN LOGIN
// =======================================
Route::group([], function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Camera routes
    Route::get('/camera', [CameraController::class, 'index'])->name('camera.index');             // Menampilkan Semua Data Kamera
    Route::get('/camera/create', [CameraController::class, 'create'])->name('camera.create');    // Tambah Kamera
    Route::post('/camera', [CameraController::class, 'store'])->name('camera.store');            // Menyimpan Data Baru
    Route::get('/camera/{id}/edit', [CameraController::class, 'edit'])->name('camera.edit');     // Menampilkan Form Edit Kamera
    Route::put('/camera/{id}', [CameraController::class, 'update'])->name('camera.update');      // Menyimpan Perubahan (Update)
    Route::delete('/camera/{id}', [CameraController::class, 'destroy'])->name('camera.destroy'); // Menghapus Data Kamera
    Route::get('/camera/live', [CameraController::class, 'live'])->name('camera.live');          // Live View

    // People routes
    Route::get('/people', [PeopleController::class, 'index'])->name('people.index');


    // Notifikasi - tampilkan semua
    Route::get('/notifications', function () {
        return view('pages.notifications.index', [
            'notifications' => \App\Models\Notification::latest()->paginate(10)
        ]);
    });

    // Notifikasi - tandai dibaca & arahkan ke halaman people
    Route::get('/notifications/read/{id}', [NotificationController::class, 'read'])
        ->name('notifications.read');
    Route::get('/notifications/mark-all', [NotificationController::class, 'markAllRead'])
        ->name('notifications.markAllRead');
    Route::post('/notifications/read-all', [NotificationController::class, 'markAllReadAjax'])
        ->name('notifications.readAllAjax');

    // export pdf di pepole/orang
    Route::get('/people/export-pdf', [PeopleController::class, 'exportPdf'])->name('people.exportPdf');

    //profile
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile.index');
    Route::post('/profile/update-password', [ProfileController::class, 'updatePassword'])->name('profile.updatePassword');

    // halaman setting
    Route::get('/settings', [SettingController::class, 'index'])->name('settings.index');
    Route::put('/settings', [SettingController::class, 'update'])->name('settings.update');
});
