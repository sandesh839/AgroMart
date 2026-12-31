@extends('admin.layouts.app')

@section('main')
    <section class="content-header">
        <div class="container-fluid my-2">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Create User</h1>
                </div>
                <div class="col-sm-6 text-right">
                    <a href="{{ route('admin.users.index') }}" class="btn btn-outline-primary">Back</a>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            <form action="{{ route('admin.users.store') }}" method="post" id="userForm" name="userForm">
                @csrf
                <div class="card">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="name">Name</label>
                                    <input type="text" name="name" id="name" class="form-control" placeholder="Name">
                                    <p class="error-msg"></p>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="email">Email</label>
                                    <input type="email" name="email" id="email" class="form-control" placeholder="Email">
                                    <p class="error-msg"></p>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="phone">Phone</label>
                                    <input type="text" name="phone" id="phone" class="form-control" placeholder="Phone">
                                    <p class="error-msg"></p>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="password">Password</label>
                                    <input type="password" name="password" id="password" class="form-control" placeholder="Password">
                                    <p class="error-msg"></p>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="status">Status</label>
                                    <select name="status" id="status" class="form-control">
                                        <option value="1">Active</option>
                                        <option value="0">Block</option>
                                    </select>
                                    <p class="error-msg"></p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="pb-5 pt-3">
                    <button type="submit" class="btn btn-primary">Create</button>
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
                url: "{{ route('admin.users.store') }}",
                type: 'post',
                data: element.serializeArray(),
                dataType: 'json',
                success: function(response){
                    $("button[type=submit]").prop('disabled', false);

                    if(response["status"] == true) {
                        window.location.href="{{ route('admin.users.index') }}";
                    } else {
                        var errors = response['errors'];

                        // Handle Input Field Visual Responses
                        var fields = ['name', 'email', 'phone', 'password'];
                        fields.forEach(function(field) {
                            if(errors[field]) {
                                $("#" + field).addClass('is-invalid')
                                    .siblings('p.error-msg')
                                    .addClass('invalid-feedback')
                                    .html(errors[field][0]);
                            } else {
                                $("#" + field).removeClass('is-invalid')
                                    .siblings('p.error-msg')
                                    .removeClass('invalid-feedback')
                                    .html("");
                            }
                        });
                    }
                },
                error: function(jqXHR, exception){
                    $("button[type=submit]").prop('disabled', false);
                    console.log("Something went wrong");
                }
            });
        });
    </script>
@endsection
