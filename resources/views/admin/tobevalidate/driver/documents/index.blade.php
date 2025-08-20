@extends('admin.layouts.app')
@section('title', 'To Be Validate')
@section('content')
<!--alerts CSS -->
<link href="{!! asset_url('taxi/assets/vendor/sweetalert/sweetalert.css') !!}" rel="stylesheet" type="text/css">
<style>
    .fas {
        padding: 12px 13px;
        background: rgba(85, 110, 230, 0.3);
        color: rgb(85, 110, 230);
        font-size: 15px;
        border-radius: 50%;
        cursor: pointer;
    }
    .text-red {
        color: red;
    }
</style>
<!-- Start Page content -->
<section class="content">
    <div id="my-pre-loader" style="display: none;">
        <div class="my-loader-spinner"></div>
    </div>
    <div class="row">
        <div class="col-12">
            <div class="box">
                <div class="box-header with-border">
                    <a href="{{ url('tobevalidate/driver') }}">
                        <button class="btn btn-danger btn-sm pull-right" type="submit">
                            <i class="mdi mdi-keyboard-backspace mr-2"></i>@lang('view_pages.back')
                        </button>
                    </a>
                </div>
                <div class="box-body">
                    <div class="table-responsive">
                        <form action="#" method="post">
                            @csrf
                            <table class="table table-hover" style="border-collapse: collapse; border-spacing: 0px; width: 100%;" id="DataTables_Table_0" role="grid" aria-describedby="DataTables_Table_0_info">
                                <thead>
                                    <tr>
                                        <th> @lang('view_pages.s_no')</th>
                                        <th style="width: 33%;"> @lang('view_pages.name')</th>
                                        <th> @lang('view_pages.expiry_date')</th>
                                        <th> @lang('view_pages.status')</th>
                                        <th> @lang('view_pages.doc_view')</th>
                                        <th> @lang('view_pages.action')</th>
                                        <th> @lang('view_pages.approval_action')</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php $i = 1; @endphp

                                    @forelse ($driverDocs as $item)
                                        @php
                                            $count=0;
                                            $expiry_date="-";
                                            $owner_doc_id="";
                                            $doc_comment = '-';
                                            $doc_status = '';

                                            $image = env('IMAGE_URL').$item->image;
                                        @endphp

                                    <tr>
                                        <input type="hidden" name="driver_id" class="driver_id" value="{{ $item->driver_id }}">
                                        <input type="hidden" name="document_id[]" class="document_id" value="{{ $item->document_id }}">
                                        <input type="hidden" name="document_status[]" class="document_status" value="{{ $item->document_status }}">
                                        <input type="hidden" name="comment[]" class="comment" value="{{ $item->comment }}">
                                        <td>{{ $i++ }}</td>
                                        <td>{{ $item->driverNeededDocuments->name }}</td>
                                        <td>{{ $item->expiry_date }}</td>
                                        <td>
                                            @if ($item->document_status == 1)
                                                <span class="badge badge-success">
                                                    {{ driver_document_name($item->document_status) }}
                                                </span>
                                            @elseif ($item->document_status == 5)
                                                <span class="badge badge-danger">
                                                    {{ driver_document_name($item->document_status) }}
                                                </span>
                                            @else
                                                <span class="badge badge-warning">
                                                    {{ driver_document_name($item->document_status) }}
                                                </span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($image)
                                                @if (Str::endsWith($image, ['.pdf']))
                                                    <a href="{{ $image }}" target="_blank" rel="noopener noreferrer">
                                                        <img src="{{ asset('public/assets/img/pdf-icon.png') }}" alt="PDF File" width="40">
                                                    </a>
                                                @else
                                                    <a href="#" class="open-image fas fa fa-eye" data-src="{{ $image }}"></a>
                                                @endif
                                            @endif
                                        </td>
                                        <td>
                                            <a href="{{url('tobevalidate/driver/document',[$driver->id,$item->id]) }}" class="fas fa fa-edit"></a>
                                            {{-- <a href="{{ $image }}" target="_blank" class="fas fa fa-eye"></a> --}}
                                        </td>
                                        <td>
                                            <span class="btn btn-sm btn-outline-success approve">@lang('view_pages.approve')</span>
                                            <span class="btn btn-sm btn-outline-danger decline">@lang('view_pages.decline')</span>
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="11">
                                            <p id="no_data" class="lead no-data text-center">
                                                <img src="{{asset_url('assets/img/dark-data.svg')}}" style="width:250px;margin-top:25px;" alt="">
                                                <h4 class="text-center" style="color:#333;font-size:25px;">@lang('view_pages.no_data_found')</h4>
                                            </p>
                                        </td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                            <hr>
                            <div class="form-group">
                                <div class="col-12 text-right">
                                    <button class="btn btn-primary btn-sm" id="approveDocument" type="button">
                                    @lang('view_pages.update')
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<div class="modal fade bd-example-modal-lg" id="imagemodal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
   <div class="modal-dialog modal-lg">
      <div class="modal-content">
         <div class="modal-body">
            <img src="" class="imagepreview" style="width:100%;">
         </div>
         <div class="modal-footer">
            <button type="button" data-bs-dismiss="modal" class="btn btn-danger btn-sm float-right">@lang('view_pages.close')</button>
            <a href="" class="downloadImage" download>
                <button type="button" class="btn btn-success btn-sm float-right mr-2">@lang('view_pages.download')</button>
            </a>
         </div>
      </div>
   </div>
