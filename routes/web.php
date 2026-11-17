<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UnitUsahaPageController;

Route::get('/', function () {
    return redirect()->route('dashboard');
});

Route::view('/dashboard', 'dashboard.index')
    ->name('dashboard');

Route::get('/unit-usaha', function () {
    return view('unit-usaha.index');
})->name('unit-usaha.index');

Route::get('/unit-usaha/create', [
    UnitUsahaPageController::class,
    'create'
])->name('unit-usaha.create');

Route::post('/unit-usaha', [
    UnitUsahaPageController::class,
    'store'
])->name('unit-usaha.store');

Route::get('/unit-usaha/data', [
    UnitUsahaPageController::class,
    'data'
])->name('unit-usaha.data');
