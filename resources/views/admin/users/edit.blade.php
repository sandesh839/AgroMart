@extends('admin.layouts.app')

@section('main')
    <section class="content-header">
        <div class="container-fluid my-2">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Edit User</h1>
                </div>
                <div class="col-sm-6 text-right">
                    <a href="{{ route('admin.users.index') }}" class="btn btn-primary">Back</a>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            <form action="{{ route('admin.users.update', $user->id) }}" method="POST" id="userForm" name="userForm">
                @csrf
                {{-- @method('PUT') --}}
                <div class="card">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="name">Name</label>
                                    <input type="text" value="{{ $user->name }}" name="name" id="name" class="form-control" placeholder="Name">
                                    <p class="error-msg"></p>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="email">Email</label>
                                    <input type="email" value="{{ $user->email }}" name="email" id="email" class="form-control" placeholder="Email">
                                    <p class="error-msg"></p>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="phone">Phone</label>
                                    <input type="text" value="{{ $user->phone }}" name="phone" id="phone" class="form-control" placeholder="Phone">
                                    <p class="error-msg"></p>
                                </div>
                            </div>

                            {{-- <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="password">Password</label>
                                    <input type="password" name="password" id="password" class="form-control" placeholder="Password">
                                    <small class="text-info">Leave blank if you don't want to change the password.</small>
                                    <p class="error-msg"></p>
                                </div>
                            </div> --}}

                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="status">Status</label>
                                    <select name="status" id="status" class="form-control">
                                        <option {{ ($user->status == 1) ? 'selected' : '' }} value="1">Active</option>
                                        <option {{ ($user->status == 0) ? 'selected' : '' }} value="0">Block</option>
                                    </select>
                                    <p class="error-msg"></p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="pb-5 pt-3">
                    <button type="submit" class="btn btn-primary">Update</button>
                    <a href="{{ route('admin.users.index') }}" class="btn btn-outline-dark ml-3">Cancel</a>
                </div>
            </form>
        </div>
    </section>
@endsection

@section('customjs')
    <script>
        $("#userForm").submit(function(e){
            e.preventDefault();
            var element = $(this);
            $("button[type=submit]").prop('disabled', true);

            $.ajax({
                url: "{{ route('admin.users.update', $user->id) }}",
                method: "post", // Sending via regular POST
                data: element.serialize(), // Pure form data without spoofing anything
                dataType: "json",
                success: function(response){
                    $("button[type=submit]").prop('disabled', false);

                    if(response["status"] == true){
                        window.location.href = "{{ route('admin.users.index') }}";
                    }
                    else {
                        if (response['notFound'] == true){
                            window.location.href = "{{ route('admin.users.index') }}";
                            return;
                        }

                        var errors = response.errors;
                        var fields = ['name', 'email', 'phone', 'password'];

                        fields.forEach(function(field) {
                            if(errors[field]){
                                $('#' + field).addClass('is-invalid')
                                    .siblings('p.error-msg')
                                    .addClass('invalid-feedback')
                                    .html(errors[field][0]);
                            } else {
                                $('#' + field).removeClass('is-invalid')
                                    .siblings('p.error-msg')
                                    .removeClass('invalid-feedback')
                                    .html('');
                            }
                        });
                    }
                },
                error: function(jqXHR, exception){
                    $("button[type=submit]").prop('disabled', false);
                    var errorMessage = 'Something went wrong';
                    if(jqXHR.responseJSON && jqXHR.responseJSON.message){
                        errorMessage = jqXHR.responseJSON.message;
                    }
                    alert('Error: ' + errorMessage);
                    console.log(jqXHR);
                }
            });
        });
    </script>
@endsection
