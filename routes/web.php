<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\PublisherController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\PurchaseController;
use App\Http\Controllers\UploadController;
use App\Http\Controllers\FrontendController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\WalletController;
use Illuminate\Http\Request;

// ----------------------- STATIC PAGES -----------------------
// Route::get('/', function () { return view('index'); });
Route::get('/', [CategoryController::class, 'homeGallery']);
Route::view('/about', 'about');
Route::view('/blog', 'blog');
Route::view('/contact', 'contact');
// Route::view('/downloads', 'downloads');
// Route::view('/games', 'games');
// Route::view('/software', 'software');
// Route::view('/ebooks', 'ebooks');
// Route::view('/music', 'music');
// Route::view('/tools', 'tools');
Route::get('/blog/{id}', function () { return view('blog-detail'); });

Route::get('/downloads', [FrontendController::class, 'downloads'])->name('downloads');
Route::get('/software', [FrontendController::class, 'software'])->name('software');
Route::get('/ebooks', [FrontendController::class, 'ebooks'])->name('ebooks');
Route::get('/tools', [FrontendController::class, 'tools'])->name('tools');
Route::get('/music', [FrontendController::class, 'musics'])->name('musics');
Route::get('/musics/json', [FrontendController::class, 'musicsJson'])->name('musics.json');
Route::get('/games', [FrontendController::class, 'games'])->name('games');
Route::get('/product/{id}', [FrontendController::class, 'productDetail'])->name('product.show');
Route::get('/product/{id}/preview', [FrontendController::class, 'preview'])->name('product.preview');


// ----------------------- CONTACT FORM -----------------------
Route::post('/contact/store', [ContactController::class, 'store'])->name('contact.send');

// ----------------------- NEWSLETTER -----------------------
Route::post('/newsletter', function (Request $request) {
    $email = $request->input('email');
    // Save or send email
    return back()->with('success', 'Thank you for subscribing!');
})->name('newsletter.subscribe');

// ----------------------- AUTH / REGISTRATION -----------------------

// Combined user/publisher login/register
Route::get('/auths', [AuthController::class, 'showAuthForm'])->name('auth.form');
Route::post('/login', [AuthController::class, 'login'])->name('login');
Route::post('/register', [AuthController::class, 'register'])->name('register');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ----------------------- OTP SEND/VERIFICATION -----------------------

Route::get('/verify-otp', function () {
    return view('verify-otp');
})->name('otp.page');

Route::post('/verify-otp', [AuthController::class, 'verifyOtp'])->name('otp.verify');
Route::get('/resend-otp/{email}', [AuthController::class, 'resendOtp'])->name('otp.resend');

// ----------------------- PASSWORD RESET -----------------------
Route::get('/password/reset', [AuthController::class, 'showResetForm'])->name('password.request');
Route::post('/password/email', [AuthController::class, 'sendResetLink'])->name('password.email');
Route::get('/password/reset/{token}', [AuthController::class, 'showResetForm'])->name('password.reset');
Route::post('/password/reset', [AuthController::class, 'resetPassword'])->name('password.update');

