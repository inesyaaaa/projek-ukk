<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AlumniController;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\AngkatanController;
use App\Http\Controllers\UserController;




 
// Route::get('/', function () {
//   return view('welcome');
// })->name('homepage');

Route::get('/',[AuthController::class, 'index'])->name('home');
Route::get('/login', [AuthController::class, 'showlogin'])->name('showlogin');
Route::post('/login', [AuthController::class, 'login'])->name('login');
Route::get('/admin',[AuthController::class, 'admin'])->name('admin');
Route::get('/dashboard',[AuthController::class, 'dashboard'])->name('dashboard');
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');
Route::get('/user', [AuthController::class, 'user'])->name('user');
Route::get('/data_alumni', [AuthController::class, 'alumni'])->name('data_alumni');

Route::get('/karyawan', [AuthController::class, 'karyawan'])->name('karyawan');
Route::get('/profile', [AuthController::class, 'profile'])->name('profile');
Route::get('/tambahdata', [AuthController::class, 'tambahdata'])->name('tambahdata');
Route::get('/alumni', [AlumniController::class, 'index'])->name('alumni');
Route::post('/alumni', [AlumniController::class, 'store'])->name('alumni');
Route::get('/data_alumni', [AlumniController::class, 'dataAlumni'])->name('data_alumni');
Route::get('/ourprogam', [AuthController::class, 'ourprogam'])->name('ourprogam');
Route::get('/infoloker', [AuthController::class, 'infoloker'])->name('infoloker');




// form edit alumni
Route::get('/alumni/{id}/edit', [AlumniController::class, 'edit'])->name('alumni.edit');

// update data alumni
Route::put('/alumni/{id}', [AlumniController::class, 'update'])->name('alumni.update');

// hapus alumni
Route::delete('/alumni{id}', [AlumniController::class, 'destroy'])->name('alumni.destroy');

// Route::get('/angkatan', [SiswaController::class, 'angkatan'])->name('angkatan.index');
Route::get('/angkatan', [AngkatanController::class, 'index'])->name('angkatan');
Route::get('/angkatan/create', [AngkatanController::class, 'create'])->name('angkatan.create');
Route::post('/angkatan/store', [AngkatanController::class, 'store'])->name('angkatan.store');
Route::get('/angkatan/{id}/edit', [AngkatanController::class, 'edit'])->name('angkatan.edit');
Route::put('/angkatan/{id}/edit', [AngkatanController::class, 'update'])->name('angkatan.update');
Route::delete('/angkatan/{destroy}', [AngkatanController::class, 'destroy'])->name('angkatan.destroy');


Route::resource('users', UserController::class);
Route::resource('status', App\Http\Controllers\StatusAlumniController::class);





