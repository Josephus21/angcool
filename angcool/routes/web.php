<?php

use Illuminate\Support\Facades\Route;

Route::get('/', fn() => view('feed'))->name('feed');
Route::get('/about', fn() => view('about'))->name('about');
Route::get('/contact', fn() => view('contact'))->name('contact');

