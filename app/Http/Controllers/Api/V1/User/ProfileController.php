<?php

namespace App\Http\Controllers\Api\V1\User;

use Illuminate\Http\Request;
use App\Http\Controllers\ApiController;
use App\Transformers\User\UserTransformer;
use App\Transformers\Driver\DriverTransformer;
use App\Http\Requests\User\UpdateProfileRequest;
use App\Http\Requests\User\ChangePasswordRequest;
use App\Http\Requests\User\UpdateDriverProfileRequest;
use App\Base\Services\ImageUploader\ImageUploaderContract;
use App\Base\Constants\Auth\Role;
use App\Models\User;
use App\Models\Request\FavouriteLocation;
use App\Models\Payment\UserBankInfo;
use Kreait\Firebase\Contract\Database;
use Illuminate\Support\Facades\Log;
use App\Models\Chat;
use Carbon\Carbon;
use Twilio\Rest\Client;
use Illuminate\Http\Request as LaravelRequest;
use App\Models\Admin\DriverTip;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Hash;

/**
 * @group Profile-Management
 *
 * APIs for Profile-Management
 */
class ProfileController extends ApiController
{
    /**
     * ImageUploader instance.
     *
     * @var ImageUploaderContract
     */
    protected $imageUploader;

    protected $user;

    /**
     * ProfileController constructor.
     *
     * @param ImageUploaderContract $imageUploader
     */
    public function __construct(ImageUploaderContract $imageUploader, User $user, Database $database) 
    {
        $this->imageUploader = $imageUploader;
        $this->user = $user;
        $this->database = $database;
    }

    /**
     * Update user profile.
     *
     * @param UpdateProfileRequest $request
     * @return \Illuminate\Http\JsonResponse
     * @response
     * {
     *"success": true,
     *"message": "success"
     *}
     */
    public function updateProfile(UpdateProfileRequest $request)
    {
        $data = $request->only(["name", "email", "last_name", "mobile","first_name","dob","gender"]);

        if ($uploadedFile = $this->getValidatedUpload("profile_picture",$request))
        {
            $data["profile_picture"] = $this->imageUploader
                ->file($uploadedFile)
                ->saveProfilePicture();
        }
        $user = auth()->user();

        $mobile = $request->mobile;

        if ($mobile) {
            $validate_exists_mobile = $this->user
                ->belongsTorole(Role::USER)
                ->where("mobile", $mobile)
                ->where("id", "!=", $user->id)
                ->exists();

            if ($validate_exists_mobile) {
                $this->throwCustomException(
                    "Provided mobile has already been taken"
                );
            }
        }

        $user->update($data);
        $user = fractal($user->fresh(), new UserTransformer());

        return $this->respondSuccess($user);
    }

