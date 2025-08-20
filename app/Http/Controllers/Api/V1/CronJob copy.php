<?php
  
namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Admin\Driver;
use App\Models\Admin\Owner;
use App\Models\Admin\OwnerNeededDocument;
use App\Models\Admin\DriverNeededDocument;
use App\Models\Payment\WalletWithdrawalRequest;
use Illuminate\Support\Facades\Mail;
use Carbon\Carbon;

use App\Models\User;

use App\Mail\CronJob\DocumentExpiryWarning;
use App\Mail\CronJob\DocumentExpiredNotification;
use App\Models\Admin\CronJobModel;

class CronJob extends Controller
{
    protected $driver;
    protected $owner;
    public function __construct(Driver $driver, Owner $owner)
    {
        $this->driver = $driver;
        $this->owner = $owner;
    }
    // Created by aamir
    public function suspend_driver(Request $request)
    {
        $drivers = Driver::where('approve', true)
            ->where('owner_id', null)
            ->whereHas('driverDocument', function ($query) {
                $query->whereNotNull('expiry_date')->whereDate('expiry_date', '<=', now()->addDay(7));
            })
            ->with(['driverDocument' => function ($query) {
                $query->whereNotNull('expiry_date')->whereDate('expiry_date', '<=', now()->addDay(7));
            }])
            ->get();

        // If no drivers found, log and return early
        if ($drivers->isEmpty()) {
            CronJobModel::create([
                'type' => 'document-expiry',
                'response' => 'No drivers found.',
                'created_at' => now(),
            ]);
            return response()->json([
                'success' => true,
                'message' => 'No drivers found with expiring or expired documents for today\'s cron job.',
            ], 200);
            // return; // Exit the function as there's nothing to process
        }
        
        foreach ($drivers as $driver) {
            $documents = $driver->driverDocument;
            $notifable_driver = $driver->user;

            $user = User::where('id', $driver->user_id)->first();

            foreach ($documents as $document) {

                $needed_document = DriverNeededDocument::where('id', $document->document_id)->first();
                $document->name = $needed_document->name;

                $expiryDate = Carbon::parse($document->expiry_date);
                $expiry_date = Carbon::parse($document->expiry_date)->format('F d, Y');
                // Check if expiry date is tomorrow
                if ($expiryDate->isSameDay(now()->addDay(7))) {
                    // Send warning email
                    Mail::to($driver->email)->send(new DocumentExpiryWarning($user, $document));
                    // Send FCM notification
                    $title = trans('push_notifications.document_expiry_warning_title');
                    $body = trans('push_notifications.document_expiry_warning_body', ['expiry_date' => $expiry_date]);
                    $push_data = [
                        'title' => $title,
                        'message' => $body,
                        'push_type' => 'document-expiry-warning',
                    ];
                    sendFCMnotification($push_data, $notifable_driver);
                }

                // Check if expiry date is past (document expired)
                if ($expiryDate->isSameDay(now()->subDay())) {

                    $document->comment = "Document expired, declined by ryotie system";
                    $document->document_status = 5;
                    $document->save();

                    // Suspend driver and send email
                    $driver->approve = false;
                    $driver->active = false;
                    $driver->save();

                    $user->active = false;
                    $user->save();

                    Mail::to($driver->email)->send(new DocumentExpiredNotification($user, $document));
                    // Send FCM notification
                    $title = trans('push_notifications.document_expired_notification_title');
                    $body = trans('push_notifications.document_expired_notification_body', ['expiry_date' => $expiry_date]);
                    $push_data = [
                        'title' => $title,
                        'message' => $body,
                        'push_type' => 'document-expired-notification',
                    ];
                    sendFCMnotification($push_data, $notifable_driver);
                }
            }
        }
        // Log the processed drivers for today's cron job
        $filteredData = $drivers->map(function ($driver) {
            return [
                'user_id' => $driver->user_id,
                'uuid' => $driver->uuid,
                'name' => $driver->name,
                'driver_document' => $driver->driverDocument->map(function ($document) {
                    return [
                        'id' => $document->id,
                        'expiry_date' => $document->expiry_date,
                        'document_name' => $document->document_name,
                    ];
                }),
            ];
        });

        CronJobModel::create([
            'type' => 'document-expiry',
            'response' => json_encode($filteredData),
            'created_at' => now(),
        ]);
        return response()->json([
            'success' => true,
            'message' => 'Drivers with expired or soon-to-expire documents processed successfully.',
            'result' => count($filteredData),
            'data' => $filteredData
        ], 200);
    }

