@extends('admin.layouts.app')

@section('main')
    <section class="content-header">
        <div class="container-fluid my-2">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Order: {{ $order->id }}</h1>
                </div>
                <div class="col-sm-6 text-right">
                    <a href="{{ route('admin.orders.index') }}" class="btn btn-primary">Back</a>
                </div>
            </div>
        </div>
        <!-- /.container-fluid -->
    </section>
    <!-- Main content -->
    <section class="content">
        <!-- Default box -->
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-9">

                    @include('admin.message')

                    <div class="card">
                        <div class="card-header pt-3">
                            <div class="row invoice-info">
                                <div class="col-sm-4 invoice-col">
                                    <h1 class="h5 mb-3">Shipping Address</h1>
                                    <address>
                                        <strong>{{ $order->first_name }} {{ $order->last_name }}</strong><br>
                                        {{ $order->address }}<br>
                                        {{ $order->city }}, {{ $order->state }} , {{ $order->countryName }}<br>
                                        Phone: {{ $order->mobile }}<br>
                                        Email: {{ $order->email }}
                                    </address>

                                    {{-- //for show shipped date --}}
                                    <b>Shipped Date:</b>
                                    <br>
                                    <time datetime="2019-10-01">
                                        @if (!empty($order->shipped_date))
                                            {{ $order->shipped_date ? \Carbon\Carbon::parse($order->shipped_date)->format('Y-m-d') : 'Not shipped yet' }}
                                        @else
                                            N/A
                                        @endif


                                </div>



                                <div class="col-sm-4 invoice-col">
                                    {{-- <b>Invoice #007612</b><br> --}}
                                    <br>
                                    <b>Order ID:</b> {{ $order->id }}<br>
                                    <b>Total:</b> Rs {{ number_format($order->grand_total, 2) }}<br>
                                    <b>Status:</b> <span class="text-success">
                                        @if ($order->status == 'pending')
                                            <span class="badge bg-warning text-dark">Pending</span>
                                        @elseif($order->status == 'shipped')
                                            <span class="badge bg-info text-white">Shipped</span>
                                        @elseif($order->status == 'delivered')
                                            <span class="badge bg-success text-white">Delivered</span>
                                        @else
                                            <span class="badge bg-danger text-white">Cancelled</span>
                                        @endif
                                    </span>
                                    <br>
                                </div>
                            </div>
                        </div>
                        <div class="card-body table-responsive p-3">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>Product</th>
                                        <th width="100">Price</th>
                                        <th width="100">Qty</th>
                                        <th width="100">Total</th>
                                    </tr>
                                </thead>
                                <tbody>

                                    @foreach ($orderItems as $item)
                                        <tr>
                                            <td>{{ $item->name }}</td>
                                            <td>Rs{{ number_format($item->price, 2) }}</td>
                                            <td>{{ $item->quantity }}</td>
                                            <td>Rs{{ number_format($item->total, 2) }}</td>
                                        </tr>
                                    @endforeach

                                    <tr>
                                        <th colspan="3" class="text-right">Subtotal:</th>
                                        <td>Rs{{ number_format($order->subtotal, 2) }}</td>
                                    </tr>

                                    {{-- for discount --}}
                                    {{-- <li class="list-group-item d-flex">
                                    <span>Discount {{ !empty($order->coupon_code) ? '(' . $order->coupon_code . ')' : '' }}</span>
                                    <span class="ms-auto">Rs{{ number_format($order->discount, 2) }}</span>
                                </li> --}}

                                    <tr>
                                        <th colspan="3" class="text-right">Shipping:</th>
                                        <td>Rs{{ number_format($order->shipping, 2) }}</td>
                                    </tr>
                                    <tr>
                                        <th colspan="3" class="text-right">Grand Total:</th>
                                        <td>Rs{{ number_format($order->grand_total, 2) }}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="card">
                        {{-- Form for changing order status --}}
                        <form action="" method="POST" name="changeOrderStatusForm" id="changeOrderStatusForm">
                            @csrf
                            <div class="card-body">
                                <h2 class="h4 mb-3">Order Status</h2>
                                <div class="mb-3">
                                    <select name="status" id="status" class="form-control">
                                        <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>
                                            Pending</option>
                                        <option value="shipped" {{ $order->status == 'shipped' ? 'selected' : '' }}>
                                            Shipped</option>
                                        <option value="delivered" {{ $order->status == 'delivered' ? 'selected' : '' }}>
                                            Delivered</option>
                                        <option value="cancelled" {{ $order->status == 'cancelled' ? 'selected' : '' }}>
                                            Cancelled</option>
                                    </select>
                                </div>

                                {{-- Admin selection for shipped date --}}
                                <div class="mb-3">
                                    <label for="shipped_date">Shipped Date</label>
                                    <input placeholder="Shipped date" value="{{ $order->shipped_date }}" type="text"
                                        name="shipped_date" id="shipped_date" class="form-control" autocomplete="off"
                                        value="{{ $order->shipped_date ? \Carbon\Carbon::parse($order->shipped_date)->format('Y-m-d H:i:s') : '' }}">
                                </div>

                                <div class="mb-3">
                                    <button type="submit" class="btn btn-primary">Update</button>
                                </div>
                            </div>
                        </form>
                    </div>

                    <div class="card">
                        <div class="card-body">
                            <form action="" method="POST" name="sendInvoiceEmailForm" id="sendInvoiceEmailForm">
                                @csrf
                            <h2 class="h4 mb-3">Send Invoice Email</h2>
                            <div class="mb-3">
                                {{-- FIX: Changed name and id attributes here to avoid overriding status data --}}
                                <select name="userType" id="userType" class="form-control">
                                    <option value="customer">Customer</option>
                                    <option value="admin">Admin</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <button type="submit" class="btn btn-primary">Send</button>
                            </div>
                            </form>
                        </div>


                    </div>

                </div>
            </div>
        </div>
        <!-- /.card -->
    </section>
@endsection

@section('customjs')
    <script>
        $(document).ready(function() {
            $('#shipped_date').datetimepicker({
                // options here
                format: 'Y-m-d H:i:s',
            });
        });


        // for change order status
        $('#changeOrderStatusForm').submit(function(e) {
            e.preventDefault();
            var form = $(this);
            var url = "{{ route('admin.orders.change_order_status', $order->id) }}";

            if(confirm('Are you sure you want to change the order status?')) {

            $.ajax({
                url: url,
                method: 'POST',
                data: form.serializeArray(),
                dataType: 'json',
                success: function(response) {
                    window.location.href = "{{ route('admin.orders.detail', $order->id) }}";

                }
            });
        }
        });



        //for send invoice email
        $('#sendInvoiceEmailForm').submit(function(e) {
            e.preventDefault();
            var form = $(this);
            var url = "{{ route('admin.orders.send_invoice_email', $order->id) }}";

            if(confirm('Are you sure you want to send the invoice email?')) {

                $.ajax({
                url: url,
                method: 'POST',
                data: form.serializeArray(),
                dataType: 'json',
                success: function(response) {
                    window.location.href = "{{ route('admin.orders.detail', $order->id) }}";

                }
            });

            }



        });
    </script>
@endsection
