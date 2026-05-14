<?php

use Illuminate\Support\Facades\Route;

Route::inertia('/', 'CarServiceHome')->name('home');
Route::inertia('/ori', 'Welcome')->name('home');
