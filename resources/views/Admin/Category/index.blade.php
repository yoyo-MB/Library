@extends('layouts.admin')

@section('title','Categories')

@section('content')
<div class="d-flex justify-content-between mb-3">
    <h3>Categories</h3>
    <a href="{{ route('category.create') }}" class="btn btn-primary">Add Category</a>
</div>

<table class="table table-bordered table-striped">
    <thead class="table-dark">
        <tr>
            <th>#</th>
            <th>Name</th>
            <th>Classification</th>
            <th width="220">Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach($categories as $category)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $category->name }}</td>
                <td>{{ $category->classification->name }}</td>
                <td>
                    <a href="{{ route('category.show',$category->id) }}" class="btn btn-sm btn-info">View</a>
                    <a href="{{ route('category.edit',$category->id) }}" class="btn btn-sm btn-warning">Edit</a>

                    <form action="{{ route('category.destroy',$category->id) }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button onclick="return confirm('Are you sure?')" class="btn btn-sm btn-danger">
                            Delete
                        </button>
                    </form>
                </td>
            </tr>
        @endforeach
    </tbody>
</table>
@endsection
