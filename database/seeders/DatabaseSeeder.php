<?php

namespace Database\Seeders;

use App\Models\Portfolio;
use App\Models\Product;
use App\Models\SiteSetting;
use App\Models\Testimonial;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // 1. Admin Account
        User::updateOrCreate(
            ['email' => 'admin@vbm.test'],
            [
                'name' => 'Admin',
                'password' => Hash::make('password123'),
            ]
        );

        // 2. Default Site Settings
        SiteSetting::setMany(SiteSetting::defaults());

        // 3. Sample Products (editable & deletable from Admin Panel)
        $products = [
            [
                'name' => 'Voice Nurse Call Wireless',
                'slug' => 'voice-nurse-call-wireless',
                'category' => 'Kesehatan',
                'badge' => 'Terlaris',
                'short_description' => 'Sistem panggilan perawat modern tanpa kabel untuk rumah sakit, puskesmas, dan klinik rawat inap.',
                'description' => "Voice Nurse Call Wireless memudahkan pasien memanggil perawat secara cepat tanpa perlu tarik kabel rumit di dinding.\n\nDilengkapi notifikasi suara jernih, lampu koridor otomatis, serta server display ruang perawat yang menampilkan nomor kamar dan bed secara real-time. Sangat cocok untuk rumah sakit, klinik bersalin, dan puskesmas rawat inap.",
                'features' => [
                    'Tanpa kabel — instalasi cepat & rapi tanpa bobok dinding',
                    'Garansi resmi 1 tahun & dukungan teknis penuh',
                    'Tersedia tombol bed pasien & emergency toilet',
                    'Lampu indikator koridor (corridor light) otomatis',
                    'Server display terintegrasi dengan suara panggilan jernih',
                ],
                'price' => 3500000,
                'original_price' => 4200000,
                'image' => 'uploads/products/product-nursecall.jpg',
                'whatsapp_message' => 'Halo, saya mau konsultasi dan tanya penawaran Voice Nurse Call Wireless',
                'sort_order' => 1,
            ],
            [
                'name' => 'Mesin Antrian Digital Android',
                'slug' => 'mesin-antrian-digital-android',
                'category' => 'Pelayanan Publik',
                'badge' => 'Populer',
                'short_description' => 'Solusi antrian modern dengan kontrol Android untuk meningkatkan efisiensi pelayanan di klinik, bank, dan kantor layanan.',
                'description' => "Tingkatkan profesionalitas ruang tunggu Anda dengan Mesin Antrian Digital berbasis Android. Pengaturan loket, suara panggilan bahasa Indonesia, serta cetak nomor antrian thermal menjadi jauh lebih praktis.\n\nMendukung banyak loket layanan sekaligus dan dapat dihubungkan dengan TV ruang tunggu maupun LED display counter.",
                'features' => [
                    'Kontrol praktis langsung via HP / Tablet Android',
                    'Suara panggilan otomatis jernih (Bahasa Indonesia)',
                    'Display LED / TV ruang tunggu berkualitas tinggi',
                    'Mendukung multi loket & cetak tiket thermal',
                    'Siap kirim & panduan instalasi mudah seluruh Indonesia',
                ],
                'price' => 2750000,
                'original_price' => 3300000,
                'image' => 'uploads/site/hero-banner.jpg',
                'whatsapp_message' => 'Halo, saya mau konsultasi tentang Mesin Antrian Digital Android',
                'sort_order' => 2,
            ],
            [
                'name' => 'Jam Masjid & Display Informasi Digital',
                'slug' => 'jam-masjid-display-informasi-digital',
                'category' => 'Display LED',
                'badge' => 'Garansi 1 Tahun',
                'short_description' => 'Jam digital jadwal sholat otomatis dilengkapi running text informasi jamaah dan kontrol langsung dari smartphone.',
                'description' => "Jam Digital Masjid & Papan Informasi LED modern dengan frame elegan dan tampilan sangat tajam.\n\nJadwal sholat terkalibrasi akurat sepanjang tahun sesuai koordinat kota Anda, dilengkapi timer iqomah otomatis dan teks berjalan yang bisa diubah sewaktu-waktu lewat aplikasi Android.",
                'features' => [
                    'Jadwal sholat 5 waktu akurat otomatis sepanjang tahun',
                    'Timer hitung mundur Iqomah & penanda waktu masuk sholat',
                    'Setting mudah via WiFi / aplikasi Android tanpa bongkar',
                    'Running text informasi kas & pengumuman masjid',
                    'Frame kokoh & elegan, tersedia berbagai ukuran custom',
                ],
                'price' => 1850000,
                'original_price' => 2250000,
                'image' => 'uploads/products/product-display.jpg',
                'whatsapp_message' => 'Halo, saya mau konsultasi tentang Jam Masjid & Display Informasi Digital',
                'sort_order' => 3,
            ],
            [
                'name' => 'Bel Sekolah Otomatis Digital',
                'slug' => 'bel-sekolah-otomatis-digital',
                'category' => 'Pendidikan',
                'badge' => null,
                'short_description' => 'Sistem bel sekolah otomatis dengan suara manusia/MP3 yang dapat dijadwalkan sesuai jam pelajaran harian.',
                'description' => "Permudah manajemen waktu sekolah tanpa perlu menekan tombol manual setiap pergantian jam. Bel Sekolah Otomatis bekerja tepat waktu sesuai jadwal Senin–Sabtu, termasuk mode ujian dan hari libur.\n\nPengaturan jadwal sangat fleksibel melalui HP Android dan kompatibel dengan amplifier speaker sekolah yang sudah ada.",
                'features' => [
                    'Jadwal otomatis penuh Senin–Minggu & mode ujian',
                    'Suara bel MP3 jernih (Bahasa Indonesia / Inggris)',
                    'Atur jadwal & bunyikan bel darurat dari HP Android',
                    'Langsung sambung ke amplifier / TOA sekolah',
                    'Memori tersimpan aman meski listrik padam',
                ],
                'price' => 1450000,
                'original_price' => null,
                'image' => 'uploads/products/product-display.jpg',
                'whatsapp_message' => 'Halo, saya mau konsultasi tentang Bel Sekolah Otomatis Digital',
                'sort_order' => 4,
            ],
            [
                'name' => 'Running Text LED RGB Full Color',
                'slug' => 'running-text-led-rgb-full-color',
                'category' => 'Display LED',
                'badge' => 'Custom Ukuran',
                'short_description' => 'LED Running Text super terang outdoor & indoor untuk promosi toko, instansi, apotek, dan papan nama modern.',
                'description' => "Tarik perhatian calon pelanggan yang melintas dengan Running Text LED berkualitas tinggi. Tahan cuaca hujan & panas untuk pemakaian outdoor, dengan kecerahan optimal siang maupun malam.\n\nTeks, animasi, dan jadwal promo dapat diganti kapan saja langsung dari HP Anda.",
                'features' => [
                    'Tersedia pilihan Indoor & Outdoor tahan cuaca (waterproof)',
                    'LED super terang tetap jelas di bawah sinar matahari',
                    'Ganti tulisan & animasi promo langsung via HP',
                    'Hemat daya & umur pemakaian LED panjang',
                    'Bisa pesan ukuran custom sesuai lokasi pemasangan',
                ],
                'price' => null,
                'original_price' => null,
                'image' => 'uploads/site/hero-banner.jpg',
                'whatsapp_message' => 'Halo, saya mau tanya harga Running Text LED Custom',
                'sort_order' => 5,
            ],
        ];

        foreach ($products as $data) {
            Product::updateOrCreate(
                ['slug' => $data['slug']],
                array_merge($data, ['is_active' => true, 'is_featured' => true])
            );
        }

        // 4. Sample Portfolios
        $portfolios = [
            [
                'title' => 'Pemasangan Voice Nurse Call 24 Bed',
                'location' => 'Klinik Rawat Inap Medika',
                'image' => 'uploads/products/product-nursecall.jpg',
                'sort_order' => 1,
            ],
            [
                'title' => 'Sistem Mesin Antrian 4 Loket Android',
                'location' => 'Puskesmas Pelayanan Terpadu',
                'image' => 'uploads/site/hero-banner.jpg',
                'sort_order' => 2,
            ],
            [
                'title' => 'Display Jadwal & Informasi Digital LED',
                'location' => 'Masjid Agung & Instansi Daerah',
                'image' => 'uploads/products/product-display.jpg',
                'sort_order' => 3,
            ],
            [
                'title' => 'Integrasi Display Ruang Tunggu Modern',
                'location' => 'Rumah Sakit Umum Daerah',
                'image' => 'uploads/products/product-nursecall.jpg',
                'sort_order' => 4,
            ],
        ];

        if (Portfolio::count() === 0) {
            foreach ($portfolios as $item) {
                Portfolio::create(array_merge($item, ['is_active' => true]));
            }
        }

        // 5. Sample Testimonials
        $testimonials = [
            [
                'customer_name' => 'dr. Hendra Wijaya',
                'customer_role' => 'Kepala Klinik Rawat Inap',
                'rating' => 5,
                'content' => 'Produk Nurse Call Wireless-nya sangat rapi dan gampang dipasang tanpa bongkar tembok. Pelayanan ramah dan after sales sangat responsif saat kami butuh panduan setting.',
                'source_url' => null,
            ],
            [
                'customer_name' => 'Budi Santoso',
                'customer_role' => 'Staff Sarpras Puskesmas',
                'rating' => 5,
                'content' => 'Mesin antriannya awet, suaranya jernih, dan mudah dioperasikan petugas loket lewat Android. Pengiriman cepat dan packing kayu sangat aman sampai tujuan.',
                'source_url' => null,
            ],
            [
                'customer_name' => 'H. Ahmad Fauzi',
                'customer_role' => 'Takmir Masjid Al-Ikhlas',
                'rating' => 5,
                'content' => 'Kualitas tampilan LED sangat tajam dan elegan. Ubah teks pengumuman masjid tinggal dari HP saja. Sangat puas belanja langsung dari produsennya.',
                'source_url' => null,
            ],
        ];

        if (Testimonial::count() === 0) {
            foreach ($testimonials as $item) {
                Testimonial::create(array_merge($item, ['is_active' => true]));
            }
        }
    }
}
