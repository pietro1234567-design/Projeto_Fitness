<?php

use App\Http\Controllers\Admin\AuthController as AdminAuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ModalityController as AdminModalityController;
use App\Http\Controllers\Admin\PlanController as AdminPlanController;
use App\Http\Controllers\Admin\ScheduleController as AdminScheduleController;
use App\Http\Controllers\Admin\TeacherController as AdminTeacherController;
use App\Http\Controllers\AlunoController;
use App\Http\Controllers\AlunoAuthController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ModalityController;
use App\Http\Controllers\PlanController;
use App\Http\Controllers\ScheduleController;
use App\Http\Controllers\TeacherController;
use App\Http\Middleware\EnsureFitnessAdmin;
use App\Http\Middleware\EnsureFitnessAluno;
use App\Http\Middleware\EnsureFitnessProfessor;
use App\Http\Controllers\ProfessorAuthController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');

Route::get('/professores', [TeacherController::class, 'index'])->name('professores.index');
Route::get('/professores/{slug}', [TeacherController::class, 'show'])->name('professores.show');
Route::get('/planos', [PlanController::class, 'index'])->name('planos.index');
Route::get('/planos/{slug}', [PlanController::class, 'show'])->name('planos.show');
Route::get('/modalidades', [ModalityController::class, 'index'])->name('modalidades.index');
Route::get('/modalidades/{slug}', [ModalityController::class, 'show'])->name('modalidades.show');
Route::get('/alunos', [AlunoController::class, 'create'])->name('alunos.create');
Route::get('/aluno', [AlunoController::class, 'create']);
Route::post('/alunos', [AlunoController::class, 'store'])->name('alunos.store');
Route::post('/aluno', [AlunoController::class, 'store']);

Route::get('/aluno/login', [AlunoAuthController::class, 'create'])->name('aluno.login');
Route::post('/aluno/login', [AlunoAuthController::class, 'store'])->middleware('throttle:6,1')->name('aluno.login.store');
Route::middleware(EnsureFitnessAluno::class)->group(function (): void {
    Route::get('/aluno/area', [AlunoAuthController::class, 'dashboard'])->name('aluno.dashboard');
    Route::post('/aluno/logout', [AlunoAuthController::class, 'destroy'])->name('aluno.logout');
});

Route::get('/professor/cadastro', [ProfessorAuthController::class, 'registerCreate'])->name('professor.register');
Route::post('/professor/cadastro', [ProfessorAuthController::class, 'registerStore'])->name('professor.register.store');
Route::get('/professor/login', [ProfessorAuthController::class, 'create'])->name('professor.login');
Route::post('/professor/login', [ProfessorAuthController::class, 'store'])->middleware('throttle:6,1')->name('professor.login.store');
Route::middleware(EnsureFitnessProfessor::class)->group(function (): void {
    Route::get('/professor/area', [ProfessorAuthController::class, 'dashboard'])->name('professor.dashboard');
    Route::post('/professor/logout', [ProfessorAuthController::class, 'destroy'])->name('professor.logout');
});

Route::get('/aulas', [ScheduleController::class, 'index'])->name('agendamentos.index');
Route::post('/agendamentos', [BookingController::class, 'store'])->middleware('throttle:10,1')->name('agendamentos.store');
Route::get('/agendamentos/confirmacao', [ScheduleController::class, 'confirmation'])->name('agendamentos.confirmacao');
Route::post('/agendamentos/cancelar', [BookingController::class, 'cancel'])->middleware('throttle:10,1')->name('agendamentos.cancelar');

Route::get('/admin/login', [AdminAuthController::class, 'create'])->name('admin.login');
Route::post('/admin/login', [AdminAuthController::class, 'store'])->middleware('throttle:6,1')->name('admin.login.store');
Route::middleware(EnsureFitnessAdmin::class)->prefix('admin')->name('admin.')->group(function (): void {
    Route::post('/logout', [AdminAuthController::class, 'destroy'])->name('logout');
    Route::get('/', DashboardController::class)->name('dashboard');
    Route::resource('professores', AdminTeacherController::class)->except(['show'])->parameters(['professores' => 'item']);
    Route::resource('planos', AdminPlanController::class)->except(['show'])->parameters(['planos' => 'item']);
    Route::resource('modalidades', AdminModalityController::class)->except(['show'])->parameters(['modalidades' => 'item']);
    Route::get('/aulas', [AdminScheduleController::class, 'index'])->name('aulas.index');
    Route::post('/aulas/{class}/cancelar', [AdminScheduleController::class, 'cancel'])->name('aulas.cancelar');
    Route::get('/alunos-cadastrados', [AlunoController::class, 'adminIndex'])->name('alunos.index');
    Route::delete('/alunos-cadastrados/{aluno}', [AlunoController::class, 'adminDestroy'])->name('alunos.destroy');
    Route::get('/professores-cadastrados', [ProfessorAuthController::class, 'adminIndex'])->name('professores-cadastrados.index');
    Route::delete('/professores-cadastrados/{professor}', [ProfessorAuthController::class, 'adminDestroy'])->name('professores-cadastrados.destroy');
});
