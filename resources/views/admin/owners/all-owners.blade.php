@extends('admin.layouts.app')
@section('title', 'Owners')
@section('content')
<link href="{!! asset_url('taxi/assets/vendor/sweetalert/sweetalert.css') !!}" rel="stylesheet" type="text/css">
<!-- Start Page content -->
<section class="content">
    <div id="my-pre-loader" style="display: none;">
        <div class="my-loader-spinner"></div>
    </div>
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="box">
                    <!-- <div class="box-header with-border">
                        <div class="row text-right">
                            <div class="col-8 col-md-3">
                                <div class="form-group">
                                    <div class="controls">
                                    <input type="text" id="search_keyword" name="search" class="form-control"
                                        placeholder="@lang('view_pages.enter_keyword')">
                                    </div>
                                </div>
                            </div>
                            <div class="col-2 col-md-1 text-left">
                                <button id="search" class="btn btn-success btn-outline btn-sm py-2" type="submit">
                                @lang('view_pages.search')
                                </button>
                            </div>
                            @if(auth()->user()->can('add-owner'))         
                            <div class="col-12 text-right">
                                <a href="#" class="btn btn-primary btn-sm">
                                    <i class="mdi mdi-plus-circle mr-2"></i>@lang('view_pages.add')
                                </a>
                                <a class="btn btn-danger">Export</a>
                            </div>
                            @endif
                        </div>
                    </div> -->
                    <!-- List of owners here -->
                    <!-- <div class="row p-0 m-0"> -->
                        <!-- <div class="col-12"> -->
                            <div class="card">
                                <div class="card-body">
                                    <!-- <div class="col-sm-12 p-0"> -->
                                        <table class="table table-hover" style="border-collapse: collapse; border-spacing: 0px; width: 100%;" id="DataTables_Table_0" role="grid" aria-describedby="DataTables_Table_0_info">
                                            <thead>
                                                <tr>
                                                    <th> @lang('view_pages.s_no')</th>
                                                    <th> @lang('view_pages.company_name')</th>
                                                    <th> @lang('view_pages.owner_name')</th>
                                                    <th> @lang('view_pages.service_location')</th>
                                                    <th> @lang('view_pages.email')</th>
                                                    <th> @lang('view_pages.mobile')</th>
                                                    @if (auth()->user()->can('view-owner-document'))
                                                    <th> @lang('view_pages.document_view')</th>
                                                    @endif
                                                    <th> @lang('view_pages.approve_status')</th>
                                                    {{-- @if (auth()->user()->can('add-owner')) --}}
                                                    <th> @lang('view_pages.action')</th>
                                                    {{-- @endif --}}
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
                                                    <td class="manage-driver text-center">
                                                        <a href="{{url('owners/document/view', $result->id) }}" class="btn btn-social-icon btn-bitbucket"><i class="fa fa-file-code-o"></i>
                                                        </a>
                                                    </td>
                                                    <td>
                                                        @if ($result->approve == '1')
                                                        <span class="badge badge-success font-size-10">{{trans('view_pages.approved')}}</span>
                                                        @else
                                                        <span class="badge badge-danger font-size-10">{{trans('view_pages.blocked')}}</span>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        <button type="button" class="btn btn-info btn-sm dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">@lang('view_pages.action')</button>
                                                        <div class="dropdown-menu">
                                                            {{-- @if(auth()->user()->can('edit-owner'))         
                                                                <a class="dropdown-item" href="{{url('owners',$result->id)}}">
                                                                <i class="fa fa-pencil"></i>@lang('view_pages.edit')</a>
                                                            @endif --}}
                                                            @if(auth()->user()->can('toggle-owner-status'))         
                                                            @if($result->approve=='1')
                                                                <a class="dropdown-item" href="{{url('owners/toggle_approve',$result->id)}}">
                                                                <i class="fa fa-dot-circle-o"></i>@lang('view_pages.blocked')</a>
                                                            @else
                                                                <a class="dropdown-item" href="{{url('owners/toggle_approve',$result->id)}}">
                                                                <i class="fa fa-dot-circle-o"></i>@lang('view_pages.approve')</a>
                                                            @endif
                                                            @endif
                                                            @if(auth()->user()->can('owner-payment-history'))         
                                                                <a class="dropdown-item" href="{{url('owners/payment-history',$result->id)}}">
                                                                <i class="fa fa-dot-circle-o"></i>@lang('view_pages.owner_payment_history')</a>
                                                            @endif
                                                            @if(auth()->user()->can('delete-owner'))         
                                                                <a href="#" class="dropdown-item sweet-delete" data-url="{{url('owners/delete',$result->id)}}">
                                                                <i class="fa fa-trash-o"></i>@lang('view_pages.delete')</a>
                                                            @endif
                                                        </div>
                                                    </td>
                                                </tr>
                                                @endforeach
                                                @endif
                                            </tbody>
                                        </table>
                                    <!-- </div> -->
                                </div>
                            </div>
                        <!-- </div> -->
                    <!-- </div> -->
                </div>
            </div>
        </div>
    </div>
</section>
<!-- container -->
<script src="{{asset_url('assets/vendor_components/jquery/dist/jquery.js')}}"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-toast-plugin/1.3.2/jquery.toast.min.js"></script>
<script>
    jQuery(document).ready(function($) {
        $(document).on('click', '.sweet-delete', function(e) {
            e.preventDefault();
            let url = $(this).attr('data-url');
            swal({
                title: "Are you sure to delete ?",
                type: "error",
                showCancelButton: true,
                confirmButtonColor: "#DD6B55",
                confirmButtonText: "Delete",
                cancelButtonText: "No! Keep it",
                closeOnConfirm: false,
                closeOnCancel: true
            }, function(isConfirm) {
                if (isConfirm) {
                    swal.close();
                    $('#my-pre-loader').show();
                    $.ajax({
                        url: url,
                        cache: false,
                        success: function(res) {
                            $('#my-pre-loader').hide();
                            $.toast({
                                heading: '',
                                text: res,
                                position: 'top-right',
                                loaderBg: '#ff6849',
                                icon: 'success',
                                hideAfter: 5000,
                                stack: 1
                            });
                        }
                    });
                }
            });
        });
    });
</script>
@endsection