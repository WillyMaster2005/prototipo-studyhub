<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/aesthetic', function () {
    return view('aesthetic');
});

Route::get('/modern', function () {
    return view('modern');
});

Route::get('/crafted', function () {
    return view('crafted');
});
