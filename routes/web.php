<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SchoolController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/school', [SchoolController::class, 'index'])->name('school.index');
Route::get('/school/create', [SchoolController::class, 'create'])->name('school.create');
Route::post('/school', [SchoolController::class, 'store'])->name('school.store');
Route::get('/school/{school}/edit', [SchoolController::class, 'edit'])->name('school.edit');
Route::put('/school/{school}/update', [SchoolController::class, 'update'])->name('school.update');
Route::delete('/school/{school}/destroy', [SchoolController::class, 'destroy'])->name('school.destroy');

