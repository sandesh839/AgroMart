@extends('front.layouts.app')

@section('content')
<section class="section-5 pt-3 pb-3 mb-3 bg-white">
    <div class="container">
        <div class="light-font">
            <ol class="breadcrumb primary-color mb-0">
                <li class="breadcrumb-item"><a class="white-text" href="#">My Account</a></li>
                <li class="breadcrumb-item">Settings</li>
            </ol>
        </div>
    </div>
</section>

<section class="section-11">
    <div class="container mt-5">
        {{-- Flash messages placeholder --}}
        <div id="flash-message-container"></div>

        <div class="row">

            {{-- //for session msg --}}
            {{-- @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                </div>
            @endif --}}
            @include('admin.message')


            <div class="col-md-3">
                @include('front.account.common.sidebar')
            </div>
            <div class="col-md-9">
                <div class="card">
                    <div class="card-header">
                        <h2 class="h5 mb-0 pt-2 pb-2">Personal Information</h2>
                    </div>
                    <form action="{{ route('account.updateProfile') }}" method="POST" name="profileForm" id="profileForm">
                        @csrf
                        <div class="card-body p-4">
                            <div class="row">
                                <div class="mb-3">
                                    <label for="name">Name</label>
                                    <input value="{{ $user->name }}" type="text" name="name" id="name" placeholder="Enter Your Name" class="form-control">
                                    <p class="error-msg"></p>
                                </div>
                                <div class="mb-3">
                                    <label for="email">Email</label>
                                    <input value="{{ $user->email }}" type="text" name="email" id="email" placeholder="Enter Your Email" class="form-control">
                                    <p class="error-msg"></p>
                                </div>
                                <div class="mb-3">
                                    <label for="phone">Phone</label>
                                    <input value="{{ $user->phone }}" type="text" name="phone" id="phone" placeholder="Enter Your Phone" class="form-control">
                                    <p class="error-msg"></p>
                                </div>

                                <div class="d-flex">
                                    <button type="submit" class="btn btn-dark">Update</button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>

            {{-- for address --}}

            <div class="card mt-5">
                    <div class="card-header">
                        <h2 class="h5 mb-0 pt-2 pb-2">Address</h2>
                    </div>
                    <form action="{{ route('account.updateProfile') }}" method="POST" name="addressForm" id="addressForm">
                        @csrf
                        <div class="card-body p-4">
                            <div class="row">
                                <div class="mb-3 col-md-6">
                                    <label for="first_name">First Name</label>
                                    <input value="{{ (!empty($customerAddress)) ? $customerAddress->first_name : '' }}" type="text" name="first_name" id="first_name" placeholder="Enter Your First Name" class="form-control">
                                    <p class="error-msg"></p>
                                </div>

                                <div class="mb-3 col-md-6">
                                    <label for="last_name">Last Name</label>
                                    <input value="{{ (!empty($customerAddress)) ? $customerAddress->last_name : '' }}" type="text" name="last_name" id="last_name" placeholder="Enter Your Last Name" class="form-control">
                                    <p class="error-msg"></p>
                                </div>

                                <div class="mb-3 col-md-6">
                                    <label for="email">Email</label>
                                    <input value="{{ (!empty($customerAddress)) ? $customerAddress->email : '' }}" type="text" name="email" id="email" placeholder="Enter Your Email" class="form-control">
                                    <p class="error-msg"></p>
                                </div>
                                <div class="mb-3 col-md-6">
                                    <label for="mobile">Mobile</label>
                                    <input value="{{ (!empty($customerAddress)) ? $customerAddress->mobile : '' }}" type="text" name="mobile" id="mobile" placeholder="Enter Your Mobile Number" class="form-control">
                                    <p class="error-msg"></p>
                                </div>

                                <div class="mb-3">
                                    <label for="mobile">Country</label>
                                    <select name="country" id="country" class="form-control">
                                        <option value="">Select Country</option>
                                        @if($countries->isNotEmpty())
                                            @foreach($countries as $country)
                                                <option value="{{ $country->id }}" {{ (!empty($customerAddress) && $customerAddress->country_id == $country->id) ? 'selected' : '' }}>{{ $country->name }}</option>
                                            @endforeach
                                        @else
                                            <option value="">No countries available</option>
                                        @endif
                                    </select>
                                    <p class="error-msg"></p>
                                </div>

                                {{-- for address --}}
                                <div class="mb-3">
                                    <label for="address">Address</label>
                                    <textarea name="address" id="address" placeholder="Enter Your Address" class="form-control">{{ (!empty($customerAddress)) ? $customerAddress->address : '' }}</textarea>
                                    <p class="error-msg"></p>
                                </div>

                                       {{-- for apartment --}}
                                        <div class="mb-3 col-md-6">
                                            <label for="apartment">Apartment, suite, etc. (optional)</label>
                                            <input value="{{ (!empty($customerAddress)) ? $customerAddress->apartment : '' }}" type="text" name="apartment" id="apartment" placeholder="Enter Your Apartment, suite, etc." class="form-control">
                                            <p class="error-msg"></p>
                                        </div>

                                        {{-- for city --}}
                                        <div class="mb-3 col-md-6">
                                            <label for="city">City</label>
                                            <input value="{{ (!empty($customerAddress)) ? $customerAddress->city : '' }}" type="text" name="city" id="city" placeholder="Enter Your City" class="form-control">
                                            <p class="error-msg"></p>
                                        </div>

                                        {{-- for state --}}
                                        <div class="mb-3 col-md-6">
                                            <label for="state">State</label>
                                            <input value="{{ (!empty($customerAddress)) ? $customerAddress->state : '' }}" type="text" name="state" id="state" placeholder="Enter Your State" class="form-control">
                                            <p class="error-msg"></p>
                                        </div>

                                        {{-- for zip code --}}
                                        <div class="mb-3 col-md-6">
                                            <label for="zip_code">Zip Code</label>
                                            <input value="{{ (!empty($customerAddress)) ? $customerAddress->zip : '' }}" type="text" name="zip_code" id="zip_code" placeholder="Enter Your Zip Code" class="form-control">
                                            <p class="error-msg"></p>
                                        </div>

                                <div class="d-flex">
                                    <button type="submit" class="btn btn-dark">Update</button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>

            </div>
        </div>
    </div>
</section>
@endsection

@section('customJs')
<script>
    $('#profileForm').submit(function(e){
        e.preventDefault();

        // Disable button to prevent double submission
        var submitBtn = $(this).find('button[type="submit"]');
        submitBtn.prop('disabled', true);

        $.ajax({
            url: "{{ route('account.updateProfile') }}",
            method: "post",
            dataType: "json",
            data: $(this).serializeArray(), // FIXED: Removed stray underscore character
            success: function(response){
                submitBtn.prop('disabled', false);

                // FIXED: Changed string check to support your JSON structure ('true' instead of true)
                if(response.status === 'true' || response.status === true){



                    // Remove all validation footprints

                    $('#profileForm #name').removeClass('is-invalid');
                        $('#profileForm #name').siblings('.error-msg').html('').removeClass('invalid-feedback');

                        $('#profileForm #email').removeClass('is-invalid');
                        $('#profileForm #email').siblings('.error-msg').html('').removeClass('invalid-feedback');

                        $('#profileForm #phone').removeClass('is-invalid');
                        $('#profileForm #phone').siblings('.error-msg').html('').removeClass('invalid-feedback');

                    // $('.form-control').removeClass('is-invalid');
                    // $('.error-msg').html('').removeClass('invalid-feedback');

                    // Render inline flash success message bar
                    // $('#flash-message-container').html(
                    //     '<div class="alert alert-success alert-dismissible fade show" role="alert">' +
                    //     response.message +
                    //     '</div>'
                    // );

                    window.location.href = "{{ route('account.profile') }}";

                    // Auto hide alert box after 4 seconds
                    setTimeout(function() {
                        $('.alert').fadeOut('slow');
                    }, 4000);

                } else {
                    var errors = response.errors;

                    // Name Validation Display
                    if(errors.name){
                        $('#profileForm #name').addClass('is-invalid');
                        $('#profileForm #name').siblings('.error-msg').html(errors.name[0]).addClass('invalid-feedback');
                    } else {
                        $('#profileForm #name').removeClass('is-invalid');
                        $('#profileForm #name').siblings('.error-msg').html('').removeClass('invalid-feedback');
                    }

                    // Email Validation Display
                    if(errors.email){
                        $('#profileForm #email').addClass('is-invalid');
                        $('#profileForm #email').siblings('.error-msg').html(errors.email[0]).addClass('invalid-feedback');
                    } else {
                        $('#profileForm #email').removeClass('is-invalid');
                        $('#profileForm #email').siblings('.error-msg').html('').removeClass('invalid-feedback');
                    }

                    // Phone Validation Display
                    if(errors.phone){
                        $('#profileForm #phone').addClass('is-invalid');
                        $('#profileForm #phone').siblings('.error-msg').html(errors.phone[0]).addClass('invalid-feedback');
                    } else {
                        $('#profileForm #phone').removeClass('is-invalid');
                        $('#profileForm #phone').siblings('.error-msg').html('').removeClass('invalid-feedback');
                    }
                }
            },
            error: function() {
                submitBtn.prop('disabled', false);
                alert('Something went wrong. Please try again.');
            }
        });
    });





    //for address form submit


    $('#addressForm').submit(function(e){
    e.preventDefault();

    // Disable button to prevent double submission
    var submitBtn = $(this).find('button[type="submit"]');
    submitBtn.prop('disabled', true);

    $.ajax({
        url: "{{ route('account.updateAddress') }}",
        method: "post",
        dataType: "json",
        data: $(this).serializeArray(),
        success: function(response){
            submitBtn.prop('disabled', false);

            if(response.status === 'true' || response.status === true){

                // Remove all validation footprints
                $('#addressForm #first_name').removeClass('is-invalid');
                $('#addressForm #first_name').siblings('.error-msg').html('').removeClass('invalid-feedback');

                $('#addressForm #last_name').removeClass('is-invalid');
                $('#addressForm #last_name').siblings('.error-msg').html('').removeClass('invalid-feedback');

                $('#addressForm #email').removeClass('is-invalid');
                $('#addressForm #email').siblings('.error-msg').html('').removeClass('invalid-feedback');

                $('#addressForm #mobile').removeClass('is-invalid');
                $('#addressForm #mobile').siblings('.error-msg').html('').removeClass('invalid-feedback');

                $('#addressForm #country').removeClass('is-invalid');
                $('#addressForm #country').siblings('.error-msg').html('').removeClass('invalid-feedback');

                $('#addressForm #address').removeClass('is-invalid');
                $('#addressForm #address').siblings('.error-msg').html('').removeClass('invalid-feedback');

                $('#addressForm #city').removeClass('is-invalid');
                $('#addressForm #city').siblings('.error-msg').html('').removeClass('invalid-feedback');

                $('#addressForm #state').removeClass('is-invalid');
                $('#addressForm #state').siblings('.error-msg').html('').removeClass('invalid-feedback');

                $('#addressForm #zip_code').removeClass('is-invalid');
                $('#addressForm #zip_code').siblings('.error-msg').html('').removeClass('invalid-feedback');

                window.location.href = "{{ route('account.profile') }}";

            } else {
                var errors = response.errors;

                // First Name Validation Display
                if(errors.first_name){
                    $('#addressForm #first_name').addClass('is-invalid');
                    $('#addressForm #first_name').siblings('.error-msg').html(errors.first_name[0]).addClass('invalid-feedback');
                } else {
                    $('#addressForm #first_name').removeClass('is-invalid');
                    $('#addressForm #first_name').siblings('.error-msg').html('').removeClass('invalid-feedback');
                }

                // Last Name Validation Display
                if(errors.last_name){
                    $('#addressForm #last_name').addClass('is-invalid');
                    $('#addressForm #last_name').siblings('.error-msg').html(errors.last_name[0]).addClass('invalid-feedback');
                } else {
                    $('#addressForm #last_name').removeClass('is-invalid');
                    $('#addressForm #last_name').siblings('.error-msg').html('').removeClass('invalid-feedback');
                }

                // Email Validation Display
                if(errors.email){
                    $('#addressForm #email').addClass('is-invalid');
                    $('#addressForm #email').siblings('.error-msg').html(errors.email[0]).addClass('invalid-feedback');
                } else {
                    $('#addressForm #email').removeClass('is-invalid');
                    $('#addressForm #email').siblings('.error-msg').html('').removeClass('invalid-feedback');
                }

                // for mobile validation
                if(errors.mobile){
                    $('#addressForm #mobile').addClass('is-invalid');
                    $('#addressForm #mobile').siblings('.error-msg').html(errors.mobile[0]).addClass('invalid-feedback');
                } else {
                    $('#addressForm #mobile').removeClass('is-invalid');
                    $('#addressForm #mobile').siblings('.error-msg').html('').removeClass('invalid-feedback');
                }

                // for country validation (FIXED: matching your controller field 'country' and HTML ID '#country')
                if(errors.country){
                    $('#addressForm #country').addClass('is-invalid');
                    $('#addressForm #country').siblings('.error-msg').html(errors.country[0]).addClass('invalid-feedback');
                } else {
                    $('#addressForm #country').removeClass('is-invalid');
                    $('#addressForm #country').siblings('.error-msg').html('').removeClass('invalid-feedback');
                }

                // for address validation
                if(errors.address){
                    $('#addressForm #address').addClass('is-invalid');
                    $('#addressForm #address').siblings('.error-msg').html(errors.address[0]).addClass('invalid-feedback');
                } else {
                    $('#addressForm #address').removeClass('is-invalid');
                    $('#addressForm #address').siblings('.error-msg').html('').removeClass('invalid-feedback');
                }

                // for city validation
                if(errors.city){
                    $('#addressForm #city').addClass('is-invalid');
                    $('#addressForm #city').siblings('.error-msg').html(errors.city[0]).addClass('invalid-feedback');
                } else {
                    $('#addressForm #city').removeClass('is-invalid');
                    $('#addressForm #city').siblings('.error-msg').html('').removeClass('invalid-feedback');
                }

                // for state validation
                if(errors.state){
                    $('#addressForm #state').addClass('is-invalid');
                    $('#addressForm #state').siblings('.error-msg').html(errors.state[0]).addClass('invalid-feedback');
                } else {
                    $('#addressForm #state').removeClass('is-invalid');
                    $('#addressForm #state').siblings('.error-msg').html('').removeClass('invalid-feedback');
                }

                // for zip code validation (FIXED: matching your controller field 'zip_code' and HTML ID '#zip_code')
                if(errors.zip_code){
                    $('#addressForm #zip_code').addClass('is-invalid');
                    $('#addressForm #zip_code').siblings('.error-msg').html(errors.zip_code[0]).addClass('invalid-feedback');
                } else {
                    $('#addressForm #zip_code').removeClass('is-invalid');
                    $('#addressForm #zip_code').siblings('.error-msg').html('').removeClass('invalid-feedback');
                }
            }
        },
        error: function() {
            submitBtn.prop('disabled', false);
            alert('Something went wrong. Please try again.');
        }
    });
});
</script>
@endsection
