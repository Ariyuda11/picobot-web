<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ExerciseHistoryController;
use App\Http\Controllers\MyExerciseHistoryController;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\ProgressMonitoringController;
use App\Http\Controllers\UserController;
use App\Models\User;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Pengaturan hak akses
|--------------------------------------------------------------------------
| Hak akses setiap halaman diatur di file ini melalui middleware:
|   - auth    : wajib login
|   - active  : akun tidak boleh dinonaktifkan
|   - role:.. : hanya role tertentu (boleh lebih dari satu, pisahkan koma)
|
| Contoh bila nanti ada role surveyor yang boleh mencatat latihan:
|   ->middleware('role:admin,surveyor')
*/

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.process');

    // Pendaftaran akun pasien
    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register'])
        ->name('register.process');
});

Route::middleware(['auth', 'active'])->group(function () {

    // Semua role
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    /*
    | Admin
    */
    Route::middleware('role:' . User::ROLE_ADMIN)->group(function () {

        // CRUD Data Pasien
        Route::resource('patients', PatientController::class);

        // CRUD Riwayat Latihan Rehabilitasi
        Route::resource('exercise-histories', ExerciseHistoryController::class)
            ->parameters(['exercise-histories' => 'exerciseHistory']);

        // Monitoring Progres Rehabilitasi
        Route::get('/monitoring-progres', [ProgressMonitoringController::class, 'index'])
            ->name('progress.index');

        Route::get('/monitoring-progres/pasien/{patient}', [ProgressMonitoringController::class, 'show'])
            ->name('progress.show');

        // Kelola Pengguna (akun, role, status aktif)
        Route::resource('users', UserController::class)
            ->except(['show', 'destroy']);

        Route::patch('/users/{user}/status', [UserController::class, 'toggleActive'])
            ->name('users.toggle-active');
    });

    /*
    | Pasien (hanya melihat data miliknya sendiri)
    */
    Route::middleware('role:' . User::ROLE_PASIEN)->group(function () {

        Route::get('/riwayat-latihan-saya', [MyExerciseHistoryController::class, 'index'])
            ->name('my-exercise-histories.index');

        Route::get('/riwayat-latihan-saya/{exerciseHistory}', [MyExerciseHistoryController::class, 'show'])
            ->name('my-exercise-histories.show');

        Route::get('/progres-saya', [ProgressMonitoringController::class, 'mine'])
            ->name('progress.mine');
    });
});
