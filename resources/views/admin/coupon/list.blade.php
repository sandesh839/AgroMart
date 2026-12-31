@extends('admin.layouts.app')

@section('main')

<section class="content-header">
    <div class="container-fluid my-2">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1>Discount Coupons</h1>
            </div>
            <div class="col-sm-6 text-right">
                <a href="{{ route('admin.discount_codes.create') }}" class="btn btn-primary">New Coupon</a>
            </div>
        </div>
    </div>
</section>

<section class="content">
    <div class="container-fluid">
        @include('admin.message')

        <div class="card">
            <form action="" method="GET">
                <div class="card-header">
                    <div class="card-title">
                        <button type="button" onclick="window.location.href='{{ route('admin.discount_codes.list') }}'"
                            class="btn btn-default">Reset</button>
                    </div>

                    <div class="card-tools">
                        <div class="input-group input-group" style="width: 250px;">
                            <input type="text" value="{{ Request::get('keyword') }}" name="keyword"
                                class="form-control float-right" placeholder="Search">

                            <div class="input-group-append">
                                <button type="submit" class="btn btn-default">
                                    <i class="fas fa-search"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </form>

            <div class="card-body table-responsive p-0">
                <table class="table table-hover text-nowrap">
                    <thead>
                        <tr>
                            <th width="60">#</th>
                            <th>Code</th>
                            <th>Name</th>
                            <th>Discount</th>
                            <th>Start At</th>
                            <th>Expire At</th>
                            <th width="100">Status</th>
                            <th width="150">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if(isset($discountCoupons) && $discountCoupons->isNotEmpty())
                            @foreach($discountCoupons as $coupon)
                                <tr>
                                    <td>{{ $coupon->id }}</td>
                                    <td>{{ $coupon->code }}</td>
                                    <td>{{ $coupon->name ?? '-' }}</td>
                                    <td>
                                        {{-- {{ ucfirst($coupon->type) }} --}}
                                        @if($coupon->type == 'percent')
                                        {{ $coupon->discount_amount }}% Off
                                        @else
                                        Rs{{ $coupon->discount_amount }} Off
                                        @endif
                                    </td>
                                    {{-- <td>{{ $coupon->discount_amount }}</td> --}}
                                    {{-- <td>{{ $coupon->min_amount ?? '-' }}</td> --}}
                                    <td>
                                        @if(!empty($coupon->start_at))
                                            {{ \Carbon\Carbon::parse($coupon->start_at)->format('Y-m-d H:i:s') }}
                                        @else
                                            -
                                        @endif
                                        {{-- {{ $coupon->start_at ? \Carbon\Carbon::parse($coupon->start_at)->format('Y-m-d H:i:s') : '-' }} --}}
                                    </td>
                                    <td>
                                        @if(!empty($coupon->expires_at))
                                            {{ \Carbon\Carbon::parse($coupon->expires_at)->format('Y-m-d H:i:s') }}
                                        @else
                                            -
                                        @endif
                                    </td>
                                    <td>
                                        @if($coupon->status == 1)
                                            <span class="badge badge-success">Active</span>
                                        @else
                                            <span class="badge badge-danger">Block</span>
                                        @endif
                                    </td>

                                    <td>
                                        <a href="{{ route('admin.discount_codes.edit', $coupon->id) }}" class="btn btn-sm btn-primary">Edit</a>
                                        <form action="{{ route('admin.discount_codes.destroy', $coupon->id) }}" method="POST" style="display: inline-block;" onsubmit="return confirm('Are you sure you want to delete this coupon?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        @else
                            <tr>
                                <td colspan="9" class="text-center">No coupons found.</td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>

        <div class="d-flex justify-content-center mt-3">
                {{ $discountCoupons->links() }}

        </div>
    </div>
</section>

@endsection
