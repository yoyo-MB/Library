@extends('layouts.app')

@section('content')

<section class="py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-5">
                        <h3 class="brand-font fw-bold mb-4 text-center">
                            Get in Touch
                        </h3>

                        <form>
                            <div class="mb-3">
                                <label class="form-label">Your Name</label>
                                <input type="text" class="form-control form-control-lg">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Email Address</label>
                                <input type="email" class="form-control form-control-lg">
                            </div>

                            <div class="mb-4">
                                <label class="form-label">Message</label>
                                <textarea rows="4" class="form-control form-control-lg"></textarea>
                            </div>

                            <div class="d-grid">
                                <button class="btn btn-dark btn-lg">
                                    Send Message
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection
