@extends('site.layouts.app')

@section('content')
<style>
    .pkg-payment-page{background:#f6f7fb;min-height:100vh}
    .pkg-payment-wrap{padding:32px 0 60px}
    .pkg-payment-grid{display:grid;grid-template-columns:minmax(0,1fr) 360px;gap:28px}
    .pkg-payment-card{
        background:#fff;border:1px solid rgba(15,23,42,.06);
        border-radius:24px;box-shadow:0 10px 28px rgba(15,23,42,.05);
    }
    .pkg-payment-body{padding:28px}
    .pkg-payment-title{font-size:34px;font-weight:800;line-height:1.08;margin-bottom:10px}
    .pkg-payment-sub{color:#667085;margin-bottom:20px}
    .pkg-price-box .label{font-size:13px;font-weight:700;color:#6b7280;text-transform:uppercase}
    .pkg-price-box .main{font-size:42px;font-weight:800;margin-top:8px}
    .pkg-price-box .old{font-size:18px;color:#777;text-decoration:line-through}
    .pkg-price-box .save{color:#159c4b;font-size:18px;font-weight:700;margin-top:6px}
    .pkg-summary-list{display:grid;gap:10px}
    .pkg-summary-row{display:flex;justify-content:space-between;gap:12px;padding:10px 0;border-bottom:1px solid #f0f1f4}
    .pkg-summary-row:last-child{border-bottom:0}
    .pkg-pay-btn{
        display:block;width:100%;border:0;border-radius:14px;
        background:#0d6efd;color:#fff;font-weight:800;padding:14px 18px;
    }
    @media (max-width: 991px){
        .pkg-payment-grid{grid-template-columns:1fr}
        .pkg-payment-title{font-size:28px}
    }
</style>

<div class="pkg-payment-page">
    <div class="container pkg-payment-wrap">
        <div class="small mb-3">
            <a href="{{ route('home') }}" class="text-decoration-none">Home</a>
            <span class="mx-1">/</span>
            <a href="{{ route('destinations.show', $destination->slug) }}" class="text-decoration-none">{{ $destination->name }}</a>
            <span class="mx-1">/</span>
            <a href="{{ route('packages.show', ['destinationSlug' => $destination->slug, 'packageSlug' => $package->slug]) }}" class="text-decoration-none">{{ $package->title }}</a>
            <span class="mx-1">/</span>
            <span class="fw-semibold">Payment</span>
        </div>

        @if(session('payment_error'))
            <div class="alert alert-danger rounded-4">{{ session('payment_error') }}</div>
        @endif

        <div class="pkg-payment-grid">
            <div class="pkg-payment-card">
                <div class="pkg-payment-body">
                    <div class="pkg-payment-title">Complete Your Booking</div>
                    <div class="pkg-payment-sub">
                        Package: <strong>{{ $package->title }}</strong><br>
                        Destination: <strong>{{ $destination->name }}</strong>
                    </div>

                    <form method="POST" action="{{ route('packages.payment.checkout', ['destinationSlug' => $destination->slug, 'packageSlug' => $package->slug]) }}" class="row g-3">
                        @csrf

                        <input type="hidden" name="price_type" value="{{ $priceType }}">

                        <div class="col-md-6">
                            <label class="form-label">Full Name</label>
                            <input class="form-control" name="full_name" value="{{ old('full_name') }}" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Email</label>
                            <input type="email" class="form-control" name="email" value="{{ old('email') }}" required>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label">Code</label>
                            <input class="form-control" name="country_code" value="{{ old('country_code', '+91') }}" required>
                        </div>

                        <div class="col-md-9">
                            <label class="form-label">Phone</label>
                            <input class="form-control" name="phone" value="{{ old('phone') }}" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Travel Date</label>
                            <input type="date" class="form-control" name="travel_date" value="{{ old('travel_date') }}" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Traveller Count</label>
                            <input type="number" min="1" class="form-control" name="traveller_count" value="{{ old('traveller_count', 2) }}" required>
                        </div>

                        <div class="col-12">
                            <label class="form-label">Message</label>
                            <textarea class="form-control" rows="4" name="message">{{ old('message') }}</textarea>
                        </div>

                        <div class="col-12">
                            <button class="pkg-pay-btn">Continue to Payment Gateway</button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="pkg-payment-card">
                <div class="pkg-payment-body">
                    <div class="pkg-price-box mb-4">
                        <div class="label">Selected Price</div>
                        <div class="main">₹{{ number_format((float)$selectedPrice, 0) }}</div>

                        @if($priceType === 'offer' && $actualPrice > 0)
                            <div class="old">₹{{ number_format((float)$actualPrice, 0) }}</div>
                            @if($actualPrice > $selectedPrice)
                                <div class="save">Save ₹{{ number_format((float)($actualPrice - $selectedPrice), 0) }}</div>
                            @endif
                        @endif
                    </div>

                    <div class="pkg-summary-list">
                        <div class="pkg-summary-row">
                            <span>Package</span>
                            <strong>{{ $package->title }}</strong>
                        </div>
                        <div class="pkg-summary-row">
                            <span>Destination</span>
                            <strong>{{ $destination->name }}</strong>
                        </div>
                        <div class="pkg-summary-row">
                            <span>Price Type</span>
                            <strong class="text-capitalize">{{ $priceType }}</strong>
                        </div>
                        <div class="pkg-summary-row">
                            <span>Selected Amount</span>
                            <strong>₹{{ number_format((float)$selectedPrice, 0) }}</strong>
                        </div>
                    </div>

                    <hr>

                    <div class="small text-muted">
                        Gateway redirect ENV based hai. `.env` me ye set karo:
                        <br><code>PACKAGE_PAYMENT_GATEWAY_URL=https://your-gateway-url.com/pay</code>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection