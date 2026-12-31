@extends('front.layouts.app')

@section('content')
    <section class="section-5 pt-3 pb-3 mb-3 bg-white">
        <div class="container">
            <div class="light-font">
                <ol class="breadcrumb primary-color mb-0">
                    <li class="breadcrumb-item"><a class="white-text" href="{{ route('front.home') }}">Home</a></li>
                    <li class="breadcrumb-item"><a class="white-text" href="{{ route('front.shop') }}">Shop</a></li>
                    <li class="breadcrumb-item">{{ $product->title }}</li>
                </ol>
            </div>
        </div>
    </section>

    <section class="section-7 pt-3 mb-3">
        <div class="container">
            <div class="row">

                {{-- Displays the session flash messages successfully after standard redirects --}}
                @include('admin.message')

                {{-- Container for dynamic AJAX warning alert (e.g. Already rated) --}}
                <div id="ajax-alert-container"></div>

                <div class="col-md-5">
                    <div id="product-carousel" class="carousel slide" data-bs-ride="carousel">
                        <div class="carousel-inner bg-light">
                            @if ($product->images->isNotEmpty())
                                @foreach ($product->images as $key => $image)
                                    <div class="carousel-item {{ $key === 0 ? 'active' : '' }}">
                                        <img class="w-100 h-100" src="{{ asset('uploads/product/' . $image->image) }}" alt="{{ $product->title }}">
                                    </div>
                                @endforeach
                            @endif
                        </div>
                        <a class="carousel-control-prev" href="#product-carousel" data-bs-slide="prev">
                            <i class="fa fa-2x fa-angle-left text-dark"></i>
                        </a>
                        <a class="carousel-control-next" href="#product-carousel" data-bs-slide="next">
                            <i class="fa fa-2x fa-angle-right text-dark"></i>
                        </a>
                    </div>
                </div>

                <div class="col-md-7">
                    <div class="bg-light right">
                        <h1>{{ $product->title }}</h1>
                        <div class="d-flex mb-3">
                            {{-- <div class="text-primary mr-2">
                                <small class="fas fa-star"></small>
                                <small class="fas fa-star"></small>
                                <small class="fas fa-star"></small>
                                <small class="fas fa-star-half-alt"></small>
                                <small class="far fa-star"></small>
                            </div> --}}

                            <div class="back-stars">
                                                    <i class="fa fa-star" aria-hidden="true"></i>
                                                    <i class="fa fa-star" aria-hidden="true"></i>
                                                    <i class="fa fa-star" aria-hidden="true"></i>
                                                    <i class="fa fa-star" aria-hidden="true"></i>
                                                    <i class="fa fa-star" aria-hidden="true"></i>
                                                    <div class="front-stars" style="width: {{ ($averageRating / 5) * 100 }}%">
                                                        <i class="fa fa-star" aria-hidden="true"></i>
                                                        <i class="fa fa-star" aria-hidden="true"></i>
                                                        <i class="fa fa-star" aria-hidden="true"></i>
                                                        <i class="fa fa-star" aria-hidden="true"></i>
                                                        <i class="fa fa-star" aria-hidden="true"></i>
                                                    </div>
                                                </div>
                            <small class="">({{ ($product->product_ratings_count > 1) ?
                                             $product->product_ratings_count . ' Reviews' :
                                              $product->product_ratings_count . ' Review' }})</small>


                        </div>

                        @if ($product->compare_price > 0)
                            <h2 class="price text-secondary"><del>Rs {{ number_format($product->compare_price, 2) }}</del></h2>
                        @endif

                        <h2 class="price">Rs {{ number_format($product->price, 2) }}</h2>
                        <p>{!! $product->short_description !!}</p>

                        <div class="product-action">
                            @if ($product->track_qty == 'Yes')
                                @if ($product->qty > 0)
                                    <a class="btn btn-dark" href="javascript:void(0);" onclick="addToCart({{ $product->id }})">
                                        <i class="fa fa-shopping-cart"></i> &nbsp;Add To Cart
                                    </a>
                                @else
                                    <a class="btn btn-dark disabled" href="javascript:void(0);">
                                        <i class="fa fa-shopping-cart"></i> Out of Stock
                                    </a>
                                @endif
                            @else
                                <a class="btn btn-dark" href="javascript:void(0);" onclick="addToCart({{ $product->id }})">
                                    <i class="fa fa-shopping-cart"></i> Add To Cart
                                </a>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="col-md-12 mt-5">
                    <div class="bg-light">
                        <ul class="nav nav-tabs" id="myTab" role="tablist">
                            <li class="nav-item" role="presentation">
                                <button class="nav-link active" id="description-tab" data-bs-toggle="tab" data-bs-target="#description" type="button" role="tab" aria-controls="description" aria-selected="true">Description</button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="shipping-tab" data-bs-toggle="tab" data-bs-target="#shipping" type="button" role="tab" aria-controls="shipping" aria-selected="false">Shipping & Returns</button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="reviews-tab" data-bs-toggle="tab" data-bs-target="#reviews" type="button" role="tab" aria-controls="reviews" aria-selected="false">Reviews</button>
                            </li>
                        </ul>

                        <div class="tab-content" id="myTabContent">
                            <div class="tab-pane fade show active" id="description" role="tabpanel" aria-labelledby="description-tab">
                                {!! $product->description !!}
                            </div>
                            <div class="tab-pane fade" id="shipping" role="tabpanel" aria-labelledby="shipping-tab">
                                {!! $product->shipping_returns !!}
                            </div>

                            <div class="tab-pane fade" id="reviews" role="tabpanel" aria-labelledby="reviews-tab">
                                <div class="col-md-8">
                                    <div class="row">
                                        <form action="" method="POST" name="productRatingForm" id="productRatingForm">
                                            @csrf
                                            <h3 class="h4 pb-3">Write a Review</h3>

                                            <div class="form-group col-md-6 mb-3">
                                                <label for="username">Username</label>
                                                <input type="text" class="form-control" name="username" id="username" placeholder="Username">
                                                <p class="invalid-feedback" id="username-error"></p>
                                            </div>

                                            <div class="form-group col-md-6 mb-3">
                                                <label for="email">Email</label>
                                                <input type="text" class="form-control" name="email" id="email" placeholder="Email">
                                                <p class="invalid-feedback" id="email-error"></p>
                                            </div>

                                            <div class="form-group mb-3">
                                                <label for="rating">Rating</label>
                                                <br>
                                                <div class="rating" style="width: 10rem">
                                                    <input id="rating-5" type="radio" name="rating" value="5" /><label for="rating-5"><i class="fas fa-3x fa-star"></i></label>
                                                    <input id="rating-4" type="radio" name="rating" value="4" /><label for="rating-4"><i class="fas fa-3x fa-star"></i></label>
                                                    <input id="rating-3" type="radio" name="rating" value="3" /><label for="rating-3"><i class="fas fa-3x fa-star"></i></label>
                                                    <input id="rating-2" type="radio" name="rating" value="2" /><label for="rating-2"><i class="fas fa-3x fa-star"></i></label>
                                                    <input id="rating-1" type="radio" name="rating" value="1" /><label for="rating-1"><i class="fas fa-3x fa-star"></i></label>
                                                </div>
                                                <p class="text-danger small d-none" id="rating-error"></p>
                                            </div>

                                            <div class="form-group mb-3">
                                                <label for="comment">How was your overall experience?</label>
                                                <textarea name="comment" id="comment" class="form-control" cols="30" rows="10" placeholder="How was your overall experience?"></textarea>
                                                <p class="invalid-feedback" id="comment-error"></p>
                                            </div>

                                            <div>
                                                <button type="submit" class="btn btn-dark">Submit</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>

                                <div class="col-md-12 mt-5">
                                    <div class="overall-rating mb-3">
                                        <div class="d-flex">
                                            <h1 class="h3 pe-3">{{ number_format($averageRating, 1) }}</h1>
                                            <div class="star-rating mt-2" title="{{ $averageRatingPercentage }}%">
                                                <div class="back-stars">
                                                    <i class="fa fa-star" aria-hidden="true"></i>
                                                    <i class="fa fa-star" aria-hidden="true"></i>
                                                    <i class="fa fa-star" aria-hidden="true"></i>
                                                    <i class="fa fa-star" aria-hidden="true"></i>
                                                    <i class="fa fa-star" aria-hidden="true"></i>
                                                    <div class="front-stars" style="width: {{ ($averageRating / 5) * 100 }}%">
                                                        <i class="fa fa-star" aria-hidden="true"></i>
                                                        <i class="fa fa-star" aria-hidden="true"></i>
                                                        <i class="fa fa-star" aria-hidden="true"></i>
                                                        <i class="fa fa-star" aria-hidden="true"></i>
                                                        <i class="fa fa-star" aria-hidden="true"></i>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="pt-2 ps-2">({{ ($product->product_ratings_count > 1) ?
                                             $product->product_ratings_count . ' Reviews' :
                                              $product->product_ratings_count . ' Review' }})</div>
                                        </div>
                                    </div>

                                    @if($product->product_ratings->isNotEmpty())
                                        @foreach ($product->product_ratings as $rating)
                                            <div class="rating-group mb-4">
                                        <span><strong>{{ $rating->username }}</strong></span>
                                        <div class="star-rating mt-2" title="{{ ($rating->rating / 5) * 100 }}%">
                                            <div class="back-stars">
                                                <i class="fa fa-star" aria-hidden="true"></i>
                                                <i class="fa fa-star" aria-hidden="true"></i>
                                                <i class="fa fa-star" aria-hidden="true"></i>
                                                <i class="fa fa-star" aria-hidden="true"></i>
                                                <i class="fa fa-star" aria-hidden="true"></i>
                                                <div class="front-stars" style="width: {{ ($rating->rating / 5) * 100 }}%">
                                                    <i class="fa fa-star" aria-hidden="true"></i>
                                                    <i class="fa fa-star" aria-hidden="true"></i>
                                                    <i class="fa fa-star" aria-hidden="true"></i>
                                                    <i class="fa fa-star" aria-hidden="true"></i>
                                                    <i class="fa fa-star" aria-hidden="true"></i>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="my-3">
                                            <p>{{ $rating->comment }}</p>
                                        </div>
                                    </div>
                                        @endforeach
                                     @else
                                        <p class="text-muted">No reviews yet. Be the first to review this product!</p>
                                     @endif

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@section('customJs')
    <script type="text/javascript">
        $('#productRatingForm').submit(function(e) {
            e.preventDefault();

            var formData = $(this).serializeArray();
            $("button[type=submit]").prop('disabled', true); // Prevent duplicate form spam clicks

            $.ajax({
                url: "{{ route('front.submitRating', $product->id) }}",
                method: "POST",
                data: formData,
                dataType: "json",
                success: function(response) {
                    $("button[type=submit]").prop('disabled', false);

                    if (response.status === false || response.status === 'false') {

                        // Handle user duplication warnings (Already rated)
                        if (response.isDuplicate) {
                            $('#ajax-alert-container').html(
                                '<div class="alert alert-danger alert-dismissible fade show" role="alert">' +
                                response.message +
                                '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>'
                            );
                            return;
                        }

                        var errors = response.errors;

                        // Username Validation Fix
                        if (errors.username) {
                            $('#username').addClass('is-invalid');
                            $('#username-error').html(errors.username[0]).show();
                        } else {
                            $('#username').removeClass('is-invalid');
                            $('#username-error').html('').hide();
                        }

                        // Email Validation
                        if (errors.email) {
                            $('#email').addClass('is-invalid');
                            $('#email-error').html(errors.email[0]).show();
                        } else {
                            $('#email').removeClass('is-invalid');
                            $('#email-error').html('').hide();
                        }

                        // Rating Star Radio Validation
                        if (errors.rating) {
                            $('#rating-error').removeClass('d-none').html(errors.rating[0]).show();
                        } else {
                            $('#rating-error').addClass('d-none').html('').hide();
                        }

                        // Comment Validation
                        if (errors.comment) {
                            $('#comment').addClass('is-invalid');
                            $('#comment-error').html(errors.comment[0]).show();
                        } else {
                            $('#comment').removeClass('is-invalid');
                            $('#comment-error').html('').hide();
                        }

                    } else {
                        // FIX: Proper assignment of window redirection string values
                        window.location.href = "{{ route('front.product_details', $product->slug) }}";
                    }
                },
                error: function() {
                    $("button[type=submit]").prop('disabled', false);
                    alert("Something went wrong. Please try again.");
                }
            });
        });
    </script>
@endsection
