<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\Role;
use App\Models\Store;
use App\Models\User;
use App\Models\Voucher;
use App\Models\Wallet;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DemoUserSeeder extends Seeder
{
    public function run(): void
    {
        // Password sama untuk semua akun demo: password123

        // Admin
        $admin = User::firstOrCreate(
            ['email' => 'admin@seapedia.test'],
            ['name' => 'Admin SEAPEDIA', 'password' => Hash::make('password123')]
        );
        $admin->roles()->syncWithoutDetaching(Role::where('name', 'admin')->first());
        Wallet::firstOrCreate(['user_id' => $admin->id], ['balance' => 0]);

        // Buyer (sekaligus punya role driver, contoh multi-role)
        $buyer = User::firstOrCreate(
            ['email' => 'buyer@seapedia.test'],
            ['name' => 'Budi Pembeli', 'password' => Hash::make('password123')]
        );
        $buyer->roles()->syncWithoutDetaching([
            Role::where('name', 'buyer')->first()->id,
            Role::where('name', 'driver')->first()->id,
        ]);
        Wallet::firstOrCreate(['user_id' => $buyer->id], ['balance' => 500000]);

        // Seller
        $seller = User::firstOrCreate(
            ['email' => 'seller@seapedia.test'],
            ['name' => 'Siti Penjual', 'password' => Hash::make('password123')]
        );
        $seller->roles()->syncWithoutDetaching(Role::where('name', 'seller')->first());
        Wallet::firstOrCreate(['user_id' => $seller->id], ['balance' => 0]);

        $store = Store::firstOrCreate(
            ['user_id' => $seller->id],
            [
                'name' => 'Toko Laut Segar',
                'slug' => Str::slug('Toko Laut Segar') . '-' . $seller->id,
                'description' => 'Menjual hasil laut segar pilihan.',
                'address' => 'Semarang, Jawa Tengah',
                'phone' => '081234567890',
            ]
        );

        $products = [
            ['name' => 'Udang Vaname 500gr', 'price' => 45000, 'stock' => 50, 'category' => 'Udang'],
            ['name' => 'Ikan Kembung 1kg', 'price' => 35000, 'stock' => 40, 'category' => 'Ikan'],
            ['name' => 'Cumi Segar 500gr', 'price' => 60000, 'stock' => 30, 'category' => 'Cumi'],
            ['name' => 'Kepiting Rajungan 1kg', 'price' => 120000, 'stock' => 20, 'category' => 'Kepiting'],
        ];

        foreach ($products as $p) {
            Product::firstOrCreate(
                ['store_id' => $store->id, 'name' => $p['name']],
                [
                    'slug' => Str::slug($p['name']) . '-' . $store->id . '-' . rand(100, 999),
                    'price' => $p['price'],
                    'stock' => $p['stock'],
                    'category' => $p['category'],
                    'description' => $p['name'] . ' kualitas terbaik, langsung dari nelayan.',
                ]
            );
        }

        // Driver
        $driver = User::firstOrCreate(
            ['email' => 'driver@seapedia.test'],
            ['name' => 'Dedi Driver', 'password' => Hash::make('password123')]
        );
        $driver->roles()->syncWithoutDetaching(Role::where('name', 'driver')->first());
        Wallet::firstOrCreate(['user_id' => $driver->id], ['balance' => 0]);

        // Voucher contoh
        Voucher::firstOrCreate(
            ['code' => 'SEAPEDIA10'],
            [
                'name' => 'Diskon 10% Member Baru',
                'type' => 'percentage',
                'value' => 10,
                'min_purchase' => 50000,
                'max_discount' => 25000,
                'quota' => 100,
                'expired_at' => now()->addMonths(3),
            ]
        );

        Voucher::firstOrCreate(
            ['code' => 'ONGKIR20K'],
            [
                'name' => 'Potongan 20rb',
                'type' => 'nominal',
                'value' => 20000,
                'min_purchase' => 100000,
                'quota' => 50,
                'expired_at' => now()->addMonths(3),
            ]
        );
    }
}
