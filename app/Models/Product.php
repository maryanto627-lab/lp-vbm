<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'category',
        'badge',
        'short_description',
        'description',
        'features',
        'price',
        'original_price',
        'image',
        'whatsapp_message',
        'is_active',
        'is_featured',
        'sort_order',
        'wa_clicks',
        'views_count',
    ];

    protected $casts = [
        'features' => 'array',
        'is_active' => 'boolean',
        'is_featured' => 'boolean',
        'price' => 'integer',
        'original_price' => 'integer',
        'sort_order' => 'integer',
        'wa_clicks' => 'integer',
        'views_count' => 'integer',
    ];

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order')->orderBy('id');
    }

    public function getImageUrlAttribute(): string
    {
        if ($this->image && file_exists(public_path($this->image))) {
            return asset($this->image);
        }

        return asset('uploads/products/product-display.jpg');
    }

    public function getFormattedPriceAttribute(): ?string
    {
        if (!$this->price) {
            return null;
        }

        return 'Rp ' . number_format($this->price, 0, ',', '.');
    }

    public function getFormattedOriginalPriceAttribute(): ?string
    {
        if (!$this->original_price) {
            return null;
        }

        return 'Rp ' . number_format($this->original_price, 0, ',', '.');
    }

    public function getDiscountPercentAttribute(): ?int
    {
        if (!$this->price || !$this->original_price || $this->original_price <= $this->price) {
            return null;
        }

        return (int) round((($this->original_price - $this->price) / $this->original_price) * 100);
    }

    public function getFeaturesTextAttribute(): string
    {
        if (!is_array($this->features)) {
            return '';
        }

        return implode("\n", $this->features);
    }

    public function getResolvedWhatsappMessageAttribute(): string
    {
        if (!empty($this->whatsapp_message)) {
            return $this->whatsapp_message;
        }

        $brand = SiteSetting::getValue('brand_name', 'Kami');
        return "Halo {$brand}, saya mau konsultasi dan tanya harga tentang {$this->name}";
    }

    public static function generateUniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $base = Str::slug($name);
        if (empty($base)) {
            $base = 'produk';
        }

        $slug = $base;
        $counter = 2;

        while (static::where('slug', $slug)
            ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
            ->exists()) {
            $slug = $base . '-' . $counter;
            $counter++;
        }

        return $slug;
    }
}
