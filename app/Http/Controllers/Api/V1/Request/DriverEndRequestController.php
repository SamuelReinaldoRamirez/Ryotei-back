<?php

namespace App\Http\Controllers\Api\V1\Request;

use App\Jobs\NotifyViaMqtt;
use App\Models\Admin\Promo;
use App\Jobs\NotifyViaSocket;
use Kreait\Firebase\Contract\Database;
use Carbon\Carbon;
use App\Models\Admin\PromoUser;
use App\Base\Constants\Masters\UnitType;
use App\Base\Constants\Masters\PushEnums;
use App\Base\Constants\Masters\PaymentType;
use App\Base\Constants\Masters\WalletRemarks;
use App\Http\Controllers\Api\V1\BaseController;
use App\Http\Requests\Request\DriverEndRequest;
use App\Jobs\Notifications\AndroidPushNotification;
use App\Transformers\Requests\TripRequestTransformer;
use App\Models\Admin\ZoneTypePackagePrice;
use Illuminate\Support\Facades\Log;
use App\Models\Request\RequestCancellationFee;
use App\Base\Constants\Setting\Settings;
use App\Jobs\Notifications\SendPushNotification;
use App\Models\Master\MailTemplate;
use App\Mail\WelcomeMail;
use Illuminate\Support\Facades\Mail;
use App\Jobs\Mails\SendMailNotification;
use App\Jobs\Mails\SendInvoiceMailNotification;
use Illuminate\Http\Request;
use App\Models\Request\Request as RequestRequest;
use App\Models\Request\RequestCycles; 
use App\Models\Request\RequestBill; 
use App\Models\User;
use App\Helpers\Rides\RidePriceCalculationHelpers;
use App\Models\Admin\Driver;

/**
 * @group Driver-trips-apis
 *
 * APIs for Driver-trips apis
 */
class DriverEndRequestController extends BaseController
{
    use RidePriceCalculationHelpers;
    
