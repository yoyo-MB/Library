@extends('layouts.app')

@section('title', 'Order Details')

@section('content')
<div class="container py-5">

    <h3 class="fw-bold mb-4">Order #{{ $order->id }}</h3>

    <div class="row">
        <!-- Order Info -->
        <div class="col-lg-4 mb-4">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <h6 class="fw-bold mb-3">Order Info</h6>

                    <p class="mb-1"><strong>Phone:</strong> {{ $order->phonenumber }}</p>
                    <p class="mb-1"><strong>Location:</strong> {{ $order->location }}</p>
                    <p class="mb-1"><strong>Date:</strong> {{ $order->created_at->format('d M Y') }}</p>
                    <p class="mb-0"><strong>Total:</strong>
                        <span class="fw-bold">
                            {{ number_format($order->price, 2) }}
                        </span>
                    </p>
                </div>
            </div>
        </div>

        <!-- Items -->
        <div class="col-lg-8">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <h6 class="fw-bold mb-3">Items</h6>

                    <div class="table-responsive">
                        <table class="table align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>Book</th>
                                    <th>Quantity</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($order->Orderitem as $item)
                                    <tr>
                                        <td>{{ $item->book->title ?? 'Book removed' }}</td>
                                        <td>{{ $item->quantity }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                </div>
            </div>
        </div>
    </div>

</div>
@endsection
