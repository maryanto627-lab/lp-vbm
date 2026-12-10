<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\SiteSetting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LandingAndAdminTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_public_landing_page_renders_seeded_products_and_sections()
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('Voice Nurse Call Wireless');
        $response->assertSee('Mesin Antrian Digital Android');
        $response->assertSee('Produk Unggulan Kami');
        $response->assertSee('Diskusikan Kebutuhan Anda Sekarang!');
    }

    public function test_product_ad_page_renders_and_increments_views()
    {
        $product = Product::where('slug', 'voice-nurse-call-wireless')->firstOrFail();
        $initialViews = $product->views_count;

        $response = $this->get('/produk/' . $product->slug);

        $response->assertStatus(200);
        $response->assertSee($product->name);
        $response->assertSee('Pesan / Konsultasi via WhatsApp');
        $this->assertEquals($initialViews + 1, $product->fresh()->views_count);
    }

    public function test_whatsapp_redirect_tracks_clicks_and_redirects_to_wa_me()
    {
        $product = Product::firstOrFail();
        $initialClicks = $product->wa_clicks;

        $response = $this->get('/wa?product=' . $product->id);

        $response->assertRedirect();
        $this->assertStringStartsWith('https://wa.me/', $response->headers->get('Location'));
        $this->assertEquals($initialClicks + 1, $product->fresh()->wa_clicks);
    }

    public function test_admin_routes_require_authentication()
    {
        $this->get('/admin')->assertRedirect('/login');
        $this->get('/admin/products')->assertRedirect('/login');
    }

    public function test_admin_can_login_and_crud_products()
    {
        $admin = User::where('email', 'admin@vbm.test')->firstOrFail();

        // Login
        $this->post('/login', [
            'email' => 'admin@vbm.test',
            'password' => 'password123',
        ])->assertRedirect('/admin');

        $this->assertAuthenticatedAs($admin);

        // View Dashboard & Products
        $this->get('/admin')->assertStatus(200)->assertSee('Dashboard Ringkas');
        $this->get('/admin/products')->assertStatus(200)->assertSee('Voice Nurse Call Wireless');
        $this->get('/admin/products/create')->assertStatus(200);

        // Create Product
        $this->post('/admin/products', [
            'name' => 'Paket Smart Kiosk Pro',
            'category' => 'Kiosk',
            'badge' => 'Baru',
            'short_description' => 'Kiosk layar sentuh 21 inch siap pakai untuk layanan mandiri.',
            'description' => 'Deskripsi lengkap kiosk layar sentuh.',
            'features_text' => "Layar Full HD Touchscreen\nPrinter Thermal 80mm\nGaransi 1 Tahun",
            'price' => 6500000,
            'original_price' => 7500000,
            'is_active' => '1',
            'sort_order' => 10,
        ])->assertRedirect('/admin/products');

        $created = Product::where('slug', 'paket-smart-kiosk-pro')->first();
        $this->assertNotNull($created);
        $this->assertCount(3, $created->features);
        $this->assertEquals(6500000, $created->price);

        // Verify it immediately appears on public homepage
        $this->get('/')->assertStatus(200)->assertSee('Paket Smart Kiosk Pro');

        // Edit Product
        $this->put('/admin/products/' . $created->id, [
            'name' => 'Paket Smart Kiosk Pro V2',
            'slug' => 'paket-smart-kiosk-pro-v2',
            'category' => 'Kiosk',
            'badge' => 'Promo',
            'short_description' => 'Versi terbaru dengan body lebih ramping.',
            'features_text' => "Layar Full HD\nGaransi 2 Tahun",
            'price' => 6200000,
            'is_active' => '1',
            'sort_order' => 1,
        ])->assertRedirect('/admin/products');

        $this->assertEquals('Paket Smart Kiosk Pro V2', $created->fresh()->name);

        // Toggle Status
        $this->patch('/admin/products/' . $created->id . '/toggle')->assertRedirect();
        $this->assertFalse($created->fresh()->is_active);

        // Delete Product
        $this->delete('/admin/products/' . $created->id)->assertRedirect('/admin/products');
        $this->assertNull(Product::find($created->id));
    }

    public function test_admin_can_update_site_settings_and_ads_pixels()
    {
        $admin = User::where('email', 'admin@vbm.test')->firstOrFail();

        $this->actingAs($admin)->put('/admin/settings', [
            'brand_name' => 'VBM Official',
            'brand_tagline' => 'Solusi Iklan & Produk Digital',
            'brand_color' => '#0765e9',
            'whatsapp_number' => '081299998888',
            'whatsapp_display' => '0812-9999-8888',
            'meta_pixel_id' => '987654321012345',
            'google_tag_id' => 'G-TEST123456',
        ])->assertRedirect('/admin/settings');

        $this->assertEquals('6281299998888', SiteSetting::getValue('whatsapp_number'));

        // Verify pixels and brand name appear on public site
        $home = $this->get('/');
        $home->assertStatus(200);
        $home->assertSee('VBM Official');
        $home->assertSee('987654321012345');
        $home->assertSee('G-TEST123456');
    }

    public function test_admin_can_manage_testimonials_and_portfolios_pages()
    {
        $admin = User::where('email', 'admin@vbm.test')->firstOrFail();

        $this->actingAs($admin)->get('/admin/portfolios')->assertStatus(200);
        $this->actingAs($admin)->get('/admin/testimonials')->assertStatus(200);

        $this->actingAs($admin)->post('/admin/testimonials', [
            'customer_name' => 'Rina Kusuma',
            'customer_role' => 'Pemilik Apotek',
            'rating' => 5,
            'content' => 'Pelayanan cepat dan barang sesuai iklan!',
        ])->assertRedirect('/admin/testimonials');

        $this->get('/')->assertSee('Rina Kusuma');
    }
}
