@extends('layouts.app')

@section('title', 'My Orders')

@section('content')
<div class="container py-5">

    <h3 class="fw-bold mb-4 text-center">My Orders</h3>

    @if(session('success'))
        <div class="alert alert-success text-center">
            {{ session('success') }}
        </div>
    @endif

    @if($orders->count() === 0)
        <div class="text-center py-5 text-muted">
            You have no orders yet.
        </div>
    @else
        <div class="table-responsive">
            <table class="table align-middle">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Location</th>
                        <th>Phone</th>
                        <th>Total</th>
                        <th>Date</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($orders as $order)
                        <tr>
                            <td>#{{ $order->id }}</td>
                            <td>{{ $order->location }}</td>
                            <td>{{ $order->phonenumber }}</td>
                            <td class="fw-bold">
                                {{ number_format($order->price, 2) }}
                            </td>
                            <td>{{ $order->created_at->format('d M Y') }}</td>
                            <td>
                                <a href="{{ route('orders.show', $order->id) }}"
                                   class="btn btn-sm btn-outline-dark">
                                    View
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif

</div>
@endsection