    public function suspend_owner(Request $request)
    {        
        $owners = Owner::where('approve', true)
            ->whereHas('ownerDocument', function ($query) {
                $query->whereNotNull('expiry_date')->whereDate('expiry_date', '<=', now()->addDay(7));
            })
            ->with(['ownerDocument' => function ($query) {
                $query->whereNotNull('expiry_date')->whereDate('expiry_date', '<=', now()->addDay(7));
            }])
            ->get();
        // If no drivers found, log and return early
        if ($owners->isEmpty()) {
            // \Log::info('No drivers found with expiring or expired documents for today\'s cron job.');
            CronJobModel::create([
                'type' => 'document-expiry',
                'response' => 'No owners found.',
                'created_at' => now(),
            ]);
            return response()->json([
                'success' => true,
                'message' => 'No owners found with expiring or expired documents for today\'s cron job.',
            ], 200);
            // return; // Exit the function as there's nothing to process
        }
        
        foreach ($owners as $owner) {
            $documents = $owner->ownerDocument;
            $user = User::where('id', $owner->user_id)->first();
            foreach ($documents as $document) {
                
                $needed_document = OwnerNeededDocument::where('id', $document->document_id)->first();
                $document->name = $needed_document->name;

                $expiryDate = Carbon::parse($document->expiry_date);
                $expiry_date = Carbon::parse($document->expiry_date)->format('F d, Y');
                // Check if expiry date is tomorrow
                if ($expiryDate->isSameDay(now()->addDay(7))) {
                    // Send warning email
                    Mail::to($owner->email)->send(new DocumentExpiryWarning($user, $document));
                }
                // Check if expiry date is past (document expired)
                if ($expiryDate->isSameDay(now()->subDay())) {

                    $document->comment = "Document expired, declined by ryotie system";
                    $document->document_status = 5;
                    $document->save();

                    $drivers = Driver::where('active', true)->where('owner_id', $owner->owner_id)->get();
    
                    foreach ($drivers as $driver) {
                        $driver_user = User::where('id', $driver->user_id)->first();

                        $driver_user->active = false;
                        $driver_user->save();

                        $driver->active = false;
                        $driver->save();
                    }
                    // Suspend driver and send email
                    $owner->status = 'suspended';
                    $owner->approve = false;
                    $owner->active = false;
                    Mail::to($owner->email)->send(new DocumentExpiredNotification($user, $document));
                }
            }
        }
        // Log the processed drivers for today's cron job
        $filteredData = $owners->map(function ($owner) {
            return [
                'id' => $owner->id,
                'user_id' => $owner->user_id,
                'owner' => $owner->owner_name,
                'driver_document' => $owner->ownerDocument->map(function ($document) {
                    return [
                        'id' => $document->id,
                        'expiry_date' => $document->expiry_date,
                        'document_name' => $document->document_name,
                    ];
                }),
            ];
        });

        CronJobModel::create([
            'type' => 'document-expiry',
            'response' => json_encode($filteredData),
            'created_at' => now(),
        ]);
        return response()->json([
            'success' => true,
            'message' => 'Owners with expired or soon-to-expire documents processed successfully.',
            'result' => count($filteredData),
            'data' => $filteredData
        ], 200);
    }

    // suspend car or vehicle whose document expired

    // public function suspend_fleet(Request $request)
    // {
    //     $owners = Owner::where('approve', false)
    //         ->whereHas('ownerDocument', function ($query) {
    //             $query->whereNotNull('expiry_date')->whereDate('expiry_date', '<=', now()->addDay(7));
    //         })
    //         ->with(['ownerDocument' => function ($query) {
    //             $query->whereNotNull('expiry_date')->whereDate('expiry_date', '<=', now()->addDay(7));
    //         }])
    //         ->get();
    //     // If no drivers found, log and return early
    //     if ($owners->isEmpty()) {
    //         // \Log::info('No drivers found with expiring or expired documents for today\'s cron job.');
    //         CronJobModel::create([
    //             'type' => 'document-expiry',
    //             'response' => 'No owners found.',
    //             'created_at' => now(),
    //         ]);
    //         return response()->json([
    //             'success' => true,
    //             'message' => 'No owners found with expiring or expired documents for today\'s cron job.',
    //         ], 200);
    //         // return; // Exit the function as there's nothing to process
    //     }
        
