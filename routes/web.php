<?php

use Illuminate\Support\Facades\Route;

Route::inertia('/', 'Home')->middleware('auth')->name('home');
