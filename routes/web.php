<?php

use App\Models\Genres;
use App\Models\Author;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});