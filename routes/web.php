<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\UrlController;

Route::get('/', function () {
    return view('welcome');
});

//Precisa ficar por último: qualquer caminho de 6 caracteres é um código curto
Route::get('/{code}', [UrlController::class, 'redirect'])
    ->where('code', '[A-Za-z0-9]{6}');
