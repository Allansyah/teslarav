<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EmployeeController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

// Route::get('/penduduk', action: [EmployeeController::class, 'index'])->name('penduduk');
// Route::get('/tambah', action: [EmployeeController::class, 'tambah'])->name('tambah');
// Route::post('/insert', action: [EmployeeController::class, 'insert'])->name('insert');
// Route::get('/tampilkan/{id}', action: [EmployeeController::class, 'tampilkan'])->name('tampilkan');
// Route::post('/newdata/{id}', action: [EmployeeController::class, 'newdata'])->name('newdata');
// Route::get('/hapus/{id}', action: [EmployeeController::class, 'hapus'])->name('hapus');


Route::get('/penduduk', [EmployeeController::class, 'index'])->name('penduduk');
Route::get('/tambah', [EmployeeController::class, 'create'])->name('tambah');
Route::post('/insert', [EmployeeController::class, 'store'])->name('insert');
Route::get('/get-kabupaten/{province_id}', [EmployeeController::class, 'getKabupaten']);
Route::get('/get-kecamatan/{kabupaten_id}', [EmployeeController::class, 'getKecamatan']);

Route::get('/tampilkan/{id}', [EmployeeController::class, 'tampilkan'])->name('tampilkan');
Route::post('/newdata/{id}', [EmployeeController::class, 'newdata'])->name('newdata');
Route::get('/hapus/{id}', [EmployeeController::class, 'hapus'])->name('hapus');
