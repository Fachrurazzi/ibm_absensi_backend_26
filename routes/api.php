<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CompanyController;
use App\Http\Controllers\Api\AttendanceController;
use App\Http\Controllers\Api\LeaveController;
use App\Http\Controllers\Api\NoteController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

// Rute Publik (Bisa diakses tanpa token)
Route::post('/login', [AuthController::class, 'login']);

// Rute Terproteksi (Wajib menyertakan Bearer Token Sanctum)
Route::middleware('auth:sanctum')->group(function () {

    // Mengambil profil pengguna yang sedang aktif login
    Route::get('/user', function (Request $request) {
        return $request->user();
    });

    // Pembaruan Profil & Pendaftaran Vektor Wajah (Face Enrollment)
    Route::post('/update-profile', [AuthController::class, 'updateProfile']);

    // Proses Keluar Sistem (Logout)
    Route::post('/logout', [AuthController::class, 'logout']);

    // Mengambil data spesifik Cabang Perusahaan pengguna (Dinamis Multi-Company)
    Route::get('/company', [CompanyController::class, 'show']);

    // Manajemen Absensi Pegawai (Mengunci company_id otomatis)
    Route::post('/attendance/checkin', [AttendanceController::class, 'checkIn']);
    Route::post('/attendance/checkout', [AttendanceController::class, 'checkOut']);
    Route::get('/attendance/is-checked-in', [AttendanceController::class, 'isCheckedIn']);

    // Pengajuan Izin / Cuti Karyawan
    Route::post('/leave', [LeaveController::class, 'store']);

    // Manajemen Catatan Pribadi Karyawan (Notes)
    Route::get('/notes', [NoteController::class, 'index']);
    Route::post('/notes', [NoteController::class, 'store']);
});
