<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Pindahkan akun ber-peran 'kasir' ke 'admin' karena sistem hanya memakai
     * tiga peran: customer, dokter, dan admin (fungsi kasir ditangani admin).
     */
    public function up(): void
    {
        DB::table('users')
            ->where('role', 'kasir')
            ->update(['role' => 'admin']);
    }

    /**
     * Tidak mengembalikan peran 'kasir' secara paksa agar data transaksi tetap konsisten.
     */
    public function down(): void
    {
        // Sengaja dikosongkan.
    }
};
