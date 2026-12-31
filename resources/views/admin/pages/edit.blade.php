@extends('admin.layouts.app')

@section('main')


	<!-- Content Header (Page header) -->
				<section class="content-header">
					<div class="container-fluid my-2">
						<div class="row mb-2">
							<div class="col-sm-6">
								<h1>Edit Page</h1>
							</div>
							<div class="col-sm-6 text-right">
								<a href="{{ route('admin.pages.index') }}" class="btn btn-primary">Back</a>
							</div>
						</div>
					</div>
					<!-- /.container-fluid -->
				</section>
				<!-- Main content -->
				<section class="content">
					<!-- Default box -->
					<div class="container-fluid">

                        <form action="{{ route('admin.pages.update', $page->id) }}" method="POST" id="pageForm" name="pageForm" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')
						<div class="card">
							<div class="card-body">
								<div class="row">
									<div class="col-md-6">
										<div class="mb-3">
											<label for="name">Name</label>
											<input type="text" value="{{$page->name}}" name="name" id="name" class="form-control" placeholder="Name">
										<p></p>
                                        </div>
									</div>
									<div class="col-md-6">
										<div class="mb-3">
											<label for="email">Slug</label>
											<input type="text" readonly value="{{ $page->slug }}" name="slug" id="slug" class="form-control" placeholder="Slug">
											<p></p>
                                        </div>
									</div>

                                    <div class="col-md-12">
                                        <div class="mb-3">
                                            <label for="content">Content</label>
                                            <textarea name="content" id="content" class="summernote" cols="30" rows="10">{{ $page->content }}</textarea>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
										<div class="mb-3">
											<label for="email">Status</label>
											<select type="text" name="status" id="status" class="form-control" placeholder="Status">
												<option {{ ($page->status==1) ? 'selected' : '' }} value="1">Active</option>
												<option {{ ($page->status==0) ? 'selected' : '' }} value="0">Block</option>
											</select>
											<p></p>
										</div>
									</div>

                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="email">Show on Home</label>
                                            <select type="text" name="showHome" id="showHome" class="form-control" placeholder="Show on Home">
                                                <option {{ ($page->showHome=='Yes') ? 'selected' : '' }} value="Yes">Yes</option>
                                                <option {{ ($page->showHome=='No') ? 'selected' : '' }} value="No">No</option>
                                            </select>
                                            <p></p>
                                        </div>

								</div>
							</div>
						</div>
						<div class="pb-5 pt-3">
							<button class="btn btn-primary">Update</button>
							<a href="{{ route('admin.pages.index') }}" class="btn btn-outline-dark ml-3">Cancel</a>
						</div>
                        </form>

					</div>
					<!-- /.card -->
				</section>
				<!-- /.content -->

@endsection

@section('customjs')
    <script>

        $("#pageForm").submit(function(e){
            e.preventDefault();
            var element = $(this);

            $.ajax({
                url: "{{ route('admin.pages.update', $page->id) }}",
                method: "put",
                data: element.serialize(),
                dataType: "json",
                success: function(response){

                    if(response["status"] == true){
                        window.location.href = "{{ route('admin.pages.index') }}";
                    }
                    else{

                        if (response['notFound'] == true){
                            // alert(response['message']);
                            window.location.href = "{{ route('admin.pages.index') }}";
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





    </script>

@endsection