    public function __construct(Database $database)
    {
        $this->database = $database;
    }
    /**
    * Driver End Request
    * @bodyParam request_id uuid required id request
    * @bodyParam distance double required distance of request
    * @bodyParam before_trip_start_waiting_time double required before arrival waiting time of request
    * @bodyParam after_trip_start_waiting_time double required after arrival waiting time of request
    * @bodyParam drop_lat double required drop lattitude of request
    * @bodyParam drop_lng double required drop longitude of request
    * @bodyParam drop_address double required drop drop Address of request
    * @responseFile responses/requests/request_bill.json
    *
    */
    public function endRequest(DriverEndRequest $request)
    {
        Log::info('Starting endRequest API call');
        
        // Get Request Detail
        $driver = auth()->user()->driver;
        Log::info('Driver ID: '.$driver->id);
    
        $request_detail = $driver->requestDetail()->where('id', $request->request_id)->first();
        Log::info('Request details found: '.($request_detail ? 'Yes' : 'No'));
    
        if (!$request_detail) {
            Log::error('Request not found for driver');
            $this->throwAuthorizationException();
        }
        
        Log::info('Request status - is_completed: '.$request_detail->is_completed.', is_cancelled: '.$request_detail->is_cancelled);
        
       
    
        // Validate Trip request data
        if ($request_detail->is_completed) {
            Log::info('Request already completed, returning existing bill');
            $request_result = fractal($request_detail, new TripRequestTransformer)->parseIncludes('requestBill');
            return $this->respondSuccess($request_result, 'request_ended');
        }
        if ($request_detail->is_cancelled) {
            Log::error('Request already cancelled');
            $this->throwCustomException('request cancelled');
        }
        
    
        $firebase_request_detail = $this->database->getReference('requests/'.$request_detail->id)->getValue();
        Log::info('Firebase request data: '.json_encode($firebase_request_detail));
    
        $request_place_params = ['drop_lat'=>$request->drop_lat,'drop_lng'=>$request->drop_lng,'drop_address'=>$request->drop_address];
    
        if ($firebase_request_detail) {
            if(array_key_exists('lat_lng_array',$firebase_request_detail)){
                $locations = $firebase_request_detail['lat_lng_array'];
                $request_place_params['request_path'] = $locations;
                Log::info('Added path data from Firebase');
            }
        }
    
        // Update Droped place details
        $request_detail->requestPlace->update($request_place_params);
        Log::info('Updated request place details');
    
        // Update Driver state as Available
        $request_detail->driverDetail->update(['available'=>true]);
        Log::info('Updated driver availability to true');
    
        // Get currency code of Request
        $service_location = $request_detail->zoneType->zone->serviceLocation;
        $currency_code = $service_location->currency_code;
        $requested_currency_symbol = $service_location->currency_symbol;
        Log::info("Currency: $currency_code, Symbol: $requested_currency_symbol");
    
        $ride_type = 1;
        $zone_type = $request_detail->zoneType;
        $zone_type_price = $zone_type->zoneTypePrice()->where('price_type', $ride_type)->first();
        Log::info('Zone type price found: '.($zone_type_price ? 'Yes' : 'No'));
    
        $distance = (double)$request->distance;
        $duration = $this->calculateDurationOfTrip($request_detail->trip_start_time);
        Log::info("Initial distance: $distance km, duration: $duration minutes");
    
        if(env('APP_FOR')!='demo'){
            Log::info('Calculating accurate distance matrix');
            if(get_settings('map_type')=='open_street'){
                Log::info('Using OpenStreetMap for distance calculation');
                $distance_and_duration = getDistanceMatrixByOpenstreetMap($request_detail->pick_lat, $request_detail->pick_lng, $request_detail->drop_lat, $request_detail->drop_lng);
                $distance_in_meters=$distance_and_duration['distance_in_meters'];
                $distance = $distance_in_meters / 1000;
    
                if ($distance < $request->distance) {
                    $distance = (double)$request->distance;
                    Log::info('Using request distance as it is larger: '.$distance);
                }
            } else {
                Log::info('Using Google Maps for distance calculation');
                $distance_matrix = get_distance_matrix($request_detail->pick_lat, $request_detail->pick_lng, $request_detail->drop_lat, $request_detail->drop_lng, true);
    
                if ($distance_matrix->status =="OK" && $distance_matrix->rows[0]->elements[0]->status != "ZERO_RESULTS") {
                    $distance_in_meters = get_distance_value_from_distance_matrix($distance_matrix);
                    $distance = ceil($distance_in_meters / 1000);
    
                    if ($distance < $request->distance) {
                        $distance = ceil((double)$request->distance);
                        Log::info('Using request distance as it is larger: '.$distance);
                    }
                }
            }
        }
    
        if ($request_detail->unit==UnitType::MILES) {
            $distance = ceil(kilometer_to_miles($distance));
            Log::info("Converted distance to miles: $distance");
        }
    
        $payment_status = ($request_detail->payment_opt == 2 || $request_detail->payment_opt == 0) ? true : false;
        $request_detail['is_paid'] = $payment_status;
        Log::info("Payment option: {$request_detail->payment_opt}, is_paid set to: $payment_status");
    
        $request_detail->update([
            'is_completed'=>true,
            'completed_at'=>date('Y-m-d H:i:s'),
            'total_distance'=>$distance,
            'total_time'=>$duration,
        ]);
        Log::info('Updated request as completed');
    
        $before_trip_start_waiting_time = $request->input('before_trip_start_waiting_time');
        $after_trip_start_waiting_time = $request->input('after_trip_start_waiting_time');
        Log::info("Waiting times - before: $before_trip_start_waiting_time, after: $after_trip_start_waiting_time");
    
        $subtract_with_free_waiting_before_trip_start = ($before_trip_start_waiting_time - $zone_type_price->free_waiting_time_in_mins_before_trip_start);
        $subtract_with_free_waiting_after_trip_start = ($after_trip_start_waiting_time - $zone_type_price->free_waiting_time_in_mins_after_trip_start);
        $waiting_time = ($subtract_with_free_waiting_before_trip_start+$subtract_with_free_waiting_after_trip_start);
    
        if($waiting_time<0){
            $waiting_time = 0;
        }
        Log::info("Calculated waiting time after free period: $waiting_time minutes");
    
        // Calculated Fares
        $promo_detail = null;
        if ($request_detail->promo_id) {
            $user_id = $request_detail->userDetail->id;
            Log::info("Applying promo code, promo ID: {$request_detail->promo_id}, user ID: $user_id");
            $promo_detail = $this->validateAndGetPromoDetail($request_detail->promo_id,$user_id);
            Log::info('Promo details: '.json_encode($promo_detail));
        }
    
        $pick_lat = $request_detail->pick_lat;
        $drop_lat = $request_detail->drop_lat;
        $pick_lng = $request_detail->pick_lng;
        $drop_lng = $request_detail->drop_lng;
        $timezone = $request_detail->serviceLocationDetail->timezone;
    
        Log::info('Calculating ride bill...');
        $calculated_bill = $this->calculateBillForARide(
            $pick_lat, $pick_lng, $drop_lat, $drop_lng, 
            $distance, $duration, $zone_type, $zone_type_price, 
            $promo_detail, $timezone, null, $waiting_time, $request_detail, $driver
        );
        Log::info('Calculated bill: '.json_encode($calculated_bill));
    
        $calculated_bill['before_trip_start_waiting_time'] = $before_trip_start_waiting_time;
        $calculated_bill['after_trip_start_waiting_time'] = $after_trip_start_waiting_time;
        $calculated_bill['calculated_waiting_time'] = $waiting_time;
        $calculated_bill['waiting_charge_per_min'] = $zone_type_price->waiting_charge;
    
        if($request_detail->is_rental && $request_detail->rental_package_id){
            Log::info('Processing rental ride calculation');
            $chosen_package_price = ZoneTypePackagePrice::where('zone_type_id',$request_detail->zone_type_id)
                ->where('package_type_id',$request_detail->rental_package_id)
                ->first();
    
            $previous_range = 0;
            $exceeding_range = 0;
            $package= null;
    
            if($package){
                $zone_type_price = $package;
            } else {
                $zone_type_price = $chosen_package_price;
            }
    
            $request_detail->rental_package_id = $zone_type_price->package_type_id;
            $request_detail->save();
    
            $calculated_bill = $this->calculateRentalRideFares($zone_type_price, $distance, $duration, $waiting_time, $promo_detail,$request_detail);
            Log::info('Rental calculated bill: '.json_encode($calculated_bill));
        }
    
        $calculated_bill['requested_currency_code'] = $currency_code;
        $calculated_bill['requested_currency_symbol'] = $requested_currency_symbol;
    
        // Handle payment options
        Log::info("Processing payment option: {$request_detail->payment_opt}");
        if ($request_detail->payment_opt==PaymentType::CASH) {
            $admin_commision_with_tax = $calculated_bill['admin_commision_with_tax'];
            Log::info("Cash payment - deducting admin commission: {$admin_commision_with_tax}");
    
            if ($request_detail->driverDetail->owner()->exists()) {
                Log::info("Driver has owner, deducting from owner wallet");
                $owner_wallet = $request_detail->driverDetail->owner->ownerWalletDetail;
    
                if ($owner_wallet) {
                    $owner_wallet->amount_spent += $admin_commision_with_tax;
                    $owner_wallet->amount_balance -= $admin_commision_with_tax;
                    $owner_wallet->save();
                    Log::info("Owner wallet updated");
    
                    $owner_wallet_history = $request_detail->driverDetail->owner->ownerWalletHistoryDetail()->create([
                        'amount' => $admin_commision_with_tax,
                        'transaction_id' => str_random(6),
                        'remarks' => WalletRemarks::ADMIN_COMMISSION_FOR_REQUEST,
                        'is_credit' => false
                    ]);
                    Log::info("Owner wallet history created");
                } else {
                    Log::error("Owner wallet not found");
                }
            } else {
                Log::info("No owner, deducting from driver wallet");
                $driver_wallet = $request_detail->driverDetail->driverWallet;
    
                if ($driver_wallet) {
                    $driver_wallet->amount_spent += $admin_commision_with_tax;
                    $driver_wallet->amount_balance -= $admin_commision_with_tax;
                    $driver_wallet->save();
                    Log::info("Driver wallet updated");
    
                    $driver_wallet_history = $request_detail->driverDetail->driverWalletHistory()->create([
                        'amount' => $admin_commision_with_tax,
                        'transaction_id' => str_random(6),
                        'remarks' => WalletRemarks::ADMIN_COMMISSION_FOR_REQUEST,
                        'is_credit' => false
                    ]);
                    Log::info("Driver wallet history created");
                } else {
                    Log::error("Driver wallet not found");
                }
            }
        } elseif ($request_detail->payment_opt==PaymentType::CARD) {
            Log::info("Card payment - marking as unpaid for later payment");
            $request_detail->save();
            $request_detail->fresh();
        } else { //PaymentType::WALLET
            Log::info("Wallet payment - processing");
            $chargable_amount = $calculated_bill['total_amount'];
            $user_wallet = $request_detail->userDetail->userWallet;
            Log::info("User wallet balance: {$user_wallet->amount_balance}, chargable amount: $chargable_amount");
    
            if ($chargable_amount<=$user_wallet->amount_balance) {
                Log::info("Sufficient balance, deducting from wallet");
                $user_wallet->amount_balance -= $chargable_amount;
                $user_wallet->amount_spent += $chargable_amount;
                $user_wallet->save();
    
                $user_wallet_history = $request_detail->userDetail->userWalletHistory()->create([
                    'amount'=>$chargable_amount,
                    'transaction_id'=>$request_detail->id,
                    'request_id'=>$request_detail->id,
                    'remarks'=>WalletRemarks::SPENT_FOR_TRIP_REQUEST,
                    'is_credit'=>false
                ]);
                Log::info("User wallet history created");
    
                // Add driver commission
                $driver_commision = $calculated_bill['driver_commision'];
                if($request_detail->driverDetail->owner()->exists()){
                    Log::info("Driver has owner, adding commission to owner wallet");
                    $owner_wallet = $request_detail->driverDetail->owner->ownerWalletDetail;
                    $owner_wallet->amount_added += $driver_commision;
                    $owner_wallet->amount_balance += $driver_commision;
                    $owner_wallet->save();
    
                    $owner_wallet_history = $request_detail->driverDetail->owner->ownerWalletHistoryDetail()->create([
                        'amount'=>$driver_commision,
                        'transaction_id'=>$request_detail->id,
                        'remarks'=>WalletRemarks::TRIP_COMMISSION_FOR_DRIVER,
                        'is_credit'=>true
                    ]);
                    Log::info("Owner wallet history created");
                } else {
                    Log::info("No owner, adding commission to driver wallet");
                    $driver_wallet = $request_detail->driverDetail->driverWallet;
                    $driver_wallet->amount_added += $driver_commision;
                    $driver_wallet->amount_balance += $driver_commision;
                    $driver_wallet->save();
    
                    $driver_wallet_history = $request_detail->driverDetail->driverWalletHistory()->create([
                        'amount'=>$driver_commision,
                        'transaction_id'=>$request_detail->id,
                        'remarks'=>WalletRemarks::TRIP_COMMISSION_FOR_DRIVER,
                        'is_credit'=>true
                    ]);
                    Log::info("Driver wallet history created");
                }
            } else {
                Log::info("Insufficient wallet balance, switching to cash payment");
                $request_detail->payment_opt = PaymentType::CASH;
                $request_detail->save();
                $admin_commision_with_tax = $calculated_bill['admin_commision_with_tax'];
    
                if($request_detail->driverDetail->owner()->exists()){
                    Log::info("Deducting admin commission from owner wallet");
                    $owner_wallet = $request_detail->driverDetail->owner->ownerWalletDetail;
                    $owner_wallet->amount_spent += $admin_commision_with_tax;
                    $owner_wallet->amount_balance -= $admin_commision_with_tax;
                    $owner_wallet->save();
    
                    $owner_wallet_history = $request_detail->driverDetail->owner->ownerWalletHistoryDetail()->create([
                        'amount'=>$admin_commision_with_tax,
                        'transaction_id'=>str_random(6),
                        'remarks'=>WalletRemarks::ADMIN_COMMISSION_FOR_REQUEST,
                        'is_credit'=>false
                    ]);
                } else {
                    Log::info("Deducting admin commission from driver wallet");
                    $driver_wallet = $request_detail->driverDetail->driverWallet;
                    $driver_wallet->amount_spent += $admin_commision_with_tax;
                    $driver_wallet->amount_balance -= $admin_commision_with_tax;
                    $driver_wallet->save();
    
                    $driver_wallet_history = $request_detail->driverDetail->driverWalletHistory()->create([
                        'amount'=>$admin_commision_with_tax,
                        'transaction_id'=>str_random(6),
                        'remarks'=>WalletRemarks::ADMIN_COMMISSION_FOR_REQUEST,
                        'is_credit'=>false
                    ]);
                }
            }
        }
    
        // Store Request bill
        Log::info('Attempting to create bill...');
        Log::info('Payment option: '.$request_detail->payment_opt);
        Log::info('Calculated bill data: '.json_encode($calculated_bill));
    
        if(($request_detail->payment_opt)==2) {
            Log::info('Payment option 2 (CARD) - marking as paid');
            $request_detail['is_paid'] = true;
            $bill = $request_detail->requestBill()->create($calculated_bill);
            Log::info('Bill created for card payment: '.json_encode($bill));
        } elseif($request_detail->payment_opt == 0) {
            Log::info('Payment option 0 - marking as paid without creating bill');
            $request_detail['is_paid'] = true;
        } else {
            Log::info('Other payment option - creating bill');
            $request_detail['is_paid'] = false;
            $bill = $request_detail->requestBill()->create($calculated_bill);
            Log::info('Bill created: '.json_encode($bill));
        }
    
        if (!$bill) {
            Log::error('Failed to create bill!');
            Log::error('Request detail: '.json_encode($request_detail->toArray()));
            Log::error('Calculated bill: '.json_encode($calculated_bill));
        } else {
            Log::info('Bill created successfully with ID: '.$bill->id);
        }
    
        $request_result = fractal($request_detail, new TripRequestTransformer)->parseIncludes(['requestBill','userDetail','driverDetail']);
    
        if ($request_detail->if_dispatch || $request_detail->user_id==null ) {
            Log::info('Dispatch request or no user, skipping notification');
            goto dispatch_notify;
        }
    
        // Send Push notification to the user
        $user = $request_detail->userDetail;
        $title = trans('push_notifications.trip_completed_title',[],$user->lang);
        $body = trans('push_notifications.trip_completed_body',[],$user->lang);
    
        $pus_request_detail = $request_result->toJson();
        $push_data = ['notification_enum'=>PushEnums::DRIVER_END_THE_TRIP,'result'=>(string)$pus_request_detail];
    
        $socket_data = new \stdClass();
        $socket_data->success = true;
        $socket_data->success_message  = PushEnums::DRIVER_END_THE_TRIP;
        $socket_data->result = $request_result;
    
        if(($user->email_confirmed) == true){
            Log::info('User email confirmed, would send email notification');
        }       
        $push_data = ['title' => $title,'message' => $body,'push_type'=>'general'];
        sendFCMnotification($push_data, $user);
        Log::info('Sent FCM notification to user');
    
        dispatch_notify:
    
        $get_request_datas = RequestCycles::where('request_id', $request_detail->id)->first();
        if($get_request_datas) { 
            Log::info('Updating request cycles data');
            $user_data = User::find(auth()->user()->driver->user_id);
            $request_data = json_decode(base64_decode($get_request_datas->request_data), true);
            $request_datas['request_id'] = $request_detail->id;
            $request_datas['user_id'] = $request_detail->user_id ?? $request_detail->adHocuserDetail->id; 
            $request_datas['driver_id'] = auth()->user()->driver->id;  
            $driver_details['name'] = auth()->user()->driver->name;
            $driver_details['mobile'] = auth()->user()->driver->mobile;
            $driver_details['image'] = $user_data->profile_picture;
            $rating = number_format(auth()->user()->rating, 2);
            $data[0]['rating'] = $rating; 
            $data[0]['status'] = 5;
            $data[0]['process_type'] = "trip_completed";
            $data[0]['orderby_status'] = intval($get_request_datas->orderby_status) + 1;
            $request_datas['orderby_status'] =  $data[0]['orderby_status']; 
            $data[0]['dricver_details'] = $driver_details;
            $data[0]['created_at'] = date("Y-m-d H:i:s", time());  
            $request_data1 = array_merge($request_data, $data);
            $request_datas['request_data'] = base64_encode(json_encode($request_data1)); 
            Log::info("Merged Data: " . json_encode($request_data1));
    
            $insert_request_cycles = RequestCycles::where('id',$get_request_datas->id)->update($request_datas);
        }
    
        Log::info('Ending request successfully');
        return $this->respondSuccess($request_result, 'request_ended');
    }

