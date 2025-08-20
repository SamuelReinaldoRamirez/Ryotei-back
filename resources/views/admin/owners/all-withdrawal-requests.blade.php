@extends('admin.layouts.app')
@section('title', 'Owners')
@section('content')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jquery-toast-plugin/1.3.2/jquery.toast.min.css">
<!-- Start Page content -->
<section class="content">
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
                                <table class="table table-hover" style="border-collapse: collapse; border-spacing: 0px; width: 100%;">
                                    <thead>
                                        <tr>
                                            <th> @lang('view_pages.s_no')</th>
                                            <th> @lang('view_pages.owner_name')</th>
                                            <th> @lang('view_pages.company_name')</th>
                                            <th> @lang('view_pages.email')</th>
                                            <th> @lang('view_pages.mobile')</th>
                                            <th> @lang('view_pages.approve_status')</th>
                                            <th> @lang('view_pages.action')</th>
                                            
                                        </tr>
                                    </thead>
                                    <tbody>
                                    @if (count($results) < 1)
                                        <td class="no-result text-center" colspan="11">{{ trans('view_pages.no_data_found')}}</td>
                                    @else
                                    @foreach ($results as $key => $result)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>{{ $result->ownerDetail->owner_name }}</td>
                                            <td>{{ $result->ownerDetail->company_name }}</td>
                                            <td>{{ $result->ownerDetail->email }}</td>
                                            <td>{{ $result->ownerDetail->mobile }}</td>
                                            
                                            <td>
                                                @if ($result->status == '1')
                                                <span class="badge badge-success font-size-10">Accepted</span>
                                                @else
                                                <span class="badge badge-danger font-size-10">Requested</span>
                                                @endif
                                            </td>
                                            <td>
                                                @if($result->status =='0')
                                                    <button type="button" class="btn btn-info btn-sm dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">@lang('view_pages.action')</button>
                                                    <div class="dropdown-menu">
                                                        <a href="#" class="dropdown-item accept-withdrawal-request" data-url="{{url('owners/accept_withdrawal_request',$result->id)}}">
                                                        <i class="fa fa-dot-circle-o"></i>@lang('view_pages.accept')</a>
                                                    </div>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                    @endif
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    <!-- </div> -->
                <!-- </div> -->
            </div>
        </div>
    </div>
</div>
<!-- container -->
<!-- jQuery Toast JS -->
<script src="{{asset_url('assets/vendor_components/jquery/dist/jquery.js')}}"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-toast-plugin/1.3.2/jquery.toast.min.js"></script>
<script>
    jQuery(document).ready(function($) {
        $(document).on('click', '.accept-withdrawal-request', function(e) {
            e.preventDefault();
            let url = $(this).attr('data-url');
            swal({
                title: "Are you sure to accept this withdrawal request?",
                type: "warning",
                showCancelButton: true,
                confirmButtonColor: "#5596dd",
                confirmButtonText: "Accept",
                cancelButtonText: "No! Keep it",
                closeOnConfirm: false,
                closeOnCancel: true
            }, function(isConfirm) {
                if (isConfirm) {
                    swal.close();
                    $.ajax({
                        url: url,
                        cache: false,
                        success: function(res) {
                            $.toast({
                                heading: 'Success',
                                text: res.message || 'Request accepted successfully.',
                                position: 'top-right',
                                loaderBg: '#ff6849',
                                icon: 'success',
                                hideAfter: 5000,
                                stack: 1
                            });
                            setTimeout(function() {
                                location.reload();
                            }, 5000); // Adjust time as needed
                        }
                    });
                }
            });
        });
    });
</script>
@endsection