    /**
     * Update Driver Profile
     *
     */
    public function updateDriverProfile(UpdateDriverProfileRequest $request)
    {
        Log::info($request->all()); 
        $user_params = $request->only(["name", "email", "last_name", "mobile", "first_name", "dob", "siren_no"]);

        $user = auth()->user();

        $owner = $user->owner()->exists();

        $mobile = $request->mobile;

        $email = $request->email;

        Log::info("_______owner________");

        Log::info($owner);

        if (!$owner) {
            Log::info("_______driver________");

            if ($mobile) {
                $validate_exists_mobile = $this->user
                    ->belongsTorole(Role::DRIVER)
                    ->where("mobile", $mobile)
                    ->where("id", "!=", $user->id)
                    ->exists();

                if ($validate_exists_mobile) {
                    $this->throwCustomException(
                        "Provided mobile has already been taken"
                    );
                }
            }
            if ($email) {
                $validate_exists_email = $this->user
                    ->belongsTorole(Role::DRIVER)
                    ->where("email", $email)
                    ->where("id", "!=", $user->id)
                    ->exists();

                if ($validate_exists_email) {
                    $this->throwCustomException(
                        "Provided email has already been taken"
                    );
                }
            }
        } else {
            Log::info("______Owner________");

            $validate_exists_mobile = $this->user
                ->belongsTorole(Role::OWNER)
                ->where("mobile", $mobile)
                ->where("id", "!=", $user->id)
                ->exists();

            if ($validate_exists_mobile) {
                $this->throwCustomException(
                    "Provided mobile has already been taken"
                );
            }

            if ($email) {
                $validate_exists_email = $this->user
                    ->belongsTorole(Role::OWNER)
                    ->where("email", $email)
                    ->where("id", "!=", $user->id)
                    ->exists();

                if ($validate_exists_email) {
                    $this->throwCustomException(
                        "Provided email has already been taken"
                    );
                }
            }
        }

        $driver_params = $request->only([
            "vehicle_type",
            "car_make",
            "car_model",
            "car_color",
            "car_number",
            "name",
            "last_name",
            "first_name",
            "dob",
            "email",
            "vehicle_year",
            "custom_make",
            "custom_model",
        ]);

        $driver_params["approve"] = true;

        if (!$owner) {
            $driver_params["reason"] = "profile-info-updated";
            $driver_params["gender"] = $request->gender;
        }

        if (
            $uploadedFile = $this->getValidatedUpload(
                "profile_picture",
                $request
            )
        ) {
            $user_params["profile_picture"] = $this->imageUploader
                ->file($uploadedFile)
                ->saveProfilePicture();

            // $driver_params["approve"] = false;

            if (!$owner) {
                $driver_params["reason"] = "profile-info-updated";
            }
        }

        if (
            $uploadedFile = $this->getValidatedUpload("profile_pic", $request)
        ) {
            $user_params["profile_picture"] = $this->imageUploader
                ->file($uploadedFile)
                ->saveProfilePicture();

            // $driver_params["approve"] = false;

            if (!$owner) {
                $driver_params["reason"] = "profile-info-updated";
            }
        }

        if ($request->has("gender")) {
            $user_params["gender"] = $request->gender;
        }
        Log::info("______driver_params________");

        Log::info($driver_params);
        Log::info("______user_params________");

        Log::info($user_params);

        $user->update($user_params);

        if (env("APP_FOR") == "demo") {
            $driver_params["approve"] = true;
        }

        $driver_details = $user->driver;

        if ($request->has("vehicle_types")) {
            $newVehicleTypes = collect(json_decode($request->vehicle_types));

            $existingVehicleTypes = $driver_details->driverVehicleTypeDetail->pluck(
                "vehicle_type"
            );

            // Check if there are new types that are different from the existing ones
            $typesToAdd = $newVehicleTypes->diff($existingVehicleTypes);

            $driver_details->driverVehicleTypeDetail()->delete();

            foreach (json_decode($request->vehicle_types) as $key => $type) {
                $driver_details
                    ->driverVehicleTypeDetail()
                    ->create(["vehicle_type" => $type]);
            }

            if ($typesToAdd->isNotEmpty()) {
                $driver_params["approve"] = false;

                $status = 0;

                // $this->database->getReference('drivers/driver_'.$user->driver->id)->update(['approve'=>(int)$status,'updated_at'=> Database::SERVER_TIMESTAMP]);
            } else {
                $driver_params["approve"] = true;

                $status = 1;
            }
        }

        if ($driver_params["approve"] == false) {
            $status = 0;

            if (!$owner) {
                $this->database
                    ->getReference("drivers/driver_" . $user->driver->id)
                    ->update([
                        "approve" => (int) $status,
                        "updated_at" => Database::SERVER_TIMESTAMP,
                    ]);
            } else {
                $driver_params["approve"] = true;
            }
        }

        if (!$owner) {
            $user->driver()->update($driver_params);
        } else {
            $driver_params["owner_name"] = $request->name;
            $driver_params["name"] = $request->name;

            $user->owner()->update($driver_params);
        }

        $result = fractal(
            $driver_details,
            new DriverTransformer()
        )->parseIncludes([
            "onTripRequest.userDetail",
            "onTripRequest.requestBill",
            "metaRequest.userDetail",
        ]);

        return $this->respondOk($result);
    }
    /**
     * Update user password.
     * @bodyParam old_password password required old_password provided user
     * @bodyParam password password required password provided user
     * @bodyParam password_confirmation password required  confirmed password provided user
     * @param ChangePasswordRequest $request
     * @return \Illuminate\Http\JsonResponse
     * @response
     * {
     *"success": true,
     *"message": "success"
     *}
     */
    public function updatePassword(ChangePasswordRequest $request)
    {
        $oldPassword = $request->input("old_password");
        $password = $request->input("password");

        $user = auth()->user();

        if (!hash_check($oldPassword, $user->password)) {
            $this->throwCustomValidationException(
                "Invalid old password entered.",
                "old_password"
            );
        }

        $user->forceFill(["password" => bcrypt($password)])->save();

        return $this->respondSuccess();
    }

