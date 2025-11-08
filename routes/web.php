<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ModulController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MateriController;
use App\Http\Controllers\TugasController;
use App\Http\Controllers\PengumpulanTugasController;
use App\Http\Controllers\JurusanController;
use Illuminate\Support\Facades\Auth;


// Public routes
Route::get('/', function () {
    return view('welcome');
});

// AUTH ROUTES
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', function () {
    Auth::logout();
    request()->session()->invalidate();
    request()->session()->regenerateToken();
    return redirect('/login');
})->name('logout');
// Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Routes protected by auth + role middleware
Route::middleware(['auth'])->group(function () {

    Route::prefix('admin')->name('admin.')->middleware('role:admin')->group(function () {

        Route::get('/dashboard', [AdminController::class, 'index'])->name('dashboard');
        // Dashboard dan Profil
        Route::get('/modul', [AdminController::class, 'modul'])->name('modul');
        Route::get('/profil', [AdminController::class, 'profil'])->name('profil');
        Route::get('/siswa', [AdminController::class, 'siswa'])->name('siswa');
        Route::delete('/siswa/delete/{id}', [AdminController::class, 'delete'])->name('siswa.delete');
        Route::put('/profil/update/admin/{id}', [AdminController::class, 'update'])->name('update');
        Route::post('/ubah-password-admin', [AdminController::class, 'ubahPassword'])->name('ubah.password.admin')->middleware('auth');


        // Penilaian dan Materi
        Route::get('/penilaian', [AdminController::class, 'penilaian'])->name('penilaian');
        Route::get('/materi/{id}', [AdminController::class, 'materi'])->name('materi');
        Route::put('/penilaian/{id}', [PengumpulanTugasController::class, 'update'])->name('penilaian.update');

        // Modul
        Route::post('/modul/store', [ModulController::class, 'store'])->name('modul.store');
        Route::get('/materi/edit/{id}', [ModulController::class, 'edit'])->name('materi.edit');
        Route::put('/materi/update/{id}', [ModulController::class, 'update'])->name('modul.update');
        Route::delete('/materi/modul/{id}', [ModulController::class, 'destroy'])->name('modul.destroy');

        // Materi
        Route::post('/materi/store/{modul}', [MateriController::class, 'store'])->name('materi.store');
        Route::put('/materi/{id}', [MateriController::class, 'update'])->name('materi.materi_update');
        Route::delete('/materi/{id}', [MateriController::class, 'destroy'])->name('materi.destroy');

        // Tugas
        Route::post('/tugas/store/{modul}', [TugasController::class, 'store'])->name('tugas.store');
        Route::put('/tugas/{id}', [TugasController::class, 'update'])->name('tugas.update');
        Route::delete('/tugas/{id}', [TugasController::class, 'destroy'])->name('tugas.destroy');

        Route::get('/materi/{id}', [ModulController::class, 'show'])->name('materi.show_admin');

        // Jurusan
        Route::get('/jurusan', [JurusanController::class, 'index'])->name('jurusan.index');
        Route::post('/jurusan', [JurusanController::class, 'store'])->name('jurusan.store');
        Route::put('/jurusan/{id}', [JurusanController::class, 'update'])->name('jurusan.update');
        Route::delete('/jurusan/{id}', [JurusanController::class, 'destroy'])->name('jurusan.destroy');
    });

    Route::prefix('user')->name('user.')->middleware('role:user')->group(function () {
        Route::get('/dashboard', [UserController::class, 'index'])->name('dashboard');
        Route::get('/profil', [UserController::class, 'profil'])->name('profil');
        Route::get('/modul', [UserController::class, 'modul'])->name('modul');
        Route::get('/nilai', [UserController::class, 'nilai_user'])->name('nilai');
        Route::put('/profil/update/{id}', [UserController::class, 'update'])->name('update');
        Route::get('/pengumpulantugas', [UserController::class, 'pengumpulantugas'])->name('pengumpulantugas');
        Route::get('/materi', [UserController::class, 'materi'])->name('materi');

        Route::get('/materi/modul/{id}', [ModulController::class, 'materi_user'])->name('materi.show');
        Route::get('/materi/detail/{id}', [MateriController::class, 'index'])->name('materi.index');
        Route::get('/open-materi/{id}', [MateriController::class, 'open_materi'])->name('open-materi');
        Route::post('/ubah-password', [UserController::class, 'ubahPassword'])->name('ubah.password')->middleware('auth');


        Route::post('/pengumpulantugas/kirim', [PengumpulanTugasController::class, 'kirim'])->name('pengumpulantugas.kirim');
        Route::get('/pengumpulantugas', [PengumpulanTugasController::class, 'pengumpulantugas'])->name('pengumpulantugas');
    });


    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->name('dashboard');
