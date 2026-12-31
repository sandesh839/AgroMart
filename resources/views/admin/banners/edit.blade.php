@extends('admin.layouts.app')

@section('main')

<section class="content-header">
	<div class="container-fluid my-2">
		<div class="row mb-2">
			<div class="col-sm-6">
				<h1>Edit Banner</h1>
			</div>
			<div class="col-sm-6 text-right">
				<a href="{{ route('banners.index') }}" class="btn btn-primary">Back</a>
			</div>
		</div>
	</div>
</section>

<section class="content">
	<div class="container-fluid">
		<form action="{{ route('banners.update', $banner->id) }}" method="POST" enctype="multipart/form-data">
			@csrf
			@method('PUT')
			<div class="card">
				<div class="card-body">
					<div class="row">
						<div class="col-md-6">
							<div class="mb-3">
								<label for="title">Title</label>
								<input type="text" name="title" id="title" value="{{ $banner->title }}" class="form-control" placeholder="Title">
							</div>
						</div>

						<div class="col-md-6">
							<div class="mb-3">
								<label for="heading">Heading</label>
								<input type="text" name="heading" id="heading" value="{{ $banner->heading }}" class="form-control" placeholder="Heading">
							</div>
						</div>

						<div class="col-md-12">
							<div class="mb-3">
								<label for="description">Description</label>
								<textarea name="description" id="description" class="form-control" rows="4" placeholder="Description">{{ $banner->description }}</textarea>
							</div>
						</div>

						<div class="col-md-6">
							<div class="mb-3">
								<label for="image">Image</label>
								<input type="file" name="image" id="image" class="form-control">
								@if (!empty($banner->image) && file_exists(public_path('uploads/banners/' . $banner->image)))
									<div class="mt-3">
										<img src="{{ asset('uploads/banners/' . $banner->image) }}" alt="{{ $banner->title }}" class="img-thumbnail" width="140">
									</div>
								@endif
							</div>
						</div>

						<div class="col-md-6">
							<div class="mb-3">
								<label for="button_text">Button Text</label>
								<input type="text" name="button_text" id="button_text" value="{{ $banner->button_text }}" class="form-control" placeholder="Shop Now">
							</div>
						</div>

						<div class="col-md-6">
							<div class="mb-3">
								<label for="button_link">Button Link</label>
								<input type="text" name="button_link" id="button_link" value="{{ $banner->button_link }}" class="form-control" placeholder="/shop">
							</div>
						</div>

						<div class="col-md-6">
							<div class="mb-3">
								<label for="status">Status</label>
								<select name="status" id="status" class="form-control">
									<option value="1" {{ $banner->status == 1 ? 'selected' : '' }}>Active</option>
									<option value="0" {{ $banner->status == 0 ? 'selected' : '' }}>Block</option>
								</select>
							</div>
						</div>
					</div>
				</div>
			</div>

			<div class="pb-5 pt-3">
				<button type="submit" class="btn btn-primary">Update</button>
				<a href="{{ route('banners.index') }}" class="btn btn-outline-dark ml-3">Cancel</a>
			</div>
		</form>
	</div>
</section>

@endsection
