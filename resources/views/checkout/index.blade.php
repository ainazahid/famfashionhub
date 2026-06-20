@extends('layouts.app')
@section('title', 'Checkout - FAM Fashion Hub')

@section('content')
<style>
.payment-method-card { transition:all .2s; cursor:pointer; border:2px solid #e9ecef !important; border-radius:10px; }
.payment-method-card.selected { border-color:#e94560 !important; background:#fff8f9 !important; }
.payment-method-card:hover { border-color:#e94560 !important; }
.payment-fields { background:#f8f9fa; padding:15px; border-radius:8px; margin-top:12px; display:none; }

.commission-box {
    background: linear-gradient(135deg,#1a1a2e,#0f3460);
    color:#fff; border-radius:10px; padding:16px 18px; margin-bottom:14px;
}
.commission-box .c-row {
    display:flex; justify-content:space-between; align-items:center;
    padding:6px 0; border-bottom:1px solid rgba(255,255,255,.1); font-size:13px;
}
.commission-box .c-row:last-child { border:none; font-weight:700; color:#e94560; font-size:14px; }
.commission-box .c-label { color:rgba(255,255,255,.7); }
.commission-box .c-value { font-weight:600; }

.safepay-input-group label { font-size:12px; font-weight:600; color:#555; margin-bottom:4px; display:block; text-transform:uppercase; letter-spacing:.4px; }
.safepay-input-group .form-control { border:1.5px solid #dee2e6; border-radius:8px; padding:10px 14px; font-size:14px; }
.safepay-input-group .form-control:focus { border-color:#e94560; box-shadow:0 0 0 .2rem rgba(233,69,96,.15); }

.secure-badge { display:inline-flex; align-items:center; gap:5px; background:#e8f5e9; color:#2e7d32; padding:4px 10px; border-radius:50px; font-size:11px; font-weight:600; }

.btn-place-order {
    background:linear-gradient(135deg,#e94560,#c62a47);
    border:none; color:#fff; font-weight:700; width:100%;
    padding:14px; border-radius:8px; font-size:15px;
    cursor:pointer; transition:opacity .2s;
}
.btn-place-order:hover { opacity:.9; }
.btn-place-order:disabled { opacity:.6; cursor:not-allowed; }
</style>

<div class="page-content">
  <div class="dz-bnr-inr dz-bnr-inr-sm" style="background:linear-gradient(135deg,#1a1a2e,#0f3460);padding:40px 0;">
    <div class="container">
      <h2 class="text-white text-center">🔒 Secure Checkout</h2>
    </div>
  </div>

  <div class="content-inner-2 pt-4">
    <div class="container">

      @if(session('success'))
        <div class="alert alert-success mb-4">{{ session('success') }}</div>
      @endif
      @if(session('error'))
        <div class="alert alert-danger mb-4">{{ session('error') }}</div>
      @endif
      @if($errors->any())
        <div class="alert alert-danger mb-4">
          <ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
        </div>
      @endif

      @if(!isset($cart) || !$cart || $cart->items->isEmpty())
        <div class="text-center py-5">
          <h3>Your cart is empty!</h3>
          <a href="{{ route('products.index') }}" class="btn btn-dark btn-lg mt-3">Continue Shopping</a>
        </div>
      @else

      <form action="{{ route('orders.place') }}" method="POST" id="checkoutForm">
        @csrf
        {{-- Hidden: selected method + safepay token --}}
        <input type="hidden" name="payment_method"  id="payment_method_input" value="cod">
        <input type="hidden" name="safepay_token"   id="safepay_token_input"  value="">

        <div class="row g-4">

          {{-- ── LEFT COLUMN ── --}}
          <div class="col-lg-7">

            {{-- Shipping --}}
            <div class="card shadow-sm mb-4">
              <div class="card-header" style="background:linear-gradient(135deg,#1a1a2e,#16213e);color:#fff;border-radius:8px 8px 0 0;">
                <h6 class="mb-0"><i class="fas fa-map-marker-alt me-2"></i>Shipping Information</h6>
              </div>
              <div class="card-body">
                <div class="row g-3">

                  {{-- FIX: name="customer_name" matches controller validation --}}
                  <div class="col-12">
                    <label class="form-label fw-bold">Full Name *</label>
                    <input type="text" name="customer_name" class="form-control @error('customer_name') is-invalid @enderror"
                           required value="{{ old('customer_name', auth()->user()->name ?? '') }}"
                           placeholder="e.g. Ali Khan">
                    @error('customer_name')
                      <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                  </div>

                  {{-- FIX: name="customer_phone" matches controller validation --}}
                  <div class="col-md-6">
                    <label class="form-label fw-bold">Phone Number *</label>
                    <input type="text" name="customer_phone" class="form-control @error('customer_phone') is-invalid @enderror"
                           required value="{{ old('customer_phone', auth()->user()->phone ?? '') }}"
                           placeholder="03XX-XXXXXXX">
                    @error('customer_phone')
                      <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                  </div>

                  <div class="col-md-6">
                    <label class="form-label fw-bold">City *</label>
                    <input type="text" name="city" class="form-control @error('city') is-invalid @enderror"
                           required value="{{ old('city') }}" placeholder="Lahore">
                    @error('city')
                      <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                  </div>

                  <div class="col-12">
                    <label class="form-label fw-bold">Shipping Address *</label>
                    <textarea name="shipping_address" class="form-control @error('shipping_address') is-invalid @enderror"
                              rows="2" required placeholder="House #, Street, Area">{{ old('shipping_address', auth()->user()->address ?? '') }}</textarea>
                    @error('shipping_address')
                      <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                  </div>

                  {{-- FIX: name="customer_email" matches controller --}}
                  <div class="col-12">
                    <label class="form-label fw-bold">
                      Email <small class="text-muted fw-normal">(confirmation will be sent)</small>
                    </label>
                    <input type="email" name="customer_email" class="form-control"
                           value="{{ old('customer_email', auth()->user()->email ?? '') }}"
                           placeholder="you@example.com">
                  </div>

                  <div class="col-12">
                    <label class="form-label fw-bold">
                      Order Notes <small class="text-muted fw-normal">(optional)</small>
                    </label>
                    <textarea name="notes" class="form-control" rows="2"
                              placeholder="Any special delivery instructions...">{{ old('notes') }}</textarea>
                  </div>

                </div>
              </div>
            </div>

            {{-- Payment Methods --}}
            <div class="card shadow-sm">
              <div class="card-header" style="background:linear-gradient(135deg,#1a1a2e,#16213e);color:#fff;border-radius:8px 8px 0 0;">
                <h6 class="mb-0"><i class="fas fa-credit-card me-2"></i>Select Payment Method</h6>
              </div>
              <div class="card-body">

                {{-- ── COD (default first — most common) ── --}}
                <div class="payment-method-card selected mb-3 p-3" data-method="cod">
                  <div class="form-check">
                    <input class="form-check-input pay-radio" type="radio" name="_pay_ui" id="r_cod" value="cod" checked>
                    <label class="form-check-label fw-bold" for="r_cod">
                      <i class="fas fa-money-bill-wave me-2 text-success"></i>Cash on Delivery
                    </label>
                    <p class="text-muted small mt-1 mb-0 ms-4">Pay when your order arrives. No extra charges.</p>
                  </div>
                </div>

                {{-- ── SAFEPAY ── --}}
                <div class="payment-method-card mb-3 p-3" data-method="safepay">
                  <div class="d-flex align-items-center justify-content-between">
                    <div class="form-check mb-0">
                      <input class="form-check-input pay-radio" type="radio" name="_pay_ui" id="r_safepay" value="safepay">
                      <label class="form-check-label fw-bold" for="r_safepay">
                        <i class="fas fa-credit-card me-2" style="color:#e94560;"></i>Debit / Credit Card
                      </label>
                    </div>
                    <span class="secure-badge"><i class="fas fa-lock"></i> Secure</span>
                  </div>
                  <p class="text-muted small mt-1 mb-0 ms-4">Visa, Mastercard accepted</p>

                  <div class="payment-fields safepay-fields">
                    @php
                      $cartTotalSP = $cart->items->sum(fn($i) => $i->price * $i->quantity);
                      $commSP      = round($cartTotalSP * config('app.vendor_commission', 10) / 100);
                    @endphp

                    <div class="commission-box">
                      <div class="c-row">
                        <span class="c-label">Order Amount</span>
                        <span class="c-value">PKR {{ number_format($cartTotalSP) }}</span>
                      </div>
                      <div class="c-row">
                        <span class="c-label">Admin Commission ({{ config('app.vendor_commission', 10) }}%)</span>
                        <span class="c-value">PKR {{ number_format($commSP) }}</span>
                      </div>
                      <div class="c-row">
                        <span class="c-label">Vendor Receives</span>
                        <span class="c-value">PKR {{ number_format($cartTotalSP - $commSP) }}</span>
                      </div>
                    </div>

                    <div class="safepay-input-group mb-3">
                      <label>Card Number</label>
                      <input type="text" class="form-control" id="sp_card"
                             placeholder="•••• •••• •••• ••••" maxlength="19" autocomplete="cc-number">
                    </div>
                    <div class="row g-2 mb-3">
                      <div class="col-6">
                        <div class="safepay-input-group">
                          <label>Expiry Date</label>
                          <input type="text" class="form-control" id="sp_expiry"
                                 placeholder="MM / YY" maxlength="7" autocomplete="cc-exp">
                        </div>
                      </div>
                      <div class="col-6">
                        <div class="safepay-input-group">
                          <label>CVV</label>
                          <input type="password" class="form-control" id="sp_cvv"
                                 placeholder="•••" maxlength="4" autocomplete="cc-csc">
                        </div>
                      </div>
                    </div>
                    <div class="safepay-input-group">
                      <label>Card Holder Name</label>
                      <input type="text" class="form-control" id="sp_name"
                             placeholder="Name as on card" autocomplete="cc-name"
                             value="{{ auth()->user()->name ?? '' }}">
                    </div>
                  </div>
                </div>

                {{-- ── EASYPAISA ── --}}
                <div class="payment-method-card mb-3 p-3" data-method="easypaisa">
                  <div class="form-check">
                    <input class="form-check-input pay-radio" type="radio" name="_pay_ui" id="r_ep" value="easypaisa">
                    <label class="form-check-label fw-bold" for="r_ep">
                      <i class="fas fa-mobile-alt me-2" style="color:#00c853;"></i>EasyPaisa
                    </label>
                  </div>
                  <div class="payment-fields easypaisa-fields">
                    <div class="alert alert-info small p-2 mb-2">
                      <strong>Send to:</strong> 03XX-XXXXXXX &nbsp;(Fam Fashion Hub)
                    </div>
                    <div class="row g-2">
                      <div class="col-12">
                        <label class="form-label small fw-bold">Your EasyPaisa Number</label>
                        <input type="text" name="easypaisa_account" class="form-control form-control-sm" placeholder="03XX-XXXXXXX">
                      </div>
                      <div class="col-12">
                        <label class="form-label small fw-bold">Transaction ID</label>
                        <input type="text" name="easypaisa_transaction_id" class="form-control form-control-sm" placeholder="EP-XXXXXXXXXX">
                      </div>
                      <div class="col-12">
                        <label class="form-label small fw-bold">Account Holder Name</label>
                        <input type="text" name="easypaisa_holder_name" class="form-control form-control-sm" placeholder="Name on account">
                      </div>
                    </div>
                  </div>
                </div>

                {{-- ── BANK TRANSFER ── --}}
                <div class="payment-method-card mb-3 p-3" data-method="bank_transfer">
                  <div class="form-check">
                    <input class="form-check-input pay-radio" type="radio" name="_pay_ui" id="r_bank" value="bank_transfer">
                    <label class="form-check-label fw-bold" for="r_bank">
                      <i class="fas fa-university me-2" style="color:#1e40af;"></i>Bank Transfer (IBFT)
                    </label>
                  </div>
                  <div class="payment-fields bank-fields">
                    <div class="alert alert-info small p-2 mb-2">
                      <strong>Bank:</strong> MCB &nbsp;|&nbsp; <strong>IBAN:</strong> PK67MCB1234567890123456
                    </div>
                    <div class="row g-2">
                      <div class="col-12">
                        <label class="form-label small fw-bold">Your Bank</label>
                        <select name="bank_name" class="form-select form-select-sm">
                          <option value="">Select Bank</option>
                          <option>HBL</option><option>UBL</option><option>MCB</option>
                          <option>ABL</option><option>BAHL</option><option>Meezan</option>
                        </select>
                      </div>
                      <div class="col-12">
                        <label class="form-label small fw-bold">Transaction Reference / IBFT ID</label>
                        <input type="text" name="bank_transaction_id" class="form-control form-control-sm" placeholder="IBFT-XXXXXXXXXX">
                      </div>
                    </div>
                  </div>
                </div>

              </div>
            </div>
          </div>

          {{-- ── RIGHT: ORDER SUMMARY ── --}}
          <div class="col-lg-5">
            <div class="card shadow-sm" style="position:sticky;top:20px;">
              <div class="card-header" style="background:linear-gradient(135deg,#1a1a2e,#16213e);color:#fff;border-radius:8px 8px 0 0;">
                <h6 class="mb-0"><i class="fas fa-receipt me-2"></i>Order Summary</h6>
              </div>
              <div class="card-body p-0">
                @php $cartTotal = 0; @endphp
                @foreach($cart->items as $item)
                  @php
                    $images    = $item->product->images ?? null;
                    $img       = is_array($images) && count($images) ? $images[0] : 'images/shop/product/1.png';
                    $itemTotal = $item->price * $item->quantity;
                    $cartTotal += $itemTotal;
                  @endphp
                  <div class="d-flex align-items-center p-3 border-bottom">
                    <img src="{{ asset($img) }}" alt="{{ $item->product->name }}"
                         style="width:60px;height:60px;object-fit:cover;border-radius:8px;flex-shrink:0;"
                         onerror="this.src='{{ asset('images/shop/product/1.png') }}'">
                    <div class="flex-grow-1 ms-3">
                      <p class="mb-0 fw-bold" style="font-size:13px;">{{ $item->product->name }}</p>
                      <small class="text-muted">Qty: {{ $item->quantity }} × PKR {{ number_format($item->price) }}</small>
                    </div>
                    <span class="fw-bold ms-2">PKR {{ number_format($itemTotal) }}</span>
                  </div>
                @endforeach
              </div>
              <div class="card-footer">
                <table class="table table-borderless mb-3 small">
                  <tr>
                    <td class="text-muted">Subtotal</td>
                    <td class="text-end fw-bold">PKR {{ number_format($cartTotal) }}</td>
                  </tr>
                  <tr>
                    <td class="text-muted">Shipping</td>
                    <td class="text-end fw-bold text-success">FREE</td>
                  </tr>
                  <tr style="border-top:2px solid #f0f0f0;">
                    <td class="fw-bold fs-6">Total</td>
                    <td class="text-end fw-bold fs-5" style="color:#e94560;">PKR {{ number_format($cartTotal) }}</td>
                  </tr>
                </table>

                <button type="submit" class="btn-place-order" id="placeOrderBtn">
                  ✅ Place Order — PKR {{ number_format($cartTotal) }}
                </button>

                <p style="font-size:11px;color:#999;text-align:center;margin-top:8px;">
                  🔒 Secure payment &nbsp;|&nbsp; Free returns within 7 days
                </p>

                <a href="{{ route('cart.index') }}" class="btn btn-outline-secondary w-100 mt-2 btn-sm">
                  ← Back to Cart
                </a>
              </div>
            </div>
          </div>

        </div>
      </form>
      @endif
    </div>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

  const methodInput = document.getElementById('payment_method_input');
  const placeBtn    = document.getElementById('placeOrderBtn');
  const allCards    = document.querySelectorAll('.payment-method-card');
  const allFields   = document.querySelectorAll('.payment-fields');
  const radios      = document.querySelectorAll('.pay-radio');

  function switchMethod(method) {
    methodInput.value = method;
    allCards.forEach(c => c.classList.remove('selected'));
    allFields.forEach(f => f.style.display = 'none');
    const card = document.querySelector(`.payment-method-card[data-method="${method}"]`);
    if (card) {
      card.classList.add('selected');
      const f = card.querySelector('.payment-fields');
      if (f) f.style.display = 'block';
    }
  }

  allCards.forEach(card => {
    card.addEventListener('click', function () {
      const r = this.querySelector('.pay-radio');
      if (r) { r.checked = true; switchMethod(r.value); }
    });
  });
  radios.forEach(r => r.addEventListener('change', () => switchMethod(r.value)));

  // COD selected by default (most users)
  switchMethod('cod');

  // Card number formatting
  const spCard = document.getElementById('sp_card');
  if (spCard) {
    spCard.addEventListener('input', function () {
      let v = this.value.replace(/\D/g, '').substring(0, 16);
      this.value = v.replace(/(.{4})/g, '$1 ').trim();
    });
  }

  // Expiry formatting
  const spExpiry = document.getElementById('sp_expiry');
  if (spExpiry) {
    spExpiry.addEventListener('input', function () {
      let v = this.value.replace(/\D/g, '');
      if (v.length >= 2) v = v.substring(0, 2) + ' / ' + v.substring(2, 4);
      this.value = v;
    });
  }

  // Form submit
  document.getElementById('checkoutForm').addEventListener('submit', function (e) {
    const method = methodInput.value;

    if (method !== 'safepay') return; // Non-card methods submit normally

    const card   = (document.getElementById('sp_card')?.value   || '').replace(/\s/g, '');
    const expiry = (document.getElementById('sp_expiry')?.value || '').replace(/\s/g, '');
    const cvv    = (document.getElementById('sp_cvv')?.value    || '');

    if (card.length < 13 || expiry.length < 4 || cvv.length < 3) {
      e.preventDefault();
      alert('Please fill in all card details correctly.');
      return;
    }

    document.getElementById('safepay_token_input').value = 'SP-' + card.slice(-4) + '-' + Date.now();
    placeBtn.disabled  = true;
    placeBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Processing payment…';
  });
});
</script>
@endsection
