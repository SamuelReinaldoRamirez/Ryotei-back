<?php

namespace App\Http\Controllers\Web\Admin;

use App\Base\Filters\Master\CommonMasterFilter;
use App\Base\Libraries\QueryFilter\QueryFilterContract;
use App\Http\Controllers\Controller;
use App\Http\Controllers\Web\BaseController;
use App\Http\Requests\Admin\Faq\CreateFaqRequest;
use App\Models\Admin\Faq;
use App\Models\Admin\ServiceLocation;
use Illuminate\Http\Request;

class FaqController extends BaseController
{
    protected $faq;
    /**
     * FaqController constructor.
     *
     * @param \App\Models\Admin\Faq $faq
     */
    public function __construct(Faq $faq)
    {
        $this->faq = $faq;
    }

    public function index()
    {
        $page = trans('pages_names.view_faq');

        $main_menu = 'faq';
        $sub_menu = '';

        return view('admin.faq.index', compact('page', 'main_menu', 'sub_menu'));
    }

    public function fetch(QueryFilterContract $queryFilter)
    {
        $query = $this->faq->companyKey()->active()->where('user_type', 'user');
        $results = $queryFilter->builder($query)->customFilter(new CommonMasterFilter)->paginate();
        return view('admin.faq._faq', compact('results'));
    }

    public function create()
    {
        $page = trans('pages_names.add_faq');
        $cities = ServiceLocation::companyKey()->whereActive(true)->get();
        $main_menu = 'faq';
        $sub_menu = '';

        return view('admin.faq.create', compact('cities', 'page', 'main_menu', 'sub_menu'));
    }

    public function store(CreateFaqRequest $request)
    {
        $created_params = $request->only(['service_location_id', 'question','answer','user_type']);
        $created_params['active'] = 1;

        $created_params['company_key'] = auth()->user()->company_key;

        $this->faq->create($created_params);

        $message = trans('success_messages.faq_added_succesfully');

        return redirect('faq')->with('success', $message);
    }

    public function getById(Faq $faq)
    {
        $page = trans('pages_names.edit_faq');
        $cities = ServiceLocation::companyKey()->whereActive(true)->get();
        $main_menu = 'faq';
        $sub_menu = '';
        $item = $faq;

        return view('admin.faq.update', compact('cities', 'item', 'page', 'main_menu', 'sub_menu'));
    }

    public function update(CreateFaqRequest $request, Faq $faq)
    {
        $updated_params = $request->all();
        $faq->update($updated_params);
        $message = trans('success_messages.faq_updated_succesfully');
        return redirect('faq')->with('success', $message);
    }

    public function toggleStatus(Faq $faq)
    {
        $status = $faq->isActive() ? false: true;
        $faq->update(['active' => $status]);

        $message = trans('success_messages.faq_status_changed_succesfully');
        return redirect('faq')->with('success', $message);
    }

    public function delete(Faq $faq)
    {
        $faq->delete();

        $message = trans('success_messages.faq_deleted_succesfully');
        return redirect('faq')->with('success', $message);
    }

    // ---------------------------------------------------------------------------------------------------------------------------
    // -----------------------------------------           ALL FAQS   Passenger  -------------------------------------------------
    // ---------------------------------------------------------------------------------------------------------------------------
    public function user_faq()
    {
        $page = trans('pages_names.view_user_faq');
        $main_menu = 'faq';
        $sub_menu = 'user-faq';
        return view('admin.faq.user.user_faq', compact('page', 'main_menu', 'sub_menu'));
    }
    public function user_create()
    {
        $page = trans('pages_names.add_passenger_faq');
        $cities = ServiceLocation::companyKey()->whereActive(true)->get();
        $main_menu = 'faq';
        $sub_menu = 'user-faq';
        return view('admin.faq.user.user_create', compact('cities', 'page', 'main_menu', 'sub_menu'));
    }
    public function user_fetch(QueryFilterContract $queryFilter)
    {
        $query = $this->faq->companyKey()->active()->where('user_type', 'user');
        $results = $queryFilter->builder($query)->customFilter(new CommonMasterFilter)->paginate();
        return view('admin.faq._faq', compact('results'));
    }
    public function user_store(CreateFaqRequest $request)
    {
        $created_params = $request->only(['service_location_id', 'question','answer','user_type']);
        $created_params['active'] = 1;
        $created_params['company_key'] = auth()->user()->company_key;
        $this->faq->create($created_params);
        $message = trans('success_messages.faq_added_succesfully');
        return redirect('user')->with('success', $message);
    }
    public function getUserById(Faq $faq)
    {
        $page = trans('pages_names.edit_faq');
        $cities = ServiceLocation::companyKey()->whereActive(true)->get();
        $main_menu = 'faq';
        $sub_menu = 'user-faq';
        $item = $faq;
        return view('admin.faq.user.update', compact('cities', 'item', 'page', 'main_menu', 'sub_menu'));
    }
    public function update_user(CreateFaqRequest $request, Faq $faq)
    {
        $updated_params = $request->all();
        $faq->update($updated_params);
        $message = trans('success_messages.faq_updated_succesfully');
        return redirect('user')->with('success', $message);
    }
    public function toggleUserFAQStatus(Faq $faq)
    {
        $status = $faq->isActive() ? false: true;
        $faq->update(['active' => $status]);
        $message = trans('success_messages.faq_status_changed_succesfully');
        return redirect('user')->with('success', $message);
    }
    public function delete_user_faq(Faq $faq)
    {
        $faq->delete();
        $message = trans('success_messages.faq_deleted_succesfully');
        return redirect('user')->with('success', $message);
    }

