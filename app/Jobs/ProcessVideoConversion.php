<?php

namespace App\Jobs;

use App\Models\Image;
use App\Services\VideoConversionService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class ProcessVideoConversion implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $videoAsset;

    /**
     * Timeout cho job (30 phút)
     */
    public $timeout = 1800;

    /**
     * Số lần retry tối đa
     */
    public $tries = 3;

    /**
     * Create a new job instance.
     */
    public function __construct(Image $videoAsset)
    {
        $this->videoAsset = $videoAsset;
    }

    /**
     * Execute the job.
     */
    public function handle(VideoConversionService $conversionService)
    {
        try {
            Log::info('Starting video conversion job for asset: ' . $this->videoAsset->id);

            // Kiểm tra asset có phải video không
            if ($this->videoAsset->type != 2 || !$this->videoAsset->video) {
                Log::warning('Asset is not a video or has no video file: ' . $this->videoAsset->id);
                return;
            }

            // Thực hiện conversion
            $createdFiles = $conversionService->createMultipleResolutions($this->videoAsset);

            Log::info('Video conversion job completed successfully', [
                'asset_id' => $this->videoAsset->id,
                'files_created' => count($createdFiles)
            ]);

        } catch (\Exception $e) {
            Log::error('Video conversion job failed', [
                'asset_id' => $this->videoAsset->id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            // Re-throw để job được retry
            throw $e;
        }
    }

    /**
     * Handle a job failure.
     */
    public function failed(\Throwable $exception)
    {
        Log::error('Video conversion job failed permanently', [
            'asset_id' => $this->videoAsset->id,
            'error' => $exception->getMessage()
        ]);

        // Có thể gửi notification cho admin hoặc user
        // NotificationService::notifyVideoConversionFailed($this->videoAsset, $exception);
    }
}