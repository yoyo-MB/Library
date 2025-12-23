@extends('layouts.admin')

@section('title','Book Details')

@section('content')
<h3 class="mb-3">Book Details</h3>

<div class="card">
    <div class="card-body">
        @if($book->imgUrl)
            <img src="{{ $book->imgUrl }}" width="150" class="mb-3 rounded">
        @endif

        <p><strong>Title:</strong> {{ $book->titel }}</p>
        <p><strong>Author:</strong> {{ $book->author }}</p>
        <p><strong>Publisher:</strong> {{ $book->publisher }}</p>
        <p><strong>Type:</strong> {{ $book->type->name }}</p>
        <p><strong>Stock:</strong> {{ $book->qtyInStock }}</p>
        <p><strong>Price:</strong> ${{ number_format($book->price,2) }}</p>
        <p><strong>Description:</strong> {{ $book->description }}</p>
    </div>
</div>

<a href="{{ route('book.index') }}" class="btn btn-secondary mt-3">Back</a>
@endsection
