<?php

use App\Http\Controllers\KelasController;
use App\Http\Controllers\AdminController;
use Illuminate\Support\Facades\Route;

Route::get('/lihat_kelas',[KelasController::class, 'index']);
Route::get('/input_kelas',[KelasController::class, 'create']);
Route::post('/simpan_kelas',[KelasController::class, 'store']);
Route::get('/ubah_kelas/{id_kelas}',[KelasController::class, 'edit']);
Route::put('/proses_update_kelas/{id_kelas}',[KelasController::class, 'update']);
Route::delete('/hapus_kelas/{id_kelas}',[KelasController::class, 'destroy']);
Route::get('/',[AdminController::class, 'dashboard']);
Route::get('/login_admin',[AdminController::class, 'loginForm']);
Route::post('/proses_login',[AdminController::class, 'login']);
Route::post('/logout',[AdminController::class, 'logout']);
