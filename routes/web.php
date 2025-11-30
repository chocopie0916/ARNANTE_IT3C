<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\portfoliocontroller;
use App\Http\Controllers\ProjectController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Static pages
Route::get('/layout', function () {
    return view('layout');
});

Route::get('/', function () {
    return view('home');
})->name('home');

Route::get('/aboutme', function () {
    return view('aboutme');
})->name('aboutme');

Route::get('/skills', function () {
    return view('skills');
})->name('skills');

Route::get('/education', function () {
    return view('education');
})->name('education');

// Projects CRUD routes
Route::prefix('projects')->group(function () {
    Route::get('/', [ProjectController::class, 'index'])->name('projects.index');       // List all projects
    Route::get('/create', [ProjectController::class, 'create'])->name('projects.create'); // Show add project form
    Route::post('/store', [ProjectController::class, 'store'])->name('projects.store');   // Store new project
    Route::get('/{id}/edit', [ProjectController::class, 'edit'])->name('projects.edit'); // Show edit form
    Route::post('/{id}/update', [ProjectController::class, 'update'])->name('projects.update'); // Update project
    Route::delete('/{id}/delete', [ProjectController::class, 'destroy'])->name('projects.destroy'); // Delete project
});
