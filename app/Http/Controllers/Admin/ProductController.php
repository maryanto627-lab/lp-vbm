<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::ordered()->get();
        return view('admin.products.index', compact('products'));
    }

    public function create()
    {
        $product = new Product([
            'is_active' => true,
            'is_featured' => true,
            'sort_order' => (Product::max('sort_order') ?? 0) + 1,
        ]);

        return view('admin.products.form', compact('product'));
    }

    public function store(Request $request)
    {
        $data = $this->validateProduct($request);
        $data['slug'] = Product::generateUniqueSlug($request->input('slug') ?: $data['name']);
        $data['features'] = $this->parseFeatures($request->input('features_text', ''));
        $data['is_active'] = $request->boolean('is_active');
        $data['is_featured'] = $request->boolean('is_featured', true);

        if ($request->hasFile('image')) {
            $data['image'] = $this->storeImage($request->file('image'));
        }

        Product::create($data);

        return redirect()->route('admin.products.index')
            ->with('success', 'Produk berhasil ditambahkan!');
    }

    public function edit(Product $product)
    {
        return view('admin.products.form', compact('product'));
    }

    public function update(Request $request, Product $product)
    {
        $data = $this->validateProduct($request);
        $slugSource = trim((string) $request->input('slug')) ?: $data['name'];
        $data['slug'] = Product::generateUniqueSlug($slugSource, $product->id);
        $data['features'] = $this->parseFeatures($request->input('features_text', ''));
        $data['is_active'] = $request->boolean('is_active');
        $data['is_featured'] = $request->boolean('is_featured', true);

        if ($request->hasFile('image')) {
            $this->deleteLocalImage($product->image);
            $data['image'] = $this->storeImage($request->file('image'));
        }

        $product->update($data);

        return redirect()->route('admin.products.index')
            ->with('success', 'Perubahan produk berhasil disimpan!');
    }

    public function toggleStatus(Product $product)
    {
        $product->update(['is_active' => !$product->is_active]);

        return back()->with('success', 'Status produk "' . $product->name . '" berhasil diperbarui.');
    }

    public function destroy(Product $product)
    {
        $this->deleteLocalImage($product->image);
        $product->delete();

        return redirect()->route('admin.products.index')
            ->with('success', 'Produk berhasil dihapus.');
    }

    protected function validateProduct(Request $request): array
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255'],
            'category' => ['nullable', 'string', 'max:100'],
            'badge' => ['nullable', 'string', 'max:60'],
            'short_description' => ['required', 'string', 'max:500'],
            'description' => ['nullable', 'string'],
            'price' => ['nullable', 'integer', 'min:0'],
            'original_price' => ['nullable', 'integer', 'min:0'],
            'whatsapp_message' => ['nullable', 'string', 'max:500'],
            'sort_order' => ['nullable', 'integer'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ]);

        unset($validated['image'], $validated['slug']);
        $validated['sort_order'] = $validated['sort_order'] ?? 0;

        return $validated;
    }

    protected function parseFeatures(string $text): array
    {
        $lines = preg_split('/\r\n|\r|\n/', $text);
        return array_values(array_filter(array_map('trim', $lines), fn ($line) => $line !== ''));
    }

    protected function storeImage($file): string
    {
        $dir = public_path('uploads/products');
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        $filename = time() . '-' . Str::random(8) . '.' . $file->getClientOriginalExtension();
        $file->move($dir, $filename);

        return 'uploads/products/' . $filename;
    }

    protected function deleteLocalImage(?string $path): void
    {
        if (!$path) {
            return;
        }
        // Protect seeded demo images from deletion if shared across multiple sample items
        $demoFiles = [
            'uploads/products/product-nursecall.jpg',
            'uploads/products/product-display.jpg',
            'uploads/site/hero-banner.jpg',
        ];
        if (in_array($path, $demoFiles, true)) {
            return;
        }
        $fullPath = public_path($path);
        if (is_file($fullPath)) {
            @unlink($fullPath);
        }
    }
}
