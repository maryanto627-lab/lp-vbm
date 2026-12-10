@extends('layouts.admin')

@section('title', 'Kelola Produk')
@section('page_title', 'Kelola Produk')

@section('header_actions')
<a href="{{ route('admin.products.create') }}"
   class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-brand hover:bg-brand-dark text-white text-sm font-bold shadow-sm transition">
    <span>+ Tambah Produk</span>
</a>
@endsection

@section('content')
<div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
    <div class="px-6 py-4 border-b border-gray-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div>
            <h2 class="font-bold text-gray-900">Semua Produk ({{ $products->count() }})</h2>
            <p class="text-xs text-gray-500">Klik "Salin Link Iklan" untuk memakai halaman khusus produk di iklan FB/IG/Google/TikTok.</p>
        </div>
        <input type="text" id="product-search" placeholder="Cari produk..."
               class="px-3.5 py-2 rounded-xl border border-gray-200 text-sm focus:border-brand focus:ring-2 focus:ring-brand/20 outline-none w-full sm:w-64">
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="bg-gray-50 text-gray-500 text-xs uppercase">
                <tr>
                    <th class="px-5 py-3">Urutan</th>
                    <th class="px-5 py-3">Produk</th>
                    <th class="px-4 py-3">Harga</th>
                    <th class="px-4 py-3 text-center">Performa</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-5 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100" id="product-table-body">
                @forelse($products as $product)
                <tr class="product-row hover:bg-gray-50/70" data-name="{{ strtolower($product->name . ' ' . ($product->category ?? '')) }}">
                    <td class="px-5 py-4 font-bold text-gray-400">#{{ $product->sort_order }}</td>
                    <td class="px-5 py-4">
                        <div class="flex items-center gap-3.5">
                            <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="w-14 h-14 rounded-xl object-cover border border-gray-100 flex-shrink-0">
                            <div class="min-w-0">
                                <div class="flex items-center gap-2 flex-wrap">
                                    <p class="font-bold text-gray-900">{{ $product->name }}</p>
                                    @if($product->badge)
                                    <span class="px-2 py-0.5 rounded-full bg-brand/10 text-brand text-[11px] font-bold">{{ $product->badge }}</span>
                                    @endif
                                </div>
                                <p class="text-xs text-gray-500 mt-0.5">{{ $product->category ?: 'Tanpa kategori' }}</p>
                                <div class="mt-1.5 flex items-center gap-2">
                                    <button type="button" onclick="copyAdLink('{{ route('landing.product', $product->slug) }}', this)"
                                            class="text-[11px] font-semibold text-brand hover:underline">
                                        Salin Link Iklan
                                    </button>
                                    <span class="text-gray-300">&bull;</span>
                                    <a href="{{ route('landing.product', $product->slug) }}" target="_blank" class="text-[11px] font-semibold text-gray-500 hover:text-gray-900">
                                        Preview &nearr;
                                    </a>
                                </div>
                            </div>
                        </div>
                    </td>
                    <td class="px-4 py-4 whitespace-nowrap">
                        @if($product->formatted_price)
                            <p class="font-bold text-gray-900">{{ $product->formatted_price }}</p>
                            @if($product->formatted_original_price)
                            <p class="text-xs text-gray-400 line-through">{{ $product->formatted_original_price }}</p>
                            @endif
                        @else
                            <span class="text-xs font-semibold text-gray-500">Hubungi Harga</span>
                        @endif
                    </td>
                    <td class="px-4 py-4 text-center whitespace-nowrap">
                        <p class="text-xs text-gray-600"><strong class="text-gray-900">{{ $product->views_count }}</strong> views</p>
                        <p class="text-xs text-green-600"><strong>{{ $product->wa_clicks }}</strong> klik WA</p>
                    </td>
                    <td class="px-4 py-4">
                        <form action="{{ route('admin.products.toggle', $product) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <button type="submit" title="Klik untuk ubah status"
                                    class="px-3 py-1 rounded-full text-xs font-bold transition {{ $product->is_active ? 'bg-green-100 text-green-700 hover:bg-green-200' : 'bg-gray-100 text-gray-500 hover:bg-gray-200' }}">
                                {{ $product->is_active ? 'Aktif' : 'Draft' }}
                            </button>
                        </form>
                    </td>
                    <td class="px-5 py-4 text-right whitespace-nowrap">
                        <div class="inline-flex items-center gap-2">
                            <a href="{{ route('admin.products.edit', $product) }}"
                               class="px-3 py-1.5 rounded-lg bg-brand/10 hover:bg-brand text-brand hover:text-white text-xs font-bold transition">
                                Edit
                            </a>
                            <form action="{{ route('admin.products.destroy', $product) }}" method="POST"
                                  onsubmit="return confirm('Yakin ingin menghapus produk {{ addslashes($product->name) }}?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="px-3 py-1.5 rounded-lg bg-red-50 hover:bg-red-600 text-red-600 hover:text-white text-xs font-bold transition">
                                    Hapus
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-6 py-12 text-center text-gray-500">
                        Belum ada produk. Klik tombol <strong>+ Tambah Produk</strong> di pojok kanan atas.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const searchInput = document.getElementById('product-search');
    if (searchInput) {
        searchInput.addEventListener('input', function () {
            const q = this.value.toLowerCase().trim();
            document.querySelectorAll('.product-row').forEach(row => {
                row.classList.toggle('hidden', q !== '' && !row.dataset.name.includes(q));
            });
        });
    }
</script>
@endpush
