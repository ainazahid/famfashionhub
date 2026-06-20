@extends('layouts.admin')
@section('title', 'Payments Received')
@section('page-title', 'Payments Received')

@section('content')

@if(session('success'))
  <div class="alert alert-success">{{ session('success') }}</div>
@endif

{{-- ══ PAYMENT STATS ═══════════════════════════════════════════════════════════ --}}
<div class="row g-4 mb-4">

  <div class="col-md-3">
    <div class="stat-card" style="background:linear-gradient(135deg,#10b981,#059669);">
      <div style="font-size:1.8rem;margin-bottom:8px;">💳</div>
      <h3 class="stat-number" style="font-size:1.4rem;">PKR {{ number_format($totalPaid) }}</h3>
      <p class="stat-label">Total Received</p>
    </div>
  </div>

  <div class="col-md-3">
    <div class="stat-card" style="background:linear-gradient(135deg,#3b82f6,#2563eb);">
      <div style="font-size:1.8rem;margin-bottom:8px;">💸</div>
      <h3 class="stat-number" style="font-size:1.4rem;">PKR {{ number_format($totalCommission) }}</h3>
      <p class="stat-label">Your Commission</p>
    </div>
  </div>

  <div class="col-md-3">
    <div class="stat-card" style="background:linear-gradient(135deg,#f59e0b,#d97706);">
      <div style="font-size:1.8rem;margin-bottom:8px;">⏳</div>
      <h3 class="stat-number" style="font-size:1.4rem;">{{ $pendingCount }}</h3>
      <p class="stat-label">Pending Payments</p>
    </div>
  </div>

  <div class="col-md-3">
    <div class="stat-card" style="background:linear-gradient(135deg,#e94560,#c62a47);">
      <div style="font-size:1.8rem;margin-bottom:8px;">📊</div>
      <h3 class="stat-number">{{ $totalOrders }}</h3>
      <p class="stat-label">Total Orders</p>
    </div>
  </div>

</div>

{{-- ══ PAYMENT METHOD BREAKDOWN ════════════════════════════════════════════════ --}}
<div class="row g-4 mb-4">
  <div class="col-md-6">
    <div class="card shadow-sm h-100">
      <div class="card-header"><strong>💳 Payment Method Breakdown</strong></div>
      <div class="card-body">
        @foreach($methodBreakdown as $method)
        @php
          $total   = $methodBreakdown->sum('total');
          $pct     = $total > 0 ? round($method->total / $total * 100) : 0;
          $colors  = ['cod'=>'#10b981','stripe'=>'#6366f1','easypaisa'=>'#00c853','bank_transfer'=>'#f59e0b'];
          $color   = $colors[$method->payment_method] ?? '#888';
          $labels  = ['cod'=>'Cash on Delivery','stripe'=>'Stripe (Card)','easypaisa'=>'EasyPaisa','bank_transfer'=>'Bank Transfer'];
          $label   = $labels[$method->payment_method] ?? ucfirst($method->payment_method);
        @endphp
        <div class="mb-3">
          <div class="d-flex justify-content-between mb-1">
            <span class="fw-bold small">{{ $label }}</span>
            <span class="small text-muted">{{ $method->count }} orders — PKR {{ number_format($method->total) }}</span>
          </div>
          <div class="progress" style="height:14px;border-radius:8px;">
            <div class="progress-bar" style="width:{{ $pct }}%;background:{{ $color }};border-radius:8px;">
              {{ $pct }}%
            </div>
          </div>
        </div>
        @endforeach
      </div>
    </div>
  </div>

  <div class="col-md-6">
    <div class="card shadow-sm h-100">
      <div class="card-header"><strong>📅 This Month</strong></div>
      <div class="card-body">
        <table class="table table-sm mb-0">
          <tr>
            <td class="text-muted">Total Revenue</td>
            <td class="fw-bold text-end">PKR {{ number_format($thisMonth['revenue'] ?? 0) }}</td>
          </tr>
          <tr>
            <td class="text-muted">Your Commission ({{ $commissionRate }}%)</td>
            <td class="fw-bold text-end text-success">PKR {{ number_format($thisMonth['commission'] ?? 0) }}</td>
          </tr>
          <tr>
            <td class="text-muted">Vendor Payouts</td>
            <td class="fw-bold text-end" style="color:#d97706;">PKR {{ number_format($thisMonth['payout'] ?? 0) }}</td>
          </tr>
          <tr style="border-top:2px solid #f0f0f0;">
            <td class="text-muted">Orders This Month</td>
            <td class="fw-bold text-end">{{ $thisMonth['count'] ?? 0 }}</td>
          </tr>
        </table>
      </div>
    </div>
  </div>
