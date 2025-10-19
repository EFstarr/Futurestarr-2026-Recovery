<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\{
    // Main Controllers
    UserController,
    PublicProfileController,
    TalentCatagoryController, // Corrected spelling
    TalentMallController,
    SocialBuzzController,
    SearchController,
    ContactUsController,
    PasswordController,
    BlogController,

    // Feature Controllers
    AudioVideoController,
    BuyerController,
    SellerController,
    ChatMessageController,
    FloatChatController,
    StripeConnectController,
    TShirtProductController,

    // Payment & Billing
    PaymentController,
    BillingAccountController
};

/*
|--------------------------------------------------------------------------
| API Routes v1
|--------------------------------------------------------------------------
|
| API routes are stateless and prefixed with '/api'. They are loaded
| by the RouteServiceProvider and assigned the "api" middleware group.
|
*/

// Use a single, consolidated Route::group for the v1 API.
Route::prefix('v1')->name('api.v1.')->group(function () {

    /*
    |--------------------------------------------------------------------------
    | Public Routes (No Authentication Required)
    |--------------------------------------------------------------------------
    */
    
    // User Authentication & Registration
    Route::post('login', [UserController::class, 'authenticate'])->name('login');
    Route::post('register', [UserController::class, 'register'])->name('register');
    Route::get('verify/{token}', [UserController::class, 'verifyUser'])->name('verify');

    // Social Login & Callbacks
    Route::post('social-register', [UserController::class, 'socialUserRegister'])->name('social.register');
    Route::get('/apple/redirect', [UserController::class, 'redirectToApple']);
    Route::get('/apple/callback', [UserController::class, 'handleAppleCallback']);
    
    // Password Reset
    Route::post('forgot-password', [PasswordController::class, 'forgotPassword'])->name('password.forgot');
    Route::get('forgot/validate-url/{token}', [PasswordController::class, 'validateURL'])->name('password.validate');
    Route::post('reset-password', [PasswordController::class, 'setNewUserPasswordRq'])->name('password.reset');

    // Public Profiles & Listings
    Route::get('public-profile/{user:public_profile}', [PublicProfileController::class, 'sellerPublicProfile'])->name('public.profile');
    Route::get('trending-list/{user}', [PublicProfileController::class, 'getTrendingsList'])->name('trending.list');
    
    // Marketplace & Talent Mall (Public)
    Route::get('marketplace', [TalentCatagoryController::class, 'futureStarrMarketplace'])->name('marketplace');
    Route::get('category/{id}/detail', [TalentCatagoryController::class, 'categoryById'])->name('category.detail');
    Route::get('talents/{slug}/category', [TalentCatagoryController::class, 'talentsByCategory'])->name('talents.by_category');
    Route::get('talent-mall', [TalentMallController::class, 'index'])->name('talent-mall.index');
    Route::get('talent-mall/product-info/{id}', [TalentMallController::class, 'productInfo'])->name('talent-mall.product-info');

    // Search
    Route::get('star-search', [SearchController::class, 'index'])->name('search.star');
    Route::get('talent-search', [SearchController::class, 'searchTalentMallUser'])->name('search.talent');
    
    // Blogs & Social Buzz (Public)
    Route::get('blogs/{slug?}', [BlogController::class, 'blogs'])->name('blogs.index');
    Route::get('blogs/{category}/{blogId}', [BlogController::class, 'blogById'])->name('blogs.show');
    Route::post('blog-subscribe', [BlogController::class, 'blogSubscribe'])->name('blogs.subscribe');
    Route::get('social-buzz/listing', [SocialBuzzController::class, 'socialBuzz'])->name('social-buzz.listing');
    
    // Contact Us
    Route::post('contact-us', [ContactUsController::class, 'contactUs'])->name('contact');

    /*
    |--------------------------------------------------------------------------
    | Authenticated Routes
    |--------------------------------------------------------------------------
    */
    Route::middleware(['jwt', 'xss', 'activity'])->group(function () {

        // User Account Management
        Route::post('logout', [UserController::class, 'logout'])->name('logout');
        Route::get('user/info', [UserController::class, 'fetchUserInfo'])->name('user.info');
        Route::post('user/picture', [UserController::class, 'updateProfilePicture'])->name('user.picture.update');
        Route::post('user/change-password', [UserController::class, 'changeUserAccountPassword'])->name('user.password.change');
        Route::post('user/delete-account', [UserController::class, 'deleteUserAccount'])->name('user.account.delete');
        Route::get('user/notifications', [UserController::class, 'usernotification'])->name('user.notifications');
        
        // Public Profile Management
        Route::get('user/manage-public-profile', [UserController::class, 'managePublicProfile'])->name('user.public-profile.show');
        Route::post('user/store-public-profile', [UserController::class, 'publicProfileStore'])->name('user.public-profile.store');
        
        // Buyer-Specific Routes
        Route::prefix('buyer')->name('buyer.')->group(function () {
            Route::get('account/details', [UserController::class, 'buyerAccount'])->name('account.details');
            Route::get('products', [BuyerController::class, 'index'])->name('products');
            Route::post('add-comment', [BuyerController::class, 'addCommentToTalent'])->name('comment.add');
        });

        // Seller-Specific Routes
        Route::prefix('seller')->name('seller.')->group(function () {
            Route::get('account/details', [UserController::class, 'sellerAccount'])->name('account.details');
            Route::get('sales', [PublicProfileController::class, 'sellerSale'])->name('sales');
            Route::get('products/{days?}', [PublicProfileController::class, 'SellerProducts'])->name('products');
            Route::post('products', [PublicProfileController::class, 'storeProduct'])->name('products.store');
            Route::put('products', [PublicProfileController::class, 'updateProduct'])->name('products.update');
        });

        // Social & Follower Routes
        Route::get('followers', [SocialBuzzController::class, 'getFollowers'])->name('followers.list');
        Route::post('follow-user', [SocialBuzzController::class, 'followUser'])->name('follow');
        Route::get('unfollow-user/{following}', [UserController::class, 'unfollowUser'])->name('unfollow');
        
        // Payment & Billing Routes
        Route::prefix('billing')->name('billing.')->group(function () {
            Route::get('cards', [BillingAccountController::class, 'index'])->name('cards.index');
            Route::post('cards', [BillingAccountController::class, 'addCard'])->name('cards.store');
            Route::put('cards/{id}', [BillingAccountController::class, 'updateCard'])->name('cards.update');
            Route::delete('cards/{id}', [BillingAccountController::class, 'deleteCard'])->name('cards.delete');
        });

        // Video Calling & Live Streaming
        Route::prefix('calling')->name('calling.')->group(function () {
            Route::post('initiate', [BuyerController::class, 'postCallingApi'])->name('initiate');
            Route::get('status', [BuyerController::class, 'getCallingApi'])->name('status');
            Route::post('reject', [BuyerController::class, 'postRejectCallingApi'])->name('reject');
            Route::post('accept', [BuyerController::class, 'postReceivingApi'])->name('accept');
            Route::post('end', [BuyerController::class, 'videoCallingendcall'])->name('end');
        });
        
        // Chat & Messaging
        Route::prefix('chat')->name('chat.')->group(function () {
            Route::get('messages', [ChatMessageController::class, 'chat'])->name('messages');
            Route::post('messages', [ChatMessageController::class, 'sendMessage'])->name('messages.send');
            Route::get('inbox', [ChatMessageController::class, 'getInboxMessage'])->name('inbox');
            Route::get('contacts', [ChatMessageController::class, 'getAllContact'])->name('contacts');
        });
    });
});

