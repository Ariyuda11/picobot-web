<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ExerciseHistoryController;
use App\Http\Controllers\FollowUpReviewController;
use App\Http\Controllers\MyExerciseHistoryController;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\PatientFollowUpController;
use App\Http\Controllers\PatientProfileController;
use App\Http\Controllers\ProgressMonitoringController;
use App\Http\Controllers\UserController;
use App\Models\User;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('login'));

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->middleware('throttle:10,1')
        ->name('login.process');

    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register'])
        ->middleware('throttle:5,1')
        ->name('register.process');
});

Route::middleware(['auth', 'active'])->group(function () {
    Route::get('/dashboard', DashboardController::class)
        ->name('dashboard');

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    Route::middleware('role:'.User::ROLE_ADMIN)->group(function () {
        Route::resource('patients', PatientController::class);

        Route::resource(
            'exercise-histories',
            ExerciseHistoryController::class
        )->parameters([
            'exercise-histories' => 'exerciseHistory',
        ]);

        Route::get(
            '/monitoring-progres',
            [ProgressMonitoringController::class, 'index']
        )->name('progress.index');

        Route::get(
            '/monitoring-progres/pasien/{patient}',
            [ProgressMonitoringController::class, 'show']
        )->name('progress.show');

        Route::get(
            '/monitoring-progres/follow-up/{followUp}',
            [FollowUpReviewController::class, 'show']
        )->name('follow-up-reviews.show');

        Route::patch(
            '/monitoring-progres/follow-up/{followUp}',
            [FollowUpReviewController::class, 'update']
        )->name('follow-up-reviews.update');

        Route::resource('users', UserController::class)
            ->except(['show', 'destroy']);

        Route::patch(
            '/users/{user}/status',
            [UserController::class, 'toggleActive']
        )->name('users.toggle-active');
    });

    Route::middleware('role:'.User::ROLE_PASIEN)->group(function () {
        Route::get(
            '/profil-saya',
            [PatientProfileController::class, 'edit']
        )->name('patient-profile.edit');

        Route::put(
            '/profil-saya',
            [PatientProfileController::class, 'update']
        )->name('patient-profile.update');

        Route::get(
            '/follow-up-saya',
            [PatientFollowUpController::class, 'index']
        )->name('patient-follow-ups.index');

        Route::get(
            '/follow-up-saya/isi',
            [PatientFollowUpController::class, 'create']
        )->name('patient-follow-ups.create');

        Route::post(
            '/follow-up-saya',
            [PatientFollowUpController::class, 'store']
        )->name('patient-follow-ups.store');

        Route::get(
            '/follow-up-saya/{followUp}',
            [PatientFollowUpController::class, 'show']
        )->name('patient-follow-ups.show');

        Route::get(
            '/riwayat-latihan-saya',
            [MyExerciseHistoryController::class, 'index']
        )->name('my-exercise-histories.index');

        Route::get(
            '/riwayat-latihan-saya/{exerciseHistory}',
            [MyExerciseHistoryController::class, 'show']
        )->name('my-exercise-histories.show');

        Route::get(
            '/progres-saya',
            [ProgressMonitoringController::class, 'mine']
        )->name('progress.mine');
    });
});