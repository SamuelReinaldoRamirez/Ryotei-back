<?php

namespace App\Http\Controllers\Web\Admin\Company;

use Carbon\Carbon;
use App\Models\User;
use App\Models\Country;
use App\Jobs\NotifyViaMqtt;
use App\Models\Admin\Driver;
use Illuminate\Http\Request;
use App\Jobs\NotifyViaSocket;
use App\Models\Admin\Company;
use App\Models\Master\CarMake;
use App\Models\Master\CarModel;
use App\Base\Constants\Auth\Role;
use App\Models\Admin\VehicleType;
use App\Models\Admin\ServiceLocation;
use App\Http\Controllers\ApiController;
use App\Base\Filters\Admin\DriverFilter;
use App\Base\Constants\Masters\PushEnums;
use App\Models\Admin\DriverNeededDocument;
use App\Http\Controllers\Web\BaseController;
use App\Base\Constants\Auth\Role as RoleSlug;
use App\Transformers\Driver\DriverTransformer;
use App\Base\Filters\Master\CommonMasterFilter;
use App\Jobs\Notifications\AndroidPushNotification;
use App\Base\Libraries\QueryFilter\QueryFilterContract;
use App\Http\Requests\Admin\Driver\CreateDriverRequest;
use App\Http\Requests\Admin\Driver\UpdateDriverRequest;
use App\Base\Services\ImageUploader\ImageUploaderContract;
use Illuminate\Support\Facades\Validator;
use App\Models\Admin\OwnerHiredDriver;
use App\Models\Admin\Owner;
use App\Models\Admin\Fleet;
use App\Models\Admin\DriverPrivilegedVehicle;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Jobs\Notifications\SendPushNotification;
use Illuminate\Support\Facades\Mail;
use App\Mail\WelcomeMail;
/**
 * @resource Driver
 *
 * vechicle types Apis
 */
class DriverController extends BaseController
{
    /**
     * The Driver model instance.
     *
     * @var \App\Models\Admin\Driver
     */
    protected $driver;

    /**
     * The User model instance.
     *
     * @var \App\Models\User
     */
    protected $user;

    /**
     * The
     *
     * @var App\Base\Services\ImageUploader\ImageUploaderContract
     */
    protected $imageUploader;


    /**
     * DriverController constructor.
     *
     * @param \App\Models\Admin\Driver $driver
     */
    public function __construct(Driver $driver, ImageUploaderContract $imageUploader, User $user)
    {
        $this->driver = $driver;
        $this->imageUploader = $imageUploader;
        $this->user = $user;
    }

    /**
    * Get all drivers
    * @return \Illuminate\Http\JsonResponse
    */
    public function index()
    {
        $page = trans('pages_names.drivers');
        $main_menu = 'drivers';
        $sub_menu = 'driver_details';
        return view('admin.company-driver.drivers.index', compact('page', 'main_menu', 'sub_menu'));
    }

    /**
    * Fetch all drivers
    */
    public function getAllDrivers(QueryFilterContract $queryFilter)
    {
        $url = request()->fullUrl(); // Get full URL
        return cache()->tags('drivers_list')->remember($url, Carbon::parse('10 minutes'), function () use ($queryFilter) {
            if (access()->hasRole(RoleSlug::SUPER_ADMIN) || access()->hasRole(RoleSlug::OWNER)) {
                // Log owner_id
                $ownerId = auth()->user()->owner->id;
                // Create Query
                $query = Driver::where('owner_id', $ownerId)->orderBy('created_at', 'desc');
                if (env('APP_FOR') == 'demo') {
                    $query = Driver::whereHas('user', function ($query) {
                        $query->whereCompanyKey(auth()->user()->company_key);
                    })->orderBy('created_at', 'desc');
                }
            } else {
                $this->validateAdmin();
                $query = $this->driver->where('service_location_id', auth()->user()->admin->service_location_id)
                                    ->orderBy('created_at', 'desc');
            }
            // Execute Query with Filters
            $results = $queryFilter->builder($query)->customFilter(new DriverFilter)->paginate();
            return view('admin.company-driver.drivers._drivers', compact('results'))->render();
        });
    }