// ----------------------- ADMIN ROUTES -----------------------
Route::prefix('admin')->group(function() {

    // Login/Register for admin
    Route::get('/login', [AuthController::class, 'showAdminLoginForm'])->name('admin.login.form');
    Route::post('/login', [AuthController::class, 'adminLogin'])->name('admin.login');
    Route::get('/register', [AuthController::class, 'showAdminRegisterForm'])->name('admin.register.form');
    Route::post('/register', [AuthController::class, 'registerAdmin'])->name('admin.register');

    // Protected admin routes
    Route::middleware(['auth', 'role:admin'])->group(function() {

        // Dashboard
        Route::get('/dashboard', [AuthController::class, 'adminDashboard'])->name('admin.dashboard');
        Route::get('/dashboard', [AuthController::class, 'Dashboard'])->name('admin.dashboard');
        
        // Customers & Publishers
        
       

         Route::get('/publishers', [AdminController::class, 'publishersIndex'])->name('admin.publishers');
         Route::get('/publishers/{id}', [AdminController::class, 'publishersShow'])->name('admin.publishers.show');
         Route::post('/publishers/{id}/status', [AdminController::class, 'publishersToggleStatus'])->name('admin.publishers.status');
         Route::post('/uploads/{id}/status', [AdminController::class, 'uploadsUpdateStatus'])->name('admin.uploads.status');
         Route::delete('/publishers/{id}', [AdminController::class, 'publishersDestroy'])->name('admin.publishers.destroy');
          Route::put('publishers/{id}', [AdminController::class, 'publishersUpdate'])->name('admin.publishers.update');


        Route::get('/customers', [UserController::class,'index'])->name('admin.customers.index');
        Route::get('/customers/{id}', [UserController::class,'show'])->name('admin.customers.show');
        Route::post('/customers/{id}/status', [UserController::class,'status'])->name('admin.customers.status');
        Route::delete('/customers/{id}', [UserController::class,'destroy'])->name('admin.customers.destroy');
        Route::put('/customers/{id}', [UserController::class, 'update'])->name('admin.customers.update');

         Route::get('purchases', [PurchaseController::class, 'index'])->name('admin.purchases.index');
         Route::post('purchases', [PurchaseController::class, 'store'])->name('admin.purchases.store');
         Route::post('purchases/{id}/paid', [PurchaseController::class, 'markPaid'])->name('admin.purchases.paid');
         Route::delete('purchases/{id}', [PurchaseController::class, 'destroy'])->name('admin.purchases.destroy');


           Route::get('categories', [CategoryController::class, 'index'])->name('admin.categories.index');
           Route::get('categories/create', [CategoryController::class, 'create'])->name('admin.categories.create');
           Route::post('categories', [CategoryController::class, 'store'])->name('admin.categories.store');
           Route::get('categories/{id}/edit', [CategoryController::class, 'edit'])->name('admin.categories.edit');
           Route::put('categories/{id}', [CategoryController::class, 'update'])->name('admin.categories.update');
           Route::delete('categories/{id}', [CategoryController::class, 'destroy'])->name('admin.categories.destroy');



           Route::get('uploads', [UploadController::class, 'index'])->name('admin.uploads.index');
    Route::get('uploads/create', [UploadController::class, 'create'])->name('uploads.create');
    Route::post('uploads', [UploadController::class, 'store'])->name('admin.uploads.store');
    Route::get('uploads/{id}', [UploadController::class, 'show'])->name('admin.uploads.show');
    Route::get('uploads/{id}/edit', [UploadController::class, 'edit'])->name('admin.uploads.edit');
    Route::put('uploads/{id}', [UploadController::class, 'update'])->name('admin.uploads.update');
    Route::delete('uploads/{id}', [UploadController::class, 'destroy'])->name('admin.uploads.destroy');
   
    Route::get('/admin/search', [AdminController::class, 'search'])->name('admin.search');

        // Categories
        Route::prefix('categories')->group(function () {
            Route::get('/games', [CategoryController::class, 'games'])->name('admin.categories.games');
            Route::get('/ebooks', [CategoryController::class, 'ebooks'])->name('admin.categories.ebooks');
            Route::get('/music', [CategoryController::class, 'music'])->name('admin.categories.music');
            Route::get('/software', [CategoryController::class, 'software'])->name('admin.categories.software');
        });

        // Contact / Messages
        Route::get('/contact', [ContactController::class, 'index'])->name('admin.messages');
        Route::delete('/messages/{id}', [ContactController::class, 'destroy'])->name('admin.messages.delete');
        Route::post('/messages/{id}/reply', [ContactController::class, 'reply'])->name('admin.messages.reply');

        // Profile
        // Profile
Route::get('/profile', [AdminController::class, 'profile'])->name('admin.profile');
Route::put('/profile/{id}', [AdminController::class, 'updateProfile'])->name('admin.updateProfile');
Route::put('/{id}/update-picture', [AdminController::class, 'updatePicture'])->name('admin.updatePicture');

Route::patch('admin/uploads/{id}/commission', [UploadController::class, 'updateCommission'])->name('admin.uploads.updateCommission');


    
    Route::get('/wallet', [WalletController::class, 'adminWallet'])->name('admin.wallet');


           
        // Logout
        Route::post('/logout', [AuthController::class, 'logout'])->name('admin.logout');
    });
});

