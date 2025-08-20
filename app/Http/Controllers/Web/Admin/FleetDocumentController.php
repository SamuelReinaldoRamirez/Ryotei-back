<?php

namespace App\Http\Controllers\Web\Admin;

use App\Base\Constants\Masters\FleetDocumentStatus;
use App\Base\Services\ImageUploader\ImageUploaderContract;
use App\Http\Controllers\Controller;
use App\Http\Controllers\Web\BaseController;
// use App\Http\Requests\Taxi\Driver\FleetDocumentUploadRequest;
use App\Models\Admin\Fleet;
use App\Models\Admin\FleetDocument;
use App\Models\Admin\FleetNeededDocument;
use App\Models\User;
use Illuminate\Http\Request;
use App\Jobs\Notifications\SendPushNotification;
use App\Models\Admin\Owner;
use Kreait\Firebase\Contract\Database;
use Illuminate\Support\Facades\Mail;
use App\Mail\WelcomeMail;

class FleetDocumentController extends BaseController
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
    public function __construct(ImageUploaderContract $imageUploader, Database $database)
    {
        $this->imageUploader = $imageUploader;
        $this->database = $database;
    }

    public function index(Fleet $fleet)
    {
        $neededDocument = FleetNeededDocument::whereActive(true)->get();
        $fleetDoc = FleetDocument::whereFleetId($fleet->id)->get();
        // dd($fleetDoc);
        $page = trans('pages_names.fleet_document');
        $main_menu = 'manage_fleet';
        $sub_menu = null;
        // print('<pre>');
        // print_r($neededDocument);
        // die();

        return view('admin.fleets.documents.index', compact('page', 'main_menu', 'sub_menu', 'fleet', 'neededDocument', 'fleetDoc'));
    }

    public function documentUploadView(Fleet $fleet, FleetNeededDocument $needed_document)
    {
        $fleetDoc = null;
        if ($needed_document->fleetDocument) {
            $fleetDoc = $needed_document->fleetDocument->where('fleet_id', $fleet->id)->whereDocumentId($needed_document->id)->first();
        }

        $page = trans('pages_names.owner_document');
        $main_menu = 'manage_fleets';
        $sub_menu = null;

        return view('admin.fleets.documents.upload', compact('page', 'main_menu', 'sub_menu', 'fleet', 'needed_document', 'fleetDoc'));
    }


    public function uploadDocument(Request $request, Fleet $fleet, FleetNeededDocument $needed_document)
    {
        $expiry_date = $request->expiry_date;
        $this->uploadFleetDoc('document',$expiry_date,$request,$fleet,$needed_document);
     
        $message = trans('success_messages.fleet_document_uploaded_successfully');

        return redirect("fleets/document/view/$fleet->id")->with('success', $message);
    }

    public function uploadFleetDoc($name,$expiry_date = null,Request $request,Fleet $fleet, FleetNeededDocument $needed_document){
        // dd($needed_document->id);
        $created_params['expiry_date'] = $expiry_date;

        $created_params['fleet_id'] = $fleet->id;
        $created_params['document_id'] = $needed_document->id;

        if ($uploadedFile = $this->getValidatedUpload($name, $request)) {
            $created_params['image'] = $this->imageUploader->file($uploadedFile)
                ->saveFleetDocument($fleet->id);
        }

        // Check if document exists
        $fleet_documents = FleetDocument::where('fleet_id', $fleet->id)->where('document_id', $needed_document->id)->first();

        if ($fleet_documents) {
            $created_params['document_status'] = fleetDocumentStatus::REUPLOADED_AND_WAITING_FOR_APPROVAL;
            FleetDocument::where('fleet_id', $fleet->id)->where('document_id', $needed_document->id)->update($created_params);
        } else {
            $created_params['document_status'] = FleetDocumentStatus::UPLOADED_AND_WAITING_FOR_APPROVAL;
            FleetDocument::create($created_params);
        }
    }


    public function approveFleetDocument(Request $request)
    {
        $status = true;
        $fleet = Fleet::find($request->fleet_id);
        foreach ($request->document_id as $key => $document) {
            if ($document != '') {
                $fleetDoc = FleetDocument::whereId($document)->first();
                $fleetDoc->document_status = $request->document_status[$key];
                $fleetDoc->comment = $request->comment[$key];
                $fleetDoc->save();
                if ($fleetDoc->document_status != 1) {
                    $status = false;
                }
            } else {
                $status = false;
            }
        }
        $result = $this->toggleApprove($fleet, $status);
        if($result){
            return "success";
        } else {
            return "failure";
        }
    }

    public function toggleApprove(Fleet $fleet, $status)
    {
        $status = $status == true ? 1 : 0;
        $owner = User::where('id',$fleet->owner_id)->first();
        // $user = User::find($fleet->owner_id);
        

        $this->database->getReference('fleets/'.$fleet->id)->update([
            'approve'=>(int)$status,
            'updated_at'=> Database::SERVER_TIMESTAMP
        ]);

        $fleet->update([
            'active' => $status,
            'approve' => $status
        ]);

        // Send email to owner about fleet document
            $owner_email = $owner->email;
            $owner_name = $owner->owner_name;
            $fleetDocuments = FleetDocument::where('fleet_id', $fleet->id)->get();
            $list = ''; 
            foreach ($fleetDocuments as $key => $value) {
                $needed_document = FleetNeededDocument::where('id', $value->document_id)->first();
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
                            <p style='font-size: 16px;'>Hello, " . ($owner_name ?? 'N.A') . "</p>
                            <p style='font-size: 16px; font-weight: bold;'>RYOTEI VTC Team</p>
                            <p style='font-size: 16px;'>We are pleased to inform you that all your fleet documents have been successfully verified. Congratulations!</p>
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
                            <p style='font-size: 16px;'>Hello, " . ($owner_name ?? 'N.A') . "</p>
                            <p style='font-size: 16px; font-weight: bold;'>RYOTEI VTC Team</p>
                            <p style='font-size: 16px; color: red; font-weight: bold;'>We regret to inform you that your fleet documents have been declined. Please go to login panel, review your submitted documents and make necessary corrections.</p>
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
            Mail::to($owner_email)->send(new WelcomeMail($html));
        // Send email to owner about fleet document
        return $status;
    }
    public function toggleApprove2(Fleet $fleet, $status)
    {
        $status = $status == true ? 1 : 0;
        // if ($status) {
        //     $title = trans('push_notifications.fleet_approved_title',[],$user->lang);
        //     $body = trans('push_notifications.fleet_approved_body',[],$user->lang);
        //     $push_data = ['notification_enum'=>PushEnums::FLEET_ACCOUNT_APPROVED];
        //     $socket_success_message = PushEnums::FLEET_ACCOUNT_APPROVED;
        // } else {
        //     $title = trans('push_notifications.fleet_declined_title',[],$user->lang);
        //     $body = trans('push_notifications.fleet_declined_body',[],$user->lang);
        //     $push_data = ['notification_enum'=>PushEnums::FLEET_ACCOUNT_DECLINED];
        //     $socket_success_message = PushEnums::FLEET_ACCOUNT_DECLINED;
        // }

        // $fleet_details = $user->fleet;
        // $fleet_result = fractal($fleet_details, new FleetTransformer);
        // $formated_driver = $this->formatResponseData($fleet_result);

        // $socket_params = $formated_fleet['data'];
        // $socket_data = new \stdClass();
        // $socket_data->success = true;
        // $socket_data->success_message  = $socket_success_message;
        // $socket_data->data  = $socket_params;

        // $push_data = ['title' => $title,'message' => $body,'push_type'=>'general'];
        // sendFCMnotification($push_data, $user);
    }
}
