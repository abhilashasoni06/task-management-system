<?php

use App\Http\Controllers\TestTaskController;
use Illuminate\Support\Facades\Route;

Route::get('/', [TestTaskController::class, 'index'])->name('tasks.index');
Route::patch('/tasks/reorder', [TestTaskController::class, 'reorder'])->name('tasks.reorder');

Route::resource('tasks', TestTaskController::class)->except(['index', 'show']);
