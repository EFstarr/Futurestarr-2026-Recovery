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
    RidersController, // Added from merge

    // SEO & Feeds
    RSSFeedController,
    XmlSitemapController,
    NewsXmlSitemapController,
};

/*
|--------------------------------------------------------------------------
| 1. Public Routes
|--------------------------------------------------------------------------
| These routes are accessible to everyone.
*/

// Use the new HomeController method for the Vite-powered homepage
Route::get('/', [HomeController::class, 'newhome2'])->name('home');

Route::get('/home-more', [HomeController::class, 'homeMore'])->name('home.more');
Route::get('/talent-mall', [TalentMallController::class, 'index'])->name('talent.index');
Route::get('/talent-mall/{slug}', [TalentMallController::class, 'show'])->name('talent-mall.show');

// Unified Public Profile Route using Route Model Binding
Route::get('/profile/{user:public_profile}', [PublicProfileController::class, 'show'])->name('public.profile.show');

// Static Views (Names corrected to fix errors)
Route::view('/about-us', 'about')->name('about-us');
Route::view('/privacy-policy', 'privacy')->name('privacy-policy');
Route::view('/term-conditions', 'terms')->name('term-conditions');
Route::view('/refund-policy', 'refund')->name('refund-policy');
Route::view('/star-search', 'search.index')->name('search.index');
Route::view('/social-buzz', 'social-buzz.index')->name('social-buzz.index');
Route::view('/blog', 'blog.index')->name('blog.index');

// Contact Form
Route::get('/contact-us', [ContactController::class, 'index'])->name('contact-us.index');
Route::post('/contact-us', [ContactController::class, 'store'])->name('contact.store');

// Permanent Redirects for SEO
Route::redirect('/home', '/', 301);
Route::redirect('/public', '/', 301);
Route::redirect('public/index.php/blog/{cat}/{slug}', '/blog/{cat}/{slug}', 301);


/*
|--------------------------------------------------------------------------
| 2. Authentication Routes
|--------------------------------------------------------------------------
*/
Auth::routes(['verify' => true]);

Route::middleware(['auth'])->group(function () {
    Route::get('/email/verify', [VerificationController::class, 'show'])->name('verification.notice');
    Route::get('/email/verify/{id}/{hash}', [VerificationController::class, 'verify'])->middleware('signed')->name('verification.verify');
    Route::post('/email/resend', [VerificationController::class, 'resend'])->name('verification.resend');
});


/*
|--------------------------------------------------------------------------
| 3. Authenticated User Routes (General)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'verified'])->group(function () {
    // Account Management
    Route::get('/delete-account', [CommonuserController::class, 'index'])->name('user.delete-account.view');
    Route::post('/delete-account', [CommonuserController::class, 'deleteAccount'])->name('user.delete-account.submit');

    // Profile Interactions
    Route::post('/profile-visitor', [PublicProfileController::class, 'visitorProfile'])->name('profile.visitor');
    Route::post('/rider/add', [PublicProfileController::class, 'update'])->name('public.profile.rider.add');
    
    // Messaging & Chat
    Route::get('/load-latest-messages', [MessagesController::class, 'getLoadLatestMessages'])->name('messages.latest');
    Route::post('/send-message', [MessagesController::class, 'postSendMessage'])->name('messages.send');
});

/*
|--------------------------------------------------------------------------
| 4. Feature-Specific Routes (Authenticated)
|--------------------------------------------------------------------------
*/
// Buyer Dashboard
Route::prefix('buyer')->name('buyer.')->middleware(['auth', 'buyer'])->group(function () {
    Route::get('/dashboard', [BuyerController::class, 'index'])->name('dashboard');
    Route::view('/edit', 'buyer.edit')->name('edit');
    // ... other buyer dashboard routes
});

// Seller Dashboard
Route::prefix('seller')->name('seller.')->middleware(['auth', 'seller'])->group(function () {
    Route::get('/dashboard', [SellerController::class, 'index'])->name('dashboard');
    // ... other seller dashboard routes
});

// Video, Audio & Live Streaming
Route::middleware(['auth'])->group(function() {
    Route::post('/video/call/status', [AudioVideoController::class, 'updateCallStatus'])->name('video.call.update');
    Route::get('video-call/sender/{user}', [AudioVideoController::class, 'sendVideoCall'])->name('video.call.sender');
    Route::get('video-call/receiver/{user}', [AudioVideoController::class, 'receiveVideoCall'])->name('video.call.receiver');
    Route::get('audio-call/sender/{user}', [AudioVideoController::class, 'sendAudioCall'])->name('audio.call.sender');
    Route::get('audio-call/receiver/{user}', [AudioVideoController::class, 'receiveAudioCall'])->name('audio.call.receiver');
    Route::post('/liveviewer-comment', [PublicProfileController::class, 'visitorStreamComment'])->name('liveviewer-Comment');
});

/*
|--------------------------------------------------------------------------
| 5. Admin Routes
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
    // All routes from your 'routes/admin/routes.php' should be consolidated here.
    // Example:
    Route::get('/dashboard', [App\Http\Controllers\Admin\AdminController::class, 'index'])->name('dashboard');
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
// Stripe Webhook
Route::post('/stripe-callback-status', [App\Http\Controllers\Api\PaymentController::class, 'stripeCallbackStatus']);

// Apple Pay Verification
Route::get('.well-known/apple-developer-merchantid-domain-association.txt', function () {
    return response(config('services.apple_pay.domain_verification_key'))->header('Content-Type', 'text/plain');
});

// Google AdSense OAuth
Route::get('/adsense/authorize', [AdSenseAuthController::class, 'redirect'])->name('adsense.auth');
Route::get('/adsense/callback', [AdSenseAuthController::class, 'callback'])->name('adsense.callback');