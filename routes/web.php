<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\AvaliacaoSensorialController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FarinhaController;
use App\Http\Controllers\FermentacaoController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// Visitantes (não logados)
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])->middleware('throttle:5,1');
    Route::get('/cadastro', [RegisterController::class, 'create'])->name('register');
    Route::post('/cadastro', [RegisterController::class, 'store']);
});

// Área autenticada
Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');

    Route::get('/', DashboardController::class)->name('dashboard');

    Route::resource('farinhas', FarinhaController::class)->except('show');

    Route::resource('fermentacoes', FermentacaoController::class)
        ->parameters(['fermentacoes' => 'fermentacao']);
    Route::delete('/fermentacoes/{fermentacao}/foto', [FermentacaoController::class, 'destroyFoto'])
        ->name('fermentacoes.foto.destroy');

    Route::get('/avaliacoes', [AvaliacaoSensorialController::class, 'index'])->name('avaliacoes.index');
    Route::post('/fermentacoes/{fermentacao}/avaliacoes', [AvaliacaoSensorialController::class, 'store'])
        ->name('avaliacoes.store');
    Route::delete('/avaliacoes/{avaliacao}', [AvaliacaoSensorialController::class, 'destroy'])
        ->name('avaliacoes.destroy');

    Route::get('/usuarios', [UserController::class, 'index'])->name('usuarios.index');
    Route::patch('/usuarios/{usuario}/papel', [UserController::class, 'alternarPapel'])->name('usuarios.papel');
    Route::delete('/usuarios/{usuario}', [UserController::class, 'destroy'])->name('usuarios.destroy');
});
