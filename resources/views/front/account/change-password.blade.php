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

    <section class=" section-11 ">
        <div class="container  mt-5">
            <div class="row">
                @include('admin.message')
                <div class="col-md-3">
                    @include('front.account.common.sidebar')
                </div>
                <div class="col-md-9">
                    <div class="card">
                        <div class="card-header">
                            <h2 class="h5 mb-0 pt-2 pb-2">Change Password</h2>
                        </div>

                        <form action="{{ route('account.updatePassword') }}" method="POST" id="changePasswordForm"
                            name="changePasswordForm">
                            @csrf
                            <div class="card-body p-4">
                                <div class="row">
                                    <div class="mb-3">
                                        <label for="name">Old Password</label>
                                        <input type="password" name="old_password" id="old_password"
                                            placeholder="Old Password" class="form-control">
                                            <p></p>
                                    </div>
                                    <div class="mb-3">
                                        <label for="name">New Password</label>
                                        <input type="password" name="new_password" id="new_password"
                                            placeholder="New Password" class="form-control">
                                            <p></p>
                                    </div>
                                    <div class="mb-3">
                                        <label for="name">Confirm Password</label>
                                        <input type="password" name="confirm_password" id="confirm_password"
                                            placeholder="Confirm Password" class="form-control">
                                            <p></p>
                                    </div>
                                    <div class="d-flex">
                                        <button class="btn btn-dark">Save</button>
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
    <script type="text/javascript">
    $('#changePasswordForm').submit(function(e) {
        e.preventDefault();
        $("button[type=submit]").prop('disabled', true);

        $.ajax({
            url: '{{ route("account.updatePassword") }}',
            method: 'POST',
            data: $(this).serializeArray(),
            dataType: 'json',
            success: function(response) {
                $("button[type=submit]").prop('disabled', false);

                // Fixed: Checking 'status' to match the Controller json format
                if (response.status == true) {
                    // Remove all errors on success
                    $('.is-invalid').removeClass('is-invalid');
                    $('p').removeClass('invalid-feedback').html('');

                    // Reload the page to display the session message container
                    window.location.reload();
                } else {
                    var errors = response.errors;

                    // If it's a structural incorrect old password error instead of validation
                    if (response.message && !errors) {
                        window.location.reload();
                        return;
                    }

                    if (errors.old_password) {
                        $('#old_password').addClass('is-invalid')
                            .siblings('p').addClass('invalid-feedback').html(errors.old_password[0]);
                    } else {
                        $('#old_password').removeClass('is-invalid')
                            .siblings('p').removeClass('invalid-feedback').html('');
                    }

                    if (errors.new_password) {
                        $('#new_password').addClass('is-invalid')
                            .siblings('p').addClass('invalid-feedback').html(errors.new_password[0]);
                    } else {
                        $('#new_password').removeClass('is-invalid')
                            .siblings('p').removeClass('invalid-feedback').html('');
                    }

                    if (errors.confirm_password) {
                        $('#confirm_password').addClass('is-invalid')
                            .siblings('p').addClass('invalid-feedback').html(errors.confirm_password[0]);
                    } else {
                        $('#confirm_password').removeClass('is-invalid')
                            .siblings('p').removeClass('invalid-feedback').html('');
                    }
                }
            },
            error: function(jqXHR) {
                $("button[type=submit]").prop('disabled', false);
                console.log(jqXHR.responseText);
            }
        });
    });
    </script>
@endsection
