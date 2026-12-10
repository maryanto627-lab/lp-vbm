@extends('layouts.admin')

@section('title', 'Pengaturan Website & Iklan')
@section('page_title', 'Pengaturan Website & Tracking Iklan')

@section('content')
<div class="space-y-8">
    <form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf
        @method('PUT')

        <!-- 1. Brand & Tampilan -->
        <div class="bg-white rounded-2xl p-6 border border-gray-100 shadow-sm space-y-5">
            <h2 class="font-bold text-gray-900 text-base border-b border-gray-100 pb-3">1. Identitas Brand &amp; Warna</h2>

            <div class="grid sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Nama Brand / Usaha</label>
                    <input type="text" name="brand_name" required value="{{ old('brand_name', $settings['brand_name']) }}"
                           class="w-full px-4 py-2.5 rounded-xl border border-gray-200 focus:border-brand outline-none text-sm">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Tagline Singkat</label>
                    <input type="text" name="brand_tagline" value="{{ old('brand_tagline', $settings['brand_tagline']) }}"
                           class="w-full px-4 py-2.5 rounded-xl border border-gray-200 focus:border-brand outline-none text-sm">
                </div>
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1.5">Deskripsi Usaha (Meta SEO &amp; Footer)</label>
                <textarea name="brand_description" rows="2" class="w-full px-4 py-2.5 rounded-xl border border-gray-200 focus:border-brand outline-none text-sm">{{ old('brand_description', $settings['brand_description']) }}</textarea>
            </div>

            <div class="grid sm:grid-cols-2 gap-4 items-center">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Warna Utama Brand</label>
                    <div class="flex items-center gap-3">
                        <input type="color" name="brand_color" value="{{ old('brand_color', $settings['brand_color'] ?: '#0765e9') }}"
                               class="h-10 w-16 rounded-lg border border-gray-200 cursor-pointer">
                        <span class="text-xs text-gray-500">Default Romtech: #0765e9 (Biru Profesional)</span>
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Upload Logo Brand (Opsional)</label>
                    <input type="file" name="brand_logo" accept="image/*"
                           class="block w-full text-xs text-gray-600 file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-brand/10 file:text-brand">
                </div>
            </div>
        </div>

        <!-- 2. Hero Section -->
        <div class="bg-white rounded-2xl p-6 border border-gray-100 shadow-sm space-y-5">
            <h2 class="font-bold text-gray-900 text-base border-b border-gray-100 pb-3">2. Bagian Hero (Headline Utama Landing Page)</h2>

            <div class="grid sm:grid-cols-3 gap-4">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Judul Baris 1</label>
                    <input type="text" name="hero_title_1" value="{{ old('hero_title_1', $settings['hero_title_1']) }}"
                           class="w-full px-3.5 py-2.5 rounded-xl border border-gray-200 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-brand mb-1.5">Judul Baris 2 (Warna Brand)</label>
                    <input type="text" name="hero_title_highlight" value="{{ old('hero_title_highlight', $settings['hero_title_highlight']) }}"
                           class="w-full px-3.5 py-2.5 rounded-xl border border-gray-200 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Judul Baris 3</label>
                    <input type="text" name="hero_title_2" value="{{ old('hero_title_2', $settings['hero_title_2']) }}"
                           class="w-full px-3.5 py-2.5 rounded-xl border border-gray-200 text-sm">
                </div>
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1.5">Subjudul Hero</label>
                <textarea name="hero_subtitle" rows="2" class="w-full px-4 py-2.5 rounded-xl border border-gray-200 text-sm">{{ old('hero_subtitle', $settings['hero_subtitle']) }}</textarea>
            </div>

            <div class="grid sm:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Trust Badge 1</label>
                    <input type="text" name="hero_badge_1" value="{{ old('hero_badge_1', $settings['hero_badge_1']) }}"
                           class="w-full px-3 py-2 rounded-xl border border-gray-200 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Trust Badge 2</label>
                    <input type="text" name="hero_badge_2" value="{{ old('hero_badge_2', $settings['hero_badge_2']) }}"
                           class="w-full px-3 py-2 rounded-xl border border-gray-200 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Trust Badge 3</label>
                    <input type="text" name="hero_badge_3" value="{{ old('hero_badge_3', $settings['hero_badge_3']) }}"
                           class="w-full px-3 py-2 rounded-xl border border-gray-200 text-sm">
                </div>
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1.5">Ganti Gambar Background Hero (Landscape 16:9)</label>
                <input type="file" name="hero_image" accept="image/*"
                       class="block w-full text-xs text-gray-600 file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-brand/10 file:text-brand">
            </div>
        </div>

        <!-- 3. Kontak & WhatsApp -->
        <div class="bg-white rounded-2xl p-6 border border-gray-100 shadow-sm space-y-5">
            <h2 class="font-bold text-gray-900 text-base border-b border-gray-100 pb-3">3. WhatsApp &amp; Informasi Kontak</h2>

            <div class="grid sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Nomor WhatsApp (Format 628...)</label>
                    <input type="text" name="whatsapp_number" value="{{ old('whatsapp_number', $settings['whatsapp_number']) }}"
                           placeholder="6281234567890"
                           class="w-full px-4 py-2.5 rounded-xl border border-gray-200 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Tampilan Nomor di Website</label>
                    <input type="text" name="whatsapp_display" value="{{ old('whatsapp_display', $settings['whatsapp_display']) }}"
                           placeholder="0812-3456-7890"
                           class="w-full px-4 py-2.5 rounded-xl border border-gray-200 text-sm">
                </div>
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1.5">Pesan Default Tombol WhatsApp</label>
                <input type="text" name="whatsapp_default_message" value="{{ old('whatsapp_default_message', $settings['whatsapp_default_message']) }}"
                       class="w-full px-4 py-2.5 rounded-xl border border-gray-200 text-sm">
            </div>

            <div class="grid sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Email</label>
                    <input type="email" name="email" value="{{ old('email', $settings['email']) }}"
                           class="w-full px-4 py-2.5 rounded-xl border border-gray-200 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Jam Operasional</label>
                    <input type="text" name="operating_hours" value="{{ old('operating_hours', $settings['operating_hours']) }}"
                           class="w-full px-4 py-2.5 rounded-xl border border-gray-200 text-sm">
                </div>
            </div>

            <div class="grid sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Alamat Lengkap</label>
                    <input type="text" name="address" value="{{ old('address', $settings['address']) }}"
                           class="w-full px-4 py-2.5 rounded-xl border border-gray-200 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Link Google Maps</label>
                    <input type="url" name="maps_url" value="{{ old('maps_url', $settings['maps_url']) }}"
                           placeholder="https://maps.google.com/..."
                           class="w-full px-4 py-2.5 rounded-xl border border-gray-200 text-sm">
                </div>
            </div>
        </div>

        <!-- 4. Pixel & Tracking Iklan -->
        <div id="tracking" class="bg-white rounded-2xl p-6 border border-brand/30 shadow-sm space-y-5">
            <div>
                <h2 class="font-bold text-gray-900 text-base">4. Tracking Iklan (Meta Pixel &amp; Google Ads / GA4)</h2>
                <p class="text-xs text-gray-500 mt-1">Isi ID di bawah ini untuk otomatis melacak PageView, ViewContent produk, dan Lead klik tombol WhatsApp.</p>
            </div>

            <div class="grid sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Meta Pixel ID (Facebook / Instagram Ads)</label>
                    <input type="text" name="meta_pixel_id" value="{{ old('meta_pixel_id', $settings['meta_pixel_id']) }}"
                           placeholder="Contoh: 123456789012345"
                           class="w-full px-4 py-2.5 rounded-xl border border-gray-200 text-sm font-mono">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Google Tag ID (GA4 / Google Ads)</label>
                    <input type="text" name="google_tag_id" value="{{ old('google_tag_id', $settings['google_tag_id']) }}"
                           placeholder="Contoh: G-XXXXXXXXXX atau AW-XXXXXXXXX"
                           class="w-full px-4 py-2.5 rounded-xl border border-gray-200 text-sm font-mono">
                </div>
            </div>
        </div>

        <div class="flex justify-end">
            <button type="submit" class="px-8 py-3.5 rounded-xl bg-brand hover:bg-brand-dark text-white font-bold shadow-lg shadow-brand/25 transition">
                Simpan Semua Pengaturan
            </button>
        </div>
    </form>

    <!-- 5. Admin Account Security -->
    <div class="bg-white rounded-2xl p-6 border border-gray-100 shadow-sm">
        <h2 class="font-bold text-gray-900 text-base border-b border-gray-100 pb-3 mb-5">5. Akun &amp; Password Login Admin</h2>
        <form action="{{ route('admin.settings.account') }}" method="POST" class="space-y-4">
            @csrf
            @method('PUT')
            <div class="grid sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Nama Admin</label>
                    <input type="text" name="name" required value="{{ old('name', $user->name) }}"
                           class="w-full px-4 py-2.5 rounded-xl border border-gray-200 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Email Login</label>
                    <input type="email" name="email" required value="{{ old('email', $user->email) }}"
                           class="w-full px-4 py-2.5 rounded-xl border border-gray-200 text-sm">
                </div>
            </div>
            <div class="grid sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Password Baru (Kosongkan jika tidak ganti)</label>
                    <input type="password" name="password" placeholder="Minimal 6 karakter"
                           class="w-full px-4 py-2.5 rounded-xl border border-gray-200 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Konfirmasi Password Baru</label>
                    <input type="password" name="password_confirmation" placeholder="Ulangi password baru"
                           class="w-full px-4 py-2.5 rounded-xl border border-gray-200 text-sm">
                </div>
            </div>
            <button type="submit" class="px-6 py-2.5 rounded-xl bg-gray-900 hover:bg-gray-800 text-white font-bold text-sm transition">
                Perbarui Akun Admin
            </button>
        </form>
    </div>
</div>
@endsection
