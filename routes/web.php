<?php

use App\Http\Controllers\CategoriaController;
use Illuminate\Support\Facades\Route;
use Laravel\Fortify\Features;
use Livewire\Volt\Volt;
use App\Http\Controllers\Controller;
use App\Http\Controllers\FaturaController;

Route::get('aaaaaaaaaaa/', function () {
    return view('welcome');
})->name('home');

Route::middleware(['auth', 'verified'])->get('/', [FaturaController::class, 'dashboard'])->name('dashboard');

// Route::view('/', 'dashboard')
//     ->middleware(['auth', 'verified'])
//     ->name('dashboard');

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

Route::middleware(['auth'])->name("fatura.")->group(function(){
    Route::get("faturas/", [FaturaController::class, 'index'])->name("index");
    Route::get("faturas/create", [FaturaController::class, 'create'])->name("criar");
    Route::post("faturas/create", [FaturaController::class, 'store'])->name("inserir");
    Route::get("faturas/show/{id}", [FaturaController::class, 'edit'])->where('id', '[0-9]+')->name("show");
    Route::post("faturas/edit/{id}", [FaturaController::class, 'update'])->where('id', '[0-9]+')->name("editar");
    Route::post("faturas/delete/{id}", [FaturaController::class, 'destroy'])->where('id', '[0-9]+')->name("deletar");
});

Route::middleware(['auth'])->name("categoria.")->group(function(){
    Route::get("categorias/", [CategoriaController::class, 'index'])->name("index");
    Route::get("categorias/create", [CategoriaController::class, 'create'])->name("criar");
    Route::post("categorias/create", [CategoriaController::class, 'store'])->name("inserir");
    Route::get("categorias/show/{id}", [CategoriaController::class, 'edit'])->where('id', '[0-9]+')->name("show");
    Route::post("categorias/edit/{id}", [CategoriaController::class, 'update'])->where('id', '[0-9]+')->name("editar");
    Route::post("categorias/delete/{id}", [CategoriaController::class, 'destroy'])->where('id', '[0-9]+')->name("deletar");
});

require __DIR__.'/auth.php';
