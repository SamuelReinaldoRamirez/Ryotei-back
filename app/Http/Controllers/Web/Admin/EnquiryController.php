<?php

namespace App\Http\Controllers\Web\Admin;

use App\Base\Filters\Master\CommonMasterFilter;
use App\Base\Libraries\QueryFilter\QueryFilterContract;
use App\Http\Controllers\Controller;
use App\Http\Controllers\Web\BaseController;
use App\Models\Enquiry;
use Illuminate\Http\Request;

class EnquiryController extends BaseController
{
    protected $enquiry;
    /**
     * FaqController constructor.
     *
     * @param \App\Models\Enquiry $enquiry
     */
    public function __construct(Enquiry $enquiry)
    {
        $this->enquiry = $enquiry;
    }

    public function index()
    {
        $page = trans('pages_names.enquiries');
        $main_menu = 'enquiries';
        $sub_menu = '';
        return view('admin.enquiries.index', compact('page', 'main_menu', 'sub_menu'));
    }

    public function fetch(QueryFilterContract $queryFilter)
    {
        $query = $this->enquiry->orderBy('created_at', 'desc'); // ✅ Correct method
        $results = $queryFilter->builder($query)->paginate();
        return view('admin.enquiries._enquiry', compact('results'));
    }
}