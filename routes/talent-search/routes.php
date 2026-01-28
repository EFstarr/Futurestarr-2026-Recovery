<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\TalentSearchController;

/*
|--------------------------------------------------------------------------
| Star Search Routes
|--------------------------------------------------------------------------
|
| These routes handle the "star search" and "talent search" functionalities.
| They are loaded by the RouteServiceProvider within the 'web' middleware
| group.
|
*/

Route::prefix('star-search')->name('search.')->group(function () {

    // The main page for star search, which can optionally be filtered by a slug.
    // e.g., /star-search/actors
    Route::get('/{slug?}', [SearchController::class, 'indexnew'])->name('index');

    // Handles the form submission for a talent search.
    // e.g., POST /star-search/search
    Route::post('/search', [TalentSearchController::class, 'index'])->name('talent');

});
