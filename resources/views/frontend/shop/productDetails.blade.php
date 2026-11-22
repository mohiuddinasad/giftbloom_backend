@extends('frontend.layout')
@section('frontend_title')
    {{ $product->name }}
@endsection

@push('frontend_css')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
@endpush

@section('frontend_content')
    @php
        $namedColors = $product->colors->filter(fn($c) => filled($c->color_name));

        // swatch fallback (color_code column thakle seta priority pabe)
        $swatchMap = [
            'pink' => '#F4A6B0',
            'beige' => '#D8B99A',
            'blue' => '#6F8FD8',
            'red' => '#D64541',
            'black' => '#222222',
            'white' => '#F2F2F2',
            'green' => '#5B9A6B',
            'yellow' => '#E8C547',
        ];

        // price: price = selling price, discount_price = struck-through price
        $oldPrice = $product->discount_price;
        $discountPct =
            $oldPrice && $oldPrice > $product->price
                ? round((($oldPrice - $product->price) / $oldPrice) * 100)
                : null;

        // reviews (relation na thakle empty collection)
        $reviews = method_exists($product, 'reviews') ? $product->reviews : collect();
        $reviewCount = $reviews->count();
        $avgRating = $reviewCount ? round($reviews->avg('rating'), 1) : 0;

        $stars = function ($rating) {
            $html = '';
            for ($i = 1; $i <= 5; $i++) {
                $icon = $rating >= $i ? 'bi-star-fill' : ($rating >= $i - 0.5 ? 'bi-star-half' : 'bi-star');
                $html .= '<i class="bi ' . $icon . '"></i>';
            }
            return $html;
        };

        $isBestSeller = $product->is_best_seller ?? false;
    @endphp

    <main>
        <!-- ========== Start product_details ========== -->
        <section id="product_details">
            <div class="container">

                <!-- Breadcrumb -->
                <nav class="pd-breadcrumb" aria-label="breadcrumb">
                    <a href="{{ url('/') }}"><i class="bi bi-house"></i> Home</a>
                    <i class="bi bi-chevron-right sep"></i>
                    @if ($product->category)
                        <span>{{ $product->category->name }}</span>
                        <i class="bi bi-chevron-right sep"></i>
                    @endif
                    <span class="current">{{ $product->name }}</span>
                </nav>

                <div class="row g-4 g-xl-5">

                    <!-- ===== Gallery ===== -->
                    <div class="col-lg-6">
                        <div class="pd-gallery">

                            <!-- Thumbnails -->
                            <div class="pd-thumbs slider-nav">
                                @forelse($product->colors as $color)
                                    @foreach ($color->images as $image)
                                        <div class="nav_img" data-color-id="{{ $color->id }}">
                                            <img src="{{ asset($image->image_path) }}" alt="{{ $product->name }}">
                                        </div>
                                    @endforeach
                                @empty
                                    <div class="nav_img">
                                        <img src="{{ asset('asset/image/products/1.jpg') }}" alt="{{ $product->name }}">
                                    </div>
                                @endforelse
                            </div>

                            <!-- Main image -->
                            <div class="pd-main">
                                @if ($isBestSeller)
                                    <span class="pd-main-badge"><i class="bi bi-award-fill"></i>Best Seller</span>
                                @endif

                                <button type="button" class="pd-arrow pd-prev" aria-label="Previous">
                                    <i class="bi bi-chevron-left"></i>
                                </button>
                                <button type="button" class="pd-arrow pd-next" aria-label="Next">
                                    <i class="bi bi-chevron-right"></i>
                                </button>
                                <span class="pd-counter">1/1</span>

                                <div class="pd-main-slider slider-for">
                                    @forelse($product->colors as $color)
                                        @foreach ($color->images as $image)
                                            <div data-color-id="{{ $color->id }}">
                                                <img src="{{ asset($image->image_path) }}" alt="{{ $product->name }}">
                                            </div>
                                        @endforeach
                                    @empty
                                        <div>
                                            <img src="{{ asset('asset/image/products/1.jpg') }}"
                                                alt="{{ $product->name }}">
                                        </div>
                                    @endforelse
                                </div>
                            </div>

                        </div>
                    </div>

                    <!-- ===== Product Info ===== -->
                    <div class="col-lg-6">
                        <div class="pd-info">

                            <div class="pd-meta">
                                @if ($isBestSeller)
                                    <span class="pd-tag">Best Seller</span>
                                @endif
                                @if ($reviewCount)
                                    <span class="pd-stars">{!! $stars($avgRating) !!}</span>
                                    <span class="pd-rating-text">{{ $avgRating }} ({{ $reviewCount }} reviews)</span>
                                @endif
                            </div>

                            <h1 class="pd-title">{{ $product->name }}</h1>

                            @if ($product->short_description)
                                <p class="pd-short">{{ $product->short_description }}</p>
                            @endif

                            <div class="pd-price-row">
                                <span class="pd-price">৳ {{ number_format($product->price) }}</span>
                                @if ($oldPrice)
                                    <del class="pd-old-price">৳ {{ number_format($oldPrice) }}</del>
                                @endif
                                @if ($discountPct)
                                    <span class="pd-off">{{ $discountPct }}% OFF</span>
                                @endif
                            </div>

                            <!-- Perks -->
                            <ul class="pd-perks">
                                <li>
                                    <i class="bi bi-truck"></i>
                                    <span>Free delivery<small>(Inside Chattogram)</small></span>
                                </li>
                                <li>
                                    <i class="bi bi-shield-check"></i>
                                    <span>Safe &amp; secure<small>checkout</small></span>
                                </li>
                                <li>
                                    <i class="bi bi-gift"></i>
                                    <span>Gift wrap<small>available</small></span>
                                </li>
                            </ul>

                            <!-- Color Selector -->
                            @if ($namedColors->isNotEmpty())
                                <div class="pd-block">
                                    <h3 class="pd-label">Color Theme</h3>
                                    <div class="color-options">
                                        @foreach ($namedColors as $color)
                                            @php
                                                $swatch =
                                                    $color->color_code ??
                                                    ($swatchMap[strtolower($color->color_name)] ?? '#cccccc');
                                            @endphp
                                            <input type="radio" name="product-color" id="color-{{ $color->id }}"
                                                value="{{ $color->id }}" class="color-radio"
                                                data-color-id="{{ $color->id }}" @checked($loop->first)>
                                            <label for="color-{{ $color->id }}" class="color-btn">
                                                <span class="color-dot" style="background: {{ $swatch }}"></span>
                                                {{ $color->color_name }}
                                            </label>
                                        @endforeach
                                    </div>
                                </div>
                            @endif

                            <!-- Personal message -->
                            <div class="pd-block" id="personal-message">
                                <h3 class="pd-label">Add a Personal Touch <span>(Optional)</span></h3>
                                <textarea id="pd-message" class="pd-textarea" maxlength="200" rows="3"
                                    placeholder="Write your message here... (e.g. Happy Birthday, Stay Happy!)"></textarea>
                                <div class="pd-char-count"><span id="pd-char">0</span>/200</div>
                            </div>

                            <!-- Quantity -->
                            <div class="pd-qty-row">
                                <span class="pd-label mb-0">Quantity</span>
                                <div class="qty-selector">
                                    <button type="button" class="qty-btn qty-minus"
                                        aria-label="Decrease quantity">−</button>
                                    <span class="qty-value">1</span>
                                    <button type="button" class="qty-btn qty-plus"
                                        aria-label="Increase quantity">+</button>
                                </div>
                            </div>

                            <!-- Actions -->
                            <div class="pd-actions">
                                <button type="button" class="pd-btn pd-btn-cart btn-add-cart"
                                    data-product-id="{{ $product->id }}">
                                    <i class="bi bi-cart3"></i> Add to Cart
                                </button>
                                <button type="button" class="pd-btn pd-btn-buy btn-buy-now"
                                    data-product-id="{{ $product->id }}">
                                    <i class="bi bi-lightning-charge-fill"></i> Buy Now
                                </button>
                            </div>

                            <button type="button" class="pd-wish" data-product-id="{{ $product->id }}">
                                <i class="bi bi-heart"></i> Add to Wishlist
                            </button>

                        </div>
                    </div>

                </div>
            </div>
        </section>
        <!-- ========== End product_details ========== -->


        <!-- ========== Features strip ========== -->
        <section id="pd_features">
            <div class="container">
                <div class="pd-feature-grid">
                    <div class="pd-feature">
                        <span class="pd-feature-icon"><i class="bi bi-patch-check"></i></span>
                        <div><strong>Premium Quality</strong><small>Handpicked items</small></div>
                    </div>
                    <div class="pd-feature">
                        <span class="pd-feature-icon"><i class="bi bi-pencil-square"></i></span>
                        <div><strong>Customizable</strong><small>Add your own message</small></div>
                    </div>
                    <div class="pd-feature">
                        <span class="pd-feature-icon"><i class="bi bi-truck"></i></span>
                        <div><strong>Fast Delivery</strong><small>Within 1-3 days</small></div>
                    </div>
                    <div class="pd-feature">
                        <span class="pd-feature-icon"><i class="bi bi-credit-card-2-front"></i></span>
                        <div><strong>Secure Payment</strong><small>bKash, Nagad, Card &amp; More</small></div>
                    </div>
                </div>
            </div>
        </section>


        <!-- ========== Tabs: Description / Reviews ========== -->
        <section id="pd_tabs">
            <div class="container">
                <div class="row g-4 g-xl-5">

                    <div class="col-lg-8">
                        <ul class="nav pd-tabs" role="tablist">
                            <li class="nav-item" role="presentation">
                                <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#tab-description"
                                    type="button" role="tab">Description</button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-reviews"
                                    type="button" role="tab">
                                    Reviews @if ($reviewCount)
                                        <span>({{ $reviewCount }})</span>
                                    @endif
                                </button>
                            </li>
                        </ul>

                        <div class="tab-content">

                            <!-- Description -->
                            <div class="tab-pane fade show active" id="tab-description" role="tabpanel">
                                <h3 class="pd-tab-heading">About This Product</h3>
                                <div class="pd-desc">
                                    @if ($product->short_description)
                                        <p>{{ $product->short_description }}</p>
                                    @endif
                                    @if ($product->description)
                                        <div>{!! $product->description !!}</div>
                                    @endif
                                </div>
                            </div>

                            <!-- Reviews -->
                            <div class="tab-pane fade" id="tab-reviews" role="tabpanel">
                                <h3 class="pd-tab-heading">Customer Reviews</h3>

                                @if ($reviewCount)
                                    <div class="pd-rating-sum">
                                        <strong>{{ $avgRating }}</strong> out of 5
                                        <div class="pd-stars">{!! $stars($avgRating) !!}
                                            <small>({{ $reviewCount }} reviews)</small>
                                        </div>
                                    </div>

                                    @foreach ($reviews->take(5) as $review)
                                        <div class="pd-review">
                                            <div class="pd-review-head">
                                                <span class="pd-avatar">{{ strtoupper(substr($review->user->name ?? ($review->name ?? 'U'), 0, 1)) }}</span>
                                                <div>
                                                    <strong>{{ $review->user->name ?? ($review->name ?? 'Customer') }}</strong>
                                                    <small>{{ $review->created_at?->diffForHumans() }}</small>
                                                    <div class="pd-stars">{!! $stars($review->rating) !!}</div>
                                                </div>
                                            </div>
                                            <p>{{ $review->comment }}</p>
                                        </div>
                                    @endforeach
                                @else
                                    <p class="text-muted">No reviews yet. Be the first to review this product.</p>
                                @endif
                            </div>

                        </div>
                    </div>

                    <!-- Promo card -->
                    <div class="col-lg-4">
                        <div class="pd-promo">
                            <h3>Make it<br>More Special</h3>
                            <p>Add a personalized message or choose gift wrap at checkout.</p>
                            <a href="#personal-message" class="pd-promo-btn">
                                Explore Customization <i class="bi bi-arrow-right"></i>
                            </a>
                            <i class="bi bi-gift pd-promo-icon"></i>
                        </div>
                    </div>

                </div>
            </div>
        </section>


        <!-- ========== Related products ========== -->
        <section id="pd_related">
            <div class="container">
                <div class="pd-related-head">
                    <h4>You May Also Like</h4>
                    <a href="{{ url('/shop') }}">View All <i class="bi bi-arrow-right"></i></a>
                </div>

                <div class="row g-4">
                    @foreach ($relatedProducts as $related)
                        <div class="col-lg-3 col-sm-6">
                            <a href="{{ route('frontend.product.details', $related->slug) }}"
                                class="pd-related-card">
                                <img src="{{ $related->colors->first()?->images->first()?->url }}"
                                    alt="{{ $related->name }}">
                                <div>
                                    <h5>{{ $related->name }}</h5>
                                    <p>৳ {{ number_format($related->price) }}</p>
                                </div>
                                <i class="bi bi-heart"></i>
                            </a>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    </main>
