<?php

use App\Http\Controllers\AgricultureController;
use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => auth()->check() ? redirect()->route('dashboard') : redirect()->route('login'));
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:6,1')->name('login.store');
});
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [AgricultureController::class, 'dashboard'])->name('dashboard');
    Route::get('/barangays', [AgricultureController::class, 'barangaysIndex'])->name('barangays.index');
    Route::middleware('administrator')->group(function () {
        Route::post('/farmer-applications/{farmer}/review', [AgricultureController::class, 'applicationReview'])->name('applications.review');
        Route::post('/barangays', [AgricultureController::class, 'barangayStore'])->name('barangays.store');
        Route::put('/barangays/{barangay}', [AgricultureController::class, 'barangayUpdate'])->name('barangays.update');
        Route::delete('/barangays/{barangay}', [AgricultureController::class, 'barangayDelete'])->name('barangays.delete');
        Route::get('/users', [AgricultureController::class, 'usersIndex'])->name('users.index');
        Route::get('/users/create', [AgricultureController::class, 'userCreate'])->name('users.create');
        Route::post('/users', [AgricultureController::class, 'userStore'])->name('users.store');
        Route::get('/users/{user}/edit', [AgricultureController::class, 'userEdit'])->name('users.edit');
        Route::put('/users/{user}', [AgricultureController::class, 'userUpdate'])->name('users.update');
        Route::delete('/users/{user}', [AgricultureController::class, 'userDelete'])->name('users.delete');
        Route::post('/assistance', [AgricultureController::class, 'assistanceStore'])->name('assistance.store');
        Route::put('/assistance/{program}', [AgricultureController::class, 'assistanceUpdate'])->name('assistance.update');
        Route::delete('/assistance/{program}', [AgricultureController::class, 'assistanceDelete'])->name('assistance.delete');
    });
    Route::get('/farmers', [AgricultureController::class, 'farmersIndex'])->name('farmers.index');
    Route::get('/farmer-applications', [AgricultureController::class, 'applicationsIndex'])->name('applications.index');
    Route::get('/farmer-applications/{farmer}/documents/{document}', [AgricultureController::class, 'applicationDocument'])->name('applications.document');
    Route::patch('/farmer-applications/{farmer}/hard-copy-sent', [AgricultureController::class, 'applicationHardCopySent'])->name('applications.hard-copy-sent');
    Route::get('/farmers/crop-types', [AgricultureController::class, 'cropTypesOverview'])->name('farmers.crop-types');
    Route::get('/farmers/create', [AgricultureController::class, 'farmerCreate'])->name('farmers.create');
    Route::post('/farmers', [AgricultureController::class, 'farmerStore'])->name('farmers.store');
    Route::get('/farmers/{farmer}/edit', [AgricultureController::class, 'farmerEdit'])->name('farmers.edit');
    Route::put('/farmers/{farmer}', [AgricultureController::class, 'farmerUpdate'])->name('farmers.update');
    Route::patch('/farmers/{farmer}/status', [AgricultureController::class, 'farmerStatus'])->name('farmers.status');
    Route::delete('/farmers/{farmer}', [AgricultureController::class, 'farmerDelete'])->name('farmers.delete');
    Route::get('/farms', [AgricultureController::class, 'farmsIndex'])->name('farms.index');
    Route::get('/farms/create', [AgricultureController::class, 'farmCreate'])->name('farms.create');
    Route::post('/farms', [AgricultureController::class, 'farmStore'])->name('farms.store');
    Route::get('/farms/{farm}/edit', [AgricultureController::class, 'farmEdit'])->name('farms.edit');
    Route::put('/farms/{farm}', [AgricultureController::class, 'farmUpdate'])->name('farms.update');
    Route::delete('/farms/{farm}', [AgricultureController::class, 'farmDelete'])->name('farms.delete');
    Route::get('/assistance', [AgricultureController::class, 'assistanceIndex'])->name('assistance.index');
    Route::get('/distributions', [AgricultureController::class, 'distributionsIndex'])->name('distributions.index');
    Route::get('/distributions/overview', [AgricultureController::class, 'distributionOverview'])->name('distributions.overview');
    Route::post('/distributions', [AgricultureController::class, 'distributionStore'])->name('distributions.store');
    Route::patch('/distributions/{distribution}/status', [AgricultureController::class, 'distributionStatus'])->name('distributions.status');
    Route::delete('/distributions/{distribution}', [AgricultureController::class, 'distributionDelete'])->name('distributions.delete');
    Route::get('/reports', [AgricultureController::class, 'reports'])->name('reports.index');
    Route::get('/reports/export', [AgricultureController::class, 'export'])->name('reports.export');
    Route::get('/notifications', [AgricultureController::class, 'notifications'])->name('notifications.index');
    Route::post('/notifications/read', [AgricultureController::class, 'markNotificationsRead'])->name('notifications.read');
    Route::get('/profile', [AgricultureController::class, 'profile'])->name('profile.index');
    Route::get('/settings', [AgricultureController::class, 'settings'])->name('settings.index');
    Route::put('/profile', [AgricultureController::class, 'updateProfile'])->name('profile.update');
    Route::put('/profile/password', [AgricultureController::class, 'updatePassword'])->name('profile.password');
});
