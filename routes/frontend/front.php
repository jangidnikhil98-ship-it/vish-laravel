<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Frontend\HomeController;
use App\Http\Controllers\Frontend\Auth\LoginController;
use App\Http\Controllers\Frontend\ProductDetailController;
use App\Http\Controllers\Frontend\UserController;
use App\Http\Controllers\Frontend\Auth\RegisterController;
use App\Http\Controllers\Frontend\Auth\ForgotPasswordController;
use App\Http\Controllers\Frontend\supplierController;
use App\Http\Controllers\Frontend\PageController;
use App\Http\Controllers\Frontend\Supplier\ManageStocklistController;
use App\Http\Controllers\Frontend\Supplier\SupplierDashboardController;
use App\Http\Controllers\Frontend\Supplier\SupplierOrderManagementController;
use App\Http\Controllers\Frontend\Supplier\SupplierCircularMarketPlaceController;
use App\Http\Controllers\Frontend\Buyer\BuyerCircularMarketPlaceController;
use App\Http\Controllers\Frontend\Buyer\BuyerDashboardController;
use App\Http\Controllers\Frontend\Buyer\BuyerOrderManagementController;
use App\Http\Controllers\Frontend\Buyer\BuyerBasketController;
use App\Http\Controllers\Frontend\PaymentController;
use App\Http\Controllers\Frontend\BookDemoController;
use App\Http\Controllers\Frontend\SubscriptionController;
use App\Http\Controllers\Frontend\StripeWebhooksController;
use App\Http\Controllers\Frontend\Buyer\BuyerRequestManagementController;
use App\Http\Controllers\Frontend\Supplier\SupplierRequestManagementController;
use App\Http\Controllers\Frontend\Buyer\InvoicesController;
use App\Http\Controllers\Frontend\Supplier\SupplierInvoicesController;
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


Route::get('/search', [ProductDetailController::class, 'searchPage'])->name('search');


Route::get('/contact-us', [PageController::class, 'contactUs'])->name('page.contactUs');
Route::get('/book-demo', [BookDemoController::class, 'index'])->name('demo.index');
Route::post('/create-book-demo', [BookDemoController::class, 'createDemo'])->name('demo.createDemo');
Route::post('/contact-us', [PageController::class, 'submitEnquiry'])->name('page.submitEnquiry');
Route::get('/product-details', [PageController::class, 'productDetailWithoutLogin'])->name('page.productDetailWithoutLogin');
Route::get('/plans-details', [PageController::class, 'plansDetails'])->name('page.plansDetails');

Route::post('/search-history', [UserController::class, 'searchHistory'])->name('user.searchHistory');
Route::post('/search-data', [UserController::class, 'searchData'])->name('user.searchData');
Route::post('/clear-search-history', [UserController::class, 'clearSearchHistory'])->name('user.clearSearchHistory');
Route::post('/favorite-product', [UserController::class, 'favoriteProduct'])->name('user.favoriteProduct');

Route::get('/search-suggestions', [UserController::class, 'getSuggestions'])->name('user.searchSuggestions');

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







