<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            if (! Schema::hasColumn('products', 'sku')) {
                $table->string('sku', 50)->nullable()->unique()->after('id');
            }
            if (! Schema::hasColumn('products', 'is_active')) {
                $table->boolean('is_active')->default(true)->after('description');
            }
        });

        Schema::create('stock_movements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained('products')->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('type', 20); // in | out | adjustment
            $table->unsignedInteger('quantity');
            $table->unsignedInteger('stock_before');
            $table->unsignedInteger('stock_after');
            $table->string('reference_type', 40)->nullable();
            $table->unsignedBigInteger('reference_id')->nullable();
            $table->string('notes', 255)->nullable();
            $table->timestamps();

            $table->index(['product_id', 'id']);
            $table->index(['type', 'created_at']);
        });

        // Keputusan #4: Petakan Perawatan & Grooming dan Kandang & Perlengkapan -> Aksesoris;
        // nonaktifkan Vitamin & Kesehatan dari katalog Customer tanpa menghapus data.
        DB::table('products')
            ->whereIn('category', ['Perawatan & Grooming', 'Kandang & Perlengkapan'])
            ->update(['category' => 'Aksesoris']);

        DB::table('products')
            ->where('category', 'Vitamin & Kesehatan')
            ->update(['is_active' => false]);

        $now = now();
        $products = DB::table('products')->orderBy('id')->get();
        foreach ($products as $row) {
            if (empty($row->sku)) {
                DB::table('products')
                    ->where('id', $row->id)
                    ->update(['sku' => 'CC-PRD-'.str_pad((string) $row->id, 4, '0', STR_PAD_LEFT)]);
            }

            if ((int) $row->stock > 0) {
                DB::table('stock_movements')->insert([
                    'product_id' => $row->id,
                    'user_id' => null,
                    'type' => 'in',
                    'quantity' => (int) $row->stock,
                    'stock_before' => 0,
                    'stock_after' => (int) $row->stock,
                    'reference_type' => 'initial_seed',
                    'reference_id' => null,
                    'notes' => 'Saldo stok awal saat aktivasi modul audit stok',
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('stock_movements');

        Schema::table('products', function (Blueprint $table) {
            if (Schema::hasColumn('products', 'is_active')) {
                $table->dropColumn('is_active');
            }
            if (Schema::hasColumn('products', 'sku')) {
                $table->dropUnique(['sku']);
                $table->dropColumn('sku');
            }
        });
    }
};
