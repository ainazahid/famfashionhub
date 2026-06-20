@extends('layouts.app')
@section('title', 'Track Order - FAM Fashion Hub')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card shadow-sm border-0 rounded-4">
                <div class="card-header bg-white border-0 pt-4">
                    <h3 class="mb-0">📦 Track Order #{{ $order->order_number }}</h3>
                </div>
                <div class="card-body">
                    <!-- Order Info -->
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <div class="bg-light p-3 rounded-3">
                                <strong>Order Date:</strong> {{ $order->created_at->format('d M Y, h:i A') }}<br>
                                <strong>Total Amount:</strong> PKR {{ number_format($order->total_amount) }}<br>
                                <strong>Payment Method:</strong> {{ ucfirst($order->payment_method) }}
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="bg-light p-3 rounded-3">
                                <strong>Shipping Address:</strong><br>
                                {{ $order->shipping_address }}, {{ $order->city }}, {{ $order->country }}<br>
                                <strong>Phone:</strong> {{ $order->phone }}
                            </div>
                        </div>
                    </div>

                    <!-- Tracking Timeline -->
                    <div class="mb-4">
                        <h5 class="mb-3">Order Status</h5>
                        @php
                            $statuses = ['pending', 'processing', 'shipped', 'delivered'];
                            $currentIndex = array_search($order->status, $statuses);
                            $progress = $currentIndex !== false ? (($currentIndex + 1) / count($statuses)) * 100 : 0;
                        @endphp
                        <div class="progress mb-4" style="height: 10px;">
                            <div class="progress-bar bg-success" style="width: {{ $progress }}%;"></div>
                        </div>

                        <div class="row text-center">
                            <div class="col-3">
                                <div class="rounded-circle bg-{{ in_array($order->status, ['pending', 'processing', 'shipped', 'delivered']) ? 'primary' : 'secondary' }} text-white d-flex align-items-center justify-content-center mx-auto mb-2" style="width: 45px; height: 45px;">
                                    <i class="fas fa-shopping-cart"></i>
                                </div>
                                <small>Order Placed</small>
                                <div class="small text-muted">{{ $order->created_at->format('d M') }}</div>
                            </div>
                            <div class="col-3">
                                <div class="rounded-circle bg-{{ in_array($order->status, ['processing', 'shipped', 'delivered']) ? 'primary' : 'secondary' }} text-white d-flex align-items-center justify-content-center mx-auto mb-2" style="width: 45px; height: 45px;">
                                    <i class="fas fa-cogs"></i>
                                </div>
                                <small>Processing</small>
                            </div>
                            <div class="col-3">
                                <div class="rounded-circle bg-{{ in_array($order->status, ['shipped', 'delivered']) ? 'primary' : 'secondary' }} text-white d-flex align-items-center justify-content-center mx-auto mb-2" style="width: 45px; height: 45px;">
                                    <i class="fas fa-truck"></i>
                                </div>
                                <small>Shipped</small>
                            </div>
                            <div class="col-3">
                                <div class="rounded-circle bg-{{ $order->status == 'delivered' ? 'success' : 'secondary' }} text-white d-flex align-items-center justify-content-center mx-auto mb-2" style="width: 45px; height: 45px;">
                                    <i class="fas fa-check-circle"></i>
                                </div>
                                <small>Delivered</small>
                            </div>
                        </div>
                    </div>

                    <!-- Tracking Details -->
                    <div class="alert alert-info">
                        <i class="fas fa-truck me-2"></i>
                        <strong>Tracking Number:</strong> {{ $order->tracking_number ?? 'Not assigned yet' }}<br>
                        <strong>Carrier:</strong> {{ $order->tracking_company ?? 'FAM Express' }}<br>
                        @if($order->estimated_delivery)
                        <strong>Estimated Delivery:</strong> {{ \Carbon\Carbon::parse($order->estimated_delivery)->format('d M Y') }}
                        @endif
                    </div>

                    <!-- Order Items -->
                    <div class="mt-4">
                        <h5 class="mb-3">Order Items</h5>
                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <thead class="table-light">
                                    <tr><th>Product</th><th>Quantity</th><th>Price</th><th>Total</th></tr>
                                </thead>
                                <tbody>
                                    @foreach($order->items as $item)
                                    <tr>
                                        <td>{{ $item->product->name ?? 'Product' }}</td>
                                        <td>{{ $item->quantity }}</td>
                                        <td>PKR {{ number_format($item->price) }}</td>
                                        <td>PKR {{ number_format($item->price * $item->quantity) }}</td>
                                    </tr>
                                    @endforeach
                                </tbody>
                                <tfoot><tr><th colspan="3" class="text-end">Total:</th><th>PKR {{ number_format($order->total_amount) }}</th></tr></tfoot>
                            </table>
                        </div>
                    </div>

                    @if($order->status == 'pending')
                    <div class="mt-4 text-center">
                        <form action="{{ route('orders.cancel', $order->id) }}" method="POST" onsubmit="return confirm('Cancel this order?')">
                            @csrf
                            <button type="submit" class="btn btn-danger"><i class="fas fa-times me-2"></i>Cancel Order</button>
                        </form>
                    </div>
                    @endif

                    <div class="mt-3 text-center">
                        <a href="{{ route('orders.history') }}" class="btn btn-outline-secondary me-2">← Back to Orders</a>
                        <a href="{{ route('products.index') }}" class="btn btn-outline-primary">Continue Shopping →</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
