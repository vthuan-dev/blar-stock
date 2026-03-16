<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\Models\ImageFile;
use App\Models\Image;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        echo "Populating format and dimensions for existing image_files...\n";
        
        // Get all existing image_files
        $imageFiles = ImageFile::all();
        $updated = 0;
        
        foreach ($imageFiles as $file) {
            $image = $file->image;
            
            if (!$image) {
                echo "  ⚠️  Skipping file #{$file->id} - no parent image found\n";
                continue;
            }
            
            // Detect format from file path
            $filePath = $file->file;
            $extension = strtoupper(pathinfo($filePath, PATHINFO_EXTENSION));
            
            // If no extension found, try from image_name
            if (!$extension && $image->image_name) {
                $extension = strtoupper(pathinfo($image->image_name, PATHINFO_EXTENSION));
            }
            
            // Default to JPG if still no extension
            if (!$extension) {
                $extension = 'JPG';
            }
            
            // Get original dimensions (fallback to reasonable defaults)
            $originalWidth = 1920;
            $originalHeight = 1080;
            
            // Try to get actual dimensions from image record
            if ($image->image_width && $image->image_height) {
                // These are thumbnail dimensions, estimate original based on aspect ratio
                $aspectRatio = $image->image_width / $image->image_height;
                
                // Common aspect ratios
                if (abs($aspectRatio - 1.5) < 0.1) { // 3:2
                    $originalWidth = 6000;
                    $originalHeight = 4000;
                } elseif (abs($aspectRatio - 1.33) < 0.1) { // 4:3
                    $originalWidth = 4000;
                    $originalHeight = 3000;
                } elseif (abs($aspectRatio - 1.78) < 0.1) { // 16:9
                    $originalWidth = 3840;
                    $originalHeight = 2160;
                } else {
                    // Use aspect ratio to calculate from 1920 base
                    $originalWidth = 1920;
                    $originalHeight = round(1920 / $aspectRatio);
                }
            }
            
            // Calculate dimensions based on resolution
            $targetWidth = $this->calculateWidth($file->resolution, $originalWidth, $originalHeight);
            $targetHeight = $this->calculateHeight($file->resolution, $originalWidth, $originalHeight);
            
            // Get MIME type
            $mimeType = $this->getMimeType($extension);
            
            // Update file record
            $file->update([
                'width' => $targetWidth,
                'height' => $targetHeight,
                'format' => $extension,
                'mime_type' => $mimeType
            ]);
            
            $updated++;
            
            if ($updated % 50 == 0) {
                echo "  ✓ Updated {$updated} files...\n";
            }
        }
        
        echo "✅ Successfully populated {$updated} image_files with format and dimensions!\n";
    }
    
    /**
     * Calculate width based on resolution
     */
    protected function calculateWidth($resolution, $originalWidth, $originalHeight) {
        // Standard resolution widths
        $resolutionMap = [
            'Small' => 640,
            'Medium' => 1280,
            'Large' => 1920,
            'HD' => 1920,
            '4K' => 3840,
            '8K' => 7680,
            'Original' => $originalWidth
        ];
        
        // Check if resolution matches standard names
        foreach ($resolutionMap as $key => $width) {
            if (stripos($resolution, $key) !== false) {
                return $width;
            }
        }
        
        // Check if resolution is in format "1920x1080"
        if (preg_match('/^(\d+)x(\d+)$/i', $resolution, $matches)) {
            return (int)$matches[1];
        }
        
        return $originalWidth;
    }
    
    /**
     * Calculate height based on resolution (maintain aspect ratio)
     */
    protected function calculateHeight($resolution, $originalWidth, $originalHeight) {
        if (!$originalWidth || !$originalHeight) {
            return null;
        }
        
        $targetWidth = $this->calculateWidth($resolution, $originalWidth, $originalHeight);
        
        // If resolution is "Original" or contains original dimensions, return original height
        if (stripos($resolution, 'Original') !== false) {
            return $originalHeight;
        }
        
        // Check if resolution is in format "1920x1080"
        if (preg_match('/^(\d+)x(\d+)$/i', $resolution, $matches)) {
            return (int)$matches[2];
        }
        
        // Maintain aspect ratio
        return round($targetWidth * $originalHeight / $originalWidth);
    }
    
    /**
     * Get MIME type from extension
     */
    protected function getMimeType($extension) {
        $mimeTypes = [
            'JPG' => 'image/jpeg',
            'JPEG' => 'image/jpeg',
            'PNG' => 'image/png',
            'GIF' => 'image/gif',
            'WEBP' => 'image/webp',
            'BMP' => 'image/bmp',
            'SVG' => 'image/svg+xml',
            'MOV' => 'video/quicktime',
            'MP4' => 'video/mp4',
            'AVI' => 'video/x-msvideo',
            'WEBM' => 'video/webm',
            'MKV' => 'video/x-matroska',
            '3GP' => 'video/3gpp',
        ];
        
        return $mimeTypes[strtoupper($extension)] ?? 'application/octet-stream';
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // No need to revert - data population is one-way
    }
};
