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

/*
|--------------------------------------------------------------------------
| Main Routes (canonicalized)
|--------------------------------------------------------------------------
*/

// Canonical Home (points to your controller’s primary action)
Route::get('/', [HomeController::class, 'index'])->name('home');

// Optional alternates kept for now
Route::get('/home_more', [HomeController::class, 'home_more'])->name('home.more');
Route::get('/old',        [HomeController::class, 'oldhomepage'])->name('home.old');

// Legacy URLs -> permanent redirects to canonical locations
Route::permanentRedirect('/home',   '/');
Route::permanentRedirect('/public', '/');

// Fix old blog links that included public/index.php
Route::permanentRedirect('public/index.php/blog/{cat}/{slug}', '/blog/{cat}/{slug}')
     ->where(['cat' => '[A-Za-z0-9_-]+', 'slug' => '[A-Za-z0-9_-]+']);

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
// DISABLED DUPLICATE     //Route::view('/chat-messages', 'buyer.chatMessagees')->name('buyer.chatMessagees'); // KEEP ONLY ONE; others are in routes/buyer-dashboard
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

// DISABLED DUPLICATE // DUPLICATE DISABLED // DUPFIX: disabled duplicate name -> Route::view('/blog', 'blog.index')->name('blog.index');
// DISABLED DUPLICATE Route::get('/talent-mall', function() {
// DISABLED DUPLICATE     return view('talent.index');
// DISABLED DUPLICATE })->name('talent.web');
// DISABLED DUPLICATE 
// DISABLED DUPLICATE Route::get('/talent-mall/{slug}', [TalentMallController::class, 'show'])->name('talent-mall.show');
// DISABLED DUPLICATE Route::view('/star-search', 'search.index')->name('search.web');
// DISABLED DUPLICATE Route::view('/social-buzz', 'social-buzz.index')->name('social-buzz.web');
// DISABLED DUPLICATE 
// DISABLED DUPLICATE 
// DISABLED DUPLICATE /*
// DISABLED DUPLICATE |--------------------------------------------------------------------------
// DISABLED DUPLICATE | Web Routes
// DISABLED DUPLICATE |--------------------------------------------------------------------------
// DISABLED DUPLICATE |
// DISABLED DUPLICATE | Here is where you can register web routes for your application. These
// DISABLED DUPLICATE | routes are loaded by the RouteServiceProvider within a group which
// DISABLED DUPLICATE | contains the "web" middleware group. Now create something great!
// DISABLED DUPLICATE |
// DISABLED DUPLICATE */
// DISABLED DUPLICATE 
// DISABLED DUPLICATE // Route::get('/', function () {
// DISABLED DUPLICATE //     return view('welcome');
// DISABLED DUPLICATE // });
// DISABLED DUPLICATE 
// DISABLED DUPLICATE 
// DISABLED DUPLICATE     // ******************* IOS Domain Verification Code ***************** \\
// DISABLED DUPLICATE 
// DISABLED DUPLICATE 
// DISABLED DUPLICATE Route::get('.well-known/apple-developer-merchantid-domain-association.txt', function () 
// DISABLED DUPLICATE {
// DISABLED DUPLICATE     // Replace the content with the actual content of your verification file
// DISABLED DUPLICATE     $verificationContent = config('ios_verification_domain.ios_key');
// DISABLED DUPLICATE 
// DISABLED DUPLICATE     // Set the appropriate response headers for the verification file
// DISABLED DUPLICATE     return response($verificationContent, 200)
// DISABLED DUPLICATE         ->header('Content-Type', 'text/plain');
// DISABLED DUPLICATE });
// DISABLED DUPLICATE 
// DISABLED DUPLICATE //Auth::routes(['login' => false]);
// DISABLED DUPLICATE Route::group(['middleware' => ['XSS']], function () 
// DISABLED DUPLICATE {
// DISABLED DUPLICATE Route::get('/clear', function() 
// DISABLED DUPLICATE {
// DISABLED DUPLICATE     
// DISABLED DUPLICATE     Artisan::call('config:clear');
// DISABLED DUPLICATE   Artisan::call('config:cache');
// DISABLED DUPLICATE   Artisan::call('route:clear');
// DISABLED DUPLICATE   Artisan::call('cache:clear');
// DISABLED DUPLICATE     
// DISABLED DUPLICATE     return " config Cache is cleared";
// DISABLED DUPLICATE });
// DISABLED DUPLICATE 
// DISABLED DUPLICATE 
// DISABLED DUPLICATE 
// DISABLED DUPLICATE // Route::get('/sitemap', function() 
// DISABLED DUPLICATE // {
// DISABLED DUPLICATE //     Artisan::call('make:controller blogsitemapController');
// DISABLED DUPLICATE //     return "successs controller ";
// DISABLED DUPLICATE // });
// DISABLED DUPLICATE 
// DISABLED DUPLICATE 
// DISABLED DUPLICATE 
// DISABLED DUPLICATE 
// DISABLED DUPLICATE // Route::get('/emailtest', function () {
// DISABLED DUPLICATE //     try {
// DISABLED DUPLICATE //         Mail::raw('This is a test email', function ($message) {
// DISABLED DUPLICATE //             $message->to('rohitgannote9009@gmail.com')
// DISABLED DUPLICATE //                     ->subject('Test Email');
// DISABLED DUPLICATE //         });
// DISABLED DUPLICATE //         return 'Test email sent!';
// DISABLED DUPLICATE //     } catch (\Exception $e) {
// DISABLED DUPLICATE //         Log::error('Mail sending failed: ' . $e->getMessage());
// DISABLED DUPLICATE //         return 'Failed to send email: ' . $e->getMessage();
// DISABLED DUPLICATE //     }
// DISABLED DUPLICATE // });
// DISABLED DUPLICATE 
// DISABLED DUPLICATE 
// DISABLED DUPLICATE 
// DISABLED DUPLICATE 
// DISABLED DUPLICATE Route::get('/home', function()
// DISABLED DUPLICATE {
// DISABLED DUPLICATE     return redirect('/');
// DISABLED DUPLICATE });
// DISABLED DUPLICATE Route::get('/public', function () 
// DISABLED DUPLICATE {
// DISABLED DUPLICATE     return redirect('/');
// DISABLED DUPLICATE });
// DISABLED DUPLICATE Route::get('public/index.php/blog/{cat}/{slug}', function () 
// DISABLED DUPLICATE {
// DISABLED DUPLICATE     return redirect('/blog/{cat}/{slug}');
// DISABLED DUPLICATE });
// DISABLED DUPLICATE // Route::middleware(['htmlMinifier'])->group(static function(){
// DISABLED DUPLICATE // Route::get('/', 'HomeController@index')->name('home');
// DISABLED DUPLICATE Route::get('home_more', 'HomeController@home_more')->name('home.more');    
// DISABLED DUPLICATE 
// DISABLED DUPLICATE // Route::get('newhome', 'HomeController@newhome')->name('newhome');
// DISABLED DUPLICATE // Route::get('homenew', 'HomeController@homenew')->name('homenew');
// DISABLED DUPLICATE 
// DISABLED DUPLICATE     Route::get('/', 'HomeController@newhome2')->name('home');
// DISABLED DUPLICATE 
// DISABLED DUPLICATE // });
// DISABLED DUPLICATE //  Route::get('starr/{slug?}', [SearchController::class, 'indexnew'])->name('search.newstarr');
// DISABLED DUPLICATE 
// DISABLED DUPLICATE Route::get('/old', 'HomeController@oldhomepage')->name('old');
// DISABLED DUPLICATE Route::post('/search-chat-users', 'HomeController@searchChatUsers')->name('search-chat-users');
// DISABLED DUPLICATE Route::get('/user-block', 'HomeController@userBlockbyAdmin')->name('user.block');
// DISABLED DUPLICATE 
// DISABLED DUPLICATE Route::get('/approve-talent/{id}', 'HomeController@approveTalent')->name('approve.talent');
// DISABLED DUPLICATE Route::get('/admin-talent-preview/{id}', 'HomeController@viewTalentForAdmin')->name('admin.talent.preview');
// DISABLED DUPLICATE 
// DISABLED DUPLICATE Route::group(['prefix' => 'buyer','middleware' => ['auth', 'buyer']], function () 
// DISABLED DUPLICATE {
// DISABLED DUPLICATE     Route::get('/shopping-cart', 'CartController@index')->name('cart.index');
// DISABLED DUPLICATE     Route::get('/update-card', 'CartController@updateCard')->name('update.card');
// DISABLED DUPLICATE     Route::post('/update-card', 'CartController@updateCard')->name('update.card.post');
// DISABLED DUPLICATE     Route::post('/shopping-cart-hot', 'CartController@stripeHotpay')->name('cart.index.hot');
// DISABLED DUPLICATE     Route::post('/shopping-cart-ps', 'CartController@stripePaymentSelectpay')->name('cart.index.ps');
// DISABLED DUPLICATE     Route::post('/shopping-cart', 'CartController@storeStripe')->name('cart.index.post');
// DISABLED DUPLICATE    Route::post('/deleteCartItem', 'CartController@deleteCartItem')->name('cart.delete-item');
// DISABLED DUPLICATE });
// DISABLED DUPLICATE   
// DISABLED DUPLICATE Route::get('paywithpaypal', array('as' => 'paywithpaypal','uses' => 'PaypalController@payWithPaypal',));
// DISABLED DUPLICATE Route::post('paypal', array('as' => 'paypal','uses' => 'PaypalController@postPaymentWithpaypal',));
// DISABLED DUPLICATE Route::get('paypal', array('as' => 'status','uses' => 'PaypalController@getPaymentStatus',));
// DISABLED DUPLICATE Route::post('pay-with-stripe', array('as' => 'pay-with-stripe','uses' => 'PaymentController@payWithStripe'));
// DISABLED DUPLICATE 
// DISABLED DUPLICATE Route::get('paypal-payment-cancel', array('as' => 'payment.cancel','uses' => 'PaymentController@paymentCancel'));
// DISABLED DUPLICATE Route::get('paypal-payment-success', array('as' => 'payment.success','uses' => 'PaymentController@paymentSuccess'));
// DISABLED DUPLICATE 
// DISABLED DUPLICATE Route::post('/image-upload', 'SellerController@imageUpload')->name('image-upload');
// DISABLED DUPLICATE 
// DISABLED DUPLICATE Route::get('/delete-account/', 'CommonuserController@index')->middleware('verified')->name('user.delete-account');
// DISABLED DUPLICATE Route::post('/post-delete-account/', 'CommonuserController@deleteAccount')->name('delete-account');
// DISABLED DUPLICATE Route::get('/talent-mail-to-buyers', 'CommonuserController@newAddedTalentMailToBuyers')->name('talent-mail-to-buyers');
// DISABLED DUPLICATE 
// DISABLED DUPLICATE Route::post('api/init-guest-chat', 'Admin\SupportChatGuestController@initGuestFront')->name('front.guest.chat.init');
// DISABLED DUPLICATE Route::post('api/send/message/guest', 'Admin\SupportChatGuestController@store')->name('guest.chat.message.store');
// DISABLED DUPLICATE Route::post('api/send/message/user', 'Admin\SupportChatGuestController@storeUser')->name('user.chat.message.store');
// DISABLED DUPLICATE Route::get('api/get-unread-message/guest/{sender_id}', 'Admin\SupportChatGuestController@getUnreadMessagesGuest')->name('guest.chat.get.unread');
// DISABLED DUPLICATE Route::get('api/get-unread-message/user/{sender_id}', 'Admin\SupportChatGuestController@getUnreadMessagesUser')->name('user.chat.get.unread');
// DISABLED DUPLICATE 
// DISABLED DUPLICATE Auth::routes();
// DISABLED DUPLICATE 
// DISABLED DUPLICATE // we will update the Register page next to begin the 2nd phase of the overhaul to bring this application into 2025
// DISABLED DUPLICATE //Route::get('/register', [RegisterController::class, 'showRegistrationFormInertia'])->middleware('guest')->name('register');
// DISABLED DUPLICATE 
// DISABLED DUPLICATE Route::get('/load-latest-messages', 'MessagesController@getLoadLatestMessages')->name('load-latest-message');
// DISABLED DUPLICATE Route::post('/send', 'MessagesController@postSendMessage')->name('send-message');
// DISABLED DUPLICATE Route::post('/send/del', 'MessagesController@deleteMessage');
// DISABLED DUPLICATE Route::get('/fetch-old-messages', 'MessagesController@getOldMessages')->name('old-message');
// DISABLED DUPLICATE 
// DISABLED DUPLICATE Route::get('/get-user-card/{card_id}', 'BillingAccountController@getCardDetails');
// DISABLED DUPLICATE 
// DISABLED DUPLICATE /*
// DISABLED DUPLICATE |--------------------------------------------------------------------------
// DISABLED DUPLICATE | Buyer and seller public profile route start.
// DISABLED DUPLICATE |--------------------------------------------------------------------------
// DISABLED DUPLICATE */
// DISABLED DUPLICATE 
// DISABLED DUPLICATE Route::get('/buyer/{id}', 'PublicProfileController@index')->name('buyer-public-profile');
// DISABLED DUPLICATE Route::get('/seller/{id}', 'PublicProfileController@create')->name('seller-public-profile');
// DISABLED DUPLICATE Route::post('/profile-visitor', 'PublicProfileController@visitorProfile')->name('profile-visitor');
// DISABLED DUPLICATE Route::post('/stream-visitor', 'PublicProfileController@visitorStream')->name('stream-visitor');
// DISABLED DUPLICATE Route::post('/stream-visitor_comment', 'PublicProfileController@visitorStreamComment')->name('liveviewer-Comment');
// DISABLED DUPLICATE 
// DISABLED DUPLICATE Route::group(['prefix' => 'message', 'middleware' => 'auth' ], function () {
// DISABLED DUPLICATE     Route::post('/send', 'PublicProfileController@store')->name('public.profile.message.send');
// DISABLED DUPLICATE });
// DISABLED DUPLICATE Route::group(['prefix' => 'rider', 'middleware' => 'auth'], function () {
// DISABLED DUPLICATE     Route::post('/add', 'PublicProfileController@update')->name('public.profile.rider.add');
// DISABLED DUPLICATE });
// DISABLED DUPLICATE Route::group(['prefix' => 'user', 'middleware' => 'auth' ], function () {
// DISABLED DUPLICATE     Route::post('/unfollow/{id}/{authid}', 'PublicProfileController@unfollowUser')->name('unfollow.user');
// DISABLED DUPLICATE });
// DISABLED DUPLICATE Route::group(['prefix' => 'favourite-user', 'middleware' => 'auth' ], function () {
// DISABLED DUPLICATE     Route::post('/create/{id}', 'FavouriteUserController@index')->name('add-fav-user');
// DISABLED DUPLICATE });
// DISABLED DUPLICATE 
// DISABLED DUPLICATE Route::group(['prefix' => 'notification', 'middleware' => 'auth' ], function () {
// DISABLED DUPLICATE     Route::post('/send', 'FavouriteUserController@send_notification')->name('send-notification');
// DISABLED DUPLICATE });
// DISABLED DUPLICATE 
// DISABLED DUPLICATE Route::group(['prefix' => 'chat-users', 'middleware' => 'auth' ], function () {
// DISABLED DUPLICATE     Route::get('/', 'HomeController@users')->name('chat-users');
// DISABLED DUPLICATE });
// DISABLED DUPLICATE 
// DISABLED DUPLICATE /*
// DISABLED DUPLICATE |--------------------------------------------------------------------------
// DISABLED DUPLICATE | Buyer and seller public profile route end
// DISABLED DUPLICATE |--------------------------------------------------------------------------
// DISABLED DUPLICATE */
// DISABLED DUPLICATE 
// DISABLED DUPLICATE //  /*** Verification Routes */
// DISABLED DUPLICATE 
// DISABLED DUPLICATE Route::group(['middleware' => 'auth'], function () 
// DISABLED DUPLICATE {
// DISABLED DUPLICATE     Route::get('/email/verify', 'Auth\VerificationController@show')->name('verification.notice');
// DISABLED DUPLICATE     Route::get('/email/verify/{id}/{hash}', 'Auth\VerificationController@verify')->name('verification.verify')->middleware(['signed']);
// DISABLED DUPLICATE     Route::post('/email/resend', 'Auth\VerificationController@resend')->name('verification.resend');
// DISABLED DUPLICATE });
// DISABLED DUPLICATE     
// DISABLED DUPLICATE      /*** Verification Routes */
// DISABLED DUPLICATE      
// DISABLED DUPLICATE // Start Video Route
// DISABLED DUPLICATE 
// DISABLED DUPLICATE Route::group(['prefix' => 'video','middleware' => 'auth'], function () 
// DISABLED DUPLICATE {
// DISABLED DUPLICATE        // Start Video Calling Code
// DISABLED DUPLICATE     Route::get('/video-calling-storedata', 'BuyerController@videoCallingStoredata')
// DISABLED DUPLICATE     ->name('web.video-calling-storedata');
// DISABLED DUPLICATE     Route::get('/video-calling-cancle', 'BuyerController@videoCallingCancle')->name('video.callingCancle_alt');
// DISABLED DUPLICATE     Route::get('/video-calling-getreceiverdata', 'BuyerController@videoCallinggetdata')->name('video.videogetreceiverdata');
// DISABLED DUPLICATE     Route::get('/video-calling-popupcancel', 'BuyerController@videoPopupcancelsr')->name('video.videopopupcancel');
// DISABLED DUPLICATE         // End video Calling code
// DISABLED DUPLICATE 
// DISABLED DUPLICATE         // Start Live Stream video route
// DISABLED DUPLICATE     Route::get('/live-page', 'BuyerController@liveStreamPage')->name('livestream.live-page');
// DISABLED DUPLICATE     Route::get('/live-page-view', 'BuyerController@liveStreamPageview')->name('livestream.live-page-view');
// DISABLED DUPLICATE     Route::get('/live-page-videoget/{id}', 'BuyerController@liveStreamPageVideoget')->name('livestream.live-pageget');
// DISABLED DUPLICATE     Route::post('/live-page-store-data', 'BuyerController@liveStreamPageStoreData')->name('livestream.live-page-store-data');
// DISABLED DUPLICATE     Route::post('/live-page-data-get', 'BuyerController@liveStreamStoreDataget')->name('livestream.userstatus');
// DISABLED DUPLICATE     Route::post('/live-stream-viewcount', 'BuyerController@liveStreamViewCount')->name('livestream.liveviewCount');
// DISABLED DUPLICATE 
// DISABLED DUPLICATE     // End Live Stream video route
// DISABLED DUPLICATE 
// DISABLED DUPLICATE });
// DISABLED DUPLICATE 
// DISABLED DUPLICATE Route::group(['prefix' => 'riders', 'middleware' => 'auth' ], function () 
// DISABLED DUPLICATE {         
// DISABLED DUPLICATE     Route::get('/', 'RidersController@index')->name('riders.index');
// DISABLED DUPLICATE });
// DISABLED DUPLICATE Route::post('/checkout', 'CartController@afterpayment')->name('checkout.credit-card');
// DISABLED DUPLICATE 
// DISABLED DUPLICATE Route::get('buyer-seller/chat-message/{id}', 'ChatMessageController@chat');
// DISABLED DUPLICATE Route::get('buyer-seller/refresh-message/{lmi}/{rec}', 'ChatMessageController@refreshMessage');
// DISABLED DUPLICATE Route::post('buyer-seller/chat-message', 'ChatMessageController@sendMessage');
// DISABLED DUPLICATE Route::get('buyer-seller/inbox-message/{cond}', 'ChatMessageController@getInboxMessage');
// DISABLED DUPLICATE Route::get('buyer-seller/getalluser', 'ChatMessageController@getAllUser');
// DISABLED DUPLICATE Route::get('buyer-seller/getallreaduser', 'ChatMessageController@getAllReadMsg');
// DISABLED DUPLICATE Route::get('buyer-seller/getallunreaduser', 'ChatMessageController@getAllUnreadMsg');
// DISABLED DUPLICATE Route::get('buyer-seller/delete-message/{id}', 'ChatMessageController@deleteInboxMessage');
// DISABLED DUPLICATE Route::post('buyer-seller/check-delete-message', 'ChatMessageController@checkDeleteInboxMessage');
// DISABLED DUPLICATE Route::get('buyer-seller/auto-reply', 'ChatMessageController@sendAutoMessage');
// DISABLED DUPLICATE 
// DISABLED DUPLICATE Route::post('/blogs/save-other-liks', 'BlogController@addBlogLinks');
// DISABLED DUPLICATE 
// DISABLED DUPLICATE 
// DISABLED DUPLICATE Route::post('/stripe-callback-status', 'Api\PaymentController@stripeCallbackStatus');
// DISABLED DUPLICATE 
// DISABLED DUPLICATE Route::get('talent-mall/product-info/N/A', function()
// DISABLED DUPLICATE {
// DISABLED DUPLICATE     return back();
// DISABLED DUPLICATE });
// DISABLED DUPLICATE 
// DISABLED DUPLICATE Route::get('video-call/sender/{id}', 'AudioVideoController@send_call');
// DISABLED DUPLICATE Route::get('video-call/receiver/{id}', 'AudioVideoController@receive_call');
// DISABLED DUPLICATE Route::get('audio-call/sender/{id}', 'AudioVideoController@audio_send_call');
// DISABLED DUPLICATE Route::get('audio-call/receiver/{id}', 'AudioVideoController@audio_receive_call');
// DISABLED DUPLICATE Route::get('/live-stream-start/{id}', 'AudioVideoController@liveStreamStart');
// DISABLED DUPLICATE Route::get('/live-stream-view/{id}', 'AudioVideoController@liveStreamView');
// DISABLED DUPLICATE 
// DISABLED DUPLICATE 
// DISABLED DUPLICATE //sitemap
// DISABLED DUPLICATE Route::get('sitemap.xml', 'XmlSitemapController@index');
// DISABLED DUPLICATE Route::get('news-sitemap.xml', 'NewsXmlSitemapController@index');
// DISABLED DUPLICATE Route::get('/testing', 'TestsitemapController@index');
// DISABLED DUPLICATE // Route::get('new1-sitemap.xml', [blogsitemapController::class, 'index']);
// DISABLED DUPLICATE //RSS Feed
// DISABLED DUPLICATE Route::get('feed', [RSSFeedController::class, 'index']);
// DISABLED DUPLICATE Route::get('comments-feed', [RSSFeedController::class, 'comments']);
// DISABLED DUPLICATE 
// DISABLED DUPLICATE });                
/* [autofix] canonical video routes */
Route::middleware("auth")->group(function () {
Route::get('video/calling-cancel', [\App\Http\Controllers\BuyerController::class, 'videoCallingCancel'])->name('video.callingCancle');
Route::post('video/video-get-receiver-data', [\App\Http\Controllers\AudioVideoController::class, 'videoGetReceiverData'])->name('video.videogetreceiverdata');
});
/* [autofix] end canonical video routes */
