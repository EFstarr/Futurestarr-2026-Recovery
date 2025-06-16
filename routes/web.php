 <?php 

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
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
    TalentMallController,
    BuyerController,
    AdSenseAuthController,
    
};

// 🌐 Public Web Routes – Inertia.js Optimized
// These routes handle the main entry points of the frontend,
// supporting both legacy Blade views and SPA-based Inertia pages.  

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/home-more', [HomeController::class, 'homeMore'])->name('home.more2');
Route::get('/old', [HomeController::class, 'legacyHome'])->name('home.old');
Route::get('/talent-mall', [TalentMallController::class, 'index'])->name('talent.mall');


Route::redirect('/home', '/');
Route::redirect('/public', '/');
Route::redirect('/public/index.php/blog/{cat}/{slug}', '/blog/{cat}/{slug}');


// ✅ Auth scaffolding (required import of Auth above)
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
    Route::post('/admin/blot/manual', [App\Http\Controllers\BlotController::class, 'run'])->name('blot.manual');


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
    Route::view('/chat-messages', 'buyer.chatMessages')->name('buyer.chatMessagees.send');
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

  // 🎥 Video Calling Cancel
Route::get('/calling-cancel', [\App\Http\Controllers\BuyerController::class, 'videoCallingCancel'])
    ->name('video.calling.cancel.view'); // GET for displaying cancel view

Route::post('/calling-cancel', [\App\Http\Controllers\AudioVideoController::class, 'callingCancel'])
    ->name('video.calling.cancel.submit'); // POST for submitting cancel action

// 🚫 Video Popup Cancel (GET + POST, both supported for flexibility)
Route::get('/video-popup-cancel', [\App\Http\Controllers\AudioVideoController::class, 'videoPopupCancel'])
    ->name('video.videopopupcancel'); // Required to fix `route not defined` error

Route::post('/video-popup-cancel', [\App\Http\Controllers\AudioVideoController::class, 'videoPopupCancelSubmit'])
    ->name('video.popup.cancel.submit'); // Optional if you plan to POST from JS

// 📡 Video Receiver Data
Route::post('/video/get-receiver-data', [\App\Http\Controllers\AudioVideoController::class, 'videoGetReceiverData'])
    ->name('video.receiver.data'); // RESTful format: /video/get-receiver-data

// 💾 Store Video Call Data
Route::post('/video/store-data', [\App\Http\Controllers\AudioVideoController::class, 'videoStoreData'])
    ->name('video.store.data'); // RESTful path, consistent naming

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

Route::view('/blog', 'blog.index')->name('blog.index.alt');
Route::get('/talent-mall', function() {
    return view('talent.index');
    })->name('talent.mall.index');

Route::get('/talent-mall/{slug}', [TalentMallController::class, 'show'])->name('talent-mall.show');
Route::view('/star-search', 'search.index')->name('star.search');
Route::view('/social-buzz', 'social-buzz.index')->name('social.buzz');



/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

// Route::get('/', function () {
//     return view('welcome');
// });


    // ******************* IOS Domain Verification Code ***************** \\


Route::get('.well-known/apple-developer-merchantid-domain-association.txt', function () 
{
    // Replace the content with the actual content of your verification file
    $verificationContent = config('ios_verification_domain.ios_key');

    // Set the appropriate response headers for the verification file
    return response($verificationContent, 200)
        ->header('Content-Type', 'text/plain');
});

