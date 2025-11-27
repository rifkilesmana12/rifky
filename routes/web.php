<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ListController;
use App\Http\Controllers\TaskController;

Route::get('/', [ListController::class, 'index'])->name('home');

Route::resource('lists', ListController::class);
Route::resource('tasks', TaskController::class);
Route::delete('/lists/delete-all', [ListController::class, 'deleteAll'])
     ->name('lists.deleteAll');

