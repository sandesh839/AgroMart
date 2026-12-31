@extends('admin.layouts.app')

@section('main')


    <section class="content-header">
        <div class="container-fluid my-2">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Edit Product</h1>
                </div>
                <div class="col-sm-6 text-right">
                    <a href="{{ route('admin.products.index') }}" class="btn btn-primary">Back</a>
                </div>
            </div>
        </div>
        <!-- /.container-fluid -->
    </section>
    <!-- Main content -->
    <section class="content">
        <!-- Default box -->
        <form action="{{ route('admin.products.update', $product->id) }}" method="POST" name="productForm" id="productForm" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-8">
                        @include('admin.message')
                        <div class="card mb-3">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="mb-3">
                                            <label for="title">Title</label>
                                            <input type="text" name="title" id="title" class="form-control"
                                                placeholder="Title" value="{{ $product->title }}">
                                            <p></p>
                                        </div>
                                    </div>

                                    <div class="col-md-12">
                                        <div class="mb-3">
                                            <label for="slug">Slug</label>
                                            <input type="text" readonly name="slug" id="slug"
                                                class="form-control" placeholder="Slug" value="{{ $product->slug }}">
                                            <p></p>
                                        </div>
                                    </div>

                                    <div class="col-md-12">
                                        <div class="mb-3">
                                            <label for="short_description">Short Description</label>
                                            <textarea name="short_description" id="short_description" cols="30" rows="5" class="form-control"
                                                placeholder="">{{ $product->short_description }}</textarea>
                                        </div>
                                    </div>

                                    <div class="col-md-12">
                                        <div class="mb-3">
                                            <label for="description">Description</label>
                                            <textarea name="description" id="description" cols="30" rows="10" class="summernote"
                                                placeholder="Description">{{ $product->description }}</textarea>
                                        </div>
                                    </div>

                                    <div class="col-md-12">
                                        <div class="mb-3">
                                            <label for="shipping_returns">Shipping & Returns</label>
                                            <textarea name="shipping_returns" id="shipping_returns" cols="30" rows="10" class="summernote"
                                                placeholder="Shipping & Returns">{{ $product->shipping_returns }}</textarea>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>
                        <div class="card mb-3">
                            <div class="card-body">
                                <h2 class="h4 mb-3">Media</h2>
                                <div id="image" class="dropzone dz-clickable">
                                    <div class="dz-message needsclick">
                                        <br>Drop files here or click to upload.<br><br>
                                    </div>
                                </div>
                            </div>
                        </div>

                        @if($product->images->isNotEmpty())
                            <div class="card mb-3">
                                <div class="card-body">
                                    <h2 class="h4 mb-3">Existing Images</h2>
                                    <div class="row">
                                        @foreach($product->images as $productImage)
                                            <div class="col-md-3 mb-3" id="image-card-{{ $productImage->id }}">
                                                <img src="{{ asset('uploads/product/' . $productImage->image) }}" class="img-thumbnail" alt="Product image">
                                                <div class="mt-2 text-center">
                                                    <button type="button" class="btn btn-sm btn-danger" onclick="deleteProductImage({{ $productImage->id }})">Delete</button>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        @endif

                        <div class="row" id="product-gallery">
                            <!-- Uploaded images will be displayed here -->


                        </div>

                        <div class="card mb-3">
                            <div class="card-body">
                                <h2 class="h4 mb-3">Pricing</h2>
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="mb-3">
                                            <label for="price">Price</label>
                                            <input type="text" name="price" id="price" class="form-control"
                                                placeholder="Price" value="{{ $product->price }}">
                                            <p></p>
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="mb-3">
                                            <label for="compare_price">Compare at Price</label>
                                            <input type="text" name="compare_price" id="compare_price"
                                                class="form-control" placeholder="Compare Price" value="{{ $product->compare_price }}">
                                            <p class="text-muted mt-3">
                                                To show a reduced price, move the product’s original price into Compare at
                                                price. Enter a lower value into Price.
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="card mb-3">
                            <div class="card-body">
                                <h2 class="h4 mb-3">Inventory</h2>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="sku">SKU (Stock Keeping Unit)</label>
                                            <input type="text" name="sku" id="sku" class="form-control"
                                                placeholder="sku" value="{{ $product->sku }}">
                                            <p></p>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="barcode">Barcode</label>
                                            <input type="text" name="barcode" id="barcode" class="form-control"
                                                placeholder="Barcode" value="{{ $product->barcode }}">
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="mb-3">
                                            <div class="custom-control custom-checkbox">
                                                <input type="hidden" name="track_qty" value="No">
                                                <input class="custom-control-input" type="checkbox" id="track_qty_checkbox"
                                                    {{ $product->track_qty == 'Yes' ? 'checked' : '' }}>
                                                <label for="track_qty_checkbox" class="custom-control-label">Track
                                                    Quantity</label>
                                                <p></p>
                                            </div>
                                        </div>
                                        <div class="mb-3">
                                            <input type="number" min="0" name="qty" id="qty"
                                                class="form-control" placeholder="Qty" value="{{ $product->qty }}">
                                            <p></p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card mb-3">
                            <div class="card-body">
                                <h2 class="h4 mb-3">Product status</h2>
                                <div class="mb-3">
                                    <select name="status" id="status" class="form-control">
                                        <option value="1" {{ $product->status == 1 ? 'selected' : '' }}>Active</option>
                                        <option value="0" {{ $product->status == 0 ? 'selected' : '' }}>Block</option>
                                    </select>

                                </div>
                            </div>
                        </div>
                        <div class="card">
                            <div class="card-body">
                                <h2 class="h4  mb-3">Product category</h2>
                                <div class="mb-3">
                                    <label for="category">Category</label>
                                    <select name="category" id="category" class="form-control">
                                        <option value="">Select a Category</option>

                                        @if ($categories->isNotEmpty())
                                            @foreach ($categories as $category)
                                                <option value="{{ $category->id }}" {{ $product->category_id == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                                            @endforeach
                                        @endif
                                    </select>
                                    <p></p>




                                </div>
                                <div class="mb-3">
                                    <label for="category">Sub category</label>
                                    <select name="sub_category" id="sub_category" class="form-control">
                                        <option value="">Select a Sub-Category</option>


                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="card mb-3">
                            <div class="card-body">
                                <h2 class="h4 mb-3">Featured product</h2>
                                <div class="mb-3">
                                    <select name="is_featured" id="is_featured" class="form-control">
                                        <option value="No" {{ $product->is_featured == 'No' ? 'selected' : '' }}>No</option>
                                        <option value="Yes" {{ $product->is_featured == 'Yes' ? 'selected' : '' }}>Yes</option>
                                    </select>
                                    <p></p>

                                </div>
                            </div>
                        </div>

                        {{-- //for related products show in edit page --}}
                        <div class="card mb-3">
                            <div class="card-body">
                                <h2 class="h4 mb-3">Related Products</h2>
                                <div class="mb-3 ">
                                    <select class="related-products w-100" name="related_products[]" id="related_products" multiple>
                                        @if (!empty($productArray))
                                            @foreach ($productArray as $item)
                                                <option value="{{ $item->id }}" selected>{{ $item->title }}</option>
                                            @endforeach
                                        @endif
                                    </select>
                                    <p class="text-danger"></p>
                                </div>
                            </div>
                        </div>

                        </div>
                    </div>
            </div>

            <div class="pb-5 pt-3">
                <button type="submit" class="btn btn-primary">Update Product</button>
                <a href="{{ route('admin.products.index') }}" class="btn btn-outline-dark ml-3">Cancel</a>
            </div>
            </div>
        </form>
        <!-- /.card -->
    </section>

@endsection

@section('customjs')

{{-- //for related products show in edit page --}}
<script>
$('.related-products').select2({
    placeholder: 'Search and select related products',
    closeOnSelect: false,
    ajax: {
        url: '{{ route('products.related_products') }}',
        dataType: 'json',
        minimumInputLength: 3,
        processResults: function (data) {
            return {
                results: data.tags
            };
        }
    }
});
</script>



    <script>
        let selectedSubCategory = @json($product->sub_category_id);

        $("#productForm").submit(function(e) {
            e.preventDefault();
            var element = $(this);
            $("button[type='submit']").prop('disabled', true);
            // alert('ok');

            $.ajax({
                url: "{{ route('admin.products.update', $product->id) }}",
                method: "PUT",
                data: element.serializeArray(),
                dataType: "json",
                success: function(response) {
            $("button[type='submit']").prop('disabled', false);

                    if (response["status"] == true) {

                        window.location.href = "{{ route('admin.products.index') }}";

                        // $('#title').removeClass('is-invalid').siblings('p').removeClass(
                        //     'invalid-feedback').html('');
                        // $('#slug').removeClass('is-invalid').siblings('p').removeClass(
                        //     'invalid-feedback').html('');
                        // $('#price').removeClass('is-invalid').siblings('p').removeClass(
                        //     'invalid-feedback').html('');
                        // $('#sku').removeClass('is-invalid').siblings('p').removeClass(
                        //     'invalid-feedback').html('');
                        // $('#track_qty').removeClass('is-invalid').siblings('p').removeClass(
                        //     'invalid-feedback').html('');
                        // $('#qty').removeClass('is-invalid').siblings('p').removeClass(
                        //     'invalid-feedback').html('');
                        // $('#category').removeClass('is-invalid').siblings('p').removeClass(
                        //     'invalid-feedback').html('');
                        // $('#is_featured').removeClass('is-invalid').siblings('p').removeClass(
                        //     'invalid-feedback').html('');

                    } else {
                        var errors = response.errors;
                        // if (errors['title']) {
                        //     $('#title').addClass('is-invalid').siblings('p').addClass(
                        //         'invalid-feedback').html(errors['title'][0]);
                        // } else {
                        //     $('#title').removeClass('is-invalid').siblings('p').removeClass(
                        //         'invalid-feedback').html('');
                        // }


                        //for remove errors when input field is valid
                        $("input[type='text'], select").removeClass('is-invalid');
                        $("input[type='number'], select").removeClass('is-invalid');


                        //errors show for all fields in create product page
                        $(".error").removeClass('invalid-feedback').html('');

                        $.each(errors, function(key, value) {
                            $('#' + key).addClass('is-invalid').siblings('p').addClass(
                                    'invalid-feedback')
                                .html(value[0]);
                        });
                    }

                },
                error: function(jqXHR, exception) {
                    console.log("Something went wrong");
                }

            });
        });


        //for slug

        $('#title').change(function() {
            element = $(this);
            $.ajax({
                url: "{{ route('getSlug') }}",
                method: "GET",
                data: {
                    title: element.val()
                },
                dataType: "json",
                success: function(response) {
                    if (response["status"] == true) {
                        $('#slug').val(response["slug"]);
                    }
                }
            });
        });

        $('#track_qty_checkbox').change(function() {
            if ($(this).is(':checked')) {
                $('input[name="track_qty"]').val('Yes');
            } else {
                $('input[name="track_qty"]').val('No');
            }
        });

        $('#track_qty_checkbox').trigger('change');


        //for sub-categories show in products create page

        function loadSubCategories(category_id, selected_id = null) {
            $.ajax({
                url: "{{ route('admin.get_sub_categories') }}",
                method: "GET",
                data: {
                    category_id: category_id
                },
                dataType: "json",
                success: function(response) {

                    $('#sub_category').find('option').not(':first').remove();
                    $.each(response['sub_categories'], function(key, item) {
                        $('#sub_category').append(
                            `<option value="${item.id}" ${selected_id == item.id ? 'selected' : ''}>${item.name}</option>`
                        );
                    });

                },
                error: function(jqXHR, exception) {
                    console.log("Something went wrong");
                }
            });
        }

        $('#category').change(function() {
            loadSubCategories($(this).val());
        });

        if ($('#category').val() !== '') {
            loadSubCategories($('#category').val(), selectedSubCategory);
        }


        //for delete product image
        function deleteProductImage(id){
            if(!confirm('Delete this image?')) return;

            var url = "{{ route('admin.products.images.destroy', ':id') }}";
            var newUrl = url.replace(':id', id);

            $.ajax({
                url: newUrl,
                method: 'DELETE',
                dataType: 'json',
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                success: function(response){
                    if(response.status == true){
                        $('#image-card-' + id).remove();
                    } else {
                        alert(response.message || 'Could not delete image');
                    }
                },
                error: function(jqXHR){
                    console.log(jqXHR.responseText);
                    alert('Something went wrong');
                }
            });
        }


        //for Dropzone images
        Dropzone.autoDiscover = false;
        const dropZone = $("#image").dropzone({
            init: function() {
                this.on("addedfile", function(file) {
                    // Limit the number of files to 5
                    if (this.files.length > 5) {
                        this.removeFile(file);
                        alert("You can only upload up to 5 images.");
                    }
                });
            },
            url: "{{ route('admin.products.upload_images') }}",
            paramName: "image",
            maxFilesize: 2, // MB
            acceptedFiles: 'image/jpeg,image/png,image/gif',
            addRemoveLinks: true,
            headers: {
                'X-CSRF-TOKEN': "{{ csrf_token() }}"
            },
            success: function(file, response) {
                // Append hidden input with temp image id
                $('#productForm').append(
                    `<input type="hidden" name="image_ids[]" value="${response.image_id}">`
                );
                file.previewElement.setAttribute('data-image-id', response.image_id);
            },
            removedfile: function(file) {
                var imageId = file.previewElement.getAttribute('data-image-id');
                // Remove the corresponding hidden input
                $(`input[name="image_ids[]"][value="${imageId}"]`).remove();
                // Remove the file preview element
                file.previewElement.remove();
            }

            //for product gallery show after create product


        });
    </script>
@endsection
