<?php

namespace App\Http\Controllers\Web\Admin;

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
use Illuminate\Support\Facades\Mail;
use App\Mail\WelcomeMail;
use Illuminate\Support\Facades\Log;

class FleetDriverDocumentController extends BaseController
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
        // if($driver->owner_id){
        //     $neededDocument = DriverNeededDocument::where('account_type','fleet_driver')->whereActive(true)->get();
        //     // $neededDocument = DriverNeededDocument::where('account_type','fleet_driver')->orWhere('account_type', 'both')->whereActive(true)->get();
        // } else {
        //     $neededDocument = DriverNeededDocument::where('account_type','individual')->whereActive(true)->get();
        //     // $neededDocument = DriverNeededDocument::where('account_type','individual')->orWhere('account_type', 'both')->whereActive(true)->get();
        // }
        $driver_country = $driver->country;
        $neededDocument = DriverNeededDocument::active()
        ->where("account_type", $driver->owner_id ? "fleet_driver" : "individual")
        ->where(function ($query) use ($driver_country) {
            $query
                ->whereRaw("JSON_CONTAINS(country, ?)", [json_encode((string) $driver_country)])
                ->orWhereRaw("JSON_CONTAINS(country, ?)", [json_encode("0")]);
        });
        $neededDocument = $neededDocument->get();
        
        $driverDoc = DriverDocument::whereDriverId($driver->id)->get();
        $page = trans('pages_names.driver_document');
        $main_menu = 'fleet-drivers';
        $sub_menu = 'driver_details';


        return view('admin.fleet-drivers.documents.index', compact('page', 'main_menu', 'sub_menu', 'driver', 'neededDocument', 'driverDoc'));
    }

    public function documentUploadView(Driver $driver, DriverNeededDocument $needed_document)
    {
        $driverDoc = null;
        if ($needed_document->driverDocument) {
            $driverDoc = $needed_document->driverDocument->where('driver_id', $driver->id)->whereDocumentId($needed_document->id)->first();
        }

        $page = trans('pages_names.driver_document');
        $main_menu = 'fleet-drivers';
        $sub_menu = 'driver_details';

        return view('admin.fleet-drivers.documents.upload', compact('page', 'main_menu', 'sub_menu', 'driver', 'needed_document', 'driverDoc'));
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

        return redirect("fleet-drivers/document/view/$driver->id");
    }

    public function approveFleetDriverDocument(Request $request)
    {
        $status = true;
        $driver = Driver::find($request->driver_id);
        foreach ($request->document_id as $key => $document) {
            if ($document != '') {

                Log::info('Docuemnts ', ['document_id' => $document]);

                $driverDoc = DriverDocument::whereId($document)->first();

                $driverDoc->document_status = $request->document_status[$key];
                $driverDoc->comment = $request->comment[$key];
                $driverDoc->save();

                if ($driverDoc->document_status != 1) {
                    $status = false;
                }
            } else {
                $status = false;
            }
        }
        $result = $this->toggleApprove($driver, $status);
        return $result ? "success" : "failure";
    }

    public function toggleApprove(Driver $driver, $status)
    {        
        $user = User::find($driver->user_id);
        if (!$user) {
            return false;
        }        
        $status = $status == true ? 1 : 0;
        $active = $status == true ? 1 : 0;
        
        $driver->update(['active' => $active, 'approve' => $status]);
        $user->update(['active' => $active]);
        
        $email = $driver->email;
        $name = $driver->name;
        
        $documents = DriverDocument::where('driver_id', $driver->id)->get();
        
        $list = ''; 
        foreach ($documents as $value) {
            $needed_document = DriverNeededDocument::where('account_type','fleet_driver')->find($value->document_id);
            if (!$needed_document) {
                continue;
            }            
            $documentName = $needed_document->name;
            $statusText = ['1' => 'Approved', '5' => 'Declined'][$value->document_status] ?? 'Pending';
            $statusColor = ['1' => '#4CAF50', '5' => '#FF0000'][$value->document_status] ?? '#000000';
            $list .= "<tr>
                        <td style='padding:10px;border:1px solid #000000;color:#000000;'>$documentName</td>
                        <td style='padding:10px;border:1px solid #000000;color:$statusColor;'>$statusText</td>
                    </tr>";
        }
        
        if ($status == 1) {
            $html = "
                    <div style='font-family: Arial, sans-serif; color: #333;'>
                        <p style='font-size: 16px;'>Hello, " . ($name ?? 'N.A') . "</p>
                        <p style='font-size: 16px; font-weight: bold;'>RYOTEI VTC Team</p>
                        <p style='font-size: 16px;'>We are pleased to inform you that all your documents have been successfully verified. Congratulations!</p>
                        <p style='font-size: 16px; font-weight: bold;'>Verified Documents:</p>
                        <table style='width: 100%; border-collapse: collapse; margin-top: 10px;'>
                            <tr style='background-color: #f2f2f2;'>
                                <th style='padding:10px;border:1px solid #ddd;background-color:#4CAF50;color:white;'>Document Name</th>
                                <th style='padding:10px;border:1px solid #ddd;background-color:#4CAF50;color:white;'>Status</th>
                            </tr>
                            $list
                        </table>
                        <p style='font-size: 16px; margin-top: 20px;'>If you have any questions, feel free to contact us.</p>
                    </div>
                ";
        } else {
            $html = "
                    <div style='font-family: Arial, sans-serif; color: #333;'>
                        <p style='font-size: 16px;'>Hello, " . ($name ?? 'N.A') . "</p>
                        <p style='font-size: 16px; font-weight: bold;'>RYOTEI VTC Team</p>
                        <p style='font-size: 16px; color: red; font-weight: bold;'>We regret to inform you that your documents have been declined. Please go to login panel, review your submitted documents and make necessary corrections.</p>
                        <p style='font-size: 16px;'>Below are the details of your document verification:</p>
                        
                        <table style='width: 100%; border-collapse: collapse; margin-top: 10px;'>
                            <tr style='background-color:#f2f2f2;'>
                                <th style='padding:10px;border:1px solid #ddd;background-color:#FF0000;color:white;'>Document Name</th>
                                <th style='padding:10px;border:1px solid #ddd;background-color:#FF0000;color:white;'>Status</th>
                            </tr>
                            $list
                        </table>
                        <p style='font-size:16px;margin-top:20px;'>Please re-upload the required documents to proceed further.</p>
                        <p style='font-size:16px;margin-top:10px;'>For any queries, feel free to contact us.</p>
                    </div>
            ";
        }
        
        Mail::to($email)->send(new WelcomeMail($html));
        
        $title = trans('push_notifications.fleet_driver_approved', [], $user->lang);
        $body = trans('push_notifications.fleet_driver_approved_body', [], $user->lang);
        $push_data = ['notification_enum' => PushEnums::DRIVER_ACCOUNT_APPROVED];
        
        if (!$status) {
            $title = trans('push_notifications.fleet_driver_declined_title', [], $user->lang);
            $body = trans('push_notifications.fleet_driver_declined_body', [], $user->lang);
            $push_data = ['notification_enum' => PushEnums::DRIVER_ACCOUNT_DECLINED];
        }
                
        sendFCMnotification(['title' => $title, 'message' => $body, 'push_type' => 'general'], $user);
        
        $this->database->getReference('drivers/driver_'.$driver->id)->update([
            'approve' => (int)$status,
            'updated_at' => Database::SERVER_TIMESTAMP
        ]);        
        return $status;
    }
}