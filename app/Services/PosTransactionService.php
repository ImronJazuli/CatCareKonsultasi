<?php

namespace App\Services;

use App\Models\Product;
use App\Models\StockMovement;
use App\Models\Transaction;
use App\Models\TransactionItem;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class PosTransactionService
{
    /**
     * Create a POS transaction atomically with row-level product locks.
     *
     * @param  array{
     *     customer_name?: string|null,
     *     payment_method: string,
     *     paid_amount: int|string,
     *     notes?: string|null,
     *     items: array<int, array{product_id: int|string, quantity: int|string}>
     * }  $validated
     */
    public function createTransaction(User $cashier, array $validated): Transaction
    {
        $requestedItems = collect($validated['items'])
            ->map(fn (array $item) => [
                'product_id' => (int) $item['product_id'],
                'quantity' => (int) $item['quantity'],
            ])
            ->sortBy('product_id')
            ->values();

        $paidAmount = (int) $validated['paid_amount'];

        return DB::transaction(function () use ($cashier, $validated, $requestedItems, $paidAmount): Transaction {
            $productIds = $requestedItems->pluck('product_id')->all();

            $lockedProducts = Product::query()
                ->whereIn('id', $productIds)
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            $totalAmount = 0;
            $lineItems = [];

            foreach ($requestedItems as $item) {
                /** @var Product|null $product */
                $product = $lockedProducts->get($item['product_id']);

                if (! $product) {
                    throw ValidationException::withMessages([
                        'items' => 'Salah satu produk tidak ditemukan.',
                    ]);
                }

                $qty = $item['quantity'];
                if ($product->stock < $qty) {
                    throw ValidationException::withMessages([
                        'items' => "Stok produk \"{$product->name}\" tidak mencukupi (tersisa {$product->stock}).",
                    ]);
                }

                $subtotal = $product->price * $qty;
                $totalAmount += $subtotal;

                $lineItems[] = [
                    'product' => $product,
                    'quantity' => $qty,
                    'unit_price' => $product->price,
                    'subtotal' => $subtotal,
                ];
            }

            if ($paidAmount < $totalAmount) {
                $formattedTotal = 'Rp ' . number_format($totalAmount, 0, ',', '.');
                throw ValidationException::withMessages([
                    'paid_amount' => "Nominal pembayaran kurang dari total belanja ({$formattedTotal}).",
                ]);
            }

            $changeAmount = $paidAmount - $totalAmount;

            $transaction = Transaction::create([
                'invoice_code' => $this->generateInvoiceCode(),
                'user_id' => $cashier->id,
                'customer_name' => filled($validated['customer_name'] ?? null) ? trim($validated['customer_name']) : null,
                'payment_method' => $validated['payment_method'],
                'total_amount' => $totalAmount,
                'paid_amount' => $paidAmount,
                'change_amount' => $changeAmount,
                'notes' => filled($validated['notes'] ?? null) ? trim($validated['notes']) : null,
            ]);

            foreach ($lineItems as $line) {
                /** @var Product $product */
                $product = $line['product'];
                $stockBefore = (int) $product->stock;

                TransactionItem::create([
                    'transaction_id' => $transaction->id,
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'unit_price' => $line['unit_price'],
                    'quantity' => $line['quantity'],
                    'subtotal' => $line['subtotal'],
                ]);

                $product->decrement('stock', $line['quantity']);

                if (Schema::hasTable('stock_movements')) {
                    StockMovement::create([
                        'product_id' => $product->id,
                        'user_id' => $cashier->id,
                        'type' => StockMovement::TYPE_OUT,
                        'quantity' => $line['quantity'],
                        'stock_before' => $stockBefore,
                        'stock_after' => max(0, $stockBefore - $line['quantity']),
                        'reference_type' => 'pos_transaction',
                        'reference_id' => $transaction->id,
                        'notes' => "Penjualan Kasir {$transaction->invoice_code}",
                    ]);
                }
            }

            return $transaction;
        });
    }

    private function generateInvoiceCode(): string
    {
        return 'CC-' . now()->format('Ymd-His') . '-' . strtoupper(Str::random(4));
    }
}
