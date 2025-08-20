<?php

namespace App\Http\Controllers\Api\V1\Common;

use App\Models\Admin\ServiceLocation;
use App\Http\Controllers\ApiController;
use App\Transformers\ServiceLocationTransformer;
use Illuminate\Http\Request;
use App\Models\Admin\DriverDocument;

/**
 * @group ServiceLocations
 *
 * Get ServiceLocatons
 */
class ServiceLocationController extends ApiController
{
    /**
     * Get all the ServiceLocatons.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function index()
    {
        $servicelocationsQuery  = ServiceLocation::active()->companyKey();

        $serviceLocations = filter($servicelocationsQuery, new ServiceLocationTransformer)->get();

        return $this->respondOk($serviceLocations);
    }

    public function driverOrderForm(Request $request)
    {
        $location = urlencode($request->input('location'));
        // $city = urlencode($request->input('city'));
        $url = url("/api/v1/driver-order-form-page?location={$location}");
        return response()->json([
            'status' => 'success',
            'url' => $url
        ]);
    }
    
    public function driverVehicle(Request $request)
    {
        $driver_id = $request->input('driver_id');
        $driverDoc = DriverDocument::where('driver_id', $driver_id)->where('document_id', 16)->first();
        if ($driverDoc) {
            $url = url("/storage/app/public/{$driverDoc->image}"); ;
        } else {
            $url = Null;
        }
        return response()->json([
            'status' => 'success',
            'url' => $url
        ]);
    }
    
}