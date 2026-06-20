<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Models\User;
use App\Models\Product;
use App\Models\Order;
use App\Models\Vendor;
use App\Models\Category;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    // ── DASHBOARD ──────────────────────────────────────────────────────────────
    public function dashboard()
    {
        $totalUsers      = User::count();
        $totalProducts   = Product::count();
        $totalOrders     = Order::count();
        $totalRevenue    = Order::where('payment_status', 'paid')->sum('total_amount');
        $totalVendors    = Vendor::count();
        $totalCommission = Order::where('payment_status', 'paid')->sum('commission_amount') ?: 0;
        $pendingPayouts  = Order::where('payout_status', 'pending')->where('payment_status', 'paid')->sum('vendor_payout') ?: 0;
        $recentOrders    = Order::with('user')->latest()->take(5)->get();
        $recentUsers     = User::latest()->take(5)->get();
        $userGrowth      = 12.4;
        $orderGrowth     = 18.2;
        $revenueGrowth   = 22;
        $newProducts     = Product::whereDate('created_at', '>=', now()->subDays(7))->count();

        return view('admin.index', compact(
            'totalUsers','totalProducts','totalOrders','totalRevenue',
            'totalVendors','recentOrders','recentUsers',
            'userGrowth','orderGrowth','revenueGrowth','newProducts',
            'totalCommission','pendingPayouts'
        ));
    }

    // ── USERS ───────────────────────────────────────────────────────────────────
    public function users()               { return view('admin.users.index',   ['users' => User::latest()->paginate(20)]); }
    public function userEdit($id)         { return view('admin.users.edit',    ['user'  => User::findOrFail($id)]); }
    public function userUpdate(Request $r, $id) { User::findOrFail($id)->update($r->only(['name','email','role'])); return redirect()->route('admin.users')->with('success','User updated!'); }
    public function userDelete($id)       { User::findOrFail($id)->delete(); return redirect()->route('admin.users')->with('success','User deleted!'); }

    // ── VENDORS ─────────────────────────────────────────────────────────────────
    public function vendors()             { return view('admin.vendors.index',  ['vendors' => Vendor::with('user')->latest()->paginate(20)]); }
    public function vendorApprove($id)    { Vendor::findOrFail($id)->update(['status'=>'approved']); return redirect()->back()->with('success','Vendor approved!'); }
    public function vendorReject($id)     { Vendor::findOrFail($id)->update(['status'=>'rejected']); return redirect()->back()->with('success','Vendor rejected!'); }

    // ── CATEGORIES ──────────────────────────────────────────────────────────────
    public function categories()          { return view('admin.categories.index', ['categories' => Category::latest()->get()]); }
    public function categoryStore(Request $r)
    {
        $r->validate(['name'=>'required|string|max:255']);
        Category::create(['name'=>$r->name, 'slug'=>Str::slug($r->name), 'is_active'=>1]);
        return redirect()->route('admin.categories')->with('success','Category created!');
    }
    public function categoryUpdate(Request $r, $id)
    {
        $c = Category::findOrFail($id);
        $c->update(['name'=>$r->name, 'slug'=>Str::slug($r->name), 'is_active'=>$r->is_active ?? $c->is_active]);
        return redirect()->route('admin.categories')->with('success','Category updated!');
    }
    public function categoryDelete($id)   { Category::findOrFail($id)->delete(); return redirect()->route('admin.categories')->with('success','Deleted!'); }

    // ── ORDERS ──────────────────────────────────────────────────────────────────
    public function orders()              { return view('admin.orders.index', ['orders' => Order::with('user')->latest()->paginate(20)]); }
    public function orderUpdateStatus(Request $r, $id)
    {
        $data = ['status' => $r->status, 'updated_at' => now()];
        if ($r->status === 'delivered') {
            $data['delivered_at'] = now();
        }
        DB::table('orders')->where('id', $id)->update($data);
        return redirect()->back()->with('success', 'Order status updated!');
    }

    // ── PAYOUTS ─────────────────────────────────────────────────────────────────
    public function payouts()
    {
        $commissionRate  = (float) config('app.vendor_commission', 10);
        $totalCommission = Order::where('payment_status','paid')->sum('commission_amount') ?: 0;
        $totalPending    = Order::where('payment_status','paid')->where('payout_status','pending')->sum('vendor_payout') ?: 0;
        $totalPaid       = Order::where('payout_status','paid')->sum('vendor_payout') ?: 0;

        $vendorPayouts = DB::table('vendors')
            ->join('users','vendors.user_id','=','users.id')
            ->leftJoin('products','products.vendor_id','=','vendors.id')
            ->leftJoin('order_items','order_items.product_id','=','products.id')
            ->leftJoin('orders', function($j) {
                $j->on('orders.id','=','order_items.order_id')
                  ->where('orders.payment_status','=','paid');
            })
            ->select(
                'vendors.id as vendor_id',
                'vendors.business_name',
                'users.email as vendor_email',
                DB::raw('COALESCE(SUM(order_items.quantity * order_items.price),0) as gross_sales'),
                DB::raw('COALESCE(SUM(CASE WHEN orders.payout_status="pending" THEN order_items.quantity * order_items.price ELSE 0 END),0) as pending_amount'),
                DB::raw('COALESCE(SUM(CASE WHEN orders.payout_status="paid"    THEN order_items.quantity * order_items.price ELSE 0 END),0) as paid_amount'),
                DB::raw('COUNT(DISTINCT orders.id) as order_count')
            )
            ->groupBy('vendors.id','vendors.business_name','users.email')
            ->get();

        $pendingOrders = Order::where('payment_status','paid')
                               ->where('payout_status','pending')
                               ->latest()->paginate(15);

        return view('admin.payouts.index', compact(
            'vendorPayouts','pendingOrders','commissionRate',
            'totalCommission','totalPending','totalPaid'
        ));
    }

    public function releasePayout(Request $r, $orderId)
    {
        DB::table('orders')->where('id', $orderId)->update([
            'payout_status'      => 'paid',
            'payout_released_at' => now(),
            'updated_at'         => now(),
        ]);
        return redirect()->back()->with('success', '✅ Payout released for order #'.$orderId);
    }

    public function releaseAllPayouts(Request $r)
    {
        $vendorId = $r->vendor_id;
        $orderIds = DB::table('order_items')
            ->join('products','products.id','=','order_items.product_id')
            ->where('products.vendor_id', $vendorId)
            ->pluck('order_items.order_id')
            ->unique();

        DB::table('orders')
            ->whereIn('id', $orderIds)
            ->where('payment_status', 'paid')
            ->where('payout_status', 'pending')
            ->update(['payout_status'=>'paid', 'payout_released_at'=>now(), 'updated_at'=>now()]);

        return redirect()->back()->with('success', '✅ All pending payouts released!');
    }

    // ── PAYMENTS RECEIVED ────────────────────────────────────────────────────────
    public function payments(Request $r)
    {
        $commissionRate = (float) config('app.vendor_commission', 10);

        $query = Order::with('user');

        if ($r->filled('status')) {
            $query->where('payment_status', $r->status);
        }
        if ($r->filled('method')) {
            $query->where('payment_method', $r->method);
        }

        $payments = $query->latest()->paginate(20);

        $totalPaid       = Order::where('payment_status','paid')->sum('total_amount');
        $totalCommission = Order::where('payment_status','paid')->sum('commission_amount') ?: 0;
        $pendingCount    = Order::where('payment_status','pending')->count();
        $totalOrders     = Order::count();

        $methodBreakdown = Order::where('payment_status','paid')
            ->selectRaw('payment_method, COUNT(*) as count, SUM(total_amount) as total')
            ->groupBy('payment_method')
            ->get();

        $thisMonth = [
            'revenue'    => Order::where('payment_status','paid')->whereMonth('created_at',now()->month)->sum('total_amount'),
            'commission' => Order::where('payment_status','paid')->whereMonth('created_at',now()->month)->sum('commission_amount') ?: 0,
            'payout'     => Order::where('payment_status','paid')->whereMonth('created_at',now()->month)->sum('vendor_payout') ?: 0,
            'count'      => Order::whereMonth('created_at',now()->month)->count(),
        ];

        return view('admin.payments.index', compact(
            'payments','commissionRate','totalPaid','totalCommission',
            'pendingCount','totalOrders','methodBreakdown','thisMonth'
        ));
    }

    // ── REPORTS ──────────────────────────────────────────────────────────────────
    public function reports()
    {
        $totalRevenue    = Order::where('payment_status','paid')->sum('total_amount');
        $totalOrders     = Order::count();
        $pendingOrders   = Order::where('status','pending')->count();
        $totalCustomers  = User::where('role','customer')->count();
        $totalCommission = Order::where('payment_status','paid')->sum('commission_amount') ?: 0;
        $topProducts     = Product::withCount('orderItems')->orderBy('order_items_count','desc')->take(5)->get();
        $monthlyRevenue  = Order::where('payment_status','paid')
            ->selectRaw('MONTH(created_at) as month, SUM(total_amount) as total, SUM(commission_amount) as commission')
            ->groupBy('month')->orderBy('month')->get();

        return view('admin.reports.index', compact(
            'totalRevenue','totalOrders','pendingOrders','totalCustomers',
            'topProducts','totalCommission','monthlyRevenue'
        ));
    }
}
