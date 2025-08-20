@extends('admin.layouts.app')

@section('content')
<link rel="stylesheet" href="{{ asset_url('assets/build/css/intlTelInput.css') }}">
<!-- Include Bootstrap 5 styles -->
<link href="https://stackpath.bootstrapcdn.com/bootstrap/5.0.0-beta1/css/bootstrap.min.css" rel="stylesheet">
<!-- bootstrap datepicker -->
<link rel="stylesheet" href="{!! asset_url('assets/vendor_components/bootstrap-datepicker/dist/css/bootstrap-datepicker.min.css') !!}">
<!-- <style>
    .wizard-step {
        display: none;
    }
    .wizard-step.active {
        display: block;
    }
    .wizard-nav {
        display: flex;
        justify-content: space-between;
        margin-bottom: 1rem;
    }
    .wizard-nav .btn {
        flex: 0.2;
    }
    .wizard-nav .btn + .btn {
        margin-left: 1rem;
    }
</style> -->

<!-- Only for the wizard form - from register page -->
<style>
    .wizard-nav {
        text-align: center;
    }
    .wizard-nav-list {
        list-style: none;
        padding: 0;
        margin: 0;
        display: inline-flex;
        gap: 10px; /* Space between the bullets */
    }
    .wizard-nav-item {
        width: 20px;
        height: 20px;
        border-radius: 50%;
        background-color: lightgray;
        cursor: pointer;
        transition: background-color 0.3s ease;
        color:#ffffff !important;
        font-size:14px;
    }
    .wizard-nav-item.active {
        background-color: #007bff; /* Active color (blue) */
    }
    .wizard-nav-item:hover {
        background-color: #0056b3; /* Hover effect */
    }
    .wizard-step {
        display: none;
    }
</style>

