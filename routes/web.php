<?php

use App\Http\Controllers\DemoController;
use Illuminate\Support\Facades\Route;

Route::get('/', [DemoController::class, 'home'])->name('home');
Route::get('/tasks/{id}', [DemoController::class, 'show'])->whereNumber('id')->name('items.show');
Route::get('/new-task', [DemoController::class, 'new'])->name('items.create');
Route::post('/tasks-store', [DemoController::class, 'storetask'])->name('items.store');
Route::delete('/tasks/{id}', [DemoController::class, 'destroy'])->name('items.destroy');
Route::view('/settings', 'settings')->name('settings');
Route::patch('/tasks/{id}/done', [DemoController::class, 'updatetask'])->name('items.done');

Route::patch('/tasks/{id}/undone', [DemoController::class, 'updateundonetask'])->name('items.undone');