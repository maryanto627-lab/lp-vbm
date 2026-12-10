@extends('layouts.admin')

@section('title', 'Kelola Testimoni')
@section('page_title', 'Testimoni Pelanggan')

@section('content')
<div class="grid lg:grid-cols-12 gap-6 items-start">
    <!-- Add Testimonial Form -->
    <div class="lg:col-span-5 bg-white rounded-2xl p-6 border border-gray-100 shadow-sm">
        <h2 class="font-bold text-gray-900 mb-4 pb-3 border-b border-gray-100">Tambah Testimoni</h2>
        <form action="{{ route('admin.testimonials.store') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1.5" for="customer_name">Nama Pelanggan <span class="text-red-500">*</span></label>
                <input type="text" id="customer_name" name="customer_name" required value="{{ old('customer_name') }}"
                       placeholder="Contoh: dr. Hendra Wijaya"
                       class="w-full px-3.5 py-2.5 rounded-xl border border-gray-200 focus:border-brand focus:ring-2 focus:ring-brand/20 outline-none text-sm">
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1.5" for="customer_role">Jabatan / Instansi / Kota (Opsional)</label>
                <input type="text" id="customer_role" name="customer_role" value="{{ old('customer_role') }}"
                       placeholder="Contoh: Klinik Medika Surabaya"
                       class="w-full px-3.5 py-2.5 rounded-xl border border-gray-200 focus:border-brand focus:ring-2 focus:ring-brand/20 outline-none text-sm">
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1.5" for="rating">Rating Bintang</label>
                <select id="rating" name="rating" class="w-full px-3.5 py-2.5 rounded-xl border border-gray-200 bg-white text-sm">
                    <option value="5" selected>5 Bintang (Sangat Puas)</option>
                    <option value="4">4 Bintang</option>
                    <option value="3">3 Bintang</option>
                </select>
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1.5" for="content">Isi Ulasan <span class="text-red-500">*</span></label>
                <textarea id="content" name="content" rows="4" required placeholder="Tulis ulasan pelanggan..."
                          class="w-full px-3.5 py-2.5 rounded-xl border border-gray-200 focus:border-brand focus:ring-2 focus:ring-brand/20 outline-none text-sm">{{ old('content') }}</textarea>
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1.5" for="source_url">Link Sumber Review (Opsional, misal Google Maps)</label>
                <input type="url" id="source_url" name="source_url" value="{{ old('source_url') }}"
                       placeholder="https://maps.app.goo.gl/..."
                       class="w-full px-3.5 py-2.5 rounded-xl border border-gray-200 focus:border-brand focus:ring-2 focus:ring-brand/20 outline-none text-sm">
            </div>

            <button type="submit" class="w-full py-3 rounded-xl bg-brand hover:bg-brand-dark text-white font-bold text-sm shadow-sm transition">
                + Simpan Testimoni
            </button>
        </form>
    </div>

    <!-- Testimonials List -->
    <div class="lg:col-span-7 space-y-4">
        @forelse($testimonials as $item)
        <div class="bg-white rounded-2xl p-5 border border-gray-100 shadow-sm flex items-start justify-between gap-4">
            <div>
                <div class="flex items-center gap-1 text-yellow-400 mb-2">
                    @for($i = 1; $i <= $item->rating; $i++)
                    <svg class="w-4 h-4 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                    @endfor
                </div>
                <p class="text-sm text-gray-700 italic mb-2">"{{ $item->content }}"</p>
                <p class="text-sm font-bold text-gray-900">{{ $item->customer_name }} @if($item->customer_role)<span class="text-xs font-normal text-gray-500">— {{ $item->customer_role }}</span>@endif</p>
            </div>
            <form action="{{ route('admin.testimonials.destroy', $item) }}" method="POST" onsubmit="return confirm('Hapus testimoni ini?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="px-2.5 py-1.5 rounded-lg bg-red-50 hover:bg-red-600 text-red-600 hover:text-white text-xs font-bold transition">
                    Hapus
                </button>
            </form>
        </div>
        @empty
        <div class="bg-white rounded-2xl p-10 text-center border border-dashed border-gray-300 text-gray-500">
            Belum ada testimoni. Tambahkan ulasan pelanggan agar tingkat kepercayaan iklan semakin tinggi.
        </div>
        @endforelse
    </div>
</div>
@endsection
