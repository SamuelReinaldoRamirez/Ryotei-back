@extends('admin.layouts.app')
@section('title', 'Company page')
@section('content')
<style>
    .demo-radio-button label {
        min-width: 100px;
        margin: 0 0 5px 50px;
    }
</style>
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
                    <div class="box-header with-border">
                        <div class="row text-right">
                            <div class="col-8 col-md-3">
                                <div class="form-group">
                                    <div class="controls">
                                    <input type="text" id="search_keyword" name="search" class="form-control" placeholder="@lang('view_pages.enter_keyword')">
                                    </div>
                                </div>
                            </div>
                            <div class="col-2 col-md-1 text-left">
                                <button id="search" class="btn btn-success btn-outline btn-sm py-2" type="submit">
                                @lang('view_pages.search')
                                </button>
                            </div>
                        </div>
                    </div>
                    <div id="js-enquiry-partial-target" class="table-responsive">
                        <include-fragment src="fetch/enquiry">
                            <span style="text-align: center;font-weight: bold;"> @lang('view_pages.loading')</span>
                        </include-fragment>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- container -->
<script src="{{asset_url('assets/vendor_components/jquery/dist/jquery.js')}}"></script>
<script src="{{ asset_url('assets/js/fetchdata.min.js') }}"></script>
<script src="{{ asset_url('plugins/jquery-toastr/jquery.toast.min.js') }}"></script>
<script>
    var search_keyword = '';
    var query = '';
    
    $(function() {
        $('body').on('click', '.pagination a', function(e) {
            e.preventDefault();
            var url = $(this).attr('href');
            $.get(url, $('#search').serialize(), function(data) {
                $('#js-enquiry-partial-target').html(data);
            });
        });
    
        $('#search').on('click', function(e) {
            e.preventDefault();
            search_keyword = $('#search_keyword').val();
    
            fetch('fetch/enquiry?search=' + search_keyword)
                .then(response => response.text())
                .then(html => {
                    document.querySelector('#js-enquiry-partial-target').innerHTML = html
                });
        });
    
        $('.filter,.resetfilter').on('click', function() {
            let filterColumn = ['available','area'];
    
            let className = $(this);
            query = '';
            $.each(filterColumn, function(index, value) {
                if (className.hasClass('resetfilter')) {
                    $('input[name="' + value + '"]').prop('checked', false);
                    if(value == 'area') $('#service_location_id').val('all')
                    query = '';
                } else {
                    if ($('input[name="' + value + '"]:checked').attr('id') != undefined) {
                        var activeVal = $('input[name="' + value + '"]:checked').attr(
                            'data-val');
    
                        query += value + '=' + activeVal + '&';
                    }else if (value == 'area') {
                        var area = $('#service_location_id').val()
    
                        query += 'area=' + area + '&';
                    }
                }
            });
            fetch('drivers/fetch/approved?' + query)
                .then(response => response.text())
                .then(html => {
                    document.querySelector('#js-drivers-partial-target').innerHTML = html;
                });
        });
    });
</script>
@endsection