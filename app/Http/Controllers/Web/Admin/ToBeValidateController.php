<?php

namespace App\Http\Controllers\Web\Admin;
use App\Base\Constants\Taxi\DriverDocumentStatus;
use Illuminate\Support\Facades\Storage;
use App\Http\Controllers\Controller;
use App\Models\Admin\DriverDocument;
use App\Http\Controllers\Web\BaseController;
use App\Http\Requests\Taxi\Driver\DriverDocumentUploadRequest;
use App\Models\Admin\ServiceLocation;
use App\Base\Libraries\QueryFilter\QueryFilterContract;
use App\Base\Services\ImageUploader\ImageUploaderContract;
use App\Models\Admin\Owner;
use App\Models\Admin\OwnerDocument;
use App\Models\Admin\OwnerNeededDocument;
use App\Models\User;
use Maatwebsite\Excel\Facades\Excel;
use Kreait\Firebase\Contract\Database;
use Illuminate\Support\Str;
use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Base\Filters\Taxi\OwnerFilter;
use Illuminate\Support\Facades\Mail;
use App\Mail\WelcomeMail;
use App\Base\Filters\Admin\DriverFilter;
use App\Models\Admin\Driver;
use App\Models\Admin\DriverNeededDocument;
use Illuminate\Support\Facades\Log;
use App\Base\Constants\Masters\PushEnums;

class ToBeValidateController extends BaseController
{
    protected $owner;
    protected $user;
    protected $imageUploader;
    public function __construct(Owner $owner, User $user,ImageUploaderContract $imageUploader,Database $database)
    {
        $this->owner = $owner;
        $this->user = $user;
        $this->imageUploader = $imageUploader;
        $this->database = $database;
    }

    public function index()
    {
        $page = trans('pages_names.to_be_validate');
        $main_menu = 'to-be-validate';
        $sub_menu = 'validate-owner';
        return view('admin.tobevalidate.owner.index', compact('page', 'main_menu', 'sub_menu'));
    }

    public function fetchOwners(QueryFilterContract $queryFilter)
    {
        $query = Owner::whereIn('status', ['suspended', 'waiting'])
            ->whereHas('ownerDocument', function ($query) {
                $query->whereNotIn('document_status', [1, 5]); // Excludes statuses 1 and 5
            });
        $results = $queryFilter->builder($query)->customFilter(new OwnerFilter)->paginate();
        return view('admin.tobevalidate.owner._owners', compact('results'))->render();
    }

    public function ownersDocuments(Owner $owner)
    {
        $ownerDocs = OwnerDocument::whereOwnerId($owner->id)
                                  ->whereNotIn('document_status', [1, 5])
                                  ->with('ownerNeededDocuments')
                                  ->get();
        $page = trans('pages_names.to_be_validate');
        $main_menu = 'to-be-validate';
        $sub_menu = 'validate-owner';
        return view('admin.tobevalidate.owner.documents.index', compact('page', 'main_menu', 'sub_menu', 'owner', 'ownerDocs'));
    }

    public function updateOwnerDocument(DriverDocumentUploadRequest $request, Owner $owner, OwnerDocument $owner_document)
    {
        if ($request->input('update-document-submit')) {
            $expiry_date = $request->input('expiry_date');
            $result = $this->uploadOwnerDoc('document',$expiry_date,$request,$owner,$owner_document);
            $message = trans('success_messages.owner_document_uploaded_successfully');
            return redirect("tobevalidate/owner/view/$owner->id")->with('success', $message);
        } else {
            $document = OwnerNeededDocument::where('id',$owner_document->document_id)->first();
            $owner_document->name = $document->name; 
            $owner_document->has_identify_number = $document->has_identify_number; 
            $owner_document->has_expiry_date = $document->has_expiry_date; 
            $page = trans('pages_names.to_be_validate');
            $main_menu = 'to-be-validate';
            $sub_menu = 'validate-owner';
            return view('admin.tobevalidate.owner.documents.upload', compact('page', 'main_menu', 'sub_menu', 'owner', 'owner_document'));
        }
    }

