@extends('admin.layouts.app')

@section('main')
    <section class="content-header">
        <div class="container-fluid my-2">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Change Password</h1>
                </div>
                <div class="col-sm-6 text-right">
                    <a href="{{ route('admin.categories.index') }}" class="btn btn-primary">Back</a>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">

            {{-- Message container for successful or incorrect changes --}}
            @include('admin.message')

            <div class="card">
                <form action="{{ route('admin.update_password') }}" method="POST" id="changePasswordForm"
                    name="changePasswordForm">
                    @csrf
                    <div class="card-body p-4">
                        <div class="row">

                            <div class="col-md-12 mb-3">
                                <label for="old_password">Old Password</label>
                                <div class="input-group">
                                    <input type="password" name="old_password" id="old_password" placeholder="Old Password"
                                        class="form-control">
                                    <div class="input-group-append">
                                        <span class="input-group-text toggle-password" style="cursor: pointer;"
                                            data-target="#old_password">
                                            <i class="fas fa-eye"></i>
                                        </span>
                                    </div>
                                </div>
                                <p class="error-msg d-block"></p>
                            </div>

                            <div class="col-md-12 mb-3">
                                <label for="new_password">New Password</label>
                                <div class="input-group">
                                    <input type="password" name="new_password" id="new_password" placeholder="New Password"
                                        class="form-control">
                                    <div class="input-group-append">
                                        <span class="input-group-text toggle-password" style="cursor: pointer;"
                                            data-target="#new_password">
                                            <i class="fas fa-eye"></i>
                                        </span>
                                    </div>
                                </div>
                                <p class="error-msg d-block"></p>
                            </div>

                            <div class="col-md-12 mb-3">
                                <label for="confirm_password">Confirm Password</label>
                                <div class="input-group">
                                    <input type="password" name="confirm_password" id="confirm_password"
                                        placeholder="Confirm Password" class="form-control">
                                    <div class="input-group-append">
                                        <span class="input-group-text toggle-password" style="cursor: pointer;"
                                            data-target="#confirm_password">
                                            <i class="fas fa-eye"></i>
                                        </span>
                                    </div>
                                </div>
                                <p class="error-msg d-block"></p>
                            </div>

                            <div class="col-md-12 d-flex">
                                <button type="submit" class="btn btn-dark">Update</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>

        </div>
    </section>
@endsection

@section('customjs')
    <script>
        // --- Eye Icon Visibility Toggle Logic ---
        $(".toggle-password").click(function() {
            // Get the input element target from data-target attribute
            var input = $($(this).attr("data-target"));
            var icon = $(this).find("i");

            if (input.attr("type") === "password") {
                input.attr("type", "text");
                icon.removeClass("fa-eye").addClass("fa-eye-slash");
            } else {
                input.attr("type", "password");
                icon.removeClass("fa-eye-slash").addClass("fa-eye");
            }
        });

        // --- AJAX Form Processing ---
        $("#changePasswordForm").submit(function(e) {
            e.preventDefault();
            var element = $(this);
            $("button[type=submit]").prop('disabled', true);

            $.ajax({
                url: "{{ route('admin.update_password') }}",
                method: "POST",
                data: element.serializeArray(),
                dataType: "json",
                success: function(response) {
                    $("button[type=submit]").prop('disabled', false);

                    if (response.status == true) {
                        $('.form-control').removeClass('is-invalid');
                        $('.error-msg').removeClass('invalid-feedback').html('');
                        window.location.href = "{{ route('admin.change_password') }}";
                    } else {

                        if (typeof response.message === 'string') {
                            window.location.reload();
                            return;
                        }

                        var errors = response.message;

                        // Validate Old Password input
                        if (errors.old_password) {
                            $('#old_password').addClass('is-invalid')
                                .parent().siblings('p.error-msg').addClass('invalid-feedback')
                                .html(errors.old_password[0]);
                        } else {
                            $('#old_password').removeClass('is-invalid')
                                .parent().siblings('p.error-msg').removeClass('invalid-feedback')
                                .html('');
                        }

                        // Validate New Password input
                        if (errors.new_password) {
                            $('#new_password').addClass('is-invalid')
                                .parent().siblings('p.error-msg').addClass('invalid-feedback')
                                .html(errors.new_password[0]);
                        } else {
                            $('#new_password').removeClass('is-invalid')
                                .parent().siblings('p.error-msg').removeClass('invalid-feedback')
                                .html('');
                        }

                        // Validate Confirm Password input
                        if (errors.confirm_password) {
                            $('#confirm_password').addClass('is-invalid')
                                .parent().siblings('p.error-msg').addClass('invalid-feedback')
                                .html(errors.confirm_password[0]);
                        } else {
                            $('#confirm_password').removeClass('is-invalid')
                                .parent().siblings('p.error-msg').removeClass('invalid-feedback')
                                .html('');
                        }
                    }
                },
                error: function(jqXHR, exception) {
                    $("button[type=submit]").prop('disabled', false);
                    console.log("Something went wrong processing request.");
                }
            });
        });
    </script>
@endsection
