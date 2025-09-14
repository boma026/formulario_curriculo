<?php

use App\Http\Controllers\CurriculoController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::resource('curriculos', CurriculoController::class)->only(['create', 'store']);
