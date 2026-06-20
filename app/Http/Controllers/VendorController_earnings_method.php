<?php
// ═══════════════════════════════════════════════════════════════════════════
// ADD/REPLACE the earnings() method in your VendorController.php
// ═══════════════════════════════════════════════════════════════════════════

// FIND THIS in VendorController.php:
//    public function earnings() { ... }
//
// REPLACE IT WITH:

    public function earnings()
    {
        $vendor = $this->getVendor();

        // Monthly gross earnings
        $monthlyEarnings = \App\Models\OrderItem::whereHas('product', function ($q) use ($vendor) {
            $q->where('vendor_id', $vendor->id);
        })
        ->selectRaw('SUM(quantity * price) as total, MONTH(created_at) as month')
        ->groupBy('month')
        ->orderBy('month')
        ->get();

        // Recent orders that contain this vendor's products
        $recentOrders = \App\Models\Order::with(['items' => function($q) use ($vendor) {
            $q->whereHas('product', fn($p) => $p->where('vendor_id', $vendor->id));
            $q->with('product');
        }])
        ->whereHas('items.product', fn($q) => $q->where('vendor_id', $vendor->id))
        ->latest()
        ->take(10)
        ->get();

        return view('vendor.earnings', compact('monthlyEarnings', 'recentOrders', 'vendor'));
    }
