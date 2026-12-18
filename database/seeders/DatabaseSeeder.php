<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $admin = User::firstOrNew(['email' => 'admin@catcare.test']);
        $admin->fill([
            'name' => 'Admin Kasir Cat Care',
            'password' => Hash::make('admin123'),
        ]);
        $admin->role = User::ROLE_ADMIN;
        $admin->email_verified_at = now();
        $admin->save();

        $kasir = User::firstOrNew(['email' => 'kasir@catcare.test']);
        $kasir->fill([
            'name' => 'Kasir Cat Care',
            'password' => Hash::make('kasir123'),
        ]);
        $kasir->role = User::ROLE_KASIR;
        $kasir->email_verified_at = now();
        $kasir->save();

        $customer = User::firstOrNew(['email' => 'customer@catcare.test']);
        $customer->fill([
            'name' => 'Customer Demo',
            'password' => Hash::make('customer123'),
        ]);
        $customer->role = User::ROLE_CUSTOMER;
        $customer->email_verified_at = now();
        $customer->save();

        $this->call([
            ProductSeeder::class,
            DoctorSeeder::class,
        ]);
    }
}
