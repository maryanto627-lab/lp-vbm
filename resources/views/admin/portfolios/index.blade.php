@extends('layouts.admin')

@section('title', 'Kelola Portofolio')
@section('page_title', 'Portofolio / Dokumentasi Pemasangan')

@section('content')
<div class="grid lg:grid-cols-12 gap-6 items-start">
    <!-- Add Portfolio Form -->
    <div class="lg:col-span-4 bg-white rounded-2xl p-6 border border-gray-100 shadow-sm">
        <h2 class="font-bold text-gray-900 mb-4 pb-3 border-b border-gray-100">Tambah Foto Dokumentasi</h2>
        <form action="{{ route('admin.portfolios.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1.5" for="title">Judul Kegiatan / Produk <span class="text-red-500">*</span></label>
                <input type="text" id="title" name="title" required value="{{ old('title') }}"
                       placeholder="Contoh: Pemasangan Nurse Call 16 Bed"
                       class="w-full px-3.5 py-2.5 rounded-xl border border-gray-200 focus:border-brand focus:ring-2 focus:ring-brand/20 outline-none text-sm">
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1.5" for="location">Instansi / Lokasi (Opsional)</label>
                <input type="text" id="location" name="location" value="{{ old('location') }}"
                       placeholder="Contoh: Klinik Sehat Jakarta"
                       class="w-full px-3.5 py-2.5 rounded-xl border border-gray-200 focus:border-brand focus:ring-2 focus:ring-brand/20 outline-none text-sm">
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1.5" for="image">Foto Dokumentasi <span class="text-red-500">*</span></label>
                <input type="file" id="image" name="image" required accept="image/*"
                       class="block w-full text-xs text-gray-600 file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-brand/10 file:text-brand hover:file:bg-brand/20">
                <p class="text-[11px] text-gray-500 mt-1">Format JPG/PNG/WebP, maksimal 4MB.</p>
            </div>

            <button type="submit" class="w-full py-3 rounded-xl bg-brand hover:bg-brand-dark text-white font-bold text-sm shadow-sm transition">
                + Upload Foto Portofolio
            </button>
        </form>
    </div>

    <!-- Gallery Grid -->
    <div class="lg:col-span-8">
        @if($portfolios->isEmpty())
        <div class="bg-white rounded-2xl p-10 text-center border border-dashed border-gray-300 text-gray-500">
            Belum ada foto portofolio. Upload foto dokumentasi pemasangan di sebelah kiri.
        </div>
        @else
        <div class="grid sm:grid-cols-2 gap-5">
            @foreach($portfolios as $item)
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
                <div class="aspect-[4/3] bg-gray-100">
                    <img src="{{ $item->image_url }}" alt="{{ $item->title }}" class="w-full h-full object-cover">
                </div>
                <div class="p-4 flex items-start justify-between gap-3">
                    <div>
                        <p class="font-bold text-gray-900 text-sm">{{ $item->title }}</p>
                        @if($item->location)
                        <p class="text-xs text-gray-500 mt-0.5">{{ $item->location }}</p>
                        @endif
                    </div>
                    <form action="{{ route('admin.portfolios.destroy', $item) }}" method="POST" onsubmit="return confirm('Hapus foto portofolio ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="px-2.5 py-1.5 rounded-lg bg-red-50 hover:bg-red-600 text-red-600 hover:text-white text-xs font-bold transition">
                            Hapus
                        </button>
                    </form>
                </div>
            </div>
            @endforeach
        </div>
        @endif
    </div>
</div>
@endsection
