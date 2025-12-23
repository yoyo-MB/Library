@extends('layouts.admin')

@section('title','Types')

@section('content')
<div class="d-flex justify-content-between mb-3">
    <h3>Types</h3>
    <a href="{{ route('type.create') }}" class="btn btn-primary">Add Type</a>
</div>

<table class="table table-bordered table-striped">
    <thead class="table-dark">
        <tr>
            <th>#</th>
            <th>Name</th>
            <th>Edition</th>
            <th>Category</th>
            <th width="220">Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach($types as $type)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $type->name }}</td>
                <td>{{ $type->edition }}</td>
                <td>{{ $type->category->name }}</td>
                <td>
                    <a href="{{ route('type.show',$type->id) }}" class="btn btn-sm btn-info">View</a>
                    <a href="{{ route('type.edit',$type->id) }}" class="btn btn-sm btn-warning">Edit</a>

                    <form action="{{ route('type.destroy',$type->id) }}" method="POST" class="d-inline">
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
