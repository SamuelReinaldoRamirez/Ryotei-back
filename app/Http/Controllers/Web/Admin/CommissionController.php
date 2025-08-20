<?php

namespace App\Http\Controllers\Web\Admin;

use App\Base\Filters\Master\CommonMasterFilter;
use App\Base\Libraries\QueryFilter\QueryFilterContract;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\Admin\Commission\CommissionRequest;
use App\Models\Admin\Commission;

class CommissionController extends Controller
{
    protected $commission;

    /**
     * FaqController constructor.
     *
     * @param \App\Models\Admin\Commission $commissions
     */
    public function __construct(Commission $commission)
    {
        $this->commission = $commission;
    }

    public function index()
    {
        $page = trans('pages_names.view_commission');
        
        $main_menu = 'commission';
        $sub_menu  = '';
        
        return view('admin.commission.index', compact('page', 'main_menu', 'sub_menu'));
    }

    public function fetch(QueryFilterContract $queryFilter)
    {
        $app_for = config('app.app_for');

        $query = $this->commission->query();

        $results = $queryFilter->builder($query)->customFilter(new CommonMasterFilter)->paginate();

        return view('admin.commission._commission', compact('results','app_for'));
    }

    public function create()
    {
        $page = trans('pages_names.add_commission');
        $main_menu = 'commission';
        $sub_menu = '';

        return view('admin.commission.create', compact('page', 'main_menu', 'sub_menu'));
    }

    public function store(CommissionRequest $request)
    {
        $created_params = $request->only(['driver_type', 'commission_type','amount']);
        $this->commission->create($created_params);
        $message = trans('success_messages.commission_added_succesfully');
        return redirect('commission')->with('success', $message);
    }

    public function toggleStatus(Commission $commission)
    {
        $status = $commission->isActive() ? false: true;
        $commission->update(['active' => $status]);
        $message = trans('success_messages.cancellation_reason_status_changed_succesfully');
        return redirect('commission')->with('success', $message);
    }

    public function delete(Commission $commission)
    {
        $commission->delete();
        $message = trans('success_messages.cancellation_reason_deleted_succesfully');
        return redirect('commission')->with('success', $message);
    }

    public function getById(Commission $commission)
    {
        $page = trans('pages_names.edit_cancellation_reason');
        $main_menu = 'commission';
        $sub_menu = '';
        $item = $commission;
        $app_for = config('app.app_for');

        return view('admin.commission.update', compact('item', 'page', 'main_menu', 'sub_menu','app_for'));
    }

    public function update(CommissionRequest $request, Commission $commission)
    {
        $updated_params = $request->all();
        $commission->update($updated_params);
        $message = trans('success_messages.cancellation_reason_updated_succesfully');
        return redirect('commission')->with('success', $message);
    }

}
