<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\StockMovement;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StockMovementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_product_creation_restock_adjustment_and_pos_checkout_record_stock_movements(): void
    {
        $admin = User::factory()->admin()->create(['name' => 'Admin Toko']);
        $customer = User::factory()->customer()->create();

        // 1. Admin creates a product with initial stock 10 -> logs 'in'
        $createRes = $this->actingAs($admin)->postJson(route('admin.products.store'), [
            'sku' => 'CC-SNACK-10',
            'name' => 'Snack Kucing Salmon',
            'category' => 'Makanan',
            'price' => 30000,
            'stock' => 10,
            'is_active' => true,
        ]);

        $createRes->assertCreated();
        $product = Product::where('sku', 'CC-SNACK-10')->firstOrFail();

        $this->assertDatabaseHas('stock_movements', [
            'product_id' => $product->id,
            'user_id' => $admin->id,
            'type' => StockMovement::TYPE_IN,
            'quantity' => 10,
            'stock_before' => 0,
            'stock_after' => 10,
            'reference_type' => 'admin_create',
        ]);

        // 2. Admin adjusts stock (+5 restok)
        $adjustRes = $this->actingAs($admin)->postJson(route('admin.products.stock', $product), [
            'type' => StockMovement::TYPE_IN,
            'quantity' => 5,
            'notes' => 'Restok kiriman supplier',
        ]);

        $adjustRes->assertOk()
            ->assertJsonPath('product.stock', 15)
            ->assertJsonPath('movement.stockBefore', 10)
            ->assertJsonPath('movement.stockAfter', 15);

        $this->assertSame(15, $product->fresh()->stock);

        // 3. Rejects excessive stock-out (> current stock 15)
        $this->actingAs($admin)->postJson(route('admin.products.stock', $product), [
            'type' => StockMovement::TYPE_OUT,
            'quantity' => 99,
        ])->assertStatus(422)->assertJsonValidationErrors(['quantity']);

        // 4. POS checkout logs 'out' movement automatically
        $this->actingAs($admin)->postJson(route('admin.pos.store'), [
            'customer_name' => 'Pembeli Langsung',
            'payment_method' => 'Tunai',
            'paid_amount' => 100000,
            'items' => [
                ['product_id' => $product->id, 'quantity' => 3],
            ],
        ])->assertCreated();

        $this->assertSame(12, $product->fresh()->stock);

        $this->assertDatabaseHas('stock_movements', [
            'product_id' => $product->id,
            'user_id' => $admin->id,
            'type' => StockMovement::TYPE_OUT,
            'quantity' => 3,
            'stock_before' => 15,
            'stock_after' => 12,
            'reference_type' => 'pos_transaction',
        ]);

        // 5. Non-admin cannot adjust stock
        $this->actingAs($customer)
            ->postJson(route('admin.products.stock', $product), [
                'type' => StockMovement::TYPE_IN,
                'quantity' => 5,
            ])
            ->assertStatus(403);
    }
}
