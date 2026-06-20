<?php

// ════════════════════════════════════════════════════════════════════════════
//  FIND your earnings() function in VendorController.php
//  and REPLACE the entire function with this:
// ════════════════════════════════════════════════════════════════════════════

    public function earnings()
    {
        // ── Get vendor ──────────────────────────────────────────────────────
        // Use whichever line works in YOUR controller:
        $vendor = auth()->user()->vendor;
        // OR: $vendor = $this->getVendor();

        if (!$vendor) {
            return redirect()->route('vendor.dashboard')
                ->with('error', 'Vendor profile not found.');
        }

        // ── Commission rate — reads from settings table, fallback = 10 ────
        $cr = \App\Models\Setting::where('key', 'commission_rate')
                ->value('value') ?? 10;
        $cr = (float) $cr;

        // ── Monthly earnings (this year only) ───────────────────────────────
        $monthlyEarnings = \App\Models\OrderItem::query()
            ->whereHas('product', fn($q) => $q->where('vendor_id', $vendor->id))
            ->join('orders', 'order_items.order_id', '=', 'orders.id')
            ->selectRaw('
                SUM(order_items.quantity * order_items.price) AS total,
                MONTH(orders.created_at) AS month
            ')
            ->whereYear('orders.created_at', date('Y'))
            ->groupByRaw('MONTH(orders.created_at)')
            ->orderByRaw('MONTH(orders.created_at)')
            ->get();

        // ── Recent orders that include this vendor's products ─────────────
        $recentOrders = \App\Models\Order::query()
            ->whereHas('items.product', fn($q) => $q->where('vendor_id', $vendor->id))
            ->with([
                'items' => function ($q) use ($vendor) {
                    // Only load items belonging to this vendor
                    $q->whereHas('product', fn($p) => $p->where('vendor_id', $vendor->id));
                    // Eager-load the product so blade can access $item->product->vendor_id
                    $q->with('product');
                }
            ])
            ->latest()
            ->take(15)
            ->get();

        return view('vendor.earnings', compact(
            'vendor',
            'cr',
            'monthlyEarnings',
            'recentOrders'
        ));
    }

// ════════════════════════════════════════════════════════════════════════════
//  NOTE: If your Settings model or table is named differently,
//  replace the $cr line with:
//      $cr = 10; // or whatever your default is
// ════════════════════════════════════════════════════════════════════════════
