@extends('layouts.vendor')
@section('title', 'My Earnings')
@section('page-title', 'My Earnings & Payouts')

@section('content')

{{-- ══ SAFETY DEFAULTS — prevents undefined variable errors ══════════════════ --}}
@php
    // Safe fallbacks if controller forgot to pass these
    $cr              = isset($cr)              ? (float) $cr              : 10;
    $vendor          = isset($vendor)          ? $vendor                  : auth()->user()->vendor;
    $monthlyEarnings = isset($monthlyEarnings) ? $monthlyEarnings         : collect();
    $recentOrders    = isset($recentOrders)    ? $recentOrders            : collect();
@endphp

{{-- ══ COMPUTED TOTALS ══════════════════════════════════════════════════════════ --}}
@php
    $grossTotal   = $monthlyEarnings->sum('total');
    $totalComm    = round($grossTotal * $cr / 100, 2);
    $myNet        = round($grossTotal - $totalComm, 2);

    // Safe this-month lookup — works whether result is object or array
    $thisMonthRow = $monthlyEarnings->first(fn($e) => (int)$e->month === (int)now()->month);
    $thisMonthG   = $thisMonthRow ? (float)$thisMonthRow->total : 0;
    $thisMonthNet = round($thisMonthG - ($thisMonthG * $cr / 100), 2);
@endphp

{{-- ══ STAT CARDS ═══════════════════════════════════════════════════════════════ --}}
<div class="row g-4 mb-4">
    <div class="col-md-4">
        <div class="stat-card text-center"
            style="background:linear-gradient(135deg,#10b981,#059669);padding:24px;border-radius:12px;color:#fff;">
            <div style="font-size:2rem;margin-bottom:8px;">💰</div>
            <h3 style="font-size:1.6rem;font-weight:700;margin-bottom:4px;">
                PKR {{ number_format($myNet) }}
            </h3>
            <p style="margin:0;font-size:13px;opacity:.85;">
                My Net Earnings (after {{ $cr }}% commission)
            </p>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card text-center"
            style="background:linear-gradient(135deg,#e94560,#c62a47);padding:24px;border-radius:12px;color:#fff;">
            <div style="font-size:2rem;margin-bottom:8px;">📅</div>
            <h3 style="font-size:1.6rem;font-weight:700;margin-bottom:4px;">
                PKR {{ number_format($thisMonthNet) }}
            </h3>
            <p style="margin:0;font-size:13px;opacity:.85;">This Month (Net)</p>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card text-center"
            style="background:linear-gradient(135deg,#6366f1,#4f46e5);padding:24px;border-radius:12px;color:#fff;">
            <div style="font-size:2rem;margin-bottom:8px;">📊</div>
            <h3 style="font-size:1.6rem;font-weight:700;margin-bottom:4px;">
                {{ $monthlyEarnings->count() }}
            </h3>
            <p style="margin:0;font-size:13px;opacity:.85;">Active Months</p>
        </div>
    </div>
</div>

{{-- ══ HOW PAYOUTS WORK ══════════════════════════════════════════════════════════ --}}
<div class="card shadow-sm mb-4"
    style="background:linear-gradient(135deg,#1a1a2e,#0f3460);border:none;border-radius:12px;">
    <div class="card-body p-4 text-white">
        <h6 class="fw-bold mb-3">
            <i class="fas fa-info-circle me-2" style="color:#e94560;"></i>How Your Payouts Work
        </h6>
        <div class="row g-3 text-center">
            <div class="col-md-4">
                <div style="font-size:1.8rem;">🛒</div>
                <p class="fw-bold mt-2 mb-1">Customer Pays</p>
                <p style="color:rgba(255,255,255,.55);font-size:12px;">
                    Full amount collected by Fam Fashion Hub
                </p>
            </div>
            <div class="col-md-4">
                <div style="font-size:1.8rem;">✂️</div>
                <p class="fw-bold mt-2 mb-1">{{ $cr }}% Commission Deducted</p>
                <p style="color:rgba(255,255,255,.55);font-size:12px;">
                    Platform fee kept by admin
                </p>
            </div>
            <div class="col-md-4">
                <div style="font-size:1.8rem;">💵</div>
                <p class="fw-bold mt-2 mb-1">{{ 100 - $cr }}% Released to You</p>
                <p style="color:rgba(255,255,255,.55);font-size:12px;">
                    After admin approves the payout
                </p>
            </div>
        </div>

        @if($grossTotal > 0)
        <div class="row g-2 mt-3 pt-3" style="border-top:1px solid rgba(255,255,255,.15);">
            <div class="col-4 text-center">
                <div style="font-size:11px;color:rgba(255,255,255,.5);">Gross Sales</div>
                <div class="fw-bold">PKR {{ number_format($grossTotal) }}</div>
            </div>
            <div class="col-4 text-center">
                <div style="font-size:11px;color:rgba(255,255,255,.5);">Commission Deducted</div>
                <div class="fw-bold" style="color:#f87171;">
                    - PKR {{ number_format($totalComm) }}
                </div>
            </div>
            <div class="col-4 text-center">
                <div style="font-size:11px;color:rgba(255,255,255,.5);">Your Net Earnings</div>
                <div class="fw-bold" style="color:#34d399;">PKR {{ number_format($myNet) }}</div>
            </div>
        </div>
        @endif
    </div>
