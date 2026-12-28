<?php

use App\Http\Controllers\Api\AttendanceController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\DashboardController;
use App\Http\Controllers\Api\GradeController;
use App\Http\Controllers\Api\MasterController;
use App\Http\Controllers\Api\RaporController;
use App\Http\Controllers\Api\SettingController;
use App\Http\Controllers\Api\StudentController;
use App\Http\Controllers\Api\UserController;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;

// Public routes
Route::get('/health', function () {
    $dbConnected = false;
    $driver = DB::connection()->getDriverName();

    try {
        DB::select('SELECT 1');
        $dbConnected = true;
    } catch (\Throwable) {
        $dbConnected = false;
    }

    return response()->json([
        'status' => $dbConnected ? 'ok' : 'degraded',
        'database' => $driver,
        'connected' => $dbConnected,
        'timestamp' => now()->toIso8601String(),
    ]);
});

Route::get('/school-settings', [SettingController::class, 'show']);
Route::post('/auth/login', [AuthController::class, 'login']);

// Protected routes (Sanctum)
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/auth/me', [AuthController::class, 'me']);
    Route::post('/auth/logout', [AuthController::class, 'logout']);

    // Read-only for all authenticated roles
    Route::get('/dashboard/summary', [DashboardController::class, 'summary']);
    Route::get('/academic-years', [MasterController::class, 'academicYears']);
    Route::get('/classrooms', [MasterController::class, 'classrooms']);
    Route::get('/subjects', [MasterController::class, 'subjects']);
    Route::get('/students', [StudentController::class, 'index']);
    Route::get('/students/{student}', [StudentController::class, 'show']);
    Route::get('/grades', [GradeController::class, 'index']);
    Route::get('/attendances', [AttendanceController::class, 'index']);
    Route::get('/rapor/{student}', [RaporController::class, 'show']);

    // Guru, Admin, Super Admin: input nilai & absensi
    Route::middleware('role:superadmin,admin,guru')->group(function () {
        Route::post('/grades', [GradeController::class, 'upsert']);
        Route::post('/grades/bulk', [GradeController::class, 'bulkUpsert']);
        Route::post('/attendances', [AttendanceController::class, 'upsert']);
    });

    // Admin & Super Admin: kelola master data, siswa, pengguna, dan identitas sekolah
    Route::middleware('role:superadmin,admin')->group(function () {
        Route::post('/students', [StudentController::class, 'store']);
        Route::put('/students/{student}', [StudentController::class, 'update']);
        Route::delete('/students/{student}', [StudentController::class, 'destroy']);

        Route::post('/academic-years', [MasterController::class, 'storeAcademicYear']);
        Route::post('/academic-years/{academicYear}/activate', [MasterController::class, 'activateAcademicYear']);

        Route::post('/classrooms', [MasterController::class, 'storeClassroom']);
        Route::put('/classrooms/{classroom}', [MasterController::class, 'updateClassroom']);

        Route::post('/subjects', [MasterController::class, 'storeSubject']);
        Route::put('/subjects/{subject}', [MasterController::class, 'updateSubject']);
        Route::delete('/subjects/{subject}', [MasterController::class, 'destroySubject']);

        Route::put('/school-settings', [SettingController::class, 'update']);

        Route::get('/users', [UserController::class, 'index']);
        Route::post('/users', [UserController::class, 'store']);
        Route::put('/users/{user}', [UserController::class, 'update']);
        Route::delete('/users/{user}', [UserController::class, 'destroy']);
    });
});
