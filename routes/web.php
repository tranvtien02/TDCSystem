<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\StudentController;

Route::get('/', function () {
    return view('index');
})->name('home');


// chạy đên trang login
Route::get('/login', [LoginController::class, 'showLogin'])->name('login');
//chảy đển trang submit-application.blade
Route::get('/nopdon', [StudentController::class, 'nopDon'])->name('nopdon');
Route::get('/students/search', [StudentController::class, 'search'])
    ->name('students.search');