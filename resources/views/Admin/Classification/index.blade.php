@extends('layouts.admin')

@section('title','Classifications')

@section('content')
<div class="d-flex justify-content-between mb-3">
    <h3>Classifications</h3>
    <a href="{{ route('classification.create') }}" class="btn btn-primary">Add Classification</a>
</div>

<table class="table table-bordered table-striped">
    <thead class="table-dark">
        <tr>
            <th>#</th>
            <th>Name</th>
            <th width="220">Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach($classifications as $classification)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $classification->name }}</td>
                <td>
                    <a href="{{ route('classification.show',$classification->id) }}" class="btn btn-sm btn-info">View</a>
                    <a href="{{ route('classification.edit',$classification->id) }}" class="btn btn-sm btn-warning">Edit</a>

                    <form action="{{ route('classification.destroy',$classification->id) }}" method="POST" class="d-inline">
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
