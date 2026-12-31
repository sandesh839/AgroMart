@extends('admin.layouts.app')

@section('main')


	<section class="content-header">
					<div class="container-fluid my-2">
						<div class="row mb-2">
							<div class="col-sm-6">
								<h1>Create Sub Category</h1>
							</div>
							<div class="col-sm-6 text-right">
								<a href="{{ route('admin.sub_categories.index') }}" class="btn btn-primary">Back</a>
							</div>
						</div>
					</div>
					<!-- /.container-fluid -->
				</section>
				<!-- Main content -->
				<section class="content">
					<!-- Default box -->
					<div class="container-fluid">

                        <form action="{{ route('admin.sub_categories.store') }}" method="POST" id="subCategoryForm" name="subCategoryForm" enctype="multipart/form-data">
                            @csrf
						<div class="card">
							<div class="card-body">
								<div class="row">
                                    <div class="col-md-12">
										<div class="mb-3">
											<label for="name">Category</label>
											<select name="category" id="category" class="form-control">

                                                <option value="">Select a Category</option>
                                                <p></p>
                                                @if ($categories->isNotEmpty())
                                                    @foreach ($categories as $category)
                                                        <option value="{{ $category->id }}">{{ $category->name }}</option>

                                                    @endforeach
                                                @endif
                                            </select>
                                            <p></p>
										</div>
									</div>
									<div class="col-md-6">
										<div class="mb-3">
											<label for="name">Name</label>
											<input type="text" name="name"
                                             id="name" class="form-control" placeholder="Name">

                                           <p></p>

										</div>
									</div>
									<div class="col-md-6">
										<div class="mb-3">
											<label for="slug">Slug</label>
											<input type="text" readonly name="slug" id="slug" class="form-control" placeholder="Slug">

                                            <p></p>
										</div>
									</div>

                                    <div class="col-md-6">
										<div class="mb-3">
											<label for="status">Status</label>
											<select name="status" id="status" class="form-control">
												<option value="1">Active</option>
												<option value="0">Inactive</option>
											</select>
										</div>
									</div>

                                    <div class="col-md-6">
										<div class="mb-3">
											<label for="email">Show on Home</label>
											<select type="text" name="showHome" id="showHome" class="form-control" placeholder="Show on Home">
												<option value="Yes">Yes</option>
												<option value="No">No</option>
											</select>
											<p></p>
										</div>
									</div>

								</div>
							</div>
						</div>
						<div class="pb-5 pt-3">
							<button type="submit" class="btn btn-primary">Create</button>
							<a href="{{ route('admin.sub_categories.index') }}" class="btn btn-outline-dark ml-3">Cancel</a>
						</div>
                        </form>
					</div>
					<!-- /.card -->
				</section>


@endsection

@section('customjs')
    <script>
        $("#subCategoryForm").submit(function(e){
            e.preventDefault();
            var element = $(this);
            // alert('ok');

            $.ajax({
                url: "{{ route('admin.sub_categories.store') }}",
                method: "POST",
                data: element.serializeArray(),
                dataType: "json",
                success: function(response){

                    if(response["status"] == true){

                        window.location.href = "{{ route('admin.sub_categories.index') }}";

                      $('#name').removeClass('is-invalid').siblings('p').removeClass('invalid-feedback').html('');
                      $('#slug').removeClass('is-invalid').siblings('p').removeClass('invalid-feedback').html('');

                    }
                    else{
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

                     if(errors['category']){
                        $('#category').addClass('is-invalid').siblings('p').addClass('invalid-feedback').html(errors['category'][0]);
                    } else {
                        $('#category').removeClass('is-invalid').siblings('p').removeClass('invalid-feedback').html('');
                    }

                    }

                },
                error: function(jqXHR, exception){
                    console.log("Something went wrong");
                }

            });
        });


        $('#name').change(function(){
            element = $(this);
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


    </script>

@endsection
