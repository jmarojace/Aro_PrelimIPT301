<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/books', function () {
    return view('books');
});
Route::get('/authors', function () {
    return view('authors');
});
Route::get('/contact', function () {
    return view('contact');
});