    public function calculateDurationOfTrip($start_time)
    {

        $current_time = date('Y-m-d H:i:s');

        $start_time = Carbon::parse($start_time);
        Log::info($start_time);
        $end_time = Carbon::parse($current_time);
        Log::info($end_time);
        $totald_duration = $end_time->diffInMinutes($start_time);
        Log::info($totald_duration);

        return $totald_duration;
    }

    /**
    * Calculate Ride fares
    *
    */
    public function calculateRideFares($zone_type_price, $distance, $duration, $waiting_time, $coupon_detail,$request_detail)
    {
        $request_place = $request_detail->requestPlace;

        $airport_surge = find_airport($request_place->pick_lat,$request_place->pick_lng);
        if($airport_surge==null){
            $airport_surge = find_airport($request_place->drop_lat,$request_place->drop_lng);
        }

        $airport_surge_fee = 0;

        if($airport_surge){

            $airport_surge_fee = $airport_surge->airport_surge_fee?:0;

        }


        // Distance Price
        $calculatable_distance = $distance - $zone_type_price->base_distance;
        $calculatable_distance = $calculatable_distance<0?0:$calculatable_distance;

        $price_per_distance = $zone_type_price->price_per_distance;

        // Validate if the current time in surge timings

        $timezone = $request_detail->serviceLocationDetail->timezone;

        $current_time = Carbon::now()->setTimezone($timezone);

        $day = $current_time->dayName;
        $current_time = $current_time->toTimeString();

        $zone_surge_price = $request_detail->zoneType->zone->zoneSurge()->where('day',$day)->whereTime('start_time','<=',$current_time)->whereTime('end_time','>=',$current_time)->first();

        if($zone_surge_price){

            $surge_percent = $zone_surge_price->value;

            $surge_price_additional_cost = ($price_per_distance * ($surge_percent / 100));

            $price_per_distance += $surge_price_additional_cost;

            $request_detail->is_surge_applied = true;

            $request_detail->save();

        }

        $distance_price = $calculatable_distance * $price_per_distance;

        // Time Price
        $time_price = $duration * $zone_type_price->price_per_time;
        // Waiting charge
        $waiting_charge = $waiting_time * $zone_type_price->waiting_charge;
        // Base Price
        $base_price = $zone_type_price->base_price;

        // Sub Total

        if($request_detail->zoneType->vehicleType->is_support_multiple_seat_price && $request_detail->passenger_count > 0){

            if($request_detail->passenger_count ==1){
                $seat_discount = $request_detail->zoneType->vehicleType->one_seat_price_discount;
            }
            if($request_detail->passenger_count ==2){
                $seat_discount = $request_detail->zoneType->vehicleType->two_seat_price_discount;
            }
            if($request_detail->passenger_count ==3){
                $seat_discount = $request_detail->zoneType->vehicleType->three_seat_price_discount;
            }
            if($request_detail->passenger_count ==4){
                $seat_discount = $request_detail->zoneType->vehicleType->four_seat_price_discount;
            }

            // $price_discount = ($sub_total * ($seat_discount / 100));


            // $sub_total -= $price_discount;

            $base_price -= ($base_price * ($seat_discount / 100));

            $distance_price -=  ($distance_price * ($seat_discount / 100));

            $time_price -=  ($time_price * ($seat_discount / 100));

            $airport_surge_fee -= ($airport_surge_fee * ($seat_discount / 100));

        }

        $sub_total = $base_price+$distance_price+$time_price+$waiting_charge + $airport_surge_fee;

        if($request_detail->is_bid_ride){

            $sub_total=$request_detail->accepted_ride_fare;
        }

        // Check for Cancellation fee

        $cancellation_fee = RequestCancellationFee::where('user_id',$request_detail->user_id)->where('is_paid',0)->sum('cancellation_fee');

        if($cancellation_fee >0){

            RequestCancellationFee::where('user_id',$request_detail->user_id)->update([
                'is_paid'=>1,
                'paid_request_id'=>$request_detail->id]);

            $sub_total += $cancellation_fee;

        }

        $discount_amount = 0;
        // if ($coupon_detail) {
        //     if ($coupon_detail->minimum_trip_amount < $sub_total) {
        //         $discount_amount = $sub_total * ($coupon_detail->discount_percent/100);
        //         if ($discount_amount > $coupon_detail->maximum_discount_amount) {
        //             $discount_amount = $coupon_detail->maximum_discount_amount;
        //         }
        //         $sub_total = $sub_total - $discount_amount;
        //     }
        // }



        if ($coupon_detail) {
            Log::info("coupon_detail");
            Log::info($coupon_detail);

            if($distance>=0){

            if ($coupon_detail->minimum_trip_amount < $sub_total) {
                $discount_amount = $sub_total * ($coupon_detail->discount_percent/100);

                if ($discount_amount > $coupon_detail->maximum_discount_amount) {
                    $discount_amount = $coupon_detail->maximum_discount_amount;
                }
                $sub_total = $sub_total - $discount_amount;
                $promo = new PromoUser();
                $promo->promo_code_id = $coupon_detail->id;
                $promo->user_id = $request_detail->user_id;
                $promo->request_id = $request_detail->id;
                $promo->save();
            }
            }else{
            $promoUsers =  PromoUser::where('request_id', $request_detail->id)->delete();
                Log::info("promoUsers");

            // Log::info($promoUsers);

            }

        }
        $zone_type = $request_detail->zoneType;
    
        // Get service tax percentage from settings
        $tax_percent = $zone_type->service_tax;
        $tax_amount = ($sub_total * ($tax_percent / 100));
        $app_for = config('app.app_for');
        // Get Admin Commision
        Log::info("__________tax_percent___________");
        Log::info($tax_percent);
        Log::info("__________zone_type___________");
        Log::info($zone_type);



        $admin_commission_type_for_driver = get_settings('admin_commission_type_for_driver');
        $admin_commision_type = $zone_type_price->zoneType->admin_commision_type;
        $service_fee = $zone_type_price->zoneType->admin_commision;
        $tax_percent = $zone_type_price->zoneType->service_tax; 
        $tax_amount = ($sub_total * ($tax_percent / 100));

        $driver = auth()->user()->driver;

        Log::info("__________tax_percent___________");
        Log::info($tax_percent);

        if($driver->owner_id != NULL){
            $admin_commission_type_for_driver = get_settings('admin_commission_type_for_owner');
            $service_fee_for_driver = get_settings('admin_commission_for_owner');
        }
        else {
            $admin_commission_type_for_driver = get_settings('admin_commission_type_for_driver');
            $service_fee_for_driver = get_settings('admin_commission_for_driver');
        }



        if($admin_commision_type==1){

        $admin_commision = ($sub_total * ($service_fee / 100));

        if($request_detail->is_bid_ride){

            $sub_total -=$admin_commision;

            $sub_total -=$tax_amount;


        }

        }else{
            $admin_commision = $service_fee;

            if($request_detail->is_bid_ride)
            {
                $sub_total -=$admin_commision;
                $sub_total -=$tax_amount;
            }
        }
        // Admin commision with tax amount
        $admin_commision_with_tax = $tax_amount + $admin_commision;
        $driver_commision = $sub_total+$discount_amount;


        // Driver Commission
        if($coupon_detail && $coupon_detail->deduct_from==2){
            $driver_commision = $sub_total;
        }

        if($admin_commission_type_for_driver==1){

        $admin_commision_from_driver = ($driver_commision * ($service_fee_for_driver / 100));

        }else{

            $admin_commision_from_driver = $service_fee_for_driver;

        }

        $driver_commision -= $admin_commision_from_driver;

        // Total Amount
        $total_amount = $sub_total + $admin_commision_with_tax;

        $admin_commision_with_tax += $admin_commision_from_driver;

        return $result = [
        'base_price'=>round($base_price,2),
        'base_distance'=>$zone_type_price->base_distance,
        'price_per_distance'=>$zone_type_price->price_per_distance,
        'distance_price'=>round($distance_price,2),
        'price_per_time'=>$zone_type_price->price_per_time,
        'time_price'=>round($time_price,2),
        'promo_discount'=>round($discount_amount,2),
        'waiting_charge'=>round($waiting_charge,2),
        'service_tax'=>round($tax_amount,2),
        'service_tax_percentage'=>$tax_percent,
        'admin_commision'=>round($admin_commision,2),
        'admin_commision_with_tax'=>round($admin_commision_with_tax,2),
        'driver_commision'=>round($driver_commision,2),
        'admin_commision_from_driver'=>round($admin_commision_from_driver,2),
        'total_amount'=>round($total_amount,2),
        'total_distance'=>$distance,
        'total_time'=>$duration,
        'airport_surge_fee'=>round($airport_surge_fee,2),
        'cancellation_fee'=>round($cancellation_fee,2)
        ];
    }

