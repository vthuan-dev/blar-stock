<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ImagePack;
use App\Models\Resolution;
use App\Models\VideoPack;
use App\Models\VideoResolution;
use App\Services\EnhancedLicensePricingService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class LicensePricingController extends Controller
{
    protected $pricingService;
    
    public function __construct(EnhancedLicensePricingService $pricingService)
    {
        $this->pricingService = $pricingService;
    }
    
    /**
     * Display pricing configuration page
     */
    public function index()
    {
        $pageTitle  = 'License Pricing Configuration';
        $resolutions = Resolution::where('status', 1)->get();
        $enhancedLicenseFee = $this->pricingService->getEnhancedLicenseFee();
        $imagePacks = ImagePack::orderBy('sort_order')->get();
        
        // Video pricing data
        $videoResolutions = VideoResolution::active()->get();
        $videoPacks = VideoPack::active()->get();

        return view('admin.pricing.index', compact('pageTitle', 'resolutions', 'enhancedLicenseFee', 'imagePacks', 'videoResolutions', 'videoPacks'));
    }
    
    /**
     * Update resolution prices
     */
    public function updateResolutionPrices(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'prices' => 'required|array',
            'prices.*' => 'required|numeric|min:0.01',
        ], [
            'prices.*.min' => 'Price must be greater than zero',
            'prices.*.numeric' => 'Price must be a valid number',
        ]);
        
        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }
        
        try {
            foreach ($request->prices as $resolutionId => $price) {
                $this->pricingService->updateResolutionPrice($resolutionId, $price);
            }
            
            $notify[] = ['success', 'Resolution prices updated successfully'];
            return back()->withNotify($notify);
        } catch (\Exception $e) {
            $notify[] = ['error', $e->getMessage()];
            return back()->withNotify($notify);
        }
    }
    
    /**
     * Update Image Pack prices
     */
    public function updatePackPrices(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'packs'                       => 'required|array',
            'packs.*.price'               => 'required|numeric|min:0.01',
            'packs.*.enhanced_license_price' => 'required|numeric|min:0',
            'packs.*.is_active'           => 'nullable|in:1,0',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        foreach ($request->packs as $packId => $data) {
            $pack = ImagePack::find($packId);
            if (!$pack) continue;
            $pack->price                  = $data['price'];
            $pack->enhanced_license_price = $data['enhanced_license_price'];
            $pack->is_active              = isset($data['is_active']) ? 1 : 0;
            $pack->save();
        }

        $notify[] = ['success', 'Image pack prices updated successfully'];
        return back()->withNotify($notify);
    }

    /**
     * Update Enhanced License fee
     */
    public function updateEnhancedLicenseFee(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'enhanced_license_fee' => 'required|numeric|min:0.01',
        ], [
            'enhanced_license_fee.min' => 'Fee must be greater than zero',
            'enhanced_license_fee.numeric' => 'Fee must be a valid number',
        ]);
        
        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }
        
        try {
            $this->pricingService->updateEnhancedLicenseFee($request->enhanced_license_fee);
            
            $notify[] = ['success', 'Enhanced License fee updated successfully'];
            return back()->withNotify($notify);
        } catch (\Exception $e) {
            $notify[] = ['error', $e->getMessage()];
            return back()->withNotify($notify);
        }
    }

    /**
     * Update Video Resolution prices
     */
    public function updateVideoResolutionPrices(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'video_resolutions' => 'required|array',
            'video_resolutions.*.base_price' => 'required|numeric|min:0.01',
            'video_resolutions.*.enhanced_license_price' => 'required|numeric|min:0',
        ]);
        
        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }
        
        try {
            foreach ($request->video_resolutions as $resolutionId => $data) {
                $resolution = VideoResolution::find($resolutionId);
                if (!$resolution) continue;
                
                $resolution->base_price = $data['base_price'];
                $resolution->enhanced_license_price = $data['enhanced_license_price'];
                $resolution->save();
            }
            
            $notify[] = ['success', 'Video resolution prices updated successfully'];
            return back()->withNotify($notify);
        } catch (\Exception $e) {
            $notify[] = ['error', $e->getMessage()];
            return back()->withNotify($notify);
        }
    }

    /**
     * Update Video Pack prices
     */
    public function updateVideoPackPrices(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'video_packs' => 'required|array',
            'video_packs.*.price' => 'required|numeric|min:0.01',
            'video_packs.*.is_active' => 'nullable|in:1,0',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        foreach ($request->video_packs as $packId => $data) {
            $pack = VideoPack::find($packId);
            if (!$pack) continue;
            
            $pack->price = $data['price'];
            $pack->is_active = isset($data['is_active']) ? 1 : 0;
            $pack->save();
        }

        $notify[] = ['success', 'Video pack prices updated successfully'];
        return back()->withNotify($notify);
    }
}
