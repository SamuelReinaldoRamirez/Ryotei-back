<?php
use Illuminate\Support\Facades\Session;
use App\Http\Controllers\PdfGeneratorController;
use App\Http\Controllers\Api\V1\CronJob;
use App\Http\Controllers\ChatbotController;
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
/*
 * These routes use the root namespace 'App\Http\Controllers\Web'.
 */
Route::namespace('Web')->group(function () {
    // All the folder based web routes
    include_route_files('web');

    Route::any('/check-owner-email', 'FrontPageController@checkOwnerEmail')->name('check-owner-email');
    Route::any('/check-company-email', 'FrontPageController@checkCompanyEmail')->name('check-company-email');
    Route::any('/submit-owner-registration-form', 'FrontPageController@submitRegistration')->name('submit-owner-registration-form');
    
    Route::get('/', 'FrontPageController@index')->name('index');
    Route::get('/driverpage', 'FrontPageController@driverp')->name('driverpage');
    Route::get('/howdriving', 'FrontPageController@howdrive')->name('howdriving');
    Route::get('/driverrequirements', 'FrontPageController@driverrequirement')->name('driverrequirements');
    Route::get('/safety', 'FrontPageController@safetypage')->name('safety');
    Route::get('/serviceareas', 'FrontPageController@serviceareaspage')->name('serviceareas');
    Route::get('/compliance', 'FrontPageController@complaincepage')->name('complaince');
    Route::get('/privacy', 'FrontPageController@privacypage')->name('privacy');
    Route::get('/terms', 'FrontPageController@termspage')->name('terms');
    Route::get('/dmv', 'FrontPageController@dmvpage')->name('dmv');
    Route::get('/contactus', 'FrontPageController@contactuspage')->name('contactus');
    Route::post('/contactussendmail','FrontPageController@contactussendmailadd')->name('contactussendmail');
    Route::get('/register', 'FrontPageController@registerpage')->name('register');

    

    // new route
    Route::get('/howitworks', 'FrontPageController@howitworkspage')->name('howitworks');

    // Multilingual Web
    Route::get('change_language', 'FrontPageController@change_language')->name('change_language');
    // Multilingual Web

    Route::get('mercadopago-checkout',function(){
        return view('mercadopago.checkout');
    });

    Route::get('sadad-checkout',function(){
        return view('sadad.checkout');
    });

    Route::get('get-country-data','FrontPageController@country_code');
    // Route::get('mercadopago-success','MercadopagoController@success');
    Route::post('flutter-wave','MercadopagoController@flutterWaveSuceess');

    //payment
    Route::get('payment','FrontPageController@payment');

    //paypall
    // paypal?amount=100&payment_for=wallet&currency=USD&user_id=2&payment_for=wallet&request_id
    Route::get('paypal', 'PayPalController@index')->name('paypal');
    Route::post('paypal/payment', 'PayPalController@payment')->name('paypal.payment');
    Route::get('paypal/payment/success', 'PayPalController@paymentSuccess')->name('paypal.payment.success');
    Route::get('paypal/payment/cancel', 'PayPalController@paymentCancel')->name('paypal.payment/cancel');
    //stripe
    // stripe?amount=100&payment_for=wallet&currency=USD&user_id=2&payment_for=wallet&request_id
    Route::get('stripe', 'StripeController@stripe');
    Route::post('stripe-checkout', 'StripeController@stripeCheckout')->name('checkout.process');
    Route::get('stripe-checkout-success', 'StripeController@stripeCheckoutSuccess')->name('checkout.success');
    Route::get('stripe-checkout-error', 'StripeController@stripeCheckoutError')->name('checkout.failure');
    //fluterwave
    // flutterwave?amount=100&payment_for=wallet&currency=USD&user_id=2&payment_for=wallet&request_id
    Route::get('flutterwave', 'FlutterwaveController@index');
    Route::get('flutterwave/payment/success', 'FlutterwaveController@flutterwaveCheckout')->name('flutterwave.success');

    //paystack
    // paystack?amount=100&payment_for=wallet&currency=USD&user_id=2&payment_for=wallet&request_id
    Route::get('paystack', 'PaystackController@index');
    Route::get('paystack/payment/success', 'PaystackController@paystackCheckout')->name('paystack.success');
    //khalti
    Route::get('khalti', 'KhaltiController@index');
    Route::post('khalti/checkout', 'KhaltiController@khaltiCheckoutsuccess')->name('khalti.success');
    //razorpay
    Route::get('/razorpay', 'RazorPayController@razorpay');
    Route::get('/payment-success', 'RazorPayController@razorpay_success')->name('razorpay.success');
    //mercadopago
    // mercadopago?amount=100&payment_for=wallet&currency=USD&user_id=2&payment_for=wallet&request_id
    Route::get('mercadopago', 'MercadopagoController@mercadepago');
    Route::get('mercadopago/payment/success', 'MercadopagoController@mercadopagoCheckout')->name('mercadopago.success');

    //ccavenue Not completed
    // ccavenue?amount=100&payment_for=wallet&currency=USD&user_id=2&payment_for=wallet&request_id
    Route::get('ccavenue', 'CcavenueController@index');
    Route::post('ccavenue/checkout', 'CcavenueController@ccavenueCheckout')->name('ccavenue.checkout');
    Route::get('ccavenue/payment/success', 'CcavenueController@success')->name('ccavenue.payment.response');
    Route::get('ccavenue/payment/failure', 'CcavenueController@failure')->name('ccavenue.payment.cancel');

    Route::view("success",'success');
    Route::view("failure",'failure');
    Route::view("pending",'pending');

    // Website home route
    //Route::get('/', 'HomeController@index')->name('home');
});

Route::namespace('Web')->group(function () {
    Route::namespace('Admin')->group(function () {
        Route::get('html/{request_detail}','RequestController@EmailCustomerIvoiceDirect');
        Route::post('api/html', 'RequestController@generatePDF');
        Route::get('api/html/{id}', 'RequestController@EmailCustomerIvoiceDirect1');
        // TEST ROUTES
        Route::post('/save-pdf', 'RequestController@savePdf');
        Route::post('/send-email', 'RequestController@sendEmail');
    });
});
// COMMENT
// CRON JOBS Created by aamir
Route::get('suspend-driver', [CronJob::class, 'suspend_driver']);
Route::post('/chatbot', 'ChatbotController@getAnswer')->name('chatbot');
Route::get('suspend-owner', [CronJob::class, 'suspend_owner']);
Route::get('driver-withdrawal-requests', [CronJob::class, 'driver_withdrawal_requests']);
Route::get('suspend-fleet', [CronJob::class, 'suspend_fleet']);
// Route::get('suspend-fleet', [CronJob::class, 'suspend_fleet']);
Route::get('driver-weekly-request-report', [CronJob::class, 'driver_weekly_request_report']);
