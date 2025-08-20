@extends('admin.layouts.app')
@section('title', 'Admin Profile')
@section('content')
<?php
    $url = auth()->user()->profile_picture;
    $segments = explode('/', $url);
    $lastFourSegments = array_slice($segments, -4);
    $extractedPath = implode('/', $lastFourSegments);
?>
<section class="content">
    <div class="row">
        <div class="col-12">
            <!-- Profile Image -->
            <div class="box">
                <div class="box-body box-profile">
                    <div class="row">
                        <div class="col-md-4 col-12">
                            <div class="profile-user-info">
                                <p>@lang('view_pages.email') :<span class="text-gray pl-10">{{ $owner->email }}</span> </p>
                                <p>@lang('view_pages.mobile') :<span class="text-gray pl-10">{{ $owner->mobile }}</span></p>
                                <p>@lang('view_pages.address') :<span class="text-gray pl-10">{{ $owner->address }}</span></p>
                            </div>
                        </div>
                        <div class="col-md-3 col-12">
                            {{-- 
                            <div class="profile-user-info">
                                <p class="margin-bottom">@lang('view_pages.social_profile')</p>
                                <div class="user-social-acount">
                                    <button class="btn btn-circle btn-social-icon btn-facebook"><i class="fa fa-facebook"></i></button>
                                    <button class="btn btn-circle btn-social-icon btn-twitter"><i class="fa fa-twitter"></i></button>
                                    <button class="btn btn-circle btn-social-icon btn-instagram"><i class="fa fa-instagram"></i></button>
                                </div>
                            </div>
                            --}}
                        </div>
                        <div class="col-md-5 col-12">
                            <!-- <div class="profile-user-info"> -->
                                <div class="map-box">
                                    <img src="{{ env('IMAGE_URL').$extractedPath ?? asset_url('assets/img/user-dummy.svg') }}" class="float-right my-profile-pic" alt="" style="max-width: 125px;">
                                </div>
                            <!-- </div> -->
                        </div>
                    </div>
                </div>
                <!-- /.box-body -->
            </div>
            <!-- /.box -->
        </div>
        <!-- /.col -->
        <div class="col-12">
            <div class="nav-tabs-custom box-profile">
                <ul class="nav nav-tabs">
                    <li>
                        <a class="{{ old('tab','basic_info') == 'basic_info' ? 'active' : ''}}" href="#basic_info" data-toggle="tab">@lang('view_pages.basic_information')</a>
                    </li>
                    <li>
                        <a class="{{ old('tab') == 'company_details' ? 'active' : ''}}" href="#company_details" data-toggle="tab">@lang('view_pages.company_details')</a>
                    </li>
                    <li>
                        <a class="{{ old('tab') == 'bank_details' ? 'active' : ''}}" href="#bank_details" data-toggle="tab">@lang('view_pages.bank_details')</a>
                    </li>
                    <li>
                        <a class="{{ old('tab') == 'manage_password' ? 'active' : ''}}" href="#manage_password" data-toggle="tab">@lang('view_pages.manage_password')</a>
                    </li>
                </ul>
                <div class="tab-content">
                    <div class="{{ old('tab','basic_info') == 'basic_info' ? 'active' : ''}} tab-pane" id="basic_info">
                        <form  method="post" id="personal-details-form" class="form-horizontal" action="{{url('owners/profile/update',$owner->id)}}" enctype="multipart/form-data">
                            @csrf	
                            <input type="hidden" name="tab" value="basic_info">
                            <div class="box p-15">
                                <div class="row">
                                    <div class="col-sm-4">
                                        <div class="form-group">
                                            <label for="name">@lang('view_pages.name')</label>
                                            <input class="form-control" type="text" id="name" name="name" value="{{old('name',$owner->name)}}" required="" placeholder="@lang('view_pages.enter_name')">
                                            <span class="text-danger">{{ $errors->first('name') }}</span>
                                        </div>
                                    </div>
                                    <div class="col-sm-4">
                                        <div class="form-group">
                                            <label for="surname">@lang('view_pages.surname')</label>
                                            <input class="form-control" type="text" id="surname" name="surname" value="{{old('surname',$owner->surname)}}" required="" placeholder="@lang('view_pages.enter_surname')">
                                            <span class="text-danger">{{ $errors->first('surname') }}</span>
                                        </div>
                                    </div>
                                    <div class="col-sm-4">
                                        <div class="form-group">
                                            <label for="email">@lang('view_pages.email')</label>
                                            <input class="form-control" type="email" id="email" name="email" value="{{old('email',$owner->email)}}" required="" placeholder="@lang('view_pages.enter_email')">
                                            <span class="text-danger">{{ $errors->first('email') }}</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-sm-4">
                                        <div class="form-group">
                                            <label for="name">@lang('view_pages.mobile')</label>
                                            <input class="form-control" type="text" id="mobile" name="mobile" value="{{old('mobile',$owner->mobile)}}" required="" placeholder="@lang('view_pages.enter_mobile')">
                                            <span class="text-danger">{{ $errors->first('mobile') }}</span>
                                        </div>
                                    </div>
                                    <div class="col-sm-4">
                                        <div class="form-group">
                                            <label for="phone">@lang('view_pages.phone')</label>
                                            <input class="form-control" type="phone" id="phone" name="phone" value="{{old('phone',$owner->phone)}}" required="" placeholder="@lang('view_pages.enter_landline')">
                                            <span class="text-danger">{{ $errors->first('phone') }}</span>
                                        </div>
                                    </div>
                                    <div class="col-sm-4">
                                        <div class="form-group">
                                            <label for="siren_no">@lang('view_pages.siren_no')</label>
                                            <input class="form-control" type="text" id="siren_no" name="siren_no" value="{{old('siren_no',$user->siren_no)}}" required="" placeholder="@lang('view_pages.enter_siren_no')">
                                            <span class="text-danger">{{ $errors->first('siren_no') }}</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-sm-4">
                                        <div class="form-group">
                                            <label for="postal_code">@lang('view_pages.postal_code')</label>
                                            <input class="form-control" type="text" id="postal_code" name="postal_code" value="{{old('postal_code',$owner->postal_code)}}" required="" placeholder="@lang('view_pages.enter_postal_code')">
                                            <span class="text-danger">{{ $errors->first('postal_code') }}</span>
                                        </div>
                                    </div>
                                    <div class="col-sm-4">
                                        <div class="form-group">
                                            <label for="city">@lang('view_pages.city')</label>
                                            <input class="form-control" type="city" id="city" name="city" value="{{old('city',$owner->city)}}" required="" placeholder="@lang('view_pages.enter_city')">
                                            <span class="text-danger">{{ $errors->first('city') }}</span>
                                        </div>
                                    </div>
                                    <div class="col-sm-4">
                                        <div class="form-group">
                                            <label for="no_of_vehicles">@lang('view_pages.no_of_vehicles')</label>
                                            <input class="form-control" type="number" min="1" id="no_of_vehicles" name="no_of_vehicles" value="{{old('no_of_vehicles',$owner->no_of_vehicles)}}" required="" placeholder="@lang('view_pages.no_of_vehicles')">
                                            <span class="text-danger">{{ $errors->first('no_of_vehicles') }}</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-sm-6">
                                        <div class="form-group">
                                            <label for="tax_number">@lang('view_pages.tax_number')</label>
                                            <input class="form-control" type="text" id="tax_number" name="tax_number" value="{{old('tax_number',$owner->tax_number)}}" required="" placeholder="@lang('view_pages.enter_tax_number')">
                                            <span class="text-danger">{{ $errors->first('tax_number') }}</span>
                                        </div>
                                    </div>
                                    <div class="col-sm-6">
                                        <div class="form-group">
                                            <label for="address">@lang('view_pages.address')</label>
                                            <input class="form-control" type="text" id="address" name="address" value="{{old('address',$owner->address)}}" required="" placeholder="@lang('view_pages.enter_address')">
                                            <span class="text-danger">{{ $errors->first('address') }}</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <div class="col-6">
                                        <label for="profile_picture">@lang('view_pages.profile')</label><br>
                                        <img id="blah" src="{{ env('IMAGE_URL').$extractedPath ?? asset_url('assets/img/user-dummy.svg') }}" class="my-profile-pic" alt="" style=""><br>
                                        <input type="file" id="profile_picture" onchange="readURL(this)" name="profile_picture" style="display:none">
                                        <button class="btn btn-primary btn-sm" type="button" onclick="$('#profile_picture').click()" id="upload">@lang('view_pages.browse')</button>
                                        <button class="btn btn-danger btn-sm" type="button" id="remove_img" style="display: none;">@lang('view_pages.remove')</button><br>
                                        <span class="text-danger">{{ $errors->first('profile_picture') }}</span>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-12">
                                        <div class="form-group">
                                            <button class="btn btn-primary btn-sm pull-right" type="submit">@lang('view_pages.update') </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>

                    <div class="{{ old('tab') == 'company_details' ? 'active' : ''}} tab-pane" id="company_details">
                        <form  method="post" id="company-details-form" class="form-horizontal" action="{{url('owners/company/update',$owner->id)}}" enctype="multipart/form-data">
                            @csrf	
                            <input type="hidden" name="tab" value="company_details">
                            <div class="box p-15">
                                <div class="row">
                                    <div class="col-sm-4">
                                        <div class="form-group">
                                            <label for="company_name">@lang('view_pages.company_name')</label>
                                            <input class="form-control" type="text" id="company_name" name="company_name" value="{{old('company_name',$owner->company_name)}}" required="" placeholder="@lang('view_pages.enter_name')">
                                            <span class="text-danger">{{ $errors->first('company_name') }}</span>
                                        </div>
                                    </div>
                                    <div class="col-sm-4">
                                        <div class="form-group">
                                            <label for="service_location_id">@lang('view_pages.service_location')</label>
                                            <input class="form-control" type="text" id="service_location_id" name="service_location_id" value="{{ $service_location->name }}" readonly>
                                            <span class="text-danger">{{ $errors->first('surname') }}</span>
                                        </div>
                                    </div>

                                    <div class="col-sm-4">
                                        <div class="form-group">
                                            <label for="company_type">Company Type</label>
                                            <select class="form-control form-control-sm" id="company_type" name="company_type" required>
                                                <option value="" disabled {{ !$owner->company_type ? 'selected' : '' }}>Select Company Type</option>
                                                <option value="micro-enterprise" {{ $owner->company_type == 'micro-enterprise' ? 'selected' : '' }}>Micro-Enterprise</option>
                                                <option value="sasu" {{ $owner->company_type == 'sasu' ? 'selected' : '' }}>SASU</option>
                                                <option value="sarl-eurl" {{ $owner->company_type == 'sarl-eurl' ? 'selected' : '' }}>SARL or EURL</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-sm-4">
                                        <div class="form-group">
                                            <label for="vat_number">@lang('view_pages.vat_number')</label>
                                            <input class="form-control" type="text" id="vat_number" name="vat_number" value="{{old('vat_number',$owner->vat_number)}}" required="" placeholder="@lang('view_pages.enter_vat_number')">
                                            <span class="text-danger">{{ $errors->first('vat_number') }}</span>
                                        </div>
                                    </div>
                                    <div class="col-sm-4">
                                        <div class="form-group">
                                            <label for="company_email">@lang('view_pages.company_email')</label>
                                            <input class="form-control" type="email" id="company_email" name="company_email" value="{{old('company_email',$owner->company_email)}}" required="" placeholder="@lang('view_pages.company_email')">
                                            <span class="text-danger">{{ $errors->first('company_email') }}</span>
                                        </div>
                                    </div>
                                </div>
                                <!--  -->
                                <div class="row">
                                    <div class="col-12">
                                        <div class="form-group">
                                            <button class="btn btn-primary btn-sm pull-right" type="submit">@lang('view_pages.update')</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>

                    <div class="{{ old('tab') == 'manage_password' ? 'active' : ''}} tab-pane" id="manage_password">
                        <div class="box p-15">
                            <form  method="post" id="manage-password-form" class="form-horizontal" action="{{url('owners/profile/update',$owner->id)}}" enctype="multipart/form-data">
                                @csrf	
                                <input type="hidden" name="tab" value="manage_password">
                                <div class="row">
                                    <div class="col-sm-6">
                                        <div class="form-group">
                                            <label for="password">@lang('view_pages.password')</label>
                                            <div class="input-group">
                                                <input class="form-control" type="password" id="password" name="password" required placeholder="@lang('view_pages.enter_password')">
                                                <div class="input-group-append">
                                                    <span class="input-group-text" onclick="togglePassword('password', 'togglePasswordIcon1')">
                                                        <i id="togglePasswordIcon1" class="fa fa-eye"></i>
                                                    </span>
                                                </div>
                                            </div>
                                            <span class="text-danger">{{ $errors->first('password') }}</span>
                                        </div>
                                    </div>
                                    <div class="col-sm-6">
                                        <div class="form-group">
                                            <label for="password_confirmation">@lang('view_pages.confirm_password')</label>
                                            <div class="input-group">
                                                <input class="form-control" type="password" id="password_confirmation" name="password_confirmation" required placeholder="@lang('view_pages.enter_password_confirmation')">
                                                <div class="input-group-append">
                                                    <span class="input-group-text" onclick="togglePassword('password_confirmation', 'togglePasswordIcon2')">
                                                        <i id="togglePasswordIcon2" class="fa fa-eye"></i>
                                                    </span>
                                                </div>
                                            </div>
                                            <span class="text-danger">{{ $errors->first('password_confirmation') }}</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-12">
                                        <div class="form-group">
                                            <button class="btn btn-primary btn-sm pull-right" name="action" value="password" type="submit">@lang('view_pages.update')</button>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>

                    <div class="{{ old('tab') == 'bank_details' ? 'active' : ''}} tab-pane" id="bank_details">
                        <form  method="post" id="bank-details-form" class="form-horizontal" action="{{url('owners/bank_details/update',$owner->id)}}" enctype="multipart/form-data">
                            @csrf	
                            <input type="hidden" name="tab" value="bank_details">
                            <div class="box p-15">
                                <div class="row">
                                    <div class="col-sm-4">
                                        <div class="form-group">
                                            <label for="account_holder_name">@lang('view_pages.account_holder_name')</label>
                                            <input class="form-control" type="text" id="account_holder_name" name="account_holder_name" value="{{ $owner->account_holder_name }}" required placeholder="@lang('view_pages.account_holder_name')">
                                            <span class="text-danger">{{ $errors->first('account_holder_name') }}</span>
                                        </div>
                                    </div>
                                    <div class="col-sm-4">
                                        <div class="form-group">
                                            <label for="bank_name">@lang('view_pages.bank_name')</label>
                                            <input class="form-control" type="text" id="bank_name" name="bank_name" value="{{old('bank_name',$owner->bank_name)}}" required="" placeholder="@lang('view_pages.bank_name')">
                                            <span class="text-danger">{{ $errors->first('bank_name') }}</span>
                                        </div>
                                    </div>
                                    <div class="col-sm-4">
                                        <div class="form-group">
                                            <label for="ifsc">@lang('view_pages.ifsc')</label>
                                            <input class="form-control" type="text" id="ifsc" name="ifsc" value="{{old('ifsc',$owner->ifsc)}}" placeholder="@lang('view_pages.ifsc')">
                                            <span class="text-danger">{{ $errors->first('ifsc') }}</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-sm-4">
                                        <div class="form-group">
                                            <label for="account_no">@lang('view_pages.account_no')</label>
                                            <input class="form-control" type="text" id="account_no" name="account_no" value="{{ $owner->account_no }}" placeholder="@lang('view_pages.account_no')" required>
                                            <span class="text-danger">{{ $errors->first('account_no') }}</span>
                                        </div>
                                    </div>
                                    <div class="col-sm-4">
                                        <div class="form-group">
                                            <label for="iban">@lang('view_pages.iban')</label>
                                            <input class="form-control" type="text" id="iban" name="iban" value="{{old('iban',$owner->iban)}}" required="" placeholder="@lang('view_pages.iban')">
                                            <span class="text-danger">{{ $errors->first('iban') }}</span>
                                        </div>
                                    </div>
                                    <div class="col-sm-4">
                                        <div class="form-group">
                                            <label for="bic">@lang('view_pages.bic')</label>
                                            <input class="form-control" type="text" id="bic" name="bic" value="{{old('bic',$owner->bic)}}" required="" placeholder="@lang('view_pages.bic')">
                                            <span class="text-danger">{{ $errors->first('bic') }}</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="form-group col-md-12">
                                        <label for="billing_address">@lang('view_pages.billing_address')</label>
                                        <textarea class="form-control form-control-sm" id="billing_address" name="billing_address" rows="3" placeholder="@lang('view_pages.billing_address')" required>{{old('billing_address',$owner->billing_address)}}</textarea>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-12">
                                        <div class="form-group">
                                            <button class="btn btn-primary btn-sm pull-right" type="submit">@lang('view_pages.update')</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                    <!-- /.tab-pane -->
                </div>
                <!-- /.tab-content -->
            </div>
            <!-- /.nav-tabs-custom -->
        </div>
        <!-- /.col -->
    </div>
   <!-- /.row -->
