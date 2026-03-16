<?php

namespace App\Http\Controllers\User;

use App\Constants\ManageStatus;
use App\Events\DownloadCompleted;
use App\Http\Controllers\Controller;
use App\Lib\DownloadFile;
use App\Models\Download;
use App\Models\Image;
use App\Models\ImageFile;
use App\Models\ImagePack;
use App\Models\PackPurchase;
use App\Models\Transaction;
use App\Services\CreditService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class DownloadController extends Controller {
    protected $creditService;

    public function __construct(CreditService $creditService)
    {
        parent::__construct(); // Initialize activeTheme
        $this->creditService = $creditService;
    }

    function download($id) {
        try {
            $file = ImageFile::with('image')->find(decrypt($id));

            if (!$file) {
                $toast[] = ['error', 'File not found'];
                return back()->withToasts($toast);
            }
        } catch (\Exception $e) {
            $toast[] = ['error', 'Invalid file ID'];
            return back()->withToasts($toast);
        }

        if ($file->status != ManageStatus::ACTIVE) {
            $toast[] = ['error', 'File not active right now'];
            return back()->withToasts($toast);
        }

        $asset = Image::activeCheck()->find($file->image_id);

        if (!$asset) {
            $toast[] = ['error', 'Something went wrong'];
            return back()->withToasts($toast);
        }

        $user = auth()->user();

        // Check if user is not the owner
        if ($file->image->user_id != $user->id) {
            // Check if this is a premium file
            if ($file->is_free == ManageStatus::PREMIUM) {
                // Check if user has already downloaded this file
                $alreadyDownloaded = Download::where('user_id', $user->id)
                    ->where('image_file_id', $file->id)
                    ->where('premium', ManageStatus::YES)
                    ->exists();
                
                // Only charge if not already downloaded
                if (!$alreadyDownloaded) {
                    $this->premiumDownloadProcess($file);
                }
            }
            
            // Always create download record for history tracking
            $download                = new Download();
            $download->image_file_id = $file->id;
            $download->user_id       = $user->id;
            $download->author_id     = $file->image->user_id;
            $download->premium       = $file->is_free;
            $download->save();

            event(new DownloadCompleted($file, $user, $download->id));
        }

        return DownloadFile::download($file);
    }

    private function premiumDownloadProcess($file) {
        $user = auth()->user();

        if ($user->plan_id && ($user->plan_expired_date && Carbon::parse($user->plan_expired_date)->isFuture())) {
            return $this->purchaseProcessByPlan($file, $user);
        }

        return $this->purchaseProcessByBalance($file, $user);
    }


    private function purchaseProcessByPlan($file, $user) {
        $downloads = Download::where('user_id', $user->id)->where('premium', ManageStatus::YES);

        $toadyDownload   = (clone $downloads)->whereDate('created_at', Carbon::now())->count();
        $monthlyDownload = (clone $downloads)->whereBetween('created_at', [Carbon::now()->startOfMonth(), Carbon::now()->endOfMonth()])->count();


        if ((($user->plan->daily_limit != ManageStatus::UNLIMITED_DOWNLOAD) && ($user->plan->daily_limit <= $toadyDownload)) || ($user->plan->monthly_limit != ManageStatus::EMPTY && ($user->plan->monthly_limit != ManageStatus::UNLIMITED_DOWNLOAD) && ($user->plan->monthly_limit <= $monthlyDownload))) {
            $this->purchaseProcessByBalance($file, $user);
        }        
    }

    private function purchaseProcessByBalance($file, $user) {
        $price = $file->price;

        if ($user->balance < $price) {
            throw ValidationException::withMessages(['balance_over' => 'Insufficient Balance']);
        }

        $user->balance -= $price;
        $user->save();

        $transaction               = new Transaction();
        $transaction->user_id      = $user->id;
        $transaction->amount       = $price;
        $transaction->post_balance = $user->balance;
        $transaction->charge       = 0;
        $transaction->trx_type     = '-';
        $transaction->details      = 'Download charge for ' . $file->image->title;
        $transaction->trx          = getTrx();
        $transaction->remark       = 'Download Charge';
        $transaction->save();
    }


    /**
     * Download with credits
     */
    function downloadWithCredits($id, $packPurchaseId = null) {
        try {
            $file = ImageFile::with('image')->find(decrypt($id));

            if (!$file) {
                $toast[] = ['error', 'File not found'];
                return back()->withToasts($toast);
            }
        } catch (\Exception $e) {
            $toast[] = ['error', 'Invalid file ID'];
            return back()->withToasts($toast);
        }

        if ($file->status != ManageStatus::ACTIVE) {
            $toast[] = ['error', 'File not active right now'];
            return back()->withToasts($toast);
        }

        $asset = Image::activeCheck()->find($file->image_id);

        if (!$asset) {
            $toast[] = ['error', 'Something went wrong'];
            return back()->withToasts($toast);
        }

        $user = auth()->user();

        // Check if user is the owner (free download for own images)
        if ($file->image->user_id == $user->id) {
            return $this->download($id);
        }

        // Check if user has credits
        if (!$this->creditService->hasEnoughCredits($user->id, 1)) {
            // Tự động chuyển sang trang mua pack nhỏ nhất (1 ảnh)
            $smallestPack = ImagePack::active()->orderBy('quantity')->first();
            if ($smallestPack) {
                $checkoutUrl = route('user.pack.checkout')
                    . '?pack_id=' . $smallestPack->id
                    . '&asset_id=' . $file->image_id
                    . '&license_type=standard';
                $toast[] = ['info', 'Bạn chưa có credit. Vui lòng mua gói để tải xuống.'];
                return redirect($checkoutUrl)->withToasts($toast);
            }
            $toast[] = ['error', 'You have no credits available. Please purchase an image pack to download.'];
            return back()->withToasts($toast);
        }

        // Get pack purchase if provided
        $packPurchase = null;
        $licenseType = 'standard';
        
        if ($packPurchaseId) {
            $packPurchase = PackPurchase::where('id', $packPurchaseId)
                ->where('user_id', $user->id)
                ->where('payment_status', 'completed')
                ->first();
            
            if ($packPurchase) {
                $licenseType = $packPurchase->license_type;
            }
        }

        // Deduct 1 credit
        $success = $this->creditService->deductCredits(
            $user->id,
            1,
            'download',
            0, // Will update after download record created
            "Downloaded {$asset->title}"
        );

        if (!$success) {
            $toast[] = ['error', 'Failed to deduct credits'];
            return back()->withToasts($toast);
        }

        // Create download record
        $download                   = new Download();
        $download->image_file_id    = $file->id;
        $download->user_id          = $user->id;
        $download->author_id        = $file->image->user_id;
        $download->premium          = ManageStatus::YES;
        $download->pack_purchase_id = $packPurchase ? $packPurchase->id : null;
        $download->license_type     = $licenseType;
        $download->credits_used     = 1;
        $download->save();

        // Update credit transaction with download ID
        $lastTransaction = \App\Models\CreditTransaction::where('user_id', $user->id)
            ->where('type', 'debit')
            ->latest()
            ->first();
        
        if ($lastTransaction) {
            $lastTransaction->reference_id = $download->id;
            $lastTransaction->save();
        }

        event(new DownloadCompleted($file, $user, $download->id));

        $toast[] = ['success', '1 credit used. Download started.'];
        return DownloadFile::download($file);
    }

    /**
     * Download directly with file ID (no encryption needed)
     */
    function downloadDirect($fileId, $packPurchaseId = null) {
        try {
            $file = ImageFile::with('image')->find(decrypt($fileId));
        } catch (\Exception $e) {
            $toast[] = ['error', 'Invalid file ID'];
            return back()->withToasts($toast);
        }

        if (!$file) {
            $toast[] = ['error', 'File not found'];
            return back()->withToasts($toast);
        }

        if ($file->status != ManageStatus::ACTIVE) {
            $toast[] = ['error', 'File not active right now'];
            return back()->withToasts($toast);
        }

        $asset = Image::activeCheck()->find($file->image_id);

        if (!$asset) {
            $toast[] = ['error', 'Something went wrong'];
            return back()->withToasts($toast);
        }

        $user = auth()->user();

        // Check if user is the owner (free download for own images)
        if ($file->image->user_id == $user->id) {
            return DownloadFile::download($file);
        }

        // Check if user has credits
        if (!$this->creditService->hasEnoughCredits($user->id, 1)) {
            // Tự động chuyển sang trang mua pack nhỏ nhất (1 ảnh)
            $smallestPack = ImagePack::active()->orderBy('quantity')->first();
            if ($smallestPack) {
                $checkoutUrl = route('user.pack.checkout')
                    . '?pack_id=' . $smallestPack->id
                    . '&asset_id=' . $file->image_id
                    . '&license_type=standard';
                $toast[] = ['info', 'Bạn chưa có credit. Vui lòng mua gói để tải xuống.'];
                return redirect($checkoutUrl)->withToasts($toast);
            }
            $toast[] = ['error', 'You have no credits available. Please purchase an image pack to download.'];
            return back()->withToasts($toast);
        }

        // Get pack purchase if provided
        $packPurchase = null;
        $licenseType = 'standard';
        
        if ($packPurchaseId) {
            $packPurchase = PackPurchase::where('id', $packPurchaseId)
                ->where('user_id', $user->id)
                ->where('payment_status', 'completed')
                ->first();
            
            if ($packPurchase) {
                $licenseType = $packPurchase->license_type;
            }
        }

        // Deduct 1 credit
        $success = $this->creditService->deductCredits(
            $user->id,
            1,
            'download',
            0,
            "Downloaded {$asset->title}"
        );

        if (!$success) {
            $toast[] = ['error', 'Failed to deduct credits'];
            return back()->withToasts($toast);
        }

        // Create download record
        $download                   = new Download();
        $download->image_file_id    = $file->id;
        $download->user_id          = $user->id;
        $download->author_id        = $file->image->user_id;
        $download->premium          = ManageStatus::YES;
        $download->pack_purchase_id = $packPurchase ? $packPurchase->id : null;
        $download->license_type     = $licenseType;
        $download->credits_used     = 1;
        $download->save();

        // Update credit transaction with download ID
        $lastTransaction = \App\Models\CreditTransaction::where('user_id', $user->id)
            ->where('type', 'debit')
            ->latest()
            ->first();
        
        if ($lastTransaction) {
            $lastTransaction->reference_id = $download->id;
            $lastTransaction->save();
        }

        event(new DownloadCompleted($file, $user, $download->id));

        $toast[] = ['success', '1 credit used. Download started.'];
        return DownloadFile::download($file);
    }

    /**
     * Check download availability (credits or balance)
     */
    function checkDownloadAvailability(Request $request) {
        $this->validate($request, [
            'file_id' => 'required|exists:image_files,id',
        ]);

        $user = auth()->user();
        $file = ImageFile::with('image')->findOrFail($request->file_id);

        // Check if user is the owner (free download)
        if ($file->image->user_id == $user->id) {
            return response()->json([
                'can_download' => true,
                'method' => 'free',
                'message' => 'Free download (own image)',
            ]);
        }

        // Check if file is free (ManageStatus::FREE = 1, PREMIUM = 0)
        if ($file->is_free == ManageStatus::FREE) {
            return response()->json([
                'can_download' => true,
                'method' => 'free',
                'message' => 'Free download',
            ]);
        }

        // Check credits first
        $availableCredits = $this->creditService->getAvailableCredits($user->id);
        if ($availableCredits > 0) {
            return response()->json([
                'can_download' => true,
                'method' => 'credits',
                'available_credits' => $availableCredits,
                'message' => 'Download with credits',
            ]);
        }

        // Check balance
        $filePrice = $file->price;
        if ($user->balance >= $filePrice) {
            return response()->json([
                'can_download' => true,
                'method' => 'balance',
                'user_balance' => $user->balance,
                'file_price' => $filePrice,
                'message' => 'Download with balance',
            ]);
        }

        // No credits, no balance
        return response()->json([
            'can_download' => false,
            'method' => 'payment',
            'message' => 'Need to purchase pack',
            'available_credits' => 0,
            'user_balance' => $user->balance,
            'file_price' => $filePrice,
        ]);
    }

    function index() {
        $pageTitle = 'Download History';
        $downloads = Download::where('user_id', auth()->id())->with(['imageFile.image.category', 'author'])->latest()->paginate(getPaginate());

        return view($this->activeTheme . 'user.page.downloads', compact('pageTitle', 'downloads'));
    }

    function history() {
        // Alias for index method - same functionality
        return $this->index();
    }

}
