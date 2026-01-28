<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\ApplePayController;
use App\Http\Controllers\AudioVideoController;
use App\Http\Controllers\BuyerController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CommonuserController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MessagesController;
use App\Http\Controllers\NewsXmlSitemapController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\RSSFeedController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\SellerController;
use App\Http\Controllers\TalentMallController;
use App\Http\Controllers\XmlSitemapController;

/*
|--------------------------------------------------------------------------
| Public Pages (Ziggy-aligned + legacy-safe)
|--------------------------------------------------------------------------
*/

Route::get('/', [HomeController::class, 'index'])->name('home');

/*
|--------------------------------------------------------------------------
| Starr Search (legacy Blade + Vue compatible)
|--------------------------------------------------------------------------
| - GET /search            => category directory (legacy Blade)
| - GET /search/{slug}     => category landing page (legacy Blade)
| - GET /search/{slug} AJAX => search-ajax partial (legacy)
| - POST /search           => dropdown live search (Vue)
|
| Keep one canonical name for GET:
| - search.index
|
| Keep one canonical name for POST:
| - search.store
*/

Route::get('/search/{slug?}', [SearchController::class, 'index'])->name('search.index');
Route::post('/search', [SearchController::class, 'search'])->name('search.store');

/*
|--------------------------------------------------------------------------
| Header links (keep these stable for Ziggy/Vue)
|--------------------------------------------------------------------------
| Confirmed Blade views exist for blog + social-buzz.
*/

Route::view('/blog', 'blog.index')->name('blog.index');
Route::view('/social-buzz', 'social-buzz.index')->name('social-buzz.index');

/*
| Starr Search top-level page is /star-search in your nav.
| You do NOT have resources/views/star-search/index.blade.php, so don't Route::view() it.
| Keep Inertia fallback so the named route exists and doesn't 500.
*/
Route::get('/star-search', fn () => Inertia::render('StarrSearch'))->name('star-search.index');

// Talent Mall
Route::get('/talent-mall', [TalentMallController::class, 'index'])->name('talent.index');

/*
|--------------------------------------------------------------------------
| Static Pages (Blade)
|--------------------------------------------------------------------------
*/

Route::view('/about-us', 'about')->name('about-us');
Route::view('/privacy-policy', 'privacy')->name('privacy-policy');
Route::view('/term-conditions', 'terms')->name('term-conditions');
Route::view('/refund-policy', 'refund')->name('refund-policy');

/*
|--------------------------------------------------------------------------
| Contact (Canonical names for Ziggy/Vue)
|--------------------------------------------------------------------------
*/

Route::get('/contact-us', [ContactController::class, 'index'])->name('contact.index');
Route::post('/contact-us', [ContactController::class, 'store'])->name('contact.store');

/*
|--------------------------------------------------------------------------
| Contact (Legacy route-name aliases during migration)
|--------------------------------------------------------------------------
| Preserves old route('contact-us.*') calls without duplicating /contact-us.
*/

Route::get('/contact', fn () => redirect()->route('contact.index'))->name('contact-us.index');
Route::post('/contact', fn () => abort(404))->name('contact-us.store');

/*
|--------------------------------------------------------------------------
| Auth
|--------------------------------------------------------------------------
*/

Auth::routes(['verify' => true]);

/*
|--------------------------------------------------------------------------
| Authenticated / Verified Common
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/delete-account', [CommonuserController::class, 'index'])->name('user.delete-account.view');
    Route::post('/delete-account', [CommonuserController::class, 'deleteAccount'])->name('user.delete-account.submit');

    Route::post('/image-upload', [SellerController::class, 'imageUpload'])->name('image.upload');

    Route::get('/load-latest-messages', [MessagesController::class, 'getLoadLatestMessages'])->name('messages.latest');
    Route::post('/send-message', [MessagesController::class, 'postSendMessage'])->name('messages.send');
});

/*
|--------------------------------------------------------------------------
| Buyer Dashboard
|--------------------------------------------------------------------------
*/