<div class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-12">
                <div class="box">
                    <!-- <div class="col-12">          
                        <form method="post" action="{{ url('owners/store') }}" enctype="multipart/form-data" id="ownerForm">
                            @csrf
                            <div class="wizard-step active" id="step1">
                                <h3 class="mt-10 fw-bold">@lang('view_pages.owner_details')</h3>
                                <div class="row">
                                    @foreach([
                                        ['label' => 'company_name', 'type' => 'text', 'required' => true],
                                        {{-- ['label' => 'owner_name', 'type' => 'text', 'required' => true], --}}
                                        ['label' => 'email', 'type' => 'email', 'required' => true],
                                        ['label' => 'password', 'type' => 'password', 'required' => true],
                                        ['label' => 'password_confirmation', 'type' => 'password', 'required' => true],
                                        ['label' => 'address', 'type' => 'text', 'required' => true],
                                        ['label' => 'postal_code', 'type' => 'number', 'required' => true],
                                        ['label' => 'city', 'type' => 'text', 'required' => true],
                                        ['label' => 'tax_number', 'type' => 'text', 'required' => true],
                                    ] as $field)
                                    <div class="col-sm-6 mb-3">
                                        <div class="form-group">
                                            <label for="{{ $field['label'] }}">@lang('view_pages.' . $field['label']) @if($field['required'])<span class="text-danger">*</span>@endif</label>
                                            <input class="form-control" type="{{ $field['type'] }}" id="{{ $field['label'] }}" name="{{ $field['label'] }}" value="{{ old($field['label']) }}" @if($field['required']) required @endif placeholder="@lang('view_pages.enter') @lang('view_pages.' . $field['label'])" @foreach($field['attributes'] ?? [] as $attr => $value) {{ $attr }}="{{ $value }}" @endforeach>
                                            <span class="text-danger">{{ $errors->first($field['label']) }}</span>
                                        </div>
                                    </div>
                                    @endforeach

                                    <div class="col-sm-6 mb-3">
                                        <div class="form-group">
                                            <label for="service_location_id">@lang('view_pages.select_area') <span class="text-danger">*</span></label>
                                            <input type="hidden" name="service_location_id" id="service_location_id" class="form-control" value="{{ $area->id }}" readonly>                                
                                            <input type="text" name="service_location" id="service_location" class="form-control" value="{{ $area->name }}" readonly>
                                        </div>
                                    </div>

                                    @if($app_for !== 'taxi' && $app_for !== 'delivery')
                                    <div class="col-sm-6 mb-3">
                                        <div class="form-group">
                                            <label for="transport_type">@lang('view_pages.select_transport_type') <span class="text-danger">*</span></label>
                                            <select name="transport_type" id="transport_type" class="form-control">
                                                <option value="" selected disabled>@lang('view_pages.select')</option>
                                                <option value="taxi" {{ old('transport_type') == 'taxi' ? 'selected' : '' }}>@lang('view_pages.taxi')</option>
                                                <option value="delivery" {{ old('transport_type') == 'delivery' ? 'selected' : '' }}>@lang('view_pages.delivery')</option>
                                                <option value="both" {{ old('transport_type') == 'both' ? 'selected' : '' }}>@lang('view_pages.both')</option>
                                            </select>
                                        </div>
                                    </div>
                                    @endif

                                </div>
                            </div>

                            <div class="wizard-step" id="step2">
                                <h3 class="mt-10 fw-bold">@lang('view_pages.contact_person_details')</h3>
                                <div class="row">
                                    <input type="hidden" name="dial_code" id="dial_code" value="+33">
                                    @foreach([
                                        ['label' => 'name', 'type' => 'text', 'required' => true],
                                        ['label' => 'surname', 'type' => 'text', 'required' => true],
                                        ['label' => 'mobile', 'type' => 'text', 'required' => true],
                                        ['label' => 'phone', 'type' => 'text', 'required' => false],
                                    ] as $field)
                                    <div class="col-sm-6 mb-3">
                                        <div class="form-group">
                                            <label for="{{ $field['label'] }}">@lang('view_pages.' . $field['label']) @if($field['required'])<span class="text-danger">*</span>@endif</label>
                                            <input class="form-control" type="{{ $field['type'] }}" id="{{ $field['label'] }}" name="{{ $field['label'] }}" value="{{ old($field['label']) }}" @if($field['required']) required @endif placeholder="@lang('view_pages.enter') @lang('view_pages.' . $field['label'])">
                                            <span class="text-danger">{{ $errors->first($field['label']) }}</span>
                                        </div>
                                    </div>
                                    @endforeach
                                </div>
                            </div>

                            <div class="wizard-step" id="step3">
                                <h3 class="mt-10 fw-bold">@lang('view_pages.bank_details')</h3>
                                <div class="row">
                                    @foreach([
                                        ['label' => 'ifsc', 'type' => 'text', 'required' => true],
                                        ['label' => 'bank_name', 'type' => 'text', 'required' => false],
                                        ['label' => 'account_no', 'type' => 'text', 'required' => false],
                                    ] as $field)
                                    <div class="col-sm-6 mb-3">
                                        <div class="form-group">
                                            <label for="{{ $field['label'] }}">@lang('view_pages.' . $field['label']) @if($field['required'])<span class="text-danger">*</span>@endif</label>
                                            <input class="form-control" type="{{ $field['type'] }}" id="{{ $field['label'] }}" name="{{ $field['label'] }}" value="{{ old($field['label']) }}" @if($field['required']) required @endif placeholder="@lang('view_pages.enter') @lang('view_pages.' . $field['label'])">
                                            <span class="text-danger {{ $field['label'] == 'ifsc' ? 'ifsc_err' : '' }}">{{ $errors->first($field['label']) }}</span>
                                        </div>
                                    </div>
                                    @endforeach
                                </div>
                            </div>

                            <div class="wizard-step" id="step4">
                                <h3 class="mt-10 fw-bold">@lang('view_pages.document')</h3>
                                <div class="row">
                                    @foreach ($needed_document as $key => $item)
                                    <input type="hidden" name="needed_document[]" value="{{ $item->id }}">
                                    <div class="col-sm-6 pb-3">
                                        <div class="col-sm-12 mb-3">
                                            <div class="form-group">
                                                <label for="doc_name">@lang('view_pages.name') <span class="text-danger">*</span></label>
                                                <input class="form-control" type="text" name="doc_name" value="{{ $item->name }}" disabled>
                                            </div>
                                        </div>
                                        @if ($item->has_expiry_date)
                                            @php
                                                $expiryDates = old('expiry_date', [now()->startOfMonth()->format('Y-m-d')]); // Default to current month start date if no old values
                                            @endphp
                                            @foreach ($expiryDates as $expiryDate)
                                                <div class="col-md-12 dateDiv">
                                                    <div class="form-group">
                                                        <label for="expiry_date">@lang('view_pages.expiry_date') <span class="text-danger">*</span></label>
                                                        <input class="form-control datepicker" type="text" id="expiry_date" name="expiry_date[]"
                                                            value="{{ $expiryDate }}" required
                                                            placeholder="{{ now()->startOfMonth()->format('Y-m-d') }}">
                                                        <span class="text-danger">{{ $errors->first('expiry_date') }}</span>
                                                    </div>
                                                </div>
                                            @endforeach
                                        @endif

                                        @if ($item->has_identify_number)
                                            @php
                                                $identifyNumbers = old('identify_number', [$item->identify_number_locale_key]); // Default to the item's identify number locale key if no old values
                                            @endphp
                                            @foreach ($identifyNumbers as $index => $identifyNumber)
                                                <div class="col-sm-12">
                                                    <div class="form-group">
                                                        <label for="identify_number">@lang('view_pages.identify_number') <span class="text-danger">*</span></label>
                                                        <input class="form-control" type="text" name="identify_number[]" placeholder="{{ $item->identify_number_locale_key }}">
                                                    </div>
                                                </div>
                                            @endforeach
                                        @endif

                                        <div class="col-sm-12 mb-3">
                                            <div class="form-group profile-img">
                                                <label for="doc_file_{{ $key }}">@lang('view_pages.document') <span class="text-danger">*</span></label>
                                                <div class="col-12" style="display: inline;">
                                                    <div class="col-md-12 float-left input-group p-0">
                                                        <span class="input-group-btn">
                                                            <span class="btn btn-default btn-file">
                                                                Browse…
                                                                <input class="form-control doc_file" type="file" id="doc_file_{{ $key }}" name="document_{{ $item->id }}" required>
                                                            </span>
                                                        </span>
                                                        <input type="text" class="form-control" readonly>
                                                    </div>
                                                    <div class="col-md-12 float-left p-0">
                                                        <img class='img-upload my-profile-pic' width="100px" src="" id="img_preview_{{ $key }}" />
                                                    </div>
                                                </div>
                                                <span class="text-danger">{{ $errors->first('doc_file.' . $item->id) }}</span>
                                            </div>
                                        </div>
                                    </div>
                                    @endforeach
                                </div>
                            </div>
                            <div class="wizard-nav">
                                <button type="button" class="btn btn-secondary" id="prevBtn">@lang('view_pages.previous')</button>
                                <button type="button" class="btn btn-secondary" id="nextBtn">@lang('view_pages.next')</button>
                                <button type="submit" class="btn btn-primary" id="submitBtn">@lang('view_pages.submit')</button>
                            </div>
                        </form>
                    </div> -->
                </div>

                <div class="box">
                    <div class="box-body">
                    <div class="wizard-nav">
                            <ul class="wizard-nav-list">
                                <li class="wizard-nav-item active" id="step1-nav" onclick="navigateStep(1)">1</li>
                                <li class="wizard-nav-item" id="step2-nav" onclick="navigateStep(2)">2</li>
                                <li class="wizard-nav-item" id="step3-nav" onclick="navigateStep(3)">3</li>
                                <li class="wizard-nav-item" id="step4-nav" onclick="navigateStep(4)">4</li>
                            </ul>
                        </div>

                        <form id="wizardForm" action="{{ url('owners/store') }}" method="POST" enctype="multipart/form-data" style="margin: 0px;">
                            @csrf
                            <!-- Step 1 Owner Information -->
                            <div class="wizard-step" id="step-1" style="display: block;">
                                <h5 class="">@lang('view_pages.wizard1')</h5>
                                <div class="row">
                                    <div class="form-group col-md-6">
                                        <label for="first_name">@lang('view_pages.first_name')</label>
                                        <input class="form-control form-control-sm" id="first_name" name="name" type="text" placeholder="@lang('view_pages.first_name')" required>
                                    </div>
                                    <div class="form-group col-md-6">
                                        <label for="last_name">@lang('view_pages.last_name')</label>
                                        <input class="form-control form-control-sm" id="last_name" name="surname" type="text" placeholder="@lang('view_pages.last_name')" required>
                                    </div>
                                    <div class="form-group col-md-6">
                                        <label for="email">@lang('view_pages.email')</label>
                                        <input class="form-control form-control-sm" id="email" name="email" type="email" placeholder="@lang('view_pages.email')" required>
                                    </div>
                                    <div class="form-group col-md-6">
                                        <input type="hidden" name="dial_code" id="dial_code" value="+33">
                                        <label for="mobile">@lang('view_pages.mobile_number')</label><br>
                                        <input class="form-control form-control-sm" id="mobile" name="mobile" type="number" placeholder="@lang('view_pages.mobile_number')" required>
                                    </div>
                                    <div class="form-group col-md-6">
                                        <label for="password">@lang('view_pages.enter_password')</label>
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text" id="togglePassword">
                                                    <i class="fa fa-eye"></i>
                                                </span>
                                            </div>
                                            <input class="form-control form-control-sm" id="password" name="password" type="password" placeholder="@lang('view_pages.enter_password')" required>
                                        </div>
                                    </div>

                                    <div class="form-group col-md-6">
                                        <label for="confirmPassword">@lang('view_pages.password_confirmation')</label>
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text" id="toggleConfirmPassword">
                                                    <i class="fa fa-eye"></i>
                                                </span>
                                            </div>
                                            <input class="form-control form-control-sm" id="confirmPassword" name="confirm_password" type="password" placeholder="@lang('view_pages.password_confirmation')" required>
                                        </div>
                                    </div>
                                </div>
                                <div class="text-center">
                                    <button type="button" class="btn btn-primary" onclick="nextStep(1)">@lang('view_pages.next')</button>
                                </div>
                            </div>
                            <!-- Step 2 Company Details -->
                            <div class="wizard-step" id="step-2" style="display: none;">
                                <h5 class="">@lang('view_pages.wizard2')</h5>
                                <div class="row">
                                    <div class="form-group col-md-6">
                                        <label for="companyName">@lang('view_pages.company_name')</label>
                                        <input class="form-control form-control-sm" id="companyName" name="company_name" type="text" placeholder="@lang('view_pages.company_name')" required>
                                    </div>
                                    
                                    <div class="form-group col-md-6">
                                        <label for="service_location_id">@lang('view_pages.select_area') <span class="text-danger">*</span></label>
                                        <input type="hidden" name="service_location_id" id="service_location_id" class="form-control" value="{{ $area->id }}" readonly>                                
                                        <input type="text" name="service_location" id="service_location" class="form-control" value="{{ $area->name }}" readonly>
                                    </div>

                                    <div class="form-group col-md-6">
                                        <label for="companyType">@lang('view_pages.company_type')</label>
                                        <select class="form-control form-control-sm" id="companyType" name="company_type" required>
                                            <option value="" disabled selected>@lang('view_pages.select_company_type')</option>
                                            <option value="micro-enterprise">Micro-Enterprise</option>
                                            <option value="sasu">SASU</option>
                                            <option value="sarl-eurl">SARL or EURL</option>
                                        </select>
                                    </div>
                                    <div class="form-group col-md-6">
                                        <label for="sirenNumber">@lang('view_pages.siren_number')</label>
                                        <input class="form-control form-control-sm" id="sirenNumber" name="siren_number" type="text" placeholder="@lang('view_pages.siren_number')" required>
                                    </div>
                                    <div class="form-group col-md-6">
                                        <label for="vatNumber">@lang('view_pages.vat_number')</label>
                                        <input class="form-control form-control-sm" id="vatNumber" name="vat_number" type="text" placeholder="@lang('view_pages.vat_number')">
                                    </div>
                                    <div class="form-group col-md-6">
                                        <label for="company_email">@lang('view_pages.company_email')</label>
                                        <input class="form-control form-control-sm" id="company_email" name="company_email" type="text" placeholder="@lang('view_pages.company_email')" required>
                                    </div>
                                    <div class="form-group col-md-12">
                                        <label for="address">@lang('view_pages.address')</label>
                                        <textarea class="form-control form-control-sm" id="address" name="address" rows="3" placeholder="@lang('view_pages.address')" required></textarea>
                                    </div>
                                </div>
                                <div class="text-center">
                                    <button type="button" class="btn btn-secondary" onclick="prevStep(2)">@lang('view_pages.previous')</button>
                                    <button type="button" class="btn btn-primary" onclick="nextStep(2)">@lang('view_pages.next')</button>
                                </div>
                            </div>
                            <!-- Step 3 Bank Details -->
                            <div class="wizard-step" id="step-3" style="display: none;">
                                <h5 class="">@lang('view_pages.wizard3')</h5>
                                <div class="row">
                                    <div class="form-group col-lg-4 col-md-4">
                                        <label for="accountHolderName">@lang('view_pages.account_holder_name')</label>
                                        <input class="form-control form-control-sm" id="accountHolderName" name="account_holder_name" type="text" placeholder="@lang('view_pages.account_holder_name')" required>
                                    </div>
                                    <div class="form-group col-lg-4 col-md-4">
                                        <label for="bankName">@lang('view_pages.bank_name')</label>
                                        <input class="form-control form-control-sm" id="bankName" name="bank_name" type="text" placeholder="@lang('view_pages.bank_name')" required>
                                    </div>
                                    <div class="form-group col-lg-4 col-md-4">
                                        <label for="ifsc_code">@lang('view_pages.ifsc')</label>
                                        <input class="form-control form-control-sm" id="ifsc_code" name="ifsc_code" type="text" placeholder="@lang('view_pages.ifsc')">
                                    </div>
                                    <div class="form-group col-lg-4 col-md-4">
                                        <label for="account_no">@lang('view_pages.account_no')</label>
                                        <input class="form-control form-control-sm" id="account_no" name="account_no" type="text" placeholder="@lang('view_pages.account_no')" required>
                                    </div>
                                    <div class="form-group col-lg-4 col-md-4">
                                        <label for="iban">@lang('view_pages.iban')</label>
                                        <input class="form-control form-control-sm" id="iban" name="iban" type="text" placeholder="@lang('view_pages.iban')" required>
                                    </div>
                                    <div class="form-group col-lg-4 col-md-4">
                                        <label for="bic">@lang('view_pages.bic')</label>
                                        <input class="form-control form-control-sm" id="bic" name="bic" type="text" placeholder="@lang('view_pages.bic')" required>
                                    </div>
                                    <div class="form-group col-md-12">
                                        <label for="billing_address">@lang('view_pages.billing_address')</label>
                                        <textarea class="form-control form-control-sm" id="billing_address" name="billing_address" rows="3" placeholder="@lang('view_pages.billing_address')" required></textarea>
                                    </div>
                                </div>
                                <div class="text-center">
                                    <button type="button" class="btn btn-secondary" onclick="prevStep(3)">@lang('view_pages.previous')</button>
                                    <button type="button" class="btn btn-primary" onclick="nextStep(3)">@lang('view_pages.next')</button>
                                </div>
                            </div>
                            <!-- Step 4 Owner Needed Documents -->
                            <div class="wizard-step" id="step-4" style="display: none;">
                                <h5 class="">@lang('view_pages.wizard4')</h5>
                                @foreach($needed_document as $key => $document)
                                    <div class="row">
                                        <div class="col-lg-12 col-md-12">
                                            <input type="hidden" name="needed_document[]" value="{{ $document->id }}">
                                            <p style="background:beige; margin-bottom:1rem;">{{ $key + 1 }}) Nom du document: {{ $document->name }}</p>
                                        </div>

                                        <div class="form-group col-lg-4 col-md-4">
                                            <label for="document{{ $key + 1 }}">Document <span class="text-danger">*</span></label>
                                            <input class="form-control form-control-sm" id="document{{ $key + 1 }}" name="document[{{ $key }}]" type="file" required>
                                        </div>

                                        @if($document->has_identify_number)
                                            <div class="form-group col-lg-4 col-md-4">
                                                <label for="identify_number{{ $key + 1 }}">Numéro d'identification <span class="text-danger">*</span></label>
                                                <input class="form-control form-control-sm" id="identify_number{{ $key + 1 }}" name="identify_number[{{ $key }}]" type="text" placeholder="{{ $document->identify_number_locale_key	 }}" required>
                                            </div>
                                        @endif

                                        @if($document['has_expiry_date'])
                                            <div class="form-group col-lg-4 col-md-4">
                                                <label for="expiry_date{{ $key + 1 }}">Date d'expiration <span class="text-danger">*</span></label>
                                                <input class="form-control form-control-sm" id="expiry_date{{ $key + 1 }}" name="expiry_date[{{ $key }}]" type="date" required>
                                            </div>
                                        @endif
                                    </div>
                                @endforeach

                                <div class="text-center">
                                    <button type="button" class="btn btn-secondary" onclick="prevStep(4)">Précédent</button>
                                    <button type="button" class="btn btn-dark btn-submit">Soumettre</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Include jQuery first, then Bootstrap JS -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/5.0.0-beta1/js/bootstrap.bundle.min.js"></script>
