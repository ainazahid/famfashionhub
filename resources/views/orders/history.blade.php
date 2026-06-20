@extends('layouts.app')
@section('title', 'My Orders - FAM Fashion Hub')

@section('content')
<div class="container py-5">
    <div class="card shadow-sm border-0 rounded-4">
        <div class="card-header bg-white border-0 pt-4">
            <h3 class="mb-0">📋 My Orders</h3>
        </div>
        <div class="card-body">
            @if($orders->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="table-light">
                        <tr><th>Order #</th><th>Date</th><th>Total</th><th>Status</th><th>Action</th></tr>
                    </thead>
                    <tbody>
                        @foreach($orders as $order)
                        <tr>
                            <td><strong>{{ $order->order_number }}</strong></td>
                            <td>{{ $order->created_at->format('d M Y') }}</td>
                            <td>PKR {{ number_format($order->total_amount) }}</td>
                            <td><span class="badge bg-{{ $order->status == 'delivered' ? 'success' : ($order->status == 'cancelled' ? 'danger' : 'warning') }}">{{ ucfirst($order->status) }}</span></td>
                            <td><a href="{{ route('orders.track', $order->id) }}" class="btn btn-sm btn-outline-primary"><i class="fas fa-truck"></i> Track</a></td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            {{ $orders->links() }}
            @else
            <div class="text-center py-5"><i class="fas fa-shopping-bag fa-4x text-muted mb-3"></i><h5>No orders yet!</h5><a href="{{ route('products.index') }}" class="btn btn-primary">Start Shopping</a></div>
            @endif
        </div>
    </div>
</div>
@endsection
