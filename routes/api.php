<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\DocumentController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::middleware(['auth.organization.api'])->group(function () {
    Route::prefix('documents')->group(function () {
        Route::post('/sendToSign', [DocumentController::class, 'upload'])->name('api.documents.upload');
        Route::get('/{id}', [DocumentController::class, 'show'])->name('api.documents.show');
    });
});