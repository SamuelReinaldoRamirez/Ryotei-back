<!-- jQuery 3 -->
<script src="{{asset_url('assets/vendor_components/jquery/dist/jquery.js')}}"></script>

<!-- jQuery UI 1.11.4 -->
<script src="{{asset_url('assets/vendor_components/jquery-ui/jquery-ui.js')}}"></script>

<!-- Resolve conflict in jQuery UI tooltip with Bootstrap tooltip -->
<script>
    $.widget.bridge('uibutton', $.ui.button);
</script>

<!-- popper -->
<script src="{{asset_url('assets/vendor_components/popper/dist/popper.min.js') }}"></script>

<!-- Bootstrap 4.0-->
<script src="{{asset_url('assets/vendor_components/bootstrap/dist/js/bootstrap.js') }}"></script>

<!-- Select2 -->
<script src="{{ asset_url('assets/vendor_components/select2/dist/js/select2.full.js') }}"></script>

<!-- ChartJS -->
<script src="{{asset_url('assets/vendor_components/chart.js-master/Chart.min.js') }}"></script>

<!-- Slimscroll -->
<script src="{{asset_url('assets/vendor_components/jquery-slimscroll/jquery.slimscroll.js') }}"></script>

<!-- FastClick -->
<script src="{{asset_url('assets/vendor_components/fastclick/lib/fastclick.js') }}"></script>

<!-- peity -->
<script src="{{asset_url('assets/vendor_components/jquery.peity/jquery.peity.js') }}"></script>

<!-- Fab Admin App -->
<script src="{{asset_url('assets/js/template.js')}}"></script>
<!-- Fab Admin for demo purposes -->
<script src="{{asset_url('assets/js/demo.js')}}"></script>

<!-- Vector map JavaScript -->
<script src="{{asset_url('assets/vendor_components/jvectormap/lib2/jquery-jvectormap-2.0.2.min.js')}}"></script>
<script src="{{asset_url('assets/vendor_components/jvectormap/lib2/jquery-jvectormap-world-mill-en.js')}}"></script>
<script src="{{asset_url('assets/vendor_components/jvectormap/lib2/jquery-jvectormap-us-aea-en.js')}}"></script>

<!-- Sweet-Alert  -->
<script src="{{asset_url('assets/vendor_components/sweetalert/sweetalert.min.js')}}"></script>
<script src="{{asset_url('assets/vendor_components/sweetalert/jquery.sweet-alert.custom.js')}}"></script>

<!-- toast -->
<script src="{{asset_url('assets/vendor_components/jquery-toast-plugin-master/src/jquery.toast.js')}}"></script>
<script src="{{asset_url('assets/js/pages/toastr.js')}}"></script>
<!-- InputMask -->
<script src="{{asset_url('assets/vendor_plugins/input-mask/jquery.inputmask.js')}}"></script>
<script src="{{asset_url('assets/vendor_plugins/input-mask/jquery.inputmask.date.extensions.js')}}"></script>
<script src="{{asset_url('assets/vendor_plugins/input-mask/jquery.inputmask.extensions.js')}}"></script>
    <!-- bootstrap time picker -->
<script src="{{asset_url('assets/vendor_plugins/timepicker/bootstrap-timepicker.min.js')}}"></script>
    <!-- date-range-picker -->
<script src="{{asset_url('assets/vendor_components/moment/min/moment.min.js')}}"></script>
<script src="{{asset_url('assets/vendor_components/bootstrap-daterangepicker/daterangepicker.js')}}"></script>
    <!-- bootstrap color picker -->
<script src="{{asset_url('assets/vendor_components/bootstrap-colorpicker/dist/js/bootstrap-colorpicker.min.js')}}"></script>

<!-- iCheck 1.0.1 -->
<script src="{{asset_url('assets/vendor_plugins/iCheck/icheck.min.js')}}"></script>
<script src="{{ asset_url('taxi/assets/bootstrap/js/bootstrap.min.js') }}"></script>
<script src="{{ asset_url('taxi/assets/bootstrap/js/bootstrap.min.js') }}"></script>
<script src="{{ asset_url('taxi/assets/js/bootstrap-select.js') }}"></script>
<script src="{{ asset_url('taxi/assets/js/jquery.scrollbar.min.js') }}"></script>
<script src="{{ asset_url('taxi/assets/js/tail.select-full.min.js') }}"></script>

