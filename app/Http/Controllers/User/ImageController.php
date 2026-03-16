<?php

namespace App\Http\Controllers\User;

use App\Constants\ManageStatus;
use App\Events\AssetApproveEvent;
use App\Http\Controllers\Controller;
use App\Jobs\ProcessVideoConversion;
use App\Lib\DownloadFile;
use App\Lib\StorageManager;
use App\Models\Category;
use App\Models\Color;
use App\Models\FileType;
use App\Models\Image;
use App\Models\ImageFile;
use App\Models\Resolution;
use App\Models\VideoFile;
use Carbon\Carbon;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\File;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\ImageManager;

class ImageController extends Controller
{
    function index() {
        return $this->imageData('All Assets');
    }

    function approved() {
        return $this->imageData('Approved Assets', 'approved');
    }

    function pending() {
        return $this->imageData('Pending Assets', 'pending');
    }

    function rejected() {
        return $this->imageData('Rejected Assets', 'rejected');
    }

    function add() {
       $user        = auth()->user();
       $pageTitle   = 'Upload Assets';
       $categories  = Category::active()->orderBy('name')->get();
       $colors      = Color::active()->orderBy('name')->get();
       $fileTypes   = FileType::active()->get();
       $imageTags   = Image::approved()->inRandomOrder()->take(50)->pluck('tags')->toArray();
       
       // Filter out non-array values and merge
       $validTags = array_filter($imageTags, function($tag) {
           return is_array($tag);
       });
       $tags = !empty($validTags) ? array_slice(array_unique(array_merge(...$validTags)), 0, 50) : [];
       
       $resolutions = Resolution::active()->get();
       $setting     = bs();

       // Use bulk upload view instead of single upload
       return view($this->activeTheme . 'user.asset.bulk-upload', compact('pageTitle', 'categories', 'colors', 'fileTypes', 'tags', 'resolutions', 'setting'));
    }

    function bulkUpload() {
       $user        = auth()->user();
       $pageTitle   = 'Bulk Upload Assets';
       $categories  = Category::active()->orderBy('name')->get();
       $colors      = Color::active()->orderBy('name')->get();
       $fileTypes   = FileType::active()->get();
       $imageTags   = Image::approved()->inRandomOrder()->take(50)->pluck('tags')->toArray();
       $tags        = !empty($imageTags) ? array_slice(array_unique(array_merge(...array_filter($imageTags))), 0,50) : [];
       $resolutions = Resolution::active()->get();
       $setting     = bs();

       return view($this->activeTheme . 'user.asset.bulk-upload', compact('pageTitle', 'categories', 'colors', 'fileTypes', 'tags', 'resolutions', 'setting'));
    }

