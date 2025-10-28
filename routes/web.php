<?php

use App\Http\Controllers\CountryController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});


Route::get('/show', [CountryController::class,'show'])->name('show');

Route::get('/showone/{name}', [CountryController::class,'showone'])->name('showone');