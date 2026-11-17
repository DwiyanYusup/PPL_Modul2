<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\V1\UnitUsahaController;

Route::prefix('v1')
    ->middleware('temporary.token')
    ->group(function () {

        Route::get('/unit-usaha', [
            UnitUsahaController::class,
            'index'
        ]);

        // Sementara hanya untuk pengujian lokal
        Route::post('/unit-usaha', [
            UnitUsahaController::class,
            'store'
        ]);

        Route::put('/unit-usaha/{id}', [
            UnitUsahaController::class,
            'update'
        ]);
    });
