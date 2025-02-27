<?php

use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Route;

Route::get('/', [App\Http\Controllers\HomeController::class, 'index'])->name('welcome');


Route::get('/test', function () {
  echo "Hello World!";
});

Route::get('/clear-cache', function () {
    // Clear application cache
    Artisan::call('cache:clear');

    // Clear configuration cache
    Artisan::call('config:clear');

    // Clear view cache
    Artisan::call('view:clear');

    // Clear route cache
    Artisan::call('route:clear');

    return "All caches cleared successfully!";
});

Route::get('/optimize', function () {
    // Cache configuration and routes (for production)
    Artisan::call('config:cache');
    Artisan::call('route:cache');

    return "Configuration and routes cached successfully!";
});

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Route::get('/properties', [App\Http\Controllers\HomeController::class, 'properties'])->name('properties');
Route::get('/property', [App\Http\Controllers\HomeController::class, 'property'])->name('property');
Route::get('/add-property', [App\Http\Controllers\HomeController::class, 'addProperty'])->name('addProperty');
Route::get('/edit-property', [App\Http\Controllers\HomeController::class, 'editProperty'])->name('editProperty');


Route::get('/lands', [App\Http\Controllers\HomeController::class, 'lands'])->name('lands');
Route::get('/land', [App\Http\Controllers\HomeController::class, 'land'])->name('land');
Route::get('/add-land', [App\Http\Controllers\HomeController::class, 'addLand'])->name('addLand');
Route::get('/edit-land', [App\Http\Controllers\HomeController::class, 'editLand'])->name('editLand');


Route::get('/projects', [App\Http\Controllers\HomeController::class, 'projects'])->name('projects');
Route::get('/project', [App\Http\Controllers\HomeController::class, 'project'])->name('project');
Route::get('/add-project', [App\Http\Controllers\HomeController::class, 'addProject'])->name('addProject');
Route::get('/edit-project', [App\Http\Controllers\HomeController::class, 'editProject'])->name('editProject');
