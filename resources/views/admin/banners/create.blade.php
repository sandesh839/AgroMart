@extends('admin.layouts.app')

@section('main')

<section class="content-header">
	<div class="container-fluid my-2">
		<div class="row mb-2">
			<div class="col-sm-6">
				<h1>Create Banner</h1>
			</div>
			<div class="col-sm-6 text-right">
				<a href="{{ route('banners.index') }}" class="btn btn-primary">Back</a>
			</div>
		</div>
	</div>
</section>

<section class="content">
	<div class="container-fluid">
		<form action="{{ route('banners.store') }}" method="POST" enctype="multipart/form-data">
			@csrf
			<div class="card">
				<div class="card-body">
					<div class="row">
						<div class="col-md-6">
							<div class="mb-3">
								<label for="title">Title</label>
								<input type="text" name="title" id="title" class="form-control" placeholder="Title">
							</div>
						</div>

						<div class="col-md-6">
							<div class="mb-3">
								<label for="heading">Heading</label>
								<input type="text" name="heading" id="heading" class="form-control" placeholder="Heading">
							</div>
						</div>

						<div class="col-md-12">
							<div class="mb-3">
								<label for="description">Description</label>
								<textarea name="description" id="description" class="form-control" rows="4" placeholder="Description"></textarea>
							</div>
						</div>

						<div class="col-md-6">
							<div class="mb-3">
								<label for="image">Image</label>
								<input type="file" name="image" id="image" class="form-control">
							</div>
						</div>

						<div class="col-md-6">
							<div class="mb-3">
								<label for="button_text">Button Text</label>
								<input type="text" name="button_text" id="button_text" class="form-control" placeholder="Shop Now">
							</div>
						</div>

						<div class="col-md-6">
							<div class="mb-3">
								<label for="button_link">Button Link</label>
								<input type="text" name="button_link" id="button_link" class="form-control" placeholder="/shop">
							</div>
						</div>

						<div class="col-md-6">
							<div class="mb-3">
								<label for="status">Status</label>
								<select name="status" id="status" class="form-control">
									<option value="1">Active</option>
									<option value="0">Block</option>
								</select>
							</div>
						</div>
					</div>
				</div>
			</div>

			<div class="pb-5 pt-3">
				<button type="submit" class="btn btn-primary">Create</button>
				<a href="{{ route('banners.index') }}" class="btn btn-outline-dark ml-3">Cancel</a>
			</div>
		</form>
	</div>
</section>

@endsection
