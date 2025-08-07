<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

use App\Http\Controllers\TodoController;

Route::get('/', [TodoController::class, 'index']);
Route::resource('todos', TodoController::class)->except(['show', 'create', 'edit']);