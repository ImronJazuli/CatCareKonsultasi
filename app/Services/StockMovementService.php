<?php

namespace App\Services;

use App\Models\Product;
use App\Models\StockMovement;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\ValidationException;

class StockMovementService
{
    public function adjustStock(
        Product $product,
        ?User $actor,
        string $type,
        int $quantity,
        ?string $notes = null,
        string $referenceType = 'admin_adjustment',
        ?int $referenceId = null,
    ): StockMovement {
        return DB::transaction(function () use ($product, $actor, $type, $quantity, $notes, $referenceType, $referenceId): StockMovement {
            /** @var Product $locked */
            $locked = Product::query()->lockForUpdate()->findOrFail($product->id);
            $before = (int) $locked->stock;

            if ($type === StockMovement::TYPE_IN) {
                if ($quantity < 1) {
                    throw ValidationException::withMessages(['quantity' => 'Jumlah stok masuk minimal 1.']);
                }
                $after = $before + $quantity;
                $delta = $quantity;
            } elseif ($type === StockMovement::TYPE_OUT) {
                if ($quantity < 1) {
                    throw ValidationException::withMessages(['quantity' => 'Jumlah stok keluar minimal 1.']);
                }
                if ($quantity > $before) {
                    throw ValidationException::withMessages([
                        'quantity' => "Stok keluar ({$quantity}) melebihi stok tersedia ({$before}).",
                    ]);
                }
                $after = $before - $quantity;
                $delta = $quantity;
            } elseif ($type === StockMovement::TYPE_ADJUSTMENT) {
                if ($quantity < 0) {
                    throw ValidationException::withMessages(['quantity' => 'Stok akhir tidak boleh negatif.']);
                }
                $after = $quantity;
                $delta = abs($after - $before);
            } else {
                throw ValidationException::withMessages(['type' => 'Tipe penyesuaian stok tidak valid.']);
            }

            $locked->stock = $after;
            $locked->save();

            return StockMovement::create([
                'product_id' => $locked->id,
                'user_id' => $actor?->id,
                'type' => $type,
                'quantity' => $delta,
                'stock_before' => $before,
                'stock_after' => $after,
                'reference_type' => $referenceType,
                'reference_id' => $referenceId,
                'notes' => filled($notes) ? trim($notes) : null,
            ]);
        });
    }

    public function logDirectChange(
        Product $product,
        ?User $actor,
        int $stockBefore,
        int $stockAfter,
        string $referenceType,
        ?int $referenceId = null,
        ?string $notes = null,
    ): ?StockMovement {
        if (! Schema::hasTable('stock_movements') || $stockBefore === $stockAfter) {
            return null;
        }

        $type = $stockAfter > $stockBefore
            ? StockMovement::TYPE_IN
            : StockMovement::TYPE_OUT;

        return StockMovement::create([
            'product_id' => $product->id,
            'user_id' => $actor?->id,
            'type' => $type,
            'quantity' => abs($stockAfter - $stockBefore),
            'stock_before' => $stockBefore,
            'stock_after' => $stockAfter,
            'reference_type' => $referenceType,
            'reference_id' => $referenceId,
            'notes' => filled($notes) ? trim($notes) : null,
        ]);
    }
}
