<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Portfolio;
use App\Models\Product;
use App\Models\SiteSetting;
use App\Models\Testimonial;

class DashboardController extends Controller
{
    public function index()
    {
        $totalProducts = Product::count();
        $activeProducts = Product::active()->count();
        $totalPortfolios = Portfolio::count();
        $totalTestimonials = Testimonial::count();
        $productWaClicks = (int) Product::sum('wa_clicks');
        $generalWaClicks = (int) SiteSetting::getValue('wa_general_clicks', 0);
        $totalWaClicks = $productWaClicks + $generalWaClicks;
        $totalProductViews = (int) Product::sum('views_count');

        $topProducts = Product::ordered()->take(6)->get();

        return view('admin.dashboard', compact(
            'totalProducts',
            'activeProducts',
            'totalPortfolios',
            'totalTestimonials',
            'totalWaClicks',
            'totalProductViews',
            'topProducts'
        ));
    }
}
