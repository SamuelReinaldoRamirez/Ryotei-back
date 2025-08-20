@extends('admin.layouts.app')
@section('title', 'Owners')
@section('content')
<!-- Start Page content -->
<section class="content">
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="box">
                <!-- List of owners here -->
                <div class="card">
                    <div class="card-body">
                        <table class="table table-hover" style="border-collapse: collapse; border-spacing: 0px; width: 100%;">
                            <thead>
                                <tr>
                                    <th> @lang('view_pages.s_no')</th>
                                    <th> @lang('view_pages.company_name')</th>
                                    <th> @lang('view_pages.owner_name')</th>
                                    <th> @lang('view_pages.service_location')</th>
                                    <th> @lang('view_pages.email')</th>
                                    <th> @lang('view_pages.mobile')</th>
                                    <th> @lang('view_pages.status')</th>
                                    <th> @lang('view_pages.document_view')</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if (count($results) < 1)
                                    <td class="no-result text-center" colspan="11">{{ trans('view_pages.no_data_found')}}</td>
                                @else
                                @foreach ($results as $key => $result)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $result->company_name }}</td>
                                    <td>{{ $result->owner_name }}</td>
                                    <td>{{ $result->area->name }}</td>
                                    <td>{{ $result->email }}</td>
                                    <td>{{ $result->mobile }}</td>
                                    <td>
                                        <span class="badge badge-warning font-size-10">{{ $result->status }}</span>
                                    </td>
                                    <td>
                                        <a href="{{url('owners/document/view', $result->id) }}" class="btn btn-social-icon btn-bitbucket">
                                            <i class="fa fa-file-code-o"></i>
                                        </a>
                                    </td>
                                </tr>
                                @endforeach
                                @endif
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- container -->
@endsection