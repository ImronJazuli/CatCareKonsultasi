<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class ProductCatalogController extends Controller
{
    public function index(Request $request): View|JsonResponse
    {
        $q = trim((string) $request->query('q', ''));
        $category = trim((string) $request->query('category', ''));
        $stockFilter = trim((string) $request->query('stock', ''));
        $sort = trim((string) $request->query('sort', 'latest'));

        $categories = config('catcare.product_categories', Product::CATEGORIES);

        if (! Schema::hasTable('products')) {
            return view('products.catalog', [
                'products' => collect(),
                'q' => $q,
                'category' => $category,
                'stockFilter' => $stockFilter,
                'sort' => $sort,
                'categories' => $categories,
                'totalCatalogCount' => 0,
                'categoryCounts' => [],
            ]);
        }

        $baseCatalog = Product::query()->customerCatalog()->get(['id', 'category', 'stock']);
        $totalCatalogCount = $baseCatalog->count();
        $categoryCounts = $baseCatalog->groupBy('category')->map->count()->all();

        $query = Product::query()
            ->customerCatalog()
            ->when(
                $category !== '' && in_array($category, $categories, true),
                fn ($builder) => $builder->where('category', $category)
            )
            ->when(
                $stockFilter === 'available',
                fn ($builder) => $builder->where('stock', '>', 0)
            )
            ->when(
                $stockFilter === 'low',
                fn ($builder) => $builder->where('stock', '>', 0)->where('stock', '<=', Product::LOW_STOCK_THRESHOLD)
            )
            ->when($q !== '', function ($builder) use ($q) {
                $builder->where(function ($sub) use ($q) {
                    $sub->where('name', 'like', "%{$q}%")
                        ->orWhere('sku', 'like', "%{$q}%")
                        ->orWhere('description', 'like', "%{$q}%");
                });
            });

        match ($sort) {
            'price_asc' => $query->orderBy('price')->orderBy('name'),
            'price_desc' => $query->orderByDesc('price')->orderBy('name'),
            'stock_desc' => $query->orderByDesc('stock')->orderBy('name'),
            default => $query->orderByDesc('id'),
        };

        $products = $query->paginate(9)->withQueryString();

        if ($request->expectsJson()) {
            return response()->json($products);
        }

        return view('products.catalog', [
            'products' => $products,
            'q' => $q,
            'category' => $category,
            'stockFilter' => $stockFilter,
            'sort' => $sort,
            'categories' => $categories,
            'totalCatalogCount' => $totalCatalogCount,
            'categoryCounts' => $categoryCounts,
        ]);
    }

    public function show(Product $product): View
    {
        $allowedCategories = config('catcare.product_categories', Product::CATEGORIES);
        abort_unless(
            $product->is_active && in_array($product->category, $allowedCategories, true),
            404
        );

        $related = Product::query()
            ->customerCatalog()
            ->where('id', '!=', $product->id)
            ->where('category', $product->category)
            ->where('stock', '>', 0)
            ->take(3)
            ->get();

        return view('products.show', [
            'product' => $product,
            'relatedProducts' => $related,
        ]);
    }
}
