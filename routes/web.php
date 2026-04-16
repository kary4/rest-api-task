<?php

use Illuminate\Support\Facades\Route;
use App\Models\Task;

Route::get('/', function () {
    $todos = Task::all();
    return view('welcome', compact('todos'));
});