@endsection

@push('frontend_js')
    <script>
        document.addEventListener('DOMContentLoaded', function() {

            // ---- Gallery helpers (Slick init main js file e ache) ----
            const $main = $('.slider-for');
            const $thumbs = $('.slider-nav');
            const $counter = $('.pd-counter');

            function updateCounter() {
                if (!$main.hasClass('slick-initialized')) return;
                const s = $main.slick('getSlick');
                $counter.text((s.currentSlide + 1) + '/' + s.slideCount);
            }
            updateCounter();

            // main slider er arrows manual (main js e arrows: false)
            $('.pd-prev').on('click', function() {
                $main.slick('slickPrev');
            });
            $('.pd-next').on('click', function() {
                $main.slick('slickNext');
            });

            // slide change hole counter + color radio sync
            $main.on('afterChange', function(e, slick, current) {
                updateCounter();
                const cid = $(slick.$slides[current]).data('color-id');
                if (cid) $('.color-radio[value="' + cid + '"]').prop('checked', true);
            });

            // load/resize e Slick size abar calculate
            $(window).on('load resize orientationchange', function() {
                if ($main.hasClass('slick-initialized')) $main.slick('setPosition');
                if ($thumbs.hasClass('slick-initialized')) $thumbs.slick('setPosition');
            });

            // ---- Quantity ----
            const minQty = 1,
                maxQty = 99;
            document.querySelectorAll('.qty-selector').forEach(function(selector) {
                const qtyValue = selector.querySelector('.qty-value');
                selector.querySelector('.qty-minus').addEventListener('click', function() {
                    const c = parseInt(qtyValue.textContent.trim(), 10);
                    if (c > minQty) qtyValue.textContent = c - 1;
                });
                selector.querySelector('.qty-plus').addEventListener('click', function() {
                    const c = parseInt(qtyValue.textContent.trim(), 10);
                    if (c < maxQty) qtyValue.textContent = c + 1;
                });
            });

            // ---- Color-wise gallery switching ----
            document.querySelectorAll('.color-radio').forEach(function(radio) {
                radio.addEventListener('change', function() {
                    if (!radio.checked) return;
                    const target = document.querySelector(
                        '.slider-nav .nav_img[data-color-id="' + radio.value + '"]'
                    );
                    if (target) target.click();
                });
            });

            // ---- Personal message counter ----
            const msg = document.getElementById('pd-message');
            const charEl = document.getElementById('pd-char');
            if (msg) {
                msg.addEventListener('input', function() {
                    charEl.textContent = msg.value.length;
                });
            }

            // ---- Helpers ----
            const getSelectedColorId = () => {
                const c = document.querySelector('.color-radio:checked');
                return c ? c.value : '';
            };
            const getQty = () => parseInt(document.querySelector('.qty-value').textContent.trim(), 10);
            const getCsrfToken = () => document.querySelector('meta[name="csrf-token"]').content;

            function addToCart(productId) {
                return fetch('/cart/add', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': getCsrfToken(),
                    },
                    body: JSON.stringify({
                        product_id: productId,
                        color_id: getSelectedColorId(),
                        qty: getQty(),
                        message: msg ? msg.value.trim() : '',
                    }),
                }).then(res => res.json());
            }

            // ---- Add to cart ----
            const addCartBtn = document.querySelector('.btn-add-cart');
            if (addCartBtn) {
                addCartBtn.addEventListener('click', function() {
                    addCartBtn.disabled = true;
                    addToCart(this.dataset.productId)
                        .then(data => {
                            window.refreshCartUI(data);
                            new bootstrap.Offcanvas(document.getElementById('offcanvasRight')).show();
                        })
                        .finally(() => addCartBtn.disabled = false);
                });
            }

            // ---- Buy now ----
            const buyNowBtn = document.querySelector('.btn-buy-now');
            if (buyNowBtn) {
                buyNowBtn.addEventListener('click', function() {
                    buyNowBtn.disabled = true;
                    addToCart(this.dataset.productId)
                        .then(data => {
                            if (data.success) {
                                window.location.href = "{{ route('frontend.checkout') }}";
                            } else {
                                buyNowBtn.disabled = false;
                            }
                        })
                        .catch(() => buyNowBtn.disabled = false);
                });
            }

            // ---- Wishlist (UI toggle; backend route pore connect korba) ----
            const wishBtn = document.querySelector('.pd-wish');
            if (wishBtn) {
                wishBtn.addEventListener('click', function() {
                    const icon = wishBtn.querySelector('i');
                    wishBtn.classList.toggle('active');
                    icon.classList.toggle('bi-heart');
                    icon.classList.toggle('bi-heart-fill');
                    // TODO: fetch('/wishlist/toggle', {...product_id})
                });
            }
        });
    </script>
@endpush
