@extends('layouts.public')

@section('content')
@php
    $brandName = $settings['brand_name'] ?? 'VBM Tech Indonesia';
    $brandTagline = $settings['brand_tagline'] ?? 'Electronic Innovation';
    $heroImage = !empty($settings['hero_image']) && file_exists(public_path($settings['hero_image']))
        ? asset($settings['hero_image'])
        : asset('uploads/site/hero-banner.jpg');
    $waGeneralUrl = route('whatsapp.redirect');
@endphp

<!-- Fixed Navbar -->
<header id="header" class="fixed top-0 left-0 right-0 z-50 bg-white/95 backdrop-blur-md shadow-sm transition-all duration-300">
    <nav class="container mx-auto px-4 sm:px-6 lg:px-8" aria-label="Main navigation">
        <div class="flex items-center justify-between h-16 md:h-20">
            <!-- Brand Logo -->
            <a href="{{ route('landing.home') }}#beranda" class="flex items-center gap-3 group">
                @if(!empty($settings['brand_logo']) && file_exists(public_path($settings['brand_logo'])))
                    <img src="{{ asset($settings['brand_logo']) }}" alt="{{ $brandName }}" class="h-10 w-10 md:h-11 md:w-11 object-contain rounded-lg transition-transform group-hover:scale-105">
                @else
                    <div class="h-10 w-10 md:h-11 md:w-11 rounded-xl bg-brand text-white flex items-center justify-center font-extrabold text-lg shadow-md shadow-brand/30 transition-transform group-hover:scale-105">
                        {{ strtoupper(substr($brandName, 0, 1)) }}
                    </div>
                @endif
                <div class="leading-tight">
                    <span class="font-bold text-base md:text-xl text-gray-900 block">{{ $brandName }}</span>
                    <span class="text-xs md:text-sm font-normal text-gray-500 block">{{ $brandTagline }}</span>
                </div>
            </a>

            <!-- Desktop Navigation -->
            <div class="hidden md:flex items-center gap-7">
                <a href="#beranda" class="text-gray-700 hover:text-brand font-medium transition-colors relative group py-1">
                    Beranda
                    <span class="absolute bottom-0 left-0 w-0 h-0.5 bg-brand transition-all duration-300 group-hover:w-full"></span>
                </a>
                <a href="#produk" class="text-gray-700 hover:text-brand font-medium transition-colors relative group py-1">
                    Produk
                    <span class="absolute bottom-0 left-0 w-0 h-0.5 bg-brand transition-all duration-300 group-hover:w-full"></span>
                </a>
                @if($portfolios->count() > 0)
                <a href="#portofolio" class="text-gray-700 hover:text-brand font-medium transition-colors relative group py-1">
                    Portofolio
                    <span class="absolute bottom-0 left-0 w-0 h-0.5 bg-brand transition-all duration-300 group-hover:w-full"></span>
                </a>
                @endif
                @if($testimonials->count() > 0)
                <a href="#testimoni" class="text-gray-700 hover:text-brand font-medium transition-colors relative group py-1">
                    Testimoni
                    <span class="absolute bottom-0 left-0 w-0 h-0.5 bg-brand transition-all duration-300 group-hover:w-full"></span>
                </a>
                @endif
                <a href="#kontak" class="text-gray-700 hover:text-brand font-medium transition-colors relative group py-1">
                    Kontak
                    <span class="absolute bottom-0 left-0 w-0 h-0.5 bg-brand transition-all duration-300 group-hover:w-full"></span>
                </a>
                <a href="{{ $waGeneralUrl }}" target="_blank" rel="noopener noreferrer" data-wa-track data-wa-product="Header CTA"
                   class="inline-flex items-center gap-2 px-5 py-2.5 rounded-lg bg-[#25D366] hover:bg-[#1ebe5d] text-white font-semibold shadow-md shadow-green-500/20 transition-all duration-200 hover:-translate-y-0.5">
                    @include('landing.partials.wa-icon', ['class' => 'w-5 h-5'])
                    <span>Hubungi via WhatsApp</span>
                </a>
            </div>

            <!-- Mobile Menu Toggle -->
            <button id="mobile-menu-btn" type="button" class="md:hidden p-2 rounded-lg text-gray-700 hover:bg-gray-100 focus:outline-none" aria-label="Buka menu">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path id="menu-icon-open" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                    <path id="menu-icon-close" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
        </div>

        <!-- Mobile Dropdown -->
        <div id="mobile-menu" class="hidden md:hidden pb-5 pt-2 border-t border-gray-100 space-y-2">
            <a href="#beranda" class="mobile-nav-link block px-3 py-2 rounded-lg text-gray-700 hover:bg-gray-50 hover:text-brand font-medium">Beranda</a>
            <a href="#produk" class="mobile-nav-link block px-3 py-2 rounded-lg text-gray-700 hover:bg-gray-50 hover:text-brand font-medium">Produk</a>
            @if($portfolios->count() > 0)
            <a href="#portofolio" class="mobile-nav-link block px-3 py-2 rounded-lg text-gray-700 hover:bg-gray-50 hover:text-brand font-medium">Portofolio</a>
            @endif
            @if($testimonials->count() > 0)
            <a href="#testimoni" class="mobile-nav-link block px-3 py-2 rounded-lg text-gray-700 hover:bg-gray-50 hover:text-brand font-medium">Testimoni</a>
            @endif
            <a href="#kontak" class="mobile-nav-link block px-3 py-2 rounded-lg text-gray-700 hover:bg-gray-50 hover:text-brand font-medium">Kontak</a>
            <div class="pt-2">
                <a href="{{ $waGeneralUrl }}" target="_blank" rel="noopener noreferrer" data-wa-track data-wa-product="Mobile Header CTA"
                   class="w-full inline-flex items-center justify-center gap-2 px-5 py-3 rounded-lg bg-[#25D366] hover:bg-[#1ebe5d] text-white font-semibold shadow">
                    @include('landing.partials.wa-icon', ['class' => 'w-5 h-5'])
                    <span>Hubungi via WhatsApp</span>
                </a>
            </div>
        </div>
    </nav>