// Buyer Routes
Route::group(["prefix" => "buyer", "middleware" => ["auth", "role:buyer"]], function () {
    Route::get('/home', [UserController::class, 'buyerHome'])->name('buyer.home');
    Route::get('/circular-market-place', [BuyerCircularMarketPlaceController::class, 'circularMarketPlace'])->name('buyer.circularMarketPlace');
    Route::get('/order-management', [BuyerOrderManagementController::class, 'orderManagement'])->name('buyer.orderManagement');
    Route::post('/order-management-data', [BuyerOrderManagementController::class, 'orderManagementData'])->name('buyer.orderManagementData');
    Route::post('/cancel-order', [BuyerOrderManagementController::class, 'cancelOrder'])->name('buyer.cancelOrder');
    Route::get('/order-management-order-details', [BuyerOrderManagementController::class, 'orderDetails'])->name('buyer.orderDetails');
    Route::post('/shiping-cost', [BuyerOrderManagementController::class, 'payShipingCost'])->name('buyer.payShipingCost');

    Route::post('/order-management-status-update', [BuyerOrderManagementController::class, 'orderManagementStatusUpdate'])->name('buyer.orderManagementStatusUpdate');

    Route::post('/circular-market-place-data', [BuyerCircularMarketPlaceController::class, 'circularMarketPlaceData'])->name('buyer.circularMarketPlaceData');
    Route::post('/circular-market-place-data-map', [BuyerCircularMarketPlaceController::class, 'circularMarketPlaceDataMap'])->name('buyer.circularMarketPlaceDataMap');
    Route::get('/dashboard', [BuyerDashboardController::class, 'dashboard'])->name('buyer.dashboard');
    Route::get('/product-detail', [BuyerDashboardController::class, 'buyerProductDetails'])->name('buyer.buyerProductDetails');
    Route::get('/contact-us', [PageController::class, 'buyerContactUs'])->name('page.buyerContactUs');
    Route::delete('/basket', [BuyerBasketController::class, 'destroy'])->name('basket.destroy');
    Route::post('/add-to-basket', [BuyerBasketController::class, 'addToBasket'])->name('basket.addToBasket');
    Route::post('/update-basket', [BuyerBasketController::class, 'updateBasket'])->name('basket.updateBasket');
    Route::post('/remove-basket-item', [BuyerBasketController::class, 'removeBasketItem'])->name('basket.removeBasketItem');
    Route::get('/basket-detail', [BuyerBasketController::class, 'basketDetail'])->name('basket.basketDetail');
    Route::get('/basket-detail-buy-now', [BuyerBasketController::class, 'basketDetail'])->name('basket.basketDetailBuyNow');
    Route::get('/basket-detail-sample-order-now', [BuyerBasketController::class, 'basketDetail'])->name('basket.basketDetailSampleOrderNow');
    Route::post('/add-address', [BuyerBasketController::class, 'addAddress'])->name('basket.addAddress');
    Route::post('/add-billing-address', [BuyerBasketController::class, 'addBillingAddress'])->name('basket.addBillingAddress');
    Route::post('/delete-address', [BuyerBasketController::class, 'deleteAddress'])->name('basket.deleteAddress');
    Route::post('/delete-billing-address', [BuyerBasketController::class, 'deleteBillingAddress'])->name('basket.deleteBillingAddress');
    Route::post('/update-address', [BuyerBasketController::class, 'updateAddress'])->name('basket.updateAddress');
    Route::post('/update-billing-address', [BuyerBasketController::class, 'updateBillingAddress'])->name('basket.updateBillingAddress');
    Route::post('/update-basket-address', [BuyerBasketController::class, 'updateBasketAddress'])->name('basket.updateBasketAddress');
    Route::get('/favourites', [UserController::class, 'favourites'])->name('user.favourites');
    Route::post('/favourite-product-delete', [UserController::class, 'favouriteProductDelete'])->name('user.favouriteProductDelete');
    Route::get('/profile', [UserController::class, 'profile'])->name('buyer.profile');
    Route::post('/profile/update/', [UserController::class, 'updateBuyerProfileUpdate'])->name('buyer.profileUpdate');
    Route::post('/profile/password-update/', [UserController::class, 'updateBuyerPasswordUpdate'])->name('buyer.profilePasswordUpdate');
    Route::post('/profile/company-update/', [UserController::class, 'updateBuyerCompanyUpdate'])->name('buyer.companyUpdate');
    Route::post('/profile/billing-update/', [UserController::class, 'updateBuyerBillingUpdate'])->name('buyer.billingUpdate');
    Route::get('/subscription', [SubscriptionController::class, 'paymentPage'])->name('buyer.paymentPage');
    Route::get('/request-to-marketplace', [BuyerRequestManagementController::class, 'requestManagement'])->name('buyer.requestManagement');

    Route::get('/create-request-to-marketplace', [BuyerRequestManagementController::class, 'createRequest'])->name('buyer.createRequest');
    Route::post('/create-request-to-marketplace', [BuyerRequestManagementController::class, 'storeRequest'])->name('buyer.storeRequest');
    Route::post('/shipping-billing-address',[BuyerRequestManagementController::class,'shippingBillingAddress'])->name('buyer.shippingBillingAddress');
    Route::post('/shipping-address',[BuyerRequestManagementController::class,'shippingAddress'])->name('buyer.shippingAddress');
    Route::post('/shipping-address-add',[BuyerRequestManagementController::class,'addShippingAddress'])->name('buyer.addShippingAddress');
    Route::post('/billing-address',[BuyerRequestManagementController::class,'billingAddress'])->name('buyer.billingAddress');

    Route::post('/marketplace-request-data', [BuyerRequestManagementController::class, 'marketplaceRequestData'])->name('buyer.marketplaceRequestData');
    Route::post('/make-payment', [SubscriptionController::class, 'makePayment'])->name('buyer.makepayment');

    Route::get('/marketplace-request-detail', [BuyerRequestManagementController::class, 'marketplaceRequestDetail'])->name('buyer.marketplaceRequestDetail');
    Route::get('/marketplace-request-detail-offer', [BuyerRequestManagementController::class, 'marketplaceRequestDetailOffer'])->name('buyer.marketplaceRequestDetailOffer');
    Route::post('/marketplace-request-detail-offer-update',[BuyerRequestManagementController::class,'offerStatusUpdate'])->name('buyer.marketplaceRequestDetailOfferUpdate');
    Route::post('/marketplace-request-detail-counter-offer',[BuyerRequestManagementController::class,'buyerCounterOffer'])->name('buyer.marketplaceRequestDetailCounterOffer');

    Route::get('buyer/success-for-product-shippingCost', [BuyerOrderManagementController::class, 'successForProductshippingCost'])->name('successForProductshippingCost');

    Route::post('/buy-now', [BuyerBasketController::class, 'buyNow'])->name('basket.buyNow');
    Route::post('/sample-order-now', [BuyerBasketController::class, 'sampleOrderNow'])->name('basket.sampleOrderNow');



    Route::post('/delete-card', [BuyerBasketController::class, 'deleteCard'])->name('basket.deleteCard');

    Route::get('/invoices', [InvoicesController::class, 'invoices'])->name('buyer.invoices');
    Route::get('/download-invoice/{number}', [InvoicesController::class, 'invoicesDownload'])->name('buyer.invoicesDownload');
    Route::post('/invoice-data', [InvoicesController::class, 'invoiceData'])->name('buyer.invoiceData');
    Route::post('/repeat-order', [BuyerOrderManagementController::class, 'repeatOrder'])->name('buyer.repeatOrder');
    Route::get('/get-shipping-address', [BuyerBasketController::class, 'getShippingAddress'])->name('basket.getShippingAddress');

});

