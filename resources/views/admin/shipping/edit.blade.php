@extends('admin.layouts.app')

@section('main')


    <!-- Content Header (Page header) -->
    <section class="content-header">
        <div class="container-fluid my-2">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Shipping Management</h1>
                </div>
                <div class="col-sm-6 text-right">
                    <a href="{{ route('admin.categories.index') }}" class="btn btn-primary">Back</a>
                </div>
            </div>
        </div>
        <!-- /.container-fluid -->
    </section>
    <!-- Main content -->
    <section class="content">
        <!-- Default box -->
        <div class="container-fluid">

            @include('admin.message')

            <form action="{{ route('admin.shipping.update', $shippingCharge->id) }}" method="POST" id="shippingForm" name="shippingForm" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="card">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">


                                    {{-- //for list countries --}}
                                    <select name="country" id="country" class="form-control">
                                        <option value="">Select Country</option>
                                        @if ($countries->isNotEmpty())
                                            @foreach ($countries as $country)
                                                <option value="{{ $country->id }}" {{ $shippingCharge->country_id == $country->id ? 'selected' : '' }}>{{ $country->name }}</option>
                                            @endforeach

                                            <option value="rest_of_world" {{ $shippingCharge->country_id == 'rest_of_world' ? 'selected' : '' }}>Rest of World</option>
                                        @endif
                                    </select>
                                    <p></p>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="mb-3">
                                    <input type="text" value="{{ $shippingCharge->amount }}" name="amount" id="amount" class="form-control"
                                        placeholder="Amount">
                                    <p></p>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="mb-3">

                                    <button class="btn btn-primary">Update</button>
                                </div>
                            </div>

                        </div>
                    </div>



            </form>

        </div>
        <!-- /.card -->
    </section>
    <!-- /.content -->

@endsection

@section('customjs')
    <script>
        $("#shippingForm").submit(function(e) {
            e.preventDefault();
            var element = $(this);
            // alert('ok');



            $.ajax({
                url: "{{ route('admin.shipping.update', $shippingCharge->id) }}",
                method: "POST",
                data: element.serializeArray(),
                dataType: "json",
                success: function(response) {

                    if (response["status"] == true) {

                        window.location.href = "{{ route('admin.shipping.create') }}";

                        //   $('#name').removeClass('is-invalid').siblings('p').removeClass('invalid-feedback').html('');
                        //   $('#slug').removeClass('is-invalid').siblings('p').removeClass('invalid-feedback').html('');
                    } else {
                        var errors = response.errors;
                        if (errors['country']) {
                            $('#country').addClass('is-invalid').siblings('p').addClass(
                                'invalid-feedback').html(errors['country'][0]);
                        } else {
                            $('#country').removeClass('is-invalid').siblings('p').removeClass(
                                'invalid-feedback').html('');
                        }


                        if (errors['amount']) {
                            $('#amount').addClass('is-invalid').siblings('p').addClass(
                                'invalid-feedback').html(errors['amount'][0]);
                        } else {
                            $('#amount').removeClass('is-invalid').siblings('p').removeClass(
                                'invalid-feedback').html('');
                        }

                    }

                },
                error: function(jqXHR, exception) {
                    console.log("Something went wrong");
                }

            });
        });
    </script>
@endsection