       /**
    * Calculate Ride fares
    *
    */
    public function calculateRentalRideFares($zone_type_price, $distance, $duration, $waiting_time, $coupon_detail,$request_detail)
    {
        $request_place = $request_detail->requestPlace;

        $airport_surge = find_airport($request_place->pick_lat,$request_place->pick_lng);
        if($airport_surge==null)
        {
            $airport_surge = find_airport($request_place->drop_lat,$request_place->drop_lng);
        }

        $airport_surge_fee = 0;

        if($airport_surge){

            $airport_surge_fee = $airport_surge->airport_surge_fee?:0;

        }


        // Distance Price
        $calculatable_distance = $distance - $zone_type_price->free_distance;
        $calculatable_distance = $calculatable_distance<0?0:$calculatable_distance;

        $price_per_distance = $zone_type_price->distance_price_per_km;

        // Validate if the current time in surge timings

        $timezone = $request_detail->serviceLocationDetail->timezone;

        $current_time = Carbon::now()->setTimezone($timezone);
        
        $day = $current_time->dayName;
        $current_time = $current_time->toTimeString();

        $zone_surge_price = $request_detail->zoneType->zone->zoneSurge()->where('day',$day)->whereTime('start_time','<=',$current_time)->whereTime('end_time','>=',$current_time)->first();

        if($zone_surge_price){

            $surge_percent = $zone_surge_price->value;

            $surge_price_additional_cost = ($price_per_distance * ($surge_percent / 100));

            $price_per_distance += $surge_price_additional_cost;

            $request_detail->is_surge_applied = true;

            $request_detail->save();

        }

        $distance_price = $calculatable_distance * $price_per_distance;
        // Time Price
        $time_price = ($duration-$zone_type_price->free_min) * $zone_type_price->time_price_per_min;
        // Waiting charge
        $waiting_charge = $waiting_time * $zone_type_price->waiting_charge;
        // Base Price
        $base_price = $zone_type_price->base_price;

        // Sub Total

        if($request_detail->zoneType->vehicleType->is_support_multiple_seat_price && $request_detail->passenger_count > 0){

            if($request_detail->passenger_count ==1){
                $seat_discount = $request_detail->zoneType->vehicleType->one_seat_price_discount;
            }
            if($request_detail->passenger_count ==2){
                $seat_discount = $request_detail->zoneType->vehicleType->two_seat_price_discount;
            }
            if($request_detail->passenger_count ==3){
                $seat_discount = $request_detail->zoneType->vehicleType->three_seat_price_discount;
            }
            if($request_detail->passenger_count ==4){
                $seat_discount = $request_detail->zoneType->vehicleType->four_seat_price_discount;
            }

            // $price_discount = ($sub_total * ($seat_discount / 100));


            // $sub_total -= $price_discount;

            $base_price -= ($base_price * ($seat_discount / 100));

            $distance_price -=  ($distance_price * ($seat_discount / 100));

            $time_price -=  ($time_price * ($seat_discount / 100));

            $airport_surge_fee -= ($airport_surge_fee * ($seat_discount / 100));

        }

        $sub_total = $base_price+$distance_price+$time_price+$waiting_charge + $airport_surge_fee;


        $discount_amount = 0;

         if ($coupon_detail) {
            if ($coupon_detail->minimum_trip_amount < $sub_total) {

                $discount_amount = $sub_total * ($coupon_detail->discount_percent/100);
                if ($discount_amount > $coupon_detail->maximum_discount_amount) {
                    $discount_amount = $coupon_detail->maximum_discount_amount;
                }

                $sub_total = $sub_total - $discount_amount;
            }
        }
        $zone_type = $request_detail->zoneType;

        // Get service tax percentage from settings
        $tax_percent = $zone_type->service_tax;
        $tax_amount = ($sub_total * ($tax_percent / 100));

        // Get Admin Commision
        $admin_commision_type = $zone_type_price->zoneType->admin_commision_type;
        $service_fee = $zone_type_price->zoneType->admin_commision;
        $tax_percent = $zone_type_price->zoneType->service_tax; 
        $tax_amount = ($sub_total * ($tax_percent / 100));
        $admin_commission_type_for_driver = get_settings('admin_commission_type_for_driver');

        $driver = auth()->user()->driver;



        if($driver->owner_id != NULL){
            $admin_commission_type_for_driver = get_settings('admin_commission_type_for_owner');
            $service_fee_for_driver = get_settings('admin_commission_for_owner');
        }
        else {
            $admin_commission_type_for_driver = get_settings('admin_commission_type_for_driver');
            $service_fee_for_driver = get_settings('admin_commission_for_driver');
        }
        
        if($admin_commision_type==1){

        $admin_commision = ($sub_total * ($service_fee / 100));

        }else{

            $admin_commision = $service_fee;

        }
        // Admin commision with tax amount
        $admin_commision_with_tax = $tax_amount + $admin_commision;
        $driver_commision = $sub_total+$discount_amount;
        // Driver Commission
        if($coupon_detail && $coupon_detail->deduct_from==2){
            $driver_commision = $sub_total;
        }

        if($admin_commission_type_for_driver==1){

        $admin_commision_from_driver = ($driver_commision * ($service_fee_for_driver / 100));

        }else{

            $admin_commision_from_driver = $service_fee_for_driver;

        }

        $driver_commision -= $admin_commision_from_driver;

        // Total Amount
        $total_amount = $sub_total + $admin_commision_with_tax;
        $admin_commision_with_tax += $admin_commision_from_driver;

        return $result = [
        'base_price'=>$base_price,
        'base_distance'=>$zone_type_price->free_distance,
        'price_per_distance'=>$zone_type_price->distance_price_per_km,
        'distance_price'=>$distance_price,
        'price_per_time'=>$zone_type_price->time_price_per_min,
        'time_price'=>$time_price,
        'promo_discount'=>$discount_amount,
        'waiting_charge'=>$waiting_charge,
        'service_tax'=>$tax_amount,
        'service_tax_percentage'=>$tax_percent,
        'admin_commision'=>$admin_commision,
        'admin_commision_with_tax'=>$admin_commision_with_tax,
        'driver_commision'=>$driver_commision,
        'total_amount'=>$total_amount,
        'total_distance'=>$distance,
        'total_time'=>$duration,
        'airport_surge_fee'=>$airport_surge_fee
        ];
    }

