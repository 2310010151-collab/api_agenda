<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
// PENTING: Baris ini wajib ada agar Laravel kenal dengan Controller Anda
use App\Http\Controllers\AgendaController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// Route ini otomatis melayani semua fungsi:
// GET    (Lihat data)   -> index
// POST   (Simpan data)  -> store
// PUT    (Edit data)    -> update
// DELETE (Hapus data)   -> destroy
Route::apiResource('agenda', AgendaController::class);