@extends('layouts.admin')

@section('title','Books')

@section('content')
<div class="d-flex justify-content-between mb-3">
    <h3>Books</h3>
    <a href="{{ route('book.create') }}" class="btn btn-primary">Add Book</a>
</div>

<table class="table table-bordered table-striped align-middle">
    <thead class="table-dark">
        <tr>
            <th>#</th>
            <th>Image</th>
            <th>Title</th>
            <th>Author</th>
            <th>Type</th>
            <th>Stock</th>
            <th>Price</th>
            <th width="220">Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach($books as $book)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>
                    @if($book->imgUrl)
                        <img src="{{ $book->imgUrl }}" width="60" class="rounded">
                    @else
                        —
                    @endif
                </td>
                <td>{{ $book->titel }}</td>
                <td>{{ $book->author }}</td>
                <td>{{ $book->type->name }}</td>
                <td>{{ $book->qtyInStock }}</td>
                <td>${{ number_format($book->price,2) }}</td>
                <td>
                    <a href="{{ route('book.show',$book->id) }}" class="btn btn-sm btn-info">View</a>
                    <a href="{{ route('book.edit',$book->id) }}" class="btn btn-sm btn-warning">Edit</a>

                    <form action="{{ route('book.destroy',$book->id) }}" method="POST" class="d-inline">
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
