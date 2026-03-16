<?php

namespace App\Http\Controllers\Admin;

use App\Constants\ManageStatus;
use App\Events\AssetApproveEvent;
use App\Http\Controllers\Controller;
use App\Lib\DownloadFile;
use App\Models\Category;
use App\Models\Color;
use App\Models\FileType;
use App\Models\Image;
use App\Models\ImageFile;
use App\Models\Reason;
use Illuminate\Validation\Rule;

class AssetController extends Controller
{

    function index() {
        return $this->assetData('All Assets');
    }

    function pending() {
        return $this->assetData('Pending Assets', 'pending');
    }

    function approved() {
        return $this->assetData('Approved Assets', 'approved');
    }

    function rejected() {
        return $this->assetData('Rejected Assets', 'rejected');
    }

    function detail($id) {
        $asset = Image::find($id);

        if (!$asset) {
            $toast[] = ['error', 'Asset not found'];
            return back()->withToasts($toast);
        }

        $pageTitle         = 'Details of - ' . $asset->title;
        $fileTypes         = FileType::orderBy('name')->get();
        $categories        = Category::orderBy('name')->get();
        $colors            = Color::orderBy('name')->get();
        $predefinedReasons = Reason::active()->orderBy('title')->get();

        return view('admin.asset.detail', compact('pageTitle', 'asset', 'fileTypes', 'categories', 'colors', 'predefinedReasons'));
    }

    function update() {
        $colors         = Color::pluck('code')->toArray();
        $fileExtensions = getFileExtension((int)request('file_type_id'), true);

        $request = request();
        $this->validate(request(), [
            'asset_id'      => 'required|integer|gt:0',
            'type'          => 'required|in:1,2',
            'category_id'   => 'required|integer|gt:0',
            'file_type_id'  => 'required|integer|gt:0',
            'title'         => 'required|string|max:255',
            'description'   => 'required|string',
            'tags'          => 'required|array',
            'tags.*'        => 'required|string',
            'extensions'    => 'required|array',
            'extensions.*'  => 'required|string|in:' . implode(',', $fileExtensions),
            'colors'        => 'nullable|array',
            'colors.*'      => ['required', Rule::in($colors)],
            'status'        => 'required|in:0,1,2',
            'reason'        => 'required_if:status,2',
        ], [
            'tags.required'           => 'The tags field is required.',
            'tags.array'              => 'The tags field must be an array.',
            'tags.*.required'         => 'Each tag is required.',
            'tags.*.string'           => 'Each tag must be a valid string.',

            'extensions.required'     => 'The extensions field is required.',
            'extensions.array'        => 'The extensions field must be an array.',
            'extensions.*.required'   => 'Each extension is required.',
            'extensions.*.string'     => 'Each extension must be a valid string.',
            'extensions.*.in'         => 'Each extension must be one of the allowed values: ' . implode(',', $fileExtensions) . '.',

            'colors.array'            => 'The colors field must be an array.',
            'colors.*.required'       => 'Each color is required.',
            'colors.*.in'             => 'Each color must be a valid value.',
        ]);

        $fileType = FileType::find(request('file_type_id'));

        if (!$fileType) {
            $toast[] = ['error', 'File type not found'];
            return back()->withToasts($toast);
        }

        $category = Category::find(request('category_id'));

        if (!$category) {
            $toast[] = ['error', 'Category not found'];
            return back()->withToasts($toast);
        }

        $asset = Image::with('category')->find(request('asset_id'));

        if (!$asset) {
            $toast[] = ['error', 'Asset not found'];
            return back()->withToasts($toast);
        }

        $asset->category_id  = request('category_id');
        $asset->type         = request('type');
        $asset->file_type_id = request('file_type_id');
        $asset->title        = request('title');
        $asset->description  = request('description');
        $asset->tags         = request('tags');
        $asset->extensions   = request('extensions');
        $asset->colors       = request('colors');
        $asset->status       = request('status');
        $asset->admin_id     = auth('admin')->id();
        $asset->reviewer_id  = 0;
        $asset->save();

        if ($asset->status == ManageStatus::IMAGE_REJECTED) {
            $asset->reason = request('reason');
            $asset->save();
        }

        foreach ($asset->imageFiles as $file) {
            $file->is_free = ManageStatus::PREMIUM;
            $file->price   = 0;
            $file->status  = ($asset->status == ManageStatus::IMAGE_APPROVED)
                ? ManageStatus::ACTIVE
                : ManageStatus::INACTIVE;

            // Detect format/dimensions from disk if missing
            $stockBase = public_path('assets/stock_images/');
            $diskPath  = file_exists($stockBase . $file->file) ? $stockBase . $file->file : $stockBase . $asset->image_name;
            if (empty($file->format)) {
                if (file_exists($diskPath)) {
                    $imgInfo = @getimagesize($diskPath);
                    if ($imgInfo) {
                        $file->format    = strtoupper(pathinfo($diskPath, PATHINFO_EXTENSION)) ?: 'JPG';
                        $file->mime_type = image_type_to_mime_type($imgInfo[2]);
                        $file->width     = $imgInfo[0];
                        $file->height    = $imgInfo[1];
                    } else {
                        $file->format = strtoupper(pathinfo($diskPath, PATHINFO_EXTENSION)) ?: 'JPG';
                    }
                } else {
                    $file->format = strtoupper(pathinfo($asset->image_name, PATHINFO_EXTENSION)) ?: 'JPG';
                }
            }
            $file->dpi = $this->detectDpi($diskPath, $file->format);

            $file->save();
        }

        if (bs('asset_approval_notify') && $asset->status == ManageStatus::IMAGE_APPROVED) {
            event(new AssetApproveEvent($asset));
        }

        $toast[] = ['success', 'Asset update success'];
        return back()->withToasts($toast);
    }

