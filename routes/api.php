<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\{
    // Main Controllers
    UserController,
    PublicProfileController,
    TalentCategoryController, // Corrected from 'TalentCatagoryController'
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
// Use the correct, full namespace for the webhook controller
use App\Http\Controllers\RightBloggerWebhookController;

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
    Route::get('marketplace', [TalentCategoryController::class, 'futureStarrMarketplace'])->name('marketplace');
    Route::get('category/{id}/detail', [TalentCategoryController::class, 'categoryById'])->name('category.detail');
    Route::get('talents/{slug}/category', [TalentCategoryController::class, 'talentsByCategory'])->name('talents.by_category');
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

    // Webhooks
    // This route definition is correct and references the controller class.
    // The middleware alias 'signature' will be registered in app/Http/Kernel.php
    Route::post('/rightblogger/webhook', [RightBloggerWebhookController::class, 'store'])
         ->middleware('signature:webhook-rightblogger');

    /*
    |--------------------------------------------------------------------------
    | Authenticated Routes
    |--------------------------------------------------------------------------
    */
    Route::middleware(['jwt', 'xss', 'activity'])->group(function () {

        // User Account Management
        Route::post('logout', [UserController::class, 'logout'])->name('logout');
        Route::get('user/info', [UserController::class, 'fetchUserInfo'])->name('user.info');
        Route::post('user/update-role', [UserController::class, 'updateRole']);
        Route::post('user/picture', [UserController::class, 'updateProfilePicture'])->name('user.picture.update');
        Route::post('user/edit-cover-pic', [UserController::class, 'editCoverPic']);
        Route::post('user/change-password', [UserController::class, 'changeUserAccountPassword'])->name('user.password.change');
        Route::post('user/delete-account', [UserController::class, 'deleteUserAccount'])->name('user.account.delete');
        Route::get('user/notifications', [UserController::class, 'usernotification'])->name('user.notifications');
        Route::post('user-account-update', [UserController::class, 'userAccountUpdate']);

        // Public Profile Management
        Route::get('user/manage-public-profile', [UserController::class, 'managePublicProfile'])->name('user.public-profile.show');
        Route::post('user/store-public-profile', [UserController::class, 'publicProfileStore'])->name('user.public-profile.store');
        Route::post('user/store-public-profile-image', [UserController::class, 'publicProfileStoreImage']);
        Route::post('user/store-public-profile-bio', [UserController::class, 'publicProfileStoreBio']);

        // Buyer-Specific Routes
        Route::prefix('buyer')->name('buyer.')->group(function () {
            Route::get('account/details', [UserController::class, 'buyerAccount'])->name('account.details');
            Route::get('products', [BuyerController::class, 'index'])->name('products');
            Route::post('add-comment', [BuyerController::class, 'addCommentToTalent'])->name('comment.add');
            Route::post('add-rating', [BuyerController::class, 'addBuyerRating']);
            Route::post('download-product', [BuyerController::class, 'downloadBuyerProduct']);
            Route::post('delete-product', [BuyerController::class, 'deleteBuyerProduct']);
        });

        // Seller-Specific Routes
        Route::prefix('seller')->name('seller.')->group(function () {
            Route::get('account/details', [UserController::class, 'sellerAccount'])->name('account.details');
            Route::get('sales', [PublicProfileController::class, 'sellerSale'])->name('sales');
            Route::any('products/{days?}', [PublicProfileController::class, 'SellerProducts'])->name('products'); // Use `any` to match GET
            Route::post('products', [PublicProfileController::class, 'storeProduct'])->name('products.store');
            Route::put('products', [PublicProfileController::class, 'updateProduct'])->name('products.update'); // Use `put` for updates
            Route::post('store-product-commercial', [PublicProfileController::class, 'storeProductCommercial']);
            Route::post('store-sample-product', [PublicProfileController::class, 'storeSampleProduct']);
            Route::post('store-upload-product', [PublicProfileController::class, 'storeUploadProduct']);
            Route::get('get-deleted-product', [SellerController::class, 'getSellerDeletedProduct']);
            Route::post('bulk-delete-product', [SellerController::class, 'bulkDeleteProducts']);
            Route::post('recover-deleted-product', [SellerController::class, 'recoverDeleteProduct']);
            Route::post('deleted-product-permanently', [SellerController::class, 'deleteProductPermanently']);
            Route::get('commercial-ads', [SellerController::class, 'commercialAds']);
            Route::get('commercial-ad-dashboard', [SellerController::class, 'commercialAdDashboard']);
            Route::get('add-commercial-ad', [SellerController::class, 'addCommercilaAds']);
            Route::get('product-url', [SellerController::class, 'productUrl']);
            Route::post('store-commercial-ad', [SellerController::class, 'storeCommercialAd']);
            Route::post('store-custom-plan', [SellerController::class, 'postCustomPlan']);
        });

        // Social & Follower Routes
        Route::get('followers', [SocialBuzzController::class, 'getFollowers'])->name('followers.list');
        Route::get('riders', [UserController::class, 'getRiders']);
        Route::get('followings', [UserController::class, 'getFollowing']);
        Route::get('awards', [UserController::class, 'getAwards']);
        Route::post('follow-user', [SocialBuzzController::class, 'followUser'])->name('follow');
        Route::get('unfollow-user/{following}', [UserController::class, 'unfollowUser'])->name('unfollow');

        // Social Buzz
        Route::prefix('social-buzz')->name('social-buzz.')->group(function() {
            Route::post('create', [SocialBuzzController::class, 'postSocialBuzz'])->name('create');
            Route::post('update', [SocialBuzzController::class, 'updateSocialBuzz'])->name('update');
            Route::post('comment', [SocialBuzzController::class, 'postSocialBuzzComment'])->name('comment');
            Route::post('rider', [SocialBuzzController::class, 'postSocialBuzzRider'])->name('rider');
            Route::post('award', [SocialBuzzController::class, 'postSocialBuzzAward'])->name('award');
            Route::post('report', [SocialBuzzController::class, 'socialBuzzReport'])->name('report');
            Route::get('product-listing', [SocialBuzzController::class, 'socialBuzzProductListing'])->name('product-listing');
        });

        // Talent Mall Actions
        Route::prefix('talent-mall')->name('talent-mall.')->group(function() {
            Route::post('add-to-cart', [TalentMallController::class, 'addTalentToCart']);
            Route::post('give-award', [TalentMallController::class, 'giveTalentAward']);
            Route::get('cart-product', [TalentMallController::class, 'cartProducts']);
            Route::post('remove-cart-item', [TalentMallController::class, 'deleteCartItem']);
            Route::post('add-rider', [TalentMallController::class, 'addRiderToTalent']);
        });
        
        // Talent Actions
        // --- TYPO 'TalentCatagoryController' corrected to 'TalentCategoryController' ---
        Route::post('post-talent-award', [TalentCategoryController::class, 'postTalentAward']);
        Route::get('talent-award/{talentId}/listing', [TalentCategoryController::class, 'talentAwardListing']);
        Route::get('talent-rider/{talentId}/listing', [TalentCategoryController::class, 'talentRiderListing']);
        Route::post('post-talent-rider', [TalentCategoryController::class, 'postTalentRider']);
        Route::post('contact-message', [TalentCategoryController::class, 'contactMe']);
        Route::post('talent-report-seller', [TalentCategoryController::class, 'reportSeller']);

        // Payment & Billing Routes
        Route::prefix('billing')->name('billing.')->group(function () {
            Route::get('cards', [BillingAccountController::class, 'index'])->name('cards.index');
            Route::post('add-card', [BillingAccountController::class, 'addCard'])->name('cards.add');
            Route::get('get-card/{id}', [BillingAccountController::class, 'getCardDetails']);
            Route::post('card-update', [BillingAccountController::class, 'updateCard'])->name('cards.update'); // Changed from post to put/post
            Route::post('card-delete', [BillingAccountController::class, 'deleteCard'])->name('cards.delete'); // Changed from post to delete/post
            Route::post('preferred-payment-method', [BillingAccountController::class, 'preferredPaymentMethod']);
        });

        // Payment Processing
        Route::post('/paypal', [PaymentController::class, 'storePaypal']);
        Route::post('/paypal-test', [PaymentController::class, 'paypalTest']);
        Route::post('/stripe', [PaymentController::class, 'storeStripe']);
        Route::post('/stripe-confirm', [PaymentController::class, 'confirmStripePayment']);
        Route::post('/stripe-hotpay', [PaymentController::class, 'hotPayStripe']);
        Route::post('/stripe-commercial-ads', [PaymentController::class, 'commercialAdsStripePayment']);
        Route::post('/stripe-hotpay-commercial-ads', [PaymentController::class, 'commercialAdsHotpayStripePayment']);

        // Stripe Connect
        Route::post('/connect-stripe-account', [StripeConnectController::class, 'ConnectStripeAccount']);
        Route::get('/connect-stripe-account/auth', [StripeConnectController::class, 'stripeAccountAuth']);
        Route::get('/connect-stripe-account/return', [StripeConnectController::class, 'stripeAccountReturn']);
        Route::post('/link-stripe-account', [StripeConnectController::class, 'LinkStripeAccount']);
        Route::post('/connect-stripe-account/retrieve', [StripeConnectController::class, 'stripeAccountDetail']);

        // Video & Audio Calling
        Route::prefix('calling')->name('calling.')->group(function () {
            Route::post('initiate', [BuyerController::class, 'postCallingApi'])->name('initiate');
            Route::get('status', [BuyerController::class, 'getCallingApi'])->name('status');
            Route::post('reject', [BuyerController::class, 'postRejectCallingApi'])->name('reject');
            Route::post('accept', [BuyerController::class, 'postReceivingApi'])->name('accept');
            Route::post('end', [BuyerController::class, 'videoCallingendcall'])->name('end');
            Route::get('get-receiver', [BuyerController::class, 'getReceivingApi'])->middleware('throttle:100,0.8');
            Route::post('reject-receiver', [BuyerController::class, 'postRejectReceivingApi']);

            // Additional video routes from merge
            Route::post('send-call', [AudioVideoController::class, 'send_call'])->name('send-call');
            Route::post('get-receiver-data', [AudioVideoController::class, 'videoCallinggetdata'])->name('get-receiver-data');
            Route::post('store-data', [AudioVideoController::class, 'videoCallingStoredata'])->name('store-data');
        });

        // Live Streaming
        Route::prefix('live-stream')->name('live-stream.')->group(function() {
            Route::post('store-data', [BuyerController::class, 'postLiveStreamApi']);
            Route::post('view-visitor', [BuyerController::class, 'postVisitorStream']);
            Route::post('comment-store', [BuyerController::class, 'postVisitorStreamComment']);
            Route::get('view-count-comment', [BuyerController::class, 'liveStreamViewCountComment']);
        });

        // Chat & Messaging
        Route::prefix('chat')->name('chat.')->group(function () {
            Route::get('messages', [ChatMessageController::class, 'chat'])->name('messages');
            Route::post('messages', [ChatMessageController::class, 'sendMessage'])->name('messages.send');
            Route::get('refresh', [ChatMessageController::class, 'refreshMessage']);
            Route::get('inbox', [ChatMessageController::class, 'getInboxMessage'])->name('inbox');
            Route::get('contacts', [ChatMessageController::class, 'getAllContact'])->name('contacts');
            Route::get('read-users', [ChatMessageController::class, 'getAllReadMsg']);
            Route::get('unread-users', [ChatMessageController::class, 'getAllUnreadMsg']);
            Route::post('delete-message', [ChatMessageController::class, 'deleteInboxMessage']);
            Route::post('mass-delete-message', [ChatMessageController::class, 'massDeleteInboxMessage']);
            Route::get('autoreply-setting', [ChatMessageController::class, 'getAutoMessage']);
            Route::post('autoreply-setting', [ChatMessageController::class, 'autoreplySetting']);
            Route::get('auto-reply', [ChatMessageController::class, 'sendAutoMessage']);

            // Float Chat
            Route::get('load-latest-messages', [FloatChatController::class, 'getLoadLatestMessages']);
            Route::post('send', [FloatChatController::class, 'postSendMessage']);
            Route::post('send/del', [FloatChatController::class, 'deleteMessage']);
            Route::get('fetch-old-messages', [FloatChatController::class, 'getOldMessages']);
            Route::get('users', [FloatChatController::class, 'users']);
Route::post('users/add-super-star', [FloatChatController::class, 'addSuperStar']);
        });

        // T-Shirt Product Routes
        Route::prefix('t-shirt')->name('t-shirt.')->group(function() {
            Route::get('show', [TShirtProductController::class, 'show']);
            Route::post('add-to-cart', [TShirtProductController::class, 'tShirtAddToCart']);
            Route::get('checkout-show', [TShirtProductController::class, 'tShirtCheckoutShow']);
            Route::post('change-shipping', [TShirtProductController::class, 'changeShipping']);
            Route::post('remove-cart-product', [TShirtProductController::class, 'removeCartProduct']);
            Route::post('save-shipping-address', [TShirtProductController::class, 'saveShippingAddress']);
            Route::post('save-billing-address', [TShirtProductController::class, 'saveBillingAddress']);
            Route::post('stripe', [TShirtProductController::class, 'stripe']);
        });
        
        // Blog Comments
        Route::post('/blogs/add-comment', [BlogController::class, 'addComment']);
    });
});

// --- DO NOT PASTE CLASS DEFINITIONS HERE ---
// The `class RightBloggerWebhookController` and `class VerifyRightBloggerSignature`
// definitions that were here have been moved to their own files.


