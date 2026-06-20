{{--
    AI Try-On page for Fam Fashion Hub.

    If your project uses a master layout (e.g. layouts.app), uncomment the
    @extends/@section lines below and remove the standalone <html> wrapper.
--}}

{{-- @extends('layouts.app')
@section('content') --}}

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Try It On — {{ $productName }} | Fam Fashion Hub</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500;600;700&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/tryon.css') }}">
</head>
<body>

<div class="ffh-tryon">

    <header class="ffh-header">
        <div class="ffh-header__inner">
            <a href="{{ url('/') }}" class="ffh-logo">
                <span class="ffh-logo__mark">F</span>
                <span class="ffh-logo__text">Fam Fashion Hub</span>
            </a>
            <a href="{{ url()->previous() }}" class="ffh-back">&larr; Back to product</a>
        </div>
    </header>

    <main class="ffh-main">

        <section class="ffh-hero">
            <span class="ffh-eyebrow">AI Virtual Try-On</span>
            <h1 class="ffh-title">See it on you, before you buy.</h1>
            <p class="ffh-subtitle">
                Upload a photo or use your camera, and our AI will show you wearing
                <strong>{{ $productName }}</strong>.
            </p>
        </section>

        <section class="ffh-grid">

            {{-- ─────────── LEFT: product card ─────────── --}}
            <article class="ffh-card ffh-product">
                <div class="ffh-product__image-wrap">
                    <img src="{{ $productImageUrl }}" alt="{{ $productName }}" class="ffh-product__image">
                </div>
                <div class="ffh-product__info">
                    <span class="ffh-product__label">The product</span>
                    <h2 class="ffh-product__name">{{ $productName }}</h2>
                    @if($productCategory)
                        <span class="ffh-chip">{{ $productCategory }}</span>
                    @endif
                </div>
            </article>

            {{-- ─────────── MIDDLE: customer photo ─────────── --}}
            <article class="ffh-card ffh-photo">
                <header class="ffh-card__header">
                    <span class="ffh-step">Step 1</span>
                    <h3>Add your photo</h3>
                </header>

                <div class="ffh-tabs" role="tablist">
                    <button type="button" class="ffh-tab is-active" data-tab="upload" role="tab">
                        Upload photo
                    </button>
                    <button type="button" class="ffh-tab" data-tab="camera" role="tab">
                        Use camera
                    </button>
                </div>

                {{-- Upload pane --}}
                <div class="ffh-pane is-active" data-pane="upload">
                    <label for="ffh-file" class="ffh-dropzone" id="ffh-dropzone">
                        <svg viewBox="0 0 24 24" width="40" height="40" fill="none" stroke="currentColor" stroke-width="1.5">
                            <path d="M12 16V4m0 0l-4 4m4-4l4 4M4 20h16"/>
                        </svg>
                        <span class="ffh-dropzone__title">Click to upload</span>
                        <span class="ffh-dropzone__hint">or drag &amp; drop · JPG, PNG · up to 8 MB</span>
                        <input type="file" id="ffh-file" accept="image/*" hidden>
                    </label>
                </div>

                {{-- Camera pane --}}
                <div class="ffh-pane" data-pane="camera">
                    <div class="ffh-camera">
                        <video id="ffh-video" autoplay playsinline muted></video>
                        <canvas id="ffh-canvas" hidden></canvas>
                    </div>
                    <div class="ffh-camera__actions">
                        <button type="button" id="ffh-camera-start" class="ffh-btn ffh-btn--ghost">
                            Start camera
                        </button>
                        <button type="button" id="ffh-camera-snap" class="ffh-btn ffh-btn--ghost" disabled>
                            Capture
                        </button>
                    </div>
                </div>

                {{-- Preview --}}
                <div class="ffh-preview" id="ffh-preview" hidden>
                    <img id="ffh-preview-img" alt="Your photo">
                    <button type="button" class="ffh-preview__remove" id="ffh-preview-remove" aria-label="Remove photo">&times;</button>
                </div>

                <p class="ffh-tip">Tip: a clear front-facing photo on a plain background gives the best results.</p>
            </article>

            {{-- ─────────── RIGHT: result ─────────── --}}
            <article class="ffh-card ffh-result">
                <header class="ffh-card__header">
                    <span class="ffh-step">Step 2</span>
                    <h3>Your try-on</h3>
                </header>

                <div class="ffh-result__stage" id="ffh-result-stage">
                    <div class="ffh-result__placeholder" id="ffh-placeholder">
                        <svg viewBox="0 0 24 24" width="48" height="48" fill="none" stroke="currentColor" stroke-width="1.2">
                            <path d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V7M3 7l3-3h12l3 3M3 7h18M9 13a3 3 0 106 0 3 3 0 00-6 0z"/>
                        </svg>
                        <p>Your generated try-on will appear here.</p>
                    </div>

                    <div class="ffh-result__loader" id="ffh-loader" hidden>
                        <div class="ffh-spinner"></div>
                        <p>Generating your look…</p>
                        <small>This usually takes 10-20 seconds.</small>
                    </div>

                    <img id="ffh-result-img" alt="Try-on result" hidden>
                </div>

                <div class="ffh-result__actions">
                    <button type="button" id="ffh-generate" class="ffh-btn ffh-btn--primary" disabled>
                        Try It On
                    </button>
                    <a id="ffh-download" class="ffh-btn ffh-btn--ghost" hidden download="fam-fashion-tryon.png">
                        Download
                    </a>
                </div>

                <p class="ffh-error" id="ffh-error" hidden></p>
            </article>

        </section>

        <section class="ffh-disclaimer">
            <p>
                AI try-on is a preview, not a perfect fit. Fabric drape and exact
                sizing may vary from the real product. Your photo is sent securely
                to our AI service and never stored.
            </p>
        </section>

    </main>

    <footer class="ffh-footer">
        <p>&copy; {{ date('Y') }} Fam Fashion Hub. AI try-on powered by Google Gemini.</p>
    </footer>

</div>

{{-- Pass server-side product data to JS --}}
<script>
    window.FFH_TRYON = {
        productImageUrl: @json($productImageUrl),
        productName:     @json($productName),
        productCategory: @json($productCategory),
        generateUrl:     @json(route('tryon.generate')),
    };
</script>
<script src="{{ asset('js/tryon.js') }}"></script>

</body>
</html>

{{-- @endsection --}}