<script src="{{ asset_url('assets/vendor_components/bootstrap-datepicker/dist/js/bootstrap-datepicker.min.js') }}"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script src="{{ asset_url('assets/build/js/intlTelInput.js') }}"></script>

<script>
    var input = document.querySelector("#mobile");
    var default_country = "FR";
    // var default_country = "{{get_settings('default_country_code_for_mobile_app')}}";
    $( document ).ready(function() {
        console.log( default_country );
    });
    initializeIntlTelInput(input, default_country);
    // When the user selects a country, update the hidden dial_code field
    input.addEventListener("countrychange", function() {
        var dialCode = iti.getSelectedCountryData().dialCode;
        document.querySelector("#dial_code").value = "+" + dialCode;
    });
    // Optional: Initialize dial_code value on page load
    var initialDialCode = iti.getSelectedCountryData().dialCode;
    document.querySelector("#dial_code").value = "+" + initialDialCode;
</script>

<script>
    // Toggle password visibility
    document.getElementById('togglePassword').addEventListener('click', function () {
        const passwordField = document.getElementById('password');
        const icon = this.querySelector('i');
        if (passwordField.type === 'password') {
            passwordField.type = 'text';
            icon.classList.remove('fa-eye');
            icon.classList.add('fa-eye-slash');
        } else {
            passwordField.type = 'password';
            icon.classList.remove('fa-eye-slash');
            icon.classList.add('fa-eye');
        }
    });

    // Toggle confirm password visibility
    document.getElementById('toggleConfirmPassword').addEventListener('click', function () {
        const confirmPasswordField = document.getElementById('confirmPassword');
        const icon = this.querySelector('i');
        if (confirmPasswordField.type === 'password') {
            confirmPasswordField.type = 'text';
            icon.classList.remove('fa-eye');
            icon.classList.add('fa-eye-slash');
        } else {
            confirmPasswordField.type = 'password';
            icon.classList.remove('fa-eye-slash');
            icon.classList.add('fa-eye');
        }
    });
