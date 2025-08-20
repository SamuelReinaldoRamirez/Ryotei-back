<?php
use Illuminate\Http\Request;
Route::namespace('Common')->group(function () {
    // List all the cities.
    Route::get('cities', 'CityController@index');
    // Get Cities by State
    Route::get('cities/by/state/{state_id}', 'CityController@byState');
    // Get the city by its id.
    Route::get('cities/{city}', 'CityController@show');
    // List all the states.
    Route::get('states', 'StateController@index');
    // Get the state by its id.
    Route::get('states/{state}', 'StateController@show');
    // Get all the countries.
    Route::get('countries', 'CountryController@index');
    Route::get('countries-new', 'CountryController@indexNew');
    // Get Language translation for mobile
    Route::get('translation/get', 'TranslationController@index');
    Route::get('translation-flutter/get', 'TranslationController@flutterTrnaslation');
    // Get all the ServiceLocation.
    Route::get('servicelocation', 'ServiceLocationController@index');
    Route::get('onboarding-user', 'OnboardingController@indexUser');
    Route::get('onboarding-driver', 'OnboardingController@indexDriver');

    // Created by aamir
    Route::get('end-journey-send-email','CountryController@end_journey_send_email');

    Route::post('driver-order-form', 'ServiceLocationController@driverOrderForm')->name("driver-order-form");
    
    Route::post('driver-vehicle', 'ServiceLocationController@driverVehicle');
    
    Route::post('get-invoice', 'CommonController@invoice');
    // To download the pdf file
    Route::post('upload-pdf', 'CommonController@uploadPDF');

    Route::get('driver-order-form-page', function (Request $request) {
        $data = $request->only([
            'location', 'companyName', 'companyID', 'vehicleNumber', 
            'driverName', 'userName', 'price', 'bookingDate', 
            'pickupTime', 'pickupAddress', 'dropAddress'
        ]);
        return view('driver_order_form', $data);
    })->name('driver-order-form-page');
});