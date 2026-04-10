<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect('/books');
});

Route::livewire('/books', 'pages::books');
Route::livewire('/login', 'pages::login');
Route::livewire('/catalog', 'pages::catalog');
Route::livewire('/borrowing-history', 'pages::borrowing-history');
