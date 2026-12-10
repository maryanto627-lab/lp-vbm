@extends('layouts.public')

@section('title', $product->name . ' - ' . ($settings['brand_name'] ?? 'VBM Tech'))
@section('meta_description', $product->short_description)
@section('og_image', $product->image_url)

@section('content')
@php
    $brandName = $settings['brand_name'] ?? 'VBM Tech Indonesia';
    $waUrl = route('whatsapp.redirect', ['product' => $product->id]);
@endphp

<!-- Simple Ad-Focused Topbar -->
<header class="sticky top-0 z-40 bg-white/95 backdrop-blur border-b border-gray-100">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
        <a href="{{ route('landing.home') }}" class="flex items-center gap-2.5 group">
            <div class="h-9 w-9 rounded-lg bg-brand text-white flex items-center justify-center font-extrabold">
                {{ strtoupper(substr($brandName, 0, 1)) }}
            </div>
            <div class="leading-tight">
                <span class="font-bold text-gray-900 text-sm sm:text-base block">{{ $brandName }}</span>
                <span class="text-xs text-gray-500 block">&larr; Semua Produk</span>
            </div>
        </a>

        <a href="{{ $waUrl }}" target="_blank" rel="noopener noreferrer"
           data-wa-track data-wa-product="{{ $product->name }}" data-wa-value="{{ $product->price ?? 0 }}"
           class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-[#25D366] hover:bg-[#1ebe5d] text-white text-sm font-bold shadow-sm">
            @include('landing.partials.wa-icon', ['class' => 'w-4 h-4'])
            <span>Pesan via WA</span>
        </a>
    </div>
</header>

<main class="pb-24 md:pb-16">
    <!-- Product Hero Section (High-Converting Ad Landing View) -->
    <section class="py-10 md:py-16 bg-gradient-to-b from-gray-50 to-white">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid lg:grid-cols-12 gap-8 lg:gap-12 items-start">
                <!-- Left: Product Image -->
                <div class="lg:col-span-6">
                    <div class="relative rounded-2xl overflow-hidden bg-white shadow-xl border border-gray-100">
                        <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="w-full aspect-square object-cover">
                        @if($product->badge)
                        <span class="absolute top-4 left-4 px-3.5 py-1.5 rounded-full bg-brand text-white text-xs font-bold shadow">
                            {{ $product->badge }}
                        </span>
                        @endif
                        @if($product->discount_percent)
                        <span class="absolute top-4 right-4 px-3.5 py-1.5 rounded-full bg-red-500 text-white text-xs font-bold shadow">
                            Hemat {{ $product->discount_percent }}%
                        </span>
                        @endif
                    </div>

                    <!-- Trust Strip -->
                    <div class="grid grid-cols-3 gap-3 mt-4">
                        @foreach(['hero_badge_1', 'hero_badge_2', 'hero_badge_3'] as $bKey)
                        @if(!empty($settings[$bKey]))
                        <div class="bg-white rounded-xl p-3 border border-gray-100 shadow-sm text-center">
                            <svg class="w-5 h-5 text-brand mx-auto mb-1" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                            </svg>
                            <p class="text-xs font-semibold text-gray-700 leading-tight">{{ $settings[$bKey] }}</p>
                        </div>
                        @endif
                        @endforeach
                    </div>
                </div>

                <!-- Right: Offer, Features & Direct WhatsApp Conversion -->
                <div class="lg:col-span-6">
                    @if($product->category)
                    <span class="inline-block px-3 py-1 rounded-full bg-brand/10 text-brand text-xs font-bold uppercase tracking-wider mb-3">
                        {{ $product->category }}
                    </span>
                    @endif

                    <h1 class="text-3xl sm:text-4xl font-extrabold text-gray-900 leading-tight mb-4">
                        {{ $product->name }}
                    </h1>

                    <!-- Price Callout -->
                    <div class="bg-blue-50/70 border border-brand/20 rounded-2xl p-5 mb-6">
                        @if($product->formatted_price)
                            <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">Harga Penawaran</p>
                            <div class="flex items-baseline gap-3 flex-wrap">
                                <span class="text-3xl sm:text-4xl font-extrabold text-brand">{{ $product->formatted_price }}</span>
                                @if($product->formatted_original_price)
                                <span class="text-lg text-gray-400 line-through">{{ $product->formatted_original_price }}</span>
                                @endif
                            </div>
                        @else
                            <p class="text-lg font-bold text-brand">Konsultasi Gratis &amp; Penawaran Harga Terbaik</p>
                            <p class="text-sm text-gray-600 mt-1">Harga menyesuaikan spesifikasi &amp; kebutuhan lokasi Anda.</p>
                        @endif
                    </div>

                    <p class="text-gray-700 text-base leading-relaxed mb-6">
                        {{ $product->short_description }}
                    </p>

                    @if(!empty($product->features))
                    <div class="mb-7">
                        <h2 class="text-base font-bold text-gray-900 mb-3">Keunggulan &amp; Fitur Utama:</h2>
                        <ul class="space-y-2.5">
                            @foreach($product->features as $feat)
                            <li class="flex items-start gap-3 text-gray-700">
                                <svg class="w-5 h-5 text-brand mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                </svg>
                                <span>{{ $feat }}</span>
                            </li>
                            @endforeach
                        </ul>
                    </div>
                    @endif

                    <!-- Primary WhatsApp CTA -->
                    <div class="space-y-3 mb-8">
                        <a href="{{ $waUrl }}" target="_blank" rel="noopener noreferrer"
                           data-wa-track data-wa-product="{{ $product->name }}" data-wa-value="{{ $product->price ?? 0 }}"
                           class="w-full inline-flex items-center justify-center gap-2.5 px-7 py-4 rounded-xl bg-[#25D366] hover:bg-[#1ebe5d] text-white font-extrabold text-lg shadow-lg shadow-green-500/25 transition-all hover:-translate-y-0.5">
                            @include('landing.partials.wa-icon', ['class' => 'w-6 h-6'])
                            <span>Pesan / Konsultasi via WhatsApp</span>
                        </a>
                        <p class="text-center text-xs text-gray-500">Respon cepat oleh tim kami &bull; Konsultasi gratis tanpa syarat</p>
                    </div>

                    @if($product->description)
                    <div class="border-t border-gray-200 pt-6">
                        <h2 class="text-lg font-bold text-gray-900 mb-3">Deskripsi Lengkap</h2>
                        <div class="text-gray-600 text-sm sm:text-base leading-relaxed space-y-3 whitespace-pre-line">{{ $product->description }}</div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonials Mini Strip -->
    @if($testimonials->count() > 0)
    <section class="py-12 bg-gray-50 border-t border-gray-100">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-2xl font-bold text-center text-gray-900 mb-8">Dipercaya Pelanggan di Berbagai Kota</h2>
            <div class="grid md:grid-cols-3 gap-5">
                @foreach($testimonials as $review)
                <div class="bg-white rounded-xl p-5 shadow-sm border border-gray-100">
                    <div class="flex text-yellow-400 mb-2">
                        @for($i = 1; $i <= $review->rating; $i++)
                        <svg class="w-4 h-4 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                        @endfor
                    </div>
                    <p class="text-sm text-gray-700 italic mb-3">"{{ $review->content }}"</p>
                    <p class="text-xs font-bold text-gray-900">{{ $review->customer_name }} @if($review->customer_role)<span class="font-normal text-gray-500">— {{ $review->customer_role }}</span>@endif</p>
                </div>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    <!-- Other Products -->
    @if($otherProducts->count() > 0)
    <section class="py-12 bg-white">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-2xl font-bold text-gray-900 mb-6">Produk Lainnya</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                @foreach($otherProducts as $item)
                <a href="{{ route('landing.product', $item->slug) }}" class="group bg-white rounded-xl border border-gray-100 shadow-sm hover:shadow-lg overflow-hidden transition-all">
                    <div class="aspect-[4/3] bg-gray-50 overflow-hidden">
                        <img src="{{ $item->image_url }}" alt="{{ $item->name }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                    </div>
                    <div class="p-4">
                        <h3 class="font-bold text-gray-900 group-hover:text-brand text-sm mb-1">{{ $item->name }}</h3>
                        <p class="text-xs font-bold text-brand">{{ $item->formatted_price ?? 'Hubungi untuk Harga' }}</p>
                    </div>
                </a>
                @endforeach
            </div>
        </div>
    </section>
    @endif
</main>

<!-- Sticky Mobile Bottom CTA Bar (Crucial for Mobile Ads Traffic) -->
<div class="md:hidden fixed bottom-0 inset-x-0 z-50 bg-white border-t border-gray-200 px-4 py-3 shadow-2xl flex items-center justify-between gap-3">
    <div class="min-w-0">
        <p class="text-xs text-gray-500 truncate">{{ $product->name }}</p>
        <p class="text-base font-extrabold text-brand truncate">{{ $product->formatted_price ?? 'Konsultasi Harga' }}</p>
    </div>
    <a href="{{ $waUrl }}" target="_blank" rel="noopener noreferrer"
       data-wa-track data-wa-product="{{ $product->name }}" data-wa-value="{{ $product->price ?? 0 }}"
       class="flex-shrink-0 inline-flex items-center gap-2 px-5 py-3 rounded-xl bg-[#25D366] text-white font-bold text-sm shadow">
        @include('landing.partials.wa-icon', ['class' => 'w-5 h-5'])
        <span>Chat WhatsApp</span>
    </a>
</div>
@endsection

@push('scripts')
@if(!empty($settings['meta_pixel_id']))
<script>
    if (typeof fbq === 'function') {
        fbq('track', 'ViewContent', {
            content_name: @json($product->name),
            content_ids: [@json((string) $product->id)],
            content_type: 'product',
            currency: 'IDR',
            value: {{ $product->price ?? 0 }}
        });
    }
</script>
@endif
@endpush
