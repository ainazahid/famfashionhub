@extends('layouts.admin')
@section('title', 'Admin Dashboard')
@section('page-title', 'Dashboard Overview')

@section('content')

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

<style>
* { font-family: 'Inter', sans-serif; }

:root {
    --navy:  #0f172a;
    --blue:  #4f46e5;
    --blue2: #6366f1;
    --green: #10b981;
    --gold:  #f59e0b;
    --red:   #ef4444;
    --pink:  #e94560;
    --sky:   #06b6d4;
    --r:     20px;
    --sh:    0 4px 24px rgba(0,0,0,0.06);
}

/* ── Welcome Banner ── */
.admin-banner {
    background: linear-gradient(135deg, #0f172a 0%, #1e293b 45%, #1e1b4b 100%);
    border-radius: var(--r);
    padding: 26px 32px;
    position: relative;
    overflow: hidden;
    margin-bottom: 24px;
}
.admin-banner::before {
    content: '';
    position: absolute; top: -50px; right: -50px;
    width: 240px; height: 240px;
    background: radial-gradient(circle, rgba(99,102,241,.3) 0%, transparent 70%);
    border-radius: 50%;
}
.admin-banner::after {
    content: '';
    position: absolute; bottom: -60px; left: 25%;
    width: 180px; height: 180px;
    background: radial-gradient(circle, rgba(233,69,96,.12) 0%, transparent 70%);
    border-radius: 50%;
}
.admin-banner .bg-icon {
    position: absolute; right: 28px; top: 50%;
    transform: translateY(-50%);
    font-size: 80px; opacity: .06; color: #fff;
}
.banner-title {
    font-size: 1.45rem; font-weight: 800;
    color: #fff; margin: 0 0 5px; letter-spacing: -.5px;
}
.banner-sub { color: rgba(255,255,255,.5); font-size: .88rem; margin: 0 0 16px; }
.banner-pills { display: flex; gap: 10px; flex-wrap: wrap; }
.banner-pill {
    background: rgba(255,255,255,.08);
    border: 1px solid rgba(255,255,255,.1);
    border-radius: 50px; padding: 5px 13px;
    font-size: .74rem; color: rgba(255,255,255,.72);
    display: inline-flex; align-items: center; gap: 6px;
    backdrop-filter: blur(6px);
}

/* ── Stat Cards ── */
.acard {
    background: #fff; border-radius: var(--r);
    padding: 20px 22px;
    box-shadow: var(--sh); border: 1px solid rgba(0,0,0,.04);
    position: relative; overflow: hidden;
    transition: transform .28s cubic-bezier(.34,1.56,.64,1), box-shadow .28s ease;
    animation: fadeUp .5s ease both;
}
.acard:nth-child(1){animation-delay:.05s}
.acard:nth-child(2){animation-delay:.10s}
.acard:nth-child(3){animation-delay:.15s}
.acard:nth-child(4){animation-delay:.20s}
.acard::before {
    content: ''; position: absolute; top: 0; left: 0; right: 0;
    height: 3px; border-radius: var(--r) var(--r) 0 0;
}
.acard.c-blue::before  { background: var(--blue); }
.acard.c-gold::before  { background: var(--gold); }
.acard.c-sky::before   { background: #3b82f6; }
.acard.c-pink::before  { background: var(--pink); }
.acard:hover { transform: translateY(-6px); box-shadow: 0 20px 48px rgba(79,70,229,.15); }

.acard-label {
    font-size: .7rem; font-weight: 600;
    text-transform: uppercase; letter-spacing: .06em; color: #94a3b8; margin-bottom: 4px;
}
.acard-value {
    font-size: 1.85rem; font-weight: 800;
    color: var(--navy); letter-spacing: -1px; line-height: 1.1; margin-bottom: 10px;
}
.acard-icon {
    width: 46px; height: 46px; border-radius: 13px;
    display: flex; align-items: center; justify-content: center; font-size: 19px; flex-shrink: 0;
}
.acard-badge {
    font-size: 11px; font-weight: 600;
    border-radius: 20px; padding: 3px 9px;
}

/* ── Mid Cards (commission / payout / vendors) ── */
.mid-card {
    background: #fff; border-radius: var(--r);
    padding: 24px; box-shadow: var(--sh);
    border: 1px solid rgba(0,0,0,.04);
    text-align: center; position: relative; overflow: hidden;
}
.mid-card::before {
    content: ''; position: absolute; top: 0; left: 0; right: 0;
    height: 3px; border-radius: var(--r) var(--r) 0 0;
}
.mid-card.c-green::before { background: var(--green); }
.mid-card.c-gold::before  { background: var(--gold); }
.mid-card.c-blue::before  { background: var(--blue); }
.mid-icon {
    width: 52px; height: 52px; border-radius: 14px;
    display: flex; align-items: center; justify-content: center;
    font-size: 22px; margin: 0 auto 12px;
}
.mid-label {
    font-size: .7rem; font-weight: 600;
    text-transform: uppercase; letter-spacing: .06em; color: #94a3b8; margin-bottom: 6px;
}
.mid-value { font-size: 1.6rem; font-weight: 800; letter-spacing: -.5px; margin-bottom: 4px; }
.mid-sub { font-size: 11px; color: #94a3b8; }
.mid-btn {
    display: inline-block; margin-top: 12px;
    padding: 6px 16px; border-radius: 20px;
    font-size: 12px; font-weight: 700; text-decoration: none;
    transition: opacity .2s;
}
.mid-btn:hover { opacity: .85; }

/* ── Panel wrapper ── */
.panel {
    background: #fff; border-radius: var(--r);
    padding: 26px; box-shadow: var(--sh);
    border: 1px solid rgba(0,0,0,.04); height: 100%;
}
.panel-head {
    display: flex; justify-content: space-between; align-items: center; margin-bottom: 18px;
}
.panel-title {
    font-size: .88rem; font-weight: 700; color: var(--navy);
    margin: 0; display: flex; align-items: center; gap: 8px;
}
.panel-title i { color: var(--blue); }
.view-link {
    font-size: 11px; font-weight: 600; color: var(--blue); text-decoration: none;
    padding: 4px 12px; background: #ede9fe; border-radius: 20px;
    transition: background .2s;
}
.view-link:hover { background: #ddd6fe; color: var(--blue); }

/* ── Quick Actions ── */
.qa-bar {
    background: #fff; border-radius: var(--r);
    padding: 20px 24px; box-shadow: var(--sh);
    border: 1px solid rgba(0,0,0,.04);
}
.qa-btn {
    display: inline-flex; align-items: center; gap: 7px;
    padding: 9px 16px; border-radius: 12px;
    font-size: 13px; font-weight: 600; text-decoration: none;
    transition: transform .2s, box-shadow .2s;
}
.qa-btn:hover { transform: translateY(-2px); }
.qa-btn.payout { box-shadow: 0 4px 14px rgba(245,158,11,.35); }

/* ── Orders Table ── */
.otable { width: 100%; border-collapse: collapse; }
.otable thead th {
    padding: 10px 12px; font-size: 10px; font-weight: 700;
    text-transform: uppercase; letter-spacing: .06em;
    color: #94a3b8; background: #f8fafc; border: 0;
}
.otable thead th:first-child { border-radius: 10px 0 0 10px; }
.otable thead th:last-child  { border-radius: 0 10px 10px 0; }
.otable tbody td {
    padding: 12px; border-bottom: 1px solid #f8fafc;
    vertical-align: middle; font-size: .84rem; border: 0;
    border-bottom: 1px solid #f8fafc;
}
.otable tbody tr:last-child td { border-bottom: 0; }
.otable tbody tr:hover td { background: #fafafa; }
.order-id { font-weight: 700; color: var(--pink); font-size: 12px; }
.spill {
    padding: 4px 10px; border-radius: 20px;
    font-size: 11px; font-weight: 700; display: inline-block;
}
.spill.delivered, .spill.completed { background:#dcfce7;color:#15803d;box-shadow:0 0 0 1px rgba(21,128,61,.15); }
.spill.processing { background:#ede9fe;color:#6d28d9;box-shadow:0 0 0 1px rgba(109,40,217,.15); }
.spill.shipped    { background:#cffafe;color:#0e7490;box-shadow:0 0 0 1px rgba(14,116,144,.15); }
.spill.cancelled  { background:#fee2e2;color:#dc2626;box-shadow:0 0 0 1px rgba(220,38,38,.15); }
.spill.pending    { background:#fef9c3;color:#92400e;box-shadow:0 0 0 1px rgba(146,64,14,.15); }
.spill.paid       { background:#dcfce7;color:#15803d; }
.spill.unpaid     { background:#f1f5f9;color:#64748b; }

/* ── User list ── */
.user-row {
    display: flex; align-items: center; gap: 12px;
    padding: 13px 0; border-bottom: 1px solid #f8fafc;
}
.user-row:last-child { border-bottom: 0; }
.user-avatar {
    width: 40px; height: 40px; border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
    color: #fff; font-weight: 700; font-size: 14px; flex-shrink: 0;
}
.user-name  { font-weight: 600; font-size: 13px; color: var(--navy); margin-bottom: 2px; }
.user-email { font-size: 11px; color: #94a3b8; }
.role-pill {
    margin-left: auto; border-radius: 20px;
    padding: 3px 10px; font-size: 11px; font-weight: 700; flex-shrink: 0;
}
.role-pill.admin    { background:#fee2e2;color:#dc2626; }
.role-pill.vendor   { background:#fef3c7;color:#92400e; }
.role-pill.customer { background:#ede9fe;color:#4f46e5; }

/* ── Platform Health ── */
.health-box {
    background: linear-gradient(135deg,#f0fdf4,#dcfce7);
    border: 1px solid #bbf7d0; border-radius: 14px;
    padding: 14px 16px; margin-top: 16px;
}
.health-title { font-size: 11px; font-weight: 700; color: #15803d; margin-bottom: 10px; }
.health-row { margin-bottom: 8px; }
.health-row:last-child { margin-bottom: 0; }
.health-label-row { display:flex; justify-content:space-between; margin-bottom: 4px; }
.health-label-row span:first-child { font-size: 11px; color: #475569; font-weight: 500; }
.health-label-row span:last-child  { font-size: 11px; font-weight: 700; color: #15803d; }
.health-track { height: 5px; background: rgba(0,0,0,.06); border-radius: 99px; overflow: hidden; }
.health-fill  { height: 100%; background: linear-gradient(90deg,#10b981,#34d399); border-radius: 99px; transition: width 1.2s ease; }

/* ── Legend ── */
.leg-row { display:flex; justify-content:space-between; align-items:center; padding:8px 0; border-bottom:1px solid #f1f5f9; font-size:.82rem; }
.leg-row:last-child { border-bottom:0; }
.leg-dot { width:9px;height:9px;border-radius:50%;display:inline-block;margin-right:8px;flex-shrink:0; }

/* ── Mini metric ── */
.mini-box {
    background: #f8fafc; border-radius: 12px;
    padding: 13px; text-align: center; border: 1px solid #f1f5f9;
}
.mini-box h5 { font-size: 1.1rem; font-weight: 800; margin: 4px 0 2px; }
.mini-box small { font-size: 10px; color: #94a3b8; font-weight: 500; }

/* ── Progress bars ── */
.prog-row { margin-bottom: 16px; }
.prog-row:last-child { margin-bottom: 0; }
.prog-labels { display:flex; justify-content:space-between; margin-bottom:6px; }
.prog-labels .pn { font-size:.8rem; font-weight:500; color:#64748b; }
.prog-labels .pv { font-size:.8rem; font-weight:700; color:var(--navy); }
.prog-track { height:8px; background:#f1f5f9; border-radius:99px; overflow:hidden; }
.prog-fill  { height:100%; border-radius:99px; transition:width 1.4s cubic-bezier(.34,1.1,.64,1); width:0; }
.prog-fill.blue  { background:linear-gradient(90deg,var(--blue),var(--blue2)); }
.prog-fill.green { background:linear-gradient(90deg,var(--green),#34d399); }
.prog-fill.sky   { background:linear-gradient(90deg,var(--sky),#38bdf8); }

/* ── Misc ── */
.filter-select {
    font-size:11px; font-weight:600;
    border:1.5px solid #e2e8f0; border-radius:20px;
    padding:4px 12px; background:#f8fafc; color:#475569; outline:none;
}
@keyframes fadeUp {
    from { opacity:0; transform:translateY(18px); }
    to   { opacity:1; transform:translateY(0); }
}
</style>

{{-- ─── WELCOME BANNER ──────────────────────────────────────── --}}
<div class="admin-banner">
    <span class="bg-icon">🛡️</span>
    <div class="position-relative" style="z-index:1;">
        <h1 class="banner-title">Admin Control Centre 🛡️</h1>
        <p class="banner-sub">Full platform overview — users, vendors, orders, revenue &amp; payouts.</p>
        <div class="banner-pills">
            <span class="banner-pill"><span style="color:#10b981;font-size:8px;">●</span> Platform Live</span>
            <span class="banner-pill">📅 {{ now()->format('D, d M Y') }}</span>
            <span class="banner-pill">🏪 {{ $totalVendors }} Active Vendors</span>
            <span class="banner-pill">💸 Commission: {{ config('app.vendor_commission', 10) }}%</span>
        </div>
    </div>
</div>

{{-- ─── MAIN STAT CARDS ─────────────────────────────────────── --}}
<div class="row g-4 mb-4">

    <div class="col-xl-3 col-md-6">
        <div class="acard c-blue">
            <div class="d-flex justify-content-between align-items-start mb-3">
                <div class="acard-icon" style="background:#ede9fe;">👥</div>
                <span class="acard-badge" style="background:#dcfce7;color:#16a34a;">↑ {{ $userGrowth }}% this month</span>
            </div>
            <p class="acard-label">Total Users</p>
            <h2 class="acard-value" data-count="{{ $totalUsers }}">0</h2>
            <canvas class="sparkline" data-values="800,900,950,1050,1100,1200,{{ $totalUsers }}" data-color="99,102,241" height="36"></canvas>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="acard c-gold">
            <div class="d-flex justify-content-between align-items-start mb-3">
                <div class="acard-icon" style="background:#fef3c7;">📦</div>
                <span class="acard-badge" style="background:#fef3c7;color:#92400e;">{{ $newProducts }} new this week</span>
            </div>
            <p class="acard-label">Total Products</p>
            <h2 class="acard-value" data-count="{{ $totalProducts }}">0</h2>
            <canvas class="sparkline" data-values="200,220,240,260,290,320,{{ $totalProducts }}" data-color="245,158,11" height="36"></canvas>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="acard c-sky">
            <div class="d-flex justify-content-between align-items-start mb-3">
                <div class="acard-icon" style="background:#dbeafe;">🛒</div>
                <span class="acard-badge" style="background:#dcfce7;color:#16a34a;">↑ {{ $orderGrowth }}% this month</span>
            </div>
            <p class="acard-label">Total Orders</p>
            <h2 class="acard-value" data-count="{{ $totalOrders }}">0</h2>
            <canvas class="sparkline" data-values="400,500,560,650,720,820,{{ $totalOrders }}" data-color="59,130,246" height="36"></canvas>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="acard c-pink">
            <div class="d-flex justify-content-between align-items-start mb-3">
                <div class="acard-icon" style="background:#fee2e2;">💰</div>
                <span class="acard-badge" style="background:#dcfce7;color:#16a34a;">↑ {{ $revenueGrowth }}% growth</span>
            </div>
            <p class="acard-label">Total Revenue</p>
            <h2 class="acard-value" style="font-size:1.35rem;" data-count="{{ $totalRevenue }}" data-prefix="PKR " data-format="1">PKR 0</h2>
            <canvas class="sparkline" data-values="800000,1000000,1100000,1300000,1500000,1700000,{{ $totalRevenue }}" data-color="233,69,96" height="36"></canvas>
        </div>
    </div>

</div>

{{-- ─── COMMISSION / PAYOUT / VENDORS ──────────────────────── --}}
<div class="row g-4 mb-4">

    <div class="col-md-4">
        <div class="mid-card c-green">
            <div class="mid-icon" style="background:#d1fae5;">💸</div>
            <p class="mid-label">Admin Commission Earned</p>
            <h3 class="mid-value" style="color:#10b981;" data-count="{{ $totalCommission ?? 0 }}" data-prefix="PKR " data-format="1">PKR 0</h3>
            <p class="mid-sub">{{ config('app.vendor_commission', 10) }}% of all paid orders</p>
        </div>
    </div>

    <div class="col-md-4">
        <div class="mid-card c-gold">
            <div class="mid-icon" style="background:#fef3c7;">⏳</div>
            <p class="mid-label">Pending Vendor Payouts</p>
            <h3 class="mid-value" style="color:#d97706;" data-count="{{ $pendingPayouts ?? 0 }}" data-prefix="PKR " data-format="1">PKR 0</h3>
            <p class="mid-sub">Awaiting disbursement</p>
            <a href="{{ route('admin.payouts') }}" class="mid-btn" style="background:#fef3c7;color:#92400e;">Manage Payouts</a>
        </div>
    </div>

    <div class="col-md-4">
        <div class="mid-card c-blue">
            <div class="mid-icon" style="background:#ede9fe;">🏪</div>
            <p class="mid-label">Active Vendors</p>
            <h3 class="mid-value" style="color:#4f46e5;" data-count="{{ $totalVendors }}">0</h3>
            <p class="mid-sub">Registered vendors</p>
            <a href="{{ route('admin.vendors') }}" class="mid-btn" style="background:#ede9fe;color:#4f46e5;">Manage Vendors</a>
        </div>
    </div>

</div>

{{-- ─── CHARTS ROW ──────────────────────────────────────────── --}}
<div class="row g-4 mb-4">

    {{-- Revenue + Orders Chart --}}
    <div class="col-lg-8">
        <div class="panel">
            <div class="panel-head">
                <h6 class="panel-title"><i class="fas fa-chart-area"></i> Revenue &amp; Orders Overview</h6>
                <div class="d-flex align-items-center gap-3">
                    <span style="font-size:11px;color:#4f46e5;font-weight:600;">── Revenue</span>
                    <span style="font-size:11px;color:#10b981;font-weight:600;">▐ Orders</span>
                    <select class="filter-select">
                        <option>Last 7 Days</option>
                        <option>Last 30 Days</option>
                        <option>This Year</option>
                    </select>
                </div>
            </div>
            <canvas id="revenueChart" height="110"></canvas>
            <hr style="border:0;border-top:1px solid #f1f5f9;margin:18px 0;">
            <div class="row g-3">
                <div class="col-3">
                    <div class="mini-box">
                        <div style="font-size:1.2rem;">👥</div>
                        <h5 style="color:#4f46e5;">{{ $totalUsers }}</h5>
                        <small>Users</small>
                    </div>
                </div>
                <div class="col-3">
                    <div class="mini-box">
                        <div style="font-size:1.2rem;">📦</div>
                        <h5 style="color:#f59e0b;">{{ $totalProducts }}</h5>
                        <small>Products</small>
                    </div>
                </div>
                <div class="col-3">
                    <div class="mini-box">
                        <div style="font-size:1.2rem;">🛒</div>
                        <h5 style="color:#3b82f6;">{{ $totalOrders }}</h5>
                        <small>Orders</small>
                    </div>
                </div>
                <div class="col-3">
                    <div class="mini-box">
                        <div style="font-size:1.2rem;">🏪</div>
                        <h5 style="color:#10b981;">{{ $totalVendors }}</h5>
                        <small>Vendors</small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Revenue Split Donut --}}
    <div class="col-lg-4">
        <div class="panel">
            <h6 class="panel-title mb-4"><i class="fas fa-chart-pie"></i> Revenue Split</h6>
            <div class="text-center mb-3">
                <canvas id="donutChart" width="160" height="160" style="max-width:160px;"></canvas>
            </div>
            <div class="leg-row">
                <span style="display:flex;align-items:center;color:#475569;font-weight:500;font-size:.83rem;">
                    <span class="leg-dot" style="background:#4f46e5;"></span>Ready to Wear
                </span>
                <span style="font-weight:700;">45%</span>
            </div>
            <div class="leg-row">
                <span style="display:flex;align-items:center;color:#475569;font-weight:500;font-size:.83rem;">
                    <span class="leg-dot" style="background:#10b981;"></span>Shoes
                </span>
                <span style="font-weight:700;">25%</span>
            </div>
            <div class="leg-row">
                <span style="display:flex;align-items:center;color:#475569;font-weight:500;font-size:.83rem;">
                    <span class="leg-dot" style="background:#f59e0b;"></span>Cosmetics
                </span>
                <span style="font-weight:700;">20%</span>
            </div>
            <div class="leg-row">
                <span style="display:flex;align-items:center;color:#475569;font-weight:500;font-size:.83rem;">
                    <span class="leg-dot" style="background:#06b6d4;"></span>Accessories
                </span>
                <span style="font-weight:700;">10%</span>
            </div>
            <div style="background:linear-gradient(135deg,#f8fafc,#f1f5f9);border:1px solid #e2e8f0;border-radius:12px;padding:12px 16px;margin-top:14px;display:flex;justify-content:space-between;align-items:center;">
                <div>
                    <small style="color:#94a3b8;font-size:10px;font-weight:500;display:block;">Commission Rate</small>
                    <strong style="color:#4f46e5;font-size:1rem;">{{ config('app.vendor_commission', 10) }}%</strong>
                </div>
                <div class="text-end">
                    <small style="color:#94a3b8;font-size:10px;font-weight:500;display:block;">Earned</small>
                    <strong style="color:#0f172a;font-size:1rem;">PKR {{ number_format($totalCommission ?? 0) }}</strong>
                </div>
            </div>
        </div>
    </div>

</div>

{{-- ─── QUICK ACTIONS ───────────────────────────────────────── --}}
<div class="qa-bar mb-4">
    <h6 class="panel-title mb-3"><i class="fas fa-bolt text-primary"></i> Quick Actions</h6>
    <div class="d-flex gap-2 flex-wrap">
        <a href="{{ route('admin.products') }}"   class="qa-btn" style="background:#ede9fe;color:#4f46e5;">📦 Products</a>
        <a href="{{ route('admin.vendors') }}"    class="qa-btn" style="background:#d1fae5;color:#065f46;">🏪 Vendors</a>
        <a href="{{ route('admin.orders') }}"     class="qa-btn" style="background:#dbeafe;color:#1e40af;">🛒 Orders</a>
        <a href="{{ route('admin.categories') }}" class="qa-btn" style="background:#cffafe;color:#0e7490;">🏷️ Categories</a>
        <a href="{{ route('admin.payouts') }}"    class="qa-btn payout" style="background:#f59e0b;color:#fff;">💰 Payouts</a>
        <a href="{{ route('admin.reports') }}"    class="qa-btn" style="background:#ede9fe;color:#4f46e5;">📊 Reports</a>
        <a href="{{ url('/') }}" target="_blank"  class="qa-btn" style="background:#f1f5f9;color:#475569;">🌐 View Site</a>
    </div>
</div>

{{-- ─── ORDERS + USERS ──────────────────────────────────────── --}}
<div class="row g-4">

    {{-- Recent Orders --}}
    <div class="col-lg-7">
        <div class="panel">
            <div class="panel-head">
                <h6 class="panel-title"><i class="fas fa-clipboard-list"></i> Recent Orders</h6>
                <a href="{{ route('admin.orders') }}" class="view-link">View All →</a>
            </div>
            <div class="table-responsive">
                <table class="otable">
                    <thead>
                        <tr>
                            <th>Order #</th>
                            <th>Customer</th>
                            <th class="text-end">Amount</th>
                            <th class="text-end">Commission</th>
                            <th>Status</th>
                            <th>Payout</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentOrders as $order)
                        @php
                            $st = strtolower($order->status ?? 'pending');
                            $py = strtolower($order->payout_status ?? 'pending');
                        @endphp
                        <tr>
                            <td><span class="order-id">{{ $order->order_number }}</span></td>
                            <td style="font-weight:500;color:#334155;">{{ $order->user->name ?? $order->customer_name ?? 'Guest' }}</td>
                            <td class="text-end" style="font-weight:700;">PKR {{ number_format($order->total_amount) }}</td>
                            <td class="text-end" style="font-weight:700;color:#10b981;">PKR {{ number_format($order->commission_amount ?? 0) }}</td>
                            <td><span class="spill {{ $st }}">{{ ucfirst($st) }}</span></td>
                            <td><span class="spill {{ $py === 'paid' ? 'paid' : 'unpaid' }}">{{ ucfirst($py) }}</span></td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" style="text-align:center;padding:40px;color:#94a3b8;font-size:.88rem;">
                                No orders yet
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Recent Users --}}
    <div class="col-lg-5">
        <div class="panel">
            <div class="panel-head">
                <h6 class="panel-title"><i class="fas fa-users"></i> New Users</h6>
                <a href="{{ route('admin.users') }}" class="view-link">View All →</a>
            </div>

            @php
                $avatarGrads = [
                    'linear-gradient(135deg,#4f46e5,#818cf8)',
                    'linear-gradient(135deg,#e94560,#c62a47)',
                    'linear-gradient(135deg,#10b981,#34d399)',
                    'linear-gradient(135deg,#f59e0b,#fbbf24)',
                    'linear-gradient(135deg,#06b6d4,#38bdf8)',
                ];
            @endphp

            @forelse($recentUsers as $i => $user)
            <div class="user-row">
                <div class="user-avatar" style="background:{{ $avatarGrads[$i % count($avatarGrads)] }};">
                    {{ strtoupper(substr($user->name, 0, 2)) }}
                </div>
                <div style="flex:1;min-width:0;">
                    <div class="user-name">{{ $user->name }}</div>
                    <div class="user-email">{{ $user->email }}</div>
                </div>
                <span class="role-pill {{ $user->role }}">{{ ucfirst($user->role) }}</span>
            </div>
            @empty
            <p style="color:#94a3b8;font-size:.88rem;padding:12px 0;">No users yet.</p>
            @endforelse

            {{-- Platform Health --}}
            <div class="health-box">
                <div class="health-title">🟢 Platform Health</div>
                <div class="health-row">
                    <div class="health-label-row"><span>Uptime</span><span>99%</span></div>
                    <div class="health-track"><div class="health-fill" style="width:99%;"></div></div>
                </div>
                <div class="health-row">
                    <div class="health-label-row"><span>Orders Fulfilled</span><span>{{ $totalOrders > 0 ? round((($totalOrders - ($lowStockCount ?? 0)) / $totalOrders) * 100) : 98 }}%</span></div>
                    <div class="health-track"><div class="health-fill" style="width:{{ $totalOrders > 0 ? round((($totalOrders - ($lowStockCount ?? 0)) / $totalOrders) * 100) : 98 }}%;"></div></div>
                </div>
                <div class="health-row">
                    <div class="health-label-row"><span>Vendor Satisfaction</span><span>92%</span></div>
                    <div class="health-track"><div class="health-fill" style="width:92%;"></div></div>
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
    document.querySelectorAll('[data-count]').forEach(function (el) {
        var target = parseFloat(el.dataset.count) || 0;
        var prefix = el.dataset.prefix || '';
        var fmt    = el.dataset.format === '1';
        var dur = 1400, start = performance.now();
        (function tick(now) {
            var p    = Math.min((now - start) / dur, 1);
            var ease = 1 - Math.pow(1 - p, 4);
            var val  = Math.floor(target * ease);
            el.textContent = prefix + (fmt ? val.toLocaleString() : val);
            if (p < 1) requestAnimationFrame(tick);
            else el.textContent = prefix + (fmt ? target.toLocaleString() : target);
        })(start);
    });

    /* ── 2. Sparklines ── */
    document.querySelectorAll('canvas.sparkline').forEach(function (canvas) {
        var vals = canvas.dataset.values.split(',').map(Number);
        var rgb  = canvas.dataset.color;
        var ctx  = canvas.getContext('2d');
        var W = canvas.offsetWidth || 200, H = 36;
        canvas.width = W * 2; canvas.height = H * 2;
        ctx.scale(2, 2);
        var mn = Math.min.apply(null, vals), mx = Math.max.apply(null, vals), rng = mx - mn || 1;
        var pts = vals.map(function (v, i) {
            return { x: (i / (vals.length - 1)) * W, y: H - ((v - mn) / rng) * H * 0.75 - H * 0.1 };
        });
        ctx.beginPath(); ctx.moveTo(pts[0].x, pts[0].y);
        for (var i = 1; i < pts.length; i++) {
            var cx = (pts[i-1].x + pts[i].x) / 2;
            ctx.bezierCurveTo(cx, pts[i-1].y, cx, pts[i].y, pts[i].x, pts[i].y);
        }
        ctx.strokeStyle = 'rgb(' + rgb + ')'; ctx.lineWidth = 2; ctx.stroke();
        var grad = ctx.createLinearGradient(0, 0, 0, H);
        grad.addColorStop(0, 'rgba(' + rgb + ',0.18)');
        grad.addColorStop(1, 'transparent');
        ctx.lineTo(pts[pts.length-1].x, H); ctx.lineTo(pts[0].x, H);
        ctx.closePath(); ctx.fillStyle = grad; ctx.fill();
    });

    /* ── 3. Revenue + Orders Chart ── */
    new Chart(document.getElementById('revenueChart'), {
        type: 'bar',
        data: {
            labels: ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'],
            datasets: [
                {
                    type: 'line',
                    label: 'Revenue (PKR)',
                    data: [28000, 45000, 38000, 72000, 61000, 94000, {{ min($totalRevenue, 120000) ?: 90000 }}],
                    borderColor: '#4f46e5',
                    backgroundColor: 'rgba(79,70,229,0.08)',
                    borderWidth: 2.5, fill: true, tension: 0.45,
                    pointBackgroundColor: '#4f46e5',
                    pointRadius: 4, pointHoverRadius: 7,
                    yAxisID: 'y',
                },
                {
                    type: 'bar',
                    label: 'Orders',
                    data: [18, 32, 24, 51, 43, 68, {{ min($totalOrders, 90) ?: 70 }}],
                    backgroundColor: 'rgba(16,185,129,0.25)',
                    borderColor: 'rgba(16,185,129,0.6)',
                    borderWidth: 1.5,
                    borderRadius: 6,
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
                    bodyFont:  { family: 'Inter' },
                    padding: 12, cornerRadius: 10
                }
            },
            scales: {
                x: { grid: { display: false }, ticks: { font: { family: 'Inter', size: 11 }, color: '#94a3b8' } },
                y: {
                    grid: { color: '#f1f5f9', drawBorder: false },
                    ticks: { font: { family: 'Inter', size: 11 }, color: '#94a3b8',
                             callback: function(v){ return 'PKR ' + v.toLocaleString(); } }
                },
                y2: {
                    position: 'right', grid: { display: false },
                    ticks: { font: { family: 'Inter', size: 11 }, color: '#10b981',
                             callback: function(v){ return v + ' orders'; } }
                }
            }
        }
    });

    /* ── 4. Donut Chart ── */
    (function () {
        var canvas = document.getElementById('donutChart');
        var ctx = canvas.getContext('2d');
        var S = 160; canvas.width = S; canvas.height = S;
        var cx = S/2, cy = S/2, r = S*0.38, ir = S*0.25;
        var segs = [
            { val:45, color:'#4f46e5' },
            { val:25, color:'#10b981' },
            { val:20, color:'#f59e0b' },
            { val:10, color:'#06b6d4' },
        ];
        var angle = -Math.PI / 2;
        segs.forEach(function (s) {
            var sweep = (s.val / 100) * Math.PI * 2;
            ctx.beginPath(); ctx.moveTo(cx, cy);
            ctx.arc(cx, cy, r, angle, angle + sweep); ctx.closePath();
            ctx.fillStyle = s.color; ctx.fill();
            angle += sweep;
        });
        ctx.beginPath(); ctx.arc(cx, cy, ir, 0, Math.PI * 2);
        ctx.fillStyle = '#fff'; ctx.fill();
        ctx.font = 'bold 13px Inter,sans-serif';
        ctx.fillStyle = '#0f172a'; ctx.textAlign = 'center'; ctx.textBaseline = 'middle';
        ctx.fillText('Split', cx, cy - 4);
        ctx.font = '9px Inter,sans-serif'; ctx.fillStyle = '#94a3b8';
        ctx.fillText('by category', cx, cy + 11);
    })();

});
</script>

@endsection
