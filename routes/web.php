<?php

use Illuminate\Support\Facades\{Auth, Route};
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PelaporController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\ManagementUserController;
use App\Http\Controllers\AiAssistantController;
use App\Http\Controllers\AbsensiController;
use App\Http\Controllers\ActivityLogController;
use App\Http\Controllers\PayrollController;

Route::get('/', function () {
    if (Auth::check()) {
        if (!session('role_selected')) {
            return redirect()->route('role.select');
        }

        return redirect()->route(Auth::user()->isPelapor() ? 'pelapor.index' : 'dashboard');
    }

    return redirect()->route('login');
});

Route::get('/presensi',        [AbsensiController::class, 'showPresensiPublik'])->name('presensi.publik');
Route::get('/presensi/lookup', [AbsensiController::class, 'lookupPegawaiPublik'])->name('presensi.publik.lookup');
Route::post('/presensi',       [AbsensiController::class, 'submitPresensiPublik'])->name('presensi.publik.submit');

Route::get('/monitor-aktivitas',                [ActivityLogController::class, 'publicMonitor'])->name('activity.publik');
Route::post('/monitor-aktivitas/logout/{user}', [ActivityLogController::class, 'publicForceLogout'])->name('activity.publik.logout');
Route::post('/monitor-aktivitas/logout-all',    [ActivityLogController::class, 'publicForceLogoutAll'])->name('activity.publik.logoutAll');

