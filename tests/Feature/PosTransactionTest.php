<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PosTransactionTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_update_and_delete_product(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->get('/admin/products/create')->assertOk();

        $createResponse = $this->actingAs($admin)->post('/admin/products', [
            'name' => 'Vitamin Kucing Uji',
            'category' => 'Vitamin & Kesehatan',
            'price' => 45000,
            'stock' => 10,
            'description' => 'Produk uji CRUD kasir.',
        ]);

        $createResponse->assertRedirect(route('admin.products.index'));
        $product = Product::where('name', 'Vitamin Kucing Uji')->firstOrFail();
        $this->assertSame(45000, $product->price);
        $this->assertSame(10, $product->stock);

        $this->actingAs($admin)->get("/admin/products/{$product->id}/edit")->assertOk();

        $updateResponse = $this->actingAs($admin)->put("/admin/products/{$product->id}", [
            'name' => 'Vitamin Kucing Uji v2',
            'category' => 'Vitamin & Kesehatan',
            'price' => 50000,
            'stock' => 15,
            'description' => 'Updated.',
        ]);

        $updateResponse->assertRedirect(route('admin.products.index'));
        $this->assertSame(50000, $product->fresh()->price);
        $this->assertSame(15, $product->fresh()->stock);

        $deleteResponse = $this->actingAs($admin)->delete("/admin/products/{$product->id}");
        $deleteResponse->assertRedirect(route('admin.products.index'));
        $this->assertNull($product->fresh());
    }

    public function test_admin_pos_transaction_decrements_stock_and_creates_receipt(): void
    {
        config(['catcare.pos_enabled' => true]);

        $admin = User::factory()->admin()->create();
        $p1 = Product::factory()->create(['name' => 'Pasir Kucing', 'price' => 50000, 'stock' => 10]);
        $p2 = Product::factory()->create(['name' => 'Kalung Kucing', 'price' => 25000, 'stock' => 6]);

        $response = $this->actingAs($admin)->post('/admin/pos', [
            'customer_name' => 'Budi',
            'payment_method' => 'Tunai',
            'paid_amount' => 150000,
            'items' => [
                ['product_id' => $p1->id, 'quantity' => 2],
                ['product_id' => $p2->id, 'quantity' => 1],
            ],
        ]);

        $transaction = Transaction::with('items')->firstOrFail();
        $response->assertRedirect(route('admin.transactions.receipt', $transaction));

        $this->assertSame(125000, $transaction->total_amount);
        $this->assertSame(150000, $transaction->paid_amount);
        $this->assertSame(25000, $transaction->change_amount);
        $this->assertCount(2, $transaction->items);

        $this->assertSame(8, $p1->fresh()->stock);
        $this->assertSame(5, $p2->fresh()->stock);

        $this->actingAs($admin)
            ->get(route('admin.transactions.show', $transaction))
            ->assertOk()
            ->assertSee($transaction->invoice_code);

        $this->actingAs($admin)
            ->get(route('admin.transactions.receipt', $transaction))
            ->assertOk()
            ->assertSee($transaction->invoice_code)
            ->assertSee('Pasir Kucing')
            ->assertSee('125.000');
    }

    public function test_pos_rejects_insufficient_stock_and_rolls_back_transaction(): void
    {
        config(['catcare.pos_enabled' => true]);

        $admin = User::factory()->admin()->create();
        $p1 = Product::factory()->create(['name' => 'Makanan Kucing', 'price' => 40000, 'stock' => 10]);
        $p2 = Product::factory()->create(['name' => 'Sisir Bulu', 'price' => 30000, 'stock' => 2]);

        $response = $this->actingAs($admin)
            ->from('/admin/pos')
            ->post('/admin/pos', [
                'payment_method' => 'QRIS',
                'paid_amount' => 200000,
                'items' => [
                    ['product_id' => $p1->id, 'quantity' => 3],
                    ['product_id' => $p2->id, 'quantity' => 5], // melebihi stok (2)
                ],
            ]);

        $response->assertRedirect('/admin/pos');
        $response->assertSessionHasErrors('items');

        $this->assertSame(0, Transaction::count());
        $this->assertSame(10, $p1->fresh()->stock);
        $this->assertSame(2, $p2->fresh()->stock);
    }

    public function test_pos_rejects_underpayment(): void
    {
        config(['catcare.pos_enabled' => true]);

        $admin = User::factory()->admin()->create();
        $product = Product::factory()->create(['price' => 50000, 'stock' => 5]);

        $response = $this->actingAs($admin)
            ->from('/admin/pos')
            ->post('/admin/pos', [
                'payment_method' => 'Tunai',
                'paid_amount' => 40000,
                'items' => [
                    ['product_id' => $product->id, 'quantity' => 1],
                ],
            ]);

        $response->assertRedirect('/admin/pos');
        $response->assertSessionHasErrors('paid_amount');
        $this->assertSame(0, Transaction::count());
        $this->assertSame(5, $product->fresh()->stock);
    }
}
