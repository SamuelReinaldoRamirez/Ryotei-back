<?php

namespace App\Http\Controllers\Web\Admin\Company;

use App\Models\User;
use App\Jobs\NotifyViaMqtt;
use App\Models\Admin\Driver;
use Illuminate\Http\Request;
use App\Jobs\NotifyViaSocket;
use App\Http\Controllers\Controller;
use App\Models\Admin\DriverDocument;
use App\Base\Constants\Masters\PushEnums;
use App\Models\Admin\DriverNeededDocument;
use App\Http\Controllers\Web\BaseController;
use App\Transformers\Driver\DriverTransformer;
use App\Jobs\Notifications\AndroidPushNotification;
use App\Base\Constants\Masters\DriverDocumentStatus;
use App\Base\Services\ImageUploader\ImageUploaderContract;
use App\Http\Requests\Admin\Driver\DriverDocumentUploadRequest;
use Kreait\Firebase\Contract\Database;
use App\Jobs\Notifications\SendPushNotification;

use Illuminate\Support\Facades\Crypt;
use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Support\Facades\Mail;
use App\Mail\DriverAgreementMail;
use App\Models\Admin\DriverVehicleType;

class DriverDocumentController extends BaseController
{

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
    public function __construct(ImageUploaderContract $imageUploader,Database $database)
    {
        $this->imageUploader = $imageUploader;
        $this->database = $database;
    }

    public function index(Driver $driver)
    {
        $driver_id = $driver->id;
        $driver_country = $driver->country;
        $driverVehicleType = DriverVehicleType::where('driver_id', $driver_id)->first();
        $vehicle_type = optional($driverVehicleType)->vehicle_type;
        // Start the query
        $neededDocument = DriverNeededDocument::active()
        ->where("account_type", $driver->owner_id ? "fleet_driver" : "individual")
        ->where(function ($query) use ($driver_country) {
            $query
                ->whereRaw("JSON_CONTAINS(country, ?)", [json_encode((string) $driver_country)])
                ->orWhereRaw("JSON_CONTAINS(country, ?)", [json_encode("0")]);
        });
        // Apply vehicle type condition only if $vehicle_type is not empty
        // if (!empty($vehicle_type)) {
        //     $neededDocument->where(function ($query) use ($vehicle_type) {
        //         $query
        //             ->whereRaw("JSON_CONTAINS(vehicle_types, ?)", [json_encode((string) $vehicle_type)])
        //             ->orWhereRaw("JSON_CONTAINS(vehicle_types, ?)", [json_encode("0")]);
        //     });
        // }
        $neededDocument = $neededDocument->get();

        $driverDoc = DriverDocument::whereDriverId($driver->id)->get();
        $page = trans('pages_names.driver_document');
        $main_menu = 'drivers';
        $sub_menu = 'driver_details';
        return view('admin.company-driver.drivers.documents.index', compact('page', 'main_menu', 'sub_menu', 'driver', 'neededDocument', 'driverDoc'));
    }

    public function documentUploadView(Driver $driver, DriverNeededDocument $needed_document)
    {
        $driverDoc = null;
        if ($needed_document->driverDocument) {
            $driverDoc = $needed_document->driverDocument->where('driver_id', $driver->id)->whereDocumentId($needed_document->id)->first();
        }

        $page = trans('pages_names.driver_document');
        $main_menu = 'drivers';
        $sub_menu = 'driver_details';
        return view('admin.company-driver.drivers.documents.upload', compact('page', 'main_menu', 'sub_menu', 'driver', 'needed_document', 'driverDoc'));
    }

    public function uploadDocument(DriverDocumentUploadRequest $request, Driver $driver, DriverNeededDocument $needed_document)
    {
        $created_params = $request->only(['identify_number','expiry_date']);

        $created_params['driver_id'] = $driver->id;
        $created_params['document_id'] = $needed_document->id;
        
        if ($uploadedFile = $this->getValidatedUpload('document', $request)) {
            $created_params['image'] = $this->imageUploader->file($uploadedFile)
                ->saveDriverDocument($driver->id);
        }
        // Check if document exists
        $driver_documents = DriverDocument::where('driver_id', $driver->id)->where('document_id', $needed_document->id)->first();

        if ($driver_documents) {
            $created_params['document_status'] = DriverDocumentStatus::REUPLOADED_AND_WAITING_FOR_APPROVAL;
            DriverDocument::where('driver_id', $driver->id)->where('document_id', $needed_document->id)->update($created_params);
        } else {
            $created_params['document_status'] = DriverDocumentStatus::UPLOADED_AND_WAITING_FOR_APPROVAL;
            DriverDocument::create($created_params);
        }

        $message = trans('success_messages.driver_documents_transmitted_successfully');
        return redirect("company/drivers/document/view/$driver->id")->with('success', $message);
    }
}