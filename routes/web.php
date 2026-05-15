<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TurmaController;
use App\Http\Controllers\AlunoController;
use App\Http\Controllers\NotaController;

Route::get('/teste', function () {
    return 'Laravel funcionando';
});
Route::get('/', [TurmaController::class, 'index'])->name('home');

Route::resource('turmas', TurmaController::class);
Route::post('/turmas/{turma}/fechar', [TurmaController::class, 'fechar'])->name('turmas.fechar');

Route::resource('alunos', AlunoController::class);
Route::resource('notas', NotaController::class);