    //     foreach ($owners as $owner) {
    //         $documents = $owner->ownerDocument;
    //         $user = User::where('id', $owner->user_id)->first();
    //         foreach ($documents as $document) {
                
    //             $needed_document = OwnerNeededDocument::where('id', $document->document_id)->first();
    //             $document->name = $needed_document->name;

    //             $expiryDate = Carbon::parse($document->expiry_date);
    //             $expiry_date = Carbon::parse($document->expiry_date)->format('F d, Y');
    //             // Check if expiry date is tomorrow
    //             if ($expiryDate->isSameDay(now()->addDay(7))) {
    //                 // Send warning email
    //                 Mail::to($owner->email)->send(new DocumentExpiryWarning($user, $document));
    //             }
    //             // Check if expiry date is past (document expired)
    //             if ($expiryDate->isSameDay(now()->subDay())) {

    //                 $drivers = Driver::where('active', true)->where('owner_id', $owner->owner_id)->get();
    
    //                 foreach ($drivers as $driver) {
    //                     $driver_user = User::where('id', $driver->user_id)->first();

    //                     $driver_user->active = false;
    //                     $driver_user->save();

    //                     $driver->active = false;
    //                     $driver->save();
    //                 }
    //                 // Suspend driver and send email
    //                 $owner->status = 'suspended';
    //                 $owner->approve = false;
    //                 $owner->active = false;
    //                 Mail::to($owner->email)->send(new DocumentExpiredNotification($user, $document));
    //             }
    //         }
    //     }
    //     // Log the processed drivers for today's cron job
    //     $filteredOwners = $owners->map(function ($owner) {
    //         return [
    //             'id' => $owner->id,
    //             'user_id' => $owner->user_id,
    //             'owner' => $owner->owner_name,
    //             'driver_document' => $owner->ownerDocument->map(function ($document) {
    //                 return [
    //                     'id' => $document->id,
    //                     'expiry_date' => $document->expiry_date,
    //                     'document_name' => $document->document_name,
    //                 ];
    //             }),
    //         ];
    //     });

    //     CronJobModel::create([
    //         'type' => 'document-expiry',
    //         'response' => json_encode($filteredOwners),
    //         'created_at' => now(),
    //     ]);
    //     return response()->json([
    //         'success' => true,
    //         'message' => 'Owners with expired or soon-to-expire documents processed successfully.',
    //         'result' => $filteredOwners->count(),
    //         'data' => $filteredOwners
    //     ], 200);
    // }

    public function driver_withdrawal_requests(Request $request)
    {        
        $history = WalletWithdrawalRequest::whereHas('driverDetail.user', function ($query) {
            $query->companyKey();
        })->where('status', 0)->get();
    
        foreach ($history as $item) {
            $item->status = 1;
            $item->save();
        }
        $filteredData = $history->map(function ($value) {
            return [
                'withdrawal_request_id' => $value->id,
                'user_id' => $value->driverDetail->user_id,
                'driver' => $value->driverDetail->name,
                'requested_amount' => $value->requested_amount,
                'status' => $value->status,
                'message' => 'declined',
            ];
        })->toArray();
        $drivers = Driver::where('approve', true)
                         ->where('active', true)
                        //  ->where('owner_id', null)
                         ->get();
        foreach ($drivers as $value) {
            $wallet_balance = $value->driverWallet->amount_balance;
            $currency_code = $value->countryDetail->currency_code;
            // print('<pre>');
            // print_r($wallet_balance);
            if ($wallet_balance > 0) {
                $withdrawal_request = WalletWithdrawalRequest::create([
                    'user_id' => $value->user_id,
                    'driver_id' => $value->id,
                    'owner_id' => $value->owner_id,
                    'requested_amount' => $wallet_balance,
                    'requested_currency' => $currency_code,
                    'status' => 0,
                ]);
                $filteredData[] = [
                    'withdrawal_request_id' => $withdrawal_request->id,
                    'user_id' => $withdrawal_request->user_id,
                    'driver' => $value->name,
                    'requested_amount' => $withdrawal_request->requested_amount,
                    'status' => $withdrawal_request->status,
                    'message' => 'requested',
                ];
            }
        }
        // die();
        CronJobModel::create([
            'type' => 'driver-withdrawal-requests',
            'response' => json_encode($filteredData),
            'created_at' => now(),
        ]);
        return response()->json([
            'success' => true,
            'message' => 'Withdrawal requests processed successfully.',
            'result' => count($filteredData),
            'data' => $filteredData
        ], 200);
    }
}