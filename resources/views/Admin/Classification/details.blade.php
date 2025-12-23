@extends('layouts.admin')

@section('title','Classification Details')

@section('content')
<h3 class="mb-3">Classification Details</h3>

<div class="card">
    <div class="card-body">
        <p><strong>ID:</strong> {{ $classification->id }}</p>
        <p><strong>Name:</strong> {{ $classification->name }}</p>
    </div>
</div>

<a href="{{ route('classification.index') }}" class="btn btn-secondary mt-3">Back</a>
@endsection
