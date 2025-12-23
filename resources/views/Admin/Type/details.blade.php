@extends('layouts.admin')

@section('title','Type Details')

@section('content')
<h3 class="mb-3">Type Details</h3>

<div class="card">
    <div class="card-body">
        <p><strong>ID:</strong> {{ $type->id }}</p>
        <p><strong>Name:</strong> {{ $type->name }}</p>
        <p><strong>Edition:</strong> {{ $type->edition }}</p>
        <p><strong>Category:</strong> {{ $type->category->name }}</p>
    </div>
</div>

<a href="{{ route('type.index') }}" class="btn btn-secondary mt-3">Back</a>
@endsection
