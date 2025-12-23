@extends('layouts.admin')

@section('title','Add Classification')

@section('content')
<h3 class="mb-3">Add Classification</h3>

<form action="{{ route('classification.store') }}" method="POST">
    @csrf

    <div class="mb-3">
        <label class="form-label">Name</label>
        <input type="text" name="name" class="form-control" value="{{ old('name') }}">
        @error('name')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>

    <button class="btn btn-success">Save</button>
    <a href="{{ route('classification.index') }}" class="btn btn-secondary">Back</a>
</form>
@endsection
