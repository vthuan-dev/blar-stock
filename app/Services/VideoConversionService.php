<?php

namespace App\Services;

use App\Models\Image;
use App\Models\VideoFile;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class VideoConversionService
{
    /**
     * Các độ phân giải được hỗ trợ
     */
    const RESOLUTIONS = [
        'SD' => ['width' => 1280, 'height' => 720, 'bitrate' => '2000k'],
        'HD' => ['width' => 1920, 'height' => 1080, 'bitrate' => '4000k'],
        '4K' => ['width' => 3840, 'height' => 2160, 'bitrate' => '8000k']
    ];

    /**
     * Giá cho từng độ phân giải
     */
    const PRICING = [
        'SD' => ['base' => 45, 'enhanced' => 60],
        'HD' => ['base' => 69, 'enhanced' => 80],
        '4K' => ['base' => 129, 'enhanced' => 110]
    ];

    /**
     * Tạo nhiều độ phân giải từ video gốc
     */
    public function createMultipleResolutions(Image $videoAsset)
    {
        // Kiểm tra có dùng Cloudinary không
        if (env('USE_CLOUDINARY_VIDEO', false)) {
            return $this->processWithCloudinary($videoAsset);
        }
        
        // Fallback to FFmpeg processing
        return $this->processWithFFmpeg($videoAsset);
    }
    
    /**
     * Xử lý video bằng Cloudinary
     */
    private function processWithCloudinary(Image $videoAsset)
    {
        $cloudinaryService = new \App\Services\CloudinaryVideoService();
        $result = $cloudinaryService->processVideo($videoAsset);
        
        if ($result['success']) {
            Log::info('Cloudinary video processing completed', [
                'asset_id' => $videoAsset->id,
                'public_id' => $result['public_id']
            ]);
            return true;
        }
        
        throw new \Exception('Cloudinary processing failed');
    }
    
    /**
     * Xử lý video bằng FFmpeg (fallback)
     */
    private function processWithFFmpeg(Image $videoAsset)
    {
        try {
            Log::info('Starting video conversion for asset: ' . $videoAsset->id);

            if (!$videoAsset->video) {
                throw new \Exception('No video file found for asset: ' . $videoAsset->id);
            }

            // Đường dẫn video gốc
            $originalPath = public_path('assets/stock_videos/' . $videoAsset->video);
            
            if (!file_exists($originalPath)) {
                throw new \Exception('Original video file not found: ' . $originalPath);
            }

            // Lấy thông tin video gốc
            $videoInfo = $this->getVideoInfo($originalPath);
            Log::info('Original video info', $videoInfo);

            // Tạo thư mục cho các độ phân giải
            $baseDir = dirname($originalPath);
            $filename = pathinfo($videoAsset->video, PATHINFO_FILENAME);
            $extension = pathinfo($videoAsset->video, PATHINFO_EXTENSION);

            $createdFiles = [];

            foreach (self::RESOLUTIONS as $resolution => $config) {
                // Chỉ tạo độ phân giải nhỏ hơn hoặc bằng video gốc
                if ($videoInfo['width'] >= $config['width'] && $videoInfo['height'] >= $config['height']) {
                    $outputPath = $baseDir . '/' . $filename . '_' . strtolower($resolution) . '.' . $extension;
                    
                    if ($this->convertVideo($originalPath, $outputPath, $config)) {
                        // Lưu thông tin vào database
                        $videoFile = $this->createVideoFileRecord(
                            $videoAsset,
                            $resolution,
                            $outputPath,
                            $config,
                            $videoInfo['duration']
                        );
                        
                        $createdFiles[] = $videoFile;
                        Log::info("Created {$resolution} version: " . $outputPath);
                    }
                }
            }

            Log::info('Video conversion completed. Created ' . count($createdFiles) . ' files');
            return $createdFiles;

        } catch (\Exception $e) {
            Log::error('FFmpeg video conversion failed: ' . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Convert video sử dụng FFmpeg
     */
    private function convertVideo($inputPath, $outputPath, $config)
    {
        try {
            // Kiểm tra FFmpeg có sẵn không
            $ffmpegPath = $this->getFfmpegPath();
            
            if (!$ffmpegPath) {
                Log::error('FFmpeg not found');
                return false;
            }

            // Tạo command FFmpeg
            $command = sprintf(
                '"%s" -i "%s" -vf scale=%d:%d -c:v libx264 -b:v %s -c:a aac -b:a 128k -y "%s"',
                $ffmpegPath,
                $inputPath,
                $config['width'],
                $config['height'],
                $config['bitrate'],
                $outputPath
            );

            Log::info('Running FFmpeg command: ' . $command);

            // Chạy command
            exec($command . ' 2>&1', $output, $returnCode);

            if ($returnCode === 0 && file_exists($outputPath)) {
                Log::info('FFmpeg conversion successful');
                return true;
            } else {
                Log::error('FFmpeg conversion failed', [
                    'return_code' => $returnCode,
                    'output' => implode("\n", $output)
                ]);
                return false;
            }

        } catch (\Exception $e) {
            Log::error('FFmpeg execution error: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Lấy đường dẫn FFmpeg
     */
    private function getFfmpegPath()
    {
        $isWindows = strtoupper(substr(PHP_OS, 0, 3)) === 'WIN';
        
        if ($isWindows) {
            // Windows - kiểm tra các đường dẫn phổ biến
            $paths = [
                'C:\\ffmpeg\\bin\\ffmpeg.exe',
                'C:\\Program Files\\ffmpeg\\bin\\ffmpeg.exe',
                'ffmpeg.exe'
            ];
            
            foreach ($paths as $path) {
                if (file_exists($path)) {
                    return $path;
                }
            }
            
            // Thử chạy ffmpeg từ PATH
            exec('where ffmpeg 2>nul', $output, $returnCode);
            if ($returnCode === 0 && !empty($output[0])) {
                return trim($output[0]);
            }
        } else {
            // Linux/Mac
            exec('which ffmpeg 2>/dev/null', $output, $returnCode);
            if ($returnCode === 0 && !empty($output[0])) {
                return trim($output[0]);
            }
        }

        return null;
    }

    /**
     * Lấy thông tin video
     */
    private function getVideoInfo($videoPath)
    {
        $ffprobePath = str_replace('ffmpeg', 'ffprobe', $this->getFfmpegPath());
        
        if (!$ffprobePath) {
            // Fallback - ước tính thông tin
            return [
                'width' => 1920,
                'height' => 1080,
                'duration' => 60,
                'bitrate' => '4000k'
            ];
        }

        $command = sprintf(
            '"%s" -v quiet -print_format json -show_format -show_streams "%s"',
            $ffprobePath,
            $videoPath
        );

        exec($command, $output, $returnCode);

        if ($returnCode === 0) {
            $info = json_decode(implode('', $output), true);
            
            $videoStream = null;
            foreach ($info['streams'] as $stream) {
                if ($stream['codec_type'] === 'video') {
                    $videoStream = $stream;
                    break;
                }
            }

            if ($videoStream) {
                return [
                    'width' => $videoStream['width'] ?? 1920,
                    'height' => $videoStream['height'] ?? 1080,
                    'duration' => (int)($info['format']['duration'] ?? 60),
                    'bitrate' => $videoStream['bit_rate'] ?? '4000000'
                ];
            }
        }

        // Fallback
        return [
            'width' => 1920,
            'height' => 1080,
            'duration' => 60,
            'bitrate' => '4000k'
        ];
    }

    /**
     * Tạo record trong database
     */
    private function createVideoFileRecord(Image $videoAsset, $resolution, $outputPath, $config, $duration)
    {
        $relativePath = str_replace(public_path('assets/stock_videos/'), '', $outputPath);
        $fileSize = file_exists($outputPath) ? filesize($outputPath) : 0;

        return VideoFile::create([
            'track_id' => getTrx(),
            'image_id' => $videoAsset->id,
            'resolution' => $resolution,
            'file_path' => $relativePath,
            'file_size' => $fileSize,
            'width' => $config['width'],
            'height' => $config['height'],
            'duration' => $duration,
            'bitrate' => (int)str_replace('k', '000', $config['bitrate']),
            'price' => self::PRICING[$resolution]['base'],
            'is_free' => false,
            'status' => 1
        ]);
    }

    /**
     * Xóa tất cả video files của một asset
     */
    public function deleteVideoFiles(Image $videoAsset)
    {
        $videoFiles = VideoFile::where('image_id', $videoAsset->id)->get();

        foreach ($videoFiles as $videoFile) {
            $filePath = public_path('assets/stock_videos/' . $videoFile->file_path);
            
            if (file_exists($filePath)) {
                @unlink($filePath);
                Log::info('Deleted video file: ' . $filePath);
            }

            $videoFile->delete();
        }

        Log::info('Deleted all video files for asset: ' . $videoAsset->id);
    }
}