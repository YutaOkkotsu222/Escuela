<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\GroupController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\ApiController;

Route::get('/', fn() => redirect()->route('dashboard'));

Route::get('/lista', [DashboardController::class, 'index'])->name('dashboard');
Route::get('/lista/activar/{id}', [DashboardController::class, 'activate'])->name('students.activate');
Route::get('/lista/archivar/{id}', [DashboardController::class, 'archive'])->name('students.archive');

Route::get('/alumnos', [StudentController::class, 'create'])->name('students.create');
Route::post('/alumnos', [StudentController::class, 'store'])->name('students.store');
Route::get('/alumnos/{id}/edit', [StudentController::class, 'edit'])->name('students.edit');
Route::post('/alumnos/{id}', [StudentController::class, 'update'])->name('students.update');

Route::get('/grupos', [GroupController::class, 'index'])->name('groups.index');
Route::post('/grupos', [GroupController::class, 'create'])->name('groups.create');
Route::get('/grupos/reset/{id}', [GroupController::class, 'resetCounter'])->name('groups.reset');
Route::get('/grupos/toggle/{id}', [GroupController::class, 'toggle'])->name('groups.toggle');

Route::get('/catalogos', [CatalogController::class, 'index'])->name('catalogs.index');

Route::post('/catalogos/carrera', [CatalogController::class, 'addCareer'])->name('catalogs.career.add');
Route::get('/catalogos/carrera/toggle/{id}', [CatalogController::class, 'toggleCareer'])->name('catalogs.career.toggle');

Route::post('/catalogos/turno', [CatalogController::class, 'addShift'])->name('catalogs.shift.add');
Route::get('/catalogos/turno/toggle/{id}', [CatalogController::class, 'toggleShift'])->name('catalogs.shift.toggle');

Route::post('/catalogos/grado', [CatalogController::class, 'addGrade'])->name('catalogs.grade.add');
Route::get('/catalogos/grado/toggle/{id}', [CatalogController::class, 'toggleGrade'])->name('catalogs.grade.toggle');

Route::get('/api/preview-group', [ApiController::class, 'previewGroup'])->name('api.preview_group');
