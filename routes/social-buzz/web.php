<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Response;

// Top-level controllers (adjust namespaces if needed)
use App\Http\Controllers\{
    HomeController,
    CartController,
    PaymentController,
    SellerController,
    CommonuserController,
    RidersController,
    ChatMessageController,
    MessagesController,
    BillingAccountController,
    PublicProfileController,
    BlogController,
    SocialBuzzController,
    ContactController,
    TalentMallController
};

/*
|--------------------------------------------------------------------------
| Utility & Maintenance Routes
|--------------------------------------------------------------------------
*/

Route::get('/clear', function () {
    Artisan::call('cache:clear');
    return 'Cache is cleared';
});

Route::get('/home', function () {
    return redirect('/');
});

Route::get('/sitemap', function () {
    return Response::view('sitemap')->header('Content-Type', 'application/xml');
});

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/

// Homepage and legacy homepage
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/old', [HomeController::class, 'oldhomepage'])->name('old');

// Global search (chat users)
Route::post('/search-chat-users', [HomeController::class, 'searchChatUsers'])
    ->name('social.search-chat-users');

// Blog index (for header link)
Route::get('/blog', [BlogController::class, 'index'])->name('blog.index');

// Social Buzz landing (for header link)
Route::get('/social-buzz/{catId?}', [SocialBuzzController::class, 'index'])
    ->name('social-buzz.index');

// Talent Mall (for header link)
Route::controller(TalentMallController::class)
    ->prefix('talent-mall')
    ->name('talent.')
    ->group(function () {
        Route::get('/', 'index')->name('index');      // route('talent.index')
        Route::get('/{slug}', 'show')->name('show');  // route('talent.show')
    });

// Contact Us (for header/footer link)
Route::controller(ContactController::class)
    ->prefix('contact-us')
    ->name('contact-us.')
    ->group(function () {
        Route::get('/', 'index')->name('index');   // route('contact-us.index')
        Route::post('/', 'store')->name('store');
    });

/*
|--------------------------------------------------------------------------
| Authentication Routes
|--------------------------------------------------------------------------
*/

Auth::routes();

/*
|--------------------------------------------------------------------------
| Buyer (cart/checkout) Routes
|--------------------------------------------------------------------------
*/

Route::prefix('buyer')
    ->name('buyer.')
    ->middleware(['auth', 'buyer'])
    ->group(function () {
        Route::get('/shopping-cart', [CartController::class, 'index'])->name('cart.index');
        Route::get('/update-card', [CartController::class, 'updateCard'])->name('update.card');
        Route::post('/update-card', [CartController::class, 'updateCard'])->name('update.card.post');

        Route::post('/shopping-cart-hot', [CartController::class, 'stripeHotpay'])->name('cart.index.hot');
        Route::post('/shopping-cart-ps', [CartController::class, 'stripePaymentSelectpay'])->name('cart.index.ps');
        Route::post('/shopping-cart', [CartController::class, 'storeStripe'])->name('cart.index.post');
        Route::post('/deleteCartItem', [CartController::class, 'deleteCartItem'])->name('cart.delete-item');
    });

Route::post('/checkout', [CartController::class, 'afterpayment'])->name('checkout.credit-card');

/*
|--------------------------------------------------------------------------
| Payments (PayPal / Stripe)
|--------------------------------------------------------------------------
*/

Route::post('paypal', [PaymentController::class, 'postPaymentWithpaypal'])->name('addmoney.paypal');
Route::get('paypal', [PaymentController::class, 'getPaymentStatus'])->name('payment.status');

Route::post('pay-with-stripe', [PaymentController::class, 'payWithStripe'])->name('pay-with-stripe');

Route::get('paypal-payment-cancel', [PaymentController::class, 'paymentCancel'])->name('payment.cancel');
Route::get('paypal-payment-success', [PaymentController::class, 'paymentSuccess'])->name('payment.success');

/*
|--------------------------------------------------------------------------
| Account Management (Delete Account)
|--------------------------------------------------------------------------
*/

Route::get('/delete-account', [CommonuserController::class, 'index'])->name('user.delete-account');
Route::post('/post-delete-account', [CommonuserController::class, 'deleteAccount'])->name('delete-account');

/*
|--------------------------------------------------------------------------
| Riders
|--------------------------------------------------------------------------
*/

Route::prefix('riders')
    ->name('riders.')
    ->middleware(['auth'])
    ->group(function () {
        Route::get('/', [RidersController::class, 'index'])->name('index');
    });

/*
|--------------------------------------------------------------------------
| Image Upload
|--------------------------------------------------------------------------
*/

Route::post('/image-upload', [SellerController::class, 'imageUpload'])->name('image-upload');

/*
|--------------------------------------------------------------------------
| Chat Message System (legacy buyer-seller)
|--------------------------------------------------------------------------
*/

Route::prefix('buyer-seller')->group(function () {
    Route::get('/chat-message/{id}', [ChatMessageController::class, 'chat']);
    Route::get('/refresh-message/{lmi}/{rec}', [ChatMessageController::class, 'refreshMessage']);
    Route::post('/chat-message', [ChatMessageController::class, 'sendMessage']);
    Route::get('/inbox-message/{cond}', [ChatMessageController::class, 'getInboxMessage']);
    Route::get('/getalluser', [ChatMessageController::class, 'getAllUser']);
    Route::get('/getallreaduser', [ChatMessageController::class, 'getAllReadMsg']);
    Route::get('/getallunreaduser', [ChatMessageController::class, 'getAllUnreadMsg']);
    Route::get('/delete-message/{id}', [ChatMessageController::class, 'deleteInboxMessage']);
    Route::post('/check-delete-message', [ChatMessageController::class, 'checkDeleteInboxMessage']);
    Route::get('/auto-reply', [ChatMessageController::class, 'sendAutoMessage']);
});

/*
|--------------------------------------------------------------------------
| Real-time Chat (Pusher / MessagesController)
|--------------------------------------------------------------------------
*/

Route::get('/load-latest-messages', [MessagesController::class, 'getLoadLatestMessages'])
    ->name('load-latest-message');

Route::post('/send', [MessagesController::class, 'postSendMessage'])
    ->name('send-message');

Route::post('/send/del', [MessagesController::class, 'deleteMessage']);

Route::get('/fetch-old-messages', [MessagesController::class, 'getOldMessages'])
    ->name('old-message');

/*
|--------------------------------------------------------------------------
| Billing & Cards
|--------------------------------------------------------------------------
*/

Route::get('/get-user-card/{card_id}', [BillingAccountController::class, 'getCardDetails']);

/*
|--------------------------------------------------------------------------
| Public Profiles
|--------------------------------------------------------------------------
*/

Route::get('/buyer/{id}', [PublicProfileController::class, 'index'])
    ->name('web.buyer.public.profile');

Route::get('/seller/{id}', [PublicProfileController::class, 'create'])
    ->name('seller-public-profile');

Route::post('/profile-visitor', [PublicProfileController::class, 'visitorProfile'])
    ->name('profile-visitor');

/*
|--------------------------------------------------------------------------
| Blogs - misc additional actions
|--------------------------------------------------------------------------
*/

Route::post('/blogs/save-other-liks', [BlogController::class, 'addBlogLinks'])
    ->name('blogs.save-other-links');
    