</script>
<script>
    let currentStep = 1;
    function nextStep(currentStep) {
        const currentStepDiv = document.getElementById(`step-${currentStep}`);
        const nextStepDiv = document.getElementById(`step-${currentStep + 1}`);
        if (validateStep(currentStep)) {
            currentStepDiv.style.display = 'none';
            nextStepDiv.style.display = 'block';
            document.getElementById(`step${currentStep}-nav`).classList.remove('active');
            document.getElementById(`step${currentStep + 1}-nav`).classList.add('active');
            currentStep++;
        }
    }
    function prevStep(currentStep) {
        const currentStepDiv = document.getElementById(`step-${currentStep}`);
        const prevStepDiv = document.getElementById(`step-${currentStep - 1}`);
        currentStepDiv.style.display = 'none';
        prevStepDiv.style.display = 'block';
        document.getElementById(`step${currentStep}-nav`).classList.remove('active');
        document.getElementById(`step${currentStep - 1}-nav`).classList.add('active');
        currentStep--;
    }
</script>
<script>
    // Validate fields in the current step
        function validateStep(step) {
            const stepDiv = document.getElementById(`step-${step}`);
            const inputs = stepDiv.querySelectorAll('input, select, textarea');
            let isValid = true;
            inputs.forEach(input => {
                if (!input.checkValidity()) {
                    setValidationError(input, input.validationMessage);
                    isValid = false;
                } else {
                    clearValidationError(input);
                }
            });
            return isValid;
        }
    // Validate fields in the current step

    // Form 1 Owner Details Validation
        document.getElementById('email').addEventListener('keyup', function () {
            const emailInput = this;
            const email = emailInput.value.trim();
            if (email === '') {
                setValidationError(emailInput, 'Email is required.');
                return;
            }
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailRegex.test(email)) {
                setValidationError(emailInput, "{{ __('view_pages.enter_valid_email') }}");
                return;
            }

            const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
            const checkOwnerEmailUrl = "{{ route('check-owner-email') }}";

            // Using jQuery AJAX
            $.ajax({
                url: checkOwnerEmailUrl,
                type: 'POST',
                headers: {
                    'X-CSRF-TOKEN': csrfToken
                },
                data: { email: email },
                dataType: 'json', // Expecting JSON response
                success: function (data) {
                    console.log(data);
                    if (data.exists) {
                        setValidationError(emailInput, "{{ __('view_pages.email_already_registered') }}");
                    } else {
                        clearValidationError(emailInput);
                    }
                },
                error: function (xhr, status, error) {
                    console.error('Error:', error);
                    setValidationError(emailInput, "{{ __('view_pages.error_while_validating_email') }}");
                }
            });
        });

        document.getElementById('mobile').addEventListener('input', function () {
            const mobileInput = this;
            const mobile = mobileInput.value.trim();
            const mobileRegex = /^[0-9]{6,14}$/;
            if (!mobileRegex.test(mobile)) {
                setValidationError(mobileInput, "Le numéro de mobile doit comporter de 6 à 14 chiffres et contenir uniquement des chiffres.");
            } else {
                clearValidationError(mobileInput);
            }
        });

        document.getElementById('password').addEventListener('input', function () {
            const passwordInput = this;
            const password = passwordInput.value;

            // Check password length (minimum 8 characters)
            if (password.length < 8) {
                setValidationError(passwordInput, "Le mot de passe doit comporter au moins 8 caractères.");
            } else {
                clearValidationError(passwordInput);
            }

            // Check if the confirm password matches
            const confirmPasswordInput = document.getElementById('confirmPassword');
            if (confirmPasswordInput.value && confirmPasswordInput.value !== password) {
                setValidationError(confirmPasswordInput, "Les mots de passe ne correspondent pas.");
            } else {
                clearValidationError(confirmPasswordInput);
            }
        });

        document.getElementById('confirmPassword').addEventListener('input', function () {
            const confirmPasswordInput = this;
            const password = document.getElementById('password').value;
            const confirmPassword = confirmPasswordInput.value;

            // Check if confirm password matches the password
            if (confirmPassword !== password) {
                setValidationError(confirmPasswordInput, "Les mots de passe ne correspondent pas.");
            } else {
                clearValidationError(confirmPasswordInput);
            }
        });
    // Form 1 Owner Details Validation

    // Form 2 Company Details Validation
        document.getElementById('companyName').addEventListener('input', function () {
            const companyNameInput = this;
            const companyName = companyNameInput.value.trim();
            if (!companyName) {
                setValidationError(companyNameInput, "Le nom de l’entreprise est requis.");
            } else {
                clearValidationError(companyNameInput);
            }
        });

        document.getElementById('serviceLocation').addEventListener('change', function () {
            const serviceLocation = this;
            if (!serviceLocation.value) {
                setValidationError(serviceLocation, "Veuillez sélectionner un emplacement de service.");
            } else {
                clearValidationError(serviceLocation);
            }
        });

        document.getElementById('companyType').addEventListener('change', function () {
            const companyTypeInput = this;
            if (!companyTypeInput.value) {
                setValidationError(companyTypeInput, "Veuillez sélectionner un type d'entreprise.");
            } else {
                clearValidationError(companyTypeInput);
            }
        });

        document.getElementById('sirenNumber').addEventListener('input', function () {
            const sirenNumberInput = this;
            const sirenNumber = sirenNumberInput.value.trim();
            if (!sirenNumber) {
                setValidationError(sirenNumberInput, "Le numéro de sirène est requis.");
            } else {
                clearValidationError(sirenNumberInput);
            }
        });

        document.getElementById('company_email').addEventListener('keyup', function () {
            const companyEmailInput = this;
            const email = companyEmailInput.value.trim();
            if (email === '') {
                setValidationError(companyEmailInput, "Un e-mail est requis.");
                return;
            }
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailRegex.test(email)) {
                setValidationError(companyEmailInput, "Veuillez saisir une adresse e-mail d'entreprise valide.");
                return;
            }

            const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
            const checkCompanyEmailUrl = "{{ route('check-company-email') }}";

            // Using jQuery AJAX
            $.ajax({
                url: checkCompanyEmailUrl,
                type: 'POST',
                headers: {
                    'X-CSRF-TOKEN': csrfToken
                },
                data: { email: email },
                dataType: 'json', // Expecting JSON response
                success: function (data) {
                    if (data.exists) {
                        setValidationError(companyEmailInput, "Cet e-mail est déjà enregistré.");
                    } else {
                        clearValidationError(companyEmailInput);
                    }
                },
                error: function (xhr, status, error) {
                    console.error('Error:', error);
                    setValidationError(companyEmailInput, "Une erreur s'est produite lors de la validation de l'e-mail.");
                }
            });
        });

        document.getElementById('address').addEventListener('input', function () {
            const addressInput = this;
            const address = addressInput.value.trim();
            if (!address) {
                setValidationError(addressInput, "Le champ d'adresse est obligatoire.");
            } else {
                clearValidationError(addressInput);
            }
        });
    // Form 2 Company Details Validation

    // Form 3 Bank Details Validation
        document.getElementById('accountHolderName').addEventListener('input', function () {
            const accountHolderName = this;
            const holderName = accountHolderName.value.trim();
            if (holderName && !holderName) {
                setValidationError(accountHolderName, "Le nom du titulaire du compte est requis.");
            } else {
                clearValidationError(accountHolderName);
            }
        });
        document.getElementById('bankName').addEventListener('input', function () {
            const bankName = this;
            const bank_name = bankName.value.trim();
            if (!bank_name) {
                setValidationError(bankName, "Le nom de la banque est requis.");
            } else {
                clearValidationError(bankName);
            }
        });
        
        document.getElementById('account_no').addEventListener('input', function () {
            const accountNo = this;
            const account_no = accountNo.value.trim();
            if (!account_no) {
                setValidationError(accountNo, "Le numéro de compte est requis.");
            } else {
                clearValidationError(accountNo);
            }
        });
        document.getElementById('iban').addEventListener('input', function () {
            const iban = this;
            const iban_no = iban.value.trim();
            if (!iban_no) {
                setValidationError(iban, "Le numéro IBAN est requis.");
            } else {
                clearValidationError(iban);
            }
        });
        document.getElementById('bic').addEventListener('input', function () {
            const bic = this;
            const bic_no = bic.value.trim();
            if (!bic_no) {
                setValidationError(bic, "Le numéro BIC est requis.");
            } else {
                clearValidationError(bic);
            }
        });
        document.getElementById('billing_address').addEventListener('input', function () {
            const billingAddress = this;
            const billing_address = billingAddress.value.trim();
            if (!billing_address) {
                setValidationError(billingAddress, "L'adresse de facturation est requise.");
            } else {
                clearValidationError(billingAddress);
            }
        });
    // Form 3 Bank Details Validation
    
    // Form 4 Documents Validation
        @foreach($needed_document as $key => $document)
            document.getElementById('document{{ $key + 1 }}').addEventListener('change', function () {
                const imageInput = this;
                const file = imageInput.files[0];
                if (!file) {
                    setValidationError(imageInput, "Veuillez télécharger une photo/image du document.");
                    return;
                }
                const validTypes = ['image/jpeg', 'image/png', 'application/pdf'];
                if (!validTypes.includes(file.type)) {
                    setValidationError(imageInput, "Seuls les formats JPEG ou PNG sont autorisés.");
                } else {
                    clearValidationError(imageInput);
                }
            });

            @if($document->has_identify_number)
                document.getElementById('identify_number{{ $key + 1 }}').addEventListener('input', function () {
                    const identifyNumberInput = this;
                    const identifyNumber = identifyNumberInput.value.trim();
                    if (!identifyNumber) {
                        setValidationError(identifyNumberInput, "Identification number is required.");
                    } else {
                        clearValidationError(identifyNumberInput);
                    }
                });
            @endif

            @if($document['has_expiry_date'])
                document.getElementById('expiry_date{{ $key + 1 }}').addEventListener('input', function () {
                    const expiryDateInput = this;
                    const expiryDate = expiryDateInput.value.trim();
                    if (!expiryDate) {
                        setValidationError(expiryDateInput, "La date d'expiration est requise.");
                    } else {
                        clearValidationError(expiryDateInput);
                    }
                });
            @endif
        @endforeach
    // Form 4 Documents Validation

    // Utility to set validation error
        function setValidationError(input, message) {
            const errorElement = input.nextElementSibling;
            if (!errorElement || !errorElement.classList.contains('invalid-feedback')) {
                const errorDiv = document.createElement('div');
                errorDiv.className = 'invalid-feedback';
                errorDiv.textContent = message;
                input.classList.add('is-invalid');
                input.insertAdjacentElement('afterend', errorDiv);
            } else {
                errorElement.textContent = message;
            }
        }
    // Utility to set validation error

    // Utility to clear validation error
        function clearValidationError(input) {
            const errorElement = input.nextElementSibling;
            if (errorElement && errorElement.classList.contains('invalid-feedback')) {
                errorElement.remove();
            }
            input.classList.remove('is-invalid');
            input.classList.add('is-valid');
        }
    // Utility to clear validation error

    // Validation for required fields
        function validateRequiredFields() {
            let isValid = true;
            // Check each required input field
            document.querySelectorAll('input[required], select[required]').forEach(input => {
                if (!input.value.trim()) {
                    setValidationError(input, `${input.getAttribute('name')} is required.`);
                    isValid = false;
                } else {
                    clearValidationError(input);
                }
            });
            return isValid;
        }
    // Validation for required fields
