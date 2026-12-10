<?php

use App\Http\Controllers\ElectionController;
use Illuminate\Support\Facades\Route;

Route::controller(ElectionController::class)->group(function () {

    Route::get('/', 'index')->name('home');

    Route::get('/polling-unit-results', 'pollingUnitResults')
        ->name('polling.results');

    Route::get('/lga-results', 'lgaResults')
        ->name('lga.results');

    Route::get('/polling-units/create', 'create')
        ->name('polling.create');

    Route::post('/polling-units', 'store')
        ->name('polling.store');

});