{{-- <script src="https://code.jquery.com/jquery-3.3.1.js"></script> --}}
<script src="{{ asset_url('dispatcher/assets/js/flatpickr.js') }}"></script>
<script src="{{ asset_url('dispatcher/vendors/popper/popper.min.js') }}"></script>
<script src="{{ asset_url('dispatcher/vendors/bootstrap/bootstrap.min.js') }}"></script>
<script src="{{ asset_url('dispatcher/vendors/anchorjs/anchor.min.js') }}"></script>
<script src="{{ asset_url('dispatcher/vendors/is/is.min.js') }}"></script>
<script src="{{ asset_url('dispatcher/vendors/echarts/echarts.min.js') }}"></script>
<script src="{{ asset_url('dispatcher/vendors/progressbar/progressbar.min.js') }}"></script>
{{-- <script src="{{ asset_url('dispatcher/vendors/fontawesome/all.min.js') }}"></script> --}}
<script src="{{ asset_url('dispatcher/vendors/lodash/lodash.min.js') }}"></script>
<!-- <script src="../polyfill.io/v3/polyfill.min58be.js?features=window.scroll"></script> -->
<script src="{{ asset_url('dispatcher/vendors/list.js/list.min.js') }}"></script>
<script src="{{ asset_url('dispatcher/vendors/swiper/swiper-bundle.min.js') }}"></script>
<script src="{{ asset_url('dispatcher/assets/js/theme.js') }}"></script>
<script src="{{ asset_url('dispatcher/assets/js/user.js') }}"></script>
<script src="{{ asset_url('dispatcher/jquery.fancybox.min.js') }}"></script>

{{-- mapbox script --}}
<script src="https://api.mapbox.com/mapbox-gl-js/v2.3.1/mapbox-gl.js"></script>
<script src='https://api.tiles.mapbox.com/mapbox-gl-js/v2.3.1/mapbox-gl.js'></script>

<script src="https://www.gstatic.com/firebasejs/7.19.0/firebase-app.js"></script>
<script src="https://www.gstatic.com/firebasejs/7.19.0/firebase-messaging.js"></script>
<script src="https://www.gstatic.com/firebasejs/7.19.0/firebase-database.js"></script>
<script src="https://www.gstatic.com/firebasejs/7.19.0/firebase-analytics.js"></script>

<script src="{{asset_url('assets/vendor_components/jvectormap/lib2/jquery-jvectormap-2.0.2.min.js')}}"></script>
<script>
    var shouldProcessChildAdded = false;
    var shouldProcessSosChildAdded = false;
    var firebaseConfig = {
        apiKey: "{{get_settings('firebase-api-key')}}",
        authDomain: "{{get_settings('firebase-auth-domain')}}",
        databaseURL: "{{get_settings('firebase-db-url')}}",
        projectId: "{{get_settings('firebase-project-id')}}",
        storageBucket: "{{get_settings('firebase-storage-bucket')}}",
        messagingSenderId: "{{get_settings('firebase-messaging-sender-id')}}",
        appId: "{{get_settings('firebase-app-id')}}",
        measurementId: "{{get_settings('firebase-measurement-id')}}"
    };
        
    // Initialize Firebase
    firebase.initializeApp(firebaseConfig);
    firebase.analytics();
    const messaging = firebase.messaging();
</script>

@yield('extra-scripts')

{{-- @stack('sos-script') --}}
<!-- Fab Admin for advanced form element -->
<script src="{{asset_url('assets/js/pages/advanced-form-element.js') }}"></script>
{{-- <script src="https://cdnjs.cloudflare.com/ajax/libs/highcharts/6.0.6/highcharts.js" charset="utf-8"></script>
<script src="https://code.highcharts.com/6.0.6/highcharts-more.js"></script> --}}

<script>
    $('.logout').click(function(e){
        e.preventDefault();
        var button = $(this);
        swal({
            title: "Are you sure you want to logout?",
            type: "warning",
            showCancelButton: true,
            confirmButtonColor: "#DD6B55",
            confirmButtonText: "Logout",
            cancelButtonText: "Cancel",
            closeOnConfirm: false,
            closeOnCancel: true
        }, function(isConfirm){
            if (isConfirm) {
                // Perform logout API call
                $.ajax({
                    url: "{{ url('api/spa/logout') }}",
                    method: 'POST',
                    success: function(response) {
                        // On successful logout, redirect to login page
                        window.location.href = "{{ url('login') }}";
                    },
                    error: function(xhr, status, error) {
                        // Handle errors if needed
                        console.log(error);
                    }
                });
            }
        });
    });+
    $('.sweet-delete').click(function(e){
        button=$(this);
        e.preventDefault();
        swal({
            title: "Are you sure to delete ?",
            type: "error",
            showCancelButton: true,
            confirmButtonColor: "#DD6B55",
            confirmButtonText: "Delete",
            cancelButtonText: "No! Keep it",
            closeOnConfirm: false,
            closeOnCancel: true
        }, function(isConfirm){
            if (isConfirm) {
                button.unbind();
                button[0].click();
            }
        });
    });
