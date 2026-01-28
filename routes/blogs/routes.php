<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Blog Routes
|--------------------------------------------------------------------------
|
| Organized blog-related routes for viewing, posting, commenting,
| and legacy redirects. Compatible with BLOT module structure.
|
*/

Route::prefix('blog')->group(function () {
    // 🎯 Blog index or detailed view fallback
    Route::get('/', 'BlogController@index')->name('blog.index');

    // 🔁 Canonical blog detail route (category + ID)
    Route::get('/{category}/{blogId}', 'BlogController@singleDetailedRq')
         ->where(['category' => '[A-Za-z0-9\-]+', 'blogId' => '[0-9]+'])
         ->name('blog.detailed');

    // ✉️ Blog email subscriptions
    Route::match(['get', 'post'], '/subscribe', 'BlogController@store')
         ->name('blog.subscribe.store');
});

// 🧭 Legacy redirect to clean route
Route::get('public/index.php/blog/{category}/{blogId}', function ($category, $blogId) {
    return redirect("/blog/{$category}/{$blogId}", 301);
});

// 💬 Blog comment submission
Route::any('/blogComment', 'CommentController@index')->name('comment.blog');

// 📝 Blog post creation UI
Route::get('/blog-post', 'BlogController@blogPostpage')->name('blog.post');

// ✅ Blog post submission (admin/creator flow)
Route::post('/blog-post-create', 'BlogController@blogPostpageCreate')->name('blog.post-create');
