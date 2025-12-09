<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Document\Mok\MokController;
use App\Http\Controllers\Document\Mok\HistoryController;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware(['moodle.token'])->group(function () {
    Route::group(['prefix' => 'document'], function () {
        Route::group(['prefix' => 'mok'], function () {
            Route::get('/iframe', [MokController::class, 'iframe'])->name('document.mok.iframe');
        });
        Route::group(['prefix' => 'app'], function () {

        });
    });
});