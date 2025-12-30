<?php

use App\Http\Controllers\TaskController;
use Illuminate\Support\Facades\Route;

Route::get('/', [TaskController::class, 'index'])->name('tasks.index');           // List all tasks
Route::get('/tasks/create', [TaskController::class, 'create'])->name('tasks.create');   // Show create form
Route::post('/tasks', [TaskController::class, 'store'])->name('tasks.store');           // Store new task
Route::get('/tasks/{task}/edit', [TaskController::class, 'edit'])->name('tasks.edit');  // Show edit form
Route::put('/tasks/{task}', [TaskController::class, 'update'])->name('tasks.update');   // Update task
Route::delete('/tasks/{task}', [TaskController::class, 'destroy'])->name('tasks.destroy'); // Delete task

Route::put('/tasks/{task}/status', [TaskController::class, 'updateStatus'])->name('tasks.updateStatus');