    public function uploadOwnerDoc($name, $expiry_date = null, Request $request, Owner $owner, OwnerDocument $owner_document)
    {
        $created_params['expiry_date'] = $expiry_date;
        $created_params['owner_id'] = $owner->id;
        $created_params['document_id'] = $owner_document->document_id;
        
        if ($uploadedFile = $this->getValidatedUpload($name, $request)) {
            $created_params['image'] = $this->imageUploader->file($uploadedFile)->saveOwnerDocument($owner->id);
        }
        // Check if document exists
        $document = OwnerDocument::where('owner_id', $owner->id)->where('document_id', $owner_document->document_id)->first();

        if ($document) {
            $created_params['document_status'] = DriverDocumentStatus::REUPLOADED_AND_WAITING_FOR_APPROVAL;
            OwnerDocument::where('owner_id', $owner->id)->where('document_id', $document->document_id)->update($created_params);
        } else {
            $created_params['document_status'] = DriverDocumentStatus::UPLOADED_AND_WAITING_FOR_APPROVAL;
            OwnerDocument::create($created_params);
        }
    }

    // -----------------------------------------------------------------------------------------------------------------------
    // --------------------------------------------------- For Fleet Owner ---------------------------------------------------
    // -----------------------------------------------------------------------------------------------------------------------

    public function driver()
    {
        $page = trans('pages_names.to_be_validate');
        $main_menu = 'to-be-validate';
        $sub_menu = 'validate-driver';
        return view('admin.tobevalidate.driver.index', compact('page', 'main_menu', 'sub_menu'));
    }

    public function fetchDrivers(QueryFilterContract $queryFilter)
    {
        $query = Driver::whereHas('driverDocument', function ($query) {
            $query->whereNotIn('document_status', [1, 5]); // Excludes statuses 1 and 5
        });
        $results = $queryFilter->builder($query)->customFilter(new DriverFilter)->paginate();
        
        // print('<pre>');
        // print_r($results->toArray());
        // die();

        return view('admin.tobevalidate.driver._drivers', compact('results'))->render();
    }

    public function driverDocuments(Driver $driver)
    {
        $driverDocs = DriverDocument::whereDriverId($driver->id)
                                    ->whereNotIn('document_status', [1, 5])
                                    ->with('driverNeededDocuments')
                                    ->get();
        $page = trans('pages_names.to_be_validate');
        $main_menu = 'to-be-validate';
        $sub_menu = 'validate-driver';
        return view('admin.tobevalidate.driver.documents.index', compact('page', 'main_menu', 'sub_menu', 'driver', 'driverDocs'));
    }

    public function updateDriverDocument(DriverDocumentUploadRequest $request, Driver $driver, $driver_document_id)
    {
        $driver_document = DriverDocument::where('id',$driver_document_id)->first();
        if ($request->input('update-document-submit')) {
            $expiry_date = $request->input('expiry_date');
            $result = $this->uploadDriverDoc('document',$expiry_date,$request,$driver,$driver_document);
            $message = trans('success_messages.driver_document_uploaded_successfully');
            return redirect("tobevalidate/driver/view/$driver->id")->with('success', $message);
        } else {
            $document = DriverNeededDocument::where('id',$driver_document->document_id)->first();
            $driver_document->name = $document->name; 
            $driver_document->has_identify_number = $document->has_identify_number; 
            $driver_document->has_expiry_date = $document->has_expiry_date;
            $page = trans('pages_names.to_be_validate');
            $main_menu = 'to-be-validate';
            $sub_menu = 'validate-driver';
            return view('admin.tobevalidate.driver.documents.upload', compact('page', 'main_menu', 'sub_menu', 'driver', 'driver_document'));
        }
    }

    public function uploadDriverDoc($name, $expiry_date = null, Request $request, Driver $driver, $driver_document)
    {
        $created_params['expiry_date'] = $expiry_date;
        $created_params['driver_id'] = $driver->id;
        $created_params['document_id'] = $driver_document->document_id;
        if ($uploadedFile = $this->getValidatedUpload($name, $request)) {
            $created_params['image'] = $this->imageUploader->file($uploadedFile)->saveDriverDocument($driver->id);
        }
        $document = DriverDocument::where('driver_id', $driver->id)->where('document_id', $driver_document->document_id)->first();
        if ($document) {
            $created_params['document_status'] = DriverDocumentStatus::REUPLOADED_AND_WAITING_FOR_APPROVAL;
            DriverDocument::where('driver_id', $driver->id)->where('document_id', $document->document_id)->update($created_params);
        } else {
            $created_params['document_status'] = DriverDocumentStatus::UPLOADED_AND_WAITING_FOR_APPROVAL;
            DriverDocument::create($created_params);
        }
    }

