<?php

namespace App\Services;

use App\Models\Image;
use App\Models\VideoFile;
use Illuminate\Support\Facades\Log;

class CloudinaryVideoService
{
    private $cloudinary;
    
    public function __construct()
    {
        $this->cloudinary = new \Cloudinary\Cloudinary([
            'cloud' => [
                'cloud_name' => env('CLOUDINARY_CLOUD_NAME'),
                'api_key' => env('CLOUDINARY_API_KEY'),
                'api_secret' => env('CLOUDINARY_API_SECRET')
            ]
        ]);
    }
    
    /**
     * Upload video và tự động tạo nhiều độ phân giải
     */
    public function processVideo(Image $videoAsset)
    {
        try {
            Log::info('Starting Cloudinary video processing for asset: ' . $videoAsset->id);
            
            $videoPath = public_path('assets/stock_videos/' . $videoAsset->video);
            $publicId = 'blarstock_video_' . $videoAsset->id . '_' . time();
            
            if (!file_exists($videoPath)) {
                throw new \Exception('Video file not found: ' . $videoPath);
            }
            
            // Upload video với auto-conversion
            $result = $this->cloudinary->uploadApi()->upload($videoPath, [
                'resource_type' => 'video',
                'public_id' => $publicId,
                'folder' => 'blarstock/videos',
                'eager' => [
                    // SD version (720p)
                    [
                        'width' => 1280,
                        'height' => 720,
                        'crop' => 'scale',
                        'video_codec' => 'h264',
                        'bit_rate' => '2000k',
                        'format' => 'mp4'
                    ],
                    // HD version (1080p)
                    [
                        'width' => 1920,
                        'height' => 1080,
                        'crop' => 'scale',
                        'video_codec' => 'h264',
                        'bit_rate' => '4000k',
                        'format' => 'mp4'
                    ],
                    // 4K version (2160p) - chỉ tạo nếu video gốc đủ lớn
                    [
                        'width' => 3840,
                        'height' => 2160,
                        'crop' => 'scale',
                        'video_codec' => 'h264',
                        'bit_rate' => '8000k',
                        'format' => 'mp4'
                    ]
                ],
                'eager_async' => false, // Đồng bộ để có kết quả ngay
                'overwrite' => true
            ]);
            
            Log::info('Cloudinary upload successful', [
                'public_id' => $result['public_id'],
                'duration' => $result['duration'] ?? 0,
                'eager_count' => count($result['eager'] ?? [])
            ]);
            
            // Lưu thông tin vào database
            $this->saveCloudinaryResults($videoAsset, $result);
            
            return [
                'success' => true,
                'public_id' => $result['public_id'],
                'original_url' => $result['secure_url'],
                'duration' => $result['duration'] ?? 0,
                'eager' => $result['eager'] ?? []
            ];
            
        } catch (\Exception $e) {
            Log::error('Cloudinary video processing failed', [
                'asset_id' => $videoAsset->id,
                'error' => $e->getMessage()
            ]);
            
            throw new \Exception('Cloudinary processing failed: ' . $e->getMessage());
        }
    }
    
    /**
     * Lưu kết quả Cloudinary vào database
     */
    private function saveCloudinaryResults(Image $videoAsset, $result)
    {
        // Xóa video files cũ nếu có
        VideoFile::where('image_id', $videoAsset->id)->delete();
        
        $resolutions = [
            'SD' => ['width' => 1280, 'height' => 720, 'price' => 45],
            'HD' => ['width' => 1920, 'height' => 1080, 'price' => 69],
            '4K' => ['width' => 3840, 'height' => 2160, 'price' => 129]
        ];
        
        $duration = $result['duration'] ?? ($videoAsset->duration ?? 60);
        $publicId = $result['public_id'];
        
        // Tạo record cho video gốc
        VideoFile::create([
            'track_id' => getTrx(),
            'image_id' => $videoAsset->id,
            'resolution' => 'Original',
            'file_path' => $publicId, // Lưu Cloudinary public_id
            'file_size' => $result['bytes'] ?? 0,
            'width' => $result['width'] ?? 1920,
            'height' => $result['height'] ?? 1080,
            'duration' => $duration,
            'bitrate' => 0, // Cloudinary manages this
            'price' => 0, // Original free
            'is_free' => true,
            'status' => 1
        ]);
        
        // Tạo records cho các độ phân giải từ eager transformations
        foreach ($result['eager'] as $index => $eager) {
            $resolutionKeys = array_keys($resolutions);
            $resolutionKey = $resolutionKeys[$index] ?? 'HD';
            $config = $resolutions[$resolutionKey];
            
            VideoFile::create([
                'track_id' => getTrx(),
                'image_id' => $videoAsset->id,
                'resolution' => $resolutionKey,
                'file_path' => $publicId . '_' . strtolower($resolutionKey), // Cloudinary transformation
                'file_size' => $eager['bytes'] ?? 0,
                'width' => $config['width'],
                'height' => $config['height'],
                'duration' => $duration,
                'bitrate' => 0,
                'price' => $config['price'],
                'is_free' => false,
                'status' => 1
            ]);
        }
        
        Log::info('Saved Cloudinary video files to database', [
            'asset_id' => $videoAsset->id,
            'files_created' => 1 + count($result['eager'])
        ]);
    }
    
    /**
     * Lấy URL video từ Cloudinary
     */
    public function getVideoUrl($publicId, $resolution = null)
    {
        try {
            $video = $this->cloudinary->video($publicId);
            
            if ($resolution) {
                switch (strtoupper($resolution)) {
                    case 'SD':
                        $video = $video->resize(\Cloudinary\Transformation\Resize::scale()->width(1280)->height(720));
                        break;
                    case 'HD':
                        $video = $video->resize(\Cloudinary\Transformation\Resize::scale()->width(1920)->height(1080));
                        break;
                    case '4K':
                        $video = $video->resize(\Cloudinary\Transformation\Resize::scale()->width(3840)->height(2160));
                        break;
                }
            }
            
            return $video->toUrl();
            
        } catch (\Exception $e) {
            Log::error('Failed to generate Cloudinary URL', [
                'public_id' => $publicId,
                'resolution' => $resolution,
                'error' => $e->getMessage()
            ]);
            
            return null;
        }
    }
    
    /**
     * Xóa video từ Cloudinary
     */
    public function deleteVideo($publicId)
    {
        try {
            $result = $this->cloudinary->uploadApi()->destroy($publicId, [
                'resource_type' => 'video'
            ]);
            
            Log::info('Deleted video from Cloudinary', [
                'public_id' => $publicId,
                'result' => $result['result']
            ]);
            
            return $result['result'] === 'ok';
            
        } catch (\Exception $e) {
            Log::error('Failed to delete video from Cloudinary', [
                'public_id' => $publicId,
                'error' => $e->getMessage()
            ]);
            
            return false;
        }
    }
}