</div>
<!-- Sweet-Alert  -->
<script src="{{asset_url('taxi/assets/vendor/sweetalert/sweetalert.min.js')}}"></script>
<script src="{{asset_url('taxi/assets/vendor/sweetalert/jquery.sweet-alert.custom.js')}}"></script>
<script>
    $(document).on('click','.decline',function(){
        var button = $(this);
        var inpVal = button.closest('tr').find('.comment_td').text().trim();
    
        if(inpVal == '-'){
            inpVal = '';
        }
    
        swal({
            title: "",
            text: "Reason for Decline",
            type: "input",
            showCancelButton: true,
            closeOnConfirm: false,
            confirmButtonText: 'Decline',
            cancelButtonText: 'Close',
            confirmButtonColor: '#fc4b6c',
            confirmButtonBorderColor: '#fc4b6c',
            animation: "slide-from-top",
            inputPlaceholder: "Enter Reason for Decline",
            inputValue: inpVal
        },
        function(inputValue){
            if (inputValue === false) return false;
            if (inputValue === "") {
                swal.showInputError("Reason is required!");
                return false
            }
            button.prev().text('Approve');
            if(button.prev().hasClass('btn-success')){
                button.prev().removeClass('btn-success')
                button.prev().addClass('btn-outline-success')
            }
            button.text('Declined');
            button.removeClass('btn-outline-danger');
            button.addClass('btn-danger');
            button.closest('tr').find('.comment_td').text(inputValue);
            button.closest('tr').find('.comment').val(inputValue);
            button.closest('tr').find('.document_status').val(5);
            swal.close();
        });
    });
    
    $(document).on('click','.approve',function(){
        let span = $(this);
    
        span.text('Approved');
        span.removeClass('btn-outline-success');
        span.addClass('btn-success');
        span.closest('tr').find('.comment_td').text('-');
        span.next().text('Decline');
        span.closest('tr').find('.comment').val('');
        span.closest('tr').find('.document_status').val(1);
    
        if(span.next().hasClass('btn-danger')){
            span.next().removeClass('btn-danger');
            span.next().addClass('btn-outline-danger');
        }
    });
   
    $(document).on('click','#approveDocument',function(){
        $('#my-pre-loader').show();
        var url = "{{url('tobevalidate/driver') }}";
        $.ajax({
            url: '{{ route("approveDriverDocument") }}',
            data: $('form').serialize(),
            method: 'post',
            success: function(res){
                console.log(res);
                var response = JSON.parse(res); // Parse the JSON response
                swal({
                    title: response.message,  // Get title from response
                    text: response.message,  // Get message from response
                    icon: response.status === "success" ? "success" : "error",
                    button: "OK",
                });

                setTimeout(function () {
                    window.location.href = url;
                }, 1000);
                
                // console.log(res);
                // if (res == "success") {
                //     swal({
                //         title: "Success!",
                //         text: "Driver Document approved.",
                //         icon: "success",
                //         button: "OK",
                //     });
                // } else if (res == "failure") {  // Changed 'elseif' to 'else if'
                //     swal({
                //         title: "Failed!",
                //         text: "Driver Document declined.",
                //         icon: "error",
                //         button: "OK",
                //     });
                // }
                // // Uncomment below to redirect after 2 seconds
                // setTimeout(function () {
                //     window.location.href = url;
                // }, 1000);
            }
        });
    });
    
    $(document).on('click','.open-image',function(){
        let image = $(this).attr('data-src');
        $('.imagepreview').attr('src', image);
        $('.downloadImage').attr('href',image);
        $('#imagemodal').modal('show');
    });
</script>
@endsection