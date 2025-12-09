<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Document\Mok\MokController;
use App\Http\Controllers\Document\Mok\HistoryController;
use App\Http\Controllers\MainController;

Route::get('/', function () {
    return view('welcome');
});



Route::middleware(['moodle.token', 'auth'])->group(function () {
    Route::get('/generateUrl', [MainController::class, 'generate'])->name('generate.url');
    Route::group(['prefix' => 'document'], function () {
        Route::group(['prefix' => 'mok'], function () {
            Route::get('/iframe', [MokController::class, 'iframe'])->name('document.mok.iframe');
        });
        Route::group(['prefix' => 'app'], function () {

        });
    });
});

// test