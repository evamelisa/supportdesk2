<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;


Route::get ('/auth/register', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post ('auth/register', [AuthController::class, 'register'])->name('postRegister');