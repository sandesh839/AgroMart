@extends('front.layouts.app')

@section('content')

<section class="section-5 pt-3 pb-3 mb-3 bg-white">
        <div class="container">
            <div class="light-font">
                <ol class="breadcrumb primary-color mb-0">
                    <li class="breadcrumb-item"><a class="white-text" href="{{ route('front.home') }}">Home</a></li>
                    <li class="breadcrumb-item"><a class="white-text" href="{{ route('front.shop') }}">Shop</a></li>
                    <li class="breadcrumb-item">Checkout</li>
                </ol>
            </div>
        </div>
    </section>

    <section class="section-9 pt-4">
        <div class="container">

            <form action="{{ route('front.processCheckout') }}" method="POST" id="orderForm" name="orderForm">
                @csrf
            <div class="row">
                <div class="col-md-8">
                    <div class="sub-title">
                        <h2>Shipping Address</h2>
                    </div>
                    <div class="card shadow-lg border-0">
                        <div class="card-body checkout-form">
                            <div class="row">

                                <div class="col-md-12">
                                    <div class="mb-3">
                                        <input type="text" name="first_name" id="first_name" value="{{ (!empty($customerAddress))? $customerAddress->first_name : '' }}" class="form-control" placeholder="First Name">
                                        <p></p>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="mb-3">
                                        <input type="text" name="last_name" id="last_name" value="{{ (!empty($customerAddress))? $customerAddress->last_name : '' }}" class="form-control" placeholder="Last Name">
                                        <p></p>

                                    </div>
                                </div>

                                <div class="col-md-12">
                                    <div class="mb-3">
                                        <input type="text" name="email" id="email" value="{{ (!empty($customerAddress))? $customerAddress->email : '' }}" class="form-control" placeholder="Email">
                                        <p></p>
                                    </div>
                                </div>

                                <div class="col-md-12">
                                    <div class="mb-3">
                                        <select name="country" id="country" class="form-control">
                                            <option value="">Select a Country</option>

                                            @if($countries->isNotEmpty())
                                            @foreach ($countries as $country)
                                            <option value="{{ $country->id }}" {{ (!empty($customerAddress) && $customerAddress->country_id == $country->id) ? 'selected' : '' }}>{{ $country->name }}</option>
                                            @endforeach
                                            @endif

                                        </select>
                                        <p></p>
                                    </div>
                                </div>

                                <div class="col-md-12">
                                    <div class="mb-3">
                                        <textarea name="address" id="address" cols="30" rows="3" placeholder="Address" class="form-control">{{ (!empty($customerAddress))? $customerAddress->address : '' }}</textarea>
                                        <p></p>
                                    </div>
                                </div>

                                <div class="col-md-12">
                                    <div class="mb-3">
                                        <input type="text" name="apartment" id="apartment" value="{{ (!empty($customerAddress))? $customerAddress->apartment : '' }}" class="form-control" placeholder="Apartment, suite, unit, etc. (optional)">
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="mb-3">
                                        <input type="text" name="city" id="city" value="{{ (!empty($customerAddress))? $customerAddress->city : '' }}" class="form-control" placeholder="City">
                                        <p></p>
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="mb-3">
                                        <input type="text" name="state" id="state" value="{{ (!empty($customerAddress))? $customerAddress->state : '' }}" class="form-control" placeholder="State">
                                        <p></p>
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="mb-3">
                                        <input type="text" name="zip" id="zip" value="{{ (!empty($customerAddress))? $customerAddress->zip : '' }}" class="form-control" placeholder="Zip">
                                        <p></p>
                                    </div>
                                </div>

                                <div class="col-md-12">
                                    <div class="mb-3">
                                        <input type="text" name="mobile" id="mobile" value="{{ (!empty($customerAddress))? $customerAddress->mobile : '' }}" class="form-control" placeholder="Mobile No.">
                                        <p></p>
                                    </div>
                                </div>


                                <div class="col-md-12">
                                    <div class="mb-3">
                                        <textarea name="order_notes" id="order_notes" cols="30" rows="2" placeholder="Order Notes (optional)" class="form-control">{{ (!empty($customerAddress))? $customerAddress->order_notes : '' }}</textarea>
                                        <p></p>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="sub-title">
                        <h2>Order Summery</h3>
                    </div>
                    <div class="card cart-summery">
                        <div class="card-body">

                            @foreach (Cart::content() as $item )
                            <div class="d-flex justify-content-between pb-2">
                                <div class="h6">{{ $item->name }} X {{ $item->qty }}   </div>
                                <div class="h6">Rs{{ number_format($item->price * $item->qty) }}</div>
                            </div>

                            @endforeach


                            <div class="d-flex justify-content-between summery-end">
                                <div class="h6"><strong>Subtotal</strong></div>
                                <div class="h6"><strong>Rs{{ number_format((float) Cart::subtotal(2, '.', ''), 2) }}</strong></div>
                            </div>

                            <div class="d-flex justify-content-between summery-end">
                                <div class="h6"><strong>Discount</strong></div>
                                <div class="h6"><strong id="discount_value">Rs{{ number_format((float) $discount, 2) }}</strong></div>
                            </div>



                            <div class="d-flex justify-content-between mt-2">
                                <div class="h6"><strong>Shipping</strong></div>
                                <div class="h6"><strong id="shippingAmount">Rs{{ number_format((float) $totalShippingCharge, 2) }}</strong></div>
                            </div>
                            <div class="d-flex justify-content-between mt-2 summery-end">
                                <div class="h5"><strong>Total</strong></div>
                                <div class="h5"><strong id="grandTotal">Rs{{ number_format((float) $grandTotal, 2) }}</strong></div>
                            </div>
                        </div>
                    </div>

                   {{-- //for coupon code --}}
                   <div class="input-group apply-coupan mt-4">
                        <input type="text" name="discount_code" id="discount_code" placeholder="Coupon Code" class="form-control">
                        <button class="btn btn-dark" type="button" id="apply-discount">Apply Coupon</button>
                    </div>

               {{-- // Updated this block to fix the broken <a> and <i> tags --}}
<div id="discount-response-wrapper">
    @if(Session::has('discount_code'))
        <div class="input-group mt-4" id="discount-response">
            <div class="alert alert-success w-100 mb-0" role="alert">
                <strong>{{ Session::get('discount_code')->code }}</strong> applied successfully!
                <a class="btn btn-sm btn-danger float-end" id="remove-discount">
                    <i class="fas fa-times"></i> Remove
                </a>
            </div>
        </div>
    @endif
</div>




                    <div class="card payment-form ">
                        <div class="mb-3">
                            <label class="mb-2"><strong>Payment Method</strong></label>
                            <div class="form-check mb-2">
                                <input checked type="radio" name="payment_method" id="payment_method_1" value="cod" class="form-check-input">
                                <label for="payment_method_1" class="form-check-label">Cash on Delivery</label>
                            </div>
                            <div class="form-check">
                                <input type="radio" name="payment_method" id="payment_method_2" value="stripe" class="form-check-input">
                                <label for="payment_method_2" class="form-check-label">Stripe</label>
                            </div>
                        </div>



                        {{-- <h3 class="card-title h5 mb-3">Payment Details</h3> --}}
                        <div class="card-body p-0 d-none" id="card-payment-form">
                            <div class="mb-3">
                                <label for="card_number" class="mb-2">Card Number</label>
                                <input type="text" name="card_number" id="card_number" placeholder="Valid Card Number" class="form-control">
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <label for="expiry_date" class="mb-2">Expiry Date</label>
                                    <input type="text" name="expiry_date" id="expiry_date" placeholder="MM/YYYY" class="form-control">
                                </div>
                                <div class="col-md-6">
                                    <label for="cvv" class="mb-2">CVV Code</label>
                                    <input type="text" name="cvv" id="cvv" placeholder="123" class="form-control">
                                </div>
                            </div>

                        </div>

                         <div class="pt-4">
                                {{-- <a href="#" class="btn-dark btn btn-block w-100">Pay Now</a> --}}
                                <button type="submit" class="btn-dark btn btn-block w-100">Pay Now</button>
                            </div>

                    </div>


                    <!-- CREDIT CARD FORM ENDS HERE -->

                </div>
            </div>
            </form>

        </div>
    </section>

@endsection


@section('customJs')
    <script>
        // Your custom JavaScript code for the checkout page
        $("#payment_method_1").click(function(){
            if($(this).is(":checked")==true){
                $("#card-payment-form").addClass('d-none');
            }
        });
        $("#payment_method_2").click(function(){
            if($(this).is(":checked")==true){
                $("#card-payment-form").removeClass('d-none');
            }
       });





        //for stripe payment method, you can add JavaScript code to handle the payment process using Stripe's API
//for order form submission and validation
        $("#orderForm").submit(function(e){
    e.preventDefault();
    let $btn = $(this).find('button[type="submit"]');
    $btn.prop('disabled', true); // Disable to prevent double-click

    $.ajax({
        url: "{{ route('front.processCheckout') }}",
        method: "POST",
        dataType: "json",
        data: $(this).serializeArray(),
        success: function(response){
            $btn.prop('disabled', false); // Re-enable if there are errors

            if(response.status == 'false'){
                var errors = response.errors;
                // Clear previous errors
                $(".is-invalid").removeClass('is-invalid');
                $(".invalid-feedback").html('');

                $.each(errors, function(key, value){
                    $(`#${key}`).addClass('is-invalid')
                        .siblings('p')
                        .addClass('invalid-feedback')
                        .html(value[0]);
                });
            } else {
                window.location.href = "{{ url('/thank-you/') }}/"+response.orderId;
            }
        },
        error: function() {
            $btn.prop('disabled', false);
            alert("Something went wrong. Check console (F12).");
        }
    });
});
         


        //for automatic shipping changes when user selects a country
        $("#country").change(function(){
            var countryId = $(this).val();
            $.ajax({
                url: "{{ route('front.getShippingCharge') }}",
                method: "POST",
                dataType: "json",
                data: {
                    _token: "{{ csrf_token() }}",
                    country_id: countryId
                },
                success: function(response){
                    var ship = (typeof response.shippingCharge !== 'undefined') ? response.shippingCharge : '0.00';
                    var total = (typeof response.grandTotal !== 'undefined') ? response.grandTotal : '{{ number_format($grandTotal, 2) }}';
                    $("#shippingAmount").html('Rs'+ship);
                    $("#grandTotal").html('Rs'+total);
                }
            });
        });


        ///this is for apply dicount code ajax request code
        $("#apply-discount").click(function(){
            var discountCode = $("#discount_code").val(), country_id = $("#country").val();
            $.ajax({
                url: "{{ route('front.applyDiscountCode') }}",
                method: "POST",
                dataType: "json",
                data: {
                    _token: "{{ csrf_token() }}",
                    discount_code: discountCode,
                    country_id: country_id
                },
                success: function(response){
                    if(response.status == 'true'){
                        var total = (typeof response.grandTotal !== 'undefined') ? response.grandTotal : '{{ number_format($grandTotal, 2) }}';
                        $("#grandTotal").html('Rs'+total);
                        $("#discount_value").html('Rs'+response.discount);
                            // Show the discount code alert
                            $("#discount-response-wrapper").html(response.discountString);

                        // alert(response.message);
                    }
                    else{
                        $("#discount-response-wrapper").html("<p class='text-danger'>" + response.message + "</p>");
                    }
                }
            });
        });


        $('body').on('click', '#remove-discount', function(){
    $.ajax({
        url: "{{ route('front.removeDiscountCode') }}",
        method: "POST",
        dataType: "json",
        data: {
            country_id: $("#country").val(),
            _token: "{{ csrf_token() }}"
        },
        success: function(response){
            // Update values
            $("#grandTotal").html('Rs ' + response.grandTotal);
            $("#discount_value").html('Rs 0.00');

            // Clear UI
            $("#discount-response-wrapper").html('');
            $("#discount_code").val(''); // Fixed: uses underscore now
        }
    });
});

        //for remove discount code from session in checkout page
        // $("#remove-discount").click(function(){

        // });


    </script>
@endsection

