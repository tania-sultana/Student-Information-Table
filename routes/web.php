<?php

use App\Http\Controllers\StudentController;
use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('welcome');
// });
Route::controller(StudentController::class)->group(function () {
    Route::get('/', 'index')->name('student.index');
    Route::get('/student/create', 'create')->name('student.create');
    Route::post('/student/store', 'store')->name('student.store');
    Route::get('/student/edit/{id}', 'edit')->name('student.edit');
    Route::get('/student/update/{id}', 'update')->name('student.update');
    Route::delete('/student/delete/{id}', 'delete')->name('student.delete');

});