    /**
    * Validate & Apply Promo code
    *
    */
    public function validateAndGetPromoDetail($promo_code_id,$user_id)
    {
        $current_date = Carbon::today()->toDateTimeString();

        $expired = Promo::where('id', $promo_code_id)->where('to', '>', $current_date)->first();
        if($expired)
        {
            $exceed_usage = PromoUser::where('promo_code_id', $expired->id)->where('user_id', $user_id)->count();

            if ($exceed_usage >= $expired->uses_per_user) {
                return null;
            }
            else{
                return $expired;
            }
        }
        else{
            return null;
        }

    }

    public function paymentConfirm(Request $request)
    {

       $driver = auth()->user()->driver;


        $request_detail = $driver->requestDetail()->where('id', $request->request_id)->first();

        // Throw an exception if the user is not authorised for this request
        if (!$request_detail) {
            $this->throwAuthorizationException();
        }
        $request_detail->update([
            'payment_confirmed_by_driver'=>true,
            'is_paid'=>true,
        ]);

        return $this->respondSuccess();

    }
    public function paymentMethod(Request $request)
    {

       $driver = auth()->user()->driver;


        $request_detail = $driver->requestDetail()->where('id', $request->request_id)->first();

        // dd($user);
        // Throw an exception if the user is not authorised for this request
        if (!$request_detail) {
            $this->throwAuthorizationException();
        }
        $request_detail->update([
            'payment_opt'=>$request->payment_opt,
            'is_paid'=>true,

        ]);
        return $this->respondSuccess();
    }

