<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\OpiniaoController;
use App\Http\Controllers\ProfileController;

Route::get('/', function () {
    return view('welcome');
});

// Rotas públicas para envio de opinião
Route::get('/opinioes/create', [OpiniaoController::class, 'create'])->name('opinioes.create');
Route::post('/opinioes', [OpiniaoController::class, 'store'])->name('opinioes.store');

// Rotas protegidas (autenticadas)
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [OpiniaoController::class, 'index'])->name('dashboard');
    Route::get('/opinioes/{opiniao}', [OpiniaoController::class, 'show'])->name('opinioes.show');
    Route::get('/opinioes/{opiniao}/edit', [OpiniaoController::class, 'edit'])->name('opinioes.edit');
    Route::put('/opinioes/{opiniao}', [OpiniaoController::class, 'update'])->name('opinioes.update');
    Route::delete('/opinioes/{opiniao}', [OpiniaoController::class, 'destroy'])->name('opinioes.destroy');

    // Rotas de perfil para evitar erro do Breeze
    Route::get('/profile', function () {
        return view('profile.edit');
    })->name('profile.edit');
    Route::patch('/profile', function () {
        // Lógica de atualização de perfil (opcional)
    })->name('profile.update');
    Route::delete('/profile', function () {
        // Lógica de exclusão de perfil (opcional)
    })->name('profile.destroy');
});

// ESTA LINHA É FUNDAMENTAL PARA AS ROTAS DE LOGIN/REGISTER APARECEREM
require __DIR__.'/auth.php';