@extends('layouts.admin')

@section('title','Add Book')

@section('content')
<h3 class="mb-3">Add Book</h3>

<form action="{{ route('book.store') }}" method="POST" enctype="multipart/form-data">
    @csrf

    <div class="row">
        <div class="col-md-6 mb-3">
            <label class="form-label">Title</label>
            <input type="text" name="titel" class="form-control" value="{{ old('titel') }}">
            @error('titel') <small class="text-danger">{{ $message }}</small> @enderror
        </div>

        <div class="col-md-6 mb-3">
            <label class="form-label">Author</label>
            <input type="text" name="author" class="form-control" value="{{ old('author') }}">
        </div>

        <div class="col-md-6 mb-3">
            <label class="form-label">Publisher</label>
            <input type="text" name="publisher" class="form-control" value="{{ old('publisher') }}">
        </div>

        <div class="col-md-6 mb-3">
            <label class="form-label">Type</label>
            <select name="typeId" class="form-select">
                <option value="">Select Type</option>
                @foreach($types as $type)
                    <option value="{{ $type->id }}">{{ $type->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="col-md-6 mb-3">
            <label class="form-label">Stock</label>
            <input type="number" name="qtyInStock" class="form-control" value="{{ old('qtyInStock') }}">
        </div>

        <div class="col-md-6 mb-3">
            <label class="form-label">Price</label>
            <input type="number" step="0.01" name="price" class="form-control" value="{{ old('price') }}">
        </div>

        <div class="col-12 mb-3">
            <label class="form-label">Description</label>
            <textarea name="description" class="form-control" rows="3">{{ old('description') }}</textarea>
        </div>

        <div class="col-12 mb-3">
            <label class="form-label">Image</label>
            <input type="file" name="image" class="form-control">
        </div>
    </div>

    <button class="btn btn-success">Save</button>
    <a href="{{ route('book.index') }}" class="btn btn-secondary">Back</a>
</form>
@endsection