Route::prefix('buyer')->name('buyer.')->middleware(['auth', 'buyer'])->group(function () {
    Route::get('/dashboard', [BuyerController::class, 'index'])->name('dashboard');

    Route::view('/edit', 'buyer.edit')->name('edit');
    Route::view('/billing-account', 'buyer.billing-account')->name('billing.account');
    Route::view('/public-profile', 'buyer.public-profile-view')->name('public-profile-view');
    Route::view('/change-password', 'buyer.change-password')->name('changePassword');

    Route::get('/shopping-cart', [CartController::class, 'index'])->name('cart.index');
    Route::post('/shopping-cart', [CartController::class, 'storeStripe'])->name('cart.store');
    Route::delete('/shopping-cart', [CartController::class, 'deleteCartItem'])->name('cart.delete');
});

/*
|--------------------------------------------------------------------------
| Seller Dashboard
|--------------------------------------------------------------------------
*/

Route::prefix('seller')->name('seller.')->middleware(['auth', 'seller'])->group(function () {
    Route::get('/dashboard', [SellerController::class, 'index'])->name('dashboard');

    Route::view('/edit', 'seller.edit')->name('edit');
    Route::view('/change-password', 'seller.change-password')->name('changePassword');
});

/*
|--------------------------------------------------------------------------
| Admin
|--------------------------------------------------------------------------
*/

Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
    Route::get('/dashboard', [AdminController::class, 'index'])->name('dashboard');
});

/*
|--------------------------------------------------------------------------
| Video / Calls
|--------------------------------------------------------------------------
*/

Route::prefix('video')->name('video.')->middleware(['auth'])->group(function () {
    Route::post('/call/status', [AudioVideoController::class, 'updateCallStatus'])->name('call.update');

    Route::get('/call/sender/{user}', [AudioVideoController::class, 'sendVideoCall'])->name('call.sender');
    Route::get('/call/receiver/{user}', [AudioVideoController::class, 'receiveVideoCall'])->name('call.receiver');

    Route::get('/audio/sender/{user}', [AudioVideoController::class, 'sendAudioCall'])->name('audio.sender');
    Route::get('/audio/receiver/{user}', [AudioVideoController::class, 'receiveAudioCall'])->name('audio.receiver');

    Route::get('/live-stream/start/{user}', [AudioVideoController::class, 'liveStreamStart'])->name('livestream.start');
    Route::get('/live-stream/view/{user}', [AudioVideoController::class, 'liveStreamView'])->name('livestream.view');
});

/*
|--------------------------------------------------------------------------
| Sitemaps / Feeds
|--------------------------------------------------------------------------
*/

Route::get('/sitemap.xml', [XmlSitemapController::class, 'index'])->name('sitemap');
Route::get('/news-sitemap.xml', [NewsXmlSitemapController::class, 'index'])->name('news-sitemap');
Route::get('/feed', [RSSFeedController::class, 'index'])->name('feed');

/*
|--------------------------------------------------------------------------
| Payments / Callbacks
|--------------------------------------------------------------------------
*/

Route::post('/stripe-callback-status', [PaymentController::class, 'stripeCallbackStatus'])
    ->name('stripe.callback.status');

Route::get('/.well-known/apple-developer-merchantid-domain-association', [ApplePayController::class, 'verify'])
    ->name('apple-pay.verify');

/*
|--------------------------------------------------------------------------
| Redirects / Legacy
|--------------------------------------------------------------------------
*/

Route::redirect('/home', '/', 301);
Route::redirect('/public', '/', 301);
Route::redirect('/log', '/login', 301);


// Apple Pay verification (no closures; safe for route cache/Ziggy)
Route::get('/.well-known/apple-developer-merchantid-domain-association', [\App\Http\Controllers\ApplePayController::class, 'verify'])
    ->name('applepay.verify');
