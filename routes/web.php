<?php

use App\Http\Controllers\Api\TasksController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return Inertia::render('Welcome');
})->name('home');

Route::get('dashboard', function () {
    return Inertia::render('Dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::get('dashboard', function () {
    return Inertia::render('Dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

//Tasks Controller
Route::middleware('auth')->group(function () {
    Route::get('/tasks', [TasksController::class, 'index'])->name('tasks');
    Route::delete('task/delete/${id}', [TasksController::class, 'delete'])->name('delete');
});

require __DIR__ . '/settings.php';
require __DIR__ . '/auth.php';
