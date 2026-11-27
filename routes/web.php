<?php

use Illuminate\Support\Facades\Route;

// La raíz manda al panel (si no hay sesión, Laravel redirige al login)
Route::redirect('/', '/dashboard');

Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::view('profile', 'profile')
    ->middleware(['auth'])
    ->name('profile');

require __DIR__.'/auth.php';
