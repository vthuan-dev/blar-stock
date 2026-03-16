<?php

namespace Database\Seeders;

use App\Models\ImagePack;
use Illuminate\Database\Seeder;

class ImagePackSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $packs = [
            [
                'name' => '1 Image',
                'quantity' => 1,
                'price' => 16.00,
                'discount_percent' => 0,
                'is_active' => true,
                'sort_order' => 1
            ],
            [
                'name' => '2 Images Pack',
                'quantity' => 2,
                'price' => 25.00,
                'discount_percent' => 21.88, // Save $7 from $32
                'is_active' => true,
                'sort_order' => 2
            ],
            [
                'name' => '5 Images Pack',
                'quantity' => 5,
                'price' => 47.00,
                'discount_percent' => 41.25, // Save $33 from $80
                'is_active' => true,
                'sort_order' => 3
            ],
            [
                'name' => '10 Images Pack',
                'quantity' => 10,
                'price' => 79.00,
                'discount_percent' => 50.63, // Save $81 from $160
                'is_active' => true,
                'sort_order' => 4
            ],
            [
                'name' => '25 Images Pack',
                'quantity' => 25,
                'price' => 189.00,
                'discount_percent' => 52.75, // Save $211 from $400
                'is_active' => true,
                'sort_order' => 5
            ]
        ];

        foreach ($packs as $pack) {
            ImagePack::updateOrCreate(
                ['quantity' => $pack['quantity']],
                $pack
            );
        }
    }
}