//Auth::routes(['login' => false]);
Route::group(['middleware' => ['XSS']], function () 
{
Route::get('/clear', function() 
{
    
    Artisan::call('config:clear');
  Artisan::call('config:cache');
  Artisan::call('route:clear');
  Artisan::call('cache:clear');
    
    return " config Cache is cleared";
});



// Route::get('/sitemap', function() 
// {
//     Artisan::call('make:controller blogsitemapController');
//     return "successs controller ";
// });




// Route::get('/emailtest', function () {
//     try {
//         Mail::raw('This is a test email', function ($message) {
//             $message->to('rohitgannote9009@gmail.com')
//                     ->subject('Test Email');
//         });
//         return 'Test email sent!';
//     } catch (\Exception $e) {
//         Log::error('Mail sending failed: ' . $e->getMessage());
//         return 'Failed to send email: ' . $e->getMessage();
//     }
// });




Route::get('/home', function()
{
    return redirect('/');
});
Route::get('/public', function () 
{
    return redirect('/');
});
Route::get('public/index.php/blog/{cat}/{slug}', function () 
{
    return redirect('/blog/{cat}/{slug}');
});
// Route::middleware(['htmlMinifier'])->group(static function(){
// Route::get('/', 'HomeController@index')->name('home');
Route::get('home_more', 'HomeController@home_more')->name('home.more');    

// Route::get('newhome', 'HomeController@newhome')->name('newhome');
// Route::get('homenew', 'HomeController@homenew')->name('homenew');

    Route::get('/', 'HomeController@newhome2')->name('home');

// });
//  Route::get('starr/{slug?}', [SearchController::class, 'indexnew'])->name('search.newstarr');

Route::get('/old', 'HomeController@oldhomepage')->name('old');
Route::post('/search-chat-users', 'HomeController@searchChatUsers')->name('search-chat-users');
Route::get('/user-block', 'HomeController@userBlockbyAdmin')->name('user.block');

Route::get('/approve-talent/{id}', 'HomeController@approveTalent')->name('approve.talent');
Route::get('/admin-talent-preview/{id}', 'HomeController@viewTalentForAdmin')->name('admin.talent.preview');

Route::group(['prefix' => 'buyer','middleware' => ['auth', 'buyer']], function () 
{
    Route::get('/shopping-cart', 'CartController@index')->name('cart.index');
    Route::get('/update-card', 'CartController@updateCard')->name('update.card');
    Route::post('/update-card', 'CartController@updateCard')->name('update.card.post');
    Route::post('/shopping-cart-hot', 'CartController@stripeHotpay')->name('cart.index.hot');
    Route::post('/shopping-cart-ps', 'CartController@stripePaymentSelectpay')->name('cart.index.ps');
    Route::post('/shopping-cart', 'CartController@storeStripe')->name('cart.index.post');
   Route::post('/deleteCartItem', 'CartController@deleteCartItem')->name('cart.delete-item');
});
  
Route::get('paywithpaypal', array('as' => 'paywithpaypal','uses' => 'PaypalController@payWithPaypal',));
Route::post('paypal', array('as' => 'paypal','uses' => 'PaypalController@postPaymentWithpaypal',));
Route::get('paypal', array('as' => 'status','uses' => 'PaypalController@getPaymentStatus',));
Route::post('pay-with-stripe', array('as' => 'pay-with-stripe','uses' => 'PaymentController@payWithStripe'));

Route::get('paypal-payment-cancel', array('as' => 'payment.cancel','uses' => 'PaymentController@paymentCancel'));
Route::get('paypal-payment-success', array('as' => 'payment.success','uses' => 'PaymentController@paymentSuccess'));

Route::post('/image-upload', 'SellerController@imageUpload')->name('image-upload');

Route::get('/delete-account/', 'CommonuserController@index')->middleware('verified')->name('user.delete-account');
Route::post('/post-delete-account/', 'CommonuserController@deleteAccount')->name('delete-account');
Route::get('/talent-mail-to-buyers', 'CommonuserController@newAddedTalentMailToBuyers')->name('talent-mail-to-buyers');

Route::post('api/init-guest-chat', 'Admin\SupportChatGuestController@initGuestFront')->name('front.guest.chat.init');
Route::post('api/send/message/guest', 'Admin\SupportChatGuestController@store')->name('guest.chat.message.store');
Route::post('api/send/message/user', 'Admin\SupportChatGuestController@storeUser')->name('user.chat.message.store');
Route::get('api/get-unread-message/guest/{sender_id}', 'Admin\SupportChatGuestController@getUnreadMessagesGuest')->name('guest.chat.get.unread');
Route::get('api/get-unread-message/user/{sender_id}', 'Admin\SupportChatGuestController@getUnreadMessagesUser')->name('user.chat.get.unread');

Auth::routes();

// we will update the Register page next to begin the 2nd phase of the overhaul to bring this application into 2025
//Route::get('/register', [RegisterController::class, 'showRegistrationFormInertia'])->middleware('guest')->name('register');

Route::get('/load-latest-messages', 'MessagesController@getLoadLatestMessages')->name('load-latest-message');
Route::post('/send', 'MessagesController@postSendMessage')->name('send-message');
Route::post('/send/del', 'MessagesController@deleteMessage');
Route::get('/fetch-old-messages', 'MessagesController@getOldMessages')->name('old-message');

Route::get('/get-user-card/{card_id}', 'BillingAccountController@getCardDetails');

/*
|--------------------------------------------------------------------------
| Buyer and seller public profile route start.
|--------------------------------------------------------------------------
*/

Route::get('/buyer/{id}', 'PublicProfileController@index')->name('buyer-public-profile');
Route::get('/seller/{id}', 'PublicProfileController@create')->name('seller-public-profile');
Route::post('/profile-visitor', 'PublicProfileController@visitorProfile')->name('profile-visitor');
Route::post('/stream-visitor', 'PublicProfileController@visitorStream')->name('stream-visitor');
Route::post('/stream-visitor_comment', 'PublicProfileController@visitorStreamComment')->name('liveviewer-Comment');

Route::group(['prefix' => 'message', 'middleware' => 'auth' ], function () {
    Route::post('/send', 'PublicProfileController@store')->name('public.profile.message.send');
});
Route::group(['prefix' => 'rider', 'middleware' => 'auth'], function () {
    Route::post('/add', 'PublicProfileController@update')->name('public.profile.rider.add');
});
Route::group(['prefix' => 'user', 'middleware' => 'auth' ], function () {
    Route::post('/unfollow/{id}/{authid}', 'PublicProfileController@unfollowUser')->name('unfollow.user');
});
Route::group(['prefix' => 'favourite-user', 'middleware' => 'auth' ], function () {
    Route::post('/create/{id}', 'FavouriteUserController@index')->name('add-fav-user');
});

Route::group(['prefix' => 'notification', 'middleware' => 'auth' ], function () {
    Route::post('/send', 'FavouriteUserController@send_notification')->name('send-notification');
});

Route::group(['prefix' => 'chat-users', 'middleware' => 'auth' ], function () {
    Route::get('/', 'HomeController@users')->name('chat-users');
});

/*
|--------------------------------------------------------------------------
| Buyer and seller public profile route end
|--------------------------------------------------------------------------
*/

//  /*** Verification Routes */

Route::group(['middleware' => 'auth'], function () 
{
    Route::get('/email/verify', 'Auth\VerificationController@show')->name('verification.notice');
    Route::get('/email/verify/{id}/{hash}', 'Auth\VerificationController@verify')->name('verification.verify')->middleware(['signed']);
    Route::post('/email/resend', 'Auth\VerificationController@resend')->name('verification.resend');
});
    
     /*** Verification Routes */
     
// Start Video Route

Route::group(['prefix' => 'video','middleware' => 'auth'], function () 
{
       // Start Video Calling Code
    Route::get('/video-calling-storedata', 'BuyerController@videoCallingStoredata')
    ->name('web.video-calling-storedata');
    Route::get('/video-calling-cancel', 'BuyerController@videoCallingCancel')->name('video.callingCancel');
    Route::get('/video-calling-getreceiverdata', 'BuyerController@videoCallinggetdata')->name('video.videogetreceiverdata');
    Route::get('/video-calling-popupcancel', 'BuyerController@videoPopupcancelsr')->name('video.popupcancel.action');
        // End video Calling code

        // Start Live Stream video route
    Route::get('/live-page', 'BuyerController@liveStreamPage')->name('livestream.live-page');
    Route::get('/live-page-view', 'BuyerController@liveStreamPageview')->name('livestream.live-page-view');
    Route::get('/live-page-videoget/{id}', 'BuyerController@liveStreamPageVideoget')->name('livestream.live-pageget');
    Route::post('/live-page-store-data', 'BuyerController@liveStreamPageStoreData')->name('livestream.live-page-store-data');
    Route::post('/live-page-data-get', 'BuyerController@liveStreamStoreDataget')->name('livestream.userstatus');
    Route::post('/live-stream-viewcount', 'BuyerController@liveStreamViewCount')->name('livestream.liveviewCount');

    // End Live Stream video route

});

Route::group(['prefix' => 'riders', 'middleware' => 'auth' ], function () 
{         
    Route::get('/', 'RidersController@index')->name('riders.index');
});
Route::post('/checkout', 'CartController@afterpayment')->name('checkout.credit-card');

Route::get('buyer-seller/chat-message/{id}', 'ChatMessageController@chat');
Route::get('buyer-seller/refresh-message/{lmi}/{rec}', 'ChatMessageController@refreshMessage');
Route::post('buyer-seller/chat-message', 'ChatMessageController@sendMessage');
Route::get('buyer-seller/inbox-message/{cond}', 'ChatMessageController@getInboxMessage');
Route::get('buyer-seller/getalluser', 'ChatMessageController@getAllUser');
Route::get('buyer-seller/getallreaduser', 'ChatMessageController@getAllReadMsg');
Route::get('buyer-seller/getallunreaduser', 'ChatMessageController@getAllUnreadMsg');
Route::get('buyer-seller/delete-message/{id}', 'ChatMessageController@deleteInboxMessage');
Route::post('buyer-seller/check-delete-message', 'ChatMessageController@checkDeleteInboxMessage');
Route::get('buyer-seller/auto-reply', 'ChatMessageController@sendAutoMessage');

// Route::post('/blogs/save-other-liks', 'BlogController@addBlogLinks'); // Temporarily disabled – controller under BLOT review


Route::post('/stripe-callback-status', 'Api\PaymentController@stripeCallbackStatus');

Route::get('talent-mall/product-info/N/A', function()
{
    return back();
});

Route::get('video-call/sender/{id}', 'AudioVideoController@send_call');
Route::get('video-call/receiver/{id}', 'AudioVideoController@receive_call');
Route::get('audio-call/sender/{id}', 'AudioVideoController@audio_send_call');
Route::get('audio-call/receiver/{id}', 'AudioVideoController@audio_receive_call');
Route::get('/live-stream-start/{id}', 'AudioVideoController@liveStreamStart');
Route::get('/live-stream-view/{id}', 'AudioVideoController@liveStreamView');


//sitemap
Route::get('sitemap.xml', 'XmlSitemapController@index');
Route::get('news-sitemap.xml', 'NewsXmlSitemapController@index');
Route::get('/testing', 'TestsitemapController@index');
// Route::get('new1-sitemap.xml', [blogsitemapController::class, 'index']);
//RSS Feed
Route::get('feed', [RSSFeedController::class, 'index']);
Route::get('comments-feed', [RSSFeedController::class, 'comments']);


// ✅ Google AdSense OAuth
Route::get('/adsense/authorize', [AdSenseAuthController::class, 'redirect'])->name('adsense.auth');
Route::get('/adsense/callback', [AdSenseAuthController::class, 'callback'])->name('adsense.callback');

});
           