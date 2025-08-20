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

use App\Mail\CronJob\DocumentExpiryWarning;
use App\Mail\CronJob\DocumentExpiredNotification;
use App\Models\Admin\CronJobModel;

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
        $drivers = Driver::where('approve', true)->where('owner_id', null)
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
                'type' => 'document-expiry',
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
}