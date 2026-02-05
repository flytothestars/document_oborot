<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BitrixController;

Route::get('/', function () {
    return view('welcome');
});


Route::group(['prefix' => 'document'], function () {
    Route::get('/view/{uuid}', [App\Http\Controllers\Web\DocumentController::class, 'show'])->name('document.view');    
});

Route::group(['prefix' => 'bitrix24'], function () {
    Route::get('/install', [BitrixController::class, 'install']);
    Route::get('/callback', [BitrixController::class, 'callback']);
});
