<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\VideoPack;
use App\Models\VideoPackResolution;

class VideoPackResolutionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     * 
     * Client's pricing structure (per-video price varies by pack):
     * - 3 videos: SD $30/video=$90, HD $45/video=$135, 4K $90/video=$270
     * - 5 videos: SD $25/video=$125, HD $40/video=$200, 4K $75/video=$375
     * - 10 videos: SD $21/video=$210, HD $35/video=$350, 4K $70/video=$700
     * - 25 videos: SD $18/video=$450, HD $32/video=$800, 4K $59/video=$1475
     */
    public function run(): void
    {
        // Clear existing data
        VideoPackResolution::truncate();

        // Get all video packs
        $packs = VideoPack::all();

        // Define pricing structure based on client requirements
        $pricingData = [
            3 => [
                'SD' => ['per_video' => 30, 'total' => 90, 'enhanced' => 60],
                'HD' => ['per_video' => 45, 'total' => 135, 'enhanced' => 80],
                '4K' => ['per_video' => 90, 'total' => 270, 'enhanced' => 110],
            ],
            5 => [
                'SD' => ['per_video' => 25, 'total' => 125, 'enhanced' => 60],
                'HD' => ['per_video' => 40, 'total' => 200, 'enhanced' => 80],
                '4K' => ['per_video' => 75, 'total' => 375, 'enhanced' => 110],
            ],
            10 => [
                'SD' => ['per_video' => 21, 'total' => 210, 'enhanced' => 60],
                'HD' => ['per_video' => 35, 'total' => 350, 'enhanced' => 80],
                '4K' => ['per_video' => 70, 'total' => 700, 'enhanced' => 110],
            ],
            25 => [
                'SD' => ['per_video' => 18, 'total' => 450, 'enhanced' => 60],
                'HD' => ['per_video' => 32, 'total' => 800, 'enhanced' => 80],
                '4K' => ['per_video' => 59, 'total' => 1475, 'enhanced' => 110],
            ],
        ];

        foreach ($packs as $pack) {
            $quantity = $pack->quantity;
            
            if (!isset($pricingData[$quantity])) {
                continue; // Skip if no pricing data for this quantity
            }

            $resolutions = $pricingData[$quantity];
            $sortOrder = 0;

            foreach ($resolutions as $resolutionName => $pricing) {
                VideoPackResolution::create([
                    'pack_id' => $pack->id,
                    'resolution_name' => $resolutionName,
                    'price_per_video' => $pricing['per_video'],
                    'total_price' => $pricing['total'],
                    'enhanced_license_price' => $pricing['enhanced'] * $quantity, // Total enhanced for all videos
                    'is_active' => true,
                    'sort_order' => $sortOrder++,
                ]);
            }
        }

        $this->command->info('Video pack resolutions seeded successfully!');
    }
}
