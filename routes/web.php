<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{
    HomeController,
    RSSFeedController,
    blogsitemapController,
    SearchController,
    ContactController,
    CartController,
    PaypalController,
    PaymentController,
    SellerController,
    CommonuserController,
    PublicProfileController,
    FavouriteUserController,
    MessagesController,
    BillingAccountController,
    RidersController,
    ChatMessageController,
    AudioVideoController,
    XmlSitemapController,
    NewsXmlSitemapController,
    TestsitemapController,
    BuyerController
};

// Main Routes
Route::get('/', [HomeController::class, 'newhome2'])->name('home');
Route::get('/home_more', [HomeController::class, 'home_more'])->name('home.more');
Route::get('/old', [HomeController::class, 'oldhomepage'])->name('old');
Route::redirect('/home', '/');
Route::redirect('/public', '/');
Route::redirect('public/index.php/blog/{cat}/{slug}', '/blog/{cat}/{slug}');

// Auth + Email Verification
Auth::routes(['verify' => true]);

// Authenticated Routes
Route::middleware(['auth'])->group(function () {
    Route::get('/email/verify', [\App\Http\Controllers\Auth\VerificationController::class, 'show'])->name('verification.notice');
    Route::get('/email/verify/{id}/{hash}', [\App\Http\Controllers\Auth\VerificationController::class, 'verify'])
        ->middleware('signed')->name('verification.verify');
    Route::post('/email/resend', [\App\Http\Controllers\Auth\VerificationController::class, 'resend'])->name('verification.resend');

    Route::get('/delete-account', [CommonuserController::class, 'index'])->middleware('verified')->name('user.delete-account');
    Route::post('/post-delete-account', [CommonuserController::class, 'deleteAccount'])->name('delete-account');

    Route::post('/image-upload', [SellerController::class, 'imageUpload'])->name('image-upload');

    // Utility Routes
    Route::get('/clear', function () {
        Artisan::call('optimize:clear');
        return "Config cache cleared.";
    });
});

// Buyer Routes
Route::prefix('buyer')->middleware(['auth', 'buyer'])->group(function () {
    Route::get('/shopping-cart', [CartController::class, 'index'])->name('cart.index');
    Route::get('/update-card', [CartController::class, 'updateCard'])->name('update.card');
    Route::post('/update-card', [CartController::class, 'updateCard'])->name('update.card.post');
    Route::post('/shopping-cart-hot', [CartController::class, 'stripeHotpay'])->name('cart.index.hot');
    Route::post('/shopping-cart-ps', [CartController::class, 'stripePaymentSelectpay'])->name('cart.index.ps');
    Route::post('/shopping-cart', [CartController::class, 'storeStripe'])->name('cart.index.post');
    Route::post('/deleteCartItem', [CartController::class, 'deleteCartItem'])->name('cart.delete-item');

    // Route::view('/dashboard', 'buyer.dashboard')->name('buyer.dashboard');
    Route::view('/edit', 'buyer.edit')->name('buyer.static-edit-view');
    Route::view('/billing-account', 'buyer.billing-account')->name('buyer.billing.account');
    Route::view('/chat-messages', 'buyer.chatMessagees')->name('buyer.chatMessagees');
    Route::view('/public-profile', 'buyer.public-profile-view')->name('buyer.public.profile.view');
    Route::view('/change-password', 'buyer.change-password')->name('buyer.changePassword');
});

// Payment Routes
Route::get('paywithpaypal', [PaypalController::class, 'payWithPaypal'])->name('paywithpaypal');
Route::post('paypal', [PaypalController::class, 'postPaymentWithpaypal'])->name('paypal');
Route::get('paypal', [PaypalController::class, 'getPaymentStatus'])->name('status');
Route::post('pay-with-stripe', [PaymentController::class, 'payWithStripe'])->name('pay-with-stripe');
Route::get('paypal-payment-cancel', [PaymentController::class, 'paymentCancel'])->name('payment.cancel');
Route::get('paypal-payment-success', [PaymentController::class, 'paymentSuccess'])->name('payment.success');

// Public Profile Routes
Route::get('/buyer/{id}', [PublicProfileController::class, 'index'])->name('buyer.public.profile');
Route::get('/seller/{id}', [PublicProfileController::class, 'create'])->name('seller-public-profile');
Route::post('/profile-visitor', [PublicProfileController::class, 'visitorProfile'])->name('profile-visitor');

// Messaging Routes
Route::get('/load-latest-messages', [MessagesController::class, 'getLoadLatestMessages'])->name('load-latest-message');
Route::post('/send', [MessagesController::class, 'postSendMessage'])->name('send-message');
Route::post('/send/del', [MessagesController::class, 'deleteMessage']);
Route::get('/fetch-old-messages', [MessagesController::class, 'getOldMessages'])->name('old-message');

// Video & Live Streaming (Fully corrected and optimized)
Route::prefix('video')->middleware(['auth'])->group(function () {

    // Live Streaming pages
    Route::get('/live-page', [\App\Http\Controllers\BuyerController::class, 'liveStreamPage'])
        ->name('livestream.live-page');

    Route::get('/live-page-view', [\App\Http\Controllers\BuyerController::class, 'liveStreamPageview'])
        ->name('livestream.live-page-view');

    Route::get('/live-page-videoget/{id}', [\App\Http\Controllers\BuyerController::class, 'liveStreamPageVideoget'])
        ->name('livestream.live-pageget');

    // Video Calling cancel routes
    Route::get('/calling-cancel', [\App\Http\Controllers\BuyerController::class, 'videoCallingCancel'])
        ->name('video.callingCancle');

    Route::post('/calling-cancel', [\App\Http\Controllers\AudioVideoController::class, 'callingCancel'])
        ->name('video.callingCancel.post');

    // Video Popup cancel
    Route::post('/video-popup-cancel', [\App\Http\Controllers\AudioVideoController::class, 'videoPopupCancel'])
        ->name('video.videopopupcancel');

    // Video Get Receiver Data
    Route::post('/video-get-receiver-data', [\App\Http\Controllers\AudioVideoController::class, 'videoGetReceiverData'])
        ->name('video.videogetreceiverdata');

    // Video Store Data (newly added)
    Route::post('/video-store-data', [\App\Http\Controllers\AudioVideoController::class, 'videoStoreData'])
        ->name('video.videostoredata');

});



// Sitemap & Feeds
Route::get('sitemap.xml', [XmlSitemapController::class, 'index']);
Route::get('news-sitemap.xml', [NewsXmlSitemapController::class, 'index']);
Route::get('feed', [RSSFeedController::class, 'index']);
Route::get('comments-feed', [RSSFeedController::class, 'comments']);

// Static Public-Facing Pages
Route::view('/privacy-policy', 'privacy')->name('privacy-policy');
Route::view('/term-conditions', 'terms')->name('term-conditions');
Route::view('/refund-policy', 'refund')->name('refund-policy');
Route::view('/contact-us', 'contact-us')->name('contact-us.index');
Route::post('/contact-us/store', [ContactController::class, 'store'])->name('contact.store');

Route::view('/blog', 'blog.index')->name('blog.index');
Route::get('/talent-mall', function() {
    return view('talent.index');
})->name('talent.index');

Route::get('/talent-mall/{slug}', [TalentMallController::class, 'show'])->name('talent-mall.show');
Route::view('/star-search', 'search.index')->name('search.index');
Route::view('/social-buzz', 'social-buzz.index')->name('social-buzz.index');
