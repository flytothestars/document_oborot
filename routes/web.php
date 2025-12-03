<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Document\Mok\MokController;

Route::get('/', function () {
    return view('welcome');
});

Route::group(['prefix' => 'document'], function () {
    Route::group(['prefix' => 'mok'], function () {
        Route::get('/', [MokController::class, 'create'])->name('document.mok.create');
    });
});