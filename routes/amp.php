<?php

use Illuminate\Support\Facades\Route;

Route::get('/video/video-calling-storedata', 'BuyerController@videoCallingStoredata')
    ->name('amp.video-calling-storedata');

// Add other AMP-specific routes clearly here as needed.
