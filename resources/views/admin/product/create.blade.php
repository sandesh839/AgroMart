@extends('admin.layouts.app')

@section('main')


    <section class="content-header">
        <div class="container-fluid my-2">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Create Product</h1>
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
        <form action="{{ route('admin.products.store') }}" method="POST" name="productForm" id="productForm" enctype="multipart/form-data">
            @csrf
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-8">
                        <div class="card mb-3">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="mb-3">
                                            <label for="title">Title</label>
                                            <input type="text" name="title" id="title" class="form-control"
                                                placeholder="Title">
                                            <p></p>
                                        </div>
                                    </div>

                                    <div class="col-md-12">
                                        <div class="mb-3">
                                            <label for="slug">Slug</label>
                                            <input type="text" readonly name="slug" id="slug"
                                                class="form-control" placeholder="Slug">
                                            <p></p>
                                        </div>
                                    </div>



                                    <div class="col-md-12">
                                        <div class="mb-3">
                                            <label for="short_description">Short Description</label>
                                            <textarea name="short_description" id="short_description" cols="30" rows="5" class="form-control"
                                                placeholder="Short Description"></textarea>
                                        </div>
                                    </div>

                                    <div class="col-md-12">
                                        <div class="mb-3">
                                            <label for="description">Description</label>
                                            <textarea name="description" id="description" cols="30" rows="10" class="summernote"
                                                placeholder="Description"></textarea>
                                        </div>
                                    </div>

                                    <div class="col-md-12">
                                        <div class="mb-3">
                                            <label for="shipping_returns">Shipping & Returns</label>
                                            <textarea name="shipping_returns" id="shipping_returns" cols="30" rows="10" class="summernote"
                                                placeholder="Shipping & Returns"></textarea>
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
                                                placeholder="Price">
                                            <p></p>
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="mb-3">
                                            <label for="compare_price">Compare at Price</label>
                                            <input type="text" name="compare_price" id="compare_price"
                                                class="form-control" placeholder="Compare Price">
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
                                                placeholder="sku">
                                            <p></p>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="barcode">Barcode</label>
                                            <input type="text" name="barcode" id="barcode" class="form-control"
                                                placeholder="Barcode">
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="mb-3">
                                            <div class="custom-control custom-checkbox">
                                                <input type="hidden" name="track_qty" value="No">
                                                <input class="custom-control-input" type="checkbox" id="track_qty_checkbox"
                                                    checked>
                                                <label for="track_qty_checkbox" class="custom-control-label">Track
                                                    Quantity</label>
                                                <p></p>
                                            </div>
                                        </div>
                                        <div class="mb-3">
                                            <input type="number" min="0" name="qty" id="qty"
                                                class="form-control" placeholder="Qty">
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
                                        <option value="1">Active</option>
                                        <option value="0">Block</option>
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
                                                <option value="{{ $category->id }}">{{ $category->name }}</option>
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
                                        <option value="No">No</option>
                                        <option value="Yes">Yes</option>
                                    </select>
                                    <p></p>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="pb-5 pt-3">
                <button type="submit" class="btn btn-primary">Create</button>
                <a href="{{ route('admin.products.index') }}" class="btn btn-outline-dark ml-3">Cancel</a>
            </div>
            </div>
        </form>
        <!-- /.card -->
    </section>

@endsection

@section('customjs')
    <script>
        $("#productForm").submit(function(e) {
            e.preventDefault();
            var element = $(this);
            $("button[type='submit']").prop('disabled', true);
            // alert('ok');

            $.ajax({
                url: "{{ route('admin.products.store') }}",
                method: "POST",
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

        $('#category').change(function() {
            var category_id = $(this).val();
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
                            ` <option value="${item.id}">${item.name}</option>`);
                    });

                },
                error: function(jqXHR, exception) {
                    console.log("Something went wrong");
                }
            });
        });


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