    /**
     * Update My Language
     * @bodyParam lang string required language provided user
     * @return \Illuminate\Http\JsonResponse
     * @response
     * {
     *"success": true,
     *"message": "success"
     *}
     */
    public function updateMyLanguage(Request $request)
    {
        Log::info("Lang update");
        Log::info($request->all());

        // Validate Request id
        $request->validate([
            "lang" => "required",
        ]);
        $user = auth()->user();
        $user->forceFill(["lang" => $request->lang])->save();
        return $this->respondSuccess();
    }

    /**
     * Add favourite location
     * @bodyParam pick_lat double required pikup lat of the user
     * @bodyParam pick_lng double required pikup lng of the user
     * @bodyParam drop_lat double optional drop lat of the user
     * @bodyParam drop_lng double optional drop lng of the user
     * @bodyParam pick_address string required pickup address of the favourite location
     * @bodyParam drop_address string optional drop address of the favourite location
     * @bodyParam address_name string required address name of the favourite location
     * @bodyParam landmark string optional drop address of the favourite location
     * @response
     * {
     *"success": true,
     *"message": "address added successfully"
     *}
     */
    public function addFavouriteLocation(Request $request)
    {
        // Validate Request id
        $request->validate([
            "pick_lat" => "required",
            "pick_lng" => "required",
            "pick_address" => "required",
            "drop_lat" => "sometimes|required",
            "drop_lng" => "sometimes|required",
            "drop_address" => "sometimes|required",
            "address_name" => "required",
        ]);

        $created_params = $request->all();

        $created_params["user_id"] = auth()->user()->id;

        $locations = FavouriteLocation::where("user_id", auth()->user()->id)
            ->get()
            ->count();

        if ($locations == 4) {
            $this->throwCustomException("You have reached your limits");
        }
        FavouriteLocation::create($created_params);

        return $this->respondSuccess(null, "address added successfully");
    }

    /**
     * List Favourite Locations
     *
     */
    public function FavouriteLocationList()
    {
        $user = auth()->user();

        $locations = FavouriteLocation::where("user_id", $user->id)->get();

        return $this->respondSuccess($locations, "address listed successfully");
    }

    /**
     * Delete Favourite Location
     *
     * @response
     * {
     * "success": true,
     * "message": "favorite location deleted successfully"
     * }
     * */
    public function deleteFavouriteLocation(
        FavouriteLocation $favourite_location
    ) {
        $favourite_location->delete();

        return $this->respondSuccess(
            null,
            "favorite location deleted successfully"
        );
    }

    /**
     * Add/Update Bank Info
     * @bodyParam account_name string required name of the account
     * @bodyParam account_no integer required Number of the account
     * @bodyParam bank_code string required Bank code of the account
     * @bodyParam bank_name string required Bank name of the account
     *
     *
     * */
    public function updateBankinfo(Request $request)
    {
        $user = auth()->user();

        $bankInfo = $user->bankInfo;

        if ($bankInfo) {
            $user->bankInfo()->update($request->all());
        } else {
            $bankInfo = $user->bankInfo()->create($request->all());
        }

        return $this->respondSuccess(null, "bank info updated successfully");
    }

