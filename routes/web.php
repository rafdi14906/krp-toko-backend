<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dummy-menu', function () {
    return view('dummy-menu');
});