    /**
    * Create Driver View
    *
    */
    public function create()
    {
        $page = trans('pages_names.add_driver');
        // $admins = User::doesNotBelongToRole(RoleSlug::SUPER_ADMIN)->get();
        $services = ServiceLocation::companyKey()->whereActive(true)->get();
        $types = VehicleType::whereActive(true)->get();
        $countries = Country::all();
        $carmake = CarMake::active()->get();
        $companies = Company::active()->get();
        $main_menu = 'drivers';
        $sub_menu = 'driver_details';
        return view('admin.company-driver.drivers.create', compact('services', 'types', 'page', 'countries', 'main_menu', 'sub_menu', 'companies', 'carmake'));
    }

    /**
     * Create Driver.
     *
     * @param \App\Http\Requests\Admin\Driver\CreateDriverRequest $request
     * @return \Illuminate\Http\JsonResponse
     */

    public function store(CreateDriverRequest $request)
    {        
        DB::beginTransaction(); // Start Transaction
        try {
            $created_params = $request->only([
                'first_name', 'last_name', 'mobile', 'email', 'address', 'country', 'state', 'city', 'gender', 'transport_type'
            ]);
            $created_params['owner_id'] = auth()->user()->owner->id;
            $created_params['service_location_id'] = auth()->user()->owner->service_location_id;
            $created_params['postal_code'] = $request->postal_code;
            $created_params['name'] = $request->input('first_name') .' '. $request->input('last_name');
            $created_params['uuid'] = driver_uuid();
            $country_id = $request->input('country');
            
            $validate_exists_email = $this->user->belongsTorole(Role::DRIVER)
                ->where('email', $request->email)
                ->exists();

            $validate_exists_mobile = $this->user->belongsTorole(Role::DRIVER)
                ->where('mobile', $request->mobile)
                ->exists();
            if ($validate_exists_email) {
                return redirect()->back()->withErrors(['email' => 'Provided email has already been taken'])->withInput();
            }
            if ($validate_exists_mobile) {
                return redirect()->back()->withErrors(['mobile' => 'Provided mobile has already been taken'])->withInput();
            }
            $user = $this->user->create([
                'first_name' => $request->input('first_name'),
                'last_name' => $request->input('last_name'),
                'name' => $request->input('first_name') .' '. $request->input('last_name'),
                'email' => $request->input('email'),
                'mobile' => $request->input('mobile'),
                'mobile_confirmed' => true,
                'password' => bcrypt($request->input('password')),
                'company_key' => auth()->user()->company_key,
                'refferal_code' => str_random(6),
                'active' => false,
                'country' => $country_id,
            ]);
            if ($uploadedFile = $this->getValidatedUpload('profile', $request)) {
                $created_params['profile'] = $this->imageUploader->file($uploadedFile)
                    ->saveDriverProfilePicture();
            }
            $user->attachRole(RoleSlug::DRIVER);
            $driver = $user->driver()->create($created_params);
            $driver_detail = $driver->driverDetail()->create(['is_company_driver' => true]);
            cache()->tags('drivers_list')->flush();
            DB::commit(); // Commit transaction


            // This is for the driver needed documents
            $neededDocument = DriverNeededDocument::where('active', true)
                ->where('account_type', 'fleet_driver')
                ->where(function ($query) use ($country_id) {
                    $query
                        ->whereRaw("JSON_CONTAINS(country, ?)", [json_encode((string) $country_id)])
                        ->orWhereRaw("JSON_CONTAINS(country, ?)", [json_encode("0")]);
                })
                ->get();
            
            // return redirect(url("company/drivers/document/view/".$driver->id))->with('success', trans('success_messages.driver_added_successfully'));

            if (count($neededDocument) > 0) {
                return redirect(url("company/drivers/document/view/".$driver->id))->with('success', trans('success_messages.driver_added_successfully'));
            } else {
                return redirect('company/drivers')->with('success', $message);
            }
    

        } catch (\Throwable $th) {
            DB::rollBack(); // Rollback transaction
            Log::error('Error occurred while creating driver', [
                'error_message' => $th->getMessage(),
                'stack_trace' => $th->getTraceAsString()
            ]);
            return back()->with('warning', 'Something went wrong!')->withInput();
        }
    }

