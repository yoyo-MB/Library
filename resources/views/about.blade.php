@extends('layouts.app')

@section('content')

<section class="py-5">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-md-6">
                <h2 class="brand-font fw-bold mb-4">About Bookory</h2>
                <p class="text-muted">
                    Bookory is an online bookstore built for readers who value quality,
                    design, and meaningful stories. We believe books are more than products —
                    they are experiences.
                </p>
                <p class="text-muted">
                    Our mission is to connect people with books that inspire creativity,
                    curiosity, and lifelong learning.
                </p>
            </div>

            <div class="col-md-6">
                <img src="https://picsum.photos/600/400?bookstore"
                     class="img-fluid rounded-4 shadow">
            </div>
        </div>
    </div>
</section>

<section class="bg-light py-5">
    <div class="container text-center">
        <div class="row g-4">
            <div class="col-md-4">
                <i class="bi bi-book fs-1 mb-3"></i>
                <h5 class="fw-semibold">Curated Selection</h5>
                <p class="text-muted small">Only books worth your time.</p>
            </div>
            <div class="col-md-4">
                <i class="bi bi-truck fs-1 mb-3"></i>
                <h5 class="fw-semibold">Fast Delivery</h5>
                <p class="text-muted small">Reliable & secure shipping.</p>
            </div>
            <div class="col-md-4">
                <i class="bi bi-heart fs-1 mb-3"></i>
                <h5 class="fw-semibold">Reader First</h5>
                <p class="text-muted small">Designed around book lovers.</p>
            </div>
        </div>
    </div>
</section>

@endsection
