@extends('layouts.app')
@section('title', 'My Profile - FAM Fashion Hub')

@section('content')
<div class="page-content">
    <div class="dz-bnr-inr dz-bnr-inr-sm overlay-black-middle" style="background:#1a1a1a; padding: 60px 0;">
        <div class="container">
            <div class="dz-bnr-inr-entry text-center">
                <h1 class="text-white">My Profile</h1>
                <nav aria-label="breadcrumb" class="breadcrumb-row">
                    <ul class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ url('/') }}">Home</a></li>
                        <li class="breadcrumb-item active">Profile</li>
                    </ul>
                </nav>
            </div>
        </div>
    </div>

    <section class="content-inner-2">
        <div class="container">
            <div class="row">
                <!-- Sidebar -->
                <div class="col-lg-3 mb-4">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body text-center">
                            <div class="mb-3">
                                <div style="width: 80px; height: 80px; background: #2c3e50; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto;">
                                    <i class="fas fa-user fa-3x text-white"></i>
                                </div>
                            </div>
                            <h5 class="mb-1">{{ $user->name }}</h5>
                            <p class="text-muted small">{{ $user->email }}</p>
                            <span class="badge bg-primary">{{ ucfirst($user->role ?? 'Customer') }}</span>
                            <hr>
                            <a href="{{ route('profile.edit') }}" class="btn btn-outline-primary btn-sm w-100 mb-2">
                                <i class="fas fa-edit me-2"></i> Edit Profile
                            </a>
                            <a href="{{ route('profile.change-password') }}" class="btn btn-outline-secondary btn-sm w-100">
                                <i class="fas fa-key me-2"></i> Change Password
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Main Content -->
                <div class="col-lg-9">
                    <!-- Stats Cards -->
                    <div class="row mb-4">
                        <div class="col-md-4 mb-3">
                            <div class="card border-0 shadow-sm text-center">
                                <div class="card-body">
                                    <h3 class="mb-0">{{ $totalOrders ?? 0 }}</h3>
                                    <p class="text-muted mb-0">Total Orders</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <div class="card border-0 shadow-sm text-center">
                                <div class="card-body">
                                    <h3 class="mb-0">PKR {{ number_format($totalSpent ?? 0) }}</h3>
                                    <p class="text-muted mb-0">Total Spent</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <div class="card border-0 shadow-sm text-center">
                                <div class="card-body">
                                    <i class="fas fa-calendar-alt fa-2x text-muted mb-2"></i>
                                    <p class="text-muted mb-0">Member since</p>
                                    <small>{{ $user->created_at->format('M d, Y') }}</small>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Profile Information -->
                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-header bg-white">
                            <h5 class="mb-0">Profile Information</h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="text-muted small">Full Name</label>
                                    <p class="fw-bold mb-0">{{ $user->name }}</p>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="text-muted small">Email Address</label>
                                    <p class="fw-bold mb-0">{{ $user->email }}</p>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="text-muted small">Phone Number</label>
                                    <p class="fw-bold mb-0">{{ $user->phone ?? 'Not provided' }}</p>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="text-muted small">Role</label>
                                    <p class="fw-bold mb-0">{{ ucfirst($user->role ?? 'Customer') }}</p>
                                </div>
                                <div class="col-12 mb-3">
                                    <label class="text-muted small">Address</label>
                                    <p class="fw-bold mb-0">{{ $user->address ?? 'Not provided' }}</p>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="text-muted small">City</label>
                                    <p class="fw-bold mb-0">{{ $user->city ?? 'Not provided' }}</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Recent Orders -->
                    @if($recentOrders->count() > 0)
                    <div class="card border-0 shadow-sm">
                        <div class="card-header bg-white d-flex justify-content-between align-items-center">
                            <h5 class="mb-0">Recent Orders</h5>
                            <a href="{{ route('orders.history') }}" class="btn btn-sm btn-outline-dark">View All</a>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-hover mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Order #</th>
                                            <th>Date</th>
                                            <th>Total</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                       @foreach($recentOrders as $order)
<tr>
    <td>{{ $order->order_number }}</td>
    <td>{{ $order->created_at->format('d M Y') }}</td>
    <td>PKR {{ number_format($order->total_amount) }}</td>
    <td>
        <span class="badge bg-{{ $order->status == 'delivered' ? 'success' : ($order->status == 'cancelled' ? 'danger' : 'warning') }}">
            {{ ucfirst($order->status) }}
        </span>
    </td>
    <td>
        <a href="{{ route('orders.track', $order->id) }}" class="btn btn-sm btn-outline-primary">
            <i class="fas fa-truck"></i> Track
        </a>
    </td>
</tr>
@endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </section>
</div>
@endsection
