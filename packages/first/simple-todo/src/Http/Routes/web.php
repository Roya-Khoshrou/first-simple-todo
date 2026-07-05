<?php

use First\SimpleTodo\Http\Controllers\TodoController;
use Illuminate\Support\Facades\Route;

Route::prefix('todo')->name('todo.')->group(function () {
    Route::get('/', [TodoController::class, 'index'])->name('index');
    Route::get('/create', [TodoController::class, 'create'])->name('create');
    Route::post('/', [TodoController::class, 'store'])->name('store');
    Route::get('/show/{id}', [TodoController::class, 'show'])->name('show');
    Route::get('/edit/{id}', [TodoController::class, 'edit'])->name('edit');
    Route::put('/update/{id}', [TodoController::class, 'update'])->name('update');
    Route::delete('/destroy/{id}', [TodoController::class, 'destroy'])->name('destroy');
});