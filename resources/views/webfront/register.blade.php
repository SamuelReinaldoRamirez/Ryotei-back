@extends('admin.layouts.web_header')
@section('title', 'Admin')
<style>
    .btn{
        padding: .5rem 1.5rem !important;
        border-radius:5px !important;
    }
    .form-control {
        border-radius:5px !important;
    }
    .nav-link.contact {
        background: var(--logo-gradient);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }
    .nav-link.contact::before {
        content: "";
        position: absolute;
        left: .75rem;
        right: .75rem;
        bottom: .25rem;
        border-top: 2px solid #01f0ff;
    }
    .iti {
        position: relative;
        display: inline-block;
        width: 100%;
    }
</style>
<!-- Only for the wizard form -->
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
<!-- Only for the pre loader -->
<style>
    /* preloader css by aamir  */
    #my-pre-loader {
        position: fixed;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        z-index: 9999;
        background: rgb(0 0 0 / 80%);
        padding: 20px;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        height:100%;
        width: 100%;
    }
    .my-loader-spinner {
        border: 5px solid #f3f3f3;
        border-top: 5px solid #ef5c13;
        border-radius: 50%;
        width: 100px;
        height: 100px;
        animation: spin 1s linear infinite;
    }
    @keyframes spin {
        0% {
            transform: rotate(0deg);
        }
        100% {
            transform: rotate(360deg);
        }
    }
    /* preloader css by aamir  */
</style>

