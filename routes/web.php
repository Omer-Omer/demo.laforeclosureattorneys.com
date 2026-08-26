<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('frontend.pages.home');
})->name('home');

Route::get('/old', function () {
    return view('frontend.pages.old');
})->name('old-home');
