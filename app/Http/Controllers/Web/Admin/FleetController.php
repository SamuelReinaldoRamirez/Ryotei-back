<?php

namespace App\Http\Controllers\Web\Admin;

use App\Base\Constants\Auth\Role as RoleSlug;
use App\Base\Filters\Master\CommonMasterFilter;
use App\Base\Libraries\QueryFilter\QueryFilterContract;
use App\Base\Services\ImageUploader\ImageUploaderContract;
use App\Http\Controllers\Controller;
use App\Http\Controllers\Web\BaseController;
use App\Http\Requests\Admin\Fleet\FleetStoreRequest;
use App\Models\Admin\AreaType;
use App\Models\Admin\Driver;
use App\Models\Admin\Fleet;
use App\Models\Admin\VehicleType;
use App\Models\Master\CarMake;
use App\Models\Master\CarModel;
use Illuminate\Http\Request;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use App\Models\Admin\FleetNeededDocument;
use App\Jobs\Notifications\AndroidPushNotification;
use App\Jobs\Notifications\SendPushNotification;
use Illuminate\Support\Facades\Mail;
use App\Mail\DeleteMail;
use App\Base\Constants\Masters\PushEnums;
use App\Models\User;
use Illuminate\Support\Facades\Log;

class FleetController extends BaseController
{
    
    /**
     * The Fleet model instance.
     *
     * @var \App\Models\Admin\Fleet
     */
    protected $fleet;

    /**
     * FleetController constructor.
     *
     * @param \App\Models\Admin\Fleet $fleet
     */
    public function __construct(Fleet $fleet, ImageUploaderContract $imageUploader)
    {
        $this->fleet = $fleet;
        $this->imageUploader = $imageUploader;
    }

    public function index()
    {
        $page = trans('pages_names.fleets');
        $main_menu = 'manage_fleet';
        $sub_menu = '';

        if(auth()->user()->hasRole('owner')){
            $authUser = auth()->user();
            $vehicleToRegister = $authUser->owner->no_of_vehicles;
            $no_of_vehicles = (($vehicleToRegister) - $this->fleet->whereOwnerId(auth()->user()->id)->count());
        } else {
            $no_of_vehicles = Null;
        }
        return view('admin.fleets.index', compact('page', 'main_menu', 'sub_menu','no_of_vehicles'))->render();
    }

    public function fetch(QueryFilterContract $queryFilter)
    {
        $authUser = auth()->user();
        if ($authUser->hasRole('owner')) {
            $ownerId = $authUser->id;
            $query = Fleet::where('owner_id', $ownerId); // Removed redundant `query()`
        } else {
            $query = Fleet::query();
        }
        
        $results = $queryFilter->builder($query)->customFilter(new CommonMasterFilter)->paginate();
        return view('admin.fleets._fleets', compact('results'))->render();
    }

    public function create()
    {
        $page = trans('pages_names.add_fleet');
        $main_menu = 'manage_fleet';
        $sub_menu = '';
        $carmake = CarMake::active()->get();
        $carmodel = CarModel::active()->get();
        $types = VehicleType::active()->get();
        // print('<pre>');
        // print_r($carmake);
        // die();

        return view('admin.fleets.create', compact('page', 'main_menu', 'sub_menu','carmake','types','carmodel'));
    }