// ----------------------- PUBLISHER DASHBOARD -----------------------
Route::middleware(['auth', 'role:publisher'])->prefix('publisher')->name('publisher.')->group(function(){
    Route::get('/dashboard', [AuthController::class, 'publisherDashboard'])->name('dashboard');

    Route::get('uploads', [UploadController::class, 'index'])->name('uploads.index');
    Route::get('uploads/create', [UploadController::class, 'create'])->name('uploads.create');
    Route::post('uploads', [UploadController::class, 'store'])->name('uploads.store');
    Route::get('uploads/{id}', [UploadController::class, 'show'])->name('uploads.show');
    Route::get('uploads/{id}/edit', [UploadController::class, 'edit'])->name('uploads.edit');
    Route::put('uploads/{id}', [UploadController::class, 'update'])->name('uploads.update');
    Route::delete('uploads/{id}', [UploadController::class, 'destroy'])->name('uploads.destroy');

    Route::get('profile/{id}', [PublisherController::class, 'profile'])->name('profile');
    Route::put('profile/{id}', [PublisherController::class, 'updateProfile'])->name('updateProfile');

    Route::get('/wallet', [WalletController::class, 'publisherWallet'])->name('wallet');
});

// ----------------------- USER DASHBOARD -----------------------
// Checkout page ko sirf auth ke andar rakho (kyunki unpaid user bhi login hoga)
Route::middleware(['auth'])->group(function () {

Route::get('/checkout', [PaymentController::class, 'showCheckout'])->name('checkout');
Route::post('/checkout/wallet', [PaymentController::class, 'processWalletPayment'])->name('checkout.wallet');
Route::post('/checkout/pay', [PaymentController::class, 'stripePayment'])->name('checkout.pay');
Route::post('/paypal/capture', [PaymentController::class, 'paypalCapture'])->name('paypal.capture');
Route::get('/checkout/success', [PaymentController::class, 'success'])->name('checkout.success');
Route::get('/checkout/cancel', [PaymentController::class, 'cancel'])->name('checkout.cancel');



Route::get('/checkout', [PaymentController::class, 'showCheckout'])->name('checkout');
Route::post('/stripe-payment', [PaymentController::class, 'stripePayment'])->name('stripePayment');
Route::get('/payment-success', [PaymentController::class, 'success'])->name('payment.success');
Route::get('/payment-cancel', [PaymentController::class, 'cancel'])->name('payment.cancel');
Route::post('/wallet-payment', [PaymentController::class, 'processWalletPayment'])->name('wallet.payment');

Route::post('/paypal-capture', [PaymentController::class, 'paypalCapture'])->name('paypal.capture');

    // Cart Routes
Route::post('/cart/add/{id}', [CartController::class, 'add'])->name('cart.add');
Route::get('/cart', [CartController::class, 'view'])->name('cart.view');
Route::post('/cart/remove/{id}', [CartController::class, 'remove'])->name('cart.remove');

});

// Dashboard for paid users
Route::middleware(['auth', 'role:user'])->group(function () {
    // Route::get('/user/dashboard', [UserController::class, 'dashboard'])->name('user.dashboard');
     Route::get('/user/purchases', [PurchaseController::class, 'userpurchases'])->name('user.purchases');
     Route::get('/user/downloads', [PurchaseController::class, 'myDownloads'])->name('user.downloads');
     Route::get('/user/activity', [UserController::class, 'activity'])->name('user.activity');
     Route::delete('/user/activity/{id}', [UserController::class, 'deleteActivity'])->name('user.activity.delete');
     Route::get('user/profile', [UserController::class, 'profile'])->name('user.profile');
Route::put('user/profile/{id}', [UserController::class, 'updateProfile'])->name('user.updateProfile');
Route::put('/{id}/update-picture', [UserController::class, 'updatePicture'])->name('user.updatePicture');
Route::get('/user/search', [UserController::class, 'search'])->name('user.search');



});

Route::get('/dashboard', [UserController::class, 'dashboard'])
    ->name('user.dashboard')
    ->middleware(['auth', 'check.payment']);


// ----------------------- FALLBACK -----------------------
Route::fallback(function () {
    return response()->view('404', [], 404);
});
