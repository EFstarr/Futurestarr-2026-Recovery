<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\{
    AdminController,
    BlogController,
    BlogCommentController,
    UserController,
    PageController,
    EmailController,
    SeoController,
    SupportChatController,
    SupportChatGuestController,
    StarSearchCategoriesController,
    SiteConfigController,
    ProductController
};

/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
|
| All routes for the admin dashboard. They are automatically prefixed with
| '/admin' and the name 'admin.'. All routes in this file are protected
| by the 'auth', 'admin', and 'xss' middleware.
|
*/

Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin', 'xss'])->group(function () {

    // Dashboard & Core Admin
    Route::get('/dashboard', [AdminController::class, 'index'])->name('dashboard');
    Route::get('/dashboard-social-share', [AdminController::class, 'create'])->name('dashboard-social-share');
    Route::get('/change-password', [AdminController::class, 'change_password'])->name('change-password');
    Route::post('/update-password', [AdminController::class, 'update_password'])->name('update-password');

    // Global Notifications
    Route::get('/message-send', [AdminController::class, 'notificationSendAlluser'])->name('notification.create');
    Route::post('/message-send', [AdminController::class, 'notificationSendAll_user'])->name('notification.send');

    // Blog Management
    Route::prefix('blog')->name('blog.')->group(function () {
        Route::get('/', [BlogController::class, 'index'])->name('index');
        Route::get('/create', [BlogController::class, 'create'])->name('create');
        Route::post('/store', [BlogController::class, 'store'])->name('store');
        Route::get('/edit/{id}', [BlogController::class, 'edit'])->name('edit');
        Route::post('/update/{id}', [BlogController::class, 'tinyblogUpdate'])->name('update');
        Route::post('/delete-blog/{id}', [BlogController::class, 'destroy'])->name('delete');
        Route::post('/bulk-delete', [BlogController::class, 'bulk_delete'])->name('bulk-delete');
        
        // Status & Roles
        Route::get('blog-role', [BlogController::class, 'blog_role'])->name('role');
        Route::post('/approve/{id}', [BlogController::class, 'approve'])->name('approve');
        Route::post('/unapprove/{id}', [BlogController::class, 'unapprove'])->name('unapprove');

        // Tags
        Route::get('/tags', [BlogController::class, 'tags'])->name('tags.index');
        Route::get('/tags/create', [BlogController::class, 'create_tag'])->name('tags.create');
        Route::post('/tags/store', [BlogController::class, 'store_tag'])->name('tags.store');
        
        // Comments
        Route::get('/comments', [BlogCommentController::class, 'index'])->name('comments.index');
        Route::post('/comments/status/{blogId}', [BlogCommentController::class, 'update'])->name('comments.status');
    });

    // User Management
    Route::prefix('users')->name('users.')->group(function () {
        Route::get('/', [UserController::class, 'index'])->name('index');
        Route::post('/deactivate/{id}', [UserController::class, 'userDeactive'])->name('deactivate');
        Route::post('/activate/{id}', [UserController::class, 'userStatusActive'])->name('activate');
        Route::get('/monthly-signups', [UserController::class, 'create'])->name('monthly-signups');
    });

    // Page & Talent Management
    Route::prefix('pages')->name('pages.')->group(function () {
        Route::get('/talent-approval', [PageController::class, 'index'])->name('talent-approval');
        Route::post('/talent-approval', [PageController::class, 'store'])->name('talent.store');
        Route::post('/delete-product/{id}', [PageController::class, 'destroy'])->name('talent.delete');
        Route::post('/talent-bulk-delete', [PageController::class, 'bulk_delete'])->name('talent.bulk-delete');
    });
    
    // Email Management
    Route::prefix('email')->name('email.')->group(function () {
        Route::get('/monthly', [EmailController::class, 'index'])->name('monthly');
        Route::get('/compose', [EmailController::class, 'create'])->name('compose');
        Route::post('/send-email', [EmailController::class, 'store'])->name('send');
    });

    // SEO Management
    Route::prefix('seo')->name('seo.')->group(function () {
        Route::get('/dashboard', [SeoController::class, 'index'])->name('index');
        Route::get('/setting', [SeoController::class, 'create'])->name('setting');
        Route::post('/store', [SeoController::class, 'store'])->name('store');
        Route::get('/edit/{id}', [SeoController::class, 'edit'])->name('edit');
        Route::post('/update/{id}', [SeoController::class, 'update'])->name('update');
    });

    // Support Chat
    Route::prefix('chat_support')->name('chat.')->group(function () {
        Route::get('/', [SupportChatController::class, 'index'])->name('support');
        Route::get('api/get-unread/{receiver_id}/{sender_id}', [SupportChatController::class, 'getUnreadMessages'])->name('get.unread');
        Route::get('api/get-chat/{receiver_id}/{sender_id}', [SupportChatController::class, 'getChatMessages'])->name('get.messages');
        Route::post('api/send/message', [SupportChatController::class, 'store'])->name('message.store');
    });
    
    // Guest Support Chat
    Route::prefix('guest_chat_support')->name('guest.chat.')->group(function () {
        Route::get('/', [SupportChatGuestController::class, 'index'])->name('support');
        Route::get('api/get-unread/{receiver_id}/{sender_id}', [SupportChatGuestController::class, 'getUnreadMessages'])->name('get.unread');
        Route::get('api/get-chat/{receiver_id}/{sender_id}', [SupportChatGuestController::class, 'getChatMessages'])->name('get.messages');
        Route::post('api/send/message', [SupportChatGuestController::class, 'store'])->name('message.store');
    });

    // Star Search Categories
    Route::prefix('starr-search-category')->name('starr-search.')->group(function () {
        Route::get('/', [StarSearchCategoriesController::class, 'index'])->name('categories');
        Route::get('/{id}', [StarSearchCategoriesController::class, 'edit'])->name('edit');
        Route::post('/{id}', [StarSearchCategoriesController::class, 'update'])->name('update');
    });

    // Site Configuration
    Route::prefix('site-config')->name('site-config.')->group(function () {
        Route::get('/', [SiteConfigController::class, 'index'])->name('index');
        Route::post('/store', [SiteConfigController::class, 'store'])->name('store');
    });

    // Product Management
    Route::prefix('product')->name('product.')->group(function () {
        Route::get('/', [ProductController::class, 'index'])->name('index');
        Route::get('/create', [ProductController::class, 'create'])->name('create');
        Route::post('/', [ProductController::class, 'store'])->name('store');
        Route::get('/edit/{id}', [ProductController::class, 'edit'])->name('edit');
        Route::post('product-update', [ProductController::class, 'update'])->name('update');
        Route::get('product-delete/{id}', [ProductController::class, 'destroy'])->name('delete');
        Route::get('/media-upload', [ProductController::class, 'mediaUpload'])->name('media');
        Route::post('/media-upload', [ProductController::class, 'mediaUploadStore'])->name('mediastore');
        Route::post('publish', [ProductController::class, 'publish'])->name('publish');
    });
});
