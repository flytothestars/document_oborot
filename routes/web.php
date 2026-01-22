<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});


Route::group(['prefix' => 'document'], function () {
    Route::get('/view/{id}', [App\Http\Controllers\Web\DocumentController::class, 'show'])->name('document.view');    
});