// Supplier Routes
Route::group(["prefix" => "supplier", "middleware" => ["auth", "role:supplier"]], function () {
    Route::get('/home', [UserController::class, 'supplierHome'])->name('supplier.home');
    Route::get('/circular-market-place', [SupplierCircularMarketPlaceController::class, 'circularMarketPlace'])->name('supplier.circularMarketPlace');
    Route::post('/circular-market-place-data', [SupplierCircularMarketPlaceController::class, 'circularMarketPlaceData'])->name('supplier.circularMarketPlaceData');
    Route::get('/circular-market-place-product-details', [SupplierCircularMarketPlaceController::class, 'productDetails'])->name('supplier.productDetails');
    Route::get('/order-management', [SupplierOrderManagementController::class, 'orderManagement'])->name('supplier.orderManagement');
    Route::post('/order-management-data', [SupplierOrderManagementController::class, 'orderManagementData'])->name('supplier.orderManagementData');
    Route::post('/save-shipping-details', [SupplierOrderManagementController::class, 'saveShippingDetails'])->name('supplier.saveShippingDetails');

    Route::post('/upload-invoice', [SupplierOrderManagementController::class, 'uploadInvoice'])->name('supplier.uploadInvoice');

     Route::get('/get-shipping-details', [SupplierOrderManagementController::class, 'getShippingDetails'])->name('supplier.getShippingDetails');


    Route::get('/order-management-confirm-order', [SupplierOrderManagementController::class, 'ConfirmOrder'])->name('supplier.ConfirmOrder');
    Route::get('/order-details', [SupplierOrderManagementController::class, 'orderDetails'])->name('supplier.orderDetails');
    Route::post('/order-management-confirm-order-item', [SupplierOrderManagementController::class, 'ConfirmOrderItem'])->name('supplier.ConfirmOrderItem');

    Route::post('/order-management-decline-order', [SupplierOrderManagementController::class, 'DeclineOrder'])->name('supplier.DeclineOrder');

    Route::post('/order-management-decline-order-item', [SupplierOrderManagementController::class, 'DeclineOrderItem'])->name('supplier.DeclineOrderItem');

    Route::get('/order-management-shipping-cost', [SupplierOrderManagementController::class, 'shippingCost'])->name('supplier.shippingCost');



    Route::get('/dashboard', [SupplierDashboardController::class, 'dashboard'])->name('supplier.dashboard');
    Route::get('/manage-stocklist', [ManageStocklistController::class, 'manageStocklist'])->name('supplier.manageStocklist');
    Route::get('/contact-us', [PageController::class, 'supplierContactUs'])->name('page.supplierContactUs');
    Route::Post('/orders', [SupplierDashboardController::class, 'supplierOrders'])->name('supplier.supplierOrders');
    Route::get('/product-detail', [SupplierDashboardController::class, 'supplierProductDetails'])->name('supplier.supplierProductDetails');
    Route::post('/manage-stocklist-uploaded-data', [ManageStocklistController::class, 'stocklistcsvUploadedData'])->name('supplier.stocklistcsvUploadedData');
    Route::post('/delete-product', [ManageStocklistController::class, 'deleteProduct'])->name('supplier.deleteProduct');
    Route::post('/csv-upload', [ManageStocklistController::class, 'uploadCsv'])->name('supplier.uploadCsv');
    Route::post('/product-image-upload', [ManageStocklistController::class, 'productImageupload'])->name('supplier.productImageupload');
    Route::post('/update-stock-quantity', [ManageStocklistController::class, 'updateStockQuantity'])->name('supplier.updateStockQuantity');
    Route::post('/upload-product-media', [ManageStocklistController::class, 'uploadProductMedia'])->name('supplier.uploadProductMedia');

    Route::get('/add-product', [ManageStocklistController::class, 'addProduct'])->name('supplier.addProduct');
    Route::post('/add-product', [ManageStocklistController::class, 'storeProduct'])->name('supplier.storeProduct');

    Route::post('/get-product-images', [ManageStocklistController::class, 'getProductImage'])->name('supplier.getProductImage');
    Route::delete('/delete-product-images', [ManageStocklistController::class, 'deleteProductImage'])->name('supplier.deleteProductImage');
    Route::delete('/media/delete', [ManageStocklistController::class, 'mediaDestroy'])->name('supplier.mediaDestroy');


    Route::get('/subscription', [SubscriptionController::class, 'paymentPage'])->name('supplier.paymentPage');
    Route::post('/make-payment', [SubscriptionController::class, 'makePayment'])->name('supplier.makepayment');


    Route::get('profile', [UserController::class, 'profile'])->name('supplier.profile');

    Route::post('/profile/update/', [UserController::class, 'updateBuyerProfileUpdate'])->name('supplier.profileUpdate');
    Route::post('/profile/password-update/', [UserController::class, 'updateBuyerPasswordUpdate'])->name('supplier.profilePasswordUpdate');
    Route::post('/profile/company-update/', [UserController::class, 'updateBuyerCompanyUpdate'])->name('supplier.companyUpdate');
    Route::post('/profile/billing-update/', [UserController::class, 'updateBuyerBillingUpdate'])->name('supplier.billingUpdate');


    Route::get('/marketplace-requests', [SupplierRequestManagementController::class, 'marketplaceRequests'])->name('supplier.marketplaceRequests');
    Route::post('/marketplace-requests-data', [SupplierRequestManagementController::class, 'marketplaceRequestsData'])->name('supplier.marketplaceRequestsData');

    Route::get('/marketplace-requests-detail', [SupplierRequestManagementController::class, 'marketplaceRequestDetail'])->name('supplier.marketplaceRequestDetail');

    Route::post('/marketplace-requests-data-store', [SupplierRequestManagementController::class, 'marketplaceRequestsDataStore'])->name('supplier.marketplaceRequestsDataStore');

    Route::get('/invoices', [SupplierInvoicesController::class, 'invoices'])->name('supplier.invoices');
    Route::get('/download-purchase-order/{number}', [SupplierInvoicesController::class, 'downloadPurchaseOrder'])->name('supplier.downloadPurchaseOrder');
    Route::post('/purchase-orders-data', [SupplierInvoicesController::class, 'poDataSupplier'])->name('supplier.poDataSupplier');
    Route::post('/supplier-invoice-data', [SupplierInvoicesController::class, 'invoiceDataSupplier'])->name('supplier.invoiceDataSupplier');
    Route::get('/download-invoice/{number}', [SupplierInvoicesController::class, 'downloadInvoice'])->name('supplier.downloadInvoice');
    Route::post('/download-selected-pos', [SupplierInvoicesController::class, 'downloadSelectedPOs'])->name('supplier.downloadSelectedPOs');
    Route::post('/download-multiple-invoices', [SupplierInvoicesController::class, 'downloadMultipleInvoices'])->name('supplier.downloadMultipleInvoices');

    Route::get('/export-products-excel', [ManageStocklistController::class, 'exportProductsExcel'])->name('supplier.exportProductsExcel');


});