</header>

<main>
    <!-- 1. HERO SECTION -->
    <section id="beranda" class="relative min-h-[88vh] lg:min-h-screen flex items-center pt-20 overflow-hidden bg-gray-50">
        <!-- Background Image + Smart Contrast Overlay -->
        <div class="absolute inset-0 z-0">
            <img src="{{ $heroImage }}" alt="{{ $brandName }}" class="w-full h-full object-cover object-right md:object-center">
            <div class="absolute inset-0 bg-gradient-to-r from-white via-white/90 md:via-white/80 to-white/60 md:to-white/10"></div>
            <div class="absolute inset-0 bg-gradient-to-b from-white/30 via-transparent to-white/40"></div>
        </div>

        <div class="container mx-auto px-4 sm:px-6 lg:px-8 relative z-10 py-14 md:py-20">
            <div class="max-w-3xl">
                <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-brand/10 text-brand text-xs sm:text-sm font-semibold mb-6">
                    <span class="w-2 h-2 rounded-full bg-brand animate-pulse"></span>
                    <span>{{ $brandTagline }}</span>
                </div>

                <h1 class="text-3xl sm:text-5xl lg:text-6xl font-extrabold leading-tight tracking-tight mb-6 text-gray-900">
                    <span>{{ $settings['hero_title_1'] ?? 'Solusi Elektronik Digital' }}</span>
                    <span class="text-brand block mt-1.5">{{ $settings['hero_title_highlight'] ?? 'Inovatif untuk Efisiensi' }}</span>
                    <span class="block mt-1.5">{{ $settings['hero_title_2'] ?? 'Bisnis & Instansi Anda' }}</span>
                </h1>

                <p class="text-base sm:text-lg md:text-xl text-gray-700 mb-8 md:mb-10 max-w-2xl leading-relaxed">
                    {{ $settings['hero_subtitle'] ?? '' }}
                </p>

                <!-- Hero CTAs -->
                <div class="flex flex-col sm:flex-row gap-4 mb-10">
                    <a href="#produk"
                       class="inline-flex items-center justify-center gap-2 px-7 py-3.5 rounded-xl bg-brand hover:bg-brand-dark text-white font-semibold text-base shadow-lg shadow-brand/30 hover:shadow-xl transition-all duration-300 hover:-translate-y-0.5">
                        <span>{{ $settings['hero_cta_primary'] ?? 'Lihat Produk Kami' }}</span>
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </a>
                    <a href="{{ $waGeneralUrl }}" target="_blank" rel="noopener noreferrer" data-wa-track data-wa-product="Hero Konsultasi"
                       class="inline-flex items-center justify-center gap-2 px-7 py-3.5 rounded-xl bg-white border-2 border-brand text-brand hover:bg-brand hover:text-white font-semibold text-base shadow-sm transition-all duration-300">
                        @include('landing.partials.wa-icon', ['class' => 'w-5 h-5'])
                        <span>{{ $settings['hero_cta_secondary'] ?? 'Konsultasi Gratis' }}</span>
                    </a>
                </div>

                <!-- Trust Badges -->
                <div class="flex flex-wrap items-center gap-4 sm:gap-6 text-sm font-medium text-gray-700">
                    @foreach(['hero_badge_1', 'hero_badge_2', 'hero_badge_3'] as $badgeKey)
                        @if(!empty($settings[$badgeKey]))
                        <div class="flex items-center gap-2 bg-white/85 backdrop-blur px-3.5 py-2 rounded-lg shadow-sm border border-gray-100">
                            <svg class="w-5 h-5 text-brand flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                            </svg>
                            <span>{{ $settings[$badgeKey] }}</span>
                        </div>
                        @endif
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    <!-- 2. MENGAPA MEMILIH KAMI -->
    <section class="py-16 md:py-24 bg-gray-50">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            <div class="mb-12 md:mb-16 text-center">
                <h2 class="text-3xl md:text-4xl lg:text-5xl font-bold text-gray-900 mb-4">
                    {{ $settings['why_title'] ?? 'Mengapa Memilih Kami?' }}
                </h2>
                <p class="text-base md:text-xl text-gray-600 max-w-3xl mx-auto">
                    {{ $settings['why_subtitle'] ?? '' }}
                </p>
            </div>

            @php
                $whyCards = [
                    [
                        'title' => $settings['why_1_title'] ?? 'Kualitas Terjamin',
                        'desc' => $settings['why_1_desc'] ?? '',
                        'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>'
                    ],
                    [
                        'title' => $settings['why_2_title'] ?? 'Teknologi Terkini',
                        'desc' => $settings['why_2_desc'] ?? '',
                        'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"/>'
                    ],
                    [
                        'title' => $settings['why_3_title'] ?? 'Layanan Profesional',
                        'desc' => $settings['why_3_desc'] ?? '',
                        'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z"/>'
                    ],
                    [
                        'title' => $settings['why_4_title'] ?? 'Harga Langsung Produsen',
                        'desc' => $settings['why_4_desc'] ?? '',
                        'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>'
                    ],
                ];
            @endphp

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 md:gap-8">
                @foreach($whyCards as $card)
                <div class="bg-white rounded-2xl p-7 shadow-md hover:shadow-xl transition-all duration-300 hover:-translate-y-1 border border-gray-100">
                    <div class="w-14 h-14 rounded-xl bg-brand/10 text-brand flex items-center justify-center mb-5">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            {!! $card['icon'] !!}
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">{{ $card['title'] }}</h3>
                    <p class="text-gray-600 text-sm leading-relaxed">{{ $card['desc'] }}</p>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- 3. PRODUK UNGGULAN (INTERACTIVE SPLIT SHOWCASE DESKTOP + CARDS MOBILE) -->
    <section id="produk" class="py-16 md:py-24 bg-white">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            <div class="mb-10 md:mb-14 text-center">
                <h2 class="text-3xl md:text-4xl lg:text-5xl font-bold text-gray-900 mb-4">
                    Produk Unggulan Kami
                </h2>
                <p class="text-base md:text-xl text-gray-600 max-w-3xl mx-auto">
                    Pilih produk sesuai kebutuhan Anda — klik untuk melihat fitur lengkap atau konsultasi langsung via WhatsApp
                </p>

                @if($categories->count() > 1)
                <div class="flex flex-wrap items-center justify-center gap-2 mt-7" id="category-filters">
                    <button type="button" data-category="all" class="cat-btn px-4 py-2 rounded-full text-sm font-semibold bg-brand text-white transition-all shadow-sm">
                        Semua Produk
                    </button>
                    @foreach($categories as $category)
                    <button type="button" data-category="{{ $category }}" class="cat-btn px-4 py-2 rounded-full text-sm font-semibold bg-gray-100 text-gray-700 hover:bg-gray-200 transition-all">
                        {{ $category }}
                    </button>
                    @endforeach
                </div>
                @endif
            </div>

            @if($products->isEmpty())
                <div class="text-center py-12 bg-gray-50 rounded-2xl border border-dashed border-gray-300">
                    <p class="text-gray-500">Belum ada produk yang ditampilkan. Tambahkan produk melalui panel Admin.</p>
                </div>
            @else
                <!-- DESKTOP: Romtech-style Interactive Split Showcase -->
                <div class="hidden lg:block">
                    <div class="flex gap-10 items-start">
                        <!-- Left: Product Tabs List -->
                        <div class="w-5/12 space-y-3" id="desktop-product-tabs">
                            @foreach($products as $index => $product)
                            <button type="button"
                                class="product-tab w-full text-left p-5 rounded-xl transition-all duration-300 border-2 border-gray-100 hover:border-brand/40 bg-white group cursor-pointer {{ $index === 0 ? 'active' : '' }}"
                                data-product-id="{{ $product->id }}"
                                data-category="{{ $product->category ?? '' }}">
                                <div class="flex items-center gap-4">
                                    <div class="product-tab-icon w-12 h-12 rounded-xl bg-gray-100 flex items-center justify-center flex-shrink-0 transition-all duration-300 group-hover:bg-brand">
                                        <span class="product-tab-number font-bold text-gray-600 group-hover:text-white transition-colors">
                                            {{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}
                                        </span>
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <div class="flex items-center gap-2 flex-wrap">
                                            <h3 class="product-tab-title font-bold text-gray-900 group-hover:text-brand transition-colors truncate">
                                                {{ $product->name }}
                                            </h3>
                                            @if($product->badge)
                                            <span class="px-2 py-0.5 text-[11px] font-bold rounded-full bg-brand/10 text-brand">
                                                {{ $product->badge }}
                                            </span>
                                            @endif
                                        </div>
                                        <p class="text-sm text-gray-500 mt-1 line-clamp-2">
                                            {{ $product->short_description }}
                                        </p>
                                        @if($product->formatted_price)
                                        <div class="mt-2 flex items-center gap-2">
                                            <span class="text-sm font-bold text-brand">{{ $product->formatted_price }}</span>
                                            @if($product->formatted_original_price)
                                            <span class="text-xs text-gray-400 line-through">{{ $product->formatted_original_price }}</span>
                                            @endif
                                        </div>
                                        @endif
                                    </div>
                                    <svg class="product-tab-arrow w-5 h-5 text-gray-400 flex-shrink-0 transition-all" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                    </svg>
                                </div>
                            </button>
                            @endforeach
                        </div>

                        <!-- Right: Sticky Live Product Preview Panel -->
                        <div class="w-7/12 sticky top-24">
                            @foreach($products as $index => $product)
                            <div class="product-detail bg-white rounded-2xl border border-gray-100 shadow-xl overflow-hidden {{ $index === 0 ? '' : 'hidden' }}"
                                 data-product-id="{{ $product->id }}">
                                <div class="relative bg-gray-50 aspect-[16/10] overflow-hidden">
                                    <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
                                    @if($product->badge)
                                    <span class="absolute top-4 left-4 px-3.5 py-1.5 rounded-full bg-brand text-white text-xs font-bold shadow-md">
                                        {{ $product->badge }}
                                    </span>
                                    @endif
                                    @if($product->discount_percent)
                                    <span class="absolute top-4 right-4 px-3 py-1.5 rounded-full bg-red-500 text-white text-xs font-bold shadow-md">
                                        Hemat {{ $product->discount_percent }}%
                                    </span>
                                    @endif
                                </div>

                                <div class="p-7">
                                    <div class="flex items-start justify-between gap-4 mb-3">
                                        <div>
                                            @if($product->category)
                                            <span class="text-xs font-semibold uppercase tracking-wider text-brand">{{ $product->category }}</span>
                                            @endif
                                            <h3 class="text-2xl font-bold text-gray-900 mt-0.5">{{ $product->name }}</h3>
                                        </div>
                                        <div class="text-right flex-shrink-0">
                                            @if($product->formatted_price)
                                                <div class="text-2xl font-extrabold text-brand">{{ $product->formatted_price }}</div>
                                                @if($product->formatted_original_price)
                                                <div class="text-sm text-gray-400 line-through">{{ $product->formatted_original_price }}</div>
                                                @endif
                                            @else
                                                <div class="text-sm font-bold text-brand bg-brand/10 px-3 py-1.5 rounded-lg">Hubungi untuk Harga</div>
                                            @endif
                                        </div>
                                    </div>

                                    <p class="text-gray-600 text-sm leading-relaxed mb-5">{{ $product->short_description }}</p>

                                    @if(!empty($product->features))
                                    <div class="bg-gray-50 rounded-xl p-5 mb-6">
                                        <p class="text-sm font-bold text-gray-900 mb-3">Fitur Utama:</p>
                                        <ul class="grid grid-cols-1 gap-2">
                                            @foreach($product->features as $feat)
                                            <li class="flex items-start gap-2.5 text-sm text-gray-700">
                                                <svg class="w-4 h-4 text-brand mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                                                </svg>
                                                <span>{{ $feat }}</span>
                                            </li>
                                            @endforeach
                                        </ul>
                                    </div>
                                    @endif

                                    <div class="flex items-center gap-3">
                                        <a href="{{ route('whatsapp.redirect', ['product' => $product->id]) }}"
                                           target="_blank" rel="noopener noreferrer"
                                           data-wa-track data-wa-product="{{ $product->name }}" data-wa-value="{{ $product->price ?? 0 }}"
                                           class="flex-1 inline-flex items-center justify-center gap-2 px-6 py-3.5 rounded-xl bg-[#25D366] hover:bg-[#1ebe5d] text-white font-bold shadow-lg shadow-green-500/20 transition-all duration-200 hover:-translate-y-0.5">
                                            @include('landing.partials.wa-icon', ['class' => 'w-5 h-5'])
                                            <span>Saya Mau {{ $product->name }}</span>
                                        </a>
                                        <a href="{{ route('landing.product', $product->slug) }}"
                                           class="inline-flex items-center justify-center gap-1.5 px-5 py-3.5 rounded-xl border-2 border-brand text-brand hover:bg-brand hover:text-white font-semibold transition-all duration-200">
                                            <span>Detail</span>
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                                            </svg>
                                        </a>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <!-- MOBILE / TABLET: Vertical Product Cards -->
                <div class="lg:hidden grid grid-cols-1 md:grid-cols-2 gap-6" id="mobile-product-cards">
                    @foreach($products as $product)
                    <div class="mobile-product-card bg-white rounded-2xl shadow-lg border border-gray-100 overflow-hidden flex flex-col"
                         data-category="{{ $product->category ?? '' }}">
                        <div class="relative bg-gray-50 aspect-[4/3] overflow-hidden">
                            <img src="{{ $product->image_url }}" alt="{{ $product->name }}" loading="lazy" class="w-full h-full object-cover">
                            @if($product->badge)
                            <span class="absolute top-3 left-3 px-3 py-1 rounded-full bg-brand text-white text-xs font-bold shadow">
                                {{ $product->badge }}
                            </span>
                            @endif
                            @if($product->discount_percent)
                            <span class="absolute top-3 right-3 px-2.5 py-1 rounded-full bg-red-500 text-white text-xs font-bold shadow">
                                -{{ $product->discount_percent }}%
                            </span>
                            @endif
                        </div>

                        <div class="p-6 flex-1 flex flex-col">
                            @if($product->category)
                            <span class="text-xs font-semibold uppercase tracking-wider text-brand">{{ $product->category }}</span>
                            @endif
                            <h3 class="text-xl font-bold text-gray-900 mt-1 mb-2">{{ $product->name }}</h3>

                            @if($product->formatted_price)
                            <div class="flex items-baseline gap-2 mb-3">
                                <span class="text-xl font-extrabold text-brand">{{ $product->formatted_price }}</span>
                                @if($product->formatted_original_price)
                                <span class="text-sm text-gray-400 line-through">{{ $product->formatted_original_price }}</span>
                                @endif
                            </div>
                            @endif

                            <p class="text-gray-600 text-sm mb-4">{{ $product->short_description }}</p>

                            @if(!empty($product->features))
                            <div class="mb-6 flex-1">
                                <p class="text-xs font-bold uppercase tracking-wider text-brand mb-2">Fitur Utama:</p>
                                <ul class="space-y-1.5">
                                    @foreach($product->features as $feat)
                                    <li class="flex items-start gap-2 text-sm text-gray-600">
                                        <svg class="w-4 h-4 text-brand mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                                        </svg>
                                        <span>{{ $feat }}</span>
                                    </li>
                                    @endforeach
                                </ul>
                            </div>
                            @endif

                            <div class="flex flex-col gap-2.5 mt-auto">
                                <a href="{{ route('whatsapp.redirect', ['product' => $product->id]) }}"
                                   target="_blank" rel="noopener noreferrer"
                                   data-wa-track data-wa-product="{{ $product->name }}" data-wa-value="{{ $product->price ?? 0 }}"
                                   class="w-full inline-flex items-center justify-center gap-2 px-5 py-3 rounded-xl bg-[#25D366] hover:bg-[#1ebe5d] text-white font-bold shadow">
                                    @include('landing.partials.wa-icon', ['class' => 'w-5 h-5'])
                                    <span>Konsultasi Gratis</span>
                                </a>
                                <a href="{{ route('landing.product', $product->slug) }}"
                                   class="w-full inline-flex items-center justify-center gap-1.5 px-5 py-2.5 rounded-xl border border-brand text-brand hover:bg-brand hover:text-white text-sm font-semibold transition-colors">
                                    <span>Lihat Detail Produk</span>
                                </a>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    <!-- 4. PORTOFOLIO / DOKUMENTASI PEMASANGAN -->
    @if($portfolios->count() > 0)
    <section id="portofolio" class="py-16 md:py-24 bg-gray-50">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            <div class="mb-12 md:mb-16 text-center">
                <h2 class="text-3xl md:text-4xl lg:text-5xl font-bold text-gray-900 mb-4">
                    Dokumentasi Pemasangan &amp; Produk
                </h2>
                <p class="text-base md:text-xl text-gray-600 max-w-3xl mx-auto">
                    Telah dipercaya oleh berbagai instansi, klinik, rumah sakit, sekolah, bisnis, dan tempat ibadah
                </p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                @foreach($portfolios as $item)
                <div class="portfolio-item group relative overflow-hidden rounded-2xl shadow-md hover:shadow-2xl transition-all duration-300 cursor-pointer bg-white aspect-[4/3]"
                     data-src="{{ $item->image_url }}"
                     data-title="{{ $item->title }}"
                     data-location="{{ $item->location ?? '' }}">
                    <img src="{{ $item->image_url }}" alt="{{ $item->title }}" loading="lazy"
                         class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105">
                    <div class="absolute inset-0 bg-gradient-to-t from-gray-900/80 via-gray-900/20 to-transparent flex flex-col justify-end p-5">
                        <h3 class="text-white font-bold text-base leading-snug">{{ $item->title }}</h3>
                        @if($item->location)
                        <p class="text-gray-200 text-xs mt-1">{{ $item->location }}</p>
                        @endif
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    <!-- 5. TESTIMONI PELANGGAN -->
    @if($testimonials->count() > 0)
    <section id="testimoni" class="py-16 md:py-24 bg-white">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            <div class="mb-12 md:mb-16 text-center">
                <h2 class="text-3xl md:text-4xl lg:text-5xl font-bold text-gray-900 mb-4">
                    Apa Kata Pelanggan Kami?
                </h2>
                <p class="text-base md:text-xl text-gray-600 max-w-3xl mx-auto">
                    Kepercayaan dan kepuasan pelanggan adalah prioritas utama kami
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 md:gap-8 mb-14">
                @foreach($testimonials as $review)
                <div class="bg-gray-50 rounded-2xl p-7 border border-gray-100 shadow-sm hover:shadow-lg transition-all duration-300 flex flex-col">
                    <div class="flex items-center gap-1 text-yellow-400 mb-4">
                        @for($i = 1; $i <= 5; $i++)
                        <svg class="w-5 h-5 {{ $i <= $review->rating ? 'fill-current' : 'text-gray-300 fill-current' }}" viewBox="0 0 20 20">
                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                        </svg>
                        @endfor
                    </div>

                    <p class="text-gray-700 leading-relaxed mb-6 flex-1 italic">"{{ $review->content }}"</p>

                    <div class="pt-4 border-t border-gray-200 flex items-center justify-between gap-3">
                        <div>
                            <p class="font-bold text-gray-900">{{ $review->customer_name }}</p>
                            @if($review->customer_role)
                            <p class="text-xs text-gray-500">{{ $review->customer_role }}</p>
                            @endif
                        </div>
                        @if($review->source_url)
                        <a href="{{ $review->source_url }}" target="_blank" rel="noopener noreferrer" class="text-xs font-semibold text-brand hover:underline">
                            Lihat Review &rarr;
                        </a>
                        @endif
                    </div>
                </div>
                @endforeach
            </div>

            <!-- Mid-Page Conversion Banner -->
            <div class="bg-brand rounded-2xl p-8 md:p-10 text-center text-white shadow-xl shadow-brand/20">
                <h3 class="text-2xl md:text-3xl font-bold mb-3">Bergabunglah dengan Ratusan Pelanggan Puas Kami</h3>
                <p class="text-white/90 mb-6 max-w-2xl mx-auto">Butuh rekomendasi produk atau penawaran harga khusus instansi? Tim kami siap merespons cepat via WhatsApp.</p>
                <a href="{{ $waGeneralUrl }}" target="_blank" rel="noopener noreferrer" data-wa-track data-wa-product="CTA Testimoni"
                   class="inline-flex items-center gap-2 px-7 py-3.5 rounded-xl bg-white text-brand hover:bg-gray-100 font-bold shadow-lg transition-all duration-200 hover:-translate-y-0.5">
                    @include('landing.partials.wa-icon', ['class' => 'w-5 h-5 text-[#25D366]'])
                    <span>Hubungi Kami Sekarang</span>
                </a>
            </div>
        </div>
    </section>
    @endif

    <!-- 6. KONTAK & FORM KONSULTASI CEPAT WHATSAPP -->
    <section id="kontak" class="py-16 md:py-24 bg-gray-50">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            <div class="mb-12 md:mb-16 text-center">
                <h2 class="text-3xl md:text-4xl lg:text-5xl font-bold text-gray-900 mb-4">
                    Diskusikan Kebutuhan Anda Sekarang!
                </h2>
                <p class="text-base md:text-xl text-gray-600 max-w-3xl mx-auto">
                    Hubungi kami untuk konsultasi gratis atau dapatkan penawaran terbaik untuk kebutuhan Anda
                </p>
            </div>

            <div class="grid lg:grid-cols-2 gap-8 md:gap-10 items-start">
                <!-- Contact Info Card -->
                <div class="bg-white rounded-2xl shadow-lg p-7 md:p-8 border border-gray-100 space-y-6">
                    <h3 class="text-2xl font-bold text-gray-900">Informasi Kontak</h3>

                    <div class="space-y-4">
                        <a href="{{ $waGeneralUrl }}" target="_blank" rel="noopener noreferrer" data-wa-track data-wa-product="Kontak WhatsApp"
                           class="flex items-start gap-4 p-4 rounded-xl hover:bg-gray-50 transition-colors group border border-gray-100">
                            <div class="w-12 h-12 bg-brand/10 rounded-xl flex items-center justify-center flex-shrink-0 text-brand group-hover:bg-brand group-hover:text-white transition-colors">
                                @include('landing.partials.wa-icon', ['class' => 'w-6 h-6'])
                            </div>
                            <div>
                                <p class="text-xs font-medium text-gray-500">WhatsApp (Fast Response)</p>
                                <p class="font-bold text-gray-900 text-lg">{{ $settings['whatsapp_display'] ?? $settings['whatsapp_number'] }}</p>
                                <p class="text-sm text-brand group-hover:underline">Klik untuk chat langsung &rarr;</p>
                            </div>
                        </a>

                        @if(!empty($settings['email']))
                        <a href="mailto:{{ $settings['email'] }}" class="flex items-start gap-4 p-4 rounded-xl hover:bg-gray-50 transition-colors group border border-gray-100">
                            <div class="w-12 h-12 bg-brand/10 rounded-xl flex items-center justify-center flex-shrink-0 text-brand group-hover:bg-brand group-hover:text-white transition-colors">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                </svg>
                            </div>
                            <div>
                                <p class="text-xs font-medium text-gray-500">Email</p>
                                <p class="font-bold text-gray-900">{{ $settings['email'] }}</p>
                                <p class="text-sm text-brand group-hover:underline">Kirim email kepada kami</p>
                            </div>
                        </a>
                        @endif

                        @if(!empty($settings['address']))
                        <a href="{{ $settings['maps_url'] ?: '#' }}" target="_blank" rel="noopener noreferrer" class="flex items-start gap-4 p-4 rounded-xl hover:bg-gray-50 transition-colors group border border-gray-100">
                            <div class="w-12 h-12 bg-brand/10 rounded-xl flex items-center justify-center flex-shrink-0 text-brand group-hover:bg-brand group-hover:text-white transition-colors">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                </svg>
                            </div>
                            <div>
                                <p class="text-xs font-medium text-gray-500">Alamat Workshop / Kantor</p>
                                <p class="font-bold text-gray-900">{{ $settings['address'] }}</p>
                                @if(!empty($settings['maps_url']))
                                <p class="text-sm text-brand group-hover:underline">Lihat lokasi di Google Maps</p>
                                @endif
                            </div>
                        </a>
                        @endif
                    </div>

                    @if(!empty($settings['operating_hours']))
                    <div class="pt-4 border-t border-gray-100">
                        <p class="text-sm font-bold text-gray-900 mb-1">Jam Operasional</p>
                        <p class="text-sm text-gray-600">{{ $settings['operating_hours'] }}</p>
                    </div>
                    @endif
                </div>

                <!-- Fast WhatsApp Inquiry Form (Great for Ads Conversion!) -->
                <div class="bg-white rounded-2xl shadow-lg p-7 md:p-8 border border-gray-100">
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-green-50 text-green-700 text-xs font-bold mb-3">
                        <span class="w-2 h-2 rounded-full bg-[#25D366]"></span>
                        Konsultasi Cepat via WhatsApp
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900 mb-2">Minta Penawaran Harga</h3>
                    <p class="text-sm text-gray-600 mb-6">Isi singkat data di bawah ini, pesan Anda langsung terhubung ke WhatsApp admin kami.</p>

                    <form id="quick-wa-form" class="space-y-4">
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1.5" for="wa_name">Nama / Instansi</label>
                            <input type="text" id="wa_name" required placeholder="Contoh: Budi - Klinik Sehat"
                                   class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-brand focus:ring-2 focus:ring-brand/20 outline-none transition">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1.5" for="wa_product">Produk yang Diminati</label>
                            <select id="wa_product"
                                    class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-brand focus:ring-2 focus:ring-brand/20 outline-none transition bg-white">
                                <option value="Konsultasi Umum">Konsultasi Umum / Tanya Produk</option>
                                @foreach($products as $p)
                                <option value="{{ $p->name }}" data-id="{{ $p->id }}">{{ $p->name }} @if($p->formatted_price)({{ $p->formatted_price }})@endif</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1.5" for="wa_city">Kota / Lokasi Pengiriman</label>
                            <input type="text" id="wa_city" placeholder="Contoh: Jakarta / Surabaya"
                                   class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-brand focus:ring-2 focus:ring-brand/20 outline-none transition">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1.5" for="wa_note">Catatan Tambahan (Opsional)</label>
                            <textarea id="wa_note" rows="2" placeholder="Jumlah unit atau spesifikasi khusus..."
                                      class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-brand focus:ring-2 focus:ring-brand/20 outline-none transition"></textarea>
                        </div>
                        <button type="submit"
                                class="w-full inline-flex items-center justify-center gap-2 px-6 py-3.5 rounded-xl bg-[#25D366] hover:bg-[#1ebe5d] text-white font-bold text-base shadow-lg shadow-green-500/20 transition-all hover:-translate-y-0.5">
                            @include('landing.partials.wa-icon', ['class' => 'w-5 h-5'])
                            <span>Kirim &amp; Chat via WhatsApp</span>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </section>
</main>

<!-- FOOTER -->
<footer class="bg-gray-900 text-white">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8 py-14">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-10 pb-10 border-b border-gray-800">
            <div>
                <h3 class="text-xl font-bold mb-1">{{ $brandName }}</h3>
                <p class="text-sm text-gray-400 mb-4">{{ $brandTagline }}</p>
                <p class="text-sm text-gray-400 leading-relaxed">{{ $settings['brand_description'] ?? '' }}</p>
            </div>
            <div>
                <h4 class="font-bold text-base mb-4">Navigasi</h4>
                <ul class="space-y-2.5 text-sm text-gray-400">
                    <li><a href="#beranda" class="hover:text-white transition-colors">Beranda</a></li>
                    <li><a href="#produk" class="hover:text-white transition-colors">Produk</a></li>
                    @if($portfolios->count() > 0)
                    <li><a href="#portofolio" class="hover:text-white transition-colors">Portofolio</a></li>
                    @endif
                    @if($testimonials->count() > 0)
                    <li><a href="#testimoni" class="hover:text-white transition-colors">Testimoni</a></li>
                    @endif
                    <li><a href="#kontak" class="hover:text-white transition-colors">Kontak</a></li>
                </ul>
            </div>
            <div>
                <h4 class="font-bold text-base mb-4">Kontak</h4>
                <ul class="space-y-2.5 text-sm text-gray-400">
                    <li>WhatsApp: {{ $settings['whatsapp_display'] ?? $settings['whatsapp_number'] }}</li>
                    @if(!empty($settings['email']))
                    <li>Email: {{ $settings['email'] }}</li>
                    @endif
                    @if(!empty($settings['address']))
                    <li>{{ $settings['address'] }}</li>
                    @endif
                </ul>
            </div>
        </div>
        <div class="pt-6 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-gray-500">
            <p>&copy; {{ date('Y') }} {{ $brandName }}. All Rights Reserved.</p>
            <a href="{{ route('admin.dashboard') }}" class="hover:text-gray-300 transition-colors">Admin Panel</a>
        </div>
    </div>
</footer>

<!-- Floating WhatsApp Button -->
<a href="{{ $waGeneralUrl }}" target="_blank" rel="noopener noreferrer" id="floating-whatsapp"
   data-wa-track data-wa-product="Floating WhatsApp"
   class="fixed bottom-6 right-6 w-14 h-14 bg-[#25D366] hover:bg-[#1ebe5d] text-white rounded-full shadow-2xl flex items-center justify-center transition-all duration-300 hover:scale-110 group z-50"
   aria-label="Chat via WhatsApp">
    @include('landing.partials.wa-icon', ['class' => 'w-7 h-7 relative z-10'])
    <span class="absolute inset-0 rounded-full bg-[#25D366] animate-ping opacity-30"></span>
    <span class="hidden sm:block absolute right-full mr-3 bg-gray-900 text-white px-3.5 py-2 rounded-lg text-xs font-semibold whitespace-nowrap opacity-0 group-hover:opacity-100 transition-opacity pointer-events-none shadow-lg">
        Chat via WhatsApp
    </span>
</a>

<!-- Back to Top -->
<button id="back-to-top" type="button"
        class="fixed bottom-24 right-7 w-11 h-11 bg-brand hover:bg-brand-dark text-white rounded-full shadow-lg flex items-center justify-center opacity-0 invisible transition-all duration-300 z-40"
        aria-label="Kembali ke atas">
    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15l7-7 7 7"></path>
    </svg>
</button>

<!-- Portfolio Lightbox Modal -->
<div id="lightbox-modal" class="fixed inset-0 z-[60] hidden bg-black/85 backdrop-blur-sm items-center justify-center p-4">
    <div class="relative max-w-4xl w-full">
        <button id="lightbox-close" type="button" class="absolute -top-12 right-0 text-white hover:text-gray-300 text-sm font-semibold flex items-center gap-1">
            <span>Tutup</span>
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
        </button>
        <img id="lightbox-img" src="" alt="" class="w-full max-h-[80vh] object-contain rounded-xl bg-black">
        <div class="mt-3 text-center text-white">
            <p id="lightbox-title" class="font-bold text-lg"></p>
            <p id="lightbox-location" class="text-sm text-gray-300"></p>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    // 1. Mobile Navigation Toggle
    const menuBtn = document.getElementById('mobile-menu-btn');
    const mobileMenu = document.getElementById('mobile-menu');
    const iconOpen = document.getElementById('menu-icon-open');
    const iconClose = document.getElementById('menu-icon-close');

    if (menuBtn && mobileMenu) {
        menuBtn.addEventListener('click', function () {
            mobileMenu.classList.toggle('hidden');
            iconOpen.classList.toggle('hidden');
            iconClose.classList.toggle('hidden');
        });
        document.querySelectorAll('.mobile-nav-link').forEach(function (link) {
            link.addEventListener('click', function () {
                mobileMenu.classList.add('hidden');
                iconOpen.classList.remove('hidden');
                iconClose.classList.add('hidden');
            });
        });
    }

    // 2. Desktop Product Tab Switcher
    const tabs = document.querySelectorAll('.product-tab');
    const details = document.querySelectorAll('.product-detail');

    function activateProduct(productId) {
        tabs.forEach(t => t.classList.toggle('active', t.dataset.productId === productId));
        details.forEach(d => d.classList.toggle('hidden', d.dataset.productId !== productId));
    }

    tabs.forEach(tab => {
        tab.addEventListener('click', function () {
            activateProduct(this.dataset.productId);
        });
    });

    // 3. Optional Category Filter
    const catBtns = document.querySelectorAll('.cat-btn');
    const mobileCards = document.querySelectorAll('.mobile-product-card');

    catBtns.forEach(btn => {
        btn.addEventListener('click', function () {
            const selected = this.dataset.category;
            catBtns.forEach(b => {
                const isActive = b === this;
                b.classList.toggle('bg-brand', isActive);
                b.classList.toggle('text-white', isActive);
                b.classList.toggle('bg-gray-100', !isActive);
                b.classList.toggle('text-gray-700', !isActive);
            });

            let firstVisibleId = null;
            tabs.forEach(tab => {
                const match = selected === 'all' || tab.dataset.category === selected;
                tab.classList.toggle('hidden', !match);
                if (match && !firstVisibleId) firstVisibleId = tab.dataset.productId;
            });
            if (firstVisibleId) activateProduct(firstVisibleId);

            mobileCards.forEach(card => {
                const match = selected === 'all' || card.dataset.category === selected;
                card.classList.toggle('hidden', !match);
            });
        });
    });

    // 4. Quick WhatsApp Form
    const quickForm = document.getElementById('quick-wa-form');
    if (quickForm) {
        quickForm.addEventListener('submit', function (e) {
            e.preventDefault();
            const name = document.getElementById('wa_name').value.trim();
            const productSelect = document.getElementById('wa_product');
            const productName = productSelect.value;
            const productId = productSelect.options[productSelect.selectedIndex]?.dataset?.id || '';
            const city = document.getElementById('wa_city').value.trim();
            const note = document.getElementById('wa_note').value.trim();

            let msg = `Halo {{ $brandName }}, saya ${name}.`;
            msg += `\nSaya tertarik dengan: ${productName}.`;
            if (city) msg += `\nLokasi/Kota: ${city}.`;
            if (note) msg += `\nCatatan: ${note}`;

            trackWhatsAppLead(productName, 0);

            const params = new URLSearchParams();
            if (productId) params.set('product', productId);
            params.set('text', msg);
            window.open(`{{ route('whatsapp.redirect') }}?${params.toString()}`, '_blank', 'noopener');
        });
    }

    // 5. Back to Top Button
    const backBtn = document.getElementById('back-to-top');
    if (backBtn) {
        window.addEventListener('scroll', function () {
            const show = window.scrollY > 400;
            backBtn.classList.toggle('opacity-0', !show);
            backBtn.classList.toggle('invisible', !show);
        });
        backBtn.addEventListener('click', function () {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });
    }

    // 6. Portfolio Lightbox
    const modal = document.getElementById('lightbox-modal');
    const modalImg = document.getElementById('lightbox-img');
    const modalTitle = document.getElementById('lightbox-title');
    const modalLoc = document.getElementById('lightbox-location');
    const modalClose = document.getElementById('lightbox-close');

    if (modal) {
        document.querySelectorAll('.portfolio-item').forEach(item => {
            item.addEventListener('click', function () {
                modalImg.src = this.dataset.src;
                modalTitle.textContent = this.dataset.title;
                modalLoc.textContent = this.dataset.location;
                modal.classList.remove('hidden');
                modal.classList.add('flex');
            });
        });
        const closeLightbox = () => {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        };
        modalClose.addEventListener('click', closeLightbox);
        modal.addEventListener('click', function (e) {
            if (e.target === modal) closeLightbox();
        });
    }
});
</script>
@endpush
