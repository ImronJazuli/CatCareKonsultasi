<?php

namespace App\Services;

use App\Models\Product;
use App\Models\Transaction;
use App\Models\TransactionItem;
use App\Models\User;

class AdminWorkspaceService
{
    private const HUES = [252, 275, 206, 162, 181, 35, 25, 195, 330, 145];

    /**
     * Build the full state payload for the unified Admin & Kasir React workspace.
     *
     * @param  array<string, mixed>  $overrides
     * @return array<string, mixed>
     */
    public function buildPayload(User $user, array $overrides = []): array
    {
        $now = now();
        $currentYear = $now->year;
        $todayStart = $now->copy()->startOfDay();
        $yesterdayStart = $now->copy()->subDay()->startOfDay();
        $thisMonthStart = $now->copy()->startOfMonth();
        $prevMonthStart = $now->copy()->subMonthNoOverflow()->startOfMonth();
        $prevMonthEnd = $now->copy()->subMonthNoOverflow()->endOfMonth();
        $fourWeeksAgo = $now->copy()->subDays(28)->startOfDay();

        $products = Product::query()
            ->orderByDesc('stock')
            ->orderBy('name')
            ->get();

        $lowStockProducts = $products
            ->filter(fn (Product $p) => $p->stock <= Product::LOW_STOCK_THRESHOLD)
            ->sortBy('stock')
            ->values();

        $recentTransactions = Transaction::query()
            ->with(['user', 'items'])
            ->latest()
            ->take(60)
            ->get();

        $initialOrderId = isset($overrides['initialOrderId']) ? (int) $overrides['initialOrderId'] : null;
        if ($initialOrderId && ! $recentTransactions->contains('id', $initialOrderId)) {
            $specificTx = Transaction::query()->with(['user', 'items'])->find($initialOrderId);
            if ($specificTx) {
                $recentTransactions->prepend($specificTx);
            }
        }

        $yearlyTransactions = Transaction::query()
            ->where('created_at', '>=', $now->copy()->subYear()->startOfYear())
            ->select(['id', 'total_amount', 'payment_method', 'created_at'])
            ->get();

        $monthlyCur = array_fill(0, 12, 0);
        $monthlyPrev = array_fill(0, 12, 0);
        $heatmap = array_fill(0, 4, array_fill(0, 7, 0));
        $paymentCounts = array_fill_keys(Transaction::PAYMENT_METHODS, 0);
        $dailyTrend = array_fill(0, 8, 0);

        $todaySales = 0;
        $yesterdaySales = 0;
        $todayTransactionsCount = 0;
        $monthSales = 0;
        $prevMonthSales = 0;
        $monthTransactionsCount = 0;

        foreach ($yearlyTransactions as $tx) {
            $created = $tx->created_at;
            if (! $created) {
                continue;
            }

            if ($created->year === $currentYear) {
                $monthlyCur[$created->month - 1] += $tx->total_amount;
            } elseif ($created->year === $currentYear - 1) {
                $monthlyPrev[$created->month - 1] += $tx->total_amount;
            }

            if ($created->gte($todayStart)) {
                $todaySales += $tx->total_amount;
                $todayTransactionsCount++;
            } elseif ($created->gte($yesterdayStart) && $created->lt($todayStart)) {
                $yesterdaySales += $tx->total_amount;
            }

            if ($created->gte($thisMonthStart)) {
                $monthSales += $tx->total_amount;
                $monthTransactionsCount++;
                if (array_key_exists($tx->payment_method, $paymentCounts)) {
                    $paymentCounts[$tx->payment_method]++;
                }
            } elseif ($created->gte($prevMonthStart) && $created->lte($prevMonthEnd)) {
                $prevMonthSales += $tx->total_amount;
            }

            if ($created->gte($fourWeeksAgo)) {
                $col = $created->dayOfWeekIso - 1;
                $hour = $created->hour;
                $row = $hour < 8 ? 0 : ($hour < 12 ? 1 : ($hour < 16 ? 2 : 3));
                $heatmap[$row][$col]++;
            }

            $daysAgo = (int) $created->copy()->startOfDay()->diffInDays($todayStart, false);
            if ($daysAgo >= 0 && $daysAgo < 8) {
                $dailyTrend[7 - $daysAgo] += $tx->total_amount;
            }
        }

        $todayItemsSold = (int) TransactionItem::query()
            ->join('transactions', 'transaction_items.transaction_id', '=', 'transactions.id')
            ->where('transactions.created_at', '>=', $todayStart)
            ->sum('transaction_items.quantity');

        $monthItemsSold = (int) TransactionItem::query()
            ->join('transactions', 'transaction_items.transaction_id', '=', 'transactions.id')
            ->where('transactions.created_at', '>=', $thisMonthStart)
            ->sum('transaction_items.quantity');

        $prevMonthItemsSold = (int) TransactionItem::query()
            ->join('transactions', 'transaction_items.transaction_id', '=', 'transactions.id')
            ->whereBetween('transactions.created_at', [$prevMonthStart, $prevMonthEnd])
            ->sum('transaction_items.quantity');

        $avgOrderValue = $monthTransactionsCount > 0
            ? (int) round($monthSales / $monthTransactionsCount)
            : 0;

        $shiftCount = Transaction::query()
            ->where('user_id', $user->id)
            ->where('created_at', '>=', $todayStart)
            ->count();

        $shiftSales = (int) Transaction::query()
            ->where('user_id', $user->id)
            ->where('created_at', '>=', $todayStart)
            ->sum('total_amount');

        $paymentBreakdown = collect(Transaction::PAYMENT_METHODS)
            ->map(fn (string $method) => [
                'label' => $method,
                'value' => $paymentCounts[$method] ?? 0,
            ])
            ->values()
            ->all();

        $posEnabled = (bool) config('catcare.pos_enabled', false);

        $lowStockNotices = $lowStockProducts->take(4)->map(fn (Product $p) => [
            'id' => 'stock-'.$p->id,
            'kind' => 'stock',
            'text' => $p->stock === 0
                ? "{$p->name} stok habis (0)"
                : "{$p->name} stok menipis ({$p->stock} unit)",
            'ago' => 5,
        ]);

        $recentTxNotices = $posEnabled
            ? $recentTransactions->take(2)->map(fn (Transaction $tx) => [
                'id' => 'tx-'.$tx->id,
                'kind' => 'tx',
                'text' => "Transaksi {$tx->invoice_code} (".($tx->customer_name ?: 'Pelanggan Umum').')',
                'ago' => (int) max(0, ($tx->created_at ?? $now)->diffInMinutes($now)),
            ])
            : collect();

        $allUsers = $user->isAdmin()
            ? User::query()->orderBy('id')->get()
            : collect();

        return [
            'storeName' => config('app.name', 'Cat Care Konsultasi'),
            'posEnabled' => $posEnabled,
            'dpAmount' => (int) config('catcare.dp_amount', 50000),
            'initialTab' => $overrides['initialTab'] ?? 'dashboard',
            'initialOrderId' => $initialOrderId,
            'initialProductModal' => $overrides['initialProductModal'] ?? null,
            'initialEditProductId' => isset($overrides['initialEditProductId']) ? (int) $overrides['initialEditProductId'] : null,
            'user' => $this->formatUser($user),
            'urls' => [
                'data' => route('admin.data'),
                'checkout' => $posEnabled ? route('admin.pos.store') : null,
                'profile' => route('admin.profile.update'),
                'logout' => route('logout'),
                'chat' => route('chat.index'),
                'home' => route('home'),
                'dokterPanel' => $user->isAdmin() ? route('dokter.index') : null,
                'productsStore' => $user->isAdmin() ? route('admin.products.store') : null,
                'productsBase' => $user->isAdmin() ? url('/admin/products') : null,
                'usersStore' => $user->isAdmin() ? route('admin.users.store') : null,
                'usersBase' => $user->isAdmin() ? url('/admin/users') : null,
                'tabUrls' => [
                    'dashboard' => route('admin.dashboard'),
                    'pos' => $posEnabled ? route('admin.pos.index') : null,
                    'orders' => $posEnabled ? route('admin.transactions.index') : null,
                    'products' => route('admin.products.index'),
                    'users' => $user->isAdmin() ? route('admin.users.index') : null,
                ],
            ],
            'categories' => Product::CATEGORIES,
            'paymentMethods' => Transaction::PAYMENT_METHODS,
            'allowedRoles' => [
                ['value' => User::ROLE_CUSTOMER, 'label' => 'Customer'],
                ['value' => User::ROLE_DOKTER, 'label' => 'Dokter Hewan'],
                ['value' => User::ROLE_ADMIN, 'label' => 'Administrator'],
            ],
            'products' => $products->map(fn (Product $p) => $this->formatProduct($p))->values()->all(),
            'orders' => $posEnabled ? $recentTransactions->map(fn (Transaction $tx) => $this->formatOrder($tx))->values()->all() : [],
            'managedUsers' => $allUsers->map(fn (User $u) => $this->formatManagedUser($u))->values()->all(),
            'notices' => $recentTxNotices->concat($lowStockNotices)->values()->all(),
            'analytics' => [
                'currentYear' => $currentYear,
                'currentMonthIndex' => $now->month - 1,
                'todaySales' => (int) $todaySales,
                'yesterdaySales' => (int) $yesterdaySales,
                'todayTransactionsCount' => $todayTransactionsCount,
                'todayItemsSold' => $todayItemsSold,
                'shiftSales' => $shiftSales,
                'shiftCount' => $shiftCount,
                'monthSales' => (int) $monthSales,
                'prevMonthSales' => (int) $prevMonthSales,
                'monthItemsSold' => $monthItemsSold,
                'prevMonthItemsSold' => $prevMonthItemsSold,
                'monthTransactionsCount' => $monthTransactionsCount,
                'avgOrderValue' => $avgOrderValue,
                'lowStockCount' => $lowStockProducts->count(),
                'outOfStockCount' => $lowStockProducts->where('stock', '<=', 0)->count(),
                'totalProductsCount' => $products->count(),
                'totalUsersCount' => $allUsers->count(),
                'activeUsersCount' => $allUsers->filter(fn (User $u) => $u->isActive())->count(),
                'doctorsCount' => $allUsers->where('role', User::ROLE_DOKTER)->count(),
                'customersCount' => $allUsers->where('role', User::ROLE_CUSTOMER)->count(),
                'monthlyRevenue' => [
                    'cur' => $monthlyCur,
                    'prev' => $monthlyPrev,
                ],
                'heatmap' => $heatmap,
                'paymentBreakdown' => $paymentBreakdown,
                'dailyTrend' => $dailyTrend,
            ],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function formatUser(User $user): array
    {
        return [
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'role' => $user->role,
            'roleLabel' => $user->roleLabel(),
            'canManageProducts' => $user->isAdmin(),
            'canManageUsers' => $user->isAdmin(),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function formatManagedUser(User $user): array
    {
        return [
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'phone' => $user->phone,
            'role' => $user->role,
            'roleLabel' => $user->roleLabel(),
            'isActive' => $user->isActive(),
            'isVerified' => $user->email_verified_at !== null,
            'hasGoogle' => ! empty($user->google_id),
            'createdAtLabel' => $user->created_at?->format('d M Y') ?? '-',
            'hue' => $this->hueFor($user->name.$user->email),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function formatProduct(Product $product): array
    {
        return [
            'id' => $product->id,
            'name' => $product->name,
            'category' => $product->category,
            'price' => $product->price,
            'stock' => $product->stock,
            'description' => $product->description,
            'hue' => $this->hueFor($product->category.$product->name),
        ];
    }

    /**
     * Format a Transaction model into the workspace Order shape.
     *
     * @return array<string, mixed>
     */
    public function formatOrder(Transaction $tx): array
    {
        $now = now();
        $created = $tx->created_at ?? $now;
        $customer = $tx->customer_name ?: 'Pelanggan Umum';

        return [
            'id' => $tx->id,
            'invoiceCode' => $tx->invoice_code,
            'customer' => $customer,
            'cashier' => $tx->user?->name ?? 'Kasir',
            'hue' => $this->hueFor($customer.$tx->invoice_code),
            'channel' => 'store',
            'payment' => $tx->payment_method,
            'status' => 'paid',
            'totalAmount' => $tx->total_amount,
            'paidAmount' => $tx->paid_amount,
            'changeAmount' => $tx->change_amount,
            'notes' => $tx->notes,
            'placedMinutes' => (int) max(0, $created->diffInMinutes($now)),
            'createdAtLabel' => $created->format('d M Y, H:i'),
            'isToday' => $created->isToday(),
            'receiptUrl' => route('admin.transactions.receipt', $tx),
            'lines' => $tx->items->map(fn (TransactionItem $item) => [
                'name' => $item->product_name,
                'qty' => $item->quantity,
                'price' => $item->unit_price,
                'subtotal' => $item->subtotal,
                'hue' => $this->hueFor($item->product_name),
            ])->values()->all(),
        ];
    }

    private function hueFor(string $seed): int
    {
        return self::HUES[abs(crc32($seed)) % count(self::HUES)];
    }
}
