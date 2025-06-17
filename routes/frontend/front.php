<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Frontend\HomeController;
use App\Http\Controllers\Frontend\Auth\LoginController;
use App\Http\Controllers\Frontend\Auth\RegisterController;
use App\Http\Controllers\Frontend\Auth\ForgotPasswordController;
use App\Http\Controllers\Frontend\PageController;
use App\Http\Controllers\Frontend\PaymentController;
use App\Http\Controllers\Frontend\StripeWebhooksController;
use App\Http\Controllers\Frontend\TemporaryBasketController;
use Illuminate\Http\Request;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', [HomeController::class, 'index'])->name('index');
Route::Post('/indexData', [HomeController::class, 'indexData'])->name('indexData');



Route::get('/login', [LoginController::class, 'loginForm'])->name('auth.loginForm');
Route::post('/login-check', [LoginController::class, 'loginCheck'])->name('auth.loginCheck');
Route::get('/logout', [LoginController::class, 'logout'])->name('auth.logout');


Route::get('/contact-us', [PageController::class, 'contactUs'])->name('page.contactUs');
Route::get('/about-us', [PageController::class, 'aboutUs'])->name('page.aboutUs');
Route::get('/shipping-policy', [PageController::class, 'shippingPolicy'])->name('page.shippingPolicy');
Route::get('/terms-and-service', [PageController::class, 'termsAndService'])->name('page.termsAndService');
Route::get('/returns-Policy', [PageController::class, 'returnsPolicy'])->name('page.returnsPolicy');
Route::get('/privacy-policy', [PageController::class, 'privacyPolicy'])->name('page.privacyPolicy');
Route::get('/blogs', [PageController::class, 'blogsPage'])->name('page.blogsPage');
Route::get('blogs/{slug}', [PageController::class, 'innerBlog'])->name('page.innerBlog');
Route::get('/products-inner-page', [PageController::class, 'productInnerPage'])->name('page.productInnerPage');
Route::get('/dashboard', [PageController::class, 'dashboard'])->name('page.dashboard')->middleware('auth');

Route::get('/fetch-products', [HomeController::class, 'fetchProducts'])->name('user.fetchProducts');
Route::get('/circular-freemium', [PageController::class, 'circularMarketplace'])->name('page.circularMarketplace');
Route::get('/lca', [PageController::class, 'lca'])->name('page.lca');
Route::get('/esg', [PageController::class, 'esg'])->name('page.esg');
Route::get('/join-supplier', [PageController::class, 'joinSupplier'])->name('page.joinSupplier');
Route::get('/circuler-freemium', [PageController::class, 'circulerFreemium'])->name('page.circulerFreemium');
Route::get('/circular-marketplace', [PageController::class, 'circulermarketplacee'])->name('page.circulermarketplacee');
Route::get('/why-procurecircular', [PageController::class, 'whyProcure'])->name('page.whyProcure');

Route::get('/get-latlong', function (Request $request) {
    return response()->json(getLatLong($request->query('country')));
});

// Supplier Routes
Route::post('/basket-data-save', [TemporaryBasketController::class, 'basketDataSave'])->name('temporary.basketDataSave');
Route::post('/process-payment', [PaymentController::class, 'processPayment'])->name('payment.processPayment');

Route::post('/add-card', [PaymentController::class, 'addCard'])->name('addCard');

Route::post('/select-card', [PaymentController::class, 'selectCard'])->name('selectCard');

Route::get('payment-cancelled', [PaymentController::class, 'failedForProduct']);
Route::get('buyer/thank-you', [PaymentController::class, 'thankYouPage'])->name('thankYouPage');
Route::get('buyer/thank-you-buyer', [PaymentController::class, 'thankYouPageBuyer'])->name('thankYouPageBuyer');
Route::post('stripe/webhook', [StripeWebhooksController::class, 'handleWebhook']);

Route::get('/registration', [RegisterController::class, 'registration'])->name('auth.registration');
Route::post('/registration-create', [RegisterController::class, 'create'])->name('auth.create');
Route::get('/account-verify/{token}', [RegisterController::class, 'accountVerify'])->name('auth.accountVerify');
Route::get('/forgot-password', [ForgotPasswordController::class, 'showLinkRequestForm'])->name('auth.showLinkRequestForm');
Route::post('/forget-password', [ForgotPasswordController::class, 'submitForgetPasswordForm'])->name('auth.forgetpasswords.post');
Route::get('/reset-password/{token}', [ForgotPasswordController::class, 'showResetPasswordForm'])->name('auth.passwords.get');
Route::post('/reset-password', [ForgotPasswordController::class, 'submitResetPasswordForm'])->name('auth.resetpasswords.post');