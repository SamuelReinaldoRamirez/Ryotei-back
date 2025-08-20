<?php

namespace App\Http\Controllers\Web\Admin;

use Illuminate\Support\Facades\Storage;
use App\Http\Controllers\Controller;
use App\Http\Controllers\Web\BaseController;
use App\Models\Admin\ServiceLocation;
use Illuminate\Http\Request;
use App\Base\Constants\Auth\Role as RoleSlug;
use App\Base\Constants\Taxi\DriverDocumentStatus;
use App\Base\Filters\Master\CommonMasterFilter;
use App\Base\Filters\Taxi\OwnerFilter;
use App\Base\Libraries\QueryFilter\QueryFilterContract;
use App\Base\Services\ImageUploader\ImageUploaderContract;
use App\Exports\CommonReportExport;
use App\Http\Requests\Taxi\Owner\StoreOwnerRequest;
use App\Http\Requests\Taxi\Owner\UpdateOwnerRequest;
use App\Jobs\Notifications\Auth\EmailConfirmationNotification;
use App\Models\Admin\Owner;
use App\Models\Admin\OwnerDocument;
use App\Models\Admin\OwnerNeededDocument;
use App\Models\User;
use Maatwebsite\Excel\Facades\Excel;
use Kreait\Firebase\Contract\Database;
use App\Models\Payment\OwnerWalletHistory;
use App\Models\Payment\OwnerWallet;
use App\Http\Requests\Admin\Owner\AddOwnerMoneyToWalletRequest;
use App\Transformers\Payment\OwnerWalletHistoryTransformer;
use App\Models\Payment\UserWalletHistory;
use App\Base\Constants\Setting\Settings;
use Illuminate\Support\Str;
use App\Base\Constants\Masters\WalletRemarks;
use App\Jobs\Notifications\SendPushNotification;
use Carbon\Carbon;
use Config;
use App\Models\Country;
use App\Http\Requests\Admin\AdminDetail\UpdateProfileRequest;
use App\Models\WithdrawalRequest;
use App\Mail\WelcomeRegistrationMail;
use Illuminate\Support\Facades\Mail;
use App\Mail\WelcomeMail;
use App\Mail\DeleteMail;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;

use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Http;

class OwnerController extends BaseController
{
    /**
     * The Owner model instance.
     *
     * @var \App\Models\Admin\Owner
     */
    protected $owner;

    /**
     * The User model instance.
     *
     * @var \App\Models\User
     */
    protected $user;

    protected $imageUploader;
    /**
     * OwnerController constructor.
     *
     * @param \App\Models\Admin\Owner $owner
     */
    public function __construct(Owner $owner, User $user,ImageUploaderContract $imageUploader,Database $database)
    {
        $this->owner = $owner;
        $this->user = $user;
        $this->imageUploader = $imageUploader;
        $this->database = $database;
    }

    public function index(ServiceLocation $area)
    {
        $page = trans('pages_names.owners');
        $main_menu = 'manage_owners';
        $sub_menu = $area->name;
        $activeOwners = Owner::whereApprove(true)->whereServiceLocationId($area->id)->count();
        $inactiveOwners = Owner::whereApprove(false)->whereServiceLocationId($area->id)->count();
        return view('admin.owners.index', compact('page', 'main_menu', 'sub_menu', 'activeOwners', 'inactiveOwners','area'));
    }
    
    public function all_owners()
    {
        $page = trans('pages_names.all_fleet_company');
        $main_menu = 'manage_owners';
        $sub_menu = 'approve-fleet-company';
        $results = Owner::with('area')->where('active', true)->where('status', 'approved')->orderBy('created_at', 'desc')->get();
        return view('admin.owners.all-owners', compact('page', 'main_menu', 'sub_menu','results'));
    }

    public function waiting_owners()
    {
        $page = trans('pages_names.all_fleet_company');
        $main_menu = 'manage_owners';
        $sub_menu = 'waiting-fleet-company';
        $results = Owner::with('area')->where('active', false)->where('status', 'waiting')->orderBy('created_at', 'desc')->get();
        return view('admin.owners.waiting-owners', compact('page', 'main_menu', 'sub_menu','results'));
    }