<!--Captcha-->
@if($data)
<section class="pt-12 pb-10 bg-light">
    <div id="my-pre-loader" style="display: none;">
        <div class="my-loader-spinner"></div>
    </div>

    <div class="container">
        <div class="row">
            <div class="col-12 mt-5 text-center">
                <h4 class="mb-3">Enregistrement de la société de flotte</h4>
            </div>
            <div class="col-12 pt-3">
                <div class="card card-lg border mb-10 mb-md-0">
                    <div class="card-body">
                        <div class="wizard-nav">
                            <ul class="wizard-nav-list">
                                <li class="wizard-nav-item active" id="step1-nav" onclick="navigateStep(1)">1</li>
                                <li class="wizard-nav-item" id="step2-nav" onclick="navigateStep(2)">2</li>
                                <li class="wizard-nav-item" id="step3-nav" onclick="navigateStep(3)">3</li>
                                <li class="wizard-nav-item" id="step4-nav" onclick="navigateStep(4)">4</li>
                            </ul>
                        </div>

                        <form id="wizardForm" action="{{ route('submit-owner-registration-form') }}" method="POST" enctype="multipart/form-data" style="margin: 0px;">
                            @csrf
                            <!-- Step 1 Owner Information -->
                            <div class="wizard-step" id="step-1" style="display: block;">
                                <h5 class="">Étape 1 : Informations personnelles</h5>
                                <div class="row">
                                    <div class="form-group col-md-6">
                                        <label for="first_name">Prénom</label>
                                        <input class="form-control form-control-sm" id="first_name" name="first_name" type="text" placeholder="Prénom" required>
                                    </div>
                                    <div class="form-group col-md-6">
                                        <label for="last_name">Nom de famille</label>
                                        <input class="form-control form-control-sm" id="last_name" name="last_name" type="text" placeholder="Nom de famille" required>
                                    </div>
                                    <div class="form-group col-md-6">
                                        <label for="email">Adresse email</label>
                                        <input class="form-control form-control-sm" id="email" name="email" type="email" placeholder="Adresse email" required>
                                    </div>
                                    <div class="form-group col-md-6">
                                        <input type="hidden" name="dial_code" id="dial_code" value="+33">
                                        <label for="mobile">Numéro de portable</label><br>
                                        <input class="form-control form-control-sm" id="mobile" name="mobile" type="number" placeholder="Numéro de portable" required>
                                    </div>
                                    <div class="form-group col-md-6">
                                        <label for="password">Mot de passe</label>
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text" id="togglePassword">
                                                    <i class="fas fa-eye"></i>
                                                </span>
                                            </div>
                                            <input class="form-control form-control-sm" id="password" name="password" type="password" placeholder="Mot de passe" required>
                                        </div>
                                    </div>

                                    <div class="form-group col-md-6">
                                        <label for="confirmPassword">Confirmez le mot de passe</label>
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text" id="toggleConfirmPassword">
                                                    <i class="fas fa-eye"></i>
                                                </span>
                                            </div>
                                            <input class="form-control form-control-sm" id="confirmPassword" name="confirm_password" type="password" placeholder="Confirmez le mot de passe" required>
                                        </div>
                                    </div>
                                </div>
                                <div class="text-center">
                                    <button type="button" class="btn btn-primary" onclick="nextStep(1)">Suivant</button>
                                </div>
                            </div>
                            <!-- Step 2 Company Details -->
                            <div class="wizard-step" id="step-2" style="display: none;">
                                <h5 class="">Étape 2 : Informations sur l'entreprise</h5>
                                <div class="row">
                                    <div class="form-group col-md-6">
                                        <label for="companyName">Nom de l'entreprise</label>
                                        <input class="form-control form-control-sm" id="companyName" name="company_name" type="text" placeholder="Nom de l'entreprise" required>
                                    </div>
                                    <!-- <div class="form-group col-md-4">
                                        <label for="companyLogo">Logo de l'entreprise</label>
                                        <input class="form-control form-control-sm" id="companyLogo" name="company_logo" type="file" accept=".png, .jpeg, .jpg">
                                    </div> -->
                                    
                                    <div class="form-group col-md-6">
                                        <label for="serviceLocation">Emplacement du service</label>
                                        <select class="form-control form-control-sm" id="serviceLocation" name="service_location_id" required>
                                            <option value="" disabled selected>Sélectionner Emplacement du service</option>
                                            @foreach($serviceLocations as $index => $location)
                                                <option value="{{ $location->id }}">
                                                    {{ $location->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="form-group col-md-6">
                                        <label for="companyType">Type d'entreprise</label>
                                        <select class="form-control form-control-sm" id="companyType" name="company_type" required>
                                            <option value="" disabled selected>Sélectionnez le type d'entreprise</option>
                                            <option value="micro-enterprise">Micro-Enterprise</option>
                                            <option value="sasu">SASU</option>
                                            <option value="sarl-eurl">SARL or EURL</option>
                                        </select>
                                    </div>
                                    <div class="form-group col-md-6">
                                        <label for="sirenNumber">Numéro SIRÈNE</label>
                                        <input class="form-control form-control-sm" id="sirenNumber" name="siren_number" type="text" placeholder="Numéro SIRÈNE" required>
                                    </div>
                                    <div class="form-group col-md-6">
                                        <label for="vatNumber">Numéro de TVA</label>
                                        <input class="form-control form-control-sm" id="vatNumber" name="vat_number" type="text" placeholder="Numéro de TVA">
                                    </div>
                                    <div class="form-group col-md-6">
                                        <label for="company_email">E-mail de l'entreprise</label>
                                        <input class="form-control form-control-sm" id="company_email" name="company_email" type="text" placeholder="E-mail de l'entreprise" required>
                                    </div>
                                    <div class="form-group col-md-12">
                                        <label for="address">Adresse</label>
                                        <textarea class="form-control form-control-sm" id="address" name="address" rows="3" placeholder="Adresse" required></textarea>
                                    </div>
                                </div>
                                <div class="text-center">
                                    <button type="button" class="btn btn-secondary" onclick="prevStep(2)">Précédent</button>
                                    <button type="button" class="btn btn-primary" onclick="nextStep(2)">Suivant</button>
                                </div>
                            </div>
                            <!-- Step 3 Bank Details -->
                            <div class="wizard-step" id="step-3" style="display: none;">
                                <h5 class="">Étape 3 : Informations bancaires</h5>
                                <div class="row">
                                    <div class="form-group col-lg-4 col-md-4">
                                        <label for="accountHolderName">Nom du titulaire du compte</label>
                                        <input class="form-control form-control-sm" id="accountHolderName" name="account_holder_name" type="text" placeholder="Nom du titulaire du compte" required>
                                    </div>
                                    <div class="form-group col-lg-4 col-md-4">
                                        <label for="bankName">Nom de la banque</label>
                                        <input class="form-control form-control-sm" id="bankName" name="bank_name" type="text" placeholder="Nom de la banque" required>
                                    </div>
                                    <div class="form-group col-lg-4 col-md-4">
                                        <label for="ifsc_code">Code IFSC</label>
                                        <input class="form-control form-control-sm" id="ifsc_code" name="ifsc_code" type="text" placeholder="Code IFSC">
                                    </div>
                                    <div class="form-group col-lg-4 col-md-4">
                                        <label for="account_no">Numéro de compte</label>
                                        <input class="form-control form-control-sm" id="account_no" name="account_no" type="text" placeholder="Numéro de compte" required>
                                    </div>
                                    <div class="form-group col-lg-4 col-md-4">
                                        <label for="iban">IBAN</label>
                                        <input class="form-control form-control-sm" id="iban" name="iban" type="text" placeholder="@lang('view_pages.iban')" required>
                                    </div>
                                    <div class="form-group col-lg-4 col-md-4">
                                        <label for="bic">BIC/SWIFT</label>
                                        <input class="form-control form-control-sm" id="bic" name="bic" type="text" placeholder="@lang('view_pages.bic')" required>
                                    </div>
                                    <div class="form-group col-md-12">
                                        <label for="billing_address">Adresse de facturation</label>
                                        <textarea class="form-control form-control-sm" id="billing_address" name="billing_address" rows="3" placeholder="Adresse de facturation" required></textarea>
                                    </div>
                                </div>
                                <div class="text-center">
                                    <button type="button" class="btn btn-secondary" onclick="prevStep(3)">Précédent</button>
                                    <button type="button" class="btn btn-primary" onclick="nextStep(3)">Suivant</button>
                                </div>
                            </div>
                            <!-- Step 4 Owner Needed Documents -->
                            <div class="wizard-step" id="step-4" style="display: none;">
                                <h5 class="">Étape 4 : Ajouter les documents de l'entreprise</h5>
                                @foreach($neededDocuments as $key => $document)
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
                                    <!--<input type="text" name="g-recaptcha-response" id="g-recaptcha-response">-->
                                    <!--<script src="https://www.google.com/recaptcha/api.js?render=6LfTO-sqAAAAAICslFbh1YjEd5k7rWrhD4D6r7x7"></script>-->
                                    <!--<script>-->
                                    <!--    grecaptcha.ready(function() {-->
                                    <!--        grecaptcha.execute('6LfTO-sqAAAAAICslFbh1YjEd5k7rWrhD4D6r7x7', {action: 'submit'}).then(function(token) {-->
                                    <!--            document.getElementById('g-recaptcha-response').value = token;-->
                                    <!--        });-->
                                    <!--    });-->
                                    <!--</script>-->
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
</section>
@endif
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script src="{{ asset_url('assets/build/js/intlTelInput.js') }}"></script>
<link   rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/css/intlTelInput.min.css">

<script>
    var input = document.querySelector("#mobile");
    var default_country = "FR";
    // var default_country = "{{get_settings('default_country_code_for_mobile_app')}}";
    $( document ).ready(function() {
        console.log( default_country );
    });
    initializeIntlTelInput(input, default_country);
    
    // let util = '{{ asset_url('assets/build/js/utils.js') }}';
    // Initialize intlTelInput plugin
    // var iti = window.intlTelInput(input, {
    //     initialCountry: default_country,
    //     allowDropdown: true,
    //     separateDialCode: true,
    //     utilsScript: util,
    // });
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
                setValidationError(emailInput, "S'il vous plaît, mettez une adresse email valide.");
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
                    if (data.exists) {
                        setValidationError(emailInput, "Cet e-mail est déjà enregistré.");
                    } else {
                        clearValidationError(emailInput);
                    }
                },
                error: function (xhr, status, error) {
                    console.error('Error:', error);
                    setValidationError(emailInput, "Une erreur s'est produite lors de la validation de l'e-mail.");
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
        @foreach($neededDocuments as $key => $document)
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
                    title: "Veuillez remplir tous les champs obligatoires.",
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
                                window.location.href = "/";
                            });
                        },
                        error: function (xhr) {
                            $('#my-pre-loader').hide();
                            let errorMessage = "Un problème est survenu. Veuillez réessayer.";
                            if (xhr.responseJSON && xhr.responseJSON.message) {
                                errorMessage = xhr.responseJSON.message;
                            }
                            swal({
                                title: errorMessage,
                                icon: "error",
                                buttons: true,
                            }).then(() => {
                                window.location.href = "/register";
                            });
                        }
                    });
                });
            });
        });
    });
</script>


@extends('admin.layouts.web_footer')