</section>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        // Personal Email Validation
        function validatePersonalEmail() {
            const personalEmailInput = document.getElementById('email');
            let emailExists = false;

            personalEmailInput.addEventListener('keyup', function () {
                const email = personalEmailInput.value.trim();

                if (email === '') {
                    setValidationError(personalEmailInput, 'Personal email is required.');
                    emailExists = false;
                    return;
                }

                const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                if (!emailRegex.test(email)) {
                    setValidationError(personalEmailInput, 'Please provide a valid personal email.');
                    emailExists = false;
                    return;
                }

                clearValidationError(personalEmailInput);

                const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

                $.ajax({
                    url: "{{ route('check-owner-email') }}", // Route for personal email check
                    type: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken
                    },
                    data: { email: email },
                    dataType: 'json',
                    success: function (data) {
                        if (data.exists) {
                            setValidationError(personalEmailInput, 'This personal email is already registered.');
                            emailExists = true; // Prevent form submission
                        } else {
                            clearValidationError(personalEmailInput);
                            emailExists = false; // Allow form submission
                        }
                    },
                    error: function (xhr, status, error) {
                        console.error('Error:', error);
                        setValidationError(personalEmailInput, 'An error occurred while validating the personal email.');
                        emailExists = true; // Prevent form submission
                    }
                });
            });

            // Prevent form submission for personal email
            document.getElementById('personal-details-form').addEventListener('submit', function (event) {
                if (emailExists) {
                    event.preventDefault();
                }
            });
        }
        // Company Email Validation
        function validateCompanyEmail() {
            const companyEmailInput = document.getElementById('company_email');
            let companyEmailExists = false;

            companyEmailInput.addEventListener('keyup', function () {
                const email = companyEmailInput.value.trim();

                if (email === '') {
                    setValidationError(companyEmailInput, 'Company email is required.');
                    companyEmailExists = false;
                    return;
                }

                const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                if (!emailRegex.test(email)) {
                    setValidationError(companyEmailInput, 'Please provide a valid company email.');
                    companyEmailExists = false;
                    return;
                }

                clearValidationError(companyEmailInput);

                const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

                $.ajax({
                    url: "{{ route('check-company-email') }}", // Route for company email check
                    type: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken
                    },
                    data: { email: email },
                    dataType: 'json',
                    success: function (data) {
                        if (data.exists) {
                            setValidationError(companyEmailInput, 'This company email is already registered.');
                            companyEmailExists = true; // Prevent form submission
                        } else {
                            clearValidationError(companyEmailInput);
                            companyEmailExists = false; // Allow form submission
                        }
                    },
                    error: function (xhr, status, error) {
                        console.error('Error:', error);
                        setValidationError(companyEmailInput, 'An error occurred while validating the company email.');
                        companyEmailExists = true; // Prevent form submission
                    }
                });
            });

            // Prevent form submission for company email
            document.getElementById('company-details-form').addEventListener('submit', function (event) {
                if (companyEmailExists) {
                    event.preventDefault();
                }
            });
        }
        // Initialize both email validations
        validatePersonalEmail();
        validateCompanyEmail();
        // Validation error handling functions
        function setValidationError(input, message) {
            let errorSpan = input.nextElementSibling;
            if (!errorSpan || !errorSpan.classList.contains('text-danger')) {
                errorSpan = document.createElement('span');
                errorSpan.classList.add('text-danger');
                input.parentNode.appendChild(errorSpan);
            }
            errorSpan.textContent = message;
            input.classList.add('is-invalid');
        }
        function clearValidationError(input) {
            let errorSpan = input.nextElementSibling;
            if (errorSpan && errorSpan.classList.contains('text-danger')) {
                errorSpan.remove();
            }
            input.classList.remove('is-invalid');
        }
    });
</script>
<script>
    function togglePassword(inputId, iconId) {
        let inputField = document.getElementById(inputId);
        let icon = document.getElementById(iconId);
        
        if (inputField.type === "password") {
            inputField.type = "text";
            icon.classList.remove("fa-eye");
            icon.classList.add("fa-eye-slash");
        } else {
            inputField.type = "password";
            icon.classList.remove("fa-eye-slash");
            icon.classList.add("fa-eye");
        }
    }
</script>
@endsection