    public function withdrawal_owners()
    {
        $page = trans('pages_names.all_fleet_company');
        $main_menu = 'manage_owners';
        $sub_menu = 'withdrawal-fleet-company';
        $results = Owner::with('area')->where('active', false)->where('status', 'withdrawal')->orderBy('created_at', 'desc')->get();
        return view('admin.owners.withdrawal-owners', compact('page', 'main_menu', 'sub_menu','results'));
    }

    public function suspended_owners()
    {
        $page = trans('pages_names.all_fleet_company');
        $main_menu = 'manage_owners';
        $sub_menu = 'suspended-fleet-company';
        $results = Owner::with('area')->where('active', false)->where('status', 'suspended')->orderBy('created_at', 'desc')->get();
        return view('admin.owners.suspended-owners', compact('page', 'main_menu', 'sub_menu','results'));
    }

    public function getAllOwner(QueryFilterContract $queryFilter,ServiceLocation $area)
    {
        if (access()->hasRole(RoleSlug::SUPER_ADMIN)) {
            $query = Owner::orderBy('created_at', 'desc')->whereServiceLocationId($area->id);
        } else {
            // @TODO based who create owner
            $this->validateAdmin();
            $query = Owner::orderBy('created_at', 'desc')->whereServiceLocationId($area->id);
        }
        $results = $queryFilter->builder($query)->customFilter(new OwnerFilter)->paginate();
        if (request()->has('report')) {
            $format = request()->format;
            $view = 'admin.owners.reports.owners';
            $filename = "Owner Report-".date('ymdis').'.'.$format;
            Excel::store(new CommonReportExport($results, $view), $filename, 'reports');
            $path = url('/storage/reports/'.$filename);
            return $path;
        }
        return view('admin.owners._owners', compact('results'))->render();
    }
    
    public function create(ServiceLocation $area)
    {
        $page = trans('pages_names.add_owner');
        $services = ServiceLocation::whereActive(true)->get();
        $main_menu = 'manage_owners';
        $sub_menu = $area->name;
        $needed_document = OwnerNeededDocument::active()->get();
        $app_for = config('app.app_for');
        return view('admin.owners.create', compact('services', 'page', 'main_menu', 'sub_menu','needed_document','app_for','area'));
    }

