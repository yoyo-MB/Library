@extends('layouts.admin')

@section('title','Category Details')

@section('content')
<h3 class="mb-3">Category Details</h3>

<div class="card">
    <div class="card-body">
        <p><strong>ID:</strong> {{ $category->id }}</p>
        <p><strong>Name:</strong> {{ $category->name }}</p>
        <p><strong>Classification:</strong> {{ $category->classification->name }}</p>
    </div>
</div>

<a href="{{ route('category.index') }}" class="btn btn-secondary mt-3">Back</a>
@endsection
