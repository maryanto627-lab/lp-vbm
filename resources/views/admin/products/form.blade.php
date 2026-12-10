@extends('layouts.admin')

@php $isEdit = $product->exists; @endphp

@section('title', $isEdit ? 'Edit Produk' : 'Tambah Produk')
@section('page_title', $isEdit ? 'Edit Produk: ' . $product->name : 'Tambah Produk Baru')

@section('header_actions')
<a href="{{ route('admin.products.index') }}" class="px-4 py-2 rounded-xl border border-gray-200 bg-white hover:bg-gray-50 text-sm font-semibold text-gray-700">
    &larr; Kembali
</a>
@endsection

@section('content')
<form action="{{ $isEdit ? route('admin.products.update', $product) : route('admin.products.store') }}"
      method="POST" enctype="multipart/form-data" class="grid lg:grid-cols-12 gap-6">
    @csrf
    @if($isEdit)
        @method('PUT')
    @endif

    <!-- Left Main Fields -->
    <div class="lg:col-span-8 space-y-6">
        <div class="bg-white rounded-2xl p-6 border border-gray-100 shadow-sm space-y-5">
            <h2 class="font-bold text-gray-900 text-base border-b border-gray-100 pb-3">Informasi Utama Produk</h2>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1.5" for="name">Nama Produk <span class="text-red-500">*</span></label>
                <input type="text" id="name" name="name" value="{{ old('name', $product->name) }}" required
                       placeholder="Contoh: Voice Nurse Call Wireless"
                       class="w-full px-4 py-2.5 rounded-xl border border-gray-200 focus:border-brand focus:ring-2 focus:ring-brand/20 outline-none">
            </div>

            <div class="grid sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5" for="category">Kategori (Opsional)</label>
                    <input type="text" id="category" name="category" value="{{ old('category', $product->category) }}"
                           placeholder="Contoh: Kesehatan / Display LED"
                           class="w-full px-4 py-2.5 rounded-xl border border-gray-200 focus:border-brand focus:ring-2 focus:ring-brand/20 outline-none">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5" for="badge">Label / Badge Promo (Opsional)</label>
                    <input type="text" id="badge" name="badge" value="{{ old('badge', $product->badge) }}"
                           placeholder="Contoh: Terlaris / Promo / Garansi 1 Tahun"
                           class="w-full px-4 py-2.5 rounded-xl border border-gray-200 focus:border-brand focus:ring-2 focus:ring-brand/20 outline-none">
                </div>
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1.5" for="short_description">Deskripsi Singkat (Tampil di Daftar Produk) <span class="text-red-500">*</span></label>
                <textarea id="short_description" name="short_description" rows="2" required
                          placeholder="1-2 kalimat singkat yang langsung menarik minat pembeli..."
                          class="w-full px-4 py-2.5 rounded-xl border border-gray-200 focus:border-brand focus:ring-2 focus:ring-brand/20 outline-none">{{ old('short_description', $product->short_description) }}</textarea>
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1.5" for="features_text">Fitur Utama / Keunggulan (1 baris = 1 poin centang)</label>
                <textarea id="features_text" name="features_text" rows="5"
                          placeholder="Tanpa kabel - instalasi mudah&#10;Garansi resmi 1 tahun&#10;Kontrol mudah via HP Android&#10;Siap kirim seluruh Indonesia"
                          class="w-full px-4 py-2.5 rounded-xl border border-gray-200 focus:border-brand focus:ring-2 focus:ring-brand/20 outline-none font-mono text-sm">{{ old('features_text', $product->features_text) }}</textarea>
                <p class="text-xs text-gray-500 mt-1">Tulis setiap keunggulan di baris baru. Otomatis tampil sebagai daftar checklist rapi.</p>
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1.5" for="description">Deskripsi Lengkap (Tampil di Halaman Detail / Link Iklan)</label>
                <textarea id="description" name="description" rows="5"
                          placeholder="Jelaskan spesifikasi, cara pakai, paket penjualan, dan garansi untuk halaman landing iklan produk ini..."
                          class="w-full px-4 py-2.5 rounded-xl border border-gray-200 focus:border-brand focus:ring-2 focus:ring-brand/20 outline-none">{{ old('description', $product->description) }}</textarea>
            </div>
        </div>

        <!-- Harga & WhatsApp -->
        <div class="bg-white rounded-2xl p-6 border border-gray-100 shadow-sm space-y-5">
            <h2 class="font-bold text-gray-900 text-base border-b border-gray-100 pb-3">Harga &amp; Pengaturan Iklan / WhatsApp</h2>

            <div class="grid sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5" for="price">Harga Jual (Rp) — Opsional</label>
                    <input type="number" id="price" name="price" min="0" value="{{ old('price', $product->price) }}"
                           placeholder="Kosongkan jika ingin 'Hubungi Harga'"
                           class="w-full px-4 py-2.5 rounded-xl border border-gray-200 focus:border-brand focus:ring-2 focus:ring-brand/20 outline-none">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5" for="original_price">Harga Coret / Normal (Rp) — Opsional</label>
                    <input type="number" id="original_price" name="original_price" min="0" value="{{ old('original_price', $product->original_price) }}"
                           placeholder="Untuk menampilkan diskon promo"
                           class="w-full px-4 py-2.5 rounded-xl border border-gray-200 focus:border-brand focus:ring-2 focus:ring-brand/20 outline-none">
                </div>
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1.5" for="whatsapp_message">Teks Pesan Otomatis WhatsApp (Opsional)</label>
                <input type="text" id="whatsapp_message" name="whatsapp_message" value="{{ old('whatsapp_message', $product->whatsapp_message) }}"
                       placeholder="Default: Halo, saya mau konsultasi dan tanya harga tentang [Nama Produk]"
                       class="w-full px-4 py-2.5 rounded-xl border border-gray-200 focus:border-brand focus:ring-2 focus:ring-brand/20 outline-none">
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1.5" for="slug">Slug URL Link Iklan (Opsional)</label>
                <div class="flex items-center">
                    <span class="px-3 py-2.5 rounded-l-xl bg-gray-100 border border-r-0 border-gray-200 text-xs text-gray-500">/produk/</span>
                    <input type="text" id="slug" name="slug" value="{{ old('slug', $product->slug) }}"
                           placeholder="otomatis-dari-nama-produk"
                           class="flex-1 px-4 py-2.5 rounded-r-xl border border-gray-200 focus:border-brand focus:ring-2 focus:ring-brand/20 outline-none text-sm">
                </div>
            </div>
        </div>
    </div>

    <!-- Right Sidebar: Image & Publish -->
    <div class="lg:col-span-4 space-y-6">
        <div class="bg-white rounded-2xl p-6 border border-gray-100 shadow-sm space-y-4">
            <h2 class="font-bold text-gray-900 text-base border-b border-gray-100 pb-3">Foto Produk</h2>

            <div class="rounded-xl overflow-hidden bg-gray-50 border border-dashed border-gray-300 aspect-square flex items-center justify-center">
                <img id="image-preview" src="{{ $isEdit ? $product->image_url : asset('uploads/products/product-display.jpg') }}"
                     alt="Preview" class="w-full h-full object-cover">
            </div>

            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1.5">Upload Foto (JPG/PNG/WebP, maks 4MB)</label>
                <input type="file" name="image" id="image-input" accept="image/*"
                       class="block w-full text-xs text-gray-600 file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-brand/10 file:text-brand hover:file:bg-brand/20">
            </div>
        </div>

        <div class="bg-white rounded-2xl p-6 border border-gray-100 shadow-sm space-y-4">
            <h2 class="font-bold text-gray-900 text-base border-b border-gray-100 pb-3">Publikasi</h2>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1.5" for="sort_order">Urutan Tampil</label>
                <input type="number" id="sort_order" name="sort_order" value="{{ old('sort_order', $product->sort_order ?? 1) }}"
                       class="w-full px-4 py-2.5 rounded-xl border border-gray-200 focus:border-brand focus:ring-2 focus:ring-brand/20 outline-none">
                <p class="text-xs text-gray-500 mt-1">Angka lebih kecil tampil lebih atas (1, 2, 3...).</p>
            </div>

            <label class="flex items-center gap-3 p-3 rounded-xl bg-gray-50 cursor-pointer">
                <input type="checkbox" name="is_active" value="1" {{ old('is_active', $product->is_active ?? true) ? 'checked' : '' }}
                       class="w-5 h-5 rounded border-gray-300 text-brand focus:ring-brand">
                <div>
                    <p class="text-sm font-bold text-gray-900">Tampilkan di Website</p>
                    <p class="text-xs text-gray-500">Nonaktifkan jika produk sedang disembunyikan</p>
                </div>
            </label>

            <button type="submit"
                    class="w-full py-3.5 rounded-xl bg-brand hover:bg-brand-dark text-white font-bold shadow-lg shadow-brand/25 transition">
                {{ $isEdit ? 'Simpan Perubahan' : 'Simpan & Tampilkan Produk' }}
            </button>
        </div>
    </div>
</form>
@endsection

@push('scripts')
<script>
    const input = document.getElementById('image-input');
    const preview = document.getElementById('image-preview');
    if (input && preview) {
        input.addEventListener('change', function () {
            const file = this.files[0];
            if (file) {
                preview.src = URL.createObjectURL(file);
            }
        });
    }
</script>
@endpush
