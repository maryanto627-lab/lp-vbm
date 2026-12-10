<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;

class SiteSetting extends Model
{
    protected $fillable = ['key', 'value'];

    public static function defaults(): array
    {
        return [
            'brand_name' => 'VBM Tech Indonesia',
            'brand_tagline' => 'Electronic Innovation',
            'brand_description' => 'Produsen dan penyedia solusi elektronik digital terpercaya untuk instansi, bisnis, kesehatan, dan tempat ibadah di seluruh Indonesia.',
            'brand_color' => '#0765e9',
            'brand_logo' => '',
            'hero_title_1' => 'Solusi Elektronik Digital',
            'hero_title_highlight' => 'Inovatif untuk Efisiensi',
            'hero_title_2' => 'Bisnis & Instansi Anda',
            'hero_subtitle' => 'Produsen terpercaya untuk Nurse Call Wireless, Mesin Antrian Digital, Jam Digital, Running Text, dan berbagai kebutuhan elektronik modern bergaransi resmi.',
            'hero_cta_primary' => 'Lihat Produk Kami',
            'hero_cta_secondary' => 'Konsultasi Gratis',
            'hero_image' => 'uploads/site/hero-banner.jpg',
            'hero_badge_1' => 'Garansi Resmi 1 Tahun',
            'hero_badge_2' => 'Kirim Seluruh Indonesia',
            'hero_badge_3' => 'Kontrol Mudah via Android',
            'why_title' => 'Mengapa Memilih Kami?',
            'why_subtitle' => 'Kami berkomitmen memberikan produk berkualitas tinggi dengan layanan purna jual yang responsif untuk kebutuhan Anda.',
            'why_1_title' => 'Kualitas Terjamin',
            'why_1_desc' => 'Produk dirakit dengan material pilihan dan bergaransi resmi 1 tahun untuk ketenangan operasional Anda.',
            'why_2_title' => 'Teknologi Terkini',
            'why_2_desc' => 'Mudah dioperasikan dengan dukungan kontrol nirkabel maupun aplikasi Android yang praktis.',
            'why_3_title' => 'Layanan Profesional',
            'why_3_desc' => 'Tim teknis siap membantu konsultasi, custom spesifikasi, hingga panduan pemasangan jarak jauh.',
            'why_4_title' => 'Harga Langsung Produsen',
            'why_4_desc' => 'Dapatkan harga terbaik langsung dari produsen tanpa perantara dengan kualitas bersaing nasional.',
            'whatsapp_number' => '6281234567890',
            'whatsapp_display' => '0812-3456-7890',
            'whatsapp_default_message' => 'Halo, saya mau konsultasi gratis tentang produk Anda',
            'email' => 'info@vbmtech.id',
            'address' => 'Jl. Raya Utama No. 49, Indonesia',
            'maps_url' => 'https://maps.google.com',
            'operating_hours' => 'Senin - Sabtu: 08:00 - 17:00 WIB',
            'instagram_url' => 'https://instagram.com',
            'tiktok_url' => 'https://tiktok.com',
            'meta_pixel_id' => '',
            'google_tag_id' => '',
            'wa_general_clicks' => '0',
        ];
    }

    public static function allSettings(): array
    {
        $defaults = static::defaults();

        if (!Schema::hasTable('site_settings')) {
            return $defaults;
        }

        return Cache::remember('site_settings_all', 300, function () use ($defaults) {
            $stored = static::query()->pluck('value', 'key')->toArray();
            return array_merge($defaults, $stored);
        });
    }

    public static function getValue(string $key, $default = null)
    {
        $all = static::allSettings();
        return $all[$key] ?? $default;
    }

    public static function setValue(string $key, $value): void
    {
        static::updateOrCreate(
            ['key' => $key],
            ['value' => is_null($value) ? '' : (string) $value]
        );
        Cache::forget('site_settings_all');
    }

    public static function setMany(array $data): void
    {
        foreach ($data as $key => $value) {
            static::updateOrCreate(
                ['key' => $key],
                ['value' => is_null($value) ? '' : (string) $value]
            );
        }
        Cache::forget('site_settings_all');
    }

    public static function darkenHex(string $hex, float $percent = 0.16): string
    {
        $hex = ltrim($hex, '#');
        if (strlen($hex) !== 6 || !ctype_xdigit($hex)) {
            return '#0552c4';
        }
        $r = max(0, (int) round(hexdec(substr($hex, 0, 2)) * (1 - $percent)));
        $g = max(0, (int) round(hexdec(substr($hex, 2, 2)) * (1 - $percent)));
        $b = max(0, (int) round(hexdec(substr($hex, 4, 2)) * (1 - $percent)));
        return sprintf('#%02x%02x%02x', $r, $g, $b);
    }
}
