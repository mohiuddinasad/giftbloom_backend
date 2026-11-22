@extends('frontend.layout')
@section('frontend_title', 'Categories')
@section('frontend_content')

    {{-- Hero --}}
<section class="cat-hero">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb cat-breadcrumb mb-2">
                <li class="breadcrumb-item"><a href="{{ route('frontend.home') }}">Home</a></li>
                <li class="breadcrumb-item active" aria-current="page">All Categories</li>
            </ol>
        </nav>

        <div class="cat-hero__row">
            <h1 class="cat-hero__title">All Categories</h1>

            <div class="cat-search">
                <i class="fa-solid fa-magnifying-glass"></i>
                <input type="text" id="catSearch" placeholder="Search categories..." autocomplete="off">
            </div>
        </div>
    </div>
</section>

    {{-- List --}}
    <section class="cat-section">
        <div class="container">

            <div class="cat-summary">
                <span><strong id="catVisibleCount">{{ $categories->count() }}</strong> Categories</span>
                <a href="{{ route('frontend.shop') }}" class="cat-summary__link">View all products</a>
            </div>

            <div id="catList">
                @forelse ($categories as $category)
                    @php
                        $children = $category->children;
                        $searchText = strtolower($category->name . ' ' . $children->pluck('name')->implode(' '));
                    @endphp

                    <div class="cat-block" data-search="{{ $searchText }}">

                        {{-- Header --}}
                        <div class="cat-block__head">
                            <a href="{{ route('frontend.category-wise-product', $category->slug) }}"
                                class="cat-block__thumb">
                                @if (!empty($category->image))
                                    <img src="{{ asset($category->image) }}" alt="{{ $category->name }}" loading="lazy">
                                @else
                                    <span class="cat-letter">{{ mb_strtoupper(mb_substr($category->name, 0, 1)) }}</span>
                                @endif
                            </a>

                            <div class="cat-block__info">
                                <h2 class="cat-block__title">
                                    <a href="{{ route('frontend.category-wise-product', $category->slug) }}">
                                        {{ $category->name }}
                                    </a>
                                </h2>
                                <span class="cat-block__meta">
                                    {{ $category->products_count }} Items
                                    @if ($children->count())
                                        <span class="dot"></span> {{ $children->count() }} Sub categories
                                    @endif
                                </span>
                            </div>

                            <a href="{{ route('frontend.category-wise-product', $category->slug) }}"
                                class="cat-block__all">View all</a>
                        </div>

                        {{-- Sub categories --}}
                        @if ($children->count())
                            <div class="cat-block__grid">
                                @foreach ($children as $child)
                                    <a href="{{ route('frontend.category-wise-product', $child->slug) }}"
                                        class="cat-chip">
                                        <span class="cat-chip__img">
                                            @if (!empty($child->image))
                                                <img src="{{ asset($child->image) }}" alt="{{ $child->name }}"
                                                    loading="lazy">
                                            @else
                                                <span class="cat-letter">{{ mb_strtoupper(mb_substr($child->name, 0, 1)) }}</span>
                                            @endif
                                        </span>
                                        <span class="cat-chip__name">{{ $child->name }}</span>
                                        <span class="cat-chip__count">{{ $child->products_count }}</span>
                                    </a>
                                @endforeach
                            </div>
                        @endif
                    </div>
                @empty
                    <div class="cat-empty-state">
                        <h4>No categories found</h4>
                        <p>Please check back later.</p>
                    </div>
                @endforelse
            </div>

            <div class="cat-empty-state d-none" id="catNoResult">
                <h4>No matching category</h4>
                <p>Try a different keyword.</p>
            </div>
        </div>
    </section>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const input = document.getElementById('catSearch');
            const blocks = document.querySelectorAll('.cat-block');
            const counter = document.getElementById('catVisibleCount');
            const noResult = document.getElementById('catNoResult');

            input.addEventListener('input', function() {
                const term = this.value.trim().toLowerCase();
                let visible = 0;

                blocks.forEach(b => {
                    const match = b.dataset.search.includes(term);
                    b.classList.toggle('d-none', !match);
                    if (match) visible++;
                });

                counter.textContent = visible;
                noResult.classList.toggle('d-none', visible !== 0);
            });
        });
    </script>

@endsection
