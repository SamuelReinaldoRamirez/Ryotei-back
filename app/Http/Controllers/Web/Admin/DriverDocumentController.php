<?php

namespace App\Http\Controllers\Web\Admin;

use Carbon\Carbon;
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
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Support\Facades\Mail;
use App\Mail\DriverAgreementMail;
use App\Mail\WelcomeMail;
use Illuminate\Support\Facades\Log;
use App\Models\Admin\DriverVehicleType;
use App\Models\Admin\DriverAvailability;

class DriverDocumentController extends BaseController
{
    protected $imageUploader;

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
        if (!empty($vehicle_type)) {
            $neededDocument->where(function ($query) use ($vehicle_type) {
                $query
                    ->whereRaw("JSON_CONTAINS(vehicle_types, ?)", [json_encode((string) $vehicle_type)])
                    ->orWhereRaw("JSON_CONTAINS(vehicle_types, ?)", [json_encode("0")]);
            });
        }
        $neededDocument = $neededDocument->get();
        $driverDoc = DriverDocument::whereDriverId($driver->id)->get();
        $page = trans('pages_names.driver_document');
        $main_menu = 'drivers';
        $sub_menu = 'driver_details';  
        return view('admin.drivers.documents.index', compact('page', 'main_menu', 'sub_menu', 'driver', 'neededDocument', 'driverDoc'));
    }

    public function documentUploadView(Driver $driver, DriverNeededDocument $needed_document)
    {
        $driverDoc = null;
        if ($needed_document->driverDocument) {
            $driverDoc = $needed_document->driverDocument->where('driver_id', $driver->id)
                                                         ->whereDocumentId($needed_document->id)
                                                         ->first();
        }
        $page = trans('pages_names.driver_document');
        $main_menu = 'drivers';
        $sub_menu = 'driver_details';
        return view('admin.drivers.documents.upload', compact('page', 'main_menu', 'sub_menu', 'driver', 'needed_document', 'driverDoc'));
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
        return redirect("drivers/document/view/$driver->id");
    }

    // This is normal driver approval
    public function approveDriverDocument(Request $request)
    {
        $status = true;
        $driver = Driver::find($request->driver_id);
        foreach ($request->document_id as $key => $document) {
            if ($document != '') {
                $driverDoc = DriverDocument::where(function ($query) use ($document) {
                    $query->where('id', $document)
                          ->orWhere('document_id', $document);
                })
                ->where('driver_id', $driver->id)
                ->first();
                $driverDoc->document_status = $request->document_status[$key];
                $driverDoc->comment = $request->comment[$key];
                $driverDoc->save();
                if ($driverDoc->document_status != 1) {
                    $status = false; // means here driver dissapproved
                }
            } else {
                $status = false;
            }
        }
        // **Extra Check**: Ensure no document with status 5 exists in database
        $existingFailedDocs = DriverDocument::where('driver_id', $driver->id)
                ->where('document_status', 5)
                ->exists();
        if ($existingFailedDocs) {
            $status = false;
        }
        $result = $this->toggleApprove($driver, $status);
        if ($result) {
            $response = json_encode([
                "status" => "success",
                "message" => "Driver Document approved."
            ]);
        } else {
            $response = json_encode([
                "status" => "failure",
                "message" => "Some Documents Are Still Declined!"
            ]);
        }
        return $response;
    }

    public function toggleApprove(Driver $driver, $status)
    {
        $user = User::find($driver->user_id);  
        $status = (int) $status;
        $active = $status;
        
        $driver->update(['approve' => $status]);

        if ($driver->contract_sign == 0) { $active = 0; }
        
        $driver->update(['active' => $active]);
        $user->update(['active' => $active]);

        $email = $driver->email;
        $name = $driver->name;
        $agreement_pdf = null;
        $contractSignedUrl = null;

        if ($driver->owner_id === null) {
            $agreement_pdf = public_path('docs/independent_driver_contract.pdf');
            $contractSignedUrl = route('contract-signed', ['id' => Crypt::encryptString($driver->id)]);
        }

        $documents = DriverDocument::where('driver_id', $driver->id)->get();
        $list = ''; 
        $attachment = null;

        foreach ($documents as $key => $value) {
            $needed_document = DriverNeededDocument::find($value->document_id);
            $documentName = $needed_document->name;
            $statusColor = match ($value->document_status) {
                1 => '#4CAF50', // Approved
                5 => '#FF0000', // Declined
                default => '#000000' // Pending
            };
            $statusText = match ($value->document_status) {
                1 => 'Approved',
                5 => 'Declined',
                default => 'Pending'
            };
        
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
                    <p style='font-size: 16px;'>Your documents have been successfully verified. Congratulations!</p>";
            if ($driver->owner_id === null && $driver->contract_sign == 0) {
                $html .= "
                    <p style='font-size: 16px; font-weight: bold;'>Click the link below to sign your contract:</p>
                    <p><a href='$contractSignedUrl' style='font-size:16px;color: #ffffff;background-color: #4CAF50; padding: 10px 20px; text-decoration: none; border-radius:5px;display: inline-block;'>Sign Contract</a></p>";
            }
            $html .= "
                    <p style='font-size: 16px; font-weight: bold;'>Verified Documents:</p>
                    <table style='width: 100%; border-collapse: collapse; margin-top: 10px;'>
                        <tr style='background-color: #f2f2f2;'>
                            <th style='padding:10px;border:1px solid #ddd;background-color:#4CAF50;color:white;'>Document Name</th>
                            <th style='padding:10px;border:1px solid #ddd;background-color:#4CAF50;color:white;'>Status</th>
                        </tr>
                        $list
                    </table>
                    <p style='font-size: 16px; margin-top: 20px;'>For any queries, contact us.</p>
                </div>";
        
            $attachment = ($driver->owner_id === null && $driver->contract_sign == 0) ? $agreement_pdf : null;
        } else {
            $html = "
                <div style='font-family: Arial, sans-serif; color: #333;'>
                    <p style='font-size: 16px;'>Hello, " . ($name ?? 'N.A') . "</p>
                    <p style='font-size: 16px; font-weight: bold;'>RYOTEI VTC Team</p>
                    <p style='font-size: 16px; color: red; font-weight: bold;'>Your documents have been declined. Please review and re-upload the necessary documents.</p>
                    <p style='font-size: 16px;'>Verification details:</p>
                    <table style='width: 100%; border-collapse: collapse; margin-top: 10px;'>
                        <tr style='background-color:#f2f2f2;'>
                            <th style='padding:10px;border:1px solid #ddd;background-color:#FF0000;color:white;'>Document Name</th>
                            <th style='padding:10px;border:1px solid #ddd;background-color:#FF0000;color:white;'>Status</th>
                        </tr>
                        $list
                    </table>
                    <p style='font-size:16px;margin-top:20px;'>Please upload the required documents to proceed.</p>
                </div>";
            
            $attachment = null; // ✅ Added missing semicolon
        }
        
        Mail::to($email)->send(new WelcomeMail($html, $attachment, 'Driver_contract'));

        // if ($status) {
        //     $title = trans('push_notifications.fleet_driver_approved',[],$user->lang);
        //     $body = trans('push_notifications.fleet_driver_approved_body',[],$user->lang);            
        //     $push_data = ['notification_enum'=>PushEnums::DRIVER_ACCOUNT_APPROVED];
        //     $socket_success_message = PushEnums::DRIVER_ACCOUNT_APPROVED;
        // } else {
        //     $title = trans('push_notifications.fleet_driver_declined_title',[],$user->lang);
        //     $body = trans('push_notifications.fleet_driver_declined_body',[],$user->lang);            
        //     $push_data = ['notification_enum'=>PushEnums::DRIVER_ACCOUNT_DECLINED];
        //     $socket_success_message = PushEnums::DRIVER_ACCOUNT_DECLINED;
        // }
        // $push_data = [
        //     'title' => $title,
        //     'message' => $body,
        //     'push_type'=>'general'
        // ];
        // sendFCMnotification($push_data, $user);

        // Firebase update
        // $this->database->getReference('drivers/driver_'.$driver->id)->update([
        //     'approve' => (int)$status,
        //     'updated_at' => Database::SERVER_TIMESTAMP
        // ]);
        return $status;
    }

    public function contractSigned($id)
    {
        try {
            $id = Crypt::decryptString($id);
        } catch (DecryptException $e) {
            return view('contract_sign_error');
        }

        try {
            $current_date = Carbon::now();
            $status = 1;
            $driverReference = $this->database->getReference('drivers/driver_'.$id);
            $driverReference->update([
                'approve' => (int) $status,
                'updated_at' => Database::SERVER_TIMESTAMP
            ]);
            $driver = Driver::find($id);
            $driver->update([
                'active' => true,
                'approve' => $status,
                'contract_sign' => true
            ]);

            $user = User::find($driver->user_id);

            $user->update([
                'active' => true,
            ]);
            if ($status) {
                $title = trans('push_notifications.driver_approved', [], $user->lang);
                $body = trans('push_notifications.driver_approved_body', [], $user->lang);
                $push_data = ['notification_enum' => PushEnums::DRIVER_ACCOUNT_APPROVED];
                $socket_success_message = PushEnums::DRIVER_ACCOUNT_APPROVED;

                $driver_details = $user->driver;
                $driver_result = fractal($driver_details, new DriverTransformer);
                $formatted_driver = $this->formatResponseData($driver_result);
                $socket_params = $formatted_driver['data'];

                $socket_data = new \stdClass();
                $socket_data->success = true;
                $socket_data->success_message = $socket_success_message;
                $socket_data->data = $socket_params;

                $push_data = [
                    'title' => $title,
                    'message' => $body,
                    'push_type'=>'general'
                ];
                sendFCMnotification($push_data, $user);
                
                $online = DriverAvailability::create([
                    'driver_id' => $driver->id,
                    'is_online' => true,
                    'online_at' => $current_date->toDateTimeString(),
                    'ofline_at' => null,
                ]);

                // Firebase update
                $this->database->getReference('drivers/driver_'.$driver->id)->update([
                    'approve' => (int)$status,
                    'updated_at' => Database::SERVER_TIMESTAMP
                ]);

                return view('contract_sign_success');
            } else {
                return view('contract_sign_error');
            }
        } catch (\Exception $e) {
            return view('contract_sign_error');
        }
    }
}