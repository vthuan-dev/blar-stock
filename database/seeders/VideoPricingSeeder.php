<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\VideoResolution;
use App\Models\VideoPack;

class VideoPricingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Video Resolutions
        $videoResolutions = [
            ['name' => 'SD', 'base_price' => 45.00, 'enhanced_license_price' => 60.00, 'sort_order' => 1],
            ['name' => 'HD', 'base_price' => 69.00, 'enhanced_license_price' => 80.00, 'sort_order' => 2],
            ['name' => '4K', 'base_price' => 129.00, 'enhanced_license_price' => 110.00, 'sort_order' => 3],
        ];

        foreach ($videoResolutions as $resolution) {
            VideoResolution::updateOrCreate(
                ['name' => $resolution['name']],
                $resolution
            );
        }

        // Video Packs
        $videoPacks = [
            ['name' => '3 Videos Pack', 'quantity' => 3, 'price' => 90.00, 'sort_order' => 1],
            ['name' => '5 Videos Pack', 'quantity' => 5, 'price' => 99.00, 'sort_order' => 2],
            ['name' => '10 Videos Pack', 'quantity' => 10, 'price' => 159.00, 'sort_order' => 3],
            ['name' => '25 Videos Pack', 'quantity' => 25, 'price' => 259.00, 'sort_order' => 4],
        ];

        foreach ($videoPacks as $pack) {
            VideoPack::updateOrCreate(
                ['name' => $pack['name']],
                $pack
            );
        }
    }
}