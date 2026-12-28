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

    public function test_admin_can_access_all_kasir_routes_and_legacy_kasir_redirects(): void
    {
        $admin = User::factory()->admin()->create();
        $product = Product::factory()->create();

        $this->actingAs($admin)
            ->get('/dashboard')
            ->assertRedirect(route('admin.dashboard', absolute: false));

        $this->actingAs($admin)
            ->get('/kasir')
            ->assertRedirect(route('admin.dashboard', absolute: false));

        $this->actingAs($admin)->get('/admin')->assertOk()->assertSee('admin-workspace-root');
        $this->actingAs($admin)->get('/admin/pos')->assertOk()->assertSee('admin-workspace-root');
        $this->actingAs($admin)->get('/admin/products')->assertOk();
        $this->actingAs($admin)->get('/admin/transactions')->assertOk();
        $this->actingAs($admin)->get('/chat')->assertOk();

        $this->actingAs($admin)
            ->getJson('/admin/data')
            ->assertOk()
            ->assertJsonPath('posEnabled', true)
            ->assertJsonPath('user.role', User::ROLE_ADMIN)
            ->assertJsonPath('user.canManageProducts', true)
            ->assertJsonPath('urls.checkout', route('admin.pos.store'))
            ->assertJsonPath('urls.productsStore', route('admin.products.store'));

        $this->actingAs($admin)->get('/admin/products/create')->assertOk();
        $this->actingAs($admin)->get("/admin/products/{$product->id}/edit")->assertOk();
    }

    public function test_customer_and_retired_kasir_role_cannot_access_admin_or_kasir_endpoints(): void
    {
        $customer = User::factory()->create(['role' => User::ROLE_CUSTOMER]);
        $legacyKasir = User::factory()->create(['role' => 'kasir']);
        $product = Product::factory()->create(['price' => 30000, 'stock' => 5]);

        foreach ([$customer, $legacyKasir] as $user) {
            $this->actingAs($user)->get('/kasir')->assertForbidden();
            $this->actingAs($user)->get('/admin')->assertForbidden();
            $this->actingAs($user)->get('/admin/pos')->assertForbidden();
            $this->actingAs($user)->getJson('/admin/data')->assertForbidden();
            $this->actingAs($user)->postJson('/admin/pos', [
                'payment_method' => 'Tunai',
                'paid_amount' => 30000,
                'items' => [['product_id' => $product->id, 'quantity' => 1]],
            ])->assertForbidden();
            $this->actingAs($user)->patchJson('/admin/profile', [
                'name' => 'Unauthorized',
                'email' => $user->email,
            ])->assertForbidden();
        }

        // Peran 'kasir' yang sudah pensiun juga tidak bisa mengakses /dashboard ataupun /chat
        $this->actingAs($legacyKasir)->get('/dashboard')->assertForbidden();
        $this->actingAs($legacyKasir)->get('/chat')->assertForbidden();
    }

    public function test_admin_can_checkout_pos_transaction_via_json_and_view_receipt(): void
    {
        $admin = User::factory()->admin()->create(['name' => 'Admin Pengelola']);
        $p1 = Product::factory()->create(['name' => 'Royal Canin 400g', 'price' => 89000, 'stock' => 10]);
        $p2 = Product::factory()->create(['name' => 'Kalung Kucing', 'price' => 25000, 'stock' => 4]);

        $response = $this->actingAs($admin)->postJson('/admin/pos', [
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
            ->assertJsonPath('transaction.cashier', 'Admin Pengelola')
            ->assertJsonPath('transaction.totalAmount', 139000)
            ->assertJsonPath('transaction.changeAmount', 11000)
            ->assertJsonPath('dashboard.analytics.todayTransactionsCount', 1)
            ->assertJsonPath('dashboard.analytics.todaySales', 139000);

        $transaction = Transaction::firstOrFail();
        $this->assertSame($admin->id, $transaction->user_id);
        $this->assertSame(9, $p1->fresh()->stock);
        $this->assertSame(2, $p2->fresh()->stock);

        $this->actingAs($admin)
            ->get(route('kasir.transactions.receipt', $transaction))
            ->assertRedirect(route('admin.transactions.receipt', $transaction, absolute: false));

        $this->actingAs($admin)
            ->get(route('admin.transactions.receipt', $transaction))
            ->assertOk()
            ->assertSee($transaction->invoice_code)
            ->assertSee('Admin Pengelola')
            ->assertSee('139.000')
            ->assertSee(route('admin.pos.index', absolute: false));
    }

    public function test_admin_pos_json_rejects_insufficient_stock_and_underpayment(): void
    {
        $admin = User::factory()->admin()->create();
        $product = Product::factory()->create(['name' => 'Pasir Kucing', 'price' => 60000, 'stock' => 2]);

        $this->actingAs($admin)
            ->postJson('/admin/pos', [
                'payment_method' => 'QRIS',
                'paid_amount' => 180000,
                'items' => [['product_id' => $product->id, 'quantity' => 3]],
            ])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['items']);

        $this->actingAs($admin)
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

    public function test_admin_can_update_profile_without_changing_role(): void
    {
        $admin = User::factory()->admin()->create(['email' => 'admin.shift@catcare.test']);

        $this->actingAs($admin)
            ->patchJson('/admin/profile', [
                'name' => 'Admin Shift Pagi',
                'email' => 'admin.shift@catcare.test',
                'role' => User::ROLE_CUSTOMER,
            ])
            ->assertOk()
            ->assertJsonPath('user.name', 'Admin Shift Pagi')
            ->assertJsonPath('user.role', User::ROLE_ADMIN);

        $this->assertSame('Admin Shift Pagi', $admin->fresh()->name);
        $this->assertSame(User::ROLE_ADMIN, $admin->fresh()->role);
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
            'category' => 'Aksesoris',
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
                'category' => 'Aksesoris',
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

    public function test_pos_routes_can_still_be_disabled_via_pos_flag(): void
    {
        config(['catcare.pos_enabled' => false]);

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
