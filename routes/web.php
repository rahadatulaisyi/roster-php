<?php

use App\Http\Controllers\RosterController;

Route::get('/roster', [RosterController::class, 'index']);
Route::get('/roster/create', [RosterController::class, 'create']);
Route::post('/roster/store', [RosterController::class, 'store']);
Route::get('/roster/edit/{id}', [RosterController::class, 'edit']);
Route::post('/roster/update/{id}', [RosterController::class, 'update']);
Route::get('/roster/delete/{id}', [RosterController::class, 'delete']);

Route::get('/jadwal', [JadwalController::class, 'index'])->name('jadwal.index');