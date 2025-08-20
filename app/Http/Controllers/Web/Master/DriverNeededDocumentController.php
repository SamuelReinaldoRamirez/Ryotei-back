<?php

namespace App\Http\Controllers\Web\Master;

use App\Base\Filters\Master\CommonMasterFilter;
use App\Base\Libraries\QueryFilter\QueryFilterContract;
use App\Http\Controllers\Web\BaseController;
use App\Models\Admin\DriverNeededDocument;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\Country;
use App\Models\Admin\VehicleType;

class DriverNeededDocumentController extends BaseController
{
    
    protected $neededDoc;
    protected $doctypes = ['jpg','png','doc','pdf'];

    /**
     * DriverNeededDocumentController constructor.
     *
     * @param \App\Models\Admin\DriverNeededDocument $neededDoc
     */
    public function __construct(DriverNeededDocument $neededDoc)
    {
        $this->neededDoc = $neededDoc;
    }

    public function index()
    {
        $page = trans('pages_names.view_needed_document');

        $main_menu = 'master';
        $sub_menu = 'needed_document';

        return view('admin.master.needed_doc.index', compact('page', 'main_menu', 'sub_menu'));
    }

    public function fetch(QueryFilterContract $queryFilter)
    {
        $query = $this->neededDoc->where('account_type', 'individual');

        $results = $queryFilter->builder($query)->customFilter(new CommonMasterFilter)->paginate();
        foreach ($results as $key => $result)
        {
            $countryIds = json_decode($result->country, true);
            $vehicleIds = json_decode($result->vehicle_types, true);
            if (is_array($countryIds)) {
                if (in_array("0", $countryIds)) {
                    $result->countries = collect([(object)['id' => 0, 'name' => 'All countries', 'code' => 'All']]);
                } else {
                    $countries = Country::whereIn('id', $countryIds)->get();
                    $result->countries = $countries;
                }
            } else {
                $result->countries = collect();
            }
            if (is_array($vehicleIds)) {
                if (in_array("0", $vehicleIds)) {
                    $result->vehiclesTypes = collect([(object)['id' => 0, 'name' => 'All vehicle types']]);
                } else {
                    $vehiclesTypes = VehicleType::whereIn('id', $vehicleIds)->get();
                    $result->vehiclesTypes = $vehiclesTypes;
                }
            } else {
                $result->vehiclesTypes = collect();
            }
        }
        // return $results;
        return view('admin.master.needed_doc._document', compact('results'));
    }

    public function create()
    {
        $countries = Country::all();
        $types = VehicleType::where('deleted_at', NULL)->get();

        $page = trans('pages_names.add_needed_doc');
        $main_menu = 'master';
        $sub_menu = 'needed_document';
        $format = $this->doctypes;
        return view('admin.master.needed_doc.create', compact('page', 'main_menu', 'sub_menu','format','countries','types'));
    }

    public function store(Request $request)
    {
        $account_type = $request->account_type;

        if(env('APP_FOR')=='demo'){
            $message = 'you cannot perform this action. this is demo version';

            if($account_type == 'individual'){
                return redirect('needed_doc')->with('success', $message);
            } elseif ($account_type == 'fleet_driver') {
                return redirect('fleet_driver_needed_doc')->with('success', $message);
            }

        }
        Validator::make($request->all(), [
            'name' => 'required'
        ])->validate();

        $created_params = $request->only(['name','has_expiry_date','has_identify_number','country','vehicle_types']);

        if (isset($created_params['country']) && is_array($created_params['country'])) {
            $created_params['country'] = json_encode($created_params['country']);
        }

        if (isset($created_params['vehicle_types']) && is_array($created_params['vehicle_types'])) {
            $created_params['vehicle_types'] = json_encode($created_params['vehicle_types']);
        }

        if($request->has_identify_number){
            $created_params['identify_number_locale_key'] = $request->identify_number_locale_key;
        }else{
            $created_params['identify_number_locale_key'] = null;
        }

        $created_params['active'] = 1;

        $created_params['account_type'] = $request->account_type;


        $this->neededDoc->create($created_params);

        if($account_type == 'individual'){
            $message = trans('success_messages.needed_doc_added_succesfully');
            return redirect('needed_doc')->with('success', $message);
        } elseif ($account_type == 'fleet_driver') {
            $message = trans('success_messages.fleet_driver_needed_doc_added_succesfully');
            return redirect('fleet_driver_needed_doc')->with('success', $message);
        }

    }

    public function getById(DriverNeededDocument $neededDoc)
    {
        $page = trans('pages_names.edit_needed_doc');
        $main_menu = 'master';
        $sub_menu = 'needed_document';
        $item = $neededDoc;
        $format = $this->doctypes;

        $countries = Country::all();
        $item->country_ids = json_decode($neededDoc->country, true);

        $types = VehicleType::where('deleted_at', NULL)->get();
        $item->vtype_ids = json_decode($neededDoc->vehicle_types, true);
        return view('admin.master.needed_doc.update', compact('item', 'page', 'main_menu', 'sub_menu','format','countries','types'));
    }

    public function update(Request $request, DriverNeededDocument $neededDoc)
    {
        $account_type = $request->account_type;
        if(env('APP_FOR')=='demo'){
            $message = 'you cannot perform this action. this is demo version';
            if($account_type == 'individual'){
                return redirect('needed_doc')->with('success', $message);
            } elseif ($account_type == 'fleet_driver') {
                return redirect('fleet_driver_needed_doc')->with('success', $message);
            }
        }

        Validator::make($request->all(), [
            'name' => 'required|unique:driver_needed_documents,name,'.$neededDoc->id
        ])->validate();

        $updated_params = $request->only(['name','has_expiry_date','has_identify_number','country','vehicle_types']);
        
        if (isset($updated_params['country']) && is_array($updated_params['country'])) {
            $updated_params['country'] = json_encode($updated_params['country']);
        }

        if (isset($updated_params['vehicle_types']) && is_array($updated_params['vehicle_types'])) {
            $updated_params['vehicle_types'] = json_encode($updated_params['vehicle_types']);
        }
        
        $updated_params['account_type'] = $request->account_type;


        if($request->has_identify_number){
            $updated_params['identify_number_locale_key'] = $request->identify_number_locale_key;
        }else{
            $updated_params['identify_number_locale_key'] = null;
        }

        $neededDoc->update($updated_params);

        if($account_type == 'individual'){
            $message = trans('success_messages.needed_doc_updated_succesfully');
            return redirect('needed_doc')->with('success', $message);
        } elseif ($account_type == 'fleet_driver') {
            $message = trans('success_messages.fleet_driver_needed_doc_updated_succesfully');
            return redirect('fleet_driver_needed_doc')->with('success', $message);
        }
    }

    public function toggleStatus(DriverNeededDocument $neededDoc)
    {
        if(env('APP_FOR')=='demo'){
            $message = 'you cannot perform this action. this is demo version';
            return redirect('needed_doc')->with('success', $message);    
        }
        $status = $neededDoc->isActive() ? false: true;
        $neededDoc->update(['active' => $status]);

        $message = trans('success_messages.needed_doc_status_changed_succesfully');
        return redirect('needed_doc')->with('success', $message);
    }

    public function delete(DriverNeededDocument $neededDoc)
    {
        if(env('APP_FOR')=='demo'){
            $message = 'you cannot perform this action. this is demo version';
            return redirect('needed_doc')->with('success', $message);    
        }
        $neededDoc->delete();
        $message = trans('success_messages.needed_doc_deleted_succesfully');
        return redirect('needed_doc')->with('success', $message);
    }
}
