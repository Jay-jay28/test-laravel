<?php

namespace Database\Seeders;

use App\Models\Shoe;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ShoeSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $shoes = [
            ['name' => 'RunFast Pro', 'sku' => 'RF-001', 'brand' => 'Stride', 'size' => '42', 'price' => 799000, 'stock' => 10, 'description' => 'Lightweight running shoe.'],
            ['name' => 'Classic Leather', 'sku' => 'CL-002', 'brand' => 'Heritage', 'size' => '41', 'price' => 999000, 'stock' => 5, 'description' => 'Premium leather casual shoe.'],
            ['name' => 'TrailMaster', 'sku' => 'TM-003', 'brand' => 'Outland', 'size' => '43', 'price' => 899000, 'stock' => 8, 'description' => 'Durable trail shoe.'],
        ];

        foreach ($shoes as $s) {
            Shoe::create($s);
        }
    }
}
