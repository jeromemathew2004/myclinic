<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\PatientController;

Route::get('/', function () {
    return view('home');
});
Route::get('/about', function () {
    return view('about'); // Create resources/views/about.blade.php
});

Route::get('/departments', function () {
    return view('departments'); // Create resources/views/departments.blade.php
});
Route::get('/appointment',[AppointmentController::class,'create'])->name('appointment.create');
Route::post('/appointment',[AppointmentController::class,'store'])->name('appointment.store');


Route::resource('patients', PatientController::class);