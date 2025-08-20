@extends('admin.layouts.app')
@section('title', 'Main page')
@section('content')
<link rel="stylesheet" href="{{ asset_url('assets/build/css/intlTelInput.css') }}">
<style>
    .type .select2-container .select2-search--inline {
            float: left;
            position: relative;
            top: -20px;
            left:5px;
    }
    .type .select2-search{
            height:20px;
            width:100%;        
    }
</style>
<!-- Start Page content -->
<div class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-12">
                <div class="box">
                    <div class="box-header with-border">
                        <a href="{{ url('fleet-drivers') }}">
                            <button class="btn btn-danger btn-sm pull-right" type="submit">
                                <i class="mdi mdi-keyboard-backspace mr-2"></i>@lang('view_pages.back')
                            </button>
                        </a>
                    </div>
                    <div class="box-body">
                        <form method="post" id="fleetDriverUpdate" class="form-horizontal" action="{{ url('fleet-drivers/update', $item->id) }}" enctype="multipart/form-data">
                            @csrf
                            <div class="row">
                                <div class="col-6">
                                    <div class="form-group">
                                        <label for="admin_id">@lang('view_pages.select_area')<span class="text-danger">*</span></label>
                                        <select name="service_location_id" id="service_location_id" class="form-control"
                                            onchange="getypesAndCompanys()" required>
                                            <option value="" selected disabled>@lang('view_pages.select_area')</option>
                                            @foreach ($services as $key => $service)
                                            <option value="{{ $service->id }}"
                                            {{ old('service_location_id', $item->service_location_id) == $service->id ? 'selected' : '' }}>
                                            {{ $service->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="form-group">
                                        <label for="name">@lang('view_pages.name') <span class="text-danger">*</span></label>
                                        <input class="form-control" type="text" id="name" name="name" value="{{ old('name', $item->name) }}" required="" placeholder="@lang('view_pages.enter_name')">
                                        <span class="text-danger">{{ $errors->first('name') }}</span>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-6">
                                    @if(env('APP_FOR')=='demo')
                                    <div class="form-group">
                                        <label for="name">@lang('view_pages.mobile') <span class="text-danger">*</span></label>
                                        <input class="form-control" type="text" id="mobile" name="mobile" value="{{ old('mobile', "********") }}" required="" placeholder="@lang('view_pages.enter_mobile')">
                                        <input type="hidden" value="{{$item->country ? $item->countryDetail->code : get_settings('default_country_code_for_mobile_app')}}" dial_code="dial_code" id="dial_code">
                                        <span class="text-danger">{{ $errors->first('mobile') }}</span>
                                    </div>
                                    @else
                                    <div class="form-group">
                                        <label for="name">@lang('view_pages.mobile') <span class="text-danger">*</span></label>
                                        <input class="form-control" type="text" id="mobile" name="mobile" value="{{ old('mobile', $item->mobile) }}" required="" placeholder="@lang('view_pages.enter_mobile')">
                                        <input type="hidden" value="{{ $item->country ? $item->countryDetail->code : get_settings('default_country_code_for_mobile_app') }}" name="dial_code" id="dial_code">
                                        <span class="text-danger">{{ $errors->first('mobile') }}</span>
                                    </div>
                                    @endif
                                </div>
                                <div class="col-sm-6">
                                    @if(env('APP_FOR')=='demo')
                                    <div class="form-group">
                                        <label for="email">@lang('view_pages.email') <span class="text-danger">*</span></label>
                                        <input class="form-control" type="email" id="email" name="email" value="{{ old('email', "******************") }}" required="" placeholder="@lang('view_pages.enter_email')">
                                        <span class="text-danger">{{ $errors->first('email') }}</span>
                                    </div>
                                    @else
                                    <div class="form-group">
                                        <label for="email">@lang('view_pages.email') <span class="text-danger">*</span></label>
                                        <input class="form-control" type="email" id="email" name="email" value="{{ old('email', $item->email) }}" required="" placeholder="@lang('view_pages.enter_email')">
                                        <span class="text-danger">{{ $errors->first('email') }}</span>
                                    </div>
                                    @endif
                                </div>
                            </div>
                            <div class="row">
                                @if($app_for !== 'taxi' && $app_for !== 'delivery')                                 
                                    <div class="col-sm-6">
                                        <div class="form-group type">
                                            <label for="">@lang('view_pages.transport_type') <span class="text-danger">*</span></label>
                                            <select name="transport_type" id="transport_type" class="form-control" required>
                                                <option value="" selected disabled>@lang('view_pages.select')</option>
                                                <option value="taxi" {{ old('transport_type', $item->transport_type) == 'taxi' ? 'selected' : '' }}>@lang('view_pages.taxi')</option>
                                                <option value="delivery" {{ old('transport_type',$item->transport_type) == 'delivery' ? 'selected' : '' }}>@lang('view_pages.delivery')</option>
                                                <option value="both" {{ old('transport_type',$item->transport_type) == 'both' ? 'selected' : '' }}>@lang('view_pages.both')</option>
                                            </select>
                                            <span class="text-danger">{{ $errors->first('transport_type') }}</span>
                                        </div>
                                    </div>
                                @endif
                                <div class="col-sm-6">
                                    <div class="form-group">
                                        <label for="type">@lang('view_pages.select_type')<span class="text-danger">*</span></label>
                                        <select name="type" id="type" class="form-control" required>
                                            @if($app_for == 'super' || $app_for == 'bidding')
                                            <option value="">@lang('view_pages.select_type')</option>
                                            @else
                                                @foreach ($types as $key => $type)
                                                    <option value="{{ $type->id }}" {{ old('type', $item->vehicle_type) == $type->id ? 'selected' : '' }}>{{ $type->name }}</option>
                                                @endforeach
                                            @endif
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-sm-6">
                                    <div class="form-group">
                                        <label for="owner_id">@lang('view_pages.owner')<span class="text-danger">*</span> </label>
                                        <input readonly class="form-control" type="hidden" name="owner_id" value="{{ $owner->id }}">
                                        <input readonly class="form-control" type="text" value="{{ $owner->owner_name }} : ( {{ $owner->company_name }} )" required="">
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="form-group">
                                        <label for="company_address">@lang('view_pages.company_address') <span class="text-danger">*</span></label>
                                        <input class="form-control" type="company_address" id="company_address" name="address" value="{{ old('address', $item->address) }}" required="" placeholder="@lang('view_pages.enter') @lang('view_pages.company_address')">
                                        <span class="text-danger">{{ $errors->first('company_address') }}</span>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-sm-6">
                                    <div class="form-group">
                                        <label for="profile_picture">@lang('view_pages.profile')</label><br>
                                        <img class="user-image my-profile-pic" id="blah" src="{{asset($item->user->profile_picture) }}" alt=""><br>
                                        <input type="file" id="icon" onchange="readURL(this)" name="profile_picture" style="display:none">
                                        <!-- <button class="btn btn-primary btn-sm" type="button" onclick="$('#icon').click()" id="upload">@lang('view_pages.browse')</button>
                                        <button class="btn btn-danger btn-sm" type="button" id="remove_img" style="display: none;">@lang('view_pages.remove')</button><br> -->
                                        <span class="text-danger">{{ $errors->first('icon') }}</span>
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="form-group">
                                        <label for="siren_no">@lang('view_pages.siren_no') <span class="text-danger">*</span></label>
                                        <input class="form-control" type="siren_no" id="siren_no" name="siren_no" value="{{ old('siren_no', $item->user->siren_no) }}" required="" placeholder="@lang('view_pages.enter') @lang('view_pages.siren_no')">
                                        <span class="text-danger">{{ $errors->first('siren_no') }}</span>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-12">
                                     <div class="form-group">
                                        <button class="btn btn-primary btn-sm pull-right" type="submit">@lang('view_pages.update')</button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- container -->
</div>
<!-- content -->
<!-- jQuery 3 -->

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script src="{{ asset_url('assets/build/js/intlTelInput.js') }}"></script>
<script>

    var utilsPath = "{{ asset('public/assets/build/js/utils.js') }}";
    var input = document.querySelector("#mobile");
    var default_country = $('#dial_code').val();
    initializeIntlTelInput(input, default_country);
</script>

<script>
    $('#is_company_driver').change(function() {
        var value = $(this).val();
        if (value == 1) {
            $('#companyShow').show();
        } else {
            $('#companyShow').hide();
        }
    });

    function getypesAndCompanys() {
        var admin_id = document.getElementById('admin_id').value;
        var ajaxPath = "<?php echo url('types/by/admin'); ?>";
        var ajaxCompanyPath = "<?php echo url('company/by/admin'); ?>";
        $.ajax({
            url: ajaxPath,
            type: 'GET',
            data: {
                'admin_id': admin_id,
            },
            success: function(result) {
                $('#type').empty();
                $("#type").append('<option value="">Select Type</option>');
                for (var i = 0; i < result.data.length; i++) {
                    // console.log(result.data[i]);
                    $("#type").append('<option  class="left" value="' + result.data[i].id + '" data-icon="' + result.data[i].icon + '"  >' + result.data[i].name + '</option>');
                }
                $('#type').select();
            }
        });

        $.ajax({
            url: ajaxCompanyPath,
            type: 'GET',
            data: {
                'admin_id': admin_id,
            },
            success: function(result) {
                $('#company').empty();
                $("#company").append('<option value="">Select Company</option>');
                $("#company").append('<option value="0">Individual</option>');
                for (var i = 0; i < result.data.length; i++) {
                    console.log(result.data[i]);
                    $("#company").append('<option  class="left" value="' + result.data[i].id + '" >' +
                        result.data[i].name + '</option>');
                }
                $('#company').select();
            }
        });
    }

    $(document).on('change', '#transport_type', function() {
        let value = $(this).val();
        $.ajax({
            url: "{{ route('getType') }}",
            type: 'GET',
            data: {
                'transport_type': value,
            },
            success: function(result) {
                $('#type').empty();
                $("#type").append('<option value="" selected disabled>Select</option>');
                result.forEach(element => {
                    $("#type").append('<option value=' + element.id + '>' + element.name + '</option>')
                });
                $('#type').select();
            }
        });
    });
</script>
@endsection