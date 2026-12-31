@extends('admin.layouts.app')

@section('main')

    <section class="content-header">
        <div class="container-fluid my-2">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Orders</h1>
                </div>
                <div class="col-sm-6 text-right">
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
                            <button type="button" onclick="window.location.href='{{ route('admin.orders.index') }}'"
                                class="btn btn-default">Reset</button>
                        </div>

                        <div class="card-tools">
                            <div class="input-group" style="width: 250px;">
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
                                <th width="80">Order #</th>
                                <th>Customer Name</th>
                                <th>Email</th>
                                <th>Mobile</th>
                                <th width="100">Status</th>
                                <th width="100">Total Price</th>
                                <th width="100">Date Purchased</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if ($orders->isNotEmpty())
                                @foreach ($orders as $order)
                                    <tr>
                                        <td>
                                            <a href="{{ route('admin.orders.detail', $order->id) }}">
                                                {{ $order->id }}
                                            </a>
                                        </td>
                                        <td>{{ $order->first_name }} {{ $order->last_name }}</td>
                                        <td>{{ $order->email }}</td>
                                        <td>{{ $order->mobile }}</td>
                                        <td>
                                            @if ($order->status == 'pending')
                                                <span class="badge bg-warning text-dark">Pending</span>
                                            @elseif($order->status == 'shipped')
                                                <span class="badge bg-info text-white">Shipped</span>
                                            @elseif($order->status == 'delivered')
                                                <span class="badge bg-success text-white">Delivered</span>
                                            @else
                                                <span class="badge bg-danger text-white">Cancelled</span>
                                            @endif
                                        </td>
                                        <td>Rs{{ number_format($order->grand_total, 2) }}</td>

                                        <td>{{ $order->created_at->format('d M Y') }}</td>
                                    </tr>
                                @endforeach
                            @else
                                <tr>
                                    <td colspan="6" class="text-center">No orders found.</td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                </div>

                <div class="card-footer clearfix">
                    {{ $orders->appends(Request::query())->links() }}
                </div>
            </div>
        </div>
    </section>

@endsection
