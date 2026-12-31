@extends('admin.layouts.app')

@section('main')


	<!-- Content Header (Page header) -->
				<section class="content-header">
					<div class="container-fluid my-2">
						<div class="row mb-2">
							<div class="col-sm-6">
								<h1>Edit Category</h1>
							</div>
							<div class="col-sm-6 text-right">
								<a href="{{ route('admin.categories.index') }}" class="btn btn-primary">Back</a>
							</div>
						</div>
					</div>
					<!-- /.container-fluid -->
				</section>
				<!-- Main content -->
				<section class="content">
					<!-- Default box -->
					<div class="container-fluid">

                        <form action="{{ route('admin.categories.update', $category->id) }}" method="POST" id="categoryForm" name="categoryForm" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')
						<div class="card">
							<div class="card-body">
								<div class="row">
									<div class="col-md-6">
										<div class="mb-3">
											<label for="name">Name</label>
											<input type="text" value="{{$category->name}}" name="name" id="name" class="form-control" placeholder="Name">
										<p></p>
                                        </div>
									</div>
									<div class="col-md-6">
										<div class="mb-3">
											<label for="email">Slug</label>
											<input type="text" readonly value="{{ $category->slug }}" name="slug" id="slug" class="form-control" placeholder="Slug">
											<p></p>
                                        </div>
									</div>

                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="image">Image</label>
                                            <div id="image" class="dropzone dz-clickable">
                                                <div class="dz-message needsclick">
                                                    <i class="fas fa-cloud-upload-alt fa-3x"></i><br>
                                                    <span class="text-muted">Drop files here or click to upload.</span>
                                                </div>
                                            </div>
                                            <input type="hidden" name="image_id" id="image_id" value="">
                                            @if(!empty($category->image) && file_exists(public_path('uploads/category/' . $category->image)))
                                                <div class="mt-3">
                                                    <img src="{{ asset('uploads/category/' . $category->image) }}" alt="{{ $category->name }}" class="img-thumbnail" width="100">
                                                </div>
                                            @endif
                                        </div>
                                    </div>

                                    <div class="col-md-6">
										<div class="mb-3">
											<label for="email">Status</label>
											<select type="text" name="status" id="status" class="form-control" placeholder="Status">
												<option {{ ($category->status==1) ? 'selected' : '' }} value="1">Active</option>
												<option {{ ($category->status==0) ? 'selected' : '' }} value="0">Block</option>
											</select>
											<p></p>
										</div>
									</div>

                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="email">Show on Home</label>
                                            <select type="text" name="showHome" id="showHome" class="form-control" placeholder="Show on Home">
                                                <option {{ ($category->showHome=='Yes') ? 'selected' : '' }} value="Yes">Yes</option>
                                                <option {{ ($category->showHome=='No') ? 'selected' : '' }} value="No">No</option>
                                            </select>
                                            <p></p>
                                        </div>

								</div>
							</div>
						</div>
						<div class="pb-5 pt-3">
							<button class="btn btn-primary">Update</button>
							<a href="{{ route('admin.categories.index') }}" class="btn btn-outline-dark ml-3">Cancel</a>
						</div>
                        </form>

					</div>
					<!-- /.card -->
				</section>
				<!-- /.content -->

@endsection

@section('customjs')
    <script>

        $("#categoryForm").submit(function(e){
            e.preventDefault();
            var element = $(this);

            $.ajax({
                url: "{{ route('admin.categories.update', $category->id) }}",
                method: "put",
                data: element.serialize(),
                dataType: "json",
                success: function(response){

                    if(response["status"] == true){
                        window.location.href = "{{ route('admin.categories.index') }}";
                    }
                    else{

                        if (response['notFound'] == true){
                            // alert(response['message']);
                            window.location.href = "{{ route('admin.categories.index') }}";
                            return;
                        }
                        var errors = response.errors;
                        if(errors['name']){
                            $('#name').addClass('is-invalid').siblings('p').addClass('invalid-feedback').html(errors['name'][0]);
                        } else {
                            $('#name').removeClass('is-invalid').siblings('p').removeClass('invalid-feedback').html('');
                        }

                        if(errors['slug']){
                            $('#slug').addClass('is-invalid').siblings('p').addClass('invalid-feedback').html(errors['slug'][0]);
                        } else {
                            $('#slug').removeClass('is-invalid').siblings('p').removeClass('invalid-feedback').html('');
                        }
                    }

                },
                error: function(jqXHR, exception){
                    var errorMessage = 'Something went wrong';
                    if(jqXHR.responseJSON && jqXHR.responseJSON.message){
                        errorMessage = jqXHR.responseJSON.message;
                    }
                    alert('Error: ' + errorMessage);
                    console.log(jqXHR);
                }

            });
        });


        $('#name').on('keyup change', function(){
            var element = $(this);
            $.ajax({
                url: "{{ route('getSlug') }}",
                method: "GET",
                data: { title: element.val() },
                dataType: "json",
                success: function(response){
                    if(response["status"] == true){
                        $('#slug').val(response["slug"]);
                    }
                }
            });
        });


        //for Dropzone images
        Dropzone.autoDiscover = false;
        const dropZone = $("#image").dropzone({
            url: "{{ route('temp-upload-create') }}",
            paramName: "image",
            maxFilesize: 2,
            acceptedFiles: 'image/jpeg,image/png,image/gif',
            addRemoveLinks: true,
            headers: {
                'X-CSRF-TOKEN': "{{ csrf_token() }}"
            },
            success: function(file, response) {
                $('#image_id').val(response.image_id);
            }
        });


    </script>

@endsection
