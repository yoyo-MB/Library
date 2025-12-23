@extends('layouts.app')

@section('title', 'My Cart')

@section('content')
<div class="container py-5">

    <!-- Page Title -->
    <div class="row mb-4">
        <div class="col text-center">
            <h2 class="fw-bold">My Cart</h2>
            <p class="text-muted">Review your selected books</p>
        </div>
    </div>

    {{-- Alerts --}}
    @if(session('success'))
        <div class="alert alert-success text-center">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger text-center">
            {{ session('error') }}
        </div>
    @endif

    @if($cart->count() === 0)
        <div class="text-center py-5">
            <h5 class="text-muted">Your cart is empty</h5>
            <a href="{{ route('user.book.index') }}" class="btn btn-dark mt-3">
                Browse Books
            </a>
        </div>
    @else

    <div class="row">
        <!-- Cart Items -->
        <div class="col-lg-8">
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-body">

                    @foreach($cart as $item)
                        <div class="row align-items-center py-3 border-bottom">

                            <!-- Book Info -->
                            <div class="col-md-6">
                                <h6 class="fw-semibold mb-1">
                                    {{ $item->book->title }}
                                </h6>
                                <p class="text-muted small mb-0">
                                    {{ $item->book->author ?? 'Unknown Author' }}
                                </p>
                            </div>

                            <!-- Quantity Controls -->
                            <div class="col-md-3 d-flex align-items-center gap-2 mt-2 mt-md-0">
                                <form method="POST" action="{{ route('user.cart.remove', $item->bookId) }}">
                                    @csrf
                                    <button class="btn btn-outline-secondary btn-sm">−</button>
                                </form>

                                <span class="fw-semibold">{{ $item->quantity }}</span>

                                <form method="POST" action="{{ route('user.cart.update', $item->bookId) }}">
                                    @csrf
                                    @method('PUT')
                                    <button class="btn btn-outline-secondary btn-sm">+</button>
                                </form>
                            </div>

                            <!-- Price -->
                            <div class="col-md-2 mt-2 mt-md-0 text-md-end">
                                <span class="fw-bold">
                                    {{ number_format($item->total, 2) }}
                                </span>
                            </div>

                            <!-- Remove -->
                            <div class="col-md-1 text-end mt-2 mt-md-0">
                                <form method="POST" action="{{ route('user.cart.destroy', $item->bookId) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>

                        </div>
                    @endforeach

                </div>
            </div>
        </div>

        <!-- Summary -->
        <div class="col-lg-4">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <h5 class="fw-bold mb-3">Order Summary</h5>

                    <div class="d-flex justify-content-between mb-2">
                        <span>Items</span>
                        <span>{{ $cart->count() }}</span>
                    </div>

                    <div class="d-flex justify-content-between mb-3">
                        <span>Total</span>
                        <span class="fw-bold">
                            {{ number_format($estimatedTotal, 2) }}
                        </span>
                    </div>

                    <div class="d-grid">
                        <button class="btn btn-dark btn-lg" disabled>
                            Checkout (Coming Soon)
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @endif
</div>
@endsection
