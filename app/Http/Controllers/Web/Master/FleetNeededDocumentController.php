<?php

namespace App\Http\Controllers\Web\Master;

use App\Base\Filters\Master\CommonMasterFilter;
use App\Base\Libraries\QueryFilter\QueryFilterContract;
use App\Http\Controllers\Web\BaseController;
use App\Models\Admin\FleetNeededDocument;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Transformers\CountryTransformer;
use App\Models\Country;

class FleetNeededDocumentController extends BaseController
{
    
    protected $neededDoc;
    protected $doctypes = ['jpg','png','doc','pdf'];

    /**
     * FleetNeededDocumentController constructor.
     *
     * @param \App\Models\Admin\FleetNeededDocument $neededDoc
     */
    public function __construct(FleetNeededDocument $neededDoc)
    {
        $this->neededDoc = $neededDoc;
    }

    public function index()
    {
        $page = trans('pages_names.view_needed_document');
        $main_menu = 'master';
        $sub_menu = 'fleet_needed_document';
        return view('admin.master.fleet_needed_doc.index', compact('page', 'main_menu', 'sub_menu'));
    }

    public function fetch(QueryFilterContract $queryFilter)
    {
        $query = $this->neededDoc->query();//->active()
        $results = $queryFilter->builder($query)->customFilter(new CommonMasterFilter)->paginate();
        foreach ($results as $key => $result) {
            $countryIds = json_decode($result->country, true);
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
        }
        return view('admin.master.fleet_needed_doc._document', compact('results'));
    }

    public function create()
    {
        $countries = Country::all();
        $page = trans('pages_names.add_fleet_needed_doc');
        $main_menu = 'master';
        $sub_menu = 'fleet_needed_document';
        $format = $this->doctypes;
        return view('admin.master.fleet_needed_doc.create', compact('page', 'main_menu', 'sub_menu','format','countries'));
    }

    public function store(Request $request)
    {
        Validator::make($request->all(), [
            'name' => 'required|unique:fleet_needed_documents,name'
        ])->validate();
        
        $created_params = $request->only(['name', 'has_expiry_date', 'has_identify_number', 'country']);

        if (isset($created_params['country']) && is_array($created_params['country'])) {
            $created_params['country'] = json_encode($created_params['country']);
        }
        if($request->has_identify_number){
            $created_params['identify_number_locale_key'] = $request->identify_number_locale_key;
        } else {
            $created_params['identify_number_locale_key'] = null;
        }

        $created_params['active'] = 1;

        $this->neededDoc->create($created_params);

        $message = trans('success_messages.fleet_needed_doc_added_succesfully');

        return redirect('fleet_needed_doc')->with('success', $message);
    }

    public function getById(FleetNeededDocument $neededDoc)
    {
        $page = trans('pages_names.edit_needed_doc');

        $main_menu = 'master';
        $sub_menu = 'fleet_needed_document';
        $item = $neededDoc;
        $format = $this->doctypes;
        $countries = Country::all();
        $item->country_ids = json_decode($neededDoc->country, true); // Decode JSON to array
        return view('admin.master.fleet_needed_doc.update', compact('item', 'page', 'main_menu', 'sub_menu','format','countries'));
    }

    public function update(Request $request, FleetNeededDocument $neededDoc)
    {
        Validator::make($request->all(), [
            'name' => 'required|unique:fleet_needed_documents,name,'.$neededDoc->id
        ])->validate();

        $updated_params = $request->only(['name', 'has_expiry_date', 'has_identify_number', 'country']);

        if (isset($updated_params['country']) && is_array($updated_params['country'])) {
            $updated_params['country'] = json_encode($updated_params['country']);
        }

        if($request->has_identify_number){
            $updated_params['identify_number_locale_key'] = $request->identify_number_locale_key;
        }else{
            $updated_params['identify_number_locale_key'] = null;
        }

        $neededDoc->update($updated_params);

        $message = trans('success_messages.fleet_needed_doc_updated_succesfully');

        return redirect('fleet_needed_doc')->with('success', $message);
    }

    public function toggleStatus(FleetNeededDocument $neededDoc)
    {
        $status = $neededDoc->isActive() ? false: true;
        $neededDoc->update(['active' => $status]);

        $message = trans('success_messages.fleet_needed_doc_status_changed_succesfully');
        return redirect('fleet_needed_doc')->with('success', $message);
    }

    public function delete(FleetNeededDocument $neededDoc)
    {
        $neededDoc->delete();

        $message = trans('success_messages.fleet_needed_doc_deleted_succesfully');
        return redirect('fleet_needed_doc')->with('success', $message);
    }
}
