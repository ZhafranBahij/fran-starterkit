<?php

use App\Http\Controllers\IncomingLetterController;
use App\Http\Controllers\MasterLetterController;
use App\Http\Controllers\OutgoingLetterController;
use App\Http\Controllers\PermissionController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\UserController;
use App\Livewire\Settings\Appearance;
use App\Livewire\Settings\Password;
use App\Livewire\Settings\Profile;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware(['auth'])->group(function () {
    Route::redirect('settings', 'settings/profile');

    Route::get('settings/profile', Profile::class)->name('settings.profile');
    Route::get('settings/password', Password::class)->name('settings.password');
    Route::get('settings/appearance', Appearance::class)->name('settings.appearance');

    Route::resource('permissions', PermissionController::class)->names('permissions');
    Route::resource('roles', RoleController::class)->names('roles');
    Route::resource('users', UserController::class)->names('users');

    // Route::resource('incoming-letters', IncomingLetterController::class)->names('incoming-letters');
    // Route::resource('outgoing-letters', OutgoingLetterController::class)->names('outgoing-letters');
    Route::resource('master-letters', MasterLetterController::class)->names('master-letters');
});

require __DIR__ . '/auth.php';
