<?php

namespace Database\Seeders;

use App\Models\Sale;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SaleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Sale::truncate();

        Sale::insert([
            ['amount' => 4200.00, 'sale_date' => '2025-01-10', 'created_at' => now(), 'updated_at' => now()],
            ['amount' => 3800.00, 'sale_date' => '2025-02-14', 'created_at' => now(), 'updated_at' => now()],
            ['amount' => 5100.00, 'sale_date' => '2025-03-22', 'created_at' => now(), 'updated_at' => now()],
            ['amount' => 4700.00, 'sale_date' => '2025-04-08', 'created_at' => now(), 'updated_at' => now()],
            ['amount' => 6200.00, 'sale_date' => '2025-05-30', 'created_at' => now(), 'updated_at' => now()],
            ['amount' => 5800.00, 'sale_date' => '2025-06-15', 'created_at' => now(), 'updated_at' => now()],
            ['amount' => 7100.00, 'sale_date' => '2025-07-20', 'created_at' => now(), 'updated_at' => now()],
            ['amount' => 6500.00, 'sale_date' => '2025-08-05', 'created_at' => now(), 'updated_at' => now()],
            ['amount' => 7800.00, 'sale_date' => '2025-09-18', 'created_at' => now(), 'updated_at' => now()],
            ['amount' => 8200.00, 'sale_date' => '2025-10-25', 'created_at' => now(), 'updated_at' => now()],
            ['amount' => 9100.00, 'sale_date' => '2025-11-11', 'created_at' => now(), 'updated_at' => now()],
            ['amount' => 10500.00, 'sale_date' => '2025-12-24', 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
