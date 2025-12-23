@extends('layouts.app')

@section('title', 'Available Books')

@section('content')
<div class="container py-5">

    {{-- Page Title --}}
    <div class="row mb-4">
        <div class="col text-center">
            <h2 class="fw-bold brand-font">Available Books</h2>
            <p class="text-muted">Browse and search books</p>
        </div>
    </div>

    {{-- Search Bar --}}
    <div class="row mb-5 justify-content-center">
        <div class="col-lg-6 col-md-8">
            <form action="{{ route('user.book.search') }}" method="GET" class="d-flex gap-2">
                <input
                    type="text"
                    name="title"
                    class="form-control form-control-lg"
                    placeholder="Search by book title"
                    value="{{ request('title') }}"
                >
                <button class="btn btn-primary btn-lg px-4">
                    Search
                </button>
            </form>
        </div>
    </div>

    {{-- Books Grid --}}
    <div class="row g-4">
        @forelse($books as $book)
            <div class="col-xl-3 col-lg-4 col-md-6">
                <div class="card h-100 shadow-sm card-hover">

                    <img
                        src="{{ $book->cover_image ?? 'https://via.placeholder.com/300x400' }}"
                        class="card-img-top"
                        style="height: 260px; object-fit: cover;"
                        alt="Book Image"
                    >

                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title">{{ $book->title }}</h5>

                        <p class="text-muted small mb-1">
                            {{ $book->author ?? 'Unknown Author' }}
                        </p>

                        <p class="card-text small flex-grow-1">
                            {{ Str::limit($book->description, 90) }}
                        </p>

                        <div class="d-flex justify-content-between align-items-center mt-3">
                            <span class="fw-bold text-success">
                                {{ $book->price }} LYD
                            </span>

                            <form action="{{ route('user.cart.store') }}" method="POST">
                                @csrf
                                <input type="hidden" name="bookId" value="{{ $book->id }}">
                                <button class="btn btn-outline-dark btn-sm">
                                    <i class="bi bi-cart-plus"></i>
                                </button>
                            </form>
                        </div>
                    </div>

                </div>
            </div>
        @empty
            <div class="col text-center">
                <p class="text-muted fs-5">No books found.</p>
            </div>
        @endforelse
    </div>

    {{-- Pagination --}}
    @if(method_exists($books, 'links'))
        <div class="row mt-5">
            <div class="col d-flex justify-content-center">
                {{ $books->links('pagination::bootstrap-5') }}
            </div>
        </div>
    @endif

</div>
@endsection
