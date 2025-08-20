@extends('admin.layouts.app')
@section('title', 'ToBeValidate')
@section('content')
<!-- Start Page content -->
<section class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="box">
                    <div id="js-validate-owners-partial-target">
                        <include-fragment src="tobevalidate/fetch/validate-owners">
                            <span style="text-align:center;font-weight:bold;"> @lang('view_pages.loading')</span>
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
        $('.filter,.resetfilter').on('click', function() {
            query = '';
            fetch('tobevalidate/fetch/validate-owners?' + query)
                .then(response => response.text())
                .then(html => {
                    document.querySelector('#js-validate-owners-partial-target').innerHTML = html
                });
        });
    });
</script>
@endsection