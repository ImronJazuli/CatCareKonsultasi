<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class KasirRoleTest extends TestCase
{
    use RefreshDatabase;

    public function test_kasir_and_admin_are_redirected_to_unified_admin_workspace(): void
    {
        config(['catcare.pos_enabled' => true]);

        $kasir = User::factory()->kasir()->create();
        $admin = User::factory()->admin()->create();

        $this->actingAs($kasir)
            ->get('/dashboard')
            ->assertRedirect(route('admin.dashboard', absolute: false));

        $this->actingAs($kasir)
            ->get('/kasir')
            ->assertRedirect(route('admin.dashboard', absolute: false));

        $this->actingAs($admin)
            ->get('/kasir')
            ->assertRedirect(route('admin.dashboard', absolute: false));
    }

    public function test_kasir_can_access_admin_workspace_data_and_chat_but_not_product_crud(): void
    {
        config(['catcare.pos_enabled' => true]);

        $kasir = User::factory()->kasir()->create();
        $product = Product::factory()->create();

        $this->actingAs($kasir)->get('/admin')->assertOk()->assertSee('admin-workspace-root');
        $this->actingAs($kasir)->get('/admin/products')->assertOk();

        $this->actingAs($kasir)
            ->getJson('/admin/data')
            ->assertOk()
            ->assertJsonPath('user.role', User::ROLE_KASIR)
            ->assertJsonPath('user.canManageProducts', false)
            ->assertJsonPath('urls.productsStore', null);

        $this->actingAs($kasir)->get('/chat')->assertOk();

        // Product CRUD remains strictly admin-only
        $this->actingAs($kasir)->get('/admin/products/create')->assertForbidden();
        $this->actingAs($kasir)->postJson('/admin/products', [])->assertForbidden();
        $this->actingAs($kasir)->get("/admin/products/{$product->id}/edit")->assertForbidden();
        $this->actingAs($kasir)->patchJson("/admin/products/{$product->id}", [])->assertForbidden();
        $this->actingAs($kasir)->deleteJson("/admin/products/{$product->id}")->assertForbidden();
    }

    public function test_customer_cannot_access_admin_or_kasir_endpoints(): void
    {
        $customer = User::factory()->create(['role' => User::ROLE_CUSTOMER]);
        $product = Product::factory()->create(['price' => 30000, 'stock' => 5]);

        $this->actingAs($customer)->get('/kasir')->assertForbidden();
        $this->actingAs($customer)->get('/admin')->assertForbidden();
        $this->actingAs($customer)->getJson('/admin/data')->assertForbidden();
        $this->actingAs($customer)->postJson('/admin/pos', [
            'payment_method' => 'Tunai',
            'paid_amount' => 30000,
            'items' => [['product_id' => $product->id, 'quantity' => 1]],
        ])->assertForbidden();
        $this->actingAs($customer)->patchJson('/admin/profile', [
            'name' => 'Hacker',
            'email' => $customer->email,
        ])->assertForbidden();
    }

    public function test_kasir_can_checkout_pos_transaction_and_view_receipt(): void
    {
        config(['catcare.pos_enabled' => true]);

        $kasir = User::factory()->kasir()->create(['name' => 'Siti Kasir']);
        $p1 = Product::factory()->create(['name' => 'Royal Canin 400g', 'price' => 89000, 'stock' => 10]);
        $p2 = Product::factory()->create(['name' => 'Kalung Kucing', 'price' => 25000, 'stock' => 4]);

        $response = $this->actingAs($kasir)->postJson('/admin/pos', [
            'customer_name' => 'Andi',
            'notes' => 'Titip pakan',
            'payment_method' => 'Tunai',
            'paid_amount' => 150000,
            'items' => [
                ['product_id' => $p1->id, 'quantity' => 1],
                ['product_id' => $p2->id, 'quantity' => 2],
            ],
        ]);

        $response->assertCreated()
            ->assertJsonPath('transaction.customer', 'Andi')
            ->assertJsonPath('transaction.cashier', 'Siti Kasir')
            ->assertJsonPath('transaction.totalAmount', 139000)
            ->assertJsonPath('transaction.changeAmount', 11000)
            ->assertJsonPath('dashboard.analytics.todayTransactionsCount', 1)
            ->assertJsonPath('dashboard.analytics.todaySales', 139000);

        $transaction = Transaction::firstOrFail();
        $this->assertSame($kasir->id, $transaction->user_id);
        $this->assertSame(9, $p1->fresh()->stock);
        $this->assertSame(2, $p2->fresh()->stock);

        $this->actingAs($kasir)
            ->get(route('kasir.transactions.receipt', $transaction))
            ->assertRedirect(route('admin.transactions.receipt', $transaction, absolute: false));

        $this->actingAs($kasir)
            ->get(route('admin.transactions.receipt', $transaction))
            ->assertOk()
            ->assertSee($transaction->invoice_code)
            ->assertSee('Siti Kasir')
            ->assertSee('139.000')
            ->assertSee(route('admin.pos.index', absolute: false));
    }

    public function test_kasir_pos_rejects_insufficient_stock_and_underpayment(): void
    {
        config(['catcare.pos_enabled' => true]);

        $kasir = User::factory()->kasir()->create();
        $product = Product::factory()->create(['name' => 'Pasir Kucing', 'price' => 60000, 'stock' => 2]);

        $this->actingAs($kasir)
            ->postJson('/admin/pos', [
                'payment_method' => 'QRIS',
                'paid_amount' => 180000,
                'items' => [['product_id' => $product->id, 'quantity' => 3]],
            ])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['items']);

        $this->actingAs($kasir)
            ->postJson('/admin/pos', [
                'payment_method' => 'Tunai',
                'paid_amount' => 50000,
                'items' => [['product_id' => $product->id, 'quantity' => 1]],
            ])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['paid_amount']);

        $this->assertSame(0, Transaction::count());
        $this->assertSame(2, $product->fresh()->stock);
    }

    public function test_kasir_can_update_profile_without_changing_role(): void
    {
        config(['catcare.pos_enabled' => true]);

        $kasir = User::factory()->kasir()->create(['email' => 'kasir@catcare.test']);

        $this->actingAs($kasir)
            ->patchJson('/admin/profile', [
                'name' => 'Kasir Shift Pagi',
                'email' => 'kasir@catcare.test',
                'role' => User::ROLE_ADMIN,
            ])
            ->assertOk()
            ->assertJsonPath('user.name', 'Kasir Shift Pagi')
            ->assertJsonPath('user.role', User::ROLE_KASIR);

        $this->assertSame('Kasir Shift Pagi', $kasir->fresh()->name);
        $this->assertSame(User::ROLE_KASIR, $kasir->fresh()->role);
    }

    public function test_admin_can_manage_products_via_json_api_in_admin_workspace(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->getJson('/admin/data')
            ->assertOk()
            ->assertJsonPath('user.role', User::ROLE_ADMIN)
            ->assertJsonPath('user.canManageProducts', true);

        $createRes = $this->actingAs($admin)->postJson('/admin/products', [
            'name' => 'Sampo Kucing Anti Jamur',
            'category' => 'Perawatan & Kebersihan',
            'price' => 65000,
            'stock' => 12,
            'description' => 'Formulanya lembut untuk kulit sensitif.',
        ]);

        $createRes->assertCreated()
            ->assertJsonPath('product.name', 'Sampo Kucing Anti Jamur')
            ->assertJsonPath('dashboard.analytics.totalProductsCount', 1);

        $productId = (int) $createRes->json('product.id');

        $this->actingAs($admin)
            ->patchJson("/admin/products/{$productId}", [
                'name' => 'Sampo Kucing Anti Jamur 250ml',
                'category' => 'Perawatan & Kebersihan',
                'price' => 70000,
                'stock' => 8,
                'description' => 'Kemasan baru 250ml.',
            ])
            ->assertOk()
            ->assertJsonPath('product.price', 70000)
            ->assertJsonPath('product.stock', 8);

        $this->actingAs($admin)
            ->deleteJson("/admin/products/{$productId}")
            ->assertOk()
            ->assertJsonPath('dashboard.analytics.totalProductsCount', 0);
    }

    public function test_kasir_and_pos_routes_are_blocked_when_pos_flag_is_disabled(): void
    {
        config(['catcare.pos_enabled' => false]);

        $kasir = User::factory()->kasir()->create();
        $admin = User::factory()->admin()->create();
        $product = Product::factory()->create(['price' => 30000, 'stock' => 5]);

        $tx = Transaction::create([
            'invoice_code' => 'CC-TEST-001',
            'user_id' => $admin->id,
            'customer_name' => 'Uji',
            'payment_method' => 'Tunai',
            'total_amount' => 30000,
            'paid_amount' => 30000,
            'change_amount' => 0,
        ]);

        // Role kasir dinonaktifkan saat pos_enabled = false
        $this->actingAs($kasir)->get('/dashboard')->assertForbidden();
        $this->actingAs($kasir)->get('/kasir')->assertForbidden();
        $this->actingAs($kasir)->get('/admin')->assertForbidden();
        $this->actingAs($kasir)->get('/admin/products')->assertForbidden();
        $this->actingAs($kasir)->get('/chat')->assertForbidden();

        // Admin tetap bisa akses /admin & /admin/products, tetapi rute POS/Transaksi diblokir
        $this->actingAs($admin)->get('/admin')->assertOk();
        $this->actingAs($admin)->getJson('/admin/data')
            ->assertOk()
            ->assertJsonPath('posEnabled', false);
        $this->actingAs($admin)->get('/admin/pos')->assertForbidden();
        $this->actingAs($admin)->postJson('/admin/pos', [
            'payment_method' => 'Tunai',
            'paid_amount' => 30000,
            'items' => [['product_id' => $product->id, 'quantity' => 1]],
        ])->assertForbidden();
        $this->actingAs($admin)->get('/admin/transactions')->assertForbidden();
        $this->actingAs($admin)->get(route('admin.transactions.show', $tx))->assertForbidden();
        $this->actingAs($admin)->get(route('admin.transactions.receipt', $tx))->assertForbidden();
        $this->actingAs($admin)->get('/kasir')->assertForbidden();
    }
}
