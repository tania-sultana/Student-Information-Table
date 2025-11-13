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
    Route::get('/student/edit/{student}', 'edit')->name('student.edit');
    Route::get('/student/update/{student}', 'update')->name('student.update');
    Route::delete('/student/delete/{student}', 'delete')->name('student.delete');

});
