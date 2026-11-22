@extends('frontend.layout')
@section('frontend_title', 'Order Tracking')

@push('frontend_css')
    <style>
        /* ===== Hero ===== */
        .trk-hero {
            background: var(--color-bg-soft);
            padding: 28px 0;
            border-bottom: 1px solid var(--color-border);
        }

        .trk-hero .breadcrumb {
            font-size: 13px;
            margin-bottom: 8px;
        }

        .trk-hero .breadcrumb a {
            color: var(--color-text-light);
            text-decoration: none;
        }

        .trk-hero .breadcrumb a:hover {
            color: var(--color-cta);
        }

        .trk-hero .breadcrumb-item.active {
            color: var(--color-primary);
        }

        .trk-hero__title {
            font-family: var(--primary-font);
            font-size: clamp(24px, 3vw, 32px);
            font-weight: 600;
            color: var(--color-primary);
            margin: 0 0 4px;
        }

        .trk-hero__text {
            margin: 0;
            font-size: 14px;
            color: var(--color-text-light);
        }

        .trk-section {
            padding: 40px 0 80px;
        }

        /* ===== Card ===== */
        .trk-card {
            background: #fff;
            border: 1px solid var(--color-border);
            border-radius: 16px;
            padding: 28px;
        }

        .trk-card+.trk-card {
            margin-top: 24px;
        }

        .trk-card__title {
            font-family: var(--primary-font);
            font-size: 17px;
            font-weight: 600;
            color: var(--color-primary);
            margin: 0 0 18px;
        }

        /* ===== Form ===== */
        .trk-form__head {
            margin-bottom: 20px;
        }

        .trk-form__head h2 {
            font-family: var(--primary-font);
            font-size: 20px;
            font-weight: 600;
            color: var(--color-primary);
            margin: 0 0 4px;
        }

        .trk-form__head p {
            margin: 0;
            font-size: 14px;
            color: var(--color-text-light);
        }

        .trk-field {
            position: relative;
        }

        .trk-field label {
            display: block;
            font-size: 13px;
            font-weight: 500;
            color: var(--color-text);
            margin-bottom: 6px;
        }

        .trk-field i {
            position: absolute;
            left: 16px;
            bottom: 15px;
            font-size: 14px;
            color: var(--color-secondary-dark);
        }

        .trk-field input {
            width: 100%;
            padding: 12px 16px 12px 42px;
            border: 1px solid var(--color-border);
            border-radius: 10px;
            background: #fff;
            font-size: 14px;
            font-family: var(--primary-font);
            outline: none;
            transition: border-color .25s, box-shadow .25s;
        }

        .trk-field input:focus {
            border-color: var(--color-cta);
            box-shadow: 0 0 0 4px rgba(200, 107, 74, .12);
        }

        .trk-field input.is-invalid {
            border-color: #b3261e;
        }

        .trk-alert {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            margin-top: 16px;
            padding: 12px 16px;
            border-radius: 10px;
            background: #fdecea;
            color: #b3261e;
            font-size: 14px;
        }

        .trk-alert i {
            margin-top: 3px;
        }

        .trk-btn {
            margin-top: 20px;
            width: 100%;
            padding: 13px;
            border: 0;
            border-radius: 50px;
            background: var(--color-cta);
            color: #fff;
            font-size: 15px;
            font-weight: 600;
            font-family: var(--primary-font);
            transition: background .25s, transform .25s;
        }

        .trk-btn:hover {
            background: var(--color-cta-hover);
            transform: translateY(-2px);
        }

        /* ===== Summary head ===== */
        .trk-summary {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 16px;
            padding-bottom: 22px;
            margin-bottom: 30px;
            border-bottom: 1px dashed var(--color-border);
        }

        .trk-summary__label {
            font-size: 12px;
            color: var(--color-text-light);
            display: block;
        }

        .trk-summary__code {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 22px;
            font-weight: 700;
            color: var(--color-primary);
            margin: 2px 0 0;
        }

        .trk-copy {
            background: var(--color-bg-soft);
            border: 0;
            width: 30px;
            height: 30px;
            border-radius: 8px;
            font-size: 12px;
            color: var(--color-cta);
            transition: all .25s;
        }

        .trk-copy:hover {
            background: var(--color-cta);
            color: #fff;
        }

        .trk-summary__meta {
            display: flex;
            align-items: center;
            gap: 24px;
            flex-wrap: wrap;
        }

        .trk-summary__meta small {
            display: block;
            font-size: 12px;
            color: var(--color-text-light);
        }

        .trk-summary__meta strong {
            font-size: 14px;
            color: var(--color-primary);
        }

        .trk-badge {
            display: inline-block;
            padding: 6px 16px;
            border-radius: 50px;
            font-size: 12px;
            font-weight: 600;
            text-transform: capitalize;
            background: var(--color-bg-soft);
            color: var(--color-cta);
        }

        .trk-badge--processing {
            background: #fff4e0;
            color: #b26a00;
        }

        .trk-badge--shipped {
            background: #e7f0fd;
            color: #1a56b0;
        }

        .trk-badge--delivered {
            background: #e6f4ea;
            color: #1e7e34;
        }

        .trk-badge--cancelled {
            background: #fdecea;
            color: #b3261e;
        }

        /* ===== Stepper (desktop: horizontal) ===== */
        .trk-stepper {
            display: flex;
            list-style: none;
            margin: 0;
            padding: 0;
        }

        .trk-step {
            position: relative;
            flex: 1;
            text-align: center;
            padding: 0 8px;
        }

        .trk-step::before {
            content: "";
            position: absolute;
            top: 25px;
            left: -50%;
            width: 100%;
            height: 3px;
            background: var(--color-border);
            z-index: 0;
        }

        .trk-step:first-child::before {
            display: none;
        }

        .trk-step__icon {
            position: relative;
            z-index: 1;
            width: 52px;
            height: 52px;
            margin: 0 auto 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            background: #fff;
            border: 3px solid var(--color-border);
            color: var(--color-text-light);
            font-size: 18px;
            transition: all .3s ease;
        }

        .trk-step__title {
            font-size: 14px;
            font-weight: 600;
            margin: 0 0 4px;
            color: var(--color-text-light);
        }

        .trk-step__desc {
            font-size: 12px;
            color: var(--color-text-light);
            margin: 0 0 4px;
        }

        .trk-step__time {
            font-size: 12px;
            font-weight: 500;
            color: var(--color-text-light);
        }

        /* done */
        .trk-step--done::before,
        .trk-step--current::before {
            background: var(--color-cta);
        }

        .trk-step--done .trk-step__icon {
            background: var(--color-cta);
            border-color: var(--color-cta);
            color: #fff;
        }

        .trk-step--done .trk-step__title {
            color: var(--color-primary);
        }

        /* current */
        .trk-step--current .trk-step__icon {
            border-color: var(--color-cta);
            color: var(--color-cta);
            background: var(--color-bg-soft);
            animation: trkPulse 2s infinite;
        }

        .trk-step--current .trk-step__title {
            color: var(--color-cta);
        }

        .trk-step--current .trk-step__time {
            color: var(--color-primary);
        }

        @keyframes trkPulse {
            0% {
                box-shadow: 0 0 0 0 rgba(200, 107, 74, .35);
            }

            70% {
                box-shadow: 0 0 0 12px rgba(200, 107, 74, 0);
            }

            100% {
                box-shadow: 0 0 0 0 rgba(200, 107, 74, 0);
            }
        }

        /* cancelled */
        .trk-cancelled {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 16px 20px;
            border-radius: 12px;
            background: #fdecea;
            color: #b3261e;
            margin-bottom: 26px;
        }

        .trk-cancelled i {
            font-size: 22px;
        }

        .trk-cancelled strong {
            display: block;
            font-size: 15px;
        }

        .trk-cancelled span {
            font-size: 13px;
        }

        /* ===== Info boxes ===== */
        .trk-info {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 14px;
            margin-top: 30px;
        }

        .trk-info__box {
            padding: 16px 18px;
            background: var(--color-bg-light);
            border: 1px solid var(--color-border);
            border-radius: 12px;
        }

        .trk-info__box small {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 12px;
            color: var(--color-text-light);
            margin-bottom: 6px;
        }

        .trk-info__box small i {
            color: var(--color-secondary-dark);
        }

        .trk-info__box p {
            margin: 0;
            font-size: 14px;
            font-weight: 500;
            color: var(--color-primary);
            line-height: 1.5;
        }

        /* ===== Gift message ===== */
        .trk-gift {
            margin-top: 18px;
            padding: 16px 20px;
            border-left: 4px solid var(--color-highlight);
            background: var(--color-bg-light);
            border-radius: 0 12px 12px 0;
        }

        .trk-gift small {
            display: block;
            font-size: 12px;
            color: var(--color-text-light);
            margin-bottom: 4px;
        }

        .trk-gift p {
            margin: 0;
            font-size: 14px;
            color: var(--color-primary);
            font-style: italic;
        }

        /* ===== Items ===== */
        .trk-item {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 14px 0;
            border-bottom: 1px solid var(--color-border);
        }

        .trk-item:first-of-type {
            padding-top: 0;
        }

        .trk-item__img {
            flex-shrink: 0;
            width: 64px;
            height: 64px;
            border-radius: 10px;
            border: 1px solid var(--color-border);
            background: var(--color-bg-soft);
            overflow: hidden;
        }

        .trk-item__img img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .trk-item__info {
            flex: 1;
            min-width: 0;
        }

        .trk-item__name {
            font-size: 14px;
            font-weight: 600;
            color: var(--color-primary);
            margin: 0 0 3px;
        }

        .trk-item__meta {
            font-size: 13px;
            color: var(--color-text-light);
        }

        .trk-item__price {
            font-size: 14px;
            font-weight: 600;
            color: var(--color-primary);
            white-space: nowrap;
        }

        /* ===== Totals ===== */
        .trk-totals {
            margin-top: 18px;
            font-size: 14px;
        }

        .trk-totals div {
            display: flex;
            justify-content: space-between;
            padding: 5px 0;
            color: var(--color-text);
        }

        .trk-totals__grand {
            margin-top: 8px;
            padding-top: 12px !important;
            border-top: 1px solid var(--color-border);
            font-size: 17px;
            font-weight: 700;
            color: var(--color-primary) !important;
        }

        .trk-totals__grand span:last-child {
            color: var(--color-cta);
        }

        /* ===== Help ===== */
        .trk-help {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 14px;
            margin-top: 24px;
            padding: 20px 26px;
            border-radius: 16px;
            background: var(--color-primary);
            color: var(--color-text-on-dark);
        }

        .trk-help h6 {
            margin: 0 0 2px;
            font-size: 15px;
            font-weight: 600;
            color: var(--color-text-on-dark);
        }

        .trk-help p {
            margin: 0;
            font-size: 13px;
            opacity: .75;
        }

        .trk-help a {
            padding: 10px 24px;
            border-radius: 50px;
            background: var(--color-cta);
            color: #fff;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            transition: background .25s;
        }

        .trk-help a:hover {
            background: var(--color-cta-hover);
        }

        /* ===== Responsive ===== */
        @media (max-width: 767px) {
            .trk-card {
                padding: 22px 18px;
            }

            .trk-info {
                grid-template-columns: 1fr;
            }

            /* vertical stepper */
            .trk-stepper {
                flex-direction: column;
            }

            .trk-step {
                display: flex;
                gap: 16px;
                text-align: left;
                padding: 0 0 26px;
            }

            .trk-step:last-child {
                padding-bottom: 0;
            }

            .trk-step::before {
                top: -26px;
                left: 25px;
                width: 3px;
                height: calc(100% - 26px + 26px - 52px + 26px);
                height: 100%;
            }

            .trk-step:first-child::before {
                display: none;
            }

            .trk-step__icon {
                margin: 0;
                flex-shrink: 0;
                width: 48px;
                height: 48px;
                font-size: 16px;
            }

            .trk-step::before {
                left: 22px;
                top: -24px;
                height: 24px;
            }

            .trk-step__body {
                padding-top: 4px;
            }
        }

        @media (max-width: 480px) {
            .trk-summary__code {
                font-size: 18px;
            }

            .trk-item__img {
                width: 54px;
                height: 54px;
            }
        }
    </style>
