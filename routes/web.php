<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\EmployeeController;
use Illuminate\Support\Facades\Route;

Route::get('/', function() {
    return view('welcome', ['pageTitle' => 'Belajar Controller & View pada Laravel']);
})->name('welcome');

Route::get('home', [HomeController::class,'index'])->name('home');

Route::get('profile', ProfileController::class)->name('profile');

Route::resource('employees', EmployeeController::class);