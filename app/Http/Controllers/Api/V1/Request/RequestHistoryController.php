<?php

namespace App\Http\Controllers\Api\V1\Request;

use App\Models\Admin\Driver;
use App\Base\Constants\Auth\Role;
use App\Base\Filters\Admin\RequestFilter;
use App\Http\Controllers\Api\V1\BaseController;
use App\Models\Request\Request as RequestModel;
use App\Transformers\Requests\TripRequestTransformer;
use Illuminate\Support\Facades\DB;
use App\Jobs\Notifications\SendPushNotification;

use App\Base\Services\ImageUploader\ImageUploaderContract;
use App\Models\User;
use Illuminate\Http\Request as LaravelRequest;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;
/**
 * @group Request-Histories
 *
 * APIs request history list & history by request id
 */
class RequestHistoryController extends BaseController
{
    protected $imageUploader;
    protected $request;

    public function __construct(ImageUploaderContract $imageUploader, RequestModel $request)
    {
        $this->imageUploader = $imageUploader;
        $this->request = $request;
    }

    /**
    * Request History List
    * @return \Illuminate\Http\JsonResponse
    * @responseFile responses/requests/history-list.json
    * @responseFile responses/requests/driver-history-list.json
    */
    public function index()
    {
        \Log::info('Starting TripRequest index method', ['user_id' => auth()->user()->id, 'roles' => auth()->user()->roles->pluck('name')]);

        try {
            $query = $this->request->orderBy('created_at', 'desc');
            $includes = ['driverDetail', 'requestBill', 'userDetail'];

            \Log::debug('Initial query setup', ['base_query' => $query->toSql()]);

            if (access()->hasRole(Role::DRIVER)) {
                \Log::debug('User has DRIVER role');
                $driver_id = Driver::where('user_id', auth()->user()->id)->pluck('id')->first();
                \Log::debug('Driver ID retrieved', ['driver_id' => $driver_id]);
                
                $query = $this->request->where('driver_id', $driver_id)->orderBy('created_at', 'desc');
                $includes = ['userDetail', 'requestBill'];
                
                \Log::debug('Driver query modified', ['query' => $query->toSql()]);
            }
            
            if (access()->hasRole(Role::OWNER)) {
                \Log::debug('User has OWNER role');
                $owner_id = auth()->user()->owner->id;
                \Log::debug('Owner ID retrieved', ['owner_id' => $owner_id]);
                
                $query = $this->request->where('owner_id', $owner_id)->orderBy('created_at', 'desc');
                $includes = ['userDetail', 'requestBill', 'driverDetail'];
                
                \Log::debug('Owner query modified', ['query' => $query->toSql()]);
            }
            
            if (access()->hasRole(Role::USER)) {
                \Log::debug('User has USER role');
                $query = $this->request->where('user_id', auth()->user()->id)->orderBy('created_at', 'desc');
                
                if(request()->has('on_trip') && request()->on_trip==0){
                    \Log::debug('Filtering for on_trip=0');
                    $query = $query->where('is_out_station',0);
                }
                
                if(request()->has('out_station') && (int)request()->out_station==1){
                    \Log::debug('Filtering for out_station=1');
                    $query = $query->where('is_out_station', 1)
                                ->where('is_completed',false)
                                ->where('is_cancelled',false);
                }
                
                $includes = ['driverDetail', 'requestBill'];
                \Log::debug('User query modified', [
                    'query' => $query->toSql(),
                    'includes' => $includes
                ]);
            }

            \Log::debug('Final query before filtering', [
                'query' => $query->toSql(),
                'bindings' => $query->getBindings(),
                'includes' => $includes
            ]);

            $result = filter($query, new TripRequestTransformer, new RequestFilter)
                        ->customIncludes($includes)
                        ->paginate();
                        

            return $this->respondSuccess($result, 'history_listed');
            
        } catch (\Exception $e) {
            \Log::error('Error in TripRequest index method', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'user_id' => auth()->user()->id ?? null
            ]);
            
            return $this->respondError('An error occurred while processing your request');
        }
    }


    /**
     * Outstation Ride histories
     *
     *
     *
     * */
    public function outStationHistory(){

        $query = $this->request->where('user_id', auth()->user()->id)->orderBy('created_at', 'desc')->where('is_out_station', 1)->where('is_completed',false)->where('is_cancelled',false)->where('is_driver_started', false);

        $includes = ['driverDetail','requestBill'];

        // dd($query->get());

        $result  = filter($query, new TripRequestTransformer, new RequestFilter)->customIncludes($includes)->paginate();

        return $this->respondSuccess($result,'history_listed');

    }

    /**
    * Single Request History by request id
    * @responseFile responses/requests/user-single-history.json
    * @responseFile responses/requests/driver-single-history.json
    */
    public function getById($id)
    {
        if (access()->hasRole(Role::DRIVER)) {
            $includes = ['userDetail','requestBill'];
        } else {
            $includes=['driverDetail','requestBill'];
        }
        $query = $this->request->where('id', $id);

        $result  = filter($query, new TripRequestTransformer)->customIncludes($includes)->first();

        return $this->respondSuccess($result);
    }

    /**
    * Get Request detail by request id
    *
    */
    public function getRequestByIdForDispatcher($id)
    {
        $query = $this->request->where('id', $id);
        $includes=['driverDetail','requestBill'];
        $result  = filter($query, new TripRequestTransformer)->customIncludes($includes)->first();
        return $this->respondSuccess($result);
    }

    public function reportForgottenItem(LaravelRequest $request)
    {
        $validator = Validator::make($request->all(), [
            'id' => 'required',
            'message' => 'required',
            'image' => 'nullable',
            'mobile' => 'required',
        ]);
        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => "Validation error",
                'errors' => $validator->errors(),
            ], 400);
        }
        DB::beginTransaction();  // Start the transaction
        try {
            $myRequest = $this->request->where('id', $request->id)->first();

            if (!$myRequest) {
                // If the request is not found, rollback the transaction
                DB::rollBack();
                return response()->json([
                    'status' => false,
                    'message' => 'Request not found',
                ], 400); 
            }
        
            // Define variables
            if (access()->hasRole(Role::DRIVER)) {
                $driver_id = Driver::where('user_id', auth()->user()->id)->pluck('id')->first();
                $report_by_type = 'driver';
                $report_by_id = $driver_id;
                $receiver_id = $myRequest->user_id;
            } elseif (access()->hasRole(Role::USER)) {
                $report_by_type = 'user';
                $report_by_id = auth()->user()->id;
                $user_id = Driver::where('id', $myRequest->driver_id)->pluck('user_id')->first();
                $receiver_id = $user_id;
            }

            // Handle file upload
            $image = '';
            if ($request->hasFile('image')) {
                $file = $request->file('image');
                $path = storage_path('app/public/uploads/forgotten_item');
                if (!file_exists($path)) {
                    mkdir($path, 0777, true); // Create directory if it doesn't exist
                }
                $name = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension(); // Generate unique file name
                $file->move($path, $name);
                $image = 'storage/app/public/uploads/forgotten_item/' . $name; // Save relative path
            }
            // Create report array
            $reportArray = [
                'message'        => $request->message,
                'mobile'         => $request->mobile,
                'image'          => $image,
                'report_by_type' => $report_by_type,
                'report_by_id'   => $report_by_id,
                'reported_at'    => Carbon::now(),
            ];
            $reportJson = json_encode($reportArray);

            // Update the request record
            $myRequest->forgotten_item = $reportJson;

            if (!$myRequest->save()) {
                // If save fails, rollback the transaction
                DB::rollBack();
                return response()->json([
                    'status' => false,
                    'message' => 'Failed to save report.',
                ], 400);
            }

            // Send push notification
            $user = User::where('id',$receiver_id)->first();
            $title = trans('push_notifications.forgotten_item_title',[],$user->lang);
            $body = trans('push_notifications.forgotten_item_body',[],$user->lang);
            $push_data = [
                'title' => $title,
                'message' => $body,
                'push_type'=>'general'
            ];
            sendFCMnotification($push_data, $user);
            // Commit the transaction if everything is successful
            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Forgotten item reported successfully.',
            ], 200);
        } catch (\Exception $e) {
            // If an exception occurs, rollback the transaction
            DB::rollBack();
            return response()->json([
                'status' => false,
                'message' => 'Failed to report forgotten item.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }
}