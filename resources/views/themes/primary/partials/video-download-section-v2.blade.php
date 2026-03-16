<!-- Video Download Section - Vertical Layout Design -->
<div class="download-pack-section custom--card mb-4 border-0">
    <div class="download-pack-section__body">
        
        <!-- Video On-Demand Option (Top Section) -->
        <div class="purchase-option on-demand-option selected">
            <label class="option-radio-label">
                <input type="radio" name="purchase_type" value="video_on_demand" class="option-radio" checked>
                <div class="option-content">
                    <div class="option-left">
                        <span class="option-title">@lang('On demand Video') <span class="badge badge--primary">@lang('Recommended')</span></span>
                        <span class="option-subtitle">@lang('Choose your resolution')</span>
                    </div>
                    <div class="option-right">
                        <span class="option-price" id="video-on-demand-price">{{ $setting->cur_sym }}{{ $videoResolutions->first()?->base_price ?? 45 }}</span>
                    </div>
                </div>
            </label>

            <!-- Resolution Selector - Vertical Layout -->
            <div class="resolution-selector-vertical">
                <p class="resolution-selector-label">@lang('Choose your resolution')</p>
                <div class="resolution-buttons-vertical">
                    @foreach($videoResolutions as $resolution)
                        <button type="button"
                                class="resolution-btn-vertical @if($loop->first) active @endif"
                                data-resolution-id="{{ $resolution->id }}"
                                data-resolution-name="{{ $resolution->name }}"
                                data-base-price="{{ $resolution->base_price }}"
                                data-enhanced-price="{{ $resolution->enhanced_license_price }}">
                            <div class="resolution-info">
                                <span class="resolution-name">{{ $resolution->name }}</span>
                                <span class="resolution-price">{{ $setting->cur_sym }}{{ $resolution->base_price }}</span>
                            </div>
                        </button>
                    @endforeach
                </div>
            </div>

            <!-- Enhanced License Checkbox -->
            <div class="enhanced-checkbox-wrapper-vertical">
                <label class="enhanced-checkbox-label-vertical">
                    <input type="checkbox" class="enhanced-checkbox" id="video-on-demand-enhanced">
                    <span class="checkbox-text">@lang('Upgrade to Enhanced License')</span>
                    <span class="enhanced-price-display">+{{ $setting->cur_sym }}<span id="video-enhanced-fee">{{ $videoResolutions->first()?->enhanced_license_price ?? 60 }}</span></span>
                    <i class="ti ti-info-circle"></i>
                </label>
            </div>
        </div>

        <!-- Divider -->
        <div class="option-divider-vertical"></div>

        <!-- Video Subscription Option (Bottom Section) -->
        <div class="purchase-option subscription-option">
            <label class="option-radio-label">
                <input type="radio" name="purchase_type" value="video_subscription" class="option-radio">
                <div class="option-content">
                    <div class="option-left">
                        <span class="option-title">@lang('Subscription monthly Plan')</span>
                    </div>
                    <div class="option-right">
                        <span class="option-price" id="video-subscription-price">{{ $setting->cur_sym }}{{ $videoPacks->first()?->price ?? 90 }}</span>
                    </div>
                </div>
            </label>

            <!-- Video Pack Selector - Vertical Layout -->
            <div class="pack-selector-vertical">
                <p class="pack-selector-label">@lang('Need multiple videos? Save with a video pack.')</p>
                <div class="pack-buttons-vertical">
                    @foreach($videoPacks as $pack)
                        <button type="button"
                                class="pack-btn-vertical @if($loop->first) active @endif"
                                data-pack-id="{{ $pack->id }}"
                                data-quantity="{{ $pack->quantity }}"
                                data-price="{{ $pack->price }}">
                            <div class="pack-info">
                                <div class="pack-main">
                                    <span class="pack-quantity">{{ $pack->quantity }}</span>
                                    <span class="pack-unit">{{ $pack->quantity == 1 ? 'video' : 'videos' }}</span>
                                </div>
                                <div class="pack-pricing">
                                    <span class="pack-per-unit">${{ number_format($pack->price / $pack->quantity, 2) }}/video</span>
                                </div>
                            </div>
                        </button>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Download Button -->
        @php
            $hasActiveFiles = $asset->videoFiles()
                ->where('status', 1)
                ->exists();
        @endphp
        
        @if($hasActiveFiles)
            <div class="download-action-vertical">
                <button class="btn-download-vertical" id="downloadButton">
                    @lang('Download')
                </button>
            </div>
        @else
            <div class="download-action-vertical">
                <div class="no-files-message">
                    <i class="las la-exclamation-triangle"></i>
                    <p>No downloadable files available for this asset.</p>
                </div>
            </div>
        @endif

        <!-- See all plans link -->
        <div class="see-all-plans-vertical">
            <a href="#" data-bs-toggle="modal" data-bs-target="#videoPlansModal">@lang('See all video plans')</a>
        </div>

    </div>
</div>

<style>
/* Video Download Section - Vertical Layout Styles */
.download-pack-section {
    background: #fff;
    border-radius: 12px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    overflow: hidden;
}

.download-pack-section__body {
    padding: 20px;
}

/* Purchase Options */
.purchase-option {
    padding: 16px;
    border: 2px solid #e9ecef;
    border-radius: 8px;
    margin-bottom: 16px;
    transition: all 0.3s ease;
    cursor: pointer;
}