    public function store(FleetStoreRequest $request)
    {
        $authUser = auth()->user();
        $vehicleToRegister = $authUser->owner->no_of_vehicles;
        if($vehicleToRegister <= $this->fleet->whereOwnerId(auth()->user()->id)->count()){
            $message = 'You have already reached the fleet limit. For details, contact Admin';
            return back()->with('error', $message)->withInput($request->all());
        }
        $created_params = $request->only(['brand','model','license_number','permission_number']);
        $created_params['vehicle_type'] = $request->type;
        $created_params['owner_id'] = $authUser->id;
        $fleet = $this->fleet->create($created_params);
        $qrCode = $this->generateQRCode($fleet);
        $fleet->update([
            'fleet_id' => $qrCode['code'],
            'qr_image' => $qrCode['qrcode'],
        ]);
        if ($uploadedFile = $this->getValidatedUpload('registration_certificate', $request)) {
            $fleet_document['registration_certificate'] = $this->imageUploader->file($uploadedFile)
                ->saveFleetRegistrationCertificateImage();
        }
        if ($uploadedFile = $this->getValidatedUpload('vehicle_back_side', $request)) {
            $fleet_document['vehicle_back_side'] = $this->imageUploader->file($uploadedFile)
                ->saveFleetBackSideImage();
        }
        if($uploadedFile){
            foreach($fleet_document as $key => $image){
                $fleet->fleetDocument()->create(['name' => $key,'image' => $image]);
            }
        }
        $message = trans('success_messages.fleet_added_succesfully');
        // return redirect('fleets')->with('success', $message);
        return redirect(url("fleets/document/view/".$fleet->id))->with('success', $message);
    }

    public function getById(Fleet $fleet)
    {
        $page = trans('pages_names.edit_fleet');
        $item = $fleet;

        $main_menu = 'manage_fleet';
        $sub_menu = '';

        $carmake = CarMake::active()->get();
         $carmodel = CarModel::active()->get();
        
        $types = VehicleType::active()->get();

        return view('admin.fleets.update', compact('page', 'item', 'main_menu', 'sub_menu','types','carmake','carmodel'));
    }

    public function update(FleetStoreRequest $request,Fleet $fleet)
    {
        $updated_params = $request->only(['brand','model','license_number','permission_number']);
        $updated_params['vehicle_type'] = $request->type;

        
        $fleet->update($updated_params);
   
        if ($uploadedFile = $this->getValidatedUpload('registration_certificate', $request)) {
            $fleet_document['registration_certificate'] = $this->imageUploader->file($uploadedFile)
                ->saveFleetRegistrationCertificateImage();
        }

        if ($uploadedFile = $this->getValidatedUpload('vehicle_back_side', $request)) {
            $fleet_document['vehicle_back_side'] = $this->imageUploader->file($uploadedFile)
                ->saveFleetBackSideImage();
        }

        if($uploadedFile){
            foreach($fleet_document as $key => $image){
                $fleet->fleetDocument()->update(['name' => $key,'image' => $image]);
            }
        }

        $message = trans('success_messages.fleet_updated_succesfully');
        return redirect(url("fleets/document/view/".$fleet->id))->with('success', $message);
    }

    public function toggleStatus(Fleet $fleet)
    {
        $status = $fleet->active == 1 ? 0 : 1;

        $fleet->update([
            'active' => $status
        ]);

        $message = trans('success_messages.fleet_status_changed_succesfully');

        return redirect('fleets')->with('success', $message);
    }

    public function toggleApprove(Fleet $fleet)
    {
        $status = $fleet->approve == 1 ? 0 : 1;


        if ($status) {
            $err = false;
            $neededDoc = FleetNeededDocument::count();

            $uploadedDoc = count($fleet->fleetDocument);

            if ($neededDoc != $uploadedDoc) {
                return redirect('fleets/document/view/'.$fleet->id);
            }

            foreach ($fleet->fleetDocument as $fleetDoc) {
                if ($fleetDoc->document_status != 1) {
                    $err = true;
                }
            }

            if ($err) {
                $message = trans('success_messages.driver_document_not_approved');
                return redirect('fleets/document/view/'.$fleet->id);
            }

        }

        $fleet->update([
            'approve' => $status
        ]);

        $fleet->fresh();

        $user = $fleet->user;

        $title = trans('push_notifications.fleet_declined_title',[],$user->lang);
        $body = trans('push_notifications.fleet_declined_body',[],$user->lang);


        if($status){
            $title = trans('push_notifications.fleet_approved_title',[],$user->lang);
            $body = trans('push_notifications.fleet_approved_body',[],$user->lang);
        }
        
        $push_data = ['title' => $title,'message' => $body,'push_type'=>'general'];
        sendFCMnotification($push_data, $user);
        // dispatch(new SendPushNotification($user,$title,$body));

        $message = trans('success_messages.fleet_approval_status_changed_succesfully');
        return redirect('fleets')->with('success', $message);
    }

