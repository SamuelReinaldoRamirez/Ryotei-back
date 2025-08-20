@extends('admin.layouts.web_header')

@section('title', 'Admin')

<style>...</style>

@if($data)
<div class="row">
    <div class="col-12 m-auto pt-10">
        <img src="{{ ($p.'/'.$data->contactbanner) }}" alt="" class="w-100">
    </div>
</div>
<section class="pt-12 pb-10">
    <div class="container">
        <div class="row">
            <div class="col-12 col-md-5 col-lg-4">
                <div class="card card-xl h-md-0 minh-md-100 mb-10 mb-md-0 shadow" data-simplebar="init">
                    <div class="card-body bg-light wow fadeInLeft" data-wow-delay="0.3s">
                        {!! $data->contacttext !!}<br>
                    </div>
                </div>
            </div>

            <div class="col-12 col-md-7 col-lg-8 wow fadeInLeft" data-wow-delay="0.3s">
                <iframe style="width:100%; height:500px; border:0" src="{{ url($data->contactmap) }}"></iframe>
            </div>
@endif

            <div class="col-12 pt-3">
                <form class="row Contact-form" action="{{ route('contactussendmail') }}" method="POST" id="contactForm">
                    @csrf
                    <div class="form-group col-md-6">
                        <input class="form-control form-control-sm" name="first_name" type="text" placeholder="Entrez le prénom" required>
                    </div>
                    <div class="form-group col-md-6">
                        <input class="form-control form-control-sm" name="last_name" type="text" placeholder="Entrez le nom de famille" required>
                    </div>
                    <div class="form-group col-md-6">
                        <input class="form-control form-control-sm" name="emailaddress" type="email" placeholder="Entrez l'adresse e-mail" required>
                    </div>
                    <div class="form-group col-md-6">
                        <input class="form-control form-control-sm" name="mobile" type="text" placeholder="Entrez le numéro de téléphone" required>
                    </div>
                    <div class="form-group col-md-12 mb-7">
                        <textarea class="form-control form-control-sm" name="message" rows="5" placeholder="Entrez un message" required></textarea>
                    </div>

                    <input type="hidden" name="g-recaptcha-response" id="g-recaptcha-response">

                    <button class="btn btn-dark m-auto btn-submit" style="display:flex" type="submit">
                        Envoyer un message
                    </button>
                </form>
            </div>
        </div>
    </div>
</section>

<!-- reCAPTCHA script always loaded -->
<!-- Include jQuery if not already -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<!-- Google reCAPTCHA -->
<script src="https://www.google.com/recaptcha/api.js?render=6LdIfOsqAAAAAFY5Vcqu_1hqQ1yFjgm1d_nT0YT4"></script>

<script>
    $(document).ready(function () {
        $('#contactForm').on('submit', function (event) {
            event.preventDefault(); // Stop form for now

            grecaptcha.ready(function () {
                grecaptcha.execute('6LdIfOsqAAAAAFY5Vcqu_1hqQ1yFjgm1d_nT0YT4', { action: 'submit' }).then(function (token) {
                    console.log("reCAPTCHA Token:", token); // Debug
                    $('#g-recaptcha-response').val(token); // Inject token
                    event.currentTarget.submit(); // Submit the form
                });
            });
        });
    });
</script>

@extends('admin.layouts.web_footer')
