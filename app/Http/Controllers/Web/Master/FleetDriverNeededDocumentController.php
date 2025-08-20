<?php

namespace App\Http\Controllers\Web\Master;

use App\Base\Filters\Master\CommonMasterFilter;
use App\Base\Libraries\QueryFilter\QueryFilterContract;
use App\Http\Controllers\Web\BaseController;
use App\Models\Admin\DriverNeededDocument;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Transformers\CountryTransformer;
use App\Models\Country;
use App\Models\Admin\VehicleType;

class FleetDriverNeededDocumentController extends BaseController
{
    
    protected $neededDoc;
    protected $doctypes = ['jpg','png','doc','pdf'];

    public function __construct(DriverNeededDocument $neededDoc)
    {
        $this->neededDoc = $neededDoc;
    }

    public function index()
    {
        $page = trans('pages_names.view_needed_document');
        $main_menu = 'master';
        $sub_menu = 'fleet_driver_needed_document';
        return view('admin.master.fleet_driver_needed_doc.index', compact('page', 'main_menu', 'sub_menu'));
    }

    public function fetch(QueryFilterContract $queryFilter)
    {
        $query = $this->neededDoc->where('account_type', 'fleet_driver'); //->active()
        $results = $queryFilter->builder($query)->customFilter(new CommonMasterFilter)->paginate();
        foreach ($results as $result) {
            $countryIds = json_decode($result->country, true);
            if (json_last_error() === JSON_ERROR_NONE && is_array($countryIds)) {
                if (in_array("0", $countryIds)) {
                    $result->countries = collect([(object)[
                        'id' => 0,
                        'name' => 'All countries',
                        'code' => 'All'
                    ]]);
                } else {
                    $result->countries = Country::whereIn('id', $countryIds)->get();
                }
            } else {
                $result->countries = collect();
            }
        }
        return view('admin.master.fleet_driver_needed_doc._document', compact('results'));
    }

    public function create()
    {
        $countries = Country::all();

        $page = trans('pages_names.add_fleet_driver_needed_doc');
        $main_menu = 'master';
        $sub_menu = 'fleet_driver_needed_document';
        $format = $this->doctypes;
        return view('admin.master.fleet_driver_needed_doc.create', compact('page', 'main_menu', 'sub_menu','format','countries'));
    }

    public function getById(DriverNeededDocument $neededDoc)
    {
        $page = trans('pages_names.edit_needed_doc');
        $main_menu = 'master';
        $sub_menu = 'fleet_driver_needed_document';
        $item = $neededDoc;
        $format = $this->doctypes;

        $countries = Country::all();
        $item->country_ids = json_decode($neededDoc->country, true);
        return view('admin.master.fleet_driver_needed_doc.update', compact('item', 'page', 'main_menu', 'sub_menu','format','countries'));
    }

    public function toggleStatus(DriverNeededDocument $neededDoc)
    {
        if(env('APP_FOR')=='demo'){
            $message = 'you cannot perform this action. this is demo version';
            return redirect('fleet_driver_needed_doc')->with('success', $message);    
        }
        $status = $neededDoc->isActive() ? false: true;
        $neededDoc->update(['active' => $status]);

        $message = trans('success_messages.needed_doc_status_changed_succesfully');
        return redirect('fleet_driver_needed_doc')->with('success', $message);
    }

    public function delete(DriverNeededDocument $neededDoc)
    {
        if(env('APP_FOR')=='demo'){
            $message = 'you cannot perform this action. this is demo version';
            return redirect('fleet_driver_needed_doc')->with('success', $message);    
        }
        $neededDoc->delete();
        $message = trans('success_messages.needed_doc_deleted_succesfully');
        return redirect('fleet_driver_needed_doc')->with('success', $message);
    }
}