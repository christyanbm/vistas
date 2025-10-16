<?php

use App\Http\Controllers\ComprasController;
use App\Http\Controllers\ContactosController;
use App\Http\Controllers\BiografiaController;
use App\Http\Controllers\InicioController;
use App\Http\Controllers\UsersController;
use App\Http\Controllers\ProductosController;
use Illuminate\Support\Facades\Route;
use Laravel\Fortify\Features;
use Livewire\Volt\Volt;




Route::get('/', [InicioController::class, 'index'])->name('inicio');


Route::get('/users', [UsersController::class, 'index'])->name('users.index');
Route::get('/users/show', [UsersController::class, 'show'])->name('users.show');
Route::get('/users/edit', [UsersController::class, 'edit'])->name('users.edit');
Route::get('/users/store', [UsersController::class, 'store'])->name('users.store');


Route::resource('/compras', ComprasController::class);
Route::get('/contactos', [ContactosController::class, 'index'])->name('contactos.index');
Route::get('/biografia', [BiografiaController::class, 'index'])->name('biografia.index');
Route::get('/productos', [ProductosController::class, 'index'])->name('productos.index');

Route::view('/autor', 'autor')->name('autor');

Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware(['auth'])->group(function () {
    Route::redirect('settings', 'settings/profile');

    Volt::route('settings/profile', 'settings.profile')->name('profile.edit');
    Volt::route('settings/password', 'settings.password')->name('password.edit');
    Volt::route('settings/appearance', 'settings.appearance')->name('appearance.edit');

    Volt::route('settings/two-factor', 'settings.two-factor')
        ->middleware(
            when(
                Features::canManageTwoFactorAuthentication()
                    && Features::optionEnabled(Features::twoFactorAuthentication(), 'confirmPassword'),
                ['password.confirm'],
                [],
            ),
        )
        ->name('two-factor.show');
});

require __DIR__.'/auth.php';