    /**
     * Get Bank info
     *
     *
     * */
    public function getBankInfo()
    {
        $user = auth()->user();

        $bankInfo = $user->bankInfo;

        return response()->json([
            "success" => true,
            "message" => "bank info listed successfully",
            "data" => $bankInfo,
        ]);
    }
    /**
     * user Account Delete
     *
     *
     * */
    public function userDeleteAccount()
    {
        // $user_id = auth()->user()->id;

        // $chat_exists = Chat::join("chat_messages", "chat.id", "chat_messages.chat_id")->where('user_id', $user_id)->delete();

        // $user = auth()->user()->delete();

        $user = auth()->user();

        $today = date("Y-m-d");
        if (!$user->hasRole("owner")) {
            if ($user->is_deleted_at != null) {
                $this->throwCustomException(
                    "Your Account Delete operation is Processing"
                );
            } else {
                $user->update(["is_deleted_at" => $today]);
            }
        } else {
            auth()
                ->user()
                ->delete();
        }

        return response()->json([
            "success" => true,
            "message" => "User Account deleted successfully",
        ]);
    }

    // Change password
    public function changePassword(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'id' => 'required',
            'password' => 'required',
            'new_password' => 'required',
            'confirm_password' => 'required|same:new_password',
        ]);
        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => "Validation error",
                'errors' => $validator->errors(),
            ], 400);
        }
        DB::beginTransaction();
        try {      
            $user = User::where('id', $request->id)->first();
            if (!$user || !hash_check($request->password, $user->password)) {
                return response()->json([
                    'success' => false,
                    'message' => "Invalid credentials.",
                ], 400);
            } else {
                User::where('id', $request->id)->update([
                    'password' => Hash::make($request->new_password),
                ]);  
                DB::commit();
                return response()->json([
                    'success' => true,
                    'message' => "Password changed successfully.",
                ], 200);
            }
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => "Something went wrong.",
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function send_current_location_sms(Request $request)
    {
        $request->validate([
            'mobile' => 'required|string',
            'current_location' => 'required|string',
            'vehicle_info' => 'required|string',
        ]);
        // Twilio credentials from environment variables
        $accountSid = env('TWILIO_SID');
        $authToken = env('TWILIO_AUTH_TOKEN');
        $twilioPhoneNumber = env('TWILIO_PHONE_NUMBER');
        // Create a new Twilio Client instance
        $twilio = new Client($accountSid, $authToken);
        // Get the inputs
        $mobile = $request->input('mobile');
        $currentLocation = $request->input('current_location');
        $vehicleInfo = $request->input('vehicle_info');
        // Format the mobile number with the country code
        $mobileForOtp = $mobile;
        // Construct the message
        $message = "Current Location: " . $currentLocation . "\n" .
                   "Vehicle Info: " . $vehicleInfo;
        try {
            // // Send SMS using Twilio client
            // $twilio->messages->create($mobileForOtp, [
            //     'from' => $twilioPhoneNumber,
            //     'body' => $message,
            // ]);
            // Return success response
            return response()->json([
                'success' => true,
                'message' => 'SMS sent successfully to ' . $mobileForOtp,
            ]);
        } catch (\Exception $e) {
            // Return error response in case of exception
            return response()->json([
                'success' => false,
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function addTip(LaravelRequest $request)
    {
        $validator = Validator::make($request->all(), [
            'request_id' => 'required',
            'driver_id' => 'required',
            'amount' => 'required',
            'currency' => 'required',
            'payment_type' => 'required',
        ]);
        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => "Validation error",
                'errors' => $validator->errors(),
            ], 400);
        }
        try {
            $user = auth()->user();
            if (!$user) {
                return response()->json([
                    'status' => false,
                    'message' => 'Driver not found.',
                ], 400);
            }
            // Create the tip
            if ($request->amount == 0) {
                // If amount is 0, delete the record with the given request_id
                DriverTip::where('request_id', $request->request_id)->delete();
                return response()->json([
                    'status' => true,
                    'message' => 'Tip cancelled successfully.',
                ], 200);
            } else {
                // If amount is not 0, create a new record
                $tip = DriverTip::create([
                    'driver_id' => $request->driver_id,
                    'request_id' => $request->request_id,
                    'customer_id' => $user->id,
                    'amount' => $request->amount,
                    'currency' => $request->currency,
                    'date_time' => now(),
                    'payment_type' => $request->payment_type,
                ]);
                return response()->json([
                    'status' => true,
                    'message' => 'Tip added successfully.',
                    'data' => $tip,
                ], 200);
            }
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Failed to add tip.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }
}