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

            <form action="{{ route('admin.shipping.store') }}" method="POST" id="shippingForm" name="shippingForm" enctype="multipart/form-data">
                @csrf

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
                                                <option value="{{ $country->id }}">{{ $country->name }}</option>
                                            @endforeach

                                            <option value="rest_of_world">Rest of World</option>
                                        @endif
                                    </select>
                                    <p></p>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="mb-3">
                                    <input type="text" name="amount" id="amount" class="form-control"
                                        placeholder="Amount">
                                    <p></p>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="mb-3">

                                    <button type="submit" class="btn btn-primary">Create</button>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </form>

            <div class="card">
                <div class="card-footer">
                    <h3>Shipping Charges</h3>
                    <table class="table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Country</th>
                                <th>Amount</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($shippingCharges as $charge)
                                <tr>
                                    <td>{{ $charge->id }}</td>

                                    {{-- <td>{{ $charge->country_name }}</td> --}}
                                    <td>
                                        @if ($charge->country_id == 'rest_of_world')
                                            Rest of World
                                        @else
                                            {{ $charge->country_name }}
                                        @endif
                                    </td>

                                    <td>Rs{{ number_format($charge->amount, 2) }}</td>
                                    <td>
                                        {{-- {{ route('admin.shipping.edit', $charge->id) }} --}}
                                        {{-- {{ route('admin.shipping.delete', $charge->id) }} --}}
                                        <a href="{{ route('admin.shipping.edit', $charge->id) }}" class="btn btn-sm btn-primary">Edit</a>
                                        <form action="{{ route('admin.shipping.destroy', $charge->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Are you sure?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
        <!-- /.card -->
    </section>
    <!-- /.content -->

@endsection

@section('customjs')
    <script>
        $(document).ready(function() {
            $("#shippingForm").submit(function(e) {
                e.preventDefault();
                var element = $(this);

                $.ajax({
                    url: "{{ route('admin.shipping.store') }}",
                    method: "POST",
                    data: element.serializeArray(),
                    dataType: "json",
                    success: function(response) {
                        if (response.status == true) {
                            // Clear form
                            element[0].reset();
                            // Clear errors
                            $('#country').removeClass('is-invalid').siblings('p').removeClass('invalid-feedback').html('');
                            $('#amount').removeClass('is-invalid').siblings('p').removeClass('invalid-feedback').html('');
                            // Reload page to show new entry
                            window.location.href = "{{ route('admin.shipping.create') }}";
                        } else {
                            var errors = response.errors;
                            if (errors['country']) {
                                $('#country').addClass('is-invalid').siblings('p').addClass('invalid-feedback').html(errors['country'][0]);
                            } else {
                                $('#country').removeClass('is-invalid').siblings('p').removeClass('invalid-feedback').html('');
                            }

                            if (errors['amount']) {
                                $('#amount').addClass('is-invalid').siblings('p').addClass('invalid-feedback').html(errors['amount'][0]);
                            } else {
                                $('#amount').removeClass('is-invalid').siblings('p').removeClass('invalid-feedback').html('');
                            }
                        }
                    },
                    error: function(jqXHR, exception) {
                        console.log("Error:", exception);
                        alert('Something went wrong! Check browser console for details.');
                    }
                });
            });
        });
    </script>
@endsection
