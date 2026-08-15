<?php

use Illuminate\Support\Facades\Route;

Route::get('/home',         [App\Http\Controllers\HomeController::class, 'index'])->name('home');
Route::get('/dashboard',    [App\Http\Controllers\DashboardController::class, 'index'])->name('dashboard');
// Nonaktifkan rute login default bawaan laravel ui agar tidak ganda
Auth::routes(['login' => false]); 
Route::get('login',         [App\Http\Controllers\Auth\LoginController::class, 'showLoginForm'])->name('login')->middleware('guest');
Route::post('login',        [App\Http\Controllers\Auth\LoginController::class, 'login'])->middleware('guest');
