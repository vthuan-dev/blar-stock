<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use ZipArchive;

class RealAssetSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $categories = DB::table('categories')->pluck('id')->toArray();
        if (empty($categories)) {
            $this->command->error('No categories found. Please seed categories first.');
            return;
        }

        $adminId = 1; // Assuming admin with ID 1 exists
        $datePath = date('Y/m/d');

        // Use the correct path for stock images (from File Details constant)
        $basePath = public_path('assets/universal/stock/images/' . $datePath);

        // Ensure directory exists
        if (!file_exists($basePath)) {
            mkdir($basePath, 0755, true);
        }

        $this->command->info('Starting to seed 20 real assets...');

        for ($i = 1; $i <= 20; $i++) {
            try {
                // 1. Generate random dimensions
                $width = rand(800, 1920);
                $height = rand(600, 1080);

                // 2. Download Image from Picsum (with unique parameters to ensure different pixels)
                // Add timestamp + iteration + random to ensure unique image every time
                $uniqueParam = time() . $i . rand(1000, 9999);
                $imageUrl = "https://picsum.photos/{$width}/{$height}?random={$uniqueParam}";

                // Add small delay to ensure different images
                if ($i > 1)
                    usleep(100000); // 0.1 second delay

                $imageContent = file_get_contents($imageUrl);

                if ($imageContent === false) {
                    $this->command->warn("Failed to download image $i. Skipping.");
                    continue;
                }

                // 3. Define Filenames (relative path from assets/universal/stock/images)
                $baseName = Str::random(20);
                $imageName = "{$datePath}/{$baseName}.jpg";
                $thumbName = "{$datePath}/thumb_{$baseName}.jpg";
                $zipName = "{$datePath}/{$baseName}.zip";

                // 4. Save Main Image
                file_put_contents($basePath . '/' . $baseName . '.jpg', $imageContent);

                // 5. Save Thumbnail (Using same image for simplicity)
                file_put_contents($basePath . '/thumb_' . $baseName . '.jpg', $imageContent);

                // 6. Create Zip File (Dummy Zip containing the image)
                // Note: The zip file is still stored in storage/app/public as per the instruction's snippet.
                $zipPath = Storage::disk('public')->path($zipName);
                $zip = new ZipArchive();
                if ($zip->open($zipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) === TRUE) {
                    $zip->addFromString('image.jpg', $imageContent);
                    $zip->close();
                } else {
                    $this->command->warn("Failed to create zip for image $i.");
                }

                // 7. Insert into images table
                $imageId = DB::table('images')->insertGetId([
                    'user_id' => $adminId,
                    'category_id' => $categories[array_rand($categories)],
                    'image_name' => $imageName,
                    'type' => 1, // Photo
                    'thumb' => $thumbName,
                    'file_type_id' => 1, // Photo
                    'track_id' => Str::upper(Str::random(12)),
                    'title' => 'Random Real Asset ' . $i . ' - ' . $width . 'x' . $height,
                    'upload_date' => date('Y-m-d'),
                    'image_width' => $width,
                    'image_height' => $height,
                    'extensions' => '[\".jpg\"]',
                    'description' => '<p>High quality random asset generated from Picsum.</p>',
                    'tags' => '["random","photo","asset","' . $width . 'x' . $height . '"]',
                    'total_like' => rand(0, 100),
                    'is_featured' => rand(0, 1),
                    'total_view' => rand(10, 500),
                    'total_download' => rand(0, 50),
                    'status' => 1, // Active
                    'admin_id' => $adminId,
                    'reviewer_id' => 0,
                    'total_earning' => 0.00,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                // 8. Insert into image_files table
                DB::table('image_files')->insert([
                    'track_id' => Str::upper(Str::random(12)),
                    'image_id' => $imageId,
                    'file' => $zipName,
                    'resolution' => $width . 'x' . $height,
                    'is_free' => rand(0, 1),
                    'status' => 1,
                    'total_downloads' => rand(0, 20),
                    'price' => rand(0, 10) + (rand(0, 99) / 100),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                $this->command->info("Seeded Asset $i: $imageName");

            } catch (\Exception $e) {
                $this->command->error("Error seeding asset $i: " . $e->getMessage());
            }
        }

        $this->command->info('Successfully seeded 20 assets.');
    }
}
