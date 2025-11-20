<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\{
    // Core & Public
    HomeController,
    SearchController,
    ContactController,
    PublicProfileController,
    TalentMallController,
    CommonuserController,

    // Authentication
    Auth\VerificationController,
    AdSenseAuthController,

    // E-Commerce & Payments
    CartController,
    PaypalController,
    PaymentController,
    BillingAccountController,
    
    // Features
    SellerController,
    BuyerController,
    MessagesController,
    AudioVideoController,
    RidersController,

    // SEO & Feeds
    RSSFeedController,
    XmlSitemapController,
    NewsXmlSitemapController,
};

/*
|--------------------------------------------------------------------------
| 1. Public Routes
|--------------------------------------------------------------------------
| These routes are accessible to everyone (guests and authenticated users).
*/

// Homepage (Using the new Vite-compatible method)
Route::get('/', [HomeController::class, 'newhome2'])->name('home');
Route::get('/home-more', [HomeController::class, 'homeMore'])->name('home.more');

// Talent Mall
Route::controller(TalentMallController::class)->prefix('talent-mall')->name('talent.')->group(function () {
    Route::get('/', 'index')->name('index');
    Route::get('/{slug}', 'show')->name('show');
});

// Public Profiles (Unified Route)
Route::get('/profile/{user:public_profile}', [PublicProfileController::class, 'show'])->name('public.profile.show');

// Static Pages
Route::view('/about-us', 'about')->name('about-us');
Route::view('/privacy-policy', 'privacy')->name('privacy-policy');
Route::view('/term-conditions', 'terms')->name('term-conditions');
Route::view('/refund-policy', 'refund')->name('refund-policy');

// Features
Route::view('/star-search', 'search.index')->name('search.index');
Route::view('/social-buzz', 'social-buzz.index')->name('social-buzz.index');
Route::view('/blog', 'blog.index')->name('blog.index');

// Contact Form
Route::controller(ContactController::class)->prefix('contact-us')->name('contact.')->group(function () {
    Route::get('/', 'index')->name('index'); // Route name: contact.index
    Route::post('/', 'store')->name('store'); // Route name: contact.store
});

// Permanent Redirects (SEO)
Route::redirect('/home', '/', 301);
Route::redirect('/public', '/', 301);
Route::redirect('public/index.php/blog/{cat}/{slug}', '/blog/{cat}/{slug}', 301);

/*
|--------------------------------------------------------------------------
| 2. Authentication & Verification Routes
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
| 3. Authenticated User Routes (General)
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
| 4. Feature-Specific Routes (Authenticated)
|--------------------------------------------------------------------------
*/

// Buyer Dashboard
Route::prefix('buyer')->name('buyer.')->middleware(['auth', 'buyer'])->group(function () {
    Route::get('/dashboard', [BuyerController::class, 'index'])->name('dashboard'); // Assuming index serves dashboard
    Route::view('/edit', 'buyer.edit')->name('edit');
    // Add other buyer routes here...
});

// Seller Dashboard
Route::prefix('seller')->name('seller.')->middleware(['auth', 'seller'])->group(function () {
    Route::get('/dashboard', [SellerController::class, 'index'])->name('dashboard');
    // Add other seller routes here...
});

// Video, Audio & Live Streaming (Consolidated)
Route::prefix('video')->name('video.')->middleware(['auth'])->group(function() {
    
    // Call Status API
    Route::post('/call/status', [AudioVideoController::class, 'updateCallStatus'])->name('call.update');
    
    // Call Views (Sender/Receiver)
    Route::controller(AudioVideoController::class)->group(function () {
        Route::get('/call/sender/{user}', 'sendVideoCall')->name('call.sender');
        Route::get('/call/receiver/{user}', 'receiveVideoCall')->name('call.receiver');
        // Note: Audio calls can reuse the same views or separate methods if needed
        Route::get('/audio/sender/{user}', 'sendAudioCall')->name('audio.sender');
        Route::get('/audio/receiver/{user}', 'receiveAudioCall')->name('audio.receiver');
    });

    // Live Streaming
    Route::post('/liveviewer-comment', [PublicProfileController::class, 'visitorStreamComment'])->name('live.comment');
});

/*
|--------------------------------------------------------------------------
| 5. Admin Routes
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
    Route::get('/dashboard', [App\Http\Controllers\Admin\AdminController::class, 'index'])->name('dashboard');
    // Note: Detailed admin routes are best kept in 'routes/admin/routes.php' 
    // and loaded via RouteServiceProvider to keep this file clean.
});

/*
|--------------------------------------------------------------------------
| 6. SEO, Sitemaps & Feeds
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

Route::get('.well-known/apple-developer-merchantid-domain-association.txt', function () {
    return response(config('services.apple_pay.domain_verification_key'))
        ->header('Content-Type', 'text/plain');
});
