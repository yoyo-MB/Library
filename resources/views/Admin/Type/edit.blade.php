@extends('layouts.admin')

@section('title','Edit Type')

@section('content')
<h3 class="mb-3">Edit Type</h3>

<form action="{{ route('type.update',$type->id) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="mb-3">
        <label class="form-label">Category</label>
        <select name="categoryId" class="form-select">
            @foreach($categories as $category)
                <option value="{{ $category->id }}"
                    {{ $type->categoryId == $category->id ? 'selected' : '' }}>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>
        @error('categoryId')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>

    <div class="mb-3">
        <label class="form-label">Type Name</label>
        <input type="text" name="name" class="form-control"
               value="{{ old('name',$type->name) }}">
        @error('name')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>

    <div class="mb-3">
        <label class="form-label">Edition</label>
        <input type="text" name="edition" class="form-control"
               value="{{ old('edition',$type->edition) }}">
        @error('edition')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>

    <button class="btn btn-warning">Update</button>
    <a href="{{ route('type.index') }}" class="btn btn-secondary">Back</a>
</form>
@endsection