</div>

{{-- ══ MONTHLY BREAKDOWN TABLE ══════════════════════════════════════════════════ --}}
<div class="card shadow-sm mb-4">
    <div class="card-header bg-white py-3">
        <strong>📊 Monthly Breakdown ({{ date('Y') }})</strong>
    </div>
    <div class="card-body p-0">
        @if($monthlyEarnings->isEmpty())
            <div class="text-center py-5 text-muted">
                <i class="fas fa-chart-bar fa-2x mb-3 d-block" style="color:#e94560;opacity:.4;"></i>
                <p>No earnings yet. Start by adding products!</p>
                <a href="{{ route('vendor.products.create') }}" class="btn btn-dark btn-sm">
                    + Add Products
                </a>
            </div>
        @else
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th>Month</th>
                            <th>Gross Sales</th>
                            <th>Commission ({{ $cr }}%)</th>
                            <th>Your Net Earnings</th>
                            <th style="width:28%;">Progress</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php $maxVal = (float)($monthlyEarnings->max('total') ?: 1); @endphp
                        @foreach($monthlyEarnings as $e)
                        @php
                            $eTotal = (float) $e->total;
                            $eComm  = round($eTotal * $cr / 100);
                            $eNet   = round($eTotal - $eComm);
                            $pct    = round(($eTotal / $maxVal) * 100);
                        @endphp
                        <tr>
                            <td class="fw-bold">
                                {{ \Carbon\Carbon::create()->month((int)$e->month)->format('F') }}
                            </td>
                            <td>PKR {{ number_format($eTotal) }}</td>
                            <td class="text-danger small">- PKR {{ number_format($eComm) }}</td>
                            <td class="fw-bold text-success">PKR {{ number_format($eNet) }}</td>
                            <td>
                                <div class="progress" style="height:16px;border-radius:8px;">
                                    <div class="progress-bar"
                                        style="width:{{ $pct }}%;
                                               background:linear-gradient(135deg,#10b981,#059669);
                                               border-radius:8px;
                                               font-size:11px;
                                               line-height:16px;">
                                        {{ $pct }}%
                                    </div>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr style="background:#f8f9fa;font-weight:700;">
                            <td>Total</td>
                            <td>PKR {{ number_format($grossTotal) }}</td>
                            <td class="text-danger">- PKR {{ number_format($totalComm) }}</td>
                            <td class="text-success">PKR {{ number_format($myNet) }}</td>
                            <td></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        @endif
    </div>
</div>

{{-- ══ RECENT ORDERS WITH COMMISSION DETAIL ════════════════════════════════════ --}}
<div class="card shadow-sm mb-5">
    <div class="card-header bg-white py-3">
        <strong>🧾 Recent Orders & Commission Details</strong>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>Order #</th>
                        <th>Date</th>
                        <th>Items Total</th>
                        <th>Commission ({{ $cr }}%)</th>
                        <th>You Receive</th>
                        <th>Status</th>
                        <th>Payout</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentOrders as $order)
                    @php
                        // Safe: check items relation is loaded and not null
                        $orderItems  = $order->relationLoaded('items') ? $order->items : collect();

                        // Filter only this vendor's items safely
                        $vendorItems = $orderItems->filter(function($i) use ($vendor) {
                            return $i->product && (int)$i->product->vendor_id === (int)$vendor->id;
                        });

                        $itemTotal   = $vendorItems->sum(fn($i) => (float)$i->price * (int)$i->quantity);
                        $oComm       = round($itemTotal * $cr / 100, 2);
                        $oNet        = round($itemTotal - $oComm, 2);

                        $statusColors = [
                            'delivered'  => 'success',
                            'completed'  => 'success',
                            'shipped'    => 'info',
                            'cancelled'  => 'danger',
                            'pending'    => 'warning text-dark',
                            'processing' => 'primary',
                        ];
                        $statusColor  = $statusColors[$order->status] ?? 'secondary';
                        $payoutStatus = $order->payout_status ?? 'pending';
                    @endphp
                    <tr>
                        <td>
                            <strong style="color:#e94560;font-size:12px;">
                                {{ $order->order_number ?? 'N/A' }}
                            </strong>
                        </td>
                        <td style="font-size:12px;color:#888;">
                            {{ $order->created_at ? $order->created_at->format('d M Y') : '-' }}
                        </td>
                        <td class="fw-bold">PKR {{ number_format($itemTotal) }}</td>
                        <td class="text-danger small">- PKR {{ number_format($oComm) }}</td>
                        <td class="fw-bold text-success">PKR {{ number_format($oNet) }}</td>
                        <td>
                            <span class="badge bg-{{ $statusColor }}">
                                {{ ucfirst($order->status ?? 'unknown') }}
                            </span>
                        </td>
                        <td>
                            @if($payoutStatus === 'paid')
                                <span class="badge bg-success">✓ Paid</span>
                            @else
                                <span class="badge bg-secondary">⏳ Pending</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-5">
                            <i class="fas fa-inbox fa-2x mb-2 d-block" style="opacity:.3;"></i>
                            No orders found yet.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@endsection
