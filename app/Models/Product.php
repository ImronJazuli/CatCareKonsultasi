<?php

namespace App\Models;

use Database\Factories\ProductFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Product extends Model
{
    /** @use HasFactory<ProductFactory> */
    use HasFactory;

    public const LOW_STOCK_THRESHOLD = 5;

    public const CATEGORIES = [
        'Makanan',
        'Aksesoris',
    ];

    public const LEGACY_HIDDEN_CATEGORY = 'Vitamin & Kesehatan';

    protected $fillable = [
        'sku',
        'name',
        'category',
        'price',
        'stock',
        'description',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'integer',
            'stock' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (Product $product): void {
            if (empty($product->sku)) {
                $product->sku = 'CC-PRD-'.strtoupper(Str::random(6));
            }
            if ($product->is_active === null) {
                $product->is_active = $product->category !== self::LEGACY_HIDDEN_CATEGORY;
            }
        });
    }

    public function transactionItems(): HasMany
    {
        return $this->hasMany(TransactionItem::class);
    }

    public function stockMovements(): HasMany
    {
        return $this->hasMany(StockMovement::class)->latest('id');
    }

    public function scopeLowStock(Builder $query, int $threshold = self::LOW_STOCK_THRESHOLD): Builder
    {
        return $query->where('stock', '<=', $threshold);
    }

    public function scopeCustomerCatalog(Builder $query): Builder
    {
        $allowedCategories = config('catcare.product_categories', self::CATEGORIES);

        return $query
            ->where('is_active', true)
            ->whereIn('category', $allowedCategories);
    }

    public function formattedPrice(): string
    {
        return 'Rp ' . number_format($this->price, 0, ',', '.');
    }

    public function photoUrl(): ?string
    {
        $name = mb_strtolower($this->name);
        $map = [
            'royal canin' => 'images/products/01_dry_food.jpg',
            'whiskas' => 'images/products/02_wet_food.jpg',
            'pasir' => 'images/products/03_bentonite_litter.jpg',
            'bentonite' => 'images/products/03_bentonite_litter.jpg',
            'kalung' => 'images/products/04_collar_bell.jpg',
            'sisir' => 'images/products/05_slicker_brush.jpg',
            'slicker' => 'images/products/05_slicker_brush.jpg',
            'shampo' => 'images/products/06_shampoo_aloe.jpg',
            'aloe vera' => 'images/products/06_shampoo_aloe.jpg',
            'mangkuk' => 'images/products/07_double_bowl.jpg',
            'mainan' => 'images/products/08_feather_wand.jpg',
            'tongkat bulu' => 'images/products/08_feather_wand.jpg',
            'tas gendong' => 'images/products/09_astro_carrier.jpg',
            'kapsul astronot' => 'images/products/09_astro_carrier.jpg',
            'pet cargo' => 'images/products/09_astro_carrier.jpg',
        ];

        foreach ($map as $keyword => $relativePath) {
            if (str_contains($name, $keyword) && file_exists(public_path($relativePath))) {
                return asset($relativePath);
            }
        }

        return null;
    }

    public function frameToneColor(): string
    {
        if ($this->stock <= 0) {
            return '#fecdd3';
        }

        if ($this->stock <= self::LOW_STOCK_THRESHOLD) {
            return '#fcd34d';
        }

        if ($this->category === 'Makanan') {
            return '#9ec2ff';
        }

        $name = mb_strtolower($this->name);

        if (str_contains($name, 'pasir') || str_contains($name, 'bentonite')) {
            return '#d8cffc';
        }

        if (str_contains($name, 'sisir') || str_contains($name, 'shampo')) {
            return '#8fd4c1';
        }

        return '#f2b6df';
    }
}