</script>

<script>
    function readURL(input) {
        var parentDiv = input.closest('div');

        // Define keys based on childNodes length
        if (parentDiv.childNodes.length == 16) {
            $keys = [4, 9, 11];
        } else {
            $keys = [1, 7, 9]; // for settings page
        }

        if (input.files && input.files[0]) {
            var file = input.files[0];
            var reader = new FileReader();
            var fileType = file.type;

            if (fileType.startsWith("image/")) {
                // Show image preview
                reader.onload = function (e) {
                    parentDiv.childNodes[$keys[0]].style.display = "block"; // Show image
                    parentDiv.childNodes[$keys[0]].setAttribute("src", e.target.result);
                    parentDiv.childNodes[$keys[1]].innerText = "Change";
                    parentDiv.childNodes[$keys[2]].style.display = "inline-block";
                };
                reader.readAsDataURL(file);
            } else if (fileType === "application/pdf") {
                // Show PDF icon instead of file name
                parentDiv.childNodes[$keys[0]].style.display = "block"; // Show image
                parentDiv.childNodes[$keys[0]].setAttribute("src", "{{ asset('public/assets/img/pdf-icon.png') }}");
                parentDiv.childNodes[$keys[1]].innerText = "Change";
                parentDiv.childNodes[$keys[2]].style.display = "inline-block";
            } else {
                alert("Unsupported file format. Please upload an image or PDF.");
            }
        }
    }

    // function readURL(input) {
    //     var parentDiv = input.closest('div');
    //     // if label is present childnodes may differ
    //     if(parentDiv.childNodes.length == 16){
    //         $keys = [4,9,11];
    //     } else {
    //         $keys = [1,7,9]; // for settings page only
    //     }
    //     if (input.files && input.files[0]) {
    //         var reader = new FileReader();
    //         reader.onload = function(e) {
    //             if(e.target.result){
    //                 parentDiv.childNodes[$keys[1]].innerText = 'Change';
    //                 parentDiv.childNodes[$keys[2]].style.display = 'inline-block';
    //             }else{
    //                 parentDiv.childNodes[$keys[2]].style.display = 'none';
    //                 parentDiv.childNodes[$keys[1]].innerText = 'Browse';
    //             }
    //             parentDiv.childNodes[$keys[0]].setAttribute('src', e.target.result);
    //         }
    //         reader.readAsDataURL(input.files[0]);
    //     }
    // }

    $("#profile").change(function() {
        console.log(this);
        readURL(this);
    });

    $(document).on('click','#remove_img',function(){
        // $('#remove_img').click(function(){
        // $('#blah').removeAttr('src');
        // $('#remove_img').hide();
        // $('#upload').text('Browse');
        $(this).closest(".img_remove").find('#blah').removeAttr('src');
        $(this).closest(".img_remove").find('#upload').text('Browse');
        $(this).hide();
    });

    // setTimeout(function(){
    //     $('.text-danger').fadeOut('slow');
    // },5000);

    $(document).on('click','.chooseLanguage',function(){
        let langValue = $(this).attr('data-value')

        var link = "<?php echo url('/change/lang')?>";
        var finalLink = link+'/'+langValue;

        console.log(finalLink);

        window.location = finalLink;
    });
</script>



{{-- @push('sos-script') --}}

<script src="{{ asset_url('assets/js/fetchdata.min.js') }}"></script>
<!-- The core Firebase JS SDK is always required and must be listed first -->
<script src="https://www.gstatic.com/firebasejs/7.19.0/firebase-app.js"></script>
<script src="https://www.gstatic.com/firebasejs/7.19.0/firebase-database.js"></script>
<!-- TODO: Add SDKs for Firebase products that you want to use https://firebase.google.com/docs/web/setup#available-libraries -->
<script src="https://www.gstatic.com/firebasejs/7.19.0/firebase-analytics.js"></script>
<script src="{{ asset_url('plugins/jquery-toastr/jquery.toast.min.js') }}"></script>

