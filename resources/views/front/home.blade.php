@extends('front.layouts.app')



@section('content')





   



<section class="section-1">

        <div id="carouselExampleIndicators" class="carousel slide carousel-fade" data-bs-ride="carousel" data-bs-interval="false">

            <div class="carousel-inner">

                @if (!empty($banners) && $banners->isNotEmpty())

                    @foreach ($banners as $banner)

                        <div class="carousel-item {{ $loop->first ? 'active' : '' }}">

                            <picture>

                                <source media="(max-width: 799px)" srcset="{{ asset('uploads/banners/' . $banner->image) }}" />

                                <source media="(min-width: 800px)" srcset="{{ asset('uploads/banners/' . $banner->image) }}" />

                                <img src="{{ asset('uploads/banners/' . $banner->image) }}" alt="{{ $banner->title }}" />

                            </picture>



                            <div class="carousel-caption d-flex flex-column align-items-center justify-content-center">

                                <div class="p-3">

                                    <h1 class="display-4 text-white mb-3">{{ $banner->heading }}</h1>

                                    <p class="mx-md-5 px-5">{{ $banner->description }}</p>

                                    @if (!empty($banner->button_text))

                                        <a class="btn btn-outline-light py-2 px-4 mt-3" href="{{ $banner->button_link ?: '#' }}">{{ $banner->button_text }}</a>

                                    @endif

                                </div>

                            </div>

                        </div>

                    @endforeach

                @else



                @endif

            </div>

            @if (!empty($banners) && $banners->count() > 1)

                <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="prev">

                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>

                    <span class="visually-hidden">Previous</span>

                </button>

                <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="next">

                    <span class="carousel-control-next-icon" aria-hidden="true"></span>

                    <span class="visually-hidden">Next</span>

                </button>

            @endif

        </div>

    </section>

    <section class="section-2">

        <div class="container">

            <div class="row">

                <div class="col-lg-3">

                    <div class="box shadow-lg">

                        <div class="fa icon fa-check text-primary m-0 mr-3"></div>

                        <h2 class="font-weight-semi-bold m-0">Quality Product</h5>

                    </div>

                </div>

                <div class="col-lg-3 ">

                    <div class="box shadow-lg">

                        <div class="fa icon fa-shipping-fast text-primary m-0 mr-3"></div>

                        <h2 class="font-weight-semi-bold m-0">Free Shipping</h2>

                    </div>

                </div>

                <div class="col-lg-3">

                    <div class="box shadow-lg">

                        <div class="fa icon fa-exchange-alt text-primary m-0 mr-3"></div>

                        <h2 class="font-weight-semi-bold m-0">14-Day Return</h2>

                    </div>

                </div>

                <div class="col-lg-3 ">

                    <div class="box shadow-lg">

                        <div class="fa icon fa-phone-volume text-primary m-0 mr-3"></div>

                        <h2 class="font-weight-semi-bold m-0">24/7 Support</h5>

                    </div>

                </div>

            </div>

        </div>

    </section>

    <section class="section-3">

        <div class="container">

            <div class="section-title">

                <h2>Categories</h2>

            </div>

            <div class="row pb-3">



                @if (getCategories()->isNotEmpty())

                @foreach (getCategories() as $category)

                <div class="col-lg-3">

                    <div class="cat-card">

                        <div class="left">

                            @if ($category->image != "")

                              <img src="{{ asset('uploads/category/'.$category->image) }}" alt="" class="img-fluid">

                            @endif

                            {{-- <img src="{{ asset('front-assets/images/cat-1.jpg') }}" alt="" class="img-fluid"> --}}

                        </div>

                        <div class="right">

                            <div class="cat-data">

                                <h2>{{ $category->name }}</h2>

                                {{-- <p>100 Products</p> --}}

                            </div>

                        </div>

                    </div>

                </div>

                @endforeach

                 @endif





                    </div>

                </div>

            </div>

        </div>

    </section>



    <section class="section-4 pt-5">

        <div class="container">

            <div class="section-title">

                <h2>Featured Products</h2>

            </div>

            <div class="row pb-3">



                @if($featuredProducts->isNotEmpty())

                @foreach ($featuredProducts as $product)



                 <div class="col-md-3">

                    <div class="card product-card">

                        <div class="product-image position-relative">

                            <a href="{{ route('front.product_details', $product->slug) }}" class="product-img"><img class="card-img-top" src="{{ $product->images->isNotEmpty() ? asset('uploads/product/' . $product->images->first()->image) : asset('front-assets/images/product-1.jpg') }}" alt="{{ $product->title }}"></a>



                            <a onclick="addToWishlist({{ $product->id }})" class="whishlist" href="javascript:void(0);"><i class="far fa-heart"></i></a>



                            <div class="product-action">

                                @if($product->track_qty =='Yes')

                                @if($product->qty > 0)

                                <a class="btn btn-dark" href="javascript:void(0);" onclick="addToCart({{ $product->id }})">

                                    <i class="fa fa-shopping-cart"></i> Add To Cart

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

                                {{-- //end of stock management --}}



                            </div>



                        </div>

                        <div class="card-body text-center mt-3">

                            <a class="h6 link" href="{{ route('front.product_details', $product->slug) }}">{{ $product->title }}</a>

                            <div class="price mt-2">

                                <span class="h5"><strong>{{ $product->price }}</strong></span>



                                @if ($product->compare_price > 0 )

                                <span class="h6 text-underline"><del>{{ $product->compare_price }}</del></span>

                              @endif

                            </div>

                        </div>

                    </div>

                </div>



                @endforeach



                @endif





            </div>

        </div>

    </section>



    <section class="section-4 pt-5">

        <div class="container">

            <div class="section-title">

                <h2>Latest Produsts</h2>

            </div>

            <div class="row pb-3">

              @if($latestProducts->isNotEmpty())

                @foreach ($latestProducts as $product)



                 <div class="col-md-3">

                    <div class="card product-card">

                        <div class="product-image position-relative">

                            <a href="{{ route('front.product_details',$product->slug) }}" class="product-img">

                                <img class="card-img-top" src="{{ $product->images->isNotEmpty() ? asset('uploads/product/' . $product->images->first()->image) : asset('front-assets/images/product-1.jpg') }}" alt="{{ $product->title }}"></a>



                            <a onclick="addToWishlist({{ $product->id }})" class="whishlist" href="javascript:void(0);"><i class="far fa-heart"></i></a>



                            {{-- //this is for stock management if track qty is yes then check the qty and show add to cart button or out of stock --}}

                            <div class="product-action">

                                 @if($product->track_qty =='Yes')

                                @if($product->qty > 0)

                                <a class="btn btn-dark" href="javascript:void(0);" onclick="addToCart({{ $product->id }})">

                                    <i class="fa fa-shopping-cart"></i> Add To Cart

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

                                {{-- //end of stock management --}}





                            </div>

                        </div>

                        <div class="card-body text-center mt-3">

                            <a class="h6 link" href="{{ route('front.product_details', $product->slug) }}">{{ $product->title }}</a>

                            <div class="price mt-2">

                                <span class="h5"><strong>{{ $product->price }}</strong></span>

                                @if ($product->compare_price > 0 )

                                <span class="h6 text-underline"><del>{{ $product->compare_price }}</del></span>

                              @endif

                            </div>

                        </div>

                    </div>

                </div>



                @endforeach



                @endif

            </div>

        </div>

    </section>



    @endsection