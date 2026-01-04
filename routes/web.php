<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProjectController;


//Routing using Resource//
// Route::get('/', function () {
//     return redirect()->route('projects.index');
// });

// Route::resource('projects', ProjectController::class);


Route::get('/projects', [ProjectController::class, 'index']);
Route::get('/projects/create', [ProjectController::class, 'create']);
Route::post('/projects/store', [ProjectController::class, 'store']);
Route::get('/projects/{id}', [ProjectController::class, 'show']);
Route::get('/projects/{id}/edit', [ProjectController::class, 'edit']);
Route::put('/projects/{id}', [ProjectController::class, 'update']);
Route::delete('/projects/{id}', [ProjectController::class, 'destroy']);