<?php

namespace App\Http\Controllers\Web\Admin;

use App\Base\Constants\Taxi\DriverDocumentStatus;
use App\Base\Services\ImageUploader\ImageUploaderContract;
use App\Http\Controllers\Controller;
use App\Http\Controllers\Web\BaseController;
use App\Http\Requests\Taxi\Driver\DriverDocumentUploadRequest;
use App\Models\Admin\Owner;
use App\Models\Admin\OwnerDocument;
use App\Models\Admin\OwnerNeededDocument;
use App\Models\User;
use Illuminate\Http\Request;
use App\Jobs\Notifications\SendPushNotification;
use Kreait\Firebase\Contract\Database;
use Illuminate\Support\Facades\Mail;
use App\Mail\WelcomeMail;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Support\Facades\Log;
use App\Mail\WelcomeRegistrationMail;


class OwnerDocumentController extends BaseController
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

    public function index(Owner $owner)
    {
        $neededDocument = OwnerNeededDocument::whereActive(true)->get();
        $ownerDoc = OwnerDocument::whereOwnerId($owner->id)->get();

        $page = trans('pages_names.owner_document');
        $main_menu = 'manage_owners';
        $sub_menu = $owner->area->name;

        return view('admin.owners.documents.index', compact('page', 'main_menu', 'sub_menu', 'owner', 'neededDocument', 'ownerDoc'));
    }

    public function documentUploadView(Owner $owner, OwnerNeededDocument $needed_document)
    {
        $ownerDoc = null;
        if ($needed_document->ownerDocument) {
            $ownerDoc = $needed_document->ownerDocument->where('owner_id', $owner->id)->whereDocumentId($needed_document->id)->first();
        }

        $page = trans('pages_names.owner_document');
        $main_menu = 'manage_owners';
        $sub_menu = $owner->area->name;
        return view('admin.owners.documents.upload', compact('page', 'main_menu', 'sub_menu', 'owner', 'needed_document', 'ownerDoc'));
    }

    public function uploadDocument(DriverDocumentUploadRequest $request, Owner $owner, OwnerNeededDocument $needed_document)
    {
        $expiry_date = $request->expiry_date;
        $this->uploadOwnerDoc('document',$expiry_date,$request,$owner,$needed_document);
     
        $message = trans('success_messages.owner_document_uploaded_successfully');
        return redirect("owners/document/view/$owner->id")->with('success', $message);
    }

    public function uploadOwnerDoc($name,$expiry_date = null,Request $request,Owner $owner, OwnerNeededDocument $needed_document){
        $created_params['expiry_date'] = $expiry_date;

        $created_params['owner_id'] = $owner->id;
        $created_params['document_id'] = $needed_document->id;
        
        if ($uploadedFile = $this->getValidatedUpload($name, $request)) {
            $created_params['image'] = $this->imageUploader->file($uploadedFile)->saveOwnerDocument($owner->id);
        }
        // Check if document exists
        $owner_documents = OwnerDocument::where('owner_id', $owner->id)->where('document_id', $needed_document->id)->first();

        if ($owner_documents) {
            $created_params['document_status'] = DriverDocumentStatus::REUPLOADED_AND_WAITING_FOR_APPROVAL;
            OwnerDocument::where('owner_id', $owner->id)->where('document_id', $needed_document->id)->update($created_params);
        } else {
            $created_params['document_status'] = DriverDocumentStatus::UPLOADED_AND_WAITING_FOR_APPROVAL;
            OwnerDocument::create($created_params);
        }
    }

    public function approveOwnerDocument(Request $request)
    {
        $status = true;
        $owner = Owner::find($request->owner_id);
        
        $doc_status = $owner->status;
        foreach ($request->document_id as $key => $document) {
            if ($document != '') {
                $ownerDoc = OwnerDocument::where('id',$document)->where('owner_id', $owner->id)->first();
                $ownerDoc->document_status = $request->document_status[$key];
                $ownerDoc->comment = $request->comment[$key];
                $ownerDoc->save();
                if ($ownerDoc->document_status != 1) {
                    $status = false;
                    if ($ownerDoc->document_status == 5) {
                        $doc_status = 'suspended';
                    } 
                }
            } else {
                $status = false;
            }
        }
        // **Extra Check**: Ensure no document with status 5 exists in database
        $existingFailedDocs = OwnerDocument::where('owner_id', $owner->id)
                           ->where('document_status', 5)
                           ->exists();

        if ($existingFailedDocs) {
            $status = false;
            $doc_status = 'suspended';
        }
        $result = $this->toggleApprove($owner, $status, $doc_status);
        if ($result) {
            $response = json_encode([
                "status" => "success",
                "message" => "Owner Document approved."
            ]);
        } else {
            $response = json_encode([
                "status" => "failure",
                "message" => "Some Documents Are Still Declined!"
            ]);
        }
        return $response;
    }
    
    public function toggleApprove(Owner $owner, $status, $doc_status)
    {
        $user = User::find($owner->user_id);       
        $status = (int) $status;
        $active = $status;

        $docstatus = $status == true ? 'approved' : $doc_status;
        $owner->update([
            'approve' => $status,
            'status' => $docstatus
        ]);
        
        if ($owner->contract_sign == 0) { 
            $active = 0; 
            $docstatus = 'waiting';
        }        
        $owner->update(
            [
                'active' => $active, 
                'status' => $docstatus
            ]
        );
        $user->update(
            [
                'active' => $active
            ]
        );

        $email = $owner->email;
        $name = $owner->owner_name;

        $agreement_pdf = public_path('docs/owner_contract.pdf');
        $contractSignedUrl = route('owner-contract-signed', ['id' => Crypt::encryptString($owner->id)]);

        $documents = OwnerDocument::where('owner_id', $owner->id)->get();
        $list = '';
        $attachment = null;

        foreach ($documents as $key => $value) {
            $needed_document = OwnerNeededDocument::where('id', $value->document_id)->first();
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
                        <p style='font-size: 16px;'>We are pleased to inform you that all your documents have been successfully verified. Congratulations!</p>

                        <p style='font-size: 16px; font-weight: bold;'>Click the link below to sign your contract:</p>";

                        if ($owner->contract_sign == 0) {
                            $html .= "
                                <p>
                                    <a href='$contractSignedUrl' style='font-size: 16px; color: #ffffff; background-color: #4CAF50; padding: 10px 20px; text-decoration: none; border-radius: 5px; display: inline-block;'>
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

                $attachment = ($owner->contract_sign == 0) ? $agreement_pdf : null;
                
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
                $attachment = null;
        }
        Mail::to($email)->send(new WelcomeMail($html, $attachment, 'Owner_contract'));
        $this->database->getReference('owners/owner_'.$owner->id)->update([
            'approve'=>(int)$status,
            'updated_at'=> Database::SERVER_TIMESTAMP
        ]);

        $message = trans('success_messages.owner_approve_status_changed_succesfully');
        return $status;
    }

    public function contractSigned($id)
    {
        try {
            // Decrypt the driver ID
            $id = Crypt::decryptString($id);
        } catch (DecryptException $e) {
            // Return error view if decryption fails
            return view('contract_sign_error'); // Replace with the name of your error view
        }

        try {
            $status = 1; // Approved status
            // Assuming $driver is fetched from your model
            $owner = Owner::find($id);
            $this->database->getReference('owners/owner_'.$owner->id)->update([
                'approve'=>(int)$status,
                'updated_at'=> Database::SERVER_TIMESTAMP
            ]);
            $emailData = [
                'subject' => "Bienvenue chez RYOTEI VTC !",
                'owner_name' => $owner->name,
                'company_name' => $owner->company_name,
                'email' => $owner->email,
                'password' => $owner->password,
                'login_url' => url('/login'),
            ];
            $email_sent = Mail::to($owner->email)->send(new WelcomeRegistrationMail($emailData));
            // Check if the status is approved
            
            $owner->update([
                'active' => true,
                'approve' => $status,
                'status' => 'approved',
                'contract_sign' => true,
                'password' => bcrypt($owner->password),
            ]);
            $user = User::find($owner->user_id);
            $user->update([
                'active' => true,
            ]);

            if ($status) {
                return view('contract_sign_success');
            } else {
                return view('contract_sign_error');
            }
        } catch (\Exception $e) {
            return view('contract_sign_error');
        }
    }
}