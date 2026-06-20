@extends('layouts.app')
@section('title', $product->name . ' - FAM Fashion Hub')

<style>
/* ===== VIRTUAL TRY-ON STYLES ===== */
.tryon-modal {
    border: none;
    border-radius: 16px;
    overflow: hidden;
}

.tryon-modal .modal-header {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border-bottom: none;
    padding: 1rem 1.5rem;
}

.tryon-modal .modal-header h5 {
    font-weight: 600;
    font-size: 1.25rem;
}

.tryon-container {
    display: flex;
    height: 600px;
}

.tryon-upload-panel {
    flex: 1;
    background: #f8f9fa;
    border-right: 1px solid #e9ecef;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 2rem;
}

.tryon-result-panel {
    flex: 1;
    padding: 2rem;
    display: flex;
    flex-direction: column;
}

/* Upload Section */
.upload-options {
    text-align: center;
    max-width: 400px;
}

.upload-options .upload-icon {
    color: #667eea;
    margin-bottom: 1rem;
}

.upload-buttons {
    display: flex;
    flex-direction: column;
    gap: 0.75rem;
    margin-top: 1.5rem;
}

.upload-buttons .btn {
    padding: 0.75rem 1.5rem;
    font-weight: 500;
}

/* Camera */
.camera-preview-container {
    position: relative;
    width: 100%;
    max-width: 500px;
}

.camera-preview-container video {
    width: 100%;
    border-radius: 12px;
    background: #000;
}

.camera-controls {
    position: absolute;
    bottom: 20px;
    left: 50%;
    transform: translateX(-50%);
    display: flex;
    gap: 1rem;
    align-items: center;
}

.btn-capture {
    width: 70px;
    height: 70px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 4px 15px rgba(0,0,0,0.3);
}

/* Preview */
.preview-section {
    width: 100%;
    max-width: 500px;
}

.preview-section img {
    width: 100%;
    border-radius: 12px;
    margin-bottom: 1rem;
    max-height: 400px;
    object-fit: contain;
}

.preview-actions {
    display: flex;
    gap: 0.75rem;
    justify-content: center;
}

.preview-actions .btn {
    padding: 0.625rem 1.25rem;
    font-weight: 500;
}

/* Product Reference */
.product-reference {
    margin-bottom: 1.5rem;
    padding-bottom: 1.5rem;
    border-bottom: 1px solid #e9ecef;
}

.product-mini-card {
    display: flex;
    align-items: center;
    gap: 1rem;
    padding: 0.75rem;
    background: #f8f9fa;
    border-radius: 10px;
}

.product-mini-card img {
    width: 60px;
    height: 60px;
    object-fit: cover;
    border-radius: 8px;
}

.product-mini-info h6 {
    margin: 0;
    font-size: 0.9rem;
    font-weight: 600;
}

/* Result Section */
.result-section {
    flex: 1;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #f8f9fa;
    border-radius: 12px;
    min-height: 300px;
}

.result-placeholder {
    text-align: center;
    padding: 2rem;
}

.result-image {
    width: 100%;
    border-radius: 12px;
    max-height: 500px;
    object-fit: contain;
}

.result-actions {
    display: flex;
    gap: 0.75rem;
    margin-top: 1rem;
    justify-content: center;
}

/* Loading */
.tryon-loading {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(255,255,255,0.95);
    display: flex;
    align-items: center;
    justify-content: center;
    z-index: 100;
}

.loading-content {
    padding: 2rem;
}

/* Responsive */
@media (max-width: 768px) {
    .tryon-container {
        flex-direction: column;
    }
    .tryon-upload-panel {
        border-right: none;
        border-bottom: 1px solid #e9ecef;
    }
}

/* Inline Try-On Button */
.btn-tryon-inline {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    border: none;
    font-weight: 500;
}

