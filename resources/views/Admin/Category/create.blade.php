@extends('layouts.admin')

@section('title','Add Category')

@section('content')
<h3 class="mb-3">Add Category</h3>

<form action="{{ route('category.store') }}" method="POST">
    @csrf

    <div class="mb-3">
        <label class="form-label">Classification</label>
        <select name="classificationId" class="form-select">
            <option value="">Select Classification</option>
            @foreach($classes as $class)
                <option value="{{ $class->id }}"
                    {{ old('classificationId') == $class->id ? 'selected' : '' }}>
                    {{ $class->name }}
                </option>
            @endforeach
        </select>
        @error('classificationId')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>

    <div class="mb-3">
        <label class="form-label">Category Name</label>
        <input type="text" name="name" class="form-control" value="{{ old('name') }}">
        @error('name')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>

    <button class="btn btn-success">Save</button>
    <a href="{{ route('category.index') }}" class="btn btn-secondary">Back</a>
</form>
@endsection
