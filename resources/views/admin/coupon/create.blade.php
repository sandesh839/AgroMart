@extends('admin.layouts.app')

@section('main')
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <div class="container-fluid my-2">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Create Coupon</h1>
                </div>
                <div class="col-sm-6 text-right">
                    <a href="{{ route('admin.discount_codes.list') }}" class="btn btn-primary">Back</a>
                </div>
            </div>
        </div>
        <!-- /.container-fluid -->
    </section>
    <!-- Main content -->
    <section class="content">
        <!-- Default box -->
        <div class="container-fluid">

            <form action="{{ route('admin.discount_codes.store') }}" method="POST" id="discountCodeForm"
                name="discountCodeForm" enctype="multipart/form-data">
                @csrf
                <div class="card">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="name">Code</label>
                                    <input type="text" name="code" id="code" class="form-control"
                                        placeholder="Coupon code">
                                    <p></p>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="name">Name</label>
                                    <input type="text" name="name" id="name" class="form-control"
                                        placeholder="Coupon Code Name">
                                    <p></p>
                                </div>
                            </div>

                            {{-- for dropzone images --}}
                            <div class="col-md-6">
                                {{-- //for discription --}}
                                <div class="mb-3">
                                    <label for="description">Description</label>
                                    <textarea name="description" id="description" class="form-control" placeholder="Description"></textarea>
                                    <p></p>
                                </div>
                            </div>

                            {{-- for max uses --}}
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="max_uses">Max Uses</label>
                                    <input type="number" name="max_uses" id="max_uses" class="form-control"
                                        placeholder="Max Uses">
                                    <p></p>
                                </div>
                            </div>

                            {{-- for max uses user --}}

                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="max_uses_user">Max Uses User</label>
                                    <input type="number" name="max_uses_user" id="max_uses_user" class="form-control"
                                        placeholder="Max Uses User">
                                    <p></p>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="email">Type</label>
                                    <select type="text" name="type" id="type" class="form-control"
                                        placeholder="Status">
                                        <option value="percent">Percent</option>
                                        <option value="fixed">Fixed</option>
                                    </select>
                                    <p></p>
                                </div>
                            </div>


                            {{-- for discount amount --}}
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="discount_amount">Discount Amount</label>
                                    <input type="number" name="discount_amount" id="discount_amount" class="form-control"
                                        placeholder="Discount Amount">
                                    <p></p>
                                </div>
                            </div>

                            {{-- for min amount --}}
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="min_amount">Min Amount</label>
                                    <input type="number" name="min_amount" id="min_amount" class="form-control"
                                        placeholder="Min Amount">
                                    <p></p>
                                </div>
                            </div>

                            {{-- for status --}}
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="status">Status</label>
                                    <select type="text" name="status" id="status" class="form-control"
                                        placeholder="Status">
                                        <option value="1">Active</option>
                                        <option value="0">Block</option>
                                    </select>
                                    <p></p>
                                </div>
                            </div>

                            {{-- for start at --}}
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="start_at">Start At</label>
                                    <input autocomplete="off" type="text" name="start_at" id="start_at" class="form-control"
                                        placeholder="Start At">
                                    <p></p>
                                </div>
                            </div>

                            {{-- for expire at --}}
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="expire_at">Expire At</label>
                                    <input autocomplete="off" type="text" name="expire_at" id="expire_at" class="form-control"
                                        placeholder="Expire At">
                                    <p></p>
                                </div>
                            </div>






                        </div>
                    </div>
                </div>
                <div class="pb-5 pt-3">
                    <button type="submit" id="createButton" class="btn btn-primary">Create</button>
                    <a href="{{ route('admin.discount_codes.list') }}" class="btn btn-outline-dark ml-3">Cancel</a>
                </div>
            </form>

        </div>
        <!-- /.card -->
    </section>
    <!-- /.content -->
@endsection

@section('customjs')
    <script>

 $(document).ready(function(){
            $('#start_at').datetimepicker({
                // options here
                format:'Y-m-d H:i:s',
            });
            $('#expire_at').datetimepicker({
                // options here
                format:'Y-m-d H:i:s',
            });
        });

        $("#discountCodeForm").submit(function(e) {
            e.preventDefault();
            var element = $(this);

            $.ajax({
                url: "{{ route('admin.discount_codes.store') }}",
                method: "POST",
                data: element.serializeArray(),
                dataType: "json",
                // beforeSend: function() {
                //     $('#createButton').prop('disabled', true);
                // },
                // complete: function() {
                //     $('#createButton').prop('disabled', false);
                // },
                success: function(response) {
                    if (response.status === true) {

                        window.location.href = "{{ route('admin.discount_codes.list') }}";

                             $('#code').removeClass('is-invalid').siblings('p').removeClass('invalid-feedback')
                                .html('');

                                    $('#discount_amount').removeClass('is-invalid').siblings('p').removeClass('invalid-feedback')
                                .html('');

                            $('#start_at').removeClass('is-invalid').siblings('p').removeClass('invalid-feedback')
                                .html('');

                            $('#expire_at').removeClass('is-invalid').siblings('p').removeClass('invalid-feedback')
                                .html('');

                        // element[0].reset();
                        // $('input,textarea,select').removeClass('is-invalid');
                        // $('p').removeClass('invalid-feedback').html('');
                        // alert(response.message || 'Saved successfully');
                    }
                    else {
                        var errors = response.errors || {};
                        // generic clear
                        $('input,textarea,select').removeClass('is-invalid');
                        $('p').removeClass('invalid-feedback').html('');

                        if (errors['code']) {
                            $('#code').addClass('is-invalid').siblings('p').addClass('invalid-feedback')
                                .html(errors['code'][0]);
                        }

                        if (errors['discount_amount']) {
                            $('#discount_amount').addClass('is-invalid').siblings('p').addClass('invalid-feedback')
                                .html(errors['discount_amount'][0]);
                        }

                        if (errors['start_at']) {
                            $('#start_at').addClass('is-invalid').siblings('p').addClass('invalid-feedback')
                                .html(errors['start_at'][0]);
                        }

                        if (errors['expire_at']) {
                            $('#expire_at').addClass('is-invalid').siblings('p').addClass('invalid-feedback')
                                .html(errors['expire_at'][0]);
                        }
                    }

                },
                // error: function(jqXHR, textStatus, errorThrown) {
                //     console.error('AJAX error:', textStatus, errorThrown, jqXHR.responseText);
                //     $('#createButton').prop('disabled', false);
                //     alert('Something went wrong. Check console for details.');
                // }

            });
        });




    </script>
@endsection
