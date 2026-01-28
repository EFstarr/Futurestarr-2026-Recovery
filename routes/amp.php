<?php

use Illuminate\Support\Facades\Route;

// AMP Video routes
Route::get('/video/video-calling-storedata', 'BuyerController@videoCallingStoredata')
    ->name('amp.video-calling-storedata');

Route::get('/video/video-calling-cancle', 'BuyerController@videoCallingCancle')
    ->name('amp.video-calling-cancle');

// Add other AMP-specific routes clearly here as needed.