</script>

<script src="https://www.google.com/recaptcha/api.js?render=6LdIfOsqAAAAAFY5Vcqu_1hqQ1yFjgm1d_nT0YT4"></script>
<script>
    $(document).ready(function () {
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        $('.btn-submit').on('click', function (event) {
            event.preventDefault();
            const form = $('#wizardForm');

            if (!validateRequiredFields()) {
                swal({
                    title: "{{ __('view_pages.fill_required_fields') }}",
                    icon: "warning",
                    buttons: false,
                });
                return;
            }

            grecaptcha.ready(function () {
                grecaptcha.execute('6LdIfOsqAAAAAFY5Vcqu_1hqQ1yFjgm1d_nT0YT4', { action: 'submit' }).then(function (token) {
                    const formData = new FormData(form[0]);
                    formData.append('g-recaptcha-response', token);
                    
                    $('#my-pre-loader').show();

                    $.ajax({
                        url: form.attr('action'),
                        type: 'POST',
                        data: formData,
                        processData: false,
                        contentType: false,
                        success: function (data) {
                            console.log(data);
                            $('#my-pre-loader').hide();
                            swal({
                                title: data.message,
                                icon: data.status === 'success' ? "success" : "error",
                                buttons: true,
                            }).then(() => {
                                window.location.href = "owners/waiting_owners";
                            });
                        },
                        error: function (xhr) {
                            $('#my-pre-loader').hide();
                            let errorMessage = "{{ __('error_messages.please_try_again') }}";
                            if (xhr.responseJSON && xhr.responseJSON.message) {
                                errorMessage = xhr.responseJSON.message;
                            }
                            swal({
                                title: errorMessage,
                                icon: "error",
                                buttons: true,
                            }).then(() => {
                                let areaId = form.data('area-id');
                                window.location.href = "/owners/create/" + areaId;
                            });
                        }
                    });
                });
            });
        });
    });
</script>
@endsection
