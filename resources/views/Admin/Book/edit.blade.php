@extends('layouts.admin')

@section('title','Edit Book')

@section('content')
<h3 class="mb-3">Edit Book</h3>

<form action="{{ route('book.update',$book->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <div class="row">
        <div class="col-md-6 mb-3">
            <label class="form-label">Title</label>
            <input type="text" name="titel" class="form-control" value="{{ $book->titel }}">
        </div>

        <div class="col-md-6 mb-3">
            <label class="form-label">Author</label>
            <input type="text" name="author" class="form-control" value="{{ $book->author }}">
        </div>

        <div class="col-md-6 mb-3">
            <label class="form-label">Publisher</label>
            <input type="text" name="publisher" class="form-control" value="{{ $book->publisher }}">
        </div>

        <div class="col-md-6 mb-3">
            <label class="form-label">Type</label>
            <select name="typeId" class="form-select">
                @foreach($types as $type)
                    <option value="{{ $type->id }}"
                        {{ $book->typeId == $type->id ? 'selected' : '' }}>
                        {{ $type->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="col-md-6 mb-3">
            <label class="form-label">Stock</label>
            <input type="number" name="qtyInStock" class="form-control" value="{{ $book->qtyInStock }}">
        </div>

        <div class="col-md-6 mb-3">
            <label class="form-label">Price</label>
            <input type="number" step="0.01" name="price" class="form-control" value="{{ $book->price }}">
        </div>

        <div class="col-12 mb-3">
            <label class="form-label">Description</label>
            <textarea name="description" class="form-control" rows="3">{{ $book->description }}</textarea>
        </div>

        <div class="col-12 mb-3">
            <label class="form-label">Image</label>
            <input type="file" name="image" class="form-control">
            @if($book->imgUrl)
                <img src="{{ $book->imgUrl }}" width="100" class="mt-2 rounded">
            @endif
        </div>
    </div>

    <button class="btn btn-warning">Update</button>
    <a href="{{ route('book.index') }}" class="btn btn-secondary">Back</a>
</form>
@endsection
