@extends('front.layouts.app')
@section('content')

<section class="section-5 pt-3 pb-3 mb-3 bg-white">
        <div class="container">
            <div class="light-font">
                <ol class="breadcrumb primary-color mb-0">
                    <li class="breadcrumb-item"><a class="white-text" href="#">My Account</a></li>
                    <li class="breadcrumb-item">My Wishlist</li>
                </ol>
            </div>
        </div>
    </section>

    <section class=" section-11 ">
        <div class="container  mt-5">
            <div class="row">


                {{-- //session message for wishlist page --}}
                @include('admin.message')

                <div class="col-md-3">
                    @include('front.account.common.sidebar')
                </div>
                <div class="col-md-9">
                    <div class="card">
                        <div class="card-header">
                            <h2 class="h5 mb-0 pt-2 pb-2">My Wishlist</h2>
                        </div>
                        <div class="card-body p-4">

                            @if($wishlists->isNotEmpty())
                            @foreach ($wishlists as $wishlist)

                             <div class="d-sm-flex justify-content-between mt-lg-4 mb-4 pb-3 pb-sm-2 border-bottom">
                                <div class="d-block d-sm-flex align-items-start text-center text-sm-start"><a href="{{ route('front.product_details', $wishlist->product->slug) }}" class="d-block flex-shrink-0 mx-auto me-sm-4" href="#" style="width: 10rem;">

                                    @if(!empty($wishlist->product) && $wishlist->product->images->isNotEmpty())
                                        <img class="card-img-top" src="{{ asset('uploads/product/' . $wishlist->product->images->first()->image) }}" alt="{{ $wishlist->product->title }}">
                                    @else
                                        <img class="card-img-top" src="{{ asset('front-assets/images/product-1.jpg') }}" alt="No Image">
                                    @endif
                                    {{-- <img class="card-img-top" src="{{ $wishlist->product->images->isNotEmpty() ? asset('uploads/product/' . $wishlist->product->images->first()->image) : asset('front-assets/images/product-1.jpg') }}" alt="{{ $wishlist->product->title }}"></a> --}}


                                    <div class="pt-2">
                                        <h3 class="product-title fs-base mb-2"><a href="{{ route('front.product_details', $wishlist->product->slug) }}">{{ $wishlist->product->title }}</a></h3>
                                        <span class="fs-lg text-accent pt-2">Rs{{ number_format($wishlist->product->price, 2) }}</span>

                                         @if ($wishlist->product->compare_price > 0 )
                                <span class="h6 text-underline"><del>{{ number_format($wishlist->product->compare_price, 2) }}</del></span>
                              @endif



                                    </div>
                                </div>
                                <div class="pt-2 ps-sm-3 mx-auto mx-sm-0 text-center">
                                    <button onclick="removeProduct({{ $wishlist->product_id }})" class="btn btn-outline-danger btn-sm" type="button"><i class="fas fa-trash-alt me-2"></i>Remove</button>
                                </div>
                            </div>
                            @endforeach
                            @else
                            <p class="text-center">No products in your wishlist.</p>
                            @endif



                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection


{{-- //for remove product from wishlist --}}
@section('customJs')
<script>
    function removeProduct(id) {
        if (confirm('Are you sure you want to remove this product from your wishlist?')) {
            $.ajax({
                url: '{{ route("account.removeFromWishlist") }}',
                type: 'POST',
                dataType: 'json',
                data: {
                    product_id: id,
                    _token: '{{ csrf_token() }}'
                },
                success: function(response) {
                    // FIXED: Checking response.status instead of response.success
                    if (response.status === true) {

                        // FIXED: Corrected assignment syntax to redirect/refresh page smoothly
                        window.location.href = '{{ route("account.wishlist") }}';

                    } else {
                        alert(response.message);
                    }
                },
                error: function() {
                    alert('An error occurred. Please try again.');
                }
            });
        }
    }
</script>
@endsection
