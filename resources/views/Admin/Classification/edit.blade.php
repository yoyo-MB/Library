@extends('layouts.admin')

@section('title','Edit Classification')

@section('content')
<h3 class="mb-3">Edit Classification</h3>

<form action="{{ route('classification.update',$classification->id) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="mb-3">
        <label class="form-label">Name</label>
        <input type="text" name="name" class="form-control" value="{{ old('name',$classification->name) }}">
        @error('name')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>

    <button class="btn btn-warning">Update</button>
    <a href="{{ route('classification.index') }}" class="btn btn-secondary">Back</a>
</form>
@endsection