    public function getById(Driver $driver)
    {
        $page = trans('pages_names.edit_driver');

        $services = ServiceLocation::whereActive(true)->get();
        $types = VehicleType::whereActive(true)->get();
        $countries = Country::all();
        $companies = Company::active()->get();
        $item = $driver;
        $carmake = CarMake::active()->get();
        $carmodel = CarModel::active()->whereMakeId($item->car_make)->get();
        $main_menu = 'drivers';
        $sub_menu = 'driver_details';
        return view('admin.company-driver.drivers.update', compact('item', 'services', 'types', 'page', 'countries', 'main_menu', 'sub_menu', 'companies', 'carmake', 'carmodel'));
    }

    public function update(Driver $driver, UpdateDriverRequest $request)
    {
        // $updatedParams = $request->only(['name','mobile','email','address','state','city','country','gender','car_color','car_number','postal_code']);
        $updatedParams = $request->only([
            'first_name', 'last_name','mobile','email','address','state','city','country','gender','postal_code'
        ]);

        $validate_exists_email = $this->user->belongsTorole(Role::DRIVER)->where('email', $request->email)->where('id', '!=', $driver->user_id)->exists();

        $validate_exists_mobile = $this->user->belongsTorole(Role::DRIVER)->where('mobile', $request->mobile)->where('id', '!=', $driver->user_id)->exists();

        if ($validate_exists_email) {
            return redirect()->back()->withErrors(['email'=>'Provided email hs already been taken'])->withInput();
        }
        if ($validate_exists_mobile) {
            return redirect()->back()->withErrors(['mobile'=>'Provided mobile hs already been taken'])->withInput();
        }

        $updatedParams['name'] = $request->input('first_name') .' '. $request->input('last_name');
        
        $country_id = $request->input('country');

        DB::beginTransaction();
        try {
            $driver->update($updatedParams);

            $user_param = $request->only(['profile']);
            $user_param['profile_picture']=null;
            if ($uploadedFile = $this->getValidatedUpload('profile_picture', $request)) {
                $user_param['profile_picture'] = $this->imageUploader->file($uploadedFile)
                    ->saveProfilePicture();
            }
    
            $driver->user()->update([
                'first_name' => $request->input('first_name'),
                'last_name' => $request->input('last_name'),
                'name' => $request->input('first_name') .' '. $request->input('last_name'),
                'email'=>$request->input('email'),
                'mobile'=>$request->input('mobile'),
                'profile_picture'=>$user_param['profile_picture']
            ]);

            $message = trans('success_messages.driver_updated_succesfully');
    
            cache()->tags('drivers_list')->flush();
        } catch (\Throwable $th) {
            DB::rollBack();
            return back()->with('warning','Something went wrong!')->withInput();    
        }
        DB::commit();
        
        $neededDocument = DriverNeededDocument::where('active', true)
            ->where('account_type', 'fleet_driver')
            ->where(function ($query) use ($country_id) {
                $query
                    ->whereRaw("JSON_CONTAINS(country, ?)", [json_encode((string) $country_id)])
                    ->orWhereRaw("JSON_CONTAINS(country, ?)", [json_encode("0")]);
            })
            ->get();
        if (count($neededDocument) > 0) {
            return redirect(url("company/drivers/document/view/".$driver->id))->with('success', trans('success_messages.driver_updated_successfully'));
        } else {
            return redirect('company/drivers')->with('success', $message);
        }
    }

    public function toggleStatus(Driver $driver)
    {
        $status = $driver->active == 1 ? 0 : 1;
        $driver->update([
            'active' => $status
        ]);

        $message = trans('success_messages.driver_status_changed_succesfully');
        return redirect('company/drivers')->with('success', $message);
    }

    public function toggleApprove(Driver $driver)
    {
        $status = $driver->approve == 1 ? 0 : 1;
        if ($status) {
            $err = false;
            $neededDoc = DriverNeededDocument::count();
            $uploadedDoc = count($driver->driverDocument);

            if ($neededDoc != $uploadedDoc) {
                return redirect('drivers/document/view/'.$driver->id);
            }
            foreach ($driver->driverDocument as $driverDoc) {
                if ($driverDoc->document_status != 1) {
                    $err = true;
                }
            }
            if ($err) {
                $message = trans('success_messages.driver_document_not_approved');
                return redirect('company/drivers')->with('warning', $message);
            }
        }

        $driver->update([
            'approve' => $status
        ]);

        $message = trans('success_messages.driver_approve_status_changed_succesfully');
        $user = User::find($driver->user_id);
        if ($status) {
            $title = trans('push_notifications.driver_approved',[],$user->lang);
            $body = trans('push_notifications.driver_approved_body',[],$user->lang);
            $push_data = ['notification_enum'=>PushEnums::DRIVER_ACCOUNT_APPROVED];
        } else {
            $title = trans('push_notifications.driver_declined_title',[],$user->lang);
            $body = trans('push_notifications.driver_declined_body',[],$user->lang);  
            $push_data = ['notification_enum'=>PushEnums::DRIVER_ACCOUNT_DECLINED];
        }

        $push_data = ['title' => $title,'message' => $body,'push_type'=>'general'];
        sendFCMnotification($push_data, $user);
        // dispatch(new SendPushNotification($user,$title,$body));

        return redirect('company/drivers')->with('success', $message);
    }