Route::middleware('guest')->group(function () {
    Route::get('/login',                   [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login',                  [AuthController::class, 'login'])->name('login.post');
    // Pendaftaran mandiri sementara dinonaktifkan (akun didaftarkan oleh Admin).
    // Hapus komentar 2 baris di bawah ini dan hapus Route::match jika ingin mengaktifkan kembali fitur Daftar Akun.
    // Route::get('/register',             [AuthController::class, 'showRegister'])->name('register');
    // Route::post('/register',            [AuthController::class, 'register'])->name('register.post');
    Route::match(['get', 'post'], '/register', fn () => redirect()->route('login')->with('info', 'Pendaftaran akun dilakukan oleh Admin SIMONTU.'))->name('register');
    Route::get('/verify-otp',              [AuthController::class, 'showVerifyOtp'])->name('otp.form');
    Route::post('/verify-otp',             [AuthController::class, 'verifyOtp'])->name('otp.verify');
    Route::post('/verify-otp/resend',      [AuthController::class, 'resendOtp'])->name('otp.resend');
    Route::get('/forgot-password',         [AuthController::class, 'showForgot'])->name('password.request');
    Route::post('/forgot-password/otp',    [AuthController::class, 'sendForgotOtp'])->name('password.otp.send');
    Route::post('/forgot-password/resend', [AuthController::class, 'resendForgotOtp'])->name('password.otp.resend');
    Route::post('/forgot-password/cancel', [AuthController::class, 'cancelForgotOtp'])->name('password.otp.cancel');
    Route::post('/forgot-password',        [AuthController::class, 'resetPassword'])->name('password.reset.post');
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

Route::middleware(['auth', 'single.session'])->group(function () {
    Route::get('/session/check',    [AuthController::class, 'checkSession'])->name('session.check');
    Route::get('/pilih-role',       [AuthController::class, 'showSelectRole'])->name('role.select');
    Route::post('/pilih-role',      [AuthController::class, 'enterRole'])->name('role.enter');

    Route::get('/profile',          [DashboardController::class, 'profile'])->name('profile.index');
    Route::put('/profile',          [DashboardController::class, 'updateProfile'])->name('profile.update');
    Route::post('/profile/photo',   [DashboardController::class, 'updatePhoto'])->name('profile.photo.update');
    Route::delete('/profile/photo', [DashboardController::class, 'deletePhoto'])->name('profile.photo.delete');
    Route::put('/profile/password', [DashboardController::class, 'updatePassword'])->name('profile.password');

    Route::patch('/notifications/{task}/toggle-read', [TaskController::class, 'toggleNotificationRead'])->name('notifications.toggle');
    Route::post('/notifications/mark-all-read',       [TaskController::class, 'markAllNotificationsRead'])->name('notifications.readAll');

    Route::post('/ai-assistant', [AiAssistantController::class, 'chat'])->name('ai.chat');

    Route::prefix('pelapor')->name('pelapor.')->group(function () {
        Route::get('/',              [PelaporController::class, 'index'])->name('index');
        Route::post('/',             [PelaporController::class, 'store'])->name('store');
        Route::post('/{task}/foto',  [PelaporController::class, 'updateFoto'])->name('foto.update');
    });

    Route::middleware('role:Admin,Kepala,Staff')->group(function () {
        Route::get('/dashboard',              [DashboardController::class, 'index'])->name('dashboard');
        Route::get('/monitoring',             [DashboardController::class, 'monitoring'])->name('monitoring.index');
        Route::get('/monitoring/cetak-pdf',   [DashboardController::class, 'cetakMonitoringPdf'])->name('monitoring.cetak');
        Route::get('/tasks',                  [TaskController::class, 'index'])->name('tasks.index');
        Route::post('/tasks',                 [TaskController::class, 'store'])->name('tasks.store');
        Route::patch('/tasks/{task}/progres', [TaskController::class, 'updateProgress'])->name('tasks.progress');
        Route::get('/tasks/export-csv',       [TaskController::class, 'exportCsv'])->name('tasks.export');

        Route::get('/absensi',                [AbsensiController::class, 'index'])->name('absensi.index');
        Route::post('/absensi/check-in',      [AbsensiController::class, 'checkIn'])->name('absensi.checkin');
        Route::post('/absensi/check-out',     [AbsensiController::class, 'checkOut'])->name('absensi.checkout');
        Route::post('/absensi/izin',          [AbsensiController::class, 'submitIzin'])->name('absensi.izin');
        Route::get('/absensi/export-csv',     [AbsensiController::class, 'exportCsv'])->name('absensi.export');
        Route::get('/absensi/export-pdf',     [AbsensiController::class, 'exportPdf'])->name('absensi.export.pdf');

        Route::get('/payroll',                [PayrollController::class, 'index'])->name('payroll.index');
        Route::get('/payroll/{payroll}/slip', [PayrollController::class, 'slip'])->name('payroll.slip');

        Route::middleware('role:Admin')->group(function () {
        Route::get('/riwayat-aktivitas', [ActivityLogController::class, 'index'])->name('activity.index');
            Route::put('/absensi/settings',            [AbsensiController::class, 'updateSettings'])->name('absensi.settings.update');
            Route::post('/absensi/holidays',           [AbsensiController::class, 'storeHoliday'])->name('absensi.holidays.store');
            Route::put('/absensi/holidays/{holiday}',    [AbsensiController::class, 'updateHoliday'])->name('absensi.holidays.update');
            Route::delete('/absensi/holidays/{holiday}', [AbsensiController::class, 'destroyHoliday'])->name('absensi.holidays.destroy');
            Route::put('/absensi/{absensi}',           [AbsensiController::class, 'adjust'])->name('absensi.adjust');

            Route::put('/payroll/template/{user}',     [PayrollController::class, 'saveTemplate'])->name('payroll.template.save');
            Route::post('/payroll/generate',           [PayrollController::class, 'generate'])->name('payroll.generate');
            Route::post('/payroll/finalize-all',       [PayrollController::class, 'finalizeAll'])->name('payroll.finalizeAll');
            Route::put('/payroll/{payroll}',           [PayrollController::class, 'update'])->name('payroll.update');
            Route::delete('/payroll/{payroll}',        [PayrollController::class, 'destroy'])->name('payroll.destroy');
        });
    });

    Route::middleware('role:Admin,Kepala')->group(function () {
        Route::patch('/tasks/{task}/assign', [TaskController::class, 'assign'])->name('tasks.assign');
        Route::put('/tasks/{task}',          [TaskController::class, 'update'])->name('tasks.update');
        Route::delete('/tasks/{task}',       [TaskController::class, 'destroy'])->name('tasks.destroy');
    });

    Route::middleware('role:Admin')->prefix('management')->name('mgmt.')->group(function () {
        Route::get('/users',                    [ManagementUserController::class, 'users'])->name('users');
        Route::post('/users',                   [ManagementUserController::class, 'storeUser'])->name('users.store');
        Route::put('/users/{user}',             [ManagementUserController::class, 'updateUser'])->name('users.update');
        Route::delete('/users/{user}',          [ManagementUserController::class, 'destroyUser'])->name('users.destroy');
        Route::put('/karyawan/{karyawan}',      [ManagementUserController::class, 'updateKaryawan'])->name('karyawan.update');

        Route::get('/roles',                    [ManagementUserController::class, 'roles'])->name('roles');
        Route::post('/roles',                   [ManagementUserController::class, 'storeRole'])->name('roles.store');
        Route::delete('/roles/{role}',          [ManagementUserController::class, 'destroyRole'])->name('roles.destroy');
        Route::post('/role-users',              [ManagementUserController::class, 'assignRoleUser'])->name('role-users.assign');
        Route::put('/role-users/{roleUser}',    [ManagementUserController::class, 'updateRoleUser'])->name('role-users.update');
        Route::delete('/role-users/{roleUser}', [ManagementUserController::class, 'destroyRoleUser'])->name('role-users.destroy');

        Route::get('/satker',                   [ManagementUserController::class, 'satkers'])->name('satker');
        Route::post('/satker',                  [ManagementUserController::class, 'storeSatker'])->name('satker.store');
        Route::put('/satker/{satker}',          [ManagementUserController::class, 'updateSatker'])->name('satker.update');
        Route::delete('/satker/{satker}',       [ManagementUserController::class, 'destroySatker'])->name('satker.destroy');

        Route::get('/referensi',                [ManagementUserController::class, 'referensi'])->name('referensi');
        Route::post('/referensi',               [ManagementUserController::class, 'storeReferensi'])->name('referensi.store');
        Route::put('/referensi/{referensi}',    [ManagementUserController::class, 'updateReferensi'])->name('referensi.update');
        Route::delete('/referensi/{referensi}', [ManagementUserController::class, 'destroyReferensi'])->name('referensi.destroy');
    });
});