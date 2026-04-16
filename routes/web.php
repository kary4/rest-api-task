<?php

use Illuminate\Support\Facades\Route;
use App\Models\Todo;

Route::get('/', function () {
    $todos = Todo::all();
    return view('welcome', compact('todos'));
});
