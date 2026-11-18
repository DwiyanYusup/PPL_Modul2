
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\V1\UnitUsahaController;
use App\Http\Controllers\Api\V1\ReferenceDataController;

Route::prefix('v1')->group(function () {

    // GET publik: dapat diakses tanpa Bearer Token
    Route::get('/unit-usaha', [UnitUsahaController::class, 'index']);
    Route::get('/kategori-unit-usaha', [ReferenceDataController::class, 'kategori']);
    Route::get('/divisi', [ReferenceDataController::class, 'divisi']);

    // Selain GET tetap memerlukan Bearer Token
    Route::middleware('temporary.token')->group(function () {

        // Unit Usaha
        Route::post('/unit-usaha', [UnitUsahaController::class, 'store']);
        Route::put('/unit-usaha/{id}', [UnitUsahaController::class, 'update']);
        Route::delete('/unit-usaha/{id}', [UnitUsahaController::class, 'destroy']);

        // Kategori Unit Usaha
        Route::post('/kategori-unit-usaha', [ReferenceDataController::class, 'storeKategori']);
        Route::put('/kategori-unit-usaha/{id}', [ReferenceDataController::class, 'updateKategori']);
        Route::delete('/kategori-unit-usaha/{id}', [ReferenceDataController::class, 'destroyKategori']);

        // Divisi
        Route::post('/divisi', [ReferenceDataController::class, 'storeDivisi']);
        Route::put('/divisi/{id}', [ReferenceDataController::class, 'updateDivisi']);
        Route::delete('/divisi/{id}', [ReferenceDataController::class, 'destroyDivisi']);
    });
});