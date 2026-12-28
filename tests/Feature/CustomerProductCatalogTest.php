<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CustomerProductCatalogTest extends TestCase
{
    use RefreshDatabase;

    public function test_customer_can_browse_filter_search_and_view_active_ta_products_only(): void
    {
        $customer = User::factory()->customer()->create();

        $makanan = Product::factory()->create([
            'sku' => 'CC-MK-001',
            'name' => 'Royal Canin Indoor 400g',
            'category' => 'Makanan',
            'price' => 89000,
            'stock' => 14,
            'is_active' => true,
        ]);

        $aksesoris = Product::factory()->create([
            'sku' => 'CC-AK-002',
            'name' => 'Kalung Lonceng Cat Care',
            'category' => 'Aksesoris',
            'price' => 25000,
            'stock' => 0,
            'is_active' => true,
        ]);

        // Archived / hidden vitamin category should NEVER appear in customer catalog
        $vitamin = Product::factory()->create([
            'sku' => 'CC-VT-099',
            'name' => 'Obat Vitamin Tersembunyi',
            'category' => 'Vitamin & Kesehatan',
            'price' => 95000,
            'stock' => 10,
            'is_active' => false,
        ]);

        // Inactive accessory should also be hidden from customer catalog
        $archivedAcc = Product::factory()->create([
            'name' => 'Kandang Arsip Lama',
            'category' => 'Aksesoris',
            'price' => 150000,
            'stock' => 5,
            'is_active' => false,
        ]);

        $res = $this->actingAs($customer)->get(route('products.catalog'));
        $res->assertOk()
            ->assertSee('Royal Canin Indoor 400g')
            ->assertSee('Kalung Lonceng Cat Care')
            ->assertDontSee('Obat Vitamin Tersembunyi')
            ->assertDontSee('Kandang Arsip Lama');

        // Filter available stock only + category Makanan
        $this->actingAs($customer)
            ->get(route('products.catalog', ['category' => 'Makanan', 'stock' => 'available']))
            ->assertOk()
            ->assertSee('Royal Canin Indoor 400g')
            ->assertDontSee('Kalung Lonceng Cat Care');

        // Search by SKU
        $this->actingAs($customer)
            ->get(route('products.catalog', ['q' => 'CC-AK-002']))
            ->assertOk()
            ->assertSee('Kalung Lonceng Cat Care')
            ->assertDontSee('Royal Canin Indoor 400g');

        // Product detail works for active TA item, 404 for hidden vitamin item
        $this->actingAs($customer)
            ->get(route('products.catalog.show', $makanan))
            ->assertOk()
            ->assertSee('CC-MK-001');

        $this->actingAs($customer)
            ->get(route('products.catalog.show', $vitamin))
            ->assertNotFound();

        $this->actingAs($customer)
            ->get(route('products.catalog.show', $archivedAcc))
            ->assertNotFound();
    }
}
