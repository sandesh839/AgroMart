@extends('front.layouts.app')

@section('content')

    <section class="section-5 pt-3 pb-3 mb-3 bg-white">
        <div class="container">
            <div class="light-font">
                <ol class="breadcrumb primary-color mb-0">
                    <li class="breadcrumb-item"><a class="white-text" href="{{ route('front.home') }}">Home</a></li>
                    <li class="breadcrumb-item active">Shop</li>
                </ol>
            </div>
        </div>
    </section>

    <section class="section-6 pt-5">
        <div class="container">
            <div class="row">
                <div class="col-md-3 sidebar">
                    <div class="sub-title">
                        <h2>Categories</h2>
                    </div>

                    <div class="card">
                        <div class="card-body">
                            <div class="accordion accordion-flush" id="accordionExample">
                                @if ($categories->isNotEmpty())
                                    @foreach ($categories as $category)
                                        <div class="accordion-item">
                                            @if ($category->sub_category->isNotEmpty())
                                                <h2 class="accordion-header" id="heading{{ $category->id }}">
                                                    <button class="accordion-button collapsed" type="button"
                                                        data-bs-toggle="collapse"
                                                        data-bs-target="#collapse{{ $category->id }}" aria-expanded="false"
                                                        aria-controls="collapse{{ $category->id }}">
                                                        {{ $category->name }}
                                                    </button>
                                                </h2>
                                            @else
                                                <div class="accordion-header">
                                                    <a href="{{ route('front.shop', $category->slug) }}"
                                                        class="nav-item nav-link {{ $categorySelected == $category->id ? 'text-primary' : '' }}">{{ $category->name }}</a>
                                                </div>
                                            @endif

                                            @if ($category->sub_category->isNotEmpty())
                                                <div id="collapse{{ $category->id }}"
                                                    class="accordion-collapse collapse {{ $categorySelected == $category->id ? 'show' : '' }}"
                                                    aria-labelledby="heading{{ $category->id }}"
                                                    data-bs-parent="#accordionExample">
                                                    <div class="accordion-body">
                                                        <div class="navbar-nav">
                                                            @foreach ($category->sub_category as $subcategory)
                                                                <a href="{{ route('front.shop', [$category->slug, $subcategory->slug]) }}"
                                                                    class="nav-item nav-link {{ $subCategorySelected == $subcategory->id ? 'text-primary' : '' }}">
                                                                    {{ $subcategory->name }}
                                                                </a>
                                                            @endforeach
                                                        </div>
                                                    </div>
                                                </div>
                                            @endif
                                        </div>
                                    @endforeach
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="sub-title mt-5">
                        <h2>Price</h2>
                    </div>
                    <div class="card">
                        <div class="card-body">
                            <input type="text" class="js-range-slider" name="price_range" value="" />
                        </div>
                    </div>
                </div>

                <div class="col-md-9">
                    <div class="row pb-3">
                        <div class="col-12 pb-1">
                            <div class="d-flex align-items-center justify-content-end mb-4">
                                <div class="ml-2">
                                    <select name="sort" id="sort" class="form-control">
                                        <option value="latest" {{ $data['sort'] == 'latest' ? 'selected' : '' }}>Latest
                                        </option>
                                        <option value="price_high" {{ $data['sort'] == 'price_high' ? 'selected' : '' }}>
                                            Price High</option>
                                        <option value="price_low" {{ $data['sort'] == 'price_low' ? 'selected' : '' }}>
                                            Price Low</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        @if ($products->isNotEmpty())
                            @foreach ($products as $product)
                                <div class="col-md-4 mb-4">
                                    <div class="card product-card">
                                        <div class="product-image position-relative">
                                            <a href="{{ route('front.product_details', $product->slug) }}"
                                                class="product-img">
                                                <img class="card-img-top"
                                                    src="{{ $product->images->isNotEmpty() ? asset('uploads/product/' . $product->images->first()->image) : asset('front-assets/images/product-1.jpg') }}"
                                                    alt="{{ $product->title }}">
                                            </a>
                                            <a class="whishlist" href="#"><i class="far fa-heart"></i></a>

                                            <div class="product-action">
                                                @if ($product->track_qty == 'Yes')
                                                    @if ($product->qty > 0)
                                                        <a class="btn btn-dark" href="javascript:void(0);"
                                                            onclick="addToCart({{ $product->id }})">
                                                            <i class="fa fa-shopping-cart"></i> Add To Cart
                                                        </a>
                                                    @else
                                                        <a class="btn btn-dark disabled" href="javascript:void(0);">
                                                            <i class="fa fa-shopping-cart"></i> Out of Stock
                                                        </a>
                                                    @endif
                                                @else
                                                    <a class="btn btn-dark" href="javascript:void(0);"
                                                        onclick="addToCart({{ $product->id }})">
                                                        <i class="fa fa-shopping-cart"></i> Add To Cart
                                                    </a>
                                                @endif
                                                {{-- //end of stock management --}}


                                            </div>
                                        </div>
                                        <div class="card-body text-center mt-3">
                                            <a class="h6 link"
                                                href="{{ route('front.product_details', $product->slug) }}">{{ $product->title }}</a>
                                            <div class="price mt-2">
                                                <span
                                                    class="h5"><strong>Rs{{ number_format($product->price, 2) }}</strong></span>

                                                @if ($product->compare_price > 0)
                                                    <span
                                                        class="h6 text-underline"><del>Rs{{ number_format($product->compare_price, 2) }}</del></span>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        @endif

                        <div class="col-md-12 pt-5">
                            {{ $products->links() }}
                            {{-- <nav aria-label="Page navigation example">
                                <ul class="pagination justify-content-end">
                                    <li class="page-item disabled">
                                        <a class="page-link" href="#" tabindex="-1" aria-disabled="true">Previous</a>
                                    </li>
                                    <li class="page-item"><a class="page-link" href="#">1</a></li>
                                    <li class="page-item"><a class="page-link" href="#">2</a></li>
                                    <li class="page-item"><a class="page-link" href="#">3</a></li>
                                    <li class="page-item">
                                        <a class="page-link" href="#">Next</a>
                                    </li>
                                </ul>
                            </nav> --}}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection

@section('customJs')
    <script>
        // Trigger filter when sorting changes
        $("#sort").change(function() {
            applyFilter();
        });

        $(function() {
            // Initialize Slider
            var $range = $(".js-range-slider");
            $range.ionRangeSlider({
                skin: "round", // Changed from 'round' to 'flat' to match the design
                type: "double",
                min: 0,
                max: 1000,
                from: {{ $priceMax ?? 0 }}, // Ensure these variables exist in your controller
                to: {{ $priceMax ?? 1000 }},
                grid: false,
                max_postfix: "+",
                hide_min_max: true,
                prefix: "Rs ",
                onFinish: function(data) {
                    applyFilter();
                }
            });
        });

        function applyFilter() {
            let url = new URL(window.location.href);
            let slider = $(".js-range-slider").data("ionRangeSlider");

            // 1. Set Price Params
            url.searchParams.set('price_min', slider.result.from);
            url.searchParams.set('price_max', slider.result.to);

            // 2. Set Sort Param
            url.searchParams.set('sort', $('#sort').val());

            // 3. Reset Page to 1 when filtering
            url.searchParams.delete('page');


            // Redirect
            window.location.href = url.toString();
        }
    </script>
@endsection
