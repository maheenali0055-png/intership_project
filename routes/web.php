<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;

Route::get('/', [PageController::class, 'home']);
Route::get('/about', [PageController::class, 'about']);

// CRUD Routes
Route::get('/students', [PageController::class, 'students']);
Route::get('/students/create', [PageController::class, 'create']);
Route::post('/students/store', [PageController::class, 'store']);
Route::get('/students/edit/{id}', [PageController::class, 'edit']);
Route::post('/students/update/{id}', [PageController::class, 'update']);
Route::get('/students/delete/{id}', [PageController::class, 'destroy']);