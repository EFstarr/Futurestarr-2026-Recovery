<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\{
    HomeController,
    SearchController,
    ContactController,
    PublicProfileController,
    TalentMallController,
    CommonuserController,
    Auth\VerificationController,
    AdSenseAuthController,
    CartController,
    PaypalController,
    PaymentController,
    BillingAccountController,
    SellerController,
    BuyerController,
    MessagesController,
    AudioVideoController,
    RidersController,
    RSSFeedController,
    XmlSitemapController,
    NewsXmlSitemapController,
    ApplePayController, // Added to fix route caching
};

/*
|--------------------------------------------------------------------------
| 1. Public Routes
|--------------------------------------------------------------------------
*/

// Homepage
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/home-more', [HomeController::class, 'homeMore'])->name('home.more');

// Talent Mall (Consolidated Group)
Route::controller(TalentMallController::class)->prefix('talent-mall')->name('talent.')->group(function () {
    Route::get('/', 'index')->name('index');      // Name: talent.index
    Route::get('/{slug}', 'show')->name('show');  // Name: talent.show
});

// Unified Public Profile Route
Route::get('/profile/{user:public_profile}', [PublicProfileController::class, 'show'])->name('public.profile.show');

// Static Views
Route::view('/about-us', 'about')->name('about-us');
Route::view('/privacy-policy', 'privacy')->name('privacy-policy');
Route::view('/term-conditions', 'terms')->name('term-conditions');
Route::view('/refund-policy', 'refund')->name('refund-policy');
Route::view('/star-search', 'search.index')->name('search.index');
Route::view('/social-buzz', 'social-buzz.index')->name('social-buzz.index');
Route::view('/blog', 'blog.index')->name('blog.index');

// Contact Form
Route::controller(ContactController::class)->prefix('contact-us')->name('contact.')->group(function () {
    Route::get('/', 'index')->name('index');
    Route::post('/', 'store')->name('store');
});

// Permanent Redirects (SEO)
Route::redirect('/home', '/', 301);
Route::redirect('/public', '/', 301);
Route::redirect('public/index.php/blog/{cat}/{slug}', '/blog/{cat}/{slug}', 301);

/*
|--------------------------------------------------------------------------
| 2. Authentication & Verification
|--------------------------------------------------------------------------
*/
Auth::routes(['verify' => true]);

Route::middleware(['auth'])->group(function () {
    Route::get('/email/verify', [VerificationController::class, 'show'])->name('verification.notice');
    Route::get('/email/verify/{id}/{hash}', [VerificationController::class, 'verify'])->middleware('signed')->name('verification.verify');
    Route::post('/email/resend', [VerificationController::class, 'resend'])->name('verification.resend');
});

// Google AdSense OAuth
Route::controller(AdSenseAuthController::class)->prefix('adsense')->name('adsense.')->group(function () {
    Route::get('/authorize', 'redirect')->name('auth');
    Route::get('/callback', 'callback')->name('callback');
});

/*
|--------------------------------------------------------------------------
| 3. Authenticated User Routes
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'verified'])->group(function () {
    
    // Account Management
    Route::controller(CommonuserController::class)->group(function () {
        Route::get('/delete-account', 'index')->name('user.delete-account.view');
        Route::post('/delete-account', 'deleteAccount')->name('user.delete-account.submit');
    });

    // Profile Actions
    Route::post('/profile-visitor', [PublicProfileController::class, 'visitorProfile'])->name('profile.visitor');
    Route::post('/rider/add', [PublicProfileController::class, 'update'])->name('public.profile.rider.add');
    Route::post('/image-upload', [SellerController::class, 'imageUpload'])->name('image.upload');

    // Messaging System
    Route::controller(MessagesController::class)->group(function () {
        Route::get('/load-latest-messages', 'getLoadLatestMessages')->name('messages.latest');
        Route::post('/send-message', 'postSendMessage')->name('messages.send');
    });
});

/*
|--------------------------------------------------------------------------
| 4. Feature-Specific Routes
|--------------------------------------------------------------------------
*/

// Buyer Dashboard
Route::prefix('buyer')->name('buyer.')->middleware(['auth', 'buyer'])->group(function () {
    Route::get('/dashboard', [BuyerController::class, 'index'])->name('dashboard');
    Route::view('/edit', 'buyer.edit')->name('edit');
    Route::view('/billing-account', 'buyer.billing-account')->name('billing.account');
    Route::view('/public-profile', 'buyer.public-profile-view')->name('public-profile-view');
    Route::view('/change-password', 'buyer.change-password')->name('changePassword');
    
    // Shopping Cart
    Route::controller(CartController::class)->group(function () {
        Route::get('/shopping-cart', 'index')->name('cart.index');
        Route::post('/shopping-cart', 'storeStripe')->name('cart.store');
        Route::delete('/shopping-cart', 'deleteCartItem')->name('cart.delete');
    });
});

// Seller Dashboard
Route::prefix('seller')->name('seller.')->middleware(['auth', 'seller'])->group(function () {
    Route::get('/dashboard', [SellerController::class, 'index'])->name('dashboard');
    Route::view('/edit', 'seller.edit')->name('edit');
    Route::view('/change-password', 'seller.change-password')->name('changePassword');
});

// Video, Audio & Live Streaming
Route::prefix('video')->name('video.')->middleware(['auth'])->group(function() {
    
    // API
    Route::post('/call/status', [AudioVideoController::class, 'updateCallStatus'])->name('call.update');
    
    // Call Views
    Route::controller(AudioVideoController::class)->group(function () {
        Route::get('/call/sender/{user}', 'sendVideoCall')->name('call.sender');
        Route::get('/call/receiver/{user}', 'receiveVideoCall')->name('call.receiver');
        Route::get('/audio/sender/{user}', 'sendAudioCall')->name('audio.sender');
        Route::get('/audio/receiver/{user}', 'receiveAudioCall')->name('audio.receiver');
    });

    // Live Streaming
    Route::post('/liveviewer-comment', [PublicProfileController::class, 'visitorStreamComment'])->name('live.comment');
    Route::get('/live-stream/start/{user}', [AudioVideoController::class, 'liveStreamStart'])->name('livestream.start');
    Route::get('/live-stream/view/{user}', [AudioVideoController::class, 'liveStreamView'])->name('livestream.view');
});

/*
|--------------------------------------------------------------------------
| 5. Admin Routes
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
    Route::get('/dashboard', [App\Http\Controllers\Admin\AdminController::class, 'index'])->name('dashboard');
});

/*
|--------------------------------------------------------------------------
| 6. SEO & Feeds
|--------------------------------------------------------------------------
*/
Route::get('sitemap.xml', [XmlSitemapController::class, 'index']);
Route::get('news-sitemap.xml', [NewsXmlSitemapController::class, 'index']);
Route::get('feed', [RSSFeedController::class, 'index']);

/*
|--------------------------------------------------------------------------
| 7. Webhooks & Verification
|--------------------------------------------------------------------------
*/
Route::post('/stripe-callback-status', [App\Http\Controllers\Api\PaymentController::class, 'stripeCallbackStatus']);

// Apple Pay Verification (Uses Controller to allow Route Caching)
Route::get('/.well-known/apple-developer-merchantid-domain-association', [ApplePayController::class, 'verify'])->name('apple-pay.verify');