    public function updateFleetDeclineReason(Request $request){
        Fleet::whereId($request->id)->update([
            'reason' => $request->reason
        ]);

        return 'success';
    }

    public function delete(Fleet $fleet)
    {
        $fleet->delete();
        $message = trans('success_messages.fleet_deleted_succesfully');
        return redirect('fleets')->with('success', $message);
    }

    public function generateQRCode($fleet){
        do {
            $code = str_random(30);
        } while ($this->fleet->whereFleetId($code)->exists());

        $qr_code_image_name = 'qrcode-'.$fleet->id.'.svg';

        $qr_code = QrCode::size(500)
            // ->format('svg')
            ->generate($code, storage_path('app/public/uploads/qr-codes/'.$qr_code_image_name));

        return ['code'=>$code,'qrcode'=>$qr_code_image_name];
    }

    public function assignDriverView(Fleet $fleet)
    {
        $page = trans('pages_names.fleets');
        $main_menu = 'manage_fleet';
        $sub_menu = '';

        $drivers = Driver::whereOwnerId(auth()->user()->owner->id)->whereNull('fleet_id')->get();

        return view('admin.fleets.assign_driver', compact('page', 'main_menu', 'sub_menu','drivers','fleet'));
    }

    public function assignDriver(Request $request,Fleet $fleet)
    {
        $driver = Driver::whereId($request->driver)->first();
        $user = User::whereId($driver->user_id)->first();
        $isVehicleAlreadyAssigned = Driver::whereFleetId($fleet->id)->whereApprove(true)->whereActive(true)->whereAvailable(false)->exists();

        if ($isVehicleAlreadyAssigned) {
            return back()->withErrors('Fleet already assigned with another driver')->withInput($request->all());
        }

        if ($driver->fleet_id != null) {
            return back()->withErrors('Selected driver is already assigned with another vehicle')->withInput($request->all());
        }

        $driver->update([
            'fleet_id' => $fleet->id,
            'vehicle_type' => $fleet->vehicle_type
        ]);
        $fleet->update([
            'driver_id' => $driver->id,
        ]);

        $title = trans('push_notifications.fleet_vehicle_assigned_title', [], $user->lang);
        $body = trans('push_notifications.fleet_vehicle_assigned_body', [], $user->lang);
        $fcmResponse = sendFCMnotification(['title' => $title, 'message' => $body, 'push_type' => 'general'], $user);

        $message = trans('success_messages.driver_assigned_succesfully');
        return redirect('fleets')->with('success', $message);
    }

    public function detachDriver(Request $request, Fleet $fleet)
    {
        // Fetch the driver
        $driver = Driver::whereId($fleet->driver_id)->orWhere('fleet_id', $fleet->id)->first();
        if (!$driver) {
            return redirect('fleets')->with('error', 'Driver not found');
        }
        // Fetch the user associated with the driver
        $user = User::whereId($driver->user_id)->first();
        if (!$user) {
            return redirect('fleets')->with('error', 'User not found');
        }
        // Update driver details
        $driver->update([
            'fleet_id' => null,
            'vehicle_type' => null
        ]);
        // Update fleet details
        $fleet->update([
            'driver_id' => null,
        ]);
        // FCM Notification
        
        $title = trans('push_notifications.dettach_from_fleet_vehicle_title', [], $user->lang);
        $body = trans('push_notifications.dettach_from_fleet_vehicle_body', [], $user->lang);
        $fcmResponse = sendFCMnotification(['title' => $title, 'message' => $body, 'push_type' => 'general'], $user);

        // Success message
        $message = trans('success_messages.driver_detached_succesfully');
        return redirect('fleets')->with('success', $message);
    }
}