    public function toggleAvailable(Driver $driver)
    {
        $status = $driver->available == 1 ? 0 : 1;
        $driver->update([
            'available' => $status
        ]);

        $message = trans('success_messages.driver_available_status_changed_succesfully');
        return redirect('company/drivers')->with('success', $message);
    }

    public function delete(Driver $driver)
    {
        $driver->delete();

        $message = trans('success_messages.driver_deleted_succesfully');
        return $message;

    }

    public function getCarModel()
    {
        $carModel = request()->car_make;

        return CarModel::active()->whereMakeId($carModel)->get();
    }

    public function UpdateDriverDeclineReason(Request $request)
    {
        $driver = Driver::whereId($request->id)->update([
            'reason' => $request->reason
        ]);

        return 'success';
    }

    public function profile(Driver $driver){
        $page = trans('pages_names.driver_profile');

        $item = $driver;
        $main_menu = 'driver_management';
        $sub_menu = 'manage_drivers';

        return view('admin.company-driver.drivers.profileview', compact('item', 'page', 'main_menu', 'sub_menu'));
    }

    public function companyDriver($company){
        return $this->driver->driverDetail()->whereIsCompanyDriver(true)->whereCompany($company);
    }

    public function hireDriverView(){
        $page = trans('pages_names.hire_driver');
        $main_menu = 'driver_management';
        $sub_menu = 'manage_drivers';
        return view('admin.company-driver.drivers.hire', compact('page', 'main_menu', 'sub_menu'));
    }

    public function hireDriver(Request $request){
        Validator::make($request->all(),[
            'driver' => 'required|exists:drivers,uuid'
        ])->validate();
        $uuid = $request->driver;
        $driver = Driver::whereUuid($uuid)->first();
        if(!OwnerHiredDriver::whereDriverId($driver->id)->whereOwnerId(auth()->user()->owner->id)->exists()){
            OwnerHiredDriver::create([
                'driver_id' => $driver->id,
                'owner_id' => auth()->user()->owner->id
            ]);
        }else{
            $message = trans('success_messages.driver_already_hired');
            return back()->with('warning', $message);
        }
        $driver = Driver::whereUuid($uuid)->update([
            'owner_id' => auth()->user()->owner->id
        ]);
        $message = trans('success_messages.driver_hired_succesfully');
        return redirect('company/drivers')->with('success', $message);
    }

    public function fleetPrivilegeView(Driver $driver){
        $page = trans('pages_names.privileged_vehicles');
        $main_menu = 'driver_management';
        $sub_menu = 'manage_drivers';
        $fleets = Fleet::active()->whereOwnerId(auth()->user()->id)->get();
        return view('admin.company-driver.drivers.fleet_privilege', compact('page', 'main_menu', 'sub_menu','driver','fleets'));
    }

    public function storePrivilegedVehicle(Request $request,Driver $driver){

        Validator::make($request->all(),[
            'fleets' => 'required'
        ])->validate();
        $driver->privilegedVehicle()->delete();
        foreach($request->fleets as $fleet){
            $driver->privilegedVehicle()->create([
                'fleet_id' => $fleet,
                'owner_id' => auth()->user()->owner->id
            ]);
        }
        $message = trans('success_messages.vehicle_assigned_to_driver');
        return redirect('company/drivers')->with('success', $message);
    }

    public function unlinkVehicle(Driver $driver,DriverPrivilegedVehicle $vehicle){
        $driver->privilegedVehicle()->whereId($vehicle->id)->delete();
        $message = trans('success_messages.vehicle_unlink_successfully');
        return back()->with('success', $message);
    }
}