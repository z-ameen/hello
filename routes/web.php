<?php
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return 'main route page';
});

Route::get('/about', function () {
    return 'about route page';
});

Route::get('/contact', function () {
    return 'contact route page';
});

