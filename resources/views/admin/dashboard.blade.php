@extends('layouts.admin')

@section('title', 'Dashboard')
@section('page_title', 'Dashboard Ringkas')

@section('header_actions')
<a href="{{ route('admin.products.create') }}"
   class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-brand hover:bg-brand-dark text-white text-sm font-bold shadow-sm transition">
    <span>+ Tambah Produk</span>
</a>
@endsection

@section('content')
<!-- Stats Grid -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-8">
    <div class="bg-white rounded-2xl p-5 border border-gray-100 shadow-sm">
        <p class="text-xs font-semibold uppercase tracking-wider text-gray-500">Produk Aktif</p>
        <p class="text-3xl font-extrabold text-gray-900 mt-2">{{ $activeProducts }} <span class="text-sm font-normal text-gray-400">/ {{ $totalProducts }}</span></p>
        <a href="{{ route('admin.products.index') }}" class="inline-block text-xs font-semibold text-brand mt-3 hover:underline">Kelola Produk &rarr;</a>
    </div>

    <div class="bg-white rounded-2xl p-5 border border-gray-100 shadow-sm">
        <p class="text-xs font-semibold uppercase tracking-wider text-gray-500">Total Klik WhatsApp</p>
        <p class="text-3xl font-extrabold text-green-600 mt-2">{{ number_format($totalWaClicks) }}</p>
        <p class="text-xs text-gray-500 mt-3">Konversi dari tombol WA</p>
    </div>

    <div class="bg-white rounded-2xl p-5 border border-gray-100 shadow-sm">
        <p class="text-xs font-semibold uppercase tracking-wider text-gray-500">Views Halaman Iklan</p>
        <p class="text-3xl font-extrabold text-brand mt-2">{{ number_format($totalProductViews) }}</p>
        <p class="text-xs text-gray-500 mt-3">Kunjungan link `/produk/...`</p>
    </div>

    <div class="bg-white rounded-2xl p-5 border border-gray-100 shadow-sm">
        <p class="text-xs font-semibold uppercase tracking-wider text-gray-500">Portofolio &amp; Testimoni</p>
        <p class="text-3xl font-extrabold text-gray-900 mt-2">{{ $totalPortfolios }} <span class="text-sm font-normal text-gray-400">/ {{ $totalTestimonials }}</span></p>
        <a href="{{ route('admin.settings.edit') }}" class="inline-block text-xs font-semibold text-brand mt-3 hover:underline">Atur Pixel &amp; WA &rarr;</a>
    </div>
</div>

<!-- Ad Tip Box -->
<div class="bg-blue-50 border border-brand/20 rounded-2xl p-5 mb-8 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
    <div>
        <p class="font-bold text-gray-900 text-sm">Siap untuk Meta Ads / Google Ads / TikTok Ads!</p>
        <p class="text-xs sm:text-sm text-gray-600 mt-1">Setiap produk punya halaman khusus (<strong>/produk/nama-produk</strong>) yang bisa langsung dipakai sebagai link tujuan iklan. Pasang Meta Pixel atau Google Tag di menu <strong>Pengaturan &amp; Iklan</strong>.</p>
    </div>
    <a href="{{ route('admin.settings.edit') }}#tracking" class="flex-shrink-0 px-4 py-2.5 rounded-xl bg-brand text-white text-xs font-bold hover:bg-brand-dark text-center">
        Pasang Pixel Iklan
    </a>
</div>

<!-- Products Quick Table -->
<div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
    <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
        <h2 class="font-bold text-gray-900">Daftar Produk &amp; Link Iklan</h2>
        <a href="{{ route('admin.products.index') }}" class="text-xs font-semibold text-brand hover:underline">Lihat Semua &rarr;</a>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="bg-gray-50 text-gray-500 text-xs uppercase">
                <tr>
                    <th class="px-6 py-3">Produk</th>
                    <th class="px-4 py-3">Harga</th>
                    <th class="px-4 py-3 text-center">Views</th>
                    <th class="px-4 py-3 text-center">Klik WA</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-6 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($topProducts as $product)
                <tr class="hover:bg-gray-50/70">
                    <td class="px-6 py-3.5">
                        <div class="flex items-center gap-3">
                            <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="w-11 h-11 rounded-lg object-cover border border-gray-100 flex-shrink-0">
                            <div>
                                <p class="font-bold text-gray-900">{{ $product->name }}</p>
                                <p class="text-xs text-gray-500">/produk/{{ $product->slug }}</p>
                            </div>
                        </div>
                    </td>
                    <td class="px-4 py-3.5 font-semibold text-gray-700">
                        {{ $product->formatted_price ?? 'Konsultasi' }}
                    </td>
                    <td class="px-4 py-3.5 text-center font-semibold text-gray-700">{{ $product->views_count }}</td>
                    <td class="px-4 py-3.5 text-center font-bold text-green-600">{{ $product->wa_clicks }}</td>
                    <td class="px-4 py-3.5">
                        <span class="px-2.5 py-1 rounded-full text-xs font-bold {{ $product->is_active ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-500' }}">
                            {{ $product->is_active ? 'Aktif' : 'Draft' }}
                        </span>
                    </td>
                    <td class="px-6 py-3.5 text-right whitespace-nowrap space-x-2">
                        <button type="button" onclick="copyAdLink('{{ route('landing.product', $product->slug) }}', this)"
                                class="px-2.5 py-1.5 rounded-lg bg-gray-100 hover:bg-gray-200 text-gray-700 text-xs font-semibold">
                            Salin Link
                        </button>
                        <a href="{{ route('admin.products.edit', $product) }}"
                           class="px-2.5 py-1.5 rounded-lg bg-brand/10 hover:bg-brand text-brand hover:text-white text-xs font-semibold transition">
                            Edit
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-6 py-10 text-center text-gray-500">
                        Belum ada produk. <a href="{{ route('admin.products.create') }}" class="text-brand font-bold hover:underline">Tambah produk pertama Anda</a>.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
