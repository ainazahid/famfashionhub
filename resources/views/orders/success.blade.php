@extends('layouts.app')

@section('title', 'Order Placed!')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-7 text-center">
            <div class="card shadow border-0 p-5">
                <div style="font-size:70px">✅</div>
                <h2 class="text-success fw-bold mt-3">Order Placed Successfully!</h2>
                <p class="text-muted">شکریہ <strong>{{ $order->customer_name }}</strong>! آپ کا آرڈر مل گیا۔</p>

                <hr>

                <div class="row text-start my-3">
                    <div class="col-6 mb-3">
                        <small class="text-muted">Order Number</small>
                        <div class="fw-bold">{{ $order->order_number }}</div>
                    </div>
                    <div class="col-6 mb-3">
                        <small class="text-muted">Payment</small>
                        <div class="fw-bold">{{ strtoupper($order->payment_method) }}</div>
                    </div>
                    <div class="col-6 mb-3">
                        <small class="text-muted">Tracking #</small>
                        <div class="fw-bold">{{ $order->tracking_number }}</div>
                    </div>
                    <div class="col-6 mb-3">
                        <small class="text-muted">Estimated Delivery</small>
                        <div class="fw-bold">{{ \Carbon\Carbon::parse($order->estimated_delivery)->format('d M Y') }}</div>
                    </div>
                    <div class="col-12 mb-3">
                        <small class="text-muted">Ship To</small>
                        <div class="fw-bold">{{ $order->shipping_address }}, {{ $order->city }}, {{ $order->country }}</div>
                    </div>
                </div>

                <hr>

                {{-- Items --}}
                <table class="table table-sm table-bordered text-start">
                    <thead class="table-light">
                        <tr>
                            <th>Product</th>
                            <th>Qty</th>
                            <th>Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($order->items as $item)
                        <tr>
                            <td>{{ $item->product_name }}</td>
                            <td>{{ $item->quantity }}</td>
                            <td>PKR {{ number_format($item->total, 0) }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="2" class="text-end fw-bold">Grand Total</td>
                            <td class="fw-bold text-success">PKR {{ number_format($order->total_amount, 0) }}</td>
                        </tr>
                    </tfoot>
                </table>

                <div class="d-flex gap-3 justify-content-center mt-3">
                    <a href="{{ url('/') }}" class="btn btn-outline-secondary">🏠 Home</a>
                    <a href="{{ route('orders.history') }}" class="btn btn-primary">📦 My Orders</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