    // ---------------------------------------------------------------------------------------------------------------------------
    // -----------------------------------------           ALL FAQS   Driver     -------------------------------------------------
    // ---------------------------------------------------------------------------------------------------------------------------
    public function driver_faq()
    {
        $page = trans('pages_names.view_driver_faq');
        $main_menu = 'faq';
        $sub_menu = 'driver-faq';
        return view('admin.faq.driver.driver_faq', compact('page', 'main_menu', 'sub_menu'));
    }
    public function driver_create()
    {
        $page = trans('pages_names.add_passenger_faq');
        $cities = ServiceLocation::companyKey()->whereActive(true)->get();
        $main_menu = 'faq';
        $sub_menu = 'driver-faq';
        return view('admin.faq.driver.driver_create', compact('cities', 'page', 'main_menu', 'sub_menu'));
    }
    public function driver_fetch(QueryFilterContract $queryFilter)
    {
        $query = $this->faq->companyKey()->active()->where('user_type', 'driver');
        $results = $queryFilter->builder($query)->customFilter(new CommonMasterFilter)->paginate();
        return view('admin.faq._faq', compact('results'));
    }
    public function driver_store(CreateFaqRequest $request)
    {
        $created_params = $request->only(['service_location_id', 'question','answer','user_type']);
        $created_params['active'] = 1;
        $created_params['company_key'] = auth()->user()->company_key;
        $this->faq->create($created_params);
        $message = trans('success_messages.faq_added_succesfully');
        return redirect('driver')->with('success', $message);
    }
    public function getDriverById(Faq $faq)
    {
        $page = trans('pages_names.edit_faq');
        $cities = ServiceLocation::companyKey()->whereActive(true)->get();
        $main_menu = 'faq';
        $sub_menu = 'driver-faq';
        $item = $faq;
        return view('admin.faq.driver.update', compact('cities', 'item', 'page', 'main_menu', 'sub_menu'));
    }
    public function update_driver(CreateFaqRequest $request, Faq $faq)
    {
        $updated_params = $request->all();
        $faq->update($updated_params);
        $message = trans('success_messages.faq_updated_succesfully');
        return redirect('driver')->with('success', $message);
    }
    public function toggleDriverFAQStatus(Faq $faq)
    {
        $status = $faq->isActive() ? false: true;
        $faq->update(['active' => $status]);
        $message = trans('success_messages.faq_status_changed_succesfully');
        return redirect('driver')->with('success', $message);
    }
    public function delete_driver_faq(Faq $faq)
    {
        $faq->delete();
        $message = trans('success_messages.faq_deleted_succesfully');
        return redirect('driver')->with('success', $message);
    }

    // ---------------------------------------------------------------------------------------------------------------------------
    // -----------------------------------------           ALL FAQS   Driver     -------------------------------------------------
    // ---------------------------------------------------------------------------------------------------------------------------
    public function fleet_faq()
    {
        $page = trans('pages_names.view_fleet_faq');
        $main_menu = 'faq';
        $sub_menu = 'user-faq';
        return view('admin.faq.fleet.fleet_faq', compact('page', 'main_menu', 'sub_menu'));
    }
    public function fleet_create()
    {
        $page = trans('pages_names.add_passenger_faq');
        $cities = ServiceLocation::companyKey()->whereActive(true)->get();
        $main_menu = 'faq';
        $sub_menu = 'user-faq';
        return view('admin.faq.fleet.fleet_create', compact('cities', 'page', 'main_menu', 'sub_menu'));
    }
    public function fleet_fetch(QueryFilterContract $queryFilter)
    {
        $query = $this->faq->companyKey()->active()->where('user_type', 'owner');
        $results = $queryFilter->builder($query)->customFilter(new CommonMasterFilter)->paginate();
        return view('admin.faq._faq', compact('results'));
    }
    public function fleet_store(CreateFaqRequest $request)
    {
        $created_params = $request->only(['service_location_id', 'question','answer','user_type']);
        $created_params['active'] = 1;
        $created_params['company_key'] = auth()->user()->company_key;
        $this->faq->create($created_params);
        $message = trans('success_messages.faq_added_succesfully');
        return redirect('fleet')->with('success', $message);
    }
    public function getFleetById(Faq $faq)
    {
        $page = trans('pages_names.edit_faq');
        $cities = ServiceLocation::companyKey()->whereActive(true)->get();
        $main_menu = 'faq';
        $sub_menu = 'user-faq';
        $item = $faq;
        return view('admin.faq.fleet.update', compact('cities', 'item', 'page', 'main_menu', 'sub_menu'));
    }
    public function update_fleet(CreateFaqRequest $request, Faq $faq)
    {
        $updated_params = $request->all();
        $faq->update($updated_params);
        $message = trans('success_messages.faq_updated_succesfully');
        return redirect('fleet')->with('success', $message);
    }
    public function toggleFleetFAQStatus(Faq $faq)
    {
        $status = $faq->isActive() ? false: true;
        $faq->update(['active' => $status]);
        $message = trans('success_messages.faq_status_changed_succesfully');
        return redirect('fleet')->with('success', $message);
    }
    public function delete_fleet_faq(Faq $faq)
    {
        $faq->delete();
        $message = trans('success_messages.faq_deleted_succesfully');
        return redirect('fleet')->with('success', $message);
    }
}