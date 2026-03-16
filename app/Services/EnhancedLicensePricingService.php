<?php

namespace App\Services;

use App\Models\Resolution;
use App\Models\Setting;
use Illuminate\Support\Facades\Cache;
use Illuminate\Validation\ValidationException;

class EnhancedLicensePricingService
{
    /**
     * Calculate total price for a download
     * 
     * @param int $resolutionId Resolution ID (SD, HD, 4K)
     * @param bool $hasEnhancedLicense Whether Enhanced License is selected
     * @return array ['base_price' => float, 'enhanced_fee' => float, 'total' => float]
     */
    public function calculatePrice(int $resolutionId, bool $hasEnhancedLicense): array
    {
        $resolution = Resolution::find($resolutionId);
        
        if (!$resolution) {
            throw new \InvalidArgumentException('Invalid resolution selected');
        }
        
        $basePrice = (float) $resolution->base_price;
        
        if ($basePrice <= 0) {
            throw new \RuntimeException('Pricing not configured for this resolution');
        }
        
        $enhancedFee = $hasEnhancedLicense ? $this->getEnhancedLicenseFee() : 0.00;
        $total = $basePrice + $enhancedFee;
        
        return [
            'base_price' => $basePrice,
            'enhanced_fee' => $enhancedFee,
            'total' => $total,
        ];
    }
    
    /**
     * Get all resolution prices
     * 
     * @return array ['SD' => float, 'HD' => float, '4K' => float]
     */
    public function getResolutionPrices(): array
    {
        return Cache::remember('resolution_prices', 3600, function () {
            $resolutions = Resolution::where('status', 1)->get();
            $prices = [];
            
            foreach ($resolutions as $resolution) {
                $prices[$resolution->name] = (float) $resolution->base_price;
            }
            
            return $prices;
        });
    }
    
    /**
     * Get Enhanced License fee
     * 
     * @return float Enhanced License price
     */
    public function getEnhancedLicenseFee(): float
    {
        return Cache::remember('enhanced_license_fee', 3600, function () {
            // This project uses a single-row settings table (one column per setting)
            $setting = Setting::first();
            
            // Check if the column exists (added via migration)
            if ($setting && isset($setting->enhanced_license_fee)) {
                return (float) $setting->enhanced_license_fee;
            }
            
            // Fallback to default if column not found or table empty
            return 145.00;
        });
    }
    
    /**
     * Validate purchase data before payment
     * 
     * @param array $purchaseData Purchase details
     * @return bool True if valid
     * @throws ValidationException if invalid
     */
    public function validatePurchase(array $purchaseData): bool
    {
        $resolutionId = $purchaseData['resolution_id'] ?? null;
        $hasEnhanced = $purchaseData['has_enhanced_license'] ?? false;
        $submittedTotal = $purchaseData['total_price'] ?? 0;
        
        if (!$resolutionId) {
            throw ValidationException::withMessages([
                'resolution_id' => ['Resolution is required'],
            ]);
        }
        
        $calculated = $this->calculatePrice($resolutionId, $hasEnhanced);
        
        // Allow small floating point differences (0.01)
        if (abs($calculated['total'] - $submittedTotal) > 0.01) {
            throw ValidationException::withMessages([
                'total_price' => ['Price mismatch detected. Please refresh and try again.'],
            ]);
        }
        
        return true;
    }
    
    /**
     * Update resolution base price
     * 
     * @param int $resolutionId Resolution ID
     * @param float $price New price
     * @return bool Success status
     */
    public function updateResolutionPrice(int $resolutionId, float $price): bool
    {
        if ($price <= 0) {
            throw new \InvalidArgumentException('Price must be greater than zero');
        }
        
        $resolution = Resolution::find($resolutionId);
        
        if (!$resolution) {
            throw new \InvalidArgumentException('Resolution not found');
        }
        
        $resolution->base_price = $price;
        $resolution->save();
        
        // Clear cache
        Cache::forget('resolution_prices');
        
        return true;
    }
    
    /**
     * Update Enhanced License fee
     * 
     * @param float $fee New fee
     * @return bool Success status
     */
    public function updateEnhancedLicenseFee(float $fee): bool
    {
        if ($fee <= 0) {
            throw new \InvalidArgumentException('Fee must be greater than zero');
        }
        
        Setting::updateOrCreate(
            ['key' => 'enhanced_license_fee'],
            ['value' => $fee]
        );
        
        // Clear cache
        Cache::forget('enhanced_license_fee');
        
        return true;
    }
}
