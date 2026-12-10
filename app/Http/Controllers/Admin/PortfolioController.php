<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Portfolio;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PortfolioController extends Controller
{
    public function index()
    {
        $portfolios = Portfolio::ordered()->get();
        return view('admin.portfolios.index', compact('portfolios'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'location' => ['nullable', 'string', 'max:255'],
            'sort_order' => ['nullable', 'integer'],
            'image' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ]);

        $dir = public_path('uploads/portfolios');
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        $file = $request->file('image');
        $filename = time() . '-' . Str::random(8) . '.' . $file->getClientOriginalExtension();
        $file->move($dir, $filename);

        Portfolio::create([
            'title' => $validated['title'],
            'location' => $validated['location'] ?? null,
            'image' => 'uploads/portfolios/' . $filename,
            'sort_order' => $validated['sort_order'] ?? ((Portfolio::max('sort_order') ?? 0) + 1),
            'is_active' => true,
        ]);

        return redirect()->route('admin.portfolios.index')
            ->with('success', 'Dokumentasi portofolio berhasil ditambahkan.');
    }

    public function destroy(Portfolio $portfolio)
    {
        $demoFiles = [
            'uploads/products/product-nursecall.jpg',
            'uploads/products/product-display.jpg',
            'uploads/site/hero-banner.jpg',
        ];
        if ($portfolio->image && !in_array($portfolio->image, $demoFiles, true)) {
            $fullPath = public_path($portfolio->image);
            if (is_file($fullPath)) {
                @unlink($fullPath);
            }
        }

        $portfolio->delete();

        return redirect()->route('admin.portfolios.index')
            ->with('success', 'Foto portofolio berhasil dihapus.');
    }
}
