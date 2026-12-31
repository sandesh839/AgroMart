@extends('admin.layouts.app')

@section('main')


	<!-- Content Header (Page header) -->
				<section class="content-header">
					<div class="container-fluid my-2">
						<div class="row mb-2">
							<div class="col-sm-6">
								<h1>Create Category</h1>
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

                        <form action="{{ route('admin.categories.store') }}" method="POST" id="categoryForm" name="categoryForm" enctype="multipart/form-data">
                            @csrf
						<div class="card">
							<div class="card-body">
								<div class="row">
									<div class="col-md-6">
										<div class="mb-3">
											<label for="name">Name</label>
											<input type="text" name="name" id="name" class="form-control" placeholder="Name">
										<p></p>
                                        </div>
									</div>
									<div class="col-md-6">
										<div class="mb-3">
                                            <label for="slug">Slug</label>
                                            <input type="text" name="slug" id="slug" class="form-control @error('slug') is-invalid @enderror" placeholder="Slug" value="{{ old('slug') }}">
                                            @error('slug') <p class="text-danger">{{ $message }}</p> @enderror
                                        </div>
									</div>

                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="image">Image</label>
                                            <input type="file" name="image" id="image" class="form-control @error('image') is-invalid @enderror" accept="image/jpeg,image/png,image/gif,image/svg+xml">
                                            @error('image') <p class="text-danger">{{ $message }}</p> @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-6">
										<div class="mb-3">
											<label for="email">Status</label>
											<select type="text" name="status" id="status" class="form-control" placeholder="Status">
												<option value="1">Active</option>
												<option value="0">Block</option>
											</select>
											<p></p>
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
