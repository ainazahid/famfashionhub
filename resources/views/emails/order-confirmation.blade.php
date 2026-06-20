<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Order Confirmed – Fam Fashion Hub</title>
<style>
  @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap');
  *{margin:0;padding:0;box-sizing:border-box;}
  body{font-family:'Poppins',Arial,sans-serif;background:#f3eff8;color:#1f2937;}
  .wrap{max-width:620px;margin:32px auto;}
  /* Header */
  .hdr{background:linear-gradient(135deg,#1a1a2e 0%,#16213e 50%,#0f3460 100%);border-radius:20px 20px 0 0;padding:44px 32px;text-align:center;position:relative;overflow:hidden;}
  .hdr::before{content:'';position:absolute;top:-40px;right:-40px;width:160px;height:160px;background:rgba(233,69,96,.2);border-radius:50%;}
  .hdr::after{content:'';position:absolute;bottom:-30px;left:-30px;width:120px;height:120px;background:rgba(233,69,96,.15);border-radius:50%;}
  .hdr-badge{width:72px;height:72px;background:linear-gradient(135deg,#e94560,#c62a47);border-radius:50%;display:inline-flex;align-items:center;justify-content:center;font-size:32px;margin-bottom:18px;box-shadow:0 8px 24px rgba(233,69,96,.4);position:relative;z-index:1;}
  .hdr h1{color:#fff;font-size:26px;font-weight:700;margin:0;position:relative;z-index:1;}
  .hdr p{color:rgba(255,255,255,.7);font-size:14px;margin:8px 0 0;position:relative;z-index:1;}
  /* Body */
  .body{background:#fff;padding:36px 32px;}
  .greeting{font-size:15px;color:#374151;margin-bottom:24px;line-height:1.6;}
  .greeting strong{color:#e94560;}
  /* Order box */
  .order-box{background:#f8f9ff;border:1.5px solid #e8eaf6;border-radius:14px;padding:22px 24px;margin-bottom:24px;}
  .order-box-title{font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:1.2px;color:#6366f1;margin-bottom:16px;}
  .meta-grid{display:grid;grid-template-columns:1fr 1fr;gap:14px;}
  .meta-item label{display:block;font-size:10px;text-transform:uppercase;letter-spacing:.8px;color:#9ca3af;margin-bottom:3px;font-weight:600;}
  .meta-item span{font-size:14px;color:#1f2937;font-weight:600;}
  .meta-full{grid-column:span 2;}
  /* Payment badge */
  .pay-badge{display:inline-block;padding:4px 12px;border-radius:50px;font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.5px;}
  .pay-paid{background:#dcfce7;color:#166534;}
  .pay-pending{background:#fef9c3;color:#854d0e;}
  .pay-cod{background:#dbeafe;color:#1e40af;}
  /* Items table */
  .items{width:100%;border-collapse:collapse;margin-bottom:24px;}
  .items th{background:#f8f9fa;padding:10px 14px;text-align:left;font-size:11px;font-weight:700;color:#6b7280;text-transform:uppercase;letter-spacing:.7px;}
  .items td{padding:12px 14px;border-bottom:1px solid #f3f4f6;font-size:13px;color:#374151;vertical-align:middle;}
  .items tr:last-child td{border:none;}
  .items .total-row td{background:#f8f9fa;font-weight:700;color:#1a1a2e;font-size:15px;padding:14px;}
  /* Tracking box */
  .track-box{background:linear-gradient(135deg,#1a1a2e,#0f3460);border-radius:14px;padding:22px 24px;margin-bottom:24px;text-align:center;}
  .track-box h3{color:rgba(255,255,255,.65);font-size:11px;text-transform:uppercase;letter-spacing:1.2px;margin-bottom:10px;font-weight:600;}
  .track-num{font-family:monospace;font-size:22px;font-weight:700;color:#e94560;letter-spacing:2px;}
  .track-box p{color:rgba(255,255,255,.5);font-size:12px;margin-top:8px;}
  /* Status steps */
  .steps{display:flex;justify-content:space-between;margin:28px 0;padding:0 8px;}
  .step{text-align:center;flex:1;position:relative;}
  .step:not(:last-child)::after{content:'';position:absolute;top:18px;left:55%;width:90%;height:2px;background:#f3f4f6;z-index:0;}
  .step-circle{width:38px;height:38px;border-radius:50%;margin:0 auto 8px;display:flex;align-items:center;justify-content:center;font-size:16px;position:relative;z-index:1;border:2px solid #f3f4f6;background:#fff;}
  .step-circle.done{background:#e94560;border-color:#e94560;}
  .step-label{font-size:11px;color:#9ca3af;}
  /* CTA button */
  .cta-wrap{text-align:center;margin:20px 0 28px;}
  .cta{display:inline-block;background:linear-gradient(135deg,#e94560,#c62a47);color:#fff;padding:14px 36px;border-radius:50px;text-decoration:none;font-weight:700;font-size:14px;box-shadow:0 8px 20px rgba(233,69,96,.35);}
  /* Commission note (for FYP demo transparency) */
  .demo-note{background:#fefce8;border:1px solid #fde68a;border-radius:10px;padding:14px;font-size:12px;color:#92400e;margin-bottom:20px;line-height:1.6;}
  /* Footer */
  .ftr{background:#f8f9fa;border-radius:0 0 20px 20px;padding:24px 32px;text-align:center;}
  .ftr p{font-size:12px;color:#9ca3af;margin:4px 0;}
  .ftr a{color:#e94560;text-decoration:none;font-weight:600;}
</style>
</head>
<body>
<div class="wrap">

  {{-- HEADER --}}
  <div class="hdr">
    <div class="hdr-badge">👗</div>
    <h1>Order Confirmed! 🎉</h1>
    <p>Thank you for shopping with Fam Fashion Hub</p>
  </div>

  {{-- BODY --}}
  <div class="body">

    <p class="greeting">
      Hello <strong>{{ $order->customer_name }}</strong>! Your order has been successfully placed
      and we're already preparing it with care. 💕
    </p>

    {{-- ORDER DETAILS --}}
    <div class="order-box">
      <div class="order-box-title">📦 Order Details</div>
      <div class="meta-grid">
        <div class="meta-item">
          <label>Order Number</label>
          <span style="color:#e94560;">{{ $order->order_number }}</span>
        </div>
        <div class="meta-item">
          <label>Order Date</label>
          <span>{{ $order->created_at->format('d M Y') }}</span>
        </div>
        <div class="meta-item">
          <label>Payment Method</label>
          <span>{{ strtoupper($order->payment_method) }}</span>
        </div>
        <div class="meta-item">
          <label>Payment Status</label>
          <span>
            @if($order->payment_method === 'cod')
              <span class="pay-badge pay-cod">Cash on Delivery</span>
            @elseif($order->payment_status === 'paid')
              <span class="pay-badge pay-paid">✓ Paid</span>
            @else
              <span class="pay-badge pay-pending">⏳ Pending</span>
            @endif
          </span>
        </div>
        <div class="meta-item meta-full">
          <label>Delivery Address</label>
          <span>{{ $order->shipping_address }}, {{ $order->city }}, Pakistan</span>
        </div>
        <div class="meta-item">
          <label>Phone</label>
          <span>{{ $order->phone }}</span>
        </div>
        @if($order->estimated_delivery)
        <div class="meta-item">
          <label>Est. Delivery</label>
          <span>{{ \Carbon\Carbon::parse($order->estimated_delivery)->format('d M Y') }}</span>
        </div>
        @endif
      </div>
    </div>

    {{-- ITEMS --}}
    <table class="items">
      <thead>
        <tr>
          <th>Product</th>
          <th style="text-align:center">Qty</th>
          <th style="text-align:right">Price</th>
        </tr>
      </thead>
      <tbody>
        @foreach($order->items as $item)
        <tr>
          <td>{{ $item->product->name ?? 'Product' }}</td>
          <td style="text-align:center">{{ $item->quantity }}</td>
          <td style="text-align:right">PKR {{ number_format($item->price * $item->quantity) }}</td>
        </tr>
        @endforeach
        <tr class="total-row">
          <td colspan="2">Total Amount</td>
          <td style="text-align:right;color:#e94560;">PKR {{ number_format($order->total_amount) }}</td>
        </tr>
      </tbody>
    </table>

    {{-- TRACKING --}}
    <div class="track-box">
      <h3>🚚 Tracking Number</h3>
      <div class="track-num">{{ $order->tracking_number }}</div>
      <p>Carrier: {{ $order->tracking_company ?? 'FAM Express' }}</p>
    </div>

    {{-- STATUS STEPS --}}
    <div class="steps">
      <div class="step">
        <div class="step-circle done">🛒</div>
        <div class="step-label">Placed</div>
      </div>
      <div class="step">
        <div class="step-circle">⚙️</div>
        <div class="step-label">Processing</div>
      </div>
      <div class="step">
        <div class="step-circle">🚚</div>
        <div class="step-label">Shipped</div>
      </div>
      <div class="step">
        <div class="step-circle">✅</div>
        <div class="step-label">Delivered</div>
      </div>
    </div>

    {{-- CTA --}}
    <div class="cta-wrap">
      <a href="{{ url('/') }}" class="cta">Continue Shopping →</a>
    </div>

    {{-- FYP DEMO NOTE --}}
    <div class="demo-note">
      <strong>💡 Payment Flow (FYP Demo):</strong><br>
      Your payment of <strong>PKR {{ number_format($order->total_amount) }}</strong> goes to Fam Fashion Hub.
      Admin retains a {{ config('app.vendor_commission', 10) }}% commission
      (PKR {{ number_format($order->commission_amount ?? ($order->total_amount * config('app.vendor_commission',10) / 100)) }})
      and releases the remaining
      <strong>PKR {{ number_format($order->vendor_payout ?? ($order->total_amount - $order->total_amount * config('app.vendor_commission',10) / 100)) }}</strong>
      to the vendor after delivery confirmation.
    </div>

    @if($order->notes)
    <div style="background:#f9fafb;border-radius:10px;padding:14px;font-size:13px;color:#6b7280;">
      📝 <strong>Your Note:</strong> {{ $order->notes }}
    </div>
    @endif

  </div>

  {{-- FOOTER --}}
  <div class="ftr">
    <p>Questions? Email us: <a href="mailto:famfashion@gmail.com">famfashion@gmail.com</a></p>
    <p>© {{ date('Y') }} Fam Fashion Hub. All rights reserved.</p>
    <p style="margin-top:10px;font-size:11px;">This email was sent because you placed an order on Fam Fashion Hub.</p>
  </div>

</div>
</body>
</html>
