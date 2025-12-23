@extends('layouts.app')

@section('content')

{{-- HERO --}}
<section class="hero py-5">
    <div class="container text-center py-5">
        <h1 class="display-4 brand-font fw-bold">
            Stories That Shape Minds
        </h1>
        <p class="lead text-muted mt-3">
            Discover handpicked books from timeless classics to modern bestsellers.
        </p>
        <a href="#" class="btn btn-light btn-lg mt-4 px-5">
            Browse Collection
        </a>
    </div>
</section>

{{-- FEATURED BOOKS --}}
<section class="py-5">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="brand-font fw-bold">Featured Books</h2>
            <p class="text-muted">Carefully selected for passionate readers</p>
        </div>

        <div class="row g-4">
            @for ($i = 0; $i < 3; $i++)
                <div class="col-md-4">
                    <div class="card card-hover border-0 h-100">
                        <img src="https://picsum.photos/400/500?random={{ $i }}" class="card-img-top" alt="Book">
                        <div class="card-body">
                            <h5 class="card-title fw-semibold">Book Title</h5>
                            <p class="card-text text-muted small">
                                A short description that sparks curiosity without overwhelming the reader.
                            </p>
                            <span class="fw-bold">$24.99</span>
                        </div>
                    </div>
                </div>
            @endfor
        </div>
    </div>
</section>

@endsection
