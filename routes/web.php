<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Document\Mok\ContractsController;
use App\Http\Controllers\Document\Mok\ReferencesController;
use App\Http\Controllers\MainController;

Route::get('/', function () {
    return view('welcome');
});


Route::get('/generate/{type}/{id}', [MainController::class, 'generate'])->name('generate.url');

Route::group(['prefix' => 'document'], function () {
    Route::group(['prefix' => 'mok'], function () {
        Route::get('/contract/{uuid}', [ContractsController::class, 'contract'])->name('document.mok.contract');
        Route::get('/reference/{uuid}', [ReferencesController::class, 'reference'])->name('document.mok.reference');
    });
    Route::group(['prefix' => 'app'], function () {
    
    });
});
