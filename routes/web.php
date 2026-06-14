<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TaskController;

Route::get('/', function () {
    return redirect()->route('tasks.index');
});

// CRUD tugas
Route::resource('tasks', TaskController::class);

// Menandai tugas selesai
Route::match(['put', 'patch'], '/tasks/{task}/complete', [TaskController::class, 'markCompleted'])
    ->name('tasks.complete');

// Halaman tugas selesai
Route::get('/completed', [TaskController::class, 'completed'])
    ->name('tasks.completed');

// Halaman laporan
Route::get('/report', [TaskController::class, 'report'])
    ->name('tasks.report');