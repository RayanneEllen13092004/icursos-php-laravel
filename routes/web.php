<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CursoController;
use App\Http\Controllers\AlunoController;
use App\Http\Controllers\MatriculaController;

Route::get('/login', function () {
    return view('login');
})->name('login');

Route::post('/login', [App\Http\Controllers\LoginController::class, 'authenticate'])->name('login.auth');

Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

Route::get('/perfil', function () {
    return view('perfil');
});

Route::post('/perfil/senha', [App\Http\Controllers\PerfilController::class, 'updatePassword']);

Route::get('/logout', [App\Http\Controllers\LoginController::class, 'logout']);

Route::middleware(['auth'])->group(function () {
    Route::get('/home', function () { return view('home'); });
    Route::get('/cursos', [CursoController::class, 'index']);
    Route::get('/alunos', [AlunoController::class, 'index']);
    Route::get('/matriculas', [MatriculaController::class, 'index']);
});

// ==========================================
// ROTAS DE CURSOS
// ==========================================
Route::get('/cursos', [CursoController::class, 'index'])->name('cursos.listar');
Route::get('/cursos/inserir', [CursoController::class, 'create'])->name('cursos.criar');
Route::post('/cursos/salvar', [CursoController::class, 'store'])->name('cursos.salvar');
Route::get('/cursos/editar/{id}', [CursoController::class, 'edit'])->name('cursos.editar');
Route::put('/cursos/atualizar/{id}', [CursoController::class, 'update'])->name('cursos.atualizar');
Route::delete('/cursos/deletar/{id}', [CursoController::class, 'destroy'])->name('cursos.deletar')->can('admin');
Route::get('/cursos/relatorio-pdf', [CursoController::class, 'gerarPdf'])->name('cursos.pdf');

// ==========================================
// ROTAS DE ALUNOS
// ==========================================
Route::get('/alunos', [AlunoController::class, 'index'])->name('alunos.index');
Route::get('/alunos/criar', [AlunoController::class, 'create'])->name('alunos.criar');
Route::post('/alunos/salvar', [AlunoController::class, 'store'])->name('alunos.salvar');
Route::post('/alunos', [AlunoController::class, 'store'])->name('alunos.store');
Route::get('/alunos/editar/{id}', [AlunoController::class, 'edit'])->name('alunos.editar');
Route::put('/alunos/atualizar/{id}', [AlunoController::class, 'update'])->name('alunos.atualizar');
Route::delete('/alunos/deletar/{id}', [AlunoController::class, 'destroy'])->name('alunos.deletar')->can('admin');
Route::get('/alunos/relatorio-pdf', [AlunoController::class, 'gerarPdf'])->name('alunos.pdf');

// ==========================================
// ROTAS DE MATRÍCULAS
// ==========================================
Route::get('/matriculas', [MatriculaController::class, 'index'])->name('matriculas.index');
Route::get('/matriculas/inserir', [MatriculaController::class, 'create'])->name('matriculas.criar');
Route::post('/matriculas', [MatriculaController::class, 'store'])->name('matriculas.store');
Route::delete('/matriculas/deletar/{id}', [MatriculaController::class, 'destroy'])->name('matriculas.deletar')->can('admin');
Route::get('/matriculas/relatorio-pdf', [MatriculaController::class, 'gerarPdf'])->name('matriculas.pdf');