.purchase-option.selected {
    border-color: #e84545;
    background-color: #fff5f5;
}

.purchase-option:hover {
    border-color: #e84545;
}

.option-radio-label {
    display: block;
    cursor: pointer;
    margin: 0;
}

.option-radio {
    display: none;
}

.option-content {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 12px;
}

.option-title {
    font-size: 16px;
    font-weight: 600;
    color: #333;
    display: flex;
    align-items: center;
    gap: 8px;
}

.option-subtitle {
    font-size: 14px;
    color: #6c757d;
    display: block;
    margin-top: 4px;
}

.option-price {
    font-size: 20px;
    font-weight: 700;
    color: #e84545;
}

.badge--primary {
    background: #e84545;
    color: white;
    padding: 2px 8px;
    border-radius: 12px;
    font-size: 12px;
    font-weight: 500;
}

/* Resolution Selector - Vertical */
.resolution-selector-vertical {
    margin-top: 16px;
}

.resolution-selector-label {
    font-size: 14px;
    color: #333;
    margin-bottom: 12px;
    font-weight: 500;
}

.resolution-buttons-vertical {
    display: flex;
    flex-direction: column;
    gap: 8px;
}

.resolution-btn-vertical {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 12px 16px;
    border: 1px solid #dee2e6;
    border-radius: 6px;
    background: #f8f9fa;
    cursor: pointer;
    transition: all 0.2s ease;
}

.resolution-btn-vertical:hover,
.resolution-btn-vertical.active {
    border-color: #e84545;
    background: #fff;
    box-shadow: 0 2px 4px rgba(232, 69, 69, 0.1);
}

.resolution-info {
    display: flex;
    justify-content: space-between;
    align-items: center;
    width: 100%;
}

.resolution-name {
    font-size: 14px;
    font-weight: 600;
    color: #333;
}

.resolution-price {
    font-size: 14px;
    font-weight: 600;
    color: #e84545;
}

/* Enhanced License Checkbox - Vertical */
.enhanced-checkbox-wrapper-vertical {
    margin-top: 16px;
    padding: 12px;
    background: #f8f9fa;
    border-radius: 6px;
}

.enhanced-checkbox-label-vertical {
    display: flex;
    align-items: center;
    gap: 8px;
    cursor: pointer;
    margin: 0;
    font-size: 14px;
}

.enhanced-checkbox {
    width: 16px;
    height: 16px;
}

.checkbox-text {
    flex: 1;
    color: #333;
}

.enhanced-price-display {
    color: #28a745;
    font-weight: 600;
}

/* Pack Selector - Vertical */
.pack-selector-vertical {
    margin-top: 16px;
}

.pack-selector-label {
    font-size: 14px;
    color: #333;
    margin-bottom: 12px;
    font-weight: 500;
}

.pack-buttons-vertical {
    display: flex;
    flex-direction: column;
    gap: 8px;
}

.pack-btn-vertical {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 12px 16px;
    border: 1px solid #dee2e6;
    border-radius: 6px;
    background: #f8f9fa;
    cursor: pointer;
    transition: all 0.2s ease;
}

.pack-btn-vertical:hover,
.pack-btn-vertical.active {
    border-color: #e84545;
    background: #fff;
    box-shadow: 0 2px 4px rgba(232, 69, 69, 0.1);
}

.pack-info {
    display: flex;
    justify-content: space-between;
    align-items: center;
    width: 100%;
}

.pack-main {
    display: flex;
    align-items: center;
    gap: 4px;
}

.pack-quantity {
    font-size: 16px;
    font-weight: 600;
    color: #333;
}

.pack-unit {
    font-size: 14px;
    color: #6c757d;
}

.pack-per-unit {
    font-size: 14px;
    color: #6c757d;
}

/* Divider */
.option-divider-vertical {
    height: 1px;
    background: #dee2e6;
    margin: 20px 0;
}

/* Download Button */
.download-action-vertical {
    margin-top: 24px;
}

.btn-download-vertical {
    width: 100%;
    padding: 14px;
    background: #e84545;
    color: white;
    border: none;
    border-radius: 8px;
    font-size: 16px;
    font-weight: 600;
    cursor: pointer;
    transition: background 0.2s ease;
}

.btn-download-vertical:hover {
    background: #d63939;
}

.no-files-message {
    padding: 15px;
    background: #fff3cd;
    border-radius: 8px;
    text-align: center;
    color: #856404;
}

.no-files-message i {
    font-size: 24px;
    display: block;
    margin-bottom: 8px;
}

.no-files-message p {
    margin: 0;
    font-size: 14px;
}

/* See all plans */
.see-all-plans-vertical {
    text-align: center;
    margin-top: 16px;
}

.see-all-plans-vertical a {
    color: #e84545;
    text-decoration: none;
    font-size: 14px;
}

.see-all-plans-vertical a:hover {
    text-decoration: underline;
}

/* Responsive */
@media (max-width: 768px) {
    .download-pack-section__body {
        padding: 16px;
    }
    
    .resolution-buttons-vertical,
    .pack-buttons-vertical {
        gap: 6px;
    }
    
    .resolution-btn-vertical,
    .pack-btn-vertical {
        padding: 10px 12px;
    }
}
</style>