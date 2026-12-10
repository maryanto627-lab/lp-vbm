<?php

namespace App\Http\Controllers;

use App\Models\Portfolio;
use App\Models\Product;
use App\Models\SiteSetting;
use Illuminate\Http\Request;
use App\Models\Testimonial;

class LandingController extends Controller
{
    public function index()
    {
        $settings = SiteSetting::allSettings();
        $products = Product::active()->ordered()->get();
        $categories = $products->pluck('category')->filter()->unique()->values();
        $portfolios = Portfolio::active()->ordered()->get();
        $testimonials = Testimonial::active()->latest()->get();

        return view('landing.index', compact(
            'settings',
            'products',
            'categories',
            'portfolios',
            'testimonials'
        ));
    }

    public function showProduct(string $slug)
    {
        $settings = SiteSetting::allSettings();
        $product = Product::active()->where('slug', $slug)->firstOrFail();
        $product->increment('views_count');

        $otherProducts = Product::active()
            ->where('id', '!=', $product->id)
            ->ordered()
            ->take(4)
            ->get();

        $testimonials = Testimonial::active()->latest()->take(3)->get();

        return view('landing.product', compact(
            'settings',
            'product',
            'otherProducts',
            'testimonials'
        ));
    }

    public function whatsappRedirect(Request $request)
    {
        $settings = SiteSetting::allSettings();
        $number = preg_replace('/[^0-9]/', '', $settings['whatsapp_number'] ?? '6281234567890');
        if (str_starts_with($number, '0')) {
            $number = '62' . substr($number, 1);
        }

        $message = trim((string) $request->query('text', ''));
        $productId = $request->query('product');

        if ($productId) {
            $product = Product::find($productId);
            if ($product) {
                $product->increment('wa_clicks');
                if ($message === '') {
                    $message = $product->resolved_whatsapp_message;
                }
            }
        } else {
            $current = (int) SiteSetting::getValue('wa_general_clicks', 0);
            SiteSetting::setValue('wa_general_clicks', $current + 1);
        }

        if ($message === '') {
            $message = $settings['whatsapp_default_message'] ?? 'Halo, saya mau konsultasi produk';
        }

        $url = 'https://wa.me/' . $number . '?text=' . rawurlencode($message);

        return redirect()->away($url);
    }
}