    public function approveDriverDocument(Request $request)
    {
        $status = true;
        $driver = Driver::find($request->driver_id);
        foreach ($request->document_id as $key => $document) {
            if ($document != '') {
                $driverDoc = DriverDocument::where('document_id', $document)->where('driver_id', $driver->id)->first();
                $driverDoc->document_status = $request->document_status[$key];
                $driverDoc->comment = $request->comment[$key] ?? null;
                $driverDoc->save();
                if ($driverDoc->document_status != 1) {
                    $status = false;
                }
            } else {
                $status = false;
            }
        }
        $result = $this->toggleDriverApprove($driver, $status);
        return $result ? "success" : "failure";
    }
    
    public function toggleDriverApprove(Driver $driver, $status)
    {
        $user = User::find($driver->user_id);  
        $status = $status == true ? 1 : 0;
        $active = $status == true ? 1 : 0;
        $driver->update([
            'active' => $active,
            'approve' => $status
        ]);
        $user->update(['active' => $active]);
        $email = $driver->email;
        $name = $driver->name;

        $documents = DriverDocument::where('driver_id', $driver->id)->get();

        $list = ''; 
        foreach ($documents as $key => $value) {
            $needed_document = DriverNeededDocument::where('id', $value->document_id)->first();
            $documentName = $needed_document->name;
            $statusColor = '';
            $statusText = '';
            if ($value->document_status == 1) {
                $statusColor = '#4CAF50';  // Green for approved
                $statusText = 'Approved';
            } elseif ($value->document_status == 5) {
                $statusColor = '#FF0000';  // Red for declined
                $statusText = 'Declined';
            } else {
                $statusColor = '#000000';  // Default color (black) for other statuses
                $statusText = 'Pending'; // or any other default text
            }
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
                    <p style='font-size: 16px; font-weight: bold;'>Click the link below to sign your contract:</p>";
                    if ($driver->contract_sign == 0) {
                        $html .= "
                            <p>
                                <a href='$contractSignedUrl' style='font-size:16px;color: #ffffff;background-color: #4CAF50; padding: 10px 20px; text-decoration: none; border-radius:5px;display: inline-block;'>
                                    Sign Contract
                                </a>
                            </p>";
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
                    <p style='font-size: 16px; margin-top: 20px;'>If you have any questions, feel free to contact us.</p>
                </div>
            ";

            if($driver->contract_sign == 0){
                $driver->update([
                    'contract_sign' => true,
                ]);
                Mail::to($email)->send(new WelcomeMail($html, $agreement_pdf));
            } else {
                Mail::to($email)->send(new WelcomeMail($html));
            }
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
            Mail::to($email)->send(new WelcomeMail($html));
        }

        if ($status) {
            $title = trans('push_notifications.fleet_driver_approved',[],$user->lang);
            $body = trans('push_notifications.fleet_driver_approved_body',[],$user->lang);            
            $push_data = ['notification_enum'=>PushEnums::DRIVER_ACCOUNT_APPROVED];
            $socket_success_message = PushEnums::DRIVER_ACCOUNT_APPROVED;
        } else {
            $title = trans('push_notifications.fleet_driver_declined_title',[],$user->lang);
            $body = trans('push_notifications.fleet_driver_declined_body',[],$user->lang);            
            $push_data = ['notification_enum'=>PushEnums::DRIVER_ACCOUNT_DECLINED];
            $socket_success_message = PushEnums::DRIVER_ACCOUNT_DECLINED;
        }
        $push_data = [
            'title' => $title,
            'message' => $body,
            'push_type'=>'general'
        ];
        sendFCMnotification($push_data, $user);

        // Firebase update
        $this->database->getReference('drivers/driver_'.$driver->id)->update([
            'approve' => (int)$status,
            'updated_at' => Database::SERVER_TIMESTAMP
        ]);
        return $status;
    }
}