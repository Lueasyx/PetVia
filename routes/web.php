<?php

use App\Http\Controllers\AgendamentoController;
use App\Http\Controllers\CadastroController;
use App\Http\Controllers\PetController;
use App\Http\Controllers\ProdutoController;
use App\Http\Controllers\TutorController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use Laravel\Fortify\Features;

Route::get('/', function () {
    return Inertia::render('Welcome', [
        'canRegister' => Features::enabled(Features::registration()),
    ]);
})->name('home');

Route::get('dashboard', function () {
    return Inertia::render('Dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Routes Agendamento
Route::resource('agendamento', AgendamentoController::class)
    ->middleware(['auth', 'verified'])
    ->except(['index', 'show', 'edit', 'create']);

Route::get('agendamento', [AgendamentoController::class, 'index'])
    ->middleware(['auth', 'verified'])->name('agendamentoIndex');

// Routes Tutor
Route::resource('tutor', TutorController::class)
    ->middleware(['auth', 'verified'])
    ->except(['index', 'show', 'edit', 'create']);

// Routes Pet
Route::resource('pet', PetController::class)
    ->middleware(['auth', 'verified'])
    ->except(['show', 'edit', 'create']);

// Routes Produto
Route::resource('produto', ProdutoController::class)
    ->middleware(['auth', 'verified'])
    ->except(['show', 'edit', 'create']);

// Routes Cadastro
Route::get('cadastro', [CadastroController::class, 'index'])
    ->middleware(['auth', 'verified'])->name('cadastroIndex');

require __DIR__.'/settings.php';
