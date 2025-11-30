<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\RoleController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth', 'role:admin|project-manager|user'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'index'])->name('dashboard')->middleware('permission:view-admin-panel');

    Route::resource('users', UserController::class)->middleware('permission:manage-users')->except(['show']);
    Route::resource('roles', RoleController::class)->middleware('permission:manage-roles');

    Route::middleware(['permission:crud-projects'])->group(function () {
        Route::resource('projects', ProjectController::class)->except(['show', 'index']);
    });

    Route::middleware(['permission:view-projects|crud-projects'])->group(function () {
        Route::resource('projects', ProjectController::class)->only(['show', 'index']);
    });

});

require __DIR__.'/auth.php';