    // NEW METHOD FOR PAYMENT FRIST
    public function payfirst(Request $request)
    {
        $request_id = $request->get('request_id');

        $request_detail = RequestRequest::where('id', $request_id)->first();

        $pick_lat = $request_detail->pick_lat;
        $drop_lat = $request_detail->drop_lat;
        $pick_lng = $request_detail->pick_lng;
        $drop_lng = $request_detail->drop_lng;

        $timezone = $request_detail->serviceLocationDetail->timezone;

        $distance = (double)$request->get('distance');
        $duration = $this->calculateDurationOfTrip($request_detail->trip_start_time);

        $zone_type = $request_detail->zoneType;

        $ride_type = 1;
        
        $zone_type_price = $zone_type->zoneTypePrice()->where('price_type', $ride_type)->first();

        $promo_detail =null;

        if ($request_detail->promo_id) {
            $user_id = $request_detail->userDetail->id;
            $promo_detail = $this->validateAndGetPromoDetail($request_detail->promo_id,$user_id);
        }

        $before_trip_start_waiting_time = $request->input('before_trip_start_waiting_time');
        $after_trip_start_waiting_time = $request->input('after_trip_start_waiting_time');

        $subtract_with_free_waiting_before_trip_start = ($before_trip_start_waiting_time - $zone_type_price->free_waiting_time_in_mins_before_trip_start);

        $subtract_with_free_waiting_after_trip_start = ($after_trip_start_waiting_time - $zone_type_price->free_waiting_time_in_mins_after_trip_start);

        $waiting_time = ($subtract_with_free_waiting_before_trip_start+$subtract_with_free_waiting_after_trip_start);

        $service_location = $request_detail->zoneType->zone->serviceLocation;

        $currency_code = $service_location->currency_code;

        $requested_currency_symbol = $service_location->currency_symbol;

        if($waiting_time<0){
            $waiting_time = 0;
        }

        $driver = Driver::where('id',$request_detail->driver_id)->first();

        $calculated_bill = $this->calculateBillForARide($pick_lat,$pick_lng,$drop_lat,$drop_lng,$distance, $duration, $zone_type, $zone_type_price, $promo_detail,$timezone,null,$waiting_time,$request_detail,$driver);

        $calculated_bill['before_trip_start_waiting_time'] = $before_trip_start_waiting_time;
        $calculated_bill['after_trip_start_waiting_time']  = $after_trip_start_waiting_time;
        $calculated_bill['calculated_waiting_time']        = $waiting_time;
        $calculated_bill['waiting_charge_per_min']         = $zone_type_price->waiting_charge;

        $calculated_bill['requested_currency_code'] = $currency_code;
        $calculated_bill['requested_currency_symbol'] = $requested_currency_symbol;
        
        $bill = $request_detail->requestBill()->create($calculated_bill);
        return $this->respondSuccess($bill, 'bill_request');
    }


}
