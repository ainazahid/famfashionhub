@extends('layouts.app')

@section('content')

<div class="page-content">
    <!-- Page Banner -->
    <div class="dz-bnr-inr dz-bnr-inr-sm overlay-black-middle" style="background:#1a1a1a; padding: 60px 0;">
        <div class="container">
            <div class="dz-bnr-inr-entry text-center">
                <h1 class="text-white">Register</h1>
                <nav aria-label="breadcrumb" class="breadcrumb-row">
                    <ul class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ url('/') }}">Home</a></li>
                        <li class="breadcrumb-item active">Register</li>
                    </ul>
                </nav>
            </div>
        </div>
    </div>
    <!-- Page Banner End -->

    <section class="content-inner-2">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-xl-5 col-lg-6 col-md-8">
                    <div class="login-area">
                        <div class="tab-content">
                            <div class="tab-pane active">
                                <div>
                                    <h3 class="form-title m-t0">Create Account</h3>
                                    <p class="text-muted">Join FAM Fashion Hub - Pakistan's #1 Fashion Marketplace</p>

                                    {{-- Error Messages --}}
                                    @if($errors->any())
                                        <div class="alert alert-danger">
                                            @foreach($errors->all() as $error)
                                                <p class="mb-0">{{ $error }}</p>
                                            @endforeach
                                        </div>
                                    @endif

                                    @if(session('success'))
                                        <div class="alert alert-success">{{ session('success') }}</div>
                                    @endif

                                    @if(session('error'))
                                        <div class="alert alert-danger">{{ session('error') }}</div>
                                    @endif

                                    {{-- Registration Form --}}
                                    <form action="{{ route('register.submit') }}" method="POST" id="registerForm">
                                        @csrf

                                        <div class="form-group mb-3">
                                            <label class="font-weight-700 font-sm">Full Name</label>
                                            <div class="input-group">
                                                <input name="name" required
                                                    class="form-control"
                                                    placeholder="Enter your full name"
                                                    type="text"
                                                    value="{{ old('name') }}">
                                            </div>
                                        </div>

                                        <div class="form-group mb-3">
                                            <label class="font-weight-700 font-sm">Email Address</label>
                                            <div class="input-group">
                                                <input name="email" required
                                                    class="form-control"
                                                    placeholder="Enter your email"
                                                    type="email"
                                                    value="{{ old('email') }}">
                                            </div>
                                        </div>

                                        <div class="form-group mb-3">
                                            <label class="font-weight-700 font-sm">Phone Number (Optional)</label>
                                            <div class="input-group">
                                                <input name="phone"
                                                    class="form-control"
                                                    placeholder="03XX-XXXXXXX"
                                                    type="text"
                                                    value="{{ old('phone') }}">
                                            </div>
                                        </div>

                                        <div class="form-group mb-3">
                                            <label class="font-weight-700 font-sm">Password</label>
                                            <div class="input-group">
                                                <input name="password" required
                                                    class="form-control"
                                                    placeholder="Minimum 6 characters"
                                                    type="password"
                                                    minlength="6"
                                                    id="password">
                                            </div>
                                        </div>

                                        <div class="form-group mb-4">
                                            <label class="font-weight-700 font-sm">Confirm Password</label>
                                            <div class="input-group">
                                                <input name="password_confirmation" required
                                                    class="form-control"
                                                    placeholder="Repeat your password"
                                                    type="password">
                                            </div>
                                        </div>

                                        <div class="form-group mb-3">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox"
                                                       name="is_vendor" id="is_vendor" value="1">
                                                <label class="form-check-label" for="is_vendor">
                                                    Register as Vendor (Sell on FAM Fashion Hub)
                                                </label>
                                            </div>
                                            <small class="text-muted">Vendor accounts require admin approval before selling.</small>
                                        </div>

                                        <div class="form-group">
                                            <button type="submit" id="registerBtn"
                                                class="btn btn-secondary btn-block w-100">
                                                CREATE ACCOUNT
                                            </button>
                                        </div>
                                    </form>

                                    <div class="text-center mt-3">
                                        <p>Already have an account?
                                            <a href="{{ route('login') }}" class="text-secondary font-weight-700">
                                                Login Here
                                            </a>
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<script>
// Disable any AJAX form handling
document.addEventListener('DOMContentLoaded', function() {
    var form = document.getElementById('registerForm');
    var btn = document.getElementById('registerBtn');

    if (form) {
        // Remove any AJAX attributes
        form.setAttribute('data-ajax', 'false');
        form.setAttribute('data-parsley-validate', 'false');

        // Remove all data-* attributes that might trigger AJAX
        var attrs = form.attributes;
        for (var i = attrs.length - 1; i >= 0; i--) {
            if (attrs[i].name.startsWith('data-')) {
                form.removeAttribute(attrs[i].name);
            }
        }
    }

    if (btn) {
        btn.addEventListener('click', function(e) {
            e.stopPropagation();
            // Show loading state
            var originalText = btn.innerHTML;
            btn.innerHTML = '<span class="spinner-border spinner-border-sm mr-2"></span> CREATING ACCOUNT...';
            btn.disabled = true;

            // Let form submit normally
            form.submit();
        });
    }
});
</script>

@endsection