<script>
    var $toast;
    var role = "{{ auth()->user()->roles[0]->slug }}"
    var adminArea = "{{ auth()->user()->admin ? auth()->user()->admin->service_location_id : '' }}"

    // Your web app's Firebase configuration
    var firebaseConfig = {
        apiKey: "{{get_settings('firebase-api-key')}}",
        authDomain: "{{get_settings('firebase-auth-domain')}}",
        databaseURL: "{{get_settings('firebase-db-url')}}",
        projectId: "{{get_settings('firebase-project-id')}}",
        storageBucket: "{{get_settings('firebase-storage-bucket')}}",
        messagingSenderId: "{{get_settings('firebase-messaging-sender-id')}}",
        appId: "{{get_settings('firebase-app-id')}}",
        measurementId: "{{get_settings('firebase-measurement-id')}}"
    };
    // Initialize Firebase
    firebase.initializeApp(firebaseConfig);
    firebase.analytics();

    var tripRef = firebase.database().ref('requests');
    var database = firebase.database();
    var sosRef = database.ref('SOS');
    function sos_update(sosData,status)
    {
        $('.sosList').html('');
        $('.sosicon').removeClass('active');
        if(sosData.is_user == 1){
            var requested = 'User'
        } else if(sosData.is_driver){
            var requested = 'Driver'
        }  
        $("span.sos-req").html('A new sos request from '+requested);
        $("#sos-nav").attr('data-url',sosData.req_id);
        $("#sos-model").modal('show');
        playAudio(1); 
        setTimeout(function() {
            pauseAudio(1);
        }, 3000);

        var url = "{{ url('requests/fetch/request') }}/"+sosData.req_id
        fetch(url)
        .then(response => response.text())
        .then(html => {
            document.querySelector('#js-request-partial-target').innerHTML = html
        });
        
    }
    sosRef.on('child_changed', async function(snapshot) {
        var sosData = snapshot.val();
        // console.log(sosData);
        sos_update(sosData,'child_changed');
    });
    sosRef.on('child_added', async function(snapshot) {
        var sosData = snapshot.val();
        // console.log(sosData);
        if (shouldProcessSosChildAdded)
        {
            sos_update(sosData,'child_added');
        } 
    });
</script>

<script>
    $(document).on('click', '.sweet-withdrawal-request', function(e) {
        e.preventDefault();
        let url = $(this).attr('data-url');
        swal({
            title: "Are you sure you want to submit a withdrawal request?",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#DD6B55",
            confirmButtonText: "Yes, Submit",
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
                        if (res.status === 'success') {
                            // $.toast({
                            //         heading: 'Success', 
                            //         text: res.message, // Display success message from the server response
                            //         position: 'top-right',
                            //         loaderBg: '#ff6849',
                            //         icon: 'success', // Success icon
                            //         hideAfter: 5000,
                            //         stack: 1
                            // });
                            showToastMessage('success', res.message);
                        } else {
                            // $.toast({
                            //     heading: 'Error',
                            //     text: res.message || 'Something went wrong. Please try again.', // Default message if none provided
                            //     position: 'top-right',
                            //     loaderBg: '#ff6849',
                            //     icon: 'error', // Error icon
                            //     hideAfter: 5000,
                            //     stack: 1
                            // });
                            showToastMessage('error', res.message || 'Something went wrong. Please try again.');
                        }
                    },
                    error: function(xhr, status, error) {
                        // $.toast({
                        //     heading: 'Error',
                        //     text: 'Something went wrong. Please try again.',
                        //     position: 'top-right',
                        //     loaderBg: '#ff6849',
                        //     icon: 'error', // Error icon
                        //     hideAfter: 5000,
                        //     stack: 1
                        // });
                        showToastMessage('error', res.message || 'Something went wrong. Please try again.');
                    }
                });
            }
        });
    });
</script>
<!-- Common funtion for toastr messages -->
<script>
    function showToastMessage(type, message) {
        $.toast({
            heading: type.charAt(0).toUpperCase() + type.slice(1), // Capitalize first letter
            text: message,
            position: 'top-right',
            loaderBg: '#ff6849',
            icon: type,
            hideAfter: false,
            stack: 1
        });
    }
</script>
{{-- @endpush --}}