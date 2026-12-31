@extends('admin.layouts.app')

@section('main')

<section class="content-header">
    <div class="container-fluid my-2">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1>Edit Coupon</h1>
            </div>
            <div class="col-sm-6 text-right">
                <a href="{{ route('admin.discount_codes.list') }}" class="btn btn-primary">Back</a>
            </div>
        </div>
    </div>
</section>

<section class="content">
    <div class="container-fluid">
        <form action="{{ route('admin.discount_codes.update', $coupon->id) }}" method="POST" id="discountCodeForm"
            name="discountCodeForm" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="code">Code</label>
                                <input type="text" name="code" id="code" class="form-control"
                                    placeholder="Coupon code" value="{{ $coupon->code }}">
                                <p></p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="name">Name</label>
                                <input type="text" name="name" id="name" class="form-control"
                                    placeholder="Coupon Code Name" value="{{ $coupon->name }}">
                                <p></p>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="description">Description</label>
                                <textarea name="description" id="description" class="form-control"
                                    placeholder="Description">{{ $coupon->description }}</textarea>
                                <p></p>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="max_uses">Max Uses</label>
                                <input type="number" name="max_uses" id="max_uses" class="form-control"
                                    placeholder="Max Uses" value="{{ $coupon->max_uses }}">
                                <p></p>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="max_uses_user">Max Uses User</label>
                                <input type="number" name="max_uses_user" id="max_uses_user" class="form-control"
                                    placeholder="Max Uses User" value="{{ $coupon->max_uses_user }}">
                                <p></p>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="type">Type</label>
                                <select type="text" name="type" id="type" class="form-control"
                                    placeholder="Type">
                                    <option value="percent" {{ ($coupon->type == 'percent') ? 'selected' : '' }}>Percent</option>
                                    <option value="fixed" {{ ($coupon->type == 'fixed') ? 'selected' : '' }}>Fixed</option>
                                </select>
                                <p></p>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="discount_amount">Discount Amount</label>
                                <input type="number" step="0.01" name="discount_amount" id="discount_amount"
                                    class="form-control" placeholder="Discount Amount"
                                    value="{{ $coupon->discount_amount }}">
                                <p></p>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="min_amount">Min Amount</label>
                                <input type="number" step="0.01" name="min_amount" id="min_amount"
                                    class="form-control" placeholder="Min Amount" value="{{ $coupon->min_amount }}">
                                <p></p>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="status">Status</label>
                                <select type="text" name="status" id="status" class="form-control"
                                    placeholder="Status">
                                    <option value="1" {{ ($coupon->status == 1) ? 'selected' : '' }}>Active</option>
                                    <option value="0" {{ ($coupon->status == 0) ? 'selected' : '' }}>Block</option>
                                </select>
                                <p></p>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="start_at">Start At</label>
                                <input type="text" name="start_at" id="start_at" class="form-control"
                                    placeholder="Start At" value="{{ $coupon->start_at }}">
                                <p></p>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="expire_at">Expire At</label>
                                <input type="text" name="expire_at" id="expire_at" class="form-control"
                                    placeholder="Expire At" value="{{ $coupon->expires_at }}">
                                <p></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="pb-5 pt-3">
                <button type="submit" class="btn btn-primary">Update</button>
                <a href="{{ route('admin.discount_codes.list') }}" class="btn btn-outline-dark ml-3">Cancel</a>
            </div>
        </form>
    </div>
</section>

@endsection

@section('customjs')
<script>
    $(document).ready(function() {
        $('#start_at').datetimepicker({
            format: 'Y-m-d H:i:s',
        });
        $('#expire_at').datetimepicker({
            format: 'Y-m-d H:i:s',
        });
    });

    $("#discountCodeForm").submit(function(e) {
        e.preventDefault();
        var element = $(this);

        $.ajax({
            url: "{{ route('admin.discount_codes.update', $coupon->id) }}",
            method: "PUT",
            data: element.serializeArray(),
            dataType: "json",
            beforeSend: function() {
                $('button[type="submit"]').prop('disabled', true);
            },
            complete: function() {
                $('button[type="submit"]').prop('disabled', false);
            },
            success: function(response) {
                if (response.status === true) {
                    window.location.href = "{{ route('admin.discount_codes.list') }}";
                } else {
                    var errors = response.errors || {};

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
            error: function(jqXHR, textStatus, errorThrown) {
                console.error('AJAX error:', textStatus, errorThrown, jqXHR.responseText);
                $('button[type="submit"]').prop('disabled', false);
                alert('Something went wrong. Check console for details.');
            }
        });
    });
</script>
@endsection