    function bulkStore() {
        \Log::info('=== bulkStore called ===');
        
        $user = auth()->user();

        if ($user->author_status != ManageStatus::AUTHOR_APPROVED) {
            return response()->json([
                'success' => false,
                'message' => 'Author isn\'t authorized'
            ], 403);
        }

        $setting = bs();

        // Check daily upload limit
        $todayUpload = Image::where('user_id', $user->id)->whereDate('created_at', Carbon::now())->count();

        if ($setting->daily_upload_limit <= $todayUpload) {
            return response()->json([
                'success' => false,
                'message' => 'Daily upload limit has been exceeded'
            ], 429);
        }

        try {
            // Validate single file for AJAX
            $this->validationForAjax(request(), 0);

            // Process and store (pass true for isAjax parameter)
            $image = new Image();
            $this->processImageData($image, request(), false, true);

            return response()->json([
                'success' => true,
                'message' => 'Asset uploaded successfully',
                'data' => [
                    'id' => $image->id,
                    'status' => $image->status, // 0 = pending, 1 = approved
                    'title' => $image->title
                ]
            ]);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            \Log::error('Bulk upload error: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString()
            ]);
            
            return response()->json([
                'success' => false,
                'message' => $e->getMessage() ?: 'Upload failed. Please try again.'
            ], 400);
        }
    }
    
    /**
     * Initial upload - Upload file with status "not submitted"
     */
    function uploadInitial() {
        try {
            \Log::info('=== uploadInitial START ===');
            
            $user = auth()->user();
            \Log::info('User ID: ' . $user->id);

            if ($user->author_status != ManageStatus::AUTHOR_APPROVED) {
                \Log::info('User not approved');
                return response()->json([
                    'success' => false,
                    'message' => 'Author isn\'t authorized'
                ], 403);
            }

            $setting = bs();
            \Log::info('Settings loaded');

            // Check daily upload limit
            $todayUpload = Image::where('user_id', $user->id)->whereDate('created_at', Carbon::now())->count();
            \Log::info('Today upload count: ' . $todayUpload);

            if ($setting->daily_upload_limit <= $todayUpload) {
                \Log::info('Daily limit exceeded');
                return response()->json([
                    'success' => false,
                    'message' => 'Daily upload limit has been exceeded'
                ], 429);
            }

            // FORCE auto-detect file_type_id from uploaded file extension (override user selection)
            if (request()->hasFile('photo')) {
                $fileExt = strtolower(request()->photo->getClientOriginalExtension());
                $detectedFileTypeId = autoDetectFileType($fileExt);
                $originalFileTypeId = request()->file_type_id;
                
                // Override with detected file type
                request()->merge(['file_type_id' => $detectedFileTypeId]);
                
                \Log::info('FORCE Auto-detected file_type_id in uploadInitial', [
                    'extension' => $fileExt,
                    'original_file_type_id' => $originalFileTypeId,
                    'detected_file_type_id' => $detectedFileTypeId,
                    'overridden' => ($originalFileTypeId != $detectedFileTypeId)
                ]);
            }

            // Simple validation - only file and title required
            \Log::info('Validating request...');
            request()->validate([
                'photo' => ['required', File::types(['jpg', 'jpeg', 'png', 'eps', 'ai', 'svg', 'cdr', 'pdf', 'psd', 'mp4', 'mov', 'avi', 'webm'])->max(100 * 1024)],
                'title' => 'required|string|max:255',
                'type' => 'required|in:1,2' // 1=image/vector, 2=video
            ]);
            \Log::info('Validation passed');

            // Create image record with minimal data
            $image = new Image();
            $image->user_id = $user->id;
            $image->title = request()->title;
            $image->type = request()->type;
            $image->status = ManageStatus::IMAGE_DRAFT; // Draft status - not submitted yet
            
            // AUTO-DETECT file type based on extension - FORCE override
            $file = request()->file('photo');
            $fileExt = strtolower($file->getClientOriginalExtension());
            
            // Video extensions
            $videoExtensions = ['mp4', 'mov', 'avi', 'wmv', 'flv', 'mkv', 'webm', 'm4v', 'mpeg', 'mpg'];
            // Vector extensions
            $vectorExtensions = ['eps', 'ai', 'svg'];
            
            if (in_array($fileExt, $videoExtensions)) {
                $image->file_type_id = 2; // FORCE Video
                \Log::info('FORCE Video detected in uploadInitial', [
                    'extension' => $fileExt,
                    'forced_file_type_id' => 2
                ]);
            } elseif (in_array($fileExt, $vectorExtensions)) {
                $image->file_type_id = 3; // FORCE Vector
                \Log::info('FORCE Vector detected in uploadInitial', [
                    'extension' => $fileExt,
                    'forced_file_type_id' => 3
                ]);
            } else {
                // Default to Photo for image extensions
                $image->file_type_id = 1; // Photo
                \Log::info('Default to Photo in uploadInitial', [
                    'extension' => $fileExt,
                    'forced_file_type_id' => 1
                ]);
            }
            
            \Log::info('Image object created with draft status');
            
            // Upload file using helper
            \Log::info('Starting file upload...');
            $directory = date("Y") . '/' . date("m") . '/' . date("d");
            
            // Determine path based on file type
            if (request()->type == 2) {
                // Video
                $path = getFilePath('stockVideo') . '/' . $directory;
            } else {
                // Image
                $path = getFilePath('stockImage') . '/' . $directory;
            }
            
            \Log::info('Path: ' . $path);
            \Log::info('About to call storageManager...');
            
            try {
                $setting = bs();
                
                // Non-raster extensions that cannot be processed by GD/Intervention Image
                $nonRasterExtensions = ['eps', 'ai', 'svg', 'cdr', 'pdf', 'psd', 'tiff', 'tif'];
                
                // For images, create thumbnail
                if (request()->type == 1) {
                    $file = request()->file('photo');
                    $fileExt = strtolower($file->getClientOriginalExtension());
                    $isNonRaster = in_array($fileExt, $nonRasterExtensions);
                    
                    $filename = uniqid() . time() . '.' . $fileExt;
                    
                    if ($isNonRaster) {
                        // Vector/non-raster: direct file copy, no Intervention Image
                        if ($setting->storage_type == 1) {
                            $fullPath = public_path($path);
                            if (!file_exists($fullPath)) {
                                mkdir($fullPath, 0755, true);
                            }
                            $file->move($fullPath, $filename);

                            // Generate PNG thumbnail from EPS using Ghostscript
                            $thumbFilename = null;
                            if (in_array($fileExt, ['eps', 'ai', 'pdf'])) {
                                error_log("=== AJAX EPS CONVERSION START ===");
                                error_log("File extension: " . $fileExt);
                                error_log("File name: " . $filename);
                                
                                // Detect OS and use appropriate Ghostscript path
                                $isWindows = strtoupper(substr(PHP_OS, 0, 3)) === 'WIN';
                                $gsExe = $isWindows ? 'C:\\Program Files\\gs\\bin\\gswin64c.exe' : 'gs';
                                
                                error_log("OS: " . PHP_OS);
                                error_log("Is Windows: " . ($isWindows ? 'YES' : 'NO'));
                                error_log("Ghostscript path: " . $gsExe);
                                
                                $pathSep = $isWindows ? '\\' : '/';
                                $sourceFile = $fullPath . $pathSep . $filename;
                                $thumbBase = pathinfo($filename, PATHINFO_FILENAME);
                                $thumbFilename = 'thumb_' . $thumbBase . '.png';
                                $thumbPath = $fullPath . $pathSep . $thumbFilename;
                                
                                error_log("Source file: " . $sourceFile);
                                error_log("Thumb path: " . $thumbPath);
                                
                                \Log::info('AJAX EPS Thumbnail Generation', [
                                    'os' => PHP_OS,
                                    'is_windows' => $isWindows,
                                    'gs_exe' => $gsExe,
                                    'file_ext' => $fileExt,
                                    'source_file' => $sourceFile,
                                    'thumb_path' => $thumbPath
                                ]);
                                
                                // Check if Ghostscript is available
                                $gsAvailable = false;
                                if ($isWindows) {
                                    $gsAvailable = file_exists($gsExe);
                                    error_log("Windows - GS exists: " . ($gsAvailable ? 'YES' : 'NO'));
                                } else {
                                    // On Linux, check if 'gs' command exists
                                    exec('which gs 2>&1', $whichOutput, $whichCode);
                                    $gsAvailable = ($whichCode === 0);
                                    error_log("Linux - which gs exit code: " . $whichCode);
                                    error_log("Linux - which gs output: " . implode(", ", $whichOutput));
                                    error_log("Linux - GS available: " . ($gsAvailable ? 'YES' : 'NO'));
                                }
                                
                                if ($gsAvailable) {
                                    if ($isWindows) {
                                        $cmd = '"' . $gsExe . '" -dNOPAUSE -dBATCH -dSAFER -sDEVICE=png16m -r150 -dEPSCrop'
                                            . ' "-sOutputFile=' . $thumbPath . '"'
                                            . ' "' . $sourceFile . '"';
                                    } else {
                                        // Linux command
                                        $cmd = 'gs -dNOPAUSE -dBATCH -dSAFER -sDEVICE=png16m -r150 -dEPSCrop'
                                            . ' -sOutputFile="' . $thumbPath . '"'
                                            . ' "' . $sourceFile . '"';
                                    }
                                    
                                    error_log("Running command: " . $cmd);
                                    \Log::info('Running Ghostscript (AJAX)', ['command' => $cmd]);
                                    
                                    exec($cmd . ' 2>&1', $gsOutput, $gsCode);
                                    
                                    error_log("GS exit code: " . $gsCode);
                                    error_log("GS output: " . implode("\n", $gsOutput));
                                    error_log("Thumb exists after GS: " . (file_exists($thumbPath) ? 'YES' : 'NO'));
                                    
                                    \Log::info('Ghostscript Result (AJAX)', [
                                        'exit_code' => $gsCode,
                                        'output' => $gsOutput,
                                        'thumb_exists' => file_exists($thumbPath),
                                        'thumb_size' => file_exists($thumbPath) ? filesize($thumbPath) : 0
                                    ]);
                                    
                                    if ($gsCode === 0 && file_exists($thumbPath)) {
                                        error_log("SUCCESS: AJAX Thumbnail created!");
                                        \Log::info('AJAX EPS Thumbnail created successfully', ['thumb' => $thumbFilename]);
                                    } else {
                                        error_log("FAILED: AJAX Thumbnail NOT created");
                                        \Log::error('AJAX EPS Thumbnail generation failed', [
                                            'exit_code' => $gsCode,
                                            'output' => implode("\n", $gsOutput)
                                        ]);
                                        $thumbFilename = null;
                                    }
                                } else {
                                    error_log("ERROR: Ghostscript NOT available!");
                                    \Log::error('Ghostscript not found (AJAX)', ['path' => $gsExe, 'os' => PHP_OS]);
                                    $thumbFilename = null;
                                }
                            }
                        } else {
                            $servers = [2 => 'ftp', 3 => 'wasabi', 4 => 'do', 5 => 'vultr'];
                            $server  = $servers[$setting->storage_type] ?? 'ftp';
                            $storageManager = new \App\Lib\StorageManager($server, $file);
                            $storageManager->path = $path;
                            $storageManager->upload();
                            $filename      = $storageManager->filename;
                            $thumbFilename = null;
                        }
                        $image->image_name   = $directory . '/' . $filename;
                        $image->thumb        = $thumbFilename ? $directory . '/' . $thumbFilename : null;
                        $image->image_width  = 0;
                        $image->image_height = 0;
                    } else {
                        // Raster images: process with Intervention Image
                        $manager = new \Intervention\Image\ImageManager(new \Intervention\Image\Drivers\Gd\Driver());
                    
                        if ($setting->storage_type == 1) {
                            // Local storage - save directly to assets folder
                            $fullPath = public_path($path);
                        
                            // Create directory if not exists
                            if (!file_exists($fullPath)) {
                                mkdir($fullPath, 0755, true);
                            }
                        
                            // Save main image
                            $mainImage = $manager->read($file);
                            $mainImage->save($fullPath . '/' . $filename);
                        
                            // Create and save thumbnail
                            $thumb = $manager->read($file);
                            $thumb->scale(284);
                            $thumb->save($fullPath . '/thumb_' . $filename);
                        
                            $image->image_width = $thumb->width();
                            $image->image_height = $thumb->height();
                        } else {
                            // Cloud storage
                            $servers = [2 => 'ftp', 3 => 'wasabi', 4 => 'do', 5 => 'vultr'];
                            $server = $servers[$setting->storage_type] ?? 'ftp';
                        
                            // Upload main image
                            $storageManager = new \App\Lib\StorageManager($server, $file);
                            $storageManager->path = $path;
                            $storageManager->upload();
                            $filename = $storageManager->filename;
                        
                            // Create and upload thumbnail
                            $thumb = $manager->read($file);
                            $thumb->scale(284);
                        
                            $image->image_width = $thumb->width();
                            $image->image_height = $thumb->height();
                        
                            $thumbManager = new \App\Lib\StorageManager($server, null);
                            $thumbManager->path = $path;
                            $thumbManager->uploadImage($thumb, $filename, true);
                        }
                    
                        $image->image_name = $directory . '/' . $filename;
                        $image->thumb = $directory . '/thumb_' . $filename;
                    }
                } else {
                    // For videos, upload to video field using direct file move
                    $videoPath = getFilePath('stockVideo') . '/' . $directory;
                    $fullVideoPath = public_path($videoPath);
                    
                    // Create directory if not exists
                    if (!file_exists($fullVideoPath)) {
                        mkdir($fullVideoPath, 0755, true);
                    }
                    
                    // Generate filename and move file
                    $videoFile = request()->file('photo');
                    $filename = uniqid() . time() . '.' . $videoFile->getClientOriginalExtension();
                    $videoFile->move($fullVideoPath, $filename);
                    
                    $image->video = $directory . '/' . $filename;
                    
                    // Save thumbnail to images path (not video path)
                    $imagePath = getFilePath('stockImage') . '/' . $directory;
                    
                    // Check if frontend sent a video thumbnail
                    if (request()->hasFile('video_thumbnail')) {
                        // Use the thumbnail from frontend (captured from first frame)
                        $thumbFile = request()->file('video_thumbnail');
                        $thumbFilename = 'video_thumb_' . uniqid() . time() . '.jpg';
                        
                        if ($setting->storage_type == 1) {
                            // Local storage
                            $fullPath = public_path($imagePath);
                            if (!file_exists($fullPath)) {
                                mkdir($fullPath, 0755, true);
                            }
                            $thumbFile->move($fullPath, $thumbFilename);
                        } else {
                            // Cloud storage
                            $servers = [2 => 'ftp', 3 => 'wasabi', 4 => 'do', 5 => 'vultr'];
                            $server = $servers[$setting->storage_type] ?? 'ftp';
                            
                            $thumbManager = new \App\Lib\StorageManager($server, $thumbFile);
                            $thumbManager->path = $imagePath;
                            $thumbManager->filename = $thumbFilename;
                            $thumbManager->upload();
                        }
                        
                        $image->thumb = $directory . '/' . $thumbFilename;
                    } else {
                        // Fallback: Create placeholder thumbnail
                        $manager = new \Intervention\Image\ImageManager(new \Intervention\Image\Drivers\Gd\Driver());
                        $placeholder = $manager->create(400, 300);
                        $placeholder->fill('#1a1a1a');
                        
                        $thumbFilename = 'video_thumb_' . uniqid() . time() . '.jpg';
                        
                        if ($setting->storage_type == 1) {
                            $fullPath = public_path($imagePath);
                            if (!file_exists($fullPath)) {
                                mkdir($fullPath, 0755, true);
                            }
                            $placeholder->save($fullPath . '/' . $thumbFilename);
                        } else {
                            $servers = [2 => 'ftp', 3 => 'wasabi', 4 => 'do', 5 => 'vultr'];
                            $server = $servers[$setting->storage_type] ?? 'ftp';
                            
                            $thumbManager = new \App\Lib\StorageManager($server, null);
                            $thumbManager->path = $imagePath;
                            $thumbManager->uploadImage($placeholder, $thumbFilename, false);
                        }
                        
                        $image->thumb = $directory . '/' . $thumbFilename;
                    }
                    
                    $image->image_name = null;
                    $image->image_width = 400;
                    $image->image_height = 300;
                }
                
                \Log::info('File uploaded: ' . $image->image_name);
                \Log::info('Thumbnail: ' . $image->thumb);
            } catch (\Exception $e) {
                \Log::error('storageManager error: ' . $e->getMessage());
                \Log::error('Stack trace: ' . $e->getTraceAsString());
                throw $e;
            }
            
            \Log::info('Before save - status: ' . $image->status);
            $image->save();
            \Log::info('After save - ID: ' . $image->id . ', status: ' . $image->status);

            // Queue video conversion job nếu là video
            if ($image->type == 2 && $image->video) {
                try {
                    ProcessVideoConversion::dispatch($image);
                    \Log::info('Video conversion job queued for asset: ' . $image->id);
                } catch (\Exception $e) {
                    \Log::error('Failed to queue video conversion job: ' . $e->getMessage());
                }
            }

            // Generate thumbnail URL for response
            $thumbUrl = null;
            if ($image->thumb) {
                if ($setting->storage_type == 1) {
                    // Local storage
                    $thumbUrl = asset('assets/stock_images/' . $image->thumb);
                } else {
                    // Cloud storage - use helper function
                    $thumbUrl = smartImageUrl($image->thumb, 'thumb');
                }
            }

            return response()->json([
                'success' => true,
                'message' => 'File uploaded successfully',
                'data' => [
                    'id' => $image->id,
                    'status' => $image->status,
                    'title' => $image->title,
                    'thumb_url' => $thumbUrl,
                    'type' => $image->type
                ]
            ]);

        } catch (\Illuminate\Validation\ValidationException $e) {
            \Log::error('Validation error in uploadInitial: ' . json_encode($e->errors()));
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            \Log::error('Initial upload error: ' . $e->getMessage() . ' | ' . $e->getTraceAsString());
            
            return response()->json([
                'success' => false,
                'message' => $e->getMessage() ?: 'Upload failed'
            ], 500);
        }
    }
    
    /**
     * Update asset status from "not submitted" to "pending"
     */
    function updateStatus() {
        $user = auth()->user();

        try {
            // Validate
            request()->validate([
                'asset_id' => 'required|exists:images,id',
                'title' => 'required|string|max:255',
                'category' => 'required|exists:categories,id',
                'file_type_id' => 'required|exists:file_types,id',
                'description' => 'required|string|min:5',
                'tags' => 'required|array|min:7',
                'tags.*' => 'string|max:50'
            ]);

            // Find image
            $image = Image::where('id', request()->asset_id)
                          ->where('user_id', $user->id)
                          ->firstOrFail();

            // Update metadata
            $image->title = request()->title;
            $image->category_id = request()->category;
            
            // AUTO-DETECT file type based on extension - FORCE override
            $fileExt = null;
            if ($image->image_name) {
                $fileExt = strtolower(pathinfo($image->image_name, PATHINFO_EXTENSION));
            } elseif ($image->video) {
                $fileExt = strtolower(pathinfo($image->video, PATHINFO_EXTENSION));
            }
            
            if ($fileExt) {
                // Video extensions
                $videoExtensions = ['mp4', 'mov', 'avi', 'wmv', 'flv', 'mkv', 'webm', 'm4v', 'mpeg', 'mpg'];
                // Vector extensions
                $vectorExtensions = ['eps', 'ai', 'svg'];
                
                if (in_array($fileExt, $videoExtensions)) {
                    $image->file_type_id = 2; // FORCE Video
                    \Log::info('FORCE Video detected in updateStatus', [
                        'file_name' => $image->video ?? $image->image_name,
                        'extension' => $fileExt,
                        'forced_file_type_id' => 2
                    ]);
                } elseif (in_array($fileExt, $vectorExtensions)) {
                    $image->file_type_id = 3; // FORCE Vector
                    \Log::info('FORCE Vector detected in updateStatus', [
                        'file_name' => $image->image_name,
                        'extension' => $fileExt,
                        'forced_file_type_id' => 3
                    ]);
                } else {
                    // Default to Photo
                    $image->file_type_id = 1; // Photo
                    \Log::info('Default to Photo in updateStatus', [
                        'file_name' => $image->image_name,
                        'extension' => $fileExt,
                        'forced_file_type_id' => 1
                    ]);
                }
            } else {
                // No file extension found, use request value
                $image->file_type_id = request()->file_type_id;
            }
            
            $image->description = request()->description;
            $image->tags = request()->tags;
            
            // Only update status to pending if current status is draft
            if ($image->status == ManageStatus::IMAGE_DRAFT) {
                $image->status = ManageStatus::IMAGE_PENDING; // Submit for review
            }
            
            // Optional fields
            if (request()->has('colors')) {
                $image->colors = request()->colors;
            }
            
            if (request()->has('extensions')) {
                $image->extensions = request()->extensions;
            }
            
            // ✅ SAVE VIDEO DURATION FROM FRONTEND
            if (request()->has('duration') && request()->duration) {
                $image->duration = request()->duration;
                \Log::info('Video duration saved in updateStatus', [
                    'image_id' => $image->id,
                    'duration' => request()->duration
                ]);
            }
            
            $image->save();

            // Auto-create file record if not exists (for bulk upload)
            $existingFiles = ImageFile::where('image_id', $image->id)->count();
            if ($existingFiles == 0) {
                // Detect resolution from image dimensions
                $detectedResolution = '1920x1080'; // Default fallback
                if ($image->image_width && $image->image_height) {
                    $detectedResolution = $image->image_width . 'x' . $image->image_height;
                }
                
                // Check if resolution exists in resolutions table
                $resolutionExists = \DB::table('resolutions')
                    ->where('resolution', $detectedResolution)
                    ->exists();
                
                // If not exists, use default 1920x1080
                if (!$resolutionExists) {
                    $detectedResolution = '1920x1080';
                }
                
                \Log::info('Auto-creating file record in updateStatus', [
                    'image_id' => $image->id,
                    'resolution' => $detectedResolution,
                    'image_width' => $image->image_width,
                    'image_height' => $image->image_height
                ]);
                
                // Detect format and dimensions from disk
                $diskFormat   = strtoupper(pathinfo($image->image_name, PATHINFO_EXTENSION)) ?: 'JPG';
                $diskMime     = null;
                $diskWidth    = null;
                $diskHeight   = null;
                $diskPath     = public_path('assets/stock_images/') . $image->image_name;
                if (file_exists($diskPath)) {
                    $imgInfo = @getimagesize($diskPath);
                    if ($imgInfo) {
                        $diskWidth  = $imgInfo[0];
                        $diskHeight = $imgInfo[1];
                        $diskMime   = image_type_to_mime_type($imgInfo[2]);
                        $diskFormat = strtoupper(pathinfo($diskPath, PATHINFO_EXTENSION)) ?: 'JPG';
                        // Update detected resolution from actual image dimensions
                        if ($diskWidth && $diskHeight) {
                            $detectedResolution = $diskWidth . 'x' . $diskHeight;
                        }
                    }
                }

                // Detect DPI (JPEG only via EXIF; PNG/others default to 72)
                $diskDpi = 72;
                if (in_array(strtolower($diskFormat), ['jpg', 'jpeg']) && function_exists('exif_read_data')) {
                    $exif = @exif_read_data($diskPath, 'IFD0');
                    if (!empty($exif['XResolution'])) {
                        $parts   = explode('/', $exif['XResolution']);
                        $diskDpi = count($parts) === 2 && $parts[1] > 0 ? (int) round($parts[0] / $parts[1]) : (int) $parts[0];
                        if (!empty($exif['ResolutionUnit']) && $exif['ResolutionUnit'] == 3) {
                            $diskDpi = (int) round($diskDpi * 2.54);
                        }
                        $diskDpi = $diskDpi > 0 ? $diskDpi : 72;
                    }
                }

                // Use DB::table instead of Model to bypass validation
                \DB::table('image_files')->insert([
                    'track_id'   => getTrx(),
                    'image_id'   => $image->id,
                    'resolution' => $detectedResolution,
                    'width'      => $diskWidth,
                    'height'     => $diskHeight,
                    'dpi'        => $diskDpi,
                    'format'     => $diskFormat,
                    'mime_type'  => $diskMime,
                    'is_free'    => 1,
                    'status'     => 0,
                    'price'      => 0,
                    'file'       => $image->image_name,
                    'created_at' => now(),
                    'updated_at' => now()
                ]);
            }

            return response()->json([
                'success' => true,
                'message' => 'Asset submitted for review',
                'data' => [
                    'id' => $image->id,
                    'status' => $image->status
                ]
            ]);

        } catch (\Exception $e) {
            \Log::error('Update status error: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => $e->getMessage() ?: 'Update failed'
            ], 400);
        }
    }

    function getMetadata() {
        $categories  = Category::active()->orderBy('name')->get(['id', 'name']);
        $colors      = Color::active()->orderBy('name')->get(['id', 'name', 'code']);
        $fileTypes   = FileType::active()->get(['id', 'name', 'type', 'supported_file_extension']);
        $resolutions = Resolution::active()->get(['id', 'resolution']);
        $imageTags   = Image::approved()->inRandomOrder()->take(50)->pluck('tags')->toArray();
        // Filter out non-array values before merging
        $validTags   = array_filter($imageTags, 'is_array');
        $tags        = !empty($validTags) ? array_slice(array_unique(array_merge(...$validTags)), 0, 50) : [];

        return response()->json([
            'success' => true,
            'data' => [
                'categories' => $categories,
                'colors' => $colors,
                'fileTypes' => $fileTypes,
                'resolutions' => $resolutions,
                'tags' => $tags
            ]
        ]);
    }

    function listAssets() {
        $user = auth()->user();
        
        $images = Image::where('user_id', $user->id)
            ->orderBy('id', 'desc')
            ->limit(50)
            ->get(['id', 'title', 'status', 'type', 'thumb', 'image_name', 'video', 'category_id', 'file_type_id', 'tags', 'colors', 'extensions', 'description']);
        
        $assets = $images->map(function($image) {
            // Build thumbnail URL - ALWAYS use /assets/stock_images/ for EPS and regular images
            $thumbUrl = null;
            
            if ($image->thumb) {
                // Thumb exists - use it (for EPS, this is the PNG generated by Ghostscript)
                $thumbUrl = '/assets/stock_images/' . $image->thumb;
            } elseif ($image->image_name) {
                // No thumb - use original image
                $thumbUrl = '/assets/stock_images/' . $image->image_name;
            }
            
            // Build video URL
            $videoUrl = null;
            if ($image->type == 2 && $image->video) {
                // Videos are stored in assets/stock_videos/
                $videoUrl = '/assets/stock_videos/' . $image->video;
            }
            
            return [
                'id' => $image->id,
                'title' => $image->title,
                'status' => (int)$image->status,
                'type' => (int)$image->type,
                'thumb_url' => $thumbUrl,
                'video_url' => $videoUrl,
                'category_id' => $image->category_id,
                'file_type_id' => $image->file_type_id,
                'tags' => $image->tags,
                'colors' => $image->colors,
                'extensions' => $image->extensions,
                'description' => $image->description
            ];
        });
        
        return response()->json([
            'success' => true,
            'data' => $assets
        ]);
    }

    function update($id) {
        
        $user = auth()->user();

        try {
            $image = Image::where('user_id', $user->id)->with(['imageFiles'])->find(decrypt($id));
            
            if (!$image) {
                $toast[] = ['error', 'Asset not found'];
                return back()->withToasts($toast);
            }
        } catch (\Exception $exp) {
            $toast[] = ['error', 'Invalid asset ID'];
            return back()->withToasts($toast);
        }

        if ($user->author_status != ManageStatus::AUTHOR_APPROVED) {
            $toast[] = ['warning', 'This action is restricted to approved authors only'];
            return to_route('home')->withToasts($toast);
        }

       $pageTitle   = 'Update - ' . $image->title;
       $categories  = Category::active()->orWhere('id', $image->category_id)->orderBy('name')->get();
       $colors      = Color::active()->orWhereIn('code', $image->colors ?? [])->orderBy('name')->get();
       $fileTypes   = FileType::active()->orWhere('id', $image->file_type_id)->get();
       $imageTags   = Image::approved()->whereNot('id', $image->id)->inRandomOrder()->take(50)->pluck('tags')->toArray();
       $tags        = !empty($imageTags) ? array_slice(array_unique(array_merge(...array_filter($imageTags))), 0,50) : [];
       $mergedTags  = array_unique(array_merge($image->tags ?? [], $tags));
       $resolutions = Resolution::active()->get();

       return view($this->activeTheme . 'user.asset.update', compact('pageTitle', 'categories', 'colors', 'fileTypes', 'mergedTags', 'image', 'resolutions'));
    }

    function download($id) {
        $user = auth()->user();

        if ($user->author_status != ManageStatus::AUTHOR_APPROVED) {
            $toast[] = ['warning', 'This action is restricted to approved authors only'];
            return to_route('home')->withToasts($toast);
        }

        $file = ImageFile::find($id);

        if (!$file) {
            $toast[] = ['error', 'File not found'];
            return back()->withToasts($toast);
        }

        if ($file->image->user_id != $user->id) {
            $toast[] = ['error', 'Request cannot be processed'];
            return to_route('user.asset.index')->withToasts($toast);
        }

        return DownloadFile::download($file);
    }

    function downloadVideo($id) {
        $user = auth()->user();

        if ($user->author_status != ManageStatus::AUTHOR_APPROVED) {
            $toast[] = ['warning', 'This action is restricted to approved authors only'];
            return to_route('home')->withToasts($toast);
        }

        $videoFile = Image::find($id);

        if (!$videoFile) {
            $toast[] = ['error', 'File not found'];
            return back()->withToasts($toast);
        }

        if ($videoFile->user_id != $user->id) {
            $toast[] = ['error', 'Request cannot be processed'];
            return back()->withToasts($toast);
        }

        return DownloadFile::download($videoFile, 'video');
    }

    /**
     * Lấy danh sách video files với các độ phân giải
     */
    function getVideoFiles($id) {
        $user = auth()->user();
        
        $videoAsset = Image::where('id', $id)
            ->where('user_id', $user->id)
            ->where('type', 2) // Video only
            ->first();

        if (!$videoAsset) {
            return response()->json([
                'success' => false,
                'message' => 'Video asset not found'
            ], 404);
        }

        $videoFiles = VideoFile::where('image_id', $videoAsset->id)
            ->active()
            ->orderBy('width', 'desc') // 4K -> HD -> SD
            ->get();

        $files = $videoFiles->map(function($file) {
            return [
                'id' => $file->id,
                'resolution' => $file->resolution,
                'width' => $file->width,
                'height' => $file->height,
                'duration' => $file->formatted_duration,
                'file_size' => $file->formatted_file_size,
                'price' => $file->price,
                'is_free' => $file->is_free,
                'video_url' => $file->video_url
            ];
        });

        return response()->json([
            'success' => true,
            'data' => [
                'asset' => [
                    'id' => $videoAsset->id,
                    'title' => $videoAsset->title,
                    'thumb_url' => $videoAsset->thumb ? asset('assets/stock_images/' . $videoAsset->thumb) : null
                ],
                'video_files' => $files
            ]
        ]);
    }

    function store($id = 0) {

        $user = auth()->user();

        if ($user->author_status != ManageStatus::AUTHOR_APPROVED) {
            $toast[] = ['warning', 'Author isn\'t authorized'];
            return back()->withToasts($toast);
        }

        $setting     = bs();

        $this->validation(request(), $id);

        if ($id) {
            $image = Image::where('user_id', $user->id)->find($id);

            if (!$image) {
                $toast[] = ['error', 'Image not found'];
                return back()->withToasts($toast);
            }

            $this->processImageData($image, request(), true);

            $message = 'Asset update success';

        } else {

            $todayUpload = Image::where('user_id', $user->id)->whereDate('created_at', Carbon::now())->count();

            if ($setting->daily_upload_limit <= $todayUpload) {
                $toast[] = ['error', 'Daily upload limit has been over'];
                return back()->withToasts($toast);
            }

            $this->processImageData(new Image(), request(), false);

            $message = 'New asset upload success';
        }

        $toast[] = ['success', $message];
        return back()->withToasts($toast);
    }

    /**
     * Bulk delete assets
     */
    public function bulkDelete()
    {
        $user = auth()->user();
        $id = request()->id;

        try {
            $image = Image::where('id', $id)->where('user_id', $user->id)->first();

            if (!$image) {
                return response()->json([
                    'success' => false,
                    'message' => 'Asset not found'
                ], 404);
            }

            // Delete associated file records and physical files
            $imageFiles = ImageFile::where('image_id', $image->id)->get();
            foreach ($imageFiles as $file) {
                if ($file->file) {
                    $path = getFilePath('stockFile') . '/' . $file->file;
                    if (file_exists($path)) {
                        @unlink($path);
                    }
                }
                $file->delete();
            }

            // Delete main image/thumb
            if ($image->image_name) {
                $path = getFilePath('stockImage') . '/' . $image->image_name;
                if (file_exists($path)) @unlink($path);
            }
            if ($image->thumb) {
                $path = getFilePath('stockImage') . '/' . $image->thumb;
                if (file_exists($path)) @unlink($path);
            }

            // Delete video
            if ($image->video) {
                $path = getFilePath('stockVideo') . '/' . $image->video;
                if (file_exists($path)) @unlink($path);
            }

            $image->delete();

            return response()->json([
                'success' => true,
                'message' => 'Asset deleted successfully'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Download CSV template for bulk metadata upload
     */
    public function downloadCsvTemplate()
    {
        $csvContent = "Filename,Title,Description,Keywords,Categories,Usage\n";
        $csvContent .= "example_image.jpg,Example Title,A short and simple description,keyword1;keyword2;keyword3,nature;transportation,commercial\n";
        $csvContent .= "example_video.mp4,Video Title,Video description here,video;motion;clip,entertainment;sports,editorial\n";
        
        $filename = 'blarstock_metadata_template_' . date('Y-m-d') . '.csv';
        
        return response($csvContent)
            ->header('Content-Type', 'text/csv; charset=utf-8')
            ->header('Content-Disposition', 'attachment; filename="' . $filename . '"')
            ->header('Cache-Control', 'no-cache, no-store, must-revalidate')
            ->header('Pragma', 'no-cache')
            ->header('Expires', '0');
    }

    /**
     * Process uploaded CSV file and apply metadata to assets
     */
    public function processCsv(Request $request)
    {
        $request->validate([
            'csv_file' => 'required|file|mimes:csv,txt|max:2048'
        ]);

        try {
            $file = $request->file('csv_file');
            $csvData = array_map('str_getcsv', file($file->getRealPath()));
            
            // Remove header row
            $header = array_shift($csvData);
            
            // Normalize header (trim spaces)
            $header = array_map('trim', $header);
            
            $processed = 0;
            $errors = [];
            $user = auth()->user();

            foreach ($csvData as $index => $row) {
                // Skip empty rows
                if (empty(array_filter($row))) {
                    continue;
                }
                
                if (count($row) < count($header)) {
                    $errors[] = "Row " . ($index + 2) . ": Incomplete data";
                    continue;
                }

                $data = array_combine($header, $row);
                $filename = isset($data['Filename']) ? trim($data['Filename']) : null;

                if (!$filename) {
                    $errors[] = "Row " . ($index + 2) . ": Missing filename";
                    continue;
                }

                // Find the image by filename and user (draft status only)
                $image = Image::where('user_id', $user->id)
                    ->where(function($query) use ($filename) {
                        $query->where('original_name', $filename)
                              ->orWhere('original_name', 'LIKE', '%' . $filename . '%');
                    })
                    ->where('status', ManageStatus::DRAFT)
                    ->first();

                if (!$image) {
                    $errors[] = "Row " . ($index + 2) . ": File '$filename' not found or not in draft status";
                    continue;
                }

                // Update metadata
                $updated = false;
                
                if (isset($data['Title']) && !empty(trim($data['Title']))) {
                    $image->title = trim($data['Title']);
                    $updated = true;
                }
                
                if (isset($data['Description']) && !empty(trim($data['Description']))) {
                    $image->description = trim($data['Description']);
                    $updated = true;
                }
                
                if (isset($data['Keywords']) && !empty(trim($data['Keywords']))) {
                    $keywords = explode(';', $data['Keywords']);
                    $keywords = array_map('trim', $keywords);
                    $keywords = array_filter($keywords); // Remove empty values
                    $image->keywords = $keywords;
                    $updated = true;
                }
                
                if (isset($data['Categories']) && !empty(trim($data['Categories']))) {
                    $categories = explode(';', $data['Categories']);
                    $categories = array_map('trim', $categories);
                    
                    // Try to find category by name
                    $category = Category::whereIn('name', $categories)->first();
                    if ($category) {
                        $image->category_id = $category->id;
                        $updated = true;
                    }
                }
                
                if (isset($data['Usage']) && !empty(trim($data['Usage']))) {
                    $usage = strtolower(trim($data['Usage']));
                    if (in_array($usage, ['commercial', 'editorial'])) {
                        $image->usage_type = $usage;
                        $updated = true;
                    }
                }

                if ($updated) {
                    $image->save();
                    $processed++;
                }
            }

            $message = "Successfully processed $processed file(s)";
            if (count($errors) > 0) {
                $message .= ". " . count($errors) . " error(s) occurred.";
            }

            return response()->json([
                'success' => true,
                'message' => $message,
                'processed' => $processed,
                'errors' => $errors
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error processing CSV: ' . $e->getMessage()
            ], 500);
        }
    }

    protected function processImageData($image, $request, $isUpdate = false, $isAjax = false) {
        $user    = auth()->user();
        $setting = bs();

        $directory     = now()->format('Y/m/d');
        $imageLocation = getFilePath('stockImage'). '/' . $directory;
        $fileLocation  = getFilePath('stockFile') . '/' . $directory;
        $videoLocation = getFilePath('stockVideo') . '/' . $directory;

        $removeFileMethod = $setting->storage_type == ManageStatus::LOCAL_STORAGE ? 'removeFile' : 'removeFileFromStorage';

        if ($request->hasFile('photo')) {
             try {
                $fileExt = strtolower($request->photo->getClientOriginalExtension());
                $fileName = uniqid() . time() . '.' . $fileExt;
                
                // Non-raster extensions that cannot be processed by ImageManager
                $nonRasterExtensions = ['eps', 'ai', 'svg', 'cdr', 'pdf', 'psd', 'tiff', 'tif'];
                $isNonRaster = in_array($fileExt, $nonRasterExtensions);
                
                if ($isNonRaster) {
                    // ✅ HANDLE VECTOR/NON-RASTER FILES (EPS, AI, PDF, SVG, etc.)
                    $originalFormat = strtoupper($fileExt);
                    $originalMimeType = $request->photo->getMimeType();
                    $originalWidth = 0;
                    $originalHeight = 0;
                    
                    if ($setting->storage_type == ManageStatus::LOCAL_STORAGE) {
                        if (!file_exists($imageLocation)) {
                            mkdir($imageLocation, 0755, true);
                        }
                        
                        // Save original file directly
                        $request->photo->move($imageLocation, $fileName);
                        
                        // Generate PNG thumbnail from EPS/AI/PDF using Ghostscript
                        $thumbFilename = null;
                        if (in_array($fileExt, ['eps', 'ai', 'pdf'])) {
                            error_log("=== EPS CONVERSION START ===");
                            error_log("File extension: " . $fileExt);
                            error_log("File name: " . $fileName);
                            
                            // Detect OS and use appropriate Ghostscript path
                            $isWindows = strtoupper(substr(PHP_OS, 0, 3)) === 'WIN';
                            $gsExe = $isWindows ? 'C:\\Program Files\\gs\\bin\\gswin64c.exe' : 'gs';
                            
                            error_log("OS: " . PHP_OS);
                            error_log("Is Windows: " . ($isWindows ? 'YES' : 'NO'));
                            error_log("Ghostscript path: " . $gsExe);
                            
                            $sourceFile = $imageLocation . '/' . $fileName;
                            $thumbBase = pathinfo($fileName, PATHINFO_FILENAME);
                            $thumbFilename = 'thumb_' . $thumbBase . '.png';
                            $thumbPath = $imageLocation . '/' . $thumbFilename;
                            
                            error_log("Source file: " . $sourceFile);
                            error_log("Thumb path: " . $thumbPath);
                            
                            \Log::info('EPS Thumbnail Generation', [
                                'os' => PHP_OS,
                                'is_windows' => $isWindows,
                                'gs_exe' => $gsExe,
                                'file_ext' => $fileExt,
                                'source_file' => $sourceFile,
                                'thumb_path' => $thumbPath
                            ]);
                            
                            // Check if Ghostscript is available
                            $gsAvailable = false;
                            if ($isWindows) {
                                $gsAvailable = file_exists($gsExe);
                                error_log("Windows - GS exists: " . ($gsAvailable ? 'YES' : 'NO'));
                            } else {
                                // On Linux, check if 'gs' command exists
                                exec('which gs 2>&1', $whichOutput, $whichCode);
                                $gsAvailable = ($whichCode === 0);
                                error_log("Linux - which gs exit code: " . $whichCode);
                                error_log("Linux - which gs output: " . implode(", ", $whichOutput));
                                error_log("Linux - GS available: " . ($gsAvailable ? 'YES' : 'NO'));
                            }
                            
                            if ($gsAvailable) {
                                if ($isWindows) {
                                    $cmd = '"' . $gsExe . '" -dNOPAUSE -dBATCH -dSAFER -sDEVICE=png16m -r150 -dEPSCrop'
                                        . ' "-sOutputFile=' . $thumbPath . '"'
                                        . ' "' . $sourceFile . '"';
                                } else {
                                    // Linux command - no need to quote 'gs'
                                    $cmd = 'gs -dNOPAUSE -dBATCH -dSAFER -sDEVICE=png16m -r150 -dEPSCrop'
                                        . ' -sOutputFile="' . $thumbPath . '"'
                                        . ' "' . $sourceFile . '"';
                                }
                                
                                error_log("Running command: " . $cmd);
                                \Log::info('Running Ghostscript', ['command' => $cmd]);
                                
                                exec($cmd . ' 2>&1', $gsOutput, $gsCode);
                                
                                error_log("GS exit code: " . $gsCode);
                                error_log("GS output: " . implode("\n", $gsOutput));
                                error_log("Thumb exists after GS: " . (file_exists($thumbPath) ? 'YES' : 'NO'));
                                
                                \Log::info('Ghostscript Result', [
                                    'exit_code' => $gsCode,
                                    'output' => $gsOutput,
                                    'thumb_exists' => file_exists($thumbPath),
                                    'thumb_size' => file_exists($thumbPath) ? filesize($thumbPath) : 0
                                ]);
                                
                                if ($gsCode === 0 && file_exists($thumbPath)) {
                                    // Success - thumbnail created
                                    error_log("SUCCESS: Thumbnail created!");
                                    \Log::info('EPS Thumbnail created successfully', ['thumb' => $thumbFilename]);
                                } else {
                                    error_log("FAILED: Thumbnail NOT created");
                                    \Log::error('EPS Thumbnail generation failed', [
                                        'exit_code' => $gsCode,
                                        'output' => implode("\n", $gsOutput)
                                    ]);
                                    $thumbFilename = null;
                                }
                            } else {
                                error_log("ERROR: Ghostscript NOT available!");
                                \Log::error('Ghostscript not found', ['path' => $gsExe, 'os' => PHP_OS]);
                                $thumbFilename = null;
                            }
                            
                            error_log("=== EPS CONVERSION END ===");
                        } elseif ($fileExt === 'svg') {
                            // For SVG, use the original file as thumbnail
                            $thumbFilename = $fileName;
                            \Log::info('SVG file - using original as thumbnail', ['thumb' => $thumbFilename]);
                        }
                        
                        if ($image->image_name) {
                            removeFile(getFilePath('stockImage') . '/' . $image->image_name);
                            if ($image->thumb) {
                                removeFile(getFilePath('stockImage') . '/' . $image->thumb);
                            }
                        }
                        
                        $image->image_name = $directory . '/' . $fileName;
                        $image->thumb = $thumbFilename ? $directory . '/' . $thumbFilename : null;
                        $image->image_width = 284;
                        $image->image_height = 190;
                        
                    } else {
                        // Cloud storage for non-raster files
                        $servers = [ManageStatus::FTP_STORAGE => 'ftp', ManageStatus::WASABI_STORAGE => 'wasabi', ManageStatus::DIGITAL_OCEAN_STORAGE => 'do', ManageStatus::VULTR_STORAGE => 'vultr'];
                        $server = $servers[$setting->storage_type] ?? [];
                        
                        if ($server) {
                            $storageManager = new StorageManager($server);
                            $storageManager->path = 'images/' . $directory;
                            $storageManager->old = $image->image_name ?? null;
                            
                            // Upload original file
                            $tempFile = $request->photo;
                            $storageManager->upload($tempFile);
                        }
                        
                        if ($image->image_name) {
                            removeFileFromStorageManager(getFilePath($image->image_name));
                            if ($image->thumb) {
                                removeFileFromStorageManager(getFilePath($image->thumb));
                            }
                        }
                        
                        $image->image_name = $directory . '/' . $fileName;
                        $image->thumb = null;
                        $image->image_width = 284;
                        $image->image_height = 190;
                    }
                    
                    // Store original info
                    $image->original_width = $originalWidth;
                    $image->original_height = $originalHeight;
                    $image->original_format = $originalFormat;
                    $image->original_mime_type = $originalMimeType;
                    
                } else {
                    // ✅ HANDLE RASTER IMAGES (JPG, PNG, etc.) WITH IMAGEMANAGER
                    $manager = new ImageManager(new Driver());

                    $photo = $manager->read($request->photo);

                    // ✅ CAPTURE ORIGINAL DIMENSIONS AND FORMAT BEFORE ANY PROCESSING
                    $originalWidth = $photo->width();
                    $originalHeight = $photo->height();
                    $originalFormat = strtoupper($request->photo->getClientOriginalExtension());
                    $originalMimeType = $request->photo->getMimeType();

                    if ($setting->watermark == ManageStatus::ACTIVE) {
                        try {
                             $watermark = $manager->read(getFilePath('watermarkImage') . '/watermark.png' )
                                        ->cover($photo->width(), $photo->height())
                                        ->rotate(45, 'transparent');

                            $photo->cover($photo->width(), $photo->height());
                            
                            $photo->place($watermark, 'center', 0, 0, 25);
                        } catch (\Exception $exp) {
                            if ($isAjax) {
                                throw new \Exception($exp->getMessage());
                            }
                            $toast[] = ['error', $exp->getMessage()];
                            return back()->withToasts($toast)->throwResponse();
                        }
                        
                    }

                    $thumb = $manager->read($request->photo);
                    
                    // Fixed thumb crop: 284×190 (landscape, consistent grid)
                    $thumb->cover(284, 190);

                    $image->image_width  = $thumb->width();
                    $image->image_height = $thumb->height();

                    // ✅ STORE ORIGINAL INFO FOR LATER USE IN IMAGE_FILES
                    $image->original_width = $originalWidth;
                    $image->original_height = $originalHeight;
                    $image->original_format = $originalFormat;
                    $image->original_mime_type = $originalMimeType;

                    if ($setting->storage_type == ManageStatus::LOCAL_STORAGE) {
                        if (!file_exists($imageLocation)) {
                             mkdir($imageLocation, 0755, true);
                        }

                        $photo->save($imageLocation . '/' . $fileName);
                        $thumb->save($imageLocation . '/thumb_' . $fileName);

                        if ($image->image_name) {
                            removeFile(getFilePath('stockImage') . '/' . $image->image_name);
                            removeFile(getFilePath('stockImage') . '/' . $image->thumb);
                        }

                    } else {
                        $servers = [ManageStatus::FTP_STORAGE => 'ftp', ManageStatus::WASABI_STORAGE => 'wasabi', ManageStatus::DIGITAL_OCEAN_STORAGE => 'do', ManageStatus::VULTR_STORAGE => 'vultr'];
                        $server  = $servers[$setting->storage_type] ?? [];

                        if ($server) {
                            $storageManager = new StorageManager($server);
                            $storageManager->path = 'images/' . $directory;
                            $storageManager->old  = $image->image_name ?? null;

                            $storageManager->uploadImage($photo, $fileName);
                            $storageManager->uploadImage($thumb, $fileName, true);
                        }

                        if ($image->image_name) {
                            removeFileFromStorageManager(getFilePath($image->image_name));
                            removeFileFromStorageManager(getFilePath($image->thumb));
                        }
                    }

                    $image->image_name = $directory . '/' . $fileName;
                    $image->thumb      = $directory . '/thumb_' . $fileName;
                }
             } catch (\Exception $exp) {
                 if ($isAjax) {
                     throw new \Exception('Photo upload fail: ' . $exp->getMessage());
                 }
                 $toast[] = ['error', 'Photo upload fail'];
                 return back()->withToasts($toast)->throwResponse();
             }
        }

        if ($request->hasFile('video')) {
            try {
                if ($setting->storage_type == ManageStatus::LOCAL_STORAGE) {
                    $uploadedVideoName = fileUploader($request->video, $videoLocation);

                    if ($image->video) {
                        removeFile(getFilePath('stockVideo') . '/' . $image->video);
                    }
                } else {
                    $uploadedVideoName = storageManager($request->video, $videoLocation);

                    if ($image->video) {
                        removeFileFromStorageManager(getFilePath('stockVideo') . '/' . $image->video);
                    }
                }

                $image->video = $directory . '/' . $uploadedVideoName;
            } catch (\Exception $exp) {
                if ($isAjax) {
                    throw new \Exception('Video upload fail: ' . $exp->getMessage());
                }
                $toast[] = ['error', 'Video upload fail'];
                return back()->withToasts($toast)->throwResponse();
            }
        } else {
            if ($request->type == ManageStatus::IMAGE && $image->video) {
                try {
                    if ($setting->storage_type == ManageStatus::LOCAL_STORAGE) {
                        removeFile(getFilePath('stockVideo') . '/' . $image->video);
                    } else {
                        removeFileFromStorageManager(getFilePath('stockVideo') . '/' . $image->video);
                    }

                    $image->video = null;
                } catch (\Exception $exp) {
                    if ($isAjax) {
                        throw new \Exception('Video delete fail: ' . $exp->getMessage());
                    }
                    $toast[] = ['error', 'Video delete fail'];
                    return back()->withToasts($toast)->throwResponse();
                }
            }
        }

        $storeFileArray = [];
        if ($request->hasFile('file')) {
            $filePath = 'files/' . $directory;

            try {
                foreach ($request->file as $requestedFile) {
                    $filename         = $setting->storage_type == ManageStatus::LOCAL_STORAGE ? fileUploader($requestedFile, $fileLocation) : storageManager($requestedFile, $filePath);
                    $storeFileArray[] = $directory . '/' . $filename;
                }
            } catch (\Exception $exp) {
                if ($isAjax) {
                    throw new \Exception('File upload fail: ' . $exp->getMessage());
                }
                $toast[] = ['error', 'File upload fail'];
                return back()->withToasts($toast)->throwResponse();
            }
        }

        if ($isUpdate) {

            if (!empty($request->removed_file)) {
                array_map(fn($fileId) => tap(ImageFile::where('id', $fileId)->where('image_id', $image->id)->first(), function($removedFile) use ($removeFileMethod, $setting, $isAjax) {
                    try {
                        $filePath = $setting->storage_type == ManageStatus::LOCAL_STORAGE ? getFilePath('stockFile') .'/' . $removedFile->file : 'files/' . $removedFile->file;
                        $removeFileMethod($filePath);
                        $removedFile->delete();
                    } catch (\Throwable $th) {
                        if ($isAjax) {
                            throw new \Exception('File removal fail: ' . $th->getMessage());
                        }
                        $toast[] = ['error', 'File removal fail'];
                        return back()->withToasts($toast)->throwResponse();
                    }
                }), $request->removed_file);
            }

            if (!empty($request->old_file)) {
                array_map(fn($key, $oldRequestFile) => tap(ImageFile::where('id', $key)->where('image_id', $image->id)->first(), function($oldFile) use ($oldRequestFile, $removeFileMethod, $setting, $fileLocation, $directory, $isAjax) {
                    if ($oldFile) {
                        $oldFile->resolution = $oldRequestFile['resolution'] ?? $oldFile->resolution;
                        $oldFile->is_free    = $oldRequestFile['is_free'] ?? $oldFile->is_free;
                        $oldFile->price      = $oldRequestFile['price'] ?? 0;
                        $oldFile->status     = $oldRequestFile['status'] ?? $oldFile->status;

                        if (!empty($oldRequestFile['file'])) {
                            try {
                                $filePath = $setting->storage_type == ManageStatus::LOCAL_STORAGE ? getFilePath('stockFile') . '/' . $oldFile->file : 'files/' . $oldFile->file;
                                $removeFileMethod($filePath);

                                $fileName = $setting->storage_type == ManageStatus::LOCAL_STORAGE ? fileUploader($oldRequestFile['file'], $fileLocation) : storageManager($oldRequestFile['file'], 'files/' . $directory);
                                $oldFile->file = $directory . '/' . $fileName;
                            } catch (\Exception $exp) {
                                if ($isAjax) {
                                    throw new \Exception('File update fail: ' . $exp->getMessage());
                                }
                                $toast[] = ['error', 'File update fail'];
                                return back()->withToasts($toast)->throwResponse();
                            }
                        }

                        $oldFile->save();
                    }
                }), array_keys($request->old_file), $request->old_file);
            }
        }

        $image->user_id     = $user->id;
        $image->category_id = $request->category;
        $image->type        = $request->type;
        $image->title       = $request->title;
        $image->description = $request->description;

        $image->upload_date  = now();
        $image->track_id     = getTrx();

        if ($isUpdate) {
            $image->status = ManageStatus::IMAGE_PENDING;
        } else {
            // For new uploads via bulk upload, set status to draft (-1) so user must submit manually
            // Only auto-approve if setting is enabled AND this is not a bulk upload
            if ($isAjax) {
                $image->status = ManageStatus::IMAGE_DRAFT; // Draft status - not submitted yet
            } else {
                $image->status = $setting->auto_approval ? ManageStatus::IMAGE_APPROVED : ManageStatus::IMAGE_PENDING;
            }
        }
        $image->tags         = $request->tags;
        $image->extensions   = $request->extensions;
        $image->colors       = $request->colors;
        
        // ✅ SAVE VIDEO DURATION FROM FRONTEND
        if ($request->has('duration') && $request->duration) {
            $image->duration = $request->duration;
            \Log::info('Video duration saved', [
                'image_id' => $image->id ?? 'new',
                'duration' => $request->duration
            ]);
        }
        
        // FORCE detect EPS files as Vector (file_type_id = 3)
        if ($request->hasFile('photo')) {
            $fileExt = strtolower($request->photo->getClientOriginalExtension());
            if ($fileExt === 'eps') {
                $image->file_type_id = 3; // Force Vector for EPS
                \Log::info('FORCE EPS detected as Vector in processImageData', [
                    'extension' => $fileExt,
                    'original_file_type_id' => $request->file_type_id,
                    'forced_file_type_id' => 3
                ]);
            } else {
                $detectedFileTypeId = autoDetectFileType($fileExt);
                $image->file_type_id = $detectedFileTypeId;
                
                \Log::info('Auto-detected file type from extension', [
                    'extension' => $fileExt,
                    'detected_file_type_id' => $detectedFileTypeId
                ]);
            }
        } else {
            // No file uploaded (update without new file), keep existing or use request value
            $image->file_type_id = $request->file_type_id ?? $image->file_type_id ?? 1;
        }
        
        $image->save();

        \Log::info('Before file record creation', [
            'image_id' => $image->id,
            'has_resolution' => !empty($request->resolution),
            'resolution_value' => $request->resolution,
            'image_width' => $image->image_width,
            'image_height' => $image->image_height
        ]);

        if (!empty($request->resolution)) {
            $imageFileData = array_map(fn($key, $resolution) => [
                'track_id'   => getTrx(),
                'image_id'   => $image->id,
                'resolution' => $resolution,
                // ✅ AUTO-CALCULATE DIMENSIONS BASED ON RESOLUTION
                'width'      => $this->calculateWidth($resolution, $image->original_width ?? null, $image->original_height ?? null),
                'height'     => $this->calculateHeight($resolution, $image->original_width ?? null, $image->original_height ?? null),
                // ✅ USE DETECTED FORMAT
                'format'     => $image->original_format ?? 'JPG',
                'mime_type'  => $image->original_mime_type ?? 'image/jpeg',
                'is_free'    => $request->is_free[$key] ?? 1,
                'status'     => $request->status[$key] ?? 0,
                'price'      => $request->price[$key] ?? 0,
                'file'       => $storeFileArray[$key] ?? $image->image_name, // Use ZIP file if available, otherwise image
                'created_at' => now(),
                'updated_at' => now()
            ], array_keys($request->resolution), $request->resolution);

            ImageFile::insert($imageFileData);
        } else {
            // If no resolution provided (bulk upload), create default file record with detected resolution
            $detectedResolution = '1920x1080'; // Default fallback
            if ($image->image_width && $image->image_height) {
                $detectedResolution = $image->image_width . 'x' . $image->image_height;
            }
            
            \Log::info('Auto-creating file record', [
                'image_id' => $image->id,
                'detected_resolution' => $detectedResolution,
                'image_width' => $image->image_width,
                'image_height' => $image->image_height
            ]);
            
            // Build full file path with prefix
            $fullFilePath = getFilePath('stockImage') . '/' . $image->image_name;
            
            ImageFile::create([
                'track_id'   => getTrx(),
                'image_id'   => $image->id,
                'resolution' => $detectedResolution,
                // ✅ USE DETECTED DIMENSIONS AND FORMAT
                'width'      => $image->original_width ?? $image->image_width,
                'height'     => $image->original_height ?? $image->image_height,
                'format'     => $image->original_format ?? 'JPG',
                'mime_type'  => $image->original_mime_type ?? 'image/jpeg',
                'is_free'    => 1,
                'status'     => 0,
                'price'      => 0,
                'file'       => $fullFilePath,
                'created_at' => now(),
                'updated_at' => now()
            ]);
        }

        if ($setting->asset_approval_notify && $image->status == ManageStatus::IMAGE_APPROVED) {
            event(new AssetApproveEvent($image));
        }
    }

    protected function validationForAjax($request, $id = 0) {
        $isUpdate = $id ? true : false;

        // ALWAYS auto-detect file_type_id from uploaded file extension (override user selection)
        if ($request->hasFile('photo')) {
            $fileExt = strtolower($request->photo->getClientOriginalExtension());
            $detectedFileTypeId = autoDetectFileType($fileExt);
            $originalFileTypeId = $request->file_type_id;
            
            // Override with detected file type
            $request->merge(['file_type_id' => $detectedFileTypeId]);
            
            \Log::info('FORCE Auto-detected file_type_id before validation (AJAX)', [
                'extension' => $fileExt,
                'original_file_type_id' => $originalFileTypeId,
                'detected_file_type_id' => $detectedFileTypeId,
                'overridden' => ($originalFileTypeId != $detectedFileTypeId)
            ]);
        }

        $photoValidation         = ($isUpdate) ? 'nullable' : 'required';
        $videoValidation         = (!$isUpdate && $request->type == ManageStatus::VIDEO) ? 'required' : 'nullable';
        $fileValidation          = $isUpdate ? 'nullable' : 'required';
        $imageFileDataValidation = $isUpdate ? 'nullable' : 'required';
        $colors                  = Color::when(!$isUpdate, fn($query) => $query->active())->pluck('code')->toArray();
        $fileExtensions          = getFileExtension((int)$request->file_type_id, $isUpdate);
        $setting                 = bs();

        $request->validate( [
            'category'       => 'required|integer|gt:0',
            'photo'          => [$photoValidation, File::types(['png' ,'jpg', 'jpeg'])],
            'file_type_id'   => 'required|integer|gt:0',
            'video'          => [$videoValidation, File::types(['mp4', '3gp'])],
            'file'           => 'nullable|array',
            'file.*'         => [$fileValidation, File::types(getArchiveExtensions(true))],
            'title'          => 'required|string|max:250',
            'type'           => 'required|in:1,2',
            'removed_file'   => 'nullable|array',
            'removed_file.*' => 'nullable',
            'old_file'       => 'nullable|array',
            'old_file.*'     => 'nullable|array',

            'old_file.*.resolution' => 'required|string|max:40',
            'old_file.*.file'       => [$fileValidation, File::types(getArchiveExtensions(true))],
            'old_file.*.is_free'    => 'required|in:0,1',
            'old_file.*.price'      => 'nullable|required_if:is_free,0|numeric|gte:0|lte:' . $setting->max_price_limit,
            'old_file.*.status'     => 'required|in:0,1',

            'resolution'   => $imageFileDataValidation . '|array',
            'resolution.*' => $imageFileDataValidation . '|string|max:40',
            'description'  => 'nullable|string',
            'tags'         => 'required|array',
            'tags.*'       => 'required|string',
            'colors'       => 'nullable|array',
            'colors.*'     => ['required', Rule::in($colors)],
            'extensions'   => 'required|array',
            'extensions.*' => 'required|string|in:' . implode(',', $fileExtensions),
            'is_free'      => $imageFileDataValidation . '|array',
            'is_free.*'    => $imageFileDataValidation . '|in:0,1',
            'status'       => $imageFileDataValidation . '|array',
            'status.*'     => $imageFileDataValidation . '|in:0,1',
            'price'        => $imageFileDataValidation . '|array',
            'price.*'      => $imageFileDataValidation . '|required_if:is_free.*,0|numeric|gte:0|lte:' . $setting->max_price_limit
        ], [

            'file.array'   => 'Invalid file format. It must be an array.',
            'file.*.mimes' => 'Invalid file type.',

            'removed_file.array'      => 'Invalid removed file format. It must be an array.',
            'removed_file.*.nullable' => 'Each removed file must be a valid value.',

            'old_file.array'   => 'Invalid old file format. It must be an array.',
            'old_file.*.array' => 'Each old file entry must be a valid array.',

            'old_file.*.resolution.required' => 'Resolution is required for each old file.',
            'old_file.*.resolution.max'      => 'Resolution cannot exceed 40 characters.',
        
            'old_file.*.is_free.required' => 'Specify if the old file is free or paid.',
            'old_file.*.is_free.in'       => 'Invalid value for is_free. Must be 0 or 1.',

            'old_file.*.price.required_if' => 'Price is required for paid old files.',
            'old_file.*.price.numeric'     => 'Price must be a valid number.',
            'old_file.*.price.gte'         => 'Price cannot be negative.',
            'old_file.*.price.lte'         => 'Price exceeds the allowed limit.',

            'old_file.*.status.required' => 'Status is required for each old file.',
            'old_file.*.status.in'       => 'Invalid status value in old files.',

            'resolution.array' => 'Invalid resolution format. It must be an array.',
            'resolution.*.max' => 'Each resolution cannot exceed 40 characters.',

            'tags.required'   => 'At least one tag is required.',
            'tags.array'      => 'Invalid tags format. It must be an array.',
            'tags.*.required' => 'Each tag must have a value.',

            'colors.required'   => 'Please select at least one color.',
            'colors.array'      => 'Invalid color format. It must be an array.',
            'colors.*.required' => 'Each selected color is required.',
            'colors.*.in'       => 'One or more selected colors are invalid.',

            'extensions.required'   => 'Please select at least one file extension.',
            'extensions.array'      => 'The extensions field must be an array.',
            'extensions.*.required' => 'Each file extension is required.',
            'extensions.*.string'   => 'Each file extension must be a valid string.',
            'extensions.*.in'       => 'One or more selected file extensions are invalid.',

            'is_free.array' => 'Invalid is_free format. It must be an array.',
            'is_free.*.in'  => 'Invalid value for is_free. Must be 0 or 1.',
        
            'status.array' => 'Invalid status format. It must be an array.',
            'status.*.in'  => 'Invalid status value.',
        
            'price.array'         => 'Invalid price format. It must be an array.',
            'price.*.required_if' => 'Price is required for paid images.',
            'price.*.numeric'     => 'Each price must be a valid number.',
            'price.*.gte'         => 'Price cannot be negative.',
            'price.*.lte'         => 'Price exceeds the maximum limit.',
        ]);

        // Additional validation checks that throw exceptions for AJAX
        foreach ($request->is_free ?? [] as $index => $value) {
            $price = (float)($request->price[$index] ?? null);
        
            if (($value == ManageStatus::PREMIUM && ($price == null || $price <= 0)) || ($value == ManageStatus::FREE && $price != 0)) {
                throw new \Exception($value == ManageStatus::PREMIUM ? 'The price is required and must be greater than 0 when the item is premium.' : 'The price must be 0 when the item is free.');
            }
        }

        $oldFiles = $request->old_file ?? [];

        foreach ($oldFiles as $index => $oldFile) {
            $isFree = (int)($oldFile['is_free'] ?? null);
            $price  = (float)($oldFile['price'] ?? null);

            if (($isFree == ManageStatus::PREMIUM && ($price == null || $price <= 0)) || ($isFree == ManageStatus::FREE && $price != 0)) {
                throw new \Exception($isFree == ManageStatus::PREMIUM ? 'The price is required and must be greater than 0 when the item is premium.' : 'The price must be 0 when the item is free.');
            }
        }

        $category = Category::when(!$isUpdate, fn($query) => $query->active())->find($request->category);

        if (!$category) {
            throw new \Exception('Category not found');
        }

        $assetType = FileType::when(!$isUpdate, fn($query) => $query->active())->find($request->file_type_id);

        if (!$assetType) {
            throw new \Exception('Asset type not found');
        }

        if (($assetType->type == ManageStatus::VIDEO && $request->type == ManageStatus::IMAGE) || ($assetType->type == ManageStatus::IMAGE && $request->type == ManageStatus::VIDEO)) {
            throw new \Exception('Invalid asset type');
        }

        if ($assetType->type == ManageStatus::IMAGE && $request->hasFile('video')) {
            throw new \Exception('Action violated');
        }

        $tagCount = count($request->tags);

        if ($setting->tag_limit_per_asset < $tagCount) {
            throw new \Exception('Only up to ' . $setting->tag_limit_per_asset . ' tags are allowed');
        }

        if ($isUpdate) {
            foreach (request('old_file_id') ?? [] as $oldFileId) {
                $assetFile = ImageFile::find($oldFileId);

                if (!$assetFile) {
                    throw new \Exception('Asset file not found');
                }
            }
        } else {
            foreach (request('resolution') ?? [] as $resolution) {
                $resolution = Resolution::active()->where('resolution', $resolution)->first();

                if (!$resolution) {
                    throw new \Exception('Resolution not found');
                }
            }
        }
    }

    protected function validation($request, $id = 0) {
        $isUpdate = $id ? true : false;

        // ALWAYS auto-detect file_type_id from uploaded file extension (override user selection)
        if ($request->hasFile('photo')) {
            $fileExt = strtolower($request->photo->getClientOriginalExtension());
            $detectedFileTypeId = autoDetectFileType($fileExt);
            $originalFileTypeId = $request->file_type_id;
            
            // Override with detected file type
            $request->merge(['file_type_id' => $detectedFileTypeId]);
            
            \Log::info('FORCE Auto-detected file_type_id before validation (REGULAR)', [
                'extension' => $fileExt,
                'original_file_type_id' => $originalFileTypeId,
                'detected_file_type_id' => $detectedFileTypeId,
                'overridden' => ($originalFileTypeId != $detectedFileTypeId)
            ]);
        }

        $photoValidation         = ($isUpdate) ? 'nullable' : 'required';
        $videoValidation         = (!$isUpdate && $request->type == ManageStatus::VIDEO) ? 'required' : 'nullable';
        $fileValidation          = $isUpdate ? 'nullable' : 'required';
        $imageFileDataValidation = $isUpdate ? 'nullable' : 'required';
        $colors                  = Color::when(!$isUpdate, fn($query) => $query->active())->pluck('code')->toArray();
        $fileExtensions          = getFileExtension((int)$request->file_type_id, $isUpdate);
        $setting                 = bs();

        $request->validate( [
            'category'       => 'required|integer|gt:0',
            'photo'          => [$photoValidation, File::types(['png' ,'jpg', 'jpeg'])],
            'file_type_id'   => 'required|integer|gt:0',
            'video'          => [$videoValidation, File::types(['mp4', '3gp'])],
            'file'           => 'nullable|array',
            'file.*'         => [$fileValidation, File::types(getArchiveExtensions(true))],
            'title'          => 'required|string|max:250',
            'type'           => 'required|in:1,2',
            'removed_file'   => 'nullable|array',
            'removed_file.*' => 'nullable',
            'old_file'       => 'nullable|array',
            'old_file.*'     => 'nullable|array',

            'old_file.*.resolution' => 'required|string|max:40',
            'old_file.*.file'       => [$fileValidation, File::types(getArchiveExtensions(true))],
            'old_file.*.is_free'    => 'required|in:0,1',
            'old_file.*.price'      => 'nullable|required_if:is_free,0|numeric|gte:0|lte:' . $setting->max_price_limit,
            'old_file.*.status'     => 'required|in:0,1',

            'resolution'   => $imageFileDataValidation . '|array',
            'resolution.*' => $imageFileDataValidation . '|string|max:40',
            'description'  => 'nullable|string',
            'tags'         => 'required|array',
            'tags.*'       => 'required|string',
            'colors'       => 'nullable|array',
            'colors.*'     => ['required', Rule::in($colors)],
            'extensions'   => 'required|array',
            'extensions.*' => 'required|string|in:' . implode(',', $fileExtensions),
            'is_free'      => $imageFileDataValidation . '|array',
            'is_free.*'    => $imageFileDataValidation . '|in:0,1',
            'status'       => $imageFileDataValidation . '|array',
            'status.*'     => $imageFileDataValidation . '|in:0,1',
            'price'        => $imageFileDataValidation . '|array',
            'price.*'      => $imageFileDataValidation . '|required_if:is_free.*,0|numeric|gte:0|lte:' . $setting->max_price_limit
        ], [

            'file.array'   => 'Invalid file format. It must be an array.',
            'file.*.mimes' => 'Invalid file type.',

            'removed_file.array'      => 'Invalid removed file format. It must be an array.',
            'removed_file.*.nullable' => 'Each removed file must be a valid value.',

            'old_file.array'   => 'Invalid old file format. It must be an array.',
            'old_file.*.array' => 'Each old file entry must be a valid array.',

            'old_file.*.resolution.required' => 'Resolution is required for each old file.',
            'old_file.*.resolution.max'      => 'Resolution cannot exceed 40 characters.',
        
            'old_file.*.is_free.required' => 'Specify if the old file is free or paid.',
            'old_file.*.is_free.in'       => 'Invalid value for is_free. Must be 0 or 1.',

            'old_file.*.price.required_if' => 'Price is required for paid old files.',
            'old_file.*.price.numeric'     => 'Price must be a valid number.',
            'old_file.*.price.gte'         => 'Price cannot be negative.',
            'old_file.*.price.lte'         => 'Price exceeds the allowed limit.',

            'old_file.*.status.required' => 'Status is required for each old file.',
            'old_file.*.status.in'       => 'Invalid status value in old files.',

            'resolution.array' => 'Invalid resolution format. It must be an array.',
            'resolution.*.max' => 'Each resolution cannot exceed 40 characters.',

            'tags.required'   => 'At least one tag is required.',
            'tags.array'      => 'Invalid tags format. It must be an array.',
            'tags.*.required' => 'Each tag must have a value.',

            'colors.required'   => 'Please select at least one color.',
            'colors.array'      => 'Invalid color format. It must be an array.',
            'colors.*.required' => 'Each selected color is required.',
            'colors.*.in'       => 'One or more selected colors are invalid.',

            'extensions.required'   => 'Please select at least one file extension.',
            'extensions.array'      => 'The extensions field must be an array.',
            'extensions.*.required' => 'Each file extension is required.',
            'extensions.*.string'   => 'Each file extension must be a valid string.',
            'extensions.*.in'       => 'One or more selected file extensions are invalid.',

            'is_free.array' => 'Invalid is_free format. It must be an array.',
            'is_free.*.in'  => 'Invalid value for is_free. Must be 0 or 1.',
        
            'status.array' => 'Invalid status format. It must be an array.',
            'status.*.in'  => 'Invalid status value.',
        
            'price.array'         => 'Invalid price format. It must be an array.',
            'price.*.required_if' => 'Price is required for paid images.',
            'price.*.numeric'     => 'Each price must be a valid number.',
            'price.*.gte'         => 'Price cannot be negative.',
            'price.*.lte'         => 'Price exceeds the maximum limit.',
        ]);

        foreach ($request->is_free ?? [] as $index => $value) {
            $price = (float)($request->price[$index] ?? null);
        
            if (($value == ManageStatus::PREMIUM && ($price == null || $price <= 0)) || ($value == ManageStatus::FREE && $price != 0)) {
                $toast[] = ['error', $value == ManageStatus::PREMIUM ? 'The price is required and must be greater than 0 when the item is premium.' : 'The price must be 0 when the item is free.'];
                return back()->withToasts($toast)->throwResponse();
            }
        }

        $oldFiles = $request->old_file ?? [];

        foreach ($oldFiles as $index => $oldFile) {
            $isFree = (int)($oldFile['is_free'] ?? null);
            $price  = (float)($oldFile['price'] ?? null);

            if (($isFree == ManageStatus::PREMIUM && ($price == null || $price <= 0)) || ($isFree == ManageStatus::FREE && $price != 0)) {
                $toast[] = ['error', $isFree == ManageStatus::PREMIUM ? 'The price is required and must be greater than 0 when the item is premium.' : 'The price must be 0 when the item is free.'];
                return back()->withToasts($toast)->throwResponse();
            }
        }

        $category = Category::when(!$isUpdate, fn($query) => $query->active())->find($request->category);

        if (!$category) {
            $toast[] = ['error', 'Category not found'];
            return back()->withToasts($toast)->throwResponse();
        }

        $assetType = FileType::when(!$isUpdate, fn($query) => $query->active())->find($request->file_type_id);

        if (!$assetType) {
            $toast[] = ['error', 'Asset type not found'];
            return back()->withToasts($toast)->throwResponse();
        }

        if (($assetType->type == ManageStatus::VIDEO && $request->type == ManageStatus::IMAGE) || ($assetType->type == ManageStatus::IMAGE && $request->type == ManageStatus::VIDEO)) {
            $toast[] = ['error', 'Invalid asset type'];
            return back()->withToasts($toast)->throwResponse();
        }

        if ($assetType->type == ManageStatus::IMAGE && $request->hasFile('video')) {
            $toast[] = ['error', 'Action violated'];
            return back()->withToasts($toast)->throwResponse();
        }

        $tagCount = count($request->tags);

        if ($setting->tag_limit_per_asset < $tagCount) {
            $toast[] = ['error', 'Only up to ' . $setting->tag_limit_per_asset . ' tags are allowed'];
            return back()->withToasts($toast)->throwResponse();
        }

        if ($isUpdate) {
            foreach (request('old_file_id') ?? [] as $oldFileId) {
                $assetFile = ImageFile::find($oldFileId);

                if (!$assetFile) {
                    $toast[] = ['error', 'Asset file not found'];
                    return to_route('user.asset.update', $id)->withToasts($toast)->throwResponse();
                }
            }
        } else {
            foreach (request('resolution') ?? [] as $resolution) {
                $resolution = Resolution::active()->where('resolution', $resolution)->first();

                if (!$resolution) {
                    $toast[] = ['error', 'Resolution not found'];
                    return to_route('user.asset.add')->withToasts($toast)->throwResponse();
                }
            }
        }

    }

    /**
     * Suggest keywords based on filename, title, and description
     */
    public function suggestKeywords()
    {
        $filename = request()->input('filename');
        $title = request()->input('title');
        $description = request()->input('description');

        if (!$filename) {
            return response()->json([
                'success' => false,
                'message' => 'Filename is required'
            ], 400);
        }

        try {
            $service = new \App\Services\KeywordSuggestionService();
            $suggestions = $service->suggestKeywords($filename, $title, $description);

            return response()->json([
                'success' => true,
                'keywords' => $suggestions
            ]);
        } catch (\Exception $e) {
            \Log::error('Keyword suggestion error: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to generate keyword suggestions'
            ], 500);
        }
    }

    protected function imageData($pageTitle, $scope = null) {
        $excludedColumns = ['image_name', 'type', 'video', 'track_id', 'upload_date', 'image_width', 'image_height', 'extensions', 'description', 'tags', 'colors', 'is_featured', 'attribution', 'reason', 'admin_id', 'reviewer_id', 'total_earning'];
        $assets          = Image::when($scope, fn($query) => $query->$scope())->where('user_id', auth()->id())->select(getSelectedColumns('images', $excludedColumns))->with(['category', 'fileType'])->latest()->paginate(getPaginate(16));

        return view($this->activeTheme . 'user.asset.index', compact('pageTitle', 'assets'));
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
}

