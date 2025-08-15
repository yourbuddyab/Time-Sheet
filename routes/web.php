<?php

use Illuminate\Support\Facades\Route;
use Livewire\Volt\Volt;

Route::view('/', 'welcome');

Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::view('profile', 'profile')
    ->middleware(['auth'])
    ->name('profile');

Volt::route('timelog/store', 'timelog.store')
    ->middleware('auth')
    ->name('timelog.store');

Volt::route('timelog/update/{timelog}', 'timelog.update')
    ->middleware('auth')
    ->name('timelog.update');

Volt::route('timelog/index', 'timelog.index')
    ->middleware('auth')
    ->name('timelog.index');

Volt::route('leave/index', 'leave.index')
    ->middleware('auth')
    ->name('leave.index');

Volt::route('leave/store', 'leave.store')
    ->middleware('auth')
    ->name('leave.store');
require __DIR__ . '/auth.php';