.btn-tryon-inline:hover {
    background: linear-gradient(135deg, #5a6fd6 0%, #6a4190 100%);
    color: white;
}

/* Virtual Try-On Section Button */
.btn-tryon {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border: none;
    border-radius: 12px;
    padding: 15px;
    font-weight: 600;
    transition: all 0.3s ease;
    box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
    color: white;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 0.5rem;
    cursor: pointer;
}

.btn-tryon:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(102, 126, 234, 0.6);
    background: linear-gradient(135deg, #764ba2 0%, #667eea 100%);
    color: white;
}

.btn-tryon i {
    font-size: 20px;
}

.btn-tryon small {
    font-size: 11px;
    margin-top: 4px;
}
.position-relative {
    position: relative;
}

.position-absolute {
    position: absolute;
}

.top-0 { top: 0; }
.start-0 { left: 0; }
.m-2 { margin: 0.5rem; }

.badge.bg-warning {
    background-color: #ffc107;
    color: #000;
}

.badge.bg-success {
    background-color: #28a745;
}

.badge.bg-secondary {
    background-color: #6c757d;
}
</style>

@section('content')
<div class="page-content">
  <div class="content-inner-2 pt-4">
    <div class="container">

      <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
          <li class="breadcrumb-item"><a href="{{ route('products.index') }}">Products</a></li>
          @if($product->category)
          <li class="breadcrumb-item">
            <a href="{{ route('category.filter', $product->category->slug) }}">{{ $product->category->name }}</a>
          </li>
          @endif
          <li class="breadcrumb-item active">{{ $product->name }}</li>
        </ol>
      </nav>

      <div class="row g-4">
        <!-- Images -->
        <div class="col-lg-6">
          @php $mainImg = count($images) ? $images[0] : 'images/shop/product/1.png'; @endphp
          <img src="{{ asset($mainImg) }}" alt="{{ $product->name }}"
               class="img-fluid rounded shadow-sm" style="max-height:500px; object-fit:contain; width:100%;"
               onerror="this.src='{{ asset('images/shop/product/1.png') }}'">
          @if(count($images) > 1)
          <div class="d-flex gap-2 mt-3 flex-wrap">
            @foreach($images as $img)
            <img src="{{ asset($img) }}" alt="{{ $product->name }}"
                 class="rounded border" style="width:80px; height:80px; object-fit:cover; cursor:pointer;"
                 onclick="document.querySelector('.col-lg-6 > img').src=this.src"
                 onerror="this.src='{{ asset('images/shop/product/1.png') }}'">
            @endforeach
          </div>
          @endif
        </div>
@php
  $categorySlug = strtolower($product->category->slug ?? $product->category->name ?? '');
  $isMakeup     = str_contains($categorySlug, 'makeup')
               || str_contains($categorySlug, 'beauty')
               || str_contains($categorySlug, 'cosmetic');

  $tryonUrl = $isMakeup
    ? 'https://virtual-makeup-try--companysmartei.replit.app/'
    : 'https://virtual-try-on--fatimafarooq214.replit.app/';
@endphp
        <!-- Info -->
        <div class="col-lg-6">
          <small class="text-muted">{{ $product->category->name ?? '' }}</small>
          <h2 class="mt-1 mb-2">{{ $product->name }}</h2>

          @php $avgRating = $product->average_rating; @endphp
          <div class="mb-3">
            @for($i=1;$i<=5;$i++)
              <span style="color:{{ $i<=$avgRating?'#f59e0b':'#d1d5db'}};font-size:18px;">&#9733;</span>
            @endfor
            <small class="text-muted ms-1">({{ $product->reviews->count() }} reviews)</small>
          </div>

          <div class="mb-3">
            @if($product->sale_price)
              <h3 class="text-danger mb-0">PKR {{ number_format($product->sale_price) }}</h3>
              <p class="text-muted text-decoration-line-through mb-1">PKR {{ number_format($product->price) }}</p>
              <span class="badge bg-danger">{{ round((($product->price-$product->sale_price)/$product->price)*100) }}% OFF</span>
            @else
              <h3 class="mb-0">PKR {{ number_format($product->price) }}</h3>
            @endif
          </div>

          <p class="{{ $product->stock>0?'text-success':'text-danger' }} fw-bold">
            {{ $product->stock>0?"In Stock ({$product->stock} available)":'Out of Stock' }}
          </p>
          <p class="text-muted small mb-2">SKU: {{ $product->sku }}</p>
          <p class="mb-3">{{ $product->description }}</p>

          @if($product->stock > 0)
          <form action="{{ route('cart.add') }}" method="POST">
            @csrf
            <input type="hidden" name="product_id" value="{{ $product->id }}">
            @if(count($sizes)>0)
            <div class="mb-3">
              <label class="fw-bold">Size:</label>
              <div class="d-flex gap-2 flex-wrap mt-1">
                @foreach($sizes as $size)
                <div>
                  <input type="radio" name="size" id="sz_{{ $size }}" value="{{ $size }}" class="d-none">
                  <label for="sz_{{ $size }}" class="border rounded px-3 py-1 size-btn" style="cursor:pointer">{{ $size }}</label>
                </div>
                @endforeach
              </div>
            </div>
            @endif
            @if(count($colors)>0)
            <div class="mb-3">
              <label class="fw-bold">Color:</label>
              <div class="d-flex gap-2 flex-wrap mt-1">
                @foreach($colors as $color)
                <div>
                  <input type="radio" name="color" id="cl_{{ $color }}" value="{{ $color }}" class="d-none">
                  <label for="cl_{{ $color }}" class="border rounded px-3 py-1" style="cursor:pointer">{{ $color }}</label>
                </div>
                @endforeach
              </div>
            </div>
            @endif
            <div class="mb-4">
              <label class="fw-bold">Quantity:</label>
              <div class="d-flex align-items-center gap-2 mt-1">
                <button type="button" class="btn btn-outline-secondary btn-sm" onclick="changeQty(-1)">&#8722;</button>
                <input type="number" name="quantity" id="qty" value="1" min="1" max="{{ $product->stock }}"
                       class="form-control text-center" style="width:72px;">
                <button type="button" class="btn btn-outline-secondary btn-sm" onclick="changeQty(1)">+</button>
              </div>
            </div>

            <!-- ACTION BUTTONS -->
            <div class="d-flex gap-3 flex-wrap align-items-center">
              <button type="submit" class="btn btn-dark btn-lg px-4">&#128722; Add to Cart</button>

              {{-- ★ VIRTUAL TRY-ON BUTTON ★ --}}
             
<a href="{{ $tryonUrl }}" target="_blank" class="btn-tryon" ...>
    <i class="fas fa-camera me-2"></i>
    {{ $isMakeup ? 'Try Makeup' : 'Try On' }}
</a>
              @auth
              <a href="{{ route('wishlist.add', $product->id) }}" class="btn btn-outline-dark btn-lg" data-product-name="{{ $product->name }}" 
        data-product-image="{{ asset($mainImg) }}">&#9825; Wishlist</a>
              @endauth
            </div>
          </form>
          @else
          <div class="d-flex gap-3 flex-wrap align-items-center">
            <button class="btn btn-secondary btn-lg" disabled>Out of Stock</button>
            <a href="https://virtual-try-on--fatimafarooq214.replit.app/" target="_blank" class="btn-tryon" style="text-decoration:none;">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" style="width: 20px; height: 20px; margin-right: 8px;">
                <path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7z"/>
                <circle cx="12" cy="12" r="3"/>
              </svg>
              Try On
            </a>
          </div>
          @endif
        </div>
      </div>

      <!-- Reviews -->
      <div class="row mt-5">
        <div class="col-12">
          <h4 class="border-bottom pb-2">Customer Reviews ({{ $product->reviews->count() }})</h4>
          @auth
          <form action="{{ route('reviews.store') }}" method="POST" class="mb-4">
            @csrf
            <input type="hidden" name="product_id" value="{{ $product->id }}">
            <div class="mb-2">
              <label class="fw-bold">Rating:</label>
              <select name="rating" class="form-select w-auto d-inline-block ms-2">
                @for($i=5;$i>=1;$i--)<option value="{{ $i }}">{{ $i }} &#9733;</option>@endfor
              </select>
            </div>
            <textarea name="comment" class="form-control mb-2" rows="3" placeholder="Write your review..."></textarea>
            <button type="submit" class="btn btn-dark btn-sm">Submit Review</button>
          </form>
          @else
          <p><a href="{{ route('login') }}">Login</a> to leave a review.</p>
          @endauth

          @foreach($product->reviews as $review)
          <div class="border-bottom mb-3 pb-3">
            <div class="d-flex justify-content-between">
              <strong>{{ $review->user->name ?? 'Anonymous' }}</strong>
              <small class="text-muted">{{ $review->created_at->diffForHumans() }}</small>
            </div>
            <div>@for($i=1;$i<=5;$i++)<span style="color:{{$i<=$review->rating?'#f59e0b':'#d1d5db'}};">&#9733;</span>@endfor</div>
            <p class="mt-1 mb-0">{{ $review->comment }}</p>
          </div>
          @endforeach
          @if($product->reviews->isEmpty())<p class="text-muted">No reviews yet. Be the first!</p>@endif
        </div>
      </div>

      <!-- Related -->
      @if($related->count())
      <div class="mt-5">
        <h4 class="border-bottom pb-2">Related Products</h4>
        <div class="row g-3">
          @foreach($related as $rp)
          @php $rImg = is_array($rp->images)&&count($rp->images)?$rp->images[0]:'images/shop/product/1.png'; @endphp
          <div class="col-lg-3 col-md-4 col-6">
            <div class="card border-0 shadow-sm h-100">
              <a href="{{ route('products.show',$rp->slug) }}">
                <img src="{{ asset($rImg) }}" class="card-img-top" alt="{{ $rp->name }}"
                     style="height:200px;object-fit:cover;"
                     onerror="this.src='{{ asset('images/shop/product/1.png') }}'">
              </a>
              <div class="card-body">
                <h6><a href="{{ route('products.show',$rp->slug) }}" class="text-dark text-decoration-none">{{ $rp->name }}</a></h6>
                <p class="mb-0 fw-bold">PKR {{ number_format($rp->sale_price??$rp->price) }}</p>
              </div>
            </div>
          </div>
          @endforeach
        </div>
      </div>
      @endif

    </div>
  </div>
</div>



</div> <!-- page-wraper -->



@php
$_tryonImgPath = public_path($mainImg);
$_tryonImgB64 = '';
$_tryonImgMime = 'image/jpeg';

if (file_exists($_tryonImgPath)) {
    $_tryonImgB64 = base64_encode(file_get_contents($_tryonImgPath));
    $_ext = strtolower(pathinfo($_tryonImgPath, PATHINFO_EXTENSION));
    $_tryonImgMime = match($_ext) {
        'png' => 'image/png',
        'webp' => 'image/webp',
        'gif' => 'image/gif',
        default => 'image/jpeg',
    };
}
@endphp

<div class="modal fade tryon-modal" id="tryOnModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-xl modal-dialog-centered">
    <div class="modal-content" style="border-radius:16px;overflow:hidden;">
      <div class="modal-header" style="background:linear-gradient(135deg,#667eea,#764ba2);border:none;">
        <h5 class="modal-title text-white fw-semibold">
          <i class="fas fa-magic me-2"></i>Virtual Try-On Studio
        </h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body p-0">
        <div id="to-error" class="alert alert-danger m-3 d-none">
          <span id="to-error-msg"></span>
        </div>

        <div style="display:flex;min-height:560px;">
          <div style="flex:1;background:#f8f9fa;border-right:1px solid #dee2e6;display:flex;flex-direction:column;position:relative;">
            <div id="to-s-input" style="flex:1;display:flex;flex-direction:column;align-items:center;justify-content:center;padding:2rem;">
              <div class="d-flex bg-white border rounded-pill p-1 mb-4" style="gap:4px;">
                <button class="btn btn-sm rounded-pill px-4 fw-medium to-tab active" id="to-tab-upload" onclick="TO.tab('upload')" style="background:#111;color:#fff;">
                  Upload
                </button>
                <button class="btn btn-sm rounded-pill px-4 fw-medium to-tab" id="to-tab-camera" onclick="TO.tab('camera')" style="color:#555;">
                  Camera
                </button>
              </div>

              <div id="to-upload-zone" style="width:100%;max-width:380px;">
                <label id="to-dropzone"
                       style="display:flex;flex-direction:column;align-items:center;justify-content:center;border:2px dashed #adb5bd;border-radius:12px;padding:3rem 2rem;cursor:pointer;aspect-ratio:3/4;"
                       for="to-file-input"
                       ondragover="event.preventDefault();this.style.background='#e9ecef'"
                       ondragleave="this.style.background=''"
                       ondrop="event.preventDefault();this.style.background='';TO.file(event.dataTransfer.files[0])">
                  <p class="fw-semibold mb-1">Click to browse</p>
                  <p class="text-muted small">or drag & drop a photo</p>
                  <input type="file" id="to-file-input" accept="image/*" class="d-none">
                </label>
              </div>

              <div id="to-camera-zone" class="d-none w-100" style="max-width:440px;text-align:center;">
                <div style="background:#000;border-radius:12px;overflow:hidden;aspect-ratio:4/3;margin-bottom:1rem;">
                  <video id="to-video" autoplay playsinline muted style="width:100%;display:block;transform:scaleX(-1);"></video>
                </div>
                <button onclick="TO.snap()"
                        style="width:64px;height:64px;border-radius:50%;border:4px solid rgba(0,0,0,.2);background:none;cursor:pointer;">
                  <span style="width:46px;height:46px;background:#111;border-radius:50%;display:block;"></span>
                </button>
              </div>
            </div>

            <div id="to-s-preview" class="d-none" style="flex:1;display:flex;flex-direction:column;">
              <div style="flex:1;display:flex;align-items:center;justify-content:center;padding:1.5rem;position:relative;">
                <div style="position:relative;display:inline-block;border-radius:12px;overflow:hidden;">
                  <img id="to-preview-img" src="" alt="Your photo" style="max-height:400px;max-width:100%;display:block;">
                  <div id="to-overlay" class="d-none" style="position:absolute;inset:0;display:flex;align-items:center;justify-content:center;pointer-events:none;">
                    <img src="{{ asset($mainImg) }}" style="max-width:75%;max-height:75%;object-fit:contain;opacity:.8;mix-blend-mode:multiply;">
                  </div>
                </div>
              </div>
              <div style="padding:.75rem 1rem;border-top:1px solid #dee2e6;background:#fff;display:flex;gap:.5rem;">
                <button class="btn btn-sm btn-outline-secondary" onclick="TO.overlay()">Overlay</button>
                <button class="btn btn-sm btn-outline-secondary ms-auto" onclick="TO.reset()">Retake</button>
              </div>
            </div>

            <div id="to-s-gen" class="d-none" style="flex:1;display:flex;flex-direction:column;align-items:center;justify-content:center;padding:2rem;text-align:center;">
              <h5 class="fw-bold mb-1">Styling your fit…</h5>
              <p class="text-muted small mb-0">AI is mapping the garment to your photo.</p>
            </div>
          </div>

          <div style="flex:1;display:flex;flex-direction:column;padding:1.5rem;">
            <div id="to-placeholder" style="flex:1;display:flex;flex-direction:column;align-items:center;justify-content:center;text-align:center;color:#aaa;">
              <p class="fw-medium text-muted">Your result will appear here</p>
            </div>

            <div id="to-result" class="d-none" style="flex:1;display:flex;flex-direction:column;">
              <div style="flex:1;display:flex;align-items:center;justify-content:center;">
                <img id="to-result-img" src="" alt="Try-on result" style="max-height:440px;max-width:100%;border-radius:12px;">
              </div>
              <div style="padding-top:1rem;border-top:1px solid #dee2e6;margin-top:1rem;display:flex;gap:.5rem;flex-wrap:wrap;">
                <button class="btn btn-dark rounded-pill px-4" onclick="TO.download()">Download</button>
                <button class="btn btn-outline-secondary rounded-pill px-4" onclick="TO.reset()">Try Another</button>
              </div>
            </div>
          </div>
        </div>

        <div id="to-genbar" class="d-none" style="padding:1rem;border-top:1px solid #dee2e6;background:#fff;">
          <button id="to-generate-btn" class="btn btn-dark w-100 rounded-pill py-3 fw-semibold" onclick="TO.generate()">
            Generate AI Try-On
          </button>
        </div>
      </div>
    </div>
  </div>
</div>

<canvas id="to-canvas" class="d-none"></canvas>

<script>
const TO = (() => {
  let personImg = null;
  let resultImg = null;
  let stream = null;
  let mode = 'upload';
  let overlayOn = false;
  let cooldownUntil = 0;
  let cooldownTimer = null;

  const CLOTHING_B64 = @json($_tryonImgB64);
  const CLOTHING_MIME = @json($_tryonImgMime);
  const PRODUCT_NAME = @json($product->name);
  const GEMINI_KEY = @json(config('services.gemini.api_key'));
  const GEMINI_URL = 'https://generativelanguage.googleapis.com/v1beta/models/gemini-2.5-flash-image:generateContent?key=' + GEMINI_KEY;
  const COOLDOWN_MS = 55000;

  const PROMPT = `You are a virtual fashion stylist tool.
Take the person from the FIRST image and show them styled in the garment from the SECOND image.
Replace whatever they are wearing with the garment from the second image.
Keep the person's face, hair, skin tone, body shape, and pose identical.
Keep the same background, framing and lighting as the first image.
Output one photorealistic image.`;

  const $ = id => document.getElementById(id);
  const err = msg => { $('to-error-msg').textContent = msg; $('to-error').classList.remove('d-none'); };
  const clearErr = () => $('to-error').classList.add('d-none');

  function updateCooldownUI() {
    const btn = $('to-generate-btn');
    const remaining = cooldownUntil - Date.now();

    if (remaining > 0) {
      btn.disabled = true;
      btn.textContent = `Try again in ${Math.ceil(remaining / 1000)}s`;
      return;
    }

    if (cooldownTimer) {
      clearInterval(cooldownTimer);
      cooldownTimer = null;
    }

    btn.disabled = false;
    btn.textContent = 'Generate AI Try-On';
  }

  function startCooldown(ms) {
    cooldownUntil = Date.now() + ms;
    updateCooldownUI();
    if (cooldownTimer) clearInterval(cooldownTimer);
    cooldownTimer = setInterval(updateCooldownUI, 1000);
  }

  function showState(s) {
    ['to-s-input','to-s-preview','to-s-gen'].forEach(id => {
      const el = $(id);
      el.style.display = 'none';
      el.classList.add('d-none');
    });
    $('to-genbar').classList.add('d-none');

    if (s === 'input') {
      const el = $('to-s-input');
      el.style.display = 'flex';
      el.classList.remove('d-none');
      $('to-placeholder').style.display = 'flex';
      $('to-result').classList.add('d-none');
    } else if (s === 'preview') {
      const el = $('to-s-preview');
      el.style.display = 'flex';
      el.classList.remove('d-none');
      $('to-preview-img').src = personImg;
      $('to-genbar').classList.remove('d-none');
      updateCooldownUI();
    } else if (s === 'gen') {
      const el = $('to-s-gen');
      el.style.display = 'flex';
      el.classList.remove('d-none');
    } else if (s === 'result') {
      const el = $('to-s-preview');
      el.style.display = 'flex';
      el.classList.remove('d-none');
      $('to-preview-img').src = personImg;
      $('to-result-img').src = resultImg;
      $('to-result').classList.remove('d-none');
      $('to-placeholder').classList.add('d-none');
    }
  }

  function compress(dataUrl, maxPx=1024, q=0.85) {
    return new Promise((res, rej) => {
      const img = new Image();
      img.onload = () => {
        let w = img.width, h = img.height;
        if (w > h) { if (w > maxPx) { h = Math.round(h * maxPx / w); w = maxPx; } }
        else { if (h > maxPx) { w = Math.round(w * maxPx / h); h = maxPx; } }
        const c = document.createElement('canvas');
        c.width = w; c.height = h;
        c.getContext('2d').drawImage(img, 0, 0, w, h);
        res(c.toDataURL('image/jpeg', q));
      };
      img.onerror = rej;
      img.src = dataUrl;
    });
  }

  function tab(t) {
    mode = t;
    document.querySelectorAll('.to-tab').forEach(b => b.classList.remove('active'));
    $(`to-tab-${t}`).classList.add('active');

    if (t === 'upload') {
      $('to-upload-zone').classList.remove('d-none');
      $('to-camera-zone').classList.add('d-none');
      stopCam();
    } else {
      $('to-upload-zone').classList.add('d-none');
      $('to-camera-zone').classList.remove('d-none');
      startCam();
    }
  }

  async function startCam() {
    try {
      stream = await navigator.mediaDevices.getUserMedia({ video: { facingMode: 'user' } });
      $('to-video').srcObject = stream;
      clearErr();
    } catch {
      err('Camera permission denied. Use upload instead.');
      tab('upload');
    }
  }

  function stopCam() {
    if (stream) {
      stream.getTracks().forEach(t => t.stop());
      stream = null;
    }
  }

  function snap() {
    const v=$('to-video'), c=$('to-canvas');
    c.width=v.videoWidth; c.height=v.videoHeight;
    const ctx=c.getContext('2d');
    ctx.translate(c.width,0); ctx.scale(-1,1);
    ctx.drawImage(v,0,0);
    personImg = c.toDataURL('image/jpeg',0.9);
    stopCam();
    showState('preview');
  }

  /* ── File ── */
  function file(f) {
    if (!f || !f.type.startsWith('image/')) return;
    const r = new FileReader();
    r.onload = e => { personImg=e.target.result; clearErr(); showState('preview'); };
    r.onerror = () => err('Could not read the file. Try another image.');
    r.readAsDataURL(f);
  }

  /* ── Overlay ── */
  function overlay() {
    overlayOn = !overlayOn;
    $('to-overlay').classList.toggle('d-none', !overlayOn);
  }

  /* ── Generate — calls Gemini straight from the browser ── */
  async function generate() {
    if (!personImg) return;
    clearErr(); showState('gen');

    /* Compress person photo */
    let compressed;
    try { compressed = await compress(personImg, 1024, 0.85); }
    catch { err('Image processing failed. Please try a different photo.'); showState('preview'); return; }

    const personB64  = compressed.split(',')[1];
    const personMime = compressed.match(/^data:(image\/[^;]+)/)[1];

    /* Build Gemini request */
    const body = {
      contents: [{
        role: 'user',
        parts: [
          { text: PROMPT },
          { inline_data: { mime_type: personMime, data: personB64 } },
          { inline_data: { mime_type: CLOTHING_MIME, data: CLOTHING_B64 } }
        ]
      }],
      generationConfig: { responseModalities: ['TEXT','IMAGE'] }
    };

    try {
      const resp = await fetch(GEMINI_URL, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(body)
      });

      const data = await resp.json();

      if (!resp.ok) {
        const msg = data?.error?.message || 'Gemini API error. Please try again.';
        err(msg); showState('preview'); return;
      }

      const parts    = data?.candidates?.[0]?.content?.parts ?? [];
      const reason   = data?.candidates?.[0]?.finishReason ?? 'UNKNOWN';
      const imgPart  = parts.find(p => p.inlineData?.data);

      if (!imgPart) {
        let msg = 'The AI did not return an image. Please try a different photo.';
        if (['IMAGE_PROHIBITED_CONTENT','SAFETY'].includes(reason))
          msg = 'Safety filter triggered. Try a clearer, well-lit, fully clothed photo or a different garment.';
        err(msg); showState('preview'); return;
      }

      const mime = imgPart.inlineData.mimeType ?? 'image/png';
      resultImg  = `data:${mime};base64,${imgPart.inlineData.data}`;
      showState('result');

    } catch (e) {
      err('Could not reach Gemini API. Please check your internet connection and try again.');
      showState('preview');
    }
  }

  /* ── Download ── */
  function download() {
    if (!resultImg) return;
    const a = document.createElement('a');
    a.href = resultImg;
    a.download = 'tryon-' + PRODUCT_NAME.toLowerCase().replace(/\s+/g,'-') + '.jpg';
    document.body.appendChild(a); a.click(); document.body.removeChild(a);
  }

  /* ── Reset ── */
  function reset() {
    personImg=null; resultImg=null; overlayOn=false;
    $('to-overlay').classList.add('d-none');
    clearErr(); showState('input');
    if (mode==='camera') startCam();
  }

  /* ── Init ── */
  function init() {
    $('to-file-input').addEventListener('change', e => file(e.target.files[0]));
    $('tryOnModal').addEventListener('hidden.bs.modal', () => { stopCam(); clearErr(); });
  }

  return { tab, snap, file, overlay, generate, download, reset, init };
})();

document.addEventListener('DOMContentLoaded', () => TO.init());
</script>
@endsection