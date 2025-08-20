<!DOCTYPE html>
<html lang="{{ config('app.locale') }}">
    <head>
        <meta charset="utf-8" />
        <title>@lang('view_pages.admin_login')</title>
        <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no" />
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <meta content="A fully featured admin theme which can be used to build CRM, CMS, etc." name="description" />
        <meta content="Coderthemes" name="author" />
        <meta http-equiv="X-UA-Compatible" content="IE=edge" />
        <!-- App favicon -->
        <link rel="shortcut icon" href="{{ fav_icon() ?? asset_url('assets/images/favicon.ico') }}">
        <!-- Bootstrap 4.0-->
        <link rel="stylesheet" href="{{ asset_url('assets/vendor_components/bootstrap/dist/css/bootstrap.min.css') }}">
        <!-- Bootstrap extend-->
        <link rel="stylesheet" href="{{ asset_url('assets/css/bootstrap-extend.css') }}">
        <!-- Theme style -->
        <link rel="stylesheet" href="{{ asset_url('assets/css/master_style.css') }}">
        <!-- Fab Admin skins -->
        <link rel="stylesheet" href="{{ asset_url('assets/css/skins/_all-skins.css') }}">
        <link href="{!! asset_url('assets/vendor_components/jquery-toast-plugin-master/src/jquery.toast.css') !!}" rel="stylesheet">
        
        @php  $app_for = config('app.app_for'); @endphp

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
                margin-top: 12%;
                /* margin-top: 20%; */
                padding: 0;
            }
            body {
                background-image:linear-gradient(90deg, rgba(0, 0, 0, 0.5), rgba(0, 0, 0, 0.8)), url( '{{ login_bg() ??  $image}}' ) !important;
                background-size: cover !important;
            }
        </style>
        <style>
            .login-box-body {
                border: 1px solid #000000;
                max-height: 95vh;
                padding: 15px;
                overflow-y: auto;  /* This ensures only vertical scrolling */
                scrollbar-width: thin; /* For Firefox */
                scrollbar-color: #dd7a05 #e0e0e0; /* Scrollbar color for Firefox */
                background: #ffffffba;
            }
            /* For Webkit browsers like Chrome, Safari */
            .login-box-body::-webkit-scrollbar {
                width: 10px;
            }

            .login-box-body::-webkit-scrollbar-thumb {
                background-color: #dd7a05;
                border-radius: 15px;
            }

            .login-box-body::-webkit-scrollbar-track {
                background-color: #e0e0e0;
                border-radius: 15px;
            }
        </style>
    </head>
    <body class="hold-transition login-page">
        <div class="container h-p100" style="padding:15px !important;">
            <div id="my-pre-loader" style="display: none;">
                <div class="my-loader-spinner"></div>
            </div>
            <div class="row" style="max-height: 100% !important;">
                <div class="col-lg-3 col-md-3 col-12"></div>
                
                <div class="col-lg-6 col-md-6 col-12">
                    <div class="login-box-body">
                        
                        @if(count($ownerDocuments) <= 0) 
                        <div class="text-center">
                            <h3 class="text-center" style="color:#000000">Your Account Is Suspended & Document approival is pending.</h3>
                            <a class="text-center text-info" href="{{url('login')}}">Login Page</a>
                        </div>
                        @else
                            <h3 class="text-center">Upload Documents</h3>
                            <form action="{{ route('submit-re-upload-documents') }}" method="POST" enctype="multipart/form-data" >
                                @csrf
                                <input type="hidden" value="{{ $owner_id }}" name="owner_id">
                                @foreach($ownerDocuments as $key => $document)
                                    <div class="row">
                                        <div class="col-lg-12 col-md-12">
                                            <p></p>
                                            <input type="hidden" name="owner_documents[]" value="{{ $document->document_id }}">
                                            <p style="background: beige; margin-bottom: 1rem; padding: 10px; border: 1px solid #dd7a05;; border-radius: 5px; font-weight: 700;">{{ $key + 1 }}) &nbsp;&nbsp; {{ $document->name }}</p>
                                        </div>
                                        @php
                                            $myFile = '';
                                            if($document->image){
                                                $ownerDoc = $document->image;

                                                if (Str::endsWith($ownerDoc, ['.pdf'])) {
                                                    $myFile = $ownerDoc ? asset('public/assets/img/pdf-icon.png') : '';
                                                } else {
                                                    $myFile = $ownerDoc ? env('IMAGE_URL') . $ownerDoc : '';
                                                }
                                            }
                                        @endphp
                                        <div class="col-lg-12 col-md-12">
                                            <div class="form-group" style="margin-bottom: 1rem;">
                                                <label for="document{{ $key + 1 }}">Document <span class="text-danger">*</span></label>
                                                <input class="form-control form-control-sm" id="document{{ $key + 1 }}" name="document[{{ $key }}]" type="file" onchange="previewImage(event, {{ $key + 1 }})">
                                                <!-- Image Preview -->
                                                <div id="imagePreview{{ $key + 1 }}" class="mt-2" style="">
                                                    <img id="previewImg{{ $key + 1 }}" src="{{ $myFile }}" alt="Image Preview" class="img-fluid" style="width: 100px;border-radius: 5px;border: 1px solid black;"/>
                                                </div>
                                            </div>
                                        </div>

                                        @if($document->has_identify_number)
                                            <div class="col-lg-12 col-md-12">
                                                <div class="form-group" style="margin-bottom: 1rem;">
                                                    <label for="identify_number{{ $key + 1 }}">Numéro d'identification <span class="text-danger">*</span></label>
                                                    <input class="form-control form-control-sm" id="identify_number{{ $key + 1 }}" name="identify_number[{{ $key }}]" type="text" value="{{ $document->identify_number }}">
                                                </div>
                                            </div>
                                        @endif

                                        @if($document->has_expiry_date)
                                            <div class="col-lg-12 col-md-12">
                                                <div class="form-group" style="margin-bottom: 1rem;">
                                                    <label for="expiry_date{{ $key + 1 }}">Expiration Date <span class="text-danger">*</span></label>
                                                    <input class="form-control form-control-sm" id="expiry_date{{ $key + 1 }}" name="expiry_date[{{ $key }}]" type="date" value="{{ $document->expiry_date }}">
                                                </div>
                                            </div>
                                        @endif
                                    </div>
                                @endforeach
                                <div class="col-12 text-center login-btn">
                                    <button class="btn btn-info btn-block margin-top-10" style="border:1px solid #000000;padding:0.5rem !important;font-size:15px;" type="submit">Submit</button>
                                </div>
                            </form>
                        @endif
                    </div>
                </div>

                <div class="col-lg-3 col-md-3 col-12"></div>
            </div>
        </div>

        <!-- jQuery 3 -->
        <script src="{{ asset_url('assets/vendor_components/jquery/dist/jquery.min.js') }}"></script>
        <!-- Bootstrap 4.0-->
        <script src="{{ asset_url('assets/vendor_components/bootstrap/dist/js/bootstrap.min.js') }}"></script>
        <!-- App js -->
        <script src="{{ asset_url('assets/js/jquery.form-validator.js') }}"></script>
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
                    hideAfter: 5000,
                    stack: 1
                });
            </script>
        <?php } ?>

        <script>
            function previewImage(event, key) {
                const file = event.target.files[0];
                const previewDiv = document.getElementById('imagePreview' + key);
                const previewImg = document.getElementById('previewImg' + key);
                if (file) {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        previewImg.src = e.target.result;
                        previewDiv.style.display = 'block'; // Show the preview
                    };
                    reader.readAsDataURL(file);
                } else {
                    previewDiv.style.display = 'none'; // Hide the preview if no file is selected
                }
            }
        </script>
    </body>
</html>