<?php
  
namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Admin\Driver;
use App\Models\Admin\Owner;
use App\Models\Admin\Fleet;
use App\Models\Admin\OwnerNeededDocument;
use App\Models\Admin\DriverNeededDocument;
use App\Models\Payment\WalletWithdrawalRequest;
use Illuminate\Support\Facades\Mail;
use Carbon\Carbon;

use App\Models\User;
use App\Mail\WelcomeMail;
use App\Mail\CronJob\DocumentExpiryWarning;
use App\Mail\CronJob\DocumentExpiredNotification;
use App\Models\Admin\CronJobModel;
use App\Models\Request\Request as RequestRequest;

use Illuminate\Support\Facades\Log;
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
        // $drivers = Driver::where('approve', true)->where('owner_id', null)
        $drivers = Driver::where('approve', true)
                        ->whereHas('driverDocument', function ($query) {
                            $query->whereNotNull('expiry_date')
                                ->where(function ($q) {
                                    $q->whereDate('expiry_date', '=', now()->addDays(7)) // 7 din baad expiring
                                    ->orWhereDate('expiry_date', '<', now()); // Already expired
                                });
                        })
                        ->with(['driverDocument' => function ($query) {
                            $query->whereNotNull('expiry_date')
                                ->where(function ($q) {
                                    $q->whereDate('expiry_date', '=', now()->addDays(7)) // 7 din baad expiring
                                    ->orWhereDate('expiry_date', '<', now()); // Already expired
                                });
                        }])
                        ->get();
        if ($drivers->isEmpty()) {
            CronJobModel::create([
                'type' => 'driver-document-expiry',
                'response' => 'No drivers found.',
                'created_at' => now(),
            ]);
            return response()->json([
                'success' => true,
                'message' => 'No drivers found with expiring or expired documents.',
            ], 200);
        }

        foreach ($drivers as $driver) {
            $notifable_driver = $driver->user;
            $user = User::find($driver->user_id);
            $expiringDocuments = [];
            $expiredDocuments = [];

            foreach ($driver->driverDocument as $document) {
                $expiryDate = Carbon::parse($document->expiry_date);
                $needed_document = DriverNeededDocument::find($document->document_id);
                $documentName = $needed_document->name;

                $formattedExpiryDate = $expiryDate->format('F d, Y');

                // Collect expiring documents
                if ($expiryDate->isSameDay(now()->addDay(7))) {
                    $expiringDocuments[] = [
                        'name' => $documentName,
                        'expiry_date' => $formattedExpiryDate,
                    ];
                }

                // Collect expired documents
                if ($expiryDate->isSameDay(now()->subDay())) {
                    $expiredDocuments[] = [
                        'name' => $documentName,
                        'expiry_date' => $formattedExpiryDate,
                    ];
                    // Update document status once
                    $document->comment = "Document expired, declined by ryotie system";
                    $document->document_status = 5;
                    $document->save();
                }
            }

            // Send only one email/notification for expiring documents
            if (!empty($expiringDocuments)) {
                Mail::to($driver->email)->send(new DocumentExpiryWarning($user, $expiringDocuments));
                $title = trans('push_notifications.document_expiry_warning_title');
                $body = trans('push_notifications.document_expiry_warning_body');
                sendFCMnotification([
                    'title' => $title,
                    'message' => $body,
                    'push_type' => 'document-expiry-warning',
                ], $notifable_driver);
            }

            // Suspend driver only once if they have expired documents
            if (!empty($expiredDocuments)) {
                $driver->approve = false;
                $driver->active = false;
                $driver->save();
                $user->active = false;
                $user->save();

                Mail::to($driver->email)->send(new DocumentExpiredNotification($user, $expiredDocuments));
                $title = trans('push_notifications.document_expired_notification_title');
                $body = trans('push_notifications.document_expired_notification_body');
                sendFCMnotification([
                    'title' => $title,
                    'message' => $body,
                    'push_type' => 'document-expired-notification',
                ], $notifable_driver);
            }
        }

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
            'type' => 'driver-document-expiry',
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
                            $query->whereNotNull('expiry_date')
                                ->where(function ($q) {
                                    $q->whereDate('expiry_date', '=', now()->addDays(7)) // 7 din baad expiring
                                    ->orWhereDate('expiry_date', '<', now()); // Already expired
                                });
                        })
                        ->with(['ownerDocument' => function ($query) {
                            $query->whereNotNull('expiry_date')
                                ->where(function ($q) {
                                    $q->whereDate('expiry_date', '=', now()->addDays(7)) // 7 din baad expiring
                                    ->orWhereDate('expiry_date', '<', now()); // Already expired
                                });
                        }])
                        ->get();         
        if ($owners->isEmpty()) {
            CronJobModel::create([
                'type' => 'document-expiry',
                'response' => 'No owners found.',
                'created_at' => now(),
            ]);
            return response()->json([
                'success' => true,
                'message' => 'No owners found with expiring or expired documents for today\'s cron job.',
            ], 200);
        }
        
        foreach ($owners as $owner) {
            $user = User::where('id', $owner->user_id)->first();
            $expiringDocuments = [];
            $expiredDocuments = [];

            foreach ($owner->ownerDocument as $document) {
                $needed_document = OwnerNeededDocument::where('id', $document->document_id)->first();
                $documentName = $needed_document->name;
                

                $expiryDate = Carbon::parse($document->expiry_date);

                if ($expiryDate->isSameDay(now()->addDay(7))) {
                    $expiringDocuments[] = [
                        'name' => $documentName,
                        'expiry_date' => $document->expiry_date
                    ];
                }
                if ($expiryDate->isSameDay(now()->subDay())) {
                    $expiredDocuments[] = [
                        'name' => $documentName,
                        'expiry_date' => $document->expiry_date
                    ];
                    $document->comment = "Document expired, declined by Ryotie system";
                    $document->document_status = 5;
                    $document->save();
                }
            }

            // ✅ Send warning email only once per owner
            if (!empty($expiringDocuments)) {
                Mail::to($owner->email)->send(new DocumentExpiryWarning($user, $expiringDocuments));
            }

            // ✅ If any document expired, suspend owner & drivers, then send email
            if (!empty($expiredDocuments)) {
                $owner->status = 'suspended';
                $owner->approve = false;
                $owner->active = false;
                $owner->save();

                $user->active = false;
                $user->save();

                $drivers = Driver::where('active', true)->where('owner_id', $owner->owner_id)->get();

                foreach ($drivers as $driver) {
                    $driver_user = User::where('id', $driver->user_id)->first();
                    $driver_user->active = false;
                    $driver_user->save();

                    $driver->active = false;
                    $driver->save();
                }

                Mail::to($owner->email)->send(new DocumentExpiredNotification($user, $expiredDocuments));
            }
        }

        // ✅ Log the processed owners
        $filteredData = $owners->map(function ($owner) {
            return [
                'id' => $owner->id,
                'user_id' => $owner->user_id,
                'owner' => $owner->owner_name,
                'owner_document' => $owner->ownerDocument->map(function ($document) {
                    return [
                        'id' => $document->id,
                        'expiry_date' => $document->expiry_date,
                        'document_name' => $document->name,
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
    public function suspend_fleet(Request $request)
    {
        $fleets = Fleet::where('approve', true)
                        ->whereHas('fleetDocument', function ($query) {
                            $query->whereNotNull('expiry_date')
                                ->where(function ($q) {
                                    $q->whereDate('expiry_date', '=', now()->addDays(7)) // 7 din baad expiring
                                    ->orWhereDate('expiry_date', '<', now()); // Already expired
                                });
                        })
                        ->with(['fleetDocument' => function ($query) {
                            $query->whereNotNull('expiry_date')
                                ->where(function ($q) {
                                    $q->whereDate('expiry_date', '=', now()->addDays(7)) // 7 din baad expiring
                                    ->orWhereDate('expiry_date', '<', now()); // Already expired
                                });
                        }])
                        ->get(); 

        // If no drivers found, log and return early
        if ($fleets->isEmpty()) {
            // \Log::info('No drivers found with expiring or expired documents for today\'s cron job.');
            CronJobModel::create([
                'type' => 'document-expiry',
                'response' => 'No Fleet found.',
                'created_at' => now(),
            ]);
            return response()->json([
                'success' => true,
                'message' => 'No fleet found with expiring or expired documents for today\'s cron job.',
            ], 200);
            // return; // Exit the function as there's nothing to process
        }

        foreach ($fleets as $fleet) {
            $owner = Owner::where('id', $fleet->owner_id)->first();
            $user = User::where('id', $owner->user_id)->first();
            $expiringDocuments = [];
            $expiredDocuments = [];

            foreach ($fleet->fleetDocument as $document) {
                $needed_document = FleetNeededDocument::where('id', $document->document_id)->first();
                $documentName = $needed_document->name;
                $expiryDate = Carbon::parse($document->expiry_date);
                if ($expiryDate->isSameDay(now()->addDay(7))) {
                    $expiringDocuments[] = [
                        'name' => $documentName,
                        'expiry_date' => $document->expiry_date
                    ];
                }
                if ($expiryDate->isSameDay(now()->subDay())) {
                    $expiredDocuments[] = [
                        'name' => $documentName,
                        'expiry_date' => $document->expiry_date
                    ];
                    $document->comment = "Document expired, declined by Ryotie system";
                    $document->document_status = 5;
                    $document->save();
                }
            }

            // // ✅ Send warning email only once per owner
            if (!empty($expiringDocuments)) {
                Mail::to($owner->email)->send(new DocumentExpiryWarning($user, $expiringDocuments));
            }

            // // ✅ If any document expired, suspend owner & drivers, then send email
            if (!empty($expiredDocuments)) {
                $fleet->reason = 'document expired.';
                $fleet->approve = false;
                $fleet->active = false;
                $fleet->save();

                $drivers = Driver::where('active', true)->where('owner_id', $owner->owner_id)->get();

                foreach ($drivers as $driver) {
                    $driver_user = User::where('id', $driver->user_id)->first();
                    $driver_user->active = false;
                    $driver_user->save();

                    $driver->active = false;
                    $driver->save();
                }
                Mail::to($owner->email)->send(new DocumentExpiredNotification($user, $expiredDocuments));
            }
        }

        // ✅ Log the processed fleets
        $filteredData = $fleets->map(function ($fleet) {
            return [
                'id' => $fleet->id,
                'owner_id' => $fleet->owner_id,
                'driver_id' => $fleet->driver_id,
                'fleet_id' => $fleet->fleet_id,
                'fleet_document' => $fleet->fleetDocument->map(function ($document) {
                    return [
                        'id' => $document->id,
                        'expiry_date' => $document->expiry_date,
                        'document_name' => $document->name,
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
            'message' => 'Fleet with expired or soon-to-expire documents processed successfully.',
            'result' => count($filteredData),
            'data' => $filteredData
        ], 200);
    }

    public function driver_withdrawal_requests(Request $request)
    {        
        // return "aaaaaa";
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
                        //  ->where('active', true)
                        //  ->where('owner_id', null)
                         ->get();
        foreach ($drivers as $value) {
            if ($value->driverWallet) {
                $wallet_balance = $value->driverWallet->amount_balance;
                $currency_code = $value->countryDetail->currency_code;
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

    // This is sending weekly resport for driver of his comlpeted request
    public function driver_weekly_request_report(Request $request)
    {      
        // Get last week's start and end date
        $endDate = now()->toDateString(); // Today's date
        $startDate = now()->subWeek()->toDateString(); // 7 days ago

        $drivers = Driver::where('approve', true)->where('active', true)
                        ->select('id', 'user_id', 'owner_id', 'service_location_id', 'name', 'first_name', 'last_name', 'email')
                        ->get();   

        $filteredData = []; // Initialize the array before the loop

        foreach ($drivers as $driver) {
            if ($driver) {
                $email = $driver->email;
                // $driverRequests = RequestRequest::where('driver_id', $driver->id)->where('is_completed', true)->get();
                $driverRequests = RequestRequest::where('driver_id', $driver->id)
                                                ->where('is_completed', true)
                                                ->whereBetween('created_at', [$startDate, $endDate])
                                                ->get();

                if ($driverRequests->isEmpty()) {
                    continue; // Skip this driver if no completed requests exist
                }

                $list = ''; 
                $requestDetails = [];

                foreach ($driverRequests as $requestItem) {
                    $user = User::find($requestItem->user_id);  

                    $request_number = $requestItem->request_number;
                    $name = $user->name;
                    $pick_address = $requestItem->pick_address;
                    $drop_address = $requestItem->drop_address;
                    $created_at = \Carbon\Carbon::parse($requestItem->created_at)->toDateString(); // Extract only the date
                    $eta_amount = $requestItem->request_eta_amount;
                    $currency_symbol = $requestItem->requested_currency_symbol;


                    $list .= "<tr style='text-align:left'>
                                <td style='padding:10px;border:1px solid #000000;color:#4CAF50;'> {$request_number} </td>
                                <td style='padding:10px;border:1px solid #000000;color:#000000;'> {$name} </td>
                                <td style='padding:10px;border:1px solid #000000;color:#000000;'> {$pick_address} </td>
                                <td style='padding:10px;border:1px solid #000000;color:#000000;'> {$drop_address} </td>
                                <td style='padding:10px;border:1px solid #000000;color:#000000;'> {$created_at} </td>
                                <td style='padding:10px;border:1px solid #000000;color:#000000;'> {$eta_amount} {$currency_symbol}</td>
                            </tr>";

                    // Store details for API response
                    $requestDetails[] = [
                        'request_number' => $request_number,
                        'name' => $name,
                        'pick_address' => $pick_address,
                        'drop_address' => $drop_address,
                        'created_at' => $created_at,
                        'eta_amount' => $eta_amount,
                        'currency_symbol' => $currency_symbol,
                    ];
                }

                // Create email template outside the loop
                $mail_template = "
                    <div style='font-family: Arial, sans-serif; color: #333;'>
                        <p style='font-size: 16px;'>Hello, {$driver->name}</p>
                        <p style='font-size: 16px; font-weight: bold;'>RYOTEI VTC Team</p>
                        <p style='font-size: 16px;'>Congratulations! You have completed " . count($driverRequests) . " requests last week.</p>

                        <p style='font-size: 16px; font-weight: bold;'>Completed Requests: (24-Feb-2025 - 03-March-2025)</p>
                        <table style='width: 100%; border-collapse: collapse; margin-top: 10px;'>
                            <tr style='background-color: #f2f2f2;text-align:left'>
                                <th style='padding:10px;border:1px solid #ddd;background-color:#4CAF50;color:white;'>Request Number</th>
                                <th style='padding:10px;border:1px solid #ddd;background-color:#4CAF50;color:white;'>Customer Name</th>
                                <th style='padding:10px;border:1px solid #ddd;background-color:#4CAF50;color:white;'>Pick Address</th>
                                <th style='padding:10px;border:1px solid #ddd;background-color:#4CAF50;color:white;'>Drop Address</th>
                                <th style='padding:10px;border:1px solid #ddd;background-color:#4CAF50;color:white;'>Trip Date</th>
                                <th style='padding:10px;border:1px solid #ddd;background-color:#4CAF50;color:white;'>Trip Amount</th>
                            </tr>
                            $list
                        </table>
                        <p style='font-size: 16px; margin-top: 20px;'>If you have any questions, feel free to contact us.</p>
                    </div>
                ";

                // Send mail once per driver
                Mail::to($email)->send(new WelcomeMail($mail_template));

                // Store data for logging
                $filteredData[] = [
                    'driver_id' => $driver->id,
                    'email' => $driver->email,
                    'total_requests' => count($driverRequests),
                    'request_details' => $requestDetails, // Store all request details
                ];
            }
        }

        // Log data in cron job only if there is data
        if (!empty($filteredData)) {
            CronJobModel::create([
                'type' => 'driver-withdrawal-requests',
                'response' => json_encode($filteredData),
                'created_at' => now(),
            ]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Withdrawal requests processed successfully.',
            'result' => count($filteredData),
            'data' => $filteredData
        ], 200);
    }
}