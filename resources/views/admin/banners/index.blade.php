@extends('admin.layouts.app')

@section('main')

<section class="content-header">
    <div class="container-fluid my-2">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1>Banners</h1>
            </div>
            <div class="col-sm-6 text-right">
                <a href="{{ route('banners.create') }}" class="btn btn-primary">New Banner</a>
            </div>
        </div>
    </div>
</section>

<section class="content">
    <div class="container-fluid">
        @include('admin.message')

        <div class="card">
            <div class="card-body table-responsive p-0">
                <table class="table table-hover text-nowrap">
                    <thead>
                        <tr>
                            <th width="60">#</th>
                            <th>Image</th>
                            <th>Title</th>
                            <th>Heading</th>
                            <th>Button</th>
                            <th width="100">Status</th>
                            <th width="140">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if ($banners->isNotEmpty())
                            @foreach ($banners as $banner)
                                <tr>
                                    <td>{{ $banner->id }}</td>
                                    <td>
                                        @if (!empty($banner->image) && file_exists(public_path('uploads/banners/' . $banner->image)))
                                            <img src="{{ asset('uploads/banners/' . $banner->image) }}" alt="{{ $banner->title }}" class="img-thumbnail" width="90">
                                        @else
                                            <span class="text-muted">No Image</span>
                                        @endif
                                    </td>
                                    <td>{{ $banner->title }}</td>
                                    <td>{{ $banner->heading }}</td>
                                    <td>{{ $banner->button_text }}</td>
                                    <td>
                                        @if ($banner->status == 1)
                                            <span class="badge badge-success">Active</span>
                                        @else
                                            <span class="badge badge-danger">Blocked</span>
                                        @endif
                                    </td>
                                    <td>
                                        <a href="{{ route('banners.edit', $banner->id) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                                        <form action="{{ route('banners.destroy', $banner->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this banner?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        @else
                            <tr>
                                <td colspan="7" class="text-center">No banners found.</td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>
            <div class="card-footer clearfix">
                {{ $banners->links() }}
            </div>
        </div>
    </div>
</section>

@endsection
