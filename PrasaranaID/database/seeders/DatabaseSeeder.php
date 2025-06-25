<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;

use App\Models\Barang;
use App\Models\Category;
use App\Models\Peminjaman;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // \App\Models\User::factory(10)->create();

         \App\Models\User::create([
             'name' => 'admin',
             'email' => 'admin@gmail.com',
             'password' => bcrypt('secret'),
             'role' => 'admin',
         ]);

         Category::create([
            'name' => 'Electronics'
         ]);

         Barang::create([
            'name' => 'Laptop',
            'category_id' => 1,
            'stock' => 60,
            'kondisi' => 'Baik',
         ]);

         Barang::create([
            'name' => 'Handphone',
            'category_id' => 1,
            'stock' => 40,
            'kondisi' => 'Baik',
         ]);   

         Peminjaman::create([
            'code' => 'PJ-1',
            'borrower_name' => 'Nur Wahid',
            'barang_id' => 1,
            'jumlah' => 1,
            'borrow_date' => now(),
            'lokasi' => 'Ruang 21',
            'return_date' => now()->addDay(),
         ]);
    }
}
