<?php

use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

Route::name('api.')->group(function () {
    Route::get('/health', function () {
        return response()->json([
            'status' => 'ok',
            'app' => config('app.name'),
        ]);
    })->name('health');

    Route::get('/products', [ProductController::class, 'index'])
        ->name('products.index');

    Route::get('/products/{id}', [ProductController::class, 'show'])
        ->whereNumber('id')
        ->name('products.show');
});