</div>

{{-- ══ ALL PAYMENTS TABLE ═══════════════════════════════════════════════════════ --}}
<div class="card shadow-sm">
  <div class="card-header d-flex justify-content-between align-items-center">
    <strong>📋 All Payments</strong>
    <div class="d-flex gap-2">
      <form method="GET" class="d-flex gap-2">
        <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
          <option value="">All Status</option>
          <option value="paid"    {{ request('status')=='paid'    ? 'selected' : '' }}>Paid</option>
          <option value="pending" {{ request('status')=='pending' ? 'selected' : '' }}>Pending</option>
          <option value="failed"  {{ request('status')=='failed'  ? 'selected' : '' }}>Failed</option>
        </select>
        <select name="method" class="form-select form-select-sm" onchange="this.form.submit()">
          <option value="">All Methods</option>
          <option value="cod"           {{ request('method')=='cod'           ? 'selected' : '' }}>COD</option>
          <option value="stripe"        {{ request('method')=='stripe'        ? 'selected' : '' }}>Stripe</option>
          <option value="easypaisa"     {{ request('method')=='easypaisa'     ? 'selected' : '' }}>EasyPaisa</option>
          <option value="bank_transfer" {{ request('method')=='bank_transfer' ? 'selected' : '' }}>Bank Transfer</option>
        </select>
      </form>
    </div>
  </div>
  <div class="card-body p-0">
    <div class="table-responsive">
      <table class="table table-hover mb-0">
        <thead class="table-dark">
          <tr>
            <th>Order #</th>
            <th>Customer</th>
            <th>Date</th>
            <th>Method</th>
            <th>Total</th>
            <th>Commission</th>
            <th>Vendor Payout</th>
            <th>Payment</th>
            <th>Payout</th>
          </tr>
        </thead>
        <tbody>
          @forelse($payments as $order)
          @php
            $comm   = $order->commission_amount ?? round($order->total_amount * $commissionRate / 100, 2);
            $payout = $order->vendor_payout     ?? round($order->total_amount - $comm, 2);
            $methodIcons = ['cod'=>'💵','stripe'=>'💳','easypaisa'=>'📱','bank_transfer'=>'🏦'];
            $icon = $methodIcons[$order->payment_method] ?? '💰';
          @endphp
          <tr>
            <td><strong style="color:#e94560;font-size:12px;">{{ $order->order_number }}</strong></td>
            <td>
              <div>{{ $order->customer_name ?? ($order->user->name ?? 'Guest') }}</div>
              <small class="text-muted">{{ $order->customer_email ?? '' }}</small>
            </td>
            <td style="font-size:12px;color:#888;">{{ $order->created_at->format('d M Y') }}</td>
            <td>
              {{ $icon }}
              <span style="font-size:12px;">
                {{ ['cod'=>'COD','stripe'=>'Stripe','easypaisa'=>'EasyPaisa','bank_transfer'=>'Bank'][$order->payment_method] ?? $order->payment_method }}
              </span>
            </td>
            <td class="fw-bold">PKR {{ number_format($order->total_amount) }}</td>
            <td class="fw-bold text-success" style="font-size:13px;">+ PKR {{ number_format($comm) }}</td>
            <td class="fw-bold" style="color:#d97706;font-size:13px;">PKR {{ number_format($payout) }}</td>
            <td>
              <span class="badge bg-{{ $order->payment_status=='paid'?'success':($order->payment_status=='failed'?'danger':'warning text-dark') }}">
                {{ ucfirst($order->payment_status ?? 'pending') }}
              </span>
            </td>
            <td>
              <span class="badge bg-{{ ($order->payout_status ?? 'pending')=='paid'?'success':'secondary' }}">
                {{ ucfirst($order->payout_status ?? 'pending') }}
              </span>
            </td>
          </tr>
          @empty
          <tr>
            <td colspan="9" class="text-center text-muted py-5">No payments found.</td>
          </tr>
          @endforelse
        </tbody>
      </table>
    </div>
    @if($payments->hasPages())
      <div class="p-3">{{ $payments->links() }}</div>
    @endif
  </div>
</div>

@endsection