Route::post('/basket-data-save', [TemporaryBasketController::class, 'basketDataSave'])->name('temporary.basketDataSave');
Route::post('/process-payment', [PaymentController::class, 'processPayment'])->name('payment.processPayment');

Route::post('/add-card', [PaymentController::class, 'addCard'])->name('addCard');

Route::post('/select-card', [PaymentController::class, 'selectCard'])->name('selectCard');

Route::get('payment-cancelled', [PaymentController::class, 'failedForProduct']);
Route::get('buyer/thank-you', [PaymentController::class, 'thankYouPage'])->name('thankYouPage');
Route::get('buyer/thank-you-buyer', [PaymentController::class, 'thankYouPageBuyer'])->name('thankYouPageBuyer');
Route::get('success', [SubscriptionController::class, 'success']);
Route::post('stripe/webhook', [StripeWebhooksController::class, 'handleWebhook']);

Route::get('/registration', [RegisterController::class, 'registration'])->name('auth.registration');
Route::post('/registration-create', [RegisterController::class, 'create'])->name('auth.create');
Route::get('/account-verify/{token}', [RegisterController::class, 'accountVerify'])->name('auth.accountVerify');
Route::get('/cities-by-country/{countryId}', [RegisterController::class, 'getCitiesByCountry']);
Route::get('/regions-by-country/{countryId}', [RegisterController::class, 'getRegionsByCountry']);



Route::get('/forgot-password', [ForgotPasswordController::class, 'showLinkRequestForm'])->name('auth.showLinkRequestForm');
Route::post('/forget-password', [ForgotPasswordController::class, 'submitForgetPasswordForm'])->name('auth.forgetpasswords.post');
Route::get('/reset-password/{token}', [ForgotPasswordController::class, 'showResetPasswordForm'])->name('auth.passwords.get');
Route::post('/reset-password', [ForgotPasswordController::class, 'submitResetPasswordForm'])->name('auth.resetpasswords.post');

Route::get('/callback', [InvoicesController::class, 'handleCallback'])->name('xero.handleCallback');


Route::get('/xero/organizations', [InvoicesController::class, 'getOrganizations']);