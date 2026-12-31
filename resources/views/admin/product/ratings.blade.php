@extends('admin.layouts.app')

@section('main')
	<section class="content-header">
		<div class="container-fluid my-2">
			<div class="row mb-2">
				<div class="col-sm-6">
					<h1>Ratings</h1>
				</div>
				{{-- <div class="col-sm-6 text-right">
					<a href="{{ route('admin.products.create') }}" class="btn btn-primary">New Product</a>
				</div> --}}
			</div>
		</div>
	</section>

	<section class="content">
		<div class="container-fluid">
			@include('admin.message')
			<div class="card">
				<form action="{{ route('admin.products.ratings') }}" method="GET">
					<div class="card-header">
						<div class="card-title">
							<button type="button" onclick="window.location.href='{{ route('admin.products.ratings') }}'" class="btn btn-default">Reset</button>
						</div>

						<div class="card-tools">
							<div class="input-group input-group" style="width: 250px;">
								<input type="text" value="{{ Request::get('keyword') }}" name="keyword" class="form-control float-right" placeholder="Search">
								<div class="input-group-append">
									<button type="submit" class="btn btn-default"><i class="fas fa-search"></i></button>
								</div>
							</div>
						</div>
					</div>
				</form>

				<div class="card-body table-responsive p-0">
					<table class="table table-hover text-nowrap">
						<thead>
							<tr>
								<th width="60">ID</th>
								<th>Product</th>
								<th>Rating</th>
								<th>Comment</th>
								<th>Rated By</th>
								<th width="100">Status</th>
							</tr>
						</thead>
						<tbody>
							@forelse($ratings as $rating)
								<tr>
									<td>{{ $rating->id }}</td>

									<td>{{ $rating->productTitle ?? $rating->product->name }}</td>
									<td>{{ $rating->rating }}</td>
                                    <td>{{ $rating->comment }}</td>
									<td>{{ $rating->username }}</td>
									<td>
										@if($rating->status == 1)
                                        <a href="javascript:void(0)" onclick="changeStatus(0, {{ $rating->id }})">
											<svg class="text-success-500 h-6 w-6 text-success" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
												<path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
											</svg>
                                            </a>
										@else
                                        <a href="javascript:void(0)" onclick="changeStatus(1, {{ $rating->id }})">
											<svg class="text-danger-500 h-6 w-6 text-danger" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
												<path stroke-linecap="round" stroke-linejoin="round" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
											</svg>
                                        </a>
										@endif
									</td>

								</tr>
							@empty
								<tr>
									<td colspan="8" class="text-center">No ratings found.</td>
								</tr>
							@endforelse
						</tbody>
					</table>
				</div>

				<div class="card-footer clearfix">
					{{ $ratings->links() }}
				</div>
			</div>
		</div>
	</section>

@endsection

@section('customjs')
<script>
	$.ajaxSetup({
		headers: {
			'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
		}
	});

	function deleteProduct(id){
		if(!confirm('Are you sure you want to delete this product?')){
			return;
		}

		var url = "{{ route('admin.products.destroy', ':id') }}";
		var newUrl = url.replace(':id', id);

		$.ajax({
			url: newUrl,
			method: 'DELETE',
			dataType: 'json',
			success: function(response){
				if(response.status == true){
					window.location.href = "{{ route('admin.products.index') }}";
				}
			},
			error: function(jqXHR){
				console.log(jqXHR.responseText);
			}
		});
	}

    // Change status of rating
    function changeStatus(status, id){
		if(!confirm('Are you sure to change the status of this rating?')){
			return;
		}

		var url = "{{ route('admin.products.changeRatingStatus', ':id') }}";
		var newUrl = url.replace(':id', id);

		$.ajax({
			url: newUrl,
			method: 'POST',
            data: { status: status , id: id },
			dataType: 'json',
			success: function(response){
            window.location.href = "{{ route('admin.products.ratings') }}";

            }
		});
	}
</script>

@endsection
