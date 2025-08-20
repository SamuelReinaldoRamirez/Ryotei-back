<!DOCTYPE html>
<html lang="{{ config('app.locale') }}">
    <head>
        <meta charset="utf-8" />
        <title>@lang('view_pages.admin_login')</title>
        <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no" />
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <!-- <meta content="A fully featured admin theme which can be used to build CRM, CMS, etc." name="description" /> -->
        <!-- <meta content="Coderthemes" name="author" /> -->
        <meta http-equiv="X-UA-Compatible" content="IE=edge" />
        <!-- App favicon -->
        <!-- <link rel="shortcut icon" href="{{ asset('assets/images/favicon.png') }}"> -->
        <link rel="shortcut icon" href="{{ fav_icon() ?? asset('public/assets/images/favicon.ico') }}">
        <!-- Bootstrap 4.0-->
        <link rel="stylesheet" href="{{ asset('public/assets/vendor_components/bootstrap/dist/css/bootstrap.min.css') }}">
        <!-- Bootstrap extend-->
        <link rel="stylesheet" href="{{ asset('public/assets/css/bootstrap-extend.css') }}">
        <!-- Theme style -->
        <link rel="stylesheet" href="{{ asset('public/assets/css/master_style.css') }}">
        <!-- Fab Admin skins -->
        <link rel="stylesheet" href="{{ asset('public/assets/css/skins/_all-skins.css') }}">
        <link rel="stylesheet" href="{!! asset('public/assets/vendor_components/jquery-toast-plugin-master/src/jquery.toast.css') !!}">
        <!-- @php 
        $app_for = config('app.app_for');
        @endphp
        @if($app_for == 'taxi')
        @php $image = asset('public/assets/images/taxi.jpeg'); @endphp
        @elseif($app_for == 'delivery')
        @php $image = asset('public/assets/images/delivery.jpg'); @endphp
        @else
        @php $image = asset('public/assets/images/bgg.png'); @endphp
        @endif -->
        @php
        $app_for = config('app.app_for');
        @endphp
        @if($app_for == 'taxi')
        @php $image = asset_url('assets/images/bg-.jpg'); @endphp
        @elseif($app_for == 'delivery')
        @php $image = asset_url('assets/images/delivery.jpg'); @endphp
        @else
        @php $image = asset_url('assets/images/bgg.png'); @endphp
        @endif
        <style>
            .error-style {
                list-style: none;
                color: red;
                text-align: center;
                /* margin-top: 12%; */
                /* margin-top: 20%; */
                padding: 0;
                font-size: 15px !important;
                background: bisque !important;
                text-transform: capitalize;
            }
            body {
                background-image:linear-gradient(90deg, rgba(0, 0, 0, 0.5), rgba(0, 0, 0, 0.8)), url( '{{ login_bg() ??  $image}}' ) !important;
                background-size: cover !important;
            }
        </style>
        <style>
            #otpInputs {
                display: flex;
                justify-content: center;
                gap: 10px;
            }
            .otp-input {
                width: 100%;
                height: 40px;
                font-size: 20px;
                text-align: center;
                border: 2px solid #ccc;
                border-radius: 5px;
                -moz-appearance: textfield; /* Firefox */
            }
            .otp-input::-webkit-outer-spin-button,
            .otp-input::-webkit-inner-spin-button {
                -webkit-appearance: none;
                margin: 0;
            }
            .input-group-text {
                cursor: pointer;
                background: #fff;
                border-left: none;
            }
            .input-group .form-control {
                border-right: none;
            }
        </style>
        <!-- customise toaster -->
        <style>
            .jq-toast-wrap {
                width: 50%;
            }
        </style>
        <!-- customise toaster -->
        <style>
            [type="checkbox"]+label:before, [type="checkbox"]:not(.filled-in)+label:after {
                content: "";
                position: absolute;
                top: 0;
                left: 0;
                width: 18px;
                height: 18px;
                z-index: 0;
                border: 2px solid #ffffff;
                border-radius: 1px;
                margin-top: 2px;
                -webkit-transition: 0.2s;
                -o-transition: 0.2s;
                transition: 0.2s;
            }
        </style>
    </head>
    <body class="hold-transition login-page">
        <div class="container h-p100">
            <div class="row align-items-center justify-content-md-center h-p100">
                <div class="col-lg-4 col-md-2 col-12 d-none d-md-block">
                <!-- <img src="http://localhost/tagyourtaxi/future/public/assets/images/left.svg" alt=""> -->
                </div>
                <div class="col-lg-4 col-md-8 col-12">
                    <div class="login-box" style="box-shadow: rgba(50, 50, 93, 0.25) 0px 50px 100px -20px, rgba(0, 0, 0, 0.3) 0px 30px 60px -30px, rgba(10, 37, 64, 0.35) 0px -2px 6px 0px inset;">
                        <div class="login-box-body text-center" style="border-radius:20px;border: 1px solid #000000;">
                            
                            <div class="print-error-msg" style="position: relative;right: 0;left: 0;">
                                <ul class="error-style"></ul>
                            </div>

                            <img style="max-width: 200px; border: 1px solid black; border-radius: 5px;" src="{{ fav_icon() ?? asset('public/images/favicon.png') }}" alt="">

                            <h3 class="text-center text-white">@lang('view_pages.admin_panel')</h3>
                            <p class="login-box-msg"></p>

                            <form class="login_form" id="form" enctype="multipart/form-data">
                                <div class="col-12 form-group has-feedback text-white" style="display:flex;margin-bottom:15px;padding:0px;">
                                    <div class="col-md-11 mx-auto p-0 login-email">
                                        <input type="email" style="border-radius:none;" class="form-control rounded"
                                            name="email" id="emailaddress" required="" placeholder="Email" maxlength="74"
                                            data-validation="required length email" data-validation-length="8-74"
                                            data-validation-error-msg-email="Please enter valid email address">
                                    </div>
                                    <span class="text-danger">{{ $errors->first('email') }}</span>
                                </div>

                                <div class="col-12 form-group has-feedback text-white" style="display:flex; margin-bottom:10px; padding:0px; position: relative;">
                                    <div class="col-md-11 mx-auto text-center p-0 login-email">
                                        <input type="password" name="password" required="" id="password" class="form-control rounded" 
                                            placeholder="Password" maxlength="30" data-validation="required length" 
                                            data-validation-length="8-30" 
                                            data-validation-error-msg-length="Password should have at least 8 characters.">
                                        <span class="text-danger">{{ $errors->first('password') }}</span>
                                    </div>
                                    <i id="togglePassword" class="fa fa-eye" style="position: absolute; right: 10%; top: 28px; transform: translateY(-50%); cursor: pointer; color: black;"></i>
                                </div>

                                <!-- <div class="col-12 mx-auto mx-auto text-center p-0" style="display:flex;align-items:center;">
                                    <div class="col-6">
                                        <div class="checkbox">
                                            <input type="checkbox" id="basic_checkbox_1">
                                            <label for="basic_checkbox_1">@lang('view_pages.remember_me')</label>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <a href="" data-toggle="modal" data-target="#forgot-password-modal" class="btn" style="float:right;padding:0px;">@lang('view_pages.forgot_password')</a>
                                    </div>
                                </div> -->

                                <div class="col-12 mx-auto mx-auto text-center p-0" style="display:flex;align-items:center;">
                                    <div class="col-6">
                                        <div class="checkbox">
                                            <input type="checkbox" id="basic_checkbox_1">
                                            <label for="basic_checkbox_1" style="color:white !important">@lang('view_pages.remember_me')</label>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <a href="" data-toggle="modal" data-target="#forgot-password-modal" class="btn" style="padding:0px;">@lang('view_pages.forgot_password')</a>
                                    </div>
                                </div>
                                <!-- /.col -->
                                <div class="col-md-12 mx-auto text-center p-0">
                                    <div class="col-12 text-center login-btn">
                                        <button class="btn btn-info btn-block margin-top-10 submit_button" type="submit">@lang('view_pages.sign_in')</button>
                                    </div>
                                    <!-- /.col -->
                                </div>
                            </form>
                        </div>
                        <!-- /.login-box-body -->
                    </div>
                    <!-- /.login-box -->
                </div>
                <div class="col-lg-4 col-md-2 col-12"></div>
            </div>
        </div>

        <div class="modal fade" id="forgot-password-modal" tabindex="-1" role="dialog" aria-labelledby="forgot-password-modal" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content" style="border-radius: 10px; border:2px solid orange;">
                    <div class="modal-header">
                        <h2 class="modal-title tb" style="color:#dd7a05" id="forgotPasswordLabel">@lang('view_pages.forgot_password')</h2>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>

                    <div class="modal-body">
                        <!-- Step 1: Email Form -->
                        <form id="emailForm" style="display: block;">
                            @csrf
                            <p style="font-weight: bold;">@lang('view_pages.please_enter_registered_email')</p>
                            <div class="form-group">
                                <label for="email">@lang('view_pages.Email Address')</label>
                                <input type="email" id="email" class="form-control" placeholder="@lang('view_pages.Email Address')" required>
                                <small id="emailError" class="text-danger"></small> <!-- Error Message -->
                            </div>
                            <div class="modal-footer" style="display:flex; padding:0px;">
                                <button type="button" class="btn btn-default tb" data-dismiss="modal">@lang('view_pages.close')</button>
                                <button type="button" class="btn btn-primary tb" id="sendOtpButton" disabled>@lang('view_pages.send_otp')</button>
                            </div>
                        </form>

                        <!-- Step 2: OTP & Reset Password Form (Hidden Initially) -->
                        <form id="otpForm" style="display: none;">
                            @csrf
                            <p style="font-weight: bold;">@lang('view_pages.enter_otp_sent_to_email')</p>
                            <div class="form-group">
                                <label for="otp">OTP</label>
                                <div id="otpInputs" style="display: flex; gap: 10px;">
                                    <input type="number" class="otp-input" maxlength="1">
                                    <input type="number" class="otp-input" maxlength="1">
                                    <input type="number" class="otp-input" maxlength="1">
                                    <input type="number" class="otp-input" maxlength="1">
                                    <input type="number" class="otp-input" maxlength="1">
                                    <input type="number" class="otp-input" maxlength="1">
                                </div>
                                <input type="hidden" id="otp" name="otp"> <!-- Hidden field to store final OTP -->
                                <small id="otpError" class="text-danger"></small>
                            </div>
                            <div class="form-group">
                                <label for="newPassword">@lang('view_pages.new_password')</label>
                                <div class="input-group">
                                    <input type="password" id="newPassword" class="form-control" placeholder="@lang('view_pages.new_password')" required>
                                    <div class="input-group-append">
                                        <span class="input-group-text" onclick="togglePassword('newPassword', 'newPasswordIcon')">
                                            <i id="newPasswordIcon" class="fa fa-eye"></i>
                                        </span>
                                    </div>
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="confirmPassword">@lang('view_pages.confirm_password')</label>
                                <div class="input-group">
                                    <input type="password" id="confirmPassword" class="form-control" placeholder="@lang('view_pages.confirm_password')" required>
                                    <div class="input-group-append">
                                        <span class="input-group-text" onclick="togglePassword('confirmPassword', 'confirmPasswordIcon')">
                                            <i id="confirmPasswordIcon" class="fa fa-eye"></i>
                                        </span>
                                    </div>
                                </div>
                                <small id="passwordError" class="text-danger"></small>
                            </div>
                            <div class="modal-footer" style="display:flex; padding:0px;">
                                <button type="button" class="btn btn-default tb" data-dismiss="modal">@lang('view_pages.close')</button>
                                <button type="button" class="btn btn-success tb" id="resetPasswordButton">@lang('view_pages.reset_password')</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div> 
        <!-- jQuery 3 -->
        <script src="{{ asset('public/assets/vendor_components/jquery/dist/jquery.min.js') }}"></script>
        <!-- Bootstrap 4.0-->
        <script src="{{ asset('public/assets/vendor_components/bootstrap/dist/js/bootstrap.min.js') }}"></script>
        <!-- App js -->
        <script src="{{ asset('public/assets/js/jquery.form-validator.js') }}"></script>
        <script src="{{ asset('public/js/login.js') }}"></script>
        <script src="{{asset_url('assets/vendor_components/jquery-toast-plugin-master/src/jquery.toast.js')}}"></script>
        <script src="{{asset_url('assets/js/pages/toastr.js')}}"></script>

        <?php if (session()->has('success')) { $alertMessage = session()->get('success'); ?>
            <script>
                var alertMessage = "<?php echo $alertMessage; ?>";
                $.toast({
                    heading: '',
                    text: alertMessage,
                    position: 'top-right',
                    loaderBg: '#5ba035',
                    icon: 'success',
                    // hideAfter: 5000,
                    hideAfter: false,
                    stack: 1
                });
            </script>
        <?php } ?>

        <script>
            document.getElementById("togglePassword").addEventListener("click", function() {
                var passwordField = document.getElementById("password");
                var icon = this;
                if (passwordField.type === "password") {
                    passwordField.type = "text";
                    icon.classList.remove("fa-eye");
                    icon.classList.add("fa-eye-slash");
                } else {
                    passwordField.type = "password";
                    icon.classList.remove("fa-eye-slash");
                    icon.classList.add("fa-eye");
                }
            });
        </script>

        <script>
            $(document).ready(function () {
                $("#email").on("keyup", function () {
                    let emailInput = $(this);
                    let email = emailInput.val().trim();
                    let emailError = $("#emailError");
                    let sendOtpButton = $("#sendOtpButton");

                    emailError.text(""); // Clear previous errors
                    sendOtpButton.prop("disabled", true); // Disable button initially

                    // Email validation regex
                    let emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

                    if (email === "") {
                        emailError.text("@lang('view_pages.email_required')");
                        return;
                    }

                    if (!emailPattern.test(email)) {
                        emailError.text("@lang('view_pages.enter_valid_email')");
                        return;
                    }

                    const checkOwnerEmailUrl = "{{ route('check-owner-email') }}";

                    // AJAX Request to check if email exists in the database
                    $.ajax({
                        url: checkOwnerEmailUrl,
                        type: "POST",
                        data: {
                            email: email,
                            _token: $("input[name='_token']").val()
                        },
                        success: function (response) {
                            console.log(response);
                            if (!response.exists) {
                                emailError.text("@lang('view_pages.email_not_registered')");
                            } else {
                                emailError.text("");
                                sendOtpButton.prop("disabled", false);
                            }
                        },
                        error: function () {
                            emailError.text("@lang('view_pages.error_validating_email')");
                        }
                    });
                });

                // **Step 1: Send OTP**
                $("#sendOtpButton").click(function (e) {
                    e.preventDefault();

                    let email = $("#email").val().trim();
                    let emailError = $("#emailError");

                    if (email === "") {
                        emailError.text("@lang('view_pages.email_required')");
                        return;
                    }
                    const sendMailOTP = "{{ url('api/v1/send-mail-otp') }}";

                    $.ajax({
                        url: sendMailOTP,
                        type: "POST",
                        data: {
                            email: email,
                            _token: $("input[name='_token']").val()
                        },
                        beforeSend: function () {
                            $("#sendOtpButton").prop("disabled", true).text("Sending...");
                            $("#sendOtpButton").prop("disabled", true).text("Sending...");
                        },
                        success: function (response) {
                            if (response.success) {
                                $.toast({
                                    heading: 'Success',
                                    text: "@lang('view_pages.otp_has_sent_your_email')",
                                    position: 'top-right',
                                    loaderBg: '#ff6849',
                                    icon: 'success',
                                    hideAfter: 5000,
                                    stack: 1
                                });
                                // Hide Email Form and Show OTP Form
                                $("#emailForm").hide();
                                $("#otpForm").show();
                            } else {
                                emailError.text("@lang('view_pages.failed_send_OTP_try_again')");
                            }
                        },
                        error: function () {
                            emailError.text("@lang('view_pages.an_error_occurred_while_sending_the_OTP')");
                        },
                        complete: function () {
                            $("#sendOtpButton").prop("disabled", false).text("@lang('view_pages.send_otp')");
                        }
                    });
                });

                // **Step 2: Verify OTP and Reset Password**
                $("#resetPasswordButton").click(function (e) {
                    e.preventDefault();

                    let otp = $("#otp").val().trim();
                    let newPassword = $("#newPassword").val().trim();
                    let confirmPassword = $("#confirmPassword").val().trim();
                    let otpError = $("#otpError");
                    let passwordError = $("#passwordError");

                    otpError.text("");
                    passwordError.text("");

                    if (otp === "") {
                        otpError.text("@lang('view_pages.OTP_required')");
                        return;
                    }

                    if (newPassword.length < 6) {
                        passwordError.text("@lang('view_pages.password_must_be_at_least_characters')");
                        return;
                    }

                    if (newPassword !== confirmPassword) {
                        passwordError.text("@lang('view_pages.passwords_do_not_match')");
                        return;
                    }

                    const resetPasswordUrl = "{{ url('reset-password') }}";

                    $.ajax({
                        url: resetPasswordUrl,
                        type: "POST",
                        data: {
                            email: $("#email").val(),
                            otp: otp,
                            newPassword: newPassword,
                            _token: $("input[name='_token']").val()
                        },
                        beforeSend: function () {
                            $("#resetPasswordButton").prop("disabled", true).text("@lang('view_pages.resetting')");
                        },
                        success: function (response) {
                            if (response.success) {
                                // Show success toaster
                                $.toast({
                                    heading: 'Success',
                                    text: "@lang('view_pages.password_reset_successfully')",
                                    position: 'top-right',
                                    loaderBg: '#ff6849',
                                    icon: 'success',
                                    hideAfter: 5000,
                                    stack: 1
                                });

                                // Refresh page after a short delay to close the modal
                                setTimeout(() => {
                                    location.reload();
                                }, 2000);
                            } else {
                                // Show error toaster
                                $.toast({
                                    heading: 'Error',
                                    text: response.message || 'Failed to reset password. Please try again.',
                                    position: 'top-right',
                                    loaderBg: '#ff6849',
                                    icon: 'error',
                                    hideAfter: 5000,
                                    stack: 1
                                });
                            }
                        },
                        error: function () {
                            $.toast({
                                heading: 'Error',
                                text: 'An error occurred while processing your request. Please try again.',
                                position: 'top-right',
                                loaderBg: '#ff6849',
                                icon: 'error',
                                hideAfter: 5000,
                                stack: 1
                            });
                        },
                        complete: function () {
                            $("#resetPasswordButton").prop("disabled", false).text("@lang('view_pages.reset_password')");
                        }
                    });
                });
            });
        </script>

        <script>
            $(document).ready(function () {
                $(".otp-input:first").focus();

                const otpInputs = $(".otp-input");
                otpInputs.on("input", function () {
                    let currentInput = $(this);
                    let nextInput = currentInput.next(".otp-input");
                    if (currentInput.val().length === 1 && nextInput.length) {
                        nextInput.focus();
                    }
                    updateHiddenOTP();
                });
                otpInputs.on("keydown", function (e) {
                    let currentInput = $(this);
                    let prevInput = currentInput.prev(".otp-input");

                    if (e.key === "Backspace" && currentInput.val() === "" && prevInput.length) {
                        prevInput.focus();
                    }
                });
                function updateHiddenOTP() {
                    let otpValue = "";
                    otpInputs.each(function () {
                        otpValue += $(this).val();
                    });
                    $("#otp").val(otpValue);
                }
                $('#forgot-password-modal').on('shown.bs.modal', function () {
                    $(".otp-input:first").focus();
                });
            });
        </script>
    </body>
</html>