    public function store(Request $request)
    {
        $owner_params = $request->only(['name', 'surname', 'email', 'password', 'mobile', 'company_name', 'service_location_id', 'company_type', 'vat_number', 'company_email', 'address', 'account_holder_name', 'bank_name','ifsc_code', 'account_no', 'iban', 'bic', 'billing_address']);

        $owner_params['owner_name'] = $request->input('name') .' '.$request->input('surname');
        $owner_params['no_of_vehicles'] = 100;
        $owner_params['active'] = false;
        $owner_params['status'] = 'waiting';

        $user_params = $request->only(['email', 'dial_code', 'mobile', 'siren_number']);
        $user_params['name'] = $request->input('name') .' '.$request->input('surname');
        $user_params['first_name'] = $request->input('name');
        $user_params['last_name'] = $request->input('surname');
        $user_params['password'] = bcrypt($request->input('password'));
        $user_params['active'] = false;
        $user_params['mobile_confirmed'] = true;
        $user_params['email_confirmation_token'] = Str::random(40);
        
        // reCAPTCHA validation
        $recaptchaToken = $request->input('g-recaptcha-response');
        $recaptchaSecret = '6LdIfOsqAAAAAEG3KtdkOt8uAP_XM06jo54UyQtc';
        // Verify the reCAPTCHA response with Google
        $response = Http::asForm()->post('https://www.google.com/recaptcha/api/siteverify', [
            'secret' => $recaptchaSecret,
            'response' => $recaptchaToken,
        ]);
        $responseData = $response->json();
        if (!$responseData['success'] || $responseData['score'] < 0.5) {
            return response()->json([
                'status' => 'error',
                'message' => "reCAPTCHA verification failed. Please try again.",
            ], 422);
        }
        // dd($responseData['success']); 
        try {
            DB::beginTransaction();
            $user = User::create($user_params);

            $user->attachRole(RoleSlug::OWNER);
            // Create the owner using the user ID
            $owner_params['user_id'] = $user->id;
            $owner = Owner::create($owner_params);

            foreach ($request->needed_document as $key => $document) {
                $doc = OwnerNeededDocument::whereId($document)->first();
                $identify_number = $doc->has_identify_number ? $request->identify_number[$key] : null;
                $expiry_date = $doc->has_expiry_date ? $request->expiry_date[$key] : null;
            
                $doc_image = '';
                if ($request->hasFile('document') && isset($request->file('document')[$key])) {
                    $uploadedFile = $request->file('document')[$key];
                    if ($uploadedFile->isValid()) {
                        $doc_image = $this->imageUploader->file($uploadedFile)->saveOwnerDocument($owner->id);
                    }
                }         
                $data = [
                    'owner_id' => $owner->id,
                    'document_id' => $doc->id,
                    'image' => $doc_image ?? null,
                    'identify_number' => $identify_number,
                    'expiry_date' => $expiry_date,
                    'document_status' => DriverDocumentStatus::UPLOADED_AND_WAITING_FOR_APPROVAL,
                ];
                OwnerDocument::create($data);
            }
            DB::commit();
            $message = trans('success_messages.owner_registered_successfully');
            return response()->json([
                'status' => 'success',
                'message' => $message,
            ], 200);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'status' => 'error',
                'message' => "Un problème est survenu lors de l'enregistrement du propriétaire.",
                'error' => $e->getMessage()
            ], 500);
        }
    }
    
    public function getById(Owner $owner)
    {
        $page = trans('pages_names.edit_owner');
        $main_menu = 'manage_owners';
        $sub_menu = $owner->area->name;
        $count = count($owner->ownerDocument);
        $neeedeDoc = OwnerNeededDocument::whereActive(true)->count();
        if($neeedeDoc != $count){
            return redirect('owners/document/view/'.$owner->id);
        }
        $item = $owner;
        $app_for = config('app.app_for');
        $services = ServiceLocation::whereActive(true)->whereId($item->service_location_id)->get();
        $needed_document = OwnerNeededDocument::active()->get();
        return view('admin.owners.update', compact('item', 'services', 'page', 'main_menu', 'sub_menu','needed_document','app_for'));
    }

    public function update(Owner $owner,UpdateOwnerRequest $request)
    {
        $updated_params = $request->only(['service_location_id','company_name','owner_name','name','surname','mobile','phone','email','password','address','postal_code','city','expiry_date','no_of_vehicles','tax_number','bank_name','ifsc','account_no','tansport_type']);
        $userParam = $request->only(['name','email','mobile']);

        $service_location = ServiceLocation::find($request->service_location_id);

        $userParam['country'] = $service_location->country;

        $owner->user->update($userParam);

        $owner->update($updated_params);

        if ($request->needed_document != null) 
        {
            foreach($request->needed_document as $key => $document)
            {
                $doc = OwnerNeededDocument::whereId($document)->first();
                $expiry_date = $doc->has_expiry_date ? $request->expiry_date[$key] : null;
                $name = 'document_'.($key + 1);
                $docController = new OwnerDocumentController($this->imageUploader,$this->database);
                $docController->uploadOwnerDoc($name,$expiry_date,$request,$owner,$doc);
            }   
        }   
        $message = trans('success_messages.owner_updated_succesfully');
        return redirect("owners/by_area/$owner->service_location_id")->with('success', $message);
    }

    public function delete(Owner $owner)
    {
        $name = $owner->owner_name;
        $email = $owner->email;
        $email_sent = Mail::to($email)->send(new DeleteMail($name));
        $owner->user()->delete();
        $message = trans('success_messages.owner_deleted_succesfully');
        return redirect("owners/by_area/$owner->service_location_id")->with('success', $message);
    }

    public function toggleApprove(Owner $owner)
    {
        $status = $owner->approve == 1 ? 0 : 1;
        if($status){
            $err = false;
            $neededDoc = OwnerNeededDocument::where('active','1')->count();
            $uploadedDoc = count($owner->ownerDocument);
            if ($neededDoc != $uploadedDoc) {
                $message = trans('error_messages.owner_document_not_uploaded');
                return redirect("owners/by_area/$owner->service_location_id")->with('warning', $message);
            }
            foreach ($owner->ownerDocument as $ownerDoc) {
                if ($ownerDoc->document_status != 1) {
                    $err = true;
                }
            }
            if ($err) {
                $message = trans('error_messages.owner_document_not_uploaded');
                return redirect("owners/by_area/$owner->service_location_id")->with('warning', $message);
            }
        }
        $owner->update([
            'approve' => $status
        ]);
        $this->database->getReference('owners/owner_'.$owner->id)->update(['approve'=>(int)$status,'updated_at'=> Database::SERVER_TIMESTAMP]);
        $message = trans('success_messages.owner_approve_status_changed_succesfully');
        $user = User::find($owner->user_id);
        if ($status) {
            $title = trans('push_notifications.driver_approved',[],$user->lang);
            $body = trans('push_notifications.driver_approved_body',[],$user->lang);
        } else {
            $title = trans('push_notifications.driver_declined_title',[],$user->lang);
            $body = trans('push_notifications.driver_declined_body',[],$user->lang);            
        }
        $push_data = ['title' => $title,'message' => $body,'push_type'=>'general'];
        sendFCMnotification($push_data, $user);
        // dispatch(new SendPushNotification($user,$title,$body));
        return redirect("owners/by_area/$owner->service_location_id")->with('success', $message);
    }

    public function getOwnerByArea(Request $request){
        $id = $request->id;
        return $this->owner->whereServiceLocationId($id)->get();
    }

    public function OwnerPaymentHistory(Owner $owner)
    {
        $main_menu = 'manage_owners';
        $sub_menu = 'owner_details';
        $item = $owner;
        // dd($item);
        $amount = OwnerWallet::where('user_id',$owner->id)->first();
        if ($amount == null) {
            $card = [];
            $card['total_amount'] = [
                'name' => 'total_amount', 
                'display_name' => 'Total Amount', 
                'count' => "0", 
                'icon' => 'fa fa-flag-checkered text-green'
            ];
            $card['amount_spent'] = [
                'name' => 'amount_spent', 
                'display_name' => 'Spend Amount', 
                'count' => "0", 
                'icon' => 'fa fa-ban text-red'
            ];
            $card['balance_amount'] = [
                'name' => 'balance_amount', 
                'display_name' => 'Balance Amount', 
                'count' => "0", 
                'icon' => 'fa fa-ban text-red'
            ];
            $history = UserWalletHistory::where('user_id',$owner->id)->orderBy('created_at','desc')->paginate(10);
        } else {
            $card = [];
            $card['total_amount'] = [
                'name' => 'total_amount', 
                'display_name' => 'Total Amount', 
                'count' => $amount->amount_added, 
                'icon' => 'fa fa-flag-checkered text-green'
            ];
            $card['amount_spent'] = [
                'name' => 'amount_spent', 
                'display_name' => 'Spend Amount', 
                'count' => $amount->amount_spent, 
                'icon' => 'fa fa-ban text-red'
            ];
            $card['balance_amount'] = [
                'name' => 'balance_amount', 
                'display_name' => 'Balance Amount', 
                'count' => $amount->amount_balance, 
                'icon' => 'fa fa-ban text-red'
            ];
            $history = OwnerWalletHistory::where('user_id',$owner->id)->orderBy('created_at','desc')->paginate(10);
        }
        return view('admin.owners.owner-payment-wallet', compact('card','main_menu','sub_menu','item','history'));
    }

    public function StoreOwnerPaymentHistory(AddOwnerMoneyToWalletRequest $request,Owner $owner)
    {
        $currency = get_settings(Settings::CURRENCY);
        // $converted_amount_array =  convert_currency_to_usd($user_currency_code, $request->input('amount'));
        // $converted_amount = $converted_amount_array['converted_amount'];
        // $converted_type = $converted_amount_array['converted_type'];
        // $conversion = $converted_type.':'.$request->amount.'-'.$converted_amount;
        $transaction_id = Str::random(6);
        $wallet_model = new OwnerWallet();
        $wallet_add_history_model = new OwnerWalletHistory();
        $user_id = $owner->id;    
        $user_wallet = $wallet_model::firstOrCreate([
            'user_id'=>$user_id
        ]);
        $user_wallet->amount_added += $request->amount;
        $user_wallet->amount_balance += $request->amount;
        $user_wallet->save();

        $wallet_add_history_model::create([
            'user_id'=>$user_id,
            'card_id'=>null,
            'amount'=>$request->amount,
            'transaction_id'=>$transaction_id,
            'merchant'=>null,
            'remarks'=>WalletRemarks::MONEY_DEPOSITED_TO_E_WALLET_FROM_ADMIN,
            'is_credit'=>true
        ]);
        $message = "money_added_successfully";
        return redirect()->back()->with('success', $message);
    }

    // -------------------------------------------------------------------------------------------------------------------------
    // -------------------------------------------------- This is my profile ---------------------------------------------------
    // -------------------------------------------------------------------------------------------------------------------------

    public function viewProfile(User $user)
    {
        $owner = Owner::where('user_id',$user->id)->first();
        $service_location = ServiceLocation::where('id',$owner->service_location_id)->first();
        $page = trans('pages_names.owner');
        $main_menu = 'owner';
        $sub_menu = null;
        return view('admin.owner.profile', compact('page', 'main_menu', 'sub_menu', 'owner', 'user','service_location'));
    }

    public function updateProfile(Request $request, $id)
    {
        $owner = Owner::where('id',$id)->first();
        $user = User::where('id',$owner->user_id)->first();
        if(env('APP_FOR')=='demo'){
            $message = 'you cannot update the profile due to demo version';
            return redirect('admins')->with('success', $message);
        }

        if ($request->action == 'password') {
            $owner->update(['password' => bcrypt($request->input('password'))]);
            $user->update(['password' => bcrypt($request->input('password'))]);
        } else {
        
            $ownerParams = $request->only([
                'name', 'surname', 'email', 'mobile', 'phone',
                'postal_code', 'city', 'no_of_vehicles', 'tax_number', 'address'
            ]);
            
            // Merge additional fields
            $ownerParams['owner_name'] = $request->input('name') . ' ' . $request->input('surname');
            $ownerParams['updated_at'] = Carbon::now();

            $userParams = $request->only(['email', 'mobile', 'siren_no']);

            // Merge additional fields
            $userParams['name'] = $request->input('name') . ' ' . $request->input('surname');
            $userParams['first_name'] = $request->input('first_name');
            $userParams['last_name'] = $request->input('last_name');
            $userParams['updated_at'] = Carbon::now();

            if ($uploadedFile = $this->getValidatedUpload('profile_picture', $request)) {
                $userParams['profile_picture'] = $this->imageUploader->file($uploadedFile)
                    ->saveProfilePicture();
            }
            $owner->update($ownerParams);
            $user->update($userParams);
        }
        $message = trans('success_messages.owner_updated_succesfully');
        return redirect("owners/profile/$owner->user_id")->with('success', $message);
    }

    public function updateCompany(Request $request, $id)
    {
        $owner = Owner::where('id',$id)->first();
        $user = User::where('id',$owner->user_id)->first();
        if(env('APP_FOR')=='demo'){
            $message = 'you cannot update the profile due to demo version';
            return redirect('admins')->with('success', $message);
        }
        $ownerParams = $request->only(['company_name', 'company_type', 'vat_number', 'company_email']);
        // Merge additional fields
        $ownerParams['updated_at'] = Carbon::now();

        // if ($request->hasFile('company_logo')) {
        //     $file = $request->file('company_logo');
        //     $filePath = $file->store('company/logo'); // Save file in storage/app/public/company/logo
        //     Storage::url($filePath); // Get public URL for the file
        //     $ownerParams['company_logo'] = $filePath; // Get public URL for the file
        // } else {
        //     $ownerParams['company_logo'] = $owner->company_logo; // Handle the case where no file is uploaded
        // }

        $owner->update($ownerParams);

        $message = trans('success_messages.company_updated_succesfully');
        return redirect("owners/profile/$owner->user_id")->with('success', $message);
    }

    public function updateBankDetails(Request $request, $id)
    {
        $owner = Owner::where('id',$id)->first();
        $user = User::where('id',$owner->user_id)->first();
        if(env('APP_FOR')=='demo'){
            $message = 'you cannot update the profile due to demo version';
            return redirect('admins')->with('success', $message);
        }
        $ownerParams = $request->only(['account_holder_name', 'bank_name', 'ifsc', 'account_no','iban','bic','billing_address']);
        // Merge additional fields
        $ownerParams['updated_at'] = Carbon::now();
        $owner->update($ownerParams);
        $message = trans('success_messages.company_updated_succesfully');
        return redirect("owners/profile/$owner->user_id")->with('success', $message);
    }

    public function withdrawalRequest(Request $request, $id)
    {
        $owner = Owner::where('user_id', $id)->first();
        if (!$owner) {
            return response()->json([
                'status' => 'error',
                'message' => 'Owner not found.',
            ], 404);
        }
        try {
            $withdrawalRequest = WithdrawalRequest::create([
                'owner_id' => $owner->id,
                'user_id' => $id,
                'created_at' => date("Y-m-d H:i:s", time())
            ]);
            // Return success response
            return response()->json([
                'status' => 'success',
                'message' => 'Withdrawal request created successfully.',
                'data' => $withdrawalRequest,
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to create withdrawal request.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function all_withdrawal_request(Request $request)
    {
        $page = trans('pages_names.all_withdrawal_request');
        $main_menu = 'manage_owners';
        $sub_menu = 'all-withdrawal-request';
        $results = WithdrawalRequest::with(['userDetail', 'ownerDetail']) // Fetch both relations
                                ->orderBy('created_at', 'desc')
                                ->get();
        return view('admin.owners.all-withdrawal-requests', compact('page', 'main_menu', 'sub_menu','results'));
    }

    public function accept_withdrawal_request(Request $request, WithdrawalRequest $withdrawalRequest)
    {
        $withdrawalRequest->status = true;
        $withdrawalRequest->save();
        $userId = $withdrawalRequest->user_id;
        $ownerId = $withdrawalRequest->owner_id;
        $owner = Owner::where('id',$ownerId)->first();
        $user = User::where('id',$userId)->first();
        $owner_email = $owner->email;
        $owner_name = $owner->owner_name;
        $owner_company = $owner->company_name;
        if ($owner) {
            $owner->active = false;
            $owner->status = "withdrawal";
            $owner->save();
        }
        if ($user) {
            $user->active = false;
            $user->save();
        }
        $company_name = "RYOTEI VTC"; // Static company name, ya aap ise dynamic bhi kar sakte hain
        $email_content = "
            <p>Hello, " . ($owner_name ?? 'N.A') . "</p>
            <p>Your withdrawal request from " . $owner_company . " has been accepted.</p>
            <p>As a result, your account, fleets, and drivers have been deactivated.</p>
            <p>Thank you for using our services.</p>
            <p>Best regards,<br>" . $company_name . "</p>
        ";
        $email_sent = Mail::to($owner_email)->send(new WelcomeMail($email_content));
        $message = "Withdrawal request accepted.";
        return redirect("owners/all_withdrawal_request")->with('success', $message);
    }
}