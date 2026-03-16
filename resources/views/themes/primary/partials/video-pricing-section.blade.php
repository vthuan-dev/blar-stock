<!-- Video On-Demand Pricing -->
<div class="purchase-option video-on-demand-option">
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

    <!-- Video Resolution Selector -->
    <div class="video-resolution-selector">
        <div class="resolution-buttons-row">
            @foreach($videoResolutions as $resolution)
                <button type="button"
                        class="resolution-btn @if($loop->first) active @endif"
                        data-resolution-id="{{ $resolution->id }}"
                        data-resolution-name="{{ $resolution->name }}"
                        data-base-price="{{ $resolution->base_price }}"
                        data-enhanced-price="{{ $resolution->enhanced_license_price }}">
                    <span class="resolution-name">{{ $resolution->name }}</span>
                    <span class="resolution-price">{{ $setting->cur_sym }}{{ $resolution->base_price }}</span>
                </button>
            @endforeach
        </div>
    </div>

    <!-- Enhanced License Checkbox -->
    <div class="enhanced-checkbox-wrapper">
        <label class="enhanced-checkbox-label">
            <input type="checkbox" class="enhanced-checkbox" id="video-on-demand-enhanced">
            <span>@lang('Upgrade to Enhanced License')</span>
            <span class="enhanced-price-display">+{{ $setting->cur_sym }}<span id="video-enhanced-fee">{{ $videoResolutions->first()?->enhanced_license_price ?? 60 }}</span></span>
            <i class="ti ti-info-circle"></i>
        </label>
    </div>
</div>

<!-- Divider -->
<div class="option-divider"></div>

<!-- Video Subscription Packs -->
<div class="purchase-option video-subscription-option">
    <label class="option-radio-label">
        <input type="radio" name="purchase_type" value="video_subscription" class="option-radio">
        <div class="option-content">
            <div class="option-left">
                <span class="option-title">@lang('Subscription monthly Plan')</span>
                <span class="option-subtitle">@lang('Save with video packs')</span>
            </div>
            <div class="option-right">
                <span class="option-price" id="video-subscription-price">{{ $setting->cur_sym }}{{ $videoPacks->first()?->price ?? 90 }}</span>
            </div>
        </div>
    </label>

    <!-- Video Pack Selector -->
    <div class="pack-selector-v2">
        <p class="pack-selector-label">
            @lang('Need multiple videos? Save with a video pack.')
        </p>
        <div class="pack-buttons-row">
            @foreach($videoPacks as $pack)
                <button type="button"
                        class="pack-btn-v2 video-pack-btn @if($loop->first) active @endif"
                        data-pack-id="{{ $pack->id }}"
                        data-quantity="{{ $pack->quantity }}"
                        data-price="{{ $pack->price }}">
                    <span class="pack-quantity">{{ $pack->quantity }}</span>
                    <span class="pack-unit">{{ $pack->quantity == 1 ? 'video' : 'videos' }}</span>
                    <span class="pack-per-unit">${{ number_format($pack->price / $pack->quantity, 2) }}/video</span>
                </button>
            @endforeach
        </div>
    </div>
</div>