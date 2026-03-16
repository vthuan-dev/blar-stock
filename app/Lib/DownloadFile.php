<?php

namespace App\Lib;

class DownloadFile {
    
    public static function download($file, $type = 'file') {
        $filePathMethod = $type == 'video' ? 'videoFileUrl' : 'fileUrl';
        $fileKey        = $type == 'video' ? 'video' : 'file';

        if ($file->$fileKey == null) {
            abort($fileKey == 'video' ? 400 : 404, "The requested {$fileKey} is no longer available for download");
        }

        $setting   = bs();
        
        // Determine the full path based on file type and storage
        if ($type == 'video') {
            // Video files
            $filePath = $file->$fileKey;
            $fullPath = $setting->storage_type == 1 
                ? public_path(getFilePath('stockVideo')) . '/' . $filePath
                : $filePathMethod($filePath);
        } else {
            // For image downloads, try multiple fallback strategies
            $stockImagePath = public_path(getFilePath('stockImage'));
            $possiblePaths = [];
            
            // Strategy 1: Try file path from image_files table
            if ($file->file) {
                $possiblePaths[] = [
                    'path' => $file->file,
                    'full' => $stockImagePath . '/' . $file->file
                ];
            }
            
            // Strategy 2: Try original image from images table
            if ($file->image && $file->image->image_name) {
                $possiblePaths[] = [
                    'path' => $file->image->image_name,
                    'full' => $stockImagePath . '/' . $file->image->image_name
                ];
            }
            
            // Strategy 3: Try thumb as last resort (better than nothing)
            if ($file->image && $file->image->thumb) {
                $possiblePaths[] = [
                    'path' => $file->image->thumb,
                    'full' => $stockImagePath . '/' . $file->image->thumb
                ];
            }
            
            // Find first existing file
            $filePath = null;
            $fullPath = null;
            
            foreach ($possiblePaths as $pathData) {
                if ($setting->storage_type == 1) {
                    // Local storage - check if file exists
                    if (file_exists($pathData['full'])) {
                        $filePath = $pathData['path'];
                        $fullPath = $pathData['full'];
                        break;
                    }
                } else {
                    // Remote storage - use first available path
                    $filePath = $pathData['path'];
                    $fullPath = imageUrl(getFilePath('stockImage'), $filePath);
                    break;
                }
            }
            
            // If no file found, use the first path anyway (will error later with proper message)
            if (!$filePath && !empty($possiblePaths)) {
                $filePath = $possiblePaths[0]['path'];
                $fullPath = $setting->storage_type == 1
                    ? $possiblePaths[0]['full']
                    : imageUrl(getFilePath('stockImage'), $filePath);
            }
        }
        
        // For local storage, verify file exists
        if ($setting->storage_type == 1) {
            if (!file_exists($fullPath)) {
                \Log::error('Download file not found', [
                    'file_id' => $file->id,
                    'file_path' => $filePath,
                    'full_path' => $fullPath,
                    'image_name' => $file->image->image_name ?? 'N/A'
                ]);
                abort(404, "The requested file could not be found on the server");
            }
        }
        
        $parseUrl  = parse_url($fullPath);
        $extension = getExtension($parseUrl['path'] ?? $fullPath);
        $fileName  = $setting->site_name . '_' . $file->track_id . '_' . $file->resolution . '.' . $extension;
        $fileName  = str_replace('/', '-', $fileName);

        if ($setting->storage_type == 1) {
            $headers = [
                'Content-Type'  => 'application/octet-stream',
                'Cache-Control' => 'no-store, no-cache'
            ];

            return response()->download($fullPath, $fileName, $headers);
        } else {
            header('Content-type: application/octet-stream');
            header('Content-disposition: attachment; filename=' . $fileName);

            while (ob_get_level()) {
                ob_get_clean();
            }

            readfile($fullPath);
        }
    }
}
