<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/


Route::get('/', function () {
    return view('welcome');
});
use App\Http\Controllers\LaundryController;

Route::get('/laundry', [LaundryController::class, 'index']);          // Tampilan Utama
Route::post('/laundry/tambah', [LaundryController::class, 'store']);   // Proses Simpan
Route::post('/laundry/{id}/update', [LaundryController::class, 'update']); // Proses Edit
Route::get('/laundry/{id}/delete', [LaundryController::class, 'delete']);  // Proses Hapus