@endpush

@section('frontend_content')

    @php
        $icons = [
            'pending' => 'fa-clipboard-check',
            'processing' => 'fa-box-open',
            'shipped' => 'fa-truck-fast',
            'delivered' => 'fa-house-circle-check',
        ];

        $shippingLabels = [
            'inside' => 'Inside City',
            'near' => 'Near City',
            'outside' => 'Outside City',
        ];
    @endphp

    {{-- Hero --}}
    <section class="trk-hero">
        <div class="container">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('frontend.home') }}">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Order Tracking</li>
                </ol>
            </nav>
            <h1 class="trk-hero__title">Track Your Order</h1>
            <p class="trk-hero__text">Enter your order code and phone number to see the latest status.</p>
        </div>
    </section>

    <section class="trk-section">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-9 col-xl-8">

                    {{-- Search form --}}
                    <div class="trk-card">
                        <div class="trk-form__head">
                            <h2>Find your order</h2>
                            <p>You can find the order code on your order confirmation page.</p>
                        </div>

                        <form action="{{ route('frontend.track-order.search') }}" method="POST" id="trackForm">
                            @csrf
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <div class="trk-field">
                                        <label for="order_code">Order Code</label>
                                        <i class="fa-solid fa-hashtag"></i>
                                        <input type="text" id="order_code" name="order_code"
                                            value="{{ old('order_code', $order_code ?? '') }}" placeholder="e.g. ORD-10025"
                                            class="@error('order_code') is-invalid @enderror" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="trk-field">
                                        <label for="phone">Phone Number</label>
                                        <i class="fa-solid fa-phone"></i>
                                        <input type="tel" id="phone" name="phone" value="{{ old('phone') }}"
                                            placeholder="01XXXXXXXXX" maxlength="20"
                                            class="@error('phone') is-invalid @enderror" required>
                                    </div>
                                </div>
                            </div>

                            @if ($errors->any())
                                <div class="trk-alert">
                                    <i class="fa-solid fa-circle-exclamation"></i>
                                    <span>{{ $errors->first() }}</span>
                                </div>
                            @endif

                            <button type="submit" class="trk-btn">Track Order</button>
                        </form>
                    </div>

                    {{-- Result --}}
                    @isset($order)
                        <div class="trk-card" id="trkResult">

                            {{-- Summary --}}
                            <div class="trk-summary">
                                <div>
                                    <span class="trk-summary__label">Order Code</span>
                                    <p class="trk-summary__code">
                                        #{{ $order->order_code }}
                                        <button type="button" class="trk-copy" data-copy="{{ $order->order_code }}"
                                            title="Copy order code" aria-label="Copy order code">
                                            <i class="fa-regular fa-copy"></i>
                                        </button>
                                    </p>
                                </div>

                                <div class="trk-summary__meta">
                                    <div>
                                        <small>Placed on</small>
                                        <strong>{{ $order->created_at->format('d M Y') }}</strong>
                                    </div>
                                    <div>
                                        <small>Status</small>
                                        <span class="trk-badge trk-badge--{{ $order->status }}">{{ $order->status }}</span>
                                    </div>
                                </div>
                            </div>

                            {{-- Cancelled banner --}}
                            @if ($order->status === 'cancelled')
                                <div class="trk-cancelled">
                                    <i class="fa-solid fa-circle-xmark"></i>
                                    <div>
                                        <strong>This order has been cancelled</strong>
                                        <span>If you think this is a mistake, please contact our support team.</span>
                                    </div>
                                </div>
                            @endif

                            {{-- Stepper --}}
                            <ol class="trk-stepper">
                                @foreach ($steps as $step)
                                    <li class="trk-step trk-step--{{ $step['state'] }}">
                                        <span class="trk-step__icon">
                                            @if ($step['state'] === 'done')
                                                <i class="fa-solid fa-check"></i>
                                            @else
                                                <i class="fa-solid {{ $icons[$step['key']] ?? 'fa-circle' }}"></i>
                                            @endif
                                        </span>
                                        <div class="trk-step__body">
                                            <h6 class="trk-step__title">{{ $step['title'] }}</h6>
                                            <p class="trk-step__desc">{{ $step['desc'] }}</p>
                                            @if ($step['time'])
                                                <span class="trk-step__time">{{ $step['time']->format('d M, h:i A') }}</span>
                                            @endif
                                        </div>
                                    </li>
                                @endforeach
                            </ol>

                            {{-- Info boxes --}}
                            <div class="trk-info">
                                <div class="trk-info__box">
                                    <small><i class="fa-solid fa-location-dot"></i> Delivery Address</small>
                                    <p>{{ $order->customer_name }}<br>
                                        {{ $order->address }}, {{ $order->area }}, {{ $order->city }}</p>
                                </div>
                                <div class="trk-info__box">
                                    <small><i class="fa-solid fa-truck"></i> Shipping Method</small>
                                    <p>{{ $shippingLabels[$order->shipping_method] ?? ucfirst($order->shipping_method) }}</p>
                                </div>
                                <div class="trk-info__box">
                                    <small><i class="fa-solid fa-wallet"></i> Payment</small>
                                    <p>{{ $order->payment_method === 'cod' ? 'Cash on Delivery' : strtoupper($order->payment_method) }}
                                    </p>
                                </div>
                            </div>

                            {{-- Gift message --}}
                            @if (!empty($order->gift_message))
                                <div class="trk-gift">
                                    <small>
                                        Gift message
                                        @if (!empty($order->gift_recipient_name))
                                            for {{ $order->gift_recipient_name }}
                                        @endif
                                    </small>
                                    <p>"{{ $order->gift_message }}"</p>
                                </div>
                            @endif
                        </div>

                        {{-- Items --}}
                        <div class="trk-card">
                            <h3 class="trk-card__title">Order Items ({{ $order->items->count() }})</h3>

                            @foreach ($order->items as $item)
                                <div class="trk-item">
                                    <div class="trk-item__img">
                                        @if ($item->image)
                                            <img src="{{ asset($item->image) }}" alt="{{ $item->name }}" loading="lazy">
                                        @endif
                                    </div>
                                    <div class="trk-item__info">
                                        <h6 class="trk-item__name">{{ $item->name }}</h6>
                                        <span class="trk-item__meta">
                                            ৳{{ number_format($item->price) }} × {{ $item->qty }}
                                        </span>
                                    </div>
                                    <span class="trk-item__price">৳{{ number_format($item->price * $item->qty) }}</span>
                                </div>
                            @endforeach

                            <div class="trk-totals">
                                <div><span>Subtotal</span><span>৳{{ number_format($order->subtotal) }}</span></div>
                                <div><span>Shipping</span><span>৳{{ number_format($order->shipping_cost) }}</span></div>
                                <div class="trk-totals__grand">
                                    <span>Total</span><span>৳{{ number_format($order->total) }}</span>
                                </div>
                            </div>
                        </div>

                        {{-- Help --}}
                        <div class="trk-help">
                            <div>
                                <h6>Need help with your order?</h6>
                                <p>Our support team is happy to assist you.</p>
                            </div>
                            <a href="{{ route('frontend.home') }}">Contact Support</a>
                        </div>
                    @endisset

                </div>
            </div>
        </div>
    </section>

@endsection

@push('frontend_js')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Scroll to result after tracking
            const result = document.getElementById('trkResult');
            if (result) {
                setTimeout(() => result.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                }), 150);
            }

            // Copy order code
            document.querySelectorAll('.trk-copy').forEach(btn => {
                btn.addEventListener('click', function() {
                    navigator.clipboard.writeText(this.dataset.copy).then(() => {
                        const icon = this.querySelector('i');
                        icon.className = 'fa-solid fa-check';
                        setTimeout(() => icon.className = 'fa-regular fa-copy', 1500);
                    });
                });
            });

            // Phone: allow only digits, + and spaces
            const phone = document.getElementById('phone');
            if (phone) {
                phone.addEventListener('input', function() {
                    this.value = this.value.replace(/[^\d+\s-]/g, '');
                });
            }

            // Prevent double submit
            const form = document.getElementById('trackForm');
            if (form) {
                form.addEventListener('submit', function() {
                    const btn = this.querySelector('.trk-btn');
                    btn.disabled = true;
                    btn.textContent = 'Searching...';
                });
            }
        });
    </script>
@endpush
