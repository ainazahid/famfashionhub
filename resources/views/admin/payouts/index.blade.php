@extends('layouts.admin')
@section('title', 'Payouts & Commission')
@section('page-title', 'Payouts & Commission')

@section('content')

@if(session('success'))
  <div class="alert alert-success">{{ session('success') }}</div>
@endif

{{-- ══ STAT CARDS ══════════════════════════════════════════════════════════════ --}}
<div class="row g-4 mb-4">

  <div class="col-md-4">
    <div class="stat-card" style="background:linear-gradient(135deg,#e94560,#c62a47);">
      <div style="font-size:2rem;margin-bottom:8px;">💸</div>
      <h3 class="stat-number">PKR {{ number_format($totalCommission) }}</h3>
      <p class="stat-label">Admin Commission Earned</p>
      <p style="font-size:11px;color:rgba(255,255,255,.65);margin:0;">{{ $commissionRate }}% of all paid orders</p>
    </div>
  </div>

  <div class="col-md-4">
    <div class="stat-card" style="background:linear-gradient(135deg,#f59e0b,#d97706);">
      <div style="font-size:2rem;margin-bottom:8px;">⏳</div>
      <h3 class="stat-number">PKR {{ number_format($totalPending) }}</h3>
      <p class="stat-label">Pending Vendor Payouts</p>
      <p style="font-size:11px;color:rgba(255,255,255,.65);margin:0;">Awaiting admin release</p>
    </div>
  </div>

  <div class="col-md-4">
    <div class="stat-card" style="background:linear-gradient(135deg,#10b981,#059669);">
      <div style="font-size:2rem;margin-bottom:8px;">✅</div>
      <h3 class="stat-number">PKR {{ number_format($totalPaid) }}</h3>
      <p class="stat-label">Total Released to Vendors</p>
      <p style="font-size:11px;color:rgba(255,255,255,.65);margin:0;">All time payouts</p>
    </div>
  </div>

</div>

{{-- ══ INFO BAR ════════════════════════════════════════════════════════════════ --}}
<div class="alert alert-info mb-4" style="border-radius:10px;">
  <i class="fas fa-info-circle me-2"></i>
  <strong>Commission Rate: {{ $commissionRate }}%</strong> —
  You keep {{ $commissionRate }}% of every paid order.
  Remaining {{ 100 - $commissionRate }}% is released to the vendor.
  Change: <code>VENDOR_COMMISSION={{ $commissionRate }}</code> in your <code>.env</code>
</div>

{{-- ══ VENDOR SUMMARY TABLE ════════════════════════════════════════════════════ --}}
<div class="card shadow-sm mb-4">
  <div class="card-header d-flex justify-content-between align-items-center">
    <strong>📊 Vendor Payout Summary</strong>
    <span class="badge" style="background:linear-gradient(135deg,#e94560,#c62a47);padding:6px 14px;border-radius:50px;font-size:12px;">
      {{ $commissionRate }}% Commission Rate
    </span>
  </div>
  <div class="card-body p-0">
    <div class="table-responsive">
      <table class="table table-hover mb-0">
        <thead class="table-dark">
          <tr>
            <th>Vendor</th>
            <th>Email</th>
            <th>Orders</th>
            <th>Gross Sales</th>
            <th>Pending Payout</th>
            <th>Released</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
          @forelse($vendorPayouts as $v)
          <tr>
            <td><strong>{{ $v->business_name }}</strong></td>
            <td class="text-muted" style="font-size:12px;">{{ $v->vendor_email }}</td>
            <td><span class="badge bg-info text-white">{{ $v->order_count }}</span></td>
            <td class="fw-bold">PKR {{ number_format($v->gross_sales) }}</td>
            <td class="fw-bold" style="color:#d97706;">PKR {{ number_format($v->pending_amount) }}</td>
            <td class="fw-bold text-success">PKR {{ number_format($v->paid_amount) }}</td>
            <td>
              @if($v->pending_amount > 0)
                <form method="POST" action="{{ route('admin.payouts.release-all') }}" class="d-inline">
                  @csrf
                  <input type="hidden" name="vendor_id" value="{{ $v->vendor_id }}">
                  <button type="submit"
                    class="btn btn-sm btn-success"
                    onclick="return confirm('Release PKR {{ number_format($v->pending_amount) }} to {{ $v->business_name }}?')">
                    <i class="fas fa-paper-plane me-1"></i>Release All
                  </button>
                </form>
              @else
                <span class="badge bg-success"><i class="fas fa-check me-1"></i>Fully Paid</span>
              @endif
            </td>
          </tr>
          @empty
          <tr>
            <td colspan="7" class="text-center text-muted py-4">
              No vendors found. <a href="{{ route('admin.vendors') }}">Manage vendors →</a>
            </td>
          </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
</div>

{{-- ══ PENDING ORDERS TABLE ════════════════════════════════════════════════════ --}}
<div class="card shadow-sm">
  <div class="card-header">
    <strong>📦 Pending Payouts — Order by Order</strong>
    <small class="text-muted ms-2">Release individually or use "Release All" per vendor above</small>
  </div>
  <div class="card-body p-0">
    <div class="table-responsive">
      <table class="table table-hover mb-0">
        <thead class="table-dark">
          <tr>
            <th>Order #</th>
            <th>Customer</th>
            <th>Date</th>
            <th>Total</th>
            <th style="color:#f59e0b;">Commission ({{ $commissionRate }}%)</th>
            <th style="color:#10b981;">Vendor Gets</th>
            <th>Payment</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
          @forelse($pendingOrders as $order)
          @php
            $comm   = $order->commission_amount ?? round($order->total_amount * $commissionRate / 100, 2);
            $payout = $order->vendor_payout     ?? round($order->total_amount - $comm, 2);
          @endphp
          <tr>
            <td><strong style="color:#e94560;">{{ $order->order_number }}</strong></td>
            <td>{{ $order->customer_name ?? $order->user->name ?? 'Guest' }}</td>
            <td style="font-size:12px;color:#888;">{{ $order->created_at->format('d M Y') }}</td>
            <td class="fw-bold">PKR {{ number_format($order->total_amount) }}</td>
            <td class="fw-bold text-warning">PKR {{ number_format($comm) }}</td>
            <td class="fw-bold text-success">PKR {{ number_format($payout) }}</td>
            <td>
              <span class="badge bg-{{ $order->payment_status=='paid' ? 'success' : 'warning text-dark' }}">
                {{ ucfirst(str_replace('_', ' ', $order->payment_method)) }}
              </span>
            </td>
            <td>
              <form method="POST" action="{{ route('admin.payouts.release', $order->id) }}" class="d-inline">
                @csrf
                <button type="submit" class="btn btn-sm btn-primary"
                  onclick="return confirm('Release PKR {{ number_format($payout) }} for order {{ $order->order_number }}?')">
                  Release
                </button>
              </form>
            </td>
          </tr>
          @empty
          <tr>
            <td colspan="8" class="text-center text-muted py-5">
              <i class="fas fa-check-circle text-success fa-2x mb-3 d-block"></i>
              All vendors have been paid! No pending payouts.
            </td>
          </tr>
          @endforelse
        </tbody>
      </table>
    </div>
    @if($pendingOrders->hasPages())
      <div class="p-3">{{ $pendingOrders->links() }}</div>
    @endif
  </div>
</div>

@endsection