    function featured($id) {
        $asset = Image::find($id);

        if (!$asset) {
            $toast[] = ['error', 'Asset not found'];
            return back()->withToasts($toast);
        }

        if ($asset->status != ManageStatus::IMAGE_APPROVED) {
            $toast[] = ['error', 'Approval of the asset is required'];
            return back()->withToasts($toast);
        }

        $message            = $asset->is_featured ? $asset->title . ' featured success' : $asset->title . ' un-featured success';
        $asset->is_featured = $asset->is_featured ? ManageStatus::NO : ManageStatus::YES;
        $asset->save();

        $toast[] = ['success', $message];
        return back()->withToasts($toast);
    }

    function download($id) {

        $file = ImageFile::find($id);

        if (!$file) {
            $toast[] = ['error', 'File not found'];
            return back()->withToasts($toast);
        }

        return DownloadFile::download($file);
    }

    function bulkApprove() {
        $this->validate(request(), [
            'asset_ids' => 'required|array|min:1',
            'asset_ids.*' => 'required|integer|exists:images,id'
        ]);

        $assetIds = request('asset_ids');
        $approvedCount = 0;

        foreach ($assetIds as $assetId) {
            $asset = Image::with('imageFiles')->find($assetId);
            
            if ($asset && $asset->status == ManageStatus::IMAGE_PENDING) {
                $asset->status = ManageStatus::IMAGE_APPROVED;
                $asset->admin_id = auth('admin')->id();
                $asset->reviewer_id = 0;
                $asset->save();

                // Activate all imageFiles (same logic as single approve)
                foreach ($asset->imageFiles as $file) {
                    $file->is_free = ManageStatus::PREMIUM;
                    $file->price   = 0;
                    $file->status  = ManageStatus::ACTIVE;

                    $stockBase = public_path('assets/stock_images/');
                    $diskPath  = file_exists($stockBase . $file->file) ? $stockBase . $file->file : $stockBase . $asset->image_name;
                    if (empty($file->format)) {
                        if (file_exists($diskPath)) {
                            $imgInfo = @getimagesize($diskPath);
                            if ($imgInfo) {
                                $file->format    = strtoupper(pathinfo($diskPath, PATHINFO_EXTENSION)) ?: 'JPG';
                                $file->mime_type = image_type_to_mime_type($imgInfo[2]);
                                $file->width     = $imgInfo[0];
                                $file->height    = $imgInfo[1];
                            } else {
                                $file->format = strtoupper(pathinfo($diskPath, PATHINFO_EXTENSION)) ?: 'JPG';
                            }
                        } else {
                            $file->format = strtoupper(pathinfo($asset->image_name, PATHINFO_EXTENSION)) ?: 'JPG';
                        }
                    }
                    $file->dpi = $this->detectDpi($diskPath, $file->format);

                    $file->save();
                }

                if (bs('asset_approval_notify')) {
                    event(new AssetApproveEvent($asset));
                }

                $approvedCount++;
            }
        }

        $toast[] = ['success', $approvedCount . ' asset(s) approved successfully'];
        return back()->withToasts($toast);
    }

    private function detectDpi(string $filePath, ?string $format): int
    {
        if (file_exists($filePath) && in_array(strtolower($format ?? ''), ['jpg', 'jpeg']) && function_exists('exif_read_data')) {
            $exif = @exif_read_data($filePath, 'IFD0');
            if (!empty($exif['XResolution'])) {
                $parts = explode('/', $exif['XResolution']);
                $dpi   = count($parts) === 2 && $parts[1] > 0 ? (int) round($parts[0] / $parts[1]) : (int) $parts[0];
                // ResolutionUnit 3 = centimeters, convert to inches
                if (!empty($exif['ResolutionUnit']) && $exif['ResolutionUnit'] == 3) {
                    $dpi = (int) round($dpi * 2.54);
                }
                return $dpi > 0 ? $dpi : 72;
            }
        }
        return 72;
    }

    protected function assetData($pageTitle, $scope = null) {
        $assets = Image::when($scope, fn($query) => $query->$scope())->with(['imageFiles', 'category', 'fileType', 'user'])->searchable(['title', 'category:name', 'fileType:name', 'user:author_name', 'user:username'])->latest()->paginate(getPaginate());

        return view('admin.asset.index', compact('pageTitle', 'assets'));
    }
}
