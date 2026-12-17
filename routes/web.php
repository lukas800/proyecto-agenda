<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\TurneroController;
use Illuminate\Support\Facades\Route;

Route::get('/', [TurneroController::class, 'index'])->name('turnero');
Route::post('/registro', [TurneroController::class, 'register'])->middleware('guest')->name('register');
Route::post('/iniciar-sesion', [TurneroController::class, 'login'])->middleware('guest')->name('login');
Route::post('/cerrar-sesion', [TurneroController::class, 'logout'])->middleware('auth')->name('logout');
Route::post('/turnos', [TurneroController::class, 'store'])->middleware('auth')->name('appointments.store');

Route::get('/admin/login', [AdminController::class, 'showLogin'])->name('admin.login');
Route::post('/admin/login', [AdminController::class, 'login'])->name('admin.login.submit');
Route::post('/admin/cerrar-sesion', [AdminController::class, 'logout'])->name('admin.logout');
Route::get('/admin', [AdminController::class, 'index'])->name('admin');
