<?php

namespace App\Helpers\Rides;

use Kreait\Firebase\Contract\Database;
use Sk\Geohash\Geohash;
use Carbon\Carbon;
use App\Models\Request\RequestMeta;
use Illuminate\Support\Facades\DB;
use App\Models\Request\Request;
use Illuminate\Support\Facades\Log;
use App\Base\Constants\Setting\Settings;
use App\Models\Admin\Driver;
use App\Jobs\Notifications\SendPushNotification;
use App\Models\Request\DriverRejectedRequest;
use App\Models\Request\RequestCycles;
use App\Jobs\NoDriverFoundNotifyJob;

trait FetchDriversFromFirebaseHelpers
{
    public function __construct(Database $database)
    {       
        $this->database = $database;
    }

    /**
     * Respond with drivers data.
     * Status code = 200
     *
     * @param mixed|null $data
     * @param string|null $message
     * @return \Illuminate\Http\JsonResponse
     */
    //
    protected function fetchDriversFromFirebase($request_detail)
    {
        Log::info('Starting fetchDriversFromFirebase for request ID: ' . $request_detail->id);
        
        if ($request_detail->requestMeta()->exists()) {
            Log::info('Request meta already exists, returning null for request ID: ' . $request_detail->id);
            return null;
        }
    
        $pick_lat = $request_detail->pick_lat;
        $pick_lng = $request_detail->pick_lng;
        $drop_lat = $request_detail->drop_lat;
        $drop_lng = $request_detail->drop_lng;
        $user_detail = $request_detail->userDetail;
        $type_id = $request_detail->zoneType->type_id;
    
        Log::debug('Request details:', [
            'pick_lat' => $pick_lat,
            'pick_lng' => $pick_lng,
            'drop_lat' => $drop_lat,
            'drop_lng' => $drop_lng,
            'type_id' => $type_id
        ]);
    
        $driver_search_radius = get_settings('driver_search_radius') ?: 30;
        Log::debug('Driver search radius:', ['radius_km' => $driver_search_radius]);
        
        $radius = kilometer_to_miles($driver_search_radius);
        $calculatable_radius = ($radius/2);
        $calulatable_lat = 0.0144927536231884 * $calculatable_radius;
        $calulatable_long = 0.0181818181818182 * $calculatable_radius;
    
        $lower_lat = ($pick_lat - $calulatable_lat);
        $lower_long = ($pick_lng - $calulatable_long);
        $higher_lat = ($pick_lat + $calulatable_lat);
        $higher_long = ($pick_lng + $calulatable_long);
    
        Log::debug('Geohash calculation parameters:', [
            'lower_lat' => $lower_lat,
            'lower_long' => $lower_long,
            'higher_lat' => $higher_lat,
            'higher_long' => $higher_long
        ]);
    
        $g = new Geohash();
        $lower_hash = $g->encode($lower_lat, $lower_long, 12);
        $higher_hash = $g->encode($higher_lat, $higher_long, 12);
        
        Log::debug('Geohash range:', [
            'lower_hash' => $lower_hash,
            'higher_hash' => $higher_hash
        ]);
    
        $conditional_timestamp = Carbon::now()->subMinutes(7)->timestamp;
        $vehicle_type = $type_id;
    
        Log::info('Fetching drivers from Firebase with geohash range');
        $fire_drivers = $this->database->getReference('drivers')->orderByChild('g')->startAt($lower_hash)->endAt($higher_hash)->getValue();
        
        Log::info('Total drivers found in geohash range:', ['count' => count($fire_drivers)]);
        
        $firebase_drivers = [];
        $i = -1;
        
        foreach ($fire_drivers as $key => $fire_driver) {
            $i += 1;
            $driver_updated_at = Carbon::createFromTimestamp($fire_driver['updated_at'] / 1000)->timestamp;
            
            $conditions_met = false;
            $reason = '';
            
            if (array_key_exists('vehicle_type', $fire_driver) && $fire_driver['vehicle_type'] == $vehicle_type 
                && $fire_driver['is_active'] == 1 && $fire_driver['is_available'] == 1 
                && $conditional_timestamp < $driver_updated_at) {
                $conditions_met = true;
                $reason = 'single_vehicle_type_match';
            } elseif (array_key_exists('vehicle_types', $fire_driver) && in_array($vehicle_type, $fire_driver['vehicle_types']) 
                     && $fire_driver['is_active'] == 1 && $fire_driver['is_available'] == 1 
                     && $conditional_timestamp < $driver_updated_at) {
                $conditions_met = true;
                $reason = 'multiple_vehicle_types_match';
            }
            
            if ($conditions_met) {
                $distance = distance_between_two_coordinates($pick_lat, $pick_lng, $fire_driver['l'][0], $fire_driver['l'][1], 'K');
                if ($distance <= $driver_search_radius) {
                    $firebase_drivers[$fire_driver['id']]['distance'] = $distance;
                    Log::debug('Driver added to potential list', [
                        'driver_id' => $fire_driver['id'],
                        'distance_km' => $distance,
                        'match_reason' => $reason
                    ]);
                } else {
                    Log::debug('Driver excluded due to distance', [
                        'driver_id' => $fire_driver['id'],
                        'distance_km' => $distance,
                        'max_allowed_km' => $driver_search_radius
                    ]);
                }
            } else {
                Log::debug('Driver excluded due to conditions', [
                    'driver_id' => $fire_driver['id'] ?? 'unknown',
                    'has_vehicle_type' => array_key_exists('vehicle_type', $fire_driver),
                    'vehicle_type_match' => array_key_exists('vehicle_type', $fire_driver) ? ($fire_driver['vehicle_type'] == $vehicle_type) : false,
                    'has_vehicle_types' => array_key_exists('vehicle_types', $fire_driver),
                    'in_vehicle_types' => array_key_exists('vehicle_types', $fire_driver) ? in_array($vehicle_type, $fire_driver['vehicle_types']) : false,
                    'is_active' => $fire_driver['is_active'] ?? 'unknown',
                    'is_available' => $fire_driver['is_available'] ?? 'unknown',
                    'last_update' => $driver_updated_at,
                    'conditional_timestamp' => $conditional_timestamp
                ]);
            }
        }
        
        Log::info('Filtered Firebase drivers after all checks:', [
            'count' => count($firebase_drivers),
            'driver_ids' => array_keys($firebase_drivers)
        ]);
    
        asort($firebase_drivers);
        $current_date = Carbon::now();
        
        if (!empty($firebase_drivers)) {
            $nearest_driver_ids = [];
            $removable_driver_ids = [];
    
            foreach ($firebase_drivers as $key => $firebase_driver) {
                $nearest_driver_ids[] = $key;
                
                if ($drop_lat == null) {
                    Log::debug('Skipping route checks for driver (no drop location)', ['driver_id' => $key]);
                    goto for_each_end;
                }
                
                $app_for = config('app.app_for');
                $query = Driver::where('id', $key)->where('active', 1)->where('approve', 1)->where('available', 1);
                
                if ($app_for == 'taxi' || $app_for == 'delivery') {
                    Log::debug('Checking route match for driver (taxi/delivery)', ['driver_id' => $key]);
                    $query->where('enable_my_route_booking', 1);
                } else {
                    Log::debug('Checking route match for driver (other)', ['driver_id' => $key]);
                    $query->where('transport_type', $request_detail->transport_type)
                          ->where('enable_my_route_booking', 1)
                          ->whereNotNull('my_route_address')
                          ->whereNotNull('my_route_lat');
                }
                
                $has_enabled_my_route_drivers = $query->first();
                $route_coordinates = null;
                
                if ($has_enabled_my_route_drivers) {
                    Log::debug("Found my-route-driver", ['driver_id' => $key]);
                    $route_coordinates = get_line_string($pick_lat, $pick_lng, $drop_lat, $drop_lng);
                }
                
                if ($has_enabled_my_route_drivers != null && $route_coordinates != null) {
                    $enabled_route_matched = $has_enabled_my_route_drivers->intersects('route_coordinates', $route_coordinates)->first();
                    if (!$enabled_route_matched) {
                        Log::debug('Driver removed - route not matched', ['driver_id' => $key]);
                        $removable_driver_ids[] = $key;
                    }
                    
                    $current_location_of_driver = $has_enabled_my_route_drivers->enabledRoutes()
                        ->whereDate('created_at', $current_date)
                        ->orderBy('created_at', 'desc')
                        ->first();
                    
                    if ($current_location_of_driver) {
                        $distance_between_drop_to_my_route = distance_between_two_coordinates(
                            $drop_lat, $drop_lng, 
                            $has_enabled_my_route_drivers->my_route_lat, 
                            $has_enabled_my_route_drivers->my_route_lng,
                            'K'
                        );
                        
                        if ($distance_between_drop_to_my_route > 5) {
                            Log::debug('Driver removed - too far from route', [
                                'driver_id' => $key,
                                'distance_km' => $distance_between_drop_to_my_route
                            ]);
                            $removable_driver_ids[] = $key;
                        }
                    }
                }
                
                for_each_end:
            }
    
            $rejected_driver_ids = DriverRejectedRequest::where('request_id', $request_detail->id)
                ->pluck('driver_id')
                ->toArray();
                
            Log::info('Driver filtering results:', [
                'total_nearest_drivers' => count($nearest_driver_ids),
                'removable_drivers' => $removable_driver_ids,
                'rejected_drivers' => $rejected_driver_ids
            ]);
    
            $nearest_driver_ids = array_diff($nearest_driver_ids, $removable_driver_ids);
            $nearest_driver_ids = array_diff($nearest_driver_ids, $rejected_driver_ids);
    
            if (count($nearest_driver_ids) == 0) {
                Log::warning('No suitable drivers found after filtering', [
                    'request_id' => $request_detail->id,
                    'attempt' => $request_detail->attempt_for_schedule + 1
                ]);
    
                $request_detail->attempt_for_schedule += 1;
                $request_detail->save();
    
                $no_of_attempts = get_settings('maximum_time_for_find_drivers_for_regular_ride');
                $no_of_attempts += 3;
    
                if ($request_detail->attempt_for_schedule > $no_of_attempts) {
                    Log::warning('Max attempts reached, canceling request', [
                        'request_id' => $request_detail->id,
                        'attempts' => $request_detail->attempt_for_schedule,
                        'max_attempts' => $no_of_attempts
                    ]);
                    
                    $this->database->getReference('requests/'.$request_detail->id)->update(['is_cancel' => 1]);
                    $this->database->getReference('request-meta/'.$request_detail->id)->remove();
                    $this->database->getReference('requests/'.$request_detail->id)->remove();
    
                    $get_request_datas = RequestCycles::where('request_id', $request_detail->id)->first();
                    if ($get_request_datas) {
                        Log::info('Processing request cycle for canceled request');
                        $request_data = json_decode(base64_decode($get_request_datas->request_data), true);
                        $request_datas['request_id'] = $request_detail->id;
                        $request_datas['user_id'] = $request_detail->user_id; 
                        $request_datas['driver_id'] = null;   
                        $data[0]['dricver_details'] = null; 
                        $data[0]['process_type'] = "auto_cancelled";
                        $request_datas['orderby_status'] = intval($get_request_datas->orderby_status) + 1;
                        
                        if ($request_data === null) { 
                            $request_data = [];
                        }
                        $request_data1 = array_merge($request_data, $data);
                        $request_datas['request_data'] = base64_encode(json_encode($request_data1));   
                        $insert_request_cycles = RequestCycles::where('id', $get_request_datas->id)->update($request_datas);
                    }
                    
                    $no_driver_request_ids = [];
                    $no_driver_request_ids[0] = $request_detail->id;
                    dispatch(new NoDriverFoundNotifyJob($no_driver_request_ids));
                }
                return null; 
            }
    
            $driver_search_radius = get_settings('driver_search_radius') ?: 30;
            $haversine = "(6371 * acos(cos(radians($pick_lat)) * cos(radians(pick_lat)) * cos(radians(pick_lng) - radians($pick_lng)) + sin(radians($pick_lat)) * sin(radians(pick_lat))))";
    
            Log::info('Checking for drivers handling nearby requests');
            $meta_drivers = RequestMeta::whereHas('request.requestPlace', function ($query) use ($haversine, $driver_search_radius) {
                $query->select('request_places.*')
                    ->selectRaw("{$haversine} AS distance")
                    ->whereRaw("{$haversine} < ?", [$driver_search_radius]);
            })->pluck('driver_id')->toArray();
    
            Log::debug('Drivers handling nearby requests:', ['driver_ids' => $meta_drivers]);
    
            $nearest_drivers = Driver::where('active', 1)
                ->where('approve', 1)
                ->where('available', 1)
                ->whereIn('id', $nearest_driver_ids)
                ->whereNotIn('id', $meta_drivers)
                ->orderByRaw(DB::raw("FIELD(id, " . implode(',', $nearest_driver_ids) . ")"))
                ->limit(10)
                ->get();
    
            Log::info('Final driver candidates:', [
                'count' => $nearest_drivers->count(),
                'driver_ids' => $nearest_drivers->pluck('id')->toArray()
            ]);
    
            if ($nearest_drivers->count() == 0) {
                Log::warning('No available drivers after all checks', [
                    'request_id' => $request_detail->id,
                    'attempt' => $request_detail->attempt_for_schedule + 1
                ]);
                
                $request_detail->attempt_for_schedule += 1;
                $request_detail->save();
                
                $no_of_attempts = get_settings('maximum_time_for_find_drivers_for_regular_ride');
                $no_of_attempts += 3;
                
                if ($request_detail->attempt_for_schedule > $no_of_attempts) {
                    Log::warning('Max attempts reached, canceling request (second check)', [
                        'request_id' => $request_detail->id,
                        'attempts' => $request_detail->attempt_for_schedule,
                        'max_attempts' => $no_of_attempts
                    ]);
                    
                    $this->database->getReference('requests/'.$request_detail->id)->update(['is_cancel' => 1]);
                    $this->database->getReference('request-meta/'.$request_detail->id)->remove();
                    
                    $no_driver_request_ids = [];
                    $no_driver_request_ids[0] = $request_detail->id;
                    dispatch(new NoDriverFoundNotifyJob($no_driver_request_ids));
                }
    
                return null; 
            }
    
            // Create Meta & Send Ride Request to the Nearest Drivers
            $selected_drivers = [];
            $i = 0;
            
            Log::info('Starting to send requests to drivers', ['count' => $nearest_drivers->count()]);
            
            foreach ($nearest_drivers as $driver_key => $driver) {
                foreach ($firebase_drivers as $key => $firebase_driver) {
                    if ($driver->id == $key) {
                        $selected_drivers[$i]["distance_to_pickup"] = $firebase_driver['distance'];
                    }
                }
                
                Log::info('Sending request to driver', [
                    'driver_id' => $driver->id,
                    'distance_to_pickup' => $selected_drivers[$i]["distance_to_pickup"] ?? null,
                    'request_id' => $request_detail->id,
                    'driver_key' => $driver_key
                ]);
    
                if (!$request_detail->if_dispatch) {
                    $selected_drivers[$i]["user_id"] = $user_detail->id;
                }
                
                $selected_drivers[$i]["driver_id"] = $driver->id;
                $selected_drivers[$i]["active"] = 1;
                $selected_drivers[$i]["assign_method"] = 1;
                $selected_drivers[$i]["created_at"] = date('Y-m-d H:i:s');
                $selected_drivers[$i]["updated_at"] = date('Y-m-d H:i:s');
    
                // Add Driver into Firebase Request Meta
                Log::debug('Adding driver to Firebase request-meta', [
                    'request_id' => $request_detail->id,
                    'driver_id' => $driver->id
                ]);
                
                $this->database->getReference('request-meta/'.$request_detail->id)->set([
                    'driver_id' => $driver->id,
                    'request_id' => $request_detail->id,
                    'user_id' => $request_detail->user_id,
                    'active' => 1,
                    'updated_at' => Database::SERVER_TIMESTAMP
                ]);
    
                $driver = Driver::find($driver->id);
                $notifable_driver = $driver->user;
    
                $title = trans('push_notifications.new_request_title', [], $notifable_driver->lang);
                $body = trans('push_notifications.new_request_body', [], $notifable_driver->lang);
                $push_data = [
                    'title' => $title,
                    'message' => $body,
                    'push_type' => 'meta-request'
                ];
    
                Log::debug('Sending push notification to driver', [
                    'driver_id' => $driver->id,
                    'user_id' => $notifable_driver->id,
                    'title' => $title,
                    'body' => $body
                ]);
                
                sendFCMnotification($push_data, $notifable_driver);
    
                if (get_settings('trip_dispatch_type') == 0) {
                    $selected_drivers[$i]["active"] = 1;
                } else {
                    if ($driver_key == 0) {
                        Log::debug('Breaking after first driver (dispatch type 1)');
                        break;
                    }
                }
                $i++;
            }
            
            Log::info('Creating request meta records for selected drivers', [
                'count' => count($selected_drivers),
                'request_id' => $request_detail->id
            ]);
            
            foreach ($selected_drivers as $key => $selected_driver) {
                $request_detail->requestMeta()->create($selected_driver);
            }
            
            Log::info('Successfully processed request', ['request_id' => $request_detail->id]);
            return "success";
        } else {
            Log::warning('No drivers found in initial Firebase query', [
                'request_id' => $request_detail->id,
                'attempt' => $request_detail->attempt_for_schedule + 1
            ]);
            
            $request_detail->attempt_for_schedule += 1;
            $request_detail->save();
            
            $no_of_attempts = get_settings('maximum_time_for_find_drivers_for_regular_ride');
            $no_of_attempts += 3;
    
            if ($request_detail->attempt_for_schedule > $no_of_attempts) {
                Log::warning('Max attempts reached, canceling request (no drivers)', [
                    'request_id' => $request_detail->id,
                    'attempts' => $request_detail->attempt_for_schedule,
                    'max_attempts' => $no_of_attempts
                ]);
                
                $this->database->getReference('requests/'.$request_detail->id)->update(['is_cancel' => 1]);
                $this->database->getReference('request-meta/'.$request_detail->id)->remove();
                $this->database->getReference('requests/'.$request_detail->id)->remove();
                
                $no_driver_request_ids = [];
                $no_driver_request_ids[0] = $request_detail->id;
                dispatch(new NoDriverFoundNotifyJob($no_driver_request_ids));
            }
            
            return null;
        }
    }  
}