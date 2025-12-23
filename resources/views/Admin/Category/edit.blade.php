@extends('layouts.admin')

@section('title','Edit Category')

@section('content')
<h3 class="mb-3">Edit Category</h3>

<form action="{{ route('category.update',$category->id) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="mb-3">
        <label class="form-label">Classification</label>
        <select name="classificationId" class="form-select">
            @foreach($classes as $class)
                <option value="{{ $class->id }}"
                    {{ $category->classificationId == $class->id ? 'selected' : '' }}>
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
        <input type="text" name="name" class="form-control"
               value="{{ old('name',$category->name) }}">
        @error('name')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>

    <button class="btn btn-warning">Update</button>
    <a href="{{ route('category.index') }}" class="btn btn-secondary">Back</a>
</form>
@endsection
