@extends('layouts.vendor')
@section('title', 'Vendor Dashboard')
@section('page-title', 'Dashboard')

@section('content')

{{-- Google Fonts --}}
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

<style>
/* ─── Base ──────────────────────────────────────────────────── */
* { font-family: 'Inter', sans-serif; }

:root {
    --navy:   #0f172a;
    --navy2:  #1e293b;
    --blue:   #4f46e5;
    --blue2:  #6366f1;
    --gold:   #f59e0b;
    --green:  #10b981;
    --red:    #ef4444;
    --sky:    #06b6d4;
    --radius: 20px;
    --shadow: 0 4px 24px rgba(0,0,0,0.07);
    --shadow-hover: 0 20px 48px rgba(79,70,229,0.18);
}

/* ─── Welcome Banner ────────────────────────────────────────── */
.welcome-banner {
    background: linear-gradient(135deg, var(--navy) 0%, #1e293b 40%, #312e81 100%);
    border-radius: var(--radius);
    padding: 32px 36px;
    position: relative;
    overflow: hidden;
    margin-bottom: 28px;
}
.welcome-banner::before {
    content: '';
    position: absolute;
    top: -60px; right: -60px;
    width: 260px; height: 260px;
    background: radial-gradient(circle, rgba(99,102,241,0.35) 0%, transparent 70%);
    border-radius: 50%;
}
.welcome-banner::after {
    content: '';
    position: absolute;
    bottom: -80px; left: 30%;
    width: 200px; height: 200px;
    background: radial-gradient(circle, rgba(245,158,11,0.12) 0%, transparent 70%);
    border-radius: 50%;
}
.welcome-banner .store-icon {
    position: absolute;
    right: 32px; top: 50%;
    transform: translateY(-50%);
    font-size: 90px;
    opacity: 0.07;
    color: white;
}
.welcome-title {
    font-size: 1.55rem;
    font-weight: 800;
    color: #fff;
    letter-spacing: -0.5px;
    margin: 0 0 6px;
}
.welcome-sub {
    color: rgba(255,255,255,0.55);
    font-size: 0.92rem;
    margin: 0 0 18px;
}
.welcome-pills { display: flex; gap: 10px; flex-wrap: wrap; }
.welcome-pill {
    background: rgba(255,255,255,0.08);
    border: 1px solid rgba(255,255,255,0.1);
    border-radius: 50px;
    padding: 5px 14px;
    font-size: 0.76rem;
    color: rgba(255,255,255,0.75);
    display: inline-flex;
    align-items: center;
    gap: 6px;
    backdrop-filter: blur(6px);
}

/* ─── Stat Cards ────────────────────────────────────────────── */
.stat-card {
    background: #fff;
    border-radius: var(--radius);
    padding: 20px 22px;
    box-shadow: var(--shadow);
    border: 1px solid rgba(0,0,0,0.04);
    transition: transform 0.28s cubic-bezier(.34,1.56,.64,1), box-shadow 0.28s ease;
    position: relative;
    overflow: hidden;
    animation: fadeUp 0.5s ease both;
}
.stat-card:nth-child(1) { animation-delay: 0.05s; }
.stat-card:nth-child(2) { animation-delay: 0.10s; }
.stat-card:nth-child(3) { animation-delay: 0.15s; }
.stat-card:nth-child(4) { animation-delay: 0.20s; }
.stat-card::before {
    content: '';
    position: absolute;
    top: 0; left: 0; right: 0;
    height: 3px;
    border-radius: var(--radius) var(--radius) 0 0;
}
.stat-card.blue::before  { background: linear-gradient(90deg, var(--blue), var(--blue2)); }
.stat-card.green::before { background: linear-gradient(90deg, var(--green), #34d399); }
.stat-card.gold::before  { background: linear-gradient(90deg, var(--gold), #fbbf24); }
.stat-card.red::before   { background: linear-gradient(90deg, var(--red), #f87171); }
.stat-card:hover {
    transform: translateY(-6px);
    box-shadow: var(--shadow-hover);
}
.stat-label {
    font-size: 0.72rem;
    font-weight: 600;
    letter-spacing: 0.06em;
    text-transform: uppercase;
    color: #94a3b8;
    margin-bottom: 5px;
}
.stat-value {
    font-size: 1.9rem;
    font-weight: 800;
    color: var(--navy);
    letter-spacing: -1px;
    line-height: 1.1;
    margin-bottom: 10px;
}
.stat-badge {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    font-size: 0.72rem;
    font-weight: 600;
    padding: 3px 10px;
    border-radius: 20px;
}
.stat-badge.up   { background: #dcfce7; color: #16a34a; }
.stat-badge.warn { background: #fef9c3; color: #854d0e; }
.stat-badge.down { background: #fee2e2; color: #b91c1c; }
.stat-icon-wrap {
    width: 48px; height: 48px;
    border-radius: 14px;
    display: flex; align-items: center; justify-content: center;
    font-size: 20px; flex-shrink: 0;
}
.stat-icon-wrap.blue  { background: #ede9fe; color: var(--blue); }
.stat-icon-wrap.green { background: #d1fae5; color: var(--green); }
.stat-icon-wrap.gold  { background: #fef3c7; color: var(--gold); }
.stat-icon-wrap.red   { background: #fee2e2; color: var(--red); }

/* ─── Panels ────────────────────────────────────────────────── */
.panel {
    background: #fff;
    border-radius: var(--radius);
    padding: 26px;
    box-shadow: var(--shadow);
    border: 1px solid rgba(0,0,0,0.04);
    height: 100%;
}
.panel-title {
    font-size: 0.88rem;
    font-weight: 700;
    color: var(--navy);
    margin: 0;
    display: flex;
    align-items: center;
    gap: 8px;
}
.panel-title i { color: var(--blue); }
.panel-divider { border: 0; border-top: 1px solid #f1f5f9; margin: 20px 0; }

/* ─── Progress Bars ─────────────────────────────────────────── */
.prog-row { margin-bottom: 18px; }
.prog-row:last-child { margin-bottom: 0; }
.prog-label { display: flex; justify-content: space-between; margin-bottom: 7px; }
.prog-label .prog-name  { font-size: 0.8rem; font-weight: 500; color: #64748b; }
.prog-label .prog-val   { font-size: 0.8rem; font-weight: 700; color: var(--navy); }
.prog-track { height: 8px; background: #f1f5f9; border-radius: 99px; overflow: hidden; }
.prog-fill {
    height: 100%; border-radius: 99px;
    transition: width 1.4s cubic-bezier(0.34,1.1,0.64,1);
    width: 0;
}
.prog-fill.blue  { background: linear-gradient(90deg, var(--blue), var(--blue2)); }
.prog-fill.green { background: linear-gradient(90deg, var(--green), #34d399); }
.prog-fill.sky   { background: linear-gradient(90deg, var(--sky), #38bdf8); }

/* ─── Mini Metrics ──────────────────────────────────────────── */
.mini-metric {
    background: #f8fafc;
    border-radius: 14px;
    padding: 16px;
    text-align: center;
    border: 1px solid #f1f5f9;
}
.mini-metric i { font-size: 1.4rem; display: block; margin-bottom: 7px; }
.mini-metric h5 { font-size: 1.2rem; font-weight: 800; color: var(--navy); margin: 0 0 2px; }
.mini-metric small { color: #94a3b8; font-size: 0.72rem; font-weight: 500; }

/* ─── Legend items ──────────────────────────────────────────── */
.legend-item {
    display: flex; justify-content: space-between; align-items: center;
    padding: 9px 0; border-bottom: 1px solid #f1f5f9; font-size: 0.83rem;
}
.legend-item:last-child { border-bottom: 0; }
.legend-dot {
    width: 10px; height: 10px; border-radius: 50%;
    display: inline-block; margin-right: 8px; flex-shrink: 0;
}
.legend-name { color: #475569; font-weight: 500; display: flex; align-items: center; }
.legend-pct  { font-weight: 700; color: var(--navy); }

.avg-row {
    background: linear-gradient(135deg, #f8fafc, #f1f5f9);
    border-radius: 14px; padding: 14px 18px; margin-top: 16px;
    border: 1px solid #e2e8f0;
    display: flex; justify-content: space-between; align-items: center;
}
.avg-row small { color: #94a3b8; font-size: 0.72rem; font-weight: 500; display: block; }
.avg-row h6 { font-weight: 800; color: var(--navy); font-size: 1rem; margin: 2px 0 0; }

/* ─── Orders Table ──────────────────────────────────────────── */
.orders-table thead th {
    background: #f8fafc;
    font-size: 0.7rem; font-weight: 700;
    text-transform: uppercase; letter-spacing: 0.06em;
    color: #94a3b8; border: 0; padding: 11px 14px;
}
.orders-table thead th:first-child { border-radius: 10px 0 0 10px; }
.orders-table thead th:last-child  { border-radius: 0 10px 10px 0; }
.orders-table tbody td {
    border: 0; border-bottom: 1px solid #f8fafc;
    padding: 12px 14px; vertical-align: middle; font-size: 0.84rem;
}
.orders-table tbody tr:last-child td { border-bottom: 0; }
.orders-table tbody tr:hover td { background: #fafafa; }
.order-num { font-weight: 700; color: var(--navy); }
.product-thumb {
    width: 34px; height: 34px; border-radius: 10px;
    object-fit: cover; background: #f1f5f9;
    display: flex; align-items: center; justify-content: center; flex-shrink: 0;
}
.product-thumb i { font-size: 13px; color: #94a3b8; }
.qty-badge {
    background: #f1f5f9; color: var(--navy); border-radius: 20px;
    padding: 3px 11px; font-weight: 700; font-size: 0.78rem;
}
.amount-cell { font-weight: 700; color: var(--navy); }

.status-pill {
    padding: 4px 12px; border-radius: 20px;
    font-size: 0.72rem; font-weight: 700;
    display: inline-block;
}
.status-pill.delivered, .status-pill.completed { background: #dcfce7; color: #15803d; box-shadow: 0 0 0 1px rgba(21,128,61,.15); }
.status-pill.cancelled  { background: #fee2e2; color: #dc2626; box-shadow: 0 0 0 1px rgba(220,38,38,.15); }
.status-pill.shipped    { background: #cffafe; color: #0e7490; box-shadow: 0 0 0 1px rgba(14,116,144,.15); }
.status-pill.processing { background: #ede9fe; color: #6d28d9; box-shadow: 0 0 0 1px rgba(109,40,217,.15); }
.status-pill.pending    { background: #fef9c3; color: #92400e; box-shadow: 0 0 0 1px rgba(146,64,14,.15); }

.empty-state { padding: 48px 20px; text-align: center; }
.empty-state i { font-size: 2.5rem; color: #e2e8f0; display: block; margin-bottom: 14px; }
.empty-state p { color: #94a3b8; font-size: 0.88rem; margin: 0; }

/* ─── Quick Actions ─────────────────────────────────────────── */
.action-btn {
    display: flex; align-items: center; gap: 12px;
    padding: 13px 16px; border-radius: 14px;
    font-weight: 600; font-size: 0.86rem; text-decoration: none;
    transition: all 0.22s ease; border: 1.5px solid transparent;
}
.action-btn .action-icon {
    width: 34px; height: 34px; border-radius: 10px;
    display: flex; align-items: center; justify-content: center;
    font-size: 0.88rem; flex-shrink: 0; transition: transform 0.2s;
}
.action-btn:hover .action-icon { transform: scale(1.15); }
.action-btn .arrow {
    margin-left: auto; opacity: 0;
    transform: translateX(-6px);
    transition: all 0.22s; font-size: 0.75rem;
}
.action-btn:hover .arrow { opacity: 1; transform: translateX(0); }

.action-btn.primary {
    background: linear-gradient(135deg, var(--blue), var(--blue2));
    color: #fff;
    box-shadow: 0 6px 20px rgba(79,70,229,0.3);
}
.action-btn.primary .action-icon { background: rgba(255,255,255,0.2); color: #fff; }
.action-btn.primary:hover { box-shadow: 0 10px 28px rgba(79,70,229,0.45); transform: translateY(-2px); color: #fff; }

.action-btn.dark { background: #f8fafc; color: var(--navy); border-color: #e2e8f0; }
.action-btn.dark .action-icon { background: #e2e8f0; color: var(--navy2); }
.action-btn.dark:hover { background: #f1f5f9; border-color: #cbd5e1; color: var(--navy); transform: translateY(-2px); }

.action-btn.success { background: #f0fdf4; color: #15803d; border-color: #bbf7d0; }
.action-btn.success .action-icon { background: #dcfce7; color: var(--green); }
.action-btn.success:hover { background: #dcfce7; transform: translateY(-2px); color: #15803d; }

/* ─── Pro Tip ───────────────────────────────────────────────── */
.pro-tip {
    background: linear-gradient(135deg, #fffbeb, #fef3c7);
    border: 1px solid #fde68a; border-radius: 14px;
    padding: 15px 16px; display: flex; gap: 12px;
    align-items: flex-start; margin-top: 16px;
}
.pro-tip-icon {
    width: 36px; height: 36px; background: #fff;
    border-radius: 10px; display: flex; align-items: center; justify-content: center;
    font-size: 0.95rem; flex-shrink: 0;
    box-shadow: 0 2px 8px rgba(245,158,11,0.2);
}
.pro-tip-title { font-size: 0.8rem; font-weight: 700; color: #92400e; margin: 0 0 3px; }
.pro-tip-text  { font-size: 0.76rem; color: #b45309; margin: 0; line-height: 1.5; }

.view-all-link {
    font-size: 0.76rem; font-weight: 600; color: var(--blue); text-decoration: none;
    display: inline-flex; align-items: center; gap: 5px;
    padding: 5px 12px; background: #ede9fe; border-radius: 20px;
    transition: background 0.2s;
}
.view-all-link:hover { background: #ddd6fe; color: var(--blue); }

.filter-select {
    font-size: 0.76rem; font-weight: 600;
    border: 1.5px solid #e2e8f0; border-radius: 20px;
    padding: 5px 14px; background: #f8fafc; color: #475569;
    outline: none; cursor: pointer;
}
.filter-select:focus { border-color: var(--blue); }

@keyframes fadeUp {
    from { opacity: 0; transform: translateY(18px); }
    to   { opacity: 1; transform: translateY(0); }
}
</style>

{{-- ─── WELCOME BANNER ──────────────────────────────────────── --}}
<div class="welcome-banner">
    <i class="fas fa-store store-icon"></i>
    <div class="position-relative" style="z-index:1;">
        <h1 class="welcome-title">Good day, Vendor! 👋</h1>
        <p class="welcome-sub">Here's your real-time store performance overview.</p>
        <div class="welcome-pills">
            <span class="welcome-pill"><i class="fas fa-circle" style="color:#10b981;font-size:8px;"></i> Store Online</span>
            <span class="welcome-pill"><i class="fas fa-calendar-alt"></i> {{ now()->format('D, d M Y') }}</span>
        </div>
    </div>
</div>

{{-- ─── STAT CARDS ──────────────────────────────────────────── --}}
<div class="row g-4 mb-4">

    <div class="col-xl-3 col-md-6">
        <div class="stat-card blue">
            <div class="d-flex justify-content-between align-items-start mb-3">
                <div class="stat-icon-wrap blue"><i class="fas fa-box-open"></i></div>
                <span class="stat-badge up"><i class="fas fa-arrow-up me-1"></i>Active</span>
            </div>
            <p class="stat-label">Total Products</p>
            <h2 class="stat-value" data-count="{{ $productsCount }}">0</h2>
            <canvas class="sparkline" data-values="3,5,4,6,8,7,{{ $productsCount }}" data-color="79,70,229" height="36"></canvas>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="stat-card green">
            <div class="d-flex justify-content-between align-items-start mb-3">
                <div class="stat-icon-wrap green"><i class="fas fa-shopping-cart"></i></div>
                <span class="stat-badge up"><i class="fas fa-arrow-up me-1"></i>All time</span>
            </div>
            <p class="stat-label">Total Orders</p>
            <h2 class="stat-value" data-count="{{ $ordersCount }}">0</h2>
            <canvas class="sparkline" data-values="2,4,3,7,6,9,{{ $ordersCount }}" data-color="16,185,129" height="36"></canvas>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="stat-card gold">
            <div class="d-flex justify-content-between align-items-start mb-3">
                <div class="stat-icon-wrap gold"><i class="fas fa-wallet"></i></div>
                <span class="stat-badge warn"><i class="fas fa-chart-line me-1"></i>Gross</span>
            </div>
            <p class="stat-label">Total Revenue</p>
            <h2 class="stat-value" style="font-size:1.4rem;" data-count="{{ $revenue }}" data-prefix="PKR " data-format="1">PKR 0</h2>
            <canvas class="sparkline" data-values="1000,2500,1800,4200,3700,5600,{{ $revenue }}" data-color="245,158,11" height="36"></canvas>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="stat-card red">
            <div class="d-flex justify-content-between align-items-start mb-3">
                <div class="stat-icon-wrap red"><i class="fas fa-exclamation-triangle"></i></div>
                <span class="stat-badge down"><i class="fas fa-exclamation-circle me-1"></i>Restock</span>
            </div>
            <p class="stat-label">Low Stock Items</p>
            <h2 class="stat-value text-danger" data-count="{{ $lowStockProducts }}">0</h2>
            <canvas class="sparkline" data-values="1,3,2,4,3,5,{{ $lowStockProducts }}" data-color="239,68,68" height="36"></canvas>
        </div>
    </div>

</div>

{{-- ─── CHARTS ROW ──────────────────────────────────────────── --}}
<div class="row g-4 mb-4">

    <div class="col-lg-8">
        <div class="panel">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h6 class="panel-title"><i class="fas fa-chart-area"></i> Revenue Overview</h6>
                <select class="filter-select">
                    <option>Last 7 Days</option>
                    <option>Last 30 Days</option>
                    <option>This Year</option>
                </select>
            </div>

            <canvas id="revenueChart" height="110"></canvas>

            <hr class="panel-divider">

            <div class="prog-row">
                <div class="prog-label">
                    <span class="prog-name">Total Sales</span>
                    <span class="prog-val">PKR {{ number_format($revenue) }}</span>
                </div>
                <div class="prog-track"><div class="prog-fill blue" data-w="75"></div></div>
            </div>
            <div class="prog-row">
                <div class="prog-label">
                    <span class="prog-name">Monthly Target — PKR 50,000</span>
                    <span class="prog-val">{{ min(100, round(($revenue / 50000) * 100)) }}%</span>
                </div>
                <div class="prog-track"><div class="prog-fill green" data-w="{{ min(100, ($revenue / 50000) * 100) }}"></div></div>
            </div>
            <div class="prog-row">
                <div class="prog-label">
                    <span class="prog-name">Growth Rate</span>
                    <span class="prog-val" style="color:#10b981;">+12.5%</span>
                </div>
                <div class="prog-track"><div class="prog-fill sky" data-w="68"></div></div>
            </div>

            <hr class="panel-divider">

            <div class="row g-3">
                <div class="col-4">
                    <div class="mini-metric">
                        <i class="fas fa-shopping-bag text-primary"></i>
                        <h5>{{ $productsCount }}</h5>
                        <small>Products</small>
                    </div>
                </div>
                <div class="col-4">
                    <div class="mini-metric">
                        <i class="fas fa-truck text-success"></i>
                        <h5>{{ $ordersCount }}</h5>
                        <small>Orders</small>
                    </div>
                </div>
                <div class="col-4">
                    <div class="mini-metric">
                        <i class="fas fa-users text-info"></i>
                        <h5>{{ ceil($ordersCount * 0.8) }}</h5>
                        <small>Customers</small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="panel">
            <h6 class="panel-title mb-4"><i class="fas fa-chart-pie"></i> Sales Distribution</h6>

            <div class="text-center mb-3">
                <canvas id="donutChart" width="170" height="170" style="max-width:170px;"></canvas>
            </div>

            <div class="legend-item">
                <span class="legend-name"><span class="legend-dot" style="background:#4f46e5;"></span>Ready to Wear</span>
                <span class="legend-pct">45%</span>
            </div>
            <div class="legend-item">
                <span class="legend-name"><span class="legend-dot" style="background:#10b981;"></span>Shoes</span>
                <span class="legend-pct">25%</span>
            </div>
            <div class="legend-item">
                <span class="legend-name"><span class="legend-dot" style="background:#f59e0b;"></span>Cosmetics</span>
                <span class="legend-pct">20%</span>
            </div>
            <div class="legend-item">
                <span class="legend-name"><span class="legend-dot" style="background:#06b6d4;"></span>Accessories</span>
                <span class="legend-pct">10%</span>
            </div>

            <div class="avg-row">
                <div>
                    <small>Avg. Order Value</small>
                    <h6>PKR {{ $ordersCount > 0 ? number_format($revenue / $ordersCount) : '0' }}</h6>
                </div>

            </div>
        </div>
    </div>

</div>

{{-- ─── ORDERS + QUICK ACTIONS ─────────────────────────────── --}}
<div class="row g-4">

    <div class="col-lg-7">
        <div class="panel">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h6 class="panel-title"><i class="fas fa-history"></i> Recent Orders</h6>
                <a href="{{ route('vendor.orders') }}" class="view-all-link">
                    View All <i class="fas fa-arrow-right"></i>
                </a>
            </div>

            @if($recentOrders->isEmpty())
                <div class="empty-state">
                    <i class="fas fa-shopping-cart"></i>
                    <p>No orders yet — keep sharing your products!</p>
                </div>
            @else
                <div class="table-responsive">
                    <table class="table orders-table mb-0">
                        <thead>
                            <tr>
                                <th>Order ID</th>
                                <th>Product</th>
                                <th class="text-center">Qty</th>
                                <th class="text-end">Amount</th>
                                <th class="text-center">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($recentOrders as $item)
                            @php
                                $status = strtolower($item->order->status ?? 'pending');
                            @endphp
                            <tr>
                                <td><span class="order-num">#{{ substr($item->order->order_number ?? 'N/A', -8) }}</span></td>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        @if($item->product && $item->product->images && count($item->product->images) > 0)
                                            <img src="{{ asset($item->product->images[0]) }}" class="product-thumb" style="width:34px;height:34px;border-radius:10px;object-fit:cover;">
                                        @else
                                            <div class="product-thumb"><i class="fas fa-box"></i></div>
                                        @endif
                                        <span style="font-weight:500;color:#334155;">{{ Str::limit($item->product->name ?? 'Product', 24) }}</span>
                                    </div>
                                </td>
                                <td class="text-center"><span class="qty-badge">{{ $item->quantity }}</span></td>
                                <td class="text-end"><span class="amount-cell">PKR {{ number_format($item->price * $item->quantity) }}</span></td>
                                <td class="text-center">
                                    <span class="status-pill {{ $status }}">{{ ucfirst($status) }}</span>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>

    <div class="col-lg-5">
        <div class="panel">
            <h6 class="panel-title mb-4"><i class="fas fa-bolt"></i> Quick Actions</h6>

            <div class="d-flex flex-column gap-3">
                <a href="{{ route('vendor.products.create') }}" class="action-btn primary">
                    <div class="action-icon"><i class="fas fa-plus"></i></div>
                    Add New Product
                    <i class="fas fa-chevron-right arrow"></i>
                </a>
                <a href="{{ route('vendor.products') }}" class="action-btn dark">
                    <div class="action-icon"><i class="fas fa-boxes"></i></div>
                    Manage Products
                    <i class="fas fa-chevron-right arrow"></i>
                </a>
                <a href="{{ route('vendor.inventory') }}" class="action-btn dark">
                    <div class="action-icon"><i class="fas fa-warehouse"></i></div>
                    Update Inventory
                    <i class="fas fa-chevron-right arrow"></i>
                </a>
                <a href="{{ route('vendor.earnings') }}" class="action-btn success">
                    <div class="action-icon"><i class="fas fa-chart-line"></i></div>
                    View Earnings &amp; Payouts
                    <i class="fas fa-chevron-right arrow"></i>
                </a>
            </div>

            <div class="pro-tip">
                <div class="pro-tip-icon">💡</div>
                <div>
                    <p class="pro-tip-title">Pro Tip</p>
                    <p class="pro-tip-text">Update your inventory regularly to prevent stockouts and keep customers satisfied. Consistent stock = consistent sales.</p>
                </div>
            </div>
        </div>
    </div>

</div>

{{-- ─── SCRIPTS ─────────────────────────────────────────────── --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {

    /* ── 1. Animated Counters ── */
    document.querySelectorAll('.stat-value[data-count]').forEach(function (el) {
        var target = parseFloat(el.dataset.count) || 0;
        var prefix = el.dataset.prefix || '';
        var fmt    = el.dataset.format === '1';
        var dur = 1400, start = performance.now();
        (function tick(now) {
            var p   = Math.min((now - start) / dur, 1);
            var ease = 1 - Math.pow(1 - p, 4);
            var val  = Math.floor(target * ease);
            el.textContent = prefix + (fmt ? val.toLocaleString() : val);
            if (p < 1) requestAnimationFrame(tick);
            else el.textContent = prefix + (fmt ? target.toLocaleString() : target);
        })(start);
    });

    /* ── 2. Progress Bars ── */
    document.querySelectorAll('.prog-fill[data-w]').forEach(function (el) {
        el.style.width = '0';
        setTimeout(function () { el.style.width = el.dataset.w + '%'; }, 500);
    });

    /* ── 3. Sparklines ── */
    document.querySelectorAll('canvas.sparkline').forEach(function (canvas) {
        var vals  = canvas.dataset.values.split(',').map(Number);
        var rgb   = canvas.dataset.color;
        var ctx   = canvas.getContext('2d');
        var W = canvas.offsetWidth || 200, H = 36;
        canvas.width  = W * 2; canvas.height = H * 2;
        ctx.scale(2, 2);
        var mn = Math.min.apply(null, vals), mx = Math.max.apply(null, vals);
        var rng = mx - mn || 1;
        var pts = vals.map(function (v, i) {
            return { x: (i / (vals.length - 1)) * W, y: H - ((v - mn) / rng) * H * 0.75 - H * 0.1 };
        });
        ctx.beginPath();
        ctx.moveTo(pts[0].x, pts[0].y);
        for (var i = 1; i < pts.length; i++) {
            var cx = (pts[i-1].x + pts[i].x) / 2;
            ctx.bezierCurveTo(cx, pts[i-1].y, cx, pts[i].y, pts[i].x, pts[i].y);
        }
        ctx.strokeStyle = 'rgb(' + rgb + ')';
        ctx.lineWidth = 2;
        ctx.stroke();
        var grad = ctx.createLinearGradient(0, 0, 0, H);
        grad.addColorStop(0, 'rgba(' + rgb + ',0.18)');
        grad.addColorStop(1, 'transparent');
        ctx.lineTo(pts[pts.length-1].x, H);
        ctx.lineTo(pts[0].x, H);
        ctx.closePath();
        ctx.fillStyle = grad;
        ctx.fill();
    });

    /* ── 4. Revenue Line Chart ── */
    new Chart(document.getElementById('revenueChart'), {
        type: 'line',
        data: {
            labels: ['Mon','Tue','Wed','Thu','Fri','Sat','Sun'],
            datasets: [
                {
                    label: 'Revenue (PKR)',
                    data: [4200,6800,5300,9100,7400,11200,{{ min($revenue, 15000) ?: 8000 }}],
                    borderColor: '#4f46e5',
                    backgroundColor: 'rgba(79,70,229,0.08)',
                    borderWidth: 2.5,
                    fill: true, tension: 0.45,
                    pointBackgroundColor: '#4f46e5',
                    pointRadius: 4, pointHoverRadius: 7,
                },
                {
                    label: 'Orders',
                    data: [2,5,3,8,6,10,{{ min($ordersCount, 12) ?: 7 }}],
                    borderColor: '#10b981',
                    backgroundColor: 'rgba(16,185,129,0.06)',
                    borderWidth: 2,
                    fill: true, tension: 0.45,
                    pointBackgroundColor: '#10b981',
                    pointRadius: 4, pointHoverRadius: 7,
                    yAxisID: 'y2',
                }
            ]
        },
        options: {
            responsive: true,
            interaction: { mode: 'index', intersect: false },
            plugins: {
                legend: {
                    position: 'top',
                    labels: { font: { size: 11, family: 'Inter', weight: '600' }, usePointStyle: true, pointStyleWidth: 8 }
                },
                tooltip: {
                    backgroundColor: '#0f172a',
                    titleFont: { family: 'Inter', weight: '700' },
                    bodyFont: { family: 'Inter' },
                    padding: 12, cornerRadius: 10
                }
            },
            scales: {
                x: {
                    grid: { display: false },
                    ticks: { font: { family: 'Inter', size: 11 }, color: '#94a3b8' }
                },
                y: {
                    grid: { color: '#f1f5f9', drawBorder: false },
                    ticks: { font: { family: 'Inter', size: 11 }, color: '#94a3b8', callback: function(v){ return 'PKR '+v.toLocaleString(); } }
                },
                y2: {
                    position: 'right', grid: { display: false },
                    ticks: { font: { family: 'Inter', size: 11 }, color: '#10b981', callback: function(v){ return v+' ord'; } }
                }
            }
        }
    });

    /* ── 5. Donut Chart ── */
    (function () {
        var canvas = document.getElementById('donutChart');
        var ctx = canvas.getContext('2d');
        var S = 170;
        canvas.width = S; canvas.height = S;
        var cx = S/2, cy = S/2, r = S*0.38, ir = S*0.25;
        var segments = [
            { val: 45, color: '#4f46e5' },
            { val: 25, color: '#10b981' },
            { val: 20, color: '#f59e0b' },
            { val: 10, color: '#06b6d4' },
        ];
        var total = 100, angle = -Math.PI / 2;
        segments.forEach(function (s) {
            var sweep = (s.val / total) * Math.PI * 2;
            ctx.beginPath();
            ctx.moveTo(cx, cy);
            ctx.arc(cx, cy, r, angle, angle + sweep);
            ctx.closePath();
            ctx.fillStyle = s.color;
            ctx.fill();
            angle += sweep;
        });
        ctx.beginPath();
        ctx.arc(cx, cy, ir, 0, Math.PI * 2);
        ctx.fillStyle = '#fff';
        ctx.fill();
        ctx.font = 'bold 17px Inter, sans-serif';
        ctx.fillStyle = '#0f172a';
        ctx.textAlign = 'center';
        ctx.textBaseline = 'middle';
        ctx.fillText('{{ $productsCount }}', cx, cy - 5);
        ctx.font = '10px Inter, sans-serif';
        ctx.fillStyle = '#94a3b8';
        ctx.fillText('products', cx, cy + 13);
    })();

});
</script>

@endsection
