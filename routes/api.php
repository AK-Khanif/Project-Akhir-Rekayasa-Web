<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\SiswaController;
use App\Http\Controllers\Api\GuruController;
use App\Http\Controllers\Api\KelasController;

/*
|--------------------------------------------------------------------------
| PUBLIC ROUTES (TANPA TOKEN)
|--------------------------------------------------------------------------
*/
Route::get('/test', function () {
    return response()->json([
        'status'  => true,
        'message' => 'API berjalan dengan baik'
    ]);
});

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login',    [AuthController::class, 'login']);

/*
|--------------------------------------------------------------------------
| PROTECTED ROUTES (WAJIB BEARER TOKEN)
|--------------------------------------------------------------------------
*/
Route::middleware('auth:sanctum')->group(function () {

    // Auth
    Route::get('/me',     [AuthController::class, 'me']);
    Route::post('/logout',[AuthController::class, 'logout']);

    // ======================
    // CRUD SISWA
    // ======================
    Route::get('/siswa',          [SiswaController::class, 'index']);
    Route::post('/siswa',         [SiswaController::class, 'store']);
    Route::get('/siswa/{id}',     [SiswaController::class, 'show']);
    Route::put('/siswa/{id}',     [SiswaController::class, 'update']);
    Route::delete('/siswa/{id}',  [SiswaController::class, 'destroy']);

    // ======================
    // CRUD GURU
    // ======================
    Route::get('/guru',          [GuruController::class, 'index']);
    Route::post('/guru',         [GuruController::class, 'store']);
    Route::get('/guru/{id}',     [GuruController::class, 'show']);
    Route::put('/guru/{id}',     [GuruController::class, 'update']);
    Route::delete('/guru/{id}',  [GuruController::class, 'destroy']);

    // ======================
    // CRUD KELAS
    // ======================
    Route::get('/kelas',          [KelasController::class, 'index']);
    Route::post('/kelas',         [KelasController::class, 'store']);
    Route::get('/kelas/{id}',     [KelasController::class, 'show']);
    Route::put('/kelas/{id}',     [KelasController::class, 'update']);
    Route::delete('/kelas/{id}',  [KelasController::class, 